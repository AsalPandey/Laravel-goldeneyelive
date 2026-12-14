# Phase IV shared-hosting Slice A independent implementation review

Review date: 2026-10-16, Asia/Katmandu. This is an exact-commit implementation review, not a deployment or Hostinger qualification certificate.

## 1. Exact baseline

Candidate: `4a3444544f097f2ba1815744bcf605cfa5349325`. Its actual sole parent is `25de7cccafc977cc021e1f780c50ec3d0928d2a3`. Independently checked with `git show -s --format='%H%n%P%n%s'` and the actual parent-to-candidate diff. HEAD remains the candidate.

## 2. Independence

The code assessment and this report were produced by a fresh independent reviewer agent that did not implement the candidate. The coordinating agent implemented the candidate and is not represented as an independent implementation reviewer. It executed fresh qualification commands and supplied retained raw results; the reviewer inspected the actual source, installed framework implementations, changed tests, historical requirements, and new counterexample evidence separately. Implementation-report conclusions and counts were not used as acceptance evidence. The Laravel best-practices skill and relevant security, migrations, architecture, and error-handling rules were read for this review. No implementation fixes or changes to original tests were made.

## 3. Exact diff and complete file classification

The actual diff contains 56 files. Classification is by responsibility, not an automatic acceptance of correctness. There are no suspicious/unrelated files.

| File | Classification |
|---|---|
| `GE-PHASE-IV-SHARED-HOSTING-IMPLEMENTATION-A-REPORT.md` | report only |
| `app/Console/Commands/RecoverCourseMedia.php` | required implementation |
| `app/Http/Controllers/Admin/CourseController.php` | required implementation |
| `app/Http/Controllers/ManagedCourseMediaController.php` | required implementation |
| `app/Http/Controllers/Site/BlogController.php` | required public compatibility |
| `app/Http/Controllers/Site/CoursesController.php` | required public compatibility |
| `app/Http/Controllers/Site/SiteController.php` | required public compatibility |
| `app/Http/Requests/Admin/CourseRequest.php` | required implementation |
| `app/Models/BlogPost.php` | required implementation |
| `app/Models/Course.php` | required implementation |
| `app/Models/FAQ.php` | required implementation |
| `app/Providers/AppServiceProvider.php` | required implementation |
| `app/Services/CourseCacheInvalidation.php` | required implementation |
| `app/Services/CourseMutation.php` | required implementation |
| `app/Services/ManagedCourseMedia.php` | required implementation |
| `app/Support/CmsContentSanitizer.php` | required public compatibility |
| `app/Support/CourseCallerContext.php` | required implementation |
| `app/Support/CourseMutationRejected.php` | required implementation |
| `app/Support/ManagedCourseBuilder.php` | required implementation |
| `app/Support/ManagedCourseQueryBuilder.php` | required implementation |
| `app/Support/ManagedCourseRelations.php` | required implementation, with findings below |
| `app/Support/NativeMutationBoundary.php` | required implementation |
| `app/Support/PublicAsset.php` | required public compatibility |
| `app/Support/ReleaseContainment.php` | required implementation |
| `app/Support/SharedHostingConnectionProfile.php` | required implementation |
| `app/Support/SharedHostingHandleExceptions.php` | required implementation |
| `app/Support/StructuredData.php` | required public compatibility |
| `bootstrap/app.php` | required implementation |
| `config/goldeneye.php` | required implementation |
| `database/migrations/2026_10_15_010729_create_shared_hosting_mutation_media_tables.php` | required migration |
| `database/migrations/2026_10_15_010731_add_managed_document_authority_to_courses.php` | required migration |
| `resources/views/admin/courses/create.blade.php` | required implementation |
| `resources/views/admin/courses/edit.blade.php` | required implementation |
| `resources/views/admin/courses/index.blade.php` | required implementation |
| `resources/views/site/blog/show.blade.php` | required public compatibility |
| `resources/views/site/catalogue/index.blade.php` | required public compatibility |
| `resources/views/site/courses/course-all.blade.php` | required public compatibility |
| `resources/views/site/courses/course-detail.blade.php` | required public compatibility |
| `resources/views/site/courses/courses-category.blade.php` | required public compatibility |
| `resources/views/site/courses/courses.blade.php` | required public compatibility |
| `resources/views/site/index.blade.php` | required public compatibility |
| `routes/console.php` | required implementation |
| `routes/web.php` | required implementation |
| `tests/Feature/ManagedCourseMediaTest.php` | required test |
| `tests/Feature/SharedHostingCourseAdaptersTest.php` | required test |
| `tests/Feature/SharedHostingCourseHistoricalOutcomesTest.php` | required test |
| `tests/Feature/SharedHostingCourseHttpTest.php` | required test |
| `tests/Feature/SharedHostingCourseMutationTest.php` | required test |
| `tests/Feature/SharedHostingFatalBootstrapTest.php` | required test |
| `tests/Feature/SharedHostingFatalProcessTest.php` | required test |
| `tests/Feature/SharedHostingMediaSchemaTest.php` | required test |
| `tests/Feature/SharedHostingNativeFaultTest.php` | required test |
| `tests/Unit/NativeMutationBoundaryTest.php` | required test |
| `tests/Unit/SharedHostingConnectionProfileTest.php` | required test |
| `tests/Unit/SharedHostingSourceContractTest.php` | required test |
| `tests/phase_iv_fault_proxy.py` | required test fixture |

The view changes are image accessors, safe managed-image previews, and mutation form identities. The actual diff has no layout/navigation/campaign-copy redesign, dependency/lockfile modification, unrelated CMS migration, or production environment file.

## 4. Feature flag and containment

`config/goldeneye.php` defaults Course to false and release containment to true. Entry controllers/model adapters use strict `=== true` opt-in checks. The media route and recovery command also reject while off. `ReleaseContainment` exempts only CourseController when opted in; other previously contained CMS mutations retain their guards. With containment ON, the existing provider selects ordinary MySQL connections, so FAQ's existing framework transaction does not invoke the old PFS-backed connector. The Course native service opens its own exact PDO and does not select the old upload machinery. No production `.env` change exists. Flags were set only inside isolated qualification processes/tests, never globally.

## 5. Course CRUD

The finite native plan serializes the existing owner, applies category/teacher labels, preserves omitted media and FAQs, updates enquiry/testimonial labels, records slug history, writes the document/reference/head and completes the receipt in one transaction. Delete relies on the existing Course FK dispositions for FAQ/Blog pivots and nullable references and deletes slug history in the same root. Repeated matching receipts replay instead of applying another mutation. Validation precedes staging in the HTTP path; native business checks occur under the native root. Existing image selection clears the managed asset identity; blank input preserves it. New PHP tests cover normal create, long content, omitted/empty/retained-inactive FAQ selections, late SQL failure, slug/labels, replacement, featured/order, delete and replay. Their green totals do not close the inverse FAQ bypass in section 28.

## 6. FAQ semantics

Forward `CourseMutation` validates new inactive assignments and preserves already assigned inactive FAQs; it normalizes IDs, computes pivot changes, then replaces the selection atomically. Caller child rollback restores owner/history/pivots/receipt. However, inverse FAQ association writes are explicitly delegated to ordinary Laravel SQL by `ManagedCourseRelations`. The independent probes prove that the same new inactive FAQ rejected by forward sync is accepted by reverse sync and actual Admin FAQ store HTTP, without a native receipt. Global containment remained ON inside the HTTP probe. This violates the requested uniform new-inactive-assignment rule; see finding A-01.

## 7. Frontend synchronization

Actual public consumers inspected: homepage, catalogue, course listing, category redirects, detail, Blog-related cards, metadata and structured Course image data. Homepage replaces cached plain objects with Eloquent Course instances only on the opted-in path; the template retains a correct plain-object fallback. Managed model getters acquire the current admitted document and hold before emitting image URLs. List consumers filter a disappeared/unpublished snapshot; detail returns 404. Legacy image paths retain PublicAsset handling. Category legacy pages redirect to the current filtered listing. The committed HTTP tests exercise successful CMS edits and these rendered outputs, including an actual query-to-snapshot unpublish race. No frontend layout redesign was found.

## 8. Native owner

`CourseMutation` uses a profile-created nonpersistent built-in PDO, native begin/commit/rollback and fixed private parameterized SQL. The first business write claims the mutation. No Laravel Connection transaction wrapper, query/model dispatcher, container resolution, logger/report callback, reconnect, retry, PFS lookup or arbitrary executor is present in its protected interval. PDO and statements are cleared before global-state restoration. `insert`/`update` construct SQL only from private fixed tables and the closed field set. PHP scalar inputs and finite command choices are prepared before entry. Media reservation/sealing/retirement use separate finite native protocols.

## 9. Caller composition

`CourseCallerContext` enrolls before begin, qualifies a native PDO, pins a scalar fatal lease and owns one root lifecycle. The child receives only the active approved operation scope. A random nonce plus monotonic sequence avoids collisions with normal caller savepoints; rollback-to/release affects only that operation. The child's catch does not end the root; caller continuation and later commit/rollback remain available. A retired capability rejects fresh work, wrong database declarations reject before child SQL, and named model adapters compare profile identities. Explicit disposal checks live PDO aliases before terminal release. This is the accepted trusted-caller S2 protocol, not isolation from arbitrary caller lifecycle manipulation. However, qualification accepts a caller session with a materially wrong charset and commits divergent Course/document data; A-03 is runtime-proven. Actual different-MySQL-database rejection still passes independently; this does not cure session-profile admission.

## 10. Exception behavior

Source rethrows the exact caught primary object. Rollback/observer errors become secondary scalar diagnostics. Begin failure does not falsely claim successful begin. Once commit is attempted, no rollback/replay is attempted; only a fresh receipt read can establish committed acknowledgement failure. Absent evidence stays Attention. Native tests instrument only inert primary-object capture in a hash-reconstructible copy and use `assertSame` on the actual first exception object; they do not rely only on class/message equality. The model gates ambiguous-state access until matching receipt reconciliation. Fresh qualification results are recorded below when complete.

## 11. Receipts and idempotency

The composite `(scope,id)` primary key binds actor/action/canonical command hash. Claim precedes owner work; result/completion/cache-pending share the transaction. Matching completed retries return the original result, conflicting reuse rejects, and upload replay checks original hash/size/MIME without restaging a cleaned-up file. Receipt presence is not inferred from first absence. Delete certificates use a distinct scope and bind immutable asset/key/hash; no path scan is deletion proof. All externally repeatable Course mutations need this guarantee, and cleanup certificates reuse the existing receipt table rather than adding another outbox. No unnecessary generic receipt framework was found.

## 12. Media preparation and replacement

Staging happens before caller enrollment. Actor/form-derived identity is distinct from a random immutable physical key; metadata reservation precedes exclusive file creation, flush/fsync, hash/size verification and admission. Business failures never synchronously unlink old/new bytes. Replacement links the sealed admitted asset in the same owner/document root; prior documents retain their refs until retirement. Legacy/default selection remains available. Failed/partial staging is conservative and becomes an eligible orphan rather than compensation authority. Type/size validation is enforced in the HTTP request; the stage method separately rejects unsupported MIME/invalid/empty uploads. Internal stage callers are trusted, not a public unrestricted upload endpoint.

## 13. Serving and holds

Snapshot verifies owner/incarnation/revision, admitted document, payload hash and manifest before committing a 24-hour audience-bound hold. Public snapshots additionally recheck current publication/category visibility. Draft previews mint authenticated user audience only; serving requires that authenticated identity. The route checks feature opt-in and UUID shape; held lookup checks kind/audience/expiry/Ready asset. Only fixed random key formats reach private storage; per-file symlinks/nonfiles reject. Stream opens under the same asset filesystem lock used by collection and retains an open descriptor. MIME is fixed by admitted extension; nosniff and private cache headers are emitted. PublicAsset and HTML sanitizer deny the managed namespaces. Filesystem-root ownership/symlink topology still needs later target qualification.

## 14. Cleanup and orphans

Cleanup first expires bounded holds and retires documents with no head/hold, then selects unreferenced eligible assets before applying the asset limit. Restrictive admission FKs are the actual concurrent retirement barrier. Active Course images, old held documents, backup pins and shared refs survive; a pending caller's committed old references remain visible to an independent collector. Certified Retiring state plus deletion receipt survives interruption before/after unlink. Missing already-certified bytes complete idempotently; a directory or symlink target reports failed and remains recoverable. No legacy directory scan grants deletion authority. Existing tests cover genuine orphan deletion, last-owner release, backup/public holds, protected-prefix starvation and invalid-target recovery. Hold-drain throughput is a practical target consideration in section 20.

## 15. Seven-table necessity challenge

| Table | Required invariant and failure if removed | Simpler alternative assessment |
|---|---|---|
| `cms_mutations` | Request identity, exact completed result and committed deletion certificate; without it toggles replay and uncertain commit/deletion cannot be distinguished safely. | Already combines request receipts/cache outbox/certificates; no additional job table needed. |
| `cms_media_assets` | Immutable logical/physical identity, sealing evidence and durable Retiring/Deleted lifecycle. Without it path reuse and interrupted unlink lose authority. | Filesystem existence/hash alone does not establish deletion eligibility or tombstone identity. |
| `cms_asset_admissions` | Removable FK parent whose deletion is blocked by Course heads/document refs while asset tombstones survive. Without equivalent barrier a concurrent ref can enter after a count check. | A carefully constrained composite state FK could encode membership, but changes the state model without reducing the required independent lifetime. No safe removal shown. |
| `cms_content_documents` | Immutable versioned payload and asset manifest tied to owner incarnation/revision. Without it mutable projections/old emitted representations lose a stable reference set. | Mutable Course columns alone cannot retain old held document authority. |
| `cms_document_admissions` | Removable document membership pinned by current heads/holds, independent of permanent document identity. Without an equivalent FK barrier retiring documents can acquire late holds. | Same possible composite-state encoding tradeoff as asset admission; no proven simpler removal. |
| `cms_media_references` | Exact document/asset/slot refs protect shared media; without them heads/holds cannot pin each document's assets. | A JSON manifest does not provide the restrictive relational retirement barrier. |
| `cms_document_holds` | Already emitted public/private representations and permanent nonpublic backup pins outlive owner changes. Without it replacement/delete can invalidate earlier emitted images. | A timestamp on the asset cannot express independently expiring audience/document/backup pins. |

All seven express actual required lifetimes/barriers. Reuse by later CMS slices is plausible but is not the reason for accepting them. No table is accepted solely for theoretical platform extensibility, and no table was proved removable without replacing its invariant.

## 16. Thirteen-class complexity challenge

`NativeMutationBoundary` and `SharedHostingHandleExceptions` separate scalar lifetime state from Laravel's required bootstrap inheritance. `SharedHostingConnectionProfile` owns immutable native admission. `CourseCallerContext` owns the distinct borrowed-root lifecycle; merging it into CourseMutation would combine two different owners. `CourseMutationRejected` carries finite business failure data across the boundary without callbacks. `CourseMutation` owns business SQL; `ManagedCourseMedia` owns preparation/serving/retirement. `CourseCacheInvalidation` must execute hook-bearing cache work outside either root. `ManagedCourseBuilder` and `ManagedCourseQueryBuilder` intercept different installed Laravel inheritance layers; retaining one alone leaves the other layer unguarded. `ManagedCourseRelations` intercepts relation helpers before related-model saves, but is incomplete as reported. The HTTP media controller and Artisan recovery command are separate framework entry adapters. No pair was proved safely removable merely by moving its methods into another class. These are understandable concrete responsibilities, not a generic operation DSL/registry/repository platform. Fewer classes alone would not repair the observed guard defect.

## 17. Outer API coverage

Inspected installed Laravel helper implementations, not just custom method names. Save/OrFail/quiet, update/OrFail/quiet, delete/OrFail/quiet, instance numeric helpers, recursive push, destroy, builder update/delete/upsert/forceDelete, insert families and guarded toBase/query-builder writers have explicit routing/rejection. firstOrCreate/createOrFirst/updateOrCreate avoid the inherited helper savepoint and retain supported seed behavior. Forward FAQ relation helpers reject before related-object/pivot work except admitted complete sync. Reverse links deliberately preserve legacy statements; the reverse FAQ branch bypasses the assignment invariant. A public inherited pivot-model factory also bypasses the guarded Course-side relation, proven by an independent probe; see A-02. Generic arbitrary DB SQL cannot be made safe by an Eloquent subclass; the maintained source inventory must enforce its supported use.

Whole mixed maintenance/baseline command migration is explicitly deferred in the original ordered implementation scope and candidate report, including `course-faq:apply-deployment-data` and baseline publication. Their current ordinary Laravel transaction cannot compose with the new standalone adapters. This limitation is a later command/cutover gate, not a newly invented Slice A defect or a claim that those commands are certified with the Course flag ON. It does not exempt the ordinary reverse FAQ association behavior expressly required by this review.

The owner's continuation explicitly confirms that the inverse association is a supported write-path defect even for active membership: validating the inactive case alone would leave the ownership/receipt bypass. The following is the complete maintained association-source and exposed method-family inventory found in `app` and `database/seeders`, excluding test-only fixtures and historical migrations. “Unguarded” means outside the intended Course membership mutation/receipt path; it does not assert that every listed lower-level variant was separately runtime-probed.

| Entry point / method family | Actual source | Classification and required disposition |
|---|---|---|
| Admin Course create/update forms, `faqs[]`, edit `faqs_present` | `resources/views/admin/courses/create.blade.php:169`; `edit.blade.php:159,171`; `CourseController.php:78,149,305-338`; `CourseRequest.php:102-120` | Intentionally supported and protected when ON: request validation, native save, omitted/empty rules and receipt. Legacy controller blocks at lines 113/179/210 are selected only with Course OFF. |
| Course `faqs()->sync`, `syncOrFail` | `ManagedCourseRelations.php:16-44`; `CourseMutation.php:118,341-367` | Supported complete ID selection routed to native Course save/receipt. Only list arrays with full detachment are admitted; caller roots use explicit context, not this standalone helper. |
| Course-side `attach`, `detach`, `toggle`, `updateExistingPivot`, plus OrFail variants | `ManagedCourseRelations.php:57-125` | Unsupported direct writers; all reject before pivot SQL. Membership addition/removal remains available by admitted complete selection. |
| Either direction `syncWithoutDetaching`, `syncWithPivotValues`, and OrFail variants | `ManagedCourseRelations.php:67-84` | Unsupported variants reject before SQL. No maintained caller was found needing custom pivot attributes. |
| FAQ `courses()->sync`, `syncOrFail` | `FAQ.php:18-26`; `ManagedCourseRelations.php:18-19,42-44` | Currently unguarded: ordinary Laravel diff/detach/attach SQL, no Course claim/native plan. Supported inverse complete selection must be preserved through the qualified boundary. Runtime inverse sync and actual FAQ form confirm this. |
| FAQ-side `attach`, `detach`, `updateExistingPivot` | `ManagedCourseRelations.php:87-119` | Currently unguarded: explicit non-Course-parent delegation to ordinary SQL. No current direct callsite beyond inverse sync's internal attach/detach was found; unsupported direct variants must reject, or an explicitly supported finite variant must use the same qualified path. |
| FAQ-side `attachOrFail`, `detachOrFail`, `updateExistingPivotOrFail`, `toggle`, `toggleOrFail` | `ManagedCourseRelations.php:57-64,97-125` | Already unsupported/rejected before SQL. The asymmetry with the corresponding non-OrFail inverse methods is real. |
| Relationship `save`, `saveQuietly`, `saveMany`, `saveManyQuietly`, `create`, `createQuietly`, `createMany`, `createManyQuietly`, `firstOrCreate`, `createOrFirst`, `updateOrCreate` in either direction | `ManagedCourseRelations.php:128-180` | Already unsupported/rejected before related-model save or pivot SQL. Standalone Course seed helpers are a different protected API, not these relation helpers. |
| Relationship read/new-unsaved helpers (`get`, eager load, count, exists, pluck, find/first, firstOrNew/findOrNew) | `Course.php:313-321`; `FAQ.php:18-26`; installed `BelongsToMany.php:664-690` | Read-only membership access or unsaved model preparation. Keep functional; a later explicit save still follows its model's own write path and does not itself attach a pivot. |
| Direct `newPivot`, `newExistingPivot`; a loaded related model's `pivot`; subsequent Pivot save/update/delete/quiet/OrFail/query methods | Installed `InteractsWithPivotTable.php:619-640`; `Model.php:2017`; `Relations/Concerns/AsPivot.php:131`; no custom restricted CourseFAQ pivot model exists | Exposed and currently unguarded writable Pivot objects in both directions. The Course-side newPivot/save insertion is runtime-proven. Existing-pivot updates/deletes follow ordinary inherited Pivot source. Preserve read hydration while rejecting unsupported writes before SQL or routing explicitly supported ones through a finite plan. |
| Forward `newPivotStatement`, `newPivotQuery`, `newPivotStatementForId` | `ManagedCourseRelations.php:47-55`; installed `InteractsWithPivotTable.php:648-689` | Readable guarded base builder; Course-parent pivot insert/update/delete/truncate/upsert families reject through `ManagedCourseQueryBuilder`. |
| Inverse `newPivotStatement`, `newPivotQuery`, `newPivotStatementForId` | `ManagedCourseRelations.php:50-51`; same installed trait methods | Currently unguarded ordinary Query Builder against course_faq; this is the raw primitive used by inverse sync/attach/detach. |
| Related query builders | `Course.php:85-88,140-148`; `ManagedCourseBuilder.php`; `ManagedCourseQueryBuilder.php`; FAQ has no custom builder | FAQ-to-Course related Course writes retain Course model/builder guards. Course-to-FAQ related-field writes are FAQ content, not membership. Rebinding its ordinary FAQ lower builder to course_faq would be an unsupported unguarded raw capability; no maintained source callsite does so. |
| Normal Admin FAQ create/edit forms and store/update actions | `resources/views/admin/faq/create.blade.php:31-33,57`; `edit.blade.php:40-53`; `FAQController.php:49-63,90-104`; `FAQRequest.php:35-52`; routes `web.php:114` | Intentionally supported, currently unguarded association owner. Parent FAQ creation/update and inverse sync share an ordinary Laravel root today, bypassing native Course ownership/receipt. Preserve parent-plus-membership atomicity when correcting this path; do not remove the form or legitimate reverse selection. |
| Admin FAQ delete | `FAQController.php:110-116`; `routes/web.php:140`; `2026_08_06_230629_rebuild_course_faq_table.php:101-104` | Supported FAQ deletion with implicit course_faq FK cascade; no Course native receipt currently. Include the association lifecycle effect in the correction admission/inventory; do not strand or silently remove legitimate FAQ deletion. |
| Admin FAQ status toggle | `FAQController.php:30-39`; `routes/web.php:115` | Supported FAQ-field write, no pivot SQL. Existing membership may remain when FAQ becomes inactive, consistent with retained-inactive semantics. Do not confuse this with the rejected relation `toggle` method. Full direct FAQ content migration remains separately deferred. |
| Course delete | `CourseController.php:286-300,346-368`; `CourseMutation.php:280-286`; existing pivot FKs | Supported and protected Course owner/history delete plus atomic FK pivot cleanup, with receipt and deferred media retention. |
| `CourseFaqSeeder` | `database/seeders/CourseFaqSeeder.php:19-49` | Maintained per-Course complete selections use the protected forward sync when ON. No enclosing Laravel root is introduced by this seeder. Existing production-baseline guard remains. |
| FAQ/Course/Teacher seed data helpers | `FAQSeeder.php:16-55`; `CourseSeeder.php:266`; `TeacherSeeder.php:87-103` | FAQSeeder changes FAQ records, not course_faq. Course/Teacher seeders use standalone Course model helpers, not raw pivot writes. No separate association importer beyond the named seeder/deployment command was found. |
| `course-faq:apply-deployment-data --apply` | `ApplyApprovedCourseFaqDeploymentData.php:62,536-588` | Explicitly deferred whole command: ordinary Laravel root plus forward sync rejects while opted in; not certified as a migrated caller composition. Preview/schema/protected-state/post-audit queries at lines 255-287,391-406,523,653-693 are read-only raw pivot queries. |
| Maintenance/baseline publication and copy normalization | `PublishGoldenEyeContentBaseline.php:77,144,238,416`; `NormalizeBrandCopy.php:244-299` | Explicitly deferred mixed command families. They affect FAQ/Course content through models; no additional maintained course_faq raw writer was found. Do not certify the whole command from standalone helper tests. |
| Public Course detail/preview, Admin edit/list and readiness/audit/validation SQL | `CoursesController.php:170-175`; `CourseController.php:136-145`; `FAQController.php:17,80-87`; `AuditCourseFaqReadiness.php:53`; `ProductionReadiness.php:142`; request exists subqueries | Read-only association consumers. Keep query/eager-load/pivot hydration usable. Raw course_faq queries found in these maintained paths are SELECT/count/schema inspection, not write escape callsites. |
| Private fixed course_faq SQL | `CourseMutation.php:345-365` | Intended admitted membership writer: select/validate/delete/insert within the same claim/owner/document transaction. |

Historical migrations rebuild/backfill course_faq with raw SQL during schema transitions; they are preserved migration code, not live request writers and are not retroactively rewritten in Slice A. Arbitrary facade/connection raw SQL is an unsupported capability that a model subclass cannot globally intercept. The finite maintained source inventory and behavioral guard tests must prevent its admission through supported helpers. No maintained `DB::table('course_faq')->insert/update/delete` call outside the private native plan was found; the live bypass is the inherited/delegated relationship/Pivot machinery described above.

## 18. Fatal and GC boundary

Bootstrap binds SharedHostingHandleExceptions after Application creation and before kernel bootstrap registers the stock handler. Active shutdown releases reserved memory and returns without container/report/render entry; inactive delegates to stock behavior. Scalar leases cover owner intervals, observer and disposal, and caller enrollment through root disposition including child intervals. Enter rejects reentry, GC-running and Fiber origins, disables automatic cyclic collection and warning callbacks/mask, then restores exact prior state after native resources are disposed. There is no destructor-based release. Real child-process compile/OOM controls exercise protected/inactive/terminal paths. Existing source inventory rejects new application finalizers/global handlers. Worker execution uses these same intervals and explicit caller protocol; no new queue platform was added. Accepted S2 is preserved; S1 arbitrary-PHP isolation is not reopened.

## 19. Migrations

First migration creates the seven InnoDB tables in FK dependency order; second checks existing participating engines only when the Laravel driver name is `mysql`, then adds nullable legacy-compatible authority columns and restrictive FKs. The supported `mariadb` driver skips this check: A-04 proves nontransactional history is admitted and survives a failed mutation. Existing legacy Courses need no eager data rewrite. LongText result/payload accommodates actual long Course content. Composite/explicit index names fit MariaDB limits. Down drops referencing structures first; second migration removes Course constraints before columns. Tests exercise actual rollback/reapply on isolated qualified schemas. These changes introduce neither dependency updates nor unrelated migrations. Later target qualification must assess existing data, pending historical migrations, privilege/engine compatibility and ALTER TABLE lock time/backup/cutover; no production migration ran here.

## 20. Performance and practicality

Each owner operation opens one native connection plus a receipt observer only after commit error. There is no retry amplification. A save adds receipt/document/admission/reference/head work; this is bounded per Course operation. Serving has a native held lookup and local lock/open. Public presentation does open a fresh transaction and inserts a 24-hour hold per rendered managed Course, even when it has no managed image. Default recovery removes at most 25 expired holds per minute; sustained card-render volume above that rate can accumulate a backlog. This is a concrete operational cost to measure/size on the later shared-host target, not an invented benchmark or proven current latency defect. A future bounded drain/capacity adjustment can preserve the same barriers without redesigning the schema. No demonstrated need for VPS/PFS/Redis/daemon was found.

## 21. Source/static enforcement

The contract test forbids meaningful dangerous tokens in the five native graph files, freezes public surfaces/types and token-inventories destructors/shutdown/GC/Fiber additions across application source. Fatal tests also pin the installed framework shutdown source. These are useful review tripwires, not semantic proofs. They do not inventory all raw Course/course_faq writes across adapters and do not detect the existing inverse FAQ bypass or inherited pivot-model escape. Private helper internals and syntactically different framework/callback invocation also cannot be proved safe by substring matching. Add behavioral coverage for each found escape and an explicit maintained raw-write inventory; do not interpret the green source contract as complete enforcement of all section 19 obligations.

## 22. Fresh targeted reruns

Fresh Windows PHP 8.4.20 portable run: 76 passed, 709 assertions, zero skips, exit 0, 130.42 seconds. Exact command and output: `storage/app/ge-phase-iv-reverify-20261016/portable-tests.log`. It includes NativeMutationBoundary, SharedHostingConnectionProfile, SharedHostingSourceContract, ManagedCourseMedia and SharedHosting feature files except the native-fault fixture. Tests use isolated file SQLite and actual fatal child processes. Independent counterexample first run: `storage/app/ge-phase-iv-independent-review-20261016/review-probe-first.log`, 1 passed / 7 assertions. Expanded run: `review-probes-expanded.log` / `review-probes-junit.xml`, 3 passed / 18 assertions, zero skips, proving reverse sync, actual inactive FAQ store HTTP, and Course-side pivot factory bypasses. These green reproducers establish bugs, not acceptance. The first probe output remains retained. No original candidate tests were modified.

Exact portable invocation:

```text
php artisan test --compact tests/Unit/NativeMutationBoundaryTest.php tests/Unit/SharedHostingConnectionProfileTest.php tests/Unit/SharedHostingSourceContractTest.php tests/Feature/ManagedCourseMediaTest.php tests/Feature/SharedHostingCourseAdaptersTest.php tests/Feature/SharedHostingCourseHistoricalOutcomesTest.php tests/Feature/SharedHostingCourseHttpTest.php tests/Feature/SharedHostingCourseMutationTest.php tests/Feature/SharedHostingFatalBootstrapTest.php tests/Feature/SharedHostingFatalProcessTest.php tests/Feature/SharedHostingMediaSchemaTest.php
```

Exact expanded association probe invocation:

```text
php artisan test --compact --log-junit storage/app/ge-phase-iv-independent-review-20261016/review-probes-junit.xml storage/app/ge-phase-iv-independent-review-20261016/PhaseIvIndependentReviewProbeTest.php
```

## 23. Fresh native qualification

Fresh native fault run: 16 passed / 634 assertions, zero skips, exit 0 on PHP 8.4.26 / mysqlnd 8.4.26 / MariaDB 11.8.9. The account's actual PFS reads are denied while server instrumentation is enabled. Raw output: `storage/app/ge-phase-iv-independent-review-20261016/fault-1792102233581118613.log`, with `fault-result.json` and `fault-junit.xml` retaining the exact command. This includes native begin/SQL/rollback/commit/observer faults, exact primary object identity, delayed commit after initial absent receipt, finalizer controls and independent peer cleanup.

Fresh native Course adapter/HTTP/mutation/source-contract run: 29 passed / 462 assertions, zero skips, exit 0, 385.49 seconds. Raw output: `course-1792102633022567492.log`; exact Docker/PHP command array and timing: `course-result.json`; individual cases: `course-junit.xml`, under the same evidence directory. The PHP invocation is:

```text
php -d zend.exception_ignore_args=1 -d memory_limit=512M vendor/bin/phpunit -c phpunit.independent-native.xml --log-junit /review/storage/app/independent-review-course.xml tests/Feature/SharedHostingCourseAdaptersTest.php tests/Feature/SharedHostingCourseHttpTest.php tests/Feature/SharedHostingCourseMutationTest.php tests/Unit/SharedHostingSourceContractTest.php
```

The fault run uses the same PHP switches/configuration with `--log-junit /review/storage/app/independent-review-fault.xml tests/Feature/SharedHostingNativeFaultTest.php`; its exact network-isolated container/proxy environment is retained in `fault-result.json`.

Fresh native historical Course outcomes: 16 passed / 210 assertions, zero skips, exit 0, 322.44 seconds. Raw output: `historical-1792102982636408898.log`; actual case counts/errors/failures/skips: `historical-junit.xml`; exact isolated container/PHP command: `historical-result.json`. The PHP invocation uses the same switches/configuration above with `--log-junit /review/storage/app/independent-review-historical.xml tests/Feature/SharedHostingCourseHistoricalOutcomesTest.php`. This is a separate fresh run of all eight ownership/failure shapes with caller commit/rollback choices.

First additional native probe run: 5 attempted, 3 passed with 24 assertions, 2 setup errors, zero skips, exit 2, 41.67 seconds. `native-probes-first-1792103354188883308.log`, `native-probes-junit.xml` and `native-probes-result.json` preserve the entire first result and exact command. The three completed cases independently establish owned UTF8 roundtrip (6 assertions), wrong-charset caller admission/data divergence (9), and rejection of an actual second MySQL database while preserving the original root (9). The additional schema is task-owned and grants the application SELECT only.

The two engine cases did not reach their assertions: creating the intended MyISAM fixture failed at `ALTER TABLE slug_redirects ENGINE=MyISAM`, MariaDB error 1071, because that legacy table's full utf8mb4 composite index exceeds MyISAM's 1,000-byte key limit. This is a reviewer fixture-construction error, not a candidate product failure or evidence that engine enforcement passed. The first red is retained. Existing test source is unchanged under the owner's latest no-test-edits instruction.

One fixture-only continuation runs the same unmodified two engine tests with per-command `DB_CHARSET=latin1` and `DB_COLLATION=latin1_swedish_ci`, allowing the ordinary legacy MyISAM index to exist. It completes 2 passed / 30 assertions, zero skips/errors/failures, exit 0, 21.70 seconds: `engine-probes-legacy-charset-1792103436612895859.log`, `engine-probes-junit.xml`, `engine-probes-result.json`. The MySQL negative control rejects the nontransactional table (11 assertions); the actual MariaDbConnection control reproduces skipped enforcement and persistent failed-save history (19). This green reproducer confirms a defect, not acceptance. No source/test edit, invalid-input workaround or repeated candidate-test retry was used.

The exact extra probe commands are retained in the two result JSON files. Both use the same task-owned native container and `php -d zend.exception_ignore_args=1 -d memory_limit=512M vendor/bin/phpunit -c phpunit.independent-native.xml`; the first supplies both `storage/app/PhaseIvNativeSessionReviewProbeTest.php` and `storage/app/PhaseIvMariaDbEngineReviewProbeTest.php`, the engine continuation supplies only the latter plus the two explicit fixture environment overrides. All requested Course/native/fault/historical/full/migration/frontend/preservation/audit/diff/complexity/API review evidence is now complete at this local scope. Hostinger target gates and deferred command families remain deliberately outside this certificate.

## 24. Fresh full-suite rerun

Fresh first full-suite run exits 0: 2,302 cases, 2,189 passed, 22,848 assertions, zero failures/errors, 113 skipped, 1,100.67 seconds wall time (PHPUnit reports 18:18.825). Runtime is Linux PHP 8.4.26, default SQLite with the existing per-test native/SQLite fixture conventions, in the separate task-owned full-suite container. Exact command/environment: `storage/app/ge-phase-iv-independent-review-20261016/full-result.json`; raw output: `full-1792103167831505499.log`; parsed individual outcomes: `full-junit.xml`.

```text
GOLDENEYE_RELEASE_CONTAINMENT=false php -d memory_limit=512M vendor/bin/phpunit --log-junit /review/storage/app/independent-review-full.xml
```

The containment override applies only to the disposable full-suite container so historical default tests run in their original mode; it is not a global/production setting change. No first full-suite failure exists to discard or rerun. Printed rollback/logger diagnostic strings come from deliberate fault cases and are retained in the raw output, not concealed.

The 113 skips were independently counted from JUnit classes and checked against source gates:

| Gate | Skips | Meaning |
|---|---:|---|
| Original GE0G native MySQL families | 55 | Explicit GE0G/native MySQL lane requirements, including one independent savepoint test. |
| CourseSelectiveContainment / database-engine / Hostinger native controls | 11 | Four + four + three cases explicitly require their isolated native qualification lanes. |
| Queue qualification families | 31 | Explicit `QUEUE_QUALIFICATION_DATABASE` requirement. |
| New SharedHostingNativeFault | 16 | Requires the private MariaDB transport-fault fixture; independently rerun here with all 16 passing and zero skips. |

These skips match explicit source requirements; none is reported as a passed case. The new Slice A native coverage is supplied separately in section 23. This review does not claim a fresh rerun of every historical PFS/queue native qualification lane merely from the full SQLite exit code.

## 25. Historical outcome mapping

Read preserved engineering-history context, G03/G07 reports, actual G03 and MySQL application regression source, and accepted own/ref/isolation design contracts. G03's durable reference/exact-byte outcome maps to native commit-ack/delayed-commit/observer-failure tests and immutable no-compensation staging. RV29's later/shared reference veto maps to restrictive admission/reference/hold barriers and independent pending-peer cleanup; no callback-batch implementation is required inside the finite native graph. RV30's owner/history/pivot atomicity and foreign-root preservation map to the freshly passing 16-case Course historical-outcome matrix (eight success/failure/ownership shapes times caller commit/rollback), plus continued child/caller sentinel controls. RV17's exact physical commit/error/disposal outcome maps to native fault transport, exact primary-object capture, finalizer traps with positive controls and fatal/GC tests. The 16-case matrix alone does not prove all those distinct outcomes: its aliases deliberately replace old generation internals, and the fault/media/adapter tests supply the remaining evidence. Historical tests/probes remain unchanged; the original G03/FS01 failures are not relabeled green or erased. The new fault/Course/historical native results pass at their qualified profile; the independently confirmed profile/guard defects remain separate acceptance failures.

## 26. Composer advisories

Fresh `composer audit --locked --format=json` exits 1 with two advisories: symfony/http-foundation v8.0.13, CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4 (HeaderUtils Cache-Control ReDoS), and symfony/yaml v8.0.12 (packages-dev), CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z (unbounded inline lexer recursion). Raw JSON is retained at `storage/app/ge-phase-iv-independent-review-20261016/composer-audit.json`. The parent and candidate share the exact Composer lock blob `103967ffdad35a77a8d7922cb901a4695649dbc0`; therefore locked affected versions and exposure predate Slice A. Classification: **PRE-PRODUCTION SECURITY GATE**. Security is not clean; no dependency update is authorized or performed. No evidence currently shows these advisories caused the Slice A counterexample.

## 27. Preservation

Actual candidate/parent and unchanged lock blob were checked. A fresh independently generated Git-tree inventory verifies 487/487 candidate files against the isolated fixture, including bootstrap/cache/.gitignore (`independent-source-parity.json`). An initial inventory parser attempt mishandled Git-quoted Unicode filenames; its correction uses `-c core.quotePath=false`, not a source change or application-test rerun. Retained preservation JSON verifies all 25 protected assets and 18 original probes. Syntax checks pass for all 54 changed PHP/Blade files, and dirty Pint agent formatting passes without candidate source changes. Existing historical tests/reports were not edited; tracked source remains exact candidate. New review evidence resides under ignored storage and the requested review document is the sole new review report. No push, merge, deployment, production migration, target cutover, Slice B work or production configuration access/change was performed. No global flag activation/containment disabling occurred.

Final checks in `storage/app/ge-phase-iv-independent-review-20261016/final-state.json` confirm the exact HEAD/parent, empty tracked implementation/test/manifest diff, all 43 protected asset/probe hashes still matching and actual CLI flags Course=false / containment=true. `final-evidence-manifest.json` hashes all three already-authored unchanged review probe PHP files and eight JUnit artifacts; `junit-ledger.json` records exact totals and every skip class. All review probe files were authored before the owner's continuation prohibited further test changes; only this requested report changed afterward. `final-runtime-cleanup.json` records all five task-owned containers stopped, proxy and private daemon stopped, logs/data retained and no unrelated runtime touched. The hidden task-owned keeper was also stopped. Cleanup did not erase historical or first-failure evidence. There is no review commit.

## 28. P0/P1/P2 findings

### A-01 — P2: inverse FAQ writes bypass the new-inactive-assignment guard

Source: `app/Support/ManagedCourseRelations.php:18-19`, `:47-51`, `:89-90`; actual caller `app/Http/Controllers/Admin/FAQController.php:49-63` and `:90-105`, with `FAQRequest.php:35` accepting inactive status. `FAQ::courses()` selects this relation while opted in. Reproducer: create a Course and an unassigned inactive FAQ in the isolated fixture, enable the Course flag inside that test, call `$course->faqs()->sync([$faq->id])` and observe CourseMutationRejected(faqs), zero pivot rows and zero committed receipts; call `$faq->courses()->sync([$course->id])` and observe one pivot inserted through Laravel with zero receipts. A second fresh probe sends actual `admin.faq.store` HTTP as Admin with inactive FAQ plus an active selected Course while global containment is ON: successful redirect and new inactive membership, zero native receipts. Ordinary FAQ update uses the same reverse branch; active inverse maintenance coverage does not challenge inactive assignment.

Root cause proven: the parent-type delegation unconditionally bypasses the Course membership ownership/receipt boundary and its assignment invariant. This affects active membership as well as the reproduced inactive validation failure. Smallest correction boundary: route supported Course↔FAQ membership changes, including the normal Admin FAQ parent-plus-membership operation, through a finite qualified native/caller protocol with atomic parent/association behavior and the intended receipt semantics. Preserve already assigned inactive memberships and normal active inverse FAQ management. Validate-before-raw-SQL alone is insufficient because it leaves the confirmed ownership bypass. Unsupported reverse/Pivot variants must reject before partial SQL; do not blanket-disable Blog inverse links or legitimate FAQ forms. The section 17 inventory defines the required narrow association scope, including deletion's cascade effect; it does not authorize a generic framework or full later FAQ content migration. Add appropriate supported reverse/unsupported lower-writer and rollback/continuation regression coverage during the separate correction pass. No new table or whole architecture is justified by this finding.

### A-02 — P2: inherited pivot-model factories escape the Course-side write guard

Source: `app/Support/ManagedCourseRelations.php:47-55` guards `newPivotStatement` and the class guards writer helpers but inherits public `newPivot`/`newExistingPivot` from `vendor/laravel/framework/src/Illuminate/Database/Eloquent/Relations/Concerns/InteractsWithPivotTable.php:619` and `:638`, delegating to `Model.php:2017`. The inherited factory returns an ordinary writable Pivot rather than the guarded query builder. Reproducer with flag ON: `$course->faqs()->newPivot(['course_id' => $course->id, 'faq_id' => $inactive->id], false)->save()` returns true, inserts the previously unassigned inactive pivot through Laravel and completes no native receipt. The expanded fresh probe proves this with real SQL. This is a raw mutation escape through the guarded forward relation itself, independently of the intended reverse FAQ management branch.

Root cause proven: helper overrides do not cover the inherited pivot-model write surface. Smallest correction: reject unsupported public writable pivot factories or return a read-only/explicitly admitted pivot whose save/delete operations cannot issue ordinary writes. Preserve normal relationship hydration and test factory insert/update/delete attempts before any SQL. No schema/architecture expansion is required. Both A-01 and A-02 are covered by `PhaseIvIndependentReviewProbeTest.php`, 3/18 expanded assertions. The source contract remains green despite these concrete escapes.

### A-03 — P1: borrowed caller qualification admits a wrong charset and silently commits divergent content

Source: `app/Support/SharedHostingConnectionProfile.php:103-107` fixes owned charset/collation, SQL mode, isolation and UTC, but `qualifyCaller` at `:134-181` checks only native class/attributes/client/database/FK state. Its MySQL identity query at `:175` never checks actual charset/collation/session semantics. `CourseCallerContext.php:25-43` accepts that qualification before begin and `CourseMutation.php:199` borrows the admitted PDO.

Exact native reproducer: construct the declared utf8mb4 profile from the isolated writer config; obtain its exact nonpersistent PDO with profile->open(); execute `SET NAMES latin1` before enrollment; enroll with the unchanged utf8mb4 profile; begin; context->save a valid Unicode name `नेपाली Course`; commit/release. Enrollment and save succeed. A fresh normal utf8mb4 reader observes courses.name different from the requested Unicode name, while cms_content_documents.payload and the completed receipt result retain the correct requested name. The separate owned-profile control persists the same valid input identically in Course and document. This is confirmed by the first additional native run, not inferred from charset theory.

Root cause proven: the qualified finite plan assumes profile encoding, but borrowed admission does not verify the server session's actual character-set semantics; bound PHP UTF8 bytes are interpreted as Latin1 for the Course projection while JSON's ASCII escaping preserves the immutable result. The mismatch affects DB/search/derived projections versus authoritative public/CMS payload and constitutes silent data corruption on supported caller composition.

Smallest correction boundary: verify the material actual caller session profile against the immutable declared profile before B begins and reject mismatch before child SQL, without silently changing borrowed attributes/session state. Include charset/collation and review the other fixed SQL-mode/isolation/timezone assumptions at the same admission boundary. Only charset divergence is runtime-proven here; no speculative additional session-corruption outcome is claimed. Add matching-profile success and wrong-profile rejection coverage in the separate correction pass. No new architecture or caller lifecycle rewrite is required.

### A-04 — P1: the MariaDB driver skips participating-table engine enforcement and permits partial rollback

Source: `database/migrations/2026_10_15_010731_add_managed_document_authority_to_courses.php:15-22` performs its entire participating-table engine check only for `getDriverName() === 'mysql'`. The installed Laravel `Connection::getDriverName` returns the configured driver; a real MariaDbConnection returns `mariadb`, not `mysql`. The application exposes a native mariadb configuration and `SharedHostingConnectionProfile.php:56` expressly accepts it. This is a supported configuration path, not an invented driver alias.

Exact qualified reproducer: in the guarded task-owned MariaDB schema, apply baseline migrations, roll back only the new two migrations, and make the existing slug_redirects table MyISAM. A legacy Latin1 schema is used solely to fit its existing full composite index within MyISAM's key width; first utf8mb4 fixture setup errors are separately retained. With the actual mysql driver, direct migration preflight rejects `Course native ownership requires InnoDB for slug_redirects.` before authority columns. With actual Laravel driver `mariadb`, reapplying the two migrations succeeds and adds authority columns without rejecting MyISAM. Create a valid Course and install a local test trigger refusing cms_content_documents INSERT; execute native save changing only its valid slug. The native failure leaves Course at its original slug and rolls back receipt/document, reports RolledBack, but the newly inserted old-slug history row survives durably in MyISAM.

Root cause proven: the MariaDB driver-name branch skips the mandatory engine barrier; native rollback cannot undo the nontransactional participant's write. The first migration's new InnoDB tables do not protect existing non-FK history storage. This directly violates failed-mutation atomicity and affects Course/history integrity for admitted nontransactional participants.

Smallest correction boundary: run the same positive participating-table InnoDB validation for both actual MySQL and MariaDB connection drivers before authority schema admission; reject unsupported engines without silently converting production tables. Add mysql/mariadb rejection and qualified rollback controls in the correction pass. No new schema/table/architecture is needed. Existing all-InnoDB rollback/reapply passes remain valid at their tested configuration, but do not prove the missing branch safe.

Finding register: A-01 P2 supported inverse association boundary; A-02 P2 writable Pivot escape; A-03 P1 caller session data divergence; A-04 P1 MariaDB engine/rollback gap. No P0 finding was established. Every asserted mechanism above is source- and runtime-proven; no unsupported hypothesis is promoted to a finding.

## 29. Exact next action

Proceed only to a separately authorized narrow correction cycle, then request a fresh exact-commit review:

1. Close supported Course↔FAQ association ownership/receipt paths identified in section 17, including normal inverse Admin parent/membership atomicity and deletion's membership effect; preserve active reverse management, retained inactive associations and read-only hydration.
2. Reject unsupported writable Pivot/raw relation variants before partial SQL or route specifically admitted variants through that same finite boundary. Strengthen behavioral/static coverage for the complete inventory.
3. Qualify the actual borrowed session semantics before root begin; reject a charset/collation/profile mismatch without mutating the borrowed session.
4. Apply participating-table InnoDB enforcement to actual `mariadb` and `mysql` drivers, retaining controlled rejection for incompatible legacy engines.

No additional tables/classes/dependencies or whole architecture redesign are justified by these four defects. Whole later FAQ content, maintenance/baseline commands and Slice B remain deferred. Keep Course OFF, containment ON, all historical evidence and first fixture failures intact, and dependencies unchanged. Resolve Composer security advisories in their separate pre-production gate. Do not push, merge, deploy or begin target cutover from this review.

## 30. Final verdict

**PHASE IV SHARED-HOSTING IMPLEMENTATION SLICE A INDEPENDENT REVIEW FAILED — CORRECTION REQUIRED BEFORE SLICE B**

The confirmed supported FAQ ownership bypass alone prevents acceptance despite passing candidate suites. The completed review additionally proves a writable Pivot escape, borrowed-session data divergence and a MariaDB engine/partial-rollback gap. Passing local native/media/historical/full evidence remains valid within its qualified profiles; it does not cover these counterexamples. The verdict follows reproduced implementation defects, not missing Hostinger qualification or an objection to the accepted S2 architecture.
