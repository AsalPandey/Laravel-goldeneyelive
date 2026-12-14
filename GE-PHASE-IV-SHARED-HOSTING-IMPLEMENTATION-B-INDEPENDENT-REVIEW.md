# Phase IV shared-hosting Slice B independent implementation review

Review date: 17 October 2026, Asia/Katmandu. Review only. Candidate source, tests, dependencies and feature settings have not been repaired or changed.

**Acceptance is rejected.** The independent findings below remain despite the completed standard qualification. The exact fresh test, limitation and preservation ledgers follow; standard passing tests do not override supported counterexamples.

## 1. Exact checkpoint and reviewer independence

Candidate and current HEAD: `c065285558e0df64152dc1be15acf4dca8232bc1`. Its exact sole parent is the accepted Slice A correction, `b9be002a65fdd3f1832e9c75d727a4137d75e18a`. `git rev-list --parents -n 1`, `git log -1 --format=fuller`, branch references and the actual parent/candidate diff were independently inspected. The candidate is on `codex/phase-iv-blog-native-ownership`; the Course branch still names the frozen parent. There are exactly **36 changed files, 2,850 insertions and 76 deletions**.

This reviewer did not implement Slice B. Source inspection, fresh runtime construction, commands, assertions and conclusions in this review are independent of the implementation report. One delegated reader read Laravel skill rules only, as that skill expressly requires; it changed nothing and supplied no application test results. The main reviewer examined the implementation and authored the isolated counterexample.

Inputs include the Slice B implementation report; Slice A implementation, first failed independent review, correction report and accepted correction independent PASS report; the OWN/REF closure, initial independent design review, and accepted supported-application S2 isolation review. Earlier failures remain evidence. The accepted S2 contract is the boundary; arbitrary unrelated PHP capable of manipulating a foreign connection is not substituted for that contract.

The initial tracked/staged diff was empty. There were **53 pre-existing untracked status entries**, including historical reports and artwork. The initial preservation inventory hashed 716 existing Git-listed tracked/untracked files. No cached configuration exists, and the project `.env` contains no overrides of the three Phase IV/containment flags. Defaults and the reviewer runtime agree: **Course OFF, Blog OFF, global containment ON**. Opt-ins and the full compatibility suite's containment override are confined to disposable test processes.

Evidence directory, abbreviated **E** below: `storage/app/phase-iv-b-independent-review-20261017/`. Every qualification result belongs to this reviewer; developer logs are not counted as fresh passes. `E/evidence-manifest.json` records the final report and retained evidence hashes.

## 2. Complete diff analysis

| Changed file | Independent assessment |
|---|---|
| `GE-PHASE-IV-SHARED-HOSTING-IMPLEMENTATION-B-REPORT.md` | Developer claims and evidence index; not acceptance proof. |
| `app/Console/Commands/RecoverCourseMedia.php` | Admits either opt-in, drains Blog cache receipts and uses the same collector. |
| `app/Http/Controllers/Admin/BlogController.php` | Explicit native create/update/delete/toggle adapters, image preparation, intent compilation and post-commit cache feedback. |
| `app/Http/Controllers/ManagedCourseMediaController.php` | Shared serving entry admits either opt-in; audience/hold checks remain. |
| `app/Http/Controllers/Site/BlogController.php` | Filters unavailable current presentations on list/detail/recent cards. |
| `app/Http/Controllers/Site/CoursesController.php` | Filters helpful Blog cards through current Blog presentation. |
| `app/Http/Controllers/Site/SiteController.php` | Reloads current public Blog models instead of cached plain objects when opted in. |
| `app/Http/Controllers/Site/SitemapController.php` | Bypasses stale cached XML with Blog opted in. |
| `app/Http/Requests/Admin/BlogRequest.php` | UUID/scope validation, scoped replay observation, retained structural rules and managed-namespace exclusion. |
| `app/Models/BlogPost.php` | Native save/delete variants, uncertainty recovery, guarded builders/Pivots and held presentation. |
| `app/Models/Course.php` | Conditional Blog inverse relation and Blog Pivot enforcement; existing FAQ branch retained. |
| `app/Services/CourseCacheInvalidation.php` | Optional Blog receipt scope; existing Course default unchanged. |
| `app/Services/CourseMutation.php` | Four finite Blog operations in the existing owner; **B-01 is in the new inverse operation**. |
| `app/Services/ManagedCourseMedia.php` | Shared Blog upload identity, owner-aware snapshots, both owner heads in collection eligibility. |
| `app/Support/CourseCallerContext.php` | Two explicit Blog child entry points through the existing caller savepoint protocol. |
| `app/Support/ManagedCourseBuilder.php` | Association-specific related-creation rejection before partial related owner writes. |
| `app/Support/ManagedCourseRelations.php` | Native complete sync in both Blog directions; guards/Pivot factories extended conditionally. |
| `app/Support/ReleaseContainment.php` | Only the opted-in Blog controller receives the additional exception. |
| `app/Support/StructuredData.php` | BlogPosting image uses held Blog image accessor. |
| `config/goldeneye.php` | Blog flag added with default false. |
| `database/migrations/2026_10_16_155630_add_managed_document_authority_to_blog_posts.php` | Four owner authority columns, restrictive admission FKs, eleven-participant InnoDB check and reversible down. |
| `resources/views/admin/blog/create.blade.php` | Conditional hidden receipt identity/scope. |
| `resources/views/admin/blog/edit.blade.php` | Hidden identity, held image preview, blank managed raw-path input. |
| `resources/views/admin/blog/index.blade.php` | Held image helper and independent toggle/delete form identities. |
| `resources/views/site/blog/index.blade.php` | Image helper substitution. |
| `resources/views/site/blog/show.blade.php` | Held OG/preload/main/recent image substitutions. |
| `resources/views/site/courses/course-detail.blade.php` | Helpful Blog image helper substitution. |
| `routes/console.php` | Existing minute recovery schedule runs with either opt-in. |
| `routes/web.php` | Numeric Blog owner constraints on resource/toggle/delete routes. |
| `tests/Feature/SharedHostingBlogHistoricalOutcomesTest.php` | Blog deletion/caller/snapshot/byte matrix. |
| `tests/Feature/SharedHostingBlogNativeFaultTest.php` | Independent Blog transport, exception, finalizer and peer-cleanup controls. |
| `tests/Feature/SharedHostingBlogNativeQualificationTest.php` | Blog session/profile, Unicode and engine-driver qualification. |
| `tests/Feature/SharedHostingBlogRestorationTest.php` | CRUD, HTTP, media, replay, publication and 62 pre-SQL relation writer controls. |
| `tests/Feature/SharedHostingCourseCorrectionNativeTest.php` | Rollback fixture step count 2 to 3; original assertions retained. |
| `tests/Feature/SharedHostingCourseMutationTest.php` | Same necessary rollback fixture adjustment; original assertions retained. |
| `tests/Unit/SharedHostingSourceContractTest.php` | Adds only finite Blog API names to the existing surface inventory. |

No application class, infrastructure table, dependency, asset, CSS, JavaScript, navigation, typography, public layout or marketing-copy change is present. The existing native boundary, connection profile and read-only Pivot class are byte-unchanged against the frozen parent. Composer/npm manifests and lockfiles are unchanged.

## 3. Blog CRUD

The normal staff controller is admitted only by the Blog opt-in. Admin create/update compile the existing fields, category, Course selection, image and scheduling intent before entering the finite owner. Staff store still forces a draft and null date through `CMSRequest`; edit/update/toggle/delete remain Admin-restricted. Category remains nullable free text, with the existing category datalist; there is no separate Blog Category entity to restore.

Native saves merge changed fields with the locked current parent, preserve an omitted image, apply explicit removal or legacy selection, maintain owner incarnation/revision, publish an immutable document/head/reference and complete the receipt in the same SQL root. HTTP omitted Course selection retains its existing clear-selection meaning; model/native `null` selection preserves membership. Structural validation precedes staging; mutable existence/active-assignment/slug checks run inside SQL as well.

Deletion removes exactly the Blog's historical morph rows, pivots and parent in the same root as receipt completion. Courses remain. Documents/references and bytes remain conservatively available until the shared retirement protocol qualifies them. Matching repeated deletion replays before looking up a now-deleted parent. A different identity cannot silently perform a second successful delete of a missing owner. Late trigger refusals exercise rollback of actual rows, history, pivots, receipt and document state.

Standalone `save`, OrFail/quiet updates and deletion, and supported `firstOrCreate/createOrFirst/updateOrCreate` helpers use the existing adapter. Recursive/bulk/numeric/helper writers deliberately reject. This is not a promise to support arbitrary facade SQL. B-01 concerns an expressly supported complete inverse sync, not an excluded raw API.

## 4. Publication and scheduling audit

Only `draft` and `published` exist. Public visibility additionally requires a nonempty slug, non-null timestamp, and publication time at or before now. A future published timestamp is scheduled. A published legacy row with a null date remains nonpublic.

The critical null-date correction is correctly scoped in source: unrelated model text edits, forward Blog→Course sync and inverse Course→Blog sync pass no `_publish_now` intent. `writeBlog` preserves their null timestamp. The CMS deliberately supplies boolean `_publish_now` only for a published save with a blank submitted date, matching the original CMS default. The publication toggle supplies its own existing default. A scheduled row with an existing future timestamp retains that timestamp on blank edit/toggle; the default only fills an actually null date.

The generated clock date is a result, not part of the command digest. Literal publication dates and `_publish_now` intent are bound. Matching retries after time advances return the original result; changing the intent or submitted date conflicts. Staff input retains Kathmandu-to-UTC conversion and preservation of existing seconds for unchanged datetime-local values. Private preview does not make drafts public.

The extra reviewer race probe changes a managed public article to draft after the ordinary public SELECT and before presentation acquisition. The actual detail request returns 404, leaves the database draft and creates no public hold: **7 assertions passed**. The extra explicit-date/slug-reversion replay probe also passes, **13 assertions**. No unrelated-edit publication leak was reproduced on the final candidate. B-01 can change associations, but does not itself populate a null publication date.

Two additional native probes use the actual system clock, without Carbon travel. Blank-date CMS replay retains the original timestamp after `gmdate` advances, and a managed scheduled article becomes public at its actual wall-clock boundary, including the sitemap: **2 passes / 29 assertions**. However, a separate valid native-profile/non-UTC-server challenge proves reader/writer disagreement: an immediately published native article is hidden by the ordinary Laravel prefilter. This is B-02, not a null-date-default or idempotency failure.

## 5. Blog↔Course relationships and Pivot reuse

Both complete `sync` and `syncOrFail` route through scoped native receipts. New inactive Course associations reject, previously assigned inactive Courses can remain, empty selection clears and ordinary eager loading/count/exists/read access remains available. Wrong connection profiles, unsaved owners, uncertain model state and ambient Laravel roots reject before supported standalone association SQL.

Both model factories and the relationship factory force `ReadOnlyCourseFaqPivot` for `blog_course` only when Blog is ON, even when `using(Pivot::class)` is requested. Reuse is correct and bounded: that final class unconditionally rejects writes and otherwise hydrates the supplied pivot table and keys. It has no FAQ-specific SQL or conditional write permission to leak. Its old name is cosmetic. Quiet/OrFail/delete/force-delete/push/numeric and lower builder mutations terminate in the existing object/query guards. Related create helpers are rejected before creating another owner and then failing at pivot attachment.

Blog OFF retains the ordinary Blog inverse relation/Pivot behavior, including the accepted Course-ON compatibility path. Course/FAQ Pivot enforcement remains separate and unchanged.

**The new inverse writer is nevertheless not safe against concurrent supported writers.** It reads a Blog's complete selection before acquiring that Blog's row lock, then uses that stale selection to replace all pivots. B-01 below proves a committed unrelated association is lost. Receipt completion and transaction atomicity do not make that stale read serializable.

## 6. Media, references and cleanup

There is one shared `cms_media_assets` registry, admission/reference/document/hold schema and private filesystem namespace. Blog's logical identity prefix distinguishes its uploads; physical object keys remain random and immutable. Preparation reserves metadata, uses exclusive creation, flush/fsync and exact hash/size verification, then seals/admit bytes before business SQL. A conflicting upload identity cannot overwrite a filename.

Blank image edits preserve the current association. Upload replacement and explicit removal publish new authoritative state while retaining the previous bytes. Legacy Media Vault selection normalizes the original public path and clears the managed primary where intended. New invalid uploads fail validation or preparation; a late business refusal rolls SQL back and leaves prepared bytes as conservative orphans.

The collector now excludes both Course and Blog primary heads and both current document heads. Restrictive admission FKs remain the concurrent barrier, not a count-only decision. Shared Course/Blog references, live public/private holds and permanent nonpublic holds pin bytes. Public serving requires a matching unexpired public hold; authenticated preview serving additionally binds the user. Generic raw path/content helpers cannot serve the reserved managed namespaces. The streaming descriptor opens under the same asset lock used for deletion.

Physical unlink follows committed retirement/deletion certification. Retiring state and permanent identity/tombstones allow interrupted cleanup to resume without path reuse. Genuine unreferenced objects can be collected after grace; legacy public files are retained rather than destructively inferred from scans. No Blog-specific cleanup subsystem or synchronous rollback compensation was added.

## 7. Receipts and replay

Blog uses `blog/v1` in the existing receipt table. Actor, action, owner, canonical scalar attributes, normalized selection and image identity bind the claim. UUID normalization and structural UUID/scope validation are explicit. Claim is the first business write; complete result/cache outbox shares the owner/document/reference root.

The CMS sends normalized `_slug_input` as submitted command identity. Mutable uniqueness suffix resolution is excluded from that digest and recorded as the result; transport fields are removed from owner/document data. Replaying after another slug change, owner deletion or media retirement returns the prior completed result rather than recreating data or a filename. A changed submitted slug, actor, action, owner or publication intent cannot claim a matching replay.

`replayCandidate` permits skipping obsolete database-dependent validation only after observing a completed actor-bound save candidate. It is not final acceptance: the serialized native claim still checks action and the entire digest. Uncertain commit uses an independent receipt-only observer; absence or observation failure remains Attention. No reconnect, blind mutation replay or rollback after an attempted commit is introduced.

B-01 has **two complete successful receipts**. It is an isolation defect between different valid commands; deduplicating the same UUID cannot correct it.

## 8. Native ownership, caller composition and exceptions

Blog dispatch reuses the exact native owner/profile and protected interval. Its new SQL is private, finite and parameterized. There is no PFS dependency, framework connection dispatcher, mutation callback, logger/container resolution, generic callable plan, reconnect or automatic retry in the protected business/observer interval. Statements and PDOs are disposed before restoring the warning handler, reporting mask and previous automatic-GC flag.

The primary caught native exception is rethrown unchanged; rollback/observation failures remain secondary scalar diagnostics. No rollback follows an attempted standalone commit. A positive independent complete matching receipt can establish committed acknowledgement failure; absence cannot establish rollback.

`CourseCallerContext::saveBlog/deleteBlog` use the same enrolled caller B, random private operation savepoint, root lease and disposition rules. The caller retains B and chooses whole-root commit/rollback. Failed child work restores only the caller-owned child scope; siblings/parent remain. Wrong profile/session, stale context, foreign framework roots and accidental ambient default mixing reject. Final native disposal must drop all statements/PDO aliases before releasing the fatal lease.

The exception-capture fault fixture is an isolated reconstructed class copy, not a source edit. It requires hash-identical reconstruction after removing namespace/class spelling and inert primary capture. Its exact-object assertions are stronger than checking only message/status. The unchanged early fatal binding and S2 GC/origin/lease contract remain the accepted implementation boundary; arbitrary S1 isolation is not reopened.

## 9. Slugs, history, engine and migration

The controller retains the existing unique-slug/suffix helper. Native locking checks reject a live or historical conflict before successful commitment. History uses the exact `App\Models\BlogPost` morph association; Course history is not deleted or reused. Reversion removes the owner's history for the restored slug and records the preceding slug. Historical public redirects preserve the query string and do not redirect a current draft/scheduled owner into public access. Numeric slug `0` is handled explicitly rather than by truthiness.

Numeric route constraints reject malformed decimal owner IDs before integer casting aliases another row. Migration admission checks all eleven Blog participants for InnoDB under both actual Laravel `mysql` and `mariadb` driver names. Missing/nontransactional participants reject before Blog authority columns are added; no engine is converted. These are two drivers against qualified **MariaDB 11.8.9**, not a second MySQL server.

The sole new migration adds `owner_incarnation`, `content_revision`, `current_document_id`, `image_asset_id` and restrictive admission FKs. Existing rows remain legacy with null authority until their first admitted mutation. Down removes FKs before columns. Rollback/reapply and late history failure qualification use disposable schemas only. The two old Slice A rollback fixtures correctly account for the third migration without weakening their assertions.

## 10. Public/frontend synchronization

Inspected actual list/detail/preview, recent Blog cards, related visible Courses, Course helpful Blog cards, homepage controller data, sitemap, canonical/SEO/OG and BlogPosting rendering. Opted-in managed Blog getters acquire current authoritative payload and a committed hold before returning content/media. Unavailable/nonpublic current presentation is omitted or rejected; raw managed projection fallback is unavailable.

The existing homepage template has no separate Blog-card loop; its controller's `posts` collection is nevertheless refreshed. Opted-in sitemap rendering reads current public rows instead of returning cached XML after a failed invalidation. The cache outbox remains pending and staff receive committed-save/pending-refresh feedback. Failed edits retain prior SQL/document/image state.

The actual view diff changes image accessors and hidden form identity only. Public classes, dimensions, typography, navigation and marketing copy are preserved. This is source/HTTP rendering verification, not a claim to have performed a screenshot-based cross-browser visual comparison or actual Hostinger web-SAPI qualification.

Frontend synchronization is **not accepted universally**: B-02 reproduces committed native publication returning 404 and disappearing from list/sitemap when ordinary readers inherit a non-UTC server timezone. The successful UTC fixture results do not close this reader admission gap.

## 11. Accepted Course/FAQ boundary

All changed shared files were inspected against the frozen parent. Course operations retain the old scope/hash/action defaults and existing write plan. Blog booleans default false in shared receipt/cache/media methods. `ManagedCourseBuilder` rejects related creation only when specifically marked for a Blog association. Relation dispatch adds Blog handling before the preserved FAQ handling. Course model changes are conditional Blog relation/Pivot factories. The recovery command and media route deliberately serve the shared registry with either opt-in.

The connection profile, native interval/fatal binding and `ReadOnlyCourseFaqPivot` bytes remain unchanged. The historical Course tests are not removed or relaxed. The three existing test edits only recognize finite API additions or the necessary migration step count. Fresh Course/FAQ, native fault, historical, media, session and engine results belong to the ledger below. B-01 is bounded to the newly added Blog inverse method; this review does not claim a redesign of the accepted parent.

## 12. Operational practicality

The application still requires ordinary PHP/mysqlnd, InnoDB, private files and bounded cron recovery. Docker, root and the transport proxy are reviewer test infrastructure. They are not new hosting requirements. No mandatory daemon, queue, Redis or VPS is introduced.

Source-grounded work for a Blog update with a supplied complete selection is approximately eleven business statements plus two per selected Course, excluding connection setup, BEGIN/COMMIT, history change and managed-image work. Model text-only saves avoid selection replacement. Inverse selection revises every affected Blog and performs that Blog's Course checks/replacement, so work grows with the affected association graph, rather than a single pivot insert. No production latency/throughput benchmark is claimed.

One new hold is written per rendered managed owner, including no-image owners. Default minute recovery drains at most 25 expired holds per invocation, separately bounded documents/assets, and at most 100 cache receipts per scope. Thus default expired-hold service capacity is at most 36,000 rows/day before missed cron runs. Steady arrivals above that rate can grow retained rows/bytes. This is a source-grounded capacity qualification item, already present in the accepted foundation and now shared by Blog; it is not a newly reproduced outage or a demand for new infrastructure. Publication reads and opted-in sitemap/homepage refresh avoid relying on successful cache invalidation for visibility.

B-01 is a demonstrated correctness risk under overlapping supported relationship changes, not a speculative scalability warning.

## 13. Complexity assessment and supported writer inventory

The claims of no new application class, infrastructure table, dependency, second native owner, second registry, receipt architecture or recovery framework are confirmed by the diff. One Blog authority migration is justified by the head/admission invariant. Existing Blog/related Course UI is preserved. The old Course-centric class names are less descriptive after reuse but are not correctness defects.

Maintained writers inspected: normal staff controller actions; standalone model save/delete and quiet/OrFail variants; Eloquent/base builders; both relationship directions and Pivot factories; BlogSeeder's per-record `updateOrCreate`; LiveSiteSeeder orchestration; `NormalizeBrandCopy`; `PublishGoldenEyeContentBaseline`; Branding replacement; relevant traits, request queries and readiness/schema consumers. No additional live raw `blog_course` mutation callsite outside the named native/guarded paths was found.

Standalone seed/model helpers are admitted. Unsupported raw/helper graph writers reject. Branding/media replacement remains contained; its builder update is not silently admitted. Whole mixed baseline/maintenance/Branding command migration remains explicitly deferred in the accepted slice ordering; it is not certified by standalone helper tests. An ambient Laravel root cannot silently cause Blog to commit independently. B-01 is an admitted inverse complete selection and cannot be excused as deferred maintenance or arbitrary raw SQL.

No table/class reduction would correct B-01. The smallest correction is the inverse operation's locked read/selection boundary plus a concurrency regression.

## 14. Independent environment, commands and test ledger

The fresh reviewer copy is `/var/tmp/ge-phase-iv-b-independent-20261017/app`, mounted at `/review` in reviewer-owned containers. It has no production `.env` or network route to production. PHP **8.4.26**, mysqlnd **8.4.26**, PHPUnit **12.5.19**, MariaDB **11.8.9**, PDO MySQL/SQLite, GD and verified Node **22.14.0** were independently checked. All **122 installed package version/source/dist records** match the locked package records; eight inspected framework implementation files match the workspace bytes. The source manifest records 543 executable/resource fixture files. The copied database configuration wrapper only changes SQLite's fallback database to `:memory:`; the exact candidate configuration is preserved alongside it. Native configurations remain the task-owned private test profile.

Three independent disposable MariaDB instances allow standard test groups to run without sharing a database; standard native groups are serialized within each instance. The first timezone fixture was misdirected to DB 2 during its fault group, as disclosed below. Application test accounts have only their owned test-schema grants; fault controls independently challenge actual PFS denial. There is no separate MySQL-server certificate or Hostinger qualification.

Exact Docker/PHP argument arrays, environment overrides, exit status, duration and independently parsed individual JUnit totals are retained in each `E/<lane>-result.json`, with `<lane>.log` and `<lane>.xml`. Commands use the task-local Docker socket and `/review`. Native lanes use `GE_PHASE_IV_OWNED_DATABASE=phase_iv_a`, `php -d memory_limit=512M -d zend.exception_ignore_args=1 vendor/bin/phpunit -c phpunit.native.xml --log-junit <output> <files/filter>`. Engine fixtures alone use Latin1 to fit the old MyISAM composite index before challenging admission; Unicode success runs use utf8mb4. Full compatibility execution uses SQLite and process-local `GOLDENEYE_RELEASE_CONTAINMENT=false`, with the ordinary exception-argument setting.

| Lane / exact result prefix | Passed | Failures | Errors | Skips | Assertions | Seconds | Exit |
|---|---:|---:|---:|---:|---:|---:|---:|
| Blog restoration, native business/media/receipts/guards (`blog-native`) | 106 | 0 | 0 | 0 | 758 | 2,936.28 | 0 |
| Blog caller/session/profile/Unicode (`blog-profile`) | 8 | 0 | 0 | 0 | 60 | 182.66 | 0 |
| Blog and Course engine-driver / migration controls (`blog-course-engines`) | 8 | 0 | 0 | 0 | 70 | 232.85 | 0 |
| Course caller/session controls (`course-profile-parallel`) | 7 | 0 | 0 | 0 | 53 | 205.08 | 0 |
| Blog and Course historical outcomes (`blog-course-historical`) | 34 | 0 | 0 | 0 | 446 | 1,269.80 | 0 |
| Blog and Course native transport/lifecycle/peer faults (`blog-course-faults`) | 33 | 0 | 0 | 0 | 1,314 | 993.85 | 0 |
| Course adapters/HTTP/mutations/source contract (`course-native-parallel`) | 29 | 0 | 0 | 0 | 510 | 1,044.06 | 0 |
| FAQ native business/read controls (`faq-native-parallel`) | 8 | 0 | 0 | 0 | 86 | 308.60 | 0 |
| Shared managed media lifecycle (`media-native-parallel`) | 8 | 0 | 0 | 0 | 60 | 290.77 | 0 |
| Independent race / explicit-date replay / lost-membership probe (`independent-probes`) | 2 | 1 | 0 | 0 | 28 | 88.41 | 1 |
| Independent lost-membership reproducer, repeated unchanged (`concurrency-repeat`) | 0 | 1 | 0 | 0 | 8 | 29.60 | 1 |
| Independent real-clock CMS replay and scheduled transition (`wall-clock`) | 2 | 0 | 0 | 0 | 29 | 59.24 | 0 |
| Timezone probe first attempt — fixture precondition failure (`reader-timezone`) | 0 | 1 | 0 | 0 | 4 | 28.38 | 1 |
| Independent inherited-server-timezone publication probe — corrected fixture (`reader-timezone-v2`) | 0 | 1 | 0 | 0 | 14 | 29.65 | 1 |
| Full application compatibility suite, SQLite (`full`) | 2,383 | 0 | 0 | 153 | 23,963 | 3,803.94 | 0 |

The full run completes **2,536 cases: 2,383 passed, 153 skipped, 23,963 assertions, 0 failures and 0 errors**. These are independently parsed individual JUnit cases. Native and portable rows overlap; no unique-test grand total is inferred.

Full-suite public/frontend evidence is included in that run, not counted as an additional execution:

| Full-suite class | Passed | Assertions | Skips |
|---|---:|---:|---:|
| `NativeMutationBoundaryTest` | 7 | 24 | 0 |
| `BlogMetadataStaffTest` | 4 | 24 | 0 |
| `Ge0rR2BlogDetailParityTest` | 1 | 23 | 0 |
| `PublicBlogVisibilityTest` | 2 | 9 | 0 |
| `PublicSitemapTest` | 1 | 15 | 0 |
| `ScheduledBlogPublicationReliabilityTest` | 11 | 84 | 0 |
| `SharedHostingBlogRestorationTest` | 106 | 546 | 0 |
| `SharedHostingCourseCorrectionTest` | 70 | 314 | 0 |
| `SharedHostingFatalBootstrapTest` | 3 | 6 | 0 |
| `SharedHostingFatalProcessTest` | 6 | 30 | 0 |
| `SharedHostingMediaSchemaTest` | 4 | 11 | 0 |
| `SitemapReleaseRuntimeTest` | 1 | 6 | 0 |

First failures and limitations are retained, not rewritten as successful runs:

- Windows PHP 8.4.20 `php artisan test --compact tests/Feature/SharedHostingBlogRestorationTest.php --log-junit=.../blog-portable-first.xml` exits 2: PHPUnit cannot open the sandboxed vendor bootstrap. No test/assertion pass is claimed. `E/blog-portable-first.log` preserves it.
- Default WSL inventory fails `Wsl/E_ACCESSDENIED`; elevated local execution succeeds. This is execution access, not an application test failure.
- Initial locked Composer audit fails cURL error 2/getaddrinfo-thread creation before a usable audit result. `E/composer-audit-first.*` retains the failure; the fresh successful network request still returns security findings, below.
- The first read-only static runner's WSL Git invocation cannot resolve the requested revision. It runs no syntax/Pint checks. Windows Git supplies the verified file inventory; the corrected static runner then completes 35 syntax checks plus read-only Pint. No application file is changed to resolve the fixture error.
- The initial preservation parser skipped seven Git-quoted Unicode filenames. Its 716-file snapshot is retained. The pre-test runtime source manifest independently captured those seven exact files; all seven current hashes match it. `E/unicode-inventory-correction.json` records that repair. Subsequent inventories explicitly disable Git path quoting; this is a reviewer inventory error, not evidence of changed application bytes.
- The independent three-case probe completes with **2 passes, 1 failure, 0 errors/skips, 28 assertions, 88.41 seconds**, exit 1. The failed assertion is B-01, not a reviewer setup failure. All three probes and the child process source remain in E. No failing test is edited to green.
- The first timezone challenge (`reader-timezone`) completes with **1 failure / 4 assertions / 0 errors/skips**, exit 1, solely at its environment precondition. A previously queued Python process retained the earlier server target: it challenged reviewer DB 2 while the test queried reviewer DB 1. It saw SYSTEM rather than +05:45 and never reached the publication assertion. DB 2's temporary default change overlapped its fault group; the native owner independently forces UTC, and all 33 fault cases passed, but this is not represented as an untouched-server fixture. Its setting was restored and all output retained. The corrected runner targets idle DB 1 and executes the unchanged probe under `reader-timezone-v2`, reaching the real B-02 HTTP failure with **14 assertions**. Both fixture-state records prove restoration. This distinction is explicit rather than counting the precondition failure as a second product defect.

## 15. Skipped test classification

| Full-suite skipped class | Skips | Classification |
|---|---:|---|
| `CourseSelectiveContainmentTest` | 4 | Independent native connection cases require MariaDB; remaining portable cases are covered in this full run. |
| `Ge0gG03ReconnectIntegrityTest` | 1 | Original dedicated native MySQL/PFS/runtime qualification prerequisite; not certified by SQLite. |
| `Ge0gMySqlApplicationTest` | 32 | Original dedicated native MySQL/PFS/runtime qualification prerequisite; not certified by SQLite. |
| `Ge0gMySqlSlugCollationTest` | 5 | Original dedicated native MySQL/PFS/runtime qualification prerequisite; not certified by SQLite. |
| `Ge0gNativeRuntimeTest` | 13 | Original dedicated native MySQL/PFS/runtime qualification prerequisite; not certified by SQLite. |
| `Ge0gRuntimePreflightTest` | 4 | Original dedicated native MySQL/PFS/runtime qualification prerequisite; not certified by SQLite. |
| `Ge0rR3DatabaseEngineQualificationTest` | 4 | Dedicated queue database/topology qualification prerequisite; not certified by SQLite. |
| `Ge0rR3DeliveryEvidenceTest` | 3 | Dedicated queue database/topology qualification prerequisite; not certified by SQLite. |
| `Ge0rR3QueueTopologyTest` | 4 | Dedicated queue database/topology qualification prerequisite; not certified by SQLite. |
| `HostingerNativeContainmentTest` | 3 | Isolated MariaDB 11.8 / no-PFS target-containment lane required; not certified by SQLite or inferred from Blog tests. |
| `QueueConnectionResolutionTest` | 6 | Dedicated queue database/topology qualification prerequisite; not certified by SQLite. |
| `QueueConsumptionCoverageTest` | 11 | Dedicated queue database/topology qualification prerequisite; not certified by SQLite. |
| `QueueEffectiveNameTest` | 6 | Dedicated queue database/topology qualification prerequisite; not certified by SQLite. |
| `QueueFailoverSafetyTest` | 1 | Dedicated queue database/topology qualification prerequisite; not certified by SQLite. |
| `SharedHostingBlogNativeFaultTest` | 17 | Owned native proxy required; all cases separately rerun in blog-course-faults. |
| `SharedHostingBlogNativeQualificationTest` | 12 | Owned MariaDB/profile/engine fixture required; separately covered by blog-profile and blog-course-engines. |
| `SharedHostingCourseCorrectionNativeTest` | 11 | Owned MariaDB/profile/engine fixture required; separately covered by course-profile-parallel and blog-course-engines. |
| `SharedHostingNativeFaultTest` | 16 | Owned native proxy required; all cases separately rerun in blog-course-faults. |

Total full-suite skips: **153**. JUnit records skipped markers without reasons; classifications above are tied to the source prerequisites, retained in `E/skip-source-prerequisites.txt`. The newly added native-only Blog and accepted Slice A cases are separately exercised in the indicated native lanes. Other legacy native/queue/actual-target requirements remain unverified by this review.

Skips are never counted as passes. Dedicated native results can qualify their exact cases, but cannot certify unrelated legacy PFS/queue/target lanes. Production web/CLI, transport/TLS, injection/APM/shutdown graph, filesystem ownership/serving/cron and matched backup/restore/cutover remain later target gates.

## 16. Composer audit

Fresh `composer audit --locked --format=json` returns **exit 1** with the same two advisories:

| Locked package | Composer-reported advisory |
|---|---|
| `symfony/http-foundation` v8.0.13 | CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4, HeaderUtils Cache-Control parsing ReDoS. |
| `symfony/yaml` v8.0.12 | CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z, unbounded inline lexer recursion. |

Classification: **PRE-PRODUCTION SECURITY GATE**. Security is not clean. The audit response, stderr and exit are in `E/composer-audit.*`. `composer validate --strict --no-check-publish` exits 0. No dependency update was made, and no upstream fix-version/severity or production exposure determination is invented from the audit.

## 17. Preservation and restrictions

Initial hashes: 716 existing Git-listed tracked/untracked files, plus seven Unicode paths captured by the pre-test runtime source manifest and reconciled after detecting the initial parser omission. Together these cover 723 pre-existing nonignored files. Supplementary preservation, captured after reviewer runtime preparation, hashes 239 existing ignored environment/vendor metadata/Slice B implementation evidence files. The latter is explicitly a later supplementary capture, not an initial complete ignored-files snapshot. All 43 historical Expected asset/probe hashes independently match at the start of this review. The application `.env`, old reports/evidence, protected assets/probes and candidate source/tests are not edited.

Read-only static checks complete **35/35 syntax passes** and Pint success. Pint runs `--test --format=json` on the copied changed non-Blade PHP paths because this review forbids formatter mutations; before/after hashes confirm no changes. Git whitespace and preserved boundary/lockfile diffs exit 0. Temporary reviewer probes/scripts/results are confined to ignored E and the isolated runtime; the requested report is the only intended new nonignored artifact.

Final independent rehash verifies **716/716** initial files, **7/7** separately captured Unicode paths, **239/239** supplementary files and **43/43** protected Expected hashes, with zero missing/changed originals. HEAD and sole parent remain exact, tracked/staged diffs are empty, and this report is the sole added nonignored path. Final source/runtime/framework/probe parity is **562/562** checks. All 7 reviewer containers are stopped; the verified owned fault proxy and reviewer-started daemon are stopped, data/logs retained and unrelated runtimes untouched. See `E/final-state.json`, `E/runtime-final-parity.json` and `E/runtime-cleanup.json`.

No production access, source/test fix, dependency update, push, merge, commit, deployment, feature activation, global containment disabling, next CMS slice, Hostinger migration or cutover is performed. Historical failures and prior acceptance evidence remain intact.

## 18. P0/P1/P2 findings

### B-01 — P1: inverse Course→Blog sync loses another concurrently committed Course association

**Supported entry point:** `Course::blogs()->sync([$blogId])`, equivalently `syncOrFail`, with Blog ON. It calls `CourseMutation::syncCourseBlogs`, then the new `writeCourseBlogs` method. The concurrent writer is the admitted `CourseCallerContext::saveBlog(..., $blogId, [], [$otherCourseId])` complete forward selection. A normal native Blog save reaches the same `writeBlog` plan.

**Source/root cause proven:** `app/Services/CourseMutation.php:418` reads all `course_id` values for each affected Blog without first locking that Blog. Lines 419–424 derive a complete replacement from that read and pass it to `writeBlog`. The Blog row is only locked later at line 445. After waiting for a concurrent owner, this derived selection is stale, yet lines 513–515 delete/reinsert the entire pivot selection. Locking the inverse Course and its own existing pivots does not protect another Course's membership.

**Exact reproducer:** `E/BlogIndependentProbeTest.php::test_independent_inverse_sync_preserves_concurrent_other_course_membership`, using `E/BlogInverseChild.php`. In fresh qualified MariaDB, create draft Blog P and active Courses X and Y with no associations. Start the child before caller enrollment and let it bootstrap/wait at a file gate. On the parent native caller, begin B and successfully run `context->saveBlog(..., P, [], [Y])`, retaining the uncommitted Blog row lock. Release the child's gate; the child calls the actual `$courseX->blogs()->sync([P])`. The independent process listing positively observes that child waiting at the Blog `SELECT ... FOR UPDATE`, after its nonlocking membership read. Commit/release parent B, then wait for the child to complete.

**Observed database/result:** parent commits successfully; child exits 0 and reports `attached: [P]`. Both scoped receipts are complete and there are two content documents. The final pivot selection is **[X]**, silently losing Y. `E/reviewer-probe-observations-first.jsonl` retains the exact rows/results/receipts and lock-overlap observation. The first JUnit failure expects [X,Y] and observes [X].

The exact unchanged test is repeated in a second fresh MariaDB instance and fails again, **1 case / 8 assertions / 0 errors/skips** (`concurrency-repeat`). Both runs positively observe the child blocked at the Blog lock and both child processes exit successfully. No candidate or probe assertion is changed between them.

**Expected:** inverse sync changes only X's Blog selection and preserves unrelated Y. Forward-then-inverse yields [X,Y]. Even the alternative serial order, inverse-then-complete-forward [Y], cannot yield the observed [X]. Both commands' successful receipts must not describe a history that silently discards the other committed association.

**Affected functionality:** supported complete inverse relationships, forward/caller relationship composition under overlap, related Course/Blog public cards and staff relationship state. Publication dates and media bytes are not shown corrupted by this reproducer; the proven loss is membership.

**Severity:** P1, silent committed data loss through a supported API. **Smallest correction boundary:** acquire the affected Blog owner lock before reading the memberships from which inverse changes are derived; derive/apply the current selection inside that locked scope with a consistent lock order and preserve the existing root/receipt/active-selection rules. Add a deterministic native concurrency regression. No new class, table, general executor, dependency, architecture reopening or whole maintenance-command migration is necessary. This review implements none of that correction.

### B-02 — P2: public readers can hide successfully published native articles under a non-UTC server default

**Supported entry point and condition:** ordinary Admin Blog store with `status=published` and blank publication date, Blog ON, the candidate's unchanged database configuration, and an InnoDB MariaDB server whose default timezone is +05:45. The normal Laravel connection inherits that server default. The explicit native writer still opens and successfully qualifies its required +00:00 session. No caller session is deliberately altered after enrollment; this is a naturally inherited server default in a disposable local instance.

**Source/root cause proven:** `SharedHostingConnectionProfile.php:110` explicitly sets native sessions to +00:00; `CourseMutation.php:263` supplies UTC publication time. Neither the mysql nor mariadb connection array in `config/database.php` declares a timezone. Installed `MySqlConnector.php:110–111` sets one only when configured. `BlogPost.php:327–334` performs the ordinary prequery with `published_at <= now()` on that inherited non-UTC Laravel session. The TIMESTAMP value and bound UTC string no longer have consistent session interpretation. `ManagedCourseMedia::snapshot` would correctly authorize the current UTC document, but the public query excludes the row before snapshot acquisition. This is an interaction introduced by the new fixed-UTC native writer, not proof that the existing UTC fixture or a specific Hostinger server currently has the offset.

**Exact reproducer:** `E/BlogReaderTimezoneProbeTest.php::test_normal_reader_and_native_writer_agree_under_inherited_server_timezone`; corrected runner `E/run_reader_timezone.py`, result prefix `reader-timezone-v2`. After all other work on reviewer DB 1 finishes, its isolated root fixture temporarily sets only that server's global default to +05:45 and starts a fresh application process. The actual Laravel reader reports session/global +05:45; the opened native PDO reports +00:00 and passes `qualifyCaller`. A legacy publication control renders 200. Normal Admin store for `native-timezone-article` returns successful redirect without validation errors.

**Observed versus expected:** the committed native row is published, has a non-null UTC date already due, a complete receipt, and a valid public authoritative snapshot. Nevertheless `publiclyVisible()->whereKey(...)->exists()` is false, detail is **404**, and list/sitemap omit the article. Expected: the same committed, currently public article renders **200** and appears in public consumers. `E/reader-timezone-v2-observations.jsonl` records all these values before the failing assertion; `E/reader-timezone-v2.xml` records **1 failure / 14 assertions / 0 errors/skips**, exit 1. The fixture restores the previous server default in `finally`, recorded separately. No production timezone is inspected or changed.

**Affected functionality/severity:** P2, environment-dependent publication/frontend synchronization through normal CMS, list/detail and sitemap. This probe demonstrates hidden public content, not premature disclosure of a managed scheduled article. A native-only UTC profile check cannot certify the ordinary reader connection.

**Smallest correction boundary:** align or explicitly qualify normal publication reader and native-writer timestamp semantics, with regression coverage under an inherited non-UTC server default and preservation of existing legacy timestamp meaning. Simply changing reader timezone without checking legacy data is not assumed sufficient. Preserve the existing native ownership/receipt/hold protocol; no new class/table/platform, server-wide privilege requirement or architecture reopening is justified. No correction is implemented here.

No P0 defect is established. B-01 is P1 and B-02 is P2. Hold-drain capacity remains an operational qualification item; Composer advisories remain a separate security gate.

## 19. Exact next action

Keep Slice B unaccepted and the frozen Slice A parent accepted. Keep Course OFF, Blog OFF and global containment ON. Authorize targeted B-01 inverse-association and B-02 publication-reader corrections with their native regressions, then obtain a fresh independent review of that corrected candidate and its Course/FAQ/legacy impact. Preserve every current failed probe and fixture attempt. Resolve the Composer security gate separately before production qualification. Do not authorize the next CMS slice, activation, deployment or Hostinger cutover from this review.

## 20. Final verdict

**PHASE IV SHARED-HOSTING IMPLEMENTATION SLICE B INDEPENDENT REVIEW FAILED — TARGETED CORRECTION REQUIRED**

The reproduced supported concurrency and publication-reader defects block Blog acceptance even if the committed regression suite passes. No repair is made. This review stops after the finalized report and verdict are delivered.
