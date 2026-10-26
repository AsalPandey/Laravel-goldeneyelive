<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class Ge0AuditCorrectionsTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string, mixed}> */
    public static function invalidSeoValues(): array
    {
        $cases = [];
        foreach (['meta_title', 'meta_keywords', 'meta_description', 'aeo_summary', 'site_name'] as $field) {
            foreach (['array' => ['bad'], 'nested' => ['value' => ['bad']], 'integer' => 123, 'boolean' => false] as $shape => $value) {
                $cases[$field.' '.$shape] = [$field, $value];
            }
        }

        return $cases;
    }

    #[DataProvider('invalidSeoValues')]
    public function test_invalid_seo_types_return_validation_errors_without_changing_settings(string $field, mixed $value): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        SiteSetting::create(['key' => $field, 'value' => 'Accepted value', 'type' => 'text']);
        $before = SiteSetting::query()->get()->toArray();
        $this->actingAs($admin)->postJson(route('admin.seo.update'), [$field => $value])
            ->assertUnprocessable()->assertJsonValidationErrors($field);
        $this->assertSame($before, SiteSetting::query()->get()->toArray());
    }

    public function test_valid_seo_text_keeps_normalization_and_optional_value_behavior(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        SiteSetting::create(['key' => 'site_name_suffix', 'value' => 'Preserved suffix', 'type' => 'text']);
        $this->actingAs($admin)->post(route('admin.seo.update'), [
            'meta_title' => 'GoldenEye Academy', 'meta_keywords' => '', 'meta_description' => null,
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('site_settings', ['key' => 'meta_title', 'value' => 'Golden Eye Academy']);
        $this->assertDatabaseHas('site_settings', ['key' => 'meta_keywords', 'value' => '']);
        $this->assertDatabaseHas('site_settings', ['key' => 'meta_description', 'value' => '']);
        $this->assertDatabaseHas('site_settings', ['key' => 'site_name_suffix', 'value' => 'Preserved suffix']);
    }

    public function test_invalid_seo_html_submission_renders_errors_and_retains_valid_draft_text(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        SiteSetting::create(['key' => 'meta_title', 'value' => 'Accepted title', 'type' => 'text']);
        $this->actingAs($admin)->from(route('admin.seo.index'))->post(route('admin.seo.update'), [
            'meta_title' => ['invalid-marker'], 'meta_description' => 'Retained unsaved description',
        ])->assertRedirect(route('admin.seo.index'))->assertSessionHasErrors('meta_title');
        $this->get(route('admin.seo.index'))->assertOk()->assertSee('Retained unsaved description')->assertDontSee('invalid-marker');
        $this->assertDatabaseHas('site_settings', ['key' => 'meta_title', 'value' => 'Accepted title']);
        $this->assertDatabaseCount('site_settings', 1);
    }

    /** @return array<string, array{string, string}> */
    public static function malformedPublicContexts(): array
    {
        $cases = [];
        foreach (['/about', '/join-now'] as $path) {
            foreach (['source_page', 'source_section', 'selected_course', 'audience_type', 'inquiry_intent'] as $field) {
                $cases[$path.' '.$field] = [$path, $field];
            }
        }
        $cases['course selection array'] = ['/join-now', 'course'];
        $cases['legacy slug selection array'] = ['/join-now', 'slug'];

        return $cases;
    }

    #[DataProvider('malformedPublicContexts')]
    public function test_malformed_public_query_context_renders_a_safe_fallback_without_mutation(string $path, string $field): void
    {
        SiteSetting::create(['key' => 'hero_title', 'value' => 'Accepted hero', 'type' => 'text']);
        $before = SiteSetting::query()->get()->toArray();
        $this->get($path.'?'.http_build_query([$field => ['invalid-marker' => ['nested']]]))->assertOk()->assertDontSee('invalid-marker');
        $this->assertDatabaseCount('join_now_queries', 0);
        $this->assertDatabaseCount('contacts', 0);
        $this->assertSame($before, SiteSetting::query()->get()->toArray());
    }

    public function test_valid_tracking_context_is_preserved_and_escaped(): void
    {
        $values = ['source_page' => '/for-parents', 'source_section' => 'parent <script>alert(1)</script>', 'selected_course' => '0', 'audience_type' => 'parent', 'inquiry_intent' => 'fees_and_timing'];
        $response = $this->get('/join-now?'.http_build_query($values))->assertOk();
        $xpath = $this->xpath($response->getContent());
        foreach ($values as $field => $expected) {
            $this->assertSame($expected, $xpath->query('//input[@type="hidden" and @name="'.$field.'"]')->item(0)?->getAttribute('value'));
        }
        $response->assertDontSee('<script>alert(1)</script>', false);
        $this->assertSame('selected', $xpath->query('//select[@name="help_topic"]/option[@value="Parent inquiry"]')->item(0)?->getAttribute('selected'));
    }

    public function test_validation_redirect_renders_when_old_text_inputs_have_invalid_array_shapes(): void
    {
        $fields = ['full_name', 'firstName', 'lastName', 'phone', 'email', 'address', 'goal', 'queries', 'current_education_level', 'course', 'selected_course', 'source_page', 'source_section', 'audience_type', 'inquiry_intent', 'lead_source', 'landing_page', 'cta_id'];
        $this->from(route('join-now'))->post(route('join-now-submit'), array_fill_keys($fields, ['invalid-marker']))
            ->assertRedirect(route('join-now'))->assertSessionHasErrors(['full_name', 'phone', 'course']);
        $this->get(route('join-now'))->assertOk()->assertDontSee('invalid-marker');
        $this->assertDatabaseCount('join_now_queries', 0);
    }

    public function test_valid_old_input_still_takes_precedence_over_query_context(): void
    {
        $this->withSession(['_old_input' => ['full_name' => 'Unsaved learner', 'selected_course' => 'retained-course', 'source_section' => 'retained-section']]);
        $xpath = $this->xpath($this->get('/join-now?selected_course=query-course&source_section=query-section')->assertOk()->getContent());
        $this->assertSame('Unsaved learner', $xpath->query('//input[@name="full_name"]')->item(0)?->getAttribute('value'));
        $this->assertSame('retained-course', $xpath->query('//input[@name="selected_course"]')->item(0)?->getAttribute('value'));
        $this->assertSame('retained-section', $xpath->query('//input[@name="source_section"]')->item(0)?->getAttribute('value'));
    }

    public function test_invalid_contact_submission_can_render_its_validation_redirect(): void
    {
        $this->from(route('contact'))->post(route('contact-submit'), [
            'name' => ['invalid-marker'], 'phone' => ['invalid-marker'], 'email' => ['invalid-marker'],
            'subject' => ['invalid-marker'], 'message' => ['invalid-marker'],
        ])->assertRedirect(route('contact'))->assertSessionHasErrors(['name', 'phone', 'email', 'subject', 'message']);
        $this->get(route('contact'))->assertOk()->assertDontSee('invalid-marker');
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_invalid_newsletter_email_does_not_break_the_shared_footer_on_redirect(): void
    {
        $this->from(route('about'))->post(route('newsletter'), ['email' => ['invalid-marker']])
            ->assertRedirect(route('about'))->assertSessionHasErrorsIn('newsletter', 'email');
        $this->get(route('about'))->assertOk()->assertDontSee('invalid-marker');
        $this->assertDatabaseCount('news_letters', 0);
    }

    private function xpath(string $html): DOMXPath
    {
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $dom->loadHTML($html);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        return new DOMXPath($dom);
    }
}
