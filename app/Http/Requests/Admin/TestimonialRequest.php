<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use App\Rules\PublicMediaPath;
use App\Services\CourseMutation;
use App\Support\PublicAsset;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TestimonialRequest extends CMSRequest
{
    /** @var ?array<string, mixed> */
    private ?array $nativeReplay = null;

    private bool $nativeReplayChecked = false;

    /** @return ?array<string, mixed> */
    public function replayReceipt(): ?array
    {
        if (! $this->nativeReplayChecked) {
            $this->nativeReplayChecked = true;
            $identity = $this->input('mutation_id');
            if (config('goldeneye.phase_iv_testimonials') === true && $this->input('mutation_scope') === CourseMutation::TestimonialScope && is_string($identity) && Str::isUuid($identity)) {
                $this->nativeReplay = app(CourseMutation::class)->replayCandidate(strtolower($identity), 'user:'.$this->user()->getAuthIdentifier(), 'testimonial');
            }
        }

        return $this->nativeReplay;
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        if (is_string($this->input('mutation_id'))) {
            $this->merge(['mutation_id' => strtolower($this->input('mutation_id'))]);
        }
    }

    public function rules(): array
    {
        $imageLimit = SiteSetting::getImageSizeLimit();
        $rules = parent::rules();
        unset(
            $rules['meta_title'],
            $rules['meta_description'],
            $rules['meta_keywords'],
            $rules['aeo_summary'],
        );

        $rules = array_merge($rules, [
            'mutation_id' => [Rule::requiredIf(config('goldeneye.phase_iv_testimonials') === true), 'nullable', 'uuid'],
            'mutation_scope' => [Rule::requiredIf(config('goldeneye.phase_iv_testimonials') === true), 'nullable', Rule::in([CourseMutation::TestimonialScope])],
            'testimonial_revision' => ['sometimes', 'integer', 'min:0'],
            'student_name' => ['required', 'string', 'max:255'],
            'course_name' => ['nullable', 'string', 'max:255'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'content' => ['required', 'string', 'max:10000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', "max:{$imageLimit}"],
            'photo_path' => ['exclude_if:remove_photo,1', 'nullable', 'string', 'max:255', new PublicMediaPath],
            'remove_photo' => ['nullable', 'boolean'],
            'status' => ['required', 'in:active,inactive'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
        if (config('goldeneye.phase_iv_testimonials') === true) {
            if ($this->replayReceipt() !== null) {
                $rules['course_id'] = array_slice($rules['course_id'], 0, 2);
            }
            foreach (['student_name', 'course_name', 'content'] as $field) {
                $rules[$field][] = static function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && PublicAsset::isManagedPath($value)) {
                        $fail('Please select managed photographs through the photo field.');
                    }
                };
            }
        }

        return $rules;
    }
}
