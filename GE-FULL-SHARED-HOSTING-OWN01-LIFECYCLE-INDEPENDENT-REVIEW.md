# Golden Eye — corrected OWN-01 lifecycle independent design review

Review date: 2026-10-15, Asia/Katmandu. **DESIGN REVIEW ONLY.**

**OWN-01 CORRECTED LIFECYCLE REVIEW FAILED — CALLBACK ISOLATION BOUNDARY REOPENED**

Removing Laravel's lifecycle eliminates the two previously identified stock begin/detector branches. The replacement still does not establish its broader closed-callback guarantee. Warning-handler suspension does not suspend PHP's automatic cyclic garbage collector. The collector can invoke a pre-existing application destructor during otherwise permitted native PDO work, and that destructor can finalize an unrelated transaction. PHP fatal-request shutdown is a second unclosed path into ordinary Laravel reporting. These findings require a separate design correction; none is implemented here.

## 1. Exact baseline

| Item | Independently observed value |
|---|---|
| Frozen HEAD | `25de7cccafc977cc021e1f780c50ec3d0928d2a3` |
| Installed framework | Laravel `v13.34.0`, from `composer.lock` and installed source |
| Entry tracked/staged state | Both diffs empty; pre-existing untracked reports/artwork retained |
| Architecture audit SHA-256 | `a4441340e51fc677f42c6902cd9d45989255af47bad377cd1483d4232ea454d5` |
| OWN/REF closure SHA-256 | `fcbe5cdfc07d386e456cf78769208cb2724f7da784d518a1176a705683f9d6b5` |
| Previous independent review SHA-256 | `05f690ffbdc922aa22d8d963b28d26fc708172659e672c87a3b54b524c2c5baf` |
| Lifecycle correction SHA-256 | `09e0de6bb058c085e1ff510c05ca0590153207c93f163243bbd6eacd916685b6` |
| Local diagnostic PHP | PHP `8.4.20`, Zend `4.4.20`, ZTS, Visual C++ 2022 x64 |
| Target runtime | Hostinger Business PHP/PDO/MariaDB build **not inspected or certified** |

The revised attached software-architecture review brief governs the final verdict wording and sole deliverable. The earlier brief authorized temporary ignored reviewer evidence. That temporary material is removed after preservation checks; this report contains the material observations. No application implementation or acceptance-test changes are included.

## 2. Reviewer independence

This review starts from the supplied documents and frozen files, without authoring history for the audit, closure, previous independent review, or lifecycle correction. Their verdicts are claims to challenge, not evidence of correctness. This is independent agent analysis, not a claim of an independent human organization.

The project `laravel-best-practices` skill was applied from `.cursor/skills/laravel-best-practices/SKILL.md`. Its express requirement to use a sub-agent was satisfied by one helper that read nine generic rule files only. It did not inspect the candidate, develop findings, edit files, execute application code, or access databases. All architecture findings and adjudication below are this reviewer's work. User instructions prohibiting implementation govern over ordinary skill preferences for Eloquent, event dispatch, and tests. Boost `search-docs` is not exposed; no code change requiring it was made.

## 3. Governing evidence and limits

Primary inputs are the four hash-identified reports in section 1. Targeted cross-checks used installed `Connector`, `MySqlConnector`, `MariaDbConnector`, `ManagesTransactions`, `DetectsLostConnections`, Eloquent Model/Builder/relation wrappers, HTTP Kernel, `HandleExceptions`, `bootstrap/app.php`, and `config/database.php`.

Historical assertions were independently checked against `tests/Feature/Ge0r313FinalLocalCorrectionTest.php:201` and `tests/Feature/Ge0gG03ReconnectIntegrityTest.php:196`, with their assertion bodies and nested/reference test families. The original frozen independent probe remains SHA-256 `e7edee6d146e053d0ffb8487357577efbc765e2ad0cad1cc198b6b793280d089`. Existing G03/RV29/RV30, containment, H2, and Course/FAQ reports retain their original runtime/result boundaries. No historical failure or unexplained FS-01/EX-01/MV-EX/Saroj cause is relabelled.

Official PHP source was fetched at the reproducible **`php-8.4.20` tag**, separately from the correction author's moving `PHP-8.4` branch references. Important evidence:

| Source | Inspected mechanisms |
|---|---|
| [Zend handler functions](https://raw.githubusercontent.com/php/php-src/php-8.4.20/Zend/zend_builtin_functions.c) | `set_error_handler`, `restore_error_handler`, handler ownership transfer |
| [Zend cyclic collector](https://raw.githubusercontent.com/php/php-src/php-8.4.20/Zend/zend_gc.c) | Automatic threshold collection and user destructor execution |
| [Zend exception construction](https://raw.githubusercontent.com/php/php-src/php-8.4.20/Zend/zend_exceptions.c) | Backtrace argument retention flag |
| [Zend error dispatch](https://raw.githubusercontent.com/php/php-src/php-8.4.20/Zend/zend.c) | User error-handler dispatch |
| [PHP request/error machinery](https://raw.githubusercontent.com/php/php-src/php-8.4.20/main/main.c) | Warning display/log gate, fatal recording, shutdown order |
| [PDO handle implementation](https://raw.githubusercontent.com/php/php-src/php-8.4.20/ext/pdo/pdo_dbh.c) | Constructor, native lifecycle, statement ownership, final free |
| [PDO statement implementation](https://raw.githubusercontent.com/php/php-src/php-8.4.20/ext/pdo/pdo_stmt.c) | Binding conversion, fetch modes, retained handle, statement destruction |
| [PDO MySQL driver](https://raw.githubusercontent.com/php/php-src/php-8.4.20/ext/pdo_mysql/mysql_driver.c) | Driver construction, options, native transaction operations, reconnect conditional |
| [PDO MySQL statements](https://raw.githubusercontent.com/php/php-src/php-8.4.20/ext/pdo_mysql/mysql_statement.c) | Prepared execution/result and statement cleanup |
| [mysqlnd transport](https://raw.githubusercontent.com/php/php-src/php-8.4.20/ext/mysqlnd/mysqlnd_vio.c) | Socket construction, fresh TLS context, close |
| [mysqlnd wire protocol](https://raw.githubusercontent.com/php/php-src/php-8.4.20/ext/mysqlnd/mysqlnd_wireprotocol.c) | Native warning emission on malformed packets |
| [PHP transport factory](https://raw.githubusercontent.com/php/php-src/php-8.4.20/main/streams/transports.c) | Native transport selection distinct from URL wrappers |
| [OpenSSL stream implementation](https://raw.githubusercontent.com/php/php-src/php-8.4.20/ext/openssl/xp_ssl.c) | Certificate/key paths and CA stream-loading fallback |

Source snapshot hashes include handler functions `0163481f0578fd8c5436a72b9531919648f9e8f8d54a831cfb8fe82fbe38e66b`, collector `74364fe9e12f0c3df9941759960759847bac6135d9117299c2f696fa9c9a6a1f`, and `main.c` `2d832f21900f3d88ff98a4057b436120dfd282115c1b828a1186965a6c26f0f6`.

Executed diagnostics were isolated PHP handler-lifetime and engine/PDO-SQLite probes, without Composer/bootstrap/Artisan or application DB access. They are **not** native MySQL, Hostinger, or implemented-custodian acceptance tests. An isolated MariaDB scratch instance was initialized while preparing a stronger control, but no client connection or Golden Eye SQL was sent to it; it exited and no reviewer-created process remains. No target credentials or production connection were used. Distinguish these observations from future tests throughout this report.

## 4. Corrected lifecycle call graph

The intended synchronous path is:

```text
Previously materialized profile + recursively inert command/assets/UUID
  -> native set_error_handler(null), retaining prior handler
  -> save mask with native error_reporting(0)
  -> exact new \PDO(mysql DSN, scalar credentials, closed options)
  -> fixed native attributes/session SQL/expected-database verification
  -> beginTransaction once
  -> first mutation claim; fixed prepare/bindValue/execute/fetch plan
  -> commit once OR eligible rollback once
  -> destroy every statement/result; release every A handle reference
  -> Disposed (local authority gone; server termination not thereby proved)
  -> restore handler stack and reporting mask
  -> primitive inert result or identical E
  -> if required, separately closed fresh receipt observer, then inert outcome
```

The **explicit application call graph** excludes container, manager, Connection, Connector, transaction traits, lost-connection detection, dispatcher, logger/report, model/relations/builders, service providers, arbitrary participant callables, cache, media/filesystem effects, HTTP, mail, and queue. Native socket/TLS connection I/O is necessarily present. Autoload and profile resolution must already have completed before entry and cannot be action-triggered callbacks that finish B.

The **actual engine-expanded graph** has two omitted edges:

```text
ordinary array/object reference bookkeeping
  -> automatic cycle collection -> ambient application __destruct -> B finalizer

native allocation/request fatal -> PHP request shutdown
  -> registered Laravel handleShutdown -> reporting/container/rendering -> B trap
```

The first is demonstrated locally; the second follows the inspected PHP and installed Laravel source. Neither requires the owner to accept an object participant, expose PDO A, invoke a Laravel lifecycle method, or install a replacement warning callback. Therefore the full closed call graph is not established.

## 5. PHP warning-handler stack review

`zend_builtin_functions.c:1267–1321` answers the narrow handler questions:

1. `set_error_handler(null)` copies the previous handler into its return value when present, pushes the existing handler zval and its mask on separate engine stacks, and marks the current handler undefined. This selects native error handling; it is not an application callback.
2. Its successful return is the prior callable or `null` when there was none. Invalid supplied parameters can throw; the fixed null argument is valid. The old source comment mentioning false is not the PHP 8.4 return contract.
3. The stack retains ownership strongly. The stack push transfers the prior engine-owned zval; it is not a weak pointer. An additional returned copy can be retained or released without destroying the stacked callable.
4. Thus entering with a closure, object-method array, or invokable object does not immediately destroy that handler or captured objects. A handler reachable from this root cannot be collected as unreachable cyclic garbage.
5. `restore_error_handler()` can, in general, release a current handler and execute its destructor. Under the specified unchanged **null current handler**, that destructive branch is skipped; the old stack entry and mask transfer back to the current handler.
6. A null prior handler is a real stack state and must be restored with one matching pop. Restoring a returned callable via another set operation would not preserve the original mask/stack.
7. Nested saved handlers remain below the single new null entry; matched restoration preserves them. No code inside the interval may push another handler or disturb this stack.

Zend error dispatch falls back to native handling when no user handler is present. `main.c:1341` gates ordinary warning display/logging on the reporting mask; zero suppresses these usual paths. mysqlnd packet warnings therefore cannot call Laravel's normal warning handler under the prescribed guard. `error_reporting(0)` alone would not disable an installed custom handler; the null-handler step matters.

This verifies the warning path, not all PHP execution. Core/startup errors, fatal-request teardown, cyclic destructors, native-extension instrumentation, and output shutdown have different mechanisms. The correction correctly excludes signal/instrumentation/reentrant async execution, but synchronous automatic GC is not one of those exclusions and is not controlled by these three functions.

## 6. Handler lifetime attacks and new counterexamples

**Handler H itself:** for no handler, closure capturing an object, object-method handler, invokable object, and an additional underlying stacked handler, standalone PHP 8.4.20 probes observed strong retention and zero handler-object destruction inside the null-handler interval. Native warning probes made zero application-handler calls during that interval; four deliberately restored-handler controls called their handlers afterward. Removing the restored handlers then destroyed the four owned capture/handler objects. The stacked-handler identity was restored. These are local controls, not target certification or a complete every-mask fault matrix.

Saving the returned H and discarding that temporary reference is safe because the engine stack still owns H. Exception cleanup must execute a matched restoration only after A's last native resource is gone. A user-defined guard destructor is unnecessary and would introduce another exceptional ordering obligation. No production guard exists to inspect.

**P0 OWN-C — automatic ambient destructor during ordinary native work.** Correction sections 6, 10, 16, 20 and 21 promise no application destructor/callback from construction through disposal and settlement. They specify warning suppression but no lifecycle treatment of automatic cyclic collection.

Exact adversary:

1. Before A, B begins on a separate exact PDO and inserts a sentinel. A fresh independent observer sees zero rows. An otherwise unreachable self-cyclic application object K holds B; its destructor calls either B commit or B rollback. K was created outside A. The installed error handler H, if any, is a separate strongly retained object.
2. Ordinary pre-existing cyclic garbage brings Zend's possible-root buffer near its automatic threshold. No explicit collection or callback invocation occurs inside A.
3. A suspends its warning handler, sets the mask to zero, constructs exact PDO, begins its own root, prepares fixed SQL and binds an integer/string using native `bindValue`.
4. Reference bookkeeping crosses the GC threshold. `zend_gc.c:655–665,699–716` invokes collection automatically; `:1828–1836` invokes garbage-object destructors. K's destructor executes with the warning handler still suspended and calls B's finalizer.
5. A can successfully complete its own native work. B has nevertheless been committed or rolled back without B's caller choosing disposition. K never received A, a statement, a command object, or an owner capability.

The focused control used a permitted fixed `SELECT ? AS id, ? AS value`, two scalar `bindValue` calls, no DDL inside A, exact built-in PDO/PDOStatement, and `zend.exception_ignore_args=1`. A was local to a function and never exposed to K. Only scalar phase/begin/disposal markers observed A's phase. All B fixtures and garbage priming preceded the protected interval.

| Primed roots / threshold | K direction | Observed phase | Begin returned true and A not disposed | Independent sentinel before → after | B after A |
|---|---|---|---|---|---|
| 10000 / 10001 | Commit | Construction | No | 0 → 1 | No active root |
| 9999 / 10001 | Commit | Scalar binding | Yes | 0 → 1 | No active root |
| 9998 / 10001 | Commit control | No trap during A | N/A | 0 → 0 | Still active |
| 10000 / 10001 | Rollback | Construction | No | 0 → 0 | No active root |
| 9999 / 10001 | Rollback | Scalar binding | Yes | 0 → 0 | No active root |
| 9998 / 10001 | Rollback control | No trap during A | N/A | 0 → 0 | Still active |

Each positive case recorded exactly one K-destructor call; GC run count changed from zero to two. The pending controls recorded zero calls and zero collection runs before A returned. The rollback result is distinguished from an untouched pending sentinel by B's inactive root. Earlier exploratory insert probes showed the same engine behavior; the fixed-SELECT control eliminates fixture DDL from the protected path.

These probes used PDO SQLite for disposable native engine evidence, **not MariaDB acceptance**. The relevant collector is PHP engine machinery and scalar binding is shared PDO core. The source-demonstrated graph is not specific to SQLite; exact phase/threshold timing must still be reproduced on MySQL. Priming the buffer is adversarial test setup, not a production dependency. Normal long requests can also accumulate cyclic garbage. Calling K's destructor a forbidden owner participant does not exclude an ambient object installed before A.

**Minimum correction boundary:** separately specify and prove application-destructor non-entry for automatic engine collection, guard entry/exit, native resource teardown, exception unwinding, and required receipt observation. It must cover ambient objects and restore process state without a new premature callback boundary. This review does not implement or prescribe a repaired guard.

**P0 OWN-D — PHP fatal shutdown is not callback-free process death.** `main.c:1887–1952` calls registered shutdown functions first, then object destructors, and only later deactivates executor/request state. Installed `HandleExceptions.php:39–54` registers `handleShutdown` in ordinary Laravel bootstrap. Its `:236–241` checks the last fatal and invokes `handleException`; `:188–205` reports/renders through the container. Error reporting zero does not unregister this handler or prevent last-fatal recording.

Reachable path: resource exhaustion/native request fatal during construction, fetch or teardown → bailout bypasses normal finally/disposal → registered shutdown handler reports through Laravel → preinstalled resolving/report trap holding B finalizes B. The handler need not obtain A. Any surviving A/local references and B's shutdown-closure reference may still exist before executor deactivation. Even if A was already locally released at the particular fatal, callback-induced foreign B finalization remains possible.

No forced OOM/fatal or Laravel shutdown was executed here. This is a source-demonstrated design gap, separate from the executed GC finding. An OS kill with no PHP shutdown executes no such callback, but cannot justify treating every PHP fatal as that kind of death. The correction admits resource-exhaustion limits; it must explicitly distinguish loss of liveness/evidence from the still-required foreign-root safety boundary. **Minimum correction boundary:** separately adjudicate fatal-request reporting/shutdown while B may be live, including stock Laravel registrations, without silently weakening the no-foreign-finalization contract. No repair is supplied.

## 7. PDO client and mysqlnd behavior

The required semantic property is **a positively qualified native client with no automatic reconnect**, not the mysqlnd name as a logical necessity. mysqlnd is the correction's selected initial qualification. Merely loading mysqlnd does not prove PDO MySQL uses it; another extension may use mysqlnd while PDO is linked differently.

`mysql_driver.c:809–817` conditionally sets `MYSQL_OPT_RECONNECT` to true in applicable non-mysqlnd builds. Compilation symbols and linked-client behavior matter; do not claim every libmysql/MariaDB client invariably takes this branch. Conversely, the normal PHP PDO attribute set here offers no general portable reconnect-disable knob that overrides every such build. `ATTR_PERSISTENT=false`, `ERRMODE_EXCEPTION`, and native prepares do not prove no reconnect.

A separately reviewed alternate client/build could meet the guarantee if its source/build configuration and native fault tests prove reconnect disabled. An unknown build must reject, not inherit mysqlnd's qualification by analogy.

Future runtime gate, outside a mutation interval: identify both web and cron PHP patch/build, loaded PDO MySQL driver and actual `PDO::ATTR_CLIENT_VERSION` from a fresh disposable qualification connection; correlate with PDO MySQL module/build metadata and vendor patch information. Require a recognized mysqlnd client identification initially. Exercise disconnect during begin, prepared execution, rollback, commit and close, with protocol observations proving no successor login/session or replay. Client-version text and `extension_loaded('mysqlnd')` alone are insufficient. This gate has not run on Hostinger.

## 8. Native construction, TLS and transport

Literal `new \PDO` with a literal `mysql:` prefix bypasses Laravel factories and `PDO::connect` driver-subclass selection. PDO's native constructor still parses the DSN and option array, initializes the driver, opens a transport, authenticates, negotiates charset/TLS, and may warn/throw. It must remain inside the guard. Named aliases and `uri:` DSNs can reach configuration or stream opening and are correctly excluded. Neither class autoload nor custom statement construction is needed for exact built-in classes with no class-selection attributes.

For mysqlnd TCP/Unix connections, `mysqlnd_vio.c:212–214` passes a null context to the native transport factory. The TLS path allocates a new context and applies fixed scalar options. This supports excluding ordinary default-context notification callbacks for these paths; it is not a blanket claim about arbitrary wrappers, named pipes, custom native plugins or a different client. DNS, TCP/socket operations and OS/OpenSSL file access are native activity, not Laravel resolution. Authentication plugins/native instrumentation require build qualification.

TLS needs a concrete local-file restriction. In `xp_ssl.c:801–819,911–915`, CA loading can fall back from OpenSSL loading to `php_stream_open_wrapper`; a wrapper is opened **before** its `is_url` flag is rejected. Thus a malicious registered wrapper cannot be made harmless by assuming remote streams are rejected afterward. Custom local wrappers, a replaced `file` wrapper, and fallback `openssl.cafile` configuration must be covered by the closed profile/runtime qualification. The correction excludes custom transport/hooks broadly; interpreting that as excluding these paths is necessary. Its assertion that TLS reads are merely native does not itself verify a particular deployment.

This is recorded as a construction allowlist/qualification obligation, not an executed TLS counterexample using an admitted target profile. No custom wrapper, malicious DSN, or alternate PDO class was used to establish OWN-C. Constructor GC and fatal-shutdown findings remain even with ordinary local TLS files.

## 9. Configuration parity

Installed connector source, not environment secrets, establishes current semantics. There is no need to invoke a connector inside A to reproduce its fixed settings.

| Setting | Independent parity result / obligation |
|---|---|
| Target/DB URL | Materialize parsed named profile beforehand; explicit database in DSN, verify `SELECT DATABASE()` before begin. Laravel also issues `USE` by default; correct DSN target plus verified database is equivalent for this single target. No read/write routing or ambient default may select A |
| Host/socket/port | Preserve explicit socket precedence or validated TCP host/port; reject NUL/semicolon/DSN injection, alias/URI, named-pipe and unqualified transports. Qualify actual localhost/socket behavior |
| Charset/collation | Config uses environment-configurable utf8mb4 and utf8mb4_unicode_ci defaults. Connector issues SET NAMES plus collation; profile reproduces both, not only DSN charset. A required nondefault cannot silently become the default |
| Strict modes | Six-mode MariaDB list in correction equals installed MariaDbConnector strict policy. MySqlConnector has a server-version branch including NO_AUTO_CREATE_USER for old MySQL; that old-server profile is not silently equivalent. Explicit `modes`/strict=false must be deliberately supported or rejected |
| Timezone/isolation | Neither is explicitly in frozen connection config. Preserve future explicit values with finite validated session settings; otherwise qualify server defaults. Do not infer session timezone from Asia/Katmandu |
| PDO defaults | CASE_NATURAL, ERRMODE_EXCEPTION, NULL_NATURAL, STRINGIFY_FETCHES=false, EMULATE_PREPARES=false match installed Connector. Explicit FETCH_ASSOC prevents object hydration; it is an intentional additional restriction |
| Session/root | AUTOCOMMIT=true baseline, no pre-existing root; verify assumptions before begin. No INIT_COMMAND, pooled/resumed session or option-bag override may alter them |
| Persistence/reconnect | Explicit nonpersistent and qualified no-reconnect client are additional safety restrictions, compatible with current required product semantics |
| Multi-statements/local infile | Explicitly disable at construction. Current app does not require either for finite CMS plans; normal maintenance must be adapted rather than silently retaining a raw import escape |
| TLS | Current mysql/mariadb options expose optional SSL_CA. Preserve required CA and separately qualified cert/key/cipher/verification policy. No verify=false or plaintext retry after failure; include OpenSSL ini fallbacks and wrapper qualification |
| Tables/prefix | Empty configured prefix and fixed migration-derived table/column manifest. `prefix_indexes` affects schema naming, not runtime SQL. `engine=null` supplies no proof that every actual table is InnoDB |
| Ancillary settings | `use_db_after_connecting`, server `version`, explicit `modes`, isolation/timezone and URL query options require finite profile resolution; unknown semantics fail before connection rather than being discarded. Timeouts are qualified per driver; connect timeout is not a universal query/teardown deadline |

No known frozen required connector setting is omitted from the correction's stated scalar profile. That is a design-parity conclusion, not proof of the actual environment. Connection attributes with unsupported `getAttribute` must not be blindly queried inside A and mislabelled configuration mismatch; use supported native checks and build qualification. Native prepare fallback also needs the section 12 gate.

## 10. Begin failure and OWN-A recheck

`pdo_dbh.c:684–711` calls the native begin method and handles its native result/error; it does not invoke Laravel reconnect or a lost-connection classifier. With `ERRMODE_EXCEPTION`, the first native begin Throwable E can be caught by reference, retained unchanged, and rethrown after disposal. No wrapper, clone, new PDO, diagnostic conversion, retry, business SQL or explicit rollback belongs on that path. A false without E is separate contract evidence; no historical E is invented.

The previous substitution path in installed `ManagesTransactions.php:151–194` is removed by the proposed exact receiver/call graph. This closes the **specific OWN-A mechanism at design level**, conditional on reaching the prescribed catch/disposal boundary. It does not certify a nonexistent implementation or all exceptional paths while OWN-C/OWN-D remain open. No independent new example of same-class/message-only substitution is asserted.

Future real MySQL fault test: capture the *first actual* PDO begin E using a fixed test observation slot with no callable or connection escape; outer catch must see the identical object. Verify zero retry/reconnect/explicit rollback/business SQL and both B sentinels still pending. A second native call cannot establish object identity for the first failure.

## 11. Begin acknowledgement uncertainty

If the server began but the client never observed true, no business plan has run. The private session cannot contain another root from a participant because it is fresh, nonpersistent, not exposed, and no reconnect is allowed. Do not adopt an active-looking transaction or retry begin. Release its statements and exact PDO under the guard, retain prepared bytes, and preserve E.

Native destruction may observe an active server status and attempt rollback or simply close. Those operations concern the same session A. Closing a qualified nonpersistent, unreconnected session cannot itself address B. Timely server termination is not proved by losing a PHP reference; network/server cleanup may lag. No media compensation or definitive absence is inferred from that lag. This native-session argument survives; ambient callback exclusion does not yet survive section 6.

## 12. Fixed SQL executor attack

Finite action tags and literal reviewed templates avoid arbitrary SQL/transaction control. Positional unique parameters plus explicit typed `bindValue` avoid repeated-name parsing differences and reference binding. Exact PDO/PDOStatement and associative/scalar fetch exclude custom class constructors, property magic, lazy-row objects, result callbacks and Eloquent events. No stored procedures, DDL, transaction SQL, user identifiers, model casts or participant callable is admitted.

| Adversarial input/path | Required pre-entry treatment |
|---|---|
| Stringable object | Reject as object before PDO; core string conversion can invoke `__toString` if it gets through |
| Enum/DateTime/model/cast object | Normalize to canonical inert values outside the action or reject; never let binding perform object conversion |
| Resource/LOB/bindParam | Reject; resource binding/fetch can call stream operations. Use the reviewed scalar representation, not a stream |
| Object fetch/custom statement class | Deny ATTR_STATEMENT_CLASS and per-prepare constructor options; no FETCH_CLASS/INTO/FUNC/LAZY or dynamic object properties |
| Nested object/resource/reference-bearing graph | Recursively validate and freeze a plain command; reject cycles/unsupported aliases, not merely the top-level array |
| Encoding/oversized scalar | Canonicalize and bound beforehand; SQL rejection preserves E and aborts A. No failure authorizes deleting bytes. Bounds do not prove impossible OOM in an already pressured process |
| Float/decimal/time/JSON | Use explicit reviewed scalar types/canonical strings to avoid lossy or magic conversion; current-row validations remain inside the native locked plan |

Core binding at `pdo_stmt.c:252–284` performs conversion; scalar-only transport is materially useful. It still performs engine allocations/reference operations. Thus it is insufficient by itself to exclude ambient destructors; OWN-C uses an integer and a string, not a conversion object.

An additional driver qualification detail: `mysql_driver.c:214–223` can fall back to emulation when native prepare gets error 1295 even with EMULATE_PREPARES=false. Future finite SQL inventory and native protocol tests must establish that every admitted template is actually supported through native prepare, rather than treating the attribute as universal proof. The specified ordinary DML/SELECT set is compatible in principle; no unsupported template has yet been implemented or demonstrated.

## 13. Statement, exception and PDO resource lifetime

`pdo_dbh.c:648–655` gives each prepared statement a strong database-object reference. `pdo_stmt.c:2115–2155` destroys bindings/driver statement/fetch state and releases that database reference. Clearing the owner's PDO field first is insufficient while any statement survives.

| Retention path | Required conclusion |
|---|---|
| Statement alias or retained local array | Must release all references, including cleanup locals; built-in class identity does not make an alias harmless |
| Iterator, generator, lazy fetch | Prohibited; can retain statement/session and defer execution beyond Disposed |
| Closure capture | No closure or callback receives A; class loading/plan selection cannot capture it |
| Throwable trace arguments | May retain function arguments/arrays containing A or statements; affects E and R and all previous exceptions |
| Backtrace/debug evidence | Do not capture it inside A; independently generated backtraces can retain objects even when exception arguments are ignored |
| Evidence object/Throwable custom fields | Only preallocated trusted local evidence with scalar facts and retained inert E/R references; no session, statement, mutable model, destructor hook or previous-exception capability |

`zend_exceptions.c:267–270` selects DEBUG_BACKTRACE_IGNORE_ARGS using `zend.exception_ignore_args`. **On is sufficient only for the ordinary automatic trace-argument path.** It does not erase custom exception properties, previous chains, deliberate debug_backtrace results, closures, aliased resources or a retained current handler's captures. The default automatic Exception trace here is not requested with PROVIDE_OBJECT; a deliberately requested object backtrace is a separate hazard.

On is **not logically necessary** if every potentially captured argument graph is demonstrably inert and all session references are structurally untraceable. Given the correction explicitly relies on the setting instead of proving that stronger condition, it must be an explicit prerequisite, not an optional optimization. PHP exposes this setting as runtime configurable (`INI_ALL`); target/SAPI policy and actual effective value still require verification. Check outside each protected execution and in web/cron qualification; do not assume one php.ini applies to both. The local GC control used On and still failed callback isolation.

Disposed is a local capability/reference fact; it is never proof that the server has processed a close. No target lifetime/teardown acceptance is claimed.

## 14. SQL failure

Prescribed sequence is coherent: begin returns true → actual SQL1 changes rows → SQL2 throws E → retain E → mark Aborting → one explicit native rollback on the same A → release statements and A → throw exactly E. No listener, logger or reclassification is necessary.

Deadlock can already have aborted the root; a later rollback may throw R. A disconnect or malformed packet can also yield R/false. R is secondary; a diagnostic or observer failure never becomes primary. Do not stringify E/R during A, call custom methods, lose their last retained references, or attach A to them. In an all-InnoDB finite DML plan, acknowledged rollback restores business/history/pivots/document/head/reference/claim/outbox as one unit. Uncertain teardown does not permit announcing that restoration as confirmed.

Future tests need both a real native constraint/deadlock fault and a fixed inert exact-E ordering seam after real SQL. A pre-SQL mock does not demonstrate rollback. Those tests must include the ambient-destructor/fatal boundaries exposed here; merely proving query-event non-entry is insufficient.

## 15. Rollback failure and native cleanup

`pdo_dbh.c:1512–1530` tests native transaction state during handle free, calls the driver's rollback method if applicable, then closes/frees the handle. Therefore explicit rollback failure R can be followed by an additional **native cleanup rollback on A**. This is not a second application-issued rollback and is not a connection to B.

The MySQL rollback method calls the existing client's rollback operation; the close path closes the same client. No explicit Laravel callback or reconnect is present in those functions. A qualified no-reconnect client remains essential. Driver teardown can emit warnings, wait on I/O, or fail catastrophically; timeout/close latency are runtime gates, not a promised universal bound from ATTR_TIMEOUT. Warning suspension must cover statement and PDO cleanup, including the last statement-held reference.

DispositionUncertain is the truthful state when explicit rollback throws/returns false. Destructor invocation is not a rollback acknowledgement; losing local authority is not definitive server death. Preserve E, retain R/false evidence, never report RollbackConfirmed, retry cleanup on a new session, or delete media. The native-same-session policy is sound; OWN-C/OWN-D prevent accepting its callback isolation as complete.

## 16. Confirmed commit and success-path attack

If all participating tables are transactional and the complete business/document/head/reference/receipt/outbox plan executes on A, native commit returning true establishes that SQL unit together. Required success finalization then releases all statements and A before any model hydration, event, cache work, queue dispatch, logging or response construction.

An SQL outbox row is inert durable data. Dispatching a worker inside the root or between commit return and last resource release is not equivalent. Later workers receive durable IDs and fresh authority; no A/B handle or captured model closure escapes.

The intended explicit success path excludes known Laravel callbacks, but normal successful scalar binding already admits OWN-C. No SQL exception is required. A later teardown allocation/reference operation can likewise be an engine boundary worth attacking. A success-only test that stops counting at commit return would miss the stated interval. Create, update, delete, batch and media replacement each need success-finalizer controls with B pending through disposal/settlement return.

## 17. Commit uncertainty and two-layer product result

The conservative protocol is appropriate for server-committed/lost-OK, request-not-transmitted, socket-close-before/after durability, rejected commit, or false-without-Throwable cases: once commit is attempted without true confirmation, no explicit rollback, reconnect or replay; dispose A and classify uncertainty. Generic message/SQLSTATE heuristics do not establish which network schedule happened. A local pre-invocation rejection belongs to the ordinary abort path, not an invented native guarantee.

The primitive can throw identical E after disposal while its preallocated evidence carries phase/UUID. The trusted product adapter catches that E and obtains a separate durable classification. A matching receipt can truthfully produce `CommittedButAcknowledgementFailed` with a safe stored result while retaining E internally. This does not replace E with a newly constructed exception and is compatible with a separate primitive compatibility API that still throws E.

The transport contract must explicitly represent committed, committed-with-acknowledgement-failure, qualified noncommit, and unresolved Attention. Staff should receive UUID and durable-state/result information, with no generic failed-save/retry instruction after commit is proved. An unresolved response must not redirect as ordinary success or clear the stable command/assets. A chosen accepted/pending HTTP status and status lookup must preserve those distinctions; response rendering occurs only at the safe outer boundary. No Throwable, trace, credential or DSN is serialized. Caller B disposition obligations still apply before hooks/model/response infrastructure run.

## 18. Receipt protocol and concurrent same-UUID attempts

The unique claim must precede **all business DML** in the same transaction, although fixed target/session checks may precede begin and nonmutating claim-related reads may be necessary. It must not be inserted only after business rows have changed. The frozen proposals describe structures, not an installed receipt migration.

Required logical ordering:

1. Stable namespace/incarnation + mutation UUID identifies one request. Persist actor, action, canonical payload digest, target owner/new-owner identity and deterministic result binding. Define the unique scope so the same UUID cannot independently claim two actions/actors through a conveniently widened composite key. A mismatch is conflict/Attention, not a new accepted command.
2. After native begin, insert the unique claim before business mutations. Use exact normal insert semantics; do not ignore a duplicate and continue. The winner holds the unique-key lock until finalization.
3. Apply locked business/history/pivots/document/admission/primary/reference changes. Complete the receipt result and unique outbox operation keys on A. Commit is forbidden while a claim is incomplete.
4. Commit publishes the complete receipt and business unit together. Rollback removes both. No separately committed placeholder or incomplete receipt is accepted as success.

Concurrent A1/A2 with the same identity: A2's claim waits/conflicts on A1's unique key. If A1 commits, A2 cannot execute business SQL; after disposing its own failed attempt, a fresh authoritative read returns A1's matching result or identifies a mismatch. If A1 rolls back, uniqueness may permit a subsequent claimant; product retry authorization still follows the deliberately conservative policy. Timeouts/deadlocks remain failures, not permission to bypass the claim. A late old commit cannot coexist with a second successful claim for that unique identity.

This establishes at-most-once *accepted business mutation* given the stated receipt ordering and no unreceipted writer. It does not establish callback isolation, authorize automatic replay, or make a committed incomplete row safe. Retention/restore must not delete the uniqueness tombstone while an old UUID can be replayed. Payload digest alone without actor/action/namespace/owner binding is insufficient.

## 19. Definitive absence

A fresh empty SELECT can precede an old delayed commit. A repeatable-read snapshot can remain empty after a real commit. A replica can lag. No timeout, local null PDO, or one missing receipt proves noncommit.

Qualified absence requires a current authoritative writer observation **plus** proof that the old attempt cannot subsequently commit: confirmed server termination/noncommit, or a separately established durable fencing protocol. A lab proxy transcript plus server-side termination can prove a negative test; this does not confer a production kill/transaction-inspection privilege. A server connection ID by itself, especially if reused, is not a proof. Ordinary unique claim serialization prevents duplicate accepted mutations but is not automatically the exact definitive-absence classification promised by this interface.

Without such production evidence, keep Reconciling/Attention. This is acceptable for exceptional infrastructure ambiguity when normal CRUD works and positive receipt discovery resolves successful commits. It is not a permanent per-request 503, permission to strand routine operations indefinitely, or proof that reconciliation performance is adequate. Preserve bytes, UUID and staff-visible status; no blind new UUID or automatic retry. `NotCommittedRetryEligible` is available only on actual qualified noncommit evidence and the supported retry protocol.

## 20. Receipt-observation session

The observer is a new operation, not a reconnect of A. It uses an independently constructed exact native PDO to the same writer authority/namespace, matched warning protection, no pooled/caller connection, no Laravel lifecycle, and a finite SELECT-only receipt plan. It must not inherit an old transaction snapshot, call KILL/rollback against A/B, update a receipt, acquire unrelated mutation capabilities, or dispatch diagnostics. Release its statements and PDO before returning inert evidence.

Read error O, timeout, mismatch or unavailable authority leaves Attention; O cannot replace E, prove absence, authorize replay or physical deletion. No catch should open another observation connection automatically as a hidden retry. Positive complete matching receipt is stronger than an absent read.

OWN-C affects this observer too: native read-only SQL does not prevent an ambient destructor from using its independently held B. OWN-D likewise applies to request fatal shutdown. "Logically read-only" is a statement about the observer's SQL, not a proof that every reachable application callback is read-only.

## 21. Post-disposal and uncaught-error boundary

The correction properly says required owner/settlement code must not automatically call logger/report/cache/model or generic response hooks even just after disposing A when B remains pending. Restoration alone does not end all responsibilities if required observation is still outstanding.

An exact catch boundary is required at the immediate trusted primitive/product adapter **before** E can reach Laravel HTTP/console/queue global exception/reporting. Preserve E plus inert evidence; resolve or defer observation without callbacks. In a caller-owned outer scope, propagate only through trusted synchronous catches until that caller rolls back/releases/commits its scope as required. Only afterward may its chosen model/diagnostic/response processing run. No future implementation should rely solely on a framework dontReport list: handler resolution, rendering and response hooks can also run.

Installed HTTP `Kernel.php:140–148` catches escaped Throwable and reports before rendering; `:558–572` resolves the exception handler. `bootstrap/app.php` only configures dontFlash for OTP; it does not establish the special native boundary. Accidental escape therefore remains a mandatory negative regression, not an acceptable alternate adapter path.

For standalone A while an unrelated B exists in the same request, return/throw inert data to B's caller without automatic reporting. That caller is responsible for B disposition before voluntarily invoking hook-bearing infrastructure. A deliberately explicit later logger call by B's caller is different from required A finalization. This is a coherent **supported calling contract**, not a universal sandbox against arbitrary subsequent PHP. Uninstrumented application middleware/controller wrappers must not silently become the catch boundary. Fatal shutdown cannot be fixed merely by a normal Throwable catch, which is why OWN-D is separate.

## 22. Caller-owned composition

Compose keeps the caller's exact supported active PDO, same target namespace/database, and one-use synchronous DML context. It performs fixed SQL only: no child begin/commit/rollback, operation-savepoint creation/release, reconnect, retry, default connection lookup or standalone-owner invocation. The caller establishes the operation savepoint when parent continuation is required, and alone rolls back/releases/commits it. Whole-root failure rollback is the alternative when no operation savepoint is available.

Child E remains identical; child success is provisional. Catching E and committing partial child work is caller misuse. Failed context is invalidated; fresh contexts are required after caller transitions. Pointer/depth/inTransaction is an entry fact, not proof that an older root still exists. Wrong database, lazy/custom PDO, incompatible attributes or expired context must reject before any child SQL or caller lifecycle mutation.

The warning guard may surround compose statements and their disposal, but it must not alter caller attributes or release the caller PDO/root. It restores the previous handler/mask after child statement cleanup; it cannot wait for caller PDO disposal because that is not its authority. The same ambient GC/shutdown escape can finalize that caller or another B despite no explicit child lifecycle. Thus the accepted composition *contract* remains intact, including Course/FAQ parent continuation, but the proposed new warning isolation is not independently complete.

## 23. Same-database and different-database foreign roots

B1 is a separate PDO to the same database; B2 is a different database/session. Each holds pending sentinel SQL, verified by a fresh independent observer. Use disjoint rows/locks so ordinary database conflict/deadlock is not confused with a callback choosing B's disposition.

| A phase | Native-only expected disposition | Independent review status |
|---|---|---|
| Construction/configuration failure | Release A/no root; E exact; B1/B2 pending | Explicit native path coherent; construction GC/fatal callback boundary open |
| Begin failure | No business SQL/explicit rollback/retry; dispose A; B pending | Former stock OWN-A/B branches removed; engine boundary still open |
| SQL failure + confirmed rollback | Only A unit absent; E exact; B pending | Conditional native proof; ambient callback attack applies |
| Rollback R/false | E primary, R secondary, A uncertain/disposed; B pending | No successor cleanup allowed; teardown and engine proof incomplete |
| Confirmed commit | Only A unit durable; B pending | Success path fails general callback exclusion via OWN-C |
| Commit uncertainty | No explicit rollback/replay; conservative receipt result; B pending | Native policy coherent; required adapter/observer share open boundary |
| Receipt read/failure | Observation only, E retained, Attention on failure; B pending | Read-only SQL does not prevent ambient B-finalizing destructor |

The executed SQLite engine probe used separate databases. Same-MariaDB and different-MariaDB sentinel matrices were **not executed**. A destructor holding B can call its exact PDO regardless of database name, so the source counterexample defeats both claimed structural exclusions. No assertion that ordinary MySQL session close directly commits another session is made.

## 24. Hostile callback / framework-hook results

| Trap family | Evidence now | Required future qualification |
|---|---|---|
| beforeResolving/resolving, pre-resolved singleton, custom detector | Native explicit path has no resolver/detector; former source branch removed | Critical commit-B and rollback-B variants across connect/begin/SQL/rollback/commit/observer; zero entries through return; separately demonstrate hooks work |
| Query/transaction/afterCommit listeners | No Connection lifecycle/run in finite native call graph | Real listeners installed before A; success and failure counters zero; outbox remains rows only |
| Model events/observers/casts | Scalar plan does not invoke model APIs | Real hooks on all supported families; no event/hydration entry before safe outer boundary |
| PHP warning H | Five local lifetime forms passed; restored-handler controls worked | Malformed handshake/packet/TLS and teardown warnings on actual PHP build; original handler identity, mask and stack restored on every exit |
| Logger/report/response hooks | Normal catch path expressly denies them; installed global escape source remains | Counter scopes include immediate adapters and required settlement; diagnostics controls occur only after B disposition |
| Ambient cyclic destructor K | **Positive entry and B finalization during guarded construction/binding**, section 6 | Must become structurally excluded without declaring ordinary synchronous GC out of scope; native MySQL repetitions plus actual B1/B2 |
| Fatal/shutdown handler | Source reaches stock Laravel shutdown/reporting; no forced fatal executed | Isolated fatal qualification with preinstalled standard shutdown/report/container traps and independently observed B; distinguish OS death from PHP shutdown |

There are no executed zero-counter results for an implemented Golden Eye custodian: it does not exist. The positive K control prevents reporting all hostile callback counters as zero. Explicitly invoking hooks after safe B disposition validates fixtures without itself falsifying the protected interval. No application tests were authored or run during this review.

## 25. RV30 — independent sixteen-case matrix

Provider `slugDeletionCases` forms Course/Blog × eight outcomes. The original hook runs on deleting except deleted-failure, writes a sentinel, may replace/change a transaction, and throws a preconstructed LogicException. Original assertions check pointer/generation/depth, sentinel survival, owner/history rows and exact E. Those mechanisms cannot simply be declared obsolete along with their outcomes.

For this table, **RC** means Course + slug history + FAQ/blog pivots + affected related-row policy + immutable document/head/admission + typed primary/media R + mutation claim/receipt + outbox. **RB** means Blog + slug history + course pivots + document/head/admission + primary/R + claim/receipt/outbox. **H** means exact prepared/existing byte hashes. **S** is independently invisible foreign sentinel. No row below is a newly executed application test.

Every row additionally requires OWN-C/OWN-D resolution and zero protected callback entries. Listed native outcomes are conditional design requirements, **not a pass of the integrated owner**. An E is required only on an actual fault; removing a historical throwing callback is not permission to fabricate an E or omit a real native-fault control.

| Dataset | Old mechanism → proposed reachability / native path | Required SQL and caller state | Model / exact E / bytes / future executable regression |
|---|---|---|---|
| Course-success | Ordinary trait/model delete → named finite Course action; no old model event; A begin → RC plan/receipt → commit/dispose | RC owner/head/history/pivots detach atomically; unrelated rows survive; old held document R retained. S must stay pending in B1/B2 | exists=false after commit only; no E; H deferred. Independent happy Course delete, compose provisional success, B-success-finalizer traps and GC pressure control |
| Blog-success | Ordinary Blog delete → finite Blog action on private A | RB deletion/head/pivot/history/receipt/outbox one unit; linked Courses survive; S pending | exists=false after confirmation, no E, H retained pending certificate. Separate Blog success and compose-commit/rollback controls; no borrowed Course result |
| Course-owned-failure | deleting hook writes then throws in owner A → hook excluded; real early RC SQL fault after begin | One A rollback restores RC and removes failed owned sentinel/claim/outbox; no foreign S rollback | Persisted Course exists=true only on confirmed rollback; identical native/inert-seam E; H exact. Early SQL plus begin/rollback native fault tests and ambient-destructor trap |
| Blog-owned-failure | Equivalent Blog deleting hook → real early RB SQL fault | Full RB restored/no failed owned rows; uncertain rollback does not assert restored state; S pending | Confirmed old Blog state or RequiresReload if uncertain; E identical; H exact. Separate Blog constraint/deadlock/cleanup controls |
| Course-fresh-root | Hook rolls A back, begins B same PDO → unavailable from finite plan; caller may create B outside and bind fresh compose context | Caller creates/rolls operation scope; RC restored on failure while B/S survives; no child lifecycle | Provisional/invalidated then refresh after caller disposition; identical child E, H retained. External rollback/begin/rebind plus missing-context pre-SQL rejection and successful child non-finalization |
| Blog-fresh-root | Same old transition → external fresh context only | RB restored by caller scope rollback; B/S active at its original caller level; no stale adoption | Blog invalidated/refreshed after disposition; exact E/H. Independent Blog external root and success/failure sentinel checks |
| Course-native-generation | Native rollback/begin bypasses Laravel depth on same pointer → prohibited in A; externally chosen root needs new context | No pointer/depth/generation oracle; caller rollback restores RC and preserves newer S | RequiresRefresh/PendingCallerDisposition; exact child E; H retained. Real native same-pointer transition, expired-context rejection, fresh bind and parent survival |
| Blog-native-generation | Same native generation-shaped attack for Blog → outside compose only | RB restored under caller-chosen scope; newer root/S remains caller-owned | Blog state refreshed only after caller completion; E identical, H exact. Separate same-pointer Blog transition, both finalizer directions |
| Course-different-pdo | Hook replaces PDO with separate database fixture → no A replacement; explicit same-DB context supported, wrong DB rejected | RC compose uses only exact supplied session; mismatched DB performs no child SQL; both original/replacement S protected | No false hydration from ambient default; E exact on fault; H retained. Same-DB replacement and different-DB standalone A success/failure with B controls |
| Blog-different-pdo | Equivalent replacement for Blog → no manager/default lookup inside A | RB pending/rollback on exact caller session; wrong namespace rejects before SQL; replacement S untouched | Blog invalidated/refreshed on correct authority; exact E/H. Separate replacement, namespace mismatch and both-session observation |
| Course-foreign-child | Hook creates fresh B and child C, then throws at logical level2 → caller creates B/C outside; operation D is caller-owned | Child RC DML only; caller rolls D, preserving B/C level2 and their S; child success cannot release any caller savepoint | Pending/invalidated model until caller D outcome; identical E; H exact. Real savepoint parent continuation plus success no-release check |
| Blog-foreign-child | Same foreign B/C child for Blog → explicit compose under D | RB scope rollback restores history/pivots/document/R/receipt/outbox; B/C/S survive | Refresh Blog after caller rollback; exact E/H. Independent Blog depth/native active state and eventual caller-only S durability |
| Course-owned-child | Hook creates nested child under owned root and throws → no private nested extension; native root-failure lane plus explicit caller-child lane | Standalone rollback restores all RC; compose caller rolls operation scope, retains parent S | Confirmed restoration or uncertain reload; exact E; H retained. Both lanes tested separately, including actual intermediate SQL and parent continuation |
| Blog-owned-child | Equivalent Blog child failure → finite root/explicit caller scope | Full RB restore on acknowledged disposition; no child finalization of parent | Correct old/provisional state; E identical; H exact. Separate Blog root and caller-child faults, no receipt/outbox partial durability |
| Course-deleted-failure | deleted hook throws after real delete/history SQL → old event excluded; fixed late SQL/inert-E fault after real RC plan | A rollback restores owner/history/pivots/head/admission/primary/R/claim/outbox; compose caller restores operation scope; S survives | exists=true only after confirmed rollback; E identical; H untouched. Failure after actual delete and associated writes, not before-SQL mock |
| Blog-deleted-failure | Equivalent late Blog hook → late finite RB failure | All RB restored atomically; unrelated Courses/pivots and B remain correct; uncertain classification conservative | Persisted Blog restored or RequiresReload, exact E/H. Separate late Blog failure, cleanup R and both B sentinel controls |

The table is derived from provider/assertion semantics and native/caller authority, not by accepting the correction author's Z/U labels. Old hook non-entry is necessary but is not sufficient: synchronous engine callbacks can still finish S. No native-generation assertion is claimed executed on a nonexistent new owner.

## 26. G03 — twelve transitions and retained nested/reference families

The original `nativeTransitions` provider has exactly the following twelve names. Its assertions observe durable path before/after transition, byte hashes, exact E, replacement root sentinel and original native state. **U** below means the old *model-listener mechanism* is excluded from the proposed explicit plan, not that every engine-induced callback is now impossible. **R** means the caller may make the transition outside a fresh one-use compose interval. All rows require future MySQL regression plus corrected automatic-destructor/shutdown controls.

| G03 dataset | Independent reachability and required observation |
|---|---|
| commit | U/R. Caller-committed original business/document/R/receipt/outbox and H survive subsequent E; no compensating unlink. Separate A success/failure cannot finish foreign S |
| rollback | U/R. Caller rolls failed scope; owner/R/receipt/outbox absent. H initially retained, later genuine managed orphan collectible under certificate; identical E and retained parent S |
| commit-disconnect | U/R. Committed reference and exact H independently present before disconnect, immediately afterward and after later failure; clearing a framework pointer has no byte authority |
| rollback-disconnect | U/R. Failed interval absent; initial H retained, eventual orphan cleanup required. Disconnect does not authorize cleanup or substitute E |
| active-disconnect | U/R. A caller-held original PDO can remain active after manager pointer is cleared. Do not infer rollback/death from that pointer; invalidate context, retain H and resolve outcome conservatively; no child reconnect |
| commit-reconnect-foreign | U/R. Already durable original R/H survive; externally opened replacement B/S stays active/invisible until caller completion. No native A error path may acquire/finalize it |
| rollback-reconnect-foreign | U/R. Original failed interval absent/H initially safe; replacement B/S pending; eventual certified orphan deletion and exact E preserved |
| active-reconnect-foreign | U/R. Explicitly dispose/resolve original caller interval; no old-context reuse. New B bind outside action only; S untouched and uncertainty never compensates H |
| commit-same-pdo-fresh | U/R. Original committed R/H remains; newer same-pointer root/S pending across successful and failed action finalization; no depth/generation inference |
| rollback-same-pdo-fresh | U/R. Original SQL absent; old H initially retained/eventually eligible; fresh same-pointer B never finalized by child/owner; E identical |
| commit-replaced-pdo | U/R. Original durable row/R/H survives; external replacement pointer/root/S and namespace preserved; no ambient default drift or opportunistic cleanup |
| rollback-replaced-pdo | U/R. Original business/R absent with H initially safe; replacement S pending until caller alone disposes; original E and later orphan progress required |

Nested/reference obligations remain separate executable families:

| Historical family | Required retained outcome |
|---|---|
| Exact native commit → reconnect hard probe | Independent durable reference/hash before reconnect, immediately afterward and after foreign rollback. Literal legacy L and admitted managed M lanes both preserved; no final-existence-only substitute |
| Ordinary root rollback | Standalone native abort restores full SQL; H initially intact, then genuine orphan eventually collectible |
| Ordinary child rollback | Caller operation savepoint restores child SQL while parent S can continue and later commit; child never owns parent finalization |
| Ordinary commit | Reference and complete bytes immediately usable; queue/cron is not admission visibility |
| Disconnect-retirement callback throws | Original external callback control remains once/exact-E; old callback cannot execute inside A; already durable R/H survives bookkeeping retirement |
| Complete nested later-reference then throw | L raw type=text later reference protects first asset; M admitted document/ref protects it. Second asset safe at throw, later collectible only if genuinely orphaned. Both H values checked before/after caller completion; active caller and exact E retained |
| parentCompletion staged-private-interval | Earlier accepted child survives later failed operation scope; parent S and retained child R/H become durable only by caller commit |
| parentCompletion pending-original-interval | Caller rollback removes the original child interval, preserving intended parent S; H retained initially, later qualified orphan cleanup |
| Begin-owner direct reference | No begin listener inside A; earlier external raw L/admitted M direct ref survives later failed child and caller commit; E/H checked independently |
| Begin-owner rich-text reference | Separate HTML/document path with exact text/ref/hash; cannot replace with a direct-slot-only control |
| Missing scope/recreated public savepoint | Reused name is not transaction/media authority. Stale context rejects, uncertainty retains bytes and fresh-root S; exact E |
| Intact scope/public-name reuse | Caller operation rollback still restores intended SQL while retaining parent; savepoint names never authorize physical deletion |
| Detached copied sibling compensation | A stale closure/operation/receipt cannot retire an admitted durable sibling; exact H after failed later work |
| MySQL fallback with recreated markers | Retain uncertain H; assert failed-interval absence only where actually observed. Do not invent an earlier durable reference absent from historical fixture |
| Original-scope first Throwable | Primary E survives secondary cleanup/observer/diagnostic errors; no retry/classification wrapper |
| Missing-scope first native error | Exact first native E remains primary; lack of old marker does not authorize disposal of a replacement root |
| Peer direct-reference | Legacy exact physical object stays pinned after peer PDO closes; managed object requires prior shared-authority admission/pin. Failed local SQL cannot remove peer H |
| Peer rich-text-reference | Separate raw HTML/document peer durability/hash control after handle purge; not satisfied by primary-field coverage |

The retained RV29 L/M lanes do not change merely because lifecycle ownership changes. Eventual genuine managed-orphan deletion remains a positive requirement; retaining everything forever is not acceptance.

## 27. REF-01 integration only

No relational REF counterexample follows from replacing a stock lifecycle with exact native PDO. The same actual InnoDB transaction can write business/history/pivots, immutable content document, document admission/head, typed primary FK, exact manifested media-reference rows, mutation claim/completed receipt and durable outbox. Connection-name equality is not enough; every prepared statement must use A or the explicit same-session compose capability.

Acknowledged rollback restores that whole SQL unit. Uncertain begin/SQL rollback/commit retains prepared and formerly referenced bytes; no request-side unlink or compensating closure is permitted. Receipt discovery resolves durable SQL, not physical deletion authority. A DeleteBytes worker still needs the previously accepted committed permanent admission-retirement/tombstone certificate, complete zero refs/holds/pins, correct immutable identity and qualified grace. A head detach alone cannot remove old held document refs.

Thus REF-01 is **not independently reopened by a broken atomicity/cleanup rule in this correction**. Its earlier document/admission/hold/legacy/namespace proof remains conditional and implementation-unproven. OWN-C/OWN-D can still violate foreign caller authority; the report does not assume an adversarial callback's arbitrary raw writes are protected by the executor. That is an OWN isolation failure, not permission to redesign REF or call the combined architecture accepted.

## 28. Outer model/relation mutation obligations

The correction explicitly retains the prior review's outer-wrapper requirement. Installed source confirms why it matters: Model `saveOrFail:1488` and `deleteOrFail:1833` have outer transaction behavior; BelongsToMany `save:1400`/`create:1468` perform relationship work beyond target save. Current pivot APIs also expose OrFail forms such as `syncOrFail:158`, `syncWithoutDetachingOrFail:171`, `syncWithPivotValuesOrFail:201`, and `attachOrFail:364`. A target save override alone cannot contain those wrappers.

| Surface | Future implementation obligation |
|---|---|
| save/saveOrFail/saveQuietly; update/updateOrFail/quiet; delete/deleteOrFail/quiet | Delegate entire public operation to finite action or reject before SQL; no parent event/transaction wrapper |
| destroy/force variants | Atomic deduplicated named batch/count with real domain rules; not per-item independent commits |
| create/updateOrCreate/firstOrCreate/createOrFirst | Fixed uniqueness and locked-current-row semantics; no callable values or inherited withSavepointIfNeeded transaction helper |
| Relationship create/save/createMany/many/quiet forms | One whole target+pivot+touch plan; no partial target commit followed by inherited relation SQL |
| attach/sync/detach/toggle/updateExistingPivot and OrFail forms | Named supported Course/FAQ/Blog relation operation; guard outer lifecycle and pivot/touch escape |
| fill/forceFill | Inert user fields only; internal incarnation/head/revision/admission/receipt state cannot be assigned |
| replicate → save | New owner key/incarnation/document admission; no copied internal authority or resurrection |
| push/touch/increment/decrement/each/quiet variants | Named whole plan if normal product behavior; otherwise pre-SQL rejection |
| Builders/toBase | No writable unguarded protected mutation builder escapes; read usage does not authorize later mutation |
| Maintained raw writers/imports/seed/maintenance commands | Adapt actual source inventory to named plans/build enforcement; no silent second implementation |

All nine CMS families, Branding, Media Library/editor workflows, FAQ synchronization, history and derived labels, publication/Notice policies and normal maintenance remain supported scope. The report does not authorize feature removal to avoid coverage. Future architecture checks must call the **outer** APIs and fail after real target/pivot writes, proving one transaction and no partial effects.

## 29. Model-state obligations

State application is outside the private SQL interval and required observer, and outside hook-bearing processing while B still needs safe caller disposition. A resolved SQL result does not itself make Eloquent hydration/casts/events inert.

| Outcome | Required in-memory treatment |
|---|---|
| Create success | Committed key/new incarnation/revision, exists=true and confirmed snapshot; generated identity alone is not durability |
| Update success | exists=true, verified committed fields/current revision; invalidate loaded relations safely |
| Delete success | exists=false only after confirmed/resolved commit; retain historical persistent identity/UUID for repeated requests |
| Confirmed rollback | Restore last confirmed snapshot; failed create has no durable existence; persisted failed update/delete remains exists=true |
| Uncertain rollback | RequiresReload/Attention with UUID/primary E retained; no asserted restoration until resolved |
| Ambiguous commit | RequiresReload/unresolved until receipt/current-row authority resolves it; no blanket exists true/false |
| Caller provisional success | PendingCallerDisposition; returned success is provisional SQL; second mutation requires safe refresh/rebind |
| Caller rollback | Caller rolls operation/root first; then refresh restores old snapshot; no child restoration callback |
| Caller commit | Caller commits first; safe refresh establishes committed new/deleted state |
| Failed delete | Confirmed rollback restores owner/head/refs; uncertainty cannot be hidden by setting exists=true |
| Repeated delete | Current missing persistent identity gives defined idempotent/no-op result; stale media cannot be detached again or owner resurrected |
| Stale model | Locked current incarnation/revision governs; text-only intent preserves winning newer image; destructive stale intent conflicts |
| Replicated owner | Fresh identity and re-admission; copied fields confer no old document/head authority |

Diagnostic/model refresh failure D never changes the durable classification or replaces primary E. If B remains active, return an inert snapshot/state instruction to its caller, rather than applying a cast-bearing model update inside required A finalization. This obligation is retained by the correction but not implemented or tested here.

## 30. Shared-host compatibility

The explicit SQL/receipt/reference protocol is compatible **in principle** with PHP 8.4, positively qualified PDO MySQL/no-reconnect client, ordinary MariaDB/InnoDB credentials and row locks/FKs. Filesystem storage and later bounded cron/queue work remain needed for full media behavior. `zend.exception_ignore_args=On` is an explicit proposed prerequisite needing effective web/CLI qualification.

It does not inherently require PFS, privileged transaction visibility/KILL, root, XA, VPS, a daemon or external transaction coordinator. A native fault proxy or special lab observer is test equipment only. Lack of definitive negative commit proof may produce rare Attention rather than requiring production privileges. This does not prove the actual Hostinger build meets the configuration, teardown, performance or filesystem requirements.

OWN-C/OWN-D show an architectural isolation defect, not that shared hosting is impossible. A separately authorized correction must preserve normal full CMS CRUD, uploads, replacement/removal, Branding, Media Library, rich content, FAQs, legitimate purge, queue/cache and maintenance behavior. Permanent containment, PFS dependence or feature loss are not accepted corrections.

## 31. Runtime-unproven gates

| Gate | Explicitly unproven / required later |
|---|---|
| Actual PHP/PDO client | Hostinger web/cron build, linked mysqlnd/alternate client, patches, effective ini, no reconnect |
| Handler/lifetime behavior | Native fault-path mask/stack restoration, all handler forms, ambient destructor exclusion, fatal shutdown handling |
| Transport/TLS | Real socket/DNS/TLS errors, CA/key/file-wrapper qualification, timeouts, no plaintext fallback or hidden hooks |
| Teardown | Last statement/PDO release, E/R retention, cleanup warnings, native rollback traffic, close latency and server termination timing |
| Schema | All participating engines, FKs/collations, triggers/UDFs, no implicit commit, receipt uniqueness/completion and outbox keys |
| Ambiguity/concurrency | Lost begin/commit acknowledgements, delayed commit/absent first read, duplicate UUID, observer failure, qualified absence, exactly-once accepted result |
| Writer/model surface | Every named product action, outer wrapper/relation/raw writer, exact state/exception semantics and no inherited lifecycle escape |
| REF/parser | Canonical parser/manifest equality, document/head/hold admission, complete writer/consumer coverage, legacy/peer pins |
| Filesystem/media GC | Sealing, locking, no overwrite, symlink/namespace protections, crash recovery, deletion certificate and eventual genuine-orphan cleanup |
| Cron/queue/cache | Bounded recovery, duplicates/backlog/poison operations, cache/render hold lifetimes, existing queue capability guards |
| Migrations/restore | Cutover/schema locks, trigger inventory, matched DB/bytes backup, tombstone/process retirement and restore drills |
| Performance | Session count/latency, native fixed-plan cost, shared-host budgets, serving/hold capacity, orphan drain rate |

Neither the local engine finding nor a future design pass certifies any of these target gates. Current containment and accepted Course correction remain frozen. No GE-0V begins from this report.

## 32. P0 / P1 / P2 register

| Severity / ID | Exact status and minimum boundary |
|---|---|
| P0 OWN-C | **Established callback-isolation counterexample.** Automatic cyclic GC invokes ambient destructor holding B during guarded native construction/scalar binding. Local exact-PDO engine observation plus PHP source; MySQL target reproduction still required. Separate correction must close destructor entry across owner/compose/observer without relying only on inert participants/error-handler suspension |
| P0 OWN-D | **Source-established fatal-request callback gap.** PHP shutdown invokes ordinary registered Laravel fatal reporting before executor deactivation; standard resolving/report callback may finalize B. No forced-fatal runtime test executed. Separate correction must distinguish callback-bearing PHP shutdown from OS process death and establish foreign-root policy |
| P1 OWN-A previous | **Specific stock substitution branch removed by proposed exact native lifecycle.** Preserve identical E through catches/disposal/adapter; no executed implementation acceptance and no new substitution counterexample asserted |
| P0 OWN-B previous | **Specific stock lost-detector/container branch removed.** Overall no-callback assertion still fails through OWN-C/OWN-D; do not label the integrated OWN gate closed |
| P1 CONSTRUCTOR | TLS CA fallback can use PHP stream wrappers; closed native profile must concretely exclude custom wrapper/config/native-hook paths. Not an executed admitted-profile TLS counterexample |
| P1 RESOURCE | Effective exception_ignore_args=On plus no aliases/custom exception/backtrace resource graph; positive last-reference evidence required |
| P1 RECEIPT | Unique claim before business DML, complete result same transaction, no committed incomplete row, retained replay identity, fresh writer observation; specification coherent but unimplemented |
| P1 PARITY | Preserve required scalar session/TLS/target semantics; finite native templates must qualify against driver emulation fallback and actual schema |
| P1 OUTER-BOUNDARY | Immediate trusted catches and B disposition before reporting/model/response hooks; accidental uncaught escape must not be accepted |
| P0 REF-MISS / REOPEN historical | No new REF atomicity counterexample found; prior admission/hold/namespace/immutability constraints and complete implementation coverage remain mandatory |
| P2 UX / OPERATIONS | Truthful provisional/uncertain/committed results; rare Attention with stable UUID, bounded reconciliation and eventual genuine-orphan progress |
| P2 TARGET / PERFORMANCE | Actual shared-host client/teardown/filesystem/cron/migration/backup/capacity evidence absent; no runtime certification |

Severity describes architectural correctness, not an assertion of a currently exploited production issue. One established OWN-C path is sufficient to reject implementation-ready acceptance even if every ordinary warning-handler control passes.

## 33. Preservation and verification

Entry inventory covers **679 existing Git-listed tracked/untracked nonignored files**, with per-file SHA-256 and tracked/staged/status snapshots captured before reviewer work. It includes source, tests, migrations, reports, manifests and listed assets; it does not pretend to hash every vendor/node_modules/ignored runtime file. The four input hashes are in section 1.

Independent historical checks compared actual file bytes to the **Expected** fields: **25/25 protected assets** match the original frozen asset manifest, and **18/18 historical probe/harness paths** match `storage/app/ge0-g09-q-independent/start-probes.json`. The separate frozen independent probe has the expected hash recorded in section 3. No historical probe was executed, replaced or reformatted.

Only standalone reviewer diagnostics were run. Application tests, Artisan, tinker, application bootstrap, application database connections, production access and GE-0V were **not run**. No source/test/migration/dependency modification, commit/push/merge/deployment occurred. No application PHP change requires Pint; it was not used to touch the frozen tree. A network-restricted source-fetch attempt failed before the successful authorized official-source download; a CIM process lookup was unavailable and an exact recorded-PID executable check confirmed the reviewer lab had already exited. These tooling limits are not design evidence or target results.

Completed SHA-256 comparison: **679/679 original paths unchanged**, zero missing or changed original files; tracked and staged diffs remain empty and HEAD remains the exact frozen hash. The sole added nonignored path is this report. Programmatic document checks confirm **35 consecutive numbered sections, 16 RV30 rows, 12 main G03 rows, balanced code fences and zero trailing whitespace**; Git whitespace checks pass. Existing Git CRLF normalization notices for the historical G03 report/favicon do not represent byte changes. Temporary reviewer source snapshots, local SQLite fixtures and unused MariaDB lab files are removed after the comparison; the report retains the substantive observations and reproducible upstream tag/hash references. No production or historical artifacts are removed.

## 34. Exact next action

Keep the frozen application at `25de7cccafc977cc021e1f780c50ec3d0928d2a3`. A **separately authorized OWN-01 design correction** must address automatic cyclic-destructor entry and PHP fatal-request/shutdown reporting, including standalone, caller-compose, receipt observer, resource release and the outer B-disposition boundary. It must preserve native exact-E handling, no reconnect/replay, receipt ordering, accepted REF invariants and all RV30/G03 outcomes. Construction-wrapper and exception-resource prerequisites must remain concrete.

Then obtain another fresh independent design review before separately authorizing implementation. This review neither edits the correction to insert a repair nor supplies a custodian/test/migration implementation. No implementation, full-suite run, deployment or GE-0V approval follows automatically.

## 35. Final verdict

**OWN-01 CORRECTED LIFECYCLE REVIEW FAILED — CALLBACK ISOLATION BOUNDARY REOPENED**

The former Laravel begin-exception and lost-connection-container branches are removed in the specified explicit native path. The broader promise that no application callback can finalize B during that path is false under ordinary PHP automatic cycle collection, and fatal-request shutdown is not fully specified. REF-01 is not independently reopened by a new relational integration flaw. Full shared-hosting architecture implementation is not accepted or authorized by this review.
