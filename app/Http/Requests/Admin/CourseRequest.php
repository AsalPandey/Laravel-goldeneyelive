<?php

namespace App\Http\Requests\Admin;

use App\Models\Course;
use App\Models\SiteSetting;
use App\Rules\PublicMediaPath;
use App\Services\SlugRedirectService;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CourseRequest extends CMSRequest
{
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        if ($this->routeIs('admin.courses.store')) {
            $this->mergeIfMissing(['status' => 'inactive']);
        }

        if ($this->has('slug') && is_string($this->input('slug'))) {
            $this->merge([
                'slug' => Str::slug($this->input('slug')),
            ]);
        }
    }

    public function rules(): array
    {
        $imageLimit = SiteSetting::getImageSizeLimit();
        $courseId = $this->route('course');

        if (is_object($courseId) && method_exists($courseId, 'getKey')) {
            $courseId = $courseId->getKey();
        }

        return array_merge(parent::rules(), [
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'aeo_summary' => ['nullable', 'string', 'max:500'],
            'name' => ['required', 'string', 'max:255'],
            'badge_text' => ['nullable', 'string', 'max:50'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash:ascii',
                Rule::unique('courses', 'slug')->ignore($courseId),
                function (string $attribute, mixed $value, \Closure $fail) use ($courseId): void {
                    if (! is_string($value)) {
                        return;
                    }
                    $slug = $value;
                    if (SlugRedirectService::hasConflict(Course::class, $slug, $courseId ? (int) $courseId : null)) {
                        $fail('This URL slug has already been used by another course.');
                    }
                },
            ],
            'category_id' => ['required', 'integer', 'exists:course_categories,id'],
            'price' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:255'],
            'instructor' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(fn (): bool => blank($this->input('teacher_id'))),
            ],
            'teacher_id' => ['nullable', 'integer', 'exists:teachers,id'],
            'capacity' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'course_outline' => ['required', 'string'],
            'fit_note' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', "max:{$imageLimit}"],
            'photo_path' => ['nullable', 'string', 'max:255', new PublicMediaPath],
            'status' => ['required', 'in:active,inactive'],
            'is_featured' => ['nullable', 'boolean'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'faqs' => ['nullable', 'array'],
            'faqs.*' => [
                'integer',
                'distinct',
                Rule::exists('f_a_q_s', 'id')->where(function ($query) use ($courseId) {
                    $query->where(function ($subQuery) use ($courseId) {
                        $subQuery->where('status', 'active');
                        if ($courseId) {
                            $subQuery->orWhereIn('id', function ($pivotQuery) use ($courseId) {
                                $pivotQuery->select('faq_id')->from('course_faq')->where('course_id', $courseId);
                            });
                        }
                    });
                }),
            ],
        ]);
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a course name.',
            'slug.required' => 'Please enter a URL slug for this course.',
            'slug.alpha_dash' => 'The course slug may only contain letters, numbers, dashes, and underscores.',
            'slug.unique' => 'This course slug is already in use. Please choose a unique slug.',
            'category_id.required' => 'Please choose a course category before saving.',
            'category_id.exists' => 'The selected category no longer exists. Please choose another category.',
            'price.required' => 'Please enter the course fee or fee guidance.',
            'duration.required' => 'Please enter the course duration.',
            'instructor.required' => 'Please enter the instructor or teaching team.',
            'capacity.required' => 'Please enter the batch capacity.',
            'description.required' => 'Please add a course description.',
            'course_outline.required' => 'Please add the course outline or learning outcomes.',
        ];
    }
}
