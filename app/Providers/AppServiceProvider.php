<?php

namespace App\Providers;

use App\Services\ManagedCourseMedia;
use App\Support\QueueListenCommand;
use App\Support\QueueWorkCommand;
use App\Support\ReleaseContainment;
use App\Support\SharedHostingConnectionProfile;
use App\Support\UploadTransactionMySqlConnection;
use App\Support\UploadTransactionMySqlConnector;
use App\Support\UploadTransactionSafety;
use App\Support\UploadTransactionSqliteConnection;
use App\Support\UploadTransactionSqliteConnector;
use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Database\Connection;
use Illuminate\Database\Connectors\MySqlConnector;
use Illuminate\Database\Events\TransactionCommitting;
use Illuminate\Database\MySqlConnection;
use Illuminate\Queue\Console\ListenCommand;
use Illuminate\Queue\Console\WorkCommand;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use PDO;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(SharedHostingConnectionProfile::class, static fn ($app): SharedHostingConnectionProfile => SharedHostingConnectionProfile::fromConfiguration(
            $app['config']->get('database.connections.'.$app['config']->get('database.default')),
        ));
        $this->app->scoped(ManagedCourseMedia::class, static fn ($app): ManagedCourseMedia => new ManagedCourseMedia(
            $app->make(SharedHostingConnectionProfile::class), $app->storagePath('app/private/cms-managed'),
        ));
        $this->app->extend(WorkCommand::class, fn (): QueueWorkCommand => new QueueWorkCommand($this->app['queue.worker'], $this->app['cache.store']));
        $this->app->extend(ListenCommand::class, fn (): QueueListenCommand => new QueueListenCommand($this->app['queue.listener']));
        $this->app->bind('db.connector.sqlite', UploadTransactionSqliteConnector::class);
        Connection::resolverFor('sqlite', static fn (PDO|Closure $pdo, string $database, string $prefix, array $config): UploadTransactionSqliteConnection => new UploadTransactionSqliteConnection($pdo, $database, $prefix, $config));
        if ($this->app->make(ReleaseContainment::class)->enabled()) {
            $this->app->bind('db.connector.mysql', MySqlConnector::class);
            Connection::resolverFor('mysql', static fn (PDO|Closure $pdo, string $database, string $prefix, array $config): MySqlConnection => new MySqlConnection($pdo, $database, $prefix, $config));
        } else {
            $this->app->bind('db.connector.mysql', UploadTransactionMySqlConnector::class);
            Connection::resolverFor('mysql', static fn (PDO|Closure $pdo, string $database, string $prefix, array $config): UploadTransactionMySqlConnection => new UploadTransactionMySqlConnection($pdo, $database, $prefix, $config));
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        if (! $this->app->make(ReleaseContainment::class)->enabled()) {
            Event::listen(TransactionCommitting::class, function (TransactionCommitting $event): void {
                app(UploadTransactionSafety::class)->committing($event->connection);
            });
        }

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
