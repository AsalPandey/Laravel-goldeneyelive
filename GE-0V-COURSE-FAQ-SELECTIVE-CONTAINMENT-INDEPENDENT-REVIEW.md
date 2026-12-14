# Course FAQ / selective Course containment — independent review

Review completed on 2026-10-14. Scope: the frozen Course correction only.

## 1. Exact candidate and parent

- Candidate: `25de7cccafc977cc021e1f780c50ec3d0928d2a3`.
- Parent: `731fbfb950812ef0446c96071a5a939bf7e72ab2`.
- Branch: `codex/course-faq-selective-containment`.
- Subject: `Allow contained Course content updates and guard schema drift`.
- Exact commit scope: three files, 517 insertions, zero deletions.
- Tracked and staged state was clean at entry and at final independent checks. Existing untracked reports/assets were preserved.

Identity was checked before review; no mismatch occurred. Final identity and the independently collected patch are retained in the reviewer evidence directory.

## 2. Independence and evidence ownership

This reviewer did not implement the candidate and received no implementation conversation history. The implementation report and historical results were treated as claims. All acceptance results below were produced by this reviewer against the frozen source in a newly provisioned runtime.

The Laravel and Fortify skills were read. The Laravel skill requires a subagent to read its rule files; that helper read rules only, without inspecting candidate source, running tests, editing files, or contributing findings. The reviewer owned the technical investigation, probes, adjudication and this report. The implementer/coordinator did not write the review or determine its verdict. The pre-delegation `coordinator-identity.json` is coordinator input, excluded from the reviewer evidence manifest and from acceptance proof.

New evidence namespace: [independent evidence](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014>). New runtime/data root: `/var/tmp/ge0v-course-faq-independent-20261014`. Historical image layers, vendor and Node inputs were reused read-only; historical executing authority, credentials, database contents and test results were not reused as fresh proof. Probes live in ignored evidence and isolated fixture copies. Candidate source, existing tests, migration source, dependencies and implementation evidence were not edited.

## 3. Every changed line and scope

All added lines in the exact patch were manually reviewed, including all 443 lines of the new test class.

| File | Added lines | Review conclusion |
|---|---:|---|
| `app/Support/ReleaseContainment.php` | 39 | One resource-update exception; strict input/file/path predicate; same predicate protects direct controller calls |
| `app/Http/Controllers/Admin/CourseController.php` | 35 | Schema checks, photo-preserving ordinary SQL transaction, optional FAQ sync, related writes and root-commit cache invalidation |
| `tests/Feature/CourseSelectiveContainmentTest.php` | 443 | Positive/negative native cases, snapshots, real FK rejection, ordinary caller transaction controls and missing-schema cases; boot flag restoration reviewed |

The original advanced update path remains below the new contained branch. No changes were found in media transaction owners, G03, queue code/configuration, authentication, migrations, dependency manifests/lock, routes, other CMS controllers or frontend source. Installed Laravel transaction/savepoint and connection-switching code was inspected. A fresh Boost documentation search was performed; its mixed-version search results were not treated as a substitute for installed Laravel 13.34.0 source and executable MariaDB evidence.

## 4. Production root-cause adjudication

**ROOT CAUSE PROVEN for the three observed production Course update exceptions.** The sanitized capture reports deployed identity `f415571068eab9b97448707798310291eff2c0ef` and failures at `2026-10-13 08:12:34`, `08:12:41` and `08:18:01`. Each has SQLSTATE `42S22`, driver `1054`, and `Unknown column 'fit_note' in 'SET'`.

The captured stack reaches Eloquent Course persistence at deployed controller line 161, within the transaction at line 160. Captured source places FAQ sync after that save. Captured column metadata lacks `courses.fit_note`; the migration ledger lacks `2026_09_24_200200_add_fit_note_to_courses_table`, although that migration exists in captured source. The request accepts `fit_note` and the model permits it. These observations establish source/schema drift causing the observed Course SQL failures before FAQ synchronization.

Content hashes embedded in the capture were independently verified for all five captured PHP sources. Exported derivative files differ in byte hashes because of Windows newline conversion, but their normalized content equals the hash-verified capture. Reviewer reproduction fixtures were generated directly from the verified captured content, rather than trusting those derivative byte hashes.

The redacted exceptions do not establish original FAQ selections, submitted values or upload activity. The fresh blank-field reproduction below tests the requested scenario; it does not invent original request bindings. No claim is made about every unobserved Course 500. Any unobserved/unknown cause remains **ROOT CAUSE NOT PROVEN**.

Evidence: [production adjudication](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014/production-adjudication.json>).

## 5. Fresh deployed-behavior reproduction

The reviewer independently derived captured controller, request and Course model fixtures, adapting class/import names to avoid collisions and pinning the renamed model to `courses`. No persistence or validation behavior was rewritten. Factories supplied synthetic Course/FAQ/related rows. The existing fit-note migration's `down()` supplied a schema without the column. The request used the post-middleware value of a submitted blank `fit_note` (`null`) and a changed, valid active FAQ selection. Captured request rules were actually validated successfully.

On the new MariaDB 11.8.9 account, the deployed controller produced `42S22 / 1054` on an `update courses ... fit_note ...` statement. A pre-execution recorder observed **zero pivot write attempts**. Course and pivot snapshots remained exact, and the root transaction depth returned to zero. The expected red's SQL/error/pivot evidence was retained inside the reproduction test; it was not discarded or relabelled as a successful old-schema update.

Fresh result: `native-production-reproduction`, 1 test / 13 assertions. [Retained expected red and remedy](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014/runtime-evidence/production-reproduction.json>).

## 6. Migration-remedy verification

After the expected failure, only the unchanged existing fit-note migration's `up()` was applied to that isolated fixture. The same validated request and captured deployed update then returned 302, persisted the changed Course name, stored a null fit note and synchronized the changed FAQ selection. This independently proves the existing migration remedies the reproduced missing-column failure. No migration source was edited; no production migration was run.

The candidate additionally requires the existing `slug_redirects` schema. Applying the fit-note migration alone to production is not a claim that every candidate deployment prerequisite has been satisfied.

## 7. Selective update boundary

The only newly restored resource-containment operation is Course `update` through PUT/PATCH. Course store and destroy still return 503. Other previously contained CMS/media operations remain contained. Existing unrelated supported actions were not redefined by this patch.

Middleware rejects prohibited input before validation/controller mutation; the controller repeats the predicate for direct calls. The permitted branch never enters the advanced upload persistence owner, media callbacks or `UploadTransactionSafety`. Native tests verify both PUT and PATCH, direct-call rejection, store/delete containment, Staff denial and unauthenticated denial.

## 8. Allowed content and FAQ operations

Fresh native verification covers the following matrix. These remain full validated form updates; this correction does not introduce an arbitrary partial-payload API.

| Operation | Result / proof |
|---|---|
| Name, price, duration, capacity, description and course outline | Persisted expected values; linked inquiry/testimonial names remained consistent |
| `fit_note`, badge, metadata and AEO fields | Persisted expected values on ready schema |
| Status, featured flag and display order | Persisted expected values |
| Category and teacher relationships | IDs and derived category/slug/instructor labels matched selected records |
| One/multiple/string-ID FAQ selections; add, replace and remove | Expected pivot IDs persisted; FAQ records remained present |
| Omitted FAQ input and marker | Existing assignments preserved |
| Explicit empty/null FAQ input | Assignments cleared |
| Browser form marker with all boxes unchecked | `faqs_present=1` with omitted checkbox array cleared assignments |
| Existing exact `photo_path`, or omitted path | Existing media preserved |

The browser case was exercised through Laravel's HTTP kernel with browser-form input semantics, alongside source inspection of the existing hidden marker and checkbox form. It was not an interactive browser-click session. Course, FAQ, history and related writes share the owner's ordinary Laravel/MariaDB transaction; failure probes below verify atomicity.

## 9. Media rejection before all effects

Eleven native media challenges cover valid image upload, non-image file, partial/invalid upload, nested file, replacement/removal flags, alternate or blank path, direct photo input and unknown asset operations. Every request mixed changed Course/slug/FAQ content with the prohibited media input and returned controlled 503.

The reviewer strengthened these cases with pre-SQL recording and traps at upload handling, advanced persistence, asset after-commit registration, cleanup, compensation and safety resolution. All cases showed zero attempted Course/pivot/history/related business SQL and zero transaction starts; snapshots and file hashes/counts remained exact. No movement, callback, cleanup, compensation, attempt or receipt enrollment occurred. Falsy unknown flags, null unknown asset input, malformed paths and nonempty direct-photo arrays were also rejected without partial saves.

Fresh evidence: `native-media-transient-probes`, 11 tests / 66 assertions, plus the frozen selective suite and malformed-input reviewer cases. No assertion was weakened.

## 10. Existing media and stale/concurrent requests

Permitted text/FAQ cases preserve the exact stored media reference, exact file bytes/hash and file count. A reviewer controller with failing asset entrypoint overrides and a failing safety-resolution binding successfully handled a permitted PATCH, proving those entrypoints were never reached.

Two additional native challenges establish stale/concurrent behavior:

- A submitted earlier form path differs from the current database path: 503 occurs before transaction; current rows/files remain exact.
- Another PDO changes the media reference after the guards but before the Course row lock: the content/FAQ update succeeds while preserving the newer database reference and both files' exact hashes. The stale form value is never assigned back to the locked row.

The source removes both `photo` and `photo_path` from persistence data and reads the current row under lock. This is the preservation mechanism, supported by the fresh probes rather than by a stale pre-lock model snapshot.

## 11. FAQ validation and pivot integrity

Native cases cover one/multiple/string/integer IDs, duplicates, nonexistent IDs, malformed objects and strings, inactive FAQs, null, empty, omission and browser presence-marker behavior. Invalid values reject with validation errors before partial save. An inactive already-assigned FAQ may be retained; an unassigned inactive FAQ is rejected. Detaching assignments does not delete FAQ records.

Captured production metadata retains the compound pivot primary key, unsigned identifiers and foreign keys to Course and FAQ tables. The candidate changes no pivot migration or constraint. A real native FK rejection after a selected FAQ is deleted inside the child operation raises `23000`; rollback restores Course, original pivot/history/related state and the deleted FAQ. Constraints were not disabled to make updates pass.

## 12. Atomicity after actual SQL

The frozen tests and independent probes inject exceptions **after actual SQL** at each required stage: Course update, slug-history insertion and reversion deletion, pivot detach and insertion/attach, related inquiry update and related testimonial update. Each exception is retained as the same injected exception, and all Course/FAQ/history/related snapshots roll back completely. File hashes/counts remain exact. Standalone transaction depth returns to zero.

The real FK failure supplies an additional database-enforced failure path. These results prove atomicity of the permitted child operation under the supported ordinary transaction boundary.

## 13. Caller-owned transaction safety

Native verification covers standalone root, same-PDO caller root, nested/savepoint caller, child SQL failure, and different-connection/PDO caller roots. Caller PDO identity, transaction depth and pending unrelated sentinel work remain under caller control. Independent observer PDOs see pending work as non-durable. Caller rollback restores Course/FAQ state and discards callbacks; caller commit persists its unrelated sentinel and invokes cache invalidation at the root boundary. A failed child rolls back its savepoint without discarding the caller's unrelated pending work. A different-connection caller remains untouched across successful content updates and rejected media requests, with both final commit and rollback tested.

This is ordinary Laravel/InnoDB transaction/savepoint evidence. It does **not** certify historical G03 equivalence through arbitrary native-root replacement, reconnect, implicit DDL commits or destructive callback reentrancy.

## 14. Slug behavior

Native cases verify canonical slug changes, ordinary history insertion, reversion, canonical and other-owner historical conflict rejection, FAQ synchronization in the same transaction, and atomic related names. The service uses supported ORM/query SQL on the temporary owner connection; installed connection switching restores the previous default in `finally`.

Course destructive deletion remains blocked after a successful slug change. `HasSlugRedirects` and its destructive delete guards are unchanged. Independent history insertion/deletion faults restore all rows. Missing history schema is separately challenged below.

## 15. Schema readiness and exception propagation

Missing `fit_note` produces controlled 503 with exact state preservation and zero transaction starts; the existing migration restores updates in the fixture. Missing `slug_redirects` produces 503 before any transaction or business SQL, with Course, pivot and related rows unchanged.

An independent pre-execution database fault during schema inspection propagates the original `QueryException`; it is not caught, ignored or converted into a successful update. The checks protect the two explicit prerequisites and do not claim to explain or conceal other database errors.

## 16. MariaDB / no-PFS authority

Fresh runtime: PHP 8.4.26, PDO MySQL, MariaDB `11.8.9-MariaDB-ubu2404`, Laravel 13.34.0 and PHPUnit 12.5.19. Actual application grants are USAGE globally and privileges only on the newly created task schema. Performance Schema is enabled; reads of `threads`, `events_transactions_current`, `setup_instruments` and `setup_consumers` all genuinely fail with `42000 / 1142` using the application credential. Foreign keys are enabled and isolation is READ-COMMITTED.

The database has no host port and network mode `none`; native PHP shares only that database container's namespace. Full-suite PHP has no external network. Privileged initialization/diagnostics were not used as application authority. Documentation and Composer network-only processes had read-only source/vendor mounts and no application database credentials.

Evidence: [actual authority](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014/native-authority.json>) and [container isolation](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014/container-isolation.json>). All 122 installed package versions and source/dist references match the frozen lock.

## 17. Fresh regression matrix and first reds

Each qualified native row below has zero failures/errors/skips. Counts overlap where the broader regression includes the selective suite; they are not added into a fictitious unique-test total.

| Fresh run | Tests | Assertions | Skips | Result |
|---|---:|---:|---:|---|
| Native frozen Course selective | 43 | 296 | 0 | Pass |
| Independent rollback/stale/media/readiness/malformed probes | 15 | 46 | 0 | Pass |
| Independent transient media SQL/callback probes | 11 | 66 | 0 | Pass |
| Independent historical-slug/schema probes | 2 | 8 | 0 | Pass |
| Captured deployed expected-red + migration remedy | 1 | 13 | 0 | Pass, expected failure retained |
| Native contained/supported/queue/auth/settings | 193 | 2,273 | 0 | Pass |
| Four unchanged existing Course CMS/FAQ cases | 4 | 21 | 0 | Pass |
| Native queue/readiness, intended suite default | 172 | 1,025 | 0 | Pass |
| Native engine/delivery readiness | 39 | 166 | 0 | Pass |
| Complete default suite | 2,210 | 22,031 | 97 | Pass, zero errors/failures |
| Complete randomized suite, seed `20261014` | 2,210 | 22,031 | 97 | Pass, zero errors/failures |

Each full run executes 2,113 passing cases and explicitly skips 97. The exact skipped case sets match. Distribution: 55 dedicated historical GE0G native-runtime cases, 35 database-gated queue/readiness cases, three Hostinger native cases and four new different-PDO Course cases. The latter four and three Hostinger cases execute successfully in the fresh native contained lane; database-gated queue/readiness classes execute in the fresh native lanes. The 55 historical native cases are not claimed passed by this no-PFS review. The complete suites cover relevant existing Course CMS, FAQ, slug, containment, auth/admin and non-native historical regressions. Historical tests explicitly run with containment false; contained classes bootstrap true independently.

The first expanded native queue/readiness run is retained as **172 tests / 1,025 assertions / one failure**. Its unchanged `test_sync_does_not_require_worker_capability` expected `queue.default=sync`; the native worker fixture exported `QUEUE_CONNECTION=database`, which overrode PHPUnit's non-forced sync declaration. Before rerunning, both effective contexts were independently captured. The qualified rerun changes only the per-command environment to the existing suite's intended sync default. Actual database workers remain separately tested in the native contained lane. This runner root cause is proven; no source or assertion was changed. The first red log/JUnit remains alongside the qualified run.

Other retained execution diagnostics include the initial sandbox WSL denial, preparation/path/enumeration problems, derivative newline mismatch and the usage-limit approval-review interruption. The latter prevented the requested summary/final-check action from executing; continuation recovered completed results without repeating qualification. No unexplained failure was rerun into green.

Changed-file syntax, committed whitespace, explicit three-file Pint formatting on disposable copies, and required `Pint --dirty --format agent` on an exact disposable source copy pass. Formatting comparison confirms unchanged content after newline normalization. Composer strict validation passes; the fresh audit has no advisories or abandoned packages. No dependency install/update occurred. Full runs used unchanged PHPUnit with a 512 MB process limit, avoiding Artisan child-process memory limitations.

Evidence: [fresh JUnit summary](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014/test-summary.json>), [exact skip ledger](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014/skip-ledger.json>) and [queue context proof](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014/queue-context-proof.json>). Raw commands, logs and JUnit files are retained in the evidence results directory.

## 18. Production migration prerequisite and product direction

The correction does **not** repair current production while it remains on the old source/schema. The observed Course FAQ defect remains live on that stated old source/schema until separately authorized deployment/migration. Existing pending fit-note and slug-history schema prerequisites must be satisfied for the contained candidate; existing fresh-process/cache/target gates are not waived. No claim of live production restoration is made from these local tests.

This is a temporary Course boundary, not the final full-functionality shared-hosting architecture. Blog, Category, Teacher, Testimonial, Notice, Branding and media operations are not restored by this candidate. The owner still requires eventual **full CMS functionality without permanent containment 503 compromises**. Acceptance here neither changes that direction nor authorizes another restoration phase.

## 19. P0 / P1 / P2 register

| Severity | Finding | Disposition |
|---|---|---|
| P0 | No demonstrated destructive bypass or data-loss defect caused by this correction | No unresolved demonstrated P0 |
| P1 | Production missing `fit_note` and candidate schema prerequisites | Existing target prerequisite remains open until separately authorized migration/deployment; reproduced and guarded locally |
| P1 | No demonstrated child operation committing/rolling back unrelated caller work | Ordinary same-PDO/savepoint/different-PDO challenges pass; G03 equivalence not claimed |
| P2 | One native queue runner default mismatch | First red retained, cause proven independently, intended-default unchanged rerun passes; no candidate correctness/integrity blocker |
| P2 | Preparation/newline/documentation/runtime interruption diagnostics | Retained and explained; no application assertion weakened or source repaired |

No unresolved P1 caused by the correction and no demonstrated P2 correctness/integrity blocker was found. This is not a claim of zero bugs. Unobserved causes remain **ROOT CAUSE NOT PROVEN**.

## 20. Preservation and runtime seal

Independent entry and final comparisons verify **34,876 protected inputs** with no missing or changed file: tracked source, root reports, historical manifest inputs including external probes, current implementation/prior-review/resumed evidence and public assets. This preservation was reconfirmed after the usage-limit interruption. All **615 tracked paths** match the executing runtime copy; the isolated SQLite wrapper is compared through its unchanged original database configuration, while MySQL configuration remains original. Final candidate/parent/branch and tracked/staged cleanliness were independently reconfirmed.

Only new reviewer containers `ir-course-full-php`, `ir-course-native-php` and `ir-course-mariadb` were stopped. Docker inspection verified all three stopped; the daemon PID was validated against the exact new data root before stopping it. Data, fixture copies and evidence are retained. No historical runtime or production stop action was issued. Private fresh credentials remain outside public evidence. The evidence manifest excludes coordinator-origin identity input.

Evidence: [preservation](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014/final-preservation.json>), [runtime source equality](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014/runtime-source-equality.json>) and [service seal](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge0v-course-faq-independent-20261014/runtime-seal.json>).

## 21. No production change

This reviewer made no production connection or request replay. Production investigation used existing sanitized read-only captures. No production migration, business write, file/configuration/grant/cache/process change occurred. All mutation/failure/migration probes used new synthetic isolated data only.

## 22. No reviewer fixes, push, merge, deploy or GE-0V

No candidate fix, commit, push, merge, deployment, remote CI trigger or GE-0V start occurred. This requested report and ignored reviewer-owned evidence are the review artifacts. Existing source/tests/migrations/dependencies and implementation evidence remain preserved.

## 23. Exact next action

Return this independent review to the owner and keep `25de7cccafc977cc021e1f780c50ec3d0928d2a3` frozen. Any release/migration must be separately authorized and must satisfy the existing pending schema and operational gates before production restoration can be claimed. Do not start GE-0V, push, merge or deploy on the strength of this report alone. Further CMS restoration belongs to separately authorized work consistent with the owner's full-functionality requirement.

## 24. Final verdict

**COURSE FAQ / SELECTIVE COURSE CORRECTION INDEPENDENT REVIEW PASSED — CANDIDATE FROZEN AT 25de7cc**

Acceptance is limited to the reviewed Course content/FAQ path, ready schema and supported ordinary transaction boundary. Production remediation and eventual full CMS functionality remain outstanding separate work.
