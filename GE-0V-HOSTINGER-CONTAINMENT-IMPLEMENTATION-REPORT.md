# GE-0V — Hostinger containment implementation

Qualification date: 2026-10-13, Asia/Katmandu. Qualified local commit: `731fbfb950812ef0446c96071a5a939bf7e72ab2`. This is local implementation qualification of the intentionally reduced feature set; fresh independent review and target validation remain separate.

## 1. Starting candidate

Parent: `68e646a55d51cf2de794dd2fd3b1a2c73a3f9f25`. Starting branch: `review/ge0r-r3-ir001-independent`. Governing decision: `GE-0V-HOSTINGER-FEATURE-CONTAINMENT-AUDIT.md`, followed by the owner's attached implementation instruction. The starting preservation manifest records 34,474 original files and verifies the prior 34,461-file baseline exactly.

## 2. Owner containment decision

Retain Hostinger Business Web Hosting and implement complete containment of the affected CMS operations. No optional file-free Blog, Category, Teacher or Notice creation exception is retained. This intentionally reduces first-release editing functionality. No claim is made that stock Laravel fulfills historical G03/RV29/RV30 guarantees.

## 3. Exact disabled surface

Six resource controllers have `store`, `update` and `destroy` blocked: Course, Blog, CourseCategory, Teacher, Testimonial and Notice. Branding blocks `update`, `storeAsset`, `destroyAsset` and `purgeAssets`. Media blocks `store`. This is 23 controller actions and 29 action/HTTP-method combinations. GET lists/forms/previews and separately audited status/featured controls remain available. Section 15 records every affected route.

## 4. Stock connector/resolver restoration

When containment is enabled, AppServiceProvider explicitly binds Laravel's `MySqlConnector` and registers Laravel's `MySqlConnection` resolver. Explicit registration also replaces a historical static resolver left by a previous application boot in a test process. Actual native PDO is ordinary PDO, not the historical continuity interface. No driver evasion, catch-1142 fallback, transaction disablement, dependency change or persistent-PDO opt-in was introduced. Historical mysql connector/PDO/connection internals and historical SQLite registrations remain preserved.

## 5. Listener change

The global G03 `TransactionCommitting` listener is registered only in explicitly disabled containment mode. Fresh contained transactions commit without resolving UploadTransactionSafety. Historical mode requires the actual boolean false configuration value; default, absent and malformed values fail closed. Historical qualification is labelled separately below.

## 6. HTTP gating

`ReleaseContainment` defines the exact controller/action/verb matrix. `EnforceReleaseContainment` runs before route model binding and FormRequest resolution, after existing authentication/role protections. The administrative group carries its alias. Invalid or nonexistent model IDs therefore cannot reach binding, persistence or uploads for blocked actions. Browser requests receive an explicit 503 page; JSON receives 503 and `This operation is temporarily unavailable while maintenance is in progress.` No success response or silent discard is used.

## 7. Shared/direct-call guarding

First-entry guards precede mutation, PDO access, try/catch cleanup and enrollment in uploadAsset, persistWithUploadedAssets, compensateUploadedAssets, deleteAsset, destroyWithAsset and afterAssetCommit. UploadTransactionSafety guards beginAttempt, bindCallbacksToConnection and compensationCallback creation and execution. UploadTransactionAttempt construction is guarded as well. HasSlugRedirects guards delete and deleteOrFail; Course/Blog model-driven destroy flows into the guarded delete. Existing safety algorithms were not rewritten or weakened.

## 8. Fresh-process proof

Native qualification launches fresh application processes with containment set before bootstrap. Separate queue workers also bootstrap afresh. Factory/PDO checks and ordinary commits prove the contained factory and inactive listener. No supported operation enrolls an advanced attempt or receipt. A synthetic dormant callback test verifies rejection before receipt consumption; this is defense at the entry point, not proof that hot-switching a live process is safe.

Future deployment requirement: **old worker/request processes must retire before contained workers begin processing supported traffic**. Clear/rebuild stale configuration and route caches as part of a separately authorized deployment. Never turn containment on inside an old active process and assume its PDO, managers, callbacks or receipts were replaced. No production process action occurred here.

## 9. Foreign-transaction rejection proof

Seventeen entry classes each run with same-PDO and different-connection/PDO caller roots: 34 cases. Independent PDO reads cannot see the pending caller sentinel after rejection. Owner PDO identity, active transaction, logical level and transaction manager identity remain intact. Rejection preserves the exact injected primary exception instance. No cleanup body runs, new attempts/callbacks are not enrolled, and an existing synthetic receipt is not consumed. The caller explicitly rolls back ordinary cases and explicitly commits dormant-callback cases; the independent observer then sees only the caller's chosen durable outcome. This is containment proof, not native root-replacement equivalence.

## 10. Existing-media preservation

Each of 58 base blocked-request cases snapshots SiteSetting rows, exact protected file hash/size and five-file fixture count, with and without file uploads. Business tables remain unchanged, no transaction begins, and safety remains unresolved. Direct-call cases preserve existing Course/Blog rows and exact file bytes. Additional method-override/removal/invalid-upload coverage is recorded in the final test results. All original public assets, generated cover images, business profile photos, historical probes and prior reports are protected by the preservation manifest. No media purge executes: its HTTP request is rejected before the controller.

## 11. Supported functionality proof

Contained tests exercise homepage and public content routes, course/blog reads, sitemap/robots, FAQ CRUD/pivots, ServicePillar CRUD, SEO writes, status/featured controls, clean rollback/savepoints, ordinary/cache callbacks, reconnect, Contact/Join Now/newsletter and submission administration. Native auth/settings/staff/public-submission/analytics coverage passes 72 applicable tests. Native staff equivalents also prove uppercase permanent-address protection and foreign-key rejection without role/account loss.

Two existing StaffManagement tests have SQLite-specific fixtures: creating an uppercase duplicate of the setup admin conflicts with MariaDB's case-insensitive unique index; schema creation inside RefreshDatabase's outer transaction implicitly commits on MariaDB and invalidates a later savepoint. Their original failed native outputs are retained. Neither historical assertion was changed. Both run in the complete SQLite regression, and two new contained DatabaseTruncation controls prove the intended protections on native MariaDB. This precise exclusion is not a blanket suite skip.

## 12. Queue proof

Real DatabaseQueue workers share only the isolated native database. Eleven jobs include eight concurrent jobs, ordinary success, release/retry and permanent failure. Two independent worker PIDs complete ten jobs exactly once; retry and permanent failure each start twice. Failure has zero completed events, exactly one failed-job row, and no jobs remain. ContactMail uses a real isolated array transport through a worker, with one message and exact body verification. DatabaseBatchRepository commit/rollback and batch storage pass. Work/Listen extensions, queue topology, reservation algorithms and job payloads are unchanged.

## 13. MariaDB 11.8 / no-PFS proof

Runtime: PHP 8.4.26 with PDO MySQL; MariaDB `11.8.9-MariaDB-ubu2404`. Official MariaDB image digest: `sha256:6422478cb8e159f080fb1d8ccf65101e26fe51385787fde7d16c3b165a331f15`. Application identity is `containment_user`, privileged only for its isolated application database. All four reads against threads, events_transactions_current, setup_instruments and setup_consumers fail with SQLSTATE 42000 / error 1142. The same credential completes supported transactions, CMS, auth, inquiries, queues and batches. Root diagnostic credentials never enter application code or evidence.

Containers have no host-exposed database port or external application traffic; MariaDB and PHP share a private network namespace. Credentials are restricted to task-owned private runtime files, excluded from source archives and exported results. Production was not used as the test database.

## 14. G09–G13 / R3 requalification

Native queue/readiness suites pass 211 tests / 1,191 assertions; four further security/adversarial readiness controls pass / 15 assertions. QueueWorkerSafety, QueueFailoverSafety, QueueConsumptionCoverage, QueueEffectiveName, QueueConnectionResolution, R3 topology, delivery evidence, engine qualification and Phase9ProductionReadiness are covered. Historical tests' default-sync negative control runs with its declared sync fixture; real database lifecycle/concurrency is independently exercised explicitly, so no release queue topology was switched to manufacture success.

The native SQLite-negative readiness control receives an isolated `:memory:` SQLite connection, avoiding the unrelated native DB_DATABASE name becoming a SQLite filename. This fixture-only configuration wrapper leaves the mysql configuration unchanged; the repository database configuration is unmodified. Historical assertions and prior G09–G13/R3 evidence remain intact.

## 15. Acceptance delta ledger

Every row represents intentional temporary release containment. Every restoration requires a separate future implementation and qualification of the original advanced contract or a newly approved safe architecture.

| Action and route | Previous behavior | Contained behavior | Reason |
|---|---|---|---|
| Course store: POST `/admin/courses` | Create course/media | 503 before mutation | G03-dependent persistence |
| Course update: PUT/PATCH `/admin/courses/{course}` | Edit text/media | 503 before mutation | G03-dependent persistence |
| Course destroy: DELETE `/admin/courses/{course}` | Delete course/media/redirect state | 503 before mutation | G03-dependent deletion |
| Blog store: POST `/admin/blog` | Create blog, optionally without file | 503 before mutation | Owner chose whole-action containment |
| Blog update: PUT/PATCH `/admin/blog/{blog}` | Edit text/media | 503 before mutation | G03-dependent persistence |
| Blog destroy: DELETE `/admin/blog/{blog}` | Delete blog/media/redirect state | 503 before mutation | G03-dependent deletion |
| Category store: POST `/admin/categories` | Create category, optionally without file | 503 before mutation | Owner chose whole-action containment |
| Category update: PUT/PATCH `/admin/categories/{category}` | Edit text/media | 503 before mutation | G03-dependent persistence |
| Category destroy: DELETE `/admin/categories/{category}` | Delete category/media | 503 before mutation | G03-dependent deletion |
| Teacher store: POST `/admin/teachers` | Create faculty record, optionally without file | 503 before mutation | Owner chose whole-action containment |
| Teacher update: PUT/PATCH `/admin/teachers/{teacher}` | Edit faculty text/media | 503 before mutation | G03-dependent persistence |
| Teacher destroy: DELETE `/admin/teachers/{teacher}` | Delete faculty/media | 503 before mutation | G03-dependent deletion |
| Testimonial store: POST `/admin/testimonials` | Create testimonial/media | 503 before mutation | G03-dependent persistence |
| Testimonial update: PUT/PATCH `/admin/testimonials/{testimonial}` | Edit text/media | 503 before mutation | G03-dependent persistence |
| Testimonial destroy: DELETE `/admin/testimonials/{testimonial}` | Delete testimonial/media | 503 before mutation | G03-dependent deletion |
| Notice store: POST `/admin/notices` | Create notice, optionally without file | 503 before mutation | Owner chose whole-action containment |
| Notice update: PUT/PATCH `/admin/notices/{notice}` | Edit text/media | 503 before mutation | G03-dependent persistence |
| Notice destroy: DELETE `/admin/notices/{notice}` | Delete notice/media | 503 before mutation | G03-dependent deletion |
| Branding update: POST `/admin/branding/update` | Save branding text/contact/CTA/media | 503 before mutation | Combined G03-dependent save |
| Branding storeAsset: POST `/admin/branding/asset` | Upload/replace branding media | 503 before mutation | G03-dependent upload |
| Branding destroyAsset: DELETE `/admin/branding/asset` | Remove selected media | 503 before mutation | G03-dependent explicit deletion |
| Branding purgeAssets: POST `/admin/branding/asset/purge` | Purge unreferenced media | 503 before mutation | G03-dependent purge |
| Media store: POST `/admin/media` | Upload media to vault | 503 before mutation | G03-dependent upload |

No text-only save or file-free create exception remains for these actions. Existing display URLs, safe toggles, FAQ, ServicePillar, SEO, Staff and inquiry operations are retained. Course/Blog direct model deletion is also unavailable, including commands/services that call these shared paths.

## 16. Source diff

Eight existing files change: AppServiceProvider; UploadTransactionAttempt; UploadTransactionSafety; HasSlugRedirects; InteractsWithAssets; bootstrap/app.php; config/goldeneye.php; routes/web.php. Six files are added: policy, middleware, minimal 503 Blade view and three PHPUnit classes. No migration, dependency, queue implementation, authentication implementation, application database configuration, CSS/JS or existing test assertion changes. Exact staged diff/stat and candidate hashes accompany commit evidence.

Committed diff: **14 files, 816 insertions, 6 deletions**. The three new test files account for 687 inserted lines. The complete patch is `storage/app/ge0v-containment-implementation/commit-diff.patch`; per-file statistics are in `commit-diff-stat.txt` and `commit-identity.json`.

## 17. Tests and retained diagnostics

Test-first HTTP/factory regressions failed before implementation (60 failures); direct regressions failed before implementation (32 cases: 16 errors and 16 failures). Their raw logs/JUnit are preserved. Native focused qualification passes 108 tests / 1,719 assertions, including the final method-override control. Native auth passes 72 / 488, native readiness 211 / 1,191 and additional readiness 4 / 15. These final native lanes total 395 executed tests / 3,413 assertions with zero errors, failures or skips.

Every initial red/setup interruption is retained and classified: missing fixture social/favicon files; missing empty fixture .env; duplicate PHPUnit configuration launch; PHP memory-limit interruption; archive omission of seven Unicode Livewire paths; missing Node for existing notice tests; incorrect expectation for existing `/courses` 301; default-sync and SQLite-negative fixture mismatches; the two native staff fixture assumptions described above. Unicode archive handling was corrected with NUL-delimited git paths; readonly Node 22.14.0 was mounted into the test runtime. No unexplained red is accepted as green.

Pint `--dirty --format agent`, syntax checks for all 13 changed/new PHP files, git diff whitespace checks, Blade compilation and Composer audit pass. Composer reports no advisories or abandoned packages. No CSS/JS changed; original locked built asset bytes are preserved and Phase9 checks verify them. No dependency install/update or frontend rebuild was needed.

## 18. Full regression

Complete default order passes 2,166 tests / 21,729 assertions / 93 explicit native-only skips. The final added method-override control separately passes in that same default fixture (1 test / 41 assertions). Randomized complete regression, fixed seed `20261013`, passes 2,167 tests / 21,770 assertions / the same 93 skips. Both complete runs have zero errors and failures. The one added control explains the exact default/random count difference; application source is identical across both runs.

The complete historical regression explicitly uses containment false to verify unchanged advanced contracts; the new contained test classes bootstrap containment true independently. This mode distinction is essential: passing old advanced mutation tests is historical preservation proof, not permission to run those mutations on Hostinger. Native contained proof is separate and uses the stock factory with genuinely denied PFS access.

The 93 skips comprise 55 historical GE-0G-specific native/PFS cases, 35 native queue/readiness cases and three new native cases. All 35 applicable queue/readiness cases execute in the native 215-test qualification, and all three new native cases execute in the contained 108-test lane. The 55 old GE-0G cases remain gated by their original dedicated MySQL/PFS runtime requirements; they are not relabelled passed or assigned stock-PDO equivalence. Their historical evidence remains exact. The contained release instead proves rejection of their advanced operational entry points and qualifies supported native workflows. `results/full-skip-ledger.json` records each skipped class/count.

Commands and raw outputs are retained in `storage/app/ge0v-containment-implementation/`: `run-lane.py`, `results/`, `junit/`, `test-summary.json`, `evidence-manifest.json`, `qualified-source-comparison.json`, `final-preservation.json`, `static-checks.json` and `composer-audit.json`. Full lanes use PHP memory_limit 512M and the original phpunit.xml. Native lanes use a fixture-only XML selecting the native database; no repository PHPUnit configuration changes.

## 19. P0/P1/P2 register

No demonstrated public data loss, foreign transaction mutation, containment bypass, media deletion, queue regression, authentication bypass or pre-rejection mutation has been identified in completed qualification. Test execution issues are documented in sections 11/17 and retained as diagnostics. Required local regression and preservation checks pass; no implementation P0/P1/P2 remains open. Historical G03 limitations and prior GE-0V target gates are not waived.

| Severity | Implementation finding | Evidence/disposition |
|---|---|---|
| P0 | None demonstrated | Native rejection, media and queue checks pass; no production actions |
| P1 | None demonstrated | Same/different PDO caller roots, early gates, auth/roles and supported transactions pass |
| P2 | None demonstrated | Fixture execution issues explained and retained; complete default/random and static checks pass |

No historical target blocker is relabelled resolved by this implementation. Lack of live Hostinger staging and remaining operational target gates retain their prior scope.

## 20. Commit identity

One focused local atomic commit was created after all qualification succeeded:

- Parent: `68e646a55d51cf2de794dd2fd3b1a2c73a3f9f25`
- Commit: `731fbfb950812ef0446c96071a5a939bf7e72ab2`
- Branch: `codex/hostinger-release-containment`
- Subject: `Contain G03-dependent CMS operations for Hostinger`
- Scope: exactly the 14 application/test/view files in section 16; 816 insertions / 6 deletions.

The commit gate checked successful JUnit counts, zero errors/failures, exact candidate hashes, preservation, exact staged paths and frozen parent before committing. After committing it verified the parent, exact committed paths and clean tracked/staged state. Requested report and ignored evidence remain separately reviewable, consistent with prior reports. No second implementation commit was made.

## 21. Preservation

Preservation comparison: 34,474 originals checked; exactly eight authorized source files differ; 34,466 other originals remain exact; zero unexpected changes. Final candidate hashes and final commit identity are captured in ignored evidence. Historical reports, original assets, vendor, dependency locks, frozen probes and old runtime data are retained. Task-owned isolated fixture files are separate from production and the application workspace's original data.

All 614 archived source paths match the qualification runtime, comparing the original database configuration copy beneath its documented SQLite-only fixture wrapper. Only the four task-owned containers and their task-owned Docker daemon were stopped after qualification; their data/images/results remain, and historical runtimes were not modified. Public result exports exclude private environment and credential files.

## 22. No production modification

No SSH/Hostinger production command, grant, configuration, cron, permission, migration, write test, process retirement, upload, restore, clone or staging recreation occurred. No production password, key, cookie, token, environment or SMTP credential was used or recorded. Production remains read-only under the owner's standing instruction.

## 23. No push/merge/deploy

No push, merge or deployment. No independent implementation review or resumed GE-0V starts in this task. Local qualification cannot certify live Hostinger web PHP, cron cadence, SMTP, upload limits, backup retention or restore behavior.

## 24. Exact next action

After successful local qualification and commit: a separately requested fresh independent review of the exact new commit, report, reduced-feature ledger and evidence. Only after that review should separately authorized GE-0V target validation resume. Any deployment must satisfy fresh-process retirement and remaining target gates; this report grants no deployment authorization.

## 25. Final verdict

**HOSTINGER CONTAINMENT IMPLEMENTED AND LOCALLY QUALIFIED — READY FOR FRESH INDEPENDENT REVIEW**

This verdict covers the reduced-feature local implementation at the exact commit above. It does not approve deployment, reopen disabled G03 operations, certify stock-PDO advanced witness equivalence or resolve separate live Hostinger operational gates. Fresh independent review is the exact next action; it has not begun.
