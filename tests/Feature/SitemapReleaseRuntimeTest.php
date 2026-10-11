<?php

namespace Tests\Feature;

use DOMDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapReleaseRuntimeTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_renders_a_valid_xml_declaration_under_the_selected_php_runtime(): void
    {
        $response = $this->get(route('sitemap'));

        $response->assertOk()->assertHeader('Content-Type', 'application/xml');
        $this->assertStringStartsWith('<?xml version="1.0" encoding="UTF-8"?>', $response->getContent());
        $xml = new DOMDocument;
        $this->assertTrue($xml->loadXML($response->getContent()));
        $this->assertGreaterThan(0, $xml->getElementsByTagName('url')->length);
    }
}
