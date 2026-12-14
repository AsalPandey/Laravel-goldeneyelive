# Phase IV Slice D correction — fresh independent review

19 October 2026, Asia/Katmandu. **FAIL: D-01's native no-op defect is corrected, but one independently confirmed P2 exact-match defect remains in the reviewed legacy command branch (D-02).** This is a local implementation review; it grants no production or next-slice authorization.

Repository: `C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye`. Evidence **E** is `storage/app/phase-iv-d-correction-independent-review-20261019/`; disposable runtime **B** is `/var/tmp/ge-phase-iv-d-correction-independent-20261019/`. Paths below are repository-relative unless stated otherwise.

## 1. Exact checkpoint and independence

Candidate **b295f0bfcaf19f7369fa0f749befd4eb311361e6** has sole parent **736d72bbfbdb3427fef5845b9279726ceb1877db**. That report-only companion has sole parent original Slice D **7dedcbd8ce03237e5faa2f47b2f1f9be43af99c9**, whose parent is frozen Slice C **5d2c07dc516829c42cc8494749da446e3db4e483**. Frozen B **a99efab56f1fdc504e07bbeb2586b2ff38d5bea6** and A **b9be002a65fdd3f1832e9c75d727a4137d75e18a** remain ancestors. Git metadata, exact changed paths and clean tracked/staged state were independently inspected.

This reviewer did not implement the correction. The coordinating root agent previously implemented it and acted here as the disposable runtime/test/static-command operator. This reviewer independently inspected all three changed files, selected and authored new probes, inspected raw logs/XML/database observations, checked preservation and configuration, and owns the classification and verdict. Operator results and the implementation report were not accepted as conclusions. No application source or committed test was edited.

Inputs read include AGENTS.md, the D implementation report, original independent FAIL review, correction report, and accepted final A/B/C independent reviews. Laravel best-practices and its relevant database, security, caching, Eloquent, testing, configuration, architecture and error rules were read in this delegated review. Boost MCP documentation tools were not exposed; installed Laravel source supplied the relevant query/event/model behavior. Only independent probe/evidence files in E and this requested report were authored.

## 2. Complete three-file correction assessment

The correction contains exactly **three files, 285 additions/14 deletions**. The complete literal Git diff is reproduced in the appendix and retained separately as `E/exact-correction.diff`.

| Path | Complete change assessment |
|---|---|
| `app/Console/Commands/ReconcileTeacherSocialLinks.php` (+47/-14) | Replaces SQL match counts with one strict scalar selection; extracts compilation; skips empty attribute changes before revision/UUID creation; passes exact plans/counts to native apply; returns before writer/cache on an empty plan; narrows legacy bulk updates to exact selected IDs; reports actual legacy affected values. Native owner/root/savepoint/commit/disposition/cache code and production backup guard remain unchanged. The legacy write-time URL predicate remains collation-insensitive and causes D-02. |
| `tests/Feature/Console/Commands/ReconcileTeacherSocialLinksNativeTest.php` (+205) | Eight unchanged maintained cases: four no-exact datasets (Facebook/LinkedIn case, trailing space, personal); native exact/mixed counts/dry-run/repeat; rendered form/cookie no-op persistence; two changed/deleted late-owner controls. Full authority/receipt snapshots and pending cache preservation are asserted. Real mysql/owned-database/collation setup guards precede destructive fixture migration. |
| `tests/Feature/Console/Commands/ReconcileTeacherSocialLinksTest.php` (+33) | Adds cache dependency/facade imports and one legacy selected-ID/exact counts/variant preservation/repeat-cache regression. All original three tests, including the production backup guard, remain. The added static test does not schedule a change between selection and update. |

No native owner, schema, migration, model, controller, form, media, relationship, dependency, feature default or frontend layout changes are in the correction. No new application class/table is introduced.

## 3. Original D-01 reproduction and sensitivity

The original independent database and HTTP probes were executed unchanged on parent and candidate. The decisive parent runs use the fully completed exact parent fixture (`*-parent-exact`).

| Same original behavioral probe | Exact parent | Candidate |
|---|---|---|
| Database: variant beside an exact Teacher | Fails original revision assertion: variant 0→1, new head/document/receipt although URL stays unchanged (9 assertions). | Passes unchanged: variant row remains unchanged; only exact Teacher mutates (11 assertions). |
| Actual Teacher edit/update HTTP route | Fails original no-session-errors assertion: a zero-clear command makes the open revision stale (7 assertions). | Passes unchanged: valid update persists without `teacher_revision` error (8 assertions). |

The original red artifacts and FAIL report remain unchanged. The original report SHA-256 is `efe431d135008d90c512a55eed2ec863a3c3c779e1f39fee8a9244488880618a`. No expected result was changed to obtain a pass.

## 4. Independent exact-match matrix

Fresh reviewer `FreshExactMatchProbeTest.php` adds separate native and legacy static matrix cases. Nine Teachers are created; SQL selects seven under the case-insensitive collation, while application exact matches comprise **three Facebook values and three LinkedIn values on five Teachers**.

| Input | Required and observed static result in both branches |
|---|---|
| Exact Facebook only | Facebook clears. |
| Exact LinkedIn only | LinkedIn clears. |
| Both exact URLs | Both clear; one native owner mutation. |
| Exact Facebook + personal LinkedIn | Only Facebook clears. |
| Personal Facebook + exact LinkedIn | Only LinkedIn clears. |
| Both case-only variants | Full Teacher row unchanged. |
| Both trailing-space equivalents | Full Teacher row unchanged despite SQL match. |
| Unrelated personal URLs | Full Teacher row unchanged. |
| Both fields null | Full Teacher row unchanged. |

Dry-run tables show 3/3 and change no state. Apply reports six cleared values. Native state contains exactly five completed receipts/documents with normal revision advancement and cache acknowledgement; the four nonmatching full Teacher rows stay identical. Legacy creates no native receipt/document. Repeat application shows 0/0, reports zero, preserves all authority state and the pre-existing repeat cache sentinel. Static exact matching is now case-sensitive at compilation. The additional concurrent legacy schedule in section 8 exposes the remaining write-time exception.

## 5. No-change native state and cache preservation

The new independent empty-effective-plan probe starts with a managed, nonexact collation-matching Teacher, an existing authoritative document and a completed receipt with `cache_pending=1`. It snapshots full Teacher, document and receipt rows, including revision, incarnation, head, identity, payload and completion fields. It seeds About cache data, then replaces writer-profile, mutation-service and cache-recovery bindings with throwing resolvers. It observes framework transaction starts and DML.

Apply succeeds with zero. Before/after snapshots are identical; pending stays 1; the cache sentinel survives; **zero root starts and zero writes** occur, and no throwing service is resolved. The native boundary is inactive afterward. The independent scalar recheck is retained in `E/reviewer-observation-summary.json`. The maintained four-dataset no-op provider also passes, including two repeat applications with pre-existing managed authority/pending cache. This is behavioral writer/cache avoidance, beyond a corrected display count.

For genuine native matches, all five new matrix receipts are completed and `cache_pending=0`; the owner/documents advance only for the five matching Teachers. Shared cache recovery after real work retains its accepted behavior. No per-Teacher cache architecture is inferred.

## 6. Actual staff form/session outcome

Fresh `FreshFormProbeTest.php` exercises the real Laravel HTTP kernel and existing Admin GET/PUT routes. An authorized Admin opens a previously managed LinkedIn-case-variant Teacher at rendered revision **1**. The probe parses the actual `mutation_id`, `mutation_scope=teacher/v1` and `teacher_revision`, carries the session cookie, runs reconciliation, verifies the full Teacher row stays identical, and submits with those captured values. The request redirects successfully to the Teacher index; biography persists and the captured mutation ID becomes its completed receipt.

The probe then reopens the actual form at revision **2**, captures a new identity, commits a genuine competing native edit, and submits the old revision. The existing `teacher_revision` protection rejects it; the competitor's biography remains and the rejected form gets no receipt. Fresh candidate result: **1 pass/25 assertions**. This is route/rendered-HTML/session evidence, not GUI-browser or visual-layout automation. The original unchanged HTTP probe and maintained command/form tests independently pass. Parent sensitivity fails at the full-state no-op assertion because revision/head advance; the original parent HTTP probe separately proves the resulting stale submit.

## 7. Reporting, backup guard and native transaction semantics

Displayed counts come from the same strict selection that produces the native fields, and field values—not Teacher count—are reported. Static dry-run/apply/no-op/repeat counts are correct. No affected-Teacher count is displayed; the independent five-mutation/six-field matrix checks that distinction. The original production apply/backup-confirmation guard remains first and passes in the native command group.

Changed/deleted late-owner probes pass unchanged: the compiled plan is rejected under current native revision/owner checks, earlier rows roll back, and the competitor's committed work survives. The Teacher restoration suite's real late second-row SQL refusal proves whole-command rollback. Framework-root sentinel/no-op controls and Teacher/Course caller/savepoint/continuation tests pass without altering caller disposition.

The original real transport-proxy commit-acknowledgement-loss command probe passes: committed data plus completed receipt can exist while PDO throws; command success is absent and cache remains pending. The unrelated-caller/malformed-handshake control also passes. Source inspection confirms success/cache flush remain after known commitment and release; exceptions retain the existing disposal path. No owner rewrite, reconnect, retry or blind replay was introduced. These native controls do not erase D-02 in the separate legacy path.

## 8. Confirmed P2 finding D-02 — legacy apply can erase a newly committed nonexact URL

**Supported entry point:** `php artisan goldeneye:reconcile-teacher-social-links --apply` with Teacher ownership OFF (the current default), on MariaDB `utf8mb4_unicode_ci`, overlapping an ordinary legacy Teacher model update on the same writer database. The command is callable under existing containment; the competitor uses the existing model save/update API. No protected native/raw-SQL bypass is involved.

**Reproducer:** start with an exact institutional value. After the command's SQL selection has fetched its result but before it writes, a second actual MariaDB connection commits `Teacher::on(<same-writer alias>)->findOrFail($id)->update([$field => $replacement])`. Resume the command. QueryExecuted merely gates this ordinary interleaving; it does not replace command SQL or mock PDO. Distinct session IDs and the fully committed competitor row are captured before command continuation.

| Committed replacement | Candidate writer/peer sessions | Observed after command | Expected |
|---|---|---|---|
| Facebook `https://www.facebook.com/GoldenEyeAcademy` | 29 / 30 | NULL | Preserve nonexact replacement. |
| LinkedIn `https://www.linkedin.com/company/Golden-Eye-Academy/` | 32 / 33 | NULL | Preserve nonexact replacement. |
| Facebook institutional URL plus trailing space | 35 / 36 | NULL | Preserve nonexact replacement. |
| `https://www.facebook.com/fresh-new-personal` control | 38 / 39 | Preserved | Preserve replacement. |

**Observed versus expected:** all three collation-equivalent replacements are lost; the unrelated personal control survives. The command returns success and treats the erased current variant as an exact cleared value. The final legacy affected count counts actual updates, but its “exact” description is false in these interleavings. Static selected-ID narrowing cannot make a stale field snapshot authoritative.

**Proven root cause:** strict `===` compilation at command lines 98–105 checks the fetched snapshot. Legacy updates at lines **70–77** recheck only selected ID and ordinary `where($field, $institutional)`. MariaDB evaluates that predicate under the case-/space-insensitive column collation. A selected row's new nonexact value therefore still satisfies it. The legacy path has neither an atomic byte-exact current-value predicate nor a lock/reread that excludes this replacement. ROOT CAUSE IS PROVEN.

**Sensitivity and scope:** exact-parent repetition produces the same three failures and surviving personal control. D-02 is a newly confirmed review finding, **not a regression introduced by this commit**, and does not reopen accepted native transaction architecture. It nevertheless fails the explicitly required legacy exact-only guarantee in this very command, whose legacy branch is part of the three-file correction assessment. This is an existing supported data-preservation requirement, not a new optional product policy. The native D-01 defect is separately closed.

**Narrowest correction boundary:** only the command's legacy write-time exact-field authorization, retaining the selected IDs, existing transaction/backup behavior and actual affected-value reporting. Recheck actual current bytes atomically before nulling the field and add focused native-collation concurrency regression coverage. No shared owner/schema/controller/form/media redesign or unrelated command migration is needed. **No fix was implemented in this review.**

Evidence: `E/FreshExactMatchProbeTest.php`, `E/fresh-independent-candidate.log/.xml/-result.json`, `E/fresh-independent-candidate-snapshots/fresh-legacy-race-*.json`, and the unchanged parent `E/fresh-legacy-parent-exact.*`. The fresh candidate file retains **7 cases, 4 passes, 3 failures, no errors/skips, 165 assertions**; all three original failing assertions remain unchanged. No new P0/P1 finding is established.

## 9. Teacher and frozen A/B/C regression preservation

Fresh native Teacher coverage includes all **55 restoration**, **15 native profile/concurrency**, **4 engine** and **17 fault** cases. CRUD, authorization/validation, stale forms, Teacher/Course controls, media/reference/hold/collector behavior, caller disposition and uncertainty remain green. The unchanged original independent database, HTTP, command/fault and concurrent-process probes also run; their exact counts are in the ledger.

Frozen Course/FAQ behavior, caller profiles, both engine drivers, media/schema/reference controls, Blog publication/UTC/inverse concurrency, Category/Course controls and all native fault suites pass in the named native lanes. The historical/source group covers G03/RV29/RV30/RV17 outcome classes and the finite source contract. Static source checks are not SQL durability proofs; original gated runtime classes are not silently certified by replacement outcome coverage.

## 10. Fresh runtime and independently recounted ledger

PHP/mysqlnd **8.4.26**, PHPUnit **12.5.19**, MariaDB **11.8.9** and the retained Node **22.14.0** test runtime were used. All **122** installed version/source/dist records match the lock. Candidate/native and full copies match **630** workspace source/assets/manifest paths exactly. Complete commit-archive comparison covers **630 candidate/629 parent Git paths**, with only disclosed Windows CRLF normalization and no source mismatch after parent fixture completion. No candidate configuration wrapper or user environment copy is used. Native tests require the owned literal `phase_iv_a`; application credentials are isolated database-scoped credentials. Full compatibility overrides apply only to its disposable process.

The separately captured quiescent schema has **37 InnoDB tables**, including Teacher and all native participants, with `utf8mb4_unicode_ci`; the database default is `utf8mb4` / `utf8mb4_unicode_ci` and durable flush is 1. A fresh ordinary Laravel session is UTC with that collation and server-default REPEATABLE READ. The separately opened **native writer profile** is UTC, `utf8mb4_unicode_ci`, **READ COMMITTED**, with no open transaction or remaining native boundary (`E/quiescent-runtime-identity.json`, `E/native-writer-session.json`). The ordinary discovery connection and native mutation connection are therefore distinguished correctly.

Each E `*-result.json` records full command argument arrays, environment overrides, exit and duration; matching logs/XML retain raw outcomes. Native database suites are serialized. The independent reviewer recalculated every case, failure/error/skip and assertion count from individual JUnit nodes in `E/reviewer-independent-ledger.json`; rows overlap and are not summed into an invented unique total.

Common native command inside `/review` is `GE_PHASE_IV_OWNED_DATABASE=phase_iv_a php -d memory_limit=512M -d zend.exception_ignore_args=1 artisan test --compact -d memory_limit=512M -d zend.exception_ignore_args=1 -c phpunit.native.xml --log-junit <output> <files> [--filter=...]`. Engine lanes additionally select their isolated Latin1 engine fixture; fault lanes select the real private proxy. Full uses the unchanged portable configuration with `DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL= GOLDENEYE_RELEASE_CONTAINMENT=false` and `php -d memory_limit=512M artisan test --compact -d memory_limit=512M --log-junit <output>`.

| Run / evidence stem | Cases | Pass | Fail | Error | Skip | Assertions | Seconds | Exit |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| `blog-business-concurrency` | 125 | 125 | 0 | 0 | 0 | 1001 | 97.52 | 0 |
| `blog-engines` | 4 | 4 | 0 | 0 | 0 | 32 | 3.97 | 0 |
| `blog-faults` | 17 | 17 | 0 | 0 | 0 | 614 | 25.8 | 0 |
| `category-business-concurrency` | 60 | 60 | 0 | 0 | 0 | 528 | 50.4 | 0 |
| `category-engines` | 4 | 4 | 0 | 0 | 0 | 36 | 6.48 | 0 |
| `category-faults` | 17 | 17 | 0 | 0 | 0 | 614 | 24.46 | 0 |
| `command-final` | 12 | 12 | 0 | 0 | 0 | 177 | 8.22 | 0 |
| `course-engines` | 4 | 4 | 0 | 0 | 0 | 38 | 4.08 | 0 |
| `course-faq-collision-retry` | 1 | 1 | 0 | 0 | 0 | 19 | 1.38 | 0 |
| `course-faq` | 78 | 78 | 0 | 0 | 0 | 521 | 55.2 | 0 |
| `course-faults` | 16 | 16 | 0 | 0 | 0 | 612 | 24.33 | 0 |
| `course-http-media` | 30 | 30 | 0 | 0 | 0 | 313 | 23.45 | 0 |
| `course-profile` | 7 | 7 | 0 | 0 | 0 | 53 | 5.83 | 0 |
| `fresh-form-candidate` | 1 | 1 | 0 | 0 | 0 | 25 | 2.07 | 0 |
| `fresh-form-parent-exact` | 1 | 0 | 1 | 0 | 0 | 10 | 2.18 | 1 |
| `fresh-form-parent-qualified` | 1 | 0 | 1 | 0 | 0 | 10 | 1.86 | 1 |
| `fresh-form-parent` | — | — | — | — | — | — | 0.16 | 255 |
| `fresh-independent-candidate` | 7 | 4 | 3 | 0 | 0 | 165 | 6.09 | 1 |
| `fresh-legacy-parent-exact` | 4 | 1 | 3 | 0 | 0 | 40 | 4.17 | 1 |
| `fresh-legacy-parent-qualified` | 4 | 1 | 3 | 0 | 0 | 40 | 3.81 | 1 |
| `fresh-legacy-parent` | — | — | — | — | — | — | 0.16 | 255 |
| `full-final` | 2728 | 2485 | 0 | 1 | 242 | 24757 | 598.22 | 2 |
| `historical-source-contract` | 37 | 37 | 0 | 0 | 0 | 694 | 27.8 | 0 |
| `original-command-faults` | 4 | 4 | 0 | 0 | 0 | 34 | 4.76 | 0 |
| `original-concurrency` | 5 | 5 | 0 | 0 | 0 | 63 | 7.17 | 0 |
| `original-d01-browser-candidate` | 1 | 1 | 0 | 0 | 0 | 8 | 1.91 | 0 |
| `original-d01-browser-parent-exact` | 1 | 0 | 1 | 0 | 0 | 7 | 1.92 | 1 |
| `original-d01-browser-parent-qualified` | 1 | 0 | 1 | 0 | 0 | 7 | 2 | 1 |
| `original-d01-browser-parent` | — | — | — | — | — | — | 0.15 | 255 |
| `original-d01-database-candidate` | 1 | 1 | 0 | 0 | 0 | 11 | 1.82 | 0 |
| `original-d01-database-parent-exact` | 1 | 0 | 1 | 0 | 0 | 9 | 1.93 | 1 |
| `original-d01-database-parent-qualified` | 1 | 0 | 1 | 0 | 0 | 9 | 1.79 | 1 |
| `original-d01-database-parent` | — | — | — | — | — | — | 0.21 | 255 |
| `original-database-all` | 3 | 3 | 0 | 0 | 0 | 32 | 3.07 | 0 |
| `original-http-all` | 4 | 4 | 0 | 0 | 0 | 45 | 4.09 | 0 |
| `root-noop` | 2 | 2 | 0 | 0 | 0 | 16 | 2.33 | 0 |
| `teacher-engines` | 4 | 4 | 0 | 0 | 0 | 36 | 6.28 | 0 |
| `teacher-faults` | 17 | 17 | 0 | 0 | 0 | 614 | 22.95 | 0 |
| `teacher-functional` | 55 | 55 | 0 | 0 | 0 | 516 | 45.52 | 0 |
| `teacher-native` | 15 | 15 | 0 | 0 | 0 | 134 | 14.17 | 0 |

The fresh unfiltered full suite is **2,728 cases; 2,485 passed; 242 skipped; zero assertion failures; one error; 24,757 assertions; exit 2**. The previously reported **2,486 passed / zero errors / 24,775 assertions was not reproduced by this full run**. The single setup collision and separate unchanged diagnostic pass are explained below; neither is hidden or substituted into the full totals.

Of **242** full-suite skips, this reviewer independently matched **145 exact class/case identities** to fresh successful native executions; **97** original runtime/queue/target-specific cases remain unqualified in their required environments. The full suite itself still skipped all 242. All eight new maintained command-native cases and all 36 Teacher native/fault cases have separate native passes. Exact identities and matches are in `E/reviewer-independent-skips.json`. This split does not turn a skipped full-suite case into a full-suite pass.

| Full-suite skipped class | Cases | Exact fresh native matches |
|---|---:|---:|
| `Console\Commands\ReconcileTeacherSocialLinksNativeTest` | 8 | 8 |
| `CourseSelectiveContainmentTest` | 4 | 0 |
| `Ge0gG03ReconnectIntegrityTest` | 1 | 0 |
| `Ge0gMySqlApplicationTest` | 32 | 0 |
| `Ge0gMySqlSlugCollationTest` | 5 | 0 |
| `Ge0gNativeRuntimeTest` | 13 | 0 |
| `Ge0gRuntimePreflightTest` | 4 | 0 |
| `Ge0rR3DatabaseEngineQualificationTest` | 4 | 0 |
| `Ge0rR3DeliveryEvidenceTest` | 3 | 0 |
| `Ge0rR3QueueTopologyTest` | 4 | 0 |
| `HostingerNativeContainmentTest` | 3 | 0 |
| `QueueConnectionResolutionTest` | 6 | 0 |
| `QueueConsumptionCoverageTest` | 11 | 0 |
| `QueueEffectiveNameTest` | 6 | 0 |
| `QueueFailoverSafetyTest` | 1 | 0 |
| `SharedHostingBlogCorrectionNativeTest` | 11 | 11 |
| `SharedHostingBlogNativeFaultTest` | 17 | 17 |
| `SharedHostingBlogNativeQualificationTest` | 12 | 12 |
| `SharedHostingCategoryNativeFaultTest` | 17 | 17 |
| `SharedHostingCategoryNativeTest` | 17 | 17 |
| `SharedHostingCourseCorrectionNativeTest` | 11 | 11 |
| `SharedHostingNativeFaultTest` | 16 | 16 |
| `SharedHostingTeacherNativeFaultTest` | 17 | 17 |
| `SharedHostingTeacherNativeTest` | 19 | 19 |

## 11. First unsuccessful fixture evidence

The fresh unfiltered full run completed with **one error**, before the FAQ feature actions in `SharedHostingCourseCorrectionTest::test_admin_faq_parent_and_selection_create_update_delete_are_atomic_and_receipted`. The second ordinary `Course::factory()->create()` at line 94 generated `Data Science 109` / `data-science-109`, duplicating the first fixture's unique slug. The unchanged factory chooses eight labels and numbers 100–400 without unique generation and derives the slug. The SQL/error and source prove a random fixture collision; they do not establish another application defect. The same unchanged test then passes separately in the same full fixture (**1/19 assertions**, `course-faq-collision-retry`). Its failed full-run instance had only one setup assertion; the unexecuted 18 assertions explain 24,775 versus 24,757, but the singular pass does **not** retroactively make the full run green. No factory, committed test, random-data setting or assertion was changed; no replacement full run is claimed.

The first four parent invocations exited **255 before PHPUnit** because an absolute host vendor symlink could not resolve inside the parent container. Those raw outputs remain (`original-d01-*-parent`, `fresh-form-parent`, `fresh-legacy-parent`); they are not product failures or passes. Supplying a fixture-local vendor copy allowed separately labelled `*-parent-qualified` runs, whose behavioral failures remain preserved.

An independent source check also caught two tracked parent files omitted by the fixture clone's recursive vendor-name exclusion: `public/vendor/sweetalert/sweetalert.all.js` and `resources/views/vendor/sweetalert/alert.blade.php`. The initial mismatching check remains `E/source-identity-before-fixture-completion.json`. Candidate and full fixtures contained both from the start. The parent alone was completed from exact candidate/parent-identical blobs, then all decisive parent probes reran unchanged under **`*-parent-exact`** labels after zero-mismatch commit comparison. Earlier qualified outputs are retained, not relabeled. No candidate application or committed test was repaired to obtain these results.

The first commit inventory silently omitted seven Unicode Lightning Blade filenames because Git quoted them before a directory-prefix filter. This reviewer independently identified the seven paths (`E/reviewer-git-source-inventory.json`); a fresh Git-archive byte-stream comparison now checks all 630/629 paths and records complete Git-blob hashes. The earlier inventory remains `E/source-identity-before-unicode-inventory-correction.json`. All seven files already existed correctly in the fixtures, so no test source changed or rerun was needed for that inventory correction.

The initial runtime table inventory overlapped a fixture migration and is not used as a complete schema claim; the separately captured quiescent identity above supplies that evidence. Existing first red review/correction evidence and all new D-02 red evidence remain untouched. No failed probe expected outcome was relaxed.

## 12. Security, defaults and target limits

Fresh `composer validate --strict --no-interaction` exits **0**. Fresh locked Composer audit exits **1** with the same unresolved advisories: `symfony/http-foundation` **CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4**, and `symfony/yaml` **CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z**. Raw audit JSON supplies no severity; none is invented. **PRE-PRODUCTION SECURITY GATE remains open.** Dependencies/locks were not modified.

This reviewer independently ran all five workspace `config:show` commands: Course=false, Blog=false, Category=false, Teacher=false, global containment=true (`E/reviewer-cli-flags.json`). Source defaults and project environment remain unchanged. Test opt-ins and the full compatibility containment override are process-local disposable-fixture settings. No production activation is implied.

Actual Hostinger web/CLI/session/engine/filesystem/private serving/cron, storage durability, backup/restore, legacy-data provenance and cutover qualification remain outstanding. The local MariaDB fixture and two Laravel driver names do not qualify an independent MySQL server, physical power-loss durability, older gated queue/runtime environments, or the actual target. No next CMS slice or production work was started.

## 13. Repository/evidence preservation and cleanup

This reviewer's own final rehash independently confirms **747/747 baseline tracked/nonignored files**, **358/358 preserved old evidence files** and **43/43 historical Expected artwork/probe hashes**, with no mismatch (`E/reviewer-preservation-final.json`). This includes the original FAIL report, original probes/red artifacts, dependency manifests/locks and unchanged project `.env`. HEAD remains the candidate; tracked and staged diffs are empty. Both fresh probe hashes still match the values frozen before execution: ExactMatch `3a658b3481600774e8e9d0e904d4f717eea642777602d961a956e6c9b00e2591`; Form `1461b9498f69610c96cc995b1e678ea501d781929718cff499579199302190f1`. Runtime original-probe copies match their preserved source hashes.

The operator retained the disposable database dump (52,202 bytes, SHA-256 `91ef6a24eb166e52612334a20927f7a877cb406bf195168722e314a39db8f40a`) and verified the exported full XML against its container SHA-256. All five review-owned containers (`ge-dci-native`, `ge-dci-parent`, `ge-dci-full`, `ge-dci-full-unused`, `ge-dci-db`), the identified fault proxy and the task-started private daemon are stopped. The cleanup record shows no remaining running container and the daemon process absent. Runtime source/data/logs and old evidence are retained; no unrelated process/data was removed (`E/final-runtime-cleanup.json`).

No application/committed-test fix, dependency update, production data/configuration mutation or production migration, push, merge, deployment, feature activation or containment disabling occurred. Original reports, red probes, artwork and unrelated files remain. The requested root report is the sole added nonignored review deliverable; new probes/evidence are confined to E. No review commit is created.

## 14. Exact next action and verdict

Authorize a targeted correction of **D-02's legacy current-value exact-match predicate**, preserve these red probes, and request fresh independent revalidation of the resulting command-only change, including a completed green full suite. Keep the corrected native D-01 behavior and accepted owner untouched. Keep all four opt-ins OFF and global containment ON. Do not freeze Slice D or begin the next CMS slice under this review. Composer remediation and actual Hostinger qualification remain separate pre-production gates.

**FAIL**

**PHASE IV SHARED-HOSTING SLICE D CORRECTION INDEPENDENT REVIEW FAILED — TARGETED CORRECTION REQUIRED**

## Appendix — complete correction diff

The following is the full unmodified parent-to-candidate diff for all three correction paths. It is assessment input, not a review-applied patch.

```diff
diff --git a/app/Console/Commands/ReconcileTeacherSocialLinks.php b/app/Console/Commands/ReconcileTeacherSocialLinks.php
index 6a8b3a4..1f1e34e 100644
--- a/app/Console/Commands/ReconcileTeacherSocialLinks.php
+++ b/app/Console/Commands/ReconcileTeacherSocialLinks.php
@@ -37,8 +37,9 @@ public function handle(): int
             return self::FAILURE;
         }
 
-        $facebookMatches = Teacher::query()->where('facebook_url', self::FACEBOOK_URL)->count();
-        $linkedinMatches = Teacher::query()->where('linkedin_url', self::LINKEDIN_URL)->count();
+        $selection = $this->compileReconciliation();
+        $facebookMatches = count($selection['matches']['facebook_url']);
+        $linkedinMatches = count($selection['matches']['linkedin_url']);
 
         $this->table(
             ['Teacher field', 'Exact institutional URL', 'Matches'],
@@ -55,42 +56,74 @@ public function handle(): int
         }
 
         if (config('goldeneye.phase_iv_teachers') === true) {
-            return $this->applyNativeReconciliation();
+            return $this->applyNativeReconciliation($selection['plans'], $facebookMatches + $linkedinMatches);
         }
 
-        DB::transaction(function (): void {
-            Teacher::query()
+        if ($selection['plans'] === []) {
+            $this->info('0 exact institutional Teacher social value(s) cleared.');
+
+            return self::SUCCESS;
+        }
+
+        $cleared = DB::transaction(function () use ($selection): int {
+            $facebookCleared = Teacher::query()
+                ->whereIn('id', $selection['matches']['facebook_url'])
                 ->where('facebook_url', self::FACEBOOK_URL)
                 ->update(['facebook_url' => null]);
 
-            Teacher::query()
+            $linkedinCleared = Teacher::query()
+                ->whereIn('id', $selection['matches']['linkedin_url'])
                 ->where('linkedin_url', self::LINKEDIN_URL)
                 ->update(['linkedin_url' => null]);
+
+            return $facebookCleared + $linkedinCleared;
         });
 
         Cache::forget(PublicCacheDependencies::AboutTeachers);
-        $this->info(($facebookMatches + $linkedinMatches).' exact institutional Teacher social value(s) cleared.');
+        $this->info($cleared.' exact institutional Teacher social value(s) cleared.');
 
         return self::SUCCESS;
     }
 
-    private function applyNativeReconciliation(): int
+    /**
+     * @return array{
+     *     plans: list<array{id: int, receipt: string, attributes: array<string, int|null>}>,
+     *     matches: array{facebook_url: list<int>, linkedin_url: list<int>}
+     * }
+     */
+    private function compileReconciliation(): array
     {
-        if (DB::connection()->transactionLevel() !== 0) {
-            throw new LogicException('Teacher reconciliation requires its own enrolled caller root.');
-        }
         $plans = [];
-        $cleared = 0;
+        $matches = ['facebook_url' => [], 'linkedin_url' => []];
         foreach (Teacher::query()->where('facebook_url', self::FACEBOOK_URL)->orWhere('linkedin_url', self::LINKEDIN_URL)->orderBy('id')->get() as $teacher) {
-            $attributes = ['_expected_revision' => (int) $teacher->getRawOriginal('content_revision')];
+            $attributes = [];
             foreach (['facebook_url' => self::FACEBOOK_URL, 'linkedin_url' => self::LINKEDIN_URL] as $field => $institutional) {
                 if ($teacher->getRawOriginal($field) === $institutional) {
                     $attributes[$field] = null;
-                    $cleared++;
+                    $matches[$field][] = (int) $teacher->getKey();
                 }
             }
+            if ($attributes === []) {
+                continue;
+            }
+            $attributes['_expected_revision'] = (int) $teacher->getRawOriginal('content_revision');
             $plans[] = ['id' => (int) $teacher->getKey(), 'receipt' => (string) Str::uuid(), 'attributes' => $attributes];
         }
+
+        return ['plans' => $plans, 'matches' => $matches];
+    }
+
+    /** @param list<array{id: int, receipt: string, attributes: array<string, int|null>}> $plans */
+    private function applyNativeReconciliation(array $plans, int $cleared): int
+    {
+        if (DB::connection()->transactionLevel() !== 0) {
+            throw new LogicException('Teacher reconciliation requires its own enrolled caller root.');
+        }
+        if ($plans === []) {
+            $this->info('0 exact institutional Teacher social value(s) cleared.');
+
+            return self::SUCCESS;
+        }
         $profile = app(SharedHostingConnectionProfile::class);
         $mutation = app(CourseMutation::class);
         $connection = $profile->open();
diff --git a/tests/Feature/Console/Commands/ReconcileTeacherSocialLinksNativeTest.php b/tests/Feature/Console/Commands/ReconcileTeacherSocialLinksNativeTest.php
new file mode 100644
index 0000000..21b6dc0
--- /dev/null
+++ b/tests/Feature/Console/Commands/ReconcileTeacherSocialLinksNativeTest.php
@@ -0,0 +1,205 @@
+<?php
+
+namespace Tests\Feature\Console\Commands;
+
+use App\Models\Teacher;
+use App\Models\User;
+use App\Services\CourseMutation;
+use App\Support\CourseMutationRejected;
+use App\Support\NativeMutationBoundary;
+use App\Support\PublicCacheDependencies;
+use Database\Seeders\RoleSeeder;
+use Illuminate\Database\Events\QueryExecuted;
+use Illuminate\Support\Facades\Cache;
+use Illuminate\Support\Facades\DB;
+use Illuminate\Support\Str;
+use PHPUnit\Framework\Attributes\DataProvider;
+use Tests\TestCase;
+
+class ReconcileTeacherSocialLinksNativeTest extends TestCase
+{
+    private const FacebookUrl = 'https://www.facebook.com/goldeneyeacademy';
+
+    private const LinkedinUrl = 'https://www.linkedin.com/company/golden-eye-academy/';
+
+    protected function setUp(): void
+    {
+        parent::setUp();
+        if (config('database.default') !== 'mysql') {
+            $this->markTestSkipped('Requires the owned MariaDB collation qualification fixture.');
+        }
+        $this->assertSame('phase_iv_a', config('database.connections.mysql.database'));
+        $this->assertSame('phase_iv_a', getenv('GE_PHASE_IV_OWNED_DATABASE'));
+        $this->assertSame('utf8mb4_unicode_ci', config('database.connections.mysql.collation'));
+        config(['goldeneye.phase_iv_teachers' => false]);
+        $this->artisan('migrate:fresh', ['--force' => true, '--no-interaction' => true])->assertExitCode(0);
+    }
+
+    protected function tearDown(): void
+    {
+        DB::purge();
+        parent::tearDown();
+    }
+
+    /** @return iterable<string, array{array<string, string>, bool}> */
+    public static function nonexactLinks(): iterable
+    {
+        yield 'Facebook case variant' => [['facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy'], true];
+        yield 'LinkedIn case variant' => [['linkedin_url' => 'https://www.linkedin.com/company/Golden-Eye-Academy/'], true];
+        yield 'SQL trailing-space match' => [['facebook_url' => self::FacebookUrl.' '], true];
+        yield 'unrelated personal profile' => [['facebook_url' => 'https://www.facebook.com/personal-profile', 'linkedin_url' => 'https://www.linkedin.com/in/personal-profile'], false];
+    }
+
+    #[DataProvider('nonexactLinks')]
+    public function test_no_exact_values_preserve_authority_pending_receipts_and_cache(array $links, bool $sqlCandidate): void
+    {
+        $teacher = Teacher::factory()->create($links);
+        $candidates = Teacher::query()->where('facebook_url', self::FacebookUrl)->orWhere('linkedin_url', self::LinkedinUrl)->count();
+        $this->assertSame($sqlCandidate ? 1 : 0, $candidates);
+        config(['goldeneye.phase_iv_teachers' => true]);
+        app(CourseMutation::class)->saveTeacher((string) Str::uuid(), 'test:pending', $teacher->id, ['bio' => 'Previously committed profile']);
+        Cache::put(PublicCacheDependencies::AboutTeachers, 'keep existing cache');
+        $before = $this->authoritySnapshot();
+
+        for ($attempt = 0; $attempt < 2; $attempt++) {
+            $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])
+                ->expectsOutputToContain('0 exact institutional Teacher social value(s) cleared.')
+                ->assertSuccessful();
+            $this->assertSame($before, $this->authoritySnapshot());
+            $this->assertSame('keep existing cache', Cache::get(PublicCacheDependencies::AboutTeachers));
+            $this->assertFalse(NativeMutationBoundary::active());
+        }
+    }
+
+    public function test_dry_run_and_apply_count_only_exact_fields_and_preserve_other_owners(): void
+    {
+        $both = Teacher::factory()->create(['facebook_url' => self::FacebookUrl, 'linkedin_url' => self::LinkedinUrl]);
+        $facebook = Teacher::factory()->create(['facebook_url' => self::FacebookUrl, 'linkedin_url' => 'https://www.linkedin.com/in/personal-profile']);
+        $linkedin = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy', 'linkedin_url' => self::LinkedinUrl]);
+        $variant = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy', 'linkedin_url' => 'https://www.linkedin.com/company/Golden-Eye-Academy/']);
+        $personal = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/personal-profile']);
+        $untouched = [$variant->fresh()->getRawOriginal(), $personal->fresh()->getRawOriginal()];
+        config(['goldeneye.phase_iv_teachers' => true]);
+        $before = $this->authoritySnapshot();
+        $headers = ['Teacher field', 'Exact institutional URL', 'Matches'];
+        $rows = [['facebook_url', self::FacebookUrl, 2], ['linkedin_url', self::LinkedinUrl, 2]];
+
+        $this->artisan('goldeneye:reconcile-teacher-social-links')
+            ->expectsTable($headers, $rows)
+            ->expectsOutputToContain('Dry run complete')
+            ->assertSuccessful();
+        $this->assertSame($before, $this->authoritySnapshot());
+
+        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])
+            ->expectsTable($headers, $rows)
+            ->expectsOutputToContain('4 exact institutional Teacher social value(s) cleared.')
+            ->assertSuccessful();
+        $this->assertNull($both->fresh()->facebook_url);
+        $this->assertNull($both->fresh()->linkedin_url);
+        $this->assertNull($facebook->fresh()->facebook_url);
+        $this->assertSame('https://www.linkedin.com/in/personal-profile', $facebook->fresh()->linkedin_url);
+        $this->assertNull($linkedin->fresh()->linkedin_url);
+        $this->assertSame('https://www.facebook.com/GoldenEyeAcademy', $linkedin->fresh()->facebook_url);
+        $this->assertSame($untouched, [$variant->fresh()->getRawOriginal(), $personal->fresh()->getRawOriginal()]);
+        $this->assertDatabaseCount('cms_mutations', 3);
+        $this->assertDatabaseCount('cms_content_documents', 3);
+        foreach ([$both, $facebook, $linkedin] as $teacher) {
+            $this->assertSame(1, (int) $teacher->fresh()->getRawOriginal('content_revision'));
+        }
+        $after = $this->authoritySnapshot();
+        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])
+            ->expectsTable($headers, [['facebook_url', self::FacebookUrl, 0], ['linkedin_url', self::LinkedinUrl, 0]])
+            ->expectsOutputToContain('0 exact institutional Teacher social value(s) cleared.')
+            ->assertSuccessful();
+        $this->assertSame($after, $this->authoritySnapshot());
+    }
+
+    public function test_open_cookie_session_form_remains_valid_after_zero_exact_reconciliation(): void
+    {
+        $teacher = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy', 'status' => 'active']);
+        $this->seed(RoleSeeder::class);
+        $admin = User::factory()->create();
+        $admin->assignRole('Admin');
+        $this->actingAs($admin);
+        $this->withoutVite();
+        config(['goldeneye.phase_iv_teachers' => true]);
+        $response = $this->get(route('admin.teachers.edit', $teacher))->assertOk();
+        $document = new \DOMDocument;
+        $previous = libxml_use_internal_errors(true);
+        try {
+            $document->loadHTML($response->getContent());
+        } finally {
+            libxml_clear_errors();
+            libxml_use_internal_errors($previous);
+        }
+        $xpath = new \DOMXPath($document);
+        $receipt = $xpath->evaluate('string(//input[@name="mutation_id"]/@value)');
+        $revision = $xpath->evaluate('string(//input[@name="teacher_revision"]/@value)');
+        $this->assertTrue(Str::isUuid($receipt));
+        $this->assertSame('0', $revision);
+        $this->withCookie(config('session.cookie'), session()->getId());
+        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])
+            ->expectsOutputToContain('0 exact institutional Teacher social value(s) cleared.')
+            ->assertSuccessful();
+        $this->put(route('admin.teachers.update', $teacher), [
+            'name' => $teacher->name, 'designation' => $teacher->designation, 'status' => 'active',
+            'facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy', 'bio' => 'Saved from the open form',
+            'mutation_id' => $receipt, 'mutation_scope' => 'teacher/v1', 'teacher_revision' => $revision,
+        ])->assertRedirect(route('admin.teachers.index'))->assertSessionHasNoErrors();
+        $this->assertSame('Saved from the open form', $teacher->fresh()->bio);
+        $this->assertDatabaseCount('cms_mutations', 1);
+        $this->assertDatabaseHas('cms_mutations', ['id' => $receipt, 'scope' => 'teacher/v1']);
+    }
+
+    /** @return iterable<string, array{bool}> */
+    public static function changedOwners(): iterable
+    {
+        yield 'new revision' => [false];
+        yield 'deleted owner' => [true];
+    }
+
+    #[DataProvider('changedOwners')]
+    public function test_changed_late_owner_rejects_the_whole_compiled_command(bool $delete): void
+    {
+        $first = Teacher::factory()->create(['facebook_url' => self::FacebookUrl]);
+        $second = Teacher::factory()->create(['facebook_url' => self::FacebookUrl]);
+        config(['goldeneye.phase_iv_teachers' => true]);
+        $mutation = app(CourseMutation::class);
+        $changed = false;
+        DB::listen(function (QueryExecuted $event) use (&$changed, $second, $mutation, $delete): void {
+            if (! $changed && str_contains($event->sql, 'select * from `teachers`') && str_contains($event->sql, 'order by `id`')) {
+                $changed = true;
+                if ($delete) {
+                    $mutation->deleteTeacher((string) Str::uuid(), 'test:competitor', $second->id);
+                } else {
+                    $mutation->saveTeacher((string) Str::uuid(), 'test:competitor', $second->id, ['bio' => 'Committed competing edit']);
+                }
+            }
+        });
+        try {
+            $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])->run();
+            $this->fail('The compiled late owner must reject without committing an earlier row.');
+        } catch (CourseMutationRejected $exception) {
+            $this->assertSame($delete ? 'teacher' : 'teacher_revision', $exception->field);
+        }
+        $this->assertTrue($changed);
+        $this->assertSame(self::FacebookUrl, $first->fresh()->facebook_url);
+        $this->assertSame(0, (int) $first->fresh()->getRawOriginal('content_revision'));
+        $this->assertDatabaseCount('cms_mutations', 1);
+        $this->assertSame('test:competitor', DB::table('cms_mutations')->value('actor'));
+        $this->assertFalse(NativeMutationBoundary::active());
+    }
+
+    /**
+     * @return array<string, list<array<string, mixed>>>
+     */
+    private function authoritySnapshot(): array
+    {
+        $snapshot = [];
+        foreach (['teachers', 'cms_content_documents', 'cms_mutations'] as $table) {
+            $snapshot[$table] = DB::table($table)->orderBy('id')->get()->map(static fn (object $row): array => (array) $row)->all();
+        }
+
+        return $snapshot;
+    }
+}
diff --git a/tests/Feature/Console/Commands/ReconcileTeacherSocialLinksTest.php b/tests/Feature/Console/Commands/ReconcileTeacherSocialLinksTest.php
index 19527b3..d1f9dfc 100644
--- a/tests/Feature/Console/Commands/ReconcileTeacherSocialLinksTest.php
+++ b/tests/Feature/Console/Commands/ReconcileTeacherSocialLinksTest.php
@@ -3,7 +3,9 @@
 namespace Tests\Feature\Console\Commands;
 
 use App\Models\Teacher;
+use App\Support\PublicCacheDependencies;
 use Illuminate\Foundation\Testing\RefreshDatabase;
+use Illuminate\Support\Facades\Cache;
 use Tests\TestCase;
 
 class ReconcileTeacherSocialLinksTest extends TestCase
@@ -76,4 +78,35 @@ public function test_production_apply_requires_explicit_backup_confirmation(): v
             $this->app->detectEnvironment(fn (): string => $originalEnvironment);
         }
     }
+
+    public function test_legacy_apply_uses_exact_selected_ids_and_leaves_variants_unchanged(): void
+    {
+        $exact = Teacher::factory()->create(['facebook_url' => self::FACEBOOK_URL, 'linkedin_url' => self::LINKEDIN_URL]);
+        $facebookVariant = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/GoldenEyeAcademy']);
+        $linkedinVariant = Teacher::factory()->create(['linkedin_url' => 'https://www.linkedin.com/company/Golden-Eye-Academy/']);
+        $personal = Teacher::factory()->create(['facebook_url' => 'https://www.facebook.com/personal-profile']);
+        $before = [$facebookVariant->fresh()->getRawOriginal(), $linkedinVariant->fresh()->getRawOriginal(), $personal->fresh()->getRawOriginal()];
+
+        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])
+            ->expectsTable(['Teacher field', 'Exact institutional URL', 'Matches'], [
+                ['facebook_url', self::FACEBOOK_URL, 1],
+                ['linkedin_url', self::LINKEDIN_URL, 1],
+            ])
+            ->expectsOutputToContain('2 exact institutional Teacher social value(s) cleared.')
+            ->assertSuccessful();
+        $this->assertNull($exact->fresh()->facebook_url);
+        $this->assertNull($exact->fresh()->linkedin_url);
+        $this->assertSame($before, [$facebookVariant->fresh()->getRawOriginal(), $linkedinVariant->fresh()->getRawOriginal(), $personal->fresh()->getRawOriginal()]);
+
+        Cache::put(PublicCacheDependencies::AboutTeachers, 'keep unchanged cache');
+        $this->artisan('goldeneye:reconcile-teacher-social-links', ['--apply' => true])
+            ->expectsTable(['Teacher field', 'Exact institutional URL', 'Matches'], [
+                ['facebook_url', self::FACEBOOK_URL, 0],
+                ['linkedin_url', self::LINKEDIN_URL, 0],
+            ])
+            ->expectsOutputToContain('0 exact institutional Teacher social value(s) cleared.')
+            ->assertSuccessful();
+        $this->assertSame('keep unchanged cache', Cache::get(PublicCacheDependencies::AboutTeachers));
+        $this->assertDatabaseCount('cms_mutations', 0);
+    }
 }
```
