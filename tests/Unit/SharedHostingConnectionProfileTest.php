<?php

namespace Tests\Unit;

use App\Support\NativeMutationBoundary;
use App\Support\SharedHostingConnectionProfile;
use InvalidArgumentException;
use PDO;
use PHPUnit\Framework\TestCase;

final class SharedHostingConnectionProfileTest extends TestCase
{
    public function test_exception_arguments_must_be_disabled_before_profile_admission(): void
    {
        $previous = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '0');
        try {
            $this->expectException(InvalidArgumentException::class);
            SharedHostingConnectionProfile::fromConfiguration(['driver' => 'sqlite', 'database' => ':memory:']);
        } finally {
            ini_set('zend.exception_ignore_args', $previous);
        }
    }

    public function test_native_sqlite_profile_uses_builtin_pdo_and_enforces_foreign_keys(): void
    {
        $previous = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        $file = tempnam(sys_get_temp_dir(), 'ge-profile-');
        try {
            $profile = SharedHostingConnectionProfile::fromConfiguration(['driver' => 'sqlite', 'database' => $file]);
            $state = NativeMutationBoundary::enter();
            try {
                $connection = $profile->open();
                $this->assertSame(PDO::class, $connection::class);
                $this->assertSame(1, $connection->query('PRAGMA foreign_keys')->fetchColumn());
                $connection = null;
            } finally {
                NativeMutationBoundary::leave($state);
            }
        } finally {
            unlink($file);
            ini_set('zend.exception_ignore_args', $previous);
        }
    }

    public function test_mysql_credentials_with_punctuation_are_separate_native_arguments_while_dsn_injection_rejects(): void
    {
        $previous = ini_get('zend.exception_ignore_args');
        ini_set('zend.exception_ignore_args', '1');
        $configuration = ['driver' => 'mysql', 'host' => '127.0.0.1', 'database' => 'phase_iv_a', 'username' => 'qualified_user', 'password' => 'valid;punctuation:password'];
        try {
            $first = SharedHostingConnectionProfile::fromConfiguration($configuration);
            $second = SharedHostingConnectionProfile::fromConfiguration(array_replace($configuration, ['password' => 'another;valid:password']));
            $this->assertSame($first->identity(), $second->identity());
            try {
                SharedHostingConnectionProfile::fromConfiguration(array_replace($configuration, ['prefix' => 'another_schema_']));
                $this->fail('A different table namespace must not silently use the unprefixed native plan.');
            } catch (InvalidArgumentException $exception) {
                $this->assertStringContainsString('table prefix', $exception->getMessage());
            }
            $this->expectException(InvalidArgumentException::class);
            SharedHostingConnectionProfile::fromConfiguration(array_replace($configuration, ['host' => '127.0.0.1;dbname=elsewhere']));
        } finally {
            ini_set('zend.exception_ignore_args', $previous);
        }
    }
}
