(() => {
    const context = document.modelContext ?? navigator.modelContext;
    if (typeof context?.registerTool !== 'function') {
        return;
    }

    const { guide, home } = document.currentScript.dataset;

    async function register(name, description, path, mediaType) {
        await context.registerTool({
            name,
            description,
            inputSchema: { type: 'object', properties: {}, additionalProperties: false },
            annotations: { readOnlyHint: true },
            async execute(input = {}, { signal } = {}) {
                if (!input || typeof input !== 'object' || Array.isArray(input) || Object.keys(input).length) {
                    throw new TypeError('This tool takes no arguments.');
                }

                const response = await fetch(path, {
                    headers: { Accept: mediaType },
                    credentials: 'omit',
                    mode: 'same-origin',
                    redirect: 'error',
                    signal,
                });
                if (!response.ok || response.headers.get('Content-Type')?.split(';')[0] !== mediaType) {
                    throw new Error('The academy information is currently unavailable.');
                }

                return { content: [{ type: 'text', text: await response.text() }] };
            },
        });
    }

    register('get_academy_guide', 'Get Golden Eye Academy course, enrollment, guidance and contact links.', guide, 'text/plain')
        .catch(error => console.warn('Academy guide registration failed', error));
    register('get_academy_homepage', 'Read the academy overview and current featured classes with published durations and fees.', home, 'text/markdown')
        .catch(error => console.warn('Academy homepage registration failed', error));
})();
