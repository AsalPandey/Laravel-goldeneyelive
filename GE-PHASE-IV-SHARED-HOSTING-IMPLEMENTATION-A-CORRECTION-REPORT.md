# Phase IV shared-hosting Slice A correction report

Status: correction qualification complete; ready for a fresh independent exact-commit re-review. This is not independent acceptance.

## 1. Failed candidate and correction identity

Failed candidate and correction parent: `4a3444544f097f2ba1815744bcf605cfa5349325`. Its parent/original frozen baseline is `25de7cccafc977cc021e1f780c50ec3d0928d2a3`. The correction remains on `codex/phase-iv-course-native-ownership`. The finalized correction hash and exact parent are recorded in the completion message and local final-state ledger. This report belongs to that single correction commit; no push, merge or deployment is authorized.

## 2. Independent-review verdict

The preserved `GE-PHASE-IV-SHARED-HOSTING-IMPLEMENTATION-A-INDEPENDENT-REVIEW.md` failed the reviewed candidate. This correction does not modify that report or claim independent acceptance. Its next gate is a fresh independent review of the exact correction commit.

## 3. Four confirmed findings

| Finding | Priority | Confirmed defect |
|---|---|---|
| A-01 | P2 | Inverse FAQ membership and normal Admin parent/membership writes bypassed the qualified native receipt/root. |
| A-02 | P2 | Materialized Course/FAQ Pivot objects could reach ordinary writes beyond relation guards. |
| A-03 | P1 | Borrowed caller charset/session divergence was admitted and could diverge projection from canonical data. |
| A-04 | P1 | The actual Laravel `mariadb` driver skipped the participating-table InnoDB preflight. |

## 4. Preserved failing-before-fix regressions

All correction evidence is retained under `storage/app/ge-phase-iv-correction-20261016/`. First failures were run before correcting the production source in the frozen fixture:

- `portable-first-red.log`: 35 cases, 34 failed and 1 passed, 124 assertions. Inverse ownership/validation and Pivot writers exposed the defects; SQL/FK errors from an attempted unsupported Pivot write are retained as failures, not suppressed.
- `profile-baseline-v2.log/.xml/.json`: 7 cases, 5 failed and 2 passed, 34 assertions. Five changed session assumptions were admitted; the existing FK check and matching caller were controls.
- `engine-baseline-v3.log/.xml/.json`: 4 cases, 3 passed and 1 failed, 38 assertions. The actual MariaDB branch admitted MyISAM history.
- Original `profile-first-red` and `engine-first-red` fixture-fatal outputs remain retained. The helper initially collided with TestCase's `session()` method; it was renamed `sessionState()`. Engine v2 retains a mixed mysql/mariadb UUID-grammar FK setup error. The corrected fixture reapplies both new migrations under the tested driver. The legacy Latin1 MyISAM fixture only accommodates the pre-existing composite-index width.

The interrupted first portable/native-association attempts left empty JUnit files and no completed result. They are retained as `interrupted-portable.xml`, `interrupted-association.xml` and `interrupted-runs.json`; neither is counted as a test result. The resumed fixture rechecked 490 source/test files before restarting only unfinished groups. A final A-02 inheritance probe added four direct-model factory cases. `model-factory-first-red.log/.xml` records 4 errors / 12 assertions: the existing uniqueness constraint refused an ordinary Pivot INSERT after the model factory bypassed the relation factory. Both existing models now force the same approved Pivot only for course_faq while opted in. The four factory cases plus the read/Blog control pass after correction, 5 cases / 33 assertions (`model-factory-after.log/.xml`). No first-red artifact was overwritten. The previous review's separate counterexamples and historical evidence remain intact.

## 5. A-01: finite FAQ parent and membership correction

`CourseMutation` adds only three finite entry points: `saveFaq`, `syncFaqCourses`, and `deleteFaq`. They reuse the existing native boundary, immutable profile, receipt namespace/action/hash, exact-primary handling, commit/rollback/observer protocol and cache outbox. A private allowlist restricts FAQ parent fields. The parent FAQ and the complete inverse selection share one native root; each affected Course uses the existing forward `writeCourse` plan, keeping Course documents, references, heads and membership within that root.

Normal Admin FAQ create/update/delete routes call this path while opted in. Parent validation/sanitization remains in the existing request. New inactive assignments reject; already assigned inactive FAQs remain valid. New Course selection still requires an active Course; existing assignments can remain when the Course later becomes inactive. Omitted Admin selection retains its previous clear-selection meaning; explicit empty inverse selection clears membership. IDs are normalized and deduplicated. Stable form UUIDs support replay; legacy clients omitting a UUID retain per-request generated identities. Cache refresh runs after native completion and reports pending refresh truthfully.

Standalone FAQ model deletion also uses the finite deletion plan; `deleteOrFail` cannot open an unadmitted framework root first. Parent and membership failures roll back together. An existing outer Laravel transaction rejects without being disposed. This does not migrate the whole future FAQ content platform: ordinary non-membership FAQ visibility/content behavior otherwise remains in its existing scope.

## 6. A-02: Course/FAQ Pivot correction

Both `Course::faqs()` and `FAQ::courses()` explicitly use `ReadOnlyCourseFaqPivot`. Their existing model-level `newPivot` factories also force that class for course_faq while opted in, covering direct calls with omitted or deliberately replaced custom Pivot classes. Other pivot tables and default-OFF behavior delegate unchanged. `ManagedCourseRelations::getPivotClass/newPivot` enforce it even if a caller attempts to replace `using()`; inherited `newExistingPivot` and normal hydration use that factory. Course/FAQ pivot statement/query builders use the existing guarded base builder in both directions. Unsupported attach/detach/toggle/save/create and related writers reject before partial writes.

The Pivot rejects save, saveOrFail, saveOrIgnore, delete, deleteOrFail and model increment/decrement boundaries directly. Inherited update/updateQuietly/saveQuietly/updateOrFail/deleteQuietly route to those boundaries. In the installed Laravel 13.34.0 source, inherited model `forceDelete` delegates to the guarded `delete`; builder `forceDelete` and direct Eloquent/base-query writes terminate in `ManagedCourseBuilder` / `ManagedCourseQueryBuilder`. No model-event observer supplies the safety boundary. Normal hydration, eager reads, pivot attributes, withPivot, count, exists, find, first and pluck remain functional. Blog pivots use their unchanged ordinary relations and remain writable.

## 7. Approved new class rationale

The user specifically approved the single new application class `app/Support/ReadOnlyCourseFaqPivot.php` after the correction stop condition was raised. A writable materialized Pivot is a distinct object-level boundary that relation and query guards alone cannot intercept. This class preserves Laravel's required Pivot hydration instead of disabling pivot factories. It is specific to Course/FAQ and reuses existing builders; no generic read-only Pivot framework or second new application class was introduced.

## 8. A-03: borrowed caller qualification

`SharedHostingConnectionProfile` checks the actual selected database, FK enforcement, client/connection/results character sets, connection collation, exact normalized SQL-mode set, UTC session timezone and READ COMMITTED isolation before enrollment/root begin. Native profile identity now includes its fixed session setup. Accepted `utf8`/`utf8mb3` aliases normalize for comparison. The installed server brand selects the MariaDB/MySQL isolation-variable name. Existing runtime/client/prepare/driver/database checks remain in place.

Qualification only reads caller state. A mismatch throws without repairing the borrowed connection. The reproduced corruption claim remains limited to the original charset divergence; additional checks enforce existing finite-profile assumptions without inventing further corruption claims. A matching UTF-8 caller proves the same Nepali name in projection, canonical document, receipt result and public Course readback. Existing wrong-profile/database controls remain covered. The preserved independent probe for an actual second MySQL database is also rerun unchanged and passes 1 case / 9 assertions (`database-control-result.json`, `database-control.log/.xml`): enrollment/child preflight reject the wrong writer/database while the original root remains usable.

## 9. A-04: mysql and mariadb engine enforcement

The existing authority migration applies the same participating-table InnoDB check to both actual driver names, `mysql` and `mariadb`, before adding authority columns. Missing/non-InnoDB participants reject with the existing controlled message. No table engine is automatically converted. Accepted InnoDB controls exercise late Course mutation failure, history/receipt rollback and migration down/up under each driver.

## 10. Exact correction files

1. `app/Http/Controllers/Admin/FAQController.php`
2. `app/Http/Requests/Admin/FAQRequest.php`
3. `app/Models/Course.php`
4. `app/Models/FAQ.php`
5. `app/Services/CourseMutation.php`
6. `app/Support/ManagedCourseRelations.php`
7. `app/Support/ReadOnlyCourseFaqPivot.php` (only new application class)
8. `app/Support/SharedHostingConnectionProfile.php`
9. `database/migrations/2026_10_15_010731_add_managed_document_authority_to_courses.php`
10. `resources/views/admin/faq/create.blade.php`
11. `resources/views/admin/faq/edit.blade.php`
12. `resources/views/admin/faq/index.blade.php`
13. `tests/Feature/SharedHostingCourseCorrectionTest.php` (new)
14. `tests/Feature/SharedHostingCourseCorrectionNativeTest.php` (new)
15. `tests/Unit/SharedHostingSourceContractTest.php`
16. `GE-PHASE-IV-SHARED-HOSTING-IMPLEMENTATION-A-CORRECTION-REPORT.md`

The source-contract adjustment recognizes the three closed finite FAQ APIs; existing prohibitions remain enforced. Existing historical tests were not changed.

## 11. Focused correction results

Windows PHP 8.4.20: expanded portable correction run passes 66 cases / 288 assertions / zero skips (`portable-expanded.log/.xml`). A subsequently added omitted-selection assertion in the Admin aggregate case passes individually, 1 case / 19 assertions (`portable-omission.log/.xml`); the final native/full runs use that final test version.

Native PHP 8.4.26, mysqlnd 8.4.26, MariaDB 11.8.9: caller profile group passes 7 cases / 53 assertions, and engine matrix passes 4 cases / 38 assertions, zero failures/errors/skips. Commands, environment, durations, logs and JUnit are in `profile-result.json`, `engine-result.json` and corresponding log/xml files. Base native association result before the final direct-model factory extension: 66 passed / 424 assertions / zero failures, errors or skips (`association-result.json`, `association.log`, `association.xml`). The base focused native correction results are 77 passed / 515 assertions, with no skips. The final direct-model factory/read/Blog supplement passes 5 cases / 43 assertions / zero failures, errors or skips (`factory-control-result.json`, `factory-control.log/.xml`). The five executions add four new factory cases and repeat the strengthened read/Blog case. The combined focused native runs therefore contain 82 executions covering 81 distinct correction cases; their group assertion totals are reported separately to avoid hiding the repeated read case. The affected native Course group is rerun after this extension; its earlier passing output is preserved separately. The final portable correction class contains 70 cases; the native-only correction class contains 11.

## 12. Portable Slice A evidence

Fresh equivalent portable group: 76 passed / 721 assertions / zero failures, errors or skips, exit 0 (`portable-result.json`, `portable.log`, `portable.xml`). This includes boundary/GC, connection profile, source contract, media lifecycle, Course adapters/HTTP/mutations/historical outcomes, fatal bootstrap/process controls and schema/migration tests. The additional 12 assertions versus the reviewed 709 come from the three explicitly admitted finite FAQ API signatures. New correction tests are reported separately, not substituted for this group.

## 13. Native fault evidence

Fresh native fault group: 16 passed / 634 assertions / zero failures, errors or skips, exit 0 (`fault-result.json`, `fault.log/.xml`). The subsequent model-factory override does not change this transport/native SQL protocol; affected factory/reading behavior receives the separate final native supplement and Course rerun. The private fault fixture uses the same owned schema and native runtime, server instrumentation enabled with application PFS reads denied. Its network-namespace proxy injects transport faults without production access. Tests cover exact primary identity, begin/SQL/rollback/commit/observer faults, delayed commit, finalizers and peer cleanup.

## 14. Native Course evidence

Final-source native Course run: 29 passed / 474 assertions / zero failures, errors or skips, exit 0 (`course-result.json`, `course.log/.xml`). This reruns existing adapters, HTTP/frontend, mutations and source contracts after the final direct-model factory fix. The preceding 29-pass run is retained in `course-before-model-factory*`; it is not substituted for this final-source result.

## 15. Historical Course outcomes

Fresh native historical result: 16 passed / 210 assertions / zero failures, errors or skips, exit 0 (`historical-result.json`, `historical.log/.xml`). The existing 16-case success/failure/caller commit/rollback outcome matrix remains unchanged. G03 durable reference/exact bytes, RV29 shared/later reference veto, RV30 owner/history/pivot atomicity and foreign-root preservation, and RV17 physical error/commit/disposal outcomes remain mapped to the combined fault/media/historical evidence. Historical failures are preserved and are not relabeled successful by this correction.

## 16. Migration qualification

The four focused native engine cases freshly pass on MariaDB 11.8.9 using both actual Laravel connection drivers (this is not an actual MySQL-server certificate): accepted InnoDB and rejected MyISAM for both Laravel drivers; rejected admission precedes authority columns. Each accepted case exercises authority migration down/up after late failure. Portable and native Course schema tests additionally cover migration behavior. Only the disposable owned schema is migrated; no production migration or automatic engine conversion occurred.

## 17. Frontend synchronization

FAQ forms retain their existing UI and supported functionality; their only view change is a conditional hidden mutation UUID. The native Course HTTP group verifies actual Admin changes and public readback/media synchronization. The matching-caller Unicode case also exercises public rendering. No CSS, Tailwind, layout, artwork or Blog frontend redesign was performed. Fresh native Course HTTP/frontend coverage is green within the final 29-case / 474-assertion group, and the final native factory/read/Blog supplement is 5 passed / 43 assertions.

## 18. Full-suite result and skips

The first and only full-suite run passes: **2,383 total; 2,259 passed; 124 skipped; 23,177 assertions; zero failures/errors**, exit 0. PHPUnit time: 23:57.695. Exact command, environment, duration and JUnit totals are in `full-result.json`, `full.log` and `full.xml`; independently parsed individual outcomes and skip classes are in `junit-ledger.json`.

The current portable correction class contributes 70 passing cases / 314 assertions in this run. The new native-only correction class contributes 11 skips here and has all 11 cases passing in its native groups. Relative to the previous 2,302-case suite, 81 cases were added, passes increase by 70 and skips increase by 11. The assertion increase is exactly 329: 314 from the new portable correction cases, 12 from the three finite API signatures, and 3 from the unchanged editor-absence inventory automatically scanning the three new PHP files (`full-assertion-delta.json`). No historical test was removed or edited to change that inventory.

| Explicit gate | Skipped cases |
|---|---:|
| Original GE0G native MySQL qualification families, including the independent reconnect/savepoint control | 55 |
| Course selective containment, engine qualification and Hostinger native controls | 11 |
| Queue qualification families requiring their dedicated database/topology lane | 31 |
| SharedHostingNativeFault private transport fixture | 16 |
| New SharedHostingCourseCorrectionNative owned MariaDB fixture | 11 |
| Total | 124 |

Skips are not passes. The 16 transport cases and 11 new native-only cases are separately green in the owned native lane. Other deferred native/queue/target gates retain their prerequisites; this report does not certify them from a SQLite skip. The per-command `GOLDENEYE_RELEASE_CONTAINMENT=false` override applies only to the disposable full-suite process. No project/production configuration changes. Intentional rollback/logger diagnostics from fault tests remain in the raw output. There is no full-suite failure or second full-suite run to hide.

## 19. Static and formatting verification

Final Pint (`php vendor/bin/pint --dirty --format agent`) passes with no changes (`pint-final.log`). Syntax passes for all 15 changed/new PHP/Blade files (`php-syntax-final.json`); `git diff --check` passes. The independent file inventory verifies 490/490 executable/test source files against the final fixture with no unexpected application extras (`source-parity.json`). The isolated SQLite configuration overlay preserves the unmodified candidate config separately; package/runtime dependencies remain the qualified pinned snapshot. Source-contract tests are freshly green in the portable/native/full groups. Composer validation passes.

## 20. Preservation

Fresh hash comparison passes all 25 protected assets and 18 historical probes against their retained Expected hashes. Composer/npm manifests and lockfiles have no correction diff. The Composer lock blob remains `103967ffdad35a77a8d7922cb901a4695649dbc0`. Historical G03/RV29/RV30/RV17 evidence, original reports, unrelated untracked artwork, first failures and original independent review are preserved. No historical test was deleted. Final source parity is 490/490. Actual CLI configuration remains Course=false / containment=true (`course-flag-final.log`, `containment-flag-final.log`). The independent review remains byte-identical at SHA256 `A4C5C8F173964FE1611806D8B2387DA81E7E0240818DE75DDCB057F6C7DC5492`. All five task-owned containers, the namespace fault proxy, the private daemon and the verified hidden keeper are stopped. Logs, source snapshots, images and database data are retained; unrelated runtimes were not touched (`final-runtime-cleanup.json`, `keeper-cleanup.json`). Final commit metadata is recorded in the local final-state ledger.

## 21. Complexity and authorization review

| Question | Answer |
|---|---|
| New tables? | No. |
| New subsystem/service architecture? | No; finite operations extend the existing CourseMutation only. |
| New application class beyond the specifically approved Pivot? | No. |
| Supported FAQ forms removed? | No. |
| Whole future FAQ content migration? | No. |
| Blog Slice B started? | No. |
| Media architecture redesigned? | No. |
| Caller composition rewritten? | No; qualification is hardened. |
| New dependency/production infrastructure? | No. |

Arbitrary uncooperative PHP/raw facade SQL remains outside the accepted maintained S2 capability inventory; the correction does not claim a generic process sandbox. No new generic callback executor, transaction architecture or Pivot framework is introduced.

## 22. Composer security gate

The final post-runtime `composer audit --locked --format=json` with network access exits 1 (`composer-audit-final.json`) and reports the same two advisories: symfony/http-foundation v8.0.13, CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4, and symfony/yaml v8.0.12 (packages-dev), CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z. No new advisory appears relative to the preserved review audit and the lockfile is unchanged. Classification remains **PRE-PRODUCTION SECURITY GATE**; the application is not security-clean. The initial network-restricted audit failure (exit 100) is also preserved. No dependency update was performed. `composer validate --no-check-publish` passes.

## 23. Target gates and containment

Local owned-fixture qualification does not certify Hostinger. Actual target PHP 8.4/mysqlnd/PDO behavior, finite session/charset/collation, participating engines/FKs/schema and account capabilities, filesystem/media routing, process/shutdown/GC behavior and deployment/cutover controls still require the target qualification already specified in the accepted design. Deferred PFS/queue/legacy native lanes retain their own prerequisites; SQLite suite skips do not certify them. Whole mixed maintenance/baseline command migration also remains deferred, including course-faq:apply-deployment-data, baseline publication and copy normalization; those command families are not certified with Course enabled by this correction.

Project defaults remain `GOLDENEYE_PHASE_IV_COURSES=false` and `GOLDENEYE_RELEASE_CONTAINMENT=true`. No production activation, containment disabling, deployment, push, merge, cutover or Slice B work occurred.

## 24. Exact next action and verdict

The four narrow corrections and required local qualification are complete. The result is one local correction commit containing this report and the 16-file manifest. Its exact hash and parent are recorded in the final-state ledger and completion message. The next action is a fresh independent re-review of that exact commit. No Slice B, push, merge, deployment, production migration, feature activation, containment disabling or Hostinger cutover is authorized by this result.

**PHASE IV SHARED-HOSTING IMPLEMENTATION SLICE A CORRECTION COMPLETE — READY FOR FRESH INDEPENDENT RE-REVIEW**
