<?php

namespace Tests\Feature\Admin;

use App\Models\Notice;
use App\Models\User;
use App\Support\CmsDateTime;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GlobalNoticeReliabilityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'Admin']);
        Role::firstOrCreate(['name' => 'Staff']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('Admin');

        $this->staff = User::factory()->create();
        $this->staff->assignRole('Staff');
    }

    public function test_editing_queued_notice_preserves_live_winning_notice_publication_state(): void
    {
        // Bug 1 Reproduction & Fix:
        // Notice A is urgent and currently live.
        // Notice B is non-urgent and active (queued behind Notice A).
        $liveNoticeA = Notice::factory()->create([
            'title' => 'Winning Live Notice A',
            'status' => 'active',
            'display_type' => 'popup',
            'is_urgent' => true,
            'starts_at' => null,
            'expires_at' => null,
        ]);

        $queuedNoticeB = Notice::factory()->create([
            'title' => 'Queued Notice B',
            'status' => 'active',
            'display_type' => 'popup',
            'is_urgent' => false,
            'starts_at' => null,
            'expires_at' => null,
        ]);

        // Verify pre-edit state
        $indexResponse = $this->actingAs($this->admin)->get(route('admin.notices.index'));
        $indexResponse->assertOk();
        $this->assertSame('active', $liveNoticeA->fresh()->status);
        $this->assertSame('active', $queuedNoticeB->fresh()->status);

        // Edit ONLY Notice B's text/content while keeping its status active
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.notices.update', $queuedNoticeB), [
            'title' => 'Updated Queued Notice B Title',
            'subtitle' => 'Updated Subtitle for B',
            'status' => 'active',
            'display_type' => 'popup',
            'is_urgent' => false,
        ]);

        $updateResponse->assertRedirect(route('admin.notices.index'));

        // CRITICAL CHECK: Notice A must NOT have been deactivated
        $this->assertSame('active', $liveNoticeA->fresh()->status, 'Live Notice A was silently mutated to inactive!');
        $this->assertSame('active', $queuedNoticeB->fresh()->status);

        // Public site check: Live Notice A must still win and be visible; Queued Notice B must not displace it
        cache()->flush();
        $publicResponse = $this->get(route('home'));
        $publicResponse->assertOk()
            ->assertSee('Winning Live Notice A')
            ->assertDontSee('Updated Queued Notice B Title');
    }

    public function test_editing_live_notice_preserves_queued_notice_state(): void
    {
        $liveNoticeA = Notice::factory()->create([
            'title' => 'Live Urgent Notice',
            'status' => 'active',
            'display_type' => 'popup',
            'is_urgent' => true,
        ]);

        $queuedNoticeB = Notice::factory()->create([
            'title' => 'Queued Regular Notice',
            'status' => 'active',
            'display_type' => 'popup',
            'is_urgent' => false,
        ]);

        // Edit live Notice A
        $this->actingAs($this->admin)->put(route('admin.notices.update', $liveNoticeA), [
            'title' => 'Live Urgent Notice Revised',
            'status' => 'active',
            'display_type' => 'popup',
            'is_urgent' => true,
        ])->assertRedirect(route('admin.notices.index'));

        // Queued Notice B must still be active and queued
        $this->assertSame('active', $queuedNoticeB->fresh()->status);
        $this->assertSame('active', $liveNoticeA->fresh()->status);
    }

    public function test_explicit_activation_deactivates_competing_active_popup(): void
    {
        $currentPopup = Notice::factory()->create([
            'title' => 'Currently Active Popup',
            'status' => 'active',
            'display_type' => 'popup',
        ]);

        $inactivePopup = Notice::factory()->create([
            'title' => 'Draft Popup',
            'status' => 'inactive',
            'display_type' => 'popup',
        ]);

        // Explicit activation via update form: inactive -> active
        $this->actingAs($this->admin)->put(route('admin.notices.update', $inactivePopup), [
            'title' => 'Draft Popup Now Activated',
            'status' => 'active',
            'display_type' => 'popup',
        ])->assertRedirect(route('admin.notices.index'));

        $this->assertSame('active', $inactivePopup->fresh()->status);
        $this->assertSame('inactive', $currentPopup->fresh()->status);
    }

    public function test_resaving_notice_without_meaningful_public_change_preserves_display_version(): void
    {
        // Bug 2: Re-saving without public changes must not bump version
        $notice = Notice::factory()->create([
            'title' => 'Stable Notice',
            'subtitle' => 'Stable Subtitle',
            'badge' => 'OFFER',
            'status' => 'active',
            'display_type' => 'popup',
            'display_version' => 1,
            'delay_seconds' => 10,
            'scroll_threshold' => 25,
            'dismissal_hours' => 12,
            'excluded_paths' => '/join-now',
        ]);

        $this->actingAs($this->admin)->put(route('admin.notices.update', $notice), [
            'title' => 'Stable Notice',
            'subtitle' => 'Stable Subtitle',
            'badge' => 'OFFER',
            'status' => 'active',
            'display_type' => 'popup',
            'delay_seconds' => 15, // trigger settings only
            'scroll_threshold' => 30,
            'dismissal_hours' => 24,
            'excluded_paths' => '/join-now',
        ])->assertRedirect(route('admin.notices.index'));

        $this->assertSame(1, $notice->fresh()->display_version);
    }

    public function test_meaningful_public_content_edit_bumps_display_version(): void
    {
        $notice = Notice::factory()->create([
            'title' => 'Original Title',
            'subtitle' => 'Original Subtitle',
            'status' => 'active',
            'display_type' => 'popup',
            'display_version' => 1,
        ]);

        $this->actingAs($this->admin)->put(route('admin.notices.update', $notice), [
            'title' => 'Brand New Title That Matters',
            'subtitle' => 'Original Subtitle',
            'status' => 'active',
            'display_type' => 'popup',
        ])->assertRedirect(route('admin.notices.index'));

        $this->assertSame(2, $notice->fresh()->display_version);
    }

    public function test_reactivating_inactive_notice_bumps_display_version(): void
    {
        $notice = Notice::factory()->create([
            'title' => 'Seasonal Notice',
            'status' => 'inactive',
            'display_type' => 'popup',
            'display_version' => 1,
        ]);

        // Toggle activation
        $this->actingAs($this->admin)->patch(route('admin.notices.toggle', $notice))
            ->assertRedirect();

        $this->assertSame('active', $notice->fresh()->status);
        $this->assertSame(2, $notice->fresh()->display_version);
    }

    public function test_explicit_reset_dismissal_flag_bumps_display_version(): void
    {
        $notice = Notice::factory()->create([
            'title' => 'Unchanged Text',
            'status' => 'active',
            'display_type' => 'popup',
            'display_version' => 1,
        ]);

        $this->actingAs($this->admin)->put(route('admin.notices.update', $notice), [
            'title' => 'Unchanged Text',
            'status' => 'active',
            'display_type' => 'popup',
            'reset_dismissal' => '1',
        ])->assertRedirect(route('admin.notices.index'));

        $this->assertSame(2, $notice->fresh()->display_version);
    }

    public function test_trigger_configuration_validation_rules_and_boundaries(): void
    {
        // Out of bounds delay
        $response = $this->actingAs($this->admin)->post(route('admin.notices.store'), [
            'title' => 'Invalid Delay',
            'status' => 'inactive',
            'display_type' => 'popup',
            'delay_seconds' => 61,
        ]);
        $response->assertSessionHasErrors('delay_seconds');

        // Out of bounds scroll threshold
        $response = $this->actingAs($this->admin)->post(route('admin.notices.store'), [
            'title' => 'Invalid Scroll',
            'status' => 'inactive',
            'display_type' => 'popup',
            'scroll_threshold' => 101,
        ]);
        $response->assertSessionHasErrors('scroll_threshold');

        // Out of bounds dismissal hours
        $response = $this->actingAs($this->admin)->post(route('admin.notices.store'), [
            'title' => 'Invalid Dismissal',
            'status' => 'inactive',
            'display_type' => 'popup',
            'dismissal_hours' => 0,
        ]);
        $response->assertSessionHasErrors('dismissal_hours');

        // Invalid trigger mode
        $response = $this->actingAs($this->admin)->post(route('admin.notices.store'), [
            'title' => 'Invalid Mode',
            'status' => 'inactive',
            'display_type' => 'popup',
            'trigger_mode' => 'teleport',
        ]);
        $response->assertSessionHasErrors('trigger_mode');

        // Valid configuration
        $validResponse = $this->actingAs($this->admin)->post(route('admin.notices.store'), [
            'title' => 'Valid Configured Notice',
            'status' => 'inactive',
            'display_type' => 'popup',
            'trigger_mode' => 'delay_or_scroll',
            'delay_seconds' => 15,
            'scroll_threshold' => 40,
            'dismissal_hours' => 24,
            'excluded_paths' => '/join-now, /checkout',
        ]);
        $validResponse->assertRedirect(route('admin.notices.index'));

        $created = Notice::query()->where('title', 'Valid Configured Notice')->firstOrFail();
        $this->assertSame('delay_or_scroll', $created->trigger_mode);
        $this->assertSame(15, $created->delay_seconds);
        $this->assertSame(40, $created->scroll_threshold);
        $this->assertSame(24, $created->dismissal_hours);
        $this->assertSame(['/join-now', '/checkout'], $created->excludedPathsList());
    }

    public function test_public_homepage_renders_version_aware_and_trigger_attributes(): void
    {
        cache()->flush();

        $notice = Notice::factory()->create([
            'title' => 'Configured Public Notice',
            'status' => 'active',
            'display_type' => 'popup',
            'display_version' => 3,
            'trigger_mode' => 'delay',
            'delay_seconds' => 7,
            'scroll_threshold' => 35,
            'dismissal_hours' => 48,
            'excluded_paths' => '/join-now, /courses-all',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Configured Public Notice')
            ->assertSee('data-notice-version="v3"', false)
            ->assertSee('data-trigger-mode="delay"', false)
            ->assertSee('data-delay-seconds="7"', false)
            ->assertSee('data-scroll-threshold="35"', false)
            ->assertSee('data-dismissal-hours="48"', false)
            ->assertSee('data-excluded-paths="[&quot;\/join-now&quot;,&quot;\/courses-all&quot;]"', false)
            ->assertSee('popup_dismissed_', false)
            ->assertSee('dismissalHours * 60 * 60 * 1000', false);
    }

    public function test_preview_authorization_and_isolated_rendering(): void
    {
        $notice = Notice::factory()->create([
            'title' => 'Secret Upcoming Notice',
            'status' => 'inactive',
            'display_type' => 'popup',
        ]);

        // Guest access must be blocked
        $this->get(route('admin.notices.preview', $notice))
            ->assertRedirect(route('login'));

        // Staff access must be allowed
        $staffResponse = $this->actingAs($this->staff)->get(route('admin.notices.preview', $notice), ['Accept' => 'text/markdown']);
        $staffResponse->assertOk()
            ->assertViewIs('site.index')
            ->assertHeaderMissing('Link')
            ->assertDontSee('webmcp.js')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->assertSee('Staff preview:')
            ->assertSee('this content is not necessarily visible on the public website.')
            ->assertSee('Secret Upcoming Notice');

        // Admin access must be allowed
        $adminResponse = $this->actingAs($this->admin)->get(route('admin.notices.preview', $notice));
        $adminResponse->assertOk()
            ->assertSee('Secret Upcoming Notice');

        // Notice in database must remain inactive
        $this->assertSame('inactive', $notice->fresh()->status);
    }

    public function test_cms_index_displays_human_readable_trigger_and_dismissal_clarity(): void
    {
        $notice = Notice::factory()->create([
            'title' => 'Audited Notice for Clarity',
            'status' => 'active',
            'display_type' => 'popup',
            'trigger_mode' => 'delay_or_scroll',
            'delay_seconds' => 10,
            'scroll_threshold' => 25,
            'dismissal_hours' => 12,
            'display_version' => 1,
            'excluded_paths' => '/join-now',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.notices.index'));

        $response->assertOk()
            ->assertSee('Audited Notice for Clarity')
            ->assertSee('Display:')
            ->assertSee('After 10s OR 25% scroll')
            ->assertSee('Dismissal:')
            ->assertSee('Suppressed for 12h after close (v1)')
            ->assertSee(route('admin.notices.preview', $notice->id))
            ->assertSee('Preview notice');
    }

    public function test_scheduling_uses_nepal_timezone_consistently(): void
    {
        // 2026-10-05 14:00 Nepal time
        $nepalTimeString = '2026-10-05T14:00';
        $utcExpected = CarbonImmutable::parse('2026-10-05 14:00', CmsDateTime::DISPLAY_TIMEZONE)
            ->setTimezone(CmsDateTime::STORAGE_TIMEZONE);

        $this->actingAs($this->admin)->post(route('admin.notices.store'), [
            'title' => 'Nepal Scheduled Notice',
            'status' => 'active',
            'display_type' => 'popup',
            'starts_at' => $nepalTimeString,
        ])->assertRedirect(route('admin.notices.index'));

        $notice = Notice::query()->where('title', 'Nepal Scheduled Notice')->firstOrFail();

        // Stored in UTC
        $this->assertSame($utcExpected->toDateTimeString(), $notice->starts_at->toDateTimeString());

        // Displayed in Nepal time
        $this->assertSame('Oct 05, 2026 14:00', CmsDateTime::forStaffDisplay($notice->starts_at));
    }
}
