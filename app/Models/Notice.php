<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'subtitle', 'image', 'badge', 'link', 'button_text', 'status',
        'is_urgent', 'display_type', 'starts_at', 'expires_at',
        'display_version', 'trigger_mode', 'delay_seconds', 'scroll_threshold',
        'dismissal_hours', 'excluded_paths',
        'meta_title', 'meta_description', 'meta_keywords', 'aeo_summary', 'schema_markup',
    ];

    protected $casts = [
        'is_urgent' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'display_version' => 'integer',
        'delay_seconds' => 'integer',
        'scroll_threshold' => 'integer',
        'dismissal_hours' => 'integer',
    ];

    public function scopeCurrentlyEligible(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where(function (Builder $query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });
    }

    public function scopeInPublicPriority(Builder $query): Builder
    {
        return $query->orderByDesc('is_urgent')
            ->orderByRaw('CASE WHEN starts_at IS NOT NULL THEN 1 ELSE 0 END DESC')
            ->latest('starts_at')
            ->latest('updated_at')
            ->latest('id');
    }

    public function publicationState(): string
    {
        if ($this->status !== 'active') {
            return 'inactive';
        }

        if ($this->starts_at?->isFuture()) {
            return 'scheduled';
        }

        if ($this->expires_at?->isPast()) {
            return 'expired';
        }

        return 'live';
    }

    /**
     * @return array<int, string>
     */
    public function excludedPathsList(): array
    {
        $raw = $this->excluded_paths ?? '/join-now';
        $paths = preg_split('/[\r\n,]+/', (string) $raw) ?: [];

        return array_values(array_filter(array_map('trim', $paths)));
    }

    public function triggerSummary(): string
    {
        if ($this->display_type === 'bar') {
            return 'Top announcement bar';
        }

        $mode = $this->trigger_mode ?? 'delay_or_scroll';
        $delay = $this->delay_seconds ?? 10;
        $scroll = $this->scroll_threshold ?? 25;

        return match ($mode) {
            'immediate' => 'Immediate on page load',
            'delay' => "After {$delay}s delay",
            'scroll' => "After {$scroll}% page scroll",
            default => "After {$delay}s OR {$scroll}% scroll",
        };
    }

    public function dismissalSummary(): string
    {
        if ($this->display_type === 'bar') {
            return 'Suppressed for 12h after close';
        }

        $hours = $this->dismissal_hours ?? 12;
        $version = $this->display_version ?? 1;

        return "Suppressed for {$hours}h after close (v{$version})";
    }
}
