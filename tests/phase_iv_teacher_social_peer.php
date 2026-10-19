<?php

use App\Models\Teacher;
use App\Support\PublicCacheDependencies;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
$gate = $argv[1];
$input = json_decode(file_get_contents($gate.'.json'), true, flags: JSON_THROW_ON_ERROR);
if (getenv('GE_PHASE_IV_OWNED_DATABASE') !== 'phase_iv_a' || DB::connection()->getDatabaseName() !== 'phase_iv_a') {
    throw new LogicException('Teacher social peers require the owned qualification database.');
}
config(['goldeneye.phase_iv_teachers' => false, 'goldeneye.release_containment' => $input['containment'] ?? true]);
$session = (int) DB::selectOne('SELECT CONNECTION_ID() AS id')->id;
$events = [];
$wait = static function (string $path): void {
    $deadline = microtime(true) + 20;
    while (! is_file($path) && microtime(true) < $deadline) {
        usleep(10000);
    }
    if (! is_file($path)) {
        throw new RuntimeException('Teacher social peer gate timed out.');
    }
};
$write = static function (string $suffix, array $data) use ($gate): void {
    file_put_contents($gate.$suffix.'.tmp', json_encode($data, JSON_THROW_ON_ERROR));
    rename($gate.$suffix.'.tmp', $gate.$suffix);
};
$result = ['session' => $session, 'pid' => getmypid(), 'started' => microtime(true)];
try {
    if ($input['operation'] === 'command') {
        DB::statement('SET SESSION innodb_lock_wait_timeout = '.(int) ($input['lock_timeout'] ?? 10));
        Cache::put(PublicCacheDependencies::AboutTeachers, 'preserve zero-clear cache');
        DB::connection()->beforeExecuting(function (string $query, array $bindings) use (&$events): void {
            if (str_starts_with($query, 'update `teachers`')) {
                $events[] = ['phase' => 'attempt', 'sql' => $query, 'bindings' => $bindings, 'time' => microtime(true)];
            }
        });
        $selected = false;
        DB::listen(function (QueryExecuted $event) use (&$selected, &$events, $write, $wait, $gate, $session): void {
            if (! $selected && str_starts_with($event->sql, 'select * from `teachers`') && str_contains($event->sql, 'order by `id`')) {
                $selected = true;
                $write('.selected', ['session' => $session, 'pid' => getmypid(), 'sql' => $event->sql, 'bindings' => $event->bindings, 'time' => microtime(true)]);
                $wait($gate.'.resume');
            }
            if (str_starts_with($event->sql, 'update `teachers`')) {
                $events[] = ['phase' => 'completed', 'sql' => $event->sql, 'bindings' => $event->bindings, 'time' => microtime(true)];
            }
        });
        $result['exit'] = $app->make(Kernel::class)->call('goldeneye:reconcile-teacher-social-links', ['--apply' => true]);
        $result['output'] = $app->make(Kernel::class)->output();
    } else {
        DB::beginTransaction();
        $teacher = Teacher::findOrFail($input['id']);
        if ($input['operation'] === 'delete') {
            $teacher->delete();
        } else {
            $teacher->update($input['attributes']);
        }
        $result['written'] = Teacher::find($input['id'])?->getRawOriginal();
        $write('.written', $result);
        $wait($gate.'.commit');
        DB::commit();
        $result['committed_at'] = microtime(true);
        $result['committed'] = Teacher::find($input['id'])?->getRawOriginal();
        $result['exit'] = 0;
    }
} catch (Throwable $error) {
    if (DB::connection()->transactionLevel() > 0) {
        DB::rollBack();
    }
    $result['exit'] = 1;
    $result['exception'] = $error::class;
    $result['message'] = $error->getMessage();
    $result['output'] = $app->make(Kernel::class)->output();
}
$result['events'] = $events;
$result['cache'] = Cache::get(PublicCacheDependencies::AboutTeachers);
$result['transaction_level'] = DB::connection()->transactionLevel();
$result['finished'] = microtime(true);
$write('.done', $result);
echo json_encode($result, JSON_THROW_ON_ERROR);
exit($result['exit']);
