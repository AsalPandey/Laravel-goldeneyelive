# Phase IV shared-hosting Slice B targeted correction — B-01 and B-02

17 October 2026, Asia/Katmandu. Local correction and qualification only. This report does not provide fresh independent acceptance or production qualification.

## 1. Exact baseline and correction identity

Starting HEAD and required correction parent: `c065285558e0df64152dc1be15acf4dca8232bc1`. Its sole parent is the frozen accepted Slice A checkpoint, `b9be002a65fdd3f1832e9c75d727a4137d75e18a`. The existing branch is `codex/phase-iv-blog-native-ownership`. The tracked/staged working tree was initially clean; 724 existing nonignored files, including the independent FAIL report and unrelated artwork/reports, were inventoried before changes.

The authorized scope is exactly B-01 and B-02 plus maintained regressions and this requested report. The Slice B implementation and independent FAIL reports, Slice A correction independent PASS report, and accepted OWN/REF/S2 contracts were read. Original evidence remains unchanged. The Laravel best-practices skill was applied; its required delegated reader read rules only. Installed Boost `search-docs` successfully returned version-specific Laravel 13 locking/date documentation before application changes; exact invocation/response are retained.

Evidence directory **E**: `storage/app/phase-iv-b-correction-20261017/`. The correction is contained in one narrow commit with the exact starting HEAD above as sole parent. The final full commit hash is recorded in the delivery and `E/final-state.json`; this report is included in that commit and cannot contain its own hash.

Course OFF, Blog OFF and global release containment ON remain the application defaults. Test opt-ins and the full suite's compatibility override are confined to disposable processes.

## 2. Independent FAIL findings

- **B-01 / P1:** supported inverse `Course::blogs()->sync/syncOrFail` derived a complete Blog membership before locking that Blog. A concurrent forward commit could be silently overwritten even though both commands completed receipts.
- **B-02 / P2:** the native writer explicitly used UTC, while normal Laravel readers inherited a non-UTC server default. An immediate native publication could have a valid public snapshot and completed receipt yet return 404 and disappear from the list/sitemap.

The original independent report remains a FAIL report. This correction does not rewrite its verdict, its failures, or the accepted S2 architecture boundary.

## 3. Preserved original counterexamples

Both original ignored probes were copied byte-for-byte into the new disposable runtime and rerun before application edits. The originals and their original review evidence were hashed in `E/preservation-start.json`.

| Unchanged original probe | Fresh baseline result | Evidence prefix |
|---|---|---|
| `BlogIndependentProbeTest::test_independent_inverse_sync_preserves_concurrent_other_course_membership` | 1 failure, 8 assertions, no errors/skips; expected both Courses, observed only the inverse Course | `original-red-b01` |
| `BlogReaderTimezoneProbeTest::test_normal_reader_and_native_writer_agree_under_inherited_server_timezone` | 1 failure, 14 assertions, no errors/skips; successful native publication returned 404 | `original-red-b02` |

The original B-01 overlap is positively observed at the Blog row lock; its successful child returns actual sync JSON. For B-02 the application reader inherited +05:45 while native SQL remained UTC. Native due state, completed receipt, public snapshot, visibility/list/detail/sitemap observations are retained under `E/baseline-original-*.jsonl`. The owned fixture's global timezone is restored in `finally`; production is never queried or altered.

## 4. Failing-before-fix maintained regressions

`SharedHostingBlogCorrectionNativeTest` was generated with Artisan and implemented before changing the application. The first maintained baseline run against the untouched candidate completed **10 cases, 2 passes, 8 failures, 82 assertions, zero errors/skips**, exit 1, in 103.05 seconds (`maintained-red`). Failures include both sync variants losing membership, reversed acquisition/owner-order controls, both driver names returning 404, and legacy datetime casts disagreeing with a known TIMESTAMP instant by 20,700 seconds. The two caller rollback controls passed.

Exact baseline test/helper bytes are retained as `E/baseline-SharedHostingBlogCorrectionNativeTest.php` and `E/baseline-phase_iv_blog_correction_peer.php`. No original committed test was removed or weakened.

The first corrected 11-case attempt retained a test-fixture failure: the helper let Laravel's console exception handler report a rejection with process exit status zero. The test incorrectly inferred success/failure solely from the exit status. That attempt and exact sources/observations remain under `focused-green-offset` and `focused-first-*`. The helper now explicitly catches operation failure, writes a scalar diagnostic and exits 1; success additionally requires valid sync-result JSON. Assertions for expected memberships, receipts and rollback are retained. This is disclosed as fixture correction, not another application defect or an erased first failure.



The final strengthened test/helper version was additionally run against the exact candidate's two original SQL/configuration blobs through read-only container overlays, after the owned Course database lane completed. **11 cases: 2 passes, 9 failures, 0 errors, 0 skips, 87 assertions**, exit 1 (`maintained-final-baseline`). The qualified corrected source was never replaced or edited for this sensitivity check; original blob hashes and mount arguments are retained. The expansion-conflict case tests the new bounded contention policy; its baseline failure is not a third defect finding.

## 5. Proven inverse locking correction

`CourseMutation::writeCourseBlogs` discovers the candidate Blog owner set without retaining Course/pivot locks. It then locks **all affected Blog owners in ascending ID order**, before reading any complete selection used for replacement. It discovers their Course participants under those owner locks and locks those **Course rows in ascending ID order** before applying any forward plan. Thus one inverse no longer holds its Course while waiting on a Blog held by a forward writer, and overlapping multi-Blog inverses use a consistent owner order.

Once the Course is locked, the operation rereads its actual membership and active status. If a concurrent command expanded that Course selection to an owner outside the locked set, it returns the existing `CourseMutationRejected` conflict with a reload message. It does not acquire a new Blog lock after Course locks, silently ignore the new membership, partially succeed, or retry indefinitely. The receipt claim and all child writes roll back together on that conflict. Shrinkage/current membership within the locked set is derived afresh.

The forward Blog plan no longer locks pivot rows before waiting for selected Course rows. The Blog owner lock already serializes its admitted association writers; current selection is read under that owner, Course admission is checked under Course locks, and pivot DML follows those checks. This keeps the Blog→Course→pivot order for the new inverse path and forward path.

There is no new transaction owner, lifecycle API, callback, reconnect, automatic replay, advisory/distributed lock, table or application class. Actor/receipt binding, inactive-assignment policy, caller B/savepoints, immutable documents/media, exact native exception handling and S2 leases remain in the existing owner.

## 6. Publication-time semantics correction

`blog_posts.published_at` is an actual nullable **TIMESTAMP**, verified in the native regression. Its model cast is `datetime`, the application timezone is UTC, and `CmsDateTime` already converts Kathmandu staff input to UTC and formats UTC instants back to Kathmandu. Native sessions already require UTC.

Both existing `mysql` and `mariadb` connection arrays now explicitly configure `timezone => '+00:00'`. Installed Laravel's normal connector issues the session timezone setup on fresh connection creation. Normal readers, legacy ORM writes and the native writer therefore share the existing UTC contract. This requires only ordinary session configuration, not global database administration, timezone tables, a server-global workaround or elevated Hostinger privileges.

No row is rewritten and no date cast, public state, publication default, request digest, scheduler, cache policy or native session-admission rule changes. UTC storage and Kathmandu form behavior remain explicit. Fresh/purged reader sessions are exercised, rather than relying on a previously configured connection.

## 7. Exact changed files and justification

| File | Narrow purpose |
|---|---|
| `app/Services/CourseMutation.php` | Correct inverse Blog/Course lock order, locked current selection and bounded expansion conflict; remove premature forward pivot locks. |
| `config/database.php` | Explicit UTC sessions for both existing MySQL-family Laravel connections. |
| `tests/Feature/SharedHostingBlogCorrectionNativeTest.php` | Maintained actual MariaDB concurrency, receipts/caller rollback, UTC/non-UTC publication, legacy instant and Kathmandu edit regressions. |
| `tests/phase_iv_blog_correction_peer.php` | Independent PHP process for actual supported inverse sync/syncOrFail, with deterministic gates and explicit result/error reporting. |
| `GE-PHASE-IV-SHARED-HOSTING-IMPLEMENTATION-B-CORRECTION-REPORT.md` | Requested correction/qualification report. |

No migration, infrastructure table, application class, dependency, lockfile, public view, CSS, JavaScript, asset, navigation, branding, media implementation or whole maintenance command is changed. Existing committed tests and the approved read-only Pivot remain unchanged.

## 8. Deterministic concurrency evidence

Maintained tests use independent PHP processes and actual owned MariaDB sessions. File gates establish overlap and the process list positively observes the blocked Blog/Course lock query before the parent proceeds. Peers have bounded test timeouts. Success requires exit 0 plus valid sync-result JSON; final database memberships, completed receipts and document counts are separately asserted.

The cases cover the original forward-before-inverse committed selection, caller rollback, both sync variants, a forward writer requiring the same Course as the waiting inverse, reversed multi-Blog selections with cross-assigned Courses, and safe full rollback when the discovered owner set expands. The original B-01 probe is also rerun unchanged on corrected source. There is no sequential simulation, SQLite concurrency claim or retry-based substitute.

The final maintained offset run includes **7 concurrency/caller cases / 83 assertions**, all passing. These are a subset of its 11 cases, not an additional execution. `original-b01-green`: **1 passed / 8 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 10.35 seconds.

These tests qualify their explicit overlap orders. Arbitrary caller code acquiring additional unrelated locks in another order is not a universal deadlock-freedom guarantee; the accepted supported finite-operation contract is preserved.

## 9. UTC/non-UTC publication and schedule evidence

Both actual Laravel driver names run against qualified MariaDB 11.8.9 under server defaults +00:00 and +05:45. Each starts/purges ordinary sessions so the candidate configuration is actually used. Immediate native publication must render 200, appear in the Blog list and sitemap, and retain its original publication timestamp on replay after the real wall clock advances.

Future Kathmandu input is stored as the expected UTC value, stays absent from public detail/list/sitemap, is displayed correctly in the CMS, and retains timing through edit/replay. Unchanged independent real-clock probes additionally cross an actual scheduled publication boundary under both server defaults, including sitemap behavior. Carbon-only time travel is not substituted for those native wall-clock checks.

`focused-green-offset-v2` publication/legacy subset: **4 passes / 100 assertions**, zero failures/errors/skips.

`focused-green-utc` publication/legacy subset: **4 passes / 100 assertions**, zero failures/errors/skips.

`clock-offset`: **2 passed / 29 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 59.89 seconds.

`clock-utc`: **2 passed / 29 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 69.94 seconds.

The unchanged original B-02 probe is baseline-only because it explicitly asserts that the reader inherits +05:45 and that no timezone configuration exists. Those are the defective fixture premises eliminated by this correction. The maintained regression repeats its actual CMS/HTTP/database observation while requiring the corrected UTC reader; the original probe is preserved rather than edited to remove its premises.

## 10. Legacy publication compatibility

The legacy regression creates a head-null Blog and writes a known publication instant through a separate +05:45 session using `FROM_UNIXTIME(epoch)`. It verifies the same physical TIMESTAMP instant through a fresh ordinary model, expected Kathmandu form text, future visibility protection, first native CMS edit and unchanged seconds/epoch. Published past, draft and published-null legacy controls retain their intended visibility; an unrelated native edit leaves the null date null.

The compatibility contract is the stored TIMESTAMP instant and the application's already-defined UTC/Kathmandu conversion, not the earlier reader's incorrect offset representation. No blanket offset correction or data migration is attempted. Historical rows incorrectly inserted as unzoned wall-clock text under an unknown server session cannot have their intended instant inferred from this review; actual target data provenance remains a qualification item. This limitation does not justify silently changing stored epochs.

## 11. Blog functional regressions

`blog-native`: **106 passed / 758 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 3,468.20 seconds.

Existing Blog restoration tests cover create/edit/delete/toggle, blank-date intent, null-date unrelated edits, slug/history and replay, validation/authorization, Course selection and Pivot protection, images/references/held rendering, cleanup, cache failure, caller ownership and late rollback. Public/frontend classes also run in the full suite. Their source is unchanged. No frontend build or redesign is needed for these PHP/configuration corrections.

## 12. Frozen Course/FAQ preservation

`course-profile-native`: **7 passed / 53 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 260.41 seconds.

`course-native`: **29 passed / 510 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 1,002.86 seconds.

`faq-native`: **8 passed / 86 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 320.47 seconds.

`media-native`: **8 passed / 60 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 313.06 seconds.

The accepted Course/FAQ SQL plans, read-only Pivot, caller context, native profile, exception/fatal boundary and media service are unchanged. The Blog-only SQL changes live in the reused owner; the shared UTC connection configuration is explicitly covered by native Course/FAQ/profile/media controls. The original accepted Slice A parent and its evidence remain intact.

## 13. Native fault, historical and migration results

`blog-profile`: **8 passed / 60 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 303.08 seconds.

`engines`: **8 passed / 70 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 385.47 seconds.

`historical`: **34 passed / 446 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 1,291.96 seconds.

`faults`: **33 passed / 1,314 assertions**, 0 skips, 0 failures, 0 errors, exit 0, 1,143.30 seconds.

Fresh fault controls challenge begin/SQL/rollback/commit/observer/finalizer/peer outcomes, exact native exception identity, no rollback after attempted commit, PFS denial and retained media. Historical Blog and Course groups preserve G03/RV29/RV30/RV17-equivalent outcomes. Engine controls cover admission rejection, late rollback and migration down/up under both actual driver names. Two driver names on MariaDB are not separate MySQL-server qualification.

## 14. Full suite and skipped requirements

Fresh full result: **2,547 cases, 2,383 passed, 164 skipped, 23,965 assertions, zero failures/errors**, exit 0, 4,461.51 seconds. Counts are independently parsed from individual JUnit cases. The following command groups overlap; no unique-test grand total is inferred. Red/first-fixture rows are intentionally retained, not current unresolved qualification failures.

| Exact result prefix | Pass | Fail | Error | Skip | Assertions | Seconds | Exit |
|---|---:|---:|---:|---:|---:|---:|---:|
| `original-red-b01` | 0 | 1 | 0 | 0 | 8 | 11.49 | 1 |
| `original-red-b02` | 0 | 1 | 0 | 0 | 14 | 10.85 | 1 |
| `maintained-red` | 2 | 8 | 0 | 0 | 82 | 103.05 | 1 |
| `maintained-final-baseline` | 2 | 9 | 0 | 0 | 87 | 432.43 | 1 |
| `focused-green-offset` | 10 | 1 | 0 | 0 | 170 | 106.53 | 1 |
| `focused-green-offset-v2` | 11 | 0 | 0 | 0 | 183 | 124.52 | 0 |
| `focused-green-utc` | 4 | 0 | 0 | 0 | 100 | 45.88 | 0 |
| `original-b01-green` | 1 | 0 | 0 | 0 | 8 | 10.35 | 0 |
| `clock-offset` | 2 | 0 | 0 | 0 | 29 | 59.89 | 0 |
| `clock-utc` | 2 | 0 | 0 | 0 | 29 | 69.94 | 0 |
| `blog-native` | 106 | 0 | 0 | 0 | 758 | 3,468.20 | 0 |
| `blog-profile` | 8 | 0 | 0 | 0 | 60 | 303.08 | 0 |
| `engines` | 8 | 0 | 0 | 0 | 70 | 385.47 | 0 |
| `historical` | 34 | 0 | 0 | 0 | 446 | 1,291.96 | 0 |
| `faults` | 33 | 0 | 0 | 0 | 1,314 | 1,143.30 | 0 |
| `course-profile-native` | 7 | 0 | 0 | 0 | 53 | 260.41 | 0 |
| `course-native` | 29 | 0 | 0 | 0 | 510 | 1,002.86 | 0 |
| `faq-native` | 8 | 0 | 0 | 0 | 86 | 320.47 | 0 |
| `media-native` | 8 | 0 | 0 | 0 | 60 | 313.06 | 0 |
| `full` | 2,383 | 0 | 0 | 164 | 23,965 | 4,461.51 | 0 |

| Skipped full-suite class | Cases | Requirement / disposition |
|---|---:|---|
| `CourseSelectiveContainmentTest` | 4 | Independent native connection prerequisites; these original skipped cases remain unverified here. |
| `Ge0gG03ReconnectIntegrityTest` | 1 | Original native MySQL/runtime prerequisite; not certified by SQLite or inferred from replacement owner tests. |
| `Ge0gMySqlApplicationTest` | 32 | Original native MySQL/runtime prerequisite; not certified by SQLite or inferred from replacement owner tests. |
| `Ge0gMySqlSlugCollationTest` | 5 | Original native MySQL/runtime prerequisite; not certified by SQLite or inferred from replacement owner tests. |
| `Ge0gNativeRuntimeTest` | 13 | Original native MySQL/runtime prerequisite; not certified by SQLite or inferred from replacement owner tests. |
| `Ge0gRuntimePreflightTest` | 4 | Original native MySQL/runtime prerequisite; not certified by SQLite or inferred from replacement owner tests. |
| `Ge0rR3DatabaseEngineQualificationTest` | 4 | Dedicated queue database/topology qualification; not certified by SQLite. |
| `Ge0rR3DeliveryEvidenceTest` | 3 | Dedicated queue database/topology qualification; not certified by SQLite. |
| `Ge0rR3QueueTopologyTest` | 4 | Dedicated queue database/topology qualification; not certified by SQLite. |
| `HostingerNativeContainmentTest` | 3 | Dedicated MariaDB/no-PFS target containment lane; remains unverified by this correction. |
| `QueueConnectionResolutionTest` | 6 | Dedicated queue database/topology qualification; not certified by SQLite. |
| `QueueConsumptionCoverageTest` | 11 | Dedicated queue database/topology qualification; not certified by SQLite. |
| `QueueEffectiveNameTest` | 6 | Dedicated queue database/topology qualification; not certified by SQLite. |
| `QueueFailoverSafetyTest` | 1 | Dedicated queue database/topology qualification; not certified by SQLite. |
| `SharedHostingBlogCorrectionNativeTest` | 11 | Owned concurrent MariaDB required; all 11 cases separately pass in focused-green-offset-v2, with four UTC repeats. |
| `SharedHostingBlogNativeFaultTest` | 17 | Owned fault proxy required; separately exercised in faults. |
| `SharedHostingBlogNativeQualificationTest` | 12 | Owned native profile/engine fixture; separately exercised in blog-profile and engines. |
| `SharedHostingCourseCorrectionNativeTest` | 11 | Owned native profile/engine fixture; separately exercised in course-profile-native and engines. |
| `SharedHostingNativeFaultTest` | 16 | Owned fault proxy required; separately exercised in faults. |

Total: **164 skips**. Skips are not passes. Source prerequisites are retained in `E/skip-source-prerequisites.txt`.

Commands run against the frozen correction copy in reviewer-owned containers, with no production `.env` or production database. PHP/mysqlnd 8.4.26, PHPUnit 12.5.19, MariaDB 11.8.9, GD, SQLite and Node 22.14.0 are independently checked. All 122 installed package version/source/dist records match the unchanged lock. The exact candidate database configuration is retained beside a wrapper that only changes SQLite's fallback to `:memory:`; native connection settings are unchanged by that wrapper.

Every `E/<label>-result.json` records the complete argument array, environment, exit status, wall time and individual JUnit totals. Corresponding `.log` and `.xml` are retained. Native groups are serialized within each of three separate owned databases. UTC/non-UTC correction challenges run on DB 1 while its standard group is idle; the final candidate sensitivity check uses DB 3 after its qualification group finishes. Each runner restores the previous global fixture setting. Full compatibility runs SQLite with process-local containment false. No production setting changes.

## 15. Syntax, Pint, security and preservation

The required `vendor/bin/pint --dirty --format agent` and explicit new-test/helper formatting run against the authorized workspace files using the local PHP image. Latest formatting passes; no unrelated PHP source is intentionally formatted. Installed Boost documentation, formatter commands/results and dependency validation are retained in E.

Git whitespace check (`git diff --check`) exits 0. Syntax: **4/4 pass** with qualified PHP and exact runtime/workspace file parity. Pint's required dirty invocation and explicit new test/helper invocation both pass. Composer validation (`--strict --no-check-publish`) exits 0; locked audit exits 1 with unchanged-dependency advisories **CVE-2026-108082** (`symfony/http-foundation`) and **CVE-2026-109413** (`symfony/yaml`). Classification remains **PRE-PRODUCTION SECURITY GATE**. Security is not clean and no dependencies are updated.

Preservation verifies **1107/1109 original files unchanged**, with only the two authorized existing application/configuration files changed; no missing or unauthorized changed original. All **128 prior review-manifest hashes** and **43 historical Expected asset/probe hashes** match. `.env`, lockfiles, original committed tests, accepted boundaries and historical evidence remain unchanged; no cached configuration exists. Final source/runtime/framework/probe parity passes **566/566** checks.

All **8 owned containers** are stopped and data/logs retained. Proxy: verified owned proxy stopped. Daemon: verified correction-started daemon stopped. Unrelated runtimes are untouched. Exact rehashes/parity/cleanup are in `E/preservation-precommit.json`, `E/runtime-final-parity.json` and `E/runtime-cleanup.json`.

First red probes, maintained baseline failures and the first corrected fixture failure remain retained with their sources. Original independent and accepted historical reports/evidence are not edited. The correction evidence is separate from the original review evidence.

## 16. Unresolved Hostinger target gates

This is local qualification on MariaDB, not Hostinger production readiness or separate MySQL-server certification. Target web/CLI/mysqlnd parity, session initialization, TLS/transport/APM/shutdown graph, actual filesystem ownership/serving, cron capacity, matched backup/restore/cutover, production legacy timestamp provenance and other previously deferred native/queue/maintenance requirements remain unverified. Composer security remediation remains separately authorized work.

No production access, push, merge, deployment, feature activation, containment disabling, cutover, next CMS slice or GE-1/GE-2 implementation is performed.

## 17. Exact next action and verdict

Keep Course OFF, Blog OFF and global containment ON. After the one narrow correction commit, obtain a fresh independent re-review of that exact commit and its regression/preservation evidence. Do not treat this implementation report as independent acceptance or permission to activate/deploy.

**PHASE IV SHARED-HOSTING SLICE B CORRECTION COMPLETE — READY FOR FRESH INDEPENDENT RE-REVIEW**
