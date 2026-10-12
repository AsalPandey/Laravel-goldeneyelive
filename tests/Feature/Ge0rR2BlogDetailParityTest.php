<?php

namespace Tests\Feature;

use App\Http\Controllers\Site\BlogController;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseCategory;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Mockery\MockInterface;
use Tests\TestCase;

class Ge0rR2BlogDetailParityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_and_preview_keep_identical_ordered_data_and_read_queries(): void
    {
        $this->travelTo(now()->startOfSecond());
        $post = BlogPost::factory()->create(['category' => 'Scholarships', 'published_at' => now()->subDays(10)]);
        $category = CourseCategory::factory()->create();
        $hiddenCategory = CourseCategory::factory()->create(['status' => 'inactive']);
        $courses = [];

        foreach ([['Zulu', false, 0], ['Beta', true, 2], ['Alpha', true, 2], ['First', true, 1], ['Last', false, 9]] as [$name, $featured, $order]) {
            $courses[] = Course::factory()->create(['name' => $name, 'category_id' => $category->id, 'is_featured' => $featured, 'display_order' => $order]);
        }

        $courses[] = Course::factory()->create(['status' => 'inactive', 'category_id' => $category->id, 'is_featured' => true, 'display_order' => -1]);
        $courses[] = Course::factory()->create(['category_id' => $hiddenCategory->id, 'is_featured' => true, 'display_order' => -2]);
        $post->courses()->attach(array_map(fn (Course $course): int => $course->id, $courses));
        $recent = [];

        foreach ([4, 2, 3, 1] as $days) {
            $recent[$days] = BlogPost::factory()->create(['published_at' => now()->subDays($days)]);
        }

        BlogPost::factory()->draft()->create();
        BlogPost::factory()->create(['published_at' => now()->addDay()]);
        DB::enableQueryLog();
        DB::flushQueryLog();
        $controller = app(BlogController::class);
        $view = $controller->show(Request::create('/blog/'.$post->slug), $post->slug);
        $publicQueries = DB::getQueryLog();
        $publicData = $view->getData();
        $this->assertSame('site.blog.show', $view->name());
        $this->assertCount(4, $publicQueries);
        $this->assertSame($post->id, $publicData['post']->id);
        $this->assertSame('Scholarships', $publicData['post']->category);
        $this->assertSame([$courses[3]->id, $courses[2]->id, $courses[1]->id], $publicData['relatedCourses']->modelKeys());
        $this->assertSame([$recent[1]->id, $recent[2]->id, $recent[3]->id], $publicData['recentPosts']->modelKeys());

        foreach ($publicData['relatedCourses'] as $course) {
            $this->assertTrue($course->relationLoaded('courseCategory'));
            $this->assertSame($category->id, $course->courseCategory->id);
        }

        $previewData = [];
        $this->mock(ResponseFactory::class, function (MockInterface $mock) use (&$previewData): void {
            $mock->shouldReceive('view')->once()->withArgs(function (string $name, array $data) use (&$previewData): bool {
                $this->assertSame('site.blog.show', $name);
                $previewData = $data;

                return true;
            })->andReturn(new Response('preview', 200));
        });
        DB::flushQueryLog();
        $response = $controller->preview($post);
        $previewQueries = DB::getQueryLog();
        $this->assertCount(3, $previewQueries);
        $normalize = fn (array $query): array => [$query['query'], DB::connection()->prepareBindings($query['bindings'])];
        $this->assertSame(array_map($normalize, array_slice($publicQueries, 1)), array_map($normalize, $previewQueries));
        $this->assertSame($post, $previewData['post']);
        $this->assertSame('Scholarships', $previewData['post']->category);
        $this->assertSame($publicData['relatedCourses']->modelKeys(), $previewData['relatedCourses']->modelKeys());
        $this->assertSame($publicData['recentPosts']->modelKeys(), $previewData['recentPosts']->modelKeys());
        $this->assertTrue($previewData['isPreview']);
        $this->assertSame(200, $response->status());
        $this->assertSame('noindex, nofollow, noarchive', $response->headers->get('X-Robots-Tag'));
    }
}
