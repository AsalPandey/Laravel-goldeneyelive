<?php

namespace App\Http\Requests\Admin;

use App\Models\BlogPost;
use App\Models\SiteSetting;
use App\Rules\PublicMediaPath;
use App\Services\SlugRedirectService;
use Illuminate\Validation\Rule;

class BlogRequest extends CMSRequest
{
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        if ($this->has('slug') && is_string($this->input('slug'))) {
            $slug = trim($this->input('slug'));
            $this->merge([
                'slug' => $slug === '' ? null : $slug,
            ]);
        }
    }

    public function rules(): array
    {
        $imageLimit = SiteSetting::getImageSizeLimit();
        $blogId = $this->route('blog');

        if (is_object($blogId) && method_exists($blogId, 'getKey')) {
            $blogId = $blogId->getKey();
        }

        return array_merge(parent::rules(), [
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'aeo_summary' => ['nullable', 'string', 'max:300'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash:ascii',
                function (string $attribute, mixed $value, \Closure $fail) use ($blogId): void {
                    if (! is_string($value)) {
                        return;
                    }
                    $slug = $value;
                    if (filled($slug) && SlugRedirectService::hasConflict(BlogPost::class, $slug, $blogId ? (int) $blogId : null)) {
                        $fail('This URL slug has already been used by another article.');
                    }
                },
            ],
            'author' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', "max:{$imageLimit}"],
            'image_path' => ['exclude_if:remove_image,1', 'nullable', 'string', 'max:255', new PublicMediaPath],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date', 'after_or_equal:1970-01-01', 'before_or_equal:2038-01-18 23:59:59'],
            'courses_present' => ['sometimes', 'accepted'],
            'courses' => ['nullable', 'array'],
            'courses.*' => [
                'integer',
                'distinct',
                Rule::exists('courses', 'id')->where(function ($query) use ($blogId) {
                    $query->where(function ($courseQuery) use ($blogId) {
                        $courseQuery->where('status', 'active');

                        if ($blogId) {
                            $courseQuery->orWhereIn('id', function ($pivotQuery) use ($blogId) {
                                $pivotQuery->select('course_id')
                                    ->from('blog_course')
                                    ->where('blog_id', $blogId);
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
            'slug.alpha_dash' => 'The blog slug may only contain letters, numbers, dashes, and underscores.',
        ];
    }
}
