# GE-0 G-12 correction report

## 1. Starting identity

Implementation started from `7a6d40b0461208bc24bee8c00561f316b6a16e4a`, parent `e9282cace8d577bb74c99434bd4b120121483acc`. Created `fix/ge0-g12-queue-name-semantics` from that exact HEAD. Read the local G11 correction and fresh independent revalidation reports before editing. The independent report proved G12/P2 and blocked combined G/Q qualification.

## 2. Preservation

No reset, clean, stash, rebase, amend, asset replacement, evidence deletion, or frozen-probe execution. `storage/app/ge0-g12-correction/start-preservation.json` records 5,033 existing files. Final comparison found exactly one existing file changed: `app/Support/QueueConsumptionCoverage.php`. All prior reports, evidence, lockfiles, configurations, tests, assets and inventoried probes remain unchanged. New evidence has its own directory and runtime root.

## 3. G12 exact reproduction

The fresh fixture first ran the exact G11 source, before copying the correction. `baseline-before.log` records MySQL `jobs.id=1`, queue string `"0"` (`HEX=30`), attempts 0, reservation null. The composite leaves shared `mysql.jobs/0`, with no outer queue key. `baseline-selection.log` falsely classified coverage proven and scheduled `queue:work 'cron_failover' --queue='0'`. Readiness returned 0 FAIL / 6 WARN, including processing and scheduler PASS. Scheduler exited 0; the same row remained untouched, with no handler events. The original independent reproduction remains preserved separately.

## 4. Proven root cause

The G11 tuple comparison correctly identified the dispatch store but assumed that its CLI queue string was also the worker's effective queue. Symfony parses `--queue=0` as string `"0"`; Laravel's falsey fallback then selects the outer connection queue, or the configuration getter's missing-key default `"default"`. That effective name differs from the leaf's stored queue `"0"`.

## 5. Laravel source semantics

Installed source is the authority: `vendor/laravel/framework/src/Illuminate/Queue/Console/WorkCommand.php:437` uses `$this->option('queue') ?: config-get("queue.connections.<connection>.queue", 'default')`. There is no second falsey fallback after the configuration getter. `DatabaseQueue.php:674` resolves `enum_value($queue) ?: $this->default`; this applies to both dispatch and pop. `DatabaseConnector.php:38` directly reads the configured queue key. `FailoverQueue.php:258` pops only its first child while forwarding the queue argument. QueueManager and DatabaseManager also fall back from falsey connection names. Actual vendor `getQueue` and actual Symfony `ArgvInput` are compared with the new resolver in focused tests. Official Laravel 13 queue documentation was consulted before editing; Boost search-docs was unavailable in this session.

## 6. PHP truthiness

Relevant falsey values include null, false, integer 0, empty string and string `"0"`. Strings `"00"`, `"01"`, `"123"`, a space, and `" false "` are truthy. The correction does not trim, cast, or apply a blanket numeric-name ban. Present null/false/zero configuration values differ from a missing key.

## 7. Configured queue versus worker queue

Coverage now distinguishes the leaf dispatch tuple, proposed CLI argument, Symfony-parsed value, outer configured fallback, and Laravel-effective worker selection. Only an exact string match between effective selection and the already validated dispatch queue can obtain a certificate. No approximate comparison or coercion is used.

## 8. Shared resolver design

`resolveWorkerQueue()` parses the proposed option against the installed WorkCommand definition and mirrors its installed fallback expression. `classify()` uses that result after the existing graph and physical-store checks. The existing scheduler command builder, execution-time revalidation and ProductionReadiness all consume this classification. Diagnostics expose the parsed and effective values. Falsey queue/database connection names are rejected because their runtime connection selection would fall back elsewhere.

## 9. String zero

The reproduced composite with a missing outer queue is now unsupported: effective worker queue `default` differs from stored `0`. Corrected readiness fails processing and scheduler; scheduler exits 1 before reservation. The baseline row remains unchanged even after all subsequent controls. Conversely, native direct `0`, alias `0`, and composite `0` with an explicitly matching outer queue all drain and complete. This is supported by exact framework behavior, not a special-case bypass.

## 10. Integer zero

Integer 0 is rejected as malformed queue configuration. Native MySQL dispatch coerces it into stored string `0`, but readiness does not certify a typed non-string queue. The resulting row remains attempts 0, reservation null, with no handler events after scheduler refusal.

## 11. Empty string

Empty configured queue remains unsupported under the existing unambiguous-selection policy. Native dispatch stores an empty queue; scheduler refusal leaves it untouched. No invented `default` replacement is applied to that stored value.

## 12. Null and missing queue

Configured null causes native dispatch to fail the jobs.queue non-null constraint. A missing leaf queue key causes the installed DatabaseConnector's undefined-key error. Both are retained negative controls and fail coverage/readiness. A missing outer queue key is different: WorkCommand's configuration getter supplies `default`; a present null outer key stays null. Focused tests cover present null, empty, integer-zero and false outer fallbacks without coercing them into a certificate.

## 13. Default

Native configured `default` stores `default`, selects `default`, reserves on attempt 1, completes, and deletes the row. Processing and scheduler readiness agree with that selection.

## 14. Double zero

Native `00` is stored as string `00` (`HEX=3030`), survives option parsing and worker selection, completes on attempt 1, and is deleted. It is supported on direct, alias, composite and nested paths in focused tests.

## 15. Numeric-looking names

Native `01` and `123` retain their exact strings and drain. Focused tests cover these on all four connection forms. Comma-containing queue names remain unsupported because workers interpret them as priority lists rather than one literal logical queue; the native literal `emails,default` row remains untouched after refusal.

## 16. Whitespace

Native queue `" "` and `" false "` retain their exact bytes and complete through the escaped scheduled command. Neither trimming nor boolean-text interpretation is introduced. Existing control-character rejection is preserved.

## 17. Explicit dispatch queue

Native corrected probe uses Laravel's Bus Dispatcher contract and real jobs with `onQueue()`. Explicit `onQueue('0')` on a direct connection configured `emails` stores `emails` through DatabaseQueue's falsey fallback and drains. Explicit `onQueue('emails')` on a connection configured `default` stores `emails`; the certified default worker leaves it attempts 0 / reservation null. Readiness continues to state that explicit queue/connection overrides require separate consumers. Its default-dispatch certificate is not a claim that every explicit queue is consumed.

## 18. Scheduler behavior

Supported cases retain the explicit selected connection, escaped queue name, stop-when-empty, tries 3 and timeout 60. Unsupported effective selections refuse execution before reservation. G11 captured-plan revalidation is retained. Native scheduler completion is corroborated by raw PDO row deletion and exactly one start/complete pair, not inferred from exit 0.

## 19. Readiness behavior

Supported native selections show processing PASS and scheduler PASS. The reproduced unsupported zero composite shows processing FAIL and scheduler FAIL, with the exact parsed/effective discrepancy in its diagnostic. Malformed, null, missing, empty, integer-zero, false and comma configurations cannot obtain a processing certificate. Native capabilities and store-availability checks continue to apply separately.

## 20. Direct database

Native direct `emails`, `default`, and string `0` controls succeed. A direct worker's configured fallback can preserve `0`; it is incorrect to claim Laravel can never poll that queue. The correction preserves this behavior.

## 21. Alias

Native direct alias `emails` and alias `0` succeed. Alias identity and configured database/table/logical queue continue to be resolved through the existing physical-store classification. Falsey alias names are conservatively refused because QueueManager would select its default connection.

## 22. Composite coverage

Native `emails` and nested `emails` scheduler controls succeed, as does the explicitly matching outer-zero composite. A missing outer-zero fallback is refused. A composite CLI invocation without any `--queue` still polls its outer default; it is not equivalent to the certified scheduler invocation with explicit `--queue=emails`. Separately retained native observations prove that distinction.

## 23. Physical-store preservation

The database connection / jobs table / logical queue tuple invariant remains. Mixed stores, non-database leaves, forwarded queues, malformed graphs and cycles do not become certified merely because the worker queue expression matches. G11's physical-store regressions remain unchanged and pass.

## 24. G11 preservation

`QueueConsumptionCoverageTest.php` is unchanged: 19 tests, 114 assertions PASS. Existing scheduler and readiness source files are unchanged. The prior `emails` fix continues to complete natively. G11 reports and original runtime evidence retain their initial hashes.

## 25. G10 preservation

`QueueFailoverSafetyTest.php` is unchanged; the combined unchanged G09/G10 run passes 52 tests / 181 assertions (G10 38 / 138, G09 14 / 43). Native absent-PCNTL stock failover, direct, alias and same-store composite reject daemon, once, listener and scheduler entrypoints before reservation. Readiness also refuses qualification. Native malformed and cyclic connections refuse worker, scheduler and readiness.

## 26. G09 preservation

The native safety guard and worker/listener classes are unchanged. PHP 8.4.26 absent runtime reports PCNTL/alarm/signal/async unavailable. Capable runtime reports them available, and the functional alarm fires in approximately one second. Native direct, alias, composite and nested jobs with one-second job timeout fail via TimeoutExceededException, worker exit 137, one attempt/start, no completion, removal from jobs and a new failed_jobs record.

## 27. Native PDO evidence

Own runtime: `/var/tmp/ge0g-g12-correction-20261011`; own containers `g12-mysql`, `g12-absent`, `g12-capable`; MySQL 8.4.11, loopback port 33080, schema `g12_correction`, server UUID `687a2dc8-c569-11f1-8def-00155ddb9aa5`. This schema was freshly migrated; extra queue tables are isolated fixture copies, not application schema changes. `control.php` opens raw PDO independently of queue APIs and records exact queue/HEX, attempts, reservation, availability and row identity; handlers record events separately. `native-verification.json` passes 172 assertions across these observations. All logs, exits, timestamps, capabilities, identity, scripts and results remain under `storage/app/ge0-g12-correction/`. Only the verified owned containers and daemon were stopped; all schema and runtime files remain.

## 28. Focused tests

New `QueueEffectiveNameTest.php`: 57 tests / 420 assertions PASS, including actual configuration, dispatch, installed vendor queue selection, pop, readiness and scheduler. Unchanged G11: 19 / 114 PASS. Unchanged G09/G10: 52 / 181 PASS. Total: 128 tests / 715 assertions. The new test file was rerun after formatting and passed. No broad G/Q, formal Q, frozen acceptance or full suites were run.

## 29. Static checks

Both changed PHP files pass syntax checks. `git diff --check` and staged diff check pass. Required mutating `pint --dirty --format agent` passes; subsequent requested non-mutating `pint --dirty --test --format agent` also passes. No dependency changes.

## 30. Retained reds

Retained: original independent G12 finding, fresh baseline false PASS, corrected refusal controls, null SQL constraint failure, missing-key dispatch failure, all native safety refusals and native timeout failures. The initial explicit-dispatch fixture used unavailable `app('bus')`; its error logs remain, and a separate `control-v2.php` uses the Dispatcher contract with new labels. Initial composite timeout commands omitted `--queue`, correctly polled `default`, and left the intended emails timeout rows untouched. Their exits/PDO snapshots and verification-v1 failure remain. Separate explicit-selection commands then exercised those pending rows and proved timeout enforcement. No completed application failure was erased or relabeled as a successful rerun.

## 31. New findings

The prompt's hypothetical double-fallback expression is not the installed implementation: direct configured string zero can work. Missing and present-null configuration differ, and explicit zero dispatch can resolve to the connection's default queue. These distinctions are recorded and tested. No additional correction blocker was found in this narrow verification. Broader qualification and independent acceptance remain pending. Historical status remains: **FS-01 NOT REPRODUCED UNDER THE QUALIFIED LINUX ENVIRONMENT — ROOT CAUSE NOT PROVEN**.

## 32. Source scope

Commit changes only `app/Support/QueueConsumptionCoverage.php` and adds `tests/Feature/QueueEffectiveNameTest.php`: 186 insertions / 5 deletions. No production queue configuration, dependency, application schema, auth, uploads, sitemap, migration policy, G01/G02/G03/G07 source, worker safety source or old test edits. This report is explicitly requested and remains a local untracked artifact, matching prior report handling.

## 33. Assets and probes

All 25 protected assets and all 18 inventoried frozen probe files match their expected SHA256 values; zero mismatches in `assets-probes-final.json`. Big audit hash remains `86E76D5D77A19639DD43E1D5C387BE902BBBC7504CF60F4A84E719671A0B260E`; frozen acceptance hash remains `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`. Neither was executed or edited.

## 34. Git status

After commit, no tracked or staged changes. The 34 pre-existing individual untracked files remain; this requested report adds one, making 35. New runtime evidence is ignored under storage. No history rewrite or old untracked-file staging.

## 35. Commit

`d2bfd4d788b8daac3f10373fcfd33e0cdd6147fd` — `fix(queue): mirror Laravel worker queue semantics`. Parent `7a6d40b0461208bc24bee8c00561f316b6a16e4a`. Branch `fix/ge0-g12-queue-name-semantics`. Narrow two-file commit; G11 was not amended.

## 36. No push or deploy

No push or deployment. Auto-deploy remains ON, so pushing remains prohibited. No broad GE-0G, Q, final full suites or formal GE-0Q resumed.

## 37. Exact next independent review

A fresh independent reviewer must validate exact candidate `d2bfd4d788b8daac3f10373fcfd33e0cdd6147fd`, parent/ancestry and preservation; independently reproduce the G11 zero false certificate and confirm its refusal after correction; prove direct/alias/matching-outer zero and truthy queue selections with native PDO and handler evidence; review missing/present-null/typed-zero/whitespace/comma and explicit-dispatch scope; verify shared scheduler/readiness truth, G11 physical-store checks and G09/G10 native safety/timeout controls. Use separate fresh evidence and retain every red. This implementation report is not independent revalidation or permission to resume combined G/Q.

GE-0 G-12 CORRECTION COMPLETE — READY FOR INDEPENDENT REVALIDATION
