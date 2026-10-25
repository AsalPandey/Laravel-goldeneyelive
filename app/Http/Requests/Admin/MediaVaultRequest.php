<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use App\Services\CourseMutation;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MediaVaultRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return ($this->routeIs('admin.media.store') ? ($this->user()?->hasAnyRole(['Admin', 'Staff']) ?? false) : ($this->user()?->hasRole('Admin') ?? false))
            && (! filled($this->input('replace_path')) || $this->user()->hasRole('Admin'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        if (config('goldeneye.phase_iv_media_vault') !== true) {
            if ($this->routeIs('admin.branding.asset.purge')) {
                return [];
            }
            if ($this->routeIs('admin.branding.asset.destroy')) {
                return ['path' => ['required', 'string']];
            }

            return ['image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:'.SiteSetting::getImageSizeLimit()], 'replace_path' => ['nullable', 'string']];
        }
        $rules = ['mutation_id' => ['required', 'uuid'], 'mutation_scope' => ['required', 'in:'.CourseMutation::VaultScope]];
        if ($this->routeIs('admin.media.store', 'admin.branding.asset.store')) {
            return $rules + ['image' => ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'extensions:jpeg,jpg,png,gif,webp', 'max:'.SiteSetting::getImageSizeLimit()], 'replace_path' => ['nullable', 'string', 'max:512'], 'expected' => ['required_with:replace_path', 'nullable', 'regex:/\A[0-9a-f]{64}\z/']];
        }
        if ($this->routeIs('admin.branding.asset.destroy')) {
            return $rules + ['path' => ['required', 'string', 'max:512'], 'expected' => ['required', 'regex:/\A[0-9a-f]{64}\z/']];
        }

        return $rules + ['versions' => ['required', 'array', 'max:25'], 'versions.*' => ['required', 'regex:/\A[0-9a-f]{64}\z/']];
    }
}
