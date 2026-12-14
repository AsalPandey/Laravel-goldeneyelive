# Golden Eye — OWN-01 automatic GC and fatal shutdown design correction

Date: 2026-10-15, Asia/Katmandu. **DESIGN ONLY — NO IMPLEMENTATION.**

**Recommendation C: an explicit supported-application isolation contract, with a bounded native execution interval and application-level fatal-report suppression.** The absolute arbitrary-PHP-callback property is not a product compatibility requirement established by the frozen source or original RV30/G03 assertions. It was nevertheless promised by the previous lifecycle proposal: its counterexamples remain valid, and that promise is expressly withdrawn from this proposed contract rather than retrospectively declared satisfied.

**ABSOLUTE SAME-PROCESS CALLBACK ISOLATION NOT PROVEN.** Disabling cyclic GC is useful, but cannot suspend ordinary destruction, cancel an already executing collector, control every shutdown function, or protect an outer transaction indefinitely after return. Separate execution protects a worker from parent PHP objects; it does not by itself protect the parent's waiting/transport/shutdown code or preserve same-session composition and PHP object identity.

This report proposes a contract for fresh independent design review. It does not change the running API, accept the prior failed design, close runtime findings, authorize implementation, or start GE-0V. REF-01 remains closed at its existing conditional design level.

## 1. Baseline

Frozen application HEAD, checked locally: `25de7cccafc977cc021e1f780c50ec3d0928d2a3`. Installed framework source is Laravel 13.34.0. Tracked and staged diffs were empty on entry. Existing untracked reports and artwork are preserved.

The five complete architecture inputs, including bounded rereads where tool output was truncated, were read:

| Input | SHA-256 |
|---|---|
| GE-FULL-SHARED-HOSTING-ARCHITECTURE-AUDIT.md | A4441340E51FC677F42C6902CD9D45989255AF47BAD377CD1483D4232EA454D5 |
| GE-FULL-SHARED-HOSTING-OWN-REF-DESIGN-CLOSURE.md | FCBE5CDFC07D386E456CF78769208CB2724F7DA784D518A1176A705683F9D6B5 |
| GE-FULL-SHARED-HOSTING-INDEPENDENT-DESIGN-REVIEW.md | 05F690FFBDC922AA22D8D963B28D26FC708172659E672C87A3B54B524C2C5BAF |
| GE-FULL-SHARED-HOSTING-OWN01-LIFECYCLE-CORRECTION.md | 09E0DE6BB058C085E1FF510C05CA0590153207C93F163243BBD6EACD916685B6 |
| GE-FULL-SHARED-HOSTING-OWN01-LIFECYCLE-INDEPENDENT-REVIEW.md | 39401AE392CA82A86B8C55C2A16C91C64264324D6D430021FDA2A9E3D4BD685C |

The latest verdict remains `OWN-01 CORRECTED LIFECYCLE REVIEW FAILED — CALLBACK ISOLATION BOUNDARY REOPENED`. OWN-A/B's particular Laravel lifecycle branches are no longer the present blocker. OWN-C is an executed local PHP/SQLite engine counterexample; OWN-D is a source-established shutdown gap, without a forced-fatal runtime reproduction in that review. Neither is relabelled green here.

Historical inputs included the complete original G03 runtime-parity and correction reports, original frozen acceptance report and independent probe, the complete RV29/RV30 relevant repository test bodies, and all G03 transition/nested/reference bodies. Raw `storage/app/ge0g-evidence/reconnect-invariant.json` and `g-stop-reconnect.log` were inspected. The independent probe is at `C:/Users/acer/.codex/visualizations/2026/10/08/01a11a3f-1680-7cd3-a70c-87ece4d069e6/frozen-acceptance/independent/IndependentFrozenAcceptanceTest.php`, SHA-256 `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`.

The project [laravel-best-practices skill](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/.cursor/skills/laravel-best-practices/SKILL.md>) was applied. Its required helper read nine generic rule files only; it did not analyze the candidate, edit files, or execute the app. Architecture judgments here are this author's analysis, not a fresh independent acceptance. Boost search-docs is not exposed; no code change was made. Official pinned PHP source and public provider documentation supplement installed Laravel source. No production/account connection was made.

## 2. OWN-C — automatic cyclic garbage collection

The latest review's pre-existing cyclic K holds unrelated PDO B. Primed possible roots reach the collection threshold during permitted native construction/scalar binding; K's destructor commits or rolls back B. It neither receives A nor enters a model/container/transaction listener. Suspending the warning handler and using inert bindings did not stop the collector.

This is a genuine counterexample to the previous absolute promise. Normal applications can accumulate cycles; only K's independent transaction-finalizing behavior is adversarial. Treating automatic GC itself as asynchronous or exotic would be incorrect.

The proposed correction adds GC disabling before any handler transition, native construction, SQL, teardown or observer work. It reduces incidental userland entry and preserves the historical controlled-destructor non-entry requirement. It does **not** establish immunity against an unrelated K once automatic GC resumes, an explicit collection, ordinary zero-reference destruction, or request shutdown. The contract must disclose that limit.

For S2, the maintained application and registered supported behaviors may not finalize an unrelated root from destruction. A future supported destructor with that behavior invalidates this design's inventory and must be redesigned; it cannot simply be called unsupported after discovery. Tests retain the hostile K demonstration as an S1 negative control and test the new interval's suppression separately.

## 3. OWN-D — fatal request shutdown

PHP request fatal shutdown can execute registered PHP functions before object destruction and executor deactivation. Laravel registers a fatal handler during bootstrap. Its reporting/rendering path can resolve services and invoke real application views. A normal Throwable catch/finally does not provide this boundary under bailout/OOM.

The S2 correction must prevent **the registered Laravel fatal path** from entering reporting, rendering, container resolution and view composers while an owner/observer or declared caller root remains sensitive. This is an in-scope framework problem, even though no current application report callback explicitly commits B. It is not excluded along with arbitrary external shutdown hooks.

A preloaded application subclass of HandleExceptions, selected through an early ordinary container binding before kernel bootstrap, is the conceptual integration. Its shutdown entry consults only a scalar sensitive-state marker before the inherited handler can resolve anything. Active state takes a minimal terminal branch without application reporting/rendering/SQL/receipt observation. Inactive state delegates ordinary handling. No vendor edit, unregister operation or exit-order trick is proposed. Sections 14, 15 and 28 specify limits and lifecycle.

Fatal safety means no application callback chooses B's commit/rollback. It cannot mean B remains live after request/process teardown: native nonpersistent connection closure may roll back outstanding work, while previously committed A survives. Receipt/outbox recovery, not fatal callback SQL, resolves A later.

## 4. Historical requirement analysis

Separate the outcome from the machinery used to provoke it:

| Evidence | Direct historical mechanism | Required outcome | What it does not directly test |
|---|---|---|---|
| G03 original failure | Testimonial created hook native-commits; reconnect retires manager records and invokes compensation | Independently durable reference has the same PNG/hash before reconnect, immediately after, and after foreign-root rollback | Ambient cycle destructor or PHP fatal shutdown |
| RV29 | Later staged/nested rollback callbacks introduce direct/rich/raw/peer refs, sometimes then throw | Complete-batch protection, both hashes where applicable, exact E, bytes before caller completion, durable survivor, true orphan progress | General destructor scheduling or fatal survival |
| RV30 | Course/Blog deleting/deleted hooks replace/end roots, create children, insert sentinels, throw | Exact E; owned failure atomically restores owner/history; foreign SQL remains native-active/pending until its caller alone completes | GC pressure, shutdown registration, OOM, arbitrary ambient destructor |
| RV17 / true commit boundary families | TransactionCommitting listener RETURNS an object whose immediate destructor performs lifecycle/SQL | That callback-created return/destructor cannot change owner/foreign authority unnoticed; genuine owner atomicity and committed bytes preserved | A pre-existing unreachable K not acquired by the mutation |
| Accepted Course correction | Request inside explicit test-created root/children, query fault after real pivot SQL | Same-session provisional success, caller rollback, failed-child parent continuation, current photo/FAQ/history/derived-label integrity | Process-isolated commit, arbitrary destruction or fatal reporting |
| Prior designs/reviews | Assert a closed native path through owner/observer/return | Framework/model/warning/report non-entry plus all retained hard outcomes | Their own conclusions are not runtime proof |

The closure already stated that PHP is not a sandbox against malicious installed PHP and expressly changed synchronous model-hook/raw-write extension contracts. That supports making the extension contract explicit. It does **not** erase the lifecycle correction's later stronger ambient-callback promise: OWN-C/D validly reopened that promise.

No original RV30 or G03 case calls gc_disable/gc_collect_cycles, primes cyclic garbage, installs a general ambient K, or forces fatal shutdown. Their assertion sets therefore do not independently establish S1. Nevertheless, retaining only old passing tests would be insufficient: framework error/report callbacks and listener-created immediate destructors remain covered by equal-or-stronger future regressions. Sections 21–22 give every provider identity and sections 27–29 keep the new GC/fatal evidence visible.

Product requirement retained: Golden Eye code and all supported application/framework behavior it reaches must never select disposition of an unrelated caller root. Exclusion is by **independent authority and unsupported origin**, not by whether a counterexample is inconvenient or labelled malicious.

## 5. Actual product transaction inventory

Frozen `app`, `routes`, `bootstrap`, `config`, `database` and relevant tests were searched for transaction/lifecycle calls, native PDO use, controller calls, context APIs and callback registrations. The proposed DomainMutation/CallerSqlContext do not yet exist.

| Category | Actual call sites | Inventory conclusion |
|---|---|---|
| Ordinary staff HTTP CRUD | CourseController store/update/destroy; Blog store/update; Category update; Teacher update; Testimonial store/update; Notice store/update/toggle; Branding save/global replace; FAQ store/update | Controllers start their own operation transactions/helpers. No maintained controller opens unrelated B, calls another CMS controller as its child, then continues B |
| Accepted contained Course update | CourseController.php:168 ordinary transaction on captured Course connection; locked Course, history/FAQ, related labels; afterCommit cache | Can be nested by a caller; compatibility demonstrated in tests, not evidence of a production orchestrator using it |
| Real maintenance internals | ApplyApprovedCourseFaqDeploymentData.php:62; PublishGoldenEyeContentBaseline.php:77; ReconcileTeacherSocialLinks.php:50 | Top-level controlled batch transactions enclose direct Course/FAQ/model/pivot/bulk writes. They need one explicit top-level plan or a deliberate caller scope, not a separate independent business commit |
| Unrelated transactions | StaffController account create/delete; ProvisionPrivilegedUser; framework database queue reservation/batch/cache paths | Separate workflows. No discovered maintained call from inside those roots into CMS mutation followed by parent continuation |
| Historical support | UploadTransactionAttempt, HasSlugRedirects, custom PDO/connection/manager/rollback proof, InteractsWithAssets | Existing mechanisms contain nested/callback behavior; replacement must preserve outcomes rather than make them an external product API |
| Explicit compatibility tests | CourseSelectiveContainmentTest.php:347 callerScopes; :205 separate caller connection; G03/RV29/RV30 roots and peer fixtures | Real accepted compatibility obligations. Absence of a production orchestrator does not authorize removing these tests or compose |
| External application extension | No package/documented generic transaction composition API found in maintained callers | Does not prove nobody invokes the app externally. This is a frozen-source inventory, not a production trace or universal external-client audit |

The six content-changing maintenance command families remain supported: approved Course/FAQ rollout, baseline publication, brand-copy normalization, public-settings normalization, teacher social-link reconciliation, and their content support/orchestration. Seeders and named relationship/bulk writers remain adapter obligations. Unrelated auth/account functionality is not redesigned.

No maintained product path was found requiring standalone A concurrently with an unrelated B in the same PHP request. Such concurrency is an accepted structural/test capability, not a measured normal staff workflow. Explicit compose remains supported even if most real batch operations can be converted to one top-level plan without feature loss. That conversion is an implementation option only, not a contract change made here.

## 6. Actual destructor/shutdown inventory

Searches of application PHP found **no userland __destruct declaration**, no application register_shutdown_function/session_register_shutdown call, no custom fatal reporter, no reportable/renderable/resolving/beforeResolving mutation callback, and no application Fiber switching or explicit cyclic GC calls. bootstrap/app.php:33 only configures dontFlash for otp. Providers and middleware contain no destructor/shutdown finalizer of unrelated CMS roots. These are source observations; hidden server auto_prepend_file/native instrumentation remains a target gate.

Installed dependencies are not destructor-free:

| Surface | Inspected behavior / registration condition | Effect on this design |
|---|---|---|
| Laravel HandleExceptions | Registered unconditionally by bootstrap, before provider boot | In scope; early active-marker branch required before container/report/render |
| SettingsServiceProvider errors.* composer | cache remember, schema/model SELECTs, warning logging | Real application behavior reachable from error rendering. No explicit B finalizer, but must not run in protected fatal branch |
| Historical provider TransactionCommitting hook | Calls UploadTransactionSafety outside containment | Real infrastructure mechanism; removed from new closed native call graph, retained historical tests |
| Laravel PendingDispatch/PendingBroadcast | Destruction resolves dispatcher/events and may dispatch work | Do not construct/release them inside owner/observer. Existing mail workflows remain outside; future mutation effects are durable outbox |
| Laravel routing registration / translated strings / Sleep | Destructors register routes, resolve translation or sleep | Bootstrap/preflight/CLI lifetimes, no discovered B lifecycle finalizer; not admitted as native-plan objects |
| Monolog Handler, Stream/Rotating handlers | Destructor calls close; stream/rotation cleanup | Default configured stack uses single; no app custom tap/transaction finalizer found. Arbitrary environment-selected handlers are separately qualified, not automatically trusted |
| Monolog Buffer/Rollbar/BrowserConsole and ErrorHandler | Conditional shutdown registration/flush/report | Installed availability is not proof of registration. Not explicitly configured/registered by frozen app; future chosen logging graph must be audited |
| Guzzle TaskQueue | Constructor registers FIFO shutdown drain; skips last E_ERROR, not all Laravel fatal types | reCAPTCHA uses synchronous Http::asForm before CMS execution. No maintained pending promise with B finalization found. Cannot assume all fatal variants disable this queue |
| Guzzle Stream/FnStream, Curl handlers, cookie jars | Close resources, invoke supplied close callback, close curl, save cookies | FnStream can run arbitrary user code. No app close callback controlling B found. Native owner receives no streams/HTTP objects; independently supplied B-finalizing close callbacks are an explicit exclusion |
| Symfony Process/pipes/PhpProcess | Stop child process, close pipes; temp-file shutdown unlink | No CMS B lifecycle. Relevant to process alternative's parent resource/transport behavior |
| Symfony SMTP/RawMessage | Transport stop and stream/message cleanup | Existing mail behavior remains outside mutation interval; no app B finalizer |
| Symfony NativeSessionStorage/PdoSessionHandler | Native session shutdown; PDO session close commits its own transaction | **Not Laravel's database session implementation**. Laravel SessionManager uses Illuminate DatabaseSessionHandler whose close returns true. No configured Symfony shared-B session handler found; swapping one in needs review |
| Symfony ErrorHandler/Whoops/Monolog fatal registration | Conditional explicit registration or debug tooling | No app explicit registration found. Installed classes and development diagnostic integrations must not be mistaken for absent runtime surfaces; release/bootstrap qualification must inventory actual registrations |
| Cloud queue shutdown | Conditional Laravel Cloud integration, queue ownership cleanup | Not a required Hostinger product integration; cannot activate without reviewing the runtime graph |
| Pail/Tinker/PsySH/prompts and test libraries | CLI terminal/autoloader/handler/test cleanup; Faker/Mockery/PHPUnit destructors/shutdown | Development/test surfaces, not evidence of web production registration. Keep them out of isolated acceptance's production graph; audit any CLI maintenance use |
| PHP native PDO/PDOStatement | Statement teardown releases PDO; active PDO free may roll back same session | Required native cleanup of A; does not directly address unrelated session B |

This inventory proves **no discovered frozen feature depends on an arbitrary ambient destructor/shutdown callback deliberately committing or rolling back unrelated B**. It does not claim that every vendor class is never instantiated, every future logging configuration is safe, or a real production registration list was collected. Every actual supported addition must satisfy the same no-unrelated-finalization rule. A discovered real finalizer cannot be grandfathered into the exclusion.

## 7. PHP 8.4 GC semantics

Source was independently retrieved over HTTPS at **php-8.4.20**, matching the previous review's reproducible tag, rather than a moving branch. Required target PHP 8.4 patches/builds are qualified later.

| Pinned official source | Key inspected locations |
|---|---|
| [Zend collector](https://github.com/php/php-src/blob/php-8.4.20/Zend/zend_gc.c) | 482–550 initialization/reset; 569–585 enable flag; 600–623 growth/overflow; 655–716 automatic threshold; 1812–1848 destructor calls; 1932–2115 collector; 2258–2288 destructor Fiber |
| [Builtin functions](https://github.com/php/php-src/blob/php-8.4.20/Zend/zend_builtin_functions.c) | 120–159 explicit collection, enabled, enable/disable INI writes; 1267–1321 handler stack |
| [Zend INI handler](https://github.com/php/php-src/blob/php-8.4.20/Zend/zend.c) | 122–130 OnUpdateGCEnabled calls gc_enable; 1329–1334 shutdown destructors |
| [Allocator](https://github.com/php/php-src/blob/php-8.4.20/Zend/zend_alloc.c) | Allocation limit paths and zend_mm_gc at 2072 onward |
| [Executor shutdown](https://github.com/php/php-src/blob/php-8.4.20/Zend/zend_execute_API.c) | shutdown_destructors 253 onward; handler releases 399–412; debug-only clean-shutdown collection 414–417 |

gc_disable/gc_enable change zend.enable_gc through the builtin INI path. gc_enabled returns the flag, not absence of a currently running collector. In the initialized normal case, disabling does not empty buffered roots: subsequent possible roots can still be buffered/grow the buffer; threshold-triggered collection requires enabled and not active. Initial never-enabled/unallocated state is protected and does not provide that same root-recording history. Overflow sets protected/active/full state and warns; it does not secretly re-enable collection. See the [PHP collector manual](https://www.php.net/manual/en/features.gc.collecting-cycles.php), with pinned source governing modern buffer details rather than its older fixed-buffer description.

| Required question | Source-derived answer |
|---|---|
| 1. Immediate automatic prevention? | Yes: after flag update returns, new automatic threshold branches cannot start collection while disabled. Entry must be synchronous and outside an already executing collector |
| 2. Already-triggered collector? | Disabling changes a flag, not cancellation. Collector body does not stop on that flag; destructor reentry/Fiber suspension can leave work already in progress. Do not enter mutation from a GC destructor or resume concurrent Fibers |
| 3. Does disable itself destruct? | Its fixed no-argument builtin path changes scalar/string INI state; no call to the collector or arbitrary object destructor. Allocation failure can still cause fatal bailout; marker coverage must precede it |
| 4. Does enable immediately collect? | No. It sets the flag; if enabling the first uninitialized buffer it allocates/initializes it. It does not call collect. Restoring a previously enabled normal buffer does not clear/collect its accumulated roots |
| 5. Can restoration execute pending destructors too early? | Not by an immediate collector call within gc_enable. Later cleanup/return/reference bookkeeping can hit the threshold with B live. An absolute safe exit cannot be inferred from the builtin's narrow behavior |
| 6. Accumulated roots? | Normal initialized buffer persists and may grow while disabled, consuming memory; no promise of a reset or deterministic next collection. Protected/uninitialized/overflow conditions must be distinguished |
| 7. Explicit native PDO GC? | The inspected PDO DBH/statement and PDO MySQL driver/statement files contain no explicit gc_collect_cycles invocation. Their ordinary allocations/reference operations can reach engine automatic GC when enabled; explicit extension hooks remain a build gate |
| 8. Does pressure override disabled cyclic GC? | No override found in stock inspected Zend allocator. zend_mm_gc reclaims allocator pages/caches; it is different from zend_gc_collect_cycles. Custom heap/native instrumentation is outside the qualified stock profile |
| 9. Fatal/OOM left? | Root growth, SQL result/trace/driver allocations and native IO can fail or time out. GC disabling can increase memory pressure. Fatal shutdown, refcount destruction and explicit collection are still possible; no liveness guarantee |

Explicit gc_collect_cycles invokes the collector even when automatic GC is disabled (unless collection is already active/protected in a way that prevents progress). It is forbidden in the owner/observer/compose interval. Pre-entry collection is also **not** a repair: it may invoke K while B already needs protection. There is no gc_collect_cycles step in this design's enter/exit sequence. [PHP explicit collection](https://www.php.net/manual/en/function.gc-collect-cycles.php).

Destructors run before the collector's final freeing and may resurrect references; the collector can rerun tracing. Root-buffer iteration/Fiber scheduling is not a promised application-level destructor order. At request end, object-store destruction does not depend on the automatic-GC flag; a debug clean-shutdown collector call is an additional source path, not evidence that every release build always runs that collector. PHP 8.4 allows destructor Fiber behavior; excluding only application calls to Fiber::suspend would be insufficient if collection had already entered. [PHP Fiber semantics](https://www.php.net/manual/en/language.fibers.php).

Retrieved SHA-256s: collector `74364FE9E12F0C3DF9941759960759847BAC6135D9117299C2F696FA9C9A6A1F`; builtins `0163481F0578FD8C5436A72B9531919648F9E8F8D54A831CFB8FE82FBE38E66B`; zend.c `CC962FE981513B0FE62F2CD81B3C3761CAB81EB44AA46549931F1701E3F7ABE3`; allocator `91D7B9BF136FA0F0D437655E32A8BBAD849F35402C2229DA04E11278EFA0B6CD`; executor `F885BF373F10A2F7CAAA14D0079F684A85BCB2781986F6432D8E7F4F18782090`.

## 8. Ordinary non-cyclic destructor semantics

[Zend object-store deletion](https://github.com/php/php-src/blob/php-8.4.20/Zend/zend_objects_API.c#L162) calls the destructor when an object's reference count reaches zero, irrespective of gc_enabled. [Object destructor dispatch](https://github.com/php/php-src/blob/php-8.4.20/Zend/zend_objects.c#L114) executes userland methods and handles existing exception state. gc_disable is not a reference-count freeze.

The proposed owner must account for every release surface:

| Operation | Potential arbitrary release | Required shape |
|---|---|---|
| Replace current error handler | Old callable/object/captures | Fixed null push transfers old handler to engine stack and copies return; no arbitrary replacement callable |
| Discard returned previous handler | Last user object ref if stack retention lost | Engine stack remains strong; returned copy may be released while GC off, after matched restoration or with stack ownership still intact |
| restore_error_handler | Destructs current handler before pop | Current handler must still be null/undefined. No third-party push/pop during interval; an unexpected replacement invalidates the contract |
| Catch/unwind E and cleanup R | Custom destructor, previous exception or arbitrary property graph | Production failures are native built-in exceptions; retain E unchanged and R secondarily. Trusted seam E is strongly anchored outside until B disposition. Never replace/release a last arbitrary exception reference inside |
| Command/config arrays and overwritten slots | Nested object/resource/reference alias | Recursively inert, bounded, independent scalar arrays; no external reference cells, traversable, Stringable, enum/model/date/closure/stream |
| Evidence containers/result snapshots | Destructor or captured session in generic DTO | Trusted final record with no destructor; scalar phase/UUID/ack facts and deliberately retained E/R only; no PDO/statement/model/closure or arbitrary diagnostics |
| Locals/temporary return values | Listener-return destructor, collection element destruction | No model/event/container/listener/HTTP/cache/logger result created. Trusted owner/context has no destructor; finite native/scalar temporaries only |
| PDO constructor/prepare/bind/fetch | Options callbacks/custom classes, streams, object conversion, fetched objects | Exact builtin classes, closed scalar options, bindValue typed scalars, associative/scalar fetch; no bindParam/LOB/FETCH_CLASS/INTO/FUNC/LAZY/custom statement class |
| Statement cleanup | Bind/fetch objects, DBH last reference | Inert bindings/results and exact native statements. Release all statements before A; statement aliases cannot escape |
| PDO cleanup | Dynamic properties/custom PDO destructor or caller's last reference | No subclass/dynamic application graph. Standalone A owns its session; compose NEVER drops caller's last PDO reference |
| Function argument/trace cleanup | Traces pin or later release arbitrary graphs/A | effective exception_ignore_args=On; no deliberate backtrace, previous chain with capabilities, traced PDO arguments or custom exception graph. Pure command arguments remain inert |
| Receipt observation cleanup | Same hazards despite SELECT-only SQL | Exactly the same lifetime/GC/handler restrictions as A; no framework observer/helper |
| Return/throw to adapter | Last-reference effects in generic exception renderer/hydration | Immediate trusted catch/primitive return; retain E and inert evidence until caller disposition, no implicit model/report/response hook |

This is a concrete lifetime inventory, not a completed last-reference proof for nonexistent code. A future implementation accepting arbitrary evidence/exception objects or clearing a borrowed context that is B's sole owner would fail S2 even with GC disabled.

## 9. Critical-section entry

Entry is protected before any operation that could allocate enough to cause fatal or release arbitrary objects. Classes, plan selection, profile, immutable command, native attribute constants and receipt identity are preloaded/materialized. No on-demand container/config/autoload inside entry.

For a declared caller root, the trusted outer scope activates a scalar fatal-sensitivity lease **before beginning B**. For standalone with no declared B, the owner activates its lease as its first preloaded scalar entry operation, before GC/handler transitions. A B that already exists is supported only if its outer scope was enrolled; a late bind cannot retroactively guarantee an earlier fatal was safe. Actual callers must be adapted to this explicit responsibility; it must never produce normal staff feature refusal.

Order for the child native interval: retain scalar prior GC state → gc_disable → check admissible synchronous/noncollector context → fixed set_error_handler(null), retain its returned previous value/stack ownership → save prior reporting mask/set zero → construct native resources. No pre-entry collection, logger, evidence callback, runtime class resolution, arbitrary error-handler callable or weak lifetime guard object.

Disabling GC before handler transitions removes an automatic collection opportunity there. Null handler push retains the old callable; source at builtins:1279–1288 shows no destruction of it. error_reporting changes a scalar mask. None of these fixed operations intentionally calls userland. OOM before/during any of them is separately covered by the already active fatal lease; it is not caught by an imaginary finally.

Marker activation itself is fixed scalar storage in a preloaded class, with no property hooks, user object allocation, magic access, destructor guard or Context/container. If called from an already running destructor/collector, that origin is outside the supported mutation API; rejection must issue no SQL/lifecycle. Source/profile qualification and future tests must establish the normal path never has that origin.

## 10. Critical-section exit

Exact normal ordering:

1. Preserve primary E and secondary R in retained trusted slots; finish eligible native disposition on A only.
2. Release all exact statements/results/binding arrays and every statement alias, while GC remains off and warning handler null.
3. Release all A references, including internal cleanup locals. Native same-A destructor rollback/close may occur. Record Disposed only after local authority is actually gone; do not infer server termination.
4. If result resolution requires receipt observation, run it before restoring the shared interval, with fresh independent resources; release observer statements/PDO completely.
5. Clear inert/native temporary data; do not clear the last arbitrary E/previous-handler/caller reference. Retain primary evidence across the primitive throw.
6. Restore exactly one handler-stack entry while current handler is still null; restore the previous reporting mask. Preserve original stack masks rather than set the saved callable as a new handler.
7. Restore GC to its saved state, enabling only if it was enabled on entry; never collect explicitly. Release any extra saved-handler copy only when engine current/stack ownership is assured.
8. Return inert result or throw identical E directly to the trusted adapter. No model hydration/report/cache/response callback occurs as required finalization.
9. Clear owner's fatal lease only when resources/result resolution are done. A declared outer B lease remains active through return and until B's caller chooses disposition and releases its native authority.

For S1, step 7 and later reference bookkeeping are unsafe while a hostile pending K holds B. A being Disposed is not the point where arbitrary B-finalizing destructors become safe. That point is **after every root requiring protection has been disposed by its owner**. S1 would require the outer caller to retain GC protection through its entire root lifetime, prevent ordinary destruction and all shutdown hooks, and restore later. Even that GC token alone cannot deliver the absolute property.

For selected S2, GC resumes at step 7 and ordinary supported destructor behavior may run thereafter. Those behaviors are required to have no unrelated finalization authority; arbitrary independent B-finalizing K remains outside this contract. The fatal lease is distinct from GC/error-handler state and cannot be mistaken for continued GC suspension. No permanent disabled-GC/error state leaks from child return.

## 11. Caller compose

Keep the accepted same-database exact-PDO DML-only child. Caller begins B and any operation savepoint; child performs no begin/commit/rollback/savepoint/reconnect/retry or ambient lookup. Success is provisional; failure throws the identical E and invalidates the one-use context. Caller rolls back its operation scope, or whole root if no scope, before continuation. Ignoring partial-child failure and committing is still caller misuse.

The caller holds a strong B reference for the whole scope. Releasing child statements/context must not cause B's last native reference to disappear. No borrowed-session attribute mutation is allowed; incompatible profile rejects before DML. Pointer/depth/inTransaction are preconditions, not old-root ownership proof.

Child GC/error guard is local and restored on success/failure after statement release. A fatal-sensitive **outer scalar lease** was acquired before caller begin and is released only after caller root/native authority disposition. Operation savepoint rollback is not disposition of the still-live root; its lease remains. A fresh child gets a fresh context; nested scopes use balanced explicit scalar lease accounting, not destructor cleanup.

It is safe under S2 to re-enable GC after child return because no supported ambient behavior may finalize B. It is **not safe under S1**: K can collect while B is active, even if child owns no lifecycle. Deferring GC restoration until B completes would make restoration the caller's global obligation, but still would not suppress refcount or shutdown destruction. This report does not claim absolute arbitrary-callback compose isolation.

Same-process compose preserves exact E identity and SQL atomic parent continuation, which a subprocess cannot. Actual maintenance batches may instead become one top-level plan after later authorization; the accepted compose contract remains available and fully tested.

## 12. Receipt observer

Observer belongs to the protected resolution chain: exact fresh native PDO to the authoritative writer/namespace, fixed SELECT-only receipt query, associative/scalar result, no stale caller snapshot, framework Connector, logger/report, pool, reconnect or borrowed connection. No lifecycle SQL, KILL or mutation capability is provided.

Keep GC off/null warning handler through observer construction/query/teardown; the owner/observer fatal lease remains active, and any outer B lease remains separate. Dispose all observer statements/PDO before handler/mask/GC restore. Read failure O is secondary to E; mismatch/outage/missing row without qualified noncommit gives Attention, never replay permission or byte deletion.

Read-only SQL does not make the PHP call graph read-only. OWN-C pressure, ordinary lifetime controls and supported fatal suppression apply here exactly as to A. A separate isolated executor alternative would also need to put receipt observation there or protect parent observation; moving only the initial DML is insufficient.

## 13. Fatal classifications

| Event | Catch/finally semantics | PHP shutdown behavior / authority conclusion |
|---|---|---|
| Catchable PDOException, Error, TypeError, ParseError from an included/evaluated operation | Throwable catch can run; normal disposal possible | Exact E retained; not automatically a request fatal or process death |
| Uncaught Throwable | May enter Laravel HTTP/console/queue global handling or native uncaught path | Required trusted catch must precede framework handling while B sensitive; fatal flag alone is not a normal exception adapter |
| E_ERROR engine bailout | Not ordinary catchable E | If request machinery reaches shutdown, registered functions then destructors can execute before executor deactivation |
| memory_limit exhaustion/OOM | Usually fatal bailout; finally/evidence allocation not reliable | Laravel reserved memory helps reporting but proves neither isolation nor successful callback execution. Native allocation failure may be harsher; no universal shutdown completion promise |
| max_execution_time fatal | SAPI/platform and CPU/wall-time semantics differ; not a generic timeout Throwable | PHP timeout fatal can reach shutdown; subsequent hard timeout/host kill can interrupt it. ATTR_TIMEOUT is not a universal action deadline |
| Parse/compile/core failure outside entered action | Main script may never register handlers/enter marker; included compile failure may be Throwable or fatal depending on cause | No protected mutation root should exist before early bootstrap/enrollment. Previously registered callbacks may run for later fatal compilation; classify actual event, not all parse errors identically |
| OS SIGKILL, default terminating signal, crash, forced worker kill | No PHP catch/finally | No assured PHP shutdown callbacks; database eventually closes nonpersistent sessions. Prior durable commit survives, unconfirmed result is receipt-reconciled |
| FPM request fatal vs worker termination | Request bailout and process termination are distinct | Request shutdown can run Laravel; request_terminate_timeout/worker kill may bypass/intercept it. Qualify actual settings and phase, never call both callback-free death |
| Normal request exit/shutdown | Normal return does not erase queued shutdown behavior | Supported shutdown may run; root leases must be disposed before ordinary successful response workflow ends |

The [PHP shutdown contract](https://www.php.net/manual/en/function.register-shutdown-function.php) describes registration order and signal limits. [Pinned request shutdown](https://github.com/php/php-src/blob/php-8.4.20/main/main.c#L1887) is the ordering authority; no fatal experiment was executed here.

## 14. Laravel shutdown/reporting path

Installed HandleExceptions.php:39–54 reserves 32 KiB, sets warning/exception handlers, and registers a forwardsTo(handleShutdown) closure. HTTP Kernel bootstrappers start LoadEnvironmentVariables, LoadConfiguration, HandleExceptions, RegisterFacades, RegisterProviders, BootProviders; console additionally sets the request. Thus ordinary provider boot is too late to replace that initial shutdown registration safely.

handleShutdown:236 onward releases reservedMemory and checks error_get_last for E_COMPILE_ERROR/E_CORE_ERROR/E_ERROR/E_PARSE. handleException:188 onward resolves ExceptionHandler through static app->make, reports, then renders HTTP/console. Handler::reportThrowable can call custom report methods/report callbacks and resolve the logger; HTTP rendering can resolve views. SettingsServiceProvider registers an **errors.*** composer that uses cache/schema/models/logging. This is a concrete supported application path, not only a hypothetical hostile resolver.

There is no production-safe unregister_shutdown_function in PHP userland. The pinned C API remove_user_shutdown_function exists for named extension registrations; it is not a callable PHP removal API for Laravel's numerically appended closure. restore_error_handler, error_reporting(0), dontReport, report callback returning false, and a null logger do not stop pre-report container resolution and rendering. Deprecated HandleExceptions::forgetApp/flushState or test-only handler flushing are not supported temporary production suppression protocols.

**Application-level integration candidate:** Application::bootstrapWith at :343–354 resolves each bootstrapper using make. A binding of the HandleExceptions class to a preloaded application subclass, installed in bootstrap/app.php on the created Application **before returning it to kernel bootstrap**, makes the inherited bootstrap register the subclass's forwardsTo/handleShutdown route once. Override shutdown entry, preserving normal behavior when inactive; active lease returns without inherited reporting/rendering. Ordinary public [container binding](https://laravel.com/framework/docs/13.x/container) supports class substitution. This is a source-derived application customization, not a documented special Laravel critical-section switch; pin/upgrade/native tests are mandatory. No provider-time late replacement, second stock registration or vendor patch is acceptable.

Registration order is known for Laravel relative to its providers, not globally first: PHP ini auto_prepend_file, Composer/debug tools and earlier boot code can register earlier handlers. Future release qualification must inventory those. Under S2, every supported registered behavior is audited for no unrelated lifecycle authority; replacing Laravel's path does not silence every arbitrary handler.

## 15. In-process options and fatal-safe marker

| Candidate | Assessment |
|---|---|
| gc_disable only | Closes new automatic threshold collection in a synchronous interval; leaves refcount, active collector, explicit collection and fatal shutdown. Insufficient S1 or complete S2 correction |
| Keep GC off through A/observer/disposal/return | Necessary bounded guard candidate; restoration with outer B remains an S1 hole. Native strict lifetime graph still required |
| Caller-owned GC protection token until B disposition | Can defer automatic cycles but changes outer global-state responsibility; does not stop ordinary destruction or arbitrary shutdown. Rejected as proof of S1; selected child restores GC locally |
| No application objects acquired/released inside | Prevents listener-return, binding/fetch and handler-lifetime destructor entry; requires actual alias/exception/trace proof. Necessary, not an all-runtime sandbox |
| Late exception dontReport/report callback | Too late to stop resolver/render/view behavior; rejected as fatal boundary |
| Early app-bound shutdown subclass + scalar sensitivity leases | Selected S2 mechanism for supported Laravel fatal path. Branch before any report/container/view work; no vendor edit; independently review bootstrap and nested/caller coverage |
| Golden Eye shutdown handler registered before Laravel then exit | PHP does stop later registered shutdown functions on exit, but main shutdown subsequently calls object destructors/output handlers. Earlier handlers, allocation/fatal inside handler and consistency/recovery remain. Reject as a callback-free terminal path |
| Permanently disable GC or suppress all application error handling | Global-state corruption/memory pressure/observability loss for normal work; rejected |

Marker is **not** a PDO holder, container binding resolved at fatal time, Context value, closure, destructor guard or persisted recovery record. Use preloaded scalar owner/observer depth and declared sensitive-root lease count, with explicit balancing. Read a conservative active predicate; ambiguous/stale lease remains active rather than enabling fatal reporting prematurely.

| Fatal timing / scope | Required behavior |
|---|---|
| Before marker/class setup | Bootstrap before supported roots; no mutation authority/B acquired. A preexisting external hidden root cannot obtain retroactive protection |
| After root lease set, before caller begin / owner GC enter | Active minimal branch; no begin/rollback/report; root may not yet exist |
| During A construction/begin/DML/commit | Active branch, no callback resolution or SQL; native teardown owns its session; later receipt settles |
| During resource release | Still active, even when last-reference/close incomplete; no assumed server death |
| After A disposal before observer/marker clear | Active through required result resolution; observer never starts from fatal callback |
| After A lease clears but B live | Outer B lease keeps predicate active. Clearing A alone cannot enable reporting |
| Compose return / operation-savepoint rollback | Child lease balanced, root lease still active until whole B is disposed |
| Nesting | Distinct explicit root/interval leases, no boolean overwrite by inner exit. No reentrant owner action/Fiber switch |
| Abnormal exit/stale marker | Fresh web request state starts clean; CLI worker must verify zero leases/no leaked root between jobs, stop on corruption rather than auto-clear and continue |
| Concurrent requests/Fibers | Ordinary FPM request-local PHP state is separate. Static marker is not Fiber-local; concurrent same-request Fibers/async signal/instrumentation are excluded and not enabled by current app |

A fatal while active may lose rich application reporting. Minimal branch must avoid allocation-heavy formatting, IO, response construction, object release, receipt read or forced PHP exit; optional native diagnostics require separate proof. Correctness does not rely on it writing a log. The known browser/command UUID and durable receipt/outbox support later recovery. This is an exceptional diagnostic tradeoff, not loss of normal staff features.

**ABSOLUTE SAME-PROCESS CALLBACK ISOLATION NOT PROVEN.** Stop adding runtime guards as a claimed sandbox. The selected mechanisms serve the bounded supported contract only.

## 16. Separate execution-context options

An exec-created PHP process or separately dispatched HTTP request has a new PHP object graph and new DB sessions. Merely pcntl_fork-ing the parent is not equivalent: inherited memory/FDs can contain B, and child teardown of inherited DB sockets is unsafe. Reject fork-and-reuse as the isolation proof.

| Option | Required boundary | Assessment |
|---|---|---|
| Short-lived PHP CLI via proc_open | Exact executable/argv, no shell interpolation, immutable command over bounded stdin/private IPC, one fresh executor, framed result | Strong A-side memory separation, immediate UX possible. Web-SAPI spawn policy/limits/PHP parity/timeouts/reaping require provider confirmation |
| exec/shell_exec/popen CLI | Shell/quoting/output/exit/timeout policy, allowlisted command only | Conceptually separate memory, inferior transport/cancellation/control. SSH availability proves neither enabled functions nor web spawn permission |
| Isolated local daemon/worker | Supervisor, socket ACL/auth, bounded jobs, health/leases/concurrency and lifecycle | Requires guaranteed continuous process/runtime control; unsuitable as a mandatory ordinary Business shared-host assumption |
| Internal HTTP/FPM request | Signed immutable command, HTTPS/cert verification, fixed destination, independent request entry, capacity reserve | Potential shared-host option without CLI spawning. Loopback/hairpin/HTTP policy and pool concurrency must be confirmed; blocking parent can consume last worker and deadlock |
| Browser directly submits to dedicated executor endpoint | Authenticated authorized command; executor request holds no parent B | Removes server parent wait in ordinary staff flow, synchronous response possible. Does not compose into a preexisting caller root; bootstrap/callback graph in executor still qualified |
| Database queue + minute cron | Durable command/receipt, fresh CLI context, response polling | Good crash recovery/fallback, poor normal synchronous save latency. Cannot silently replace every save with minute-delay jobs |
| Bounded per-operation scheduled invocation | Provider-triggered fresh process with prompt completion guarantee | No such target capability established; gate, not assumed alternative |

Conceptual secure protocol if S3 were later selected:

1. Parent authenticates/authorizes and seals assets; creates stable command UUID, actor/action/namespace/incarnation/expected revisions/payload digest and immutable asset IDs. Never serialize PHP objects, B handles, SQL/callables, Throwable, DSN or database password.
2. Executor receives a versioned bounded canonical frame. HTTP authentication uses a dedicated least-authority secret/HMAC over method, exact path, timestamp/expiry, nonce/UUID, command bytes/digest and audience; TLS verification and fixed allowlisted destination prevent SSRF. Replay of the same command returns its receipt; conflicting reuse rejects. Do not use session-cookie forwarding as internal authorization or log the secret. CLI uses private pipe/file ACL plus command authentication where local boundary warrants it; shell env/argv must not expose secrets.
3. Executor bootstraps a minimal closed implementation, resolves its own fixed secret profile before sensitive authority, constructs fresh native A, and uses the same first-claim/business/document/ref/receipt/outbox atomic plan. It cannot resolve parent PDO B from a registry/global because no objects/connection IDs are transported.
4. Reply is framed, size-bounded, versioned and bound to UUID/digest; status distinguishes committed, committed-acknowledgement-failure, qualified noncommit and Attention. A local exact E remains exact inside executor. **A parent cannot receive that same PHP object identity**; a DTO/class/message or reconstructed exception is not caught === E.
5. Timeout/EOF/bad signature/truncated reply/worker crash means unknown execution, not automatic retry/rollback. Fresh authoritative receipt positively resolves success. A single absent read cannot prove noncommit; stable UUID/assets remain, claim uniqueness prevents duplicate accepted work. No parent cancellation directly rolls back some unrelated DB root.
6. Cap concurrent executors/connections and command size; drain stdout/stderr without deadlock, keep diagnostics bounded/redacted, reap child, measure real deadlines and pool reserve. DB locks held by B can block A even without sharing B's memory; predispatch validation must identify incompatible composed work.

No worker DB authority should include arbitrary parent-transaction control/KILL. A memory boundary prevents possessing B's client handle; it does not prevent same-account SQL from modifying the same rows. Finite plans/FKs/least authority still matter.

Parent native HTTP/process/serialization/result observation can itself allocate, collect K or enter fatal reporting. Thus S3 gives the structural fact **A's context cannot hold B**, not a universal S1 guarantee for the entire parent request. That distinction prevents moving OWN-C/D into transport and calling them solved.

## 17. Hostinger capability requirements

Public provider material was read; no account or production probe was attempted. [Hostinger disabled-function guidance](https://www.hostinger.com/support/3212034-how-to-enable-disabled-php-functions-in-hostinger/) says certain shell functions can be enabled through PHP options and proc_open is disabled by default on newly created accounts. This is public capability guidance, not confirmation of this account's web-SAPI process behavior. [Provider server-capability guidance](https://www.hostinger.com/support/which-server-capabilities-are-supported-at-hostinger/) describes dashboard scheduling and resource limits; it does not guarantee a supervised daemon or loopback worker pool.

| Capability | Classification | Later evidence needed |
|---|---|---|
| gc_enable/disable/enabled and handler functions | Likely ordinary shared-host PHP capability | Effective functions/ini, exact PHP patch and handler/GC/fatal tests in web/CLI |
| PHP CLI | Likely ordinary Business capability | Exact 8.4 executable, ini/extensions/PDO client/no-reconnect, UID/limits |
| Shell/SSH access | Likely ordinary plan capability | Account entitlement/path/permissions; not proof of web process spawning |
| proc_open | Requires provider/account confirmation | disable_functions in BOTH SAPIs, allowed executable/child count, pipe/wait/terminate/reap behavior, wall-time/CPU policy |
| exec/popen/shell_exec | Requires provider/account confirmation | Enabled web functions/paths and actual execution limits; no SSH inference |
| Long-running worker/supervisor | Unsuitable as a guaranteed baseline | Would need expressly guaranteed process lifecycle/service support; not a VPS assumption or normal plan dependency |
| Loopback/internal HTTP | Requires provider confirmation | Allowed destinations, DNS/TLS/hairpin routing, outbound restrictions, pool/entry-worker capacity and reserved child slot |
| Signed internal endpoint | Likely ordinary application capability; transport gate remains | Fixed route isolation/auth/secrets/rotation/replay/limits and no public arbitrary command execution |
| Filesystem IPC | Likely ordinary private-storage capability | Shared filesystem path/ACL, open_basedir, atomic/exclusive files, no symlinks, quotas, bounded cleanup and secret confinement |
| Database queue | Likely ordinary application/plan capability | Exact store/queue coverage, timeout safety, consumption budget; existing guards retained |
| Minute cron | Likely ordinary scheduled capability; earlier reports record availability | Exact verified 8.4 command/period/process limits/logs/overlap; not normal-save latency guarantee |
| Native worker termination/deadline | Requires provider confirmation | FPM/CLI behavior, enforceable deadline, orphan-child cleanup; proc_terminate availability alone is not proof |

Selected C adds no proc_open/SSH/loopback/daemon requirement. It still requires stock PHP GC/handler primitives, early bootstrap customization, positively qualified PDO/no-reconnect, inert lifetimes and supported-registration audit. No actual Hostinger PHP build, disabled-function list or fatal behavior is certified here. Existing no-PFS target requirement remains.

## 18. Synchronous staff UX

Selected flow remains: staff Course save → validation/sealed asset IDs/immutable UUID → same-request closed native mutation or explicit caller compose → confirmed commit/receipt resolution → safe model/result application and normal redirect/status. Byte visibility follows committed admission, not cron. Physical GC/outbox recovery can remain deferred as REF already specifies.

No normal save waits for a minute cron job, no permanent 503, no lost upload/replace/delete/Branding/FAQ ability. An exceptional lost acknowledgement retains UUID/assets and shows Reconciling/Attention; a matching receipt shows committed result with acknowledgement-failure classification, not a generic failed-save/retry instruction.

A later S3 variant could remain synchronous via short-lived CLI or internal HTTP and bounded result waiting. Its extra startup/handshake/connections/pool slots need measured staff latency and concurrency budgets; timeout cannot falsely announce failure. Minute queue is recovery/fallback, not a silent replacement for normal admin save. Process fallback also cannot quietly switch a composed operation to standalone commit.

## 19. Caller-composition impact under process isolation

No subprocess/internal HTTP request can issue DML on the parent's existing native transaction B. A second connection to the same database is a different transaction; locking/UUID/receipt do not change that. Atomic caller rollback of child rows would be lost if isolated A committed independently.

| Possible disposition | Compatibility consequence |
|---|---|
| Standalone S3 + same-process compose S2 | An explicit hybrid can work, but compose lacks S1. Also exact-E identity remains local to each process; parent transport needs an explicit different exception API |
| Redesign compose into a single isolated top-level mutation plan | Can absorb real maintenance batches and ordinary editor work; cannot preserve arbitrary externally opened B/parent continuation without an approved API change |
| Distributed/XA coordination or holding worker transactions for parent control | Requires new permissions/liveness/recovery/protocol; not accepted same-session composition and not shared-host baseline |
| Drop compose because production callers were not found | Invalid: accepted Course tests and historical parent outcomes remain contractual obligations |

Therefore process isolation is structurally appropriate for an **A-side absolute no-parent-object property**, but is not selected for this product contract. S1 for all standalone/compose/observer/parent-finalizer paths is unresolved if the owner insists on it. A report cannot accept S3 and simultaneously claim unchanged in-process caught === E and arbitrary caller transaction composition.

## 20. Foreign-B requirement and its boundary

Three distinct facts govern:

1. **Required structural safety:** standalone native lifecycle addresses A only; compose does not finalize its caller; supported model/container/query/warning/report/finalizer paths must not choose B disposition. Both same-database separate PDO and different-database B remain regression fixtures.
2. **Actual product concurrency:** no maintained staff/controller/maintenance orchestrator requiring independent B alongside standalone A was discovered. Known maintenance transactions are coherent top-level batches; accepted nested Course behavior remains supported.
3. **Historical adversary:** RV30/G03 create/rebind newer roots through hooks; independent probes observe native active state and pending sentinel before caller commit. General ambient K and unrelated transactional shutdown hooks are later stronger runtime adversaries, not original fixtures.

Declared roots remain protected by the supported scope protocol even though they are uncommon. A caller must not invoke generic reporting/model/response infrastructure while its enrolled B is pending; original contract already required trusted catch/outer disposition. No hidden same-database root is silently composed, and no child controls a different-database root.

S2 does not promise B survives a fatal request. It promises no supported callback commits it prematurely or replaces caller authority. Native teardown rollback is a request-ending consequence; ordinary return/failure must still leave B pending. Fatal tests must distinguish callback-driven rollback from inevitable native closure.

## 21. Historical RV30 mapping — all sixteen datasets

Source: Ge0r313FinalLocalCorrectionTest.php:201–297, plus independent foreignDelete/owned rollback probe. Provider identifiers below preserve actual lowercase names. **RC** = Course/history/FAQ-blog pivots/related policy/head/primary/document refs/claim-receipt/outbox; **RB** = Blog/history/course pivots/head/primary/document refs/claim-receipt/outbox. **H** = exact hashes, not file existence. **S** = B's pending sentinel independently invisible, durable/absent only after its own caller chooses commit/rollback.

GC column: **extra** means no ambient cyclic/destructor assertion in the original dataset; new bounded GC tests strengthen the supported path, while arbitrary independent K is explicitly an S1 exclusion. Fatal column: **extra** means no original fatal assertion; the registered Laravel fatal path is added S2 coverage, not omitted. Each row also keeps structural non-entry of the historical deleting/deleted callback, both real native errors and fixed inert-E ordering seams, native exact E, no reconnect/retry and model disposition.

| Dataset | Direct historical mechanism | Replacement / required SQL-model outcome | Exact foreign-transaction property | GC | Fatal |
|---|---|---|---|---|---|
| course-success | Ordinary delete, no throwing hook | Standalone RC delete/complete receipt commit; exists=false only after resolution; compose provisional and caller-commit/rollback variants; H retained for certificate | Original success asserts idle owner, no foreign B fixture. Add same/different DB success-finalizer S control | extra | extra |
| blog-success | Ordinary Blog delete | Independent RB delete/history/pivot atomicity; unrelated Courses survive; provisional compose, H retained | Original idle/no foreign fixture; separate Blog success S controls | extra | extra |
| course-owned-failure | deleting writes owned sentinel then throws E | Real early RC SQL fault; acknowledged A rollback restores RC, failed owned SQL/claim/outbox absent; exists=true on confirmed rollback, uncertainty reload; E identical | Original owned root idle, no foreign root. Add B unchanged through early/begin/rollback faults | extra | extra |
| blog-owned-failure | Same owned hook for Blog | Independent early RB failure/full restore, exact E/H; failed SQL absent only when confirmed | Original owner idle; add same/different DB B pending | extra | extra |
| course-fresh-root | Hook framework rollback A, begin B same PDO/depth, insert then E | Old hook zero entry; external B freshly bound, caller operation-scope rollback restores RC; stale/missing context rejects before SQL | Same pointer, newer root, historical depth1/native active and S survives until caller-only disposition; child success cannot commit it | extra | extra |
| blog-fresh-root | Equivalent Blog replacement | Fresh explicit Blog context and real failed/successful RB plan; caller alone restores scope; model refresh after disposition | Separate Blog pointer/depth1/S observation, no borrowed Course result | extra | extra |
| course-native-generation | Native PDO rollback/begin bypassing logical depth | External native transition, old context expired, fresh bind; RC restores by caller rollback; no generation oracle, E/H intact | Same pointer, fresh native root active and S pending; zero child lifecycle | extra | extra |
| blog-native-generation | Same native transition for Blog | Independent RB transition/rebind/reuse rejection and real child fault/success | Fresh same-PDO B/S pending, caller-only completion | extra | extra |
| course-different-pdo | Hook retires A, swaps replacement PDO/database, starts B | Private A never exposed/replaced; external same-DB compose accepted, wrong-DB context rejected; different-DB B alongside standalone tested; RC/H/E correct | Replacement pointer unchanged; B depth1/native active, both original/replacement SQL checked, S pending | extra | extra |
| blog-different-pdo | Same replacement for Blog | Independent RB exact-context/namespace/default-drift tests | New pointer/root preserved, no wrong-session rollback/commit, S caller-owned | extra | extra |
| course-foreign-child | Hook creates B then C after A retirement | Caller creates B/C then operation D; child RC DML only, caller rolls D on E; refresh after caller disposition | Historical level2/native root and B/C sentinels survive; child cannot begin/release/rollback D or B/C | extra | extra |
| blog-foreign-child | Equivalent Blog B/C | Independent RB scope restore and success no-release test | Level2 B/C/S preserved; no child finalizer | extra | extra |
| course-owned-child | Hook creates genuine nested owned child and E | Separate standalone root-abort and explicit caller-operation child lanes; full RC restore/exact E/H | Original owned helper finishes idle. Composed replacement adds parent S survival/continuation after caller child rollback | extra | extra |
| blog-owned-child | Equivalent owned Blog child | Both independent RB full-abort/caller-child lanes; no partial history/doc/pivot/outbox | Idle owned root or caller parent pending as appropriate; zero child lifecycle | extra | extra |
| course-deleted-failure | deleted hook after owner/history SQL throws | Fault AFTER actual RC delete/history/pivot/head/ref/receipt-plan SQL; rollback restores full baseline, failed delete state verified; not a pre-SQL mock | Original owned root idle; composed parent plus independent B S controls required | extra | extra |
| blog-deleted-failure | Equivalent late Blog hook | Independent late RB failure/native rollback and caller restore; H unchanged, E same, uncertainty not false restore | Original owner idle; parent/foreign S remains caller-controlled | extra | extra |

All old pointer/generation/depth assertions remain in frozen source. New internals do not have the historical generation witness; equal-strength outcome tests instead observe exact selected session, pending/durable S, zero lifecycle/control-SQL in child, no default drift, real atomic snapshots and exact E. No E is fabricated for success or a native false return without one.

## 22. Historical G03 mapping — twelve transitions and all families

Source: Ge0gG03ReconnectIntegrityTest.php:196–272 nativeTransitions and :128–583 remaining bodies. **U** = old model/listener transition unavailable inside fixed A; **R** = external caller may deliberately choose that transition outside action with fresh context. Every transition preserves L literal retained legacy and M admitted managed lanes, exact E/H and full business/ref/receipt/outbox outcome. GC/fatal columns mean added supported runtime coverage, not direct original assertions.

| Dataset | Direct old mechanism → replacement | Required native/durable byte outcome and foreign property | GC | Fatal |
|---|---|---|---|---|
| commit | created hook native commits → U/R external caller commit | Original reference durable before/after later failure; H unchanged, no compensation. No original replacement B; add independent B success/failure controls | extra | extra |
| rollback | Hook native rollback → U/R caller scope disposition | Original business/ref absent; H initially retained, true M orphan eventually collectible, exact E. No original replacement B | extra | extra |
| commit-disconnect | Native commit then manager disconnect → U/R | Durable ref/H before and immediately after disconnect and later E; bookkeeping cannot unlink; no inferred B finalization | extra | extra |
| rollback-disconnect | Rollback then disconnect → U/R | Failed interval absent, H retained until qualified orphan certificate; disconnect never byte authority; exact E | extra | extra |
| active-disconnect | Framework clears pointer while original PDO held → U/R | Old original can still be active; caller owns disposition, context invalidates, do not infer rollback from pointer null; H safe/E exact | extra | extra |
| commit-reconnect-foreign | Commit then reconnect/new B → U/R fresh bind | Original durable ref/H survives; replacement S active/self-visible/independently pending through action; only B caller completes | extra | extra |
| rollback-reconnect-foreign | Rollback old interval then replacement B → U/R | Original SQL/ref absent, H initially safe then qualified M orphan; replacement S untouched, E exact | extra | extra |
| active-reconnect-foreign | Reconnect while old PDO still active, then externally dispose original → U/R | Original outcome observed conservatively; no pointer/depth heuristic; new B active/S pending, no child reconnect/cleanup on it | extra | extra |
| commit-same-pdo-fresh | Native commit then new root same PDO → U/R | Old ref/H durable; newer same-pointer S pending after both finalizers; no generation ownership inference, E exact | extra | extra |
| rollback-same-pdo-fresh | Native rollback then new root same PDO → U/R | Old failed SQL absent, H retained/eventual eligibility; new same-pointer root/S not committed/rolled back by child | extra | extra |
| commit-replaced-pdo | Native commit then setPdo replacement → U/R | Old independently durable reference/hash survives; replacement pointer/root/S intact; namespace/default drift controls | extra | extra |
| rollback-replaced-pdo | Native rollback then new different PDO → U/R | Old interval absent/H initially retained; replacement S pending until caller-only completion, exact E and eventual M orphan progress | extra | extra |

| Nested/reference family | Required replacement regression | Callback/destructor/fatal relevance |
|---|---|---|
| Exact commit→reconnect hard probe | Independently durable reference/hash BEFORE reconnect, immediately after, and after replacement rollback; replacement S pending and caller-controlled; L and M | Direct model + manager retirement; ambient GC/fatal are extra |
| Ordinary owned root rollback | Native full SQL restore/absence, H initially safe then M orphan certificate/deletion | No arbitrary callback required for normal negative; GC/fatal extra |
| Ordinary owned child rollback | Caller operation savepoint restores child; parent continues; initial H/eventual M orphan | Caller alone lifecycle; GC/fatal extra |
| Ordinary commit | Independent durable reference and immediately usable exact bytes, complete receipt/outbox | No cron admission delay; success GC/fatal extra |
| Disconnect retirement callback throws | Preserve external callback exactly once and identical E; old durable ref/H intact; no callback inside A | Direct framework retirement hook; no ambient K/fatal assertion |
| Complete nested later-reference then throw | Literal type=text reference to first asset, BOTH hashes at E BEFORE root completion and after caller commit; M first admitted, second eventually orphan only | Direct manager callback; exact E/active caller; GC/fatal extra |
| parentCompletion staged-private-interval | Earlier child accepted in parent survives later failed operation; caller commits S/ref/H | Direct begin listener, explicit context replacement; GC/fatal extra |
| parentCompletion pending-original-interval | Rolled operation child SQL/ref absent, parent S preserved, initial H/eventual orphan | Separate provider outcome; no combined substitute |
| Begin-owner direct reference | Earlier external raw L/admitted M ref survives failed later child/caller commit; E/ref/H independently observed | Zero manager/begin-listener entry inside A; GC/fatal extra |
| Begin-owner rich-text reference | Separate exact HTML/document/manifest/ref/hash control through caller disposition | Direct/rich cannot be collapsed; GC/fatal extra |
| Missing original scope/recreated public savepoint | No marker-derived deletion/root authority; stale context rejects; uncertainty retains H/E and newer S | Native savepoint/control callback, not ambient destructor |
| Intact original scope/public name reuse | Caller-only actual scope restore, parent preserved; orphan timing deferred | Names never confer byte authority; GC/fatal extra |
| Detached copied sibling compensation | Replay stale operation cannot retire durable sibling/ref/H; copied callback cannot obtain certificate | Old closure/manager mechanism removed; external count/order preserved |
| MySQL recreated-marker fallback | Assert absent failed interval ONLY where original observer did; uncertain H retained, no invented earlier durable ref | Real original failed SELECT matters; E ordering retained |
| First original-scope Throwable | Actual native/fixed fault E plus secondary cleanup error; same E, no replacement/retry | Old grammar/fallback attack replaced by inert seam AND native fault |
| First missing-scope native error | Same first native error object/order; no replacement cleanup authority | Scope failure cannot authorize wrong-root lifecycle/physical cleanup |
| Peer direct reference | L other-DB raw ref pinned after peer handle purge; M same authority or prior qualified peer pin; local failure cannot delete H | Native peer durability, not current open-handle scanner |
| Peer rich-text reference | Separate durable HTML/ref/H after handle purge, not primary-only substitute | Both GC/fatal owner controls added without changing REF peer rule |
| RV17 listener-created immediate destructor | Install real TransactionCommitting return-object fixture; zero listener means no fixture object acquired/released. Separately early/late real SQL faults and foreign sentinels prove outcomes | **Direct historical ordinary destructor**, explicitly retained. Unrelated pre-existing K is a different origin |

RV29's complete nine-dataset L/M ledger also remains mandatory: exact-direct, rich-settings, two-later-callbacks, multiple-uploads, peer-reference, pending-peer, root-equivalent, reference-then-throw, arbitrary-no-reference. L repeats literal raw writes and exact hashes; M uses admitted documents and eventual certified orphan cleanup. Keep root/clean nested/surviving sibling/two-callback ordering controls, callback counts externally, and H before caller completion. GC/fatal correction does not change those references or their retirement certificate.

## 23. Contracts S1 / S2 / S3

Scores 1–5 are qualitative design judgments (5 favorable); not measurements or acceptance. S1 scores reflect a proposed same-process absolute implementation, not the desirability of the ideal invariant.

| Criterion | S1 absolute runtime callbacks | S2 supported application isolation | S3 separate A execution context |
|---|---:|---:|---:|
| Original RV30/G03 hard outcome fidelity | 5 intended, proof absent | 5 with complete mapped regressions | 3: standalone strong; compose/exact-E transport changes |
| Fidelity to previous stronger ambient promise | 5 definition, unattained | 2: explicit proposed contract revision | 4 A-side; parent chain not automatic |
| Actual product functionality | 3 if outer runtime restrictions imposed | 5; existing features/compose retained | 4 standalone UX feasible; composition redesign needed |
| Safety of achievable mechanism | 1: general same-process proof absent | 4 conditional closed graph/audit; no runtime sandbox | 5 parent-object separation in executor, 3 end-to-end parent safety |
| Shared-host compatibility | 2 with required universal runtime control | 5 in principle; target qualification needed | 3: CLI/HTTP capability and capacity gates |
| Implementation simplicity | 1 | 3; broad adapters/lifetimes/bootstrap integration | 2; protocol/auth/process/operational work |
| Maintainability | 1 repeated guards cannot prove universal property | 4 explicit reviewed extension boundary | 3 stable protocol but more components |
| Testability | 2 counterexamples easy, universal proof impossible by finite tests | 4 finite supported call graph plus hard outcome/native fault tests | 4 separate contexts/native crash/transport tests |
| Operational simplicity | 2 memory/state/observability burdens | 4 no new runtime service | 2 pool/process/secrets/IPC/deadline recovery |

S1: no arbitrary userland callback/destructor/shutdown hook may finalize B throughout protected action/result chain. S2: no supported Golden Eye/Laravel mutation path, supported registered behavior, owner/observer callback or framework finalizer may choose B's disposition. Independent arbitrary PHP code already holding B and deliberately controlling it is outside the mutation API. S3: A's execution context cannot possess parent B. S3 and S2 can coexist, but S3 does not imply S1 for a parent bridge.

Selection is based on supported outcomes and capabilities, not easiest implementation. C keeps same-session compose/native exact E and every real staff/maintenance path, while an explicit source-justified boundary avoids an unattainable universal sandbox promise. If the owner's intended invariant truly includes arbitrary unrelated K/shutdown code, C is unacceptable: retain OPEN verdict and separately evaluate process plus parent/caller contract redesign. Do not pretend this report proves S1.

## 24. Functionality comparison — no product compromise

| Product behavior | S1 in-process | Selected S2 | S3 alternative |
|---|---|---|---|
| CMS CRUD, slugs/history/pivots/derived labels | Intended but proof blocks readiness | One finite plan, full atomic outcomes, staff rules preserved | Standalone same plan; caller atomicity needs explicit different contract |
| Media upload | Preparation/reservation unchanged | Complete immutable bytes before admission, normal editor/library upload | Can prepare parent then pass immutable IDs; no PHP UploadedFile transport |
| Media replacement | REF atomicity unchanged | B admitted before A detach, revisions/shared refs intact | Same SQL unit in executor, transport ambiguity handled |
| Deletion/purge | Certificate remains required | Logical delete synchronous; physical certified deferred GC, eventual true orphans | Same certificate/outbox; extra executor/worker lifecycle |
| Branding multi-image/text | No lost features allowed | All catalogue fields/11-image preparation/batch/permissions | One isolated batch; measure command size/sealing IO |
| Media Library | Intended, no permanent containment | Browse/preview/select/replace/delete/purge supported | Endpoint/transport adaptation; public/private hold rules unchanged |
| Rich content/SEO/metadata | Full REF consumers required | All-type documents/manifest/holds/raw separation retained | Same protocol; canonical scalar transport only |
| FAQ/Course assignment | Intended native caller contract | Omission/empty/inactive/FK/history and failed-child continuation retained | Same standalone functionality; cannot independently commit a parent-composed FAQ child |
| Maintenance commands/import/seed | No arbitrary runtime control assumed | Typed top-level batches or explicit caller scope; approvals/dry-run/production guards retained | CLI command can be executor; externally opened compose cannot migrate transparently |
| Queue/cache/mail | Cannot use generic callbacks in interval | Durable IDs/outbox; existing coverage/timeout guards; unrelated workflows unchanged | No daemon requirement unless selected; secrets/capacity/protocol added |
| Staff workflow | No universal-runtime policing in UI | Normal save/redirect, rare UUID Attention, no permanent 503/minute save delay | Synchronous CLI/HTTP possible if target gates pass; no automatic cron-only saves |

An explicit restriction on arbitrary destructor/shutdown extensions is not removal of an editorial feature. Suppressing rich fatal reporting while roots are sensitive is an exceptional diagnostic tradeoff; normal errors after safe disposition retain ordinary reporting. No supported functionality is declared expendable. Current frozen containment remains untouched until a separately authorized implementation passes review.

## 25. REF-01 preservation

No REF redesign is needed. Retain immutable asset IDs/keys/digests/namespace and tombstones; immutable content documents with incarnation/revision/parser/manifest binding; asset/document admission parents; typed owner-head and primary RESTRICT FKs; complete media-reference rows; current-read Render/Cache/Revision/Backup/Recovery/Peer holds and PublicSnapshot audience semantics; disjoint LegacyRetained/raw-managed lanes; durable receipts/outbox; bounded deferred collector and eventual genuine-orphan cleanup.

Business/history/pivots/document/admission/head/primary/ref/receipt/outbox use **the same actual native transaction**, in A or caller B. Neither GC control nor a process marker is SQL/media authority. Uncertainty retains bytes. Receipt success is not an unlink certificate.

Exact destructive certificate remains: correct qualified managed namespace/immutable identity/key/digest + Ready/complete coverage + zero typed/document/vault/peer refs and permanent/legacy/backup/recovery pins + no live ingest/use/hold protection + enforced grace expired + asset admission parent successfully removed under CURRENT locks/RESTRICT + Retiring/permanent DeleteBytes operation/receipt **committed** + no re-admission/key reuse. Only then fresh worker authority may delete exact bytes. Document-head detach alone cannot drop held document refs.

All L literal historical raw references retain exact legacy hashes; all M supported managed writes admit synchronously; unadmitted raw-managed projections remain non-renderable. No PFS/witness/parser-based transaction generation is revived. No new relational counterexample follows from this GC/fatal contract clarification; complete implementation/native proof remains pending.

## 26. Exception and receipt preservation

Keep native exact E identity in the selected same-process primitive; no Laravel QueryException/LostConnectionException substitution/classification, reconnect, diagnostic wrapper, clone or blind retry. One confirmed begin/root, one eligible explicit rollback on A for pre-commit failure, one commit attempt; failed begin does no business DML/explicit rollback. Native final free may roll back same A; no misleading claim of zero cleanup SQL.

Commit attempted without true acknowledgement is uncertain: no explicit rollback/replay/new-session rescue. Primitive throws identical E after disposal; trusted product adapter retains E and independently resolves durable state. Matching complete receipt returns committed acknowledgement-failure result. Qualified noncommit requires authoritative observation plus proof old attempt cannot later commit; missing SELECT/timeout/null PDO alone is insufficient. Observer O/cleanup R/diagnostic D remain secondary and never license byte compensation.

Stable namespace/incarnation + UUID binds actor/action/canonical payload digest/owner identity/result. Unique claim precedes business DML in the same root. Complete business/ref/document/head/result/outbox precede commit; **no incomplete committed receipt**. Duplicate/concurrent same-UUID attempts conflict/wait before mutation, then observe the matching result; mismatches give conflict/Attention. Permanent compact replay identity survives result metadata pruning. No automatic retry on ambiguity.

Process transport cannot preserve cross-process identical E; that is an additional reason S3 is not a transparent correction. No new exception/receipt contract delta is introduced by selected C beyond its explicitly narrowed arbitrary-runtime callback guarantee.

## 27. Selected architecture and every excluded behavior

**Select C / S2:** retain sealed exact-native-PDO owner and DML-only same-session compose; add bounded GC control, proved handler/exception/resource lifetimes, early application-bound fatal suppression, and explicit outer sensitive-root leases. These are a coherent supported calling/extension contract, not a claim that PHP can globally suspend arbitrary code.

Excluded behaviors are explicit:

1. A pre-existing unrelated user object, cyclic or ordinary, independently holding B and deliberately committing/rolling it back from __destruct or a supplied close/finalizer callback.
2. An independently installed shutdown hook/auto-prepend/runtime plugin deliberately finalizing B, changing GC/handler stacks, or bypassing the supported marker; no actual maintained product registration with this requirement was found.
3. Mutation invoked from a destructor, active collector/GC destructor Fiber, shutdown hook, reentrant owner callback or concurrent same-request Fiber; no actual editorial/maintenance call site needs that origin.
4. Arbitrary signal handlers, ticks/native instrumentation, custom allocator/extension/authentication/transport/stream wrapper behavior controlling caller roots; qualified runtime excludes them, as previous design already required.
5. PDO/statement subclasses, callable/object/resource bindings, custom fetch construction, arbitrary SQL/control DDL/procedures, dynamic container/participant callbacks, public session escape or alias-bearing command/evidence graphs inside the native interval.
6. Caller abandons its scope, drops its last B reference, omits enrollment/context, catches partial child failure then commits it, reuses an expired context, or voluntarily invokes hook-bearing diagnostics before B disposition. These are explicit trusted-caller responsibilities, not ordinary staff steps.
7. Reflection/privileged internal mutation, native extension tampering, direct managed registry/admission/document/ref edits, FK disabling/tombstone resurrection and raw-managed authority bypasses. REF's previous exclusions are preserved, not expanded into deleting real legacy refs.

**Not excluded:** stock automatic GC as engine behavior, real registered Laravel fatal/reporting surfaces, model/query/transaction/container/warning/report hooks installed as historical attack fixtures, listener-created return-object destructors, native construction/TLS/teardown warnings, exact E, ordinary supported shutdown resource cleanup, same/different DB foreign-root outcomes, caller parent continuation, real maintenance/bulk/relationship paths, all REF hard outcomes.

Model/container/report traps deliberately holding B remain installed in tests: the closed owner/observer and active Laravel fatal branch must never dispatch/resolve them. A real supported destructor/shutdown finalizer discovered later would invalidate the source justification and block acceptance. It is not covered by an automatic exclusion because it resembles K.

Justification for the exclusions: application has no destructor/shutdown finalizer declarations, no product callback-registration dependency on B disposition, no Fiber/reentrant mutation origin, no external generic compose orchestrator, and no normal feature needs these authorities. Historical controlled destructor fixtures are mutation-reachable and therefore stay covered. C is not justified solely by a negative rg result: it combines the source call graph, actual framework registration/render path, complete original assertion mapping, and explicit product/functionality inventory above. Production hidden registrations remain a later gate.

This proposal changes a previous design promise. Independent review must accept that contract delta explicitly; old failing evidence remains failing evidence under S1. No running contract or historical test changes in this phase.

## 28. Selected lifecycle

| Stage | GC / handler state | Fatal sensitivity | Native/caller authority and result |
|---|---|---|---|
| Early bootstrap | Ordinary state | Preload scalar marker and app-bound shutdown implementation, no supported root yet | No fatal-time container dependency; register adapted handler once |
| Trusted caller prepares root | Ordinary state | Acquire outer root lease BEFORE native B begin | Caller alone owns B; pre-materialize inputs without user callbacks that control roots |
| Owner/child entry | Save GC state, disable; push null handler; mask0 | Owner/child interval lease active; outer lease if B | No collector/destructor-origin/reentry; no A yet |
| Native A construction/profile checks | Off/null/0 | Active | Exact nonpersistent no-reconnect PDO, fixed scalar profile; connection failure exact E, no business SQL |
| Begin/DML | Off/null/0 | Active | Native begin once; first UUID claim; complete fixed business/ref/document/head/outbox plan; compose uses B and performs no lifecycle |
| Abort / commit | Off/null/0 | Active | Exact E, A-only eligible rollback; R secondary; uncertain commit no rollback/replay; complete receipt required |
| Statements/PDO disposal | Off/null/0 | Active | All statement refs first, A last; same-A native cleanup allowed; local Disposed not server termination proof |
| Required observer | Off/null/0, same protected interval | Active | Fresh exact native SELECT-only writer session, matching positive receipt/qualified absence/Attention; dispose fully |
| Normal guard restoration | Matched handler restore, old mask, original GC state; no explicit collect | A/child lease still covers restoration; B lease retained | No last arbitrary Throwable/caller ref release; saved handler stack strongly owns H |
| Primitive return/throw | Original global GC/error state restored | A lease balances; outer B lease active | Inert result or identical E to trusted adapter, no automatic reporting/hydration/cache/response |
| Caller continuation/disposition | Original child global state | Root lease remains while B live | Caller alone rolls operation savepoint and continues, or commits/rolls whole B; no child finalizer |
| B fully disposed / lease release | Ordinary GC/destructors may run | Clear outer lease only after B/native authority terminal | Safe model refresh/diagnostics/response; primary error precedence and durable result retained |
| PHP fatal at active stage | Normal finally/restoration not assumed | Minimal shutdown branch, no inherited report/render/SQL | No application disposition of B; executor/native teardown may roll back live sessions; later request/cron receipt recovery |

No object guard destructor balances leases. Nesting uses explicit structured cleanup for catchable paths and conservatively active fatal state on bailout. Same-request concurrency is not supported. Ordinary FPM request reuse resets request PHP state; long-lived CLI workers must prove clean zero state/root cleanup before accepting the next operation. Marker reset is never permission to continue a leaked root.

There is no point during a live B scope at which arbitrary B-finalizing destructors are safe under S1. Under selected S2 the automatic-GC suspension ends after native owner/observer/child disposal and normal restoration; supported destructors may resume and must lack that unrelated authority. Fatal-report suppression ends later, at outer B disposition. These two different lifetimes are intentional and explicit.

## 29. Runtime qualification design — future tests only

Use actual PHP 8.4 web/CLI patches and positively identified PDO MySQL client; native MySQL/InnoDB and MariaDB target-family qualification, denied-PFS application account, disposable same-DB/different-DB B sessions, independent native observers, real PNG hashes and external fault proxy/test-owned process harness. SQLite is supporting engine evidence only. No production test/probe.

| Gate / future PHPUnit family | Required executed evidence |
|---|---|
| GC flag semantics | Initially enabled/disabled, initialized/never-enabled buffer, threshold−1/threshold/root growth, explicit collect while disabled, restore no immediate collect, next bookkeeping collection; record actual gc_status and calls without assuming a fixed universal threshold |
| Hostile cyclic K | Commit-B and rollback-B variants primed before interval; counters zero during GC-disabled owner construction/bind/SQL/teardown/observer/compose; separate retained control demonstrates collection after restore or explicit collection can still finalize B under S1. Never report that control as an S2 pass |
| Harmless supported cycles | Normal preexisting/captured dependency objects with no unrelated transaction authority under GC pressure; all supported owner/caller/ref outcomes and exact masks restored |
| Ordinary destructor | Historical TransactionCommitting return-object trap, zero listener/object acquisition; object/closure/invokable/method-array prior handler forms, underlying stack, no-handler, previously disabled GC; leaked object/binding/exception/alias negative tests reject before SQL |
| Collector already active/Fiber origin | Attempt mutation from GC destructor/Fiber/reentrant hook; no owner DML/lifecycle, no claim of collector cancellation. Qualified synchronous release graph has no hidden Fiber switches |
| Native warning faults | Malformed handshake/packet/TLS/statement/close; H would commit/rollback B if entered, zero calls during interval. Harmless control after B disposal proves original H/mask/stack restored |
| Native exact E | First actual native construction/begin/early/late SQL/commit error captured in inert test slot; assertSame first E at outer catch. Fixed preconstructed-E seam tests ordering only and is paired with native fault evidence |
| Success/failure B matrix | B same DB separate PDO and B different DB, self-visible pending S and independent invisibility before/after A return/throw/observer; caller-only commit/rollback later. Every lifecycle phase and both trap directions |
| Rollback uncertainty | Real SQL then E, rollback loss/false/R, native teardown traffic labelled separately; exact E primary/R secondary, no successor login/retry/foreign SQL or file compensation; no false RollbackConfirmed |
| Commit uncertainty | Server committed but OK lost → matching receipt, committed-acknowledgement-failure, exact E retained. Undelivered commit plus proven old termination → qualified noncommit. Delayed commit plus first absent SELECT stays Attention; no blind replay |
| Receipt concurrency | First claim before business DML, complete result/outbox same root; duplicate UUID blocks/conflicts before mutation; actor/action/digest/namespace mismatch rejects; incomplete committed receipt impossible; retained replay tombstone after metadata expiry |
| Observer | Separate native construction/query/teardown faults, GC pressure/warnings, no borrowed snapshot/session; O never replaces E or proves absence; positive match and no definitive-absence privilege dependency |
| Compose | All Course callerScopes, same/native-new/replaced PDO, parent+foreign child savepoints, operation failure/parent continuation; child zero lifecycle/attribute mutation, strong B lifetime, GC/handler restored, outer fatal lease remains until root disposition |
| PHP fatal/shutdown | Isolated subprocess/FPM harness forces genuine E_ERROR, controlled memory exhaustion, execution-time fatal where applicable, included compile/core cases; registered resolving/report/render/error-view traps holding B installed before action. Active adapted Laravel path must record zero trap entries without making an inherited report call |
| Fatal marker timing | Fatal before/after enrollment, before begin, during construction/DML/commit/disposal/observer/restoration, after A disposition with B live, after B disposition; nested lease balance, stale lease/job boundary, ordinary inactive reporting positive control |
| Hard death | Kill ONLY test-owned process at before-claim/DML/commit/after-commit/observer phases; no PHP callback claim; independently verify complete receipt/outbox or uncertain outcome, bytes retained and recovery progress |
| Registration/runtime inventory | Actual early bootstrap binding in HTTP/console, exactly one intended Laravel registration, no vendor edits; effective auto_prepend/debug/Monolog/Guzzle/session/Cloud/extensions/output handlers audited. Required existing supported callbacks must not finalize unrelated roots |
| Lifetime/target | Effective exception_ignore_args=On in both SAPIs; no E/R trace/previous/custom evidence aliases retaining A; last statement/PDO close observed, handler/GC state exact on each catchable exit; no auto-reconnect in native fault traffic |
| Historical/REF integration | Every 16 RV30 / 12 G03 row, nested/reference families, 9 RV29 L/M pairs, RV17 destructor controls, full Course/FAQ semantics, outer API/relation plans, exact media certificate and bounded eventual genuine-orphan deletion |

Fatal observations need special discipline: after request death B cannot still be pending. Use test-owned scalar/callback-entry phase evidence and an independent observer to detect premature committed S, distinguishing callback rollback from native teardown rollback through explicit trap-entry evidence. Absence of S after death alone does not prove OWN-D isolation. No production callback/log seam is added. Native transaction survival is tested on normal return paths, not asserted after process termination.

Future implementation tests follow PHPUnit classes/factories/Artisan generation/Pint and singular affected test runs under project rules. Preserve all historical reds and assertion sites; no blanket skips or deletion. This phase ran none of those tests and created no test scripts.

## 30. Unresolved risks and proof limits

The largest remaining design-review question is acceptance of the **explicit S1→S2 contract revision**, not discovery of a magical PHP sandbox. If actual external compatibility requires arbitrary ambient transactional destructors/shutdown, C fails and OWN remains open. Current source supports the narrower boundary; target/config/runtime verification and independent judgment are still required.

The early HandleExceptions binding is derived from installed bootstrap code and public container customization, not a special officially documented fatal suppression switch. Native fatal/registration-order/OOM tests and framework-upgrade checks are mandatory. A late provider binding, duplicate stock registration, skipped active check, render fallback or pending supported shutdown finalizer would reopen OWN-D.

Global GC/error restoration and exact last-reference disposal are specifications, not proved implementation behavior. Root leases require complete caller adaptation; a dropped lease or context that is B's last owner violates S2. Memory pressure can prevent terminal evidence/diagnostics and kill the request; durable recovery must remain conservative.

Target PHP/client/TLS/transport wrappers/limits, schema engines/triggers/FKs, cron/queue timeout/coverage, private bytes/sealing/serving/holds, restore/process retirement and throughput remain unqualified. No account runtime or hidden registration was inspected. Frozen app has neither the new native owner nor REF tables; design readiness is not runtime safety.

Historical FS-01/EX-01/MV-EX/Saroj retain ROOT CAUSE NOT PROVEN at their prior scopes. The separately established missing Course fit_note cause is not reopened. No prior failed/non-green run is changed or presented as a new pass.

## 31. P0 / P1 / P2 register

| Severity / ID | Status / required next evidence |
|---|---|
| P0 OWN-C | Established S1 ambient-GC counterexample retained. S2 exclusion justified by frozen source; bounded GC/lifetime design proposed, **not runtime closed**. Independent review must accept scope and native interval tests |
| P0 OWN-D | Source-established registered fatal gap retained. Early supported app-bound suppression + outer leases proposed; registration/fatal tests pending, **not runtime closed** |
| P1 OWN-A | Specific Laravel begin exception substitution removed by prior native design; exact native E/disposal/adapter identity still needs implementation/native proof |
| P0 OWN-B | Specific detector/container lifecycle branch removed by prior native design; model/container/report/warning trap non-entry remains mandatory, not excluded by S2 |
| P1 RESOURCE | Statements/aliases/traces/custom exception/evidence/handler graph and caller last PDO reference must be proved; effective exception_ignore_args On alone insufficient |
| P1 RECEIPT | Claim ordering/unique binding/completion/authoritative resolution/replay tombstone design preserved; native concurrency/ambiguity evidence pending |
| P1 CLIENT-RECONNECT | mysqlnd identification not a standalone behavioral proof; alternate client/build rejects unless no-reconnect qualified; no reconnect/retry under faults |
| P1 CONSTRUCTION/TLS | Exact native profile, socket/DSN/options/CA/key/OpenSSL fallback/custom-wrapper/prepare behavior and warning lifetimes require qualification |
| P1 OUTER-API | All model OrFail/quiet/static/builder/outer relation/pivot/maintenance adapters and state contracts; no inherited partial SQL or report/response escape while B live |
| P0 REF-INTEGRATION | REF design remains conditionally closed; no new counterexample. Same session and full writer/consumer/admission/hold/raw-legacy/certificate coverage mandatory before destructive GC |
| P1 FATAL-LEASE | Early enrollment/balanced nesting/whole-root lifetime/job reset/application bootstrap binding source shape clear, runtime proof pending; do not clear on child return/savepoint rollback |
| P2 TARGET/RUNTIME | Actual Hostinger web/CLI PHP/build/hidden registrations/limits/storage/cron/backup/capacity unqualified; no production probing authorized |
| P2 UX/RECOVERY | Stable UUID visible/retained before dispatch, truthful provisional/Attention/committed-ack result, lost fatal diagnostics, bounded receipt/outbox/orphan recovery and staff latency need tests |
| P2 PROCESS-ALTERNATIVE | proc_open/HTTP/pool/secret/protocol/deadline gates remain optional investigation; no VPS/daemon assumed. Cross-process exact-E and compose incompatibility explicit |

No P0/P1 is declared runtime closed without evidence. The final verdict requests independent design adjudication of a specified bounded contract, not a global all-green register.

## 32. Implementation impact — not authorization

Relative to prior lifecycle design, future scope adds native GC save/disable/restore discipline, explicit trusted scalar fatal leases, early bootstrap class binding and minimal active shutdown override, caller scope enrollment, complete last-reference audit, and new native GC/fatal/marker/registration tests. No dependency, migration or vendor patch is needed solely for GC/shutdown correction; the separately proposed REF schema remains its existing future scope.

The baseline does not implement these components. All normal CMS plans/model/outer relation/bulk/maintenance adapters and REF coverage remain the previous substantial implementation program. Converting real maintenance internals to one top-level plan can simplify integration later, but cannot remove accepted explicit compose or historical assertion obligations. No generic base folders, package changes or implementation files are created here.

Do not remove release containment or set its flag false: frozen false selects historical PFS-dependent wiring. Feature restoration remains conditional on independently reviewed implementation/native qualification. Documentation acceptance is not commit/push/merge/deploy/GE-0V permission.

## 33. Exact next action

Obtain a **fresh independent design review** of this report plus all five unchanged architecture inputs at the exact frozen HEAD. Review must first adjudicate whether source/feature/assertion evidence legitimately supports S2 without discarding required outcomes; then attack early GC entry, normal restoration with B live, handler/object/exception/caller lifetime, early shutdown binding and whole-root marker coverage.

Review all sixteen RV30 rows, twelve G03 transitions and nested/reference/RV17 families, nine RV29 L/M pairs, same/different DB B, outer API/maintenance/compose/observer, receipt and REF preservation. It must challenge pending ordinary/Guzzle/Monolog/session/debug shutdown paths and fatal before/after lease setting, rather than relying on this author's verdict.

If S2 or the early fatal integration is rejected, report `OWN-01 CALLBACK ISOLATION REMAINS OPEN — IMPLEMENTATION NOT AUTHORIZED`; do not keep adding ad hoc guards or weaken tests. If S1 is demanded, perform a separately authorized target-feasibility and API review of separate execution **including parent bridge, exact-E transport and compose redesign**, before any implementation. No target probe or new task is started automatically.

Only after a passing independent design review and explicit later implementation authorization may source/tests/schema work begin. No production or GE-0V action follows.

## 34. Preservation and document verification

No application bootstrap, Artisan, PHP test, tinker, database connection, worker, migration, production/account access, dependency install, build, formatter, commit, push, merge or deployment was run. Read-only local source/evidence searches and pinned public-source/provider retrieval were used. An initial network-restricted retrieval failed; authorized public HTTPS read succeeded. A PowerShell source-range enumeration flattened a single nested range and overprinted source; bounded explicit start/end reads corrected it. Neither diagnostic modified an input or supplied runtime evidence.

Pre-report SHA-256 capture covers **673 existing Git-listed tracked/untracked nonignored file paths**, stored only in orchestration memory. It includes application/tests/migrations/reports/manifests/listed assets; it is not an exhaustive hash of vendor/node_modules/all ignored evidence or production. Original protected asset and probe manifests were checked against **Expected** fields: **25/25 assets and 18/18 historical probe/harness paths match**, zero mismatches.

Final same-path hashes, exact HEAD, empty staged/tracked diffs, sole added report scope, section/provider/table/fence/whitespace checks are verified after report creation. Only this requested Markdown report is added. No historical report/evidence/test is rewritten; official sources were read into memory and not saved into the repository. Application tests are **NOT RUN**: future runtime matrices are design specifications, not results.

Completed verification: **673/673 original paths unchanged**, zero missing or changed; sole added nonignored path is this report. HEAD remains the exact frozen hash, and tracked/staged diffs are empty. Document checks confirm 35 consecutive numbered sections, all 16 unique RV30 rows and 12 unique G03 transition rows, consistent table column counts, balanced fences and zero trailing whitespace. Original asset/probe checks remain 25/25 and 18/18. Git's existing CRLF normalization notices for the historical G03 report/favicon do not indicate changed bytes. No application/runtime PASS is inferred from these documentation checks.

## 35. Final verdict

**OWN-01 SUPPORTED-APPLICATION ISOLATION CONTRACT DEFINED — READY FOR FRESH INDEPENDENT DESIGN REVIEW**

Recommend C, explicitly retaining all original product outcomes, native exact E, same-session caller composition, receipt/outbox safety and REF-01. GC control and an early supported fatal-report boundary strengthen the finite application path. Arbitrary independent PHP objects/hooks already possessing and deliberately controlling B are outside the proposed extension contract, with source and historical-assertion justification stated above.

**ABSOLUTE SAME-PROCESS CALLBACK ISOLATION NOT PROVEN.** Prior OWN-C/D failures remain valid against S1; the new bounded design is not runtime accepted and its contract delta requires fresh independent review. If absolute arbitrary-runtime isolation remains required, this recommendation cannot satisfy it. Implementation remains unauthorized, `25de7cccafc977cc021e1f780c50ec3d0928d2a3` remains unchanged, and GE-0V has not started.
