# GOLDEN EYE ACADEMY — GE-0 / PHASE IV
# Slice G targeted correction: G-IR-01, G-IR-02 and G-IR-03

Local correction handoff dated 2026-10-24. This is implementation qualification, not independent acceptance or production authorization. Evidence directory: `storage/app/phase-iv-g-correction-20261024/` (abbreviated **E/** below). Every quoted count is recounted from raw JUnit; overlapping executions are kept separate from unique identities.

## 1. Exact Git baseline and ancestry

Starting HEAD was exactly `ce7e07952a5ae0425186e552bc528de1cb937738`, with sole parent `d8a2aec4e5382880b6b5345562cdc2303f770004`. Tracked and staged state were clean. Historical untracked reports and artwork were retained. `E/ancestry.json`, `initial-status.txt` and `baseline-head.tar` preserve that starting state. The prior independent review report SHA-256 remains `ead3f5a45ea662550cf718fbdb8c7b1b218b90eb97ade97355743d3be1ec64c2`.

The correction adds one local commit whose sole parent is the exact G candidate, not a rewritten A–F history. See section 19.

## 2. Independent review findings and correction scope

The authoritative fresh G review reproduced three P2 findings: inherited SiteSetting check-then-write overwrite; mixed institutional identity within a rendered response; and scheduler exclusion when Branding alone is enabled. Original findings, probe sources, raw logs and observations under `storage/app/phase-iv-g-independent-review-20261024/` remain unchanged. The implementation follows those concrete findings.

Exactly eight application paths and three additive PHPUnit files are validated:

- `app/Support/BrandingSettingBuilder.php`
- `app/Models/SiteSetting.php`
- `app/Support/BrandingPresentation.php`
- `app/Support/SocialImage.php`
- `bootstrap/app.php`
- `routes/console.php`
- `app/Support/BrandingResponseProjection.php`
- `app/Http/Middleware/CaptureBrandingResponse.php`
- `tests/Feature/SharedHostingBrandingCorrectionTest.php`
- `tests/Feature/SharedHostingBrandingCorrectionNativeTest.php`
- `tests/Feature/SharedHostingBrandingCorrectionBoundaryTest.php`

`SettingsServiceProvider` remains unchanged: its existing calls now converge on the request-aware `SiteSetting::publicValues()` gateway. No catalogue, form or view changes were necessary.

## 3. Original G-IR-01 RED evidence

The unchanged `FreshBrandingAdversarialTest::test_model_bulk_guard_cannot_overwrite_a_qualified_missing_key_creator` completed an actual guard SELECT, ran a separate qualified PHP process creating `hero_title`, then resumed inherited bulk UPDATE. Expected `QUALIFIED-WINNER`; observed `UNRECEIPTED-OVERWRITE`, with unchanged native document/revision/receipt. `E/original-reviewer-red-output/bulk-race.json`, the raw log and JUnit retain the exact counterexample. The public projection did not admit the unreceipted overwritten value.

Native maintained RED also demonstrated update/delete/increment/decrement/incrementEach/decrementEach races through OR predicates and `toBase()`, plus explicit-ID upsert collisions for list/scalar/expression updates. These use real separate PHP processes and database sessions under READ COMMITTED. Each captures the winning row, admitted document, receipt and public value. The original reviewer source SHA and baseline provenance are in `E/original-reviewer-executed-source.json`.

## 4. Atomic protected bulk-writer correction

`BrandingSettingBuilder` retains advisory rejection of existing managed targets, but correctness now resides in final DML. UPDATE and DELETE group every original predicate, including OR branches, and append an atomic `site_settings.key NOT IN (320 catalogue keys)` condition. Ordinary `beforeQuery` callbacks are consumed once on the original builder before cloning and guarding. The cloned write avoids contaminating later reads on a reused query. Numeric helpers converge on the guarded UPDATE.

Upsert checks incoming keys and existing explicit-ID targets, then compiles every duplicate-conflict assignment as a conditional expression based on the existing row's key. A newly managed row retains every existing column even if it appears after the advisory SELECT. Scalar values remain bound; expression/list values retain framework semantics; only trusted catalogue literals use the connection's SQL escaping. SQLite uses `excluded`, MariaDB uses `VALUES`, and configured MySQL upsert aliases are honored. Parent empty/uniqueBy behavior is preserved; the exact installed framework source is archived in `E/actual-framework-upsert.txt`.

Assignment-column leaves are checked case-insensitively (including qualified `site_settings.key`). Flat incoming row shape follows the framework's first-array-value rule, preventing uppercase `KEY` from skipping insertion guards. Existing explicit rejection of insertUsing/insertOrIgnoreUsing/updateFrom/truncate remains. The final SQL exclusion and duplicate-conflict conditions do not depend on a global transaction, privileged database feature or a second native owner. Arbitrary raw SQL is outside the inherited model-builder boundary; the existing trusted native owner remains authoritative.

## 5. Supported unowned SiteSetting preservation

Uncatalogued rows remain unowned. Tests preserve normal create/update/delete, explicit-ID and key-only upsert, quoted bound scalar and expression assignments, numeric helpers, base-builder operations and concurrent creation of a different unowned key. Existing protected broad targets still reject without altering rows/documents/receipts; a protected row appearing only after the advisory check is excluded atomically while the intended unowned operation proceeds. No unowned document, revision or receipt is invented. Catalogue value membership and removal policy are unchanged.

## 6. Original G-IR-02 RED evidence

The unchanged About probe observed document title `About Golden Eye Academy - IDENTITY-BEFORE ACADEMY-BEFORE` alongside `og:site_name` `IDENTITY-AFTER ACADEMY-AFTER` after one atomic two-key native commit between actual rendering stages. The unchanged homepage probe also mixed the old hero with the new brand from a single commit. Exact HTML and extracted identities are in `E/original-reviewer-red-output/` (`about-identity.html`, `about-identity.json` and the homepage evidence), with failure locations in `gc-original-reviewer-red.log`.

Maintained tests reproduce About/home cold, warmed and cache-invalidation-failing cases. They verify actual HTML, multiple nested view data, scalar helpers and the next HTTP request. They do not substitute status-only or controller-variable assertions.

## 7. Response-scoped Branding projection correction

The new web middleware installs a lazy `BrandingResponseProjection` on the actual public HTTP Request when Branding is ON, excludes admin paths and removes the attribute in `finally`, including render failures. There is no cross-request static value cache, mutable container singleton or transaction around the HTTP render. Without an active public scope, existing fresh/admin/native/CLI behavior remains.

The original admitted joined public read now returns its values plus IDs for admitted managed image paths. Before any values are exposed, the projection obtains existing native image snapshots/holds and verifies each payload path matches the joined read. A changed head restarts only this initial read capture, bounded to three attempts. Exhaustion throws before exposing mixed state. At most eleven distinct managed paths per attempt means at most 33 snapshot attempts; no qualified business write is retried. Holds from unsuccessful attempts retain their existing normal expiry and recovery/collection lifecycle.

## 8. Nested-view and image consistency

The existing composer, controllers, direct scalar/image-limit helpers, audience and sitemap consumers all reach the same request gateway. `BrandingPresentation` and `SocialImage` reuse captured holds rather than refreshing image heads mid-response. Metadata resolves bytes, MIME and dimensions through held authority. Admin authenticated preview logic and calls outside the active request preserve existing audience behavior.

Tests commit a replacement during actual layout composition, assert old held URLs and exact PNG metadata remain coherent in that response, successfully serve the old public hold, then verify the follow-up request sees the replacement. A second test inserts a qualified writer between the joined read and first hold, requiring coherent recapture. Exception cleanup, nested headers/navbar/footer, two atomic institutional-name fields, stale cache, pending invalidation and Branding OFF legacy cache behavior are covered. Existing escaping, Notice/marketing-popup and category composition remain untouched and qualified by the full/functional suites.

## 9. Original G-IR-03 RED evidence

The unchanged scheduler probe inspected the actual existing recovery event. Courses-only control admitted it; Branding-only did not. The raw observed command and filter booleans are retained in `E/original-reviewer-red-output/branding-schedule.json`, with raw failure/JUnit. The maintained Branding-only scheduler and pending-recovery cases also failed before correction.

## 10. Scheduled recovery correction

Only one boolean disjunct was added to the existing `courses:recover --limit=25` event's admission condition: `phase_iv_branding === true`. There remains exactly one recovery event, every minute, limit 25, overlap protection with expiry 10. No second loop, cron entry, worker, Redis, Supervisor or additional module activation was introduced.

Maintained cases inspect actual event filters for Branding-only, Courses-only, Notices-only, all OFF and multiple ON; assert containment stays ON, unrelated flags remain OFF and event frequency/options/uniqueness stay exact. Branding-only admitted recovery flushes pending cache work and retires eligible old documents/media while retaining current media.

## 11. Maintained RED/GREEN regression results

All original failing runs remain separate and immutable:

| Run | Raw result |
|---|---|
| `gc-original-reviewer-red` | 13 cases; 570 assertions; 4 failures; 0 errors; 0 skips; exit 1 |
| `gc-maintained-portable-red` | 16 cases; 119 assertions; 9 failures; 0 errors; 0 skips; exit 1 |
| `gc-maintained-native-third-red` | 11 cases; 85 assertions; 9 failures; 0 errors; 0 skips; exit 1 |
| `gc-boundary-baseline-red` | 7 cases; 34 assertions; 5 failures; 0 errors; 0 skips; exit 1 |
| `gc-boundary-callback-count-red` | 1 cases; 4 assertions; 1 failures; 0 errors; 0 skips; exit 1 |
| `gc-boundary-flat-inserts-red` | 5 cases; 19 assertions; 4 failures; 1 errors; 0 skips; exit 2 |

Final author-run unchanged reviewer repeat: **13 cases; 570 assertions; 0 failures; 0 errors; 0 skips; exit 0**. This repeat is regression evidence, not fresh independent review. No reviewer observer or business assertion was adapted for these 13 G cases; original and executed source hashes match.

Three maintained test classes add **40 identities: 29 portable and 11 native-only**. Final correction lane: **40 cases; 463 assertions; 0 failures; 0 errors; 0 skips; exit 0**. The combined pre-freeze focused run passed 80 cases / 1,150 assertions with no failures/errors/skips. `E/engineering-oracle-method-parity.json` proves all method/provider tokens match their frozen RED source after formatting (core portable/native), or exact bytes match (final boundary source). Application fixes followed the relevant frozen RED execution; late boundary cases were first run against the still-original probe application.

Tool/fixture failures are retained, not counted as defect proof: first Windows PHPUnit bootstrap-path failure; WSL default-user/socket permission failure without test execution; native fixture revision excluded by fillable causing unsigned decrement underflow, and stdClass-identity comparison corrected to scalar serialization; first Pint writability failure; first Git freeze safe-directory rejection; preservation verifier's Windows-separator normalization error; first Composer audit DNS failure. Native second RED is retained; third RED fixes only setup/comparison mechanics. The earlier first native fixture source is explicitly a documented reconstruction, not certified original bytes. In the five flat-insert RED cases, four are writable insert/upsert business failures; MariaDB insertOrIgnoreReturning is unsupported grammar and demonstrates guard-precedence omission only. No claim of adding MariaDB returning support is made.

## 12. Real MariaDB concurrency and fault outcomes

Disposable PHP/mysqlnd **8.4.26**, MariaDB **11.8.9**, UTC READ COMMITTED; application account is scoped to `phase_iv_a` with no global grants and denied Performance Schema SELECT (1142). Main/probe databases have Performance Schema OFF; a separate frozen fixture has it ON for historical observation requirements, still without application privilege. `E/runtime-metadata.json` and raw metadata logs retain exact grants/version/isolation/access evidence.

Separate-process correction tests preserve winner row, document, receipt and public-value assertions for six missing-key DML operations and three upsert modes. The six DML cases export actual SQL and bindings; upsert evidence exports winner/actual rows and retains assertion outcomes for document/receipt/public authority. Portable boundary tests additionally use native separate-PDO interleaves; they are not represented as separate-process tests. Unowned and existing-protected controls pass. Existing G native/fault/engine lanes preserve sorted locking, same/different keys, exact/stale versions, replay/conflicts, caller child/sibling/root behavior, rollback and uncertain commits, media holds, observer failure and durable cache recovery. Native owner and media implementation bytes were not changed.

## 13. Branding, media and frontend compatibility

The 320-key catalogue (141 explicit text, 168 public-content text, 11 image), inherited 39 no-form keys, removal policy, real content/defaults, Brilliant Education separation, CTAs/contact/SEO and security/recaptcha/unowned boundaries are unchanged. No form fields or templates were added or redesigned. Existing G restoration covers authorization/escaped output, forbidden/permitted removal, shared references, old holds, WebP/legacy SVG, all managed image consumers, audience/sitemap and cached/pending reads. Full application/media suites cover upload/replacement/library/legacy paths, private held serving, authenticated previews, rollback/ambiguous commit, JPEG/PNG/GIF and SVG selection-versus-upload policy. No new browser visual redesign claim is made; templates/assets remain byte-preserved.

## 14. Frozen A–F regression results

All final maintained qualification lanes pass with zero skipped/error/failure cases. Frozen writers, tests and business assertions are unchanged. This includes Courses/FAQ, Blog, Categories, Teachers D-01/D-02/legacy reconciliation, Testimonials, Notices F-01/F-02 gate/target/peer timing, shared media/reference lifecycle, S2 caller/transport and G03/RV29/RV30/RV17/source/containment contracts.

| Final lane | Executions | Assertions | Mode |
|---|---:|---:|---|
| `gc-frozen-regression-command-final` | 29 | 566 | native |
| `gc-frozen-regression-teacher-native` | 15 | 134 | native |
| `gc-frozen-regression-teacher-engines` | 4 | 36 | engine |
| `gc-frozen-regression-teacher-faults` | 17 | 614 | fault |
| `gc-frozen-regression-course-profile` | 7 | 53 | native |
| `gc-frozen-regression-course-faults` | 16 | 612 | fault |
| `gc-frozen-regression-blog-business-concurrency` | 125 | 1001 | native |
| `gc-frozen-regression-blog-faults` | 17 | 614 | fault |
| `gc-frozen-regression-category-engines` | 4 | 36 | engine |
| `gc-frozen-regression-category-faults` | 17 | 614 | fault |
| `gc-frozen-regression-course-http-media` | 30 | 313 | native |
| `gc-frozen-regression-historical-source-contract` | 37 | 766 | native |
| `gc-frozen-regression-testimonial-functional` | 55 | 449 | native |
| `gc-frozen-regression-testimonial-native` | 15 | 131 | native |
| `gc-frozen-regression-testimonial-engines` | 4 | 36 | engine |
| `gc-frozen-teacher-functional-final` | 55 | 516 | native |
| `gc-frozen-course-faq-final` | 8 | 67 | native |
| `gc-frozen-category-functional-final` | 47 | 420 | native |
| `gc-frozen-course-engines-final` | 4 | 38 | engine |
| `gc-frozen-blog-engines-final` | 4 | 32 | engine |
| `gc-frozen-testimonial-faults-qualified-final` | 17 | 614 | fault |
| `gc-frozen-notice-final-all` | 38 | 624 | native |
| `gc-frozen-notice-engines-qualified-final` | 4 | 36 | engine |
| `gc-frozen-notice-faults-qualified-final` | 17 | 614 | fault |
| `gc-frozen-category-native-final` | 13 | 108 | native |
| `gc-frozen-peer-regression` | 12 | 264 | native |
| `gc-frozen-prior-correction-native` | 17 | 261 | native |
| `gc-frozen-editor-native` | 11 | 122 | native |
| `gc-g-focused` | 40 | 687 | native |
| `gc-g-engine` | 12 | 112 | engine |
| `gc-g-fault` | 10 | 497 | fault |
| `gc-correction-final` | 40 | 463 | native |

Preserved historical reviewer challenges are additional executions, not added to the maintained unique count:

| Preserved lane | Executions | Assertions |
|---|---:|---:|
| `gc-preserved-editor` | 14 | 225 |
| `gc-preserved-publication` | 14 | 396 |
| `gc-preserved-http-media` | 9 | 144 |
| `gc-preserved-deadlock-images` | 3 | 36 |
| `gc-preserved-original-qualified` | 11 | 127 |
| `gc-preserved-peer-sequence` | 11 | 349 |

Their 62 executions cover 62 unique identities. Existing historical observer-only adaptations remain documented in `reviewer-controls-complete.json` and related source manifests; business expectations were retained. They do not constitute a new independent review.

## 15. Full-suite and native identity ledger

Final full application suite: **2,627 passed, 396 skipped, 25,836 assertions; 3,023 cases; zero failures/errors**. Baseline: 2,598 passed / 385 skipped / 25,551 assertions / 2,983 cases. Exact additions: 40; removals: 0. Added portable passes: 29; added native-only skips: 11. No baseline identity was removed.

There are 32 maintained lanes with **741 executions** and **727 unique identities**. The baseline was 31 lanes / 701 executions / 687 unique identities; the additional correction lane contributes 40 new identities. Overlaps across baseline lanes remain overlaps. The 62 preserved reviewer executions and unchanged 13-case G repeat are reported separately.

Full JUnit SHA-256: `7fc98aa0be87f40946bcf0f7d916d0ce6b31bb55e0803bb044b80b11c54b72bf`. `E/final-recount.json` lists every added identity, every skip and exact matching native success; `g-ledger-inputs.json` fixes the input lane labels. Existing-case assertion changes:

- `Tests\Feature\CmsRichTextEditorTest::test_legacy_editor_is_absent_from_cms_source_and_configuration`: 465 → 470 assertions.

The 285-assertion full-suite increase is 280 assertions in the 29 added portable cases plus five assertions in the unchanged source scan (one for each of the two new application files and three new test files). No baseline test business assertion or fixture was changed.

## 16. Skips and remaining unqualified requirements

Exactly **299** full-suite skips match successful native identities (baseline 288 plus 11 new); **97** remain unqualified. The 97-name set is exactly unchanged from the accepted F/G baseline, verified programmatically. They are not silently passed or removed. Their exact identities are in `final-recount.json` under `unqualified_skips` and represent original runtime/queue/target requirements.

Actual Hostinger account/version/storage/mail/cron qualification, security dependency remediation, live content review, backup/restore and production cutover remain separate. This local MariaDB result is not Hostinger or production acceptance. Slice H / Media Vault and mixed maintenance remain unopened.

## 17. Source, formatting, static and dependency checks

762 canonical runtime inputs were hashed and copied identically into all four disposable application fixtures; 11 validated Git blobs are in `validated-changed-paths.json`. Unchanged tracked inputs came from the exact baseline Git archive after workspace raw-byte comparison. Changed/new text was normalized using Git attribute filtering and blob-verified. `candidate-source.tar` SHA-256: `d357268da4515669dec6ae75bb04e3521521c6a044a508ce9e48909f2a58f01b`. End-of-run parity was reverified before cleanup.

PHP 8.4 lint: 11/11 pass. Required `php vendor/bin/pint --dirty --format agent`: pass (`pint-final.log`). `git diff --check`: pass. Every final source raw hash remains equal to the freeze. Installed readonly dependencies match all **122** unchanged lock packages, including source/dist references. Version-specific installed Boost SearchDocs responses were obtained before application edits; raw results remain in E. No dependency, migration, native owner, catalogue, environment or frontend bundle change occurred.

`composer validate --strict --no-interaction`: exit 0, valid. `composer audit --locked --format=json --no-interaction`: first attempt exited 100 due sandbox DNS; network-enabled read-only repeat completed with exit 1 and the following **three** advisories (none hidden or auto-fixed):

- `livewire/livewire`: Livewire: Authorization bypass in #[Authorize] via reordered parameter keys and #[Json] execution order (PKSA-xhv3-nr94-h8db); https://github.com/advisories/GHSA-mhf7-xp6r-6qrc
- `symfony/http-foundation`: CVE-2026-108082: ReDoS in HeaderUtils::split() Reachable Through the Cache-Control Request Header (CVE-2026-108082); https://symfony.com/cve-2026-108082
- `symfony/yaml`: CVE-2026-109413: Unbounded Recursion in the YAML Inline Lexer Lets a Single Document Crash the Process (CVE-2026-109413); https://symfony.com/cve-2026-109413

The Livewire v4.3.4 advisory is newly reported by this audit relative to the two known Symfony findings; remediation is outside this correction and dependencies were expressly frozen. The local correction verdict is not a clean security-audit or production-release verdict. All seven opt-in configuration defaults remain false; release containment default remains true. Real environment flags were not enabled; suite-specific config exists only in disposable processes/fixtures.

## 18. Historical evidence and cleanup

Preservation check: **10,694 entries**, no missing files, changes limited to the six intended existing correction paths. Historical reports, prior evidence, first failures, original reviewer probes, artwork and photographs remain intact. The new report is an untracked handoff artifact, consistent with historical reports, so it can record the exact implementation commit without a self-referential commit hash.

Raw JUnit/logs, RED source snapshots, original HTML/JSON/worker outputs, SQL observations, source manifests, runtime metadata and driver results are retained under E. Before stopping runtime, all four source copies and full JUnit bytes were verified and three disposable database snapshots plus proxy control/events were exported. All **8 task-owned containers**, owned fault proxies and the owned Docker daemon were stopped; `cleanup.json` and `cleanup-exit-confirmation.json` verify no owned processes remain and daemon inactive. Only task-owned disposable resources were affected. No production data, workspace migrations, push, merge or deploy occurred.

## 19. Exact local correction commit and parent

- Branch: `codex/phase-iv-branding-g-correction`.
- Local correction commit: `74364707af1a5beba806b27875aaa43b0d7f8bdd`.
- Sole parent: `ce7e07952a5ae0425186e552bc528de1cb937738`.
- Validated implementation paths: exactly 11, listed in section 2.
- Committed Git blob IDs must match the tested canonical snapshot; final verification is in `E/local-commit.json` / `E/final-integrity.json`.
- Tracked/staged state is clean after the local implementation commit. Historical unrelated untracked artifacts, this report and ignored evidence are retained.

## 20. Verdict and next action

**PHASE IV SHARED-HOSTING SLICE G CORRECTION COMPLETE — READY FOR FRESH INDEPENDENT RE-REVIEW**

All three targeted defects have preserved RED evidence and passing final regression evidence. Submit the exact correction commit and this report for a **fresh independent re-review** of G-IR-01/02/03 and preservation boundaries. This author-run qualification does not self-accept Branding, activate flags, release production or start Slice H. Stop here after the local correction commit and report.
