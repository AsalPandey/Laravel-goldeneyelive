<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\BrandingController;
use App\Support\BrandingFieldCatalogue;
use Tests\TestCase;

class Ge0rR2BrandingCatalogueParityTest extends TestCase
{
    public function test_frozen_ordered_field_definitions_and_public_aliases(): void
    {
        $expected = [
            'IMAGE_KEYS' => [11, '473aca824f1bb0bf6ecced325b8f8d00d5b0e6c6203180af351a5de4f587653c'],
            'REMOVABLE_IMAGE_KEYS' => [8, '14da418e0f2c769242320da10c10389eae5742193002a94e9ea6faee3ab05e25'],
            'TEXT_KEYS' => [141, '2dcd3ee41347dd0fd018cecac3fcdb3d6492ef2499c7c957d4bab895badb8f19'],
            'SENSITIVE_KEYS' => [10, 'e8b51eb291bd757fabc2a05c8514c6014f17b80ad4b3ae1461929d3cf958bf1a'],
        ];

        foreach ($expected as $name => [$count, $hash]) {
            $keys = constant(BrandingController::class.'::'.$name);
            $this->assertCount($count, $keys);
            $this->assertSame($hash, hash('sha256', json_encode($keys, JSON_THROW_ON_ERROR)));
            $this->assertSame($keys, constant(BrandingFieldCatalogue::class.'::'.$name));
        }
    }
}
