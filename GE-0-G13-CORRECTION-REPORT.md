# GE-0 G-13 correction report

## 1. Starting identity

Started on `review/ge0-g12-independent` at exact G12 HEAD `d2bfd4d788b8daac3f10373fcfd33e0cdd6147fd`, parent `7a6d40b0461208bc24bee8c00561f316b6a16e4a`. Ancestry includes G10 `e9282cace8d577bb74c99434bd4b120121483acc` and earlier candidate `6310db2f37534bbebe05ff98b87ff9338bb6123a`. Initial staged/tracked unstaged sets were empty; 36 individual untracked reports/assets existed. Created `fix/ge0-g13-connection-name-semantics` from exact G12 HEAD. Read the local G12 implementation and independent reports, G11 reports and relevant G10/G09 evidence. The G12 independent report is authoritative for the G13 reproduction. No history rewrite.

## 2. Preservation

Before edits, inventoried 5,981 existing tracked/report/evidence/asset/lock paths in `storage/app/ge0-g13-correction/start-preservation.json`. Final comparison found exactly six intended existing PHP source changes, matching the commit. No missing paths or other changes. New resolver and focused test were generated with Artisan. All prior tests, reports, failure evidence, assets and locks remain unchanged. No reset, clean, stash, amend, rebase, merge, frozen-probe execution, deletion or recreation. Initial inventory's Git-quoted Unicode path error is separately retained; inventory was rebuilt with `core.quotePath=false` before source edits.

## 3. Exact G13 reproduction

Fresh own fixture first used the exact unmodified G12 archive. Default `subject` was failover `['null','alias']`; both apparent leaves were configured database/mysql/jobs/emails/retry90. Normal dispatch returned null and persisted no row. Coverage was proven and timeout qualified; readiness returned 0 FAIL / 6 WARN with processing/scheduler PASS. A real alias-seeded ready witness `jobs.id=1`, queue `emails`, HEX `656D61696C73`, attempts0/reserved_at null remained identical after the actual scheduled subject/emails drain exited0. No handler effect or failed row. After copying corrected source into this same fresh fixture, timeout/coverage/processing/scheduler all FAIL, scheduler exits1, and the identical witness stays unreserved. It remains untouched at the final observation. Evidence: `baseline-*`, `corrected-*`, `final-baseline-witness.*`. Original independent G13 evidence remains unchanged.

## 4. Root cause

Both classifiers inspected the manually indexed configured array for connection `null` and therefore predicted a database leaf. Actual QueueManager configuration resolution synthesizes driver `null` for that reserved name, ignoring the deceptive database configuration. Failover accepts NullQueue's no-op push without falling back, and its pop uses only the first child. Parsed queue text `emails` was correct; the runtime connection implementation was wrong. Root cause is proven by installed source and fresh native results.

## 5. QueueManager semantics

Installed `vendor/laravel/framework/src/Illuminate/Queue/QueueManager.php:172` applies `enum_value($name) ?: getDefaultDriver()` once. `resolve()` obtains configuration through `getConfig()` and the registered connector, then caches the resulting object. `getConfig():415` always supplies `['driver'=>'null']` for actual null effective name or literal string `null`; otherwise it reads the complete configuration repository path `queue.connections.<name>`. Defaults themselves may remain falsey after that single fallback. Actual requested PHP null, empty, zero and false differ from a truthy reserved string. Shared resolution preserves those types rather than casting them before interpretation.

## 6. WorkCommand semantics

Installed `WorkCommand::handle()` first selects `argument('connection') ?: queue.default`. Worker later asks QueueManager to resolve that selected value, causing the separate Manager fallback. Queue selection uses the command-selected connection, before Manager resolution, and retains G12's exact falsey-option expression. Focused and native probes run the installed WorkCommand with an intercepted final runWorker to capture actual connection/queue selection, then ask the real Manager for its implementation. Actual scheduled workers also execute normally against PDO-observed rows.

## 7. NullConnector and NullQueue semantics

QueueServiceProvider registers NullConnector; its `connect()` returns NullQueue. NullQueue push/pushRaw discard and return null, pop returns no job, and size is zero. This is not persistent asynchronous processing. Native reserved-name and ordinary driver-null cases both resolve to `Illuminate\Queue\NullQueue`, dispatch returns null, no new database row or effect appears, and no processing certificate is issued. The [official Laravel 13 documentation](https://github.com/laravel/docs/blob/13.x/queues.md) also describes the null driver as discarding queued jobs; installed source and native evidence govern this correction.

## 8. Shared connection resolver

New `App\Support\QueueConnectionResolution` exposes requested typed value, WorkCommand-selected value, Manager-selected value, effective configuration/driver/installed implementation, support status and diagnostic. Root classification uses both fallback layers; recursive children use Manager-only resolution. It uses the real configuration repository path and reserved-name behavior. Typed invalid references, falsey named selections, dotted names and unsafe CLI references fail closed. NullQueue is explicitly non-persistent. Standard database/failover/sync connectors are modeled from installed source; no application connector overrides exist. Already-connected Manager objects are checked for exact class/configuration agreement; stale cached objects cannot be certified from changed configuration.

QueueWorkerSafety and QueueConsumptionCoverage both consume this resolver, including every nested child. Readiness, scheduler and worker/listener guards retain raw values until this shared resolution. No independent casting/fallback approximation remains at those entrypoints. No new connection is opened merely to classify configuration; store availability remains a separate readiness check.

## 9. Reserved string `null`

Deceptive `queue.connections.null` database configuration cannot obtain a certificate. Actual Manager implementation is NullQueue. Direct default selection and reserved-child composites fail timeout/coverage/processing/scheduler qualification. The real scheduled drain is refused before reservation. Native explicit worker positional `null` also refuses. No attempt to override Laravel's reserved behavior.

## 10. Driver-null connection

Normally named `discard` with driver string `null` resolves to NullQueue for a different reason. Native dispatch has no persistence/effect; timeout and production processing readiness fail, scheduler refuses. The diagnostic names NullQueue and its discarding behavior rather than treating it as a database alias.

## 11. Actual PHP null

With normal default `database`, an actual PHP null QueueManager argument selects that default and persists an emails row. A real Bus Dispatcher job without explicit queue/connection also persists and drains once. Native WorkCommand selection and Manager identity are database, with DatabaseQueue implementation. This is distinct from the reserved string. Actual null as an absent API argument is supported when its effective default is supported.

## 12. Default `null`

String `queue.default='null'` selects NullQueue. Native default Bus dispatch with both job overrides null returns null and creates no new row. Worker without a positional connection refuses; readiness explicitly describes NullQueue/discarding and fails persistent processing and scheduler. Separately, actual PHP-null default also resolves to NullQueue and remains unsupported.

## 13. Explicit `null`

Explicit QueueManager reference and worker positional string `null` preserve the reserved meaning irrespective of the deceptive configured entry. Native dispatch returns null; explicit work exits1 through the guard. No fake database persistence expectation or drain claim.

## 14. String `0`

Three independently observed cases: under ordinary default database, explicit positional `0` becomes database in WorkCommand and Manager; explicit application reference `0` also falls back to database and persists there. Under default string `0`, Manager uses that default once and can instantiate the configured `.0` DatabaseQueue, storing a real row. The supported-reference policy conservatively refuses falsey named/default selections, preserving G12's protection against certifying a different connection. Explicit CLI `0` is refused by the guard; a normal database-default scheduler still truthfully drains rows dispatched via the framework's fallback. No fictional zero alias is certified, and no claim is made that Laravel can never instantiate `.0`.

## 15. Integer 0

Application QueueManager request integer0 under database default falls back to database; the type is retained in probe/config metadata. Default integer0 remains integer0 through both fallback layers and Manager resolves `.0`. These typed references/defaults are unsupported by the certificate policy. CLI arguments are naturally strings; native command probes record that transport distinction rather than changing configured integer values.

## 16. Empty string

Explicit empty request under database default falls back to database; its real dispatched row is drained by the correctly selected default scheduler. Explicit empty worker selection is conservatively refused. An empty configured default can resolve the configured empty-key DatabaseQueue under installed Manager semantics, but remains unsupported. No imaginary empty-named operational certificate.

## 17. `00`

Truthy connection string `00` remains exact in WorkCommand, Manager and scheduled command, resolves DatabaseQueue, persists on its configured table, completes exactly once, and deletes its row. Readiness PASS and scheduler exit0 are corroborated by PDO and handler events.

## 18. `01`

Same native proof for `01`; exact string identity survives without numeric normalization. No broad numeric-name ban.

## 19. Dot-containing name

Literal `connections['foo.bar']` alone is unreachable through Laravel's full repository dot path and raises unknown-connection behavior. Nested `connections['foo']['bar']` is reachable and natively resolves DatabaseQueue. Both are deliberately unsupported under the explicit connection-reference policy, avoiding ambiguous literal-versus-nested interpretation. PDO shows the reachable nested case persists a real row, while readiness FAIL/scheduler refusal leaves it untouched. Database connection tuple names with dots are likewise fail-closed rather than certifying an ambiguous store.

## 20. Whitespace

Connection identifier single space is truthy and is not trimmed. Real Manager resolves its exact configured database entry; escaped scheduler positional argument preserves it, and its emails row completes once. Native queue-name preservation remains governed by G12; no normalization was added.

## 21. Unknown connection

Unknown and absent configuration produce actual Laravel missing-connection exceptions. Shared resolution fails, readiness fails, scheduler and worker refuse. Malformed composites and cycles remain unsupported. Invalid types such as arrays/objects are refused in focused tests before a fabricated string/config lookup can be certified.

## 22. Direct database

Native ordinary database default uses DatabaseQueue, persists emails, readiness passes all four queue dimensions, actual scheduled command names database/emails, and the row disappears after one attempt/start/completion. Queue default and direct queue0 cases also retain their framework-correct behavior.

## 23. Alias

Native ordinary alias with driver database resolves DatabaseQueue, persists in alias_jobs, selects alias in the scheduled command, completes once and deletes its row. No dependency on literal connection name `database`. Already-cached NullQueue under an alias that is later reconfigured to database is explicitly refused by the focused cache-drift test.

## 24. Dispatch persistence

Raw PDO independently records stored queue/HEX, row ID, attempts, reservation, availability, row deletion, failed records and table counts. Native jobs record start/completion separately. Normal Bus dispatch proves null/discard cases create no new row and ordinary absent-null selection does persist. A no-op return or worker exit0 is never counted as persistence or completion. The primary G13 witness remains intact after correction without a false PASS.

## 25. Scheduler behavior

Qualified paths retain explicit resolved connection, escaped logical queue, timeout60, tries3, stop-when-empty and withoutOverlapping(10). Current-plan filter refresh and execution-time drift revalidation remain. Unsupported connection, timeout, physical-store or logical-queue dimensions refuse before job reservation. Direct work/listen guards now pass raw positional values to the shared resolver, applying the same installed fallback model.

## 26. Readiness behavior

No pre-stringifying of queue.default. Timeout capability, physical/logical coverage, store availability and scheduled processing remain distinct required dimensions. Reserved/null drivers cannot PASS. Invalid references/defaults show FAIL rather than being silently converted into ordinary aliases. Informational pending counts do not override unsupported coverage. Supported direct/alias/same-store/nested paths show native PASS only with actual consumption evidence.

## 27. G12 preservation

Unchanged G12 tests pass:57 tests/420 assertions. Native same-store composite logical queue0 without outer matching fallback remains unsupported with ready row attempts0/reservation null, readiness FAIL and scheduler refusal. Direct configured queue0 does drain as installed framework permits. Emails/default/queue00 drain; null/missing/empty leaf queue configurations remain unsupported. Native scheduled selection probes independently record actual worker queue equal to stored queue for supported cases. No blanket logical-zero ban or queue normalization introduced.

## 28. G11 preservation

Unchanged G11 tests pass:19/114. Native supported same-store emails and nested topology drain exactly once. Different stores and differing queues remain incompatible. Real failover dispatch with unavailable primary table lands on fallback_jobs/emails; physical coverage remains incompatible, readiness processing/scheduler FAIL, schedule refuses, and that fallback row stays unreserved. No fallback persistence success is mistaken for complete cron consumption coverage.

## 29. G10 preservation

Unchanged G10 tests pass:38/138. Native absent-PCNTL database, alias and stock failover refuse daemon/once/listener/readiness/scheduler; raw PDO rows stay attempts0/reservation null without handlers. Unknown/malformed/cycle worker controls refuse. Native capable database, alias and supported composite timeout controls terminate via TimeoutExceededException with worker exit137, one attempt/start, no completion and terminal failed record.

## 30. G09 preservation

Unchanged G09 tests pass:14/43. Native absent direct database work/once/listen remain refused before reservation. Functional PCNTL alarm fires near one second. Jobs with timeout1/failOnTimeout=true and approximately2.5s handler work are terminated natively; no post-timeout completion. Additional in-flight raw PDO observation sees database_jobs.id4, attempts1/reserved_at1791741107, before its timeout failure and deletion.

## 31. Native matrix

Own root `/var/tmp/ge0g-g13-correction-20261011`; own socket/daemon and containers `g13-mysql`, `g13-absent`, `g13-capable`. Native PHP CLI8.4.26, MySQL8.4.11, port33082, fresh schema g13_correction, server UUID `67013e15-c59b-11f1-9e17-00155ddb9a6b`. Migrations ran only against that new empty owned schema. Fixture tables are isolated copies, not application schema changes. Both capability variants, functional alarm, identity, scripts, individual start/end/exit/logs, PDO results and handler evidence are preserved under `storage/app/ge0-g13-correction/`. Only identity-verified own services stopped; data retained. Older runtime roots were not started or modified.

`native-matrix.json` contains35 cases with raw request/type/default, actual WorkCommand and Manager selection, runtime class/driver, dispatch result or exception diagnostic, coverage/timeout, readiness exit and scheduler exit. `native-verification.json`: **329 assertions PASS**.

| Native group | Runtime truth | Readiness/scheduler |
|---|---|---|
| database, alias, PHP-null argument | DatabaseQueue at exact effective normal default | PASS; row drained |
| explicit0/int0/false/empty under database default | Framework dispatch falls back to database | Default database architecture PASS/drains; explicit falsey worker reference refused |
| reserved null, discard driver null, PHP-null default | NullQueue; dispatch discarded | FAIL/refused |
| default0/int0/false/empty | Manager can use configured falsey key; certificate policy refuses | FAIL; persisted row untouched |
| 00,01,space identifiers | Exact truthy DatabaseQueue aliases | PASS/drained |
| literal dotted key | Missing runtime configuration | FAIL/refused |
| nested dotted path | Real DatabaseQueue; deliberately unqualified reference | FAIL; row untouched |
| unknown/missing/malformed/cycle | Actual error or unqualified graph | FAIL/refused |
| same-store/nested composites | FailoverQueue with proven shared emails store | PASS/drained |
| different store/queue and real fallback | Incomplete physical/logical consumption coverage | FAIL; real fallback row untouched |
| composite queue0 | WorkCommand would fall back from0 to outer default | FAIL/refused |
| direct queue0, queue default, composite queue00 | Exact representable worker queue | PASS/drained |
| queue null/missing/empty | Invalid or unsupported leaf queue selection | FAIL/refused |

Readiness always assesses the configured default architecture; it does not certify every explicit probe argument. Supported native commands are separately captured in `*-scheduled-info.log`, avoiding confusion with the explicit `--queue=emails` connection-selection challenge.

## 32. Focused tests

New `QueueConnectionResolutionTest.php`:37 tests/254 assertions, using real installed WorkCommand and QueueManager, real database dispatch/storage assertions, shared default readiness/scheduler, reserved/nested children, dotted lookup and cached transport mismatch. All existing four queue test files unchanged. Final formatted focused set: **165 tests/969 assertions PASS**, duration14.18s. Earlier unchanged regression run128/715 PASS. No broad G/Q or full suites.

## 33. Static checks

All eight changed PHP files pass syntax. Working/staged git diff checks pass. Required mutating Pint dirty format completed; final explicit non-mutating Pint on all changed files passes. Final focused tests ran after formatting. No dependency or production configuration edits.

## 34. Retained reds

Historical independent G09/G10/G11/G12/G13 failures remain byte-identical. Fresh G13 baseline false PASS remains; corrected refusal is a separately labeled post-source control, not a relabeled rerun. Expected null/missing queue SQL/config errors, unknown/malformed reference errors, invalid cyclic dispatch memory-limit failure, native refusal exits and TimeoutExceededException failures remain. Invalid configuration is never granted a certificate.

Harness issues retained separately: Git quoted-Unicode inventory error; initial new-test output buffer consumed repeatedly (13 assertion failures, corrected to capture once); MySQL temporary initialization socket race (resumed against final TCP listener); verifier-v1/v2 matrix serialization attempted to parse exception-rendering output as JSON. Some raw PHP probe exceptions render diagnostics but exit0 through bootstrap handling; the final matrix records those diagnostic failures truthfully, using PDO rather than exit status as persistence authority. Verifier rereads immutable evidence; native failed operations were not rerun to manufacture green. Original scripts, failed logs, verifier versions and notes remain.

## 35. New findings

No additional application P0/P1/P2 demonstrated in this narrow implementation verification. Known invalid-reference/configuration negatives are correctly unsupported. This report is implementation evidence, not fresh independent revalidation or combined G/Q acceptance. Broader retry-after expiry, concurrency, ContactMail and full qualification remain for the separately authorized independent/release gates. Historical status remains **FS-01 NOT REPRODUCED UNDER THE QUALIFIED LINUX ENVIRONMENT — ROOT CAUSE NOT PROVEN**; not reopened.

## 36. Assets and probes

25/25 protected assets and18/18 inventoried frozen probe paths match expected SHA256; zero mismatches. IndependentBigAudit remains `86E76D5D77A19639DD43E1D5C387BE902BBBC7504CF60F4A84E719671A0B260E`; IndependentFrozenAcceptance remains `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`. Neither edited/executed. Composer lock remains `C09827B1A1593405CBFE739CFF085B0AF4ADD386A008CC7A4652EB34D5BBFFFC`; npm lock `7FC3D743AA5B95BBA0AAD8C40A8AD7666AB7EE9C26D0F5FEE6F6F7612FFCB9CD`. All prior reports/evidence and old tests unchanged.

## 37. Git status

Branch `fix/ge0-g13-connection-name-semantics`. After commit no staged/tracked unstaged changes. Original36 individual untracked paths retained; requested report adds one, total37. New fixture evidence is ignored under storage. No old reports/assets staged. Source scope is seven queue/readiness/scheduler PHP files plus one new focused test; six existing files changed and two new files. No auth/uploads/transaction ownership/G01/G02/G03/G07/sitemap/migration policy/dependency/application schema changes.

## 38. Commit

`322fc42a242f7624419588e0d7ab7bdc6675043b` — `fix(queue): mirror Laravel connection resolution`. Exact parent `d2bfd4d788b8daac3f10373fcfd33e0cdd6147fd`. Eight files,311 insertions/28 deletions. G12 not amended. This explicitly requested local report remains untracked, consistent with prior reports.

## 39. No push or deploy

No push, deployment, merge, Hostinger access or external email. Auto-deploy remains ON and pushing remains prohibited. No broad GE-0G, Q, final full suites or formal GE-0Q resumed. Own native fixture shutdown preserved all data.

## 40. Exact next independent review

Fresh independent reviewer must validate exact candidate `322fc42a242f7624419588e0d7ab7bdc6675043b`, parent/ancestry and preservation. Reproduce pre-fix reserved-null default dispatch disappearance and false scheduler certificate; confirm corrected truthful refusal without overriding Laravel. Independently challenge raw/null/zero/false/empty defaults and CLI/Manager layers, dotted names,00/01/space aliases, cached object mismatch, driver-null and nested reserved references. Prove ordinary persistence/drain and unchanged G12 queue semantics, G11 physical/fallback coverage, G10/G09 native refusal/timeout. Complete remaining independent gates specified in that review, including retry-after/concurrency/ContactMail where requested. Preserve every red and stop on a new concrete P0/P1/P2. This implementation task does not authorize combined G/Q resumption or a push.

GE-0 G-13 CORRECTION COMPLETE — READY FOR INDEPENDENT REVALIDATION
