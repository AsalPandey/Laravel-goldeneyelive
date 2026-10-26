<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FAQ;
use App\Models\Notice;
use App\Models\ServicePillar;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CmsFormAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, int> */
    private array $modelIds;

    protected function setUp(): void
    {
        parent::setUp();

        config(['goldeneye.release_containment' => true]);
        foreach (['courses', 'blog', 'categories', 'teachers', 'testimonials', 'notices', 'branding', 'media_vault'] as $flag) {
            config(['goldeneye.phase_iv_'.$flag => false]);
        }
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $this->actingAs($admin)->withoutVite();

        $category = CourseCategory::factory()->create();
        $teacher = Teacher::factory()->create();
        $course = Course::factory()->create([
            'category_id' => $category->id,
            'category' => $category->name,
            'category_slug' => $category->slug,
            'teacher_id' => $teacher->id,
            'instructor' => $teacher->name,
        ]);
        $faq = FAQ::factory()->create();
        $course->faqs()->sync([$faq->id]);
        $blog = BlogPost::factory()->published()->create();
        $course->blogs()->sync([$blog->id]);
        $testimonial = Testimonial::factory()->create(['course_id' => $course->id]);
        $notice = Notice::factory()->create();
        $servicePillar = ServicePillar::factory()->create();
        $this->modelIds = [
            'courses' => $course->id,
            'categories' => $category->id,
            'blog' => $blog->id,
            'teachers' => $teacher->id,
            'testimonials' => $testimonial->id,
            'notices' => $notice->id,
            'faq' => $faq->id,
            'service-pillars' => $servicePillar->id,
        ];
    }

    /** @return array<string, array{string, string}> */
    public static function cmsForms(): array
    {
        $forms = [];
        foreach (['courses', 'categories', 'blog', 'teachers', 'testimonials', 'notices', 'faq', 'service-pillars'] as $resource) {
            $forms[$resource.' create'] = [$resource, 'create'];
            $forms[$resource.' edit'] = [$resource, 'edit'];
        }
        $forms['branding'] = ['branding', 'index'];
        $forms['seo'] = ['seo', 'index'];

        return $forms;
    }

    #[DataProvider('cmsForms')]
    public function test_cms_forms_have_named_controls_and_unique_ids(string $resource, string $action): void
    {
        $parameters = $action === 'edit' ? [$this->modelIds[$resource]] : [];
        $response = $this->get(route('admin.'.$resource.'.'.$action, $parameters))->assertOk();
        $xpath = $this->xpath($response->getContent());
        $ids = [];
        foreach ($xpath->query('//*[@id]') as $element) {
            $id = $element->getAttribute('id');
            $this->assertNotContains($id, $ids, 'Duplicate rendered ID: '.$id);
            $ids[] = $id;
        }

        $main = $xpath->query('//*[@data-flux-main]')->item(0);
        $this->assertInstanceOf(DOMElement::class, $main);
        $controls = $xpath->query('.//input[not(@type="hidden") and not(@type="submit")] | .//select | .//textarea', $main);
        $this->assertGreaterThan(0, $controls->length);
        foreach ($controls as $control) {
            $this->assertInstanceOf(DOMElement::class, $control);
            $name = trim($control->getAttribute('aria-label'));
            foreach (preg_split('/\s+/', trim($control->getAttribute('aria-labelledby')), flags: PREG_SPLIT_NO_EMPTY) as $labelId) {
                foreach ($xpath->query('//*[@id="'.$labelId.'"]') as $label) {
                    $name .= trim($label->textContent);
                }
            }
            if ($control->hasAttribute('id')) {
                foreach ($xpath->query('//label[@for="'.$control->getAttribute('id').'"]') as $label) {
                    $name .= trim($label->textContent);
                }
            }
            foreach ($xpath->query('ancestor::label', $control) as $label) {
                $name .= trim($label->textContent);
            }
            $this->assertNotSame('', $name, 'Missing accessible name for '.$resource.' '.$action.' '.$control->tagName.' '.$control->getAttribute('name'));
        }

        foreach ($xpath->query('.//label[@for]', $main) as $label) {
            $this->assertSame(1, $xpath->query('//*[@id="'.$label->getAttribute('for').'"]')->length, 'Label must target exactly one rendered control.');
        }
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML('<?xml encoding="UTF-8">'.$html);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        return new DOMXPath($document);
    }
}
