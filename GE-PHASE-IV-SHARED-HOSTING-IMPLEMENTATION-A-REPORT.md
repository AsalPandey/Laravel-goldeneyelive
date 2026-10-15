# Phase IV shared-hosting implementation — Slice A / Course and FAQ

Starting HEAD: `25de7cccafc977cc021e1f780c50ec3d0928d2a3`.

Implementation and local verification: 15–16 October 2026. This report covers the minimal ownership/reference foundation and Course/FAQ migration authorized in §27. It does not certify the remaining CMS or Hostinger production.

## Result

PHASE IV SHARED-HOSTING IMPLEMENTATION SLICE A COMPLETE — COURSE/FAQ READY FOR FRESH INDEPENDENT IMPLEMENTATION REVIEW

The new Course implementation is opt-in through `GOLDENEYE_PHASE_IV_COURSES`, default **false**. `GOLDENEYE_RELEASE_CONTAINMENT` remains default **true**. No project/production environment file, production database, production containment setting, dependency or lockfile was changed. No push, merge, deployment or GE-0V was performed.

## Implemented behavior

Course create, edit, delete, text/content and existing metadata fields use one finite native SQL plan. Category/instructor labels, enquiry/testimonial labels, slug history, FAQ pivots, immutable document/reference publication, receipt completion and pending cache work share that SQL root. Status and featured toggles compute their new value under the same row lock; a repeated form identity does not toggle twice. Display order and existing staff restrictions remain effective.

FAQ omission preserves associations; explicit empty selection clears them. An already assigned inactive FAQ can remain, while a new inactive assignment rejects normally. Reverse FAQ associations and existing Blog-to-Course links keep working. Standalone model save/update/delete, OrFail/quiet variants and the seed helpers `firstOrCreate`, `createOrFirst`, `updateOrCreate` use the native adapter. Unsupported outer graph/bulk writers reject before partial target/pivot work; they are not implicitly executed through Laravel helper transactions.

The normal HTML forms carry a stable UUID and `course/v1` scope. Structural validation remains Laravel Form Request validation. A matching completed receipt bypasses obsolete database-dependent validation on retry, but the serialized claim still checks actor, action and the entire canonical command digest. Conflicting reuse is a validation error. A replay after owner deletion and physical image cleanup cannot recreate either the owner or filename. Native infrastructure errors propagate; they are not converted to success or automatically retried.

Large Course content is supported by `LONGTEXT` receipt results, matching the existing long content fields. The native input guard shares the renderer's reserved namespace classification; legitimate external URLs such as `/managed-media/` on another site remain ordinary content.

Homepage, catalogue, course lists/detail, related Blog cards, existing metadata and structured Course image output use the same current authoritative Course snapshot. Homepage cache arrays are not treated as Eloquent instances. If publication changes between the initial public query and snapshot acquisition, the stale result is omitted or returns 404, rather than rendering a broken link. No layout, utility classes, navigation, typography, campaign copy or visual redesign was introduced.

## Ownership, exceptions and caller composition

`CourseMutation` owns an exact built-in, nonpersistent PDO for a standalone operation. It never uses a Laravel mutation connection, query/transaction/model dispatcher, logger, container callback, arbitrary callable/SQL plan, reconnect or PFS witness inside its protected interval. Statements and owner/observer PDOs are disposed before restoring the warning handler, reporting mask and prior GC flag. The constructor preloads the small application classes used by finite preflight.

The first business write claims `(scope, UUID)`. A failed commit does not trigger rollback or replay. A fresh native observer performs only a receipt read. A complete matching receipt proves commitment; an absent/unavailable read remains `Attention`. Cleanup/observer failures are secondary scalar diagnostics and do not replace the original native exception object. Model adapters require a successful receipt reconciliation/refresh after an uncertain result; they do not claim rollback or hydrate from an unrelated default writer.

Trusted callers prepare primitive command IDs/UUIDs/attributes before B begins, construct and qualify B, enroll **before** begin, retain B strongly, and use `CourseCallerContext::begin/save/delete/commit/rollBack/releaseAfterDisposition`. The caller owns its child savepoint and whole root; the child never begins, commits, rolls back or replaces B. A private random enrollment nonce prevents the operation savepoint from replacing a caller's `ge_course_1` savepoint. Failure restores only the operation scope. Parent/sibling work and caller commit/rollback choice survive. A retired context cannot authorize a new native root on the same PDO. A wrong declared database/profile rejects before child SQL. Named model/relation adapters cannot silently write the ambient default database. Framework model/config/cache callbacks are outside the supported caller protocol while B is live.

Profile admission also rejects a nonempty table prefix before opening a native connection: the reviewed finite SQL schema is unprefixed. Passwords and usernames are separate native arguments, so legitimate credential punctuation is not confused with DSN syntax. Effective exception-argument suppression is checked before opening or enrolling a native handle.

If whole-root disposition is uncertain, the trusted caller drops all statements and extra aliases, then calls `disposeConnection` with its final reference. A remaining PDO alias prevents terminal release; the fatal lease stays active. Disposal is not a claim that an uncertain commit rolled back. Native and framework transaction bookkeeping must not be mixed on an enrolled B; parent continuation uses the reviewed native caller protocol.

The scalar lease exists before allocation-sensitive begin work and remains until whole-root terminal disposition. `SharedHostingHandleExceptions` is bound directly on the created Application before HTTP/console kernel bootstrap. During a sensitive interval/root its shutdown path does not resolve, report or render through Laravel. Inactive fatal reporting remains functional. This is the accepted exceptional fatal-diagnostic tradeoff, not global reporting suppression.

Automatic cyclic GC is disabled during the interval and restored exactly afterward without explicit collection. Collector/Fiber origins and reentry reject without clearing another live interval/root. This implements the accepted bounded **S2** contract; it does not advertise an arbitrary-PHP same-process S1 sandbox.

## Media, references and eventual cleanup

New images are private, immutable JPEG/PNG/GIF objects. Logical upload identity is bound to actor/form UUID; physical keys are separately random. Preparation reserves metadata durably, writes exclusively, flushes/fsyncs and checks exact size/hash, then seals and admits the object. A conflicting identity never overwrites bytes. File errors and failed business SQL leave conservative prepared orphans; they never synchronously delete a previous or possibly referenced image.

Replacement publishes B and its document/reference/head atomically. A remains until no current head, admitted reference or document hold protects it. Public output acquires a committed public hold before emitting a URL. Draft preview holds are audience-bound and cannot grant public serving. The serving route opens a checked file descriptor while holding the same asset lock used by cleanup; the descriptor remains usable across subsequent unlink. Generic raw-path/HTML renderers deny the reserved private/held namespaces.

Cleanup is bounded, excludes referenced candidates before its limit so protected prefixes cannot starve orphans, and uses restrictive foreign keys as the actual retirement barrier. It closes admission and commits a matching deletion certificate before physical unlink. `Retiring` is the durable cleanup outbox; interruption before/after unlink is recoverable. Identity/tombstone rows remain permanent. An invalid filesystem target is reported failed and stays recoverable; an absent already-certified file can complete idempotently.

Legacy/unclassified public files are not scanned into destructive eligibility and remain conservatively retained. Existing legacy selection remains supported. Selecting an existing legacy/default image clears the managed primary where the existing UI supports that operation; a blank edit path preserves the current image.

The schema supports permanent non-public backup holds, and a regression proves they pin bytes without public serving authority. Actual production backup creation, matched restore, old-worker retirement and filesystem/cutover qualification are later operational gates. No production backup/restore or legacy import was attempted. A media rollback failure is recorded separately as `lastSecondaryFailure`; the exact first native exception is still rethrown.

`courses:recover --limit=25` drains committed cache work and bounded deletion work. The existing Laravel scheduler invokes it once per minute only when the Course flag is enabled. It needs ordinary cron/filesystem/database access; there is no new daemon, Redis, queue service, root or PFS requirement in the application.

## Why the new classes exist

| Class / file | Required responsibility |
|---|---|
| `app/Support/NativeMutationBoundary.php` | Scalar interval/root leases, exact global-state restoration and GC/origin discipline. |
| `app/Support/SharedHostingHandleExceptions.php` | Early, allocation-light active-fatal boundary; ordinary inactive diagnostics delegate to Laravel. |
| `app/Support/SharedHostingConnectionProfile.php` | Immutable scalar native configuration, exact PDO/options/client/session qualification; separate native credential arguments. |
| `app/Support/CourseCallerContext.php` | One-use explicit caller capability, child scope, root lease and terminal/disposal protocol. |
| `app/Support/CourseMutationRejected.php` | Finite business rejection fields/messages that Laravel adapters can turn into normal validation/404 responses after native cleanup. |
| `app/Services/CourseMutation.php` | Course SQL, history/pivots/labels/documents, claim/result/outbox and receipt-only uncertain-commit observation. |
| `app/Services/ManagedCourseMedia.php` | Immutable preparation/sealing, held snapshots/serving admission and certified eventual deletion. |
| `app/Services/CourseCacheInvalidation.php` | Hook-bearing cache effects outside all native/caller roots, durable pending acknowledgement and truthful pending status. |
| `app/Support/ManagedCourseBuilder.php` | Outer Eloquent helpers; prevent inherited helper savepoints/partial work and preserve normal seed helpers. |
| `app/Support/ManagedCourseQueryBuilder.php` | Guard lower raw Course mutation entry points before target SQL. |
| `app/Support/ManagedCourseRelations.php` | Guard outer relation writers before partial model/pivot work; native Course FAQ sync and normal inverse link statements. |
| `app/Http/Controllers/ManagedCourseMediaController.php` | Audience/expiry-checked private byte streaming. |
| `app/Console/Commands/RecoverCourseMedia.php` | Existing-cron recovery entry point with truthful exit/results. |

There is no generic operation registry, plugin admission engine, transaction DSL, repository layer or workflow system.

## Migrations and minimum schema

`database/migrations/2026_10_15_010729_create_shared_hosting_mutation_media_tables.php` creates seven tables. New tables explicitly use InnoDB. `2026_10_15_010731_add_managed_document_authority_to_courses.php` checks all participating existing MySQL tables are InnoDB before adding the four Course authority columns and restrictive admission foreign keys. Both migrations have tested rollback/reapply paths on SQLite and MariaDB in empty task-owned fixtures. This does not qualify production data rollback or backup restoration.

| Table | Why this slice needs it / column purpose |
|---|---|
| `cms_mutations` | Permanent scoped UUID claim, actor/action/digest, complete result and completion timestamp; `cache_pending` is the small recoverable cache outbox. Distinct Course/deletion scopes prevent staff preclaim of internal cleanup identity. |
| `cms_media_assets` | Permanent identity and unique physical key; reservation/seal hash, size, MIME; lifecycle/grace and deletion timestamp provide recoverable physical cleanup without path reuse. |
| `cms_asset_admissions` | A removable Ready membership parent. Restrictive references/heads block retirement while the permanent asset registry remains intact. |
| `cms_content_documents` | Immutable owner key/incarnation/revision and coverage-versioned canonical payload/hash/manifest; prevents a mutable/raw path or reused owner ID from becoming media authority. |
| `cms_document_admissions` | A removable document membership parent. Current heads/holds prevent retirement; old permanent document identities cannot be silently reused. |
| `cms_media_references` | Exact document-to-asset slot manifest, with restrictive admitted-asset foreign key. This is deletion authority, unlike path scans or count alone. |
| `cms_document_holds` | Public snapshots, authenticated previews and non-public permanent pins, with explicit audience and optional expiry. Protects already emitted usable representations. |

Course adds `owner_incarnation`, `content_revision`, `current_document_id`, `photo_asset_id`. Existing rows remain legacy until a native mutation publishes their first document. Separate admission parents avoid coupling enum/string state encodings to composite foreign keys. Permanent registries, reference rows and independently protected holds have different lifetimes; collapsing these seven tables would obscure a required barrier. Cache and cleanup outboxes reuse existing receipt/asset rows instead of adding job tables.

## Changed existing surfaces

- Bootstrap/provider/config: `bootstrap/app.php`, `app/Providers/AppServiceProvider.php`, `config/goldeneye.php`.
- Controller/request/model adapters: Admin `CourseController`, `CourseRequest`; `Course`, `FAQ`, and only the reverse Course relationship on `BlogPost`.
- Public Course consumers: Site `SiteController`, `CoursesController`, and the related Course collection in Site `BlogController`.
- Shared rendering/containment: `PublicAsset`, `CmsContentSanitizer`, `StructuredData`, `ReleaseContainment`.
- Existing forms: Course create/edit/index add form identity/scope and compatible managed previews; no styling change.
- Existing public views: homepage, catalogue, Course list/detail/legacy views and related Blog cards change only Course image source compatibility.
- Routes: checked byte-serving route and scheduled recovery in `routes/web.php` / `routes/console.php`.

The commit's exact file list is the authoritative inventory. Existing tests, historical reports/probes/assets and obsolete witness code remain available as evidence.

Exact 56-file implementation inventory (including this report):

```text
app/Console/Commands/RecoverCourseMedia.php
app/Http/Controllers/Admin/CourseController.php
app/Http/Controllers/ManagedCourseMediaController.php
app/Http/Controllers/Site/BlogController.php
app/Http/Controllers/Site/CoursesController.php
app/Http/Controllers/Site/SiteController.php
app/Http/Requests/Admin/CourseRequest.php
app/Models/BlogPost.php
app/Models/Course.php
app/Models/FAQ.php
app/Providers/AppServiceProvider.php
app/Services/CourseCacheInvalidation.php
app/Services/CourseMutation.php
app/Services/ManagedCourseMedia.php
app/Support/CmsContentSanitizer.php
app/Support/CourseCallerContext.php
app/Support/CourseMutationRejected.php
app/Support/ManagedCourseBuilder.php
app/Support/ManagedCourseQueryBuilder.php
app/Support/ManagedCourseRelations.php
app/Support/NativeMutationBoundary.php
app/Support/PublicAsset.php
app/Support/ReleaseContainment.php
app/Support/SharedHostingConnectionProfile.php
app/Support/SharedHostingHandleExceptions.php
app/Support/StructuredData.php
bootstrap/app.php
config/goldeneye.php
database/migrations/2026_10_15_010729_create_shared_hosting_mutation_media_tables.php
database/migrations/2026_10_15_010731_add_managed_document_authority_to_courses.php
GE-PHASE-IV-SHARED-HOSTING-IMPLEMENTATION-A-REPORT.md
resources/views/admin/courses/create.blade.php
resources/views/admin/courses/edit.blade.php
resources/views/admin/courses/index.blade.php
resources/views/site/blog/show.blade.php
resources/views/site/catalogue/index.blade.php
resources/views/site/courses/course-all.blade.php
resources/views/site/courses/course-detail.blade.php
resources/views/site/courses/courses-category.blade.php
resources/views/site/courses/courses.blade.php
resources/views/site/index.blade.php
routes/console.php
routes/web.php
tests/Feature/ManagedCourseMediaTest.php
tests/Feature/SharedHostingCourseAdaptersTest.php
tests/Feature/SharedHostingCourseHistoricalOutcomesTest.php
tests/Feature/SharedHostingCourseHttpTest.php
tests/Feature/SharedHostingCourseMutationTest.php
tests/Feature/SharedHostingFatalBootstrapTest.php
tests/Feature/SharedHostingFatalProcessTest.php
tests/Feature/SharedHostingMediaSchemaTest.php
tests/Feature/SharedHostingNativeFaultTest.php
tests/phase_iv_fault_proxy.py
tests/Unit/NativeMutationBoundaryTest.php
tests/Unit/SharedHostingConnectionProfileTest.php
tests/Unit/SharedHostingSourceContractTest.php
```

## Test evidence

Final full compatibility suite: **2,302 cases, 2,189 passed, 113 skipped, 22,848 assertions, zero errors/failures**. Log: `storage/app/ge-phase-iv-implementation-a/full-final-1792093626865435380.log`; command/exit/duration ledger: `full-final-latest.json`. The skipped cases comprise 97 existing capability/runtime/queue gates and the 16 new native-only fault cases; they are not counted as passes. The latter are qualified separately below.

The final native-test-only `Throwable` import was corrected after full-suite discovery. Its entire 16-case file was then qualified by the dedicated native rerun below; application source and the full suite's skipped native catalogue are unchanged. The final source manifest records that test-only reconciliation rather than silently retaining its earlier hash.

All **76 new portable cases / 709 assertions** pass in that full run:

| PHPUnit file | Passed cases | Assertions |
|---|---:|---:|
| `tests/Unit/NativeMutationBoundaryTest.php` | 7 | 24 |
| `tests/Unit/SharedHostingConnectionProfileTest.php` | 3 | 6 |
| `tests/Unit/SharedHostingSourceContractTest.php` | 3 | 153 |
| `tests/Feature/ManagedCourseMediaTest.php` | 8 | 44 |
| `tests/Feature/SharedHostingCourseAdaptersTest.php` | 8 | 86 |
| `tests/Feature/SharedHostingCourseHistoricalOutcomesTest.php` | 16 | 178 |
| `tests/Feature/SharedHostingCourseHttpTest.php` | 10 | 120 |
| `tests/Feature/SharedHostingCourseMutationTest.php` | 8 | 51 |
| `tests/Feature/SharedHostingFatalBootstrapTest.php` | 3 | 6 |
| `tests/Feature/SharedHostingFatalProcessTest.php` | 6 | 30 |
| `tests/Feature/SharedHostingMediaSchemaTest.php` | 4 | 11 |

Final dedicated `tests/Feature/SharedHostingNativeFaultTest.php`: **16 passed / 634 assertions, zero skips/errors/failures**. Log: `storage/app/ge-phase-iv-implementation-a/fault-final-1792101204194904189.log`; exact command/exit/duration: `fault-final-latest.json`. The ten actual native fault modes, actual PFS denial, media rollback-secondary case, two live-finalizer caller dispositions and two independent pending-peer cleanup dispositions all pass. Both outside commit and rollback finalizer controls are positive; native mutation success enters none of those callbacks.

Final native Course adapter/HTTP/mutation/source-contract rerun: **29 passed / 462 assertions, zero skips/errors/failures**, including private savepoint namespace isolation, long-content receipts and migration rollback/reapply. Log: `storage/app/ge-phase-iv-implementation-a/adapters-final-1792101573060385821.log`; exact command/exit/duration: `adapters-final-latest.json`. Final JUnit files and their hashes/totals are retained in that directory as `final-full-junit.xml`, `final-fault-junit.xml`, `final-adapters-junit.xml` and `final-junit-ledger.json`.

Other retained native qualification runs: Course adapters/HTTP/mutation/source-contract **28 passed / 453 assertions** (`adapters-final-1792090236350780128.log`); actual migration rollback/reapply **1 passed / 9 assertions** (`migration-native-final.log`); all 43 original selective-Course cases plus the original real PFS-denial control **44 passed / 310 assertions** (`fallback-native-final.log`). These overlap other checks and are not summed into a fictional unique test total. The early 68-case native foundation attempt had three missing-fixture-favicon failures and is retained as a diagnostic, not claimed wholly passing; the completed native HTTP run above includes its corrected public fixtures.

The native fixture uses MariaDB **11.8.9**, PHP/mysqlnd **8.4.26**, InnoDB, actual FK enforcement, a nonprivileged application account and a network-isolated task-owned schema. Its Performance Schema is enabled, while the application's actual PFS reads fail with SQLSTATE 42000 / error 1142. Qualification containers and the wire proxy are test tooling only. The application requires ordinary PHP/MariaDB/filesystem/cron, and does not require Docker, root or privileged database access.

New PHPUnit files cover native global-state/origin/GC pressure, profile admission, actual early bootstrap and fatal/OOM subprocesses, foreign-key admission/retirement, Course/FAQ/history/labels/receipts, caller/model/relation adapters, public HTTP synchronization and immutable media lifecycle. `SharedHostingCourseHistoricalOutcomesTest` runs the eight Course RV30 outcome families through both caller dispositions, with complete owner/history/FAQ/blog-pivot/derived/document/receipt/outbox snapshots and exact byte checks before caller completion.

`tests/phase_iv_fault_proxy.py` is a stdlib-only **test fixture**, not application infrastructure. It causes actual native handshake, begin, early/late SQL, rollback, commit-delivered/not-delivered/delayed and observer failures. The paired owner copy differs only by namespace/class spelling and inert first-exception capture; reconstruction must hash-identically to production. Assertions retain exact first native E including its native previous chain, empty non-include trace arguments/no receiver aliases, pending foreign B, independent invisibility, exact bytes, zero Laravel query/commit-hook entry, positive outside-handler controls and no retry/reconnect/failed-commit rollback. Independent-process cleanup challenges committed references hidden by a pending peer, with both caller dispositions and eventual orphan deletion.

Historical G03/RV29/RV30/RV17 files and assertions are unchanged. The full compatibility suite exercises their original SQLite/mechanism controls; its old dedicated native-witness skips are not claimed native passes. New native faults, Course deletion/child/native-root tests, held/shared/peer references and clean-orphan controls prove the replacement outcome families without reviving witnesses. Managed settings/Blog mutation manifests and their corresponding later-slice native equivalents are not claimed implemented here.

The legacy full-suite command uses its previously documented **isolated test-only** `GOLDENEYE_RELEASE_CONTAINMENT=false` environment, normal exception-argument setting and a 512 MB test process limit. This does not change project/production containment. New native acceptance uses containment true, the Course flag where needed and effective `zend.exception_ignore_args=On`. No application dependency is added by Docker, the wire proxy or the extra local PHP test copies.

## Retained first failures and corrections

No historical assertion was changed to turn a failure green. Retained diagnostics include sandbox child-process/Pint file-access limitations; Windows GD unavailable for original fake-image cases; native fixture workdir/temp paths and a too-long generated MySQL index name; corrected assumptions about native PDO previous-exception/include trace frames; reverse FAQ pivot helper rejection; factory floating rating normalization; homepage plain-object image helper misuse; missing fixture favicon/public files/package metadata/deployment guide; the fixture's initial 128 MB limit and wrong historical containment context; and SQLite rejection of name-only foreign-key rollback.

The completed intermediate 2,295-case full run had **zero assertion failures**, 52 errors from the new SQLite down migration and two missing fixture-file errors. The migration now supplies SQLite column identities while retaining the actual custom MariaDB constraint names; a real rollback/reapply regression was added. Incomplete diagnostic runs were stopped only after identifying their cause; their logs remain preserved. New long-content, stale-publication and legitimate credential-punctuation regressions were added during final review. This ledger distinguishes real implementation fixes from test-fixture corrections.

The strengthened live-finalizer fixture initially evaluated `$course->id` after starting B. Its retained argument-free trace showed two container entries during PHP argument evaluation, before native primitive entry, with GC enabled and normal error reporting. The fixture now prepares scalar commands before B, as the accepted caller protocol requires; all traps, exact-byte assertions and before-disposition checks remain. The first-red trace is retained as `finalizer-entry-first-red.jsonl`, SHA-256 `7f7f6865aa4c4e4b96562b0bbe25c885ca474ace0e3d5580df90c16454fedb6f`. A subsequent outside-report positive control exposed a missing global `Throwable` import in the new test; the import was corrected. Both real caller commit/rollback positive controls then passed (2 tests / 58 assertions), and the complete native file was rerun. These fixture errors do not establish callback entry inside the protected native graph.

## Static, security and preservation

`SharedHostingSourceContractTest` freezes the finite public mutation/media/caller surfaces, rejects framework/callback/reconnect additions to the native graph, and inventories application destructor/shutdown/GC/Fiber/error-handler registrations. `SharedHostingFatalBootstrapTest` pins the reviewed framework shutdown source hash and binding order. These are review gates, not a claim to sandbox arbitrary PHP or bypass human review of new providers/packages/lifetimes.

Final checks include affected PHP syntax, required Pint, Git whitespace, Composer strict validation, unchanged dependency/old-test diffs, native engine/FK/client checks and genuine enabled-Performance-Schema access denial. Protected Expected manifests cover 25 assets and 18 historical probes. Source hashes tie the test copy to the candidate; private configuration and authentication packets are not printed or committed.

Final Pint: pass (`php vendor/bin/pint --dirty --format agent`). PHP syntax: **54/54** changed/new PHP and Blade files pass. `git diff --check`: pass. All **25/25** protected assets and **18/18** historical probes match their Expected SHA-256 manifests, with zero missing or mismatched files. Original tracked tests, Composer/npm manifests and lockfiles have no diff. The final native/full fixture matches **486/486** candidate source hashes; the final test-only manifest reconciliation records its previous/current hash explicitly. The independently installed vendor copy matched all **122** locked package version/source/dist references. Static/preservation output: `storage/app/ge-phase-iv-implementation-a/final-static.json`; source ledger: `final-source-hashes.json` in that directory.

Composer strict validation passed (`composer validate --strict --no-check-publish --no-plugins --no-scripts`). **Composer security audit is not clean**: the locked audit returned exit 1 with two pre-existing findings, `symfony/http-foundation` v8.0.13 / CVE-2026-108082 (Cache-Control parsing ReDoS) and `symfony/yaml` v8.0.12 / CVE-2026-109413 (inline lexer recursion). These are Composer-reported findings; upstream advisory pages could not be independently retrieved. No fixed-version or severity claim is made. The unchanged frozen lock contains both versions. Raw audit: `storage/app/ge-phase-iv-implementation-a/composer-audit-final.json`. Dependency correction requires separate authorization under the project's dependency-change rule and remains a pre-production security gate. This implementation review verdict is not a clean security-audit or production-readiness verdict.

## Deferred scope and remaining qualification

Blog mutations are Slice B. CourseCategory, Teacher, Testimonial, Notice, Branding, Media Library, direct FAQ content migration, ServicePillar, SEO/settings and whole maintenance/baseline operations remain the explicitly ordered later slices. Their current containment is not lifted. The small Blog model/view changes here preserve Course relationships/consumption; they do not migrate Blog CRUD/media.

Existing mixed/maintenance applies, including `course-faq:apply-deployment-data` and baseline publication, have not been converted into whole native caller plans. Their ordinary Laravel root must not be mixed with the enrolled native protocol. This slice supplies the caller capability; §12 command migration remains required before certifying those command families with the Course flag. No command family is claimed restored from an unrelated HTTP test.

Actual Hostinger web/CLI build and mysqlnd behavior, effective exception argument settings, optional auto-prepend/APM/shutdown registrations, TLS, limits, cron coverage, private filesystem ownership/flock/fsync/unlink, matched backup/restore, cutover and old-worker retirement remain target qualification gates. Local CLI/native and application HTTP tests do not certify the actual production SAPI. Ordinary inactive diagnostics and exceptional active-fatal suppression are separately tested. Permanent metadata retention and one bounded public hold per rendered model are deliberate low-volume tradeoffs; file orphan cleanup is real and finite.

## Anti-overengineering review

1. **Removable class?** Each native/lifetime, framework adapter and post-root effect class protects a distinct entry boundary. The narrow domain rejection keeps ordinary errors out of infrastructure handling. No unused application interface/factory/abstract base was added.
2. **Merge services?** Combining framework cache effects or file preparation/serving with native Course SQL would blur the exact callback/resource boundary. They remain three explicit services.
3. **One-operation abstraction?** There is no generic orchestration abstraction. The finite Course plan and caller capability exist because Course already requires atomic history/FAQ/media/caller behavior. Thin builder/relation classes intercept real Laravel outer helpers.
4. **Unnecessary state machine?** Asset/document lifecycle uses status columns plus FK membership. The caller's small phase distinguishes authority, poisoned uncertainty and terminal disposition; it is not a business workflow engine.
5. **Unnecessary async work?** Staff SQL and image sealing are synchronous. Only recoverable cache work and safe physical deletion are deferred; no new queue dependency.
6. **Unnecessary generic system?** No arbitrary SQL/callback plan, plugin registry, transaction DSL, witness generation or workflow framework. The proxy and disposable containers are qualification tooling only.
7. **Unrelated changes?** No dependency, design, navigation, copy campaign or unrelated CMS migration. Public adjustments are necessary Course image/current-snapshot compatibility and preserve layout.

## Exact next slice and release state

First obtain the requested **fresh independent implementation review of this exact commit**. Keep the new Course flag off pending that review and subsequent actual target/cutover qualification. Then migrate Blog CRUD/category/course links/history/publication/media through the same finite ownership/reference foundation, prove its historical native outcomes and synchronization, and review before moving to §12 surfaces. Do not globally disable containment.

One logical local implementation/report commit is the review checkpoint; its exact hash is provided in the delivery message because a commit cannot contain its own hash. No push. Historical untracked reports/artwork and ignored qualification logs/private fixture data are excluded. Stop here after Slice A + Course/FAQ; the next authorized stage is fresh independent implementation review.

The five task-owned qualification containers, SQL fault proxy and private Docker daemon were stopped after evidence archival. Qualification logs, JUnit XML, frozen source copies and database data are retained; unrelated runtimes and production were untouched. Cleanup ledger: `storage/app/ge-phase-iv-implementation-a/final-runtime-cleanup.json`.
