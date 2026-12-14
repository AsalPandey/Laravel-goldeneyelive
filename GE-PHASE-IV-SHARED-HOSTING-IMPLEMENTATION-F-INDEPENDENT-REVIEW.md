# GE Phase IV shared-hosting implementation F — independent review

21 October 2026, Asia/Katmandu. **FAIL: two confirmed P2 defects require targeted correction. Notices are not frozen.** This is a review-only result; no correction was implemented.

Evidence directory **E** is `storage/app/phase-iv-f-independent-review-20261020/`. Runtime **B** is `/var/tmp/ge-phase-iv-f-independent-review-20261020/`. The earlier date in these directory names identifies this review's original start, not a reused implementation qualification. All executions cited below are fresh review executions.

## 1. Exact Git ancestry and independence

Implementation candidate is exactly `2677768243f4834f623509213053b7ef32d8c0b7`, with sole parent `4b1d5ed0e0316d7f82f11e1065a8bc5546117b76`. Current report checkpoint is exactly `5f99d268b0b4fe38953a532fb933fba37c1e4915`, whose sole parent is the candidate. Its complete change is addition of `GE-PHASE-IV-SHARED-HOSTING-IMPLEMENTATION-F-REPORT.md`; it changes no implementation or test bytes. These relationships were independently checked with Git, in addition to E/`ancestry.json`.

The reviewer is a separate fresh agent context that did not implement Slice F. The same-chat agent that implemented F coordinated disposable infrastructure and executed the requested maintained suites; it did not decide acceptance. This reviewer inspected candidate source, constructed new challenge probes, directly executed them, independently parsed raw maintained and challenge JUnit, assessed the findings and wrote this verdict. This is agent-context independence, not an external human review or a claim that the implementation author was absent from runtime coordination.

Inputs include the implementation report as claims, final E and D-02 independent PASS reviews, accepted A/B correction and C reviews, and relevant OWN/REF closure, supported S2 isolation and release containment contracts. Historical verdicts remain unchanged. Laravel best-practices and its security, migration, Eloquent, error handling, validation, caching, testing and performance rules were read. This fresh reviewer delegation fulfills the skill's required delegated rule reading. No application code changed, so no pre-change documentation search was necessary. The source and installed runtime govern this review; no new S1 universal-runtime promise is imposed.

## 2. Complete candidate diff and scope assessment

All **30** changed implementation/test paths were inspected. Classification: **R** necessary Notice restoration; **S** compatible finite extension of shared ownership/media; **T** regression or fixture maintenance; **C** containment correction. Findings are called out separately rather than classifying a necessary file as wholly unrelated.

| Changed path | Classification and assessment |
|---|---|
| `app/Console/Commands/NormalizeBrandCopy.php` | C: reject mixed apply before any module write; dry-run retained. |
| `app/Console/Commands/NormalizePublicSettings.php` | C: same boundary for mixed public-settings normalization. |
| `app/Console/Commands/RecoverCourseMedia.php` | S: admit Notice cache work and aggregate pending/failure status. |
| `app/Http/Controllers/Admin/NoticeController.php` | R/S: qualified CRUD/toggle, receipts, local dates and media staging. |
| `app/Http/Controllers/ManagedCourseMediaController.php` | S: existing held-media route admitted when Notices alone are enabled. |
| `app/Http/Requests/Admin/NoticeRequest.php` | R: scoped identities, revision, replay-aware date precision and managed-path validation. |
| `app/Models/Notice.php` | R/S: finite guarded model adapter and immutable presentation. |
| `app/Providers/SettingsServiceProvider.php` | R/S: current eligible snapshots replace stale Notice arrays. |
| `app/Services/CourseMutation.php` | S: Notice SQL/document/receipt branch and publication gate; **F-02 time-of-check defect**. |
| `app/Services/ManagedCourseMedia.php` | S: Notice owner snapshots and both retirement collectors. |
| `app/Support/CourseCallerContext.php` | S: explicit Notice save/delete children in existing savepoint lifecycle. |
| `app/Support/ReleaseContainment.php` | C/R: opt-in admission and closure of disabled quick-toggle bypass. |
| `config/goldeneye.php` | R: independent Notice opt-in, default false. |
| `database/migrations/2026_10_19_231700_add_managed_document_authority_to_notices.php` | S: additive authority fields/admission FKs and engine check. |
| `resources/views/admin/notices/create.blade.php` | R: scoped stable form identity. |
| `resources/views/admin/notices/edit.blade.php` | R: revision, held-image adapter and library input; **F-01 null-image rendering defect**. |
| `resources/views/admin/notices/index.blade.php` | R: both layouts use image adapter and mutation identities. |
| `resources/views/site/layout/app.blade.php` | R: stored-content bar fingerprint and held-image URL adapter. |
| `routes/console.php` | S: bounded existing recovery cron includes Notice opt-in. |
| `tests/Feature/HostingerSupportedOperationsTest.php` | T/C: Notice toggle expectation tightened from bypass to 503/inactive. |
| `tests/Feature/SharedHostingBlogNativeQualificationTest.php` | T: remove/reapply later Notice FKs around foundation migration fixture. |
| `tests/Feature/SharedHostingCategoryRestorationTest.php` | T: rollback distance increases by one migration. |
| `tests/Feature/SharedHostingCourseCorrectionNativeTest.php` | T: same migration-distance maintenance. |
| `tests/Feature/SharedHostingCourseMutationTest.php` | T: same migration-distance maintenance. |
| `tests/Feature/SharedHostingNoticeNativeFaultTest.php` | R/T: 17 native transport/finalizer/media identities. |
| `tests/Feature/SharedHostingNoticeNativeTest.php` | R/T: 19 native profile/engine/concurrency identities. |
| `tests/Feature/SharedHostingNoticeRestorationTest.php` | R/T: 20 functional identities; useful coverage, misses F-01/F-02. |
| `tests/Feature/SharedHostingTeacherRestorationTest.php` | T: rollback distance increases by one migration. |
| `tests/Unit/SharedHostingSourceContractTest.php` | S/T: narrowly extend finite public capability lists; forbidden-callback checks retained. |
| `tests/phase_iv_notice_peer.php` | R/T: process worker for existing native Notice tests. |

No unrelated product, new generic transaction framework, database table, dependency, queue or daemon was introduced. Existing bool/string dispatch has growing readability cost but is inherited convention, not a confirmed safety defect. No Notice categories, ordering product, PDF attachments, approval system or detail page is required or proposed.

## 3. Notice CRUD and permissions

Fresh maintained and independently authored HTTP kernel tests exercise actual named routes. Admin create/update/delete/toggle, validation, stale revision rejection, receipt replay/conflict, repeated toggle and delete identities pass. Search matches title and subtitle; the existing newest-first 15-row pagination passes with 17 synthetic rows and a real second page. Model guards reject changed persisted keys, deleted-instance reuse and inherited bulk/numeric/recursive writers in the maintained cases.

Staff creation is forced inactive; Staff update/toggle/delete are forbidden. Guest POST/PUT/PATCH/DELETE redirect to login. With all feature flags false and containment true, independently tested Notice store/update/toggle/delete return 503 and do not change rows. The former quick-toggle bypass is actually closed.

**Editing a valid Notice with a null image returns HTTP 500.** This fails for both a newly created managed text-only Notice and a legacy text-only Notice while the Notice feature is OFF. Section 18 gives the exact reproducer. The original broad HTTP probe stopped at this rendering failure; it was preserved, and a separate subsequent execution completed the remaining mutation/permission assertions. Successful CRUD writes therefore do not imply that the editor is usable for all valid Notices.

## 4. Publication and schedule eligibility

Existing rules are active status; start null or reached; expiry null or not passed, with **inclusive expiry equality**. Priority is urgent, presence of a scheduled start, newest start, newest update, then newest ID. Bar is independent of the shared popup/legacy-standard surface. These are existing product rules, not newly invented single-row constraints.

Independent deterministic real-row tests cover future exclusion, expired exclusion, urgent selection, scheduled selection, exact expiry equality and fallback after expiry. Fresh maintained tests cover ordinary public selection and current-cache bypass. Activation of an eligible target deactivates eligible same-surface peers; ordinary content edits preserve unrelated peers; an already future/expired activation preserves live peers. Scheduled records can become eligible later without a write, so multiple active rows are not inherently a defect.

Local form dates pass through `CmsDateTime`; Kathmandu `2025-02-01T05:45` persists as UTC `2025-02-01 00:00:00`. Independent replay after a later edit preserves the original accepted receipt JSON and its seconds, while leaving the later persisted date intact.

**F-02 is the missing contention boundary:** a target that expires during its publication-lock wait still deactivates the current live Notice because the predicate uses a clock captured before waiting. Public selection then has no eligible bar. Two fresh executions establish this; it is not inferred from sequential tests.

## 5. Publication serialization and lock ordering

The reserved key is scope `notice/publication/v1`, ID `00000000-0000-4000-8000-000000000001`. An insert/upsert acquires its InnoDB row lock inside the same native root or child savepoint, before the target Notice and peer Notice row locks. Peer recursion reacquires a lock already owned by that transaction. There is no cache lease or separate transaction controlling this gate.

Independent overlapping sessions prove empty-set bar/bar and popup/popup creation serialize; popup/standard shares the same surface; bar/popup both remain active. The second writer is observed executing the gate upsert while the first root remains uncommitted. After disposition, same-surface publication has the expected serial winner and complete peer documents. Cross-surface writes also wait on the shared gate but preserve independent publication behavior; no parallel-performance promise is claimed.

Root rollback of a newly created gate/Notice permits the waiting root to continue with only its own rows/documents/receipt. A selectively triggered late target-document failure rolls back peer document/status changes and the business receipt; a subsequent sibling child succeeds. Timeout 1205 leaves no partial Notice or false business receipt. A real deadlock 1213 propagates the first exception; secondary missing-savepoint error 1305 is diagnostic, and the caller reports Attention rather than success. The surviving root alone advances the Notice/document revision.

The unique identity includes scope: an ordinary `notice/v1` business save using the gate's UUID succeeds as a separate receipt. Gate `result={}`, completed timestamp and `cache_pending=0` do not masquerade as incomplete business work. Independent pending-cache checks exclude it, and recovery enumerates the business scope. These controls pass. The lock itself is effective; F-02 concerns eligibility time after its wait, not an ineffective lock or a proven gate lifecycle leak.

## 6. Popup/bar dismissal and trigger behavior

The global layout retains existing bars, popup/standard Notices and independent SiteSetting marketing-popup fallback. The candidate changes only the bar fingerprint input and image adapter in that layout; existing trigger/dismissal JavaScript is otherwise unchanged.

Independent rendered-HTTP tests show both surfaces, immediate and scroll settings, configured dismissal hours, exclusions, inactive authenticated preview and noindex/nofollow/noarchive headers. Managed popup image URLs differ between requests while popup display version and bar fingerprint remain identical. Changing delay/scroll controls does not increment display version. With no Notice popup, an active bar coexists with the independently configured marketing popup. Existing delay, delay-or-scroll, exclusion, localStorage/sessionStorage and no-automatic-reopen behavior was source-inspected and is covered by the freshly executed existing application tests, including their Node prerequisite.

The renewed held URL is not used as the stored-content bar identity. A preview call uses shared view state within a simulated PHPUnit application lifetime; the first independent popup probe incorrectly carried that preview into its later simulated request. A corrected request-order fixture passes, with the original failed output preserved. This is not evidence of a persistent production request leak in this ordinary shared-hosting runtime. No interactive browser/visual qualification is claimed.

## 7. Media reference lifecycle

The Notice image follows existing immutable private staging, asset admissions, document admissions, manifests, current heads, references and holds. Both document retirement and asset retirement explicitly exclude live Notice authority. Deletion/replacement does not synchronously unlink bytes.

Independent HTTP probes pass upload, text-only save retaining the same asset, legacy library-path replacement, explicit removal, public held serving, inactive public-snapshot denial and authenticated preview. A valid old hold survives later removal; collection deletes zero held assets, then retires the orphan only after the hold expires. The old URL subsequently returns 404. Fresh maintained cases additionally qualify shared Course/Notice assets and rendered URL adapters, pending cleanup, uncertain commits and exact byte preservation.

Fresh independent overlapping replacement/snapshot cases observe a real `FROM notices ... FOR UPDATE` wait. Commit selects the replacement bytes; rollback selects the original bytes. The prior public hold still serves its exact original bytes, including after collection. No valid reference/hold was observed losing physical bytes. F-01 affects the editor after image absence/removal; it does not establish a media deletion violation.

## 8. Native receipts and caller correctness

The finite Notice branch reuses qualified stock PDO ownership, READ COMMITTED, UTC/session/profile admission, immutable documents, actor/action/payload identity, business receipt replay/conflict, explicit caller enrollment and savepoints. No model callback runs inside native SQL ownership. Read/model adapters reject foreign writers and uncertain fields until receipt reconciliation.

The fresh 17-identity Notice fault lane exercises handshake, begin, early/late SQL, rollback acknowledgement, delivered/lost/delayed commit, observer connection/read failures, exact first exception and immutable old/new bytes. Existing fault source verifies only owner/required observer connection counts, no retry/reconnect, no rollback after attempted commit, active foreign-caller preservation and live positive callback traps outside the protected interval. These are fresh passes, not accepted from the implementation report.

Peer Notice documents and the target are written before the one business receipt is completed in the same native transaction. Independent late target failure after a peer document proves atomic rollback; parent work and later sibling continuation survive. Cache failure remains durable pending work and is recoverable through bounded existing recovery. Deadlocks are not falsely presented as impossible: the independent deadlock result requires caller disposition and truthfully retains Attention plus the primary 1213.

## 9. Independently constructed concurrency challenges

New probes live only in E/`IndependentNoticeChallengeTest.php`, `IndependentNoticeBoundaryTest.php` and `independent_worker.php`; prior probe versions are retained. They were authored for this review, rather than copied from implementation tests. Separate PHP processes/connections share only the disposable database and explicit test inputs. E/`observations/`, `observations-v2/` and `observations-v3/` retain waiting SQL, worker outcomes and final Notice/receipt rows. Database-scoped `SHOW FULL PROCESSLIST` is sufficient; no privileged Performance Schema diagnostics are required.

| Challenge | Fresh result |
|---|---|
| Simultaneous edits | Gate wait; locked current fields merge. |
| Delete versus edit | Wait then missing-Notice rejection; no peer receipt. |
| Edit versus toggle | Wait then current persisted status toggled. |
| Stale revision versus edit | Wait then revision rejection, newer content preserved. |
| Empty-set two bars | Coherent serial publication and peer document. |
| Empty-set two popups | Same, without relying on pre-existing Notice rows. |
| Popup versus standard | Same surface; later live activation wins. |
| Bar versus popup | Both active after serial execution. |
| Root rollback after gate | Transient work absent; waiting root succeeds. |
| Late peer/target document failure | All child publication effects roll back; sibling continues. |
| Gate lock timeout | Actual 1205; no partial business work or false success. |
| Deliberate caller/owned lock cycle | Actual 1213; first exception retained; only survivor document/receipt commits. |
| Replacement versus snapshot, commit/rollback | Actual Notice row wait; exact selected bytes and old holds preserved. |
| Schedule expiry during competing edit | **FAIL F-02:** expired target commits, current bar becomes inactive, public bar absent. |

The deliberate deadlock uses a trusted enrolled caller holding its own Notice row before invoking a child, while the owned peer holds the publication gate and waits on that row. It challenges atomic handling and truthful outcomes; it does not establish a supported lock-order prohibition or demand zero deadlocks.

## 10. Maintenance containment

Both mixed normalizers now invoke the advanced-operation containment check before constructing/writing their normalization work when apply is requested. Independent tests execute both commands with Notice feature OFF and ON, global containment ON: dry-run succeeds and leaves all Notice/SiteSetting rows byte-identical; ordinary apply raises 503 and leaves both modules unchanged with no mutation receipts. The Notice opt-in does not authorize deferred Branding or mixed-module migration.

`NoticeSeeder` and `LiveSiteSeeder` retain their production-baseline prevention guard before content work. Maintained command/containment regressions run fresh. No maintained alternative Notice writer was found bypassing the new finite owner within the accepted supported inventory. Arbitrary privileged direct SQL is not newly certified. No migration of deferred mixed maintenance was authorized or performed.

## 11. Migration and legacy preservation

The new migration adds nullable incarnation, document and asset authority columns plus revision default zero. Document/asset columns reference their admission parents with restrictive deletion. It does not rewrite title, SEO, dates, image paths or existing content.

An independent direct down/up probe preserves every original field of a synthetic legacy Notice, including original creation/update seconds, UTC start/expiry seconds, SEO values, schema markup and legacy public image path; added nullable fields/default revision are checked. Fresh native engine lanes execute both Laravel `mysql` and `mariadb` driver names on actual MariaDB, admit InnoDB and reject MyISAM before adding Notice authority. Existing migration ordering/FK teardown fixtures pass after their disclosed setup-only adjustments. No real workspace or production database migration was run.

## 12. Frozen Slice A–E regression protection

All 25 maintained fresh lanes pass. They cover Course/FAQ and inverse writes, Blog CRUD/UTC/inverse contention, Category/Course concurrency, Teacher/Course plus D-01/D-02 reconciliation, Testimonial CRUD/association/media, shared receipts/caller/faults, holds/collectors and static native source contracts. The historical/source lane retains 34 managed-owner G03/RV29/RV30/RV17 outcome cases plus three source-contract cases. These do not automatically qualify the 97 original historical runtime/queue/target skips.

The changed `HostingerSupportedOperationsTest` keeps its test identity, Course media/status assertions and original test history. Only its disabled Notice-toggle expectation changes from 302/active to 503/inactive, matching the user's explicit containment requirement and independently observed behavior. This is a legitimate safety tightening. The other five existing fixture files change migration setup distance/order only; their business assertions remain. No tests were removed or converted into skips to conceal failures.

F-01 also affects the feature-OFF legacy edit screen. Thus green frozen suites do not prove absence of a frozen-path regression: the independent valid-null-image case was missing from those suites.

## 13. Fresh full-suite and native execution ledger

This reviewer independently parsed raw individual JUnit nodes using E/`independent_recount.py`, producing `reviewer-independent-recount.json`. Operator runner summaries were cross-checked, not used as the sole count source. Identity is class plus complete test/data-set name.

Fresh complete portable suite `review-full`: **2,892 unique identities; 2,561 passed; 331 skipped; 25,220 assertions; zero failures/errors; exit 0; 716.71 seconds.** The result reproduces the reported implementation totals, but the independent defect probes below still fail. It is a new execution, not the implementation XML.

Runtime is PHP/mysqlnd 8.4.26, PHPUnit 12.5.19 and MariaDB 11.8.9. The portable fixture uses SQLite with the existing Node 22.14.0 prerequisite, whose executable hash is recorded. Maintained native lanes use isolated `phase_iv_a` databases and database-scoped accounts. Engine lanes alone use the established Latin1 MyISAM fixture; ordinary native/probe execution uses utf8mb4. Every lane below has zero skips/failures/errors and exit 0. Each stem retains `.log`, `.xml` and `-result.json` with full command array and elapsed time.

| Fresh evidence stem | Cases | Assertions | Exit |
|---|---:|---:|---:|
| `review-blog-engines-final` | 4 | 32 | 0 |
| `review-category-functional-final` | 47 | 420 | 0 |
| `review-category-native-final` | 13 | 108 | 0 |
| `review-course-engines-final` | 4 | 38 | 0 |
| `review-course-faq-final` | 8 | 67 | 0 |
| `review-notice-engines-qualified-final` | 4 | 36 | 0 |
| `review-notice-faults-qualified-final` | 17 | 614 | 0 |
| `review-notice-final-all` | 38 | 599 | 0 |
| `review-regression-blog-business-concurrency` | 125 | 1001 | 0 |
| `review-regression-blog-faults` | 17 | 614 | 0 |
| `review-regression-category-engines` | 4 | 36 | 0 |
| `review-regression-category-faults` | 17 | 614 | 0 |
| `review-regression-command-final` | 29 | 566 | 0 |
| `review-regression-course-faults` | 16 | 612 | 0 |
| `review-regression-course-http-media` | 30 | 313 | 0 |
| `review-regression-course-profile` | 7 | 53 | 0 |
| `review-regression-historical-source-contract` | 37 | 741 | 0 |
| `review-regression-teacher-engines` | 4 | 36 | 0 |
| `review-regression-teacher-faults` | 17 | 614 | 0 |
| `review-regression-teacher-native` | 15 | 134 | 0 |
| `review-regression-testimonial-engines` | 4 | 36 | 0 |
| `review-regression-testimonial-functional` | 55 | 449 | 0 |
| `review-regression-testimonial-native` | 15 | 131 | 0 |
| `review-teacher-functional-final` | 55 | 516 | 0 |
| `review-testimonial-faults-qualified-final` | 17 | 614 | 0 |

The 25 maintained lanes contain **599 executions and 596 unique successful identities**. Overlapping executions are not added to the portable application total or represented as a larger unique qualification count.

Independent challenge execution ledger:

| Evidence stem | Cases | Assertions | Disposition |
|---|---:|---:|---|
| `independent-challenges` | 11 | 127 | 10 pass; F-02 fails. |
| `independent-challenges-v2` | 12 | 134 | 10 pass; F-02 repeats; one reviewer deadlock fixture error. |
| `independent-boundaries` | 5 | 77 | Four pass; initial HTTP case stops at F-01. |
| `independent-boundaries-v2` | 7 | 111 | Five pass; separate managed/legacy F-01 cases fail. |
| `independent-additional-concurrency` | 3 | 36 | All pass, including corrected real-deadlock probe and two image races. |
| `independent-migration` | 1 | 9 | Pass. |
| `independent-popup` | 1 | 24 | Reviewer request-lifetime fixture failure, retained. |
| `independent-popup-qualified` | 1 | 24 | Corrected request-order fixture passes. |

Latest distinct independent identities are **23 cases, 310 assertions: 20 pass and three failing identities representing two confirmed defects**. Repeats and superseded observation errors are retained but not counted as extra unique product cases. The first two direct PHPUnit runs retain their complete logs/XML; subsequent exact exit statuses and commands are captured by the review runner.

## 14. Skipped and separately native-qualified identities

Of 331 portable skips, **234 exact class/dataset identities** match successful fresh maintained native executions. Notice contributes exactly **36 new skips: 19 `SharedHostingNoticeNativeTest` and 17 `SharedHostingNoticeNativeFaultTest`**, all separately matched to fresh passes. The split engine/native groups do not duplicate these 36 identities. Fresh E comparison retains all old identities, adds 56 total identities/36 skips, and removes none; comparison with the implementation full XML also agrees on complete case identity.

The other **97** remain unqualified. These are original prerequisites, not silently passed by managed-owner replacement tests:

| Original skipped class | Count |
|---|---:|
| `CourseSelectiveContainmentTest` | 4 |
| `Ge0gG03ReconnectIntegrityTest` | 1 |
| `Ge0gMySqlApplicationTest` | 32 |
| `Ge0gMySqlSlugCollationTest` | 5 |
| `Ge0gNativeRuntimeTest` | 13 |
| `Ge0gRuntimePreflightTest` | 4 |
| `Ge0rR3DatabaseEngineQualificationTest` | 4 |
| `Ge0rR3DeliveryEvidenceTest` | 3 |
| `Ge0rR3QueueTopologyTest` | 4 |
| `HostingerNativeContainmentTest` | 3 |
| `QueueConnectionResolutionTest` | 6 |
| `QueueConsumptionCoverageTest` | 11 |
| `QueueEffectiveNameTest` | 6 |
| `QueueFailoverSafetyTest` | 1 |

Full exact identities/class counts are in `reviewer-independent-recount.json` and `fresh-recount.json`. No standalone original queue/native/target qualification is inferred from aggregate passing totals.

## 15. Original fixture errors and classification

All first unsuccessful review outputs remain. Initial `fresh-*` launches could not connect to the private Docker socket after a WSL VM reset; PHPUnit never ran in those attempts. The resumed, supervised fresh executions use `review-*` labels. An initial source check compared committed LF archive bytes to 21 inherited workspace CRLF files; the recorded differences are newline normalization, not reviewer edits. A metadata collector initially decoded UTF-8 Composer JSON using Windows cp1252; explicit UTF-8 corrected only the collector.

The independent deadlock probe first used PDO `exec(SELECT ...)`, leaving an unread native result and causing 2014 in the probe's own observation query before the intended cycle. Its original source/log/XML remain. Consuming the result in the probe permits an actual observed 1213 cycle and a passing atomicity challenge. No application change occurred.

The first popup probe invoked admin preview, then simulated another request in the same PHPUnit application, retaining `view()->share('previewNotice', ...)`. Putting preview last respects the existing per-request fixture lifetime and passes every intended assertion. The initial failure remains separate from product defects. No nondeterministic factory collision, missing Node failure or application-source copy error occurred in the final fresh complete suite; historical implementation tooling failures remain history rather than new review proof.

## 16. Composer, security and Hostinger gates

Fresh `composer validate --strict --no-interaction` exits **0**. The restricted locked audit's network failure remains separately captured. Network-enabled `composer audit --locked --format=json --no-interaction` completes and exits **1**, reporting exactly the unresolved Symfony HTTP Foundation CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4 and Symfony YAML CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z advisories. JSON severity is null; this report invents none. Full raw JSON, stderr and exact `.exit` files remain in E. No dependency was changed.

Fresh runtime metadata shows only database-scoped application grants, READ-COMMITTED, required session settings and Performance Schema SELECT denial 1142. New Notice native/fault and independent probes run with PFS OFF; some unchanged frozen lanes use the separate PFS-ON fixture without application PFS access. Disposable Docker/WSL provisioning is local review infrastructure, not a Hostinger requirement.

Ordinary PHP 8.4, MariaDB/InnoDB, private storage and bounded existing cron/recovery remain the intended hosting architecture. No VPS, Redis, Supervisor or permanent daemon is added. Actual Hostinger web/CLI/filesystem/private-serving/cron qualification, backup/restore, real content and legacy-data provenance, migration and production cutover remain separate gates. Neither a future local PASS nor these green suites resolve the two advisories.

## 17. Historical source/evidence preservation and cleanup

Candidate source and all committed tests remain unchanged. E/`candidate-git-blob-parity.json` verifies all 30 candidate paths against exact candidate blobs; syntax checks exit 0. Pint runs only in a disposable copy of the 26 non-Blade PHP paths, exits 0 and produces zero formatted byte differences. Git whitespace check is clean. Workspace and runtime Composer vendor manifests match the lock for all 122 packages. The runtime archive includes 739 source/document inputs with recorded committed-byte/newline provenance.

E/`preservation-final.json` rechecks 4,586 original bounded baseline paths, including prior implementation/review evidence: zero missing/changed files, clean tracked/staged diffs and unchanged full HEAD. `.env` SHA-256 remains `6df6ba5b8d50124e9ec2de0167037d5152b8114d4e32f436def0f1cb82cdc47f`. All 43 protected Expected artwork/probe hashes independently match. This is a bounded preservation inventory, not a claim to hash every ignored/vendor file ever present.

All six persisted feature opt-ins remain OFF and global release containment ON. Probe flags exist only within disposable processes; no workspace `.env`, default or real database changed. This report is the requested new untracked deliverable; no commit, push, merge or deploy was requested or performed.

Independent probe logs/XML/commands, SQL observations and final rows were exported before E/`independent-probes-complete.json` released the disposable runtime for cleanup. E/`cleanup.json` records three retained synthetic database dumps with exact paths/hashes, post-test parity for all 739 source paths in each of the three application copies, zero mismatches and matching full-suite runtime/export JUnit hash. All eight reviewer containers and both fault proxies were stopped without deleting retained source, media or historical evidence. `cleanup-exit-confirmation.json` confirms the task daemon is inactive and no containers remain running. No unrelated runtime was stopped.

## 18. Confirmed new P0/P1/P2 defects

No new P0/P1 defect is established. Two **P2** defects are independently confirmed; neither is speculative.

### F-01 — Null image crashes the Notice editor

**Entry point:** Admin GET `admin.notices.edit` after a valid text-only create, after image absence/removal, or for an existing null-image Notice. This also occurs with the Notice feature OFF.

**Exact reproduction:** in the disposable native fixture, enable Notices, authenticate Admin, POST the existing store route with valid title/status/display type and a fresh `notice/v1` mutation UUID, omitting image and library path. The save succeeds and database `image` is null. GET its edit route. Independently repeat with a legacy `Notice::factory()->create(['image' => null])` while the Notice feature is false. Both return 500.

**Expected:** HTTP 200 editor with an empty library-path input and normal fallback preview. Images are optional existing product input.

**Observed:** `TypeError: PublicAsset::isManagedPath(): Argument #1 ($path) must be of type string, null given`, wrapped in a Blade ViewException. E/`independent-boundaries.log/.xml` preserves the first discovery; `independent-boundaries-v2.log/.xml` repeats separate feature-ON and feature-OFF failing identities. Other HTTP mutations pass in the same later suite.

**Root cause proven:** `resources/views/admin/notices/edit.blade.php:195` newly passes `$notice->getRawOriginal('image')` unconditionally to `app/Support/PublicAsset.php:67`, whose parameter is `string`. Raw null is legitimate. The call is not feature-gated; PHP evaluates the fallback argument before `old()` can choose a value. Original editor source did not contain this null-unsafe call.

**Severity:** P2. Valid text-only/removed-image Notices cannot be opened for normal editing; the default feature-OFF legacy path also regresses.

**Minimal correction boundary:** make this Notice library-input adapter safely handle nullable raw images, preserving managed-path exclusion and existing legacy paths. Add valid no-image/removed-image editor cases with feature OFF and ON. No shared ownership redesign or dependency change is required. No fix was applied.

### F-02 — Pre-lock expiry time can remove the current live announcement

**Entry point:** a native Notice activation/create through the existing controller/`saveNotice`, competing with another Notice child/root that holds publication serialization across the target's expiry.

**Exact deterministic reproduction:** create active unscheduled bar A with no expiry. Enroll caller C, begin its root and perform a routine subtitle edit of A, leaving the root open; C now holds the publication gate. Start a separate process saving active bar B with expiry `UTC now + 3 seconds`. Observe B blocked at the gate upsert via `SHOW FULL PROCESSLIST`. Wait until strictly after B's expiry, then commit C. Allow B to finish and inspect current rows, eligible selection and the actual homepage.

**Expected:** since B is already expired when publication serialization is acquired, it must not deactivate A; A remains eligible and public. This follows the established expired-target preservation rule, not an invented scheduling requirement.

**Observed twice:** B reports Committed, A is changed to inactive with a new inactive document, B is active but expired, eligible selection is empty. In the first run, expiry is `2026-10-20 22:46:45` UTC, gate release is `22:46:46`, but B's stored mutation time is `22:46:43`. The repeated probe additionally asserts the homepage has no `siteNoticeStrip` and A's current public snapshot is null. E/`observations/test_expired_during_gate_wait_must_not_displace_current_live_notice.json`, `observations-v2/` equivalent and both challenge logs/XML retain the actual wait, worker result, timestamps, final receipts/doc heads and rows.

**Root cause proven:** `CourseMutation.php:367` captures `$now` before opening/beginning/waiting. `writeNotice()` acquires the gate at lines 691–694, but its activation/peer predicates at lines 760–762 reuse that stale pre-lock clock. The gate correctly serializes SQL, while the stale eligibility decision incorrectly deactivates the still-live peer. The legacy controller's eligibility check executes after acquiring its publication lock, so the new pre-lock timing is not an established intentional behavior.

**Severity:** P2. Under an actual schedule-boundary lock wait, a valid current public announcement disappears and remains inactive until another corrective mutation. The transaction is atomic but commits the wrong publication decision.

**Minimal correction boundary:** refresh the Notice publication eligibility clock after acquiring the serialization lock and use one consistent current publication decision for target/peers. Preserve receipt replay, inclusive expiry, atomic documents and frozen A–E timestamp behavior. Add real overlapping expiry/start-boundary regression challenges. Do not broadly rewrite the shared owner or introduce retries. No fix was applied.

## 19. Exact next action

Authorize a **targeted Slice F correction** for F-01 and F-02, then request a fresh independent re-review of that exact correction commit and parent. Preserve these failing probes/results and the original candidate/test history. The correction should add meaningful regression coverage for null-image editor rendering and scheduling boundaries crossed during real publication contention, and rerun affected native/fault/frozen checks.

Keep all six feature opt-ins OFF and containment ON. Do not freeze Notices or begin the next CMS slice on this candidate. Do not begin Branding/Media Vault, remediate unrelated dependencies, deploy, migrate production or start Hostinger cutover under this review. Security and target gates remain separate.

## 20. Final verdict

**PHASE IV SHARED-HOSTING IMPLEMENTATION SLICE F INDEPENDENT REVIEW FAILED — TARGETED CORRECTION REQUIRED**

Review complete. Stop after this report and verdict; no application corrections were made.
