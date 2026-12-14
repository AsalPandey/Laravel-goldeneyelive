<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\CanonicalUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use JsonException;
use stdClass;

class McpController extends Controller
{
    private const PROTOCOL_VERSION = '2025-11-25';

    private const SERVER_INFO = [
        'name' => 'golden-eye-academy',
        'title' => 'Golden Eye Academy',
        'version' => '1.0.0',
    ];

    private const CAPABILITIES = ['tools' => ['listChanged' => false]];

    private const TOOL = 'get_academy_guide';

    public function card(): JsonResponse
    {
        $endpoint = CanonicalUrl::route('mcp.endpoint');

        return response()->json([
            '$schema' => 'https://static.modelcontextprotocol.io/schemas/mcp-server-card/v1.json',
            'version' => '1.0',
            'name' => self::SERVER_INFO['name'],
            'description' => 'Read the public guide to courses and enrollment at Golden Eye Academy in Pokhara, Nepal.',
            'endpoint' => $endpoint,
            'transport' => ['type' => 'streamable-http', 'endpoint' => $endpoint],
            'authentication' => ['required' => false, 'schemes' => []],
            ...$this->serverDetails(),
        ])->withHeaders([
            'Access-Control-Allow-Origin' => '*',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function handle(Request $request): JsonResponse|Response
    {
        $origin = $request->header('Origin');
        if ($origin !== null && $origin !== CanonicalUrl::to('/')) {
            return response()->noContent(403);
        }
        if (! $request->isJson()) {
            return response()->noContent(415);
        }
        if ($request->header('MCP-Protocol-Version', self::PROTOCOL_VERSION) !== self::PROTOCOL_VERSION) {
            return response()->noContent(400);
        }

        try {
            $message = json_decode($request->getContent(), flags: JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return $this->error(null, -32700, 'Parse error', 400);
        }

        if (! $message instanceof stdClass || ($message->jsonrpc ?? null) !== '2.0' || ! is_string($message->method ?? null)) {
            return $this->error(null, -32600, 'Invalid request', 400);
        }
        if (! property_exists($message, 'id')) {
            return response()->noContent(202);
        }
        $id = $message->id;
        if (! is_int($id) && ! is_string($id)) {
            return $this->error(null, -32600, 'Invalid request ID', 400);
        }
        if (property_exists($message, 'params') && ! $message->params instanceof stdClass) {
            return $this->error($id, -32602, 'Invalid parameters');
        }

        $result = match ($message->method) {
            'initialize' => $this->serverDetails(),
            'ping' => new stdClass,
            'tools/list' => ['tools' => [[
                'name' => self::TOOL,
                'description' => 'Get public course, enrollment, guidance and contact links for Golden Eye Academy.',
                'inputSchema' => ['type' => 'object', 'properties' => new stdClass, 'additionalProperties' => false],
                'annotations' => ['readOnlyHint' => true],
            ]]],
            'tools/call' => $this->callTool($message->params ?? new stdClass),
            default => null,
        };

        if ($result === null) {
            return $message->method === 'tools/call'
                ? $this->error($id, -32602, 'Unknown tool or invalid arguments')
                : $this->error($id, -32601, 'Method not found');
        }

        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'result' => $result]);
    }

    /** @return array{protocolVersion: string, serverInfo: array<string, string>, capabilities: array<string, mixed>} */
    private function serverDetails(): array
    {
        return [
            'protocolVersion' => self::PROTOCOL_VERSION,
            'serverInfo' => self::SERVER_INFO,
            'capabilities' => self::CAPABILITIES,
        ];
    }

    /** @return array{content: list<array{type: string, text: string}>}|null */
    private function callTool(stdClass $params): ?array
    {
        if (($params->name ?? null) !== self::TOOL) {
            return null;
        }
        if (property_exists($params, 'arguments') && (! $params->arguments instanceof stdClass || (array) $params->arguments !== [])) {
            return null;
        }

        return ['content' => [['type' => 'text', 'text' => view('site.academy-guide')->render()]]];
    }

    private function error(int|string|null $id, int $code, string $message, int $status = 200): JsonResponse
    {
        return response()->json(['jsonrpc' => '2.0', 'id' => $id, 'error' => compact('code', 'message')], $status);
    }
}
