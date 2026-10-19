<?php

namespace App\Console\Commands;

use App\Models\Teacher;
use App\Services\CourseCacheInvalidation;
use App\Services\CourseMutation;
use App\Support\CourseCallerContext;
use App\Support\PublicCacheDependencies;
use App\Support\SharedHostingConnectionProfile;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;
use Throwable;

#[Signature('goldeneye:reconcile-teacher-social-links
    {--apply : Clear exact institutional URLs; the command is a dry run without this flag}
    {--backup-confirmed : Confirm a current database backup exists before a production apply}')]
#[Description('Safely remove known academy URLs from Teacher personal social fields.')]
class ReconcileTeacherSocialLinks extends Command
{
    private const FACEBOOK_URL = 'https://www.facebook.com/goldeneyeacademy';

    private const LINKEDIN_URL = 'https://www.linkedin.com/company/golden-eye-academy/';

    public function handle(): int
    {
        $apply = (bool) $this->option('apply');

        if ($apply && app()->environment('production') && ! $this->option('backup-confirmed')) {
            $this->error('Production apply refused: pass --backup-confirmed only after verifying a current database backup.');

            return self::FAILURE;
        }

        $selection = $this->compileReconciliation();
        $facebookMatches = count($selection['matches']['facebook_url']);
        $linkedinMatches = count($selection['matches']['linkedin_url']);

        $this->table(
            ['Teacher field', 'Exact institutional URL', 'Matches'],
            [
                ['facebook_url', self::FACEBOOK_URL, $facebookMatches],
                ['linkedin_url', self::LINKEDIN_URL, $linkedinMatches],
            ],
        );

        if (! $apply) {
            $this->info('Dry run complete. Re-run with --apply after reviewing the exact-match counts.');

            return self::SUCCESS;
        }

        if (config('goldeneye.phase_iv_teachers') === true) {
            return $this->applyNativeReconciliation($selection['plans'], $facebookMatches + $linkedinMatches);
        }

        if ($selection['plans'] === []) {
            $this->info('0 exact institutional Teacher social value(s) cleared.');

            return self::SUCCESS;
        }

        $cleared = DB::transaction(function () use ($selection): int {
            $facebookCleared = Teacher::query()
                ->whereIn('id', $selection['matches']['facebook_url'])
                ->whereRaw('HEX(facebook_url) = HEX(?)', [self::FACEBOOK_URL])
                ->update(['facebook_url' => null]);

            $linkedinCleared = Teacher::query()
                ->whereIn('id', $selection['matches']['linkedin_url'])
                ->whereRaw('HEX(linkedin_url) = HEX(?)', [self::LINKEDIN_URL])
                ->update(['linkedin_url' => null]);

            return $facebookCleared + $linkedinCleared;
        });

        if ($cleared > 0) {
            Cache::forget(PublicCacheDependencies::AboutTeachers);
        }
        $this->info($cleared.' exact institutional Teacher social value(s) cleared.');

        return self::SUCCESS;
    }

    /**
     * @return array{
     *     plans: list<array{id: int, receipt: string, attributes: array<string, int|null>}>,
     *     matches: array{facebook_url: list<int>, linkedin_url: list<int>}
     * }
     */
    private function compileReconciliation(): array
    {
        $plans = [];
        $matches = ['facebook_url' => [], 'linkedin_url' => []];
        foreach (Teacher::query()->where('facebook_url', self::FACEBOOK_URL)->orWhere('linkedin_url', self::LINKEDIN_URL)->orderBy('id')->get() as $teacher) {
            $attributes = [];
            foreach (['facebook_url' => self::FACEBOOK_URL, 'linkedin_url' => self::LINKEDIN_URL] as $field => $institutional) {
                if ($teacher->getRawOriginal($field) === $institutional) {
                    $attributes[$field] = null;
                    $matches[$field][] = (int) $teacher->getKey();
                }
            }
            if ($attributes === []) {
                continue;
            }
            $attributes['_expected_revision'] = (int) $teacher->getRawOriginal('content_revision');
            $plans[] = ['id' => (int) $teacher->getKey(), 'receipt' => (string) Str::uuid(), 'attributes' => $attributes];
        }

        return ['plans' => $plans, 'matches' => $matches];
    }

    /** @param list<array{id: int, receipt: string, attributes: array<string, int|null>}> $plans */
    private function applyNativeReconciliation(array $plans, int $cleared): int
    {
        if (DB::connection()->transactionLevel() !== 0) {
            throw new LogicException('Teacher reconciliation requires its own enrolled caller root.');
        }
        if ($plans === []) {
            $this->info('0 exact institutional Teacher social value(s) cleared.');

            return self::SUCCESS;
        }
        $profile = app(SharedHostingConnectionProfile::class);
        $mutation = app(CourseMutation::class);
        $connection = $profile->open();
        $context = CourseCallerContext::enroll($connection, $profile);
        try {
            $context->begin();
            foreach ($plans as $plan) {
                $context->saveTeacher($mutation, $plan['receipt'], 'command:reconcile-teacher-social-links', $plan['id'], $plan['attributes']);
            }
            $context->commit();
        } catch (Throwable $primary) {
            try {
                $context->disposeConnection($connection);
                $context->releaseAfterDisposition();
            } catch (Throwable $secondary) {
                $mutation->lastOutcome['secondary'] = $secondary::class.': '.$secondary->getMessage();
            }
            throw $primary;
        }
        $context->releaseAfterDisposition();
        $pending = app(CourseCacheInvalidation::class)->flush('teacher')['pending'];
        $this->info($cleared.' exact institutional Teacher social value(s) cleared.');
        if ($pending) {
            $this->warn('The public cache refresh is pending.');
        }

        return self::SUCCESS;
    }
}
