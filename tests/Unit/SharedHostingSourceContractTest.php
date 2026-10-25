<?php

namespace Tests\Unit;

use App\Services\CourseMutation;
use App\Services\ManagedCourseMedia;
use App\Support\CourseCallerContext;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

final class SharedHostingSourceContractTest extends TestCase
{
    public function test_reviewed_native_graph_cannot_silently_gain_framework_callbacks_or_reconnect_paths(): void
    {
        $root = dirname(__DIR__, 2);
        foreach (['app/Services/CourseMutation.php', 'app/Services/ManagedCourseMedia.php', 'app/Support/CourseCallerContext.php', 'app/Support/NativeMutationBoundary.php', 'app/Support/SharedHostingConnectionProfile.php', 'app/Support/BrandingFieldCatalogue.php'] as $path) {
            $source = file_get_contents($root.'/'.$path);
            foreach (['Illuminate\\Support\\Facades', 'app(', 'resolve(', 'report(', 'logger(', 'dispatch(', 'call_user_func', '->transaction(', '->setPdo(', '->reconnect(', 'gc_collect_cycles(', 'new Reflection', 'new Fiber', 'register_shutdown_function(', 'afterCommit(', 'afterRollBack('] as $forbidden) {
                $this->assertStringNotContainsString($forbidden, $source, $path.' needs a new isolation review before admitting '.$forbidden);
            }
            $this->assertStringContainsString('final ', $source);
        }
        $profile = file_get_contents($root.'/app/Support/SharedHostingConnectionProfile.php');
        $this->assertSame(1, substr_count($profile, 'new PDO('));
        $this->assertStringNotContainsString('PDOStatement::class', $profile);
    }

    public function test_mutation_and_media_capabilities_keep_the_reviewed_finite_public_surface(): void
    {
        $surfaces = [
            CourseMutation::class => ['__construct', 'profileIdentity', 'completedReceipt', 'replayCandidate', 'save', 'delete', 'toggle', 'syncFaqs', 'saveFaq', 'syncFaqCourses', 'deleteFaq', 'saveBlog', 'deleteBlog', 'toggleBlog', 'syncCourseBlogs', 'saveCategory', 'deleteCategory', 'toggleCategory', 'saveTeacher', 'deleteTeacher', 'toggleTeacher', 'saveTestimonial', 'deleteTestimonial', 'toggleTestimonial', 'saveNotice', 'deleteNotice', 'toggleNotice', 'saveBranding', 'pendingCacheReceipts', 'acknowledgeCache', 'vault', 'vaultVersion'],
            ManagedCourseMedia::class => ['__construct', 'replayImage', 'stage', 'snapshot', 'heldFile', 'openHeldImage', 'collect', 'vaultSelection', 'vaultPreview'],
            CourseCallerContext::class => ['enroll', 'begin', 'commit', 'rollBack', 'borrow', 'save', 'delete', 'saveBlog', 'deleteBlog', 'saveCategory', 'deleteCategory', 'saveTeacher', 'deleteTeacher', 'saveTestimonial', 'deleteTestimonial', 'saveNotice', 'deleteNotice', 'saveBranding', 'releaseAfterDisposition', 'disposeConnection', 'vault'],
        ];
        foreach ($surfaces as $class => $expected) {
            $reflection = new ReflectionClass($class);
            $this->assertTrue($reflection->isFinal());
            $methods = array_map(static fn (ReflectionMethod $method): string => $method->getName(), $reflection->getMethods(ReflectionMethod::IS_PUBLIC));
            sort($methods);
            sort($expected);
            $this->assertSame($expected, $methods, $class.' public capabilities changed and require a fresh review.');
            foreach ($reflection->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                foreach ($method->getParameters() as $parameter) {
                    $this->assertNotContains((string) $parameter->getType(), ['callable', 'Closure', 'mixed'], $class.' cannot admit arbitrary executable work.');
                }
            }
        }
    }

    public function test_application_finalizer_and_global_handler_inventory_requires_explicit_review_when_changed(): void
    {
        $root = dirname(__DIR__, 2);
        $actual = [];
        foreach (['app', 'bootstrap', 'config', 'routes'] as $directory) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root.'/'.$directory, \FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                if ($file->getExtension() !== 'php' || str_contains(str_replace('\\', '/', $file->getPathname()), '/bootstrap/cache/')) {
                    continue;
                }
                foreach (token_get_all(file_get_contents($file->getPathname())) as $token) {
                    if (! is_array($token) || ! in_array($token[0], [T_STRING, T_NAME_FULLY_QUALIFIED], true)) {
                        continue;
                    }
                    $name = strtolower(ltrim($token[1], '\\'));
                    if (in_array($name, ['__destruct', 'register_shutdown_function', 'gc_collect_cycles', 'set_error_handler', 'fiber'], true)) {
                        $path = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
                        $actual[$path][] = $name;
                    }
                }
            }
        }
        foreach ($actual as &$names) {
            sort($names);
        }
        unset($names);
        ksort($actual);
        $this->assertSame(['app/Support/NativeMutationBoundary.php' => ['fiber', 'set_error_handler']], $actual, 'A new application finalizer or global handler requires a source/lifetime isolation review.');
    }
}
