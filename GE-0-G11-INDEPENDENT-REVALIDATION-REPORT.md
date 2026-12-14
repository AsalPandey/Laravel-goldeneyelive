# GE-0 G-11 fresh independent revalidation

**FAILED. G-12/P2: falsey logical queue `0` recreates wrong-queue consumption under a processing/scheduler PASS certificate.** The original `emails` topology succeeds, but the new classifier also admits an actual framework selection mismatch. Acceptance stopped immediately after the independent PDO after-scheduler observation demonstrated it. No fix was made.

Evidence root: `storage/app/ge0-g11-independent-fresh/`. Runtime root: `/var/tmp/ge0g-g11-fresh-review-20261011`. All evidence below was created by this reviewer; implementation outputs were not used as acceptance.

## 1. Identity

Start branch `fix/ge0-g11-cron-queue-selection`; HEAD `7a6d40b0461208bc24bee8c00561f316b6a16e4a`; parent `e9282cace8d577bb74c99434bd4b120121483acc`. Recorded ancestry includes `6310db2f37534bbebe05ff98b87ff9338bb6123a`. Created `review/ge0-g11-independent` from that exact HEAD. Start staged/tracked unstaged sets were empty. Original untracked reports and assets are listed in `start-status.txt`. Before execution recorded 4,965 tracked/report/retained-evidence file hashes, lock hashes, 25 asset hashes, and 18 frozen probe hashes. No material identity discrepancy.

## 2. Independence

This reviewer did not implement G-11. Read G-10 independent, G-10 correction and G-11 correction reports as context/claims. Independently audited installed source, authored new job/PDO/runtime scripts, used a fresh schema and container/data roots, and observed native outcomes. Laravel best-practices skill was read; its required rule-reading/source audit helper inspected queue, scheduling, config, testing and caching rules. Boost/search-docs tools were absent from available tool metadata; official [Laravel 13 queue documentation](https://raw.githubusercontent.com/laravel/docs/13.x/queues.md) and installed framework source were inspected instead. No application edit was made.

## 3. Source diff

Candidate changes only four files: new `QueueConsumptionCoverage.php`, `ProductionReadiness.php`, `routes/console.php`, and new `QueueConsumptionCoverageTest.php`; 343 insertions/12 deletions. Exact diff and stat retained in `candidate-source-diff.txt` and `candidate-diff-stat.txt`.

## 4. Original G11 invariant

Timeout qualification cannot certify logical queue or physical-store coverage. Original null dispatch into `emails` must be consumed by the scheduled worker or truthfully refused. This invariant now holds for the literal original topology, but fails for another accepted logical queue.

## 5. Laravel dispatch semantics

Installed `DatabaseConnector` requires explicit table and queue keys. `DatabaseQueue::getQueue` uses `enum_value($queue) ?: $this->default`, then queue routing. Null dispatch through failover forwards unchanged arguments to successive children; each database leaf supplies its configured queue. In the reviewer controls null dispatch really created `emails` and then `0` rows, independently observed through PDO.

## 6. Laravel worker queue semantics

Installed `WorkCommand::getQueue` (lines 437–441) uses `$this->option('queue') ?: config("queue.connections.{$connection}.queue", 'default')`. Thus an explicit string `0` is falsey and resolves to the outer connection queue/default. The reviewer failover has no outer queue key, so the actual selected polling queue is `default`. Emitting `--queue='0'` does not prove effective polling of `0`.

## 7. Physical-store semantics

Both tested leaves use the same configured `mysql` connection, `jobs` table and logical queue. Fresh real MySQL schema `g11_fresh_review`, user `g11_fresh_user`, loopback port 33079; native PHP CLI 8.4.26 with PCNTL. `runtime-identity.txt` and `mysql-identity.txt` record container mounts/server identity. Appropriate transaction instrumentation/grants were installed only in this disposable schema/runtime. No different-store native acceptance was reached.

## 8. Coverage policy audit

The resolver recursively rejects missing/malformed/cyclic/non-database leaves and differences in the database/table/queue tuple. It rejects empty/comma/control-character queues and changed forwarding. Its missing condition is framework falsey option semantics: `QueueConsumptionCoverage.php` lines 90–92 admit string `0`, line 39 emits it, and line 29 certifies it as proven. Readiness checks command text/filter admission, not Laravel's effective `getQueue` result. This is a demonstrated false positive, not a theoretical future-job concern. Falsey child connection names are a separate source concern, not independently reproduced or assigned another finding.

## 9. Original G11 post-fix result

PASS for the exact literal `cron_failover -> [leaf_emails, leaf_alias]`, both queue `emails`, same mysql/jobs store, outer no queue key. `emails-observe-before.log`: row id1, queue emails, attempts0, reserved_at null, available_at1791717248 <= observation1791717249. Readiness reports queue timeout/coverage/processing/scheduler PASS; exit0. Scheduler runs explicit `cron_failover --queue='emails'`, exit0. `emails-observe-after.log`: no rows, no failures, exactly one start and completion (PID57, attempt1). No earlier evidence was substituted.

## 10. Direct database cron

NOT EXECUTED natively due mandatory G-12 STOP. Covered branches in the existing focused tests passed before STOP; these are not native acceptance.

## 11. Alias cron

NOT EXECUTED as a standalone native control due STOP. Both literal composite leaves are database aliases in the completed original control; this does not replace the requested standalone alias gate.

## 12. Default queue

NOT EXECUTED as a standalone native default/missing-key control due STOP. Installed connector/WorkCommand semantics audited; no invented successful missing-key default result.

## 13. Explicit queue behavior

Classifier explicitly scopes its certificate to null/default dispatch and says explicit queue/connection overrides need separate consumers. Application search found no current onQueue/onConnection override or job-specific timeout property. Separate explicit-dispatch native control NOT EXECUTED due STOP.

## 14. Same-store composite

The original same-store/emails composite drains once. Same-store/`0` composite is falsely certified and does not drain; same-store equality is insufficient without effective queue selection.

## 15. Different-store composite

Source policy conservatively rejects differing database connection names or tables. Fresh real different-store/fallback controls NOT EXECUTED due STOP; implementation claims are not accepted.

## 16. Differing queues

Source policy rejects different queue tuple values. Native differing-queue control NOT EXECUTED due STOP.

## 17. Actual fallback dispatch

NOT EXECUTED due STOP, for either shared or different physical stores. This critical gate remains outstanding; no fallback acceptance is claimed.

## 18. Failover pop behavior

Installed `FailoverQueue::pop` delegates only to `connections[0]`; it does not poll every fallback child. Push iterates children and catches exceptions. Timeout all-child qualification and fallback-store consumption remain separate. Source evidence retained through framework hashes; no cross-child native pop gate was reached.

## 19. Readiness matrix

Fresh native completed cases: same-store composite/emails correctly PASS and drain; same-store composite/`0` incorrectly PASS and leave ready work untouched. Native direct, alias, default, different-store, differing-queue, stock database/deferred, unknown, malformed, cycle, sync and absent-PCNTL matrix controls NOT EXECUTED due STOP. Existing focused test matrix is green but does not cover this falsey queue boundary.

## 20. Actual scheduled commands

Both native commands explicitly select `cron_failover`, stop-when-empty, tries3, timeout60. Original selects `--queue='emails'`; challenge selects `--queue='0'`. Source retains `withoutOverlapping(10)`. `0-scheduler.log` shows the actual separate PHP/Artisan command and a 3s DONE/exit0, yet its effective framework queue resolves to default. Lock runtime behavior was not subsequently tested.

## 21. Pending counts

Source counts selected database/table/queue and labels the count informational. Native challenge readiness shows `Pending jobs PASS: 1 in the proven store/queue` alongside false processing/scheduler PASS. This count does not rescue incorrect effective worker selection. No global different-store count qualification is claimed.

## 22. Overlap lock

Source retains the lock; requested held-lock/release native control NOT EXECUTED due STOP.

## 23. G10 preservation

G-10 safety source/tests unchanged by candidate. Existing 38-test file passes in the focused run. Fresh absent-PCNTL/direct/alias/composite timeout preservation controls NOT EXECUTED due STOP. No native G-10 acceptance is issued.

## 24. G09 preservation

G-09 guard/provider source preserved. Existing 14-test file passes in the focused run. Fresh absent work/once/listen/scheduler and capable native timeout controls NOT EXECUTED due STOP.

## 25. Timeout

Native fixture reports real PHP8.4.26 PCNTL present and current timeout classifier qualified at worker60/retry90. Fresh functional alarm and slow-job native timeout gates NOT EXECUTED due STOP. Capability presence/qualification is not conflated with those unexecuted gates.

## 26. retry_after

Configured reviewer leaves retry_after90 > worker timeout60. Real bounded expiry/immediate second-worker/terminal failure control NOT EXECUTED due STOP. Reservation timestamps were never manually altered.

## 27. Success/retry/failure

Original composite success proves one start/one completion and zero failures. Standalone direct/alias success and representative retry/permanent-failure matrix NOT EXECUTED due STOP.

## 28. Concurrency

NOT EXECUTED due STOP. No claim of two-worker participation or batch exactly-once effects.

## 29. ContactMail

NOT EXECUTED due STOP. No MessageSent acceptance claimed; no external email/network send performed.

## 30. Job-specific timeout boundary

Current app PHP search found no job-specific timeout property or explicitly routed queued job. Worker/configured timeout classification remains the known bounded guarantee; future serialized timeout overrides are not certified. No hypothetical future-code finding assigned.

## 31. Focused tests

Fresh Windows `php artisan test --compact` on QueueWorkerSafetyTest, QueueFailoverSafetyTest and QueueConsumptionCoverageTest: **71 passed / 295 assertions**, duration40.69s, exit0. Test process was launched before the native red; by STOP it had already finished, and collecting its final output did not launch another gate. Escalation was used for Windows bootstrap readability. `focused-tests.log`/`.exit` retained. Green tests do not override the native red. No new test/application source was added or weakened.

## 32. Static checks

Before STOP: four candidate PHP files syntax PASS, candidate diff `git diff HEAD^ HEAD --check` PASS, explicit-file non-mutating Pint `--test` PASS (`pint-check.log`). No formatter mutation. No additional static/acceptance gates were launched after STOP.

## 33. Retained reds/warnings

G-12 is the retained application red; it was never rerun to manufacture green. Both native readiness controls report0 FAIL/5 WARN (HTTPS fixture configured; testing CAPTCHA, empty approved deployment data, array mail and skipped dependency-audit warnings remain fixture/readiness warnings). Helper PHP shutdown exit137 has OOMKilled=false and is not job-timeout evidence; MySQL shutdown exit0. Infrastructure preparation succeeded without a failed application rerun. Initial preservation console displayed 25/18 mismatches because a PowerShell shorthand compared hashes with literal string `Actual`; corrected property comparison against the unchanged recorded hashes returned0. The initial output remains in tool history; this was an inventory display error, not altered evidence. **FS-01 NOT REPRODUCED UNDER THE QUALIFIED LINUX ENVIRONMENT — ROOT CAUSE NOT PROVEN**. Windows FS-01 was not reopened.

## 34. New findings

**G-12/P2 — Composite cron falsey queue selection and false processing readiness.** Reproduction in fresh PHP8.4/MySQL/PCNTL runtime: same-store failover leaves both queue string `0`, outer no queue key, cron strategy. Null dispatch id2 lands in queue0. `0-observe-before.log`: now1791717255, available_at1791717254, attempts0, reserved_at null. `0-selection-before.log`: coverage proven, timeout qualified, actual command `queue:work 'cron_failover' --queue='0' --stop-when-empty --tries=3 --timeout=60`. `0-readiness.log`: timeout, consumption coverage, processing and scheduler all PASS; summary0 FAIL/5 WARN; exit0. `0-scheduler.log`/`.exit`: actual schedule run DONE/exit0. `0-observe-after.log`: now1791717260, exact same id2/queue0/attempts0/null reservation, failed0, no `0` start or completion. Only the prior emails start/completion remain. WorkCommand falsey option fallback explains observed result. This violates wrong-queue and false-readiness invariants even though the physical store is shared. Stop was invoked immediately upon this observation. No fix, acceptance rerun or later gate followed.

## 35. Source preservation

Final check of all4,965 starting tracked/report/evidence hashes: zero deltas (`final-preservation-deltas.json` empty). No G-01/G-02/G-03/G-07, upload/transaction ownership/compensation, auth/schema/dependencies/npm/migration-policy/sitemap source changes. Source diff confines candidate correction to the four stated paths.

## 36. Asset/probe preservation

Independently hashed before and after:25/25 original assets exact and18/18 frozen probes exact, zero mismatches. `start-assets.json`, `final-assets.json`, `start-probes.json`, `final-probes.json`. IndependentBigAudit remains `86E76D5D77A19639DD43E1D5C387BE902BBBC7504CF60F4A84E719671A0B260E`; IndependentFrozenAcceptance remains `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`. None executed/recreated/edited.

## 37. Git status

Final review branch remains `review/ge0-g11-independent`, exact HEAD7a6d40b0461208bc24bee8c00561f316b6a16e4a, empty staged/tracked unstaged sets. Original untracked reports/assets remain; this requested report adds one untracked report. Evidence remains ignored. Final status is retained. No commit made by reviewer.

## 38. No source changes

Only new reviewer evidence/scripts, disposable runtime/config cache, and this requested report were written. Archived candidate source in fresh fixture is unchanged. New root/schema/container names were used throughout; earlier runtimes stayed stopped and their data/evidence preserved. At finish both owned containers Running=false; owned daemon identity was checked before TERM. All new runtime data and the stranded row remain retained.

## 39. No push/deploy

No push/deploy/merge/reset/clean/stash/rebase/amend; no production migration, dependency changes, external mail, full suite, npm/Composer audit, sitemap/G-03/frozen suites, broad GE-0G or formal GE-0Q run. Auto-deploy ON was respected.

## 40. Exact next action

Implement a narrow G-12 correction so every admitted logical queue matches actual installed WorkCommand selection, add a meaningful regression for string `0` under an outer failover without queue key, and obtain fresh independent review. Preserve this exact red. Subsequent review must freshly execute the outstanding fallback-store, timeout/PCNTL, expiry/terminal failure, overlap, retry, concurrency and ContactMail gates. Combined G/Q remains blocked; do not resume it from this report.

## 41. Final decision

Original emails invariant is corrected, but broader G-11 revalidation fails on independently demonstrated G-12/P2. Required subsequent native gates are intentionally incomplete under the explicit STOP policy.

GE-0 G-11 INDEPENDENT REVALIDATION FAILED — CORRECTION REQUIRED
