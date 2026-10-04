import fs from 'node:fs';
import vm from 'node:vm';

// Execute the rendered application script with narrow DOM and virtual timer adapters.
// Trigger decisions stay in the application script, not in this fixture.

const input = JSON.parse(fs.readFileSync(0, 'utf8'));
const script = [...input.html.matchAll(/<script\b[^>]*>([\s\S]*?)<\/script>/g)]
    .map(match => match[1]).find(source => source.includes("const popup = document.getElementById('siteNoticePopup')"));
if (!script) throw new Error('Rendered Notice script missing');
const tag = input.html.match(/<div\b[^>]*id="siteNoticePopup"[^>]*>/)?.[0];
if (!tag) throw new Error('Rendered Notice popup missing');
const decode = value => value.replace(/&quot;/g, '"').replace(/&#039;/g, "'").replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>');
const dataset = Object.fromEntries([...tag.matchAll(/data-([\w-]+)="([^"]*)"/g)].map(([, key, value]) => [key.replace(/-([a-z])/g, (_, letter) => letter.toUpperCase()), decode(value)]));
Object.assign(dataset, input.datasetOverrides ?? {});
const eventTarget = () => {
    const listeners = new Map();
    return {
        addEventListener(type, callback) {
            const callbacks = listeners.get(type) ?? [];
            if (!callbacks.some(record => !record.removed && record.callback === callback)) {
                callbacks.push({callback, removed: false});
            }
            listeners.set(type, callbacks);
        },
        removeEventListener(type, callback) {
            const records = listeners.get(type) ?? [];
            for (const record of records) {
                if (record.callback === callback) record.removed = true;
            }
            listeners.set(type, records.filter(record => !record.removed));
        },
        dispatch(type) {
            for (const record of [...(listeners.get(type) ?? [])]) {
                if (!record.removed) record.callback();
            }
        },
    };
};
const windowEvents = eventTarget();
const popupEvents = eventTarget();
const documentEvents = eventTarget();
let clock = 1_800_000_000_000;
let shows = 0;
let nextTimer = 1;
const timers = new Map();
const storage = new Map();
const dismissedKey = 'popup_dismissed_' + dataset.noticeId;
if (input.dismissedVersion) storage.set(dismissedKey, input.dismissedVersion + '|' + (clock - (input.dismissedAgeMs ?? 0)));
const popup = {dataset, ...popupEvents};
const cta = {dataset: {}, href: '/join-now'};
const modal = {show: () => shows++, hide: () => popupEvents.dispatch('hidden.bs.modal')};
const window = {
    scrollY: 0, innerHeight: input.viewportHeight ?? 1000,
    location: {pathname: input.pathname ?? '/'},
    ...windowEvents,
    setTimeout: (callback, delay) => {const id = nextTimer++; timers.set(id, {at: clock + delay, callback}); return id;},
    clearTimeout: id => timers.delete(id),
    bootstrap: {Modal: {getOrCreateInstance: () => modal, getInstance: () => modal}},
};
const document = {
    documentElement: {scrollHeight: input.documentHeight ?? 2000},
    body: {dataset: {}},
    getElementById: id => id === 'siteNoticePopup' ? popup : id === 'siteNoticePopupCta' ? cta : null,
    ...documentEvents,
};
const localStorage = {getItem: key => storage.get(key) ?? null, setItem: (key, value) => storage.set(key, value)};
vm.runInNewContext(script, {window, document, bootstrap: window.bootstrap, localStorage,
    sessionStorage: {setItem: () => {}}, Date: {now: () => clock}, HTMLElement: class {}}, {timeout: 1000});
const counts = [];
for (const action of input.actions) {
    if (action.type === 'advance') {
        const end = clock + action.ms;
        while (true) {
            const pending = [...timers.entries()].filter(([, timer]) => timer.at <= end).sort((a, b) => a[1].at - b[1].at)[0];
            if (!pending) break;
            const [id, timer] = pending;
            timers.delete(id);
            clock = timer.at;
            timer.callback();
        }
        clock = end;
    } else if (action.type === 'scroll') {
        if (action.documentHeight !== undefined) document.documentElement.scrollHeight = action.documentHeight;
        window.scrollY = action.percent / 100 * Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
        windowEvents.dispatch('scroll');
    } else if (action.type === 'resize') {
        document.documentElement.scrollHeight = action.documentHeight;
        window.innerHeight = action.viewportHeight;
        windowEvents.dispatch('resize');
    } else if (action.type === 'close') {
        window.dismissSitePopup();
    } else {
        const target = action.target === 'popup' ? popupEvents : action.target === 'document' ? documentEvents : windowEvents;
        target.dispatch(action.type);
    }
    counts.push(shows);
}
process.stdout.write(JSON.stringify({counts, dataset, dismissal: storage.get(dismissedKey) ?? null}));
