<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class Ge0r32NoticeProbeTest extends TestCase
{
    /** @return array<string, array{string, string, list<int>, string}> */
    public static function cases(): array
    {
        $cases = [];
        foreach (['window', 'popup', 'document'] as $target) {
            foreach ([
                'ordered' => [[2, 4], 'first,second,first,second'],
                'remove-first' => [[1, 2], 'second,second'],
                'remove-second' => [[1, 2], 'first,first'],
                'duplicate' => [[1, 2], 'first,first'],
                'remove-during' => [[1, 2], 'first,first'],
                'add-during' => [[1, 3], 'first,first,second'],
                'same-callback-readd' => [[1, 3], 'first,first,second'],
            ] as $mode => [$counts, $order]) {
                $cases[$target.'-'.$mode] = [$target, $mode, $counts, $order];
            }
        }

        return $cases;
    }

    /** @param list<int> $counts */
    #[DataProvider('cases')]
    public function test_registration_records_match_browser_dispatch(string $target, string $mode, array $counts, string $order): void
    {
        $source = <<<JS
            const target = {$target};
            const mode = '{$mode}';
            let armed = true;
            const show = name => {
                const key = 'popup_dismissed_adapter';
                const previous = localStorage.getItem(key);
                localStorage.setItem(key, previous ? previous + ',' + name : name);
                bootstrap.Modal.getOrCreateInstance(popup).show();
            };
            const second = () => show('second');
            const first = () => {
                if (mode === 'remove-during') target.removeEventListener('load', second);
                if (armed && mode === 'same-callback-readd') {
                    target.removeEventListener('load', second);
                    target.addEventListener('load', second);
                }
                if (armed && mode === 'add-during') target.addEventListener('load', second);
                armed = false;
                show('first');
            };
            target.addEventListener('load', first);
            if (mode !== 'add-during' && mode !== 'duplicate') target.addEventListener('load', second);
            if (mode === 'duplicate') target.addEventListener('load', first);
            if (mode === 'remove-first') target.removeEventListener('load', first);
            if (mode === 'remove-second') target.removeEventListener('load', second);
            target.removeEventListener('load', () => {});
            JS;
        $html = '<div id="siteNoticePopup" data-notice-id="adapter"></div><script>'
            ."const popup = document.getElementById('siteNoticePopup');\n".$source.'</script>';
        $process = new Process(['node', base_path('tests/notice-trigger-probe.mjs')], base_path());
        $process->setInput(json_encode(['html' => $html, 'actions' => [
            ['type' => 'load', 'target' => $target], ['type' => 'load', 'target' => $target],
        ]], JSON_THROW_ON_ERROR));
        $process->mustRun();
        $result = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame($counts, $result['counts']);
        $this->assertSame($order, $result['dismissal']);
    }
}
