# Golden Eye — OWN-01 and REF-01 design closure

Date: 2026-10-14, Asia/Katmandu. **DESIGN ONLY.** All interfaces, schema changes, guards, tests and sequences below are specifications for a future implementation, not claims about the frozen application. This report is the only requested new repository artifact.

**Decision:** both design gates can close under the owner's clarified single-institution product contract. This requires the complete exclusive SQL boundary and authoritative content-document protocol specified here. A normal Laravel transaction wrapper plus an asset-ID table would still fail. **Architecture safety is not yet proven.** Fresh independent design review is the next action; implementation is not authorized by this report.

## 1. Baseline

| Item | Frozen fact / boundary |
|---|---|
| HEAD | `25de7cccafc977cc021e1f780c50ec3d0928d2a3` |
| Parent | `731fbfb950812ef0446c96071a5a939bf7e72ab2` |
| Existing architecture input | `GE-FULL-SHARED-HOSTING-ARCHITECTURE-AUDIT.md`, unchanged; SHA-256 `A4441340E51FC677F42C6902CD9D45989255AF47BAD377CD1483D4232EA454D5` |
| Review target | Hostinger Business Web Hosting; ordinary transactional InnoDB and private disk objects; no PFS dependency |
| Program state | Existing containment and accepted Course exception remain exactly as frozen |
| Authority in this phase | Read local source/evidence and create this report only |
| Explicitly excluded actions | Source/test edits, migrations, dependencies, test execution, commit, push, merge, deploy, production access/mutation and GE-0V |

Before report creation, 534 source/input files were hashed: all files under `app`, `bootstrap`, `config`, `database`, `routes`, `tests`, `resources`, root GE reports, AGENTS and Composer/npm manifests. Sorted absolute-path plus SHA-256 aggregate: `8424AB65FBA629EA3AAA2C30A8A11212010F4DC0F2EC295503B5D63A9E77109D`. The final preservation check excludes this new report from that same inventory. Existing untracked reports and artwork are input, not disposable scratch files.

The Laravel best-practices skill at `.cursor/skills/laravel-best-practices/SKILL.md` was applied. Its explicit sub-agent instruction authorized one read-only rule/evidence challenger. Boost documentation tools are not exposed in this session; installed framework source supplies exact current behavior. No source change was made. No invented runtime result is used to close a design gate.

## 2. Architecture input

The complete preceding architecture audit and governing evidence were read in this continuing review, with the read-only challenger checking the original probes and reports. The governing chain includes historical G03 runtime failure/correction, resumed and final runtime qualification, accepted G/Q independent qualification, original frozen RV29/RV30 evidence, containment feasibility/implementation/review, H2 capability denial, and Course selective correction/independent review. The architecture audit's evidence register and call graph remain the broader system inventory; this document adds an exact disposition to its two unresolved gates.

Key local reports are `GE-0-ENGINEERING-HISTORY-CONTEXT.md`, `GE-0G-RESUMED-QUALIFICATION-REPORT.md`, `GE-0G-FINAL-RUNTIME-PARITY-QUALIFICATION-REPORT.md`, `GE-0-GQ-FINAL-INDEPENDENT-QUALIFICATION-REPORT.md`, `GE-0V-HOSTINGER-FEATURE-CONTAINMENT-AUDIT.md`, `GE-0V-HOSTINGER-CONTAINMENT-IMPLEMENTATION-REPORT.md`, `GE-0V-HOSTINGER-CONTAINMENT-INDEPENDENT-REVIEW.md`, `GE-0V-H2-TARGET-CAPABILITY-RESOLUTION-REPORT.md`, `GE-0V-COURSE-FAQ-SELECTIVE-CONTAINMENT-CORRECTION.md` and `GE-0V-COURSE-FAQ-SELECTIVE-CONTAINMENT-INDEPENDENT-REVIEW.md`.

Original independent evidence lives under `C:/Users/acer/.codex/visualizations/2026/10/08/01a11a3f-1680-7cd3-a70c-87ece4d069e6/frozen-acceptance/`. Its `independent/IndependentFrozenAcceptanceTest.php` SHA-256 is `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`; `GE-0-FROZEN-LOCAL-ACCEPTANCE-REPORT.md` retains the failures, fixture corrections and SQLite-only boundary. Repository `tests/Feature/Ge0r313FinalLocalCorrectionTest.php` names all nine RV29 and all sixteen RV30 datasets; `tests/Feature/Ge0gG03ReconnectIntegrityTest.php` preserves the native-transition and nested-reference family. These files are historical input and remain untouched.

G03's original independently durable Testimonial reference lost its bytes after native commit followed by reconnect and logical rollback-manager retirement. Later accepted fixes establish their stated native-runtime scope, not acceptance of this proposal. RV29 demonstrates later callbacks/raw references; RV30 demonstrates foreign-root finalization. The accepted Course correction establishes same-database caller composition, atomic Course/FAQ/history changes, parent-sentinel survival and related derived-label behavior. Those outcomes remain required. Windows FS-01 and unproven EX-01/MV-EX/Saroj causes remain separately bounded; no historical red result is rewritten.

Option B remains: complete private immutable bytes before accepting a business association; stable asset identity; relational admission barriers; reference accounting and durable outbox in the business SQL transaction; deferred physical deletion. This closure adds a closed mutation executor and immutable authoritative content documents. It does not reintroduce compensation, transaction-generation inference, PFS or post-delete reference scanning.

## 3. OWN-01 exact problem

`Connection::transaction()` can catch a callback exception and roll back whichever root currently occupies that Connection. A callback can retire root A, create root B on the same PDO and same logical depth, replace PDO, reconnect, or create foreign child C, then throw. Depth, `inTransaction()`, connection name, current PDO equality or a generic catch do not identify A. Registry/outbox media safety does not repair a rollback of foreign business SQL.

A second failure exists if `deleteOrFail()` wraps the new domain action with inherited Eloquent transaction behavior, or if direct model deletion still enters `parent::delete()` and its `deleting/deleted` callbacks. Those are two mutation implementations with different authority. Closing this gate requires removing callback entry into an exclusively owned root, not estimating which root survives afterward.

The boundary is a capability restriction for reviewed Golden Eye code. PHP is not a security sandbox against malicious installed PHP, reflection, a modified PDO extension, arbitrary signal handlers or privileged database tampering. None is an actual product extension API. Ordinary infrastructure failures still receive errors and conservative media retention.

## 4. Actual hook/API inventory

| Source / API | Actual frozen behavior | Production requirement versus probe |
|---|---|---|
| `app/Providers/AppServiceProvider.php` | Historical-mode custom connection/manager wiring; `TransactionCommitting` safety listener absent in containment | Existing infrastructure mechanism; replace its media authority, preserve outcome |
| `app/Support/UploadTransactionAttempt.php`, `UploadTransactionSafety.php`, custom connection/PDO/manager classes | Transaction begin/commit/rollback listeners, execution tracking, markers, callback batches and safety bookkeeping | Historical implementation mechanisms; no ordinary editorial requirement for native witness |
| `app/Traits/InteractsWithAssets.php` | Persistence closures, rollback byte compensation, after-commit cleanup/cache closures, reference scans | Preserve upload/replace/remove/cache outcomes; eliminate callbacks and file effects in business SQL |
| `app/Traits/HasSlugRedirects.php` on Course/BlogPost | Explicit save/history helpers, model-instance restoration and delete override with owned rollback protection | Slug history, deletion atomicity and model-state behavior are required |
| `app/Traits/HasUniqueSlug.php` | Explicit slug generation/query helpers | Required deterministic slug policy; no registered Eloquent lifecycle callback |
| Six media model classes; FAQ, ServicePillar, SiteSetting | Fillable attributes, casts, relationships and scopes; no registered CMS observers or mutation-event methods | Nine protected CMS families, including SiteSetting, need adapters |
| Course/Blog controllers | Asset persistence closures; slug-aware save/delete; related/pivot SQL; cache callbacks | Required operations; callback calling convention is internal |
| Other CMS controllers, Branding, Media, SEO, FAQ, ServicePillar | Eloquent create/save/update/delete/upsert and bulk SQL; upload/cache helper closures | Required operations, same closed actions |
| Native Eloquent `save`, `delete`, `destroy`, `deleteQuietly`, `deleteOrFail`, `forceDelete`, builder writes | Framework events/wrappers/bypasses exist even without registered application handlers | Must explicitly override/guard mutation surface; ordinary read builders remain usable |
| Maintenance/baseline commands and seeders | Direct model and builder writes, some enclosing DB transactions | Supported internal writers require adapters, not exclusion |
| CMS `deleting/deleted/creating/created/updating/updated/saving/saved` observers | No actual application registration found in app/bootstrap/routes/config | Historical adversarial tests register handlers; not production extension semantics |
| Query listeners with mutation authority | No product `DB::listen` mutation callback found | Intrinsic Laravel query event machinery must still be absent from owner executor |
| `$dispatchesEvents`, protected-model `booted` mutation hooks / `$touches` effects | No required CMS callback behavior found in the inspected model set | Any future addition requires preflight/participant/outbox classification |

Installed Eloquent `Model.php` is decisive: `save()` fires saving/update/create/saved events, `saveOrFail()` adds a transaction wrapper, `delete()` calls deleting, touchOwners, database delete, deleted, and changes `exists`; `destroy()` loops model deletes; `deleteOrFail()` starts an additional wrapper; quiet methods suppress events but do not create the needed gateway; non-SoftDeletes `forceDelete/forceDestroy` delegate deletion. Eloquent builder update/upsert/delete bypass model events. Course and Blog, and the other four media families, do not use SoftDeletes. Contact/JoinNow soft deletion belongs to submissions and has no CMS-media lifecycle authority.

The RV30 hook registers exclusively in tests. The RV29 creating/rollback callbacks likewise are adversarial registration. The G03 transaction-begin and created hooks are probes. Their native transitions are not supported *inside* a new domain action, but the foreign-root, exact-exception, byte, durability and atomicity outcomes they exposed remain mandatory. Sections 11, 24–26 give replacements rather than deleting evidence.

## 5. Supported compatibility contract

Golden Eye supports all current Admin/Staff CMS CRUD, uploads, selection, replacement/removal, Branding, Media Library, FAQs, rich content, metadata, current maintenance commands, production-approved baseline/data commands, model-level mutations and explicit same-database caller composition. Authorization, staff draft restrictions, validation, redirect/history, relationships, dates, scheduled publication, cache invalidation and legitimate purge remain product behavior. No permanent 503 is part of the final design.

The supported write APIs are typed domain commands and the nine model adapters that translate their existing mutation APIs to those commands. Finite batch commands replace existing builder mutation call sites. Query builders remain available for reads. Ad-hoc builder writes on protected models are rejected before SQL with an internal misuse error; actual application bulk functions are adapted, not removed. HTTP users never need to understand this internal distinction.

Direct model methods without a caller context select standalone mode only when there is no known active same-database caller transaction. An active same-database framework/native session without explicit context is rejected before SQL; it does not silently commit independently. Explicit callers use `compose` or attach a one-use opaque context to a model adapter. Different-database callers are left untouched. A same-database root hidden outside the declared caller/context API is not implicitly composed; the caller must identify it.

Changed extension contract: protected CMS write adapters do not dispatch arbitrary synchronous Eloquent or framework mutation callbacks. They do not run parent mutation methods. Native lifecycle mutation from those callbacks is unsupported. Actual business vetoes run as preflight; actual in-transaction effects are fixed SQL participants; recoverable post-commit work is outbox. Runtime hook registration cannot acquire the owner session. Ordinary Eloquent reads and unrelated application's auth/mail/submission behavior need not be rewritten.

This is an explicit compatibility delta, especially for old tests that invoke a controller inside an ambient transaction without passing context. Their frozen implementation tests stay intact; future equivalents supply context and a caller-owned operation savepoint where failed-child atomicity is required. Rejecting a missing context before SQL is an internal API misuse error, not disabling a supported CMS feature.

## 6. Ownership architecture

The following are design interfaces, not proposed source code in this phase.

| Component / method | Input and result | Responsibility / forbidden capability |
|---|---|---|
| `DomainMutation.standalone(command)` | Finite typed command with scalar fields, revision, mutation UUID; immutable result | Preflight; create exclusive owner; dispatch one fixed plan; return only after terminal disposition |
| `DomainMutation.compose(context, command)` | Opaque one-use caller context plus same command | Run SQL plan on caller's exact session; no lifecycle; return provisional result or original Throwable |
| `MutationOwner.execute(plan)` | Reviewed finite operation enum, no callable | Sole lifecycle authority over private standalone session; no dynamic participant resolution |
| `CallerSqlContext.bind(connection)` | Trusted explicit ordinary same-database caller Connection with resolved native PDO and active transaction | Capture exact PDO without lazy reconnect; expose no Connection/PDO methods; expires on return/failure |
| `BoundSqlSession.execute(operation, scalarBindings)` | Closed operation enum; validated scalar DTO bindings | Private prepared statement SQL; returns scalar/immutable row snapshots; no general SQL, identifiers, Builder or callable |
| `ContentReferenceGateway.compile(payload, expectedRevision)` | Pure data, no service hooks | Canonical parsing/preflight outside root; locked admission, document/head/ref/outbox SQL inside root |
| `DeleteCourse`, `DeleteBlog`, other action plans | Persistent key plus revision/policy decisions | Locked-row domain deletes and references; same plan used from every adapter |
| `MutationReceipt.resolve(uuid)` | UUID on a fresh read session after owner disposal | Determine completed/absent/unknown commit, never finish ambient transaction |
| Outbox runner | Durable operation ID and registry namespace only | Independent bounded worker; no serialized model/context/Connection/callback |

**Structural implementation requirements:** final closed executor; private PDO held by the custodian; no public SQL/string/query escape hatch; exact built-in PDO and stock Laravel driver connection types; fixed prepared templates; scalar-only bindings; no object casts, accessors, magic SQL values, destructor-triggered bindings or polymorphic callbacks. Domain participants are a closed reviewed dispatch table, not arbitrary injected invokable classes. An opaque context is not a `Connection` subclass and cannot reveal its session. Ordinary model hydration/serialization is outside the root. No fibers/yields, arbitrary closures, event dispatch, service-container resolution, logging/report hooks, filesystem, cache, notification, HTTP, DDL, transaction-control SQL or stored procedure invocation occurs within the plan.

The custodian may internally use fixed PDO prepared DML for participant execution while the stock Laravel Connection provides standalone lifecycle. Using the usual `Connection::run()` on a borrowed level-zero wrapper is rejected: lost-query reconnect can change the session and exception. The pinned executor never retries/reconnects and throws the original native/participant exception object. This limited internal executor is the necessary architectural exception to normal Eloquent-write convention; prepared templates use parameter binding and a fixed schema map, never user-controlled SQL.

| Role | Begin | Commit | Rollback/savepoint | Reconnect/replace PDO | DML / reference SQL | Bytes/cache effects |
|---|---:|---:|---:|---:|---:|---:|
| Standalone custodian | Own root once | Own root once | Own root only | Never during action | Fixed executor | None |
| Caller | Own root/child | Own root/child | Own root/child | Outside active synchronous action only | Its own SQL plus compose | Outside action |
| Borrowed domain participant | No | No | No | No | Same pinned session | None |
| Content/media participant | No | No | No | No | Same pinned session through custodian | None |
| Upload preparation | Separate reservation owner only | Its own reservation only | Its own reservation only | No business session | Reservation registration | Complete private immutable preparation before business root |
| Collector / outbox owner | Own separate root | Own separate root | Its own root only | Never to rescue active action | Registry/ledger | Bytes only after retirement commit; cache outside SQL |

These restrictions are enforced by API shape plus absence of runtime callback entry and concrete driver construction, then locked down with architecture tests and source analysis. They are not a naming convention or a claim that private PHP is protection against hostile reflection.

## 7. Standalone owner

1. Authorize and validate using existing requests/policies. Compile content AST/scalars, snapshot command UUID, validate current configuration. Prepare and verify uploaded bytes outside the business root. Recheck revisions/eligibility under lock later.
2. Create a fresh nonpersistent exact built-in PDO using approved local database configuration. Construct exact stock `MySqlConnection`/`MariaDbConnection` directly, with the resolved PDO, before beginning. Do not pass through a custom `Connection::resolverFor`, dynamic connector, custom PDOStatement or the frozen upload connection factory. No read replica, persistent PDO, event dispatcher, transaction manager, reconnector, beforeExecuting or beforeStarting callback is installed. It is not registered in the database manager, container or Eloquent resolver.
3. Keep both connection and PDO private to the owner; fixed scalar state survives within the owner, not references to user objects. Connect completely before `beginTransaction`. Starting failure has no child-owned successful root and propagates the original exception.
4. Begin exactly one root; execute reviewed DML: global CMS serialization row if adopted, locked owner rows, deterministic related SQL, admission locks, new document/references/head, typed associations, mutation receipt and outbox. No callback can commit root A or create root B because none is invoked and no participant owns the session.
5. Commit once on that same private connection. A confirmed successful return marks result committed. On ordinary pre-commit failure, roll back only that private root. A secondary rollback failure is diagnostic and cannot replace the caught primary object; the session is disposed. No ambient finalizer runs.
6. On lost/ambiguous commit response, never compensate bytes, replay the action blindly or report false success. Dispose the private session, propagate the original commit Throwable, and resolve the durable UUID receipt on a new read session. Retry only the same command UUID under the receipt/revision protocol. Existing receipt returns its result; absence can retry after qualification of the observation; persistent uncertainty is Attention.
7. Only after terminal/disposal run safe error reporting/result hydration. Successful cache work is already durable outbox. Failures in logger, model refresh, response generation or worker do not roll back committed business SQL.

The private root has no foreign-successor entry route. Owner correctness comes from exclusive reachability and fixed execution, not checking depth afterward. A database-side disconnect/deadlock can abort *its own* root; it cannot install a foreign PDO/root in the hidden connection. Triggers that manipulate business transaction lifecycle or introduce undisclosed media references are not installed by this design. No witness privilege is required.

## 8. Caller-owned composition

Binding requires an explicit trusted ordinary caller connection, exact already-resolved PDO, configured database/namespace match and an active native transaction. `getRawPdo` must contain the concrete supported PDO; a lazy resolver is rejected rather than evaluated. Active-state inspection is only an entry precondition, never ownership proof. The context pins that session for one synchronous operation; no ambient default lookup, lifecycle callback, query listener, SQL reconnect/retry or PDO replacement occurs inside the executor.

The caller begins the root. For Course/FAQ update or any operation whose failure must allow parent continuation, **the caller also begins the per-operation savepoint before compose**, then releases/commits or rolls it back itself outside the child action. Compose does not manage a savepoint. This preserves failed-child SQL atomicity only with the caller's correct rollback; SQL-only composition by itself cannot undo statements if a caller catches an exception and commits them. The supported composition contract requires caller rollback of the operation scope on failure (whole root if no savepoint). Ignoring that responsibility is caller misuse, not a new child finalizer.

Successful compose returns a provisional mutation result; business/ref/receipt/outbox SQL remains invisible to an independent session until caller commit. Caller rollback discards all of it and leaves prepared bytes as safe orphans. Failure throws the identical original object, invalidates the one-use context, performs no commit/rollback/reconnect, and leaves caller scopes available for caller disposition. Caller rollback restores Course/FAQ/history/derived-label/ref/head/outbox SQL while retaining pre-operation parent sentinel. The caller may then continue and commit the parent. Rebind a new context for later work. No context survives a native generation change across calls.

The explicit owner may deliberately commit, roll back, reconnect or replace its session **outside** the synchronous action. A new call must bind a fresh context; the child never attempts to infer continuity from the old one. Different-connection/different-database transactions remain untouched in both success and failure. A worker never borrows an HTTP caller connection. No afterCommit/afterRollback hook is needed to publish or repair mutation SQL.

## 9. Direct model API design

Choose **model adapters delegate to one domain action**, rather than two implementations or blanket refusal of model deletion. Protect the nine CMS families; Course and Blog history helpers use the same command plans. Adapters collect persistent key, plain attribute changes, known relationships and expected revision outside the root; no parent mutation implementation executes inside it.

| API | Exact disposition |
|---|---|
| `$course->delete()`, `$blog->delete()` | Same typed deletion dispatcher; standalone absent known caller, or explicit one-use model context for compose; no `parent::delete()` |
| `deleteOrFail()` | Same action and error behavior; no inherited surrounding `transaction()`; persisted deletion true, unsaved false |
| `Course::destroy(...)`, Blog equivalent | Normalize supported ID/collection inputs, deduplicate, select locked persistent rows in one batch plan; return count actually removed; empty set 0; no per-row second transaction/event dispatch |
| `deleteQuietly()` | Same domain action; quiet does not bypass refs/history/policies/outbox; no extra `withoutEvents` closure needed |
| `forceDelete()`, `forceDestroy()` | For these non-SoftDeletes models, same hard deletion action; cannot bypass domain restrictions |
| Controller destroy / direct service action | Same typed command; controller validates/authenticates, action performs SQL, response follows terminal result |
| `save`, `saveOrFail`, `saveQuietly`, instance `update`, `updateQuietly`, create/updateOrCreate/firstOrCreate model path | Translate supported fields to gateway/action; no parent save event path or extra transaction; fixed adapter handles command-required semantics |
| `fill` / `forceFill` | May change in-memory plain attributes; subsequent save always gateway; forceFill cannot change internal document/admission/asset identity/state fields |
| Builder `update`, `upsert`, `insert`, `insertOrIgnore`, `delete`, `forceDelete`, `increment/decrement`, query `updateOrInsert`, mass variants / toBase bypass | Protected-model mutation builders reject before SQL; existing call sites use named batch actions; direct raw DB escape is outside supported model API and section 19 |
| Missing caller context with active known same-DB transaction | Pre-SQL misuse error, no child mutation; actual callers receive explicit adapters |

Preserve unsaved `delete()` null/no-op and `deleteOrFail()` false semantics. A stale persisted instance is not authoritative: lock its current row, use current image/document/revision, and enforce expected revision before destructive SQL. Repeated committed deletion uses the stored persistent identity to detect already missing and returns no-op; it must not detach media from stale attributes. Pending/invalidated instances require explicit refresh before reuse.

For standalone confirmed success, set `exists=false`, clear loaded relationships and invalidate original persisted snapshot after commit. For ordinary rolled-back failure, preserve/reload the original confirmed snapshot and `exists=true`; a refresh failure cannot replace primary error. For ambiguous commit, mark instance RequiresReload and retain its key; do not claim it exists or does not. For compose success, mark the instance PendingCallerDisposition and prohibit a second mutation until refresh after caller disposition; public return true means the SQL was applied provisionally. For compose failure, invalidate/reload only after caller rollback, preserving original exception. No child lifecycle hook restores state behind the caller's back. Response/model hydration must not trigger root callbacks.

Course delete removes slug redirects, Course–FAQ and Course–Blog pivots, applies existing Course-related testimonial/submission disposition, detaches primary and embedded document head, removes appropriate business relations, and writes cleanup/cache intents in the same plan. Blog delete removes its redirects/pivots/head/association. Actual relationship constraints/derived-label policy follow frozen source and accepted Course tests, not invented cascading deletion of unrelated owners. Nonmedia deletion effects remain atomic SQL. Slug update records old history and uniqueness exactly as current business policy; required parent timestamps become explicit SQL where applicable. No relation object method executes inside the plan.

Retry uses command UUID/receipt and fresh locked rows, never stale model state or regenerated upload identity. A batch destroy failure rolls back the batch when standalone or when caller rolls back its operation scope. No destructive byte operation executes through any model API.

Saving an instance confirmed deleted is rejected before SQL; creating a new owner requires a fresh instance/new incarnation through the create action, not resurrecting a retired instance/key/document. `replicate()->save()` can create a new owner only after clearing all internal identity/head/revision fields and admitting its copied content through the normal gateway. Relationship `create/save/createMany` delegates the target model adapter; CMS `push/touch/increment` and quiet variants either map to a finite reviewed batch/timestamp action or reject before SQL. No inherited recursion/touch wrapper may open a second mutation path. These lesser-used framework APIs are not current editorial features, but their mutation escape surface must be guarded.

## 10. Lifecycle/hook policy

| Existing behavior | Placement and preservation |
|---|---|
| Request authorization, Admin/Staff restrictions, status defaults, field validation, CTA normalization, upload shape/size policy | Preflight; pure data decisions; locked recheck of mutable eligibility/uniqueness inside plan |
| Slug computation/history, Course FAQ/blog pivots, instructor/category/course-name derived labels, delete relationship effects | Deterministic SQL participants on explicit session; primary failure rolls back owner scope |
| Notice competing-popup deactivation, display-version/date changes, Blog publication/status changes | Reviewed SQL participants; preserve exact current timing comparisons and business rules |
| Image preparation/verification | Before business SQL; failure cannot mutate business owner; reservation/expiry separate |
| Reference admission/detachment, document swap, vault selection, receipt/outbox insert | Deterministic SQL participants; no filesystem or ambient connection |
| Public cache invalidation / media cleanup considerations | Durable outbox; retryable after commit; no arbitrary closure handed to Laravel transaction manager |
| Old rollback compensation / snapshot callback | Remove mechanism; DB rollback restores SQL; orphan collector eventually cleans bytes; instance state follows section 9 |
| Arbitrary native transaction-changing `deleting/deleted/created`, transaction and query callbacks | Unsupported within CMS write boundary; never dispatch them there; no owner session can be obtained |
| External notifications or future business events | Explicit typed outbox work with no root capability; preflight veto cannot be postponed to post-commit |

The hook policy must be visible to maintainers and enforced by architecture tests: install the old test handlers and verify they are never entered during domain SQL; inspect participant input types and prohibited call sites; reject new callback registration in protected mutation modules during review/build. Runtime arbitrary listener registration elsewhere may exist, but the owner does not dispatch to it. A dispatcher swap/global `Event::fake` cannot enable a hidden owner event. Preflight is also closed reviewed logic, not a generic arbitrary closure API, and may not persist CMS state or manipulate native lifecycle.

A future test failure seam supplies a predetermined Throwable as inert data at a fixed statement boundary in an internal test build; it does not execute arbitrary code or receive the SQL session. Production execution exposes no hook. This allows exact-identity failure tests after actual history/pivot/ref/delete SQL without reopening RV30.

## 11. RV30 case-by-case closure

Two obligations replace each dangerous event test: (A) prove its old handler cannot execute inside the boundary and cannot receive the private session; (B) independently set up the corresponding caller/foreign transaction *outside* the action, run a real SQL plan with fixed failure, and verify pending/durable SQL, original exception identity and owner model/history. Original frozen probes remain historical evidence, not falsely relabeled passing tests against a new API.

Notation: **E** is one preconstructed primary Throwable object, not just its class/message. **R** is the original business row plus history, pivots, primary/document refs and receipt/outbox baseline. **S** is an independent-session sentinel check before and after owner-only completion. For composed failure, only the caller rolls back its explicit operation scope. Both rows of every pair are mandatory; no Course result stands in for Blog.

| Dataset | Old mechanism → new classification / structural reason | Equal-or-stronger future regression; expected DB, transaction, exception |
|---|---|---|
| Course-success | Trait/controller root deletion → reachable one domain plan | Delete with redirect/FAQ/blog/related fixtures and image/rich refs. Row/history/pivots/head gone; unrelated rows intact; detaches/outbox committed; bytes retained pending GC. Private root terminal/idle; true result; no exception. Also compose success stays pending until caller alone commits. |
| Blog-success | Same trait root → reachable one Blog plan | Blog/history/course pivots/head removed, unrelated Course intact, refs/outbox atomic; bytes deferred. Private root idle; true; no exception. Explicit compose commit and rollback variants. |
| Course-owned-failure | deleting hook writes then throws → hook unreachable; fixed early participant failure reachable | Install hook and assert zero invocation. Insert owned test SQL before a fixed E failure in actual Course plan. R unchanged, owned sentinel absent independently, no receipt/outbox drift; private owner idle/disposed; caught object exactly E. |
| Blog-owned-failure | deleting hook write/throw → same closed dispatcher | Zero hook invocation plus actual early Blog SQL failure E. Blog R restored; owned sentinel absent; unrelated SQL intact; owner idle/disposed; identical E. |
| Course-fresh-root | deleting hook rolls A back, begins B at same depth, writes, throws → inside boundary impossible | Separately create ordinary same-PDO newer caller root B with sentinel, bind fresh explicit context and caller operation savepoint; fail Course plan E. Child makes zero lifecycle calls. Caller rolls back its savepoint; R restored; B/sentinel remain pending and invisible to independent PDO, then durable only on caller commit; E unchanged. Missing-context variant fails before SQL and leaves B untouched. |
| Blog-fresh-root | Same A→B transition → no callback entry | Repeat with Blog R, same-PDO B and independent sentinel checks. E identical, foreign root active until caller disposition; operation rollback restores Blog/history/ref SQL only. Assert old hook invocation zero. |
| Course-native-generation | Native rollback+begin on same PDO, old logical depth → no native lifecycle in participants | Externally retire old caller generation then create new root, bind a fresh context, run failed Course plan; child cannot see/use old context (reuse rejected). R restored by caller savepoint; fresh sentinel pending then caller-durable; native root remains active; E unchanged. No generation oracle is used. |
| Blog-native-generation | Same pointer/different generation → same structural exclusion | Repeat independently for Blog; stale context rejected before SQL, new context participates on exact current PDO, no child rollback; Blog R restored by caller scope; E identity and pending/durable sentinel proven. |
| Course-different-pdo | Hook replaces PDO and begins foreign root → hidden standalone PDO inaccessible | Set replacement caller PDO/root externally; bind only the new explicit same-DB context, or keep a different-DB root while standalone action fails. Assert original/replacement pointers and no default drift. R restored by appropriate owner; replacement sentinel stays active/invisible until its caller commits; E unchanged. Old event never runs. |
| Blog-different-pdo | Equivalent replacement attack → same exclusion | Blog plan fixed failure with separate replacement root; pointer, sentinel isolation, Blog/history/ref restoration, owner-only completion and identical E checked independently. Different-DB caller is never borrowed. |
| Course-foreign-child | Hook retires A, creates foreign B then C at level 2 → impossible in action | Externally create B with existing child C/sentinels, caller adds operation savepoint D and binds context; fail Course E. Domain does not begin/release/rollback any scope. Caller rolls back D only; B/C and their SQL remain pending (historical expected level 2), then commit in caller order; R restored; identical E. |
| Blog-foreign-child | Same foreign B/C transition → impossible in action | Repeat B/C/D exercise for Blog. Verify before/after S via independent PDO, unchanged B/C savepoints and pointers, R, zero lifecycle in child, identical E. Old hook zero invocation. |
| Course-owned-child | deleting hook adds genuine owned child and throws → domain-created child no longer supported | Standalone fixed failure after real SQL rolls back its entire private root, R restored, failed SQL absent, idle, E exact. Separately caller owns parent+operation child, E causes caller rollback of child and permits parent-sentinel continuation; child itself never ends parent/child. This preserves the ordinary owned rollback outcome with explicit caller authority. |
| Blog-owned-child | Equivalent nested owned failure → same explicit authority | Both standalone root atomic rollback and composed caller-child rollback variants for Blog. R restored, failed owned SQL absent, parent sentinel pending then durable only caller commit; exact E, no domain lifecycle. |
| Course-deleted-failure | deleted event throws after delete/history SQL → event unreachable, late fixed failure reachable | Zero handler entry; fail E after actual owner/history/pivot/head/ref/delete/receipt/outbox SQL but before commit. Standalone rollback restores ALL R and confirmed instance `exists`; no failed sentinel/outbox; idle; same E. Composed caller rollback restores same SQL and caller refresh restores instance; parent remains active. |
| Blog-deleted-failure | Same late-event failure → same fixed late SQL boundary | Repeat after actual Blog/history/pivot/document/ref/delete SQL. ALL R restored, no durable failed work, instance disposition correct, parent preserved in compose; exact E; old deleted hook never entered. |

For every foreign case, include a success control that leaves the sentinel pending as well: failure-only tests could miss an accidental commit in the success finalizer. Independent readers must use the same real database with separate sessions, not a wrapping test transaction. Native MySQL/MariaDB execution is required later; SQLite behavioral tests alone cannot prove locking or target driver behavior. Foreign-root outcomes are preserved through structural non-entry plus real independent durability checks, not merely a test that asserts a hook did not run.

## 12. OWN-01 decision

**OWN-01 CLOSED AS A DESIGN GATE**, conditional on implementing the exact boundary, not on retaining the current source unchanged.

| Acceptance condition | Concrete closure |
|---|---|
| Every actual entrypoint | Nine model families, controllers, maintenance/seed/batch adapters route to finite command plans; full inventory below |
| Participants lack lifecycle | Private stock owner; opaque caller context; fixed PDO DML executor; no exposed Connection/Builder/callable |
| Direct model APIs | Section 9 gives all variants one action and removes inherited wrappers/bypasses |
| Caller composition | Same actual PDO SQL only; explicit caller savepoint responsibility and original E preserved |
| Foreign roots | No callback can replace hidden owner; borrowed child never finalizes any root; all sixteen RV30 mappings |
| Actual hooks | Authorization/slug/pivots/derived SQL/outbox/cache preserved by placement |
| Extension delta | Arbitrary mutation callbacks unsupported; no ambient no-context child guarantee falsely claimed unchanged |
| Regression preservation | Reachability plus real SQL failure/isolation/instance tests; historical files intact |

A future implementation that uses ordinary `DB::transaction(fn => $model->delete())`, generic persistence closures, a custom resolver-created owner, borrowed `Connection::run` reconnect, or automatic depth-based nested ownership **reopens OWN-01**.

## 13. REF-01 exact problem

An FK asset registry protects admitted rows, not arbitrary URLs in a setting, HTML, metadata or JSON. Eloquent events miss builder SQL; casts miss forceFill/upsert; a post-commit scanner may run after unlink. A raw string reference can become durable during a later rollback callback or in another database. Unknown coverage cannot authorize deletion.

An ID/token plus a signed sidecar alone also fails: an old signed document can be replayed after its reference rows were removed, or a cached verified document can outlive detachment. Even a manifest read in an old repeatable-read snapshot can validate references that have already been collected. Closing REF-01 requires authoritative documents, FK-held admission, current-read rendering/holds and a distinct legacy compatibility lane, not merely extracting images in current controllers.

## 14. Complete media-bearing writer inventory

Inspection covers controllers/requests/models/traits/support, commands, seeders, baseline data, relationships, raw/bulk writes and consumers. The preceding audit has the complete cross-feature call graph; the following is the adaptation checklist for every discovered CMS write family. Numeric identifiers and plain status/order fields still use the action because they can affect visibility, detach relationships or share an owner revision. No field is exempt merely because it is not currently called an image.

### 14.1 Owner fields

| Owner / frozen file | Primary association | Strings/structured fields requiring owner-document coverage |
|---|---|---|
| `app/Models/Course.php` | `photo` | `name`, `badge_text`, `slug`, legacy `category`, `category_slug`, `price`, `duration`, `instructor`, `description`, `course_outline`, `fit_note`, `meta_title`, `meta_description`, `meta_keywords`, `aeo_summary`, `schema_markup`; all persisted text fields, including labels/SEO |
| `app/Models/BlogPost.php` | `image` | `title`, `slug`, `content`, `author`, `category`, all five SEO/AEO/schema fields; scheduled publication data is part of current revision |
| `app/Models/CourseCategory.php` | `image` | `name`, `slug`, `description`, all SEO/AEO/schema fields; Course derived category strings update atomically |
| `app/Models/Teacher.php` | `photo` | `name`, `designation`, `bio`, `facebook_url`, `linkedin_url`, all SEO/AEO/schema fields; Course `instructor` derivative included |
| `app/Models/Testimonial.php` | `photo` | `student_name`, `course_name`, `content`; any persisted SEO/AEO/schema columns from migrations also covered even when absent from model fillable |
| `app/Models/Notice.php` | `image` | `title`, `subtitle`, `badge`, `link`, `button_text`, `display_type`, `trigger_mode`, `excluded_paths`, all SEO/AEO/schema fields; dates/version/eligibility included in revision. Frozen Notice has **subtitle, no content column**; a future content column would join this coverage |
| `app/Models/FAQ.php` (`f_a_q_s`) | None today | `question`, `answer`, all SEO/AEO/schema fields; associated Course pivots and activity/order handled in same action |
| `app/Models/ServicePillar.php` | None today | `title`, `icon`, `slug`, `summary`, `bullets` JSON, `cta_label`, `cta_url`, all SEO/AEO/schema fields |
| `app/Models/SiteSetting.php` | Selected image value where applicable | **Every `value` for every type/key**, including text/html/JSON/unknown historic type; key/type changes also revise content. `type=image` is not a coverage filter |

Plain strings remain ordinary text unless a permitted local media construct is present. They are not coerced into HTML. Gateway recursive/lexical inspection covers known local URLs/tokens even within non-HTML text and nested structured strings; canonical serialization and output escaping retain existing field semantics. Primary images and selected vault identities also appear in the authoritative owner document's render manifest, in addition to normalized primary FKs, so stale primary-image caches cannot bypass document admission.

### 14.2 HTTP and request adapters

| Source path(s) | Frozen writer | Required adapter |
|---|---|---|
| `app/Http/Controllers/Admin/CourseController.php` | store/update, slug-aware save/delete, photo replacement/removal, FAQ and Blog pivots, related JoinNow/Testimonial label updates, toggles/cache | Course create/update/delete/toggle/batch plans; full owner document, typed photo, all relationship SQL, explicit caller context |
| `.../BlogController.php` | store/update/delete, image, slug/history, Course sync, scheduled-publication fields/toggles | Blog plans; content/metadata/image admitted together |
| `.../CourseCategoryController.php` | category CRUD/image and Course category/slug derivatives | Category and derived Course document revisions in one plan |
| `.../TeacherController.php` | teacher CRUD/photo/social URLs and Course instructor derivatives | Teacher and derived Course revisions in one plan |
| `.../TestimonialController.php` | CRUD/photo/content/course-name assignment/toggles | Testimonial plans, course label consistency |
| `.../NoticeController.php` | CRUD/image/CTA, competing popup deactivation bulk SQL, timing/display-version fields | Notice plans; all competing-row updates/revisions under same fixed executor |
| `.../FAQController.php` | question/answer CRUD and Course pivot synchronization | FAQ document/action plus pivot SQL |
| `.../ServicePillarController.php` | summary/bullets/CTA CRUD/toggles | Structured document/action, including nested bullet strings |
| `.../SEOController.php` | SiteSetting upsert/global SEO values and content SEO fields | Settings/SEO batch action; every changed owner document and receipt/outbox |
| `.../BrandingController.php::update` | uploads and SiteSetting upsert across Branding catalogue | One settings batch gateway; no upsert bypass |
| `.../BrandingController.php::storeAsset` | vault upload; old-path replacement updates Settings and six primary model columns | Immutable new identity; enumerate affected owners under lock; preserve the frozen replacement selector: six matching primary slots and Settings whose entire image/path value matches the selected old object. Revise those owner documents + refs + outbox atomically. Embedded rich references outside this selector remain unchanged and continue protecting the old asset; never unlink it merely because all primary slots were replaced |
| `.../BrandingController.php::destroyAsset`, `purgeAssets` | path eligibility, used-file scan, physical deletion | Validated asset/legacy identity -> remove permitted vault hold/request consideration; no immediate unlink; protected/shared refs veto retirement |
| `.../MediaController.php` | editor upload via asset helper | Prepare/register asset; return stable identity/canonical resolver to editor; insert/select through content gateway; durable vault/draft hold covers unsubmitted upload |
| `app/Http/Requests/Admin/{Course,Blog,Category,Teacher,Testimonial,Notice,FAQ,ServicePillar,SEO,Branding}Request.php` | input validation, staff defaults; CTA URL normalization where applicable | Preserve preflight; parse canonical media representations after validation, without durable CMS writes |
| `.../{StoreAsset,DestroyAsset}Request.php`, `CMSRequest.php` | path shapes, upload constraints, authorization/staff defaults | Keep GA-01 before preparation; UUID/known alias shape adapters; null replacement remains legitimate plain upload |

There is no separate generic SettingsController in this checkout. Branding/SEO and SiteSetting's APIs are the settings writers. Requests are not independent SQL writers; they are included because normalization can change the representation the gateway must inspect.

### 14.3 Internal/direct writers

| Source | Actual write surface | Required disposition |
|---|---|---|
| `app/Traits/InteractsWithAssets.php` | path values, persistence callbacks, scanned references, compensation/cleanup | Replace public mutation helpers with preparation/gateway/action adapters; no arbitrary persistence closure or rollback byte hook |
| `app/Traits/HasSlugRedirects.php` | save/update/delete + history and instance callbacks | Delegate same closed actions; history SQL on pinned executor; no parent mutation callbacks |
| `app/Traits/HasUniqueSlug.php` | slug reads/calculation | Fixed map/scalar policy; uniqueness checked under owner locks |
| Direct nine model `create/save/update/delete`, `forceFill()->save`, factories' model save | Model-level writes, including SiteSetting of any type | Same adapters; factories use correct test namespace/context; cannot skip gateway through forceFill |
| Eloquent builder `upsert/update/insert/delete`, raw `DB::table`, connection table writes, bulk status/label mutation | Present in Branding/SEO/Notice/commands/seeders/relationships | Replace actual CMS callers with typed batch plans; guard protected-model builder API; prohibit raw internal CMS table writes outside executor in supported source |
| `app/Console/Commands/ApplyApprovedCourseFaqDeploymentData.php` and `app/Support/ApprovedCourseFaqDeploymentData.php` | Course forceFill/save; FAQ answer normalization/forceFill/create; pivot sync; enclosing transaction | Approved Course/FAQ data plan with explicit caller operation scope, expected snapshot hashes/revisions; no direct model bypass |
| `app/Console/Commands/PublishGoldenEyeContentBaseline.php`, `GoldenEyeContentBaseline.php`, `GoldenEyeArticleBaseline.php` | SiteSetting create, generic model forceFill/save and known legacy article image paths, enclosing transaction | Baseline batch adapters through gateway; imported static paths classified/pinned legacy; preserve guard/approval/hash/audit semantics |
| `app/Console/Commands/NormalizeBrandCopy.php` | Settings.value and generic model content/label updates | Gateway each actual changed owner; dry-run/read options unchanged |
| `app/Console/Commands/NormalizePublicSettings.php` | Settings.value, Notice.button_text, ServicePillar.cta_label | All three owner plans; plain labels still revisioned and inspected |
| `app/Console/Commands/ReconcileTeacherSocialLinks.php` | Teacher facebook/linkedin bulk updates | Teacher batch plan; URL fields considered; no silent builder exception |
| `database/seeders/{Blog,CourseCategory,Course,FAQ,Notice,ServicePillar,SiteSetting,Teacher,Testimonial}Seeder.php` | updateOrCreate, firstOrCreate, model create/update; Teacher also bulk Course label update | Per-owner/batch gateway; retained legacy image fixtures; production seeding guard remains |
| `database/seeders/CourseFaqSeeder.php` | Course/FAQ pivots | Fixed same-session pivot action; no independent content side effects |
| `database/seeders/{Database,LiveSite}Seeder.php`, `Concerns/PreventsProductionBaselineSeeding.php` | orchestration / prevention | Orchestrate adapted writers and preserve refusal rules, not bypass protocol |
| Registry/vault/alias imports and future backfill/repair commands | New design write surface | Closed scoped commands; no direct path reassignment/admission recreation; checkpointed idempotent receipts |

There is no discovered independent import subsystem or CMS media job outside the baseline/deployment/normalization routes above. `AuditCourseFaqReadiness`, `ProductionReadiness` and other inspection commands are reads. Baseline audit-manifest file output is an audit artifact, not a CMS media reference. User/Fortify/staff/provisioning/password writes, Contact/JoinNow/Newsletter submissions, analytics, inquiry mail and submission deletion are not CMS media writers today: their plain input is escaped and does not authorize managed media publication or deletion. Course-derived submission labels still update atomically as current product behavior. If a future consumer turns one of those strings into an image/link/JSON-LD media source, it must be added to the document protocol before managed rendering.

### 14.4 Consumers are part of enforcement

Mandatory adapters include `SiteSetting::getValue` and all settings caches, `PublicAsset`, `SocialImage`, `StructuredData`, `CmsPublicContent`, `CmsContentSanitizer`, `PublicSiteCache`, Blade `@sanitize`, direct `asset(rawPath)` image/link uses, frontend `src/srcset`, public Course/Blog/category/teacher/testimonial/Notice/FAQ/pillar pages, notice-popup payload, SEO/OpenGraph/JSON-LD, admin preview/form reuse and editor insertion. Current PublicAsset's general external-URL acceptance cannot be allowed to treat the application's own managed resolver origin as external. Generic external helpers must first reject/classify the reserved managed origin/namespace. A raw same-origin string cannot borrow publication authority from another owner's valid document.

Every consumer emits managed media only from the owner document/manifest and a current protected admission/hold. No raw-column fallback, stale accessor result or direct Blade asset helper may render managed tokens/URLs. Schema/parser/consumer coverage versions must advance when a new field/renderer is introduced. An architecture test inventory, not a post-delete scanner, verifies these reader and writer adaptations.

## 15. Managed reference representation

Use immutable asset UUIDs and a separate logical managed namespace. `ge-asset:<uuid>` below is a **conceptual internal token**, not a mandated public URL or final route syntax. Actual public URLs later use named routes and the project's resolved base URL. Do not encode writable disk paths in identity. Registry immutable storage key/digest/namespace is not user-editable.

| Representation | Canonical contract |
|---|---|
| Primary image | Nullable normalized `*_asset_id` with RESTRICT FK to asset admission; legacy raw column retained only for migration/projection; token also in owner document's primary slot |
| Vault selection / editor upload | UUID plus authorized draft/vault hold; not arbitrary path; selection validates Ready/namespace/ownership under lock |
| Rich HTML | Canonical AST/serialized sanitized HTML containing stable tokens in permitted URL slots; normalized per-field manifest; no raw managed URL as authoritative persisted content |
| JSON / JSON-LD | Recursively typed canonical tree; stable tokens at permitted media/string positions; deterministic manifest; safe JSON serialization and output escaping |
| Settings / metadata / CTA / plain text | Field-preserving canonical payload; detect/canonicalize local media tokens/known URLs synchronously; all setting types included |
| External URL | Allowed HTTP(S) URL under existing CTA/sanitization policy; no local registry reference; known own-origin media aliases are never misclassified external |
| Legacy path/alias | Exact catalogued object/alias classification; LegacyRetained pin until closure; can render unchanged compatibility URL while safe, then tokenized on supported edit/import |

Add these relational structures to Option B's schema; no migration file is created now:

| Structure | Required columns/constraints and role |
|---|---|
| `cms_content_documents` | Immutable UUID PK; owner_type enum + owner_key + owner incarnation UUID; owner revision; parser/coverage version; canonical payload; payload SHA-256; exact normalized manifest hash; Ready/Retired state; timestamps. Permanent identity/tombstone; no in-place payload mutation |
| `cms_document_admissions` | document_id PK/FK to document registry RESTRICT; only Ready qualified documents have a parent. Remove once to retire; never recreate for an old identity |
| Nine typed owner heads | `current_document_id` FK to document admissions **RESTRICT**, nullable only for LegacyRetained/import compatibility; owner incarnation and revision. Do not use an unvalidated generic polymorphic ref as the sole head barrier |
| `cms_document_holds` | hold UUID/type (`Render`, `Cache`, `Revision`, `Backup`, `Recovery`, `Peer` as qualified), document_id FK to document admissions RESTRICT; holder/namespace/revision, audience (`PublicSnapshot` or authenticated scope), publication-policy decision/version, issuance/expiry or permanent-pin policy; indexes for expiry/admission checks |
| Existing `media_references` extended | immutable document_id FK to document registry, field/slot/token provenance; asset_id RESTRICT FK to asset admission; unique(document, field/slot, asset). Distinct normalized primary/vault/recovery refs also protect asset admission. Ref set equals document manifest before head publication |

Legacy compatibility defaults are exact: owner `current_document_id=NULL`, `owner_incarnation=NULL` and revision `0` on additive cutover. Literal historical SiteSetting inserts containing only key/value/type remain valid in the retained legacy lane. Before publishing any managed head, the gateway allocates/locks a non-null immutable owner incarnation and revision at least 1; document binding and readers require those qualified values. A raw head on an unqualified legacy row cannot be rendered as managed content. Backfill supplies identity only while holding that owner's revision, rather than manufacturing required default identities for old raw writers.

An owner-level document includes all media-bearing text and primary slots required for its rendered snapshot. Typed scalar business columns may remain query indexes/projections, but raw strings are not authoritative for managed rendering. Every change capable of altering rendered content/eligibility revises the document or uses an explicitly consistent render snapshot; no cached primary/SEO/Notice payload bypass. A new owner ID/incarnation allocated inside the plan binds precompiled data before head publication. Reuse of deleted integer IDs cannot attach an old owner's document.

The document's exact token set, payload digest, parser version, owner type/key/incarnation/revision and reference rows are validated. A copied live document head pins its refs conservatively through FK but wrong binding is rejected by readers. Copying a retired document ID fails the admission FK. A signed old payload without a live document admission is invalid. A new empty head cannot fall back to old raw managed URLs. Internal documents/admissions/ref rows are not client-fillable model attributes.

Document row retention is a tombstone, not necessarily retention of every historical payload forever. After admission retirement and hold exhaustion, payload pruning can be separately bounded. The registry identity cannot be reused. Asset rows/immutable key tombstones remain permanent under the previous architecture contract.

## 16. Synchronous reference gateway

The one gateway handles create/edit/delete/batch/import through the fixed command executor. Parsing is deterministic over inert data; admission/SQL decisions are not delegated to arbitrary callbacks.

1. Validate shapes, authorization, field policy, upload constraints and expected revision before SQL or moving valid uploads for an invalid request. Compile submitted field AST/tokens outside the business root. Do not execute HTML, fetch remote resources or trust a client sidecar.
2. Resolve known local forms into candidate asset/legacy identities. Unknown reserved-managed constructs, malformed aliases, unsafe path encodings and unsupported parse ambiguities receive ordinary field validation errors. Legacy uncertainty retains bytes; it cannot produce a destructive certificate.
3. Enter the explicit owner or caller session. Acquire the CMS serialization lock if used, then owners in stable type/key order. Read current row, current document/head/revision and relationship state under lock. Reject stale intent, not blind overwriting of newer references. Partial updates merge the current authoritative document, not stale model strings. Precompiled changed fields plus canonical unchanged document data form one deterministic new payload.
4. Resolve immutable registry rows/aliases on that same actual session; lock candidate asset admission parents in sorted UUID order, verify Ready/coverage/namespace and selection policy. Legacy objects require existing safe retention/pins or qualified import. Missing/Retiring admissions reject before publishing the new head.
5. Insert complete immutable document + admission and its exact manifest `media_references`. Each managed asset FK must succeed. Assert exact parsed manifest equality; no head yet points to an incomplete document. Empty-media documents still have the content admission protocol.
6. Write typed primary FKs and owner scalar projections; switch owner head/revision to the new admission; update pivots/history/related owners with their own documents if changed. Each owner change/ref addition/head is in the SAME actual SQL transaction, not merely same connection name.
7. Detach old owner head/primary associations atomically. Do **not** eagerly remove the old document's media refs: a live cache/revision/render/backup hold may still depend on it. Write document/asset consideration hints and mutation receipt/outbox on the same session. Shared old assets remain protected by other primary/document/vault/pin refs.
8. Standalone owner commits, or composed SQL remains pending. Rollback restores head/content/primary/ref/outbox/receipt SQL. Complete prepared bytes stay private/immutable until the orphan collector qualifies them. Never delete bytes from gateway failure.
9. Post-commit workers act on durable IDs only. Scanner reconciliation may report drift and add conservative pins/Attention; it never makes an unadmitted newly accepted reference safe retroactively and never turns unknown coverage into deletion.

For remove/delete, the same locked-row protocol removes owner heads/primary refs and domain relations, not stale fields. For asset replace, B is complete first, affected current owners are locked/revisioned, B admitted before A is detached, and old documents stay protected until holds retire. A batch inserts all receipts/outbox/reference changes atomically under its owner scope. If caller catches failure, section 8's caller rollback is mandatory.

**Render/cache admission protocol:** a renderer must acquire a fresh short-lived registry read/hold session outside any caller transaction or old repeatable-read snapshot. Using CURRENT locking reads, lock the relevant owner head/incarnation/revision and document admission, verify exact document/manifest/ref state, and insert a durable `Render` hold before committing and emitting the snapshot. If a head changed or admission vanished, reload current document or return a recoverable conflict/error; never render the obsolete document from a stale snapshot. If head/admission retirement wins first, hold insertion fails and nothing stale is emitted. If the hold wins, its RESTRICT FK blocks document retirement.

A cache builder commits a `Cache` hold before publishing the cache entry, binding entry/document/namespace and maximum TTL/stale window. All application cache reads verify the committed hold through a fresh current admission read; an invalid/expired entry reloads, not raw fallback. Edge/static cache delivery, if later added, must have an enforced finite TTL/stale bound fully covered by an already committed hold and retirement grace; no unbounded stale-while-revalidate. Invalidation does not release a hold before a concurrently issued response/previous TTL can expire. Related owner documents such as FAQs receive their own holds for the page snapshot.

Initial design policy: maximum ordinary server public-content cache TTL 300 seconds, no stale service after hold expiry, response Render hold at least 1 hour from publication, retirement grace at least the greatest outstanding render/cache lifetime plus 1 hour. These are conservative configurable lower bounds, not production measurements; any larger configured TTL/stale/download window increases the hold/grace before enabling it. A worker may release expired holds only under this issuance policy. A currently admitted business reference is protected indefinitely regardless of TTL. An indefinitely saved old page after all owner/history/hold refs have been legitimately removed is not a promise to immortalize deleted content; purge may eventually make its old URL unavailable. Browser fetches within the promised render window are covered.

Publication timing is part of the hold protocol: assemble/validate the snapshot, then issue or renew the hold in a fresh CURRENT-read transaction before publication with a 60-second maximum publication delay budget added to the full promised render/cache window. The response/cache entry must not be published after that budget or with less than its full required remaining lifetime; revalidate/renew or reload current content instead. Slow page/cache construction cannot consume the promised one-hour window before first emission. The same rule covers cache TTL/stale allowance and prolonged response construction. No renderer emits a stale snapshot after losing its admission while trying to renew.

Private resolver requests validate the stable asset's committed Ready/admission/publication policy. They cannot publish an unaccepted private upload merely because someone knows its UUID. Raw-string callers do not bypass owner-document provenance when constructing public HTML. File streaming is outside business SQL; hold/grace covers the supported in-flight render/fetch window. Cache/signature verification alone, in a stale snapshot, is expressly insufficient.

Public resolver eligibility is precise: a committed currently eligible published owner/document may authorize its manifested asset, **or a still-valid `PublicSnapshot` render/cache hold may carry that owner's prior verified public decision through the promised response window**. Hold issuance verifies public eligibility under current owner/head locks and records its policy version/audience. Admin-preview, private draft, revision, backup, recovery and ordinary vault holds protect bytes but confer no public access; authenticated preview uses its bound authorization separately. Tests must verify both continued old-public-cache access after head detach and denial for an otherwise identical draft/admin hold. A general “any hold makes public” rule and a “only current head can serve old held public snapshots” rule are both rejected.

## 17. Enforcement model

| Mechanism | Useful guarantee | Limitation / chosen disposition |
|---|---|---|
| Domain repository/actions | One canonical parse/admit/write path | Alone a convention; require model/builder guards and consumer gate |
| Value objects/casts | Safe scalar/token transport and field validation | Eloquent mass SQL bypasses casts; not the barrier |
| Nine model adapters | save/forceFill/save/delete/direct API gateway | Must override OrFail/quiet/static helpers too; no parent event path |
| Protected model mutation builders | Reject ordinary query update/upsert/delete bypass before SQL | `toBase`/raw DB can escape; guarded wrappers and source rules still required |
| Static analysis / architecture tests / code ownership | Ban raw protected table/registry/alias writes outside closed executor; enumerate current callers and new schema/consumers | Build enforcement of supported code; not a database sandbox for malicious PHP |
| Primary/admission FKs | Primary/ref insertion cannot name a retired asset; concurrent FK locks block retirement | Do not parse HTML strings or prevent privileged parent resurrection |
| Document-head/hold FKs | Any active document/head/cache hold protects its media refs; retired-ID replay fails | Internal document/ref tampering with privileged SQL is outside product API |
| Mandatory document renderer + namespace | Raw managed string is not accepted/renderable authority; old content cannot silently piggyback on someone else's publication | Must adapt every consumer; unknown/broken documents fail closed rather than fallback |
| SQL constraints | Namespace, state, unique identities, keys/revisions, slot uniqueness; RESTRICT FKs | Cross-row complete manifest is gateway/reader assertion, not a fake CHECK guarantee |
| Database triggers | Could protect tombstones/limited state transitions if target privileges support | Cannot reliably parse all HTML/JSON/aliases; not required and not proposed; introduces hidden SQL participant audit |
| Stored procedures / restricted database principal | Could restrict registry mutation with qualified privileges | Hostinger capability not proven; unnecessary for clarified supported app contract; do not make restoration depend on them |

Chosen combination is closed application executor/adapters + guarded protected mutation API + enforced build/source inventory + FK admission parents/heads/holds + authoritative managed document consumers + disjoint LegacyRetained lane. This makes every *supported* media reference synchronous, and makes an unadmitted raw managed string incapable of becoming application media authority. It does not promise safety if a privileged operator disables FKs or directly edits internal registry/ref/head payload rows.

Example `SiteSetting::query()->update(['value' => managedURL])`: the protected mutation builder rejects before SQL; existing SEO/Branding bulk code is adapted to the settings batch gateway. Example `SiteSetting->forceFill(...)->save()`: adapter still compiles the new document and admits refs. Example arbitrary `DB::table('site_settings')->update(...)`: forbidden as a supported CMS API and caught in maintained source by static/architecture checks. If an external operator nevertheless changes only raw projection columns, managed readers still use the live authoritative document, or in head-null legacy lane refuse the reserved managed string. No new managed media reference is accepted. Updating `current_document_id` to an old retired ID fails FK; a still-live copied ID creates a conservative head pin but cannot pass owner binding on render.

Fks/guards do not make all arbitrary raw SQL harmless. Mutation of internal reference/admission/doc rows, changing Ready state, modifying immutable payloads, recreating admission parents, disabling constraints or sharing namespace keys through privileged tools is expressly unsupported. If the owner later requires that hostile SQL contract, REF-01 must reopen for a separately qualified database-principal/procedure/trigger boundary. Normal actual maintenance/import paths are fully supported through adapters.

## 18. Rich-content extraction

Parser input is inert strings/scalars/arrays, never executing markup. Freeze a versioned schema map and canonicalization policy; preserve field-specific format and the current safe editorial tags. The current sanitizer allows safe headings/lists/tables/links/images and drops scripts/style/iframes/SVG/math/events; introducing safe srcset support requires an explicit parser/renderer change, not trusting what sanitization dropped.

| Construct | Exact extraction / validation rule |
|---|---|
| HTML `img.src`, permitted media/link URL attributes | Parse with a deterministic HTML parser; inspect URL before safe serialization; local managed becomes token; known legacy becomes catalogued alias/ref/pin; safe external remains external |
| `srcset` | Final managed grammar supports a safe candidate list: parse every URL and width/density descriptor, admit every local candidate; reject invalid/ambiguous list as a field error. Renderer emits only canonical safe candidates. This is explicit qualified support beyond the frozen sanitizer's dropped srcset attribute; old legacy constructs stay conservatively pinned until converted |
| `a.href` and CTA URLs | Classify known navigation routes separately from local media downloads. Media target requires ref; preserve approved external/navigation URLs and PublicCtaContract behavior; javascript/data/unsafe schemes fail/drop under field policy |
| Encoded URLs / HTML entities | Decode exactly according to HTML/URL grammar once to canonical classification; reject ambiguous repeated encodings, encoded separators/NUL/traversal before identity resolution; never arbitrary repeated decode until it looks safe |
| Query / fragment | Asset identity comes from qualified route/known alias base; allow only defined harmless resolver query keys and fragments; legacy known safe variants retain their exact display URL while pinning canonical base. Unknown reserved managed syntax/query produces validation error |
| JSON / JSON-LD / nested metadata | Strict JSON parse within depth/size limits; recursively inspect all scalar string values including arrays/bullets; tokenize actual local media forms; preserve key/type/number semantics; safely serialize. Invalid schema markup follows existing validation policy, never raw script output |
| Plain settings/labels/metadata strings | Inspect recognized local URL/token forms anywhere, including type=text and quoted/embedded text; field remains escaped text unless its existing format is HTML/JSON; sidecar supplied by client is ignored |
| Same-origin absolute / protocol-relative URL | Normalize host/scheme/port against explicit qualified origin/alias allowlist; own managed origin is local, not external. Historical host aliases map to exact catalogued objects; user-provided hostname cannot expand allowlist |
| Relative/root-relative paths | Resolve against documented field/editor base; root-relative, `site/img/...`, approved storage aliases map to one exact catalogued object. Unknown managed relative form rejects; ordinary site navigation remains valid |
| Multiple aliases / repeated same object | Keep per-slot provenance while deduplicating normalized asset set; all aliases identify the same immutable key only if inventory proves it; case/collation ambiguity never guessed |
| Traversal, NUL, backslash, encoded slash/backslash, mixed case ambiguity | Fail before object lookup/file access; no prefix-only authorization. Legacy ambiguous bytes retained/Attention for migration, never certified for deletion |
| CSS `url()`, script-generated images, exotic local encodings, unsupported embeds | Not current safe editorial HTML; reject reserved local media constructs or sanitize with conservative legacy retention. Never pass through as a newly accepted unmanaged local image |

The complete manifest is computed from canonical persisted payload, not only submitted changed fields and not only `<img>`. Sanitization/token conversion and reference extraction use one versioned grammar; reparse canonical output to assert exact set. An allowed stored token outside a normal URL slot still conservatively pins its asset. Limits on nesting/length/candidates yield ordinary validation errors, not permanent feature containment. Unknown *external* content is not fetched or added to local R. No remote downloader is introduced.

For legacy data that cannot be parsed without changing its safe existing display, retain its bytes and legacy rendering under explicit catalogued classification; queue manual/controlled conversion. Do not release the legacy pin based on parser failure. Accepted normal headings, tables, images, links, multilingual text and JSON-LD retain their product uses.

## 19. Raw SQL compatibility

| Class | Guarantee |
|---|---|
| Supported Golden Eye HTTP/model/domain writes | Mandatory gateway, same session refs/head/business/receipt/outbox; all normal product writes covered |
| Actual baseline/import/normalization/seed/bulk writes | Explicit adapters, same protocol; historical legacy strings remain pinned until imported; no exclusion for convenience |
| Ad-hoc external raw writes of historical `/site/img`-style objects | Conservatively safe only within retained legacy catalogue/namespace policy; exact RV29 raw durable references keep bytes without requiring callbacks to enlist |
| Ad-hoc raw managed URL/token written only to old string columns | Unsupported media-authority API; raw strings are not rendered/accepted as managed references, and cannot remove the current authoritative document's refs. Head-null managed raw fallback forbidden |
| Privileged direct edits of documents/registry/admissions/refs, disabling constraints or tombstone recreation | Outside supported product contract; cannot be made safe by application conventions; would require new separate database boundary |

The exact old RV29 hazard is **conservatively non-deletable**: every historical path object under raw compatibility is LegacyRetained before any new destructive GC is enabled; inserting the old raw path directly into text settings, testimonials or a peer DB cannot cause those bytes to be unlinked. The regression must still insert the literal historical raw string through raw SQL, commit it, observe it independently and compare exact SHA-256 after rollback callbacks and GC passes. It is not replaced only by a gateway call.

A second regression repeats the same semantic reference through supported SiteSetting/model/HTML APIs using a new managed identity. It must be synchronously admitted, protected against concurrent GC, visible only after caller commit, and survive reference-then-throw with the caller's defined rollback disposition. A third bypass regression writes an unadmitted new managed string raw and proves it cannot change authoritative document/head/R or be emitted by ANY adapted consumer; retired-ID head replay fails FK. This is an explicit changed raw extension contract, not a claim that a magic registry parses arbitrary SQL.

New managed automatic deletion can therefore remain bounded and functional while finite unresolved legacy objects retain safety. If a legacy object is to become deletable, raw path compatibility for *that object/namespace* must first be closed and all supported aliases/peer refs imported into shared authority. A scanner alone cannot prove that an arbitrary future independent raw writer has stopped.

## 20. Legacy policy

Use **LegacyRetained** as a migration state with deletion prohibited. Inventory files, typed columns, every setting type, rich fields/JSON/meta/CTA, static templates/baseline data, aliases, backups, peer ownership and original protected artwork. Record exact key, path aliases, digest, namespace/physical ownership and coverage version; uncertain aliases/peers create durable pins. Existing positively classified safe URLs continue to serve unchanged. No unsafe big-bang migration or editorial outage is required.

Before enabling any new managed collector, install the legacy classifier/catalogue and consumer restrictions. All objects in the historical writable/shared path namespace are retained while that namespace admits arbitrary raw legacy references. Newly discovered compatible legacy files enter retention on discovery and are never treated as managed orphan candidates. Uploads from supported writers then use the disjoint managed namespace; new orphan growth is governed by managed GC.

Backfill in bounded idempotent batches: lock owner and revision; compile current legacy payload; resolve/pin exact aliases; create authoritative document/ref/head and typed identity where applicable; record snapshot hash/receipt; do not delete old bytes; checkpoint. Public legacy renderer is allowed only for positively catalogued retained/static objects. An existing unknown safe local file requires retention/catalogue entry before rendering and stays nondeletable; ambiguous/traversal content is reported for repair without unlink. Inventory/canary parity must establish no lost existing legitimate URL before cutover.

Release a legacy pin only after all known references/aliases are imported, coverage complete, static references migrated or permanently pinned, independent peer/restore ownership resolved, and future raw legacy compatibility for that deletable object is closed. If arbitrary raw compatibility remains promised for an alias namespace, its objects cannot be auto-deleted. Eligible proven legacy groups can be imported into managed authority with redirects/alias resolution and follow the same admission/grace/Retiring certificate. The unresolved finite remainder may stay retained; this is not a permanent never-delete rule for new assets or proven eligible old ones.

Purge remains functional: report protected/unknown versus eligible objects; remove actual permitted vault pins and consider retirement for eligible managed/qualified legacy-imported objects. Do not claim successful byte deletion for retained uncertain files. Shared/protected/stock assets remain guarded as existing product policy. A normal protection/conflict notice is distinct from a disabled CRUD route.

## 21. Namespace policy

One logical production namespace maps to one immutable registry and private root. New managed keys never occupy ambiguous public legacy `/site/img/...` locations, never reuse a legacy filename and never overwrite another identity. Store UUID/key/digest independently from serving URL; public resolver is a named route chosen during implementation with actual project URL resolution. No URL is mandated or claimed verified here.

Managed token and resolver grammar is reserved across all fields and consumers. Same-origin absolute, relative and permitted query/fragment forms resolve the same immutable identity. General PublicAsset/asset/URL helpers must classify reserved grammar before generic external acceptance. A head-null legacy reader cannot render that grammar. An invalid document cannot fall back to it. A pasted valid resolver URL is converted by supported gateway into token + R in the same transaction. An unknown one returns validation error.

Namespace separation closes the otherwise incompatible requirements of raw historical path support and bounded new GC. Legacy raw references retain legacy bytes; new managed identity becomes durable product media authority only via admissions/documents/typed associations. Knowing a public URL or placing it in an external string does not by itself create an admitted CMS reference. Arbitrary future raw managed-string media support is explicitly not promised. Existing safe external images remain externally managed and do not grant local delete authority.

## 22. Peer ownership

New production managed assets have exactly one authoritative database registry/namespace. Test, staging, previews and other databases receive distinct registry identifiers/private roots, not production delete authority. A test fixture path must not silently point at production bytes. Namespace mismatch rejects admission and collector deletion. Restore/cloning procedures retain old namespace with explicit backup/recovery pins until the authoritative registry/bytes consistency is qualified.

Existing shared legacy bytes remain LegacyRetained/external-pinned until every owning database or external consumer is accounted for, regardless of currently open Connections. A pending peer update hiding a reference is not proof the committed peer reference disappeared; its later rollback must still find original bytes. The collector does not scan merely open peer handles and infer completeness.

If true production multi-database sharing is required, the second database must obtain a durable shared-registry pin/admission **before** committing/publishing its local reference. This is a separate protocol, not a cross-DB fake atomic transaction: pre-admit a renewable/permanent peer hold in the authoritative registry; commit peer content; mark confirmed; on uncertain peer commit retain hold; release only after proven peer detach and coverage/grace. Failure may leak a safe pin, never delete durable peer bytes. For rich cached peer documents the registry hold covers exact asset manifest/version. No independent peer may reconstruct/admit a retired identity. Default single-institution design requires no such distributed protocol, and unresolved historical sharing stays retained.

## 23. GC eligibility certificate

Two separate collectors are required because removing an owner head is not evidence that an old document/cache or shared asset is unused.

**Document retirement transaction:** on its own exclusive session, lock document/admission and relevant hold state with CURRENT reads, establish zero typed owner heads and zero unexpired/permanent holds (including render/cache/revision/backup/peer/recovery), and delete its admission parent under RESTRICT FK checks. In that SAME transaction mark document Retired, remove all its media-reference rows and write consideration hints/receipt. Reference rows point to document registry, not the admission parent, so parent deletion is not blocked by its own manifest rows. Until commit, other sessions see prior safety or block; on failure rollback restores admission/R. A concurrent new head/hold either wins first and blocks deletion, or loses admission and fails. No bytes are touched. Permanent document ID tombstone prevents replay; consumer state checks forbid resurrected/invalid documents.

Expired hold rows still have FKs: the collector must first delete only policy-qualified expired holds under those same current locks, then establish zero remaining head/hold rows before admission removal. Never treat a nonexpired/permanent or concurrently renewed hold as expired. Failure of the parent DELETE rolls back hold/reference changes; safe conservatism may delay retirement, but forgotten expired FK rows must not cause permanent managed-document/orphan retention.

**Asset destructive certificate**, evaluated on a collector-owned explicit session:

`correct managed namespace AND immutable identity/key/digest AND Ready AND coverage_complete`

`AND zero typed primary/document/vault/peer refs AND zero permanent/legacy/backup/recovery pins`

`AND no active ingest/use hold AND grace expired under enforced hold/cache policy`

`AND asset admission parent successfully deleted under lock with RESTRICT FK checks`

`AND state Retiring + permanent DeleteBytes operation + mutation receipt COMMITTED`

`AND immutable key/tombstone permanently reserved and never republished/recreated`.

Only after that committed certificate may a worker delete the exact private object for that immutable key. Unknown coverage, unresolved peer, malformed manifest, failed lock/FK delete, ambiguous commit, live cache/revision hold, wrong namespace or missing qualified ownership means **retain / retry / Attention**, never unknown→delete. LegacyRetained does not meet this certificate. A qualified legacy import must first close its raw compatibility/pins and enter the same protocol.

InnoDB FK parent checks provide the decisive race: a pending new R/primary ref holds the asset parent lock; collector blocks or fails. If writer commits, FK reference prevents retirement; if writer rolls back, collector may proceed after grace. If collector removes admission and commits first, a late writer cannot publish a ref/head to the retired object. Explicit admission locks use sorted identities and short SQL-only scopes. Native concurrency/deadlock/lock-timeout tests must qualify this later.

Physical deletion is idempotent and bounded: absent exact key is success; wrong key/digest/namespace is Attention; permission/transient failures retry with durable operation identity. Never restore admission, reuse key, overwrite bytes or erase outbox evidence to retry. Worker crash before/after unlink is recoverable by the same DeleteBytes identity. File effects are not rolled back through a database transaction. Complete uploaded orphans with no accepted refs eventually qualify after ingest holds/grace, so clean negatives do delete; no immediate rollback compensation is retained.

Reconciliation can find unreferenced managed candidates, not confer reference completeness on unclassified objects. Deleted-asset requests get a normal tombstone/unavailable response after legitimate retirement. Backups must retain exact registry/content/bytes recovery references or have a separately tested matched restore protocol before pins expire. Cached old document admission and protected response windows are part of the certificate, not optional optimizations.

## 24. RV29 case-by-case closure

Every dataset below has two mandatory lanes: **L**, reproduce literal old raw legacy strings/callback timing and independently durable SQL; **M**, exercise the supported equivalent with a new managed identity/document through explicit contexts. L retains exact bytes even when no current connection can see the peer. M uses synchronous refs and barriers, not an immediate rollback scanner. Add raw-managed bypass/consumer denial tests from section 19; substituting only M for the original L outcome would be inadequate.

E is the exact original supplied Throwable where the case throws. Hash means full SHA-256, not file existence. No domain action runs arbitrary rollback callbacks; L callbacks belong to the explicit external test caller and receive no private owner capability. Future tests use actual independent durable reads and native FK/locking races.

| RV29 dataset | Historical mechanism → classification | Reference state / byte state / GC eligibility | Primary exception and future regression |
|---|---|---|---|
| exact-direct | Later rollback callback raw-updates survivor Testimonial photo → L retained; supported direct model survivor update → M admitted | L literal path durable, exact bytes retained independent of scan; never GC eligible. M current survivor head/primary/R protects asset; rollback of abandoned upload owner does not remove survivor admission | No primary error in normal case. Record callback ordering, independent survivor ref/hash before/after caller commit and GC; compare raw L and gateway M |
| rich-settings | Callback inserts `<img src="/old-path">` in SiteSetting value, not necessarily type=image → L retained; any-type settings gateway → M admitted | L raw HTML durable and old bytes unchanged. M canonical document token + exact field refs protects asset. A content replacement removing token retires old doc only after holds expire | No E. Test text/html/JSON types, embedded image, aliases and exact durable setting/hash; parser/output equality; GC blocked while document/holds live |
| two-later-callbacks | First callback unrelated, second introduces ref → external ordering retained; domain compensation absent | L both ordering markers and literal survivor ref persist safely. M second supported write admits before return/commit; unrelated first callback grants no deletion authority | No E. Assert `first,reference`, each called once; no file operation between them or on future root; exact hashes and eventual correct GC after true detach |
| multiple-uploads | Two earlier uploads plus later callback points at first; historical whole batch retained both → L both retained; M per-asset admitted/hold state | L each exact original hash retained. M first survivor is protected; additional genuinely unreferenced managed object stays intact at callback boundary/grace, then becomes eligible after orphan hold expiry. Do not delete any batch member before qualification | No E. Verify all hashes before caller completion; survivor independently durable; extra object eventually cleaned without touching survivor; no batch-order dependency |
| peer-reference | Independent DB raw setting points to shared path → L peer/legacy pinned; M sharing requires authoritative peer pin protocol | L peer reference durable even after peer handle purged; bytes intact, GC prohibited. Same-DB M independent session R blocks asset parent deletion; true cross-DB M must obtain shared-registry pin before peer publication | No E. Close peer handle before collector; independent peer durable read/hash; wrong-namespace collector refuses; qualified shared-pin positive/control if feature later required |
| pending-peer | Peer has durable ref but transaction sets it null; main rollback then peer rollback restores original → L pinned; M pending detach retains barrier until commit | L durable underlying ref plus unknown peer ownership prohibits GC even when current peer query says null. M uncommitted detach/parent FK serialization blocks retirement or old committed R remains; peer rollback preserves admission/hash | No E. Test independent observer, pending local null, peer rollback and restored ref/hash; collector concurrently considers object and must not unlink |
| root-equivalent | Entire caller root rolled back; callback raw-writes reference in new root/autocommit scope → L retained; M new explicit context/standalone admission | L fresh raw durable reference keeps exact legacy bytes. M new admission must win before collector; during grace callback boundary bytes remain; retired admission rejects new reference and no false accepted content | No E. Root and nested forms separately; fresh callback-created caller root never finalized by domain; new supported reference/hash independent; no stale context replay |
| reference-then-throw | Callback writes survivor reference then throws E while caller root remains active → L retained; M explicit composed admission plus caller disposition | L raw reference pending then caller durable; exact bytes intact **before caller root completion**, after E and after commit. M pending FK protects asset; caller commit makes R durable, caller rollback discards ref with safe orphan timing | Catch object exactly E. Assert active caller root/parent sentinel, pending/non-durable ref, bytes at throw boundary, then chosen caller commit or rollback; no secondary cleanup/log error replaces E |
| arbitrary-no-reference | Callback executes without creating ref; historical safety retains uncertain batch → L retained; M known no refs with bounded cleanup | L raw-compatible objects retain original hashes. M no head/primary/R/hold after qualified expiry, grace passes, admission removal + Retiring committed, exact eligible objects eventually absent; arbitrary callback never itself licenses unlink | No E. Verify callback once, no immediate deletion, eventual certificate+idempotent deletion for M; no permanent never-delete workaround |

Additional original controls are mandatory:

| Control | New invariant / expected result / future test |
|---|---|
| Clean nested batch compensates paths exactly once | Timing changes to deferred GC only. Caller rolls back its operation savepoint, commits parent; no business/ref/receipt/outbox SQL survives for abandoned uploads; bytes remain during hold/grace, then both qualified managed objects deleted idempotently. Logical DeleteBytes identity unique; repeated worker execution may safely retry an absent key rather than promising one physical syscall forever |
| Surviving staged sibling | Caller parent has accepted sibling R; child rollback removes only child's owner/ref SQL. Parent commit makes sibling durable/hash-correct; orphan child eventually deleted. L old paths retained, M correct per-asset certificate |
| Independent root rollback retention | A caller rollback callback opens fresh root and creates SiteSetting type=text. L literal path/bytes retained; M new explicitly bound reference admission + pending/durable observer checks; no domain-owned finalizer touches fresh root |
| Second callback after first unrelated | Assert both markers and exact order/count; first callback not reference completeness evidence; later reference cannot lose bytes |
| Exact independent reference-then-throw control | Same E object, same SHA-256 before root completion and after caller commit; active original caller scope plus independently invisible pending SQL; no rewriting to a weaker final-only existence assertion |

G03 nested/later-reference controls also close individually:

| Original G03 case | New classification and mandatory equivalent |
|---|---|
| `test_complete_nested_retirement_batch_retains_later_reference_before_callback_throw` | L raw type=text reference to first asset is retained; second batch asset also retained at callback/throw boundary. M settings document admits first, second is orphan after grace. Exact E, callback once, caller native active before commit, independent durable raw/admitted reference and BOTH hashes before/after commit required |
| `parentCompletion`: staged-private-interval | Old begin-listener child cannot run inside hidden owner; reachability test zero dispatch. Explicit caller stages an earlier accepted child in parent, later operation fails E; caller rolls back only later scope, commits parent, earlier doc/R/hash durable; no copied marker/receipt can delete it |
| `parentCompletion`: pending-original-interval | Same non-entry proof plus explicit caller child in rolled-back operation interval. Caller rolls back that interval, parent sentinel remains, child owner/R absent; exact E; safe eventual orphan GC instead of immediate unlink |
| Begin-listener owner reference: direct-reference | Hidden owner has no begin listener. External L direct raw setting before child failure retains bytes; M explicit earlier parent ref admits synchronously and survives later child rollback. Exact E, reference durability and hash through caller commit |
| Begin-listener owner reference: rich-text-reference | Repeat separately with rich HTML setting/document; not just typed photo. Exact E, current manifest/parent refs, independent durable HTML/hash and collector veto |
| Detached/copied surviving sibling compensation | No compensation callback/receipt can acquire deletion authority. L raw-compatible bytes retained; M replay an old consideration/DeleteBytes identifier against a still-admitted sibling and prove parent FK/current certificate prevents retirement; exact E from failed later action and durable sibling/hash |
| Missing original scope / recreated public savepoint | Child issues no scope SQL. An externally recreated marker cannot certify GC; preserve byte at uncertainty boundary and E. Correct caller can manage its scopes; stale context reuse rejected; later qualification independent of marker names |
| Intact original scope / public-name reuse | Caller-owned real operation savepoint rollback restores exact SQL, parent preserved. Media is retained until managed orphan certificate; public/private name reuse conveys no byte authority |
| MySQL fallback with recreated markers | No private/public fallback or compensation receipt exists in new action. Native caller error is preserved; old L bytes retained and M known unreferenced bytes still retained until grace/certificate; no premature unlink under ambiguous scope |
| First private-scope/fallback native Throwable | Inject actual fixed-plan error E plus secondary owner rollback/report error; rethrow E object, preserve bytes and pending foreign sentinel. Caller rollback errors belong to caller; child never manufactures a different reconnect exception |
| Independent peer direct-reference and rich-text-reference | Separate L raw DB refs + permanent legacy/peer pin survive after peer Connection purge; M same registry admitted refs or pre-established cross-DB pin; failure removes local business SQL but never peer-protected bytes |

All of these are future acceptance specifications. No historical test body is deleted, weakened or declared passed by this review. Immediate unreferenced unlink and native-generation/manager internals intentionally change, with the stronger before-completion retention, exact exception, independent durability, explicit authority and eventual qualified cleanup obligations above.

## 25. Combined attacks

The skill-required read-only challenger independently tried to break the proposed boundary. It identified two material traps now resolved in this specification: caller-only SQL does not itself undo partial failure, and a nonlocking old-snapshot manifest check does not protect rendered cached bytes. Explicit caller savepoints and CURRENT-read document holds are mandatory, not later optional fixes.

| Attack | Classification / coherent outcome |
|---|---|
| Callback creates raw legacy ref then replaces transaction | **Structurally prevented** in domain; external caller may run callback outside. **Conservatively retained** L bytes regardless of root/peer scan. M reference through supported API requires fresh explicit context; child never finalizes replacement root |
| Nested callback introduces rich ref then throws | Domain callback unreachable; external supported write **synchronously admitted** on caller session; E exact; pending FK/hold protects before completion, caller decides commit/rollback; L retained |
| Caller root contains pending reference | **Synchronously admitted** ref holds admission through native FK locks; worker on separate session blocks/retries. Child SQL-only; caller rollback removes ref and permits later certificate, commit protects it |
| Different session has durable admitted ref | **Structurally protected** by RESTRICT parent FK; no cache/ref scanner can override it; exact hash remains |
| Stale model old image; locked row newer asset | **Prevented** by locked current owner/head and expected revision. No detach of stale attribute; accepted text-only update preserves current newer primary slot/doc; stale media-change intent conflicts |
| Owner delete removes embedded refs | Delete removes head; document R remains while any holds/other heads exist; document collector atomically retires/removes R later. Shared primary/docs still block asset retirement |
| Owner rollback after head/ref/delete SQL | Same session rollback restores complete head/primary/R/history/pivot/outbox state. In compose caller operation rollback required; no file action during failure |
| Worker runs with unrelated pending HTTP caller work | Worker owns new hidden session and namespace; receives operation ID only; neither commits nor rolls back caller. Pending refs block native certificate |
| Maintenance edits rich text while collector considers A | Command uses same gateway and current owner/revision/admission locks. If writer wins, new R blocks retirement; if collector wins, retired identity rejected and command cannot publish broken new reference; B prepared before replace |
| Same PDO fresh root / native generation change | Hidden owner inaccessible; compose context one-use/no lifecycle; fresh caller root bound outside. Reused context rejects before SQL; never depth ownership |
| Replacement PDO / reconnect | No owner hook/reconnector exposed; compose pins exact already resolved session and never retries/reconnects. Caller replacement outside action needs new context; old/new sentinel state verified |
| Foreign child / genuine owned child / nested savepoint | Domain starts no child. Caller controls operation scope and parent. Foreign child/sentinel untouched; owner standalone rolls its own whole root; compose failure requires caller child rollback |
| Callback commit / rollback / throw | Zero owner callback entry. Real early/late fixed participant errors E preserve atomicity/foreign roots; deterministic veto before SQL; future effects outbox |
| Direct model delete / OrFail / destroy / quiet / force | One adapter dispatcher; no parent event wrapper; actual relationship/ref/head/outbox invariants identical across APIs |
| Different database caller | Never borrowed/finished by default action; explicit mismatch context rejected before SQL; private owner handles its own DB |
| Raw settings / rich HTML / metadata / JSON | Supported **admitted** for every setting type and all fields. Raw L **retained**; raw M projections **prevented from rendering** and cannot detach active document R |
| Query-builder update / upsert | Protected model mass writes reject; actual existing batch functions adapted; maintained raw escape prohibited. Direct external projection SQL does not become managed media authority |
| forceFill | In-memory operation only; save adapter gateway still required; internal head/state/ref fields cannot be client-filled |
| Baseline/import/normalization | Supported adapters/receipts/current revisions; legacy imports pinned; no production guard removal |
| Inactive/legacy alias / same-origin URL / query-fragment / multiple aliases | Inactive current content still holds refs (not filtered by public activity); known aliases normalized/pinned; own origin treated local; unknown/ambiguous reserved forms validation error; L bytes retained |
| Peer DB / pending peer | One managed production registry or pre-admitted shared pin; unresolved legacy peers retained; no open-handle completeness assumption |
| Stale rich edit / malformed manifest | Revision rejects stale edit; exact payload/manifest/parser binding validated. Missing/invalid head never raw-managed fallback; add conservative Attention rather than deletion |
| GC / reference race | Same session native parent locking + RESTRICT insertion/removal; only committed Retiring permits bytes; late ref fails admission rather than durable broken content |
| Signed old document replay after R removed | Signature insufficient; retired document admission missing, head FK fails; reader requires Ready/current hold and owner binding. Permanent ID never reused |
| Old snapshot / cached verified document after detach | CURRENT-read hold committed before emission/publication; FK protects old doc R. Stale snapshot alone prohibited. Expired cache reloads; no unbounded stale delivery |
| Raw head copied from another owner / old owner ID reused | Live copy pins conservatively but incarnation/type/revision binding rejects render; retired copy fails FK; owner incarnation prevents ID reuse |
| PublicAsset treats own resolver as external / direct `asset()` | Reserved namespace classification precedes external pass-through; all emitters use document manifest; architecture consumer tests catch bypass |
| Privileged SQL edits internal R or recreates admission | **Outside supported product contract**, not falsely structurally sandboxed. Would reopen design if required; no discovered current writer relies on this |

No required product attack remains without a specified prevention/admission/retention outcome. Runtime proof remains pending. Complete writer/consumer coverage and qualified driver/FK/hold behavior are implementation acceptance conditions; an omission reopens REF-01 rather than being papered over by a scanner.

## 26. Mechanism-delta ledger

Ledger IDs below are stable future acceptance identifiers. Developers must link actual PHPUnit methods/evidence to these rows and the individually named datasets in sections 11/24 before declaring runtime acceptance. Historical source assertions remain frozen. An obsolete internal assertion means only that its implementation target no longer exists; it never authorizes removing the corresponding outcome test.

| ID / old assertion | Old mechanism | New mechanism | Same or stronger outcome invariant / future test |
|---|---|---|---|
| MD-01 durable referenced PNG survives G03 commit→reconnect | Native-generation/PFS compensation veto | Complete bytes + committed R + no rollback file effects | Independently durable ref/hash before and after disconnect/reconnect/foreign rollback; test G03-commit-reconnect with L and M lanes |
| MD-02 original Throwable identity | Guard/fallback/compensation exception ordering | Fixed executor E, secondary errors after disposition | `caught === E` through early/late SQL, rollback error, logger error, commit ambiguity and caller continuation |
| MD-03 foreign fresh root pending until caller commit | Attempt generation ownership check | No owner callback entry; SQL-only explicit context | Sixteen RV30 datasets section 11, including success-finalizer controls; independent sentinel invisible then durable only caller commit |
| MD-04 normal owner delete failure restores row/history/model | HasSlugRedirects local snapshot + owned rollback | Single domain plan + owner/caller scope + result disposition | Real early/late SQL failure restores all snapshots, instance confirmed/pending states, same-instance refresh/retry |
| MD-05 no survivor reference loses bytes during nested callback batch | Manager examines complete pending/staged batch | No callback unlink; L retention; M admission/holds | Every nine-case RV29 dataset, hash at callback/throw boundary before caller completion and after durability |
| MD-06 clean negative immediate file absence | Synchronous proven-owned compensation | Orphan/grace/admission/Retiring/DeleteBytes | Timing intentionally changes: no surviving SQL, bounded eventual qualified deletion, replay-idempotence; no deletion during unknown/ref window |
| MD-07 whole batch retained if arbitrary callback | Batch conservative veto | L retained; M per-object exact certificate | Multiple-upload/no-reference controls retain hashes initially, live survivor never retires, true M orphan eventually does |
| MD-08 shared peer direct/rich bytes | Scan open peers/pending shadows | One managed authority or explicit durable peer pin; LegacyRetained | Peer handle closed and pending ref hidden, peer rollback restores exact raw/ref/hash; foreign namespace has no delete authority |
| MD-09 private marker/savepoint receipt intact vs recreated | Native marker/receipt probe | Caller-only scopes; no marker-based media authority | Public-name reuse and missing scope cannot license unlink/finalize caller; correct caller rollback restores child SQL and orphan later retires |
| MD-10 copied sibling callback cannot borrow receipt | Callback identity/WeakMap binding | Operation ID + immutable asset certificate, no compensation callback | Replayed stale op cannot retire live sibling; sibling independently durable/hash-correct |
| MD-11 begin listener's earlier child/direct/rich ref survives later failure | Refresh-marker bookkeeping | No listener entry; explicit parent refs/current docs | Both parentCompletion datasets plus direct/rich begin-ref equivalents, exact E and chosen caller outcome |
| MD-12 native generation ID / execution-owner ID changes | Custom PDO/statement witness | Exact stock private/pinned session, no lifecycle participant | Internal ID assertion intentionally obsolete; replaced by zero lifecycle/proxy exposure, exact PDO/sentinel isolation, no custom driver dependency |
| MD-13 rollback-manager WeakMaps/attempts/commitGuards empty | Safety root/attempt/manager cleanup | No such manager authority; finite context/owner disposal | No live standalone root/leaked context after operation, no queued closure; ledger/receipt states consistent, worker leases bounded; caller scopes remain caller-controlled |
| MD-14 old compensation receipt / callback count | Recorded rollback batch proof | No compensation enrollment; fixed SQL + durable operation identity | Zero rollback byte callbacks/domain events; external probe ordering counts retained where relevant; unique operation identity and no future-root destructive replay |
| MD-15 caller Course success/rollback/failure scope | Ordinary nested Laravel child transaction/cache hook | Explicit caller context + caller-owned operation savepoint/outbox | All Course/FAQ/history/related/primary/document snapshots; parent sentinel survives child failure; caller commit/rollback independent; exact E after actual SQL |
| MD-16 stale Course photo changed after preflight | Locked Course row preserves current photo | Locked owner/current document merge/revision | Existing newer B stays primary/document, A and B hashes unchanged on text edit; stale destructive intent conflicts before detachment |
| MD-17 FAQ omission/empty/marker/inactive assignment/FK | Validated arrays + pivot sync | Same validation + fixed pivot action | Omitted preserves, empty/null/unchecked marker clears; assigned inactive retain, unassigned inactive reject; real FK error rolls all SQL back, no weakened constraints |
| MD-18 cache failure after durable commit | afterCommit closure + safe exception handling | Durable versioned invalidation ledger + current document holds | Business/ref/hash remain durable; outstanding keys attempted with retry evidence; cache outage doesn't roll back; programming errors not mislabeled success |
| MD-19 unlink failure after replace | post-commit cleanup | Committed Retiring + idempotent DeleteBytes | B usable/durable, A protected if shared; eligible A retry/Attention, no business rollback or identity resurrection |
| MD-20 GA01 invalid path shape and null replacement | Requests validate before file helper | Intent/ID/alias validation before preparation | Arrays/nested/int/bool/missing invalid DELETE -> 422, exact SQL/hash/source-upload snapshot; null/missing replacement -> legitimate upload |
| MD-21 filename collision/stock asset protection | Exclusive naming + protected-path rules | UUID/key uniqueness + immutable tombstones + static/legacy pins | Forced collision cannot overwrite existing exact bytes; arbitrary static/protected key cannot delete |
| MD-22 multi-Branding late preparation failure | Rollback compensation of earlier moved files | Complete separate reservations, business transaction not begun | All old settings/hashes intact, no B admitted, prior preparations private and eventually reclaimed |
| MD-23 no raw setting/rich content misses image | Direct/rich scanners | All-type canonical owner documents + exact manifest | Every field/format/alias/parser variant, model/forceFill/batch/baseline adapters and raw L retention; retired-doc and raw M bypass render denial |
| MD-24 public/cache document remains usable during detach | Previously implicit cache lifetime | CURRENT-read Render/Cache holds + enforced TTL/grace | Concurrent head swap/document GC/asset GC cannot delete emitted document's assets within lease; expired cache reload; no old-snapshot signature-only pass |
| MD-25 legitimate purge / no perpetual new orphan retention | Eligibility scanner/deletion helpers | Exact managed certificate + bounded worker | Remove permitted holds/ref, expire grace, retire once, delete/retry; shared/protected/unknown veto; new orphan pool converges |

The twelve G03 `nativeTransitions` datasets require individual future entries, not one aggregate “reconnect test”:

| G03 dataset | Old mechanism assertion → new equivalent and required outcome |
|---|---|
| commit | Created callback native commit → callback non-entry; explicit caller commit of admitted business/R, then independent durable ref/hash and no later request compensation |
| rollback | Created callback native rollback → caller externally rolls operation scope; owner/R absent, bytes retained initially then eligible managed orphan cleanup; E exact |
| commit-disconnect | Native durable commit then manager disconnect → committed R/hash remain; disconnect does not authorize any unlink; original E preserved |
| rollback-disconnect | Rollback then disconnect → no business/ref survives, initial bytes intact, managed eventual GC only; no disconnect receipt authority |
| active-disconnect | Active caller loses connection → database chosen outcome resolved conservatively; unknown coverage retains bytes; original E; child no reconnect |
| commit-reconnect-foreign | Commit then reconnect/new foreign root → original accepted ref/hash durable, replacement sentinel pending/untouched until caller disposition; no child lifecycle |
| rollback-reconnect-foreign | Rolled owner interval then new root → old business/R absent, bytes initially retained; new sentinel pending/untouched; E exact; orphan qualified later |
| active-reconnect-foreign | Reconnect with old active root → context expired/rebind outside action; no media inference from flags; foreign root pending; uncertainty retains bytes |
| commit-same-pdo-fresh | Same pointer newer root after commit → original durable R/hash protected; fresh sentinel invisible independently until caller commit; no depth/generation guess |
| rollback-same-pdo-fresh | Same pointer newer root after rollback → original interval absent, bytes initially safe; fresh sentinel untouched; eventual managed orphan only after certificate |
| commit-replaced-pdo | Different pointer after commit → original registry ref/hash durable; replacement root unaffected, E identity; no manager/facade ownership drift |
| rollback-replaced-pdo | Different pointer after rollback → original business absent; bytes initially safe; replacement pending SQL remains; exact E, eventual qualified orphan cleanup |

RV14–RV28 and the broader historical assertions remain mapped rather than being collateral skips:

| Historical family | Old mechanism → new mechanism; required test invariant |
|---|---|
| RV14 rollback-event-created refs | Compensation scan → L retention/M synchronous gateway; ref and hash through callback E and caller commit/rollback |
| RV15 root/nested batches/sequential roots | Manager callback lists → committed R/certificate; multiple assets/order/fresh roots, zero replay of old destructive work |
| RV16 reentrant persistence/ancestor commit | Arbitrary helper closure → no action reentrancy or lifecycle capability; rejection before SQL, explicit caller staged child remains pending |
| RV17 physical commit return/destructor/manager replacement | Native witness → no user objects/closures/event/destructor entry; fixed session and success/failure sentinel tests; owned atomicity still required |
| RV18 prepared native COMMIT/START/active-to-active | Statement parser/generation → closed DML templates cannot issue control SQL; external caller transition before/after action cannot trigger byte deletion |
| RV19 afterCommit callback opens root then throws | Old request compensation → no afterCommit domain callback; typed post-commit work cannot alter private owner; accepted ref durable, external new root/E untouched |
| RV20 throw after native replacement | Owner attempt rollback check → same/different PDO explicit context/non-entry tests; foreign savepoint pending until caller chosen completion |
| RV21 newest-peer callback binding | Dynamic transaction manager binding → receipt/outbox fixed session; B commit cannot publish A pending operation, A rollback removes only its SQL |
| RV22 compound trigger/SQL comment/literal grammar | Witness parser → no lifecycle SQL interface; ordinary unrelated stock PDO SQL/EXPLAIN remains usable, no first-keyword ownership classifier |
| RV23 balanced late child rollback | Owner depth bookkeeping → caller alone controls scopes; exact parent SQL survives, child SQL rollback correct, no domain root finalization |
| RV24 default mutation-owner drift | Registered owner/current-default tracking → immutable explicit session; switch ambient defaults before first/middle/final SQL and prove all business/ref/outbox stays intended DB |
| RV25 native/EXPLAIN/statement classes | Custom PDO statement wrapper → exact stock driver/qualified attributes; no generation API; unsupported borrowed attributes reject before SQL without altering caller |
| RV26 rich-query execution-owner drift | Reference scan execution receipt → fixed registry/current document reads; correct namespace before/through all manifest/hold/GC checks and physical operation |
| RV27 Category replace + caller rollback + peer/shared | Helper compensation → Category/derived Course/doc/primary/ref/outbox action; A/B hashes before disposition; caller restores all state; shared peer pins block old A cleanup |
| RV28 Notice destroy + caller rollback + peer/shared | Helper immediate cleanup → Notice/version/head/ref SQL atomic, caller restore; old image/embedded refs protected by shared docs/peer pins; eligible eventual cleanup |
| Bootstrap ambiguity, listener interfaces/wildcards, failed restoration, cross-route ancestors, multiple independent connections | Dynamic safety enrollment → hidden stock owner and explicit one-use context; no listener access, pre-SQL context validation, sequential disposal, all sentinels isolated |
| Parser-failure revocation / ordinary trigger/EXPLAIN work | Witness parser fallback → no witness parser; content parse errors retain bytes/return validation; unrelated database functionality unaffected; hidden participant templates remain DML only |
| GE-01–13 product/atomicity/protected-media families | Existing models/helpers/scans → fixed actions + documents/admissions/holds/outbox; preserve original feature outcomes and old-file shared/static guards, with only explicitly ledgered timing/API delta |

Future test evidence must identify exact old assertion sites/provider datasets and corresponding new method/observation artifacts. The rows above provide the complete design mapping of affected assertion families; they do not pretend to be a mechanically verified line-by-line assertion rewrite or authorize one now. Every changed assertion at implementation time needs a reviewable ledger entry; unrelated historical assertions remain unchanged. No test deletion or blanket skip is authorized.

## 27. Product functionality matrix

| Product behavior | Final supported action / safety and acceptance |
|---|---|
| Course create/update/delete | Photo/description/outline/fit-note/SEO/FAQ/blog pivots/history/derived labels under action; full media restored after independent implementation acceptance; staff rules unchanged |
| Blog create/update/delete and schedule | Image/rich content/history/relationships/publication timestamp one revision; cron/public visibility/date semantics retained |
| Category create/update/delete | Primary/rich/SEO/derived Course labels one action; shared refs protect bytes |
| Teacher create/update/delete | Photo/bio/social/meta + derived Course instructor labels; current dependency restrictions remain |
| Testimonial create/update/delete | Photo/content/course labels/rating/status; proper shared protection |
| Notice create/update/delete | Image/subtitle/CTA/SEO/schedule/display-version/competing popup updates; exact current expiry/eligibility rule; popup cache held |
| FAQs | Question/answer/rich images/meta CRUD; Course assignment validation/omission/empty/inactive semantics; FAQ not deleted when detached |
| Service pillars | Summary/bullets/icon/CTA/meta CRUD; recursively admitted local references |
| Branding/SEO settings | All keys/types via batch gateway; current dynamic catalogue/constraints/staff policy; global public caches versioned |
| All current uploads | Complete private source verified before business reference; errors preserve old DB/bytes; editor upload receives usable authorized identity/preview |
| Replace / remove primary image | B admitted before A detached; remove nullable primary slot; old shared/document/cache/pin refs protect A; no stale-model detach |
| Media Library | Browse/preview/select authorized Ready identities; upload/draft/vault holds; replace selection-specific or explicit global action; remove/purge requests certificate, not raw unlink |
| Existing-media selection | Existing canonical UUID or known legacy alias resolved/authorized; reference admitted synchronously, no copy/overwrite needed |
| Rich HTML/JSON/JSON-LD/metadata | Safe editorial grammar preserved, token compiler/renderer handles all local sources; external URLs preserved; ordinary validation for unsafe/unknown managed syntax |
| Legacy site URLs | Catalogued LegacyRetained/static aliases continue working; incremental conversion; unknown ownership cannot delete; eligible qualified import supports purge |
| Legitimate deletion/purge | Logical CMS delete works immediately after business commit; physical retirement deferred to exact certificate. Managed orphans/proven obsolete assets eventually deleted; protected/shared uncertainty reported normally |
| Cache invalidation | Durable retryable outbox; versioned holds/safe current-read serving during outages; no transaction callback affects owned SQL |
| Caller-owned Course composition | Explicit context, same actual PDO, caller-owned per-operation savepoint; successful commit/rollback and failed child parent continuation preserved; direct missing-context API delta documented |
| Commands/seed/import | Existing functions adapted; dry-run/production guards/approved plan integrity maintained; no unreviewed raw CMS escape |
| Auth, queues, mail, submissions, analytics | Unrelated product behavior retained; no global new PFS dependency; media worker uses bounded cron/outbox and existing queue safety constraints |

Ordinary validation, conflict, dependency protection, expired reference, transient filesystem/DB errors or unresolved infrastructure do not constitute feature containment. The **final** product target has no permanent CMS/media 503 and no indefinite retention of every new asset. The frozen checkout still has its accepted containment; this design review does not remove it. Feature restoration must await a separately authorized implementation and runtime acceptance.

## 28. Revised implementation scope

This closure increases scope materially beyond “replace the media trait.” It narrows unsupported callback/rawSQL extensions, but adds stronger data and reader authority.

| Area | Delta from prior Option B audit |
|---|---|
| Database triggers/procedures | **None required**; do not depend on unknown Hostinger privileges |
| Core asset tables | Existing proposed registry/admissions/references/operations/receipts/aliases/reservation/pin structures remain; exact final grouping follows prior schema review |
| Additional content structures | **Three** logical tables: immutable document registry, document admissions, document holds; extend media references; **nine** typed owner head/incarnation/revision adapters plus six primary identity slots/settings selection representation |
| Migrations | Additional additive schema + head/FK + backfill/coverage + guarded cutover groups; typically 3–5 content-focused groups beyond core asset schema, not a promise of exactly one migration per table; DDL separate from data/protocol actions |
| Ownership implementation | Closed DomainMutation/MutationOwner/CallerSqlContext/BoundSqlSession, explicit fixed plan dispatch, primary-error/receipt/instance disposition; no generic persistence closures |
| Models/builders | Nine families require direct save/delete/quiet/OrFail/static/bulk compatibility review and guarded mutation builders; Course/Blog history traits adapted, no parallel parent implementation |
| Controllers/requests | All six media resources plus FAQ/ServicePillar/SEO/Branding/Media; existing policy/shape validation retained; all toggles/derived writes covered |
| Commands/seeders | Six actual content-changing command families plus nine owner seeders and pivot/orchestrators; typed bulk adapters, not exemption from gateway |
| Parser work | Versioned field map, safe HTML/complete srcset, JSON/plain text/URL aliases, reserved namespace/relative/query/fragment grammar, canonical manifest + current document reader; no new dependency mandated |
| Consumer work | Every PublicAsset/direct asset/sanitize/structured-data/social/Notice/settings/admin/editor path; current-read render/cache holds; cannot stop at controller changes |
| Additional operational commands | At least scoped inventory/import, coverage/reconciliation, document retirement/hold expiry and managed GC/outbox bounded execution; may share existing command/service shells, no generic base folder required |
| Tests | About 8–12 focused new/adapted PHPUnit classes for owner/model contract, caller composition, writer inventory/parser, document/cache replay, native GC/admission races, legacy/peer, commands/batches and historical delta. Roughly 100–170 purposeful new parameterized cases before counting preserved old suites; final count follows exact assertion ledger, not a calendar estimate |
| Native qualification | Independent real-session MySQL/MariaDB cases; RESTRICT locking, stale-snapshot render hold races, deadlock/timeout/ambiguous commit, stock driver attributes, private streaming/disk durability, restore and bounded cron runtime |

Suggested dependency order for a future approved implementation: finalize independent design review → core immutable storage/admissions/owner skeleton → content documents/parser/gateway/reader holds → nine adapters and actual bulk writers/commands → legacy catalogue and safe incremental import → collectors and concurrency/crash qualification → feature-specific containment retirement after acceptance. No managed destructive collector can precede writer/consumer/legacy-namespace coverage. No source folder or package change is implicitly approved.

The scope includes preservation of current staff abilities, complete business SQL atomicity and exact historical outcomes. Time cannot be estimated responsibly from these design counts; no optimistic deployment calendar is supplied. Runtime resource/quota/DB-schema differences remain separately qualified.

## 29. Remaining risks

**Design gates closed is not runtime safety proven.** These are implementation/qualification obligations, not unresolved choices in the ownership/reference contract:

- Complete source inventory enforcement: missing one raw emitter, maintenance command, bulk path, inherited OrFail wrapper or internal callback would violate the specified contract and reopen the relevant gate. Future added fields/consumers require coverage-version change and tests.
- Qualified exact stock PDO/Connection behavior and borrowed statement/error/prepare attributes. Context binding must reject unsupported attributes before SQL without changing the caller session; no hidden reconnect/lazy resolution. Native version/collation/FK/engine behavior remains measured later.
- HTML/URL canonicalization correctness and stable owner document/incarnation/revision semantics; all reserved forms, malicious encodings, JSON-LD and alias-case ambiguity need purposeful tests. Unknown coverage retains, but a parser/consumer bypass must not be allowed to qualify deletion.
- Current locking reads and FK Render/Cache/Revision holds must precede publication. Ordinary nonlocking snapshot checks or HMACs alone are insufficient. Larger TTL/stale windows/edge caching require longer durable holds before activation.
- Legacy namespace completeness, static/backup/peer ownership and incremental migration parity. A permanently unsupported privileged external raw managed writer is an explicit contract boundary; true independent production consumers require the shared-pin protocol.
- File close/fsync/storage guarantees, private serving/open_basedir, quotas, upload web limits and backup/restore consistency still require STOR-01/target qualification from the prior audit. Complete immutable disk bytes do not create a database/filesystem atomic commit across host disk loss.
- Deadlocks, transaction loss and ambiguous commit require primary-preserving errors, UUID receipt resolution and safe retained bytes; no blind action retry on a new session. Worker retry limits can yield Attention, but legitimate GC must resume after recoverable faults.
- Finite old-content/cache retention and storage overhead must be bounded by actual holds/certificate. Unresolved legacy may remain pinned; new managed orphan/doc pools must converge after legitimate detach/expiry.
- Changed internal APIs (no arbitrary mutation events, no ambient auto-child, guarded mass writers) must be adapted in all actual callers and clearly exposed to maintainers. They cannot become normal user's extra approval step or permanent disabled feature.

No new PHP tests were run in this design-only task and no runtime success is claimed. The historical G03/RV/Course evidence remains evidence of its original implementation and environment only. EX-01/MV-EX/Saroj causes are not solved by this document. No production conditions are inferred from local inspection.

## 30. Exact next action

Request a **fresh independent design review** of this report together with the unchanged full architecture audit and original governing evidence at `25de7cc`. The reviewer must attempt the sixteen RV30 cases, nine RV29 cases, twelve G03 transitions/nested variants and combined cache/document/raw/peer races against the exact specification; verify current product call sites and staff behaviors; adjudicate both gates without relying on this author's verdict.

The review's concrete acceptance checklist is: hidden exact stock owner/no callback entry; fixed SQL-only participant capabilities; explicit caller savepoint failure contract; every direct model/bulk path; all-type/all-field writer and consumer coverage; document head/hold admission and CURRENT render reads; no raw-managed fallback/replay; legacy raw paths/peers conservatively retained; authoritative namespace; exact committed GC certificate; complete mechanism-delta ledger and bounded eventual cleanup.

That review must report any counterexample as OWN-01/REF-01 reopened. Passing design review would authorize only the owner's separately requested next phase; it does not itself authorize writing code or running production actions. Keep the current frozen containment in place. Do not start GE-0V, implementation, migration, deployment or privileged target probing from this report.

Preservation verification for this task must establish unchanged HEAD/staged/tracked state; the same 534-input hash aggregate; unchanged prior audit; the 25 protected assets and 18 probe/harness entries from `storage/app/ge0-gq-final-independent/start-assets.json` and `start-probes.json`; only this requested new report added by this turn. Report checks are read-only document validation, not application acceptance tests.

Completed preservation checks: HEAD remained `25de7cccafc977cc021e1f780c50ec3d0928d2a3`; tracked/staged diffs were empty; all 534 inputs reproduced aggregate `8424AB65FBA629EA3AAA2C30A8A11212010F4DC0F2EC295503B5D63A9E77109D`; prior audit hash matched; all 25 asset hashes and 18 probe/harness hashes matched their original expected values. Read-only report validation found all 31 consecutively numbered sections, all sixteen named RV30 datasets, all nine RV29 datasets and all named G03 transition rows. These checks do not execute or qualify the application.

## 31. Final verdict

**OWN-01 AND REF-01 DESIGN GATES CLOSED — FULL SHARED-HOSTING ARCHITECTURE READY FOR FRESH INDEPENDENT DESIGN REVIEW**

OWN-01 closes through exclusive private stock ownership, no arbitrary callback entry, one direct-model action, and lifecycle-free explicit caller composition with caller-owned operation atomicity. REF-01 closes through canonical managed identities, immutable authoritative owner documents, asset/document FK admissions and publication holds, complete supported writer/consumer gateways, safe legacy/raw namespace separation, shared-authority peer policy and the exact committed retirement certificate.

This is design closure under the expressly clarified product API contract. It is **not** implementation authorization, independent design acceptance, runtime qualification, deployment readiness or proof of storage safety. Full Golden Eye functionality without permanent 503 or PFS remains the required final product. Historical hard outcome assertions remain mandatory through the individually mapped future regressions. `25de7cc` stays frozen.
