<?php

namespace Tests\Feature;

use App\Models\Notice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class Ge0r3NoticeTriggerTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{0: string, 1: int, 2: int, 3: list<array<string, int|string>>, 4: list<int>, 5: array<string, mixed>}> */
    public static function triggers(): array
    {
        $load = ['type' => 'load'];
        $advance = fn (int $ms): array => ['type' => 'advance', 'ms' => $ms];
        $scroll = fn (int $percent): array => ['type' => 'scroll', 'percent' => $percent];
        $cases = ['immediate' => ['immediate', 60, 100, [$load, $advance(60000), $scroll(100)], [1, 1, 1], []]];
        foreach ([0, 1, 10, 60] as $delay) {
            $cases['delay '.$delay] = ['delay', $delay, 0, [$load, $advance(max(0, $delay * 1000 - 1)), $advance($delay === 0 ? 0 : 1), $scroll(100)], $delay === 0 ? [0, 1, 1, 1] : [0, 0, 1, 1], []];
        }
        foreach ([0, 1, 25, 80, 100] as $threshold) {
            $cases['scroll '.$threshold] = ['scroll', 0, $threshold, [$load, $scroll(max(0, $threshold - 1)), $scroll($threshold), $scroll(100)], $threshold === 0 ? [1, 1, 1, 1] : [0, 0, 1, 1], []];
        }
        $cases['80 is not 25'] = ['scroll', 10, 80, [$load, $scroll(25), $scroll(50), $scroll(79), $scroll(80)], [0, 0, 0, 0, 1], []];
        $cases['delay wins'] = ['delay_or_scroll', 10, 80, [$load, $advance(10000), $scroll(80)], [0, 1, 1], []];
        $cases['scroll wins'] = ['delay_or_scroll', 10, 80, [$load, $scroll(80), $advance(10000)], [0, 1, 1], []];
        $cases['both zero'] = ['delay_or_scroll', 0, 0, [$load, $advance(0), $scroll(0)], [1, 1, 1], []];
        $cases['short page'] = ['scroll', 10, 100, [$load], [1], ['documentHeight' => 500]];
        $cases['equal viewport'] = ['scroll', 10, 100, [$load], [1], ['documentHeight' => 1000]];
        $cases['resize reaches threshold'] = ['scroll', 10, 80, [$load, $scroll(50), ['type' => 'resize', 'documentHeight' => 1600, 'viewportHeight' => 1000]], [0, 0, 1], []];
        $cases['dynamic content uses current height'] = ['scroll', 10, 80, [$load, ['type' => 'scroll', 'percent' => 79, 'documentHeight' => 4000], $scroll(80)], [0, 0, 1], []];
        $cases['dismissed current version'] = ['immediate', 0, 0, [$load], [0], ['dismissedVersion' => 'v1']];
        $cases['new version eligible'] = ['immediate', 0, 0, [$load], [1], ['dismissedVersion' => 'v0']];
        $cases['dismissal expired'] = ['immediate', 0, 0, [$load], [1], ['dismissedVersion' => 'v1', 'dismissedAgeMs' => 43200000]];
        $cases['excluded'] = ['delay_or_scroll', 0, 0, [$load, $advance(0), $scroll(100)], [0, 0, 0], ['pathname' => '/join-now']];
        $cases['close prevents second trigger'] = ['delay_or_scroll', 1, 80, [$load, $scroll(80), ['type' => 'close'], $advance(1000)], [0, 1, 1, 1], []];
        $cases['missing delay uses server default'] = ['delay', 10, 25, [$load, $advance(9999), $advance(1)], [0, 0, 1], ['datasetOverrides' => ['delaySeconds' => null]]];
        $cases['invalid delay uses server default'] = ['delay', 10, 25, [$load, $advance(9999), $advance(1)], [0, 0, 1], ['datasetOverrides' => ['delaySeconds' => 'invalid']]];
        $cases['missing scroll uses server default'] = ['scroll', 10, 25, [$load, $scroll(24), $scroll(25)], [0, 0, 1], ['datasetOverrides' => ['scrollThreshold' => null]]];
        $cases['invalid scroll uses server default'] = ['scroll', 10, 25, [$load, $scroll(24), $scroll(25)], [0, 0, 1], ['datasetOverrides' => ['scrollThreshold' => 'invalid']]];

        return $cases;
    }

    #[DataProvider('triggers')]
    public function test_real_rendered_notice_script_obeys_trigger_contract(string $mode, int $delay, int $threshold, array $actions, array $counts, array $options): void
    {
        Notice::factory()->create(['trigger_mode' => $mode, 'delay_seconds' => $delay, 'scroll_threshold' => $threshold]);
        $html = $this->get(route('home'))->assertOk()->getContent();
        $process = new Process(['node', base_path('tests/notice-trigger-probe.mjs')], base_path());
        $process->setInput(json_encode(array_merge(['html' => $html, 'actions' => $actions], $options), JSON_THROW_ON_ERROR));
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame($counts, $result['counts']);
        if (in_array(['type' => 'close'], $actions, true)) {
            $this->assertStringStartsWith('v1|', $result['dismissal']);
        }
    }
}
