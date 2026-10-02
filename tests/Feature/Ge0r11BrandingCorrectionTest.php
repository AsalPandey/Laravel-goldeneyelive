<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class Ge0r11BrandingCorrectionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');
        SiteSetting::factory()->create(['key' => 'image_size_limit', 'value' => '4096']);
    }

    public static function invalidLimits(): array
    {
        return ['empty array' => [[]], 'nested array' => [[['4096']]], 'object shape' => [['value' => '4096']],
            'below minimum' => ['511'], 'above maximum' => ['10241'], 'exponent' => ['2e3'], 'decimal' => ['2048.0']];
    }

    #[DataProvider('invalidLimits')]
    public function test_invalid_limit_keeps_existing_setting(mixed $value): void
    {
        $this->assertSame(4096, SiteSetting::getImageSizeLimit());
        $response = $this->actingAs($this->admin)->post(route('admin.branding.update'), [
            'image_size_limit' => $value,
        ]);

        $this->assertDatabaseHas('site_settings', ['key' => 'image_size_limit', 'value' => '4096']);
        $response->assertSessionHasErrors('image_size_limit');
        $this->assertSame(4096, SiteSetting::getImageSizeLimit());
    }

    public static function supportedLimits(): array
    {
        return ['blank' => ['', 2048], 'whitespace' => ['  ', 2048], 'null' => [null, 2048],
            'minimum' => ['512', 512], 'maximum' => ['10240', 10240], 'normal' => ['4096', 4096]];
    }

    #[DataProvider('supportedLimits')]
    public function test_supported_limit_updates_already_cached_policy(mixed $value, int $expected): void
    {
        $this->assertSame(4096, SiteSetting::getImageSizeLimit());
        $this->actingAs($this->admin)->post(route('admin.branding.update'), [
            'image_size_limit' => $value,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('site_settings', ['key' => 'image_size_limit', 'value' => (string) $expected]);
        $this->assertSame($expected, SiteSetting::getImageSizeLimit());
    }
}
