# Phase IV Slice D Teachers CMS — independent review

19 October 2026, Asia/Katmandu. **FAIL: one confirmed P2 defect, D-01.** This review assesses local implementation acceptance only.

Repository: `C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye`. Evidence **E**: `storage/app/phase-iv-d-independent-review-20261019/`. Disposable Linux runtime **B**: `/var/tmp/ge-phase-iv-d-independent-20261019/`. Repository paths below are relative to that repository.

## 1. Verified commits and independence

Implementation: `7dedcbd8ce03237e5faa2f47b2f1f9be43af99c9`, with sole parent frozen Slice C `5d2c07dc516829c42cc8494749da446e3db4e483`. HEAD/report companion: `736d72bbfbdb3427fef5845b9279726ceb1877db`, with sole parent the implementation commit. The implementation changes exactly **41 files**; the companion changes only `GE-PHASE-IV-SHARED-HOSTING-IMPLEMENTATION-D-REPORT.md`. Git independently confirms frozen Slice B `a99efab56f1fdc504e07bbeb2586b2ff38d5bea6` and Slice A `b9be002a65fdd3f1832e9c75d727a4137d75e18a` are ancestors. Tracked/staged state was clean at entry and remains clean.

This reviewer did not implement Slice D and received no implementation-chat history. The implementation report was treated as claims, not execution evidence. Inputs included that report, the Slice C independent PASS report, Slice A/B final correction independent PASS reports, relevant OWN/REF closure and supported-application S2 contracts, current source, installed Laravel relationship/session code, and historical outcome tests. The Laravel best-practices skill was applied; its mandatory subagent read general rules only and did not review the implementation or determine this verdict. No candidate source or committed test was edited. Boost tools were not exposed; installed version-matched source supplied API evidence.

## 2. Complete implementation-diff assessment

| Changed path | Assessment |
|---|---|
| `app/Console/Commands/ReconcileTeacherSocialLinks.php` | Finite Teacher command, scalar plans and caller root; D-01: nonexact collation matches still receive revision-only writes. |
| `app/Console/Commands/RecoverCourseMedia.php` | Adds Teacher cache/recovery participation and truthful combined pending/failure exit. |
| `app/Http/Controllers/Admin/CourseController.php` | Admits Teacher-owned native Course adapters while existing HTTP containment controls scope. |
| `app/Http/Controllers/Admin/FAQController.php` | Uses existing finite FAQ plans whenever Teacher ownership protects Course documents. |
| `app/Http/Controllers/Admin/TeacherController.php` | Native CRUD/toggles, durable identities, photo preservation and ordinary validation/missing-owner responses. |
| `app/Http/Controllers/ManagedCourseMediaController.php` | Allows existing held-media reader under Teacher opt-in; audience checks retained. |
| `app/Http/Controllers/Site/SiteController.php` | Refreshes current Teacher/Course readers when enabled; cache freshness independently exercised. |
| `app/Http/Requests/Admin/CourseRequest.php` | Includes Teacher-only Course receipt validation/replay while preserving existing selection rules. |
| `app/Http/Requests/Admin/FAQRequest.php` | Allows native FAQ receipt input under Teacher-owned Course maintenance. |
| `app/Http/Requests/Admin/TeacherRequest.php` | Conditional receipt/revision validation, normal field/image/path rules and managed-path rejection. |
| `app/Models/BlogPost.php` | Protects shared Course relationship under Teacher ownership; existing Blog semantics retained. |
| `app/Models/Course.php` | Teacher-only native adapters, guarded writers/pivots/readers and qualified Teacher belongsTo. |
| `app/Models/FAQ.php` | Protects shared Course pivots and finite deletion under Teacher ownership. |
| `app/Models/Teacher.php` | Finite native model writes, dirty fields, uncertainty/reload handling, authority readers and inverse relation. |
| `app/Services/CourseMutation.php` | Fixed Teacher save/delete/toggle plans, revision/membership checks, Course republishing and receipt scope. |
| `app/Services/ManagedCourseMedia.php` | Teacher stage/snapshot namespace, photo slot, head/reference and collector eligibility integration. |
| `app/Support/CourseCallerContext.php` | Two fixed Teacher child entry points reuse existing owner/savepoint/disposition protocol. |
| `app/Support/ManagedCategoryCourses.php` | Reuses finite singleton HasMany guard for Teacher parents; inherited writers independently traced/tested. |
| `app/Support/ManagedCourseTeacher.php` | Sole new application class; qualifies materialized selection before copying its key. |
| `app/Support/ReleaseContainment.php` | Contains disabled Teacher toggles; permits only existing audited Course content/media-preservation inputs. |
| `config/goldeneye.php` | Adds independent Teacher flag default false; other defaults unchanged. |
| `database/migrations/2026_10_18_163533_add_managed_document_authority_to_teachers.php` | Sole new migration; four authority columns, restrictive admissions and 17-table two-driver InnoDB gate. |
| `resources/views/admin/courses/create.blade.php` | Extends existing hidden Course receipt inputs to Teacher ownership; no redesign. |
| `resources/views/admin/courses/edit.blade.php` | Same receipt integration on existing edit form; containment still governs mutations. |
| `resources/views/admin/courses/index.blade.php` | Same existing toggle/delete identity fields under Teacher ownership. |
| `resources/views/admin/teachers/create.blade.php` | Stable hidden receipt and normal error summary; existing layout retained. |
| `resources/views/admin/teachers/edit.blade.php` | Stable receipt/revision, error summary and compatible held-photo preview/preservation. |
| `resources/views/admin/teachers/index.blade.php` | Compatible photo URL and hidden toggle/delete receipt identities; roles/layout retained. |
| `resources/views/site/about/about.blade.php` | Compatible managed/legacy photograph URLs for faculty and Person structured data. |
| `resources/views/site/courses/course-detail.blade.php` | Compatible instructor photograph URL; faculty layout unchanged. |
| `resources/views/site/index.blade.php` | Linked Course matching uses actual Teacher ID; unlinked name fallback and image compatibility retained. |
| `routes/console.php` | Extends existing bounded recovery schedule condition to Teacher; no new hosting service. |
| `tests/Feature/SharedHostingBlogNativeQualificationTest.php` | Drops the additional dependent Teacher authority before frozen engine fixtures; assertions retained. |
| `tests/Feature/SharedHostingCategoryRestorationTest.php` | Rollback depth includes Teacher dependency; legacy relationship assertions retained. |
| `tests/Feature/SharedHostingCourseCorrectionNativeTest.php` | Rollback depth includes Teacher dependency; profile/engine assertions retained. |
| `tests/Feature/SharedHostingCourseMutationTest.php` | Rollback depth includes Teacher dependency; foundation/Course reapply assertions retained. |
| `tests/Feature/SharedHostingTeacherNativeFaultTest.php` | New actual proxy, primary/caller/finalizer/media/uncertain-delete controls; all 17 pass freshly. |
| `tests/Feature/SharedHostingTeacherNativeTest.php` | New independent-process session/engine/concurrency controls; all 19 pass freshly. |
| `tests/Feature/SharedHostingTeacherRestorationTest.php` | New functional/media/public/form/containment/command controls; all 55 pass freshly. |
| `tests/Unit/SharedHostingSourceContractTest.php` | Adds only fixed Teacher APIs to expected capability surface; existing forbidden-callback checks retained. |
| `tests/phase_iv_teacher_peer.php` | Bounded real PHP peer for finite Teacher/Course/snapshot operations and explicit rejection outcomes. |

Existing modified tests retain their prior safety assertions. Their changes account for the added dependent migration or enumerate the finite Teacher APIs. No dependency manifest/lock, original historical outcome class, CSS, artwork, navigation or marketing-copy redesign is in the implementation diff. Each path above was assessed; optional naming/dispatch cleanup is separate from D-01.

## 3. Teacher CRUD and stale edits

Fresh native restoration coverage passes **55 cases / 516 assertions**. Actual HTTP create/edit/delete, active/featured toggles, metadata retention, biography, personal socials, validation, authorization, missing owners, repeated submissions, receipt conflicts and replay were exercised. Durable Teacher/Course rows, documents, receipts, media references and current public responses are asserted by these tests.

The rendered edit form carries `teacher_revision`; the finite plan compares it with the locked current revision before publication. The maintained stale-form test passes, and an independent actual two-process race admits exactly one revision-checked edit and rejects the other with `teacher_revision`, leaving one receipt/document. Identical completed save replay still succeeds after intervening changes and owner deletion because receipt identity is resolved before owner/revision validation. Deleted-owner replay does not resurrect the Teacher.

Independent dirty-model controls confirm that two materialized models changing different dirty fields preserve both values. An explicitly dirty conflicting field can overwrite the current value under programmatic submitted-field semantics. This is intentional finite adapter behavior, not universal conflict-free merging. D-01 concerns unnecessary revision advancement by the maintenance command; the stale-edit guard itself correctly rejects the resulting outdated revision.

## 4. Teacher/Course ownership and inherited methods

The relationship remains Teacher HasMany Courses / Course nullable belongsTo Teacher, with no pivot. Selection/deselection, allowed inactive selections, same-writer named aliases and inverse singleton saves pass. Teacher rename republishes current linked Course documents. Deletion detaches current Courses, retains instructor text and preserves Course history, FAQ membership and photo authority. Late SQL failures restore all participants together.

`ManagedCourseTeacher::associate()` checks the child writer and a materialized Teacher's class/writer/reload state before copying a key. Actual installed `BelongsTo::associate`, `dissociate`, `disassociate`, `touch`, base relation forwarding and query writers were inspected. Dissociation mutates the Course in memory; its eventual Course save remains qualified. Query writes/touch reach guarded builders. No unsupported aggregate writer escape was established.

`ManagedCategoryCourses` admits Teacher parents without creating another HasMany adapter. Installed `HasOneOrMany` singleton, first/new/create/update helpers and aggregate dispatch were traced. Independent `firstOrNew()->saveOrFail()` and `updateOrCreate()` preserve native authority; `saveMany`, quiet variants, `createMany`, force/quiet variants and `upsert` reject before additional owner writes. Maintained controls also reject foreign models/writers and active framework roots while permitting same-writer aliases. No new inverse partial-write defect was reproduced.

## 5. Concurrency and lock ordering

Fresh maintained native Teacher session/concurrency controls pass **15 / 134 assertions**; independent concurrent schedules add **5 / 63 assertions**. These use independent PHP processes and actual MariaDB sessions, positively observing blocked SQL through `SHOW FULL PROCESSLIST` before releasing locks.

| Required challenge | Fresh outcome |
|---|---|
| Rename overlapping Course reassignment | Waiting rename rereads current membership and preserves the committed reassignment. |
| Delete overlapping a new assignment | Membership expansion causes bounded atomic rejection; the new association survives. |
| Assignment waiting on rename | Assignment publishes the current committed Teacher name. |
| Two edits of one Teacher | Current locked fields merge for finite partial writes; revision-checked competing forms have one winner. |
| Concurrent active and featured toggles | Independent two-process tests apply both toggles to current locked state; final flags return to their starting values, with two receipts/documents. |
| New Course after initial discovery | Rename/delete refuse expansion rather than acquiring a late Course lock or silently omitting the participant. |
| Reassignment while Teacher operation waits | Maintained rename and independent deletion both preserve the new Teacher identity and document. |
| Overlapping Teacher, Category and Course work | Independent shared-Course rename schedule preserves both final labels and the current Course document. |
| Caller rollback and continuation | Maintained successful provisional child, late child failure, sibling work and foreign-root controls pass. |

The Teacher plan discovers Course IDs, locks them ascending, locks the Teacher, then rereads membership. Shrinkage uses current membership; expansion rejects the operation. Course publication acquires selected Category before Teacher when needed. Teacher nested republishing supplies no Category replacement. Frozen Blog/Category concurrency controls also pass. These schedules establish supported outcomes, not a universal deadlock guarantee or a new transaction architecture.

## 6. Teacher-only social reconciliation

Scalar per-row compilation, revision checks, owner checks, enrolled root/child savepoints, late-row whole-command rollback, personal URL preservation, successful reporting and the production backup guard were exercised. Existing console tests pass **3 / 17 assertions**; independent command probes pass **4 / 34 assertions**. A late row changed/deleted through a competing native owner rejects the compiled command and preserves earlier rows plus the competitor's committed change.

The independent real proxy commit-acknowledgement-loss probe confirms that a committed clear can coexist with a thrown PDO exception: the command does not print its success line or acknowledge cache work; the completed receipt remains `cache_pending=1`. It does not reconnect/blindly replay. A malformed-handshake control preserves the unrelated caller and dispatches no installed warning handler in the exercised path; the suspected connection-opening counterexample was not reproduced and is not a finding.

**Exact-only selection is defective under the supported case-insensitive MariaDB collation.** SQL selects nonexact variants, strict PHP comparison leaves their URL fields untouched, but the command still appends a revision-only save plan. See D-01. This disproves the report's no-unexpected-Teacher-update claim. The legacy mixed-maintenance migration remains deferred; this review does not expand into it.

## 7. Photographs, media and references

Fresh native restoration/fault controls cover upload, text-only and nullable-upload preservation, replacement, explicit removal, legacy public-path selection, authenticated preview, public held-image serving, audience matching, failed SQL/staged-byte retention, uncertain commitment and eventual orphan cleanup. Shared managed-media controls add **8 / 60 assertions**, and Course HTTP/adapters/schema controls add **22 / 253 assertions**.

Teacher staging uses the existing private immutable object/admission protocol with `teacher-photo:` identities and the `photo` manifest slot. Snapshot authority checks owner/incarnation/revision/payload/manifest before issuing a hold. Existing restrictive admissions and both collector eligibility queries include Teacher heads alongside Category/Course/Blog heads before limits. Referenced/held assets survive Teacher replacement/deletion; genuinely unreferenced eligible assets can be retired later. Failed or uncertain writes do not synchronously compensate by deleting bytes. Native public-snapshot-versus-replacement commit/rollback controls pass. No new media lifecycle defect was established.

## 8. Public faculty and duplicate names

The original duplicate-name case is freshly reproduced with two same-named Teachers assigned different Courses. The maintained DOM assertions pass: each faculty card shows its own linked Course and excludes the other Teacher's linked Course. Unlinked instructor-text fallback remains visible on both name-matching cards as the established legacy behavior.

Home/About use current Teacher readers when enabled; Home also refreshes authoritative Courses. Active visibility, featured ordering, About Person structured-data image compatibility, Course faculty, related visible Courses, managed/legacy photos and current public readback are covered. Cache invalidation failure leaves truthful pending work while current owner content remains fresh. The independent Teacher+Blog combination preserves the Blog row/document/pivot while Teacher/Course labels update. View changes are identities, validation summaries and compatible photo sources; existing layout, typography, CSS, dimensions, navigation and copy remain.

## 9. Staff authorization and browser-like validation

Actual HTTP test sessions preserve the session cookie between failed submission and redirected form GET. Independent controls check old values, original mutation identity, ordinary field/upload errors and stale-revision messages in returned HTML; these pass. The cookie is explicitly carried after session assertions, avoiding the previously reported cookie-less fixture issue. The independent social-impact failure also uses actual GET/PUT routes and the rendered revision.

Admin-only edit/update/toggles/delete remain enforced by route middleware and Form Requests. Staff creation is forced inactive/unfeatured; guest/unauthorized paths reject. Maintained authorization tests pass. The image field cannot preserve a browser's selected file after redirect, but errors and the stable receipt/form values remain available; no new upload-retention product is inferred.

## 10. Features and containment

Maintained combinations cover both OFF, Teacher only, Course only, both ON, and Teacher+Category. The independent Teacher+Blog combination also passes. Teacher OFF status/featured toggles remain contained. Teacher-only Course content/assignment maintenance preserves photo/FAQ state while Course creation, deletion and image replacement remain contained. Unrelated Testimonials/Notices and disabled modules remain blocked.

Fresh workspace `config:show` commands confirm Course=false, Blog=false, Category=false, Teacher=false and global containment=true. Production/project environment files were not changed. Only isolated compatibility-suite processes set containment=false, as required by the established regression fixture; feature/containment tests explicitly enable containment. This is not production activation.

## 11. Native receipts and caller disposition

Teacher reuses the accepted finite native owner, qualified profile/session, READ COMMITTED and InnoDB rules. Caller session mismatch, wrong writer, matching Unicode, framework-root rejection, successful provisional children and child failure/parent continuation pass. Receipt actor/action/payload identity, replay/conflict and deleted-owner reconciliation remain protected.

Native Teacher fault coverage passes **17 / 636 assertions**, including construction/begin/early and late SQL/rollback/commit/observer failures, delayed/undelivered commitment, exact-primary identity, process-state restoration, byte retention, model refresh and live finalizer controls. The corrected uncertain `teacher.delete` reconciliation is exercised. Existing Course/Blog/Category transport suites pass as well. Positive receipt observation resolves commitment; absence stays uncertain. No reconnect, blind retry or callback framework was added to the protected SQL plan. Bounded cache work remains outside provisional roots. Accepted S2 is not reopened as speculative S1 isolation.

## 12. Migration and engine qualification

The sole Teacher migration adds nullable incarnation/document/photo authority plus a zero-default revision, with restrictive document/asset admission FKs. It adds no table and performs no legacy row rewrite. It preflights exactly 17 participants: teachers, course_categories, blog_posts, blog_course, courses, course_faq, f_a_q_s, slug_redirects, join_now_queries, testimonials, cms_mutations, cms_media_assets, cms_asset_admissions, cms_content_documents, cms_document_admissions, cms_media_references and cms_document_holds.

Fresh Teacher mysql/mariadb driver/engine cases pass **4 / 36 assertions**; frozen Course/Blog/Category engine roundtrips pass **12 / 106 assertions**. Unsuitable MyISAM history is refused before authority admission; accepted InnoDB cases exercise late-failure rollback and down/up. Legacy Teacher/Course relationship rollback/reapply passes in the 55-case restoration class. Actual schema inspection confirms 37 InnoDB tables and both Teacher admission FKs as RESTRICT. Both Laravel driver names were tested on MariaDB 11.8.9, not two different server products. No production migration ran.

## 13. Frozen Slice A/B/C regressions

Fresh native Course/FAQ controls pass 78 cases; Course profile controls pass 7; Blog restoration/inverse/session/concurrency controls pass 125; Category restoration/session/concurrency controls pass 60. Their engine and transport lanes are separately listed. Course HTTP/adapters/schema, managed media, and historical Course/Blog outcome controls also pass. The historical/source group is **37 / 694 assertions**, comprising the maintained 34 historical cases and 3 finite-source-contract cases; static source checks are not claimed as 3 additional native SQL durability tests.

The current owner preserves G03 referenced-byte outcomes, RV29 late/shared references, RV30 owner/history/foreign-root outcomes and RV17 callback/primary-exception/finalizer outcomes at the accepted S2 boundary. Original historical reports/probes remain unchanged. Older separately gated original runtime/queue classes are not claimed as rerun merely because corresponding new-owner outcome controls passed.

## 14. Fresh test ledger and runtime identity

PHP/mysqlnd **8.4.26**, PHPUnit **12.5.19**, MariaDB **11.8.9**, Node **22.14.0**. Host static checks use PHP **8.4.20**. All **122 installed package version/source/dist records match the lock**; nine inspected framework files match workspace/runtime bytes. All three candidate runtime copies match **629 committed source/assets/manifest paths**. No candidate configuration wrapper was used; the native PHPUnit file changes only test database selection. Empty test-only `.env` files supply no user configuration.

Fresh disk-backed native runs were slow. The complete native qualification lane used a new network-isolated MariaDB instance with disposable tmpfs data and default `innodb_flush_log_at_trx_commit=1`; the application account has only its disposable database privileges. This tests real native transactions, independent connections/processes and network acknowledgement faults. It does not qualify physical storage/power-loss durability or Hostinger filesystems. Exact duplicate disk-backed native runs were deliberately stopped after their exact cases passed; their first logs/partial XML/exit 137 remain. The redundant first full-suite run was stopped after the complete second run passed. No partial run is counted as a pass.

Every completed row has exact argument arrays, selected environment, exit, elapsed time, raw log and individual JUnit in E. `fresh-test-ledger.json` independently recounts each XML. Groups overlap and must not be added into an invented unique total.

| Run/evidence stem | Cases | Pass | Fail | Error | Skip | Assertions | Seconds | Exit |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| `blog-engines-fast` | 4 | 4 | 0 | 0 | 0 | 32 | 4.18 | 0 |
| `blog-faults-fast` | 17 | 17 | 0 | 0 | 0 | 636 | 26.92 | 0 |
| `blog-restoration-concurrency-fast` | 125 | 125 | 0 | 0 | 0 | 1001 | 100.91 | 0 |
| `category-engines-fast` | 4 | 4 | 0 | 0 | 0 | 36 | 6.2 | 0 |
| `category-faults-fast` | 17 | 17 | 0 | 0 | 0 | 636 | 24.65 | 0 |
| `category-restoration-concurrency-engine-fast` | 60 | 60 | 0 | 0 | 0 | 528 | 63.6 | 0 |
| `course-engines-fast` | 4 | 4 | 0 | 0 | 0 | 38 | 3.81 | 0 |
| `course-faq-native-fast` | 78 | 78 | 0 | 0 | 0 | 521 | 56.67 | 0 |
| `course-faults-fast` | 16 | 16 | 0 | 0 | 0 | 634 | 24.64 | 0 |
| `course-http-adapters-media` | 22 | 22 | 0 | 0 | 0 | 253 | 16.88 | 0 |
| `course-profile-engine-native-fast` | 7 | 7 | 0 | 0 | 0 | 53 | 5.72 | 0 |
| `full-fresh` (deliberately stopped duplicate; no completed JUnit) | — | — | — | — | — | — | 1202.15 | 137 |
| `full-tmpfs-fresh` | 2719 | 2485 | 0 | 0 | 234 | 24753 | 624.27 | 0 |
| `historical-media-native-fast` | 37 | 37 | 0 | 0 | 0 | 694 | 28.16 | 0 |
| `independent-command` | 4 | 4 | 0 | 0 | 0 | 34 | 4.77 | 0 |
| `independent-concurrency` | 5 | 5 | 0 | 0 | 0 | 63 | 7.31 | 0 |
| `independent-http` | 3 | 3 | 0 | 0 | 0 | 37 | 3.4 | 0 |
| `independent-probes-first` | 3 | 2 | 0 | 1 | 0 | 29 | 3.16 | 2 |
| `independent-probes-fixture-corrected` | 3 | 2 | 1 | 0 | 0 | 30 | 2.86 | 1 |
| `independent-social-http-impact` | 1 | 0 | 1 | 0 | 0 | 7 | 1.64 | 1 |
| `independent-social-repeat` | 1 | 0 | 1 | 0 | 0 | 9 | 1.54 | 1 |
| `managed-media-native` | 8 | 8 | 0 | 0 | 0 | 60 | 7.0 | 0 |
| `social-command-native-fast` | 3 | 3 | 0 | 0 | 0 | 17 | 1.53 | 0 |
| `teacher-engines-fast` | 4 | 4 | 0 | 0 | 0 | 36 | 6.33 | 0 |
| `teacher-faults-fast` | 17 | 17 | 0 | 0 | 0 | 636 | 24.15 | 0 |
| `teacher-functional-fast` | 55 | 55 | 0 | 0 | 0 | 516 | 59.42 | 0 |
| `teacher-functional-native` (deliberately stopped duplicate; no completed JUnit) | — | — | — | — | — | — | 937.62 | 137 |
| `teacher-profile-concurrency-engine-fast` | 15 | 15 | 0 | 0 | 0 | 134 | 13.96 | 0 |

The fresh unfiltered full application suite exits **0**: **2,719 cases; 2,485 passed; 234 skipped; 24,753 assertions; no failures/errors**. This freshly confirms the pass/skip counts, not the implementation report's 24,754 assertion count. The only assertion-count difference is `CmsRichTextEditorTest::test_legacy_editor_is_absent_from_cms_source_and_configuration`, which scans one assertion per file: the prior fixture had 445 scanned files including `config/database.candidate.php`; this byte-preserving fixture has 444 and no wrapper. `full-assertion-delta.json` and `assertion-delta-cause.json` prove the exact delta. No test assertion or application file was changed to obtain it.

Common native command (complete concrete commands are in each result JSON):

```text
GE_PHASE_IV_OWNED_DATABASE=phase_iv_a php -d memory_limit=512M -d zend.exception_ignore_args=1 vendor/bin/phpunit -c phpunit.native.xml --log-junit <output> <files> [--filter=<filter>]
```

Full command inside the isolated `/review` copy:

```text
GOLDENEYE_RELEASE_CONTAINMENT=false DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL= php -d memory_limit=512M artisan test --compact -d memory_limit=512M --log-junit /review/storage/app/full-tmpfs-fresh.xml
```

The first independent probe has 1 fixture error: a factory model had not reloaded database-default columns. Original source/log/XML are preserved. The corrected fixture changes only the before-snapshot to `fresh()->getRawOriginal()`; its original revision assertion then fails, with the other two cases passing. The unchanged social assertion fails again in a separately labelled run, and the independent HTTP impact assertion fails. None was relaxed or repaired.

Other retained operational errors: restricted-token WSL inventory denial (elevated retry succeeds); initial audit network failure (fresh network-enabled retry succeeds with advisories); a runtime inventory accidentally requesting absent mysqli (corrected to installed mysqlnd); Git dubious ownership (command-local safe.directory only); and full-JUnit export path/archive failures. The completed JUnit was recovered through container exec without rerunning tests, then its SHA-256 was checked against the live container before shutdown. Original export results and first ledger helper attempts remain. These are not application findings.

## 15. Skipped and unfinished requirements

| Skipped full-suite class | Cases | Exact fresh native matches | Gate |
|---|---:|---:|---|
| `CourseSelectiveContainmentTest` | 4 | 0 | Original dedicated runtime/independent connection |
| `Ge0gG03ReconnectIntegrityTest` | 1 | 0 | Original dedicated runtime/independent connection |
| `Ge0gMySqlApplicationTest` | 32 | 0 | Original dedicated runtime/independent connection |
| `Ge0gMySqlSlugCollationTest` | 5 | 0 | Original dedicated runtime/independent connection |
| `Ge0gNativeRuntimeTest` | 13 | 0 | Original dedicated runtime/independent connection |
| `Ge0gRuntimePreflightTest` | 4 | 0 | Original dedicated runtime/independent connection |
| `Ge0rR3DatabaseEngineQualificationTest` | 4 | 0 | Original queue qualification database/topology |
| `Ge0rR3DeliveryEvidenceTest` | 3 | 0 | Original queue qualification database/topology |
| `Ge0rR3QueueTopologyTest` | 4 | 0 | Original queue qualification database/topology |
| `HostingerNativeContainmentTest` | 3 | 0 | Actual target/no-PFS qualification |
| `QueueConnectionResolutionTest` | 6 | 0 | Original queue qualification database/topology |
| `QueueConsumptionCoverageTest` | 11 | 0 | Original queue qualification database/topology |
| `QueueEffectiveNameTest` | 6 | 0 | Original queue qualification database/topology |
| `QueueFailoverSafetyTest` | 1 | 0 | Original queue qualification database/topology |
| `SharedHostingBlogCorrectionNativeTest` | 11 | 11 | Owned native/fault fixture; separately qualified |
| `SharedHostingBlogNativeFaultTest` | 17 | 17 | Owned native/fault fixture; separately qualified |
| `SharedHostingBlogNativeQualificationTest` | 12 | 12 | Owned native/fault fixture; separately qualified |
| `SharedHostingCategoryNativeFaultTest` | 17 | 17 | Owned native/fault fixture; separately qualified |
| `SharedHostingCategoryNativeTest` | 17 | 17 | Owned native/fault fixture; separately qualified |
| `SharedHostingCourseCorrectionNativeTest` | 11 | 11 | Owned native/fault fixture; separately qualified |
| `SharedHostingNativeFaultTest` | 16 | 16 | Owned native/fault fixture; separately qualified |
| `SharedHostingTeacherNativeFaultTest` | 17 | 17 | Owned native/fault fixture; separately qualified |
| `SharedHostingTeacherNativeTest` | 19 | 19 | Owned native/fault fixture; separately qualified |

Of 234 SQLite skips, **137 exact class/case identities have fresh positive native matches**, including all **36 Teacher native/fault cases**. Together with 55 native restoration cases, all **91 distinct maintained Teacher cases** have fresh native passes. The remaining **97 original runtime, queue, or target-specific cases** were not run in their dedicated environments. `full-skip-ledger.json` lists every exact identity and match; no skip is a pass.

Required local Teacher, inverse, concurrency, form/session, media, native fault, engine, social-command, frozen regression and full-suite lanes have completed. D-01 remains deliberately unfixed. Separate MySQL-server, physical power-loss, actual Hostinger web/CLI/session/engine/filesystem/cron, backup/restore, real legacy data and cutover qualification remain outside this local review. No skipped original queue/target gate is silently certified.

## 16. Complexity assessment

Verified: one new finite Teacher-selection application class, one Teacher authority migration, no new infrastructure table, dependency, generic CMS framework or required hosting service. The existing Course owner/receipt/media/reference/hold/collector mechanisms are reused. The existing HasMany adapter is shared; no faculty directory, pivot, slug product or frontend redesign was introduced. Work grows with affected Courses because their authoritative documents must be republished. Optional cleanup of Course-centric naming or repeated feature dispatch is not a confirmed defect or a prerequisite for this correction.

## 17. Composer and security gate

Fresh `composer validate --strict --no-interaction` exits **0**. The first locked audit could not access Packagist; its output remains. Fresh network-enabled `composer audit --locked --format=json --no-interaction` exits **1**, reporting:

- `symfony/http-foundation`: CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4.
- `symfony/yaml`: CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z.

**PRE-PRODUCTION SECURITY GATE** remains open. Dependencies were not changed. This is separate from the new D-01 local implementation defect and from Hostinger release qualification.

## 18. Preservation and cleanup

All **743 baseline tracked/nonignored files** retain exact hashes; there are no changed/missing baseline files. All **43 protected historical artwork/probe hashes** match their historical Expected values. HEAD remains the exact report companion, with empty tracked/staged diffs. Dependency manifests/locks, historical reports, original failing probes and unrelated untracked assets are preserved. Reviewer probes, snapshots, first failures and tooling remain outside committed application code under E; the requested report is the sole added root deliverable.

PHP syntax passes all **41 changed PHP/Blade files**. Pint ran on separate copies of the changed PHP files with `--format agent`, exits 0 and changes no copy bytes; the candidate was not formatted. Git whitespace checks pass. `preservation-final.json`, `protected-assets-rehash.json`, `source-parity.json`, syntax/format outputs and per-probe hashes retain the evidence.

All **nine review-owned containers**, the positively identified fault proxy and the exact task-started private daemon were stopped. No other containers were running when the daemon was stopped. The final tmpfs database was dumped to B before shutdown; completed JUnit/logs/observations are retained. Historical containers/images/disk data were not removed. `final-runtime-cleanup.json` records identities, dump/hash, JUnit hash and final disposition. No commit, push, merge, deploy, production mutation/migration, feature activation or Hostinger cutover occurred.

## 19. Confirmed new findings

### D-01 — P2: exact-only social reconciliation republishes nonmatching Teachers and invalidates open forms

**Supported entry point:** `php artisan goldeneye:reconcile-teacher-social-links --apply` with Teacher ownership enabled, on the supported MariaDB `utf8mb4_unicode_ci` fixture.

**Reproducer:** create one Teacher whose Facebook URL is exactly `https://www.facebook.com/goldeneyeacademy` and another whose Facebook URL is `https://www.facebook.com/GoldenEyeAcademy`, with personal LinkedIn unchanged. Run the actual command. The exact row is correctly cleared. The variant's URL fields remain unchanged, but its revision goes **0 → 1**, incarnation/head/document are allocated and an extra completed `teacher.save` receipt is written. `independent-social-observed.json` records before/after rows and both receipts. The revision expectation fails in `independent-probes-fixture-corrected` and again, unchanged, in `independent-social-repeat`.

**Browser consequence:** with only the variant row, GET the actual edit form at revision 0. Run reconciliation; it reports **“0 exact institutional Teacher social value(s) cleared.”** Submit that otherwise valid form at revision 0. Expected: an operation that cleared zero fields on this profile leaves the open form valid. Observed: the actual update route returns `teacher_revision` validation failure, “This teacher was changed by another edit. Reload the profile before saving again.” `independent-social-http-impact` preserves the failed original assertion and HTML/session route outcome.

**Expected versus observed:** nonexact rows should retain their URLs, revision, current document and receipt count. Observed URL preservation is correct, but the unrelated native save is not. This is not silent profile overwrite or media loss; it is an erroneous maintenance mutation with a proven user-visible conflict. The SQL match counters can also overstate byte-exact matches under this collation.

**Proven root cause:** `app/Console/Commands/ReconcileTeacherSocialLinks.php:84–92` uses collation-sensitive SQL selection, adds `_expected_revision` immediately, performs strict PHP URL comparisons, then unconditionally appends a plan even if neither field matched. The native save loop at lines 99–101 executes that revision-only plan. `CourseMutation::writeTeacher()` correctly increments every admitted save revision at line 680. SQLite's case-sensitive selection does not expose this candidate-specific native path. ROOT CAUSE IS PROVEN.

**Smallest correction boundary:** the Teacher-only reconciliation command's exact scalar selection/plan compilation and its displayed exact-match counts. Do not enroll no-change rows; derive reporting from the same actual exact matches. Add focused PHPUnit regressions for nonexact collation matches and unchanged open-form revision, preserving personal URLs, late-row atomicity, backup guards, ambiguous commitment and cache timing. No shared owner/schema/media/transaction rewrite is indicated. **No correction was implemented during review.**

No new P0/P1 defect was established. The single P2 finding prevents freezing Slice D. Suspected inherited-writer and connection-warning counterexamples did not reproduce and are not promoted into defects.

## 20. Exact next action and verdict

Authorize a targeted D-01 command correction with native regression tests, then request fresh independent revalidation. Keep all four feature opt-ins OFF and global containment ON. Do not begin the next CMS slice, modify dependencies, deploy, activate production features or start Hostinger cutover under this review. Security remediation and target qualification remain separate gates.

**PHASE IV SHARED-HOSTING IMPLEMENTATION SLICE D INDEPENDENT REVIEW FAILED — TARGETED CORRECTION REQUIRED**
