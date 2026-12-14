# Phase IV shared-hosting Slice A correction independent review

Review date: 2026-10-16, Asia/Katmandu. Scope: exact local correction checkpoint, not deployment or production Hostinger qualification.

## Identity and independence

Candidate: `b9be002a65fdd3f1832e9c75d727a4137d75e18a`. Sole parent: `4a3444544f097f2ba1815744bcf605cfa5349325`. Original implementation baseline: `25de7cccafc977cc021e1f780c50ec3d0928d2a3`. Independently checked with Git commit metadata and parent-to-candidate diff. The correction has exactly 16 changed files.

This report is authored by a fresh independent reviewer that did not implement the correction. The implementation-owning coordinator executed newly requested isolated commands as an operator; its previous results and conclusions were not accepted as proof. This reviewer inspected the source and installed Laravel implementation, selected and authored additional probes, inspected retained raw results, and owns the findings and verdict. No application source, migration, committed test, dependency or lockfile was edited during review. The Laravel best-practices skill was applied; its relevant rule files were read by the delegated rule reader.

The implementation report, first independent review and correction report were read as scope/history. Their positive results are not substituted for the fresh evidence below. Evidence directory: `storage/app/ge-phase-iv-correction-independent-review-20261016/` (abbreviated E below). Additional reviewer probe source and preservation hashes: `storage/app/ge-phase-iv-correction-reviewer-probes-20261016/` (P below).

## Complete correction diff

| File | Review classification |
|---|---|
| `app/Http/Controllers/Admin/FAQController.php` | Supported FAQ create/update/delete adapter into the qualified parent/membership plan; normal validation and post-root cache handling. |
| `app/Http/Requests/Admin/FAQRequest.php` | Conditional UUID validation; existing authorization and Course-selection rules retained. |
| `app/Models/Course.php` | Enforced Course/FAQ Pivot model factory and relation class. |
| `app/Models/FAQ.php` | Same inverse Pivot enforcement; standalone qualified model delete/deleteOrFail. |
| `app/Services/CourseMutation.php` | Three finite FAQ entry points, fixed FAQ fields and one bounded business-plan extension. |
| `app/Support/ManagedCourseRelations.php` | Qualified inverse complete selection; restricted relation/Pivot factories and lower query builders. |
| `app/Support/ReadOnlyCourseFaqPivot.php` | Single approved new application class closing the materialized Pivot write boundary. |
| `app/Support/SharedHostingConnectionProfile.php` | Declared session identity and read-only verification of actual borrowed session state. |
| `database/migrations/2026_10_15_010731_add_managed_document_authority_to_courses.php` | Existing InnoDB preflight applies to both real Laravel driver names. |
| `resources/views/admin/faq/create.blade.php` | Conditional hidden mutation UUID. |
| `resources/views/admin/faq/edit.blade.php` | Conditional hidden mutation UUID, retained on validation redirect. |
| `resources/views/admin/faq/index.blade.php` | Conditional deletion mutation UUID. |
| `tests/Feature/SharedHostingCourseCorrectionTest.php` | Portable/native behavioral coverage of FAQ and Pivot correction boundaries. |
| `tests/Feature/SharedHostingCourseCorrectionNativeTest.php` | Actual caller session/Unicode and engine-driver matrix. |
| `tests/Unit/SharedHostingSourceContractTest.php` | Adds only the three admitted finite FAQ API names. |
| `GE-PHASE-IV-SHARED-HOSTING-IMPLEMENTATION-A-CORRECTION-REPORT.md` | Developer report; reviewed as claims, not acceptance evidence. |

No additional schema, dependency, frontend layout, Tailwind, navigation, artwork, Blog mutation or unrelated CMS change is in this correction diff.

## A-01: FAQ ownership and atomicity

The normal Admin FAQ store/update/delete path now calls `CourseMutation::saveFaq/deleteFaq`. Complete inverse `FAQ::courses()->sync/syncOrFail` calls `syncFaqCourses`. The private fixed SQL plan claims a receipt and updates the parent FAQ plus every affected Course's existing forward plan inside the same owned native root. Course documents, heads, membership and derived state cannot commit independently of that parent mutation. IDs are normalized and deduplicated before entry. The field allowlist remains finite and SQL values remain bound.

New inactive FAQ assignments reject. Existing inactive FAQ membership can remain. New inactive Course selections reject; existing membership to a subsequently inactive Course can remain. Admin omitted selection keeps its previous clear-selection meaning; explicit empty inverse selection clears. Unsupported relation helpers reject instead of performing a partial related-model save. FAQ model deletion routes through the same finite plan and refuses an ambient framework root without disposing it; deleteOrFail avoids Laravel's inherited transaction wrapper.

Source inspection traces receipt matching through actor, action and canonical payload hash, with matching completion replay and conflicting reuse rejected. The cache flush occurs after the native interval, with a durable pending flag when refresh is unsuccessful. FAQ visibility-only changes remain their pre-existing content behavior; this review does not expand the correction into the later FAQ content platform.

Fresh native correction coverage exercises actual Admin create/update/delete and repeat submission, omitted selection, inverse assigned-inactive/empty selections, invalid new-inactive assignment, late parent/membership rollback and outer-root preservation. The independent reviewer probes additionally challenge retained versus new inactive Courses, receipt conflict/replay and failure at the final FAQ DELETE after both affected Course writes. Final results are recorded in the ledger below.

## A-02: Pivot object and inherited write protection

Both model-level `newPivot` factories force `ReadOnlyCourseFaqPivot` only for `course_faq` while opted in. Both relationships select it. `ManagedCourseRelations::getPivotClass/newPivot` enforce it even when `using(Pivot::class)` is requested. Inherited `newExistingPivot` and eager hydration dispatch through that factory. Ordinary Blog pivots retain their separate class/relations.

Installed Laravel source inspected includes `Model.php`, `Relations/Concerns/AsPivot.php`, `Relations/Concerns/InteractsWithPivotTable.php`, `BelongsToMany.php`, `Concerns/HasTimestamps.php`, and the Eloquent/query builder layers. Laravel's ordinary Pivot `AsPivot::delete` would issue SQL; the custom class overrides it directly. Quiet helpers dispatch to guarded save/delete. updateOrFail delegates to guarded saveOrFail. Model forceDelete delegates to guarded delete; recursive push first calls guarded save. Explicit timestamp touch calls guarded save; no-argument touch on a timestamp-free Pivot is an ordinary no-op. Numeric helpers reach the guarded increment/decrement boundary. Builder and lower query mutations reach the existing guarded builders.

Fresh correction tests observe zero Laravel queries and zero helper transaction starts for the unsupported materialized-Pivot variants in both directions. Direct factories, hydrated existing pivots, deliberately replaced custom classes, raw statement/query builders, reads/eager loading/count/exists/pluck/find/withPivot and unrelated Blog attach/detach receive positive/negative controls. Reviewer probes add inherited instance forceDelete, push, pushQuietly and explicit touch.

Arbitrary deliberate raw facade SQL or constructing an unrelated ordinary Pivot by hand is outside the maintained S2 application capability inventory. The repository search found maintained membership writes in the private native Course plan and protected relation callsites; readiness/validation/deployment-preview queries are reads. Whole deployment/baseline command migration remains the already deferred gate.

## A-03: actual borrowed session qualification

The immutable profile identity now includes the fixed setup. Before enrollment/root begin, qualification reads actual selected database, FK enforcement, client/connection/results character sets, connection collation, sorted SQL-mode set, UTC timezone and READ COMMITTED isolation. It checks the exact native PDO class/client/prepare profile already required. utf8/utf8mb3 aliases normalize. Server version selects the MariaDB versus MySQL isolation-variable spelling.

The added path is SELECT-only: it does not repair the borrowed connection or alter attributes/session state. Mismatched charset, collation, SQL mode, isolation, timezone and FK settings are separately rejected before begin, leaving the original session unchanged and no receipt. The matching Unicode case compares the exact Nepali name in the Course projection, document, receipt result, Eloquent readback and actual public HTTP response. The existing actual second-database control and caller commit/rollback/continuation tests are separately rerun.

No caller lifecycle rewrite exists: qualification remains before begin, child work uses the caller's private savepoint, and the caller retains root disposition. The added session checks do not introduce a framework callback or reconnect into the native graph.

## A-04: transactional engine enforcement

The existing nine-participant engine preflight now runs for `mysql` and `mariadb`. Installed `ConnectionFactory` creates a real `MariaDbConnection` for the latter and `Connection::getDriverName` returns its configured driver. Missing/non-InnoDB participants reject before Course authority columns are added; no engine is converted.

The fresh matrix exercises both actual Laravel driver names against the same MariaDB server, with rejected MyISAM history and accepted InnoDB late-failure rollback controls. Accepted cases also run authority migration down/up. The Latin1 schema override is confined to the disposable MyISAM fixture to fit its legacy composite index. It does not qualify Unicode behavior; that is exercised separately under utf8mb4. These are two Laravel drivers on MariaDB, not separate MySQL-server and MariaDB-server qualification.

## Historical safety and complexity

The correction reuses the existing native exception/commit/rollback/observer protocol. The protected interval still disposes statements/PDOs before restoring process state and rethrows the exact primary exception; secondary rollback/observer failures remain scalar diagnostics. Fresh fault tests check exact object identity using a reconstructed hash-identical instrumented owner, transport begin/SQL/rollback/commit/observer faults, delayed commitment, no rollback after attempted commit, finalizer positive controls and independent peer cleanup. The added FAQ path does not add a second transaction owner.

G03 referenced bytes remain protected by immutable staging and native commit/observer controls; RV29 shared/later references remain protected by restrictive admissions, heads, holds and peer cleanup; RV30 owner/history/FAQ atomicity and foreign roots are challenged by the historical Course matrix and new FAQ late failures; RV17 primary/commit/finalizer outcomes are challenged by fault and fatal/GC tests. Eventual genuine orphan cleanup and immutable managed media remain covered. Original historical tests/evidence are preserved. This is the accepted S2 protocol; arbitrary S1 isolation is not imposed.

The single new Pivot class is necessary: a materialized Pivot has its own inherited write methods, bypassing relation/query-only protection. It is final, specific to Course/FAQ, and reuses existing guards. The three FAQ entry points have a fixed field allowlist, fixed operations and private SQL; there is no callback executor, generic operation registry, new subsystem, new table or dependency. Reusing the forward Course plan keeps one membership/document implementation. Work grows with affected Course selections and their memberships; no benchmark or production latency certificate is claimed. No demonstrated performance failure or unnecessary infrastructure was found.

## Fresh runtime and commands

The owned network-isolated fixture uses PHP 8.4.26, mysqlnd 8.4.26, MariaDB 11.8.9, PDO SQLite/MySQL and GD. The installed 122-package snapshot matches every lock version/source/dist reference; installed Laravel is 13.34.0 (`E/static-runtime.json`). `E/preflight.json` and `E/source-hashes.json` bind 511 executable/test/database/resource files to the committed candidate and frozen runtime. The only database config wrapper loads the separately preserved exact candidate config and changes SQLite's default database to `:memory:`; native mysql configuration remains the private isolated fixture. The seven installed Laravel files inspected by this reviewer match runtime bytes exactly (`E/framework-parity.json`, independent hashes in `P/framework-hashes.json`). Private credentials/config contents are not included in this report.

Commands execute inside `/review` in the task-owned containers through the private Docker socket. Each `*-result.json` contains the complete argument array, environment overrides, exit code and duration. Every native database suite is serialized. Common native invocation:

```text
GE_PHASE_IV_OWNED_DATABASE=phase_iv_a php -d memory_limit=512M -d zend.exception_ignore_args=1 vendor/bin/phpunit -c phpunit.independent-native.xml --log-junit <isolated-output.xml> <test-files> [--filter <filter>]
```

Portable/focused invocations use the same PHP options without `-c` or native database environment. Full suite:

```text
GOLDENEYE_RELEASE_CONTAINMENT=false php -d memory_limit=512M vendor/bin/phpunit --log-junit /review/storage/app/independent-correction-full.xml
```

The containment override applies only to the isolated compatibility-suite process. Project defaults and production settings are unchanged.

## Test ledger

Every completed qualification row below exits 0 with zero failures/errors. Except the explicitly listed full-suite skips, there are zero skips. Each output prefix identifies `E/<prefix>.log`, `.xml`, and `-result.json` containing exact commands and timing. This reviewer independently counted all individual JUnit outcomes and assertions (`P/junit-independent-ledger.json`).

| Lane / exact test scope | Passed | Assertions | Skips | Command seconds | Output prefix |
|---|---:|---:|---:|---:|---|
| Portable focused: `SharedHostingCourseCorrectionTest.php` | 70 | 314 | 0 | 542.07 | `focused` |
| Native session: `SharedHostingCourseCorrectionNativeTest.php --filter caller` | 7 | 53 | 0 | 135.28 | `profile` |
| Native engine/down-up: same class `--filter engine_admission`, `DB_CHARSET=latin1 DB_COLLATION=latin1_swedish_ci` | 4 | 38 | 0 | 80.31 | `engine` |
| Independent native reviewer probe, final scalar-snapshot version | 4 | 34 | 0 | 75.52 | `probe-v2` |
| Existing portable Slice A group: boundary/profile/source-contract, media, Course adapters/HTTP/mutations/history, fatal bootstrap/process and schema | 76 | 721 | 0 | 399.25 | `portable` |
| Native FAQ: `SharedHostingCourseCorrectionTest.php --filter 'test_inverse_\|test_admin_\|test_late_membership_\|test_membership_reads_\|test_model_faq_delete_'` | 8 | 86 | 0 | 154.10 | `association` |
| Native fault: `SharedHostingNativeFaultTest.php` | 16 | 634 | 0 | 316.62 | `fault` |
| Native Course: `SharedHostingCourseAdaptersTest.php SharedHostingCourseHttpTest.php SharedHostingCourseMutationTest.php` plus `tests/Unit/SharedHostingSourceContractTest.php` | 29 | 474 | 0 | 490.99 | `course` |
| Native historical: `SharedHostingCourseHistoricalOutcomesTest.php` | 16 | 210 | 0 | 301.83 | `historical` |
| Actual second database on MariaDB: retained `PhaseIvNativeSessionReviewProbeTest.php --filter actual_different_mysql_database` | 1 | 9 | 0 | 18.83 | `database-control` |
| Full application suite | 2,259 | 23,177 | 124 | 1,279.01 | `full` |

Feature test paths above are under `tests/Feature/`, except the two explicitly isolated reviewer probe files under runtime `storage/app/`; all complete path/argument arrays, environment overrides and container commands are in the named result JSON and `E/fresh-ledger.json`. Fault commands additionally specify the retained private proxy control/event paths and port 33068, with the namespace proxy recipe in `E/execute.py`. Static command arguments are retained in `E/static-commands.json`.

The native FAQ subset deliberately includes all 8 business/read controls: actual Admin CRUD/receipts, inverse active/inactive/empty selection, late create/update rollback, model deletion/outer-root rejection, hydration and ordinary Blog pivots. The 62 unconditional pre-SQL rejection variants (40 materialized-Pivot writers and 22 unsupported relation writers) run in the 70-case portable correction class on the same PHP 8.4.26; their inherited dispatch and guarded classes were independently traced. They are not claimed as 62 additional native passes. All 81 distinct new correction cases run through the focused portable 70 and native session/engine 11; native FAQ/reviewer runs supply further native business proof without inventing a unique sum.

Migration rollback/reapply is covered by the native engine controls and existing schema/Course tests. Actual CMS/public HTML/database synchronization is covered by the native Course HTTP tests, native FAQ CRUD and the Unicode public-readback control. No production migration or browser account mutation was performed.

The fresh full suite completes **2,383 cases, 2,259 passed, 124 skipped, 23,177 assertions, zero failures/errors**, exit 0; wall time 1,279.01 seconds, PHPUnit 21:18.275. This reviewer independently parsed individual JUnit cases and assertion counts (`P/junit-independent-ledger.json`). The full output is `E/full.log`, command/timing `E/full-result.json`, individual cases `E/full.xml`.

| Explicit full-suite gate | Skips |
|---|---:|
| Original GE0G native MySQL families, including independent savepoint semantics | 55 |
| Course selective containment, engine qualification and Hostinger native controls | 11 |
| Queue database/topology/delivery qualification families | 31 |
| Private native transport fault fixture | 16 |
| New native correction fixture | 11 |
| Total | 124 |

The exact 16 skipped classes/counts are retained in `P/full-skips.json` and checked against their source environment/driver requirements. Skips are not passes. The new 11 native correction and 16 fault cases receive their required separate native execution in the ledger. Existing deferred queue/native/target families are not certified by SQLite skips. No historical failing result is relabeled a pass. Totals from overlapping groups are not summed into a fictional unique count.

## First unsuccessful verification and static checks

The first orchestration began before its source hash manifest existed. Nine groups were refused before PHPUnit; the first full-suite process did start. The first preflight also encountered WSL Git ownership refusal; a command-local safe.directory declaration fixed access without changing Git global configuration. `E/orchestration-first-failures.txt` and `E/preflight-first-failure.txt` preserve these operational errors. Refused commands are not test passes or implementation failures.

The first reviewer probe ran 4 cases/30 assertions with one failure: its late-delete snapshot used assertSame on two separately hydrated arrays of stdClass objects. The diff showed object identity changes rather than field changes. First log/XML and exact original probe bytes are retained. The reviewer converted only the ignored probe snapshots to scalar arrays and requested a separately labeled rerun; no candidate source or committed test was changed. The corrected reviewer probe passes all 4 cases/34 assertions with zero skips/errors/failures (`E/probe-v2.log`, `E/probe-v2.xml`, `E/probe-v2-result.json`).

Fresh syntax checks cover all 15 changed PHP/Blade files. Isolated Pint uses `php vendor/bin/pint --format agent /review/storage/app/independent-pint-copy`; exit 0, 15 files, no byte changes. Automatic approval review blocked a potentially mutating root-workspace Pint command before execution; applying Pint to a hash-checked isolated copy supplied safe equivalent formatting evidence. Git whitespace checks pass. Composer validation also exits 0 (`E/composer-validate.log`, `E/composer-validate-exit.txt`). Full static command evidence is retained in E.

## Security gate and preservation

Fresh `composer audit --locked --format=json` exits 1 and reports the same two existing advisories: symfony/http-foundation v8.0.13, CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4, and symfony/yaml v8.0.12 (development package), CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z. The raw audit is `E/composer-audit.json`. This remains a separate **PRE-PRODUCTION SECURITY GATE**; this review does not claim a clean security audit or authorize dependency changes.

Independent reviewer hash comparison passes all 25 protected assets and 18 historical probes against the retained Expected values (`P/preservation.json`). The original independent review remains SHA256 `A4C5C8F173964FE1611806D8B2387DA81E7E0240818DE75DDCB057F6C7DC5492`. Composer lock blob remains `103967ffdad35a77a8d7922cb901a4695649dbc0`; Composer/npm manifests and lockfiles have no correction change. Tracked application/migration/test tree remains the exact candidate. The requested report is the only review deliverable added outside ignored reviewer evidence.

The final independent reviewer check verifies **518/518** candidate source files, **43/43** protected asset/probe hashes, exact HEAD/parent/lock blob, original-review hash and empty tracked/staged diff (`P/final-preservation.json`). Runtime final parity also verifies 518 files with no mismatches or unexpected source extras (`E/final-runtime-parity.json`). The initial 511-file inventory omitted seven existing Unicode Lightning Blade filenames because Git quoted their names before the scope filter. The final extras assertion exposed that inventory error; its first record remains `E/final-runtime-parity-first-inventory-error.json`. Resolving literal filenames with `core.quotePath=false` added the seven to the hash inventory; no source was changed to satisfy parity.

Actual final workspace CLI configuration remains Course=false and containment=true, freshly checked with `php artisan config:show goldeneye.phase_iv_courses --no-interaction` and `php artisan config:show goldeneye.release_containment --no-interaction` (`P/course-flag-final.log`, `P/containment-flag-final.log`). No project/production environment change occurred.

All five task-owned containers, namespace proxy and private daemon are stopped; logs, snapshots and database data remain retained (`E/final-runtime-cleanup.json`). The hidden keeper is also stopped after verified process identity (`E/keeper-cleanup.json`). Initial keeper identity checks encountered sandbox CIM access and timestamp parsing guards; their unverified records remain retained, and no unrelated process was stopped. The latest verified successful identity record is authoritative.

No push, merge, deploy, production migration, cutover, feature activation, containment disabling or Slice B implementation occurred. No review commit was created. The correction commit remains unchanged; only this requested report and ignored reviewer evidence were created.

## Findings and exact next action

No new P0, P1 or P2 implementation defect was established in this exact correction review.

| Previously confirmed finding | Original priority | Independent closure |
|---|---|---|
| A-01 FAQ ownership/parent-membership atomicity | P2 | Closed: qualified finite parent/inverse/delete plan; actual native CRUD, receipts, validation and rollback controls pass. |
| A-02 writable materialized Pivot/factory escape | P2 | Closed: enforced approved class in both factories/directions, inherited guarded dispatch, positive hydration/Blog controls and pre-SQL writer rejection. |
| A-03 actual caller session/profile mismatch | P1 | Closed: mismatches reject unchanged before begin; matching native Unicode and original caller/database outcomes pass. |
| A-04 actual mariadb driver engine admission | P1 | Closed: both Laravel driver branches reject MyISAM before authority admission; InnoDB late-failure rollback and down/up pass on MariaDB. |

Accept and freeze `b9be002a65fdd3f1832e9c75d727a4137d75e18a` as the Slice A implementation checkpoint. The next action is to stop here and await explicit Slice B authorization. Keep Course OFF and containment ON. Separate dependency-security remediation and actual Hostinger qualification/cutover remain required before production; the remaining CMS and whole maintenance/baseline command migration retain their previously deferred scope. This review authorizes no activation, deployment or further implementation.

**PHASE IV SHARED-HOSTING SLICE A CORRECTION INDEPENDENT REVIEW PASSED — SLICE A FROZEN; SLICE B AUTHORIZATION MAY FOLLOW**

