# GE / Phase IV shared-hosting implementation Slice E

20 October 2026, Asia/Katmandu. Local implementation only. This report records implementation qualification, not independent acceptance or Hostinger readiness.

Repository: `C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye`. Evidence **E**: `storage/app/phase-iv-e-20261019/`. Disposable runtime **B**: `/var/tmp/ge-phase-iv-e-20261019/`. Evidence stems below refer to E; every completed test run retains its command/environment argument array, exit, duration, console log and individual JUnit results.

## 1. Exact baseline and ancestry

Starting HEAD was **184ab38c8ad7accaeb884a54a1d7c65a7fb59684**; tracked and staged diffs were empty. Existing untracked historical reports, Google Business Profile photographs and artwork were preserved. The initial branch was the accepted Teacher implementation branch; implementation uses the separate local branch `codex/phase-iv-testimonials-native-ownership`.

`ancestry.json` records successful `git merge-base --is-ancestor` checks for accepted A `b9be002a65fdd3f1832e9c75d727a4137d75e18a`, B `a99efab56f1fdc504e07bbeb2586b2ff38d5bea6`, C `5d2c07dc516829c42cc8494749da446e3db4e483`, original D `7dedcbd8ce03237e5faa2f47b2f1f9be43af99c9`, D-01 `b295f0bfcaf19f7369fa0f749befd4eb311361e6` and final D-02. The final D-02 independent PASS report, accepted A/B/C correction reviews and relevant OWN/REF/S2 ownership, caller, receipt and reference contracts were read. Frozen commits were not rewritten.

Laravel best-practices and Tailwind skills were applied. The Laravel skill's required subagent read rule files only; it neither implemented nor accepted this slice. Boost SearchDocs was attempted before edits and returned an HTTP networking error, retained in `search-docs.log`. Installed framework code and accepted application patterns supplied API verification. Boost schema inspection succeeded before the authority migration (`schema-before.log`); native schema/session/engine inspection also succeeded (`native-*-local.json`). Testing-environment Boost commands were unavailable; their original errors are retained separately.

## 2. Existing Testimonials functionality inventory

| Surface | Supported baseline / disposition |
|---|---|
| Fields | `student_name`, `content`, nullable `photo`, rating 1–5, `status`, `is_featured`, nullable `course_id` and historical `course_name`. Existing names and quotes are manually managed data. |
| CRUD | Existing create/edit/delete controllers and Blade forms; working legacy operations when containment permits them. Create/update/delete were contained by the accepted default. |
| Status and feature | Existing active/inactive and featured controls. Both quick toggles incorrectly escaped default containment; corrected here. |
| Ordering/search | Featured first, then newest, existing search and 15-row pagination. No manual ordering field or workflow exists. |
| Photographs | Optional upload, public library/Media Vault path, replacement, explicit removal, preview and initials fallback. Legacy files remain supported. |
| Relationship | Real `testimonials.course_id -> courses.id`, nullable on Course deletion; Course has the inverse. No Teacher or Category relationship exists. |
| Public readers | Homepage (active, featured-first/newest; existing limits) and Course detail (active, linked by ID). Existing quote text is stripped of tags and escaped for display. |
| Metadata | Legacy SEO/schema columns exist, but are excluded from this model's fillable fields and request/editor. They remain byte-preserved; no metadata editor or new schema was invented. |
| Writers/maintenance | Admin controller, model helpers/factories, `TestimonialSeeder`, `LiveSiteSeeder`, Course label/deletion projection, and mixed Branding/NormalizeBrandCopy maintenance. Mixed maintenance remains deferred/contained. |
| Deferred/unsupported | New approval/provenance fields, synchronization of Google reviews, video, additional relationships, new pages, manual ordering and new ratings mechanisms. |

The restored owner is the existing `CourseMutation`; `CourseCallerContext`, shared media, receipts and cache recovery remain the authoritative foundation. Inventory preceded implementation; no separate architecture-planning phase was introduced.

## 3. Reproduced failures and original evidence

`red-original` preserves the first broad baseline run: 35 cases, 23 assertion failures, 11 errors, one pass. These are not called 34 independent product defects: the run includes missing adapter APIs and an initial migration-filename placeholder fixture error. The first Windows attempt failed before PHPUnit bootstrap and is retained as a tooling failure.

`exact-final-tests-frozen-parent` and its final-file repeat `exact-frozen-parent-final-source` run the unchanged four core regressions on archived exact parent source: three assertion failures and one missing-result error. The latter uses the same complete final Testimonial test file as the candidate. They prove contained creation, missing native/stale-form behavior and the quick-toggle bypass (expected 503, actual 302). Those same tests pass in the final functional file. Legacy unlink behavior was already valid; its initial failed attempt under containment was not mislabeled a new unlink defect.

Intermediate failures are preserved under distinct names: shared media route admission (two 404s); missing inverse relation import (seven errors); Testimonial-only FAQ inverse writes reaching the guarded legacy pivot path; exact finite-capability allowlist expansion; and older migration fixture dependency assumptions. The original inverse-failure fixture was corrected to enroll its Testimonial before demanding a document-head failure; ordinary unowned legacy projection is intentional.

Two additional model lifecycle regressions were reproduced before correction. `deleted-model-red` proves saving a deleted legacy instance recreated a row; the unchanged test passes as `deleted-model-green`. `model-key-red` proves changing a persisted model key redirected a save to another owner; the unchanged test passes as `model-key-green`. Both now reject before entering the mutation owner. Original red logs/XML remain intact.

## 4. Exact implementation changes

The finite adapter adds `saveTestimonial`, `deleteTestimonial`, `toggleTestimonial` and the two corresponding caller-context child operations, fixed fields and `testimonial/v1` receipt identities. The existing Testimonial model and controller gain the same qualified writer, recovery and presentation patterns used by accepted modules. Confirmed deleted instances and mutated persisted owner keys reject; bulk/recursive/numeric writers are guarded.

The shared media service gains the Testimonial identity, current snapshot and head/reference collectors. Existing media serving and bounded recovery/cron admit the Testimonial opt-in. Request validation, form identities, stale revision and ordinary errors are added to the existing layouts. Existing guarded relation classes gain only the finite Course/Testimonial cases. Course and FAQ guards include the new ownership condition so previously supported inverse writes still use their accepted owner.

Course native rename republishes already enrolled Testimonial documents in the same transaction; Course deletion clears their relationship while retaining historical attribution. Legacy unowned rows retain their existing projection/FK behavior. No new transaction manager, application service class, receipt system, registry, table, worker or frontend redesign was introduced. The new anonymous migration extends the existing owner table only.

## 5. CRUD

Native create/edit/delete, status and featured toggles, receipt replay and mismatched identity rejection pass through actual HTTP routes and direct adapters. Request defaults and database defaults remain established: standalone native creation defaults active, rating 5 and unfeatured; ordinary Staff creation is forced inactive/unfeatured by the unchanged CMS request policy. Testimonial deletion removes only its owner row; Course data remains. Repeated receipt-bound deletion is idempotent.

## 6. Authenticity and field preservation

No application testimonial seeder, quote, name, photograph, rating, source content or database baseline was rewritten. Workspace/production testimonial data was not migrated or edited. Test data is synthetic factory data in disposable databases. Original quote bytes, Unicode names, explicit rating, historical attribution and untouched metadata are asserted.

**Staff verification flag:** the repository supplies no consent/source evidence for its seeded testimonials. Existing seeded records for Sandesh Mahat, Apekshya Chhetri, Nirmala Thapa, Sharap Dorje Gurung, Rojina Gurung, Suman Pariyar and Pratiksha Sharma, their quote wording, ratings and portrait attribution require academy verification before production reliance. This report does not authenticate them. Records and existing active/featured rules are preserved; no new approval workflow or automatic publication change was invented.

The existing homepage's “Verified course” label follows an explicit Course association, not independent review verification. Separate external-review screenshot copy also includes “Verified review proof.” Those pre-existing claims need content-owner substantiation; they were identified without rewriting unrelated public copy or substituting Google Business Profile reviews for manually managed testimonials. Existing forms already instruct staff to verify course provenance.

## 7. Status and public visibility

Only active records enter existing public Testimonial queries; current document checks protect enrolled presentations. Existing featured/newest rules and limits remain. Activation, deactivation, deletion and edited quotes synchronize with the homepage and Course detail. Failed writes retain the previous public state. Both quick-toggle endpoints now respect containment while the Testimonial feature is OFF.

## 8. Media and reference lifecycle

Tests cover uploads, unchanged/nullable upload inputs, text-only edits, replacement, explicit removal, public library paths, authenticated previews, public serving, shared Course/Blog/Testimonial assets, held old images, failed SQL, ambiguous commit and eventual orphan collection. Managed storage stays private; issued URLs require the existing admitted document and matching audience hold. Anonymous requests cannot use authenticated preview authority.

Testimonial heads are included in both document and asset retirement checks. Replacement/deletion never compensates by deleting physical bytes; retained document references and valid holds continue protecting shared or previously rendered bytes. Cleanup uses the existing bounded collector and recovery entrypoint. Legacy public photographs and unrelated artwork remain untouched.

## 9. Relationship integrity

Course is the only actual association. Both observed and selected Course rows are locked in ascending ID order before the Testimonial row; changed membership after discovery rejects atomically instead of acquiring a new lock in reverse order. Target names come from the qualified locked writer. Materialized foreign-writer selections and inverse saves reject before copying colliding IDs; legitimate same-writer association and dissociation work.

Linked Course rename updates both projection and enrolled document. Course deletion removes the link in the document before FK nulling, preserving `course_name`. Explicit unlink preserves the old historical label and does not infer a new link by name. A forced inverse head failure rolls back Course, Testimonial, documents and receipt together. No Teacher/Category relationship was added or reassigned.

## 10. Native owner, receipts and caller behavior

Existing qualified PDO/MariaDB ownership, InnoDB, READ COMMITTED, UTC, sealed boundary, first receipt claim, immutable documents and admissions are reused. Stable scope/UUID/actor/action/payload identities bind replay. No model events or framework transaction callbacks enter the finite native graph; source contracts still enforce the forbidden callback/reconnect inventory and typed public capability surface.

Caller children remain provisional until caller root disposition. Successful child rollback, late child failure, parent/sibling continuation and unrelated root preservation pass. An uncertain acknowledgement does not trigger explicit rollback/reconnect/retry or falsely report success. A complete matching receipt can confirm commitment; absence remains unresolved. Models require receipt reconciliation/reload after uncertainty, including confirmed deletion.

## 11. Cache and frontend synchronization

Committed mutations leave durable cache work for the existing invalidator. Cache failure remains reported as pending; current Testimonial queries bypass stale portable homepage arrays while ownership is enabled. Course consumers validate current presentation. Failed mutations retain prior content/cache state. `courses:recover` drains the Testimonial scope and shared collection with the existing limit; the existing cron condition recognizes the opt-in. No Redis, Supervisor, permanent worker or bundle change is required.

## 12. Staff permissions and validation

Admin can mutate; Staff can create inactive/unfeatured content and cannot edit, toggle or delete; unauthenticated writes redirect to login. Existing field requirements, quote/name limits, rating range, status values, Course existence and upload/path validation remain. Unsupported managed-media constructs in text and unsafe paths receive field errors. No image is staged for an ordinary invalid request.

Existing search, pagination, deletion confirmation, image previews, layouts and navigation remain. Hidden mutation identities survive validation redirects; edit revision rejects stale forms, and errors/old name/photo path are shown. Unsupported metadata remains outside the editor. The two lifecycle/owner-identity guards prevent accidental model resurrection and cross-owner save redirection.

## 13. Concurrency

Real separate PHP processes and MariaDB sessions cover two edits, edit/status overlap, deletion/edit conflict, stale revisions, reassignment/edit conflict, Course rename followed by waiting reassignment, and photo snapshot against replacement with both commit and rollback. Tests positively observe blocked native SQL via same-account `SHOW FULL PROCESSLIST` before releasing the holder. Current committed unrelated fields and legitimate references survive; conflicting stale intent rejects. Caller and transport-fault controls remain bounded, with no automatic unbounded retry.

## 14. Migration and engine qualification

`2026_10_19_175257_add_managed_document_authority_to_testimonials.php` adds nullable incarnation/document/asset identities, revision default 0, and restrictive document/asset admission FKs. It performs no row-content update or destructive data rewrite. Existing legacy rows remain readable. Engine admission checks all participating tables for both Laravel `mysql` and `mariadb` drivers.

Four Testimonial engine cases qualify both drivers on actual MariaDB, rejecting MyISAM before authority admission and testing InnoDB rollback/reapply. Complete legacy-row preservation is asserted. Older Teacher/Category/Course rollback tests include the new later migration; Course/Blog partial-engine fixtures explicitly apply/remove the new dependency. Every original assertion is retained. Their first dependency failures are preserved, followed by passing unchanged assertions on corrected fixtures. No production migration ran.

## 15. Frozen A/B/C/D regressions

Course/FAQ CRUD, inverse memberships, guarded Pivot writers, caller profiles, engines, HTTP/media/schema and historical outcomes pass. Blog UTC/inverse concurrency, publication, profiles, engines and faults pass. Category/Course and Teacher/Course ownership, concurrency and media pass. All 29 maintained Teacher social cases, including D-01 no-op and D-02 byte-exact concurrency, pass. The historical/source group contains 34 outcome cases plus three source contracts, covering the accepted G03/RV29/RV30/RV17 outcomes.

The first full Teacher native regression group encountered an existing random Course factory slug collision (`web-development-295`), not a candidate product failure. That entire 55-case group was rerun successfully as `teacher-functional-complete-repeat`; its factory and assertions were not changed and the original failing result remains. It is not relabeled as a first-run pass.

## 16. Full suite and native test ledger

Final complete application suite: **2,541 passed, 295 skipped, 25,144 assertions, zero failures/errors, exit 0**; 2,836 unique cases. The earlier complete run also passed (2,539 passes/295 skips/25,136 assertions) before the two lifecycle regressions were added; it is retained separately and is not substituted for this final run.

The first full fixture lacked the existing Notice tests' Node prerequisite and was stopped before completion. Its partial log and empty XML are retained in `full-interruption.json`; the initial runner's empty-XML parse error is disclosed. A clean replacement used the retained Node 22.14.0 binary, SHA-256 `1abce2374a485bddae3c27b17a3e3143e2780232026e627c4fe74ddde3f380a1`, with no dependency download/change. Final full source also includes all migration fixture adjustments and both model corrections.

| Evidence stem | Mode | Cases | Pass | Skip | Assertions | Seconds | Exit |
|---|---|---:|---:|---:|---:|---:|---:|
| `testimonial-final-functional` | MariaDB | 55 | 55 | 0 | 449 | 40.51 | 0 |
| `testimonial-final-native` | MariaDB | 15 | 15 | 0 | 131 | 13.46 | 0 |
| `testimonial-final-engines` | MariaDB engine | 4 | 4 | 0 | 36 | 6.1 | 0 |
| `testimonial-final-faults` | MariaDB faults | 17 | 17 | 0 | 614 | 21.43 | 0 |
| `regression-command-final` | MariaDB | 29 | 29 | 0 | 566 | 34.59 | 0 |
| `teacher-functional-complete-repeat` | MariaDB | 55 | 55 | 0 | 516 | 47.81 | 0 |
| `regression-teacher-native` | MariaDB | 15 | 15 | 0 | 134 | 14.65 | 0 |
| `regression-teacher-engines` | MariaDB engine | 4 | 4 | 0 | 36 | 6.45 | 0 |
| `regression-teacher-faults` | MariaDB faults | 17 | 17 | 0 | 614 | 23.88 | 0 |
| `regression-course-faq` | MariaDB | 78 | 78 | 0 | 521 | 58.68 | 0 |
| `regression-course-profile` | MariaDB | 7 | 7 | 0 | 53 | 5.91 | 0 |
| `course-dependent-engines-qualified` | MariaDB engine | 4 | 4 | 0 | 38 | 4.54 | 0 |
| `regression-course-faults` | MariaDB faults | 16 | 16 | 0 | 612 | 25.86 | 0 |
| `regression-blog-business-concurrency` | MariaDB | 125 | 125 | 0 | 1001 | 102.41 | 0 |
| `blog-dependent-engines-qualified` | MariaDB engine | 4 | 4 | 0 | 32 | 4.26 | 0 |
| `regression-blog-faults` | MariaDB faults | 17 | 17 | 0 | 614 | 26.62 | 0 |
| `regression-category-business-concurrency` | MariaDB | 60 | 60 | 0 | 528 | 53.0 | 0 |
| `regression-category-engines` | MariaDB engine | 4 | 4 | 0 | 36 | 6.53 | 0 |
| `regression-category-faults` | MariaDB faults | 17 | 17 | 0 | 614 | 24.53 | 0 |
| `regression-course-http-media` | MariaDB | 30 | 30 | 0 | 313 | 22.52 | 0 |
| `regression-historical-source-contract` | MariaDB | 37 | 37 | 0 | 718 | 27.08 | 0 |
| `full-application-final` | SQLite | 2836 | 2541 | 295 | 25144 | 619.03 | 0 |

Groups overlap and **must not be added into a unique application total**. `fresh-test-ledger.json` contains every case identity and every successful/unsuccessful completed run; per-stem `-result.json`, `.log` and `.xml` preserve exact commands, counts and exits. The incomplete first full run is separately identified and has no invented completed totals. Expected injected logger/rollback diagnostic messages in passing historical/fault tests are not suite failures.

## 17. Skips and unqualified requirements

All 295 full-suite skips remain skips. **198 exact skipped identities** have fresh passing native matches; **97** original runtime/queue/target identities remain unqualified in their dedicated environments, as in the accepted baseline. The 36 new native-only Testimonial cases explain the exact 259→295 skip increase. They all run positively in native lanes. Portable SQLite skips are never presented as MariaDB passes.

| Full-suite skipped class | Skips | Exact fresh native matches |
|---|---:|---:|
| `Console\Commands\ReconcileTeacherSocialLinksLegacyConcurrencyTest` | 17 | 17 |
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
| `SharedHostingTestimonialNativeFaultTest` | 17 | 17 |
| `SharedHostingTestimonialNativeTest` | 19 | 19 |

`full-skip-ledger.json` enumerates every exact identity and fresh native match. Actual Hostinger web/CLI/session/engine/private-media/filesystem/cron, real legacy-data provenance, consent, backup/restore, durability and production activation remain separate release gates. Local PHP-kernel/rendered-HTML tests are not claimed as GUI-browser visual automation or proof of physical storage durability. Both driver names were tested on MariaDB, not an independently qualified MySQL server.

## 18. Complexity, runtime and static checks

The implementation extends existing classes with one finite owner plan, two caller operations and existing collectors/guards. It adds no generic CMS framework, new application service, database table, dependency, external infrastructure or scaling requirement. Course inverse work is proportional to actual associated testimonial rows and fits ordinary academy content volumes. Existing locking and bounded recovery remain.

Native runtime is PHP/mysqlnd 8.4.26, PHPUnit 12.5.19 and MariaDB 11.8.9. The Testimonial database has Performance Schema **OFF**; a second isolated server uses the frozen regression fixtures' existing PFS-ON precondition while the application user still lacks PFS privileges. Application credentials are database-scoped, with no server-global privileges. Ordinary Laravel sessions are UTC/REPEATABLE READ; enrolled native ownership is READ COMMITTED. Engine lanes alone use the established disposable Latin1/MyISAM index-width fixture. Full compatibility tests use process-local containment=false; actual workspace defaults remain safe.

All 38 changed/new PHP/Blade paths pass syntax under Windows PHP 8.4.20. Required `php vendor/bin/pint --dirty --format agent` and explicit new-file formatting pass; Git whitespace checks pass. Source contracts pass. `source-runtime-parity.json` verifies 637 final source/asset/manifest paths in both native and full checkouts and all 122 locked package version/source/dist records. Dependency manifests and locks are unchanged.

## 19. Composer security gate

`composer validate --strict --no-interaction` exits 0. Fresh approved `composer audit --locked --format=json --no-interaction` completes with **exit 1**, exactly two advisory findings and no abandoned packages (`composer-audit-approved.json/.stderr/.exit`). These are `symfony/http-foundation` CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4 and `symfony/yaml` CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z.

**PRE-PRODUCTION SECURITY GATE remains open.** Dependencies were not updated. The initial sandboxed network failure and automatic rejection of the outbound audit were preserved; explicit user approval of package-name/version transmission to `repo.packagist.org` enabled the completed fresh lookup. A completed audit with findings is not a clean audit, and the initial blocked lookup is not represented as a result.

## 20. Preservation and cleanup

`preservation-final.json` compares 752 baseline files: 719 unchanged, 33 explicitly modified existing implementation/test files, zero missing. All 1426 bounded historical evidence hashes remain unchanged; all 43 previous Expected artwork/probe hashes match, including probes outside the repository. The initial excessive recursive evidence traversal was stopped only after positively identifying its task-owned process; its completed file snapshot was retained and a bounded prior-manifest/recent-output rehash replaced the unfinished traversal.

The project `.env`, historical independent FAIL/PASS reports, original red evidence, dependency files, assets and unrelated files remain. Actual feature defaults are Courses=false, Blog=false, Categories=false, Teachers=false, Testimonials=false, release containment=true (`actual-feature-defaults.log`). The workspace database was not migrated; all data mutation was confined to disposable fixtures.

Cleanup evidence is `cleanup.json`: final disposable SQL dumps, exported JUnit hashes, evidence snapshots, positively identified fault proxies, task-owned container state and private daemon disposition are retained. No unrelated process, container/image, historical runtime or file was deleted. The report remains a separate local artifact, allowing its exact implementation commit to be recorded without a self-referential report commit.

## 21. Exact commit and next action

Implementation commit: **`4b1d5ed0e0316d7f82f11e1065a8bc5546117b76`**. Sole parent: **`184ab38c8ad7accaeb884a54a1d7c65a7fb59684`**. Branch: `codex/phase-iv-testimonials-native-ownership`. Exactly 38 scoped source/test/migration paths are committed. Historical review reports are outside the commit; tracked/staged state is clean. No push, merge, deployment, production migration or feature activation occurred.

The next action is a fresh independent Slice E review of this exact commit. The implementer has not independently accepted it. Notices, Branding, Media Vault restoration and whole mixed-maintenance migration were not begun.

## Final verdict

**SUCCESS**

**PHASE IV SHARED-HOSTING IMPLEMENTATION SLICE E COMPLETE — TESTIMONIALS READY FOR FRESH INDEPENDENT REVIEW**
