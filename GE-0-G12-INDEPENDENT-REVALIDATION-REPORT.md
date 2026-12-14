# GE-0 G-12 fresh independent revalidation

**FAILED. New G-13/P2: reserved queue connection name `null` receives false database consumption/processing/scheduler certificates while Laravel resolves it to NullQueue.** Acceptance stopped when fresh native evidence demonstrated the discrepancy. No source fix was made; remaining gates are unexecuted.

Evidence root: `storage/app/ge0-g12-independent-fresh/`. Own runtime: `/var/tmp/ge0g-g12-independent-fresh-20261011`. Native observations: 2026-10-11 16:44:54–16:45:00 UTC. This report is narrow queue revalidation, not combined G/Q acceptance.

## 1. Identity

Initial branch `fix/ge0-g12-queue-name-semantics`; exact HEAD `d2bfd4d788b8daac3f10373fcfd33e0cdd6147fd`; exact parent/G11 correction `7a6d40b0461208bc24bee8c00561f316b6a16e4a`. Both `e9282cace8d577bb74c99434bd4b120121483acc` and `6310db2f37534bbebe05ff98b87ff9338bb6123a` are verified ancestors. Created `review/ge0-g12-independent` from exact HEAD. Initial staged/unstaged tracked state empty; 35 individual pre-existing untracked paths retained. Identity, diff and initial status recorded before tests. No reset/clean/stash/amend/rebase/merge.

## 2. Independence

Reviewer agent received no implementation conversation and did not implement G12. Reports were context and claims only. Independently ran focused tests, inspected installed source, wrote new external probes, and created a new daemon/data root/schema/port. Laravel best-practices skill at `vendor/laravel/boost/.ai/laravel/skill/laravel-best-practices/SKILL.md` was activated; its expressly required read-only helper inspected queue/scheduling/config/testing/caching rules and source. Boost/search-docs was not present in available tool metadata. No application changes required documentation lookup before mutation.

## 3. Candidate diff

Exactly two candidate files: `app/Support/QueueConsumptionCoverage.php` and new `tests/Feature/QueueEffectiveNameTest.php`; 186 insertions/5 deletions. Exact candidate diff retained. The source adds parsed/effective worker selection validation and rejects falsey connection/database names. Existing physical tuple checks, readiness, scheduler and native timeout guard are unchanged.

## 4. Actual G12 correction report review

Read `GE-0-G12-CORRECTION-REPORT.md` and G11/G10/G09 reports. Its root cause is the mismatch between leaf dispatch queue and WorkCommand falsey `--queue` fallback. Its direct string-zero qualification distinction is consistent with installed source. Its native acceptance claims are not this review's observations; the requested complete independent gate remains incomplete after G13 STOP.

## 5. Laravel source queue semantics

Installed WorkCommand `getQueue` at lines 437–441 returns `$this->option('queue') ?: config-get(..., 'default')`, with no second falsey fallback. DatabaseConnector directly accesses table/queue keys. DatabaseQueue `getQueue` at lines 674–676 uses `enum_value($queue) ?: $this->default`, then queue routing. FailoverQueue pop at 258–260 delegates only to first child; push tries children on exceptions. Worker splits comma lists without trimming. Symfony ArgvInput preserves option strings. Important additional source: QueueManager `getConfig` at 415–421 always returns driver `null` for connection name `null`, ignoring a configured alias.

## 6. PHP/type semantics

String `0`, integer 0, empty string, null and false are falsey. `00`, `01`, `emails`, `default` and space are truthy. Present null differs from missing key in configuration getters. Current resolver mirrors WorkCommand's option expression, but exact queue text is insufficient when actual transport resolution differs from direct configured-array inspection.

## 7. Original G12 reproduction

Fresh pre-fix/after-fix string-zero native reproduction NOT EXECUTED due G13 STOP. Historical G11 independent evidence remains unchanged; it is not fresh acceptance. Source confirms why outer-missing composite `0` selects default and must be refused.

## 8. String `0`

Source predicts direct configured string `0` survives WorkCommand fallback and DatabaseQueue default; composite leaf `0` with missing outer queue selects default and is refused by correction. Focused tests cover these distinctions. Required fresh native string-zero control NOT EXECUTED due STOP.

## 9. Integer 0

Current coverage requires a string leaf queue and refuses integer 0. WorkCommand can return configured integer zero without an additional fallback; database storage coercion is distinct. Required native typed-control NOT EXECUTED due STOP.

## 10. Default

Source/focused tests support explicit default. Fresh native standalone default dispatch/drain NOT EXECUTED due STOP.

## 11. Null

Configured leaf null is unsupported; installed database connector does not invent a default, and native schema queue is non-null. Present outer null remains null on falsey option fallback. Fresh native queue-value control NOT EXECUTED due STOP. Reserved **connection name** `null` is independently demonstrated in section 37 and is a different boundary.

## 12. Missing

Missing leaf queue is unsupported because DatabaseConnector accesses it directly; missing outer queue defaults to string default. Focused missing-leaf test passes. Fresh native missing-key control NOT EXECUTED due STOP.

## 13. Empty

Configured empty leaf queue is refused; the correction does not normalize it to default. Native empty-string control NOT EXECUTED due STOP.

## 14. `00`

Truthy exact string, supported by source and focused tests. Fresh PDO/worker/scheduler drain NOT EXECUTED due STOP; no numeric-name overrejection was found in source.

## 15. `01`

Same truthy string treatment, retaining exact bytes. Fresh native control NOT EXECUTED due STOP.

## 16. Whitespace

Source does not trim space; Symfony and Worker preserve it. Focused whitespace cases pass. Fresh native whitespace control NOT EXECUTED due STOP.

## 17. Explicit CLI queue

Installed option/WorkCommand audit establishes `--queue=0` falsey fallback and truthy name preservation. Focused tests compare actual Symfony input and vendor getQueue. Fresh direct native CLI matrix NOT EXECUTED due STOP.

## 18. Explicit application queue

Fresh source search finds ContactController queueing ContactMail without explicit onQueue/onConnection; no existing queued application timeout override found. Classifier explicitly excludes override coverage. Probe normal Bus dispatch has both explicit_queue and explicit_connection null. Native onQueue('0') control NOT EXECUTED due STOP.

## 19. Comma/multi-queue boundary

Worker interprets commas as priority lists; correction rejects comma-containing leaf queues. Focused matrix passes. Native comma storage/refusal control NOT EXECUTED due STOP.

## 20. Direct database

Required default/emails/00 direct native acceptance NOT EXECUTED due STOP. Real database leaf `real_leaf` seeded ready row id1/emails for the demonstrated consumption challenge; it is not a complete direct drain acceptance.

## 21. Alias

Fresh challenge proves a configured alias named `null` does not resolve to the configured database transport. Required ordinary alias supported/unsupported matrix NOT EXECUTED due STOP. Alias support must reflect actual QueueManager semantics.

## 22. Composite

Native `subject -> [null, real_leaf]`, each configured mysql/jobs/emails/retry90, is certified proven and qualified. Actual first transport is NullQueue. Scheduler executes its admitted explicit emails command but never reserves ready row id1. Ordinary same-store/emails, zero and incompatible composite matrices NOT EXECUTED due STOP.

## 23. Fallback dispatch

Normal null/default Bus dispatch through subject returns null and creates no job or handler effect, because NullQueue's push succeeds as a no-op and no fallback occurs. This is native default dispatch, not an explicit override. Requested unavailable-primary real database fallback control NOT EXECUTED due STOP; no fallback-drain pass is claimed.

## 24. Physical-store coverage

The existing tuple equality checks remain, but they compare configuration aliases rather than guaranteeing actual QueueManager transport identity. Reserved-null challenge demonstrates that equal configured tuples can falsely imply shared actual storage. Different-store and differing-queue source rejection remains; requested native controls NOT EXECUTED due STOP.

## 25. Readiness matrix

Fresh native completed row: subject configured leaves queue emails, effective CLI worker queue emails, native PCNTL present, timeout status qualified (null:database, real_leaf:database), coverage proven, processing PASS, scheduler PASS, exit0, summary 0 FAIL/5 WARN. Actual null child transport NullQueue; normal dispatch produces no row. This is a false certificate. All requested additional native matrix rows NOT EXECUTED due STOP. Existing 128 focused tests are supplemental.

## 26. Scheduler commands

Actual scheduled command: `queue:work 'subject' --queue='emails' --stop-when-empty --tries=3 --timeout=60`. Verbose schedule:run shows execution, 3s DONE, exit0; raw PDO after shows id1/emails unchanged at attempts0/reserved_at=null, no failed rows/events. Source retains withoutOverlapping(10), filter refresh and before-hook revalidation. Exit0 is not consumption proof. Held-lock/release controls NOT EXECUTED due STOP.

## 27. G11 preservation

Unchanged G11 focused tests pass within fresh 128-test run. Source contains the original emails selection correction. Native ordinary emails/shared-store/different-store/differing-queue/pending-count preservation NOT EXECUTED due STOP. G13 demonstrates that configured primary identity can still create a wrong-consumption certificate.

## 28. G10 preservation

Unchanged G10 focused tests pass. Fresh native absent-PCNTL/alias/composite/malformed/cycle timeout controls NOT EXECUTED due STOP. Challenge's timeout classifier labels null:database despite actual NullQueue; no runtime timeout acceptance is inferred.

## 29. G09 preservation

Unchanged G09 focused tests pass. Fresh absent work/once/listen/scheduler and capable timeout1/work2.5 controls NOT EXECUTED due STOP. PHP8.4.26/PCNTL presence in challenge is not functional alarm/native timeout acceptance.

## 30. Timeout/retry_after

Challenge uses configured retry_after90 and scheduled timeout60. Bounded native expiry/immediate-second-worker/terminal failure gate NOT EXECUTED due STOP. No reservation timestamp was rewritten. Source search found no current application job timeout conflicting with retry_after.

## 31. Success/retry/failure

Required ordinary success/retry/permanent native matrix NOT EXECUTED due STOP. Normal subject dispatch disappears and scheduler's exit0 leaves ready work untouched; neither is counted as job success.

## 32. Concurrency

NOT EXECUTED due STOP. No two-worker participation/exactly-once certificate.

## 33. ContactMail

Read actual ContactMail and application dispatch locations. Real queued array-mail MessageSent gate NOT EXECUTED due STOP. Fixture mailer array; no external email sent.

## 34. Focused tests

Fresh unchanged `php artisan test --compact` on QueueWorkerSafetyTest, QueueFailoverSafetyTest, QueueConsumptionCoverageTest and QueueEffectiveNameTest: **128 passed /715 assertions**, duration11.55s, exit0. Independently discovered these four current queue files. Tests passed before native G13 proof. No focused/full/broad gate ran after STOP.

## 35. Static checks

Both candidate PHP files pass syntax. Worktree git diff --check passes. Explicit non-mutating Pint `--test --format agent` on both files passes. No mutating formatter/source change. Exact native application classifier and installed QueueManager hashes were compared with workspace source during preservation.

## 36. Every red/warning classification

G13 native dispatch no-op plus false readiness/failed drain: application P2, blocking STOP. Initial sandbox WSL access denied: permission boundary, authorized escalation; no failed application assertion. Initial PowerShell property comparison printed all inventory rows because it compared to literal text; corrected property-to-property comparison finds zero hash mismatches. Aggregate prior-report output truncation was navigation/output handling, with individual substantive reports inspected separately. Docker host-network/iptables and MySQL local CA warnings are fixture observations, not deployment evidence. Readiness's five local data/CAPTCHA/CSP/mail/audit warnings remain warnings; none explains the queue mismatch. Idle helper shutdown137 with OOMKilled=false is lifecycle, not timeout evidence. No completed application red was rerun to green.

Coordinator also reported a tool-level content flag/interrupted orchestration before the native challenge. No application result was inferred from that external interruption. Continued ordinary authorized local Laravel APIs/PDO controls in the owned fixture, without bypassing controls or changing source. Available execution transcript retains that handoff.

## 37. New findings

**G-13 — P2 — reserved queue connection `null` bypasses actual transport identity and produces false configured-store/processing/scheduler certificates. Root cause PROVEN.** This is newly demonstrated in review, not a claim that G12 introduced QueueManager's longstanding reserved-name behavior.

Exact unmodified candidate fixture: subject failover children `['null','real_leaf']`; both configured driver database, connection null (effective mysql), table jobs, queue emails, retry_after90. Real PHP CLI8.4.26 with PCNTL, MySQL8.4.11, fresh schema g12_fresh_review, port33081, server UUID cb6213dc-c592-11f1-ab6e-00155ddb9ec3.

1. Actual QueueManager connection('null') is Illuminate\Queue\NullQueue, independently reported by native probe.
2. Bus Dispatcher dispatches real ShouldQueue job with no explicit queue/connection; id null, no stored row, no effects/failure. Subject coverage remains proven with mysql.jobs/emails; timeout qualified.
3. Real readiness reports Queue consumption coverage PASS, Queue processing PASS, Scheduler readiness PASS; exit0/0 FAIL.
4. Real database leaf inserts id1/emails, HEX656D61696C73, attempts0/reservation null, available_at1791737096 <= observation time.
5. Actual scheduled subject/emails drain executes, exits0, but after PDO at1791737100 shows identical ready row, no failure/effect. Seed is a store-consumption witness; decisive default-dispatch no-op in step2 has no override-scope ambiguity.

Root: QueueConsumptionCoverage resolve uses direct configured-array lookup at line82 and QueueWorkerSafety at92; QueueManager getConfig415–421 reserves name null independently of configured array. Failover pop258–260 polls only that actual first child. Shared parsed queue resolver validates the queue text while transport mismatch remains unchecked. Readiness must fail closed for this topology rather than labeling configured database aliases as actual runtime transports. Dotted-name mismatch is a source hypothesis only and was not subsequently tested or separately assigned.

Evidence: new review.php/setup.sh/challenge.sh; null-dispatch.log; null-after-dispatch.log; null-readiness.log/.exit; null-before-schedule.log; null-scheduler.log/.exit; null-after-schedule.log; each operation's start/end/exit. No fix made. Acceptance stopped immediately after combined native evidence was inspected.

## 38. Preservation

Start/end independently verify 25/25 original assets and18/18 frozen probe paths, zero mismatches. IndependentBigAudit SHA256 `86E76D5D77A19639DD43E1D5C387BE902BBBC7504CF60F4A84E719671A0B260E`; IndependentFrozenAcceptance `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`. Neither executed. All5310 inventoried prior report/evidence/lock files unchanged. Composer lock `C09827B1A1593405CBFE739CFF085B0AF4ADD386A008CC7A4652EB34D5BBFFFC`; npm lock `7FC3D743AA5B95BBA0AAD8C40A8AD7666AB7EE9C26D0F5FEE6F6F7612FFCB9CD`, unchanged. Source is unchanged according to exact HEAD/clean tracked status. Own runtime/data retained and only identity-verified own services stopped; old roots never started/mutated.

**FS-01 NOT REPRODUCED UNDER THE QUALIFIED LINUX ENVIRONMENT — ROOT CAUSE NOT PROVEN**. Not reopened.

## 39. Git status

Final branch review/ge0-g12-independent at exact d2bfd4d788b8daac3f10373fcfd33e0cdd6147fd. Staged0, tracked unstaged0. Pre-existing35 individual untracked paths preserved; this report adds one. New probe/runtime evidence is ignored under storage. No review commit created.

## 40. No source changes/push/deploy

No application source, tests/assertions, production configuration, dependencies, assets, probes or old evidence changed. Only requested report/new external fixture evidence. No push/deploy/merge/Hostinger access/production migration/external mail. No npm/Composer audit/install/build, broad G/Q, G03/frozen/full SQLite/broad MySQL suites. Normal migrate only on new business-data-free owned schema.

## 41. Exact next action

Separately correct G13 so both consumption and timeout qualification honor actual QueueManager transport identity or explicitly refuse reserved connection names. Preserve G12 string-zero distinctions and physical-store policy. Then fresh independent review must reproduce this exact default-dispatch disappearance/false certificate, verify truthful refusal or proven real consumption, and execute all outstanding G12/G11/G10/G09 native matrix, fallback, retry_after, concurrency and ContactMail gates. Combined G/Q remains blocked; no push authorized.

## 42. Final decision

FAILED — CORRECTION REQUIRED because G13/P2 is concretely demonstrated on exact candidate. Focused green tests and correct string-zero source semantics do not override the native mismatch or complete the stopped required gates.

GE-0 G-12 INDEPENDENT REVALIDATION FAILED — CORRECTION REQUIRED
