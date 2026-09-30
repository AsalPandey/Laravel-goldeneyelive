<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use App\Rules\PublicMediaPath;
use App\Support\PublicCtaContract;

class NoticeRequest extends CMSRequest
{
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge(PublicCtaContract::normalizeNoticePayload($this->all()));
    }

    public function rules(): array
    {
        $imageLimit = SiteSetting::getValue('image_size_limit', 2048);

        return array_merge(parent::rules(), [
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
    }
}
