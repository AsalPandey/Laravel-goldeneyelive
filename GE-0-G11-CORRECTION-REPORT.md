# GE-0 G-11 narrow correction report

Implementation verification only. Scope: G-11/P2 queue selection and truthful cron consumption readiness. Evidence: `storage/app/ge0-g11-correction/`; accepted native results are under `final/`, with `v2-*` controls where specified below. Earlier failed or invalid probe attempts are retained and excluded from acceptance.

## 1. Starting identity

Started on `review/ge0-g10-independent`, rather than the attachment's expected branch name. HEAD was exactly `e9282cace8d577bb74c99434bd4b120121483acc`, parent `6310db2f37534bbebe05ff98b87ff9338bb6123a`. Staged and tracked unstaged counts were zero; 32 individual untracked report/asset paths were preserved. Created `fix/ge0-g11-cron-queue-selection` from that exact HEAD. No reset, clean, stash, rebase or amend. Host selection remains DB_CONNECTION=sqlite, QUEUE_CONNECTION=sync, QUEUE_WORKER_STRATEGY=cron; production queue configuration was not changed. Start identity/status, original config and installed worker selection are retained.

## 2. Preserved evidence

Read both G-10 reports and retained the original G11 reproduction and all earlier reports/runtime data. The before-edit manifest contains 622 tracked/report/asset paths. Rechecking the earlier independent review's 2,730-path manifest finds only the two authorized existing source changes: readiness and console scheduling. A separate 331-file digest inventory covers the retained G-10 review evidence. G-09/G-10 guard classes, provider, test files, dependency locks, unrelated source and prior reports remain unchanged. See preservation JSON inventories. Earlier runtimes were not started or modified.

## 3. G11 reproduction

The new fixture first ran the exact e928 scheduler/readiness source against an equivalent graph `subject -> [primary, alias]`, both leaves using mysql/jobs/emails and no outer queue key. Null dispatch created a ready emails row; readiness reported timeout/processing/scheduler PASS and 0 FAIL. Actual old scheduler returned zero, selected default, left the identical row at attempts=0/reserved_at=null and produced no events. Accepted `final/baseline-*` evidence preserves this result.

After correction, that row drained with one start/one completion and no failure. A separate final control used the literal preserved names `cron_failover -> [leaf_emails, leaf_alias]`, with both leaf queues emails and no outer queue key: row 22 was removed, one completion occurred, failed rows were unchanged, and readiness reported 0 FAIL. See `literal-acceptance.json`, `final/literal-*`, and `native-acceptance.json`.

## 4. Root cause

G-10's transport timeout qualification was being used as proof of processing coverage. Failover null dispatch uses the receiving child's queue; an unqualified WorkCommand queue selection uses the outer queue/default. These diverged despite safe timeout capability.

## 5. Laravel queue selection semantics

Installed WorkCommand::getQueue selects explicit --queue or outer configuration/default. DatabaseQueue::getQueue uses a nonempty override or its configured queue and then queue forwarding. Failover pushes try ordered children; pop reads only the first child recursively. The installed DatabaseConnector directly accesses table and queue keys: a missing leaf queue is not safely supplied with default by that connector. Official [Laravel 13 queue documentation](https://github.com/laravel/docs/blob/13.x/queues.md) also instructs operators to run consumers for failover children. Boost search-docs was unavailable; official version-specific documentation and installed source were checked before changes. The Laravel best-practices skill's required rule-reading subagent was used.

## 6. Dispatch queue resolution

The new QueueConsumptionCoverage recursively resolves database leaves, using the configured database connection or database.default when null, and explicit table/queue keys. It terminates on cycles, rejects malformed graphs, unknown/non-database transports, ambiguous/empty/comma-separated/control-character queue names and forwarding that changes the queue. Missing configuration remains unsupported. This certificate covers configured null/default dispatch; job routes, attributes or explicit queue/connection overrides need their own consumers.

## 7. Worker queue resolution

Supported commands explicitly name the selected connection and its proven queue, using Laravel's shell argument escaping. Filters refresh the command for current configuration before admitting execution. A before hook rechecks timeout safety and the captured coverage selection, refusing configuration changes after filtering. The command never silently chooses the outer failover queue.

## 8. Physical-store coverage model

Every reachable database leaf must have the identical resolved database connection name, jobs table and logical queue. A null database connection resolves to the same named default. Different connection names are conservatively incompatible even if their DSNs appear equivalent. Equal driver or queue names alone are insufficient. This proves shared configured row visibility, not service availability or universally healthy fallback transport operations.

## 9. Chosen support policy

Direct database and aliases are supported when selection is valid. Composite database graphs are supported only for the identical tuple above. Other graphs fail closed. No cross-child consumer was built. Stock [database,deferred] remains unsupported. Synchronous dispatch stays synchronous. Readiness no longer certifies externally configured persistent worker selection as proven merely from worker_strategy=persistent; it explicitly reports external selection as unverified and processing/scheduler FAIL.

## 10. Source changes

Four files only: new `app/Support/QueueConsumptionCoverage.php`; `app/Console/Commands/ProductionReadiness.php`; `routes/console.php`; new `tests/Feature/QueueConsumptionCoverageTest.php`. No production configuration, dependency, schema/model, auth, upload, sitemap or migration policy change. Original timeout guard code/tests are byte-preserved.

## 11. Direct database cron

Native primary database leaf uses emails. Null dispatch stores emails; readiness PASS; explicit primary/emails scheduler drains the row with one start/completion, no failed job and no remaining primary-store row. `final/primary-*`.

## 12. Alias cron

Native alias has driver database and queue emails. The alias/emails scheduler drains null dispatch exactly once. Literal connection-name assumptions are not used. `final/alias-*`.

## 13. Default queue cron

Configured framework/application default queue='default' drains normally through explicit database/default selection. A truly missing leaf queue key is instead unsupported: actual native null dispatch raises the connector's missing-key exception, readiness FAILs and cron refuses. It is not silently certified as default. `final/database-*`, `missing_queue-*`, `missing-queue-dispatch.*` and focused tests.

## 14. Same-queue composite

Matching logical queues are necessary but insufficient. The supported native subject and literal cron_failover graphs also have the identical mysql/jobs store. Their commands explicitly select emails. Different-store examples with emails still FAIL processing.

## 15. Differing-queue composite

emails/default leaves are incompatible. Native timeout capability remains PASS, while coverage, processing and scheduler FAIL; schedule:run refuses. Focused tests assert this separation. `final/different_queue-*`.

## 16. Different-store composite

Same queue with jobs/fallback_jobs tables is incompatible. A separate mysql_alias connection name is likewise rejected, even where its fixture DSN matches mysql. Final readiness exits one; no full fallback-store coverage certificate is issued. `different_store-*`, `different_database-*`.

## 17. Same-store composite

Native identical database/table/queue leaves drain both primary dispatch and fallback dispatch. The latter physically inserts a row via alias and a fresh primary-only worker sees that same row. This exact condition supports the existing G-10 all-database aliases; it does not generalize to separate stores.

## 18. Fallback dispatch case

An isolated DatabaseQueue subclass throws during primary push; the real Laravel failover path writes through the cached real fallback DatabaseQueue. For the shared store, the cron worker drains the fallback row once. For fallback_jobs, explicit queue:work on the composite polls only the first child's jobs table, exits zero, and leaves the fallback row at attempts=0/null reservation. The selected cron and readiness refuse this topology. This is operation-level fault injection, not a claim that a permanently unavailable primary database can be drained. `same-fallback-*`, `different-fallback-*` and retained control source.

## 19. Readiness timeout result

Original G-10 classification remains independent: capable database/aliases/shared-store composites PASS; absent PCNTL FAIL; deferred, malformed and cycle graphs remain unqualified. Real CLI PHP 8.4.26 capable and absent binaries were checked; functional SIGALRM was exercised. No native capability mocks were used in acceptance controls.

## 20. Readiness processing result

PASS requires synchronous dispatch or qualified native timeout, proven coverage, cron strategy, a matching admitted scheduled command and an available selected queue store. Differing queue/store, absent PCNTL, missing leaf queue, unavailable selected table and unverified persistent selection FAIL. Queue coverage is separately reported, so static selection proof can PASS while timeout capability FAILs.

## 21. Scheduler readiness result

Scheduler readiness uses the same complete processing conditions. Existence of any queue:work event alone is no longer sufficient. Unsupported events are refusal envelopes: their filter/before hook cannot launch a worker. Original every-minute, tries=3, timeout=60 and stop-when-empty behavior is retained for admitted drains.

## 22. Pending counts

Counts query the resolved database connection, table and selected logical queue. They are labeled informational and never certify processing. Unsupported composite coverage reports no generalized fallback count; an available outer/default table cannot reverse processing FAIL. Missing selected store also prevents processing PASS. Explicit priority rows are excluded from the default-queue count and explicitly require another consumer. Focused tests cover these boundaries.

## 23. Explicit worker command

Literal native execution: `queue:work 'cron_failover' --queue='emails' --stop-when-empty --tries=3 --timeout=60`. Names are configuration-derived and safely escaped; emails is not hardcoded. Invalid connection names that could become CLI options/control characters fail closed.

## 24. Overlap lock

withoutOverlapping(10) remains. A held native lock prevented reservation and any job event; releasing it allowed one completion and row removal. Both filter and before paths retain safety checks. `lock-*`.

## 25. Success/retry/failure

Supported native cron success completes once. Valid `v2-cron-retry` starts on attempts 1 and 2 and completes once on attempt 2. `v2-cron-permanent` starts three times, never completes, and adds one failed_jobs row. Real exceptions and queue release were used. These are bounded queue controls, not broad architectural qualification.

## 26. Timeout/retry_after

Capable direct, alias and shared-store native workers each start a one-second job timeout, exit137, add TimeoutExceededException failure and never complete. Cron timeout likewise adds failure without completion; scheduler's own zero exit is not used as proof of job success. Worker contract remains timeout60/retry_after90, with the existing job-specific timeout caveat.

For real expiry, failOnTimeout=false leaves the row reserved at attempt1 after timeout. An immediate second worker does not reserve it. After an actual 91-second wait, attempt2 completes exactly once, removes the row, and a final worker produces no duplicate. Actual event times span approximately 93.9 seconds from first start to recovery. No reservation timestamp was rewritten. `v2-expiry-*`.

## 27. ContactMail

A real App\Mail\ContactMail with contactMail payload was queued using array transport on alias/emails. Before snapshot shows its emails row; actual scheduler removes it without a failed-job increase. Array transport uses no external email service. `mail-*`.

## 28. G10 preservation

Unchanged QueueFailoverSafetyTest: 38 tests/138 assertions PASS. Native absent direct/alias/shared-store/stock failover work, once, listen and scheduler refuse; all real pending rows remain unchanged. Capable once/listen refuse for direct/alias/shared-store. Capable native daemon timeouts pass. Actual malformed/cycle workers refuse. Stock deferred fallback is not broadened. G-10 timeout code and tests are unchanged.

## 29. G09 preservation

Unchanged QueueWorkerSafetyTest: 14 tests/43 assertions PASS. Native direct database without PCNTL refuses work/once/listen/scheduler before reservation. Capable direct job terminates through native timeout with no forbidden completion. Original command/provider guard wiring remains unchanged.

## 30. Focused tests

New QueueConsumptionCoverageTest: 19 tests/114 assertions PASS. Combined requested files: 71 tests/295 assertions. Coverage includes direct/alias/composite null dispatch, explicit overrides, missing/default selection, equal/different queues/stores, cycles/malformed/forwarding, scheduler command, selection drift, native capability separation, informational pending counts, unavailable selected table and invalid connection arguments. Singular files were rerun after their relevant changes. SQLite/mocks prove focused branches; separate native controls prove real execution.

`native-acceptance.json`: 53 checks, zero failures, plus the separate passing literal-name acceptance. No full G/Q or final full suite ran.

## 31. Static checks

All four files pass PHP syntax on Windows and Linux. git diff --check and staged diff --check pass. Required mutating Pint --dirty --format agent ran; subsequent non-mutating Pint --dirty --test passes. Final Linux fixture source hashes match workspace source bytes. Static/test logs are retained.

## 32. Retained reds

Initial implementation tests exposed the wrong ProcessUtils namespace and repeated consumption of Artisan::output; both were corrected and affected tests rerun. Initial native subprocess probe loading failed, producing incomplete serialized objects; all first-attempt evidence and schema g11_correction were retained and excluded, and final acceptance uses a fresh g11_final schema with an inherited probe-only PHP ini.

Some initial final-schema mode controls had reversed probe CLI arguments and failed before dispatch; they are retained, excluded, and replaced by distinct v2 controls with actual pending-row snapshots. The invalid empty-row expiry run is not accepted as an expiry control. The corrected expiry control proves real reservation timing. A later attempt to stop the already-finished invalid probe found no such process; no other service was stopped. A PowerShell script-writing option error was corrected without application changes. Expected unsafe refusal exit1, native timeout exit137, permanent failure, fixture readiness warnings and helper shutdown exit137 are retained as their actual classifications. No failing application gate was reclassified by changing assertions.

Historical broader G/Q qualification remains blocked pending independent review. **FS-01 NOT REPRODUCED UNDER THE QUALIFIED LINUX ENVIRONMENT — ROOT CAUSE NOT PROVEN**. This task did not reopen it.

## 33. New findings

No additional application finding assigned. Installed missing leaf queue behavior is represented as unsupported, not an invented successful framework default. General multi-store failover drain is explicitly outside the supported architecture. Explicit overrides and externally selected persistent consumers require separate consumption proof.

## 34. Assets/probes

All 25 original assets match expected SHA256; all 18 frozen probes match expected SHA256. None was modified, recreated or executed. IndependentBigAudit: `86E76D5D77A19639DD43E1D5C387BE902BBBC7504CF60F4A84E719671A0B260E`; IndependentFrozenAcceptance: `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`. Use `final-probes.json` as the authoritative complete inventory.

## 35. Git status

Branch `fix/ge0-g11-cron-queue-selection`. Narrow source/test commit leaves no staged or tracked unstaged changes. Original untracked reports/assets remain; this requested report adds one path, for 33 individual untracked paths. Native evidence is ignored and retained. No original report or asset was staged. Final status and preservation inventories are retained.

## 36. Commit

`7a6d40b0461208bc24bee8c00561f316b6a16e4a` — `fix(queue): qualify cron consumption coverage`. Parent is exact `e9282cace8d577bb74c99434bd4b120121483acc`. Four source/test files, 343 insertions and 12 deletions. No amend. This report is retained outside the source commit, consistent with prior reports.

## 37. No push/deploy

No push, deploy, merge, production migration, dependency change, external email, broad GE-0G/Q run, final full suite or formal GE-0Q. Native fixture used only owned containers and fresh schemas on MySQL8.4.11 loopback33071, server UUID `97d963f2-c556-11f1-a5ab-00155ddb96fe`; transaction instrumentation/current/history and required grants were recorded. History-long consumer remains NO and no history-long qualification is claimed. PHP runtimes were CLI8.4.26 with actual absent/present PCNTL. Runtime root `/var/tmp/ge0g-g11-correction-20261011` retains both schemas, probes, results and cached inputs. Final literal-name control briefly restarted only the verified owned mysql/capable containers, then stopped them and the own daemon again. All owned containers finish Running=false; no own running workload remains. Earlier runtime services/data were untouched.

## 38. Exact next review

A fresh independent reviewer must review commit 7a6d40b against e9282ca, reproduce the literal cron_failover/emails fixture and direct/alias/default controls, challenge queue/store compatibility and real fallback dispatch, independently verify readiness/count boundaries and all retained timeout/lock/retry/expiry/ContactMail safeguards, and recheck source/assets/probes/evidence preservation. This implementation report is not that independent verdict. Do not resume combined G/Q or formal Q from this report.

GE-0 G-11 CORRECTION COMPLETE — READY FOR INDEPENDENT REVALIDATION

