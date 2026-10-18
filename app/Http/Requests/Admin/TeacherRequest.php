<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use App\Rules\PublicMediaPath;
use App\Services\CourseMutation;
use App\Support\PublicAsset;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeacherRequest extends CMSRequest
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
            if (config('goldeneye.phase_iv_teachers') === true && $this->input('mutation_scope') === CourseMutation::TeacherScope && is_string($identity) && Str::isUuid($identity)) {
                $this->nativeReplay = app(CourseMutation::class)->replayCandidate(strtolower($identity), 'user:'.$this->user()->getAuthIdentifier(), 'teacher');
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

        $rules = array_merge(parent::rules(), [
            'mutation_id' => [Rule::requiredIf(config('goldeneye.phase_iv_teachers') === true), 'nullable', 'uuid'],
            'mutation_scope' => [Rule::requiredIf(config('goldeneye.phase_iv_teachers') === true), 'nullable', Rule::in([CourseMutation::TeacherScope])],
            'teacher_revision' => ['sometimes', 'integer', 'min:0'],
            'name' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:10000'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', "max:{$imageLimit}"],
            'photo_path' => ['exclude_if:remove_photo,1', 'nullable', 'string', 'max:255', new PublicMediaPath],
            'remove_photo' => ['nullable', 'boolean'],
            'status' => ['required', 'in:active,inactive'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
        if (config('goldeneye.phase_iv_teachers') === true) {
            foreach (['name', 'designation', 'bio', 'facebook_url', 'linkedin_url', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary'] as $field) {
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
