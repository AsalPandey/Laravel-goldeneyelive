# Golden Eye — OWN-01 lifecycle design correction

Date: 2026-10-14, Asia/Katmandu. **DESIGN ONLY — NO IMPLEMENTATION.**

**OWN-01 LIFECYCLE DESIGN CORRECTED — READY FOR FRESH INDEPENDENT DESIGN REVIEW**

This is a proposed correction, not independent acceptance, runtime qualification, or implementation authorization. It supersedes only the standalone lifecycle and associated error/disposal promises in the prior closure. REF-01 and caller-owned SQL composition retain their reviewed contracts. No application code, tests, migrations, dependency, production state, or historical probe is changed by this document.

## 1. Baseline

Frozen application HEAD is `25de7cccafc977cc021e1f780c50ec3d0928d2a3`; it was checked locally. Governing inputs are `GE-FULL-SHARED-HOSTING-ARCHITECTURE-AUDIT.md`, `GE-FULL-SHARED-HOSTING-OWN-REF-DESIGN-CLOSURE.md`, and `GE-FULL-SHARED-HOSTING-INDEPENDENT-DESIGN-REVIEW.md`. The last input's verdict remains **FULL SHARED-HOSTING INDEPENDENT DESIGN REVIEW FAILED — OWN-01 REOPENED**. This correction does not rewrite it.

Evidence inspected includes installed Laravel Connector/MySqlConnector/MariaDbConnector, DetectsLostConnections and ManagesTransactions; `config/database.php`; protected models and migration table names; the RV30 provider/assertions in `tests/Feature/Ge0r313FinalLocalCorrectionTest.php`; and the G03 providers/assertions in `tests/Feature/Ge0gG03ReconnectIntegrityTest.php`. The independent review's source traces, complete sixteen-row RV30 and twelve-transition/nested-family matrices govern the correction. Prior results remain historical results in their original environments.

The project laravel-best-practices skill was read. Its required helper read rule files only, without contributing an independent review or changing anything. Specific user requirements for closed native execution override its ordinary Eloquent/event recommendations. Boost search-docs is not exposed in this session; no code change is being made. Official PHP 8.4 source and documentation supplement installed Laravel source. No application boot, Artisan, PHP test, database connection, or production access was performed.

## 2. Independent-review failures

Two separate counterexamples require removing Laravel lifecycle authority, not merely disabling the connection dispatcher/reconnector. OWN-A substitutes the native begin exception; OWN-B executes global container callbacks during lifecycle error handling. Successful fixed prepared DML alone cannot close either error-path proof.

The correction also addresses two lower-level surfaces found during this analysis: mysqlnd can emit PHP warnings independently of PDO error mode, and some non-mysqlnd PDO MySQL client builds enable native reconnect. An unguarded `new PDO` plus direct lifecycle calls would therefore be an incomplete proposal.

## 3. OWN-A

Installed `ManagesTransactions::createTransaction()` catches native begin E and calls `handleBeginTransactionException(E)`. Its lost-connection branch calls reconnect before retrying. Without a reconnector, `Connection::reconnect()` throws a new LostConnectionException L. Thus `caught === E` is false even with no application listener.

Corrected trace: native begin throws E → local catch retains the same reference → private native resources are released → the same E is thrown. No Laravel method, lost-connection classification, exception wrapper, or second connection occurs. Secondary cleanup errors cannot replace E. A predetermined historical Throwable is inert test data, not permission to run a failure callback.

## 4. OWN-B

Installed `DetectsLostConnections::causedByLostConnection()` accesses `Container::getInstance()` and resolves the registered detector contract. Standard beforeResolving callbacks execute even for a previously resolved singleton. A callback holding unrelated root B can finish B without seeing A. Begin and rollback errors reach this path.

The corrected construction, native lifecycle, fixed executor, cleanup and settlement call graph contains no container access, framework event dispatch or detector invocation. Preinstalled hooks stay installed but are never called. Protecting A's pointer alone is insufficient: every reachable error, warning and cleanup surface must also exclude foreign callbacks.

## 5. Lifecycle alternatives

Scores: 5 strongest, 1 weakest; design comparison, not measured runtime results. Isolation scores assume the configuration, warning guard and driver qualification below.

| Alternative | Callback isolation | E identity | Foreign roots | Laravel integration | Compose | Testability | Maintenance | Shared host | Failure handling |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| 1. Direct primitive custodian + fixed executor | 5 | 5 | 5 | 3 | 5 | 4 | 4 | 5 | 5 |
| 2. Minimal sealed local wrapper around exact PDO | 5 | 5 | 5 | 4 | 5 | 4 | 5 | 5 | 5 |
| 3. Finite SQL protocol using START TRANSACTION/COMMIT/ROLLBACK through exact PDO | 4 | 5 | 5 | 3 | 4 | 3 | 3 | 5 | 4 |
| Stock Laravel lifecycle with dispatcher/reconnector removed | 1 | 1 | 1 | 5 | 4 | 4 | 3 | 5 | 1 |

Recommend **Option 2 as the implementation shape of Option 1**: a sealed, finite, primitive exact-PDO custodian. Its wrapper organizes state without inheriting Connection, traits, proxy methods or extension hooks. There is no general `transaction(callable)` API. Option 3 adds transaction-control SQL and duplicated client-state reasoning without improving isolation. A separate worker/process could isolate ambient PHP hooks, but requires deployment/process facilities not guaranteed on shared hosting; it is not the selected no-PFS architecture.

## 6. Recommended lifecycle

The custodian receives recursively inert arrays/scalars containing the immutable validated command, prepared-asset identities, stable mutation UUID and already materialized connection profile. Class loading and pure plan selection occur before entry. No autoload, model, resolver, closure, arbitrary object, resource, yield, Fiber switch, reentrancy or callback is admitted inside the private interval.

Private states are `Unconnected`, `ConfiguredNoRoot`, `BeginUnacknowledged`, `ActivePrivateRoot`, `Aborting`, `RollbackConfirmed`, `DispositionUncertain`, `CommitAttempted`, `CommitConfirmed`, `CommitOutcomeUncertain`, and terminal `Disposed`. Separate local facts record beginReturnedTrue, commitReturnedTrue, rollbackReturnedTrue and phase. They are acknowledgement facts, never transaction-generation heuristics. There is one newly allocated PDO, one root, at most one explicit begin, one explicit commit, and one explicit rollback. The pointer cannot be replaced or exposed.

Transition order: enter native warning guard → construct/configure → begin → fixed SQL → commit or abort → destroy statements and release exact PDO → clear capabilities → restore guard → return/throw inert terminal evidence. Commit-attempt errors bypass explicit rollback. No finally block dispatches events, logs, resolves services, refreshes models, or starts receipt lookup before `Disposed`.

**Native warning guard is mandatory.** PHP 8.4 mysqlnd packet parsing can raise E_WARNING on malformed replies; PDO ERRMODE_EXCEPTION alone does not intercept that warning. The synchronous boundary uses fully qualified native `set_error_handler(null)` to suspend user handlers, saves/restores the previous error_reporting mask using native `error_reporting(0)`, and uses native `restore_error_handler()` only after resource disposal. It installs no replacement PHP callback. The saved handler remains retained by PHP's stack; it is not invoked or released as the last reference inside A. No new error handler can be registered inside the closed interval. `@` or error_reporting(0) alone is insufficient. Restoration must preserve the handler's original mask and stack, including a previously null handler. Native warnings cannot enter Laravel's error handler or native ordinary warning display/logging under this guard. Throwable catching remains enabled; this is not exception suppression. Fatal process death is crash recovery, not a catchable success path.

This inference follows [PHP's handler contract](https://www.php.net/manual/en/function.set-error-handler.php), its [8.4 handler-stack implementation](https://raw.githubusercontent.com/php/php-src/PHP-8.4/Zend/zend_builtin_functions.c), the [warning emission sites](https://raw.githubusercontent.com/php/php-src/PHP-8.4/ext/mysqlnd/mysqlnd_wireprotocol.c), and [native warning reporting gate](https://raw.githubusercontent.com/php/php-src/PHP-8.4/main/main.c). Future native tests must challenge the guard, not assume it. Asynchronous signal handlers, instrumenting native extensions and concurrent same-request Fiber execution are unsupported within this synchronous boundary; ordinary Laravel/container/logger registrations are included in the attack surface and cannot be dismissed on that basis.

## 7. PDO construction and security/configuration

Connection establishment belongs to the closed boundary too. Use exactly `new \PDO` with a literal `mysql:` DSN, credentials as separate scalar parameters, and a closed attribute map. Do not use PDO subclasses, PDO::connect driver-class selection, historical G03 PDO, custom statements/witnesses, Laravel Connector::connect/createConnection, ConnectionFactory, DB manager, config helper or container from this interval. The installed Connector catches connect errors, classifies lost connections and retries; it is denied even when only establishing a connection.

Ordinary bootstrap obtains secrets from existing Laravel configuration/environment outside any owner action and materializes an immutable named connection profile. The owner never calls a secret provider, lazy resolver or config closure. Do not print secrets, serialize credentials into a receipt, move them into code, or log complete DSNs/traces. The entry profile is scalar data; rejecting a malformed profile precedes PDO creation. A bootstrap callback is not silently relocated into connect. Preflight must itself have no foreign-finalization behavior; bootstrap infrastructure cannot be invoked on demand by A.

| Configuration | Exact design requirement |
|---|---|
| DSN | TCP `mysql:host=<validated host>;port=<validated integer>;dbname=<allowlisted database>;charset=utf8mb4`, or qualified Unix socket variant with the same database/charset. No alias/uri DSN, request override, semicolon/NUL injection, pipe transport or arbitrary driver |
| Target | Named explicit institution database/namespace; DB_URL parsed into the same allowlisted scalar profile beforehand, never passed as arbitrary DSN. Verify native `SELECT DATABASE()` against expected database before begin; no ambient default selection |
| Charset/collation | Frozen default utf8mb4/utf8mb4_unicode_ci, unless an explicitly qualified profile changes them; native fixed session SET NAMES/collation from a finite allowlist |
| SQL mode | Strict profile: ONLY_FULL_GROUP_BY, STRICT_TRANS_TABLES, NO_ZERO_IN_DATE, NO_ZERO_DATE, ERROR_FOR_DIVISION_BY_ZERO, NO_ENGINE_SUBSTITUTION, matching installed MariaDbConnector's strict policy. Qualified explicit modes must be a reviewed finite list; never silently downgrade |
| Timezone/isolation | Preserve the named profile's explicit timezone/isolation. Frozen config specifies neither: use server session defaults and record their qualification, rather than infer Asia/Katmandu from the UI. Explicit timezone offsets and isolation levels are finite reviewed values, set before begin; unsupported required configuration fails closed |
| Error/fetch | ERRMODE_EXCEPTION; CASE_NATURAL; NULL_NATURAL; STRINGIFY_FETCHES=false; FETCH_ASSOC. Validate required attributes before business SQL |
| Prepares | ATTR_EMULATE_PREPARES=false; unique positional placeholders; no repeated named placeholders, DIRECT_QUERY override, caller prepare options, FETCH_CLASS/FETCH_INTO/FETCH_FUNC/LAZY, or object/LOB-resource bindings |
| Statement class | Leave built-in PDOStatement default; deny ATTR_STATEMENT_CLASS and per-prepare class/constructor options entirely. Verify exact class, not instanceof; deny dynamic properties and custom fetch constructors |
| Connection reuse | ATTR_PERSISTENT=false, AUTOCOMMIT=true baseline, no pool or borrowed connection; no native auto-reconnect. Initially qualify PDO MySQL built with mysqlnd. Unknown/libmysql builds reject before owner connect unless separately proven to disable auto-reconnect |
| Multi-statements/infile | MYSQL_ATTR_MULTI_STATEMENTS=false at construction; MYSQL_ATTR_LOCAL_INFILE=false; no infile callback/directory, INIT_COMMAND, READ_DEFAULT_FILE/GROUP, compression or arbitrary option bag |
| Timeouts | Positive bounded ATTR_TIMEOUT from reviewed profile; means connect timeout, not a universal transaction deadline. Server lock-wait settings and client read timeouts require driver/runtime qualification; no invented PHP 8.4 read-timeout attribute |
| TLS | Preserve configured MYSQL_ATTR_SSL_CA (present as an optional config key), and qualified cert/key/cipher/verification policy where deployment requires them. No fallback to plaintext or verify=false on error. TLS file paths are configuration, not business media operations; native TLS resource reads are connection establishment, not application filesystem callbacks |
| Tables/identifiers | Fixed schema manifest: courses, blog_posts, course_categories, teachers, testimonials, notices, f_a_q_s, service_pillars, site_settings; course_faq, blog_course, slug_redirects and existing related rows. Exact migration-derived columns/FKs are required before future plan implementation. Proposed registry/document/admission/hold/reference/receipt/outbox names remain the prior design, not falsely installed tables |

The profile's prefix is empty in frozen config. A future nonempty prefix requires a build-time reviewed table mapping, never runtime model getTable/caller identifiers inside A. Values are bound scalars with explicit PDO types; decimals/timestamps/UUIDs/JSON are canonical strings prepared outside the root, ints/bools/null use correct types. No Stringable/enum/date/cast magic conversion inside SQL.

Pure immutable constants and documented configuration algorithms may be reproduced/reviewed from Laravel; invoking extensible connector or grammar objects is unnecessary. Server qualification includes InnoDB for every participating table, FKs, collation/SQL semantics and absence of unaudited triggers/UDFs or connection-init behavior affecting unrelated data. No privileged view is needed to use this protocol. Native construction failure throws PDOException under [PDO's constructor contract](https://www.php.net/manual/en/pdo.construct.php); custom statement classes are configurable and therefore explicitly denied under [PDO attributes](https://www.php.net/manual/en/pdo.setattribute.php).

## 8. Connection failure

If construction throws E before a PDO assignment, retain/rethrow exactly E after guard restoration; there is no root or explicit rollback. If configuration/target verification fails after construction, release statements and the private nontransactional PDO, then throw exactly the primary E. Business/ref/document/receipt/outbox SQL has not started. Prepared upload bytes remain immutable, unadmitted and orphan-safe under their reservation/hold protocol.

No retry, reconnect, container, DB listener, logger, report or business SQL is executed. Error mode does not by itself eliminate native warnings; the section 6 guard covers handshake/TLS/configuration faults as well. Native driver/transport qualification excludes custom hooks, default-context notification callbacks and instrumenting extensions; future handshake fault tests must confirm this boundary. A failure of required attribute/session setup does not silently admit a partially configured PDO.

## 9. Begin

Call exact native `PDO::beginTransaction()` once. Return true enters ActivePrivateRoot. False without a Throwable is a driver-contract failure, not success; retain inert failure evidence and dispose, with no DML. A thrown E remains exact primary E. No lost-connection special branch is allowed.

Default begin-failure policy is **no explicit rollback**. The begin did not return success, so ownership cannot be inferred merely from inTransaction(). If the server began a root but its acknowledgement was lost, closing the same never-exposed session is native cleanup; there are no business rows to compensate. Do not probe and adopt an unacknowledged root, retry begin, or acquire a successor. Native disposal may internally abort that session; section 16 states this honestly. Prepared bytes and all B sentinels remain intact.

## 10. Fixed SQL execution

The custodian dispatches a finite reviewed plan by inert action tag, not callable or arbitrary SQL. Exact PDO::prepare returns exact built-in PDOStatement; bindValue accepts typed scalar values only; execute/fetch return bounded scalars/arrays. Native SELECT/locking reads and permitted INSERT/UPDATE/DELETE are fixed templates. No Connection::run, Builder, model hydration, cast, query listener, user identifier, procedure, DDL, transaction-control SQL, savepoint, SQL parser/witness or callback occurs. Complete results are materialized and statement references released before the owner leaves the interval.

All mutable preconditions/revisions/admissions are rechecked under native locks. Same exact PDO carries business, derived history/pivots, content/head, typed-primary/media references, receipt and outbox. Missing mandatory affected rows/manifest equality is an explicit fixed-plan failure, never partial success. Unsupported false returns are failures; a native Throwable, when present, takes precedence over synthesized contract failure data. SQL security does not depend on Laravel query wrapping.

## 11. SQL failure

For statement N throwing E after begin returned true and before commit was attempted, retain E, enter Aborting and call native rollBack once on the same private PDO. Never consult depth, container or ambient connection. If the server already aborted a deadlock, rollBack may itself throw R; conservative uncertainty is acceptable, replacing E is not.

Catch R only into a private retained reference slot plus inert phase/UUID facts. Do not stringify E/R, invoke their custom methods, serialize them, format traces or report them inside the interval. A test Throwable with a destructor remains strongly retained until outside disposal. SQL result/statement objects cannot escape; diagnostic slots cannot contain PDO/statement/session references. No byte deletion is scheduled as failure compensation.

## 12. Native rollback

Explicit rollback eligibility is beginReturnedTrue AND NOT commitAttempted AND NOT commitReturnedTrue AND NOT rollbackReturnedTrue, on the one sealed private PDO. inTransaction may be a native sanity fact but never ownership authority; this design does not need it to select a foreign/replacement root.

| Native outcome | Terminal evidence |
|---|---|
| rollBack returns true | RollbackConfirmed → Disposed; all transactional plan SQL absent; throw the original E; prepared bytes remain safe |
| rollBack throws R or false | DispositionUncertain → Disposed; retain E primary and R/false cleanup evidence; no explicit second rollback, reconnect or new root |

RollbackConfirmed means all relevant tables were qualified transactional and no implicit-commit statement exists. A failure does not assert that server rollback happened or that the server session is dead. Only post-disposal fresh observation can establish the durable outcome. Native destructor cleanup against A is not evidence of a confirmed rollback acknowledgement.

## 13. Commit

After the entire fixed plan including receipt/outbox completes, set CommitAttempted and call exact native PDO::commit once.

| Case | Treatment |
|---|---|
| A: true | CommitConfirmed; destroy resources, enter Disposed; return Committed result. All plan rows committed together |
| B: defensibly confirmed pre-commit failure | No general driver guarantee is claimed for a thrown commit. Only a local rejection before commit invocation/any commit request belongs to the ordinary abort path; no exception-message heuristic manufactures case B |
| C: thrown E or false/no confirmation | CommitOutcomeUncertain; capture E/false evidence, dispose; no explicit rollback or replay; settle separately using UUID/receipt |

PHP documents boolean commit confirmation and failure, not a generic network-failure durable-state guarantee: [PDO::commit](https://www.php.net/manual/en/pdo.commit.php). Even an apparently explanatory SQLSTATE is insufficient to override conservative commit uncertainty. No logging, afterCommit callback or model update occurs between true and disposal.

## 14. Ambiguous commit and exact API response

Two layers have different responsibilities. The **primitive execution contract** throws the identical commit E after disposal and hands an inert terminal evidence record to its trusted outer adapter through a preallocated local record. It never silently swallows E. The **product settlement contract** catches that very E, retains it, and performs a separate bounded native read-only receipt observation with no framework callbacks or borrowed caller SQL. This read session uses the same closed construction/guard discipline; it has no mutation/finalization capability over B. It is not a reconnect of A.

| Fresh authoritative evidence | Product/API outcome |
|---|---|
| Receipt exists, UUID + actor + action + canonical payload digest + namespace/incarnation and stored result match | `CommittedButAcknowledgementFailed`; success with explicit acknowledgement-warning classification and receipt result. Internal primaryThrowable is the same E; never ordinary failure or a replay suggestion |
| Qualified absence | `NotCommittedRetryEligible` if command protocol permits, otherwise ordinary confirmed noncommit failure. Same UUID/payload/assets retained; no automatic replay |
| Missing row without qualified absence, read error, mismatch, unavailable authority or timeout | `Reconciling/Attention`; no success or destructive cleanup. Mismatch is integrity/conflict Attention, never acceptance of somebody else's receipt |

A product transport returns a status/result with UUID, durable-state classification and safe receipt result; it does not serialize Throwable objects or secrets. The in-process outcome/evidence retains exact E for identity assertions and diagnostics. A caller requiring historical `caught === E` uses the primitive/throwing compatibility contract, not a result-to-exception conversion that wraps E. Committed acknowledgement failure is an explicit contract delta for product adapters: a caller cannot demand an ordinary thrown-failure interpretation and truthful committed result simultaneously. No adapter may discard E, return generic success, or report an unqualified ordinary failure when committed state is proven.

**Qualified absence is not a timeout or a single absent SELECT.** Local PDO disposal means authority gone, not server termination confirmed. An authoritative current read must be against the writer database, not a replica or old repeatable-read snapshot. Absence becomes definitive only when termination/noncommit of the old attempt is established by qualified runtime evidence, or an existing durable operation protocol fences all attempts and proves no older attempt can later commit. A shared host without that evidence stays Attention. Waiting N seconds is not a proof.

Future explicitly requested same-UUID retry must still acquire the UUID's unique receipt/operation claim **as the first SQL before business DML**, on a new owner. The receipt claim and completed result are one transaction; duplicate claims block/fail before mutation, then a fresh read returns the existing result or mismatch. A committed incomplete receipt is forbidden. A rolled-back claim is not a success receipt. Concurrent/late old commit cannot duplicate business/outbox SQL; retries use stable assets and deterministic payload, not regenerated uploads. This is ordinary InnoDB uniqueness, not a transaction witness. Pending/no definitive absence is not permission for blind replay.

For SQL failure plus failed rollback, fresh resolution classifies durable state similarly, but the SQL E remains thrown primary even if diagnostics later discover an integrity anomaly. With no commit attempted and only transactional DML, successful receipt durability would contradict the specified closed plan and requires Attention, not a silently converted SQL failure into success.

## 15. Exception hierarchy

| Category | Identity and precedence |
|---|---|
| Construction/configuration/begin/primary SQL E | Identical reference is thrown after disposal; no QueryException/LostConnectionException substitution, cloning, re-instantiation or class/message-only test |
| Cleanup R | Retained alongside E; cannot replace E, start SQL, report, delete media or invoke a callback |
| Commit acknowledgement E | Identical E crosses primitive boundary; settlement retains it while durable classification is independently resolved |
| Native false without E | Distinct contract-failure evidence; do not claim an E that never existed; commit false is uncertain |
| Observer failure O | Does not replace E; uncertain settlement becomes Attention; never proves absence |
| Later diagnostic/model-formatting failure D | Does not change committed/rollback/uncertain persistence classification or replace the primary operation E |

Retain secondary Throwable references without calling getMessage/getTrace/string conversion inside A. After disposal, trusted diagnostics may extract redacted scalar data. An inert process-local evidence record survives the primitive throw without an external sink callback. Never attach PDO, a mutable model or session-bearing closure to it. If evidence retention itself cannot complete under catastrophic resource exhaustion, no runtime safety claim follows; crash reconciliation preserves bytes.

## 16. Disposal

Release every built-in statement/result cursor reference first, then clear the custodian's exact PDO property and all other local references. Statements retain their database handle, so clearing one PDO variable alone is insufficient. No external alias, generator, lazy row, bound object, captured closure, query cache or raw connection result is permitted. Avoid passing PDO/statement as traced function parameters; qualify `zend.exception_ignore_args=On` and prove E/R traces and evidence do not keep the session alive. Credential parameters remain sensitive and never become diagnostic serialization.

No application destructor/finalizer is registered. Exact native PDOStatement/PDO have no user subclass, custom constructor, fetch object, dynamic object property or bound-object destructor in this profile. Cleanup is native statement/resource teardown. **PDO's native destruction can itself roll back an active A and close its connection.** It is not accurate to promise zero native cleanup SQL after a failed explicit rollback; promise zero explicit retry and no rollback on another session. The guard remains active through that teardown. Server-side closure timing remains uncertain until qualified, regardless of local last-reference release. These boundaries follow the [PHP 8.4 PDO destructor](https://raw.githubusercontent.com/php/php-src/PHP-8.4/ext/pdo/pdo_dbh.c) and [statement teardown](https://raw.githubusercontent.com/php/php-src/PHP-8.4/ext/pdo/pdo_stmt.c).

Terminal Disposed means no application authority/reference to A can issue any further SQL. Only then restore the native handler stack/reporting mask. Do not invoke or replace the restored handler. Restoration has no active replacement callback to destroy. If a driver cleanup has an unexpected catchable failure, retain it secondarily and finish clearing references; uncertain teardown prohibits assuming server death. Fatal teardown is process-death recovery. Neither result may authorize physical deletion.

## 17. Post-disposal diagnostics and boundary

The owner and its required settlement adapter automatically invoke **no** logger, report(), event, cache, alert or generic response callback, even one line after disposal. They hand inert evidence/results to the application. This avoids renaming an owner-triggered callback as outside lifecycle while it can still finish B. Native receipt observation remains closed until its own resources are disposed.

Ordinary application reporting/cache/response/model infrastructure may run subsequently through a separately chosen application workflow that has no A capability. If B is still pending, the protected return/throw path does not invoke global reporting traps; caller disposition occurs first or diagnostics are deferred as inert work. A separately and deliberately invoked malicious logger that commits its own B is an external caller action, not a claim that B stayed untouched after that action. Tests record the exact return/disposal boundary and do not count later explicit diagnostic execution as owner finalization.

Invariant remains: **No callback reachable as part of owning/finalizing A has authority to dispose another transaction.** Lifecycle, disposal and required settlement contain zero such callbacks. Installed hooks cannot become exceptions to this promise. Uncaught-exception reporting belongs to the outer caller: API adapters must catch the primitive error before global rendering while preserving E; an outer caller that deliberately reports with a B-finalizing callback controls that action. Diagnostic failures never relabel persistence or compensate bytes.

## 18. Retry and lost-connection policy

Initial policy: **zero automatic retries**, including connect, begin, deadlock, lock timeout and ambiguous commit. Lost-connection classification is unnecessary for correctness: no root before begin confirmation; a SQL failure aborts only A; failed disposition stays uncertain; commit ambiguity is receipt-based. Diagnostic network labels after disposal are operational metadata and cannot select lifecycle behavior.

An explicit later request can reuse the same UUID under section 14. Future automatic whole-operation retry would require separately reviewed bounded policy, fully disposed old authority, qualified deadlock/noncommit class, stable deterministic command/assets, first-SQL receipt claim, no external effect and a fresh owner. Lock timeout is not automatically whole-transaction rollback. No production driver message is a permission to replay. Caller compose never retries or disposes the caller transaction; caller decides.

## 19. Caller composition

Preserve the reviewed explicit same-database context: exact already active supported PDO, inert command, one synchronous one-use DML capability. No standalone custodian is invoked. No child begin, commit, rollback, savepoint, reconnect, retry, container or ambient lookup occurs. Fixed SQL plans may be shared; lifecycle authority cannot be shared.

Caller begins root and, for parent continuation, the operation savepoint before compose. On failure, child throws exact E and invalidates context; caller rolls back the operation scope or whole root. On success, caller alone releases scope/commits root. Child success is provisional; no restoration/afterCommit callbacks are installed. Catching E and committing partial child SQL is caller misuse, not failed-child atomicity.

External native transitions must happen outside the synchronous action; rebind a fresh context for every later call. Active-state inspection is an entry precondition, never generation ownership proof. Missing/expired context, lazy/custom PDO, unsupported attributes or wrong database reject before SQL without touching caller state. The native warning guard also surrounds compose DML/statement teardown and restores afterward; it never releases caller PDO/root. No borrowed-session attribute change is allowed; incompatible caller attributes reject before child DML.

## 20. Foreign-root attacks

Use two independent controls for every phase: B on another database/session, and B on the same database through a different PDO. B holds unrelated sentinel SQL before A and remains native-active, visible to itself and independently invisible after A returns/throws/settles. Independent C must use fresh reads. Only B's own test caller subsequently commits/rolls back B and verifies durability/absence.

| A phase | Required B preservation |
|---|---|
| Connect/configure fails | No rollback/root adoption, no callback; B pending |
| Begin fails | Exact E; no retry/reconnect; B pending |
| DML fails, rollback succeeds | Only A SQL disappears; E same; B pending |
| Rollback fails | E primary/R secondary; A disposal/uncertainty; B pending |
| Commit confirmed | Only A durable; B pending; success cannot finalize B |
| Commit fails/ambiguous | A evidence settled conservatively; no replay/new-connection rollback; B pending |

Install container beforeResolving/resolving detector traps, custom detector, query/transaction events, model hooks, global warning handler, logger/report traps before A. Each would finalize B if invoked; all entry counters must be zero across owner/settlement. Warning faults must prove suspension/restoration. No default DB lookup or accidentally reused PDO is permitted. The same-database sentinel uses disjoint locked rows to avoid interpreting lock/deadlock interactions as owner authority over B; ordinary database conflict is not a callback finalizer.

## 21. Success callback attacks

Happy create/update/delete/batch plans must have zero model/query/transaction/container/logger/report/afterCommit/cache callback entry from construction through commit confirmation, native teardown and settlement return. Receipt/outbox are SQL rows, not functions. Install hostile listeners before success, then assert A durable and B still pending independently. Destruction/guard restoration is included, not excluded by stopping a counter at commit return. Later chosen outbox workers receive durable IDs and fresh sessions, never A/B handles.

## 22. Laravel allow/deny matrix

| Component/API | Inside private owner |
|---|---|
| DB::transaction, Connection::transaction | Deny; no closure/retry wrapper |
| Laravel beginTransaction/commit/rollBack | Deny all success and error paths |
| Exact native PDO beginTransaction/commit/rollBack | Allow only finite eligibility rules above |
| ManagesTransactions, DetectsLostConnections/concurrency detectors | Deny; no trait or detector entry |
| Transaction manager, afterCommit/afterRollback | Deny |
| Event dispatcher, query/transaction listeners | Deny |
| Container/service lookup/config helper | Deny; input is materialized profile |
| Database manager/resolver/connection factory | Deny |
| Connector factory/Connector::connect/createConnection | Deny, including construction retry/error path |
| Reconnector/replacement/lazy PDO | Deny |
| Grammar/processors | No live objects; pure reviewed immutable information allowed outside boundary |
| PDO construction helpers | Allow only sealed direct native construction; Laravel helpers denied |
| Connection prepared queries/Connection::run | Deny; exact native prepare/bind/execute only |
| QueryException wrapping/lost-connection handler | Deny; same native E retained |
| Model/relation mutation, hydration/casts | Deny; adapters outside root |
| Logger/report/cache/filesystem/mail/HTTP | Deny application effects; native socket/TLS cleanup is documented connection machinery |
| Native warning guard functions | Allow fixed null-handler/reporting-mask push/pop; no callback installed or called |
| Normal framework infrastructure | Only separately selected outside disposed owner/settlement, with section 17 foreign-root rule |

No method name matching Laravel commit is mistaken for native permission; exact receiver type and call graph are part of future architecture verification.

## 23. Model/relation API obligations

Protect all nine CMS families and outer wrappers; no inherited wrapper can write before a target adapter rejects. Actual product operations retain named finite actions: Course/Blog/Category/Teacher/Testimonial/Notice/FAQ/ServicePillar CRUD, Branding/SEO batch, primary selection/removal/replacement, media vault/editor workflows, Course FAQ/blog synchronization, derived-label batch, slug history, publication/display changes, imports/seed/baseline actions. These names denote plans, not new code in this report.

| API family | Required adapter or pre-SQL guard |
|---|---|
| save/saveOrFail/saveQuietly | One create/update action; no parent event or OrFail transaction wrapper |
| update/updateQuietly/updateOrFail | Same action with current-row revision; no inherited lifecycle |
| delete/deleteOrFail/deleteQuietly | Same finite deletion; preserve unsaved null/no-op and OrFail false; no inherited transaction |
| destroy/forceDelete/forceDestroy | One deduplicated atomic batch/count and actual domain deletion rules; no per-item independent commit |
| create/updateOrCreate/firstOrCreate/createOrFirst | Named fixed uniqueness/adaptation semantics; no callable attributes or framework withSavepointIfNeeded inside root |
| saveOrIgnore if installed/incrementOrCreate | Explicit installed-method audit; supported named product plan or reject before partial SQL, never silent fallback |
| Relationship save/create/createMany and quiet/many variants | Entire outer operation, target + pivot/touches, one plan; delegating target save then inherited attach is forbidden |
| BelongsToMany attach/sync/syncWithoutDetaching/toggle/detach/updateExistingPivot paths used by product | Named Course FAQ/blog or reviewed relation batch; no inherited pivot/touch escape |
| fill/forceFill | Plain in-memory fields only; internal incarnation/head/revision/admission/state denied; subsequent save uses gateway |
| replicate→save | New incarnation/key and re-admission; no copied internal document authority |
| push/pushQuietly | Reviewed whole batch or pre-SQL rejection; no recursive independent mutations |
| touch/touchQuietly/touchOwners | Named timestamp/related revision plan or pre-SQL rejection |
| increment/decrement/quiet/each forms | Typed arithmetic plan if product-supported, otherwise reject before SQL |
| Builders: update/delete/insert/upsert/insertOrIgnore/updateOrInsert/mass/force variants | Guard protected writes; maintained batch callers get named actions |
| toBase | Read use allowed; cannot return an unguarded protected mutation route |
| Raw maintained-source writes | Complete writer inventory adapted/build-enforced; no second mutation implementation |

Installed APIs and relation wrappers must be enumerated before implementation; no assertion here says every method already has a guard. Normal Golden Eye features cannot be removed to make a guard pass. Preserve current staff policies, shape validation, FAQ omitted-versus-empty/inactive rules, genuine FK failures, history and related-row behavior. Unsupported non-product extensions reject before target, pivot, timestamp or derived SQL.

## 24. Model-state obligations

All model state/hydration/relationship invalidation occurs outside the native root and after disposition evidence; casts/magic/events cannot run inside A. An externally applied model result cannot change persistence classification.

| State | Required treatment |
|---|---|
| Successful create | Committed key/new incarnation; exists=true; verified original/revision; no copied identity |
| Successful update | exists=true; committed current snapshot; refreshed/invalidated loaded relations |
| Successful delete | exists=false only after confirmed/resolved commit; retain historical identity/UUID for repeat detection |
| Ordinary rollback | Restore last confirmed snapshot; failed create not durable; persisted failed update/delete remains exists=true |
| Ambiguous commit | RequiresReload; key/UUID retained; no true/false existence assertion until receipt/current-row resolution |
| Compose provisional success | PendingCallerDisposition; second mutation prohibited; true means provisional SQL only |
| Compose rollback | Caller rolls scope; refresh restores old snapshot; no child callback restoration |
| Compose commit | Caller commits; refresh establishes durable new/deleted state |
| Compose failure | Invalidate; caller rolls scope then refreshes; refresh error cannot replace E |
| Failed delete | Rows/head/refs restored when rollback confirmed; uncertainty requires reload |
| Repeated delete | Use persistent identity/current missing row; no stale media detachment or resurrection |
| Stale model | Locked current incarnation/revision governs; text intent preserves newer image; stale destructive intent conflicts |
| Replicated new incarnation | New owner identity/re-admitted document; inherited retired head cannot be copied |

A successfully created/updated model is never generically marked exists=false. A deleted instance cannot save itself back into existence; new creation needs a fresh identity/action.

## 25. REF-01 preservation

No REF-01 redesign is required. Business + content/document/head + typed-primary/media-reference + receipt + outbox rows remain on the **same actual native transaction/session**. Rollback restores them together; commit establishes them together. Connection-name equality is insufficient. Native failures cannot delete bytes, weaken an admission FK or authorize cleanup.

Retain immutable asset identity/key/digest, immutable content documents, document and asset admission parents, typed primary references, exact manifested media-reference rows, current-read Render/Cache holds and PublicSnapshot audience/publication rules, bounded publication/cache windows, LegacyRetained, raw-managed consumer denial, disjoint namespace, permanent tombstones and writer/consumer inventory. Old document references survive head detachment until qualified document retirement. Raw legacy L and admitted managed M remain separate lanes; all nine RV29 datasets and their eighteen L/M controls remain unchanged obligations.

Exact GC certificate remains: correct managed namespace/immutable identity/key/digest, Ready + complete coverage, zero primary/document/vault/peer refs and permanent/legacy/backup/recovery pins, no ingest/use hold, qualified grace expired, admission parent deleted under CURRENT locks/RESTRICT, and Retiring + irreversible DeleteBytes operation + receipt **committed**. Unknown/ambiguous state retains bytes. Physical deletion is deferred until that certificate, by fresh worker authority; no rollback compensation, request unlink, uncertain-commit cleanup or filename reuse. Eventual managed-orphan cleanup remains a required positive outcome, not perpetual containment.

## 26. Sixteen RV30 mapping updates

All sixteen historical provider identities remain. RC = Course/history/FAQ-blog pivots/related policy/head/primary/ref/receipt/outbox snapshot; RB = Blog/history/course pivots/head/primary/ref/receipt/outbox. H = exact byte hashes. S = foreign sentinel, active/pending and independently invisible until its own caller completes. Every row carries common checks **Z**: zero container/detector/Laravel lifecycle/model/query/transaction/logger/warning callback entry; private standalone root only; no retry/reconnect; exact E on failure (no fabricated E on success); success cannot commit foreign work; failure cannot roll it back; H retained; explicit compose semantics unchanged. Each row needs its own success-finalizer control and native fault controls, including OWN-A/B.

| Dataset | Corrected lifecycle and retained outcome, in addition to Z |
|---|---|
| Course-success | Native A begin/RC delete/receipt/outbox/commit/dispose; RC deleted atomically, held old refs retained, H deferred; standalone exists=false, S pending; compose SQL provisional until caller commit/rollback |
| Blog-success | Independent native Blog plan; RB deleted atomically, unrelated Courses survive, H deferred; exists=false only after disposition; compose remains pending and S untouched |
| Course-owned-failure | Old deleting callback never enters; actual early fixed SQL E after begin; A rollback/dispose restores RC, failed A sentinel absent; exists=true on confirmed rollback; connect/begin/rollback controls preserve S |
| Blog-owned-failure | Separate early Blog SQL E; native abort restores RB/receipt/outbox/H; E identical; uncertain rollback invalidates model rather than inventing restore; S pending |
| Course-fresh-root | Callback A→B replacement impossible privately; create external B, bind fresh context, caller rolls operation scope to restore RC; B/S stays active; missing context rejects before SQL; no child finalizer |
| Blog-fresh-root | Same external transition exercised independently for RB; caller-only scope rollback/commit, B/S retained; E same; refresh after disposition |
| Course-native-generation | Native same-pointer rollback/begin transition only outside compose; old context expired, fresh context writes RC pending; caller scope rollback restores RC/H; no generation oracle; S pending |
| Blog-native-generation | Separate native same-pointer RB case; no depth/pointer ownership inference; fresh B untouched on failure and success, E same; model provisional/invalidated then refreshed |
| Course-different-pdo | Private A cannot be replaced; external new same-DB context owns compose RC; wrong-DB context rejects pre-SQL; both foreign sessions retain S; standalone different-DB A fault/success controls required |
| Blog-different-pdo | Equivalent RB context and namespace checks independently; no ambient default drift; external replacement root untouched; exact E and H |
| Course-foreign-child | Caller B/C remains original level2; caller creates D operation savepoint, child only RC DML; caller rolls D on E; B/C/S unchanged; child success cannot release D or B/C |
| Blog-foreign-child | Separate RB/level2 case; all caller savepoints/sentinels preserved; child no native lifecycle even on failed SQL; refresh only after caller disposition |
| Course-owned-child | No private nested standalone root; native root failure fully restores RC, plus explicit caller-child lane restores operation scope while preserving parent S; exact E in both |
| Blog-owned-child | Both standalone abort and explicit caller child independently restore RB/H; private disposed or caller parent pending; no child retry/finalizer |
| Course-deleted-failure | Inject inert exact E after real delete/history/pivot/head/ref/receipt/outbox SQL; native rollback restores full RC/H, not a pre-SQL mock; compose caller performs restore; failed delete exists=true only when confirmed |
| Blog-deleted-failure | Independent real late RB failure with exact E; native abort or caller scope restore all rows/H; no physical cleanup, B pending; uncertainty uses RequiresReload |

The historical callbacks remain preserved test inputs, with explicit non-entry plus real SQL faults replacing their execution inside A. This does not rewrite their former pending-sentinel, transaction-depth, durable-row or exact-E observations away. No custom generation assertion is falsely reported executed against the new nonexistent custodian.

## 27. G03 native-transition and nested/reference mapping updates

All twelve nativeTransitions rows remain. **U** means transition from an old callback is unreachable inside sealed A (no callback/reconnect/Laravel lifecycle/exposed PDO); **R** means the caller may perform it externally; **T** means historical durable-ref/H/E/S and eventual orphan outcomes remain required. Every row additionally checks Z from section 26, success and failure finalizer directions, and separate native owner fault cases. Commit-acknowledgement E uses the two-layer contract, not loss of identity.

| G03 dataset | Corrected mapping and required outcome |
|---|---|
| commit | U/R/T: caller commits accepted interval externally; durable business/ref/H survives later E; no compensation; independent S control |
| rollback | U/R/T: caller rolls operation scope; failed business/ref/receipt/outbox absent; H initially retained, true managed orphan eventually collectible; E identical |
| commit-disconnect | U/R/T: committed ref/H remains before and after external disconnect/later error; no bookkeeping unlink; S pending |
| rollback-disconnect | U/R/T: failed interval absent, H initially safe, certificate-based orphan cleanup; disconnect has no media authority; E exact |
| active-disconnect | U/R/T: caller session may remain held despite framework pointer clear; original outcome observed conservatively; H retained, context invalidated; no child reconnect or inference |
| commit-reconnect-foreign | U/R/T: original durable ref/H protected; caller's replacement B/S pending until caller alone finalizes; owner cannot acquire it |
| rollback-reconnect-foreign | U/R/T: old interval absent/H safe; replacement B/S untouched; exact E and eventual qualified orphan deletion |
| active-reconnect-foreign | U/R/T: original state uncertain until qualified; old context expires, new bind outside action; B remains active/pending; H not compensated |
| commit-same-pdo-fresh | U/R/T: original durable ref/H survives, newer same-pointer B/S independently invisible; no depth/generation heuristic; exact E |
| rollback-same-pdo-fresh | U/R/T: original SQL absent, H initially retained/eventually eligible; fresh same-pointer root unaffected by both finalizers |
| commit-replaced-pdo | U/R/T: original durable row/ref/H retained; external different pointer/root S unchanged; explicit namespace, no manager/default drift |
| rollback-replaced-pdo | U/R/T: original business/ref absent, retained H; replacement pending SQL remains; E identical; eventual managed orphan cleanup |

| Original G03 nested/reference family | Required updated test observation |
|---|---|
| Exact native commit→reconnect hard probe | L literal and M admitted independently durable ref/H before reconnect, immediately afterward and after foreign rollback; S pending throughout A; original E preserved |
| Ordinary owned root/child rollback | Standalone native abort and explicit caller child separate; failed SQL absent, parent continuation, initial H then eventual certified orphan deletion |
| Ordinary commit | Durable row/ref/H immediately usable, no cron admission lag |
| Disconnect retirement callback throw | No callback in A; external callback control once with exact E and already durable ref/H retained |
| Complete nested later-reference then throw | L raw type=text first asset retained; M first admitted; second H safe at throw and true orphan later; caller active, callback count retained externally, both hashes checked before/after caller durability |
| parentCompletion staged-private-interval | Earlier accepted child survives failed later caller scope; S/child ref/H durable only after caller commits; exact E |
| parentCompletion pending-original-interval | Caller rolls original interval; child business/ref absent; parent S survives chosen scope, initial H/eventual orphan; exact E |
| Begin-owner direct-reference | No begin listener inside A; earlier external raw L or admitted M reference survives later failed child scope/caller commit; exact E/ref/H |
| Begin-owner rich-text-reference | Separate HTML/document variant with same durable/ref/H/E guarantees, not replaced by typed photo only |
| Missing scope/recreated public savepoint | No marker-derived media authority; stale context rejects, public-name recreation cannot unlink or finish fresh root; retain uncertainty/H/E |
| Intact scope/public name reuse | Caller operation rollback restores SQL while parent retained; name grants no byte authority; eventual orphan cleanup only |
| Detached copied sibling compensation | No closure/receipt compensation capability; stale operation replay cannot retire durable admitted sibling/ref/H |
| MySQL fallback recreated markers | No fallback media authority; assert only actually observed absent failed interval; uncertain H retained; do not invent earlier reference durability |
| Original scope first Throwable/missing-scope fallback first native error | Exact original E despite secondary native rollback, observer or diagnostic error; no Laravel substitution or retry |
| Peer direct-reference | L remains LegacyRetained even after peer handle closes; M prior shared-registry pin/admission; local failure does not change peer ref/H |
| Peer rich-text-reference | Separate durable rich text/H control after handle closes; no direct-slot-only substitute |

Public marker/WeakMap/witness internals are obsolete mechanism assertions, with these explicit equal-or-stronger outcome replacements. No historical file or result is modified. External caller transitions remain executable future obligations, not a forbidden-state excuse to drop coverage.

## 28. OWN-A future executable test design

Use disposable native MariaDB/InnoDB databases, PHP 8.4 exact PDO/mysqlnd and an external protocol-aware fault proxy. The proxy is lab-only, never a production dependency. Fixtures/bytes/B roots/hooks are established before entering A. No fake PDO subclass is the acceptance proof.

1. Internal test build constructs/configures A through the exact production path. Native control verifies target/attributes and no custom statement class.
2. Proxy arms a one-shot socket failure immediately before the native begin request, after successful configuration. A fixed test barrier may pause only in the lab harness; it is not a callable production participant or exposed PDO.
3. To assert identity, a test-build-only fixed native-call catch saves the **same** thrown E into a test-owned retained slot, then rethrows E. No callback is run, no PDO escapes. A second independent begin call cannot produce the same object and is not valid evidence. Release builds have no observation seam; paired proxy/native controls verify the seam has not replaced native execution.
4. Outer primitive catch asserts `assertSame(captured E, caught E)` after disposal, not message/class equality. Counters/proxy transcript assert one connection/one begin, zero retry/reconnect, no owner business/ref/document/receipt/outbox SQL or explicit rollback, zero container/detector/event/report/warning handler entry.
5. B stays active, self-visible/pending and independently invisible in both same-DB and different-DB variants until its caller completes. Asset digest/reservation unchanged. No statement/PDO is retained by traces/evidence; native socket-close observation proves local release.
6. Add constructor failure, malformed handshake/reply and TLS failure controls; global warning handler would finalize B if invoked. Assert guard restoration using a harmless explicit warning **after** A return in a separate diagnostic-control test, never by triggering the critical trap while B is pending.

Capture instrumentation is exact native error observation in a test build, not a historical custom driver witness. A seam supplying a preconstructed E only proves catch ordering and must be paired with the native socket-failure acceptance above.

## 29. OWN-B future executable test design

Install real standard hooks: beforeResolving/resolving LostConnectionDetector, custom detector binding, database transaction/query listeners, model events, global report/logger trap, and PHP error handler. Setup/resolution fixtures occur before recording the A interval. Every trap increments an entry counter; critical variants commit B and roll back B separately if entered. Preserve pre-resolved singleton control.

Run native success, construction/configuration failure, begin loss, early/late SQL failure, rollback loss and commit-loss/ambiguity. At private-interval and full protected-return boundaries every counter is ZERO and B is still pending independently. Include malformed native packets/writes so the warning guard is challenged. Do not call Laravel test helpers/reporters with B-finalizing traps between A and the sentinel assertions. Use an independent native observer and test-owned scalar counters.

After A/B disposition, deliberately invoke diagnostic infrastructure in a separately labeled control, demonstrate traps actually work and verify no A capability remains. Demonstrate exact error handler/mask restoration for no-handler, closure handler and invokable-object handler cases; retaining/restoring the object must not run its destructor inside A. No callback moved after disposal can be an automatic part of owning/finalizing/settling A.

## 30. Rollback-failure future test

Proxy/lab reproduces: native A begin → actual transactional business/head/ref/receipt-plan SQL → deterministic native constraint-error E at statement N → proxy loses rollback response or closes A's socket before rollback request completes → native rollback R. A lab fixed phase marker/proxy packet transcript supplies timing, not an arbitrary participant function. Add native deadlock-aborts-root variant, distinguishing absence of transaction from acknowledged rollback.

Assert exact E thrown; captured R secondary, no logger/stringification before disposal, no reconnect/second explicit rollback/foreign SQL or byte deletion. Driver destructor may attempt native cleanup on the same A; transcript labels that separately instead of lying about zero native rollback traffic. B pending and exact H retained. Fresh native observer determines qualified absence or Attention, never treats silence as proof; receipt protocol anomalies are Attention. A real native failure plus ordering-only inert-E seam controls must both pass. All databases/proxy fixtures are disposable; production is never involved.

## 31. Ambiguous-commit future test

Two separate native protocol schedules are mandatory:

| Fault schedule | Evidence and acceptance |
|---|---|
| Server commits; proxy receives/records server COMMIT OK then discards client acknowledgement and closes client leg | Native commit throws captured E; primitive catch same E; no explicit rollback/replay. Fresh observer finds matching receipt/result; product returns CommittedButAcknowledgementFailed and retains E. Business/head/ref/outbox exactly once, H protected, B pending |
| Commit not delivered/server transaction terminated without commit | Proxy transcript proves no COMMIT reached server, server-side lab control confirms old session termination, fresh writer read sees no receipt/rows. Product NotCommittedRetryEligible only under protocol; explicit same-UUID retry commits exactly once |

Add delayed-server-commit control where a first fresh read is absent: result must remain Reconciling, not false failure/retry eligibility. No session-kill privilege is a production requirement; lab termination/transcript qualifies the negative control. Runtime without equivalent definitive evidence stays Attention. Add concurrent same-UUID attempts, receipt mismatch, observer outage, outbox uniqueness and replay-after-success tests: claim precedes business SQL, duplicate blocks/returns stored result and cannot duplicate rows/outbox. Selected asset bytes are never compensated in any schedule.

## 32. Shared-host requirements

The primitive protocol works in principle with PHP 8.4, ordinary PDO MySQL/mysqlnd, an ordinary MariaDB database and InnoDB transactions/FKs. mysqlnd is a PDO client-build qualification, not PFS or a privileged service. Some alternative PDO client builds auto-reconnect internally: PHP 8.4's [PDO MySQL source](https://raw.githubusercontent.com/php/php-src/PHP-8.4/ext/pdo_mysql/mysql_driver.c) includes a conditional MYSQL_OPT_RECONNECT path and notes mysqlnd lacks reconnect. Unknown builds are not automatically accepted as exact no-reconnect owners.

No PFS, transaction-generation witness, privileged database view, server root, daemon, XA or external coordinator is required. Lab proxy/native observers are test equipment only. Native warning-handler suspension/restoration uses standard PHP functions; no extension/dependency change is proposed. Actual Hostinger PHP patch/build, handler behavior, TLS, socket/timeouts, table engines, constraints, session SQL modes, durable storage and bounded cron qualification remain later gates. No report says those runtime gates passed.

## 33. Remaining architectural risks

1. Fresh independent review must attack the native warning guard, handler-stack/object lifetime, connection transport/TLS and client auto-reconnect qualifications. Bare PDO without those restrictions is rejected by this correction itself.
2. Complete last-reference disposal, Throwable trace safety and catastrophic/fatal teardown require native runtime evidence. Local disposal cannot prove timely server termination; negative receipt uncertainty remains Attention unless definitive evidence exists.
3. Receipt first-claim uniqueness/result atomicity and authoritative fresh observation must be implemented/qualified before retry eligibility exists. A proposed table name alone is not idempotency.
4. Closed call-graph/attribute/profile allowlists and schema/trigger inventory must be enforced. Privileged reflection/native instrumentation, arbitrary same-request async callbacks or malicious internal SQL are not isolated by PHP private properties; ordinary framework hooks remain in-scope non-entry tests.
5. Outer model/relation/writer and consumer coverage is broad. One canonical executor must preserve all product policies and compose parent-continuation behavior without inherited partial SQL or callback model hydration.
6. REF-01 admission/hold/GC races, parser/namespace coverage, legacy/peer retention, eventually collectible managed orphans and outbox crash recovery retain all existing obligations. This correction supplies no runtime proof of them.
7. Historical EX-01/MV-EX/Saroj/FS-01 limits remain separate; no checkpoint or historical red result is rewritten. Suppressed native warning text reduces in-interval diagnostics; primary PDO errors/phase/UUID and post-disposal evidence are preferred to reopening global callbacks.

These are review/implementation/runtime qualification obligations, not known remaining OWN-A substitution or OWN-B container-entry branches in the specified corrected call graph.

## 34. Exact next action and preservation checks

Request a **fresh independent design review** of this correction plus the unchanged architecture/closure/independent-review inputs at the frozen checkpoint. Review must challenge all phases, the PHP-native warning/driver/teardown additions, sixteen RV30 rows, twelve G03 transitions and nested/reference variants, and REF-01 combined invariants. It must adjudicate the design without treating this author's verdict as evidence.

Implementation remains unauthorized pending that review and subsequent explicit authorization. No GE-0V start, source/test/migration edit, commit, push, merge, deployment or production access follows from writing this report. Future tests in sections 28–31 are specifications, not executed tests. Document structure and input preservation are checked read-only; no test script is added to the repository. The final delivery records the actual preservation result separately from application testing.

Completed document/preservation validation: 35 consecutive numbered sections, all sixteen named RV30 rows, all twelve named G03 transition rows, and no trailing whitespace. A before/after SHA-256 inventory of 671 existing Git-listed tracked/untracked nonignored files found zero changed or missing files; this requested report was the sole added path. Tracked and staged diffs remained empty and HEAD remained the exact frozen hash. This inventory does not claim exhaustive hashing of ignored files or PHP/vendor runtime qualification. No application tests were run or edited, consistent with the explicit design-only instruction.

## 35. Final verdict

**OWN-01 LIFECYCLE DESIGN CORRECTED — READY FOR FRESH INDEPENDENT DESIGN REVIEW**

The proposed sealed native custodian removes stock Laravel begin/rollback substitution, lost-connection classification and container reachability; includes connection construction, warning handling, success/error finalizers and native disposal; preserves exact primary Throwable identity and truthful separately resolved commit outcomes; and retains caller composition and REF-01 without redesign. This is design readiness only. **Implementation is not authorized; runtime safety is not claimed.**
