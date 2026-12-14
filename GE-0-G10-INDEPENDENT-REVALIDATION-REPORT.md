# GE-0 G-10 independent revalidation

**Decision: FAILED — CORRECTION REQUIRED.** The original G10 failover timeout bypass is independently blocked, and native direct/alias/all-database/nested timeout controls pass. However, this candidate newly admits a composite cron connection while its scheduled worker can poll a different queue from the configured database leaves. A real ready job remains untouched after a successful scheduled drain, while readiness reports PASS. This is **G-11/P2: composite cron queue selection and false processing readiness**. Acceptance stopped immediately upon demonstrating it; no source fix was made.

Review date: 11 October 2026, Asia/Katmandu; native timestamps UTC. Candidate `e9282cace8d577bb74c99434bd4b120121483acc`. Evidence root `storage/app/ge0-g10-independent/`; retained runtime `/var/tmp/ge0g-g10-independent-20261011/`. This is a narrow correction review, not combined G/Q qualification, formal GE-0Q or deployment acceptance. The interim infrastructure-blocked report is preserved as `interim-report-before-resume.md`.

## 1. Identity

Starting branch exactly `fix/ge0-g10-failover-queue-safety`, HEAD `e9282cace8d577bb74c99434bd4b120121483acc`, parent `6310db2f37534bbebe05ff98b87ff9338bb6123a`. All requested earlier commits are exact ancestors: `83f68d4d4c6c7616a8e67f444b16c684a2276293`, `5f954c0ed4018fba8a1a9e657566091f41ac2229`, `11b151513a499cc36dd2e87b9168928e501ba86b`, `6310db2f37534bbebe05ff98b87ff9338bb6123a`. Staged/unstaged tracked changes were empty. Recorded 31 individual untracked asset/report paths before mutation. Created `review/ge0-g10-independent` from exact HEAD with authorized Git escalation. No reset/clean/stash/rebase/amend. Final identity remains exact and clean. Evidence: `start-status.txt`, `candidate.diff`, `final-status.txt`, `final-preservation.json`, execution transcript.

## 2. Independence

I am the same fresh reviewer agent from the first review phase, resumed after the user freed disk space. I did not author G10. Its implementer coordinator relayed progress and user action; it did not direct the verdict. I independently selected probes, inspected installed source, observed native database state, assigned G11 and chose STOP/FAIL. A read-only helper read relevant Laravel Best Practices rule files, as that skill explicitly requires a sub-agent. This is agent separation within the same coordinated task, not a separate human/organization claim. Both required G09 independent and G10 correction reports were read in full and treated as history/claims.

## 3. Source diff

Exactly four candidate files: `app/Support/QueueWorkerSafety.php`, `app/Console/Commands/ProductionReadiness.php`, `routes/console.php`, `tests/Feature/QueueFailoverSafetyTest.php`. Diff retained in `candidate.diff`. No configuration, provider, job, schema or dependency change in this commit. No source/test/configuration/frozen artifact edit during review. The scheduler's newly admitted composite path is the demonstrated regression boundary.

## 4. Framework failover semantics

Installed Laravel FailoverQueue::pop at lines 258–260 delegates only to connections[0]. Size/pending/list operations likewise use the primary. Push/pushRaw/later try ordered children on Throwable; bulk dispatches each job separately. Nested graphs resolve through QueueManager, without framework cycle protection. A DatabaseJob retains its actual DatabaseQueue and child connection name: release/delete act on that child; failure reports the child. The native timeout evidence for all_db/nested records the actual primary database connection in failed_jobs.

WorkCommand::getQueue at lines 437–440 selects an explicit --queue or the **outer connection's** configured queue, falling back to default. A push with queue=null uses the actual child's configured queue. These differ for an ordinary composite whose leaves use emails and whose outer configuration has only driver/connections. Official [Laravel 13 queue documentation](https://raw.githubusercontent.com/laravel/docs/13.x/queues.md) was consulted; installed source is authoritative. Boost search-docs was not exposed by available tools; that limitation is recorded rather than claiming a Boost search.

## 5. Policy audit

Recursive all-child inspection is conservative for timeout capability and fails closed for unknown/malformed/unsupported leaves. Path-local ancestors detect cycles and permit repeated leaves in separate branches. Alias classification uses driver configuration, not literal names. Mixed/composite sync is refused; direct sync is separately classified. Native matrices prove classification under actual absent/capable PCNTL rather than mocks. Conservatism alone is not a defect. However, timeout qualification is insufficient to certify actual cron queue coverage; G11 demonstrates that distinction.

## 6. Exact original G10 reproduction status

Historical pre-fix evidence remains byte-for-byte preserved, including the original 2.500392-second unsafe completion and correction-task reproduction. This reviewer did not rerun the parent/pre-fix source; preserved history is explicitly historical. The corrected exact invariant was freshly tested with native PHP 8.4.26 without PCNTL, real MySQL, stock failover, timeout 1/failOnTimeout=true and a reviewer job containing2.5 seconds work. It refuses before reservation. Evidence: `ReviewJob.php`, `native-original-g10-*`.

## 7. Corrected absent-PCNTL failover

PASS for the original acceptance invariant: actual jobs row id1 exists before invocation, attempts0/reserved_at=null. `queue:work failover --queue=original-g10 --timeout=1 --tries=1 --sleep=0 --stop-when-empty` exits1. Independent PDO before/after rows are identical; no start/completion or failed row. Readiness exits1, Queue timeout capability FAIL/unsafe, Scheduler readiness FAIL; no async timeout PASS. The unmodified stock graph remains database/deferred. Evidence: `native-original-g10-{push,before,after}.json`, worker/readiness logs/exits, `initial-native-gates.sh`.

## 8. Direct database G09 preservation

Native absent work/once/listen/scheduler each exits1 before reservation; retained database row stays attempts0/null reservation and writes no effects/failure. Capable native daemon timeout exits137, records one TimeoutExceededException row, removes the timed-out queue row, writes start but no completion. No false DONE. Windows focused G09 file also passes14 tests/43 assertions. Evidence: `native-absent-database-*`, `native-capable-database-*`, focused logs.

## 9. Alias controls

Connection alias has driver=database. Actual absent work/once/listen/scheduler all refuse and preserve its queued row. Actual capable daemon enforces timeout 1, exits137, records exactly one timeout failure and no completion. Capable readiness explicitly PASSes alias:database; absent FAILs. This is native evidence, not name-based inference. Evidence: `native-absent-alias-*`, `native-capable-alias-*`.

## 10. Qualified all-database failover

Isolated all_db -> [database,alias] is unsafe without PCNTL; work/once/listen/scheduler refuse with untouched row. Real capable daemon actually starts its job, times out at 1 second, exits137, deletes the row for failOnTimeout, records one failure on actual child database, and writes no completion. Capable readiness reports qualified PASS; absent FAILs. This certifies the tested timeout path only, not every pending-child queue drain. Evidence: `native-absent-all_db-*`, `native-capable-all_db-*`.

## 11. Nested failover

Native capable nested -> [all_db,alias] qualifies despite repeated alias references, executes on the real database primary and times out correctly with one failure/no completion. Native absent classification/readiness is unsafe/FAIL. Separate absent nested worker reservation control was NOT EXECUTED due G11 STOP. Evidence: `native-capable-nested-*`, `matrix-v2-{absent,capable}.json`. No false-cycle qualification failure occurred.

## 12. Mixed failover

Fresh actual-runtime matrices include [database,sync], [sync,database], [database,unknown], [unknown,database], [database,deferred]. Every graph is unqualified and never timeout PASS: capable status unsupported, absent status unsafe when a database leaf lacks capability. Readiness FAILs. Their additional native worker invocations were NOT EXECUTED due STOP; no full mixed worker-path acceptance is claimed. All-child refusal is conservative relative to primary-only pop, and is safe policy rather than independently assigned defect. Evidence: `matrix-v2-*`, `completed-readiness-matrix.json`.

## 13. Malformed controls

Fresh native matrices cover missing/unknown child, empty children, scalar list, malformed associative structure and integer child. Classification terminates and produces unsupported/unsafe; fresh readiness never timeout PASSes and exits1. Worker path is guarded by assertCanWork's explicit accepted statuses; individual real worker invocations for each malformed graph remain NOT EXECUTED due STOP. Evidence: matrix JSON/readiness logs. Focused existing tests also pass.

## 14. Cycle controls

Native self-reference and indirect cycle matrices terminate without hangs and readiness FAILs. Repeated leaf across separate branches qualifies with PCNTL; nested native timeout proves the same repeated graph works. No recursion/cycle finding was demonstrated. Evidence: matrix-v2, native nested control.

## 15. Dispatch fallback

Real unavailable-primary push into a physically distinct fallback store was NOT EXECUTED due G11 STOP. Installed ordered fallback semantics are source-proven; implementer fallback tests remain historical. Do not infer actual fallback storage/processing acceptance from all_db's primary timeout proof.

## 16. Pop semantics

Only the first child is polled. No claim is made that composite workers drain nonprimary-child tables/databases. G11 is a separately demonstrated queue-name mismatch even with both leaves using the same jobs table/database: composite dispatch sends a ready job to emails, but the newly admitted scheduled worker chooses default. A direct leaf control before the failing gate proves the identical configured leaf can drain its intended queue successfully. Evidence: `scheduler-challenge-config.json`, positive/challenge probes and snapshots.

## 17. Pending-count boundary

Readiness counts the outer connection table/default jobs on the default database, not every reachable leaf store. Positive count is informational: any available count PASSes; unavailable table influences production failure. In G11 readiness truthfully shows5pending (four preserved absent-control rows plus the target emails row); this review does **not** claim a demonstrated false0pending. The consequential false certification is processing/scheduler PASS despite the wrong drain queue. Generalized custom-table/fallback pending-count mismatch remains untested due STOP; no separate pending-count finding is invented. `/up` has no discovered custom queue-count check.

## 18. Readiness matrix

Fresh native results: direct/alias/all_db/nested/repeated absent unsafe FAIL and capable qualified PASS; stock failover absent unsafe FAIL/capable unsupported FAIL; sync synchronous WARN with no async-timeout PASS; unknown/malformed/cycles FAIL and never timeout PASS. Actual CLI direct/alias/all_db/nested/readiness commands were separately captured. Wider graph matrix uses the real ProductionReadiness command with a fresh instance per case. Initial cumulative in-process command results were retained and excluded from acceptance; matrix-v2 fixes only reviewer command isolation. G11 proves processing/scheduler PASS still overclaims operational coverage. Evidence: `completed-readiness-matrix.json`, matrix-v2 logs, CLI native readiness logs.

## 19. Once

Actual direct/alias/all_db once commands refuse in both absent and capable variants (exit1). Database once is intentionally unsafe because Laravel runNextJob lacks the qualified daemon timeout handler. Absent snapshots retain rows untouched; capable commands show explicit refusal. No once timeout capability certificate is claimed.

## 20. Listen

Actual direct/alias/all_db listen commands refuse in both variants (exit1) through the guard's once=true classification. Absent rows remain unchanged. Native listen architecture remains intentionally unqualified. Provider/kernel/direct container inventories resolve application command subclasses, not unguarded vendor defaults: `native-command-resolution.json`.

## 21. Scheduler

Native unsafe direct/alias/all_db schedule:run refuses visibly before consumption. Source retains before-hook, timeout 60, tries 3, stop-when-empty and withoutOverlapping(10). However, **G11 fails the newly supported capable composite cron drain**. Both leaves configure emails; outer graph has no queue key. Readiness says cron-safe drain scheduled, 0 FAIL; actual schedule:run executes the unchanged worker and returns0, but row id 10/emails stays attempts0/null reservation. No lock blocked the event: verbose scheduler output proves it ran. The direct leaf positive control had already drained its own emails job with one start/completion. Held/released lock controls, valid direct/alias/composite drains on remaining fixtures, native sync/unsupported scheduling controls were NOT EXECUTED after STOP. Focused overlap/policy tests pass; they do not negate this real defect.

## 22. Timeout

Actual variants are PHP CLI 8.4.26, absent extension/functions versus capable extension plus async_signals/signal/alarm. Functional SIGALRM delivered at 1.000343 seconds. Real direct/alias/all_db/nested jobs each start, fail at 1 second, exit137, produce one TimeoutExceededException and no completion. No external shell deadline or fake native capability was used. MySQL 8.4.11, loopback33070, UUID `b24dfb0c-c552-11f1-a55c-00155ddb9ae4`, fresh schema g10_ir2. Required G01 PFS transaction/current/history instrumentation and grants were established before queue pop. Evidence: qualified capabilities/database identity, native signal and timeout logs/snapshots.

## 23. retry_after

Native matrices allow60/90 and reject worker0,-1,90,91 against90. Actual fallback alias values0,-1,equal60, malformed, missing/null and noninteger float reject; positive61/90 and integer string90 qualify with capable runtime. Every resolved database leaf is checked. The bounded real expiry/immediate-second-worker/terminal-attempt-limit control was NOT EXECUTED due STOP. No real retry-after safety certificate beyond completed numerical/timeout checks is asserted; reservation timestamps were not rewritten.

## 24. Success/retry/failure

Completed direct leaf positive success uses configured emails, one successful worker invocation, one start/completion, queue empties for that queue and no new failure. Completed representative timeout failures are in section22. Required direct/alias/all_db ordinary success/fail-once/permanent matrices were NOT EXECUTED due STOP. Worker exit0 alone is never treated as job success; G11 specifically shows why.

## 25. Concurrency

NOT EXECUTED due G11 STOP. No two-worker participation, batch exactly-once or duplicate-final-effect certificate. No concurrent workload was left running.

## 26. ContactMail

Read actual ContactMail and controller payload/view requirements. Real queued ContactMail array-generation/consumption was NOT EXECUTED due STOP. Fixture mailer is array and no external email/network mail was sent. Existing mail job behavior is not certified from the generic timeout/positive job.

## 27. Job-specific timeout boundary

The guard validates worker/configuration timeout; serialized job timeout overrides are not universally prevalidated. Source/readiness truthfully states the job-specific retry_after requirement. Independent complete app search found no existing job/mailable defining an incompatible timeout; current queued application mail is ContactMail. No hypothetical future payload finding is assigned.

## 28. Focused tests

Fresh unchanged singular Windows PHP 8.4.20 files: QueueFailoverSafetyTest 38 tests/138assertions PASS; QueueWorkerSafetyTest 14 tests/43assertions PASS, both exit0. Logs/exits retained. In-memory SQLite/capability mocks cover intended branch behavior; they do not prove cron child queue coverage. Linux focused execution was NOT EXECUTED due G11 STOP. No broad/full suite was run or requested.

## 29. Static checks

All four candidate files pass PHP syntax. Worktree and parent-to-candidate diff/check pass. Explicit non-mutating Pint --test --format agent on the four files passes. No mutating formatter ran. Post-STOP worktree diff/check remains clean. Raw result and focused logs are retained; no failed application test was retried to green.

## 30. Current red classifications

| Observation | Classification and disposition |
| --- | --- |
| Real ready emails row remains after admitted successful cron event; readiness processing/scheduler PASS | G11/P2 application correctness/readiness defect; blocking STOP |
| Absent refusal commands/readiness exit1 | Expected successful fail-closed negative controls |
| Capable daemon timeout exit137 and failed_jobs TimeoutExceededException | Expected native timeout/failOnTimeout controls; no forbidden completion |
| Initial Docker overlay2 mkdir input/output error; WSL root lookup failed5; critical host space | Infrastructure failure before any application gate; preserved failed fixture/log/interim report; no application finding inferred |
| Resume reveals zero-byte copied source/env/cache files | Corrupted reviewer fixture, excluded; retained unchanged. Verified replacement source/cache and new credentials/schema prepared within same new runtime root |
| Initial sandbox WSL access denied | Environment permission boundary; authorized escalation, not application failure |
| Initial resume bash variable quoting lost runtime path | Reviewer navigation error; separate retained inspection script resolves exact paths; no mutation |
| First replacement setup invocation found socket not yet ready | Fixture startup race before acceptance; no application gate ran, later setup started only after initialization |
| Initial matrix reused ProductionReadiness command and accumulated earlier rows | Reviewer isolation mistake; original outputs retained and excluded. Fresh-instance matrix-v2 accepted; no application source or assertions changed |
| Readiness local URL/CAPTCHA/deployment data/CSP/array-mail/audit/failed-row WARN | Expected isolated testing fixture warnings, retained; no production certificate |
| Docker iptables/forwarding warnings | Private fixture warnings; no target environment inference |
| Idle PHP helper shutdown exit137, OOMKilled=false | Shutdown lifecycle, not accepted native timeout evidence |

Earlier read-path mistakes (queue commands under Console instead of Support, nonexistent Jobs/Notifications directories) and the preliminary PowerShell comparison expression noise remain in transcript; explicit hashes show zero mismatches. All initial failure evidence remains intact. No completed failing application gate was repeated to obtain green. No acceptance gate ran after G11 proof; subsequent work only inspected saved evidence, preserved artifacts, reported and stopped own services.

## 31. New G findings

**G-11 — P2 — newly supported composite cron drain selects the wrong queue while readiness certifies processing. Root cause PROVEN.**

Configuration fixture: queue.default=cron_failover, worker_strategy=cron; cron_failover driver=failover, children=[leaf_emails,leaf_alias]; both children driver=database, table=jobs, queue=emails, retry_after 90. No outer queue key. This is an ordinary ordered failover configuration with valid database leaves, positively qualified by the candidate on real PCNTL. No production config file was edited; generated external cached configuration selects the isolated case.

Reproduction at09:09:25–09:09:31UTC:

1. Before the failing gate, direct `queue:work leaf_emails --stop-when-empty --timeout=60 --tries=3 --sleep=0` drains a 100 ms reviewer job pushed with queue=null. It prints DONE, exits0, leaves no emails row, records start/completion and no new failure. This independently proves the configured leaf queue is valid and consumable.
2. Push the same class/100 ms work through cron_failover with queue=null. Actual PDO observes row id 10, queueemails, attempts0, reserved_at=null, available_at1791709766, ready before the scheduler starts.
3. Real `app:production-readiness --skip-dependency-audits` reports PASS timeout qualification, Queue processing and Scheduler readiness ('cron-safe queue drain scheduled; deployment cron must run schedule:run'), 0 FAIL/7 WARN, exit0.
4. Real unchanged `schedule:run -v` at09:09:27 invokes `queue:work --stop-when-empty --tries=3 --timeout=60`, finishes at09:09:31 and exits0. The executed command has no --queue option. Framework getQueue selects outer missing queue => default; dispatch selected leaf queueemails.
5. Separate PDO after observes identical row id 10/attempts0/null reservation; no job start/completion and no new failed row. Existing four expected timeout failures are unchanged, not attributed to this gate.

Expected: a newly certified cron processing strategy must drain the configured queue that its supported graph actually receives, or visibly refuse/unqualify that selection. Actual: it certifies readiness yet polls a different queue indefinitely across future identical ticks. This is a demonstrated processing/readiness mismatch, not merely the known framework primary-only fallback limitation or an invented false0pending count.

Source cause: routes/console.php:12 retains an unqualified queue:work command while lines20–28 newly admit all qualified composite defaults. ProductionReadiness.php:161–174 equates graph timeout qualification plus any queue:work event with active processing/scheduler readiness. Installed WorkCommand.php:437–440 selects outer queue/default, unlike failover dispatch to leaf default. The positive graph resolver is safe for timeout but does not provide queue selection/coverage evidence.

Preserved reproduction: `scheduler-challenge.sh`, `scheduler-challenge-config.json`, `scheduler-positive-*`, `cron-positive-{start,complete}.json`, `scheduler-challenge-{push,before,after}.json`, readiness/run logs/exits/timestamps, `G11-reproduction.json`, reviewer control/job source. No claim a real production email was lost; the bounded local job proves the supported queue path can be starved. STOP/no fix applies.

## 32. Source preservation

All 2,730 initial source/retained-evidence/report/asset/lock paths rehashed at final: zero missing/changed. All 594 tracked paths are covered. G01/G02/G03/G07, transaction ownership, compensation, slug/upload/auth/schema/dependencies/npm/migration-policy/sitemap corrections remain unchanged. No broader regression reopening or test weakening. Evidence: `start-preservation.json`, `final-preservation.json`.

## 33. Asset preservation

All 25 original assets independently match the expected preserved inventory; final baseline rehash confirms unchanged bytes. No staging, replacement, regeneration, deletion or movement. Evidence: `start-assets.json`, final preservation. Their original untracked status remains.

## 34. Frozen probe hashes

All 18 frozen paths independently match expected SHA256 at start and final. IndependentBigAudit `86E76D5D77A19639DD43E1D5C387BE902BBBC7504CF60F4A84E719671A0B260E`; IndependentFrozenAcceptance `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`. None edited/recreated/executed. Evidence: `start-probes.json`, `final-probes.json`.

## 35. Git status

Final branch review/ge0-g10-independent, exact HEAD e9282cace8d577bb74c99434bd4b120121483acc; staged 0, tracked unstaged 0. Original 31 individual untracked paths remain; this requested report adds one, total 32. Review evidence ignored. No review/source commit. Locks and all earlier reports/evidence unchanged.

## 36. No source changes during review

Only requested report and new reviewer evidence/probes/runtime fixtures/generated caches/data were written. Application/config/test/frozen source unchanged. Exact Git source and cached vendor/images were copied into this review's new root; no earlier container/runtime was started or changed. Disk failure data remains separately retained; qualified replacement uses app-qualified/probes-qualified/results-qualified/mysql-qualified and its own socket/data/exec root. Synthetic credentials were private and not printed or committed.

After G11 STOP, verified exact three review-owned IDs/names/mount paths and daemon data/exec-root command line, then stopped only those containers and daemon. MySQL exit0; idle absent/capable helpers exit137, all Running=false/OOMKilled=false/Error empty. No running container remains on the own socket; exact daemon graceful shutdown verified. First failed daemon was already absent at resume, its stale identity/log retained. All fixtures/database rows/caches/evidence retained. Evidence: `resume-runtime-state.txt`, `qualified-infrastructure.txt`, `shutdown-{before,after,stopped,running,daemon-identity,result}.txt`, daemon logs. Host C remains approximately 16 GB free after shutdown.

## 37. No push/deploy

No push, merge, deployment, production access/migration, external email, package/dependency change, broad G/Q, final full SQLite suites or formal GE0Q. Normal migration only on the new disposable schema. **FS-01 NOT REPRODUCED UNDER THE QUALIFIED LINUX ENVIRONMENT — ROOT CAUSE NOT PROVEN**. It was not reopened.

## 38. Exact next action

A separate correction task must fix G11's composite cron queue-selection/operational-certification mismatch, or visibly refuse graphs whose scheduled consumption coverage is not established. Preserve this reproduction and the original G10/G09 timeout safeguards. Do not fix in this review or weaken frozen/accepted tests. Then a fresh independent correction review must reproduce the G11 case and original G10 refusal, repeat completed native controls and finish all stopped expiry/retry/success/failure/fallback/lock/concurrency/ContactMail gates before any G10 PASS. Combined G/Q remains separately gated; no broad qualification should resume from this failed verdict.

## 39. Final decision

**FAILED — CORRECTION REQUIRED**, because G11/P2 demonstrates newly supported qualified composite cron processing can leave a ready job untouched while readiness certifies the strategy. Original G10 absence guard, direct G09 and tested native timeout paths pass; they do not remove this separate operational defect. Remaining gates are explicitly unexecuted due STOP, not historical greens. Source/assets/probes/evidence are preserved; no fix, push/deploy or post-STOP acceptance run.

GE-0 G-10 INDEPENDENT REVALIDATION FAILED — CORRECTION REQUIRED
