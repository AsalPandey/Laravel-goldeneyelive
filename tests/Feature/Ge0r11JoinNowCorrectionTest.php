<?php

namespace Tests\Feature;

use App\Models\JoinNowQuery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class Ge0r11JoinNowCorrectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutExceptionHandling([ValidationException::class]);
    }

    public static function malformedFields(): array
    {
        $cases = [];
        foreach (['course', 'help_topic', 'full_name', 'firstName', 'lastName', 'phone', 'email', 'address', 'queries', 'goal', 'current_education_level', 'preferred_batch_time', 'preferred_course', 'selected_course'] as $field) {
            foreach ([['bad'], [], ['value' => ['bad']]] as $index => $value) {
                $cases[$field.' '.$index] = [$field, $value];
            }
        }

        return $cases;
    }

    #[DataProvider('malformedFields')]
    public function test_malformed_fields_are_rejected_without_creating_an_inquiry(string $field, array $value): void
    {
        Mail::fake();
        $response = $this->post(route('join-now-submit'), array_replace([
            'full_name' => 'Audit User', 'phone' => '9841234567',
        ], [$field => $value]));

        $this->assertDatabaseCount('join_now_queries', 0);
        $response->assertSessionHasErrors($field);
        Mail::assertNothingQueued();
    }

    public static function names(): array
    {
        return [
            'single' => ['Asha', 'Asha', null],
            'multiple' => ['  Asha Maya Sharma  ', 'Asha', 'Maya Sharma'],
            'Nepali' => ['आशा शर्मा', 'आशा', 'शर्मा'],
        ];
    }

    #[DataProvider('names')]
    public function test_valid_names_keep_supported_derivation(string $name, string $firstName, ?string $lastName): void
    {
        Mail::fake();
        $this->post(route('join-now-submit'), [
            'full_name' => $name, 'phone' => '+977 9841234567',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas(JoinNowQuery::class, [
            'firstName' => $firstName, 'lastName' => $lastName, 'phone' => '9841234567',
        ]);
    }

    public static function blankDefaults(): array
    {
        return ['absent' => [[]], 'null' => [['course' => null, 'help_topic' => null]],
            'blank' => [['course' => '', 'help_topic' => '']], 'whitespace' => [['course' => '  ', 'help_topic' => '  ']]];
    }

    #[DataProvider('blankDefaults')]
    public function test_supported_blank_values_keep_intended_defaults(array $overrides): void
    {
        Mail::fake();
        $this->post(route('join-now-submit'), array_replace([
            'full_name' => 'Audit User', 'phone' => '9841234567',
        ], $overrides))->assertSessionHasNoErrors();

        $this->assertDatabaseHas(JoinNowQuery::class, [
            'course' => 'Need help choosing a program', 'help_topic' => 'Choosing a course',
        ]);
    }

    public function test_nonblank_falsey_course_is_rejected_instead_of_defaulted(): void
    {
        Mail::fake();
        $this->post(route('join-now-submit'), [
            'full_name' => 'Audit User', 'phone' => '9841234567', 'course' => '0',
        ])->assertSessionHasErrors('course');

        $this->assertDatabaseCount('join_now_queries', 0);
    }
}
