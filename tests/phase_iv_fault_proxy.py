"""Local qualification fixture only. Forward MySQL packets without logging authentication data."""

import json
import pathlib
import socket
import struct
import sys
import threading
import time

CONTROL = pathlib.Path(sys.argv[1])
EVENTS = pathlib.Path(sys.argv[2])
PORT = int(sys.argv[3])
BACKEND = int(sys.argv[4])
gate = threading.Lock()
counts = {}


def control():
    try:
        return json.loads(CONTROL.read_text())
    except (OSError, ValueError):
        return {}


def event(run, session, name, **fields):
    with gate:
        with EVENTS.open('a') as stream:
            stream.write(json.dumps(dict(run=run, session=session, event=name, **fields)) + '\n')


def exact(connection, size):
    data = bytearray()
    while len(data) < size:
        part = connection.recv(size - len(data))
        if not part:
            raise EOFError()
        data.extend(part)
    return bytes(data)


def packet(connection):
    header = exact(connection, 4)
    size = int.from_bytes(header[:3], 'little')
    return header, exact(connection, size)


class Pair:
    def __init__(self, client):
        settings = control()
        self.run = settings.get('run', 'idle')
        self.mode = settings.get('mode', 'pass')
        with gate:
            counts[self.run] = counts.get(self.run, 0) + 1
            self.number = counts[self.run]
        self.client = client
        self.server = None
        self.closed = False
        self.delayed = False
        self.last_command = None
        self.last_sql = ''
        self.prepared = {}
        self.close_gate = threading.Lock()

    def log(self, name, **fields):
        event(self.run, self.number, name, **fields)

    def close(self):
        with self.close_gate:
            if self.closed:
                return
            self.closed = True
            for connection in [self.client, self.server]:
                if connection is not None:
                    try:
                        connection.shutdown(socket.SHUT_RDWR)
                    except OSError:
                        pass
                    connection.close()
            self.log('transport_closed')

    def delayed_commit(self, frame):
        for attempt in range(1500):
            settings = control()
            if settings.get('run') == self.run and settings.get('abort'):
                self.log('delayed_owner_abandoned_by_test')
                self.close()
                return
            if settings.get('run') == self.run and settings.get('release'):
                self.log('delayed_commit_released')
                try:
                    self.server.sendall(frame)
                except OSError:
                    self.close()
                return
            time.sleep(0.02)
        self.log('delayed_commit_not_released')
        self.close()

    def from_client(self):
        try:
            while True:
                header, payload = packet(self.client)
                command = payload[0] if payload else None
                sql = ''
                if command in [3, 22]:
                    sql = payload[1:].decode(errors='replace')
                elif command == 23 and len(payload) >= 5:
                    sql = self.prepared.get(struct.unpack('<I', payload[1:5])[0], '')
                self.last_command = command
                self.last_sql = sql
                normalized = sql.strip().upper()
                if sql:
                    self.log('command', command=command, sql=sql)
                owner = self.number == 1
                drop = owner and (
                    (self.mode == 'begin_loss' and normalized in ['BEGIN', 'START TRANSACTION'])
                    or (self.mode == 'early_sql_loss' and 'INSERT INTO CMS_MUTATIONS' in normalized)
                    or (self.mode == 'late_sql_loss' and command == 23 and 'INSERT INTO CMS_CONTENT_DOCUMENTS' in normalized)
                    or (self.mode == 'rollback_loss' and normalized == 'ROLLBACK')
                    or (self.mode == 'commit_not_delivered' and normalized == 'COMMIT')
                )
                if self.number == 2 and self.mode == 'observer_select_loss' and normalized.startswith('SELECT ACTOR,ACTION,PAYLOAD_HASH'):
                    drop = True
                if drop:
                    self.log('dropped_before_delivery', sql=sql)
                    self.close()
                    return
                if owner and self.mode == 'commit_delayed' and normalized == 'COMMIT':
                    self.delayed = True
                    self.log('commit_held_after_client_loss')
                    self.client.shutdown(socket.SHUT_RDWR)
                    self.client.close()
                    threading.Thread(target=self.delayed_commit, args=(header + payload,), daemon=True).start()
                    return
                self.server.sendall(header + payload)
        except (OSError, EOFError):
            if not self.delayed:
                self.close()

    def from_server(self):
        try:
            while True:
                header, payload = packet(self.server)
                if self.last_command == 22 and header[3] == 1 and payload[:1] == b'\0' and len(payload) >= 12:
                    self.prepared[struct.unpack('<I', payload[1:5])[0]] = self.last_sql
                if self.last_sql.strip().upper() == 'COMMIT' and payload[:1] == b'\0':
                    self.log('server_commit_ok')
                    if self.delayed or (self.number == 1 and self.mode in ['commit_ack_loss', 'observer_connect_loss', 'observer_select_loss']):
                        self.log('commit_ack_not_delivered')
                        self.close()
                        return
                self.client.sendall(header + payload)
        except (OSError, EOFError):
            self.close()

    def run_pair(self):
        self.log('connection')
        if self.number == 2 and self.mode == 'observer_connect_loss':
            self.log('observer_connect_refused')
            self.close()
            return
        if self.number == 1 and self.mode == 'malformed_handshake':
            self.client.sendall(b'\x05\x00\x00\x00wrong')
            self.log('malformed_handshake_sent')
            self.close()
            return
        try:
            self.server = socket.create_connection(('127.0.0.1', BACKEND), timeout=5)
            self.server.settimeout(None)
            header, payload = packet(self.server)
            self.client.sendall(header + payload)
            header, payload = packet(self.client)
            if len(payload) == 32 and int.from_bytes(payload[:4], 'little') & 0x0800:
                self.log('unexpected_tls_handshake')
                self.close()
                return
            self.server.sendall(header + payload)
            while True:
                header, payload = packet(self.server)
                self.client.sendall(header + payload)
                if payload[:1] == b'\0':
                    break
                if payload[:1] == b'\xff':
                    self.close()
                    return
                header, payload = packet(self.client)
                self.server.sendall(header + payload)
            threading.Thread(target=self.from_server, daemon=True).start()
            self.from_client()
        except (OSError, EOFError):
            self.close()


EVENTS.parent.mkdir(parents=True, exist_ok=True)
listener = socket.socket()
listener.setsockopt(socket.SOL_SOCKET, socket.SO_REUSEADDR, 1)
listener.bind(('127.0.0.1', PORT))
listener.listen(16)
while True:
    client, address = listener.accept()
    threading.Thread(target=Pair(client).run_pair, daemon=True).start()
