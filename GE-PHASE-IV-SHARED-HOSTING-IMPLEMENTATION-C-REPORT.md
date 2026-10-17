# Phase IV shared-hosting implementation — Slice C / Course Categories

Local implementation and qualification completed 17–18 October 2026, Asia/Katmandu. Fresh independent review and the remaining release gates below are still required; this is not independent acceptance or production-readiness certification.

## 1. Exact starting checkpoint

Starting HEAD is `a99efab56f1fdc504e07bbeb2586b2ff38d5bea6`, with sole parent `c065285558e0df64152dc1be15acf4dca8232bc1`. Accepted Slice A `b9be002a65fdd3f1832e9c75d727a4137d75e18a` is an ancestor. The repository matches the authorized frozen starting checkpoint. Initial tracked/staged changes were empty. The pre-existing untracked historical reports and artwork are preserved.

The starting branch was `codex/phase-iv-blog-native-ownership`; implementation uses `codex/phase-iv-category-native-ownership`. No production environment, database, migration, activation, push, merge, deployment or cutover is authorized or performed.

Inputs consulted include the Slice A/B implementation reports, their original failed reviews, correction reports and accepted correction reviews; OWN/REF closure and the accepted supported-application S2 isolation contract. Prior failed evidence remains evidence. This implementation does not claim independent review.

Evidence directory (**E**): `storage/app/phase-iv-c-20261017/`. Individual result JSON files contain exact command arrays, exits, durations and JUnit totals; matching logs/XML retain actual outcomes. Original evidence directories are not reused as output destinations.

## 2. Functionality inventory and classification

| Existing path | Starting classification | Slice C behavior |
|---|---|---|
| Admin create/update/delete | Contained by release containment; legacy writes behind containment | Category-specific opt-in selects the existing native owner, receipts and cache recovery. Existing routes/forms/layout remain. |
| Status toggle | Legacy direct write; previously omitted from the containment verb map | Native locked toggle with stable receipt when opted in; otherwise contained while global containment is on. |
| Ordering | Existing `order_priority`, default 0, permitted range 0–9999 | Remains part of create/update; no reorder endpoint or bulk UI invented. |
| Names, description and metadata | Existing fillable fields and CMS validation | Preserved in the Category document. Omitted existing metadata is retained. Category metadata does not replace catalogue metadata. |
| Slugs | Required normalized unique live slug; no Category slug-history trait | Live uniqueness remains; edits do not create redirects or reserve historical Category slugs. |
| Images | Existing upload, legacy selection, blank-edit preservation and removal | Uses the existing immutable managed-media authority, admissions, references and holds. Legacy public images remain compatible and retained. |
| Category → Courses | HasMany; counts, eager reads and singleton model writes | Reads remain ordinary. Singleton writes verify both owners, then use the Course adapter. Unsupported aggregate writers reject before partial writes. |
| Course → Category | Existing nullable belongsTo and admin selection | Qualified Course save remains the assignment/reassignment owner. Native SQL derives current Category name/slug under its lock. |
| Category rename → Course labels | Broken with Course ownership enabled: legacy mass update hits the guarded Course builder | Each affected Course is republished through the existing finite Course document plan in the same Category transaction. |
| Category deletion with Courses | CMS refuses every referencing Course, including inactive Courses; FK itself is weaker (`SET NULL`) | Preserves the stricter established CMS refusal. No cascade, automatic reassignment or detach is introduced. |
| Public category URLs | Existing routes permanently redirect to the Course-list filter | Preserved, including the legacy spelling/alias behavior. No new landing page or history mechanism. |
| Public consumers | Homepage, catalogue, Course list/filter/detail, shared navigation and contact consumers | Committed names, links, counts, visibility and memberships use current data. Category-only opt-in also reads authoritative Course documents. |
| Staff permissions | Admin mutations; Staff creation forced inactive | Existing request and route permissions remain. Guests and unauthorized roles are rejected. |
| Category baseline seeder | Guarded production baseline, per-record `updateOrCreate` | Same supported helper enters the native owner when opted in; actual seeder replay is tested. Production guard is unchanged. |
| Mixed maintenance/baseline commands | Previously deferred whole-command migration | Category model calls use the adapter while opted in. This slice does not certify atomicity or migrate other owners in mixed commands. Arbitrary raw SQL is outside supported ownership APIs. |
| Branding image replacement | Deferred mixed asset replacement includes direct Category builder updates | Branding remains contained. The guarded Category builder rejects that unqualified write when Category ownership is enabled; this slice does not migrate or certify the whole Branding replacement workflow. |

## 3. Demonstrated defects and corrections

The first two maintained regressions failed before application changes: opted-in Category create still returned 503, and a Category rename with Course ownership enabled failed at the prohibited bulk Course writer. Both exact regressions subsequently passed.

Broader qualification found the existing media-serving opt-in check admitted only Courses/Blogs; Category-only held-image serving returned 404. The correction adds Category admission to that existing route; the exact image test passes.

An inverse-writer counterexample uses real Category rows with colliding IDs in two isolated databases. Inherited `HasMany::save` followed the supplied Course's own connection and silently assigned the default-writer Course through a foreign Category relation. The finite adapter now checks parent and Course writer identity before foreign-key mutation or save. Same-writer named aliases, singleton creation, save and quiet operations remain supported. The first failed counterexample and subsequent correction results are retained.

A real existing Course form with a managed photo submitted a blank `photo_path`, meaning preserve the image in the native adapter. Under Category-only opt-in the old containment comparison falsely treated that text edit as a media change and returned 503. The narrowly scoped correction admits that preservation intent only when Category ownership selects the native Course adapter. Uploads and actual image replacement remain contained while the Course opt-in is off.

First failures also retain fixture/control issues separately from product findings: the host PHPUnit bootstrap path failure; a failed source-copy ownership check; a shell filter dispatch failure; the old fixed migration rollback depth; two native concurrency fixtures supplying an uncompiled floating-point rating; and an adapter override initially missing its parent's optional argument default. None is represented as a passing test or erased.

The frozen finite-surface source-contract test also initially rejected the newly authorized Category entry points. Its expected lists now include exactly Category save/delete/toggle on `CourseMutation` and Category save/delete on `CourseCallerContext`. Its forbidden-framework, callback, reconnect, parameter-type, finalizer and handler assertions are unchanged. The exact three-test file passes in portable and native configurations; the original Course-group failure remains retained.

## 4. Implementation and complexity

`CourseMutation` gains only Category save/delete/toggle entry points, a fixed Category field list, `category/v1` receipts and a finite Category SQL branch. `CourseCallerContext` selects that branch using its existing operation savepoint protocol. The existing cache and media services admit the additional owner/scope; there is no second transaction owner, connection manager, registry, receipt table, cleanup system, CRUD platform or infrastructure service.

The existing Category model reuses the accepted standalone save/delete/quiet/OrFail/helper, uncertainty/reload, profile and presentation patterns plus the existing guarded builders. The sole new application class, `ManagedCategoryCourses`, is a finite HasMany adapter required to preserve singleton inverse assignments while rejecting partial aggregate writes and cross-writer saves. It is not a generic relationship framework.

One migration adds `owner_incarnation`, `content_revision`, `current_document_id` and `image_asset_id` to `course_categories`, with restrictive document/asset admission foreign keys. It checks all participating tables are InnoDB for both real Laravel driver names before adding authority. **No table is added.** Existing rows remain legacy until their first qualified mutation.

Course model/controller/request/form and FAQ association guards select the accepted Course ownership path when Category-only opt-in needs to maintain Course documents. The actual Course feature flag stays off, and its existing HTTP containment remains effective. This prevents a Category rename or reassignment from leaving authoritative Course payloads stale; it also preserves the existing allowed Course content edit and FAQ membership interfaces.

## 5. Category/Course integrity and concurrency

Category mutation discovers its current Course participants without locks, locks their Course rows in ascending order, then locks the Category. This matches the accepted Course → Category order. It rereads membership under the Category lock. A newly discovered Course produces bounded rejection rather than acquiring another Course lock in reverse order; receipt and all writes roll back. Shrinkage is derived from current membership, so a Course reassigned while the Category waits is not overwritten.

Renaming updates the Category and each affected Course projection/document/head in one root. Course FAQ memberships, slug history, image authority and other Course fields are retained by the existing Course plan. Status and ordering changes retain their existing visibility meaning. Deletion refuses any current member under the same protocol.

Native peer tests positively observe competing SQL before disposition. They cover rename versus reassignment, assignment waiting for a rename, newly committed Course insertion while rename/delete waits, and concurrent duplicate-slug creation. Blog-first/Course lock ordering is unchanged.

## 6. Writer and caller boundaries

Supported Category model saves, OrFail/quiet variants, seed helpers and singleton inverse writes enter the same native owner. Guarded Eloquent/base builders reject bulk/numeric/recursive writes. Aggregate HasMany writers reject before the first supplied Course is saved. Foreign named owners reject; equivalent named aliases remain usable.

Ordinary Laravel caller roots reject without being committed, rolled back or replaced. Enrolled native callers retain their root and operation savepoint authority. Late Category failure restores only its child scope, preserving parent and sibling work. Successful child work remains provisional until the caller chooses commit/rollback. No framework/cache callback is introduced into the protected native interval.

`CourseCategorySeeder` and `CourseSeeder` use model helpers/readers. `NormalizeBrandCopy` has per-model Category saves; `PublishGoldenEyeContentBaseline`/whole mixed baseline and normalization qualification remains deferred with the original roadmap. No maintained direct Category builder writer was silently converted into an unowned bulk update. No arbitrary SQL interception framework is introduced.

## 7. Media, receipts and rollback

Category uploads have a distinct logical identity prefix and reuse private immutable byte preparation, sealing, admissions and manifests. Failed SQL retains both previous and newly prepared bytes. Blank image paths preserve existing images; explicit removal and legacy selections clear managed primary authority through the existing semantics. Referenced images and public/authenticated holds protect bytes after replacement/deletion.

Both existing collector owner-head queries now include Category heads before their limits. Restrictive admission foreign keys remain the retirement barrier. The existing bounded recovery command/scheduler also drains Category receipts; no permanent worker, Redis, Supervisor, PFS privilege or new production service is required.

Receipt claim, command digest, result, Category/Course SQL and pending cache work share the existing root. Repeated matching forms replay without repeating toggles or recreating deleted owners/images; actor/action/payload conflicts reject normally. Failed commit handling remains receipt-only observation, with missing receipt unresolved. Exact-primary exception, cleanup-secondary and caller-disposition controls are tested through real native proxy faults.

## 8. Public synchronization and preservation

Category-only opt-in refreshes public Category navigation/homepage consumers and affected Course presentations from current authoritative data, including when cache invalidation fails. Cache acknowledgement remains deferred and truthful. Existing Course filters, breadcrumbs, counts and catalogue canonical/noindex behavior remain.

Views change only hidden mutation identities and compatible image source/preview values. No CSS, layout, marketing copy, navigation design, SEO architecture or landing-page redesign is introduced. There is no feature removal or relaxation of the frozen Course/Blog ownership rules.

The initial preservation inventory contains 728 existing tracked/nonignored files. Final checks find exactly 34 intended existing-file changes, 694 unchanged files and no unexpected modifications. All 43 protected historical asset/probe Expected hashes match freshly calculated bytes. Dependency manifests/locks and prior reports/evidence are retained.

## 9. Qualification ledger

Groups overlap; unique-test claims use the full-suite catalogue, not a sum of reruns. Skips are not passes. SQLite compatibility results do not establish native shared-hosting correctness.

| Retained run | Tests | Pass | Fail | Error | Skip | Assertions | Exit |
|---|---:|---:|---:|---:|---:|---:|---:|
| `category-first-red` | 2 | 0 | 2 | 0 | 0 | 4 | 1 |
| `category-exact-regression` | 2 | 0 | 2 | 0 | 0 | 4 | 1 |
| `category-exact-synced` | 2 | 2 | 0 | 0 | 0 | 11 | 0 |
| `category-portable` | 39 | 38 | 1 | 0 | 0 | 255 | 1 |
| `category-image-correction` | 1 | 1 | 0 | 0 | 0 | 19 | 0 |
| `category-only-course-faq` | 1 | 1 | 0 | 0 | 0 | 11 | 0 |
| `migration-old-assumption` | 1 | 0 | 1 | 0 | 0 | 4 | 1 |
| `category-added-portable` | 1 | 1 | 0 | 0 | 0 | 11 | 0 |
| `category-extra-controls` | 2 | 2 | 0 | 0 | 0 | 11 | 0 |
| `category-engine-roundtrip` | 4 | 4 | 0 | 0 | 0 | 36 | 0 |
| `category-concurrency-profile` | 13 | 11 | 0 | 2 | 0 | 96 | 2 |
| `category-native` | 39 | 39 | 0 | 0 | 0 | 347 | 0 |
| `category-concurrent-insert-fixture-correction` | 2 | 2 | 0 | 0 | 0 | 22 | 0 |
| `category-native-extra` | 3 | 3 | 0 | 0 | 0 | 28 | 0 |
| `frozen-engine-roundtrips` | 8 | 8 | 0 | 0 | 0 | 70 | 0 |
| `category-writer-shared-media` | 2 | 2 | 0 | 0 | 0 | 13 | 0 |
| `category-foreign-relation-first-red` | 1 | 0 | 1 | 0 | 0 | 4 | 1 |
| `category-foreign-relation-correction` | — | — | — | — | — | — | 2 |
| `category-foreign-relation-correction-v2` | 3 | 3 | 0 | 0 | 0 | 19 | 0 |
| `category-managed-course-edit-first-red` | 1 | 0 | 1 | 0 | 0 | 4 | 1 |
| `blog-profile-native` | 8 | 8 | 0 | 0 | 0 | 60 | 0 |
| `category-managed-course-edit-correction` | 1 | 1 | 0 | 0 | 0 | 10 | 0 |
| `category-native-faults` | 17 | 17 | 0 | 0 | 0 | 636 | 0 |
| `course-faq-native` | 37 | 36 | 1 | 0 | 0 | 459 | 1 |
| `blog-native` | 43 | 43 | 0 | 0 | 0 | 547 | 0 |
| `blog-native-faults` | 17 | 17 | 0 | 0 | 0 | 636 | 0 |
| `finite-source-contract` | 3 | 3 | 0 | 0 | 0 | 224 | 0 |
| `finite-source-contract-native` | 3 | 3 | 0 | 0 | 0 | 224 | 0 |
| `faq-native` | 8 | 8 | 0 | 0 | 0 | 86 | 0 |
| `category-final-native` | 6 | 6 | 0 | 0 | 0 | 54 | 0 |
| `course-profile-native` | 7 | 7 | 0 | 0 | 0 | 53 | 0 |
| `course-native-faults` | 16 | 16 | 0 | 0 | 0 | 634 | 0 |
| `historical-native` | 34 | 34 | 0 | 0 | 0 | 446 | 0 |
| `full-application` | 2628 | 2430 | 0 | 0 | 198 | 24319 | 0 |
| `category-index-whitespace-check` | 1 | 1 | 0 | 0 | 0 | 11 | 0 |

Each row is an actual invocation, including first failures; rows are not summed as independent coverage. `—` means no valid JUnit totals were produced after the fatal override-signature error. `category-added-portable` completed only the one test shown before the outer shell's unquoted filter dispatch failed; it does not establish execution of the other requested controls. Initial host PHPUnit/bootstrap, host Pint and WSL access/source-copy limitations are qualification-environment failures, with the original tool outputs retained; the qualified disposable Linux runtime supplies the successful execution evidence.

The union of successful native-configured case identities is **259**, retained in `E/native-unique-summary.json`: 47 Category restoration cases, 17 Category caller/engine/concurrency cases, 17 Category native fault cases, and 178 frozen Course/FAQ/Blog/media/historical/source controls. Three of those 259 are static source-contract cases; native configuration is not represented as a database assertion for static tests. Previously failed cases enter this union only after their exact correction passes. This deduplicated catalogue is additional to the full-suite result, not added to its test total.

Runtime preflight checks PHP/mysqlnd 8.4.26, MariaDB 11.8.9, PHPUnit 12.5.19, Node 22.14.0, required PHP extensions, 122 locked package metadata records and eight critical framework-file byte comparisons. Test databases are disposable task-owned `phase_iv_a` instances with explicit fixture assertions. A disclosed disposable database-config wrapper allows the SQLite environment test path; native configuration arrays remain unchanged. Actual Hostinger and independent MySQL-server qualification are not claimed.

The unfiltered full application suite exits **0**: **2,628 discovered cases, 2,430 passed, 198 skipped, 24,319 assertions, zero failures/errors**, in 2,536.43 seconds. All 47 Category restoration cases pass. All 259 native-configured case identities match the full-suite catalogue. The full run uses the accepted compatibility-only `GOLDENEYE_RELEASE_CONTAINMENT=false` process override; target-containment tests explicitly set containment on. No environment file or repository default is changed.

The **198 skips are not passes**: 34 Category native-only cases, 27 Course native-only cases and 40 Blog native-only cases all pass their separate MariaDB lanes; the other 97 retain their original independent-connection/MySQL/PFS/queue/target prerequisites. `E/full-suite-summary.json` records every skipped class, count and available source prerequisite. No new certification of those 97 cases is inferred.

Final Pint (`vendor/bin/pint --dirty --format agent` plus the six new PHP files) passes. Final syntax checks pass for all 40 PHP/Blade files. **551 source-copy byte comparisons and eight critical framework comparisons pass.** The initial 728-file inventory has 694 unchanged files and exactly 34 intended existing-file changes, with no unexpected changes. All 43 historical asset/probe Expected hashes match fresh bytes. The six new implementation files produce the 40-file source/test manifest; the requested report is separate.

The first final diff check found one trailing space on the changed Category index image line (`E/diff-first-failure.json`). Removing that space is the only source delta after the full suite; the existing Category index/visible-management-controls test then passes **1/11**, and final source parity, syntax and `git diff --check` pass. No functional code changed after the full suite. Final reporting helpers also required UTF-8 decoding and Windows-to-WSL absolute-path mapping; their original tool errors are retained and are not application test failures. The original host/bootstrap and failed application/control results remain retained above.

Fresh Composer strict validation exits 0. Fresh locked audit evidence is `E/composer-audit-final.json` with exit 1 and exactly the two unchanged advisories in section 11. No dependency, lock file or local `.env` was changed. `.env` still has its 7 September 2026 modification date.

All seven owned test containers and the verified task-started daemon are stopped after completed test processes. The active owned proxy is stopped; proxies from before the WSL restart were already gone. Database volumes, candidate copy and all evidence remain retained; unrelated historical containers/data are not removed (`E/native-cleanup.json`, `E/cleanup-final.json`). The idle PHP `sleep infinity` containers have stop status 137; this is cleanup after completed qualification, not a failed test process.

## 10. Frozen Slice A/B controls

The retained first Course group has 37 cases: 36 pass and the finite-source surface test fails because its old list omits Category methods. All 34 Course adapter/HTTP/mutation/media cases pass. After the explicit surface-list correction, the exact source-contract file passes all 3 cases/224 assertions in both configurations. Further native groups pass FAQ membership/inverse controls (8/86), Course caller profiles (7/53), Course faults (16/634), Blog restoration and concurrent correction controls (43/547), Blog caller profiles (8/60), Blog faults (17/636), and both frozen engine-admission/roundtrip sets (8/70). There are no skips in these native groups.

Blog's 43-case group includes all 11 inverse-locking/concurrency and native publication/UTC correction cases. Its excluded invalid-input and unsupported-writer data providers remain in the full compatibility suite. Both historical classes pass all 34 cases/446 assertions, including G03/RV29/RV30/RV17 state, exact-byte, child/root and caller-disposition outcomes. Course and Blog heads participate in the shared Category-media retention counterexample.

The two existing Course migration tests include the new fourth migration in their rollback depth. The Blog engine fixture drops the dependent Category authority before dropping foundation tables. Existing safety assertions are retained.

## 11. Security and release gates

Fresh `composer audit --locked --format=json` exits 1 with the same two advisories: `symfony/http-foundation` CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4, and `symfony/yaml` CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z. This remains **PRE-PRODUCTION SECURITY GATE**. Dependencies are not updated. Composer strict validation passes.

Configuration defaults remain:

```text
GOLDENEYE_PHASE_IV_COURSES=false
GOLDENEYE_PHASE_IV_BLOG=false
GOLDENEYE_PHASE_IV_CATEGORIES=false
GOLDENEYE_RELEASE_CONTAINMENT=true
```

The actual Blog variable is singular `BLOG`. Test opt-ins/compatibility containment overrides exist only in disposable test processes. Other CMS containment is preserved.

Remaining gates include fresh independent exact-commit implementation review; separate advisory remediation; actual Hostinger web/CLI/mysqlnd/transport/session/shutdown and filesystem durability/ownership qualification; matched backup/restore, legacy provenance, cron/cleanup/hold capacity, production migration/activation authorization and cutover. Whole deferred mixed maintenance commands and later CMS slices remain unqualified.

## 12. Commit and next action

Implementation commit: `7dd471de4238092e6f348452e790c977fd01c385`.

Parent: `a99efab56f1fdc504e07bbeb2586b2ff38d5bea6`.

Branch: `codex/phase-iv-category-native-ownership`.

The implementation commit contains exactly **40 files, 2,439 insertions and 99 deletions**. A second, report-only commit is the minimum justified companion: it records this immutable implementation hash and completed qualification without changing tested application code. Its own identity and parent are recorded in the final completion ledger and user handoff.

Changed implementation files, relative to `C:\xampp\htdocs\antigravity projects\Laravel-Goldeneye`:

```text
app/Console/Commands/RecoverCourseMedia.php
app/Http/Controllers/Admin/CourseCategoryController.php
app/Http/Controllers/Admin/CourseController.php
app/Http/Controllers/Admin/FAQController.php
app/Http/Controllers/ManagedCourseMediaController.php
app/Http/Controllers/Site/CoursesController.php
app/Http/Controllers/Site/SiteController.php
app/Http/Requests/Admin/CategoryRequest.php
app/Http/Requests/Admin/CourseRequest.php
app/Http/Requests/Admin/FAQRequest.php
app/Models/BlogPost.php
app/Models/Course.php
app/Models/CourseCategory.php
app/Models/FAQ.php
app/Providers/SettingsServiceProvider.php
app/Services/CourseCacheInvalidation.php
app/Services/CourseMutation.php
app/Services/ManagedCourseMedia.php
app/Support/CourseCallerContext.php
app/Support/ManagedCategoryCourses.php
app/Support/ReleaseContainment.php
config/goldeneye.php
database/migrations/2026_10_17_131035_add_managed_document_authority_to_course_categories.php
resources/views/admin/categories/create.blade.php
resources/views/admin/categories/edit.blade.php
resources/views/admin/categories/index.blade.php
resources/views/admin/courses/create.blade.php
resources/views/admin/courses/edit.blade.php
resources/views/admin/courses/index.blade.php
resources/views/site/catalogue/index.blade.php
resources/views/site/courses/courses.blade.php
routes/console.php
tests/Feature/SharedHostingBlogNativeQualificationTest.php
tests/Feature/SharedHostingCategoryNativeFaultTest.php
tests/Feature/SharedHostingCategoryNativeTest.php
tests/Feature/SharedHostingCategoryRestorationTest.php
tests/Feature/SharedHostingCourseCorrectionNativeTest.php
tests/Feature/SharedHostingCourseMutationTest.php
tests/Unit/SharedHostingSourceContractTest.php
tests/phase_iv_category_peer.php
```

The companion commit contains only `GE-PHASE-IV-SHARED-HOSTING-IMPLEMENTATION-C-REPORT.md`. No push, merge, deployment, production migration, feature activation or next-slice implementation is performed.

**Next action:** fresh independent Slice C review of the exact implementation commit and this report, retaining all three opt-ins OFF and global containment ON. Independent acceptance is not claimed.

**PHASE IV SHARED-HOSTING IMPLEMENTATION SLICE C COMPLETE — COURSE CATEGORIES READY FOR FRESH INDEPENDENT REVIEW**
