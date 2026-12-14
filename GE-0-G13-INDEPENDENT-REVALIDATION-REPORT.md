# GE-0 G-13 fresh independent revalidation

**PASSED for the requested local correction scope.** Exact candidate `322fc42a242f7624419588e0d7ab7bdc6675043b` truthfully refuses NullQueue and ambiguous connection selections. Native G12/G11/G10/G09 preservation, real retry-after expiry, retry/failure, concurrency and ContactMail gates pass. No new concrete P0/P1/P2 was demonstrated. Combined G/Q was not resumed.

Evidence: `storage/app/ge0-g13-independent-fresh/`. Private retained runtime: `/var/tmp/ge0g-g13-independent-fresh-20261011`. Execution occurred 11 October 2026 UTC, crossing into 12 October Asia/Katmandu. Source files and accepted tests remained unchanged throughout.

## 1. Identity

Verified initial branch `fix/ge0-g13-connection-name-semantics`, HEAD `322fc42a242f7624419588e0d7ab7bdc6675043b`, parent `d2bfd4d788b8daac3f10373fcfd33e0cdd6147fd`. Verified ancestors G11 `7a6d40b0461208bc24bee8c00561f316b6a16e4a`, G10 `e9282cace8d577bb74c99434bd4b120121483acc`, earlier G/Q candidate `6310db2f37534bbebe05ff98b87ff9338bb6123a`. Initial staged/tracked unstaged sets empty; 37 individual untracked paths. Created requested `review/ge0-g13-independent` from exact candidate without rewriting history. Start status, candidate diff, 7,306-path preservation inventory and asset/probe manifests were recorded before native gates.

## 2. Independence

Fresh reviewer agent did not implement G13. Independently selected and authored probes, read installed framework, created fresh runtime/schema, inspected raw PDO/handler evidence and determined verdict. Implementer reports supplied context only. Skill `vendor/laravel/boost/.ai/laravel/skill/laravel-best-practices/SKILL.md` was read and applied; its expressly required read-only rule helper inspected queue/scheduling/config/architecture/testing rules. Boost search-docs tools were absent from available metadata. No application changes were made, so there was no pre-edit documentation requirement to satisfy; installed source governed this acceptance audit.

## 3. Source diff

Independently verified eight files, 311 insertions, 28 deletions: ProductionReadiness, QueueConnectionResolution, QueueConsumptionCoverage, QueueListenCommand, QueueWorkCommand, QueueWorkerSafety, routes/console.php and QueueConnectionResolutionTest. Six existing PHP files changed and two files added. Scope matches the queue/readiness/scheduler/test correction. No auth, upload, G01/G02/G03/G07, transaction ownership/compensation, schema/migration, dependency, sitemap or Q correction edits.

## 4. Required report review

Read G13 correction; G12 correction and independent revalidation; G11 correction and independent revalidation; G10 correction and independent revalidation; G09/Q correction and independent revalidation. Historical chain: timeout capability bypass G10, wrong composite queue G11, falsey queue-zero mismatch G12, reserved connection-name transport mismatch G13. Earlier STOP outcomes remain historical failures. Their implementation greens were not substituted for the fresh controls below.

## 5. Installed Laravel connection semantics

Inspected installed QueueManager connection/resolve/getConfig/getDefaultDriver/connected, QueueServiceProvider, NullConnector, NullQueue, DatabaseConnector/DatabaseQueue, FailoverQueue, WorkCommand, ListenCommand, Worker, Config Repository and Arr::get. QueueManager applies `enum_value($name) ?: default` once, caches the object under the resulting identity, and synthesizes driver string `null` for effective PHP null or literal string `null`. WorkCommand applies its separate positional `?: default` before calling Worker/Manager; its queue getter uses falsey-option fallback to the command-selected connection's configured queue. ListenCommand forwards its original connection while its queue getter applies default fallback; the guarded database listen path remains refused. Repository getters use full dotted paths through Arr; a literal nested key is not automatically equivalent to a full repository path. Failover pop polls only the first child; push tries later children only on exceptions. NullQueue push/pop do nothing. Worker daemon alone registers the qualified PCNTL timeout handler. All 599 Git-archived source paths match exact candidate blobs (`runtime-source-preservation.json`).

## 6. G13 original invariant

Independently inspected original independent evidence under `storage/app/ge0-g12-independent-fresh/`, including null-dispatch, null-after-dispatch, readiness, scheduler and after-scheduler logs. Parent dispatch had both explicit overrides null, returned null and stored no row; actual child class NullQueue, yet timeout/coverage/processing/scheduler were certified. Ready jobs.id1/emails remained attempts0/unreserved after admitted scheduling. This historical independent evidence is already decisive and preserved by hash. A fresh parent rerun was deliberately omitted under the user's explicit historical-evidence option: repeating the unsafe parent would add no needed causal proof and require another execution fixture. Current correction controls were all fresh; historical evidence is not labeled as a fresh reproduction.

## 7. Reserved string null

Deceptive `connections.null` configured database/mysql/valid table/emails/retry90 still resolves actual NullQueue. Fresh direct Manager push and normal Bus default dispatch return null and persist no row. Timeout, consumption, processing and scheduler readiness FAIL; schedule:run and explicit positional `null` work refuse, exit1. Evidence: reserved-* and bus-reserved-*, cli-reserved-*. No database-processing PASS survives.

## 8. Driver-null connection

Ordinarily named discard with driver **string** `null` resolves NullQueue, discards real Manager/Bus dispatch, has no persistent row, and fails processing/scheduler qualification. This is distinct from a reserved connection name and from malformed actual PHP-null driver configuration. Evidence: discard-* and bus-discard-*.

## 9. Actual PHP null

Under ordinary database default, actual PHP-null argument selects database, resolves DatabaseQueue, persists emails and completes once through actual scheduled work. Separate normal Bus job with no explicit overrides persists and drains once. Native typed WorkCommand capture selects database/emails. Evidence: php-null-* and bus-php-null-*.

## 10. Default null

Default literal string `null` resolves NullQueue for normal no-override Bus dispatch. No row persists; no-argument queue:work and scheduler refuse. Actual PHP-null default separately also resolves NullQueue and remains unqualified. Evidence: reserved-*, bus-reserved-*, default-php-null-* and bus-default-php-null-*.

## 11. Explicit null

Literal positional/application string `null` remains reserved; it does not behave like absent PHP null. Native CLI selection and Manager identity/class are recorded. Guard refuses before reservation; no driver-array shortcut. Evidence: cli-reserved-selection/work and reserved-info/push.

## 12. String 0

Three distinct native paths: explicit WorkCommand positional `0` under database default selects database; explicit Manager application reference `0` also falls back to database and persists there; default itself string `0` can instantiate the configured zero-key DatabaseQueue after the single Manager fallback. Readiness certifies only the ordinary database architecture, which really drains the fallback-dispatched job. Explicit falsey worker reference and falsey default remain conservatively refused; default-zero row stays unreserved. Evidence: zero-*, default-zero-*, cli-zero-* and cli-default-zero-*.

## 13. Integer 0

Native typed ArrayInput/Manager request retains integer0 under ordinary default and resolves database. Integer0 default resolves configured key0 at runtime but receives no operational certificate. CLI transport is naturally a string; separate ArgvInput `0` agrees with the command fallback. No fabricated integer-named qualification. Evidence: int-zero-*, default-int-*, cli-int-zero-* and cli-default-int-*.

## 14. False

Actual false argument falls back to database and the persisted job drains through certified default scheduling. Actual false default can resolve the empty-key configured DatabaseQueue, but is unqualified and the row stays attempts0/unreserved. Typed values are preserved; CLI empty argument is separately refused. Evidence: false-*, default-false-* and corresponding cli controls.

## 15. Empty string

Empty request under database default resolves database and dispatch persists/drains. Empty configured default resolves its empty-key runtime configuration where supplied, yet safely fails certification. Explicit empty CLI work refuses. Conservative refusal is not assigned as P2. Evidence: empty-*, default-empty-* and corresponding cli controls.

## 16. 00

Connection exact string `00` survives native WorkCommand, Manager and escaped scheduler invocation; class DatabaseQueue. Emails row persists, readiness processing/scheduler PASS, one attempt/start/completion and row deletion. No numeric normalization. Evidence: 00-*.

## 17. 01

Same positive proof for exact connection string `01`: DatabaseQueue, persisted emails, actual scheduler consumption exactly once, truthful readiness. Evidence: 01-*.

## 18. Whitespace identifier

Single-space connection remains exact and truthy. Manager and WorkCommand select the space identity; safely escaped scheduler positional argument preserves it. Actual row persists and drains once under truthful PASS. Evidence: space-*.

## 19. Dotted identifier

Literal `connections['foo.bar']` alone is unreachable via full repository path and actual Manager reports unknown connection. Nested foo/bar configuration is reachable, resolves DatabaseQueue and persists, but conservative dotted-name policy refuses readiness/scheduler and leaves the row unreserved. No ambiguous connection obtains a certificate. Evidence: dot-literal-* and dot-nested-*.

## 20. Unknown/missing

Unknown and absent connection config cause native missing-connection exceptions, no persistence, no processing/scheduler PASS and actual worker/scheduler refusal. Malformed scalar configuration produces native TypeError/diagnostics, remains unsupported. Self-cycle terminates through classifiers and refuses all exercised entrypoints. Evidence: unknown/missing/malformed-* and absent-unknown/malformed/cycle-*.

## 21. Cached connection drift

Fresh native class drift: resolve alias as NullQueue, change isolated config to database; actual cached object stays NullQueue, resolution/safety/coverage all refuse. Separate same-class drift: cached DatabaseQueue config queue emails versus current queue changed; exact cached configuration mismatch also refuses all classifiers. Evidence: drift.log and drift-config.log. No stale runtime object received a inconsistent certificate.

## 22. Nested reserved references

Fresh ordered `[null, alias]`, `[alias, null]`, and nested failover containing reserved child all remain unsupported for timeout/physical/logical/processing/scheduling. First-null and nested-first-null discard dispatch; null-last can persist on primary alias, but its uncertified fallback keeps processing/scheduler FAIL and its row untouched. Evidence: null-first/null-last/null-nested-*; separate normal Bus null-first no-op.

## 23. G12 queue semantics

Native direct logical queue string0 persists as HEX30 and drains because its own configured fallback is0. Composite0 without outer queue fallback persists0 but is refused because WorkCommand effective queue would be default; row remains unchanged. Matching outer0 composite drains. Emails, default and composite00 store/select/drain exact names. Present null leaf queue fails SQL non-null constraint; missing queue produces undefined-key connector diagnostic; empty queue really stores empty bytes but remains unqualified. All invalid/unsupported selections refuse scheduling and preserve any stored row. Native WorkCommand typed capture and actual scheduler command are retained per case. Evidence: direct-q0/composite-q0/matching-q0/qdefault/q00/qnull/qmissing/qempty-* plus positive emails cases. No G12 reopening.

## 24. G11 physical/logical coverage

Same-store/emails composite and nested supported topology dispatch, receive truthful readiness PASS and actually drain once. Different table stores and differing logical queues remain incompatible even with qualified timeout capability; readiness/scheduler FAIL and PDO rows remain untouched. Physical equality does not override effective connection/queue semantics. Evidence: composite/nested/different-store/different-queue-*.

## 25. Real fallback dispatch

Unavailable primary table forces real framework push fallback into the valid alias table; raw PDO proves a real emails row. Coverage is incompatible, readiness/scheduler refuse and fallback row remains unreserved. Separate shared-store control throws only during primary payload creation through an external Queue payload hook; Laravel failover genuinely pushes via alias, stores a row visible to primary and actual scheduler completes it exactly once. No application connector/class/source override was used. Evidence: fallback-* and shared-fallback-*.

## 26. G10 absent PCNTL

Real PHP CLI8.4.26 without extension/alarm/signal/async functions. Direct database, alias, supported composite, stock database/deferred, unknown, malformed and cycle work/once/listen/scheduler/readiness each refuse with exit1. Raw PDO before/after proves attempts0, reserved_at null, no start/completion and no fabricated failed record. Valid witnesses were seeded through real alias storage. Evidence: absent-capabilities and absent-<case>-*; 35 independent verification assertions. Later separate positive controls may consume the preserved valid witnesses; this does not relabel the earlier untouched snapshots.

## 27. G10/G09 capable timeout

Real PHP CLI8.4.26 with required PCNTL functions; SIGALRM delivered after1.000322s. Direct, alias and supported composite jobs specify timeout1, failOnTimeout=true, handler2.5s. Each starts once, exits137 through native timeout, writes no completion, deletes its row and creates exactly one terminal TimeoutExceededException record. Evidence: functional-alarm, capable-capabilities and native-<path>-timeout-*; runtime errors are expected test outcomes, not successful job delivery.

## 28. Once/listen

Actual capable direct/alias/composite `queue:work --once` and queue:listen all refuse exit1. Absent counterparts and stock/invalid graphs likewise refuse before reservation. The resolver introduces no bypass into those intentionally unqualified timeout modes. Evidence: native-<path>-once/listen and absent controls.

## 29. retry_after

Completed the previously stopped native gate with isolated retry_after4, timeout1, tries2, failOnTimeout=false. First worker starts attempt1 and times out137; PDO shows actual reservation. Immediate second worker exits0 without re-reservation, preserving exact row and events. After real elapsed expiry, attempt2 starts and times out137, produces one terminal timeout failure, removes the row and never completes. Recorded start times1791742807.754951 and1791742814.809568, no timestamp rewriting. Evidence: expiry-* and results/expiry.jsonl. Exit sequence137/0/137 is checked independently.

## 30. Success/retry/failure

Real qualified direct/alias/composite paths each pass success(1 attempt,1 completion), fail-once(2 attempts,1 completion), permanent failure(3 attempts,0 completions,1 new failed row). Workers consume only the independently configured native queue, preserving unrelated sentinels. PDO failure increments and handler events agree; worker exit0 is never treated as job-success proof. Evidence: native-<path>-success/retry/permanent-*.

## 31. Concurrency

Two actual qualified database workers PIDs2273/2274 consume10 queued jobs. Both participate. Every job writes exactly one start and completion at attempt1, no duplicate final effect, queue empty for native queue and no unexpected failed record. Evidence: batch-before/after, batch-worker-a/b and results/batch-0 through9.jsonl.

## 32. ContactMail

Real App\Mail\ContactMail with established dataType=contactMail payload queued through alias/emails with explicit array mailer. PDO sees a real jobs row; actual scheduled alias worker consumes it, no failure increase. Exactly one MessageSent observed, subject Fresh acceptance mail, transport array, worker PID2352. External observer provider exists only in the disposable cached fixture and inherited probe ini; application source unchanged. Array transport performs no external delivery. Evidence: contactmail-* and results/mail-events.jsonl.

## 33. Job-specific timeout boundary

Fresh app/config search found ContactController queueing ContactMail without explicit connection/queue overrides; no current application queued job defines timeout or retryUntil violating job timeout<retry_after. Native test-only jobs are external probes. Guard validates command/configured leaves and readiness states serialized job timeout caveat; hypothetical future incompatible jobs are not invented as findings. This is the documented boundary, not universal payload timeout validation.

## 34. Readiness dimension audit

Resolver controls effective Laravel connection, runtime class/configuration and driver. Safety controls actual PCNTL and timeout/retry contract. Coverage separately checks every physical database/table and logical queue, including installed effective worker selection. Readiness requires supported timeout, proven coverage, available selected store, cron strategy and matching admitted scheduled command. Real matrix proves these dimensions can fail separately: qualified timeout with incompatible stores/queues still processing FAIL; static coverage proven without PCNTL still processing FAIL; reserved/null transport never database PASS. Cached class/config drift refuses. Scheduler filters refresh and before-hook revalidate selection; no separate manual transport approximation remains.

## 35. Pending counts

Source queries only a proven tuple and labels counts informational; unsupported cases cannot override processing/scheduler FAIL. Fresh reserved/null, dotted, incompatible stores/queues, falsey defaults and malformed cases all remain FAIL regardless of actual persisted/countable rows. Different-store/default-table availability cannot manufacture coverage. No consequential false PASS reproduced.

## 36. Focused tests

Independently discovered unchanged five files: QueueWorkerSafetyTest, QueueFailoverSafetyTest, QueueConsumptionCoverageTest, QueueEffectiveNameTest, QueueConnectionResolutionTest. Fresh Windows `php artisan test --compact` run: **165 passed,969 assertions,14.93s,exit0**. No suite repetition needed. Native evidence independently exercises runtime boundaries. No broad/full/frozen/G03/Q suites ran. Evidence: focused-tests.log/.exit.

## 37. Static checks

All eight candidate-changed PHP files pass syntax. Parent-to-candidate git diff --check passes; worktree/staged diff checks clean. Explicit-file non-mutating Pint `--test --format agent` PASS/exit0. No mutating formatter. Evidence: syntax.log, diff-check.*, pint.*.

## 38. Every red classification

Expected refusals exit1: unsupported/null/falsey/dotted/incompatible/absent-PCNTL/once/listen gates; these are successful negative controls. Native timeout exit137 and terminal failed rows are expected controls. Deliberate retry/permanent exceptions remain actual failed attempts. Seven final failed_jobs records are exactly3 failOnTimeout+3 permanent+1 expiry terminal; no unexpected failures.

Framework negatives: unknown/missing configuration, scalar malformed TypeError, null queue SQL constraint and missing queue key diagnostics retained in original push logs. Some bootstrap-rendered PHP exceptions have exit0; PDO/diagnostics, never exit alone, determine persistence truth. Readiness warnings for synthetic deployment data/CAPTCHA/CSP/array mail/skipped audits remain warnings, not production acceptance.

Harness/infrastructure reds retained in execution transcript and new evidence: initial WSL sandbox access denied then authorized escalation; attempted nonexistent runtime.sh read; shell-variable quoting in one read-only progress diagnostic lost its runtime argument and inspected broader directories before it was stopped, without mutation; Windows rg glob unsupported then corrected explicit directories; foreach-output-redirection typo left syntax results in transcript, subsequently recorded unchanged syntax; initial matrix script's regex omitted ASCII-table separators and provided no effective false-PASS assertion, corrected by independent immutable-evidence verifier216checks before subsequent native gates; initial copied probe lacked observer-provider configuration and payload dataType until external probe-v2/config preparation, before any mail control. Original copied probe is retained. No completed failing application gate was rerun or assertions weakened to manufacture green. Aggregate report output truncation was corrected through individual/chunked reads.

Shutdown idle helper137 is lifecycle with OOMKilled=false, distinct from native timeout. Historical failures remain preserved. **FS-01 NOT REPRODUCED UNDER THE QUALIFIED LINUX ENVIRONMENT — ROOT CAUSE NOT PROVEN**. It was not reopened.

## 39. New findings

No new concrete P0/P1/P2 demonstrated in reviewed scope. STOP rule therefore did not trigger; every required current-candidate gate completed. Conservative falsey/dotted/unsupported refusal is safe policy, not an assigned defect. Historical parent reproduction is explicitly historical under authorized omission option.

## 40. Source preservation

All7,306 initial source/report/retained-evidence/asset/lock paths independently rehashed: zero deltas/missing paths. All599 archived tracked source files match exact candidate Git blob bytes. Old reports/runtime data/tests retained; no historical daemon/container restarted or mutated. Only new review fixture/evidence and requested report written. Own runtime source came from git archive, vendor/cache inputs copied read-only. MySQL8.4.11/schema g13_fresh_review/loopback33083/server UUID81368a6d-c59f-11f1-88a2-00155ddb94af; fresh synthetic private credentials never printed. Normal migrations only on that newly empty schema.

## 41. Asset/probe/lock preservation

Start/end25/25 protected assets and18/18 frozen identities exact, zero mismatches. IndependentBigAudit `86E76D5D77A19639DD43E1D5C387BE902BBBC7504CF60F4A84E719671A0B260E`; IndependentFrozenAcceptance `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`. Neither executed/edited/recreated. Composer lock `C09827B1A1593405CBFE739CFF085B0AF4ADD386A008CC7A4652EB34D5BBFFFC`; npm lock `7FC3D743AA5B95BBA0AAD8C40A8AD7666AB7EE9C26D0F5FEE6F6F7612FFCB9CD`, preserved. Final manifests and empty preservation delta list retained.

## 42. Git status

Final review branch `review/ge0-g13-independent`, HEAD322fc42a242f7624419588e0d7ab7bdc6675043b, exact parent unchanged. Staged0/tracked unstaged0. All37 prior individual untracked paths retained; requested report adds one, total38. New evidence ignored under storage. No review/source commit made. Own container IDs/mount root and daemon PID/data-root/exec-root verified before stopping only owned services; all data retained. Shutdown artifacts record final stopped states.

## 43. No source changes

No application source, tests/assertions, production configuration, dependencies, schema/migrations, accepted/frozen probes, assets or historical evidence changes. New external probes/cached configs are fixtures, not source corrections. No reset/clean/stash/rebase/amend/merge. Independent check files only read saved evidence. Matrix verification216checks and additional native verification161checks pass.

## 44. No push/deploy

No push, merge, deployment, Hostinger/production access/migration, external mail, dependency install/update, release build or combined G/Q execution. Auto-deploy ON remains respected. No production architecture choice or target-environment certificate. Full suites and formal Q remain subsequent separate work, not hidden acceptance requirements of this narrow review.

## 45. Exact next action

The G13 correction is independently cleared at exact candidate. Resume combined G/Q qualification in its separately scoped task using unchanged candidate and preserved historical reds; perform its outstanding broad/full/release/target gates. Do not infer final G/Q, Hostinger, security/recovery or deployment approval from this queue-only report. No push authorized.

## 46. Final verdict

GE-0 G-13 INDEPENDENT REVALIDATION PASSED — READY TO RESUME COMBINED G/Q QUALIFICATION
