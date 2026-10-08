<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class Ge0gMySqlSlugCollationTest extends TestCase
{
    use DatabaseTruncation;

    protected function beforeTruncatingDatabase(): void
    {
        self::$allTables = [];
    }

    protected function setUp(): void
    {
        if (($_SERVER['GE0G_RUNTIME'] ?? getenv('GE0G_RUNTIME')) !== '1') {
            $this->markTestSkipped('Requires the isolated GE-0G MySQL runtime.');
        }
        $this->assertSame('ge0g_owner', $_SERVER['DB_DATABASE'] ?? getenv('DB_DATABASE'));
        $this->assertSame('127.0.0.1', $_SERVER['DB_HOST'] ?? getenv('DB_HOST'));
        $this->assertSame('33067', (string) ($_SERVER['DB_PORT'] ?? getenv('DB_PORT')));
        parent::setUp();
    }

    public function test_native_case_accent_and_combined_history_collisions_choose_free_suffixes(): void
    {
        $existing = BlogPost::factory()->create(['slug' => 'CAFÉ-RUNTIME']);
        $this->assertTrue(BlogPost::where('slug', 'cafe-runtime')->exists());
        $this->assertSame('cafe-runtime-1', (new BlogPost)->generateUniqueSlug('cafe runtime'));
        $existing->getConnection()->table('slug_redirects')->insert(['old_slug' => 'CAFÉ-RUNTIME-1', 'redirectable_type' => $existing->getMorphClass(), 'redirectable_id' => $existing->id, 'created_at' => now(), 'updated_at' => now()]);
        $this->assertSame('cafe-runtime-2', (new BlogPost)->generateUniqueSlug('cafe runtime'));
        BlogPost::factory()->create(['slug' => 'cafe-runtime-2']);
        $this->assertSame('cafe-runtime-3', (new BlogPost)->generateUniqueSlug('cafe runtime'));
        $this->assertSame('CAFÉ-RUNTIME', $existing->fresh()->slug);
    }

    public static function byteBoundaries(): array
    {
        return ['ascii-255' => [str_repeat('x', 255)], 'transliteration-expansion' => [str_repeat('Æ', 255)], 'unicode-title' => [str_repeat('नयाँ समाचार ', 20)], 'nontransliterated' => [str_repeat('𐐀', 255)]];
    }

    #[DataProvider('byteBoundaries')]
    public function test_final_collision_slug_is_valid_utf8_within_255_bytes(string $title): void
    {
        $model = new BlogPost;
        $first = $model->generateUniqueSlug($title);
        BlogPost::factory()->create(['slug' => $first]);
        $second = $model->generateUniqueSlug($title);
        $this->assertNotSame($first, $second);
        $this->assertLessThanOrEqual(255, strlen($second));
        $this->assertSame(1, preg_match('//u', $second));
        BlogPost::factory()->create(['slug' => $second]);
        $this->assertDatabaseHas('blog_posts', ['slug' => $second]);
    }
}
