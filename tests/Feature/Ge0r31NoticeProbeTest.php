<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class Ge0r31NoticeProbeTest extends TestCase
{
    /** @return array<string, array{0: string}> */
    public static function targets(): array
    {
        return ['window' => ['window'], 'popup' => ['popup'], 'document' => ['document']];
    }

    /** @return array{counts: list<int>, dismissal: ?string} */
    private function probe(string $source, string $target): array
    {
        $html = '<div id="siteNoticePopup" data-notice-id="adapter"></div><script>'
            ."const popup = document.getElementById('siteNoticePopup');\n"
            .$source.'</script>';
        $process = new Process(['node', base_path('tests/notice-trigger-probe.mjs')], base_path());
        $process->setInput(json_encode(['html' => $html, 'actions' => [['type' => 'load', 'target' => $target]]], JSON_THROW_ON_ERROR));
        $process->mustRun();

        return json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
    }

    #[DataProvider('targets')]
    public function test_all_event_targets_dispatch_multiple_callbacks_in_registration_order(string $target): void
    {
        $source = <<<JS
            const first = () => {
                localStorage.setItem('popup_dismissed_adapter', 'first');
                bootstrap.Modal.getOrCreateInstance(popup).show();
            };
            const second = () => {
                localStorage.setItem('popup_dismissed_adapter', localStorage.getItem('popup_dismissed_adapter') + ',second');
                bootstrap.Modal.getOrCreateInstance(popup).show();
            };
            {$target}.addEventListener('load', first);
            {$target}.addEventListener('load', second);
            JS;
        $result = $this->probe($source, $target);
        $this->assertSame([2], $result['counts']);
        $this->assertSame('first,second', $result['dismissal']);
    }

    #[DataProvider('targets')]
    public function test_removing_a_listener_removes_only_the_matching_callback(string $target): void
    {
        $source = <<<JS
            const first = () => bootstrap.Modal.getOrCreateInstance(popup).show();
            const second = () => {
                localStorage.setItem('popup_dismissed_adapter', 'second');
                bootstrap.Modal.getOrCreateInstance(popup).show();
            };
            {$target}.addEventListener('load', first);
            {$target}.addEventListener('load', second);
            {$target}.removeEventListener('load', first);
            JS;
        $result = $this->probe($source, $target);
        $this->assertSame([1], $result['counts']);
        $this->assertSame('second', $result['dismissal']);
    }

    public function test_duplicate_registration_and_removal_during_dispatch_follow_listener_identity(): void
    {
        $source = <<<'JS'
            const second = () => bootstrap.Modal.getOrCreateInstance(popup).show();
            const first = () => {
                window.removeEventListener('load', second);
                bootstrap.Modal.getOrCreateInstance(popup).show();
            };
            window.addEventListener('load', first);
            window.addEventListener('load', first);
            window.addEventListener('load', second);
            window.removeEventListener('load', () => {});
            JS;
        $this->assertSame([1], $this->probe($source, 'window')['counts']);
    }
}
