# Golden Eye — independent supported-application isolation design review

Date: 2026-10-15, Asia/Katmandu. **DESIGN ONLY.**

**Decision: S2 is a legitimate product/application contract for the frozen Golden Eye application.** It preserves the historical business, foreign-root, exception and media outcomes. S1 was an expanded universal-runtime promise, not a compatibility property established by the original accepted assertions. The latest design explicitly withdraws that stronger promise; the prior counterexamples remain valid against it. Acceptance below requires the complete finite executor, outer adapters, reference protocol and enforcement specified here and in the corrected design. It does not certify current containment as full functionality or prove an implementation/runtime safe.

## 1. Baseline

Exact frozen HEAD: `25de7cccafc977cc021e1f780c50ec3d0928d2a3`. Installed `Illuminate\Foundation\Application::VERSION` is `13.34.0`; the reviewed PHP source reference is the official `php-8.4.20` tag, not an assumption about the Hostinger build. Workspace: `C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye`.

The candidate is `GE-FULL-SHARED-HOSTING-OWN01-GC-SHUTDOWN-DESIGN-CORRECTION.md`. Its proposed ready-for-review verdict is a claim, not acceptance evidence. Its caveat **ABSOLUTE SAME-PROCESS CALLBACK ISOLATION NOT PROVEN** is accurate. Current source does not implement the proposed native executor, receipts, reference schema or fatal leases. Its existing release containment stays frozen.

## 2. Independence

This reviewer did not author any of the six architecture/design input reports. A fresh independent reviewer performed the historical assertion classification, source searches, installed-framework inspection, PHP-source verification and verdict. The coordinator authored the candidate but supplied no adjudication or requested verdict. One helper read only generic rule files required by `.cursor/skills/laravel-best-practices/SKILL.md`; it read no candidate, historical architecture or adjudication evidence and edited nothing.

The Laravel best-practices skill was applied to this backend architecture review. Boost `search-docs` is not exposed in the tool inventory; no code change was made. Installed pinned source supplies bootstrap details. No application boot, Artisan, tinker, application test, database access, worker, migration, build, formatter, dependency change or production action was executed.

## 3. Governing evidence

Historical evidence was inspected before accepting the candidate's classification. Decisive original assertion sites are:

| Evidence | Independently inspected source/assertions |
|---|---|
| Original G03 failure | `storage/app/ge0g-evidence/reconnect-invariant.json`: durable path/hash before reconnect; bytes immediately after reconnect false; durable path still present after foreign rollback. The original failure is real data/media corruption |
| G03 correction | `tests/Feature/Ge0gG03ReconnectIntegrityTest.php:127`, exact gate; `:199`, twelve transitions; subsequent rollback, nested, scope, peer and error-identity bodies; `GE-0G-G03-CORRECTION-REPORT.md` |
| Original RV29 | Original external `IndependentBigAuditTest.php:321`: staged later sibling registers rollback callback restoring the first upload into a durable survivor; exact first hash must survive. No cyclic K |
| Original RV30 | Original external `IndependentBigAuditTest.php:363`: Course deleting hook retires A, starts fresh root, inserts pending SQL and throws exact primary; stale deletion must preserve root, Course/photo and hash |
| Accepted RV29/RV30 families | `tests/Feature/Ge0r313FinalLocalCorrectionTest.php:90–294`; directly inspected nine rollback datasets, sixteen deletion datasets and assertions. Frozen `IndependentFrozenAcceptanceTest.php` directly inspected, including independent durability before caller commit and immediate hash after callback throw |
| RV17/equivalent | `tests/Feature/Ge0r39TrueCommitBoundaryNativeContinuityTest.php:135–256`; external `ArchitectureGauntletTest.php:233–284`; original BigAudit report §38/§44 |
| Final G/Q | `GE-0-GQ-FINAL-INDEPENDENT-QUALIFICATION-REPORT.md`: local Q frozen at `322fc42a242f7624419588e0d7ab7bdc6675043b`, preserved original probes, target unqualified. Acceptance does not silently add a new arbitrary-runtime assertion |
| Course selective behavior | `tests/Feature/CourseSelectiveContainmentTest.php:200–233,347–411`: same/different connection caller choice, nested failed child, original rows/pivots, pending sentinel and cache until caller disposition |

Original external probes are under `C:/Users/acer/.codex/visualizations/2026/10/08/01a11a3f-1680-7cd3-a70c-87ece4d069e6/`; preserved copies under `storage/app/ge0g-evidence/g03-preserved-probes/` and `storage/app/ge0-gq-final-independent/probes/` were inspected. Frozen acceptance expected SHA-256 is `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`. Expected asset/probe manifests were rehashed, rather than trusting historical `Actual` or pass fields.

All six architecture inputs were consulted for their relevant contract, mechanism, defect, receipt, REF and compatibility sections. The first independent review's OWN-A/B and the lifecycle review's OWN-C/D remain historical findings. No old red, stopped gate, FS-01, EX-01, MV-EX or Saroj diagnosis is rewritten. This review supplies source/design evidence, not new execution evidence for those reports.

## 4. S1 / S2 / S3 definitions

| Contract | Exact boundary |
|---|---|
| S1 | Throughout action/settlement/caller protection, no arbitrary independent userland destructor, hook or shutdown callback already possessing B may commit or roll it back. Same-process universal callback isolation |
| S2 | Every supported Golden Eye mutation, actual registered framework/package behavior, outer adapter, owner/observer finalizer and supported extension must preserve unrelated B's disposition authority. Native same-session teardown is distinguished from application-selected foreign disposition |
| S3 | A executes in another context without possession of parent B. Its parent bridge still needs a contract; process separation alone does not isolate parent's destructors, reporting or transport callbacks |

S2 excludes independently installed arbitrary PHP that already holds B and deliberately controls it outside supported APIs. It does not exclude an object merely because it is in vendor, uses a destructor, runs late, or breaks a test. Any supported callback discovered with foreign disposition authority invalidates the design. S3 is optional, not a required Hostinger daemon/VPS and not a transparent replacement for same-session compose or identical PHP E.

## 5. Historical requirement adjudication

**Direct answer: NO.** The original accepted G03/RV29/RV30/RV17 evidence did not establish survival of an unrelated pre-existing arbitrary K deliberately finalizing B during an otherwise unrelated operation. The probes construct adversaries through model/transaction/query/rollback paths that Golden Eye invokes or retires. Their hard assertions are still required. Absence of `gc_collect_cycles()` alone is not the argument: object origin, authority acquisition, causal invocation and the independent observations establish the distinction.

| Assertion family | Classification | Retained obligation versus replaceable mechanism |
|---|---|---|
| G03 durable path plus exact PNG/hash before/after reconnect | Media/reference invariant; product/business invariant | Durable reference must never point to destroyed bytes; native completion uncertainty cannot authorize compensation |
| G03 fresh/same/replaced session active with pending sentinel | Foreign transaction ownership invariant | Stale A cannot dispose new B; caller alone completes it |
| G03 positive private scope, native generation/PFS receipts | Implementation-mechanism assertion | Replace witness with exclusive authority; retain atomicity, uncertainty and peer/reference outcomes; no PFS dependency |
| RV29 direct/rich/peer/pending reference and whole batch | Media/reference invariant | Later reference, callback throw and hidden committed peer retain exact bytes, including before caller completion |
| RV29 callback order/count and compensation exactly once | Framework-hook regression; implementation-mechanism assertion | Original files remain; new architecture proves zero unsafe hook entry, reference preservation and eventual certified clean orphan deletion |
| RV30 owned delete failure/history/model existence | Product/business invariant | Atomic restore on confirmed rollback, correct model state, exact primary E |
| RV30 foreign/new roots and children | Foreign transaction ownership invariant | Self-visible pending SQL/native root until caller choice, same pointer insufficient |
| RV17 listener-return object destruction | Framework-hook regression | Mutation-acquired object cannot cross commit boundary; no acquisition/release in new native graph, with actual late SQL and foreign-root controls |
| Balanced hook/child/savepoint success | Framework-hook regression plus business/ownership outcome | Balanced SQL and parent continuation preserved through named plan/caller scopes; synchronous listener calling convention is internal |
| Course selective callerScopes | Product/business and foreign ownership invariant | Same-session compose, failed-child atomicity, FAQ/history/related labels and commit-timed cache effects stay supported |
| Final G/Q | Product/runtime qualification acceptance at its stated local baseline | Preserve outcomes and frozen evidence; it is not target qualification of the new architecture |
| Later broad arbitrary callback prose / OWN-C K | General arbitrary-runtime isolation assertion | Explicit S1 claim failed; do not retroactively call it passed or infer it from older assertions |

The mechanism delta is explicit: unchanged historical tests still describe their old implementation and need equal-strength executable new regressions; this design review does not claim those frozen tests run unchanged against an unimplemented replacement. Hook counters are not silently erased. New traps must positively demonstrate they work in a control, then record zero entries in owner/observer/fatal-active execution, while native faults exercise real SQL and all hard outcomes.

## 6. RV17 / destructor adjudication

In `Ge0r39TrueCommitBoundaryNativeContinuityTest`, a registered `TransactionCommitting` listener creates an anonymous object wrapping an effect Closure and returns it. The dispatcher acquires that return value; releasing its temporary/listener result invokes `__destruct()` immediately. The effect can open child work, commit and reopen the same native session, replace the PDO, issue SQL/savepoint SQL, or throw the exact preconstructed primary. The object is neither an unrelated ambient allocation nor a primed unreachable cycle.

The six source datasets are `pending-child`, `native-replacement`, `replacement-throw`, `plain-pdo-replacement`, `sql-only`, `savepoint-only`. Safe SQL/savepoint cases commit late SQL; unsafe continuity cases reject, preserve bytes and pending helper/child/foreign SQL, and do not emit successful committed/after-commit events. `replacement-throw` preserves the primary object. The external balanced family additionally tests commit/rollback/savepoint work at begin/updating/updated/committing/destructor stages and asserts successful balanced ownership.

S2 must protect this exact origin. The finite owner does not dispatch TransactionCommitting and therefore never acquires the returned object; installed listener traps remain testable, not declared outside scope. Native late-failure, deliberate caller child/scope and balanced continuation controls preserve its outcomes. A future supported API acquiring such an object must prove its release graph or move its work to safe preflight/fixed SQL/outbox. Excluding a Golden Eye-acquired object as K would fail this review.

## 7. Source callback inventory

Read-only `rg` searches covered app/bootstrap/config/routes, repository tests, registered package source and vendor PHP for destructor/shutdown, resolving/report/render, DB/event, Fiber and explicit GC surfaces. Results are source reachability, not a production registration trace.

| Surface | Frozen observation / treatment |
|---|---|
| Application `__destruct`, shutdown registrations, explicit GC/Fiber | No declarations/calls found in application PHP. No destructor-bearing application DTO or shutdown-aware CMS object was found |
| Exception setup | `bootstrap/app.php:33` configures dontFlash otp; no custom reportable/renderable callback. Stock Laravel report/render and actual errors.* composer remain reachable |
| Container callbacks | No app beforeResolving/resolving callback that disposes B. Framework and packages use container callbacks; finite owner/observer must not call make/config/facades/autoload |
| DB/transaction callbacks | AppServiceProvider installs TransactionCommitting safety only outside containment. UploadTransactionAttempt/manager/traits dispatch and retire old callbacks. These are replaced as ownership mechanisms, with regressions retained |
| Model events | No registered CMS observer, protected-model booted event or dispatchesEvents mutation dependency found. Historical tests register them. Slug redirect/unique slug behavior is explicit trait logic and must become finite participant behavior |
| HTTP/cache/logger/mail lifetimes | Recaptcha synchronously uses Http before site handling; Staff mail follows its account transaction, Contact mail is queued, OTP mail separate. Configured cache/session/logging and error composer objects overlap requests; none is safe to construct/release through owner SQL |
| Explicit vendor GC | Laravel Benchmark collects explicitly; Symfony VarDumper saves/disables/restores GC; PHPUnit collection controls exist. None is called by the specified native plans. Debug/dump/benchmark entry inside them is forbidden and build-checked |
| Fiber awareness | Monolog checks Fiber::getCurrent; no app concurrent Fiber mutation path found. GC destructor Fiber/active collector invocation must reject before owner SQL; no Fiber-local lease claim |

Package manifest `bootstrap/cache/packages.php` names Boost, Fortify, MCP, Pail, Roster, Sail, Tinker, Flux, Livewire, Carbon, Collision, Termwind, SweetAlert and Spatie Permission. Application providers are AppServiceProvider, FortifyServiceProvider and SettingsServiceProvider. Their actual registration source was searched, not equated with package installation. Livewire RequestHandled/CommandFinished hooks, Carbon locale hook, Termwind OutputStyle resolving, MCP Request resolving and Spatie conditional Octane reset are outside native plans; no foreign finalizer was found. Octane/Cloud/test/dev activation is not silently treated as web production registration. Effective production package/provider/cache inventory must be qualified later.

## 8. Product transaction inventory

| Category | Inspected actual call paths | Architectural conclusion |
|---|---|---|
| Production-maintained CMS | Course, Blog, Category, Teacher, Testimonial, Notice, Branding/Media, FAQ controllers; InteractsWithAssets and HasSlugRedirects | Own operation transaction or autocommit; no maintained controller opens unrelated B, invokes another CMS controller then continues B |
| Accepted Course branch | CourseController ordinary transaction on captured owner; locked Course, history, FAQ sync and derived rows; commit-timed cache | Nested caller semantics explicitly accepted; absence of normal orchestrator does not remove compose |
| Internal maintenance | ApplyApprovedCourseFaqDeploymentData, PublishGoldenEyeContentBaseline, ReconcileTeacherSocialLinks; normalization commands and seeders | Real top-level DB transaction/bulk/model/pivot writers. Must become whole finite batch or enrolled caller composition, never unsupported |
| Unrelated account/queue/cache | Staff create/delete, ProvisionPrivilegedUser; database queue reservation/batching/cache locks | Separate workflows; no maintained inner CMS call found. Their framework behavior remains in supported registration inventory |
| Accepted composition | CourseSelectiveContainmentTest callerScopes and different connection; G03/RV30 nested/root fixtures | Explicit compatibility obligation, including parent continuation and same-session child DML |
| Historical adversaries | Model deleting/created, transaction listener, rollback batch, query drift and native replacement fixtures | Preserve their invariants and executable evidence while replacing the old hook mechanism |
| Third-party possibilities | Container hooks, Eloquent events, custom logging/transports/sessions/jobs | Possible installed PHP is not proof of required feature. Supported admission requires §9/§30 review; actual required behavior cannot be removed for convenience |

The normal standalone-A-with-unrelated-B claim is supported as a frozen call-graph observation, not a measured production traffic claim. Same/different-DB B isolation remains a supported structural capability regardless. Staff authorization/draft rules, FAQ omitted-versus-empty and inactive retention, history, genuine FK failure, related Course names and transaction-timed caches remain product behavior.

## 9. Supported extension contract

Supported behavior comprises maintained Golden Eye HTTP/direct model/batch/relation/maintenance entry points; the Laravel behavior those use; actually registered providers/package hooks; configured middleware, exception/logging/session/cache/mail/queue graphs; supported cron/worker commands; and custom code admitted through reviewed project extension points. Supported is determined by a versioned registration/operation contract and source reachability, not by passing tests alone.

Future model observers, casts, logger processors, event listeners, HTTP middleware, stream wrappers, jobs and service providers are **in scope when admitted**. Business vetoes execute in safe preflight; transaction effects become reviewed finite SQL participants; durable external effects become outbox actions after appropriate root disposition. They cannot gain arbitrary owner PDO/statement or finalize an unrelated root. A caller's explicit commit/rollback of its own root remains legitimate.

Arbitrary native lifecycle changes inside private A, generic callback executor arguments, destructor/shutdown mutation origins, concurrent same-request Fibers, custom PDO/statement/fetch or capability-bearing bindings are outside this finite mutation API. No existing editorial feature was found requiring them. A real supported addition that contradicts this inventory reopens architecture acceptance; it cannot be relabelled arbitrary K after discovery. Enforcement is specified in §30 and is mandatory for the implementation, not developer memory.

## 10. GC review

Pinned official [Zend GC source](https://github.com/php/php-src/blob/php-8.4.20/Zend/zend_gc.c) was retrieved read-only over HTTPS. `gc_enable:569–581` changes the enabled flag and initializes a buffer if necessary; it does not itself collect. `gc_possible_root_when_full:655–696` checks enabled and not active before threshold collection, but can grow/store roots while disabled. `zend_gc_collect_cycles:1932` does not treat disabled automatic GC as a ban on explicit collection. The built-in functions delegate accordingly. Thus bounded disabling prevents new automatic threshold entry in the synchronous interval, not refcount destruction, active collection or shutdown.

Ordering is sound at design level: preload class/plan/profile/UUID; enroll outer caller lease before beginning B; acquire owner/observer interval lease before allocation-sensitive entry; save flag, disable before handler transition/native construction/SQL; push null warning handler and mask; no explicit collection or framework entry; dispose exact statements then A and observer; restore matched handler, mask and saved flag; return inert result/identical E. Originally disabled GC stays disabled. Never call gc_collect_cycles on exit. Nesting records previous state and balances local frames; child exit cannot overwrite the outer saved state.

GC may resume with B still alive under S2 only because **all supported resumed destructors lack foreign disposition authority**, not because A disposal makes arbitrary K harmless. Fatal sensitivity remains a separate outer-root lifetime. GC-disabled root growth/memory exhaustion remains possible; fatal lease precedes it. Mutation from an already active collector/destructor/Fiber is outside supported origins and requires pre-SQL rejection. Actual target threshold/restoration/memory behavior is unproven. [PHP GC manual](https://www.php.net/manual/en/function.gc-disable.php) supports the limited automatic-collector interpretation.

## 11. Ordinary destructor review

| Installed class/family | Can exist across interval? / capabilities | Required exclusion or supported behavior |
|---|---|---|
| PendingDispatch | Can resolve dispatcher, unique/debounce cache locks and dispatch job in destructor | No construction/release inside owner/observer; real queued product work retained through durable outbox and safe outer execution. A future admitted pending job with B finalizer fails S2 |
| PendingBroadcast | Destructor dispatches its event through held dispatcher | No native acquisition; no current CMS broadcast dependency found; admitted broadcasts must obey root boundary |
| Monolog Handler/Stream/Rotating/File | Handler destructor calls close; files/streams close; configured stack/single/daily objects can outlive A | No logger resolution/processors inside native graph. Actual configured standard close has no B ownership. Error-handler/Buffer/BrowserConsole/Rollbar variants need registration review |
| Guzzle Stream/FnStream/CurlMultiHandler/CurlFactory | Stream closes resource; FnStream invokes supplied close callable; curl cleanup owns HTTP handles; cookie jars save files | Synchronous reCAPTCHA is outside CMS owner. No FnStream B-finalizing custom close is configured. Such admitted middleware is in scope, not automatically excluded |
| Symfony SmtpTransport/RawMessage | Transport destructor stop sends QUIT, terminates stream and logs; RawMessage materializes/releases content | Mail can overlap request life; no B lifecycle in configured transport, but logging callbacks remain audited. Do not acquire/release transport/content in native interval |
| Symfony Process/pipes/PhpProcess | Destructor stops child/closes pipes; PhpProcess temp unlink shutdown | Scheduler/CLI resource cleanup touches process/files, not B. Native executor uses none; process alternative needs separate parent callback review |
| Symfony native/PDO session | PdoSessionHandler close commits its own transactional lock session | Not Laravel database-session driver. SessionManager constructs Illuminate DatabaseSessionHandler; its close returns true. No Symfony shared-B session registration found; cannot enable it without review |
| Whoops/Symfony ErrorHandler/BufferingLogger | Handler restoration/reporting/log buffering can dispatch behavior on teardown/fatal | Conditional registrations examined separately in §16; none enters finite owner. Installed class is not proof of absence or activation |
| Application DTOs / custom PDO wrappers | No app destructor DTO; frozen PDO wrappers execute continuity mechanisms | Future DTOs scalar/inert; exact native PDO/statement only inside owner. Never use frozen PFS wrappers in replacement |
| Native PDO/PDOStatement | Statements retain DBH; last native DBH free can roll back that same live session | Same-A cleanup permitted, not foreign ownership. Caller keeps strong B ownership; child must never release last B reference |
| Other inventory | Pending route registrations, translated strings, Sleep, commonmark delimiter stack, parser/dev/Faker/Mockery/PHPUnit/Tinker/Prompts objects | Route/view/parser/CLI/test cleanup outside finite execution; callbacks and last-reference drops still inventoried for any actual release graph. No supported unrelated B finalizer found |

Ordinary destructors remain possible with GC disabled. Safety requires exact scalar bindings/results, no custom cast/fetch/magic, no statement aliases escaping, strong old-handler stack ownership, immutable error anchoring and no arbitrary caller/Closure graph released inside the interval. `exception_ignore_args=On` is a required effective SAPI condition for this design but not complete alias proof. Refcount release after guard restoration is also audited when B remains live.

## 12. Early Laravel fatal binding

Installed `Application::bootstrapWith:343–354` dispatches bootstrapping events then calls `$this->make($bootstrapper)->bootstrap($this)`. HTTP Kernel `:43` places HandleExceptions after environment/config and before facades/providers; console Kernel `:120` does likewise, then SetRequestForConsole. `HandleExceptions::bootstrap:39–54` installs warning/exception handlers and registers a closure routing to `$this->handleShutdown()`.

**The substitution is structurally possible without vendor edits.** Materialize the configured Application, preload the scalar lease class and application HandleExceptions subclass, bind the **HandleExceptions class itself directly on that Application before bootstrap/app.php returns**, then let normal HTTP/console bootstrap resolve it. Inherited bootstrap registers the subclass route once; override shutdown entry with a preloaded scalar active check before parent handling. Binding ExceptionHandler instead does not replace this bootstrapper.

**Do not use ApplicationBuilder::withBindings()/withSingletons for this binding.** Installed `ApplicationBuilder:417–444` defers these to a registered callback after provider registration, too late. Ordinary provider register/boot is also late. `withExceptions:394` configures the reporting handler after resolution and is not the early suppression mechanism. No lazy container access, duplicate stock handler, vendor patch, deprecated forgetApp/flushState or imagined userland unregister is permitted.

The selected instance is constructed/preloaded before supported roots; an eager direct instance binding can make that explicit. The normal bootstrapper container selection occurs once in ordinary bootstrap, before any sensitive root. Fatal execution uses the already registered instance closure and never resolves its implementation lazily. Public/index and artisan both require bootstrap/app.php before Application handleRequest/handleCommand. Queue work/listen and schedule commands enter through console bootstrap; reused workers require lease checks between jobs, not repeated stock handler registration. A different bootstrap/long-lived runtime must qualify its own order. Pin Laravel `13.34.0` behavior and source signatures, retest bootstrap/fatal registration on upgrades; this is public container customization relying on source-verified bootstrap order, not a documented special fatal-safe API.

## 13. Scalar lease review

Simple preloaded scalar counters can represent the **conservative fatal-active predicate**: interval depth for owner/observer and root lease count for declared caller B. They do not prove transaction identity or authorize commit/rollback; opaque contexts/private native authority do that separately. Explicit matching frames/caller scope accounting prevent inner exits clearing another lease. No destructor guard, container Context, PDO-holder lease or automatic reset supplies cleanup.

| Phase/case | Required scalar lifetime |
|---|---|
| Standalone owner; fatal before begin | Interval count active before GC/handler/native allocation; root may not exist yet |
| Native SQL / commit / rollback | Active through exact disposition attempt and cleanup; finally cannot be assumed on bailout |
| Resource disposal / receipt observer | Keep active until all statement/PDO aliases and observer are released and guards restored |
| Caller B / nested operation | Root lease acquired before B begin; child adds/removes only interval depth; operation-savepoint rollback keeps root lease |
| Compose return | Root lease still active; normal caller continuation and later explicit disposition remain possible |
| A disposed, B live | Owner interval may clear; B count must keep active predicate true |
| Whole caller root disposition | Clear only after confirmed/qualified terminal native authority cleanup, not child return or logical depth alone |
| Worker reuse | Assert zero balanced leases and no live leaked native root at job boundary; stop on corruption. Never clear a stale marker and accept another job |

Ambiguous/stale state stays active. Supported callers must be adapted so enrollment is automatic internal responsibility; ordinary staff never sees missing-token containment. Existing B cannot receive retroactive fatal protection through late enrollment. Classes/checks must be preloaded before any supported root; a fatal before bootstrap setup has no supported acquired root. Extra explicit same/different-DB caller leases can coexist; one zero count is never proof all roots are disposed.

## 14. Fatal active path

Stock shutdown `HandleExceptions:236` constructs FatalError then handleException; `:188` resolves ExceptionHandler, reports, resolves logger and renders HTTP/console. SettingsServiceProvider's errors.* composer can query schema/models/cache and log. This is a concrete supported route to callbacks, not an arbitrary K. The proposed early override reaches its scalar branch **before** all those steps and returns without parent report/render/container/SQL/receipt/model/response work.

The inherited forwardsTo closure reads a static app pointer and invokes the selected method; it does not resolve a service before the branch. A minimal preloaded scalar comparison/return is feasible. It must not allocate diagnostic graphs, format/stringify E, release user objects, construct response, call exit, or attempt cleanup of B. Suppression is not proof of all later PHP shutdown callbacks being inert; §16 remains mandatory.

Pinned [PHP request shutdown source](https://github.com/php/php-src/blob/php-8.4.20/main/main.c) runs registered functions at `1907–1910`, destructors at `1912–1915`, then output and module shutdown. [Executor source](https://github.com/php/php-src/blob/php-8.4.20/Zend/zend_execute_API.c) calls object-store destructors at `253–268` independently of automatic GC. Natural native-session/request teardown may roll back that session; application code choosing unrelated B's commit/rollback is forbidden. Fatal/OOM may prevent any handler completion: conservative receipt/recovery, not liveness, is promised.

## 15. Fatal inactive path

With zero sensitive leases and no leaked supported root, delegate to the inherited shutdown behavior. Normal Laravel fatal logging, exception reporting, HTTP error views/monitoring and console rendering retain their configured behavior. No global null logger, disabled fatal reporting, permanent GC disabling or permanent error mask is accepted.

Ordinary catchable E is a separate boundary: the fatal override alone does not suppress Kernel reportException or the global uncaught-exception handler. Trusted outer mutation/caller adapters must catch and retain identical E, complete the caller-chosen disposition or return inert failure to the still-active caller, and only report/render at a safe boundary. An uncaught child error escaping to framework reporting while B remains live would violate the specified outer-adapter contract. Future regression must exercise this explicitly, alongside inactive reporting positive controls. This is an implementation obligation already required by the lifecycle design, not a claim current source has it.

## 16. Other shutdown registrations

| Registration | Actual/possible support / fatal capability | Adjudication |
|---|---|---|
| Laravel HandleExceptions | Always bootstrapped HTTP/console; report/render resolves real application services | Covered structurally by early substitution; exactly one registration must be verified |
| Guzzle TaskQueue | Constructor registers drain by default; skips last E_ERROR, but not E_PARSE/E_COMPILE_ERROR/E_CORE_ERROR; runs arbitrary queued tasks | Synchronous reCAPTCHA creates/settles ordinary HTTP work; no maintained async promise owning B found. Must verify no admitted pending B-finalizer; Laravel suppression does not cover this handler |
| Monolog ErrorHandler | registerFatalHandler adds fatal logger callback and can close handlers | No frozen explicit ErrorHandler::register found. Actual chosen logger graph must exclude or independently integrate unsafe fatal callbacks; cannot assume Laravel override silences it |
| Buffer / Rollbar / BrowserConsole handlers | First handling/configuration registers close/flush/send | Not explicitly selected by frozen logging.php; environment/custom channel activation requires inventory and capability review. Supported flush cannot dispose B |
| Symfony ErrorHandler / Whoops | Explicit registration adds fatal/handler behavior; Whoops destructor unregisters/restores handlers | No app explicit registration found. Collision console exception-wrapper registration was inspected; wrapping reporting is not by itself a second unconditional fatal registration. Debug/dev/console activation needs concrete registration evidence |
| Session | Symfony NativeSessionStorage registers native save; PDO handler can commit lock transaction | Laravel's configured driver is different; no Symfony shared-B handler registered. PHP native session/module teardown must be qualified, never treated as app-controlled shutdown silence |
| Laravel Cloud queue | Conditional connector worker config registers fatal finishProcessingJob; dispatches queue behavior | No cloud connection in frozen queue config and no required Hostinger Cloud integration. Any activation is a new supported configuration needing redesign/qualification, not hidden exclusion of current database queue |
| Process / CLI tools | PhpProcess temp unlink; Pail/Tinker/Prompts terminal/process cleanup; test runner handlers | Resource cleanup has no discovered B disposition. Audit actual maintenance command activation; test-only handlers are not production acceptance evidence |
| Composer/packages/output | Autoload files and discovered providers contribute registrations; output handlers can execute after shutdown functions/destructors | No discovered supported injected B finalizer. Effective no-dev manifest, web/CLI bootstrap, output/compression and host extensions remain deployment gates |

No supported registered path capable of finalizing unrelated B was found in the inspected **proposed finite call graph and retained configuration**. This is not a claim that every installed optional class is uninstantiated or every future handler safe. If such a path is discovered, the counterexample rule applies: report exact path/support/invariant/severity/minimum boundary and fail; do not shrink support afterward.

## 17. Environment / auto-prepend boundary

Server auto_prepend_file, APM/instrumentation, host-injected PHP, native extensions, stream/output handlers and SAPI shutdown behavior are outside repository control. A target configuration containing them is **unqualified**, not certified absent. If needed as part of supported operation, inventory them before readiness and prove no foreign disposition or provide a reviewed integration. A hidden unreviewed finalizer must fail deployment readiness, not be represented as supported S2 safety.

This does not require safety against arbitrary unregistered external PHP. It also does not permit calling a real host-required callback arbitrary after finding it. No target/production configuration was read here; effective web/CLI ini, auto-prepend, package and handler registration are later separately authorized gates.

## 18. Caller composition

Accepted Course/FAQ caller composition is retained. Trusted caller enrolls before begin, selects exact native same-session context and creates operation savepoint if failure needs parent continuation. Child executes fixed DML/ref/receipt/outbox only; no begin/commit/rollback/savepoint/release, borrowed attribute change, reconnect or last B-reference release. Child error remains exact E; caller restores operation scope or whole root and may continue. Child success remains provisional until caller disposition.

CourseSelectiveContainment's four callerScopes require root depth 1/2 preserved, self-visible sentinel, unchanged cached data until root commit, rollback restoring Course/FAQ, and failed child followed by successful caller commit. Its different-connection cases preserve native B and independent invisibility for commit/rollback choices. These remain future executable native tests even when ordinary controllers today do not orchestrate B.

A fresh one-use context after outside native completion/replacement is mandatory; old context cannot infer generation from pointer or depth. Missing context rejects before SQL as internal misuse, never normal CMS feature loss. Root lease remains active through compose return, child statement disposal, parent continuation and operation-savepoint rollback. Model refresh/cache/response adapters must respect that root lifetime; child return is not permission for hook-bearing settlement.

## 19. Foreign B semantics

Keep independent PDO B1 in same database and B2 in different database, each with disjoint pending sentinel S and a fresh native observer. On ordinary success/failure, B remains native active/self-visible and S independently invisible until **B's caller** commits/rolls it back. A error, commit success, rollback failure, observer or model adaptation cannot choose that disposition.

Fatal process end is different: PDO/request teardown normally cannot leave B live beyond process death. The promised fatal property is zero supported application finalizer choosing B's disposition, not eternal native transaction survival. This is technically legitimate and historically consistent: original fixtures observe B before their explicit caller completion in a live request and do not assert post-fatal survival. Fatal tests must record callback entry/phase and independent durable S; missing S alone cannot distinguish safe native rollback from forbidden callback rollback.

## 20. Exception lifecycle

The contract revision changes arbitrary callback scope only. Retain exact native E by identity at the primitive boundary; no QueryException/lost-connection substitution, detector/container resolution, reconnect, blind retry, cloned/wrapped E or diagnostic replacement. Failed begin has no business SQL and no explicit rollback. Acknowledged pre-commit failure permits rollback only private A; secondary R is retained without replacing E. Native final release may roll back same A, with no false claim of zero cleanup traffic.

After a commit attempt without true acknowledgement, do not explicitly roll back, replay, reconnect or announce failure atomicity from an absent receipt. Dispose native authority, retain E and classify with independent receipt evidence. Product may truthfully present committed acknowledgement failure while a compatibility primitive still throws identical E. Observer O/logging D/model refresh failure remains secondary. Model state distinguishes committed, confirmed restored, PendingCallerDisposition and RequiresReload. Effective exception_ignore_args, inert traces/previous graphs and complete statement/PDO alias release remain mandatory qualifications.

## 21. Receipt protocol

Stable UUID is materialized before dispatch and retained by browser/CLI recovery. Namespace/incarnation, actor, action, owner and canonical payload digest bind the request. Unique claim is first business-transaction SQL before business DML; complete result plus business/document/head/ref/outbox share the same actual session/root and finish before commit. No incomplete committed receipt; permanent replay identity survives metadata expiry.

Concurrent duplicate UUID blocks/conflicts before effects and then observes matching completion; mismatched binding returns conflict/Attention. Positive complete authoritative matching receipt resolves commit. A single absent SELECT, timeouts, dropped local PDO, lost connection or closed peer is not proof the old attempt cannot later commit. Qualified absence needs positively established terminal old authority plus authoritative observation; otherwise Reconciling/Attention, retained bytes and stable identity. New observer is independent SELECT-only authority, not reconnect/rescue of A and never disposition of B. S2 changes none of this.

## 22. REF preservation

REF-01 remains accepted at the previously reviewed design level; this scope revision supplies no relational weakening. Immutable asset identity/key/digest/namespace and permanent tombstone; immutable canonical complete content documents with parser/manifest/incarnation/revision binding; typed head/document/asset admission and primary RESTRICT FKs; exact media refs; CURRENT-validated Render/Cache/Revision/Backup/Recovery/Peer holds and PublicSnapshot audience; disjoint LegacyRetained/raw-managed lanes all remain mandatory.

Head detach cannot retire held old document refs. Raw managed projection/URL cannot render through any fallback without admitted document authority. Literal legacy direct/rich/raw/peer paths keep exact bytes. Destruction requires full certificate: correct namespace/identity, Ready/coverage, zero admitted refs and pins/holds, enforced grace, successful locked admission-parent deletion under RESTRICT, committed irreversible Retiring/DeleteBytes/receipt, no re-admission/key reuse. Unknown/ambiguous state retains. Exact unlink follows committed certificate on fresh worker authority, with idempotent crash recovery and bounded eventual genuine-orphan cleanup.

A supported destructor/shutdown writer creating an untracked reference remains a supported writer and would fail REF and S2. It cannot be excluded as K or excused as asynchronous repair. All writer/consumer/maintenance/bulk/relation/backfill/import and restore boundaries are required before collector activation; source name equality or a scan of currently open peers is insufficient.

## 23. Sixteen-case RV30 matrix

This matrix was derived from original `slugDeletionCases()` and its full body, not the candidate table. Original datasets iterate each family through the eight outcomes below. **C** = full Course/history/FAQ/blog-pivot/derived/reference/receipt/outbox state; **P** = full Blog/history/course-pivot/reference/receipt/outbox state; **H** = exact bytes. Original test creates no photo and does not independently assert H; H is an additional integrated obligation from original media probes. **E** in non-success rows is the exact hook primary historically, corresponding to identical native/test-anchored primary after real early/late SQL in the new primitive. No row contains ambient K.

| Original dataset | Original mechanism / required outcome | S2 equivalent / caller-root disposition | Exact E / model state / bytes | Future executable regression |
|---|---|---|---|---|
| course-success | Normal delete; Course and history missing, idle | Finite C delete/receipt commits A; B1/B2 pending; compose provisional | No E; exists=false only confirmed; H retained until certificate | Real Course delete plus compose commit/rollback and success-finalizer traps |
| course-owned-failure | deleting throws after sentinel SQL; owned rollback; Course/history intact, idle | Early C DML fault; A rollback or caller operation rollback restores C, leaves parent B | identical E; restored exists=true/confirmed original; H exact | Early SQL failure plus independent full C snapshot/B observer |
| course-fresh-root | hook rolls A, begins B, inserts S and throws; B level1 survives | Transition outside action; fresh C compose context, caller rollback operation only; B caller finishes | identical E; invalidated then restored C; H exact | Same-session new-root sentinel remains pending before caller choice |
| course-native-generation | direct PDO rollback/begin with same pointer, S survives | Expire old context outside interval; fresh C context; no pointer/depth oracle | identical E; provisional/RequiresReload until caller restore; H exact | Same pointer new root; both B dispositions, zero stale cleanup |
| course-different-pdo | hook replaces with other DB PDO, B/S survives; original Course/history intact | Private C A cannot replace; explicit correct-DB compose or wrong-DB pre-SQL reject, protect both sessions | identical fault E; no false replacement hydration; H exact | Correct-DB replacement plus different-DB B and wrong-context zero SQL |
| course-foreign-child | retire A; B plus child C at level2; S remains | Caller creates root/child and operation scope; C plan child no lifecycle; caller restores only operation | identical E; restored/invalidated C; H exact | Native parent/child scope identities and S active through child throw |
| course-owned-child | nested child under owned root; throw; owned descendants rollback, idle | Standalone full C failure rollback; separate enrolled parent child-failure lane | identical E; original exists=true only confirmed; H exact | Real intermediate SQL + complete root restore + parent continuation |
| course-deleted-failure | deleted hook after actual deletion/history SQL throws; both restored | Real late C SQL/inert-primary fault after full delete; restore all or conservative ambiguity | identical E; restored exists=true/RequiresReload; H exact | Late-delete/pivot/ref/receipt/outbox fault and R secondary |
| blog-success | Normal Blog/history delete, idle | Finite P atomic delete; unrelated Courses survive; B1/B2 pending, compose provisional | No E; confirmed exists=false; H deferred | Independent Blog success/compose/foreign success traps |
| blog-owned-failure | deleting sentinel/throw; owned rollback restores Blog/history | Early P SQL fault; A or caller operation restore; no unrelated disposition | identical E; restored exists=true; H exact | Independent full P snapshot, real early SQL and B invisibility |
| blog-fresh-root | framework retires A, starts B/S, throw; level1 survives | Outside transition and fresh P compose scope; caller alone ends B | identical E; P invalidated/restored after caller scope; H exact | Blog fresh-root pending S and both caller choices |
| blog-native-generation | same PDO fresh native root; logical equality insufficient | Outside transition expires P context; fresh one-use capability | identical E; RequiresReload/provisional pending; H exact | Same-pointer Blog replacement with native activity/observer |
| blog-different-pdo | other DB PDO B/S survives; original Blog/history intact | Private P A not replaceable; right-DB compose/other-DB B/wrong-context rejection | identical E on real fault; no ambient-default refresh; H exact | Independent DB/pointer mismatch and zero child lifecycle |
| blog-foreign-child | B then child level2 after A rollback; S survives | Caller root/child/operation scope; P child DML only, restore operation | identical E; restored P after caller scope; H exact | B/C sentinel and operation savepoint native checks |
| blog-owned-child | owned child throws, rollback restores Blog/history and removes S | Full P owned rollback and explicit parent-continuation lane | identical E; exists=true confirmed or uncertain reload; H exact | Real child SQL/parent continuation, no partial receipt/outbox |
| blog-deleted-failure | actual Blog/history deletion then throw; restore both | Late P fault after actual delete/ref/pivot SQL; A-only/caller scope restore | identical E; restored exists=true/RequiresReload; H exact | Independent late Blog snapshot plus cleanup R/B traps |

For every row install real model/query/transaction/container/report/warning traps (both commit-B and rollback-B) with positive entry controls. Record native SQL, complete snapshots, primary identity and all hashes; zero trap entry in protected execution is a mechanism replacement, not a substitute for failure/atomicity assertions. Each matrix row also requires GC-disabled entry/exit and active-fatal lease coverage. Success cannot silently finalize B either.

## 24. Twelve-case G03 matrix

Derived directly from `nativeTransitions()` and `test_native_transitions_preserve_bytes_and_the_primary_throwable`. All rows assert original LogicException E identity, H immediately after transition and after caller completion. Only boundary=commit makes original Testimonial durable; all other final original reads are false. Externally completed rollback/unknown state conservatively retains H in the original tests. No row has ambient K or forces fatal shutdown.

| Original transition | Original mechanism / hard outcome | S2 equivalent and disposition | Future executable regression |
|---|---|---|---|
| commit | created hook native commits, then E; durable row/H survive | A confirmed/resolved receipt; later exact E cannot compensate; B untouched | Real committed receipt + exact E/no byte deletion |
| rollback | hook native rolls back then E; no row, H retained without owned proof | Confirmed owned failure or outside caller rollback; no inferred retrospective authority; eventual qualified orphan | Exact E/hash before recovery; confirmed rollback versus external uncertainty |
| commit-disconnect | commit then manager retirement; durable row/H, raw PDO null | No native reconnect; lost acknowledgement resolves matching receipt, H survives | Original exact reconnect corruption control retained; native disconnect after commit |
| rollback-disconnect | native rollback/disconnect; no row, H retained | Exact E + conservative disposition/receipt; collector only qualified certificate | Rollback loss/R, statement/PDO close, no false byte compensation |
| active-disconnect | disconnect while original PDO active; no durable row; caller old session cleanup | A disposal/native teardown without B authority; local disposal not proof server ended | Active native resource loss + no successor login, exact E/H |
| commit-reconnect-foreign | committed row; reconnect creates B/S active; E leaves B | No A reconnect; caller constructs separate fresh B outside and explicit context | Durable row/H plus independent pending S before/after A fault |
| rollback-reconnect-foreign | old rollback; replacement B/S active untouched | Outside caller replacement; new context only; no stale rollback | Original row absent/H retained and B pending until caller choice |
| active-reconnect-foreign | old active PDO retired externally; old rolled back; new B/S survives | Keep old/new authority separate; no owner rescue/reconnect or inference | Both sessions observed; old terminal qualification plus B active |
| commit-same-pdo-fresh | native commit/new root same pointer; B/S survives; original durable | Outside transition expires capability; fresh DML-only context, no generation guess | Same pointer, S independently invisible, durable old row/H |
| rollback-same-pdo-fresh | native rollback/new root same pointer; B/S survives | Fresh caller capability; child never finishes root | No old row; H retained; pending B/root remains caller-owned |
| commit-replaced-pdo | commit then setPdo from replacement connection; B/S survives | Private A cannot setPdo; explicit qualified replacement compose outside | Original row/H durable, replacement B native/pending untouched |
| rollback-replaced-pdo | rollback then replacement B/S; E cannot roll new root | Correct-DB replacement context or pre-SQL reject; wrong DB independent B | No original row/H unchanged, both B caller dispositions |

The exact G03 gate also asserts bytes/durable path immediately after reconnect and zero retired pending records, then verifies durable row/hash after replacement caller rollback. Replacement may remove the old bookkeeping mechanism but must retain stronger independent receipt/row/hash/pending-B observations, not merely a successful response.

## 25. Nested / reference families

| Independently inspected historical family | Required S2 and future regression |
|---|---|
| Ordinary owned root/child rollback and commit | Full row/ref/receipt/outbox atomicity; hashes safe before disposition; true managed orphan eventually collectible. Clean negative must not become never-delete |
| Disconnect-retirement callback throw | Already durable row/H survive; exact callback E in historical lane; new native fault E and secondary cleanup do not delete |
| Complete nested retiring batch / later reference then throw | Whole batch safe before any destructive effect; both first/last hashes preserved before caller root completes, exact primary and later durable reference |
| Missing original scope / recreated public savepoint | No public name/depth inference of ownership; conservative H; caller alone controls scope |
| Intact original scope despite public name reuse | Caller operation scope restores only selected child; parent/sibling survives; whole new native regression uses actual native scope |
| Copied surviving sibling callback / detached batch | No cross-sibling destruction; receipt/document identity prevents replay; surviving H and row remain |
| Begin listener child before refreshed parent marker | Earlier child result protected across later staged/private or pending failure; parent continuation/revert as original cases require |
| Begin listener early owner direct/rich reference | Pending/durable owner reference remains protected; parser/document admission or literal LegacyRetained protects exact H |
| MySQL public fallback/recreated markers | Unknown proof cannot delete H even if row rolls back; no recreated-marker authority or new PFS dependency |
| First original-scope error; failed public fallback | Exact first E survives later fallback/R; no swallowed error or replaced diagnostic |
| Independent peer direct/rich reference | Owned rollback cannot destroy peer-referenced H; peer pins/namespace contract covers unopened and pending peers |
| Clean nested batch / surviving staged sibling | Selected child retirement only; sibling row/H preserved; no duplicate effects; eventual clean orphan positive control |
| RV17 immediate and balanced destructor | Returned-object origin stays in scope; original fixture retained; new non-entry trap plus late/balanced SQL and explicit caller child tests |
| Query/default/last-rich-query/PDO drift | Native pinned session and complete writer/consumer inventory; no default drift/reference scan unlink authority; real independent peer/rich hashes |

Nested immediate hash checks are required in addition to final state. Callback count/order remains historical evidence; future outbox operation identity, reference durability and no repeated destructive operation are the corresponding mechanism checks. Model-state refresh cannot erase E or claim a rollback not positively confirmed.

## 26. Nine-case RV29 L / M matrix

Directly derived from `rollbackBatches()` and the body: later callbacks run in the retiring nested/root batch; peer cases begin with a committed peer reference, pending-peer hides it in a pending update; arbitrary-no-reference still retains due opaque callback risk. The original `paths` array includes First and optional Additional, while Last triggers the later registration. Frozen acceptance adds the immediate before-root-completion hash on reference-then-throw. **L** preserves literal/raw legacy compatibility; **M** admits new managed reference/document/hold authority. None contains ambient K. Both lanes are required for each of the nine identities.

| Dataset | Original assertion/mechanism | L literal compatibility regression | M managed regression |
|---|---|---|---|
| exact-direct | Later callback writes survivor.photo=first; exact H and durable survivor | Raw survivor reference, LegacyRetained H before/after caller commit | Gateway same-session survivor document/primary/ref pins; no early deletion |
| rich-settings | Later callback writes img in settings, exact rich string and H | Raw settings HTML remains legitimate; exact legacy hash | Canonical complete settings document manifest/admission; rendered URL protected |
| two-later-callbacks | First no-ref callback then later ref; exact order and single replay | First does not authorize compensation; H survives later raw reference | Later admission authoritative; no first-job deletion certificate; exact operation identity |
| multiple-uploads | First/Additional paths; later first reference; every original H survives | All opaque batch assets retained, including nonreferenced sibling during uncertainty | Referenced first pinned; other genuine orphan only after completed certified eligibility/grace |
| peer-reference | Independent peer committed reference; main rollback must preserve H | Legacy peer exact path/H even if peer handle later closes | Distinct namespace or durable shared-registry peer pin before peer publication |
| pending-peer | Peer pending null hides committed first; rollback reveals original ref | Before peer/caller completion H preserved; committed ref survives peer rollback | Existing peer pin cannot be dropped on pending detach; terminal detach proof required |
| root-equivalent | Root rollback runs later survivor write; first ref/H durable, idle | Complete root batch retention, raw survivor hash | New safe independent writer admission with no child finishing caller; refs/outbox atomic |
| reference-then-throw | Ref written then primary throws; exact E; H before root commit and after | Exact primary identity and immediate H, eventual durable raw ref | Same-session admitted document/ref survives caller commit; no reporting finalizer/early GC |
| arbitrary-no-reference | Opaque callback adds no ref; H nevertheless retained historically | Literal batch uncertainty never licenses deletion; original retained exact H | Known supported plan with zero admitted refs eventually yields genuine-orphan certificate; keep H before disposition/grace |

Keep separate root control, clean nested negative, two-callback ordering, survivor staged sibling, direct/FAQ/settings rich sharing and pending-file-peer controls. M's eventual orphan deletion is a positive functionality requirement; L's continued raw compatibility requires conservative legacy retention until qualified closure/import, not unsupported silent deletion. Deferred purge of eligible managed/imported orphans remains available.

## 27. Full functionality

| Product surface | Required preserved behavior |
|---|---|
| Course | Create/update/delete, photo upload/replace/remove, slug/history, publication/featured state, FAQ/blog pivots and derived labels, accepted caller continuation |
| Blog | CRUD/category/course links, scheduled publication, media and history, draft/public staff rules |
| Category / Teacher | CRUD/media, linked Course constraints and derived category/instructor behavior |
| Testimonial / Notice | CRUD/media, associations, activation/scheduling/version/peer deactivation and safe public cache |
| Branding / Media Library | Text/image batches, global replacement, upload/selection/editor integration, truthful protected/eligible remove/delete/purge |
| FAQ / rich content / SEO/settings | Existing safe content, omitted/empty/inactive rules, complete parser/document references, normal metadata/schema/navigation/external URLs |
| Maintenance / baseline / seeds | All maintained direct/bulk/pivot/import writers adapted to full named plans or enrolled compose; dry-run/approval/idempotence and manifest outcomes retained |
| Queue / cache / mail / staff | Existing effective transport/timeout/coverage safeguards; recoverable outbox effects; root-commit cache timing; normal mail/account workflows and policies |

No product behavior is declared unsupported to make S2 pass. Future unrestricted synchronous mutation observers are replaced by explicit extension stages because none is a maintained feature dependency; actual additions must be reviewed, not simply refused as features. Ordinary CMS success is synchronous durable SQL plus usable prepared bytes; no PFS, mandatory daemon/VPS, routine 503, disabled purge or forever orphan retention. Current containment cannot be lifted merely because this design passes.

## 28. Operational tradeoff

Suppressing rich Laravel fatal diagnostics only while a sensitive root exists is a **correctness-preserving exceptional diagnostic tradeoff**, acceptable at design level. Fatal-report callbacks must not choose B disposition. Normal errors after safe disposition and all inactive fatal reporting remain fully observable. The tradeoff must be documented to operators, with stable UUID/durable receipt/outbox recovery, process/server failure signals where qualified and bounded staff-visible reconciliation.

No log is guaranteed during OOM/bailout and correctness must not depend on allocating one. This is not normal observability removal, permanent 503 or permission to strand routine operations. A design that globally disables reporting or regularly suppresses post-disposition errors fails the product/operational contract. Actual observability/recovery behavior and unacceptable fatal frequency remain target qualification questions.

## 29. S1 versus S2 decision

**S1 is not required by the inspected Golden Eye compatibility evidence. S2 is the legitimate product/application safety contract.** The decision follows actual fixture origins, required outputs and maintained call/registration dependencies. It is not a choice made because S1 is difficult. Even an easy S1 mechanism would be additional protection rather than an established product requirement.

The old architecture did promise more; OWN-C proves that promise false, and OWN-D exposed a real registered Laravel path that S2 must address. The new boundary cannot erase those findings: ambient unrelated K remains an S1 counterexample; Laravel fatal reporting remains supported and is corrected structurally through early binding/leases, not excluded. RV17 causal destructors, registered hooks, actual package behavior, caller compose, exact E, receipt and REF remain inside the reviewed obligations. No security-sandbox rhetoric excuses a supported finalizer.

## 30. Mandatory enforcement

Acceptance requires an enforceable implementation contract:

1. Version the supported operation/extension/registration inventory, exact native profile and global-state/lease contract in architecture documentation during separately authorized implementation. This phase adds no extra documentation file.
2. Final finite mutation/observer APIs; scalar command/results; closed prepared templates; private exact PDO/statement; no generic callable/SQL/container/dispatcher/fetch/class override or capability escape. No blind retry/reconnect or PFS fallback.
3. Enumerate and adapt outer model `save/update/delete`, OrFail/quiet/static/builder/bulk, relation create/save/many/pivot/touch, maintenance/import/seed writers. Guard all bypasses before any target/pivot/derived SQL; normal functions receive plans rather than feature denial.
4. Source/static CI checks over maintained code and lock/provider/config changes detect destructor/shutdown/GC/Fiber/error-handler additions, protected raw writers, callback/container/logger entry and mutation interface escapes. Every changed registration/lifetime gets mandatory code review; baseline inventory hashes are release artifacts.
5. Supported destructors/finalizers cannot finalize unrelated roots or create untracked refs. No dynamic callback admission based merely on green tests; review authority and complete acquisition/release graph. Required unsafe extension means redesign/reopen, not post-hoc removal from support.
6. Direct pre-bootstrap HandleExceptions binding, preloaded scalar lease, exactly one intended registration in HTTP/console/worker. Assert source/version signature on upgrade. Prohibit late builder/provider/exception-handler substitution as sufficient integration.
7. Explicit outer root leases before begin, nested interval accounting, no destructor cleanup, no child clearing caller lease. Fail-stop leaked worker state; no auto-reset while live authority exists.
8. GC flag/null warning handler/mask discipline on every catchable exit; no explicit collection inside; old-handler stack lifetime and E/R/trace/alias audit; effective exception_ignore_args and no-reconnect client checks. Caller retains B's last reference.
9. Trusted outer catchable-error/model/cache/response adapters defer hook-bearing settlement until safe root boundary and preserve provisional/RequiresReload model semantics. Fatal-active never invokes observer/report/render; inactive positive control proves observability.
10. Executable PHPUnit historical equivalents: all sixteen RV30, twelve G03 plus nested/reference/RV17, all eighteen RV29 L/M controls, same/different-DB B, real native early/late/commit/rollback/observer faults, exact E, full snapshots/hashes, positive trap controls, GC/lease/fatal timing and actual registrar inventory. Old files remain unchanged historical evidence; new tests cannot use blanket skip/mock-before-SQL as outcome proof.
11. Build/runtime qualification must reject unreviewed auto-prepend/injection/optional fatal handler graph and prove actual web/CLI behavior. REF collector cannot activate before complete writer/consumer/hold/receipt/schema and filesystem/restore qualification.

These checks are mandatory future authorization/acceptance gates. Private interfaces/source checks are not a sandbox against reflection or privileged SQL; they are enforceable boundaries for supported maintained PHP. A discovered supported counterexample fails acceptance immediately.

## 31. Runtime-unproven gates

Actual Hostinger web/CLI PHP patch/build; actual PDO client/no-reconnect behavior; TLS/transport/warnings/native prepare fallback; GC flag/buffer/Fiber/destructor timing; genuine fatal/OOM/time-limit/registration behavior; PDO statements/aliases/free/teardown; effective exception_ignore_args; provider/logging/session/APM/output graph all remain unproved.

So do actual MariaDB/InnoDB SQL/schema/FKs/triggers/isolation/constraints, exact receipts/duplicate concurrency/qualified absence, REF canonical parser/documents/heads/holds/certificates, private filesystem sealing/serving/unlink ownership, physical orphan recovery, queue/cache/mail/cron timeout/coverage, migration/backfill/cutover, matched backup/restore/old-worker retirement, limits/performance and staff reconciliation latency. No target acceptance, runtime P0/P1 closure, production access or GE-0V follows from this report.

## 32. P0 / P1 / P2

| Priority / issue | Independent disposition |
|---|---|
| P0 OWN-C universal ambient K | Valid S1 failure preserved. S1 not historical product contract; S2 accepted with bounded GC and supported finalizer enforcement. No runtime closure claimed |
| P0 OWN-D real Laravel fatal entry | Structurally addressed by pre-bootstrap substitution and whole-root leases; forced fatal/source-order/active-inactive runtime proof required before implementation acceptance |
| P0 supported-finalizer counterexample | None established in inspected proposed graph. If found, exact supported path must fail; no shrinking support |
| P0 REF integration | Existing design intact; any missed supported writer/consumer/untracked shutdown reference reopens it before destructive collector |
| P1 OWN-A/B | Corrected native design bypasses stock lost-connection/detector/container paths; actual exact E/no retry/no reconnect remains implementation proof |
| P1 leases / outer adapters / last references | Mandatory complete caller coverage, error catch boundary, model/relation/bulk adapters, handler/E/R/statement/PDO graph; not optional optimization |
| P1 receipt / qualified absence | Stable claim-first binding, atomic complete result/outbox, no replay on ambiguity, positive receipt and authoritative terminal absence gates remain |
| P2 diagnostics / target / performance | Exceptional active fatal reporting tradeoff accepted; ordinary observability/recovery and actual target limits/transport/cron/storage/backup/performance unqualified |

No new source-supported counterexample meeting the user's §34 failure rule was identified; consequently no correction is implemented or minimum repair invented. The binding timing distinction is an enforcement requirement consistent with the candidate's direct-created-Application integration, not a repair to its rejected late-provider alternatives.

## 33. Preservation

Initial reviewer SHA-256 capture: **674 existing Git-listed tracked/untracked nonignored paths**, exact frozen HEAD, empty tracked/staged diffs. Supplementary capture: **617 ignored vendor/framework and preserved-probe files**, taken before report creation. Original protected manifest verification: **25/25 asset Expected hashes and 18/18 probe/harness Expected hashes match**, zero mismatches. Snapshots were written only to system temporary storage, outside the repository. This is not an exhaustive hash of all ignored storage/node_modules/vendor or a production snapshot.

Final verification must rehash both captured sets, both Expected manifests and exact HEAD; require zero missing/changed originals, empty tracked/staged diffs and sole new nonignored path `GE-FULL-SHARED-HOSTING-OWN01-SUPPORTED-ISOLATION-INDEPENDENT-REVIEW.md`. Programmatic document checks require 35 consecutive sections, all original sixteen RV30/twelve G03/nine RV29 names once in their matrices, both L/M columns, nested/immediate-destructor obligations, consistent table columns and no trailing whitespace/unbalanced fences. Application tests are **NOT RUN**, appropriate to explicitly authorized design-only work; document/preservation checks are not application acceptance.

Completed checks: reviewer rehashed **617/617 supplementary files unchanged**, independently rechecked **25/25 assets and 18/18 probe/harness Expected hashes**, exact HEAD and empty tracked/staged diffs. Document checks passed **35 consecutive sections, sixteen RV30 identities, twelve G03 identities, nine RV29 identities with L/M columns**, consistent tables, balanced fences and no trailing whitespace.

The first reviewer nonignored snapshot was written under default execution's per-call sandbox TEMP and was unavailable in a later sandbox; it is not claimed as a successful reviewer final rehash. The coordinator's separate initial in-memory snapshot supplied an independently performed preservation check: **674/674 original nonignored files unchanged, zero missing/changed, sole added path this report**, exact frozen HEAD and empty staged/tracked diffs; git diff --check passed. This procedural preservation evidence is distinguished from this reviewer's own adjudication and Expected-manifest/vendor checks. Existing CRLF normalization notices on the historical G03 report/favicon are not changed-byte evidence. Public-source HTTPS required authorized read-only escalation after default DNS access failed; no official source was saved into the repository.

No source/test/migration/pre-existing-report/probe/asset changes, commit, push, merge, deploy, production operation or GE-0V occurred. Only this requested report was added. No application test or runtime acceptance result is implied.

## 34. Exact next action

The architecture is accepted **for separately authorized implementation of the complete contract**, not immediate feature restoration or deployment. The next action is obtain that explicit later authorization, then implement finite native owner/observer, complete outer/caller adapters, early fatal binding/leases/GC discipline, receipt/outbox and intact REF protocol with mandatory enforcement/regressions. Keep current containment and frozen baseline until that separately reviewed implementation qualifies. No implementation is started by this review.

If subsequent source/target evidence exposes a supported foreign-finalizing callback, record exact path, why supported, violated invariant, severity and minimum correction boundary and stop acceptance with the mandated open verdict. Reevaluate architecture rather than remove the feature. S1 remains unproved and is not the accepted contract; requiring it later needs a separate product/process/parent-bridge/compose/exact-E review.

## 35. Final verdict

**OWN-01 SUPPORTED-APPLICATION ISOLATION INDEPENDENT DESIGN REVIEW PASSED — FULL SHARED-HOSTING ARCHITECTURE DESIGN ACCEPTED FOR SEPARATELY AUTHORIZED IMPLEMENTATION**

S2 preserves the independently adjudicated historical/product outcomes and includes actual supported framework/package/finalizer behavior. Early Laravel fatal substitution is structurally sound at the installed version, scalar leases can conservatively span owner/observer/caller lifetimes, and finite GC/destructor discipline is coherent for this bounded application contract. Enforcement and all runtime qualification gates remain mandatory. **ABSOLUTE SAME-PROCESS CALLBACK ISOLATION NOT PROVEN.** No application implementation or target safety is certified; no production or GE-0V authorization is granted.
