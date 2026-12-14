<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\SiteSetting;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class AgentDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://goldeneye.edu.np']);
    }

    public function test_homepage_advertises_discovery_links_and_only_serves_markdown_when_preferred(): void
    {
        Course::factory()->featured()->create([
            'name' => 'Spoken English',
            'slug' => 'spoken-english',
            'duration' => '8 weeks',
            'price' => 'Rs. 12,000',
        ]);
        Course::factory()->inactive()->create(['name' => 'Unpublished class']);

        $html = $this->get('/')->assertOk()->assertViewIs('site.index')->assertSee('Spoken English');
        $link = $html->headers->get('Link');
        $this->assertStringContainsString('<https://goldeneye.edu.np/llms.txt>; rel="describedby"; type="text/plain"', $link);
        $this->assertStringContainsString('<https://goldeneye.edu.np/>; rel="alternate"; type="text/markdown"', $link);
        $this->assertStringContainsString('<https://goldeneye.edu.np/.well-known/mcp/server-card.json>', $link);
        $this->assertContains('Accept', $html->getVary());

        foreach (['text/markdown', 'text/html;q=0.4, text/markdown;q=0.9', 'text/markdown; charset=UTF-8, */*;q=0.1'] as $accept) {
            $response = $this->get('/', ['Accept' => $accept])
                ->assertOk()
                ->assertHeader('Content-Type', 'text/markdown; charset=UTF-8')
                ->assertHeader('Link', $link)
                ->assertSee('# Golden Eye Academy', false)
                ->assertSee('[Spoken English](https://goldeneye.edu.np/courses/spoken-english)', false)
                ->assertSee('8 weeks · Rs. 12,000', false)
                ->assertDontSee('Unpublished class')
                ->assertDontSee('<script', false)
                ->assertDontSee('<html', false);
            $this->assertContains('Accept', $response->getVary());
        }

        foreach (['*/*', 'text/*', 'text/markdown;q=0', 'text/markdown;q=0.2, text/html', 'text/markdown-extra'] as $accept) {
            $this->get('/', ['Accept' => $accept])->assertOk()->assertViewIs('site.index');
        }
    }

    public function test_guide_uses_public_cms_content_and_canonical_links_only(): void
    {
        SiteSetting::insert([
            ['key' => 'home_meta_description', 'value' => "Learn <b>practical skills</b> in Pokhara.\n[Other](https://other.example)", 'type' => 'text'],
            ['key' => 'audience_parents_status', 'value' => 'inactive', 'type' => 'text'],
            ['key' => 'home_courses_status', 'value' => 'inactive', 'type' => 'text'],
            ['key' => 'site_phone', 'value' => '061-000001', 'type' => 'text'],
        ]);
        Course::factory()->create(['name' => 'Hidden homepage course']);

        $guide = $this->get('/llms.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('061-000001')
            ->assertDontSee('/for-parents')
            ->assertDontSee('/admin')
            ->assertDontSee('<b>', false)
            ->assertDontSee('[Other](', false)
            ->getContent();
        $this->assertMatchesRegularExpression('/^# Golden Eye Academy\R\R> Learn practical skills in Pokhara\./', $guide);
        foreach (['courses-all', 'catalogue', 'faq', 'about', 'contact', 'join-now', 'blog', 'for-students', 'sitemap.xml'] as $path) {
            $this->assertStringContainsString("](https://goldeneye.edu.np/{$path})", $guide);
        }

        $this->get('/', ['Accept' => 'text/markdown'])
            ->assertOk()
            ->assertDontSee('Hidden homepage course')
            ->assertDontSee('/for-parents');
    }

    public function test_robots_declares_content_use_and_preserves_restricted_paths(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSeeInOrder([
            'User-agent: *',
            'Allow: /',
            'Content-Signal: search=yes, ai-train=no',
            'Disallow: /admin',
            'Disallow: /login',
            'Sitemap: https://goldeneye.edu.np/sitemap.xml',
        ], false);
    }

    public function test_webmcp_registers_and_executes_read_only_tools_on_supported_browsers(): void
    {
        $dom = new DOMDocument;
        @$dom->loadHTML($this->get('/')->assertOk()->getContent());
        $scripts = (new DOMXPath($dom))->query('//script[contains(@src, "/site/js/webmcp.js") and @defer]');
        $this->assertCount(1, $scripts);
        $script = $scripts->item(0);
        $dataset = ['guide' => $script->getAttribute('data-guide'), 'home' => $script->getAttribute('data-home')];
        $this->assertSame(['guide' => '/llms.txt', 'home' => '/'], $dataset);

        $process = new Process(['node', '--input-type=module', '-e', <<<'JS'
            import { readFileSync } from 'node:fs';
            import { runInNewContext } from 'node:vm';
            import assert from 'node:assert/strict';

            const source = readFileSync('public/site/js/webmcp.js', 'utf8');
            const dataset = JSON.parse(readFileSync(0, 'utf8'));
            for (const api of ['document', 'navigator', null]) {
                const tools = [];
                const browser = {
                    document: { currentScript: { dataset } },
                    navigator: {},
                    fetch: async (path, options) => {
                        assert.equal(options.credentials, 'omit');
                        assert.equal(options.mode, 'same-origin');
                        const mediaType = path === '/' ? 'text/markdown' : 'text/plain';
                        assert.equal(options.headers.Accept, mediaType);
                        return new Response(path, { headers: { 'Content-Type': mediaType + '; charset=UTF-8' } });
                    },
                };
                if (api) {
                    browser[api].modelContext = { registerTool: tool => tools.push(tool) };
                }
                runInNewContext(source, browser);
                assert.deepEqual(tools.map(tool => tool.name), api ? ['get_academy_guide', 'get_academy_homepage'] : []);
                for (const tool of tools) {
                    assert.ok(tool.description);
                    assert.equal(tool.inputSchema.type, 'object');
                    assert.equal(tool.annotations.readOnlyHint, true);
                    const result = await tool.execute({});
                    assert.equal(result.content[0].text, tool.name === 'get_academy_guide' ? '/llms.txt' : '/');
                    await assert.rejects(tool.execute({ path: '/admin' }));
                }
            }
            JS], base_path());
        $process->setInput(json_encode($dataset, JSON_THROW_ON_ERROR));
        $process->run();
        $this->assertTrue($process->isSuccessful(), $process->getErrorOutput());
    }

    public function test_server_card_describes_an_operational_read_only_mcp_tool(): void
    {
        $card = $this->get('/.well-known/mcp/server-card.json')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertHeader('Access-Control-Allow-Origin', '*')
            ->assertHeaderMissing('Set-Cookie')
            ->assertJsonPath('version', '1.0')
            ->assertJsonPath('transport.type', 'streamable-http')
            ->assertJsonPath('transport.endpoint', 'https://goldeneye.edu.np/mcp')
            ->assertJsonPath('capabilities.tools.listChanged', false)
            ->json();

        $this->assertSame($card['name'], $card['serverInfo']['name']);
        $this->assertSame($card['endpoint'], $card['transport']['endpoint']);
        $this->getJson('/mcp')->assertMethodNotAllowed();
        $this->postJson($card['endpoint'], [
            'jsonrpc' => '2.0',
            'id' => 0,
            'method' => 'initialize',
            'params' => [
                'protocolVersion' => $card['protocolVersion'],
                'capabilities' => (object) [],
                'clientInfo' => ['name' => 'test', 'version' => '1.0.0'],
            ],
        ], ['Origin' => 'https://goldeneye.edu.np', 'Accept' => 'application/json, text/event-stream'])
            ->assertOk()
            ->assertHeaderMissing('Set-Cookie')
            ->assertJsonPath('id', 0)
            ->assertJsonPath('result.protocolVersion', $card['protocolVersion'])
            ->assertJsonPath('result.serverInfo', $card['serverInfo'])
            ->assertJsonPath('result.capabilities', $card['capabilities']);

        $this->withHeader('MCP-Protocol-Version', $card['protocolVersion']);
        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'method' => 'notifications/initialized'])->assertNoContent(202);
        $this->rpc('ping')->assertOk()->assertJsonPath('result', []);
        $tools = $this->rpc('tools/list')
            ->assertOk()
            ->assertJsonCount(1, 'result.tools')
            ->assertJsonPath('result.tools.0.annotations.readOnlyHint', true)
            ->assertJsonPath('result.tools.0.inputSchema.type', 'object')
            ->json('result.tools');
        $this->rpc('tools/call', ['name' => $tools[0]['name'], 'arguments' => (object) []])
            ->assertOk()
            ->assertJsonPath('id', 'request-1')
            ->assertJsonPath('result.content.0.type', 'text')
            ->assertJsonPath('result.content.0.text', $this->get('/llms.txt')->assertOk()->getContent());
    }

    public function test_mcp_rejects_cross_origin_requests_and_invalid_messages(): void
    {
        $this->postJson('/mcp', [], ['Origin' => 'https://other.example'])->assertForbidden();
        $this->postJson('/mcp', [], ['MCP-Protocol-Version' => 'unsupported'])->assertBadRequest();
        $this->post('/mcp')->assertStatus(415);
        $this->call('POST', '/mcp', [], [], [], ['CONTENT_TYPE' => 'application/json'], '{')
            ->assertBadRequest()->assertJsonPath('error.code', -32700);
        $this->postJson('/mcp', ['method' => 'tools/list'])->assertBadRequest()->assertJsonPath('error.code', -32600);
        $this->rpc('resources/list')->assertJsonPath('error.code', -32601);
        $this->rpc('tools/call', ['name' => 'unavailable'])->assertJsonPath('error.code', -32602);
        $this->rpc('tools/call', ['name' => 'get_academy_guide', 'arguments' => ['url' => '/admin']])
            ->assertJsonPath('error.code', -32602)->assertJsonMissingPath('result');
    }

    /** @param array<string, mixed> $params */
    private function rpc(string $method, array $params = []): TestResponse
    {
        return $this->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'method' => $method,
            'id' => 'request-1',
            'params' => (object) $params,
        ]);
    }
}
