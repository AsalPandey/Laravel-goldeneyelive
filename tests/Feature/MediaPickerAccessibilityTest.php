<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class MediaPickerAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{bool}> */
    public static function vaultModes(): array
    {
        return ['legacy library' => [false], 'managed library' => [true]];
    }

    #[DataProvider('vaultModes')]
    public function test_shared_picker_is_a_named_native_dialog_with_unchanged_upload_contract(bool $managed): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        config(['goldeneye.phase_iv_media_vault' => $managed]);

        $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
        $document = new DOMDocument;
        $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);
        $dialogs = $xpath->query('//dialog[@id="mediaVaultModal"]');

        $this->assertSame(1, $dialogs->length);
        $dialog = $dialogs->item(0);
        $this->assertInstanceOf(DOMElement::class, $dialog);
        $this->assertFalse($dialog->hasAttribute('open'));
        $this->assertSame('true', $dialog->getAttribute('aria-modal'));
        foreach (['aria-labelledby', 'aria-describedby'] as $attribute) {
            $id = $dialog->getAttribute($attribute);
            $references = $xpath->query('//*[@id="'.$id.'"]');
            $this->assertSame(1, $references->length);
            $this->assertNotSame('', trim($references->item(0)->textContent));
        }

        $close = $xpath->query('.//button[@aria-label="Close media library"]', $dialog)->item(0);
        $this->assertInstanceOf(DOMElement::class, $close);
        $this->assertTrue($close->hasAttribute('autofocus'));
        $this->assertSame('button', $close->getAttribute('type'));
        $this->assertSame(1, $xpath->query('.//label[@for="mediaVaultUploadImage"]', $dialog)->length);
        $this->assertSame(1, $xpath->query('.//input[@id="mediaVaultUploadImage"][@name="image"][@type="file"]', $dialog)->length);

        $upload = $xpath->query('.//form[@id="mediaVaultUploadForm"]', $dialog)->item(0);
        $this->assertInstanceOf(DOMElement::class, $upload);
        $this->assertSame(route('admin.media.store'), $upload->getAttribute('action'));
        $this->assertSame('POST', $upload->getAttribute('method'));
        $this->assertSame('multipart/form-data', $upload->getAttribute('enctype'));
        $this->assertSame(1, $xpath->query('.//input[@name="_token"]', $upload)->length);
        $this->assertSame($managed ? 1 : 0, $xpath->query('.//input[@name="mutation_id"]', $upload)->length);
        $this->assertSame($managed ? 1 : 0, $xpath->query('.//input[@name="mutation_scope"][@value="media-vault/v1"]', $upload)->length);
    }

    public function test_student_dashboard_does_not_expose_the_shared_admin_picker(): void
    {
        $this->seed(RoleSeeder::class);
        $student = User::factory()->create();
        $student->assignRole('Student');

        $this->actingAs($student)->get(route('dashboard'))->assertOk()->assertDontSee('id="mediaVaultModal"', false);
    }

    public function test_delayed_close_events_do_not_close_a_reopened_or_replaced_picker(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin');
        $html = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->getContent();
        $document = new DOMDocument;
        $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $script = (new DOMXPath($document))->query('//script[contains(., "window.GoldenEyeMediaVault")]')->item(0)?->textContent;
        $this->assertNotNull($script);

        $process = new Process(['node', '-e', <<<'JS'
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(0, 'utf8');
const closeEvents = [];
const navigationListeners = [];
const makeModal = () => ({
    open: false,
    isConnected: true,
    listeners: {},
    classList: { add() {}, remove() {} },
    showModal() { this.open = true; },
    close() {
        this.open = false;
        closeEvents.push(() => this.listeners.close());
    },
    addEventListener(name, handler) { this.listeners[name] = handler; },
});
const makeOpener = () => ({ isConnected: true, focused: 0, focus() { this.focused++; } });
let modal = makeModal();
const document = {
    activeElement: makeOpener(),
    getElementById(id) { assert.equal(id, 'mediaVaultModal'); return modal; },
    addEventListener(name, handler) {
        if (name === 'livewire:navigating') navigationListeners.push(handler);
    },
};
const context = vm.createContext({ document });
context.window = context;
vm.runInContext(source, context);

const firstOpener = document.activeElement;
context.openMediaVaultDialog();
context.closeMediaVault();
assert.equal(firstOpener.focused, 1);
const secondOpener = document.activeElement = makeOpener();
context.openMediaVaultDialog();
const secondCallback = () => {};
context.GoldenEyeMediaVault.richTextSelectionCallback = secondCallback;
closeEvents.shift()();
assert.equal(modal.open, true, 'an old close event must not close the reopened dialog');
assert.equal(context.GoldenEyeMediaVault.richTextSelectionCallback, secondCallback);
assert.equal(context.GoldenEyeMediaVault.returnFocus, secondOpener);
assert.equal(secondOpener.focused, 0);

modal.close();
closeEvents.shift()();
assert.equal(context.GoldenEyeMediaVault.richTextSelectionCallback, null);
assert.equal(context.GoldenEyeMediaVault.returnFocus, null);
assert.equal(secondOpener.focused, 1, 'a current native close must still restore focus');

document.activeElement = makeOpener();
context.openMediaVaultDialog();
navigationListeners.shift()();
const detachedModal = modal;
detachedModal.isConnected = false;
modal = makeModal();
vm.runInContext(source, context);
const replacementOpener = document.activeElement = makeOpener();
context.openMediaVaultDialog();
const replacementCallback = () => {};
context.GoldenEyeMediaVault.richTextSelectionCallback = replacementCallback;
closeEvents.shift()();
assert.equal(modal.open, true, 'a detached dialog close must not affect the current dialog');
assert.equal(context.GoldenEyeMediaVault.richTextSelectionCallback, replacementCallback);
assert.equal(context.GoldenEyeMediaVault.returnFocus, replacementOpener);
assert.equal(replacementOpener.focused, 0);

detachedModal.isConnected = true;
detachedModal.listeners.close();
assert.equal(modal.open, true, 'a superseded connected dialog must not affect the current dialog');
assert.equal(context.GoldenEyeMediaVault.richTextSelectionCallback, replacementCallback);
console.log(JSON.stringify(['reopened', 'native close cleanup', 'detached', 'superseded']));
JS
        ], base_path());
        $process->setInput($script);
        $process->run();

        $this->assertTrue($process->isSuccessful(), $process->getErrorOutput().$process->getOutput());
        $this->assertSame(['reopened', 'native close cleanup', 'detached', 'superseded'], json_decode(trim($process->getOutput()), true));
    }
}
