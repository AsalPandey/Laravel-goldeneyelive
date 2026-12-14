# GE-0 G-10 narrow correction

Implementation result: G-10 is corrected in commit `e9282cace8d577bb74c99434bd4b120121483acc`. A fresh independent reviewer must revalidate this exact candidate. This report does not resume or certify GE-0G, the Q pre-audit, formal GE-0Q, or deployment.

Evidence root: `storage/app/ge0-g10-correction/`. Corrected native acceptance evidence is under `native-qualified/`; earlier failed fixture attempts remain at the root. `native-verified-results.json` records 57 passing core evidence assertions. Three additional native controls verify direct/alias scheduler drains and nested failover timeout. The two focused PHPUnit files finish with 52 tests and 181 assertions on each tested OS.

## 1. Starting identity

Observed starting branch was `review/ge0-g09-q-independent`, rather than the older implementation branch named in the request. HEAD was exactly `6310db2f37534bbebe05ff98b87ff9338bb6123a`. There were zero staged or tracked unstaged changes and 30 individual untracked assets/reports. Read both G-09 correction and independent revalidation reports before editing. Created `fix/ge0-g10-failover-queue-safety` from the exact requested HEAD. No reset, clean, stash, amend, or rebase. Starting identity/status and original queue/readiness/scheduler source are retained in `start-*.txt`.

The four preceding commits remain intact: `83f68d4d4c6c7616a8e67f444b16c684a2276293`, `5f954c0ed4018fba8a1a9e657566091f41ac2229`, `11b151513a499cc36dd2e87b9168928e501ba86b`, and `6310db2f37534bbebe05ff98b87ff9338bb6123a`.

## 2. Preserved evidence

`preservation-start.json` and `preservation-final.json` cover 1,416 existing paths: 1,380 retained storage files, nine reports, 25 original assets, and both dependency locks. All 1,416 hashes match, with zero missing or changed entries. Separately verified all 18 frozen probe hashes against the preserved independent-review identities. Previous runtimes and their data were untouched.

New native fixtures use `/var/tmp/ge0g-g10-correction-20261011`, a separate Docker root/socket/daemon, MySQL port 33068, fresh credentials, and disposable schemas `ge0g_g10_runtime` and `ge0g_g10_corrected`. MySQL 8.4.11 UUID is `1525f699-c51a-11f1-aa3b-00155ddb9031`. PHP CLI images are 8.4.26, with real absent and present PCNTL variants. Cached images/vendor inputs were copied into the new workspace; no dependencies were changed.

## 3. G-10 pre-fix reproduction

Fresh reproduction used the archived application at `6310db2...`, stock `failover` configuration, absent PCNTL, timeout=1, failOnTimeout=true, work approximately 2.5 seconds, and an actual MySQL jobs row. Before execution: attempts=0, reserved_at=null. The worker completed after **2.5067849159240723 seconds**, printed DONE, exited 0, removed the row, wrote start and completion artifacts, and produced no failed-job row. Evidence: `native-prefixqualified-{before,after}.json`, worker log/exit, and `prefixqualified-{started,completed}.json`.

`native-pre-fix-readiness.log` also preserves the false timeout-capability PASS and exit 0. The earlier initial empty-drain attempts are not accepted as a bypass reproduction; their missing MySQL transaction-observation grants are classified in section 27.

## 4. Root cause

Original `QueueWorkerSafety::assertCanWork` returned immediately unless the outer configured driver was literally `database`. Stock `queue.connections.failover` has driver `failover` and ordered children `[database, deferred]`, so it bypassed the guard despite actual database consumption. Readiness treated return without an exception as proof of timeout safety. Both faults are corrected through the shared explicit classification.

## 5. Framework failover semantics

Audited the installed Laravel 13 source. `FailoverQueue::pop` at lines 258–260 delegates only to `connections[0]`; it does not attempt fallback while popping. Size/list operations also use the first child. `push`, `pushRaw`, and `later` try ordered children and fall back on a thrown Throwable; `bulk` dispatches each job separately. Nested failover is mechanically supported by QueueManager, without built-in cycle detection. A popped DatabaseJob retains its actual DatabaseQueue and connection; release/deletion/failure remain on that child.

Official [Laravel 13 queue documentation](https://github.com/laravel/docs/blob/13.x/queues.md) and [FailoverQueue source](https://github.com/laravel/framework/blob/13.x/src/Illuminate/Queue/FailoverQueue.php) were consulted before editing. Boost `search-docs` was unavailable in the exposed tools; installed package source supplied the exact implementation evidence. A Laravel Best Practices sub-agent read the relevant rules and performed a read-only source review; it found no blocker. This is implementation assistance, not the required subsequent independent acceptance review.

## 6. Effective transport model

The chosen policy is deliberately conservative: inspect **every configured child recursively**, including dispatch fallbacks, and certify only all-database graphs for asynchronous daemon workers. Results explicitly distinguish `qualified`, `unsafe`, `unsupported`, and `synchronous`. A path-local ancestor list detects cycles without mistaking a repeated child in separate branches for a cycle.

Unknown/missing drivers or children, malformed/empty/non-list child collections, mixed sync/database graphs, and unqualified transports fail closed. Each database leaf needs PCNTL and the valid worker/retry contract. Native positive tests use isolated `[database, database_alias]` and nested configurations. Stock `[database, deferred]` remains unsupported with capable PCNTL; there is no operation-scoped exception that silently qualifies its untested deferred dispatch fallback. Production configuration was not changed to manufacture qualification.

## 7. Source correction

`QueueWorkerSafety::classify` resolves the configured graph and returns an explicit status, effective leaf labels, and actionable diagnostic. `assertCanWork` admits only `qualified` or `synchronous`. Existing work/listen command subclasses continue calling that shared guard before invoking the framework parent, preventing reservation on refusal.

Readiness maps only `qualified` to timeout PASS, sync to a truthful not-applicable WARN, and unsafe/unsupported to FAIL. Queue processing and scheduler readiness also depend on qualification rather than merely a registered command. The cron filter now applies the same graph policy to the selected connection and retains its before-hook defense and overlap lock.

## 8. Changed files

Exactly four files are in the new commit: `app/Support/QueueWorkerSafety.php`, `app/Console/Commands/ProductionReadiness.php`, `routes/console.php`, and new `tests/Feature/QueueFailoverSafetyTest.php`. Diff: 369 insertions, 24 deletions. No production queue configuration, provider, job, dependency, model, schema, authentication, upload, or other application source changed. The requested report remains untracked alongside earlier reports; execution probes live in ignored evidence storage.

## 9. Direct database absent PCNTL

Native normal work, once, listen, and schedule:run each exit 1 with a clear refusal. After every invocation the one queued row remains at attempts=0 and reserved_at=null. No start/completion artifact or failed-job row. Evidence: `native-qualified/absent-database-*`.

## 10. Failover absent PCNTL

Repeated all four controls through both stock `failover` and isolated `qualified_failover`. Every command exits 1 before reservation. The database row remains unchanged, with no start, completion, or fabricated failure. Stock diagnostics identify both missing PCNTL and unsupported deferred transport. Evidence: `native-qualified/absent-{failover,qualified_failover}-*`.

## 11. Alias absent PCNTL

The native connection named `database_alias` has driver=database. Normal work, once, listen, and scheduler all refuse identically before reservation, with attempts=0, null reservation, and no side effects or failure row. Classification follows configuration rather than the connection name. Evidence: `native-qualified/absent-database_alias-*`.

## 12. Capable direct database

Verified real PCNTL extension/functions and functional SIGALRM delivery at approximately one second. The direct database worker admits a valid daemon contract. Its timeout job starts once, then exits 137 after a visible one-second timeout, records TimeoutExceededException in failed_jobs, removes the row for failOnTimeout=true, and writes no completion. Success, retry, and permanent-failure controls also pass.

## 13. Capable failover

Isolated `[database, database_alias]` is explicitly qualified and successfully processes real jobs through the native daemon. Timeout=1/work=2.5 seconds exits 137, produces one TimeoutExceededException failed row and no completion. A nested failover also enforces the same native timeout. Stock database/deferred remains refused under the conservative policy. Evidence: `native-qualified/timeout-qualified_failover-*` and `timeout-nested-*`.

## 14. Timeout result

Direct database, alias, all-database failover, and nested failover each demonstrate native timeout execution, rather than a mocked capability result. Worker logs show one-second FAIL and job-timed-out stop. failOnTimeout=true produces immediate permanent timeout failure with no completion. With failOnTimeout=false and tries=3, actual reservation expiry permits attempts 1, 2, and 3; each worker exits 137, no attempt completes, and only the third creates the terminal failed row. Earlier reservations/failure counts are retained separately in `timeout-retry-after-{1,2,3}.json`.

The guard validates invocation/configuration timeout. Arbitrary serialized jobs may override worker timeout; it does not inspect and validate every future job-specific timeout before reservation. The existing job-specific boundary remains explicit in readiness and this report. No worker redesign or unsupported hook was added.

## 15. retry_after result

Every database leaf is checked, including aliases/fallbacks. Configured 60/90 is admitted with PCNTL. Worker values 0, -1, 90, and 91 are refused against retry_after=90. Equal, disabled, negative, missing, malformed, and noninteger retry values fail closed. Valid integer strings are accepted to avoid rejecting legitimate configuration inputs. Unit tests specifically exercise the fallback leaf's contract. Native timeout-retry uses isolated retry_after=2 with worker timeout=1 and actual expiry waits, not manually rewritten reservation timestamps.

## 16. Readiness direct database

Absent PCNTL: Queue timeout capability FAIL and nonzero command exit. Capable PCNTL with valid contract: explicit `qualified` PASS naming `database:database`, with the job-specific limitation. Alias capable readiness likewise names `database_alias:database`. Audits were explicitly skipped because this task is queue-only; warnings are retained, not construed as deployment acceptance.

## 17. Readiness failover

Stock failover never reports timeout PASS after correction: absent PCNTL is unsafe; present PCNTL is unsupported because deferred remains unqualified. Isolated all-database failover reports qualified PASS only with actual capable runtime, listing both effective database leaves. Absent capability FAILs. Unsupported scheduler readiness also FAILs instead of approving a merely registered event.

## 18. Readiness unsupported

Unknown transport produces FAIL with the selected connection, effective label, and actionable qualification reason. Malformed/cyclic graphs likewise never produce qualified status. No secrets are printed. Preserved native readiness outputs distinguish capability PASS from the overall command's separate checks; no omitted check is counted as a release green.

## 19. Scheduler behavior

Cron now intentionally supports qualified database aliases and all-database failover graphs using the selected default connection. This explicit selection extension corrects the old literal-name skip. Sync skips the drain; persistent strategy does not schedule a cron drain. Unsafe/unsupported cron raises a visible refusal before launching consumption.

Native capable scheduler drains succeed for direct database, database alias, and qualified failover. The failover fixture maps its queue option explicitly for the selected fixture queue; production configuration remains unchanged. The unchanged scheduler command uses timeout=60, tries=3, stop-when-empty, and withoutOverlapping(10). Held-lock and unlocked execution are separately proven. No unsupported transport is silently started.

## 20. Once behavior

Absent-PCNTL once controls refuse for direct database, alias, stock failover, and all-database failover before reservation. Capable all-database failover also refuses once because Laravel's runNextJob path does not provide the qualified daemon native timeout semantics. Existing G-09 once tests remain intact.

## 21. Listen behavior

Native listen controls likewise refuse before consumption for all four absent-capability connections. Capable all-database failover refuses with the same unsupported-mode diagnostic. Laravel listen creates once workers with process timeout semantics; this correction does not certify that architecture as equivalent to native job timeout/failOnTimeout behavior.

## 22. Sync behavior

Actual synchronous dispatch completes without PCNTL. The tests also cover sync aliases and cron skip behavior. Readiness labels synchronous dispatch accurately and warns that native daemon timeout enforcement is not applicable, rather than issuing an asynchronous capability PASS. No PCNTL requirement was added to synchronous dispatch.

## 23. Malformed/cyclic controls

Focused configuration tests cover direct/alias/all-database/nested diamond graphs, database/sync and sync/database, database/deferred, unknown primary/child, missing driver, empty/string/associative child lists, integer/empty child names, self-cycles, and indirect cycles. Native contract matrices cover 12 configured connections at five timeout values in each capability runtime, including malformed, missing, mixed, unknown, and cyclic configurations. Unknown async transports are never admitted.

Actual dispatch fallback is additionally exercised: an isolated database primary points at an unreachable local fixture port; push falls back to database_alias. The alias worker then drains that actual fallback job successfully. This proves dispatch ordering separately from primary-only pop; it does not claim that failover pop will discover jobs on a nonprimary child.

## 24. Success/retry/failure matrix

Direct database, alias, and all-database failover each pass success (one attempt, one completion), fail-once retry (two attempts, one completion), and permanent failure (two attempts, no completion, one failed row). Rows are consumed as expected. Handled permanent failures leave worker exit 0 while failed_jobs records the failure; that exit alone is not interpreted as job success. Timeout and retry-after controls are described above; restart exits 0 after receiving the actual restart signal.

## 25. Concurrent worker result

Two real capable failover workers, PIDs 562 and 563, process eight jobs. Indices 0–7 each start and complete exactly once, both PIDs contribute, and no jobs or failed rows remain. Evidence: `native-qualified/concurrent-*`. No duplicate side effect or reservation contention regression was demonstrated.

## 26. ContactMail isolation

A real `App\Mail\ContactMail` with the established `dataType=contactMail` payload is queued on qualified_failover and executed through the actual guarded work command. The queue row is consumed without failure. MessageSent evidence identifies `Illuminate\Mail\Transport\ArrayTransport`, mailer=array, and recipient `recipient@example.invalid`. No external email was sent. The earlier malformed mail fixture failure is retained separately; the accepted control is `contactmail-qualified-*`.

## 27. Static checks and every retained red

PHP syntax checks pass for all four changed files; git diff --check and staged diff --check pass. Project-required mutating Pint fixed only concat spacing in the new test; subsequent non-mutating `pint --dirty --test` passes. New G-10 PHPUnit file: 38 tests/138 assertions pass on Windows PHP 8.4.20 and Linux PHP 8.4.26. Existing G-09 file: 14 tests/43 assertions pass on both. Test code mocks only native capability for branch coverage; actual graph resolution is exercised, and native controls independently prove signals/worker execution.

Retained red ledger:

- Sandbox Git branch creation initially lacked index-lock write access; authorized exact branch creation succeeded outside the sandbox. No unrelated Git action was performed.
- Three Windows PHPUnit attempts could not read bootstrap under the sandbox (`file_exists=true`, `is_readable=false`); the same tests ran with escalation. One attempted WSL inspection also received Access denied, and one shell-quoting inspection failed parsing. Neither altered application state.
- Initial G-10 test run: two failed/35 passed/135 assertions. The alias test wrongly expected the literal direct name, and a sync closure test inspected a pre-serialization local reference. Test expectations/artifact observation were corrected; source did not change for these failures.
- Initial fresh native pre-fix drain and its repeat returned empty despite queued rows because the fixture lacked required G-01 performance_schema SELECT grants/instrumentation. Logs retain the SQL permission denial. Isolated grants/instrumentation were corrected; a newly queued pre-fix job then reproduced the actual bypass.
- Initial native matrix has 38 exit-255 probe failures caused by loading InteractsWithQueue before Composer autoload. All logs/rows are retained in the first disposable schema. A corrected probe and separate second schema/helpers were used for accepted controls.
- First programmatic native verification retained 53 passes/four failures. Two were assertion-string issues (readiness table spacing and lowercase restart wording), corrected against unchanged raw evidence. Two were actual fixture failures: ContactMail lacked required dataType, and the scheduler fixture lacked explicit composite queue selection/inherited probe loading. Original results remain; correctly shaped real queued mail and corrected scheduler fixture controls use new evidence filenames.
- Initial Linux G-09 test run retained one failed/13 passed/43 assertions because container QUEUE_CONNECTION=database overrode the test's unforced sync setting. Reran the unchanged singular file with QUEUE_CONNECTION=sync: 14/43 pass. No frozen/existing test was weakened.
- Expected negative controls retain exit 1 and unsafe/unsupported diagnostics. Native timeout workers retain exit 137 and expected failed rows. Deliberate fail-once/permanent jobs retain their exception evidence. Dependency/readiness warnings remain warnings. Idle helper shutdown exits 137 have OOMKilled=false and are not classified as timeout acceptance evidence.

None of these reds is erased or counted as an original green. The final core verification is 57/57; supplemental native scheduler/direct-alias and nested-timeout controls also pass. Broad G/Q/full suites were not launched.

## 28. G-09 preservation

PCNTL detection, direct database daemon contract, once/listen refusal, pre-consumption command defenses, configured 60/90 relationship, and scheduler overlap lock remain. Original G-09 tests are unchanged and pass. Direct native absent/capable controls were freshly repeated. No job-specific timeout validation guarantee beyond the documented invocation/configuration boundary is claimed.

## 29. Q correction preservation

Npm package/lock changes, migration policy correction, deployment guide, sitemap correction and their tests are unchanged from 6310db2. No npm/Composer audit, build, release package, sitemap/HTTP, broad MySQL, full SQLite default/random, GE-0G, Q pre-audit, or formal GE-0Q acceptance was resumed. Their historical status is unchanged and requires later independent work. G-01/G-02/G-03/G-07/RV-29/RV-30/upload/auth/schema architecture was not edited.

## 30. Assets

All 25 original assets retain their exact expected SHA256 identities. No asset was staged, replaced, deleted, regenerated, or cleaned. `assets-verification.json` records 25/25 matches; the full preservation comparison also includes them.

## 31. Frozen probe hashes

All 18 preserved probe identities match. No original/frozen probe or existing test file changed. `frozen-probes-verification.json` records expected and actual SHA256 values. Newly created execution probes remain distinguishable under G-10 evidence storage and are not substituted for frozen acceptance.

## 32. Git status and retained runtime

Final branch is `fix/ge0-g10-failover-queue-safety` at the commit in section 33. Staged=0; tracked unstaged=0. Original 30 untracked paths remain; the requested report adds one, yielding 31 individual untracked files. Evidence storage remains ignored. Only the four intended source/test paths changed relative to 6310db2.

All five G-10 containers are stopped, both disposable schemas/data directories retained, and the exact daemon was identified by PID/data-root/exec-root then stopped gracefully. MySQL exits 0; idle PHP helpers stop with exit 137, OOMKilled=false. `native-shutdown-*.txt`, daemon identity, and daemon log retain shutdown evidence. No prior runtime was started, stopped, or modified.

## 33. Commit

`e9282cace8d577bb74c99434bd4b120121483acc` — `fix(queue): qualify effective failover transports`.

Parent is exactly `6310db2f37534bbebe05ff98b87ff9338bb6123a`. One narrow commit preserves all four preceding implementation commits. No amend, history rewrite, push, or merge. Report/evidence are retained locally for the independent reviewer.

## 34. No push/deploy statement

No push, deployment, production access, external email, package/dependency change, reset, clean, stash, rebase, or broad qualification run occurred. Normal migrations were used only to prepare the new disposable fixture schemas; no owner/production database was migrated or reset. Prior failure evidence remains intact.

## 35. Exact next independent review

A fresh independent reviewer must start from `e9282cace8d577bb74c99434bd4b120121483acc`, verify its parent/four earlier commits and preserved identities, inspect the conservative all-child policy against the installed framework, and independently reproduce pre-fix bypass versus corrected pre-reservation refusal. Revalidate real capable native timeout/failOnTimeout, direct/alias/nested/fallback cases, all retry contracts, unknown/malformed/cycle refusal, explicit readiness qualification, scheduler selection/overlap, retry/failure/restart/concurrency, and real queued ContactMail array isolation. Review every retained red and the job-specific timeout and custom pending-table boundaries. Pending-job counts still follow the existing outer connection table/default jobs; this task does not certify generalized counts for custom fallback tables.

The subsequent review must make its own G-10 acceptance decision. Only after G-10 is independently cleared may separately authorized remaining G/Q qualification resume. No Hostinger capability, security, recovery, final GE-0G/GE-0Q, or deployment certificate is supplied here. FS-01 remains: **FS-01 NOT REPRODUCED UNDER THE QUALIFIED LINUX ENVIRONMENT — ROOT CAUSE NOT PROVEN**.

GE-0 G-10 CORRECTION COMPLETE — READY FOR INDEPENDENT REVALIDATION
