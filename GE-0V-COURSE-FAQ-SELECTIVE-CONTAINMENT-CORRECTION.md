# GE-0V — Course FAQ and selective containment correction

Qualification date: 2026-10-14, Asia/Katmandu. Evidence: `storage/app/ge0v-course-faq-correction/`. This is local implementation qualification; production remains unchanged and fresh independent review is required.

## 1. Starting commit

Exact frozen parent: `731fbfb950812ef0446c96071a5a939bf7e72ab2`. Focused branch: `codex/course-faq-selective-containment`. Original tracked/staged state was clean. Existing untracked reports, photographs and generated assets were retained.

## 2. Production symptom

Owner reports HTTP 500 when updating a Course's FAQs in the CMS. Read-only SSH confirms the serving filesystem checkout is still `f415571068eab9b97448707798310291eff2c0ef`. No failing HTTP request was sent. Filesystem identity does not certify live OPcache identity.

## 3. Production read-only evidence

`production.jsonl` retains sanitized existing exceptions, deployed controller/request/model source, schema columns, constraints, pivot indexes, and migration metadata. Collector code is `production.php`; execution transport is `collect.py`. It reads the existing cached database configuration privately, opens ordinary PDO, and executes only SELECT/SHOW metadata queries. It does not bootstrap application providers, begin transactions, read business records, instantiate serialized objects, or export credentials.

Three existing Course update exceptions at raw log timestamps `2026-10-13 08:12:34`, `08:12:41`, and `08:18:01` report `Illuminate\Database\QueryException`, SQLSTATE `42S22`, driver error `1054`, **Unknown column 'fit_note' in 'SET'**. The stack enters deployed `CourseController.php:160` (`DB::transaction`) and fails at line 161 (`$course->update($validated)`), before line 162's FAQ sync. Framework `Connection.php:841` wraps the SQL failure. Exported frames redact arguments and messages omit SQL bindings, user context and database account identifiers.

`production-route-sql.jsonl` additionally retains the deployed route source and the exact parameterized SQL shape, with bindings withheld: `update courses set is_featured = ?, fit_note = ?, courses.updated_at = ? where id = ?`. All three observed errors use that shape; no pivot statement is reached.

Production reports MariaDB `11.8.9-MariaDB-log`, foreign keys enabled. The `courses.fit_note` column is absent. Migration `2026_09_24_200200_add_fit_note_to_courses_table` is absent from applied migration metadata although its source file exists. Prior target evidence also records the pending `slug_redirects` migration. No production migration was run.

## 4. Reproduction before correction

`ProductionCourseFaqReproductionTest.php` runs the captured deployed controller, with only its class name changed to avoid a symbol collision, against synthetic Course/FAQ data on MariaDB 11.8.9. The existing migration's `down()` supplies the observed missing-column schema. The request includes the blank `fit_note` submitted by the edit form and a valid changed FAQ selection. The retained red run `production-repro-red-qualified` raises the same `42S22 / 1054` at captured controller lines 160/161. The proposed schema correction changes only the local fixture: after the existing migration, `production-migration-green-qualified` passes the equivalent deployed-controller update and verifies the selected pivot IDs (1 test / 3 assertions).

Separately, seven new content/FAQ acceptance cases fail with 503 against exact frozen parent source (`baseline-selective-red`). They pass on the new content path. This separates the production schema defect from the accepted candidate's intentional broad containment.

## 5. Exact root cause

**ROOT CAUSE PROVEN for the three observed Course update exceptions:** deployed code and database schema are out of sync. CourseRequest accepts `fit_note`; the browser submits it even when blank; the controller passes it to Eloquent; Course marks the absent-column attribute dirty; SQL attempts to update `courses.fit_note`, which does not exist. The existing unapplied migration supplies that column. Failure occurs in Course persistence, before FAQ synchronization. There is no evidence that sync input shape or the production pivot causes these exceptions. This conclusion does not assign every unobserved production 500 the same cause.

The exact local failure maps to the captured deployed source and production metadata; the equivalent update passes solely after the existing migration. The proof does not depend on a guessed pivot exception or a catch-and-ignore workaround.

## 6. Complete source path

Admin PUT/PATCH Course resource route → authentication and Admin role → `EnforceReleaseContainment` → image-limit middleware/binding → `CourseRequest` authorization and validation → slug normalization/unique and historical conflict checks → active-or-already-assigned FAQ validation (`integer`, `distinct`, exists) → controller direct-call containment check → owner connection and validated data → category/teacher display-name normalization → schema readiness check → ordinary owner transaction → locked Course row → Course update → normal slug-history recording if changed → optional FAQ sync → JoinNowQuery name/slug update → linked Testimonial name update → register cache invalidation after root commit → successful redirect.

Course has no registered mutation observer or update listener requiring media ownership. Its two traits provide unique-slug generation and guarded destructive deletion. `SlugRedirectService` performs ordinary SQL on SlugRedirect records; it does not delete Course/Blog owners or invoke asset helpers. Existing historical-mode update code remains intact below the contained branch.

The old deployed path instead used ordinary `DB::transaction` around Course save → FAQ sync → related names → cache/media callback; it had no current slug-history update branch. On the observed failure the SQL statement fails atomically and the ordinary transaction rolls back. FAQ synchronization and the callback are not reached. An attempted physical upload could have happened before that old transaction; no observed request payload establishes an upload, so no claim about historical uploaded-file cleanup is made.

## 7. Correction

No migration source is rewritten and no new migration/dependency/driver is introduced. The existing fit-note migration is the proven schema remedy. The contained controller now checks `fit_note` and `slug_redirects` readiness before beginning its transaction and returns controlled 503 if either is unavailable. It never silently drops supplied content to hide schema drift. With required migrations present, the audited content path uses the owning Laravel connection's ordinary transaction and bypasses all media persistence/callback helpers.

Applying the existing pending migrations on production is a later separately authorized deployment action. This local correction has not repaired the running older production instance.

## 8. Selective Course update boundary

Only Course `update` PUT/PATCH is restored. Store/destroy remain blocked. The policy permits only explicitly audited top-level inputs, no files at any nesting depth, no nonempty direct `photo` input, and either an omitted `photo_path` or the exact current stored value. Unknown fields, including removal/replacement/asset-operation flags even when false, fail closed. The same predicate runs at middleware entry and controller entry for direct calls. No shared advanced guard is removed.

## 9. Allowed fields and operations

Validated fields: name, slug, category_id, teacher_id, instructor, price, duration, capacity, description, course_outline, fit_note, badge_text, meta_title, meta_description, meta_keywords, aeo_summary, status, is_featured, display_order, and faqs. Category/teacher labels and linked inquiry/testimonial names are ordinary derived SQL writes. Transport fields `_token`, `_method`, and `faqs_present` are accepted. Empty/no-file `photo` input is accepted as no upload; an unchanged `photo_path` is preservation-only and is removed from persistence data.

Explicit FAQ arrays synchronize atomically; empty or null FAQ input clears assignments. The browser's `faqs_present=1` with no checked boxes clears assignments. Omitting both FAQ inputs preserves existing selections. FAQ records are not deleted by Course sync. Required full-form fields and existing validation/authorization rules remain in force; this is not a new partial-payload API.

## 10. Prohibited media operations

Valid upload, non-image upload, partial/invalid upload, nested file, new selected path, blanking an existing path, direct path in `photo`, removal/replacement flags, and unknown asset operations return controlled 503 before Course SQL writes, pivot/history writes, transaction begin, file movement, compensation, or UploadTransactionSafety resolution. Mixed content/media payloads are wholly rejected. Existing store/delete and all other contained CMS actions remain unavailable.

## 11. Atomicity and caller transactions

Native tests snapshot Course, pivot, slug history, related inquiry/testimonial rows, media hash and fixture file count. Faults after actual Course SQL, after pivot insert/detachment, and after a related SQL write restore the complete snapshot. A real FK rejection caused by deleting the requested FAQ inside the child transaction also restores Course, old pivots, history and the FAQ record. Tests preserve the exact injected exception instance.

Standalone writes commit normally. Same-connection caller roots at depth one/two retain exact PDO, logical depth, pending sentinel and cache state after the inner request. Caller rollback restores Course/pivot and discards callbacks; caller commit persists its sentinel and invokes cache invalidation only at the root boundary. A failed child rolls back its savepoint while retaining caller work. Independent native observer connections verify pending work is not durable. Separate-connection caller roots likewise remain untouched across successful content updates and rejected media requests, with explicit caller commit/rollback outcomes.

These are normal Laravel/InnoDB transaction and savepoint guarantees. They do not certify historical G03 continuity through arbitrary native root replacement, reconnect, implicit DDL commits or reentrant destructive callbacks.

## 12. FAQ pivot proof

Production `course_faq` uses primary key `(course_id, faq_id)`, unsigned parent identifiers, foreign keys to `courses.id` and `f_a_q_s.id`, and the expected FAQ index. Native regression covers one/multiple/string IDs, replace, unchanged, remove all, omitted selection, browser unchecking, null selection, duplicates, invalid/nonexistent/object IDs, and active/inactive assignment policy. Ordinary FAQ sync uses these existing constraints. No pivot migration or FK weakening is needed.

## 13. Slug interaction

Slug changes, multiple dependent SQL writes and FAQ sync share the ordinary transaction. Reversion removes this owner's historical new canonical entry and records the prior slug through the existing service. Conflicting canonical slugs are rejected without mutation. Missing history schema returns 503 before transaction begin. HasSlugRedirects destructive deletion guards remain unchanged and are positively challenged after permitted slug changes. The missing production slug migration remains a deployment prerequisite.

## 14. Media preservation

The new transaction never includes `photo` in the update payload. It preserves the locked row's current reference, including if another writer has changed it since an earlier read. No upload handler, deletion helper, asset after-commit helper, compensation callback, attempt, or receipt is invoked. Positive and prohibited-request cases preserve exact stored path, file hash and file count; UploadTransactionSafety remains unresolved. Shared direct-call guards remain independently covered by the original containment suite.

## 15. MariaDB / no-PFS result

New isolated runtime `/var/tmp/ge0v-course-faq-20261014`: PHP 8.4.26, MariaDB 11.8.9, Node 22.14.0. Its newly generated application user has authority only for the task-owned schema. All four PFS reads are genuinely denied with SQLSTATE 42000 / driver 1142. The same account passes Course, contained operations, queues, auth and settings regressions. Historical image layers/vendor/Node are mounted read-only; database has no exposed host port or external application traffic. No production credential or database is used for testing.

## 16. Focused test results

Expanded Course regression: **43 tests / 296 assertions**, no failures/errors/skips, native MariaDB. Combined native Course + existing containment/supported/native suites + auth/settings: **193 tests / 2,273 assertions**, no failures/errors/skips. Four unchanged existing Course CMS/FAQ update regressions additionally pass natively, **4 tests / 21 assertions**. Raw commands, log output and JUnit files are under `results/`.

## 17. Full regression

Complete default and randomized regressions both pass: **2,210 tests / 22,031 assertions / 97 explicit skips / zero errors or failures**, fixed random seed `20261014`. Each run therefore executes 2,113 passing cases and skips 97. Complete regression includes existing CMS, FAQ, slug, auth/role and historical G03 tests. Historical regression explicitly sets containment false; new contained classes bootstrap true independently. Historical acceptance is preservation proof, not authorization to enable advanced media operations on Hostinger.

The exact skip sets match. The prior 93 skips remain 55 dedicated historical GE0G native-runtime cases, 35 dedicated native queue/readiness cases, and three original Hostinger native cases. Four new different-connection caller cases require MariaDB and skip only in the SQLite full lane; all four execute successfully in the native Course qualification, and the three original Hostinger native cases execute in the combined native lane. Existing dedicated historical runtime/readiness gates retain their original scope; no skipped assertion is claimed passed or changed to force acceptance. `skip-ledger.json` retains every class/case/reason. The queue architecture is unchanged.

Diagnostics retained: initial Boost search was denied by the sandbox and passed with network authorization; one reproduction loader used `base_path()` before application bootstrap and was corrected; initial native test processes overlapped and stalled, were stopped without qualifying their outputs, and the runner now serializes with a task-owned file lock; initial full Artisan run exhausted its child process's default 128 MB, so unchanged full regression runs directly through PHPUnit at the prior acceptance program's 512 MB. No failed diagnostic is deleted or relabelled passed.

The first targeted-native filter was split at regex pipes by WSL's default shell; the runner now uses direct `--exec` argument forwarding and the complete four-case run passes. First historical path/entry-delta diagnostics are also retained; the qualified checker verifies all 34,576 actual hashes, including external probes, and separately records the already-present report update. Neither diagnostic justifies changing an application assertion.

Pint `--dirty --format agent`, changed-file syntax and whitespace checks pass. Composer validate is strict/clean; audit reports no advisories or abandoned packages. No frontend source/dependency/build change.

## 18. P0/P1/P2 register

No open local implementation P0/P1/P2 is demonstrated in the completed qualification. The proven production missing-column defect remains an existing P1 **target schema prerequisite** until separately authorized migration/deployment. Its remedy is the already-present migration, not permission to change production in this task. Fresh-process retirement, cache rebuild and remaining prior target gates are not waived.

| Severity | Finding | Disposition |
|---|---|---|
| P0 | No demonstrated data loss or destructive media bypass | Native snapshots, actual FK rollback, shared/direct guards and full regression pass |
| P1 | Production schema drift (`fit_note`; pending history schema) | Root cause proven; existing migration corrects local reproduction; early schema guard protects new contained source; target remedy still separately authorized |
| P1 | No demonstrated caller-work commit/rollback violation | Same-PDO, nested/savepoint and different-connection native controls pass |
| P2 | Qualification runner/path/resource diagnostics | Original outputs retained; corrected complete runs pass; no application test assertion weakened |

## 19. Diff

Focused source changes: `app/Support/ReleaseContainment.php`, `app/Http/Controllers/Admin/CourseController.php`; new PHPUnit class `tests/Feature/CourseSelectiveContainmentTest.php`. No other CMS restoration, historical G03 implementation, deletion trait, queue topology, ContactMail, G09–G13, R4–R10, authentication implementation, dependency, migration source, production configuration, or frontend redesign change. Exact patch/stat and source equality evidence are sealed.

Committed diff: **3 files / 517 insertions / 0 deletions**; the new test class contributes 443 lines. `commit.diff`, `commit-stat.txt`, `commit-identity.json`, and `qualified-source-equality.json` retain the exact patch, scope and 615-path runtime/source comparison.

## 20. Local commit

Exactly one focused local implementation commit was created after all qualification gates passed:

- Commit: `25de7cccafc977cc021e1f780c50ec3d0928d2a3`
- Parent: `731fbfb950812ef0446c96071a5a939bf7e72ab2`
- Branch: `codex/course-faq-selective-containment`
- Subject: `Allow contained Course content updates and guard schema drift`
- Scope: exactly the three source/test files above; tracked/staged state clean after commit.

The commit gate verified exact parent/branch, staged paths, qualified source hashes, zero regression errors/failures and static/Composer results before committing; it verified parent and exact committed paths afterward. This requested report and ignored evidence remain separate review artifacts, following prior acceptance reports. No independent implementation review has begun.

## 21. Follow-up selective-containment matrix — audit only

| Feature | Text-only restoration feasibility | Media coupling | Recommended next phase |
|---|---|---|---|
| Blog update | Plausible ordinary SQL path | `resolveAssetUpdate`, unconditional guarded `afterAssetCommit`; course pivot/slug/publication time | Dedicated Blog predicate, locked text/pivot/history transaction and post-root cache tests |
| Category update | Plausible ordinary SQL path | Always `persistWithUploadedAssets` + guarded callback; derived Course category labels | Category-only path with descendant-name atomicity and unchanged-image proof |
| Teacher update | Plausible ordinary SQL path | Ordinary transaction still registers guarded asset callback; propagates instructor names | Preserve photo; qualify linked Course name updates and cache boundary |
| Notice update | Feasible only with publication semantics preserved | Advanced persistence under publication lock; image affects display_version and peer deactivation | Separate Notice phase retaining locks, versions, activation/schedule and concurrency tests |
| Testimonial update | Plausible ordinary SQL path | Advanced persistence and unconditional guarded callback; course association/name | Dedicated photo-preserving text/association boundary |
| Branding text/contact/CTA | Plausible catalogue-limited SQL path | Combined text/image upsert, guarded persistence and callback, permissions and broad cache invalidation | Separate text-only catalogue/permission audit and ordinary upsert path; all asset endpoints stay blocked |

These findings are source-based feasibility assessments, not qualification or authorization to restore those operations. No implementation was made for them.

## 22. Preservation / no production modification

Entry preservation records existing reports, accepted source and prior evidence. The 945-file entry comparison identifies only the two authorized source owners as changed. The complete historical hash check verifies **34,576 inputs**, including 18 external frozen probes, with no missing files or unexpected changes. The predeployment report was already newer than the prior review manifest and remains exact against this task's entry hash. Initial Windows/WSL path diagnostics are retained separately; the qualified checker maps absolute Windows probe paths correctly and verifies every content hash. All **615** source paths match the qualification runtime, comparing the unchanged database configuration underneath its documented SQLite-only fixture wrapper. Only new task-owned runtime containers/daemon are stopped after qualification, with their data retained. Original assets, history and old runtime data are retained. Production access consists only of authorized SSH file reads and metadata SELECT/SHOW queries; no request replay, migration, configuration, grant, cache/process action or business write occurred.

## 23. No push / merge / deploy

No push, merge, deployment, remote CI trigger or production modification. This local verdict cannot certify production restoration while it still runs the older source/schema.

## 24. Exact next action

After completed qualification and one local commit: request a fresh independent review of the exact commit, this report, production-source/schema evidence, regression logs and selective boundary. Stop implementation at that point. If review accepts it, separately authorized release work must apply the existing pending schema migrations and satisfy the prior fresh-process/cache/target gates before restored editing can serve production traffic.

## 25. Final verdict

**COURSE FAQ 500 FIXED AND SELECTIVE COURSE CONTAINMENT LOCALLY QUALIFIED — READY FOR FRESH INDEPENDENT REVIEW**

This verdict is local to `25de7cccafc977cc021e1f780c50ec3d0928d2a3`, its required existing migrations and the supported ordinary transaction boundary. Production still runs the older code/schema and has not been repaired or deployed by this task. Fresh independent review is the exact next action; target migration, transition and operational gates remain separate.
