<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use App\Rules\PublicMediaPath;
use App\Services\CourseMutation;
use App\Support\PublicAsset;
use App\Support\PublicCtaContract;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NoticeRequest extends CMSRequest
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
            if (config('goldeneye.phase_iv_notices') === true && $this->input('mutation_scope') === CourseMutation::NoticeScope && is_string($identity) && Str::isUuid($identity)) {
                $this->nativeReplay = app(CourseMutation::class)->replayCandidate(strtolower($identity), 'user:'.$this->user()->getAuthIdentifier(), 'notice');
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

        $this->merge(PublicCtaContract::normalizeNoticePayload($this->all()));
    }

    public function rules(): array
    {
        $imageLimit = SiteSetting::getImageSizeLimit();

        $rules = array_merge(parent::rules(), [
            'mutation_id' => [Rule::requiredIf(config('goldeneye.phase_iv_notices') === true), 'nullable', 'uuid'],
            'mutation_scope' => [Rule::requiredIf(config('goldeneye.phase_iv_notices') === true), 'nullable', Rule::in([CourseMutation::NoticeScope])],
            'notice_revision' => ['sometimes', 'integer', 'min:0'],
            'title' => ['required', 'string', 'max:60'],
            'subtitle' => ['nullable', 'string', 'max:160'],
            'badge' => ['nullable', 'string', 'max:20'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', "max:{$imageLimit}"],
            'image_path' => ['exclude_if:remove_image,1', 'nullable', 'string', 'max:255', new PublicMediaPath],
            'remove_image' => ['nullable', 'boolean'],
            'link' => ['nullable', 'string', 'max:500', PublicCtaContract::publicUrlRule()],
            'button_text' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
            'display_type' => ['nullable', 'in:popup,bar,standard'],
            'is_urgent' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date', 'after_or_equal:1970-01-01', 'before_or_equal:2038-01-18 23:59:59'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at', 'before_or_equal:2038-01-18 23:59:59'],
            'trigger_mode' => ['nullable', 'string', 'in:immediate,delay,scroll,delay_or_scroll'],
            'delay_seconds' => ['nullable', 'integer', 'min:0', 'max:60'],
            'scroll_threshold' => ['nullable', 'integer', 'min:0', 'max:100'],
            'dismissal_hours' => ['nullable', 'integer', 'min:1', 'max:720'],
            'excluded_paths' => ['nullable', 'string', 'max:1000'],
            'reset_dismissal' => ['nullable', 'boolean'],
        ]);
        if (config('goldeneye.phase_iv_notices') === true) {
            foreach (['title', 'subtitle', 'badge', 'link', 'button_text', 'excluded_paths', 'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary'] as $field) {
                $rules[$field][] = static function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && PublicAsset::isManagedPath($value)) {
                        $fail('Please select managed images through the image field.');
                    }
                };
            }
        }

        return $rules;
    }
}
