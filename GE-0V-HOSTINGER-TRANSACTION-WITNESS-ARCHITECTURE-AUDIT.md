# GE-0V / G03 Hostinger Transaction Witness Architecture Audit

Date: 2026-10-13, Asia/Katmandu. **AUDIT + DESIGN ONLY. No equivalent replacement is demonstrated; no implementation is authorized by this report.** Local evidence is ignored under `storage/app/ge0v-witness-architecture/`. No target access, native test execution, source/test edit or deployment occurred.

## 1. Exact candidate

Frozen HEAD `68e646a55d51cf2de794dd2fd3b1a2c73a3f9f25`, branch `review/ge0r-r3-ir001-independent`; required ancestry and clean tracked/staged state remain. Starting preservation captures34,434 files, including complete prior V/H2 reports/evidence, source/vendor/build/caches and protected asset/probe inputs. No branch/history/source change.

Governing materials were read in full in this conversation and reused only after hash verification: both V reports, G03 correction/original/resumed/final runtime reports, final G/Q and exact14 protected transaction/upload owners, provider and slug traits, installed transaction/manager/queue integration. The successful skill-required read-only helper additionally read the exact original RV29/RV30 frozen probe and independent review in full and challenged the proposed alternatives. A new helper encountered capacity twice; the existing qualified helper completed that work. No helper implemented or ran tests.

## 2. Hostinger plan limitation

Owner supplies the definitive Hostinger answer: **Business Web Hosting cannot grant the four required Performance Schema reads to the application DB user**. This supersedes the previous plan-level uncertainty. Governing branch: **H2 TARGET CAPABILITY UNAVAILABLE — SOURCE/HOSTING DECISION REQUIRED**.

Target family remains MariaDB11.8.9/PHP8.4 PDO MySQL. Original application-credential1142 failures and alternative INNODB_TRX1227 remain preserved. No permission retry, support message, grant, global setting or target probe in this audit. The owner chose to keep this hosting target and investigate a source redesign; that authorizes investigation, not implementation or weakened acceptance.

## 3. Original G03 corruption model

1. An upload produced physical bytes and transactional SQL/reference work.
2. Direct native commit made the reference durable while Laravel bookkeeping could still describe the old logical transaction.
3. Reconnect/disconnect retired records through manager rollback callbacks; bookkeeping retirement did not perform the original native rollback.
4. An internal compensation callback interpreted that retirement as cleanup authority and deleted the now-durable file.
5. Later ownership rejection was too late: irreversible compensation had already happened.

The problem therefore includes **the identity and interval of the rollback, callback ordering and authority transfer**, not only distinguishing two completion labels. Same Laravel depth, same Connection, same PDO and a currently active transaction can describe an unrelated newer root.

Accepted protections combine independently observed native root/generation, exact manager/record/PDO/ancestor binding, opaque original child intervals, positive native rollback receipts, complete-batch veto before callbacks and durable/peer reference checks. The G03 exact durable-byte/reconnect control and RV29/RV30 are unchanged requirements.

## 4. Current witness mechanism

AppServiceProvider37–38 globally wires the mysql connector/resolver; MySqlConnector10–12 builds the custom PDO. MySqlPdo31–89 reads own thread, current event, instrument and consumers; a changed `[thread,event]` or observation failure changes generation. The active event must agree with PDO activity. Before native begin94 the witness is mandatory; commit/rollback observe completion. Thus ordinary queue and business root transactions also encounter the current dependency.

Attempt150/305 captures generation;449/503–512 validates exact original owner before rollback/commit;540–608 guards the real commit boundary and marks durability before callbacks. ProvesUploadRollback creates private child scopes and grants authority only after a successful original native interval rollback. The manager's one-use receipts bind exact callback and originating record; Safety83–122 preserves arbitrary batch/listener vetoes.

Private markers already supplement PFS; their existing use is not evidence that they can replace native root identity. Uploaded bytes/pre-start callbacks can precede a completed begin. The current deterministic initial-denial path prevents normal transaction-callback SQL/reservation, not every possible earlier mutation.

## 5. Formal invariant table

For a proposed replacement, PROVEN means the specific property is established by source/accepted evidence, not a new target execution. PLAUSIBLE means a mechanism exists conceptually but its integration is unproven. NOT PROVEN means a material counterexample or missing observation remains. No row certifies the replacement as a whole.

| # / invariant | Required fact | Current PFS contribution plus existing owners | Possible non-PFS substitute / equivalence |
|---|---|---|---|
| 1 Native connection identity | Operation remains on its original native session/PDO | Own thread mapping plus exact PDO comparison | Exact PDO and resolver/session lifecycle tracking; **PLAUSIBLE**, transparent/native replacement closure unproven |
| 2 Root identity | Original root differs from a later root on same PDO | Thread/event tuple | Fresh root token only if every native boundary is mediated; **NOT PROVEN** |
| 3 Root generation | Every completion/replacement revokes old authority | Changed event/root or failed observation increments generation | Per-owner monotonic epoch; **NOT PROVEN** until complete execution mediation |
| 4 Begin ownership | Final begin/record survives pre-start/listener reentrancy | Pre/post generation plus exact parent/record | Opening token and final return checkpoint; **PLAUSIBLE**, partial-success/listener interval gaps |
| 5 Nested/savepoint ownership | Exact original child interval, not reused public name | Stable original root plus private scope | Private child capability under independently proven root; **PLAUSIBLE** only in combination |
| 6 Normal commit | Intended original work becomes durable before callbacks | Native generation transition plus installed commit guard/manager checkpoint | Owned terminal commit receipt, issued before callbacks; **PLAUSIBLE**, hidden boundaries must be closed |
| 7 Normal rollback | Successful rollback covers original work, then cleanup once | Original generation/state plus actual native/private rollback | Owned rollback receipt and unchanged manager; **PLAUSIBLE**, original-root proof missing |
| 8 Direct native commit | Durable earlier work never receives later rollback cleanup | Native event changes independently of API used | Method and SQL execute interception; **NOT PROVEN** for all escapes |
| 9 Direct native rollback | External completion cannot be borrowed as later helper authority | Root retirement changes generation; no retrospective owned receipt | Revoke old token on observed direct completion; **NOT PROVEN** for hidden completion |
| 10 Implicit commit | Even a failing implicit-boundary statement revokes original root | Next event/state observation | Complete execution classification or safe revocation before uncertain SQL; **NOT PROVEN** |
| 11 PDO replacement | Old scope cannot act on replacement handle | Exact PDO identity, generation and record | Exact object/lifecycle comparisons; **PROVEN** as an individual comparison, full replacement path integration unproven |
| 12 Reconnect | Manager retirement is not native rollback | Old event/PDO plus no owned rollback receipt | Detached token invalidated before retirement; **PLAUSIBLE**, all lifecycle paths and retained old handles |
| 13 Same PDO/later root | Equal depth/activity does not identify original root | Different EVENT_ID | Epoch from complete mediation or surviving original capability; **NOT PROVEN** |
| 14 Destructors/reentrant callbacks | Final irreversible boundary still belongs to intended owner | Return-boundary rechecks and native guards | BoundaryInFlight state/reentrancy veto and final owner check; **PLAUSIBLE**, terminal receipt timing |
| 15 Callback-created roots | New caller-owned root/sentinel stays pending and active | Exact old root/record/PDO and revoked generation | Old token terminal before callback, fresh token never inherited; **PLAUSIBLE**, hidden native root changes |
| 16 Uncertain observation | Unknown outcome never becomes rollback authority | Witness exception revokes proof; retention veto | Irrevocable UNCERTAIN for affected lease; **PROVEN** as conservative policy, normal positive-path completeness unproven |
| 17 One-use cleanup | Only exact callback/origin consumes successful rollback proof | Manager receipt + native interval proof | Retain same receipt/callback/record binding; **PLAUSIBLE** pending valid replacement proof issuer |
| 18 Durable references | Any durable reference vetoes deletion | Independent asset scanner; PFS only supports context | Preserve scanner/retention policy; **PROVEN** existing independent policy, new integrated authority not proven |
| 19 Whole retiring batch | Later arbitrary callbacks are considered before first deletion | Manager/Safety scan; native proof cannot clear veto | Preserve complete-batch retirement/protection; **PROVEN** existing ordering, integration must not change |
| 20 Cross-owner/peer references | Other owner/direct/rich-text reference prevents deletion | Existing reference and origin checks | Preserve independent peer/reference checks; **PROVEN** existing policy, safe new receipt association unproven |

Necessary authorization formula remains: **original native owner + original root/interval + original manager/record + positive successful rollback + unused origin-bound receipt + no uncertainty/arbitrary-batch veto + no durable/peer reference**. Replacing one term with an activity flag does not prove the conjunction.

## 6. Available non-PFS signals

Exact object identities are useful for replacement detection. Laravel level/events/manager records describe logical nesting, not independently executed SQL. Method wrappers can observe their own calls; before/after callbacks cannot see arbitrary native statements. Connection IDs identify sessions, not roots. Application UUIDs and monotonic counters are labels until native transitions necessarily change them.

PDO MySQL activity is a server-status bit, not a native event ID; the upstream PHP8.4 driver also has separate raw-query/prepared execution and multi-result mechanisms. The inspected branch is behavioral source evidence, not an attestation of Hostinger's exact binary. [PHP8.4 PDO MySQL driver](https://raw.githubusercontent.com/php/php-src/PHP-8.4/ext/pdo_mysql/mysql_driver.c).

Prior target session counters/processlists were readable, but only autocommit/inactive state was observed; INNODB_TRX was denied. User-defined variables are session scoped and shared across queries/programs, so an application root label is not automatically reset by every native boundary. [MariaDB session variables](https://mariadb.com/docs/server/reference/sql-structure/sql-language-structure/user-defined-variables).

Transaction-table nonce rows are also insufficient alone: a committed row can survive into a newer root, and row absence cannot positively establish that the helper rolled back its original interval. Adding a durable journal/outbox would require schema, recovery/concurrency and reference-race design beyond a small witness replacement; none was designed or authorized here.

## 7. Direct-PDO and framework escape analysis

Whole application/migration/config and installed vendor PHP searches are preserved in application-escape-search.txt and vendor-escape-search.txt. Hits were classified by their real role; Symfony profiler/cache purge and Livewire component commit are not native SQL boundaries. Installed-but-unconfigured facilities are possible integrations, not claims of active production use.

| Reachable mechanism/source | Audit consequence |
|---|---|
| PDO begin/commit/rollback through Laravel ManagesTransactions | A method observer covers these only; it must linearize before/after native outcome and before callbacks |
| Connection statement/affectingStatement595/622 | Uses prepare→PDOStatement execute; observing prepare alone misses delayed/repeated execution |
| Connection unprepared650; direct PDO exec/query | Native SQL can complete/replace roots without calling PHP commit override |
| Retained prepared SQL / Ge0gNativeRuntimeTest108–115 | Existing test prepares COMMIT/START TRANSACTION and ends with same thread/activity but different event; execute-time lifetime coverage is mandatory |
| PDO::ATTR_STATEMENT_CLASS, native versus emulated prepare, nextRowset/closeCursor | Statement class changes do not retrofit retained statements; custom classes/remaining results require a proven compatible observer |
| Connection getPdo/getRawPdo/getReadPdo/getDirectPdo and setPdo/read/direct | Public native handles and replacement setters require global original-owner tracking; read/direct aliases cannot be overlooked |
| DatabaseManager reconnect/purge/refresh301–385 | Disconnect retires manager records before PDO detachment; invalidation must precede that retirement and cannot claim rollback |
| Container DB/manager replacement, set/unsetTransactionManager | Old identity and receipts must not attach to a new manager/connection with the same name |
| DatabaseQueue476/629/646; batch repository/failure rollback | Ordinary native transactions share this factory; behavior and exception/failure-row semantics need regression |
| Migrations/schema and MysqlSchemaState/native loaders | DDL/raw SQL are execution paths; MySQL schema grammar does not generally wrap migration DDL in a transaction |
| Third-party PDO session handler | Uses native begin/commit/rollback if selected; current production file sessions do not activate it, but future selection cannot inherit an unverified contract |

PFS currently reads native state after arbitrary SQL without needing to classify every command. A state-machine replacement must prove complete mediation **at execution time**, including handles/statements created before a media attempt and reused after it. A custom statement observer cannot silently discard accepted custom-statement behavior: the native-runtime test explicitly exercises ATTR_STATEMENT_CLASS preservation/isolation.

## 8. Implicit-commit analysis

Migrations contain DDL. CMS paths normally use Eloquent/DML, but callbacks and public raw-PDO/framework APIs can execute other SQL while a guarded root exists; static absence of an explicit DDL string in a controller is not a prohibition. Existing native tests exercise DDL, TRUNCATE, lock/autocommit operations and prepared root replacement.

MariaDB documents implicit boundaries before many DDL/admin statements, including cases where the statement itself fails; START TRANSACTION and SET autocommit transitions must also be handled. A SQL error therefore does not certify rollback of earlier work. [MariaDB implicit commits](https://mariadb.com/docs/server/reference/sql-statements/transactions/sql-statements-that-cause-an-implicit-commit).

Stored procedures can use transaction control; stored functions/triggers have different restrictions. CALL/EXECUTE and dynamic SQL cannot be certified by their first word. Executable comments have server/version-specific meaning; stripping all comments is unsafe. [MariaDB transactions](https://mariadb.com/docs/server/reference/sql-statements/transactions/start-transaction), [executable comments](https://mariadb.com/docs/server/reference/sql-statements/comment-syntax).

Possible policies, none implemented: reject a proven unsupported guarded execution before it occurs; or mark the original lease uncertain before allowing an opaque operation and retain bytes. Either needs complete interception and a documented allowed-behavior ledger. Rejecting all direct completion commands would not preserve frozen controls requiring native commit/durable-reference behavior. Invalidating every ordinary DML is also not equivalent: normal commit and clean owned rollback must remain functional.

## 9. Reconnect/replacement model

The proposed identity would need `(exact Connection, exact PDO/session, root token, epoch, manager, originating record/ancestor, private child interval)`. A new PDO is a new owner; a new root on the same PDO is also a new owner. Matching name/depth/activity cannot transfer authority.

Detach/purge must invalidate old leases before any bookkeeping retirement/callback, retain old-PDO identity for diagnosis without operating on it, and attach no old receipt to a refreshed connection. Untracked/foreign roots cannot be adopted merely because a later upload arrives. An already-active caller root needs positively established original provenance, including scopes created before upload registration. Setter/container/lifecycle closure remains a proof gap.

## 10. Application-owned generation analysis

The strongest research candidate is **complete execution mediation with root leases**, preserving existing manager/attempt/veto owners. This is a specification to try to disprove, not a ready design.

Conceptual states: Idle → Opening → Owned(root,epoch) → BoundaryInFlight → DurableClosed or RolledBackOwned; any loss/opaque outcome → Uncertain or Detached. Nested scopes carry separate interval capabilities without needlessly changing a stable root epoch. Fresh roots never reuse tokens. A rollback receipt binds exact old origin/interval and is consumed once; arbitrary callback and reference vetoes remain dominant.

Required rules: revoke authority before entering an unclassified boundary; establish Owned only after positive successful begin and final listener-return binding; publish terminal native outcome before user callbacks; reject stale commit/rollback against a newer lease; issue cleanup only after original rollback success. If the native action may have completed but acknowledgement/observation failed, keep Uncertain and preserve the primary error/bytes. Wrapper exceptions after a positively recorded result cannot transfer that result to later roots.

### Counterexample to method-counter-only design

HistoryA: original root stays active. HistoryB: the same PDO executes prepared SQL COMMIT then START TRANSACTION outside its PHP commit/begin overrides. Laravel level, PDO object, connection ID and current activity can be identical in A/B; a method-only PHP counter can remain unchanged. Cleanup/commit authority needs different answers. Existing native test establishes this distinction with PFS. This defeats the simple counter, not every conceivable complete-mediation architecture.

Prepare-time observation also fails when one retained statement executes repeatedly in later roots. Only a lifetime execute observer can close it. Disabling multi-statements alone does not close prepared single statements, procedures, attributes or implicit boundaries. The audited MySQL adapter currently has no exec/query/prepare/execute observer; copying the SQLite parser would not establish MariaDB grammar coverage.

### Private-root/savepoint candidate

An original random marker can be evidence of a surviving interval; a newly created marker can also be created in a foreign root. Commit/full rollback remove savepoints. ROLLBACK TO an original marker is itself a mutation and proves only the later interval; it cannot harmlessly attest continuity before commit or authorize earlier work. Missing/reused markers must retain bytes. [MariaDB SAVEPOINT](https://mariadb.com/docs/server/reference/sql-statements/transactions/savepoint).

Upstream **MariaDB11.8.9** trans_release_savepoint715–732 updates the list head to `sv->prev`; trans_rollback_to_savepoint664–698 resets it to the selected marker. An ancestor RELEASE used as a liveness probe can therefore affect later markers; recreating a marker loses its original boundary. This source-level concern requires native verification and is not a newly reproduced Hostinger defect. [MariaDB11.8.9 transaction implementation](https://raw.githubusercontent.com/MariaDB/server/mariadb-11.8.9/sql/transaction.cc).

A newest-marker relay could reduce ancestor-release interference, but must prove marker ordering through nested/public/private scopes, no reentrant gap between consume/recreate, and correct authorization for effects before marker creation. A fresh child probe does not establish original-root survival. Neither counter-only nor marker-only equivalence is proven.

## 11. Adversarial failure-injection matrix

These are **future required tests**, not executions/results from this audit. For all cases preserve exact primary throwable identity, bytes/hashes, SQL via independent peer reads, and expected manager/guard/safety state. Foreign-root assertions precede caller completion.

| Injection | Required database/root outcome | Required media outcome |
|---|---|---|
| Begin throws before native start | No normal business callback; no invented transaction/receipt | Retain already-moved bytes when setup outcome/earlier work uncertain |
| Begin succeeds, observation/marker fails | No persistence until ownership established; any cleanup of native state only original owner | Retain; no fabricated rollback authority |
| Pre-start/begin listener creates/commits earlier work | Preserve earlier durable SQL and interval boundary | Retain its referenced bytes; later marker cannot authorize earlier deletion |
| Normal owned commit | Independent peer sees intended SQL, no unfinished owned state | Exact durable bytes survive |
| Commit succeeds, wrapper later throws | Preserve durable commit, no rollback of a newer root | Retain; mark terminal outcome before callbacks |
| Commit outcome unknown/lost response | Do not assume rolled back or repeat business work to discover outcome | Retain for reconciliation |
| Normal exact owned root rollback | Original SQL undone and manager idle | Delete only unreferenced owned operation bytes, once |
| Rollback succeeds, wrapper throws | Bind successful receipt only to exact original interval if positively captured; preserve primary error | Cleanup only if complete original proof and no veto; otherwise retain |
| Rollback outcome unknown | No receipt, no forced foreign rollback | Retain |
| Direct PDO commit | Durable earlier reference observable; old attempt terminal/stale | Retain referenced bytes |
| Direct PDO rollback | Old root ended, no borrowed later authority | Conservative retention without exact helper receipt |
| Prepared COMMIT/START retained and re-executed | Same PDO/current activity must not fool root identity | No stale cleanup/commit authority |
| exec/query multi-statement boundary | Each native transition observed or old lease revoked before opaque execution | Retain on uncertainty; preserve committed references |
| Failed DDL after implicit pre-commit | Earlier work may be durable despite error | Retain; preserve exact failure |
| CALL/dynamic SQL/comment-wrapped boundaries | Complete mediation or explicit uncertainty, never weak classification | Retain uncertain/durable bytes |
| Deadlock/native automatic rollback | Classify native loss without pretending helper rollback | No cleanup unless exact original interval proof exists |
| Reconnect/disconnect inside scope | Old retirement grants no rollback receipt | Preserve durable/uncertain bytes |
| Purge/connection-manager replacement | Later connection/manager owns its own state | No transfer of old compensation authority |
| Different PDO/new native session | Old scope cannot operate on replacement | Retain old uncertain/reference-backed bytes |
| Same PDO later root at same depth | Foreign sentinel remains active/non-durable until caller commit | Stale scope cannot delete or touch foreign work |
| Nested original savepoint rollback | Undo exactly owned child interval; parent remains valid | Clean child-owned unreferenced bytes removed; earlier/peer bytes retained |
| Outer rollback after inner commit | Undo full original retiring interval; scan whole batch first | Clean owned bytes deleted once only when no veto |
| Inner rollback then outer commit | Child undone, intended surviving parent durable | Child unreferenced bytes cleaned; parent-reference bytes intact |
| Public marker reused/private marker missing | Public fallback cannot become proof of old interval | Retain uncertain bytes |
| Ancestor RELEASE/root probe | No loss of necessary descendant rollback semantics/authority | No cleanup from a destructive liveness probe |
| Callback starts fresh root and throws | Original records retired first; foreign sentinel/root preserved | Whole batch reference veto before compensation |
| Destructor re-enters at commit return | Final irreversible action cannot commit foreign child/root | Preserve references/primary error; no stale cleanup |
| Peer direct/rich-text reference committed | Independent durable reference veto wins | Exact bytes retained even after otherwise proven rollback |
| Queue reserve/delete/release/batch interaction | Reservation/transaction/failure bookkeeping remains coherent; no completed+failed contradiction | Any media operation inside job retains all same G03 rules |
| Persistence callback throws | Exact owned rollback where provable, primary exception unchanged | Clean positive control cleans; uncertain/arbitrary/reference cases retain |
| Custom statement class/attribute switch/old statement | Observe every executed boundary without silently changing accepted API behavior | No forged receipt or stale deletion |

## 12. RV29 exact analysis

Original frozen external probe methods92–138 and nestedRollback274–329 require five behaviors: later sibling reference retention; clean negative compensation; first callback unrelated/second callback references; reference-then-throw with exact bytes surviving before caller completion; and root-batch durable reference retention. The whole retiring set must be inspected before the first internal compensation, including later siblings, arbitrary listeners and throwing callbacks.

A newly valid native rollback receipt cannot clear the arbitrary-batch veto. The first callback failing to reference a file is not proof that later callbacks will not. The clean negative still must remove genuinely reverted, unreferenced owned bytes and end idle. Always-retain and never-rollback models fail that control.

## 13. RV30 exact analysis

Original foreignDelete332–390 covers Course/Blog framework-fresh roots, same-PDO native generation replacement and different-PDO replacement. Callback retires original work, creates a foreign root, inserts pending sentinel and throws the exact primary object. Before caller commit, stale helper must leave level1/native-active/sentinel-visible-to-owner-but-not-peer; model remains. Caller commit then makes the sentinel independently durable. Same-PDO generation must change; different PDO must differ.

Ordinary owned-failure controls restore exact model SQL/slug history, rollback the owned sentinel and finish idle. A design that only retains files but rolls back or commits the foreign root is unsafe; a design that never rolls back owned work fails atomicity. All original criteria remain.

## 14. Queue interaction

DatabaseQueue pop is a genuine framework transaction before selection/reservation; delete/release and batch failure paths also use database transactions. Current global factory makes PFS absence block these roots. Queue topology/readiness may establish store/timeout capabilities without proving G03 native transaction execution; that limitation must not be hidden.

The queue algorithm has its own transaction/locking/retry correctness obligations; it does not itself issue media compensation. That observation is insufficient to remove tracking from every queue/business transaction: an upload may attach within an already-active caller root, and callbacks/packages can connect these paths. Future native MariaDB queue proof must cover normal/reservation/deadlock/failure interactions plus a media job. No queue/readiness source change belongs in this audit.

## 15. Global-versus-scoped decision

**Preserve the current global tracking boundary until equivalence is proven. Do not select B as a workaround for hosting permission.** Any research implementation should first account for every native owner/root from connector construction onward, with cleanup receipts still scoped to exact media attempts as they already are.

Scoping only destructive-compensation validation may eventually be justified if all parent roots remain provably enrolled and unrelated ordinary transactions neither issue nor inherit those receipts. Late attachment to an unknown active root cannot be accepted. Such a change is an explicit architectural/policy delta needing full business/queue/G03 regression, not a harmless performance optimization. No scoped redesign is approved here.

## 16. Candidate architectures

| Candidate | Audit disposition |
|---|---|
| Existing PFS on a qualified target | Established accepted architecture; current Business Web Hosting cannot supply it |
| Method-only monotonic generation + object/depth flags | Defeated by direct/prepared/implicit native boundaries |
| Complete PDO/statement execution mediation + root leases + existing receipts/vetoes | Strongest **PLAUSIBLE research direction**; closure, compatible API behavior and native outcome linearization remain NOT PROVEN |
| Private root/savepoint capabilities + existing receipt/record layer | Useful supplemental interval proof; marker mutation/ancestry/recreation/pre-start problems prevent marker-only equivalence |
| Hybrid complete mediation + opaque child intervals | Plausible, but carries both sets of proof obligations; not independently demonstrated or selected |
| Durable journal/outbox/separate DB protocol | Broader persistence/recovery architecture; no minimality/equivalence proof; outside a small witness correction |
| Full PDO capability encapsulation with no exposed raw handle | Conceptual closure could improve, but incompatible public Laravel/PDO integrations and accepted escape controls need broad analysis; no minimal implementation established |

## 17. Rejected architectures

Reject unavailable-as-PASS, catch1142-and-continue, deleting/optionalizing the witness, switching to mariadb connector to evade registration, transaction depth/activity alone, counters/status/session labels alone, retries to infer outcome, public savepoint name reuse, new-marker success as old-root proof, post-delete reference checking, best-effort cleanup and blanket retain/never-rollback.

A first-keyword/comment-stripping SQL detector is not a MariaDB parser. Prepare-time increments are not execute-time tracking. The SQLite adapter's statement hook/parser is specific to its driver semantics and cannot be copied as MySQL/MariaDB proof. No rejected model is a fallback authorized by this report.

## 18. Smallest viable design

**No smallest viable Hostinger-compatible replacement is established.** The narrowest defensible research boundary is the current mysql PDO/connector continuity implementation, an execute-time statement boundary, and only necessary ownership/lifecycle integration—keeping existing receipts, whole-batch protection and reference policy.

Calling that direction an equivalent design before closing the execution boundary would be unsafe. It has no proven non-mutating original-root oracle and no demonstrated complete mediation. No implementation-ready file list/algorithm is being certified. Source-level counterexamples and proof obligations justify stopping before implementation.

## 19. Unresolved proof gaps

1. Mandatory lifetime observation of all SQL execution, retained statements, custom statement classes and attribute changes.
2. Complete implicit/explicit boundary semantics across MariaDB SQL modes, comments, procedures, prepared/dynamic SQL and multiple results; no unobserved active→active replacement.
3. Exact original root/child interval without a destructive continuity probe or reuseable marker.
4. Outcome/receipt linearization before fallible callbacks/destructors/reentrancy, including successful native action followed by wrapper failure.
5. Every resolver/read/direct/setter/manager/retained-old-PDO lifecycle path; no adoption of foreign/untracked roots.
6. Complete pre-start versus later-marker interval and original/surviving sibling callback origin binding.
7. Normal successful commit/owned cleanup, not just conservative denial, with native MariaDB11.8 proof.

No impossibility theorem for every future source architecture is claimed. No audited replacement meets the accepted standard now. Releasing the unchanged frozen candidate requires a target that supports its established witness.

## 20. Implementation boundary

Implementation is **not authorized**. If later proof supports a separate change, confine it to MySqlPdo/connector and a proven execution observer, necessary lifecycle/attempt/rollback receipt integration and focused tests. Keep queue topology/coverage/readiness/frontend/controllers/R4–R10/dependencies out unless a separately approved concrete requirement emerges.

Do not retrofit token assertions while leaving raw escapes. Do not remove original state/reference/receipt checks or clear uncertainty broadly. Any driver-registration change and retained custom-PDO/statement compatibility require a documented architectural delta. Original reports, probes and failed evidence remain immutable.

## 21. Required new tests

No tests authored/edited/run here. A future proof program must implement every matrix row, with positive cleanup controls, as PHPUnit native tests before choosing a replacement. Mandatory additions: retained prepared boundary statements before/after attempt creation and repeated across roots; custom ATTR_STATEMENT_CLASS and emulated/native modes; multi-result and procedural/dynamic/comment SQL; failed implicit-commit statement; automatic rollback; owner/manager/read/direct PDO replacement; statement/dispatcher/destructor return reentrancy; opaque marker mutation/ancestor release; copied sibling compensation and one-use receipt replay.

Independent SQL peers and real PNG bytes/hashes must distinguish durable, pending, reverted and uncertain state. Assert foreign sentinel/root before caller commit/rollback; assert zero owned pending/staged/current records, attempts and guards at proper completion. No assertion may equate retention alone with atomicity or correctness.

## 22. Native MariaDB qualification plan

Future separately authorized isolated runtime: MariaDB11.8 matching target family/patch where obtainable, PHP8.4 PDO MySQL/mysqlnd, configured strict SQL/READ-COMMITTED/utf8mb4/InnoDB and a credential with **no required PFS SELECT privilege**. Separate owner/peer schemas and owned files; no production/staging recreation under this task.

First reproduce distinguishable native histories independently: root activity before/after direct methods, prepared/raw controls, implicit pre-commit on error, deadlock rollback, nested marker release/rollback/reuse and procedure/multi-result behavior. Then run exact G03/RV29/RV30 plus the full adversarial matrix, queue/media job and concurrent peer-reference controls. A privileged diagnostic observer may be used only in the isolated lab as an independent truth oracle; the proposed application must work without that visibility.

Retain every red and do not rerun unexplained races into green. SQLite supports fast fixture checks but cannot qualify this change; MySQL8.4 proof alone also cannot qualify MariaDB11.8. Actual target web/cron/filesystem and other V gates remain separate.

## 23. Historical regression plan

Preserve and execute original G03 exact reconnect control, disconnect/reconnect family, owned root/child cleanup, public/private scope reuse, beginning-listener intervals, copied surviving callback and peer direct/rich-text reference controls. Original external FrozenAcceptance16 cases/RV29/RV30 and all frozen probes keep criteria. Then cover upload/cache/slug-deletion boundaries, business transaction paths, five queue semantics classes and R3 correction tests/native queue controls.

Default/reverse/random where historically required, isolated schemas and unchanged evidence are future test-plan obligations, not new results here. PFS-specific legacy diagnostics must remain historical/reference evidence; any intentional mechanism-dependent test delta requires a precise ledger alongside stronger replacement invariant controls, not blanket skips. Broaden only after focused meaningful proof passes and new concerns justify it. Original SQLite queue P2 and FS-01 remain valid historical evidence.

## 24. Risk classification and audit limitations

Weak root replacement proof can cause durable-file deletion or foreign-root commit/rollback: release-critical integrity risk. No new production P0/P1/P2 was induced. Counterexamples are source/design analysis and existing accepted controls; the MariaDB release concern is upstream-source inference awaiting native verification, not a reproduced target failure.

Two helper capacity failures are retained as tooling diagnostics; the existing successful rule/report/probe helper supplied the challenge review. Source searches/public documentation finds included harmless unmatched symbols/truncated output; relevant bounded reads and exact source recovered. No live application test or boundary diagnostic executed. Native tests in this report are planned, not passed.

Final preservation: **34,434/34,434 captured originals unchanged**; all25 assets/18 probes and locks remain exact. Git HEAD/branch/tracked/staged state unchanged. Only requested report/new ignored audit evidence added. `start-preservation.json`, `final-preservation.json`, report-validation.json and source-search outputs.

## 25. Recommendation

**Do not implement or deploy a counter-only or savepoint-only replacement.** No safe equivalent is demonstrated. For release of this frozen candidate, use a target with the required exact witness capability and native qualification.

The owner's preferred Business Web Hosting source-redesign route remains research, not rejected by preference or silently changed. It first needs an explicitly authorized proof-only investigation of complete mediation/interval semantics that closes the listed gaps. This audit supplies that boundary and adversarial plan, not implementation readiness.

## 26. Exact next action

Owner reviews the NOT PROVEN result. Choose either qualified hosting for the existing frozen contract, or a separately authorized isolated native proof/design task for the complete-mediation candidate before source implementation. No hosting move, new fixture/runtime/staging, application implementation or deployment is performed automatically.

If the owner retains Business Web Hosting, no implementation-ready witness is currently accepted; the release remains blocked until an equivalent design and its native MariaDB obligations are demonstrated. Other V facts still require closure after any redesign acceptance.

## 27. No source or target modification

No application/vendor/test/config/route/migration/dependency edits, commit, push, merge or deployment. No production access/query/transaction/grant/config/cache/cron/permission/mail/upload/backup/restore actions in this audit. No existing evidence changed. Local work consists only of this requested report, preservation/search records and report validation.

## 28. Final verdict

**HOSTINGER-COMPATIBLE TRANSACTION WITNESS NOT PROVEN — HOSTING CHANGE REQUIRED**

This is the requested verdict for an audit that cannot demonstrate an equivalent safe replacement. It applies to releasing the currently frozen implementation. No future source redesign impossibility or automatic owner hosting decision is asserted; the proof-only research alternative remains separately scoped. No implementation/deployment occurred.
