# GE-0 — Integrity corrections and verification report

Date: 27 October 2026. Baseline: `4e1bc6cdafe121bfbb00bee185762d328b220aef`.

The five confirmed findings from the application-wide integrity audit have been corrected in the working tree. Focused regression, rendered-form checks, browser observations and two reproducible builds support the changes. **Final local correction verification: PASS.** Full-suite, native-lane, supplemental, export, preservation and cleanup checks are complete. Production qualification and historical coverage limits remain as stated below.

Evidence root (**E**): `C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0-audit-corrections-20261026/`. The original [original integrity audit](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/GE-0-A-H-INTEGRATED-APPLICATION-INTEGRITY-AUDIT.md>) is preserved. Its historical open-finding statements describe the audited baseline; this report records the later authorized corrections without rewriting that evidence.

## Corrections and resulting behavior

**GE0-01, P2 — Organization logo.** Organization JSON-LD now resolves its logo through the existing `BrandingPresentation::canonicalUrl` adapter. A saved managed Branding logo therefore uses the admitted, held image rather than the generic legacy fallback. The correction retains coherent public response projection, managed delivery authority and legacy/missing-image fallbacks. Maintained tests upload through the normal Media Vault endpoint, select the logo through Branding, inspect rendered schema and visible output, and stream the admitted bytes.

Final source review found an additional preview edge: canonicalization stripped the generated `preview=1` query from user-bound logo URLs on Course and Blog previews. Two new failing preview datasets reproduced it. The adapter now passes the generated managed URL's query to `CanonicalUrl::to`. Both preview cases deliver the expected bytes while authenticated and return 404 after logout; public logo URLs retain public audience behavior.

**GE0-02, P3 — malformed input.** SEO normalization now operates only on strings, allowing arrays, nested arrays and invalid scalar types to reach ordinary validation rather than an array-to-string exception. Optional public tracking/query values use a small string-only boundary with explicit fallbacks. Inquiry, contact and newsletter redisplay also reject malformed old-input shapes before Blade escaping or string operations. Valid string values, including `"0"`, remain intact and escaped.

The SEO view separately guards malformed flashed values so an invalid HTML submission can redirect back successfully. Valid unsaved sibling fields remain visible; accepted stored settings remain unchanged. Tests cover invalid request types, validation errors, safe public rendering, unchanged persisted state, valid normalization and old-input precedence. These changes do not broaden accepted request contracts or convert malformed arrays into saved strings.

**GE0-03, P3 — CMS accessible names.** Stable unique IDs and explicit label associations cover the observed Course, Category, Blog, Teacher, Testimonial, Notice, FAQ, Branding, shared SEO/media and Service Pillar controls. Group captions no longer masquerade as labels for unrelated controls. Upload fields retain keyboard access. Existing field names, form actions, CSRF handling, pre-existing IDs and editor bindings are preserved; source parity checks cover 19 edited Blade files.

Jodit's actual editable textbox now receives the associated visible label IDs, textbox role and multiline semantics. Clicking the label focuses the live editor; destruction removes the added listeners. This closes the gap between naming the source textarea and naming the control the user actually edits. The maintained rendered-DOM regression covers 18 create/edit/index pages, checks duplicate IDs, resolves explicit label targets and verifies accessible names.

**GE0-04, P3 — shared picker.** The picker uses a named native modal dialog with a named close button, focus entry, contained keyboard navigation, Escape closure and focus return. File selection preserves the existing form/preview contract. Asset actions have descriptive names, and keyboard focus reveals their overlay controls. Rich-text selection closes the dialog before restoring editor focus and selection.

Review also reproduced a delayed native `close` event clearing a reopened picker. The handler now requires the original dialog to be connected, current and closed before cleanup. A regression evaluates the actual rendered script in a Node VM and covers reopened, ordinary native-close, detached and superseded dialogs. This tests the asynchronous boundary rather than merely searching for source strings.

**GE0-05, P3 — compiled assets.** Locked-dependency Vite builds regenerated the committed manifest and application assets. Two successful passes produced identical outputs. CSS AST comparison confirms the four originally missing utilities plus the new accessibility utilities; no existing rule was removed or changed. The Jodit naming bridge is present in the bundled JavaScript. Vite transformed 433 modules; its existing over 500 KB chunk warning remains an optimization observation, not a build failure.

## Focused verification and build pins

Four new maintained PHPUnit classes add **68 cases / 2,606 assertions**:

| Coverage | Cases / assertions | Retained evidence under E |
|---|---:|---|
| Request/redisplay boundary |39 /194| `qualification/ge0c-full-final.xml`, `Ge0AuditCorrectionsTest` class result |
| Managed/legacy logo, including previews |7 /66| `logo-preview-final.xml` |
| Rendered CMS forms |18 /2,298| `labels/forms-final-complete.xml` |
| Picker semantics and close lifecycle |4 /48| `picker/picker-close-race-after.xml` |

The forms plus existing validation/editor regressions pass 25 cases /2,872 assertions. Existing analytics regression passes 6 /33. Pint and affected-source whitespace checks pass. Earlier combined backend files include unrelated bootstrap/runtime diagnostics; the table identifies the successful request class, not a claim that every earlier aggregate run was green.

One existing test file, [Phase9ProductionReadinessTest.php](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/tests/Feature/Phase9ProductionReadinessTest.php>), was updated for the authorized build refresh. All prior assertions remain; two absence assertions were added for the superseded application CSS/JS files. Its focused result is3 cases /40 assertions. No prior behavioral test was removed or weakened.

The normalized manifest remains383 bytes, SHA-256 `9ff0b73a9b23e4eef149751c1634d88730708a71b10e3d355f5aafffc05253b5`. Exact asset pins are:

| Asset | Bytes | SHA-256 |
|---|---:|---|
| `app-CZ5nh2oA.css` |299966| `90d3294da0b9932859d44831c88528049848df1262d5bb497ff70622e4e63979` |
| `app-DB1AQ3eA.js` |533961| `fffdfc48f49753d80cfff50e158d36084783526525fd998e955d908cff6acb0f` |
| unchanged editor `app-BC2rb0sg.css` |161368| `6373ca5bbbb0b3e634388a15eb25b5f22d62ba9e215360416c8a175d22b16733` |

`frontend-build.log`, `frontend-build-final.log`, `build-verification.json` and `readiness-artifact-final.xml` retain build and pin evidence.

## Browser observations and retained diagnostics

A disposable Windows PHP/SQLite browser fixture enabled all eight module flags with containment on. Desktop/mobile observations cover dialog naming, keyboard wrap, Escape, focus return, live-editor labels and label-click focus. Selecting an existing accepted legacy image, saving the Course, reloading and inspecting preview confirmed persistence. A legacy image was inserted into a rich-text draft and editor focus restored; that draft was deliberately not submitted. Mobile 390×844 showed no horizontal overflow; retained browser logs were empty.

Browser file upload could not complete because Chrome extension file-URL access was disabled. Permission was not expanded. Managed upload/admission and byte delivery are covered by automated HTTP tests; GUI upload completion is not claimed. The browser connector reports: “To enable file upload, open chrome://extensions, click Details under the ChatGPT browser extension, and enable "Allow access to file URLs." See [here](https://developers.openai.com/codex/app/chrome-extension#upload-files) for details.” No permission change was made for this task. Screenshots and state records are under `picker/`.

The first complete suite attempt is preserved as a diagnostic: 3,398 cases, 561 skips and three failures. Two failures arose because the disposable source export omitted newly generated untracked build assets; one detected the old asset pin. The export was corrected, pin assertions refreshed without removal, and all four final source copies verified against the same 796-path candidate. The two failing preview datasets and the picker race reproduction also remain alongside their passing corrections. Failed attempts are not counted as successful qualification.

## Final qualification, preservation and limits

**Final complete suite and identity comparison:**

**PASS:** 3,401 cases; 2,840 passed; 561 skipped; 29,363 assertions; zero failures/errors, exit0. All 68 new cases pass. Every one of the prior 3,333 identities retains its outcome. Two prior assertion counts increase: the unchanged editor source-scan test checks five additional source/test files (+5), and the refreshed build-pin case adds two obsolete-file checks (+2). No prior assertion count decreases. Raw evidence: `qualification/ge0c-full-final.xml`, its log/result, `full-assertion-delta-review.json` and `independent-ledger.json`. The complete suite finished before any maintained or supplemental native lane began.

**Forty maintained native lanes, exports and recount:**

**PASS:** all 40 maintained lanes; 1,051 successful executions and 1,037 unique identities, zero skips/failures/errors. Leaf identities, outcomes and assertion counts match the accepted H-COMP lane baselines exactly. Of the 561 full-suite skips, 464 identities match fresh native successes; the same 97 historical identities remain unmatched, with no new skipped identities. Native runtime is PHP 8.4.26 with qualified JPEG/PNG/GIF/WebP support and MariaDB 11.8.9. All three final databases have 37 InnoDB tables, READ-COMMITTED isolation, utf8mb4_unicode_ci and database-scoped application grants; Performance Schema SELECT is denied 1142. Ordinary/probe PFS remains OFF; frozen historical lanes use their separate ON fixture. `qualification/independent-ledger.json` records the raw recount.

**Twelve supplemental integration/logo cases and retained exports:**

**PASS:** 12 native cases / 485 assertions: five unchanged reviewer integration workflows and seven maintained logo/public-preview/fallback cases. These use the independent probe database and are reported separately from the 40 maintained lanes. Per-case integration observations, both raw JUnit/log/result sets and both SQL exports are retained. Supplemental and maintained native executions all begin after the final complete-suite result.

**Final source, defaults and evidence integrity:**

**PASS:** the 22,808-path baseline inventory has no unexplained change. The authorized source/view/build changes and one build-pin test adjustment are enumerated in `integrity-verification.json`; only the superseded generated CSS/JS files were removed. Four runtime copies match the 796-path final candidate; 122 installed dependency records match the locked workspace inputs. Both complete frozen service files are unchanged, preserving all 14 frozen method bodies. Real `.env`, configuration defaults, dependency manifests/locks, institutional artwork and historical reports/evidence are unchanged. The original audit SHA-256 remains `bc265634d5b377925511400f7a88f94a0b33e1a9fa076cb6f6486ec02a3c479d`. The ordinary 142,372,757-byte application log also retains its recorded pre-correction hash. HEAD remains the baseline commit with no staged changes; corrections are uncommitted working-tree changes.

**Runtime/browser cleanup and export verification:**

**PASS:** all 42 per-run native SQL exports and three final database exports were retained and hash-verified (45 total). Final full JUnit equals its live runtime copy. Source parity, database metadata and proxy transcripts were exported before shutdown. Exactly seven verified task-owned containers, two verified proxies and the private daemon were stopped; proxy termination was checked with bounded waits. Browser fixture PID 4368 was verified before stopping; port 18929 has no listener. Its final SQLite backup and hash remain under `picker/`. Root edit/preview tabs and the earlier child-owned test tab were closed; viewport override was reset and unrelated user tabs were untouched. No historical containers, images or evidence were deleted.

The intended preservation boundary remains eight opt-ins **OFF**, release containment **ON**, unchanged real environment, dependencies/lockfiles, frozen service files/methods, institutional artwork and historical evidence. Test/browser enablement is fixture-only. No production migration, data cleanup, deployment, commit, push or feature activation is part of this correction.

The 97 historically unqualified native identities remain disclosed at their original scope; this patch does not convert them into qualified successes. Production SMTP/OTP/inquiry delivery, live CAPTCHA, cron/queue operation, actual hosting PHP/database/filesystem/memory behavior and indexing/canonical deployment gates are separately unexecuted. Local tests do not establish production release readiness, actual OOM behavior, independent MySQL-server qualification or complete cross-browser/assistive-technology certification. All five recorded local findings are closed on this working tree; the separately listed production and historical coverage gates remain open.

The top-level test launcher uses `php artisan test --compact`; `--no-interaction` is omitted there because Collision forwards it to PHPUnit as an unsupported option. Migration/generator commands retain noninteractive flags. The exception is documented in `qualification/test-launcher-exception.json`.

The full production release-gate list in section 17 of the original audit still applies, including backup/restore, migration preflight, dependency-advisory review, provenance and named privileged accounts. No production gate was waived by this local correction.
