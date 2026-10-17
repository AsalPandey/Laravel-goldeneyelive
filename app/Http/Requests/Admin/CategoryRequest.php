<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use App\Rules\PublicMediaPath;
use App\Services\CourseMutation;
use App\Support\PublicAsset;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends CMSRequest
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
            if (config('goldeneye.phase_iv_categories') === true && $this->input('mutation_scope') === CourseMutation::CategoryScope && is_string($identity) && Str::isUuid($identity)) {
                $this->nativeReplay = app(CourseMutation::class)->replayCandidate(strtolower($identity), 'user:'.$this->user()->getAuthIdentifier(), 'category');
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

        if ($this->has('slug') && is_string($this->input('slug'))) {
            $this->merge([
                'slug' => Str::slug($this->input('slug')),
            ]);
        }

        if ($this->has('order_priority') && blank($this->input('order_priority'))) {
            $this->merge([
                'order_priority' => 0,
            ]);
        }
    }

    public function rules(): array
    {
        $imageLimit = SiteSetting::getImageSizeLimit();
        $categoryId = $this->route('category');

        if (is_object($categoryId) && method_exists($categoryId, 'getKey')) {
            $categoryId = $categoryId->getKey();
        }

        $rules = array_merge(parent::rules(), [
            'mutation_id' => [Rule::requiredIf(config('goldeneye.phase_iv_categories') === true), 'nullable', 'uuid'],
            'mutation_scope' => [Rule::requiredIf(config('goldeneye.phase_iv_categories') === true), 'nullable', Rule::in([CourseMutation::CategoryScope])],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash:ascii',
                Rule::unique('course_categories', 'slug')->ignore($categoryId),
            ],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', "max:{$imageLimit}"],
            'image_path' => ['exclude_if:remove_image,1', 'nullable', 'string', 'max:255', new PublicMediaPath],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['required', 'in:active,inactive'],
            'order_priority' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
        if (config('goldeneye.phase_iv_categories') === true) {
            if ($this->replayReceipt() !== null) {
                array_pop($rules['slug']);
            }
            foreach (['name', 'description', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary'] as $field) {
                $rules[$field][] = static function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && PublicAsset::isManagedPath($value)) {
                        $fail('Please select managed images through the image field.');
                    }
                };
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a category name.',
            'slug.required' => 'Please enter a URL slug for this category.',
            'slug.alpha_dash' => 'The category slug may only contain letters, numbers, dashes, and underscores.',
            'slug.unique' => 'This category slug is already in use. Please choose a unique slug.',
            'status.required' => 'Please choose whether this category is active or inactive.',
            'status.in' => 'Category status must be active or inactive.',
            'order_priority.integer' => 'Order priority must be a whole number.',
        ];
    }
}
