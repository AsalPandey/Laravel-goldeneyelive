<?php

namespace App\Providers;

use App\Support\UploadTransactionSafety;
use Carbon\CarbonImmutable;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        Event::listen(TransactionCommitting::class, function (TransactionCommitting $event): void {
            app(UploadTransactionSafety::class)->committing($event->connection);
        });

        Blade::directive('sanitize', function ($expression) {
            return "<?php echo \\App\\Support\\CmsContentSanitizer::html($expression); ?>";
        });

        Blade::directive('jsonld', function ($expression) {
            return "<?php if (\$__jsonLd = \\App\\Support\\CmsContentSanitizer::jsonLd($expression)): ?><script type=\"application/ld+json\"><?php echo \$__jsonLd; ?></script><?php endif; ?>";
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
