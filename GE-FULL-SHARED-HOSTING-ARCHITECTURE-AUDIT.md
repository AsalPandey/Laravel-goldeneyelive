# Golden Eye — full shared-hosting transaction and media architecture audit

Date: 2026-10-14, Asia/Katmandu. **DESIGN ONLY.** This report creates no implementation candidate. Application source, tests, migrations, dependencies, production and Git history are unchanged. No push, merge, deployment, production connection, test execution or GE-0V run is part of this audit.

**Recommendation:** an immutable asset registry, database-enforced attachment admission, transactionally maintained references, a durable outbox, and deferred physical deletion. Validate and seal usable private bytes before accepting a business reference; make post-commit work recoverable without making successful CRUD wait for a daemon.

**Verdict: FULL SHARED-HOSTING ARCHITECTURE DESIGN INCOMPLETE — SAFETY QUESTIONS REMAIN.** The design has a concrete no-PFS route to full functionality, but two compatibility boundaries require resolution before it is implementation-ready: exact foreign-root protection when arbitrary model/framework callbacks retain transaction authority, and complete admission of raw path/rich-text/settings references. These are explained in sections 10, 19, 22 and 32. No hosting impossibility is established. No permanent 503 or reduced feature set is recommended.

## 1. Exact frozen baseline and evidence boundaries

| Item | Verified identity / scope |
|---|---|
| Frozen HEAD | `25de7cccafc977cc021e1f780c50ec3d0928d2a3` |
| Parent | `731fbfb950812ef0446c96071a5a939bf7e72ab2` |
| Accepted verdict | `COURSE FAQ / SELECTIVE COURSE CORRECTION INDEPENDENT REVIEW PASSED — CANDIDATE FROZEN AT 25de7cc` |
| Current accepted correction | Course content/FAQ update, locked current row, ordinary owner transaction, slug/history and derived names, unchanged current photo, readiness checks |
| Starting worktree | No tracked/staged changes; pre-existing untracked historical reports and user images retained |
| Installed framework evidence | Laravel 13.34.0, from lock/installed source; requested runtime PHP 8.4 |
| Audit artifact | Only this requested Markdown report is added |

Source inspection covers all `app`, `routes`, `bootstrap`, `config`, `database` and relevant tests, media consumers and rich-content rendering. Searches distinguish physical file sinks from similarly named database deletions. Source-local file citations below are repository-relative for portability; they identify the exact frozen checkpoint, not a live production checkout.

The governing historical chain includes the original `GE-0G-RUNTIME-PARITY-REPORT.md`, `GE-0G-G03-CORRECTION-REPORT.md`, `GE-0G-RESUMED-QUALIFICATION-REPORT.md`, `GE-0G-FINAL-RUNTIME-PARITY-QUALIFICATION-REPORT.md`, and accepted `GE-0-GQ-FINAL-INDEPENDENT-QUALIFICATION-REPORT.md`; the transaction-witness, conservative-release, feature-containment, containment implementation/review, H2 capability and Course selective-correction/review reports. The original external BigAudit failure analysis and final correction report were examined for the RV failure model. The skill-required read-only rules reviewer additionally read the complete frozen independent acceptance probe and its report under `C:/Users/acer/.codex/visualizations/2026/10/08/01a11a3f-1680-7cd3-a70c-87ece4d069e6/frozen-acceptance/`.

Historical probe identity: `independent/IndependentFrozenAcceptanceTest.php`, expected SHA-256 `E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089`. Historical outcomes are input evidence, **not fresh acceptance of this design**. Earlier stopped/non-green reports stay stopped/non-green; later accepted reports supersede only their stated scopes. No claim that every unrelated GE queue/security report was freshly requalified is made.

The activated `.cursor/skills/laravel-best-practices/SKILL.md` explicitly requires a sub-agent to read its rules; that read-only work and historical challenge did not edit files or execute application tests. Boost `search-docs` is not exposed in this session. No code change requiring that tool was made. Installed Laravel source supplies exact callback/transaction behavior; official documentation was checked for the design assumptions in sections 10, 18 and 28.

## 2. Owner requirements

Full supported create/update/delete, relationship synchronization, slug/history, publication/version behavior, branding text/contact/CTA edits, upload/replacement/removal, legitimate purge and recoverable cleanup must operate on Hostinger Business Web Hosting. Ordinary validation, authorization, domain deletion rules and genuine operational errors remain valid. An unavailable maintenance response cannot be the normal architecture.

Keep data, transaction and physical-file safety. Failed operations may retain temporary bytes; they must not delete durable referenced bytes or finish another owner's transaction. The accepted Course/FAQ correction is preserved as the behavioral specification. This phase authorizes this report only: no migration file, source/test edit, correction commit or production operation.

## 3. Hostinger constraints and assumptions

| Fact | Design consequence |
|---|---|
| Hostinger Business Web Hosting remains selected | No VPS, daemon, privileged database inspection or new external service requirement |
| PHP 8.4 selected | Qualification must use both actual web and cron PHP 8.4; selection alone does not prove web/CLI parity |
| MariaDB 11.8.9 family | InnoDB transactions, FKs and row locks are the intended database primitives |
| Required PFS reads denied; provider cannot grant old witness | No supported path queries PFS or treats denied access as successful proof |
| Ordinary transactions work | Atomically commit business SQL, reference SQL and outbox SQL on one connection |
| Database queue available | Optional acceleration; durable ledger scanner remains able to recover work |
| Minute PHP 8.4 cron available | Bounded per-minute recovery and cleanup, no continuously running worker requirement |
| Substantial disk/inode headroom, owner-reported | Useful migration/grace buffer, not permission for unlimited accumulation |

Actual target write/locking limits, storage topology, `open_basedir`, private serving, CLI timeout capability, restore procedure and migration lock behavior still need separately authorized qualification. Existing H2 denial is accepted; no further privileged witness is proposed. Current source's queue safety explicitly requires proven PCNTL/alarm behavior for asynchronous queue workers. The minute reconciler described here can perform bounded local work directly even if queue consumption is unavailable; it does not bypass the existing queue safety guard.

## 4. Current G03/media architecture

```text
HTTP action / direct controller / direct trait invocation
  -> handleAssetUpload / resolveAssetUpdate
     -> uploadAsset: exclusive reservation then move into public/site/img[/feature]
  -> persistWithUploadedAssets
     -> UploadTransactionSafety::beginAttempt / bindCallbacksToConnection
     -> UploadTransactionAttempt: native/root/record/manager/private-scope identity
     -> UploadRollbackTransactionsManager: exact retiring batch + receipts
     -> SQL + rollback compensation / generation-bound afterCommit cleanup
  -> File::delete through InteractsWithAssets::deleteAssetFile

Course / BlogPost model deletion
  -> HasSlugRedirects::delete/deleteOrFail
     -> same attempt, owner/history SQL, guarded catch rollback

historical mode provider
  -> custom MySQL connector + connection + PDO
     -> PFS thread/event/instrument/consumers, native generation
contained mode provider
  -> ordinary MySQL connector + connection; G03 committing listener absent
```

`AppServiceProvider::register()` currently selects stock MySQL in containment and the custom factory when containment is explicitly false. SQLite remains custom globally. `boot()` installs the G03 `TransactionCommitting` listener only outside containment. Ordinary queue and business transactions inherited the global PFS requirement in historical mode; media is not its sole consumer.

`uploadAsset()` writes before business persistence. It uses timestamp plus five random alphanumeric characters, reserves with `fopen(..., 'x')`, then calls uploaded-file `move`. `ownedUploads` is controller-memory state. Upload failures and later preparation failures may compensate. No current durable asset registry/outbox exists.

`persistWithUploadedAssets()` owns an attempt, wraps the callback manager, registers rollback compensation and commit ownership retirement, executes supplied SQL, checks ownership, commits and conditionally rolls back only proven original work. `afterAssetCommit()` captures PDO/generation and executes the callback only against the captured owner. `deleteAsset()` validates runtime/protected path, transaction state, owner and peer direct/rich references, rechecks native state and physically deletes. `destroyWithAsset()` captures context before model hooks. The only application physical media-delete sink found is `File::delete()` in `deleteAssetFile()`.

`HasSlugRedirects` is a transaction-owning model override, even without an upload. It snapshots instance attributes/relations, deletes owner and history together and restricts catch rollback. Its removal cannot be justified by retaining file bytes alone.

There is no application media job, media scheduler, asset promotion service or storage-based upload/delete alternative. The publication-baseline command writes a JSON rollout manifest; that file write is not media promotion. `BrandingController::index()` can create the vault directory while listing it. Current media is already in its public destination after upload; there is no quarantine-to-final state machine to reuse.

## 5. Complete application call graph matrix

Legend: **H** = blocked by current HTTP containment; **G** = guarded advanced direct helper/model entry; **O** = ordinary supported path. A direct controller method is not universally stopped at its first statement: H protects the route, while G protects the shared advanced entry. Earlier SQL in direct Blog/Teacher/Branding paths must not be mistaken for complete direct-controller containment.

### 5.1 HTTP mutation and content entry points

| Entry point | Feature | DB mutations | File mutations | Transaction owner | Callbacks | Delete behavior | Current G03 dependency | Containment status |
|---|---|---|---|---|---|---|---|---|
| `CourseController::store` POST courses | Create + FAQs | Course, course_faq | Optional photo reservation/move | `persistWithUploadedAssets`, default connection | Rollback compensation; commit upload retirement; cache after commit | New upload cleanup on proven failure | Attempt always, upload conditional | H; G at upload/persistence |
| `CourseController::update`, contained content branch | Accepted content/FAQ | Locked Course, optional pivot sync, history, JoinNowQuery, linked Testimonial names | None | Captured Course connection ordinary `transaction` | Root-commit cache invalidation | No media operation | None | O only for audited no-media predicate and ready schema |
| `CourseController::update`, historical branch | Full content + photo | Same related SQL; historical branch unconditionally syncs supplied/default FAQ IDs | Optional photo; eventual old cleanup | Captured owner + attempt | Generation-bound cleanup/cache, compensation | Old photo after owning commit | Attempt always | Media input H; G helpers |
| `CourseController::destroy` DELETE courses | Record/history/pivots | Course, slug redirects; FK effects | Photo delete attempt | Model connection; HasSlugRedirects attempt | Model deleting/deleted events; native guarded cleanup | Model SQL then reference-safe file helper | Destructive model and wrapper | H + G |
| `CourseController::toggleStatus/toggleFeatured` | Publication/featured | Course scalar update | None | Autocommit or caller | Cache now | None | None | O |
| `BlogController::store` POST blog | Create + course links | BlogPost, blog_course | Optional upload | Captured connection ordinary transaction | Cache after commit | Catch calls secure deletion for uploaded image | Upload/catch conditional; global factory in historical mode | H; no-file direct create can reach ordinary SQL |
| `BlogController::update` PUT/PATCH blog | Edit/category/links/history | BlogPost, history, blog_course | Optional upload/remove; old cleanup | Captured owner ordinary transaction, pre-lock model snapshot | Unconditional afterAssetCommit; catch secure deletion | Old/new helper cleanup | Callback always, upload conditional | H; direct call may SQL before G callback |
| `BlogController::destroy` | Delete | BlogPost/history; pivot cascade | Image delete attempt | Model + HasSlugRedirects | Model events and wrapper | Same Course deletion family | Attempt even with no image | H + G |
| `BlogController::toggleStatus` | Publish/draft | Status and published_at | None | Autocommit/caller | Cache now | None | None | O |
| `CourseCategoryController::store` | Create | Category | Optional image move | Plain create | Cache now | No general persistence compensation | Upload conditional | H; direct no-file create ordinary |
| `CourseCategoryController::update` | Category + derived Courses | Category, Course category/category_slug | Optional image; old cleanup | Category connection attempt | afterAssetCommit cleanup | Old image post commit | Attempt always | H + G |
| `CourseCategoryController::destroy` | Delete if no Courses | Category; current precheck counts all linked Courses | Image delete attempt | Plain model delete/wrapper | Model events, cleanup defer if caller | Shared/protected veto | Wrapper | H + G |
| `CourseCategoryController::toggleStatus` | Visibility | Category | None | Autocommit/caller | Cache now | None | None | O |
| `TeacherController::store` | Faculty create | Teacher | Optional photo | Plain create | Cache now | No general persistence compensation | Upload conditional | H; direct no-file create ordinary |
| `TeacherController::update` | Faculty + instructors | Teacher, linked Course instructor | Optional photo; old cleanup | Captured connection ordinary transaction | Unconditional afterAssetCommit | Old photo | Callback always | H; direct SQL may precede G |
| `TeacherController::destroy` | Faculty delete | Teacher; Course teacher_id FK becomes null | Photo delete attempt | Plain model/wrapper | Model events | Reference-safe helper | Wrapper | H + G |
| `TeacherController::toggleStatus/toggleFeatured` | Scalars | Teacher | None | Autocommit/caller | Cache now | None | None | O |
| `TestimonialController::store` | Create/association | Testimonial, course name from explicit ID | Optional photo | Default owner attempt | Rollback compensation, upload retirement | Failed new upload | Attempt always | H + G |
| `TestimonialController::update` | Edit/association | Testimonial, course_name if selected | Optional photo/remove | Model owner attempt | afterAssetCommit outside helper; cache now | Old photo after owning root | Attempt/callback always | H + G |
| `TestimonialController::destroy` | Delete | Testimonial | Photo delete attempt | Plain model/wrapper | Model events | Shared veto | Wrapper | H + G |
| `TestimonialController::toggleStatus/toggleFeatured` | Scalars | Testimonial | None | Autocommit/caller | Cache now | None | None | O |
| `NoticeController::store` | Create/activate/schedule | Notice; same-surface current peer deactivation | Optional image | Captured ordinary transaction inside cache publication lock | Cache after commit | Catch secure uploaded-image deletion | Upload/catch conditional | H; no-file direct path ordinary |
| `NoticeController::update` | Content/image/display version | Locked Notice; peer deactivation if explicit activation | Upload before lock; remove/replace | Publication cache lock + owner attempt | Compensation if lock fails before persistence; afterAssetCommit cleanup/cache | Old image and failed new bytes | Attempt always | H + G |
| `NoticeController::toggleStatus` | Activate/deactivate | Locked Notice/version/peer status | None | Cache lock + DB transaction | Cache after commit | None | No advanced helper | O |
| `NoticeController::destroy` | Delete | Notice | Image delete attempt | Plain model/wrapper | Model events | Shared veto | Wrapper | H + G |
| `BrandingController::update` POST branding/update | Text/contact/CTA + 11 image keys | Settings upsert | Multi-upload, remove/replace | Default owner attempt if settings nonempty | Preparation compensation; unconditional afterAssetCommit cleanup; cache invalidation | Superseded image cleanup | Attempt for text too; callback even empty | H + G |
| `BrandingController::storeAsset`, no replace_path | Vault add | None | Image reservation/move | No business transaction | Cache | Filesystem-failure compensation | uploadAsset | H + G |
| `BrandingController::storeAsset`, replacement | Global vault replacement | Exact Settings.value, Course/Teacher/Testimonial.photo, Blog/Notice/Category.image | New unique upload | Default owner attempt | afterAssetCommit; old cleanup only if pre-read wasReferenced=false | Rich embeds are not rewritten; reference scanner can retain old | Attempt | H + G |
| `BrandingController::destroyAsset` | Vault delete | No business reference rewrite | Explicit unlink attempt | Captured default owner; defer if active | afterAssetCommit when needed | Core branding precheck plus all-reference/protected gate | deleteAsset | H + G |
| `BrandingController::purgeAssets` | Legitimate unused-file purge | None | Recursive candidate deletes | Captured default owner | Cached usage prefilter, live helper check | Runtime-name and protected filters | deleteAsset | H + G |
| `MediaController::store` POST media | Library upload | None | Reservation/move | No business transaction | UsedAssets cache forget | Move-failure compensation | uploadAsset | H + G |
| `FAQController::store/update` | Rich answer + Course associations | FAQ, course_faq | None directly; may add/remove embedded references as strings | Ordinary DB transaction | Cache after commit | No physical cleanup | None intrinsically | O; must join future reference protocol |
| `FAQController::destroy/toggleStatus` | Delete/status | FAQ; pivot cascade/status | None directly | Plain SQL/caller | Cache now | Current embedded references disappear without cleanup | None | O; future detach+ledger needed |
| `SEOController::update` | Settings/metadata | SiteSetting upsert | None | Plain SQL/caller | Cache now | No byte deletion | None | O; values may contain local URLs |
| `ServicePillarController::store/update/destroy/toggleStatus` | Non-image CMS content | ServicePillar | None | Plain SQL/caller | Cache now | No asset helper | None | O; URL/JSON content needs coverage audit |

The six resource controllers have store POST, update PUT/PATCH and destroy DELETE; Branding has four POST/DELETE actions and Media one POST action: **23 actions / 29 verb pairs** in the parent containment matrix. The accepted Course content exception changes update eligibility, not route presence. GET lists/forms/previews and ordinary toggles are not broad-contained. There is no separate Media delete/replace route; these are the Branding vault endpoints.

### 5.2 Shared helper, transaction and model entry points

| Entry point | Feature | DB mutations | File mutations | Transaction owner | Callbacks | Delete behavior | Current G03 dependency | Containment status |
|---|---|---|---|---|---|---|---|---|
| `handleAssetUpload` | Upload/path/preserve | None | Delegates upload; manual path existence read | Captures default only in upload | None itself | Optional old-path branch in upload | Delegated | Upload G; existing-path read unguarded |
| `resolveAssetUpdate` | Upload > removal > selected > preserve | None | Delegated | Same | None | Null means reference removal, not unlink | Delegated | Removal/path branch can return without G |
| `uploadAsset` including optional oldPath | Raw upload service | None | mkdir, exclusive reservation, move | Captures default connection | On move failure compensate | Optional old-path delete | Generation via deletion; guarded entry | G first |
| `persistWithUploadedAssets` | Arbitrary SQL closure + bytes | Callback-defined | Compensation only | Exact attempt/captured connection; can nest | Rollback compensation, commit retirement | Positive owned rollback or retain | Full | G first |
| `compensateUploadedAssets` | Failure cleanup | Peer reads | Deletes only memory-owned upload paths | Supplied owner/default; no independent business SQL | Diagnostic callbacks | Peer uncertainty veto; no general own-row scan here | Authorization supplied by attempt or pre-persistence context | G first |
| `deleteAsset`, `secureAssetDeletion`, `deleteReplacedAsset` | Explicit/deferred deletion | Owner + peer direct/rich scans | File delete | Supplied owner/default | afterAssetCommit if active | Protected/runtime/realpath/reference/native gates | Native generation and callback binding | G at deleteAsset; wrappers may no-op |
| `destroyWithAsset` | Model + asset delete | Model delete | Deferred/immediate helper | Model owner captured before hooks | Model lifecycle then native recheck | Course/Blog additionally own attempt | Native continuity | G first |
| `afterAssetCommit` | Captured-owner callback | Callback-defined | Callback-defined | Captured PDO/generation | Connection-bound root callback; temporary default switch | Can execute deletion callback | Full callback identity | G first |
| `deleteAssetFile` private | Physical sink | None | File::delete | Preceding authority only | Logs failures | Actual unlink | Indirect callers | No own guard; only guarded internal callers found |
| `isAssetInUse`, `hasConnectedPeerAssetReference` | Reference veto | Direct/rich/peer SELECT and schema reads | None | Explicit owner and already-open peers | Query listeners may run | Uncertainty means retain | No positive ownership by itself | Reads available; not deletion authority |
| `normalizePublicAssetPath`, `isProtectedAsset`, `isRuntimeUploadedAsset` | Eligibility | None | real/path eligibility in caller | None | None | site/img only; protected basename; runtime-name regex | None | Reads only |
| `UploadTransactionSafety::beginAttempt/bindCallbacksToConnection` | Attempt + manager install | Native access through attempt | None | Exact Connection | Wraps global manager per connection | Enables compensation | Full | G first |
| `compensationCallback` creation/execution | Origin-bound closure | Callback-defined | Possible compensation | Exact Attempt/record | One-use authorization consumed, uncertain otherwise | Whole-batch retention remains dominant | Receipt | G both creation/execution |
| Safety root/protectRollback/rollbackCallbacks/committing/confirmedRollback/uncertain/mustRetain/finishAttempt | Retention and active ancestors | Manager/native inspection | None themselves | Exact record/root WeakMaps | Inspects arbitrary callbacks and listeners before cleanup | Veto/retirement only | Full supporting machinery | Reach through guarded owner; provider listener historical only |
| `UploadTransactionAttempt` constructor/begin/completedBeginning | Enroll final begin | begin/savepoints | None | Original connection/PDO/manager/parent/generation | Proxies before-start/begin events | No deletion itself | Full | Constructor G |
| Attempt confirmCommitOwnership/commit/completedNativeCommit/failedNativeCommit/rejectCommit | Final SQL boundary | Native commit | None | Original root/record | Return/destructor and reentrant guard; durability before callbacks | Durable flag prohibits later rollback | Full | Internal guarded reachability |
| Attempt rollbackOriginal/rollbackPending/rollbackUntrackedReplacement/release | Original interval | Private rollback, framework rollback, marker release | None itself | Exact original scope, never matching depth alone | Detach/protect batch; delay events; preserve primary | Receipt authority, not unlink | Full | Internal guarded reachability |
| Attempt proof/authorize/consume and callback-state methods | Compensation capability | Manager/native observations | None | Origin record + interval | Descendant/arbitrary veto | One-use origin binding | Full | Internal guarded reachability |
| `UploadRollbackTransactionsManager::begin/stage/commit` | Bookkeeping/commit checkpoint | Native work elsewhere | None | Delegated underlying manager + captured owner | completedNativeCommit before user callbacks | None itself | Custom PDO checkpoint | Installed only via guarded Safety |
| Manager prepareNativeRollback/authorizeNativeRollback/discard + rollback | Receipt/whole retiring batch | No root SQL itself | Callback-defined | Original callback/record/target + sequence | Whole batch protected; records retired then callbacks | Supplies cleanup authority only after proof | Full | Same |
| Manager addCallback/addCallbackForRollback/applicable + introspection | Binding | None | Callback-defined | Filter by captured connection | Exact originating record selection | None itself | Supporting | Same |
| `ProvesUploadRollback::createSavepoint/performRollBack` | Native rollback proof | Original opaque savepoint/root rollback; public fallback | None | Custom connection + captured native interval | Authorizes exact callbacks after success | Public fallback grants no receipt | Full | Custom connections only |
| `HasSlugRedirects::delete/deleteOrFail` | Direct Course/Blog deletion | Owner/pivots/history, snapshot restoration | None itself | Model owner + attempt | Eloquent deletion events, afterRollback restore | Atomic history delete before deleted-event return | Full even file-free | G first; `destroy`, quiet/force variants flow here |
| `HasSlugRedirects::performDeleteOnModel/slugRedirects` | Delete/history relation | Owner delete then morph history delete | None | Enclosing model delete | Normal model events | SQL only | Enclosing attempt | Reach through guarded delete; relation reads ordinary |
| `SlugRedirectService::recordSlugChange/hasConflict/resolveRedirect` | History | Delete reversion row; upsert old slug; other methods read | None | Ambient connection, callers use usingConnection | No media callbacks | Deletes redirect rows only | None intrinsically | O |
| `HasUniqueSlug` | Slug generation/conflicts | SELECT only | None | Model/default connection; native collation behavior | None | None | No witness requirement | O |
| MySQL connector/connection/PDO | Historical root witness | begin/commit/rollback; generation observation | None | Native session and guard attempts | Protected commit + manager checkpoint | None | PFS mandatory | Not selected by fresh contained MySQL process |
| SQLite connector/connection/PDO/statement | Historical SQLite witness | Boundaries/savepoints; statement execute hooks/parser | None | SQLite native handle | Same guard/checkpoint machinery | None | Native generation, not PFS | Globally selected locally; not Hostinger proof |
| `TracksUploadTransactionContinuity`, `GuardsUploadTransactionCommit` | Interfaces | None | None | None | Contract only | None | Describes historical proof | No entry action |
| Provider register/boot | Factory wiring | No business SQL | None | Framework registration | G03 listener only historical mode | None | Global dependency in that mode | Containment selects stock MySQL |

Dispatcher forwarding methods, diagnostics and WeakMap introspection have no additional physical sink or business transaction owner. They are included in the grouped rows above, rather than incorrectly counted as separate media product operations.

### 5.3 Non-HTTP, observer, queue and read paths

| Entry point | Feature | DB mutations | File mutations | Transaction owner | Callbacks | Delete behavior | Current G03 dependency | Containment status |
|---|---|---|---|---|---|---|---|---|
| `ApplyApprovedCourseFaqDeploymentData::handle/apply` | Approved content rollout | Course/FAQ/pivots, verified unrelated-state preservation | None | Ordinary DB transaction | Cache/verification | No media deletion | No helper; rich text can affect references | O maintenance, not authorized to run here |
| `PublishGoldenEyeContentBaseline::handle/applyOperation` | Baseline content | Settings, Course/category/blog/FAQ/teacher etc through planned forceFill/save | JSON audit manifest only | Ordinary transaction | Cache/audit | No media sink; article image strings are written | No helper | O maintenance; future reference admission required |
| `NormalizeBrandCopy` | Text normalization | Settings/model content save | None | Individual saves, no encompassing media owner | Cache | Can change embedded reference strings | None | O maintenance |
| `NormalizePublicSettings` | Settings/CTA normalization | Settings, Notice.button_text, ServicePillar.cta_label | None | Individual saves | Cache | No physical delete | None | O maintenance |
| `ReconcileTeacherSocialLinks` | Social-link repair | Teacher URL bulk updates | None | Ordinary transaction | Cache | No photo mutation | None | O maintenance |
| `ProvisionPrivilegedUser`, Staff transactions | Account SQL | User/role SQL | None | Ordinary DB owners | Mail, unrelated to media | User only | Global factory historical mode only | O; no media action |
| Readiness / FAQ audit commands | Readiness | Inspection; readiness infrastructure observations | Filesystem readability checks only | No media business transaction | None | None | Can classify runtime, no media authority | O inspection |
| Development baseline seeders | Existing image/reference import | CourseCategory/Course/Teacher/Testimonial/Notice/SiteSetting + Blog/FAQ content; fixed legacy paths | None | Seeder caller/autocommit | Existing seeder production protection | No physical cleanup | None intrinsically | Not CMS route; production baseline seeding remains prohibited |
| Model direct save/create/upsert/query update/delete | Bypass surface | Potential any reference/owner row | None unless advanced helper called | Caller/autocommit; Course/Blog instance delete advanced | Eloquent events for instances; bulk SQL bypasses them | Query bulk bypasses HasSlugRedirects and events | Instance Course/Blog delete yes, arbitrary SQL no | G for guarded instance delete; no universal SQL freeze |
| Eloquent observers/listeners | Mutation events | Callback-defined | No separately registered media sink found | Caller | No app mutation observer registered for these models | Hooks in historical tests are adversarial injections | Existing traits/transaction listener only | Must explicitly resolve future hook contract |
| `ContactMail` queued contact/Join Now work | Mail delivery | Queue reservation/deletion/failure records | No media/attachment operation | DatabaseQueue owns reservation/release/delete; batch repository owns batch tx | Queue events | No media delete | Historical global factory only | O; mail not sent in audit |
| `QueueWorkCommand`, `QueueListenCommand`, safety/topology/coverage | Worker entry | Queue SQL through framework | None | Worker + framework queue | Safety before consumption | No media sink | Historical factory only | O with qualified timeout/engine/coverage |
| `routes/console.php` minute queue + daily prune | Scheduler | jobs/failed_jobs | None | Framework queue/prune | Overlap lock 10 min; safety+coverage revalidation | Failed rows only | Historical global factory only | O; no media collector exists |
| `MediaController::index`, Branding index/getUsedAssets | Vault listing | SELECT, cached direct/rich usage | Branding index mkdir; recursive reads | None | Cache remember, 300s advisory usage | No deletion during index | None | O; cached usage never proof |
| `PublicAsset`, `SocialImage`, CMS/public views/settings provider | Media serving/fallback | Reads/cache | File existence/size reads; direct static URLs | None | View/cache composition | No delete | None | O; current public files served independently of DB publication |
| Admin rich editor / picker | Upload/select paths | Via Media or form routes only | Through shared upload sink | Respective endpoint | Client events only | No alternative server sink found | Media endpoint G | Upload H; selecting strings remains input |

Searches found no `app/Jobs` media implementation, scheduled promotion, media observer, alternative `Storage::delete`, `unlink`, copy/move/promotion API in production code. Existing tests contain deliberate root/control/file mutations and must not be confused with reachable application workers. Arbitrary tinker/direct SQL is not prevented by current containment; this matters to reference compatibility, not a claim of an enabled public bypass.

## 6. Current contained surface and final target

Current containment blocks full Course creation/deletion and Course media changes; all Blog/Category/Teacher/Testimonial/Notice store/update/delete; Branding save/upload/replace/delete/purge; Media upload. The accepted Course no-media update and separately named status/featured controls remain supported. All paths in section 5, including direct helpers, require an explicit future disposition.

The final target is all eight feature families enabled, with an optional emergency admission kill-switch defaulting off in normal operation. Genuine missing schema, unavailable disk/DB or authorization errors must remain visible; eliminating permanent containment does not mean pretending operational failures succeed. Returning 409 for a stale edit or 422 for a rejected image is normal safety behavior, not feature containment.

## 7. Historical failure model

G03: original native commit made a Testimonial reference durable; reconnect retired Laravel records through rollback callbacks before detaching the PDO; compensation deleted durable bytes. A later correct stale-owner rejection could not repair that loss. Bookkeeping retirement was not native rollback evidence.

RV29: staged L3 uploads inside L2/L1; non-root rollback detached a later sibling callback before the first compensation scanned live records. The later callback recreated a reference, eventually durable, after bytes were deleted. Complete-batch scanning, not only first-callback inspection, was necessary in the old model.

RV30: a deleting hook ended the original root, opened a new same-depth root (same or different PDO), wrote a pending sentinel and threw. Catch rollback based on depth destroyed foreign work. Ordinary `DB::transaction()` also catches and rolls back current connection state; moving the wrapper does not solve this.

Related hazards: pre-start/begin callback work before the private marker; public savepoint reuse; stale manager/record/dispatcher; original attempt operating on fresh roots; reentrant helper children; commit-return destructors; direct/prepared/multi-result/implicit SQL boundaries; already-open peer DBs sharing public files; pending peer snapshots hiding a durable reference; callback default drift; post-commit cache/deletion exceptions; instance restoration after uncertain commit.

These are safety constraints. This audit does not reopen the proven production `fit_note` root cause or claim a new spontaneous transaction/file corruption reproduction. FS-01, EX-01, MV-EX and Saroj remain **ROOT CAUSE NOT PROVEN** at their historical scopes.

## 8. Exact invariants

Let an object identity be `(store_namespace, asset_id, immutable_object_key)`. Let `R(a)` include current business slots, embedded references, vault pins, retained revisions/soft-deleted owners, static/legacy pins and recovery holds. Reference counts are derived from actual rows, not a mutable cached counter.

| ID | Required invariant | Mechanism / proof obligation |
|---|---|---|
| I1 | Only committed DB state selects current media | Business slot + admitted reference; private file alone never grants publication |
| I2 | Media helpers never begin/commit/rollback/replace/reconnect caller roots | Staging accepts an ingest reservation, SQL reference participant exposes no lifecycle API, physical worker owns only its independent DB work |
| I3 | Every committed reference protects exact bytes against unrelated failure | R completeness + FK admission barrier + irreversible tombstone; no request compensation |
| I4 | A replacement cannot retire A until B is complete and business acceptance commits | Seal B first; business SQL/reference/outbox atomic; retire A only through zero-reference GC |
| I5 | Failed upload/update changes neither existing current reference nor existing bytes | No old-file mutation during staging; SQL rollback; staged orphan recoverable |
| I6 | Owner delete, detach and unlink are separate | Atomic logical SQL + removal of that owner's refs + durable cleanup consideration; shared refs block barrier |
| I7 | Every worker action tolerates duplicate/delayed execution | Immutable keys, unique operation keys, conditional DB completion, deletion tombstone never reopens |
| I8 | Every process-death boundary converges safely | Durable reservation, sealed immutable bytes, outbox and scanner; uncertainty retains, never compensates |
| I9 | Concurrent requests cannot resurrect stale media or lose winner bytes | Owner revisions/expected slot version + row locks + sorted asset admission locks + idempotency request keys |
| I10 | No runtime correctness relies on PFS | Stock connections; no native-generation observer, fake counters or privileged oracle |
| I11 | No physical delete starts before committed permanent no-new-reference decision | Delete admission parent in same tx as tombstone/outbox; then unlink outside tx |
| I12 | Admission never reopens for a deleting/deleted identity | Registry/tombstone retained; no object ID/path recycling, even restore uses a fresh identity |
| I13 | Publication never depends on queue notification arriving | Usable bytes sealed before selection; ledger poll sees committed work without afterCommit dispatch |
| I14 | Business mutation + R synchronization + required recovery work use one actual DB transaction | No ambient DB default, peer latest-record or separately committed outbox |
| I15 | Unknown reference coverage blocks destructive eligibility, not ordinary content editing | Persist diagnostic/pin; convert compliant writes; resolve coverage before GC/purge activation |

**ARCHITECTURE SAFETY NOT YET PROVEN.** These are design requirements, not results from an implemented system. I2 needs the transaction ownership boundary in section 10; I3/I11 need the raw-string compatibility boundary in section 19.

## 9. Architecture options and comparison

Scores: 1 poor, 5 strong; these are qualitative engineering judgments assuming correct implementation, not measured benchmarks. All three use Hostinger's ordinary application database only.

| Criterion | A: path outbox + staged immutable files | B: stable registry + admission FK + outbox | C: media bytes in MariaDB BLOBs + references |
|---|---:|---:|---:|
| Data/file safety | 3 | 5 for admitted refs | 5 for atomic referenced bytes |
| Implementation simplicity | 4 | 2 | 3 |
| Shared-host compatibility | 5 | 5 | 3 (packet/DB quota/backup cost) |
| Full CMS functionality | 4 | 5 | 5 |
| Recovery | 4 | 5 | 4 |
| Concurrency | 2 without admission registry | 5 | 4 |
| Operational simplicity | 3 | 4 | 2 |
| Legacy migration ease | 4 | 3 | 1 |
| Maintainability | 3 | 4 | 3 |
| G03 media resilience | 4 if compensation gone | 5 | 5 |
| RV30 foreign-root resilience | 1 if stock wrapper keeps arbitrary hooks | 1 unless owner boundary also redesigned | 1 unless owner boundary also redesigned |

**A** can be made safe by adding a per-path durable admission lock/tombstone and canonical aliases; doing so substantially becomes B. String scans and `count=0 -> unlink` without an admission barrier fail C4. Promotion-after-selection also needs fallback serving or delayed selection.

**B is recommended.** Stable IDs unify aliases, shared references and idempotent work. Add a small `media_attachable_assets` table: all durable reference rows FK to its asset ID, with RESTRICT. GC removes that parent row only at zero references and never recreates it. This strengthens application locking with an actual SQL admission constraint.

**C** removes DB/filesystem cross-resource acceptance by committing the bytes with the business reference; derived public files can be caches. It does not repair wrong-root SQL control or untracked rich-text references. Current maximum images are 10 MiB, multi-image branding up to 110 MiB before web limits; BLOB transport/DB backup/packet limits make it a poorer fit than ordinary disk on this target. No target quota/packet evidence supports choosing it.

An append-only filesystem that never deletes is a useful temporary migration safety mode, not the final option: it fails the legitimate cleanup requirement and permits uncontrolled growth. An application generation counter/savepoint-only witness is rejected by the earlier audit, not scored as a serious replacement. No distributed/XA filesystem transaction is assumed.

## 10. Recommended design and transaction ownership boundary

### 10.1 Separate roles

1. **Ingest coordinator, database owner:** creates a durable unique reservation in a fresh ordinary DB transaction. It may be called before a caller's business transaction but must use its own connection, never commit the caller. The asset row is internal, not a business/public reference.
2. **Byte stager:** writes only the reserved private key, validates, hashes and seals. It receives no Connection/PDO and has no transaction lifecycle authority.
3. **Business transaction owner:** controller/action orchestration or caller manages Laravel transactions. It commits business fields, references, revisions, idempotency receipt and outbox together.
4. **SQL-only media participant:** validates reservation/admission and synchronizes references using an explicit SQL context. No begin, commit, rollback, manager replacement, afterRollback compensation, native root probe, reconnect or destructor behavior.
5. **Ledger worker/GC owner:** reads committed ledger by ID on a separate fresh connection, owns short worker SQL transactions, then touches only permanently retired keys. It receives no request/attempt/manager/record/PDO object.
6. **Reconciler:** finds incomplete reservations/work and integrity mismatches. It never guesses transaction outcomes from callbacks or deletes on a missing row alone.

### 10.2 Two explicit SQL calling contracts

**Standalone execution:** a top-level business owner creates an exclusive ordinary Laravel connection/session for one operation. It runs only reviewed deterministic SQL participants. The ownership-sensitive connection must not dispatch arbitrary transaction/query/model hooks, invoke user closures, expose native handles to media, change ambient defaults, execute DDL/procedures/transaction-control SQL, or reconnect during the operation. Application domain notifications become durable post-commit events; pre-mutation policies are evaluated before this private boundary. All business repositories use its explicit context; no model/static relation silently writes on the default connection.

**Caller-owned composition:** expose a SQL-only action, supplied an explicit same-database context by the caller. It performs SQL and returns or throws the **same** primary exception, with no catch that commits or rolls back. The caller alone chooses the root/savepoint. A caller seeking child atomicity invokes its own ordinary `Connection::transaction()` around the action under the same reviewed no-native-lifecycle-hook contract. There is no infer-and-adopt of an active transaction based on depth. A different-connection caller remains untouched.

For the accepted Course controller semantics, preserve ordinary nested/savepoint success/failure behavior on a compliant caller-owned root. The future facade must explicitly route into the caller's SQL composition boundary, rather than create an independent commit for business work. Ingest reservations are the only separately durable preparation; business updates/outbox must not escape caller rollback.

**No universal safety is claimed for stock Laravel transaction wrappers receiving callbacks that replace their current root.** Laravel automatically rolls back on a transaction closure exception, and documents implicit-commit hazards. [Laravel database transactions](https://laravel.com/framework/docs/database/config), [MariaDB implicit commits](https://mariadb.com/docs/server/reference/sql-statements/transactions/sql-statements-that-cause-an-implicit-commit).

### 10.3 Destructive models and callbacks

Do not replace `HasSlugRedirects::delete()` with another opaque media-owned transaction. Domain deletion SQL must delete owner, history, pivot/association effects and reference rows under the business owner. Direct `delete/deleteOrFail/destroy/quiet/force` require an explicit compatibility adapter with the same SQL composition contract. After rollback, reload/discard stale Eloquent instances; never pretend a cached clone proves durable state.

Current production has no registered CMS mutation observers. However, accepted historical tests exercise arbitrary `deleting/deleted` and transaction listeners. Moving those callbacks after commit changes cancellation/exception atomicity; silently dropping them is not an accepted proof. Keeping them inside a normal wrapper preserves RV30's counterexample. The exact adapter/hook compatibility specification remains **OPEN OWN-01**: no implementation is ready until this boundary is independently reviewed and the preserved foreign-root and ordinary-owned-failure outcomes have equivalent tests.

This is why B alone does not earn the feasible-design verdict. The proposed deterministic/private owner can remove the opportunity structurally; its integration into all direct model/controller/caller APIs, without losing the accepted Course caller behavior, is not demonstrated by this audit.

## 11. Minimum state machines

Use separate orthogonal dimensions; do not create one enormous enum combining every reference count, publication and worker failure.

### 11.1 Asset byte/lifecycle state

| State | Meaning | Legal next state / owner |
|---|---|---|
| `Reserved` | Durable ID/key exists, nonpublic, no attachable parent | `Ready` by ingest owner after validated complete sealed file; `Retiring` by expiry/reconciler after ingest coordination |
| `Ready` | Exact immutable bytes available; attachable parent exists | Stay Ready while refs/pins change; `Retiring` by GC's committed admission closure |
| `Retiring` | Admission parent absent, irreversible tombstone, zero durable protected refs | `Deleted` by cleanup worker after bytes absent; stays Retiring on retry |
| `Deleted` | Bytes absent, compact permanent identity/tombstone retained | Terminal; restore/import uses a new ID/key |

`LegacyRetained` is a retention policy/storage class, not an uncertain variant of Ready: it can be referenced via registered aliases but automatic GC is disabled until completeness and ownership are proven. Static/protected assets have permanent pins. Invalid/incomplete ingest remains Reserved until it can safely retire; no attachable row is added.

`Referenced`, `Unreferenced`, `Superseded` and `OrphanCandidate` are derived conditions, not mutually exclusive stored asset states. An old Course image can be superseded there and still referenced by a Notice. `PendingReference` is uncommitted SQL invisible to workers, not publication. `PendingPromotion` is unnecessary in the recommended storage variant, because sealed bytes are already the serving source before acceptance.

### 11.2 Ledger state

`Pending -> Claimed -> Done`; `Claimed -> Pending` on retryable failure/expired claim; `Pending/Claimed -> Attention` after bounded failures or integrity mismatch; authorized repair `Attention -> Pending` without changing asset identity or reopening Retiring. Retry attempts/errors belong to the operation, not a fake byte state. A lease token fences DB completion but never grants deletion eligibility.

### 11.3 Ingest writer versus expiry

Reservation exists before any application byte write. Writer and reconciler use a task-owned per-object OS lock/handle while writing/sealing/retiring Reserved bytes; after acquiring it they verify current reservation state/token. Keep the lock across complete write and seal registration. A timeout timestamp alone is not proof that a slow live writer stopped. If portable locking cannot be qualified on Hostinger, use a bounded ingest process protocol with a permanent cancellation barrier and prove stale writers cannot publish/recreate a retired key; **STOR-01 remains a qualification gate**. Fresh uploads never reuse expired IDs.

## 12. Database schema design — no migration files

Names are proposed, not created. All participating tables use the same InnoDB application database, foreign_key_checks enabled, strict mode. Prefer `BIGINT UNSIGNED` internal IDs plus opaque public UUIDv4 generated from cryptographically random bytes; private key names use the public UUID. Timestamps UTC, microseconds where useful. Avoid sensitive error bodies.

| Table | Proposed columns, constraints and indexes |
|---|---|
| `media_assets` | id PK; public_id CHAR(36) ASCII binary UNIQUE; namespace VARCHAR(64); object_key VARCHAR(255) binary; storage_class (`PrivateManaged`, `LegacyRetained`, `ProtectedStatic`); state VARCHAR(16); mime VARCHAR(80); extension VARCHAR(10); size_bytes unsigned bigint nullable while Reserved; sha256 BINARY(32) nullable while Reserved; ingest_token_hash BINARY(32) nullable; ingest_expires_at nullable; first_public_at nullable; public_grace_until nullable; ready_at/retiring_at/deleted_at nullable; created_at/updated_at. UNIQUE(namespace, object_key), INDEX(state, ingest_expires_at, id), INDEX(state, retiring_at, id). Key/state transitions immutable after retirement. CHECKs for Ready metadata and valid states where qualified. No unique checksum/content dedup |
| `media_attachable_assets` | asset_id PK FK media_assets RESTRICT; created_at. Row exists only for validated Ready/admitted legacy object. This parent must never be recreated once registry Retiring/Deleted. Deleting registry itself is prohibited; tombstone retained |
| `media_references` | id PK; asset_id FK media_attachable_assets ON DELETE RESTRICT; owner_type allowlisted ASCII morph code; owner_key VARCHAR(191) binary; slot VARCHAR(96) binary; kind (`Primary`, `Embedded`, `VaultPin`, `Revision`, `LegacyPin`, `RecoveryHold`); owner_revision unsigned bigint; created_at. UNIQUE(owner_type, owner_key, slot, asset_id), INDEX(asset_id, id), INDEX(owner_type, owner_key, kind). Primary slot cardinality checked by typed owner pointer/action; no polymorphic owner FK is falsely claimed |
| `media_aliases` | id PK; namespace; canonical_legacy_path VARCHAR(255) binary; asset_id FK media_assets RESTRICT; classification/trust flag. UNIQUE(namespace, canonical_legacy_path). A normalized URL/storage spelling resolves to one physical identity; aliases are not independent deletable objects |
| `media_operations` | id PK; operation_key CHAR(64) ASCII binary UNIQUE; kind (`ConsiderRetirement`, `DeleteBytes`, `InvalidatePublicCache`, optional `VerifyIntegrity`); asset_id FK media_assets RESTRICT nullable for cache work; source_type/source_key/source_revision nullable diagnostic fields; mutation_uuid CHAR(36); state; attempts unsigned int default 0; available_at; lease_token_hash nullable; lease_until nullable; last_error_code VARCHAR(64) nullable; last_error_class VARCHAR(128) nullable; last_error_at nullable; created_at/updated_at/completed_at. INDEX(state, available_at, id), INDEX(state, lease_until, id), INDEX(asset_id, kind, state). No serialized model/connection/callback or unfiltered exception/SQL bindings |
| `cms_mutations` | mutation_uuid PK; actor_id nullable diagnostic FK/policy plus stable actor binding digest; action/owner_type/owner_key; expected_revision; payload_digest BINARY(32); resulting_revision; committed_at; result_expires_at; optional safe result metadata. Idempotency is same key + same payload/actor/action; conflicting reuse rejects. Persist in business tx, including delete result. Retain compact key/binding/action/payload digest/commit/result-expiry tombstone permanently; only result metadata is prunable |
| Domain columns | `revision BIGINT UNSIGNED NOT NULL DEFAULT 0` on six CMS owner tables and settings revision strategy; nullable typed photo_asset_id/image_asset_id FKs to media_attachable_assets RESTRICT on six tables and site_settings for image values. Keep old path columns as read/migration compatibility projections initially, not writable independent authorities |
| `cms_locks` | name VARCHAR(96) binary PK, revision default 0. Preseed Notice `publication:bar` and `publication:popup`; optionally settings singleton and coarse cross-feature mutation lock. Lock rows with FOR UPDATE; no expiring cache lease as publication truth |

Typed primary FKs and embedded/pin refs both block admission-parent removal. Duplicating a primary ID in `media_references` is deliberate for a uniform inventory; synchronize both atomically. A mismatch leaks bytes or blocks GC and raises an integrity alert; it must never cause a falsely eligible unlink. Choose explicit owner morph codes, not caller-supplied class names.

Polymorphic reference rows are appropriate for embeds/settings/vault pins; typed primary FKs give stronger protection for the six normal image slots. Polymorphic owner deletion is not DB-cascaded: domain action removes refs explicitly; missing cleanup leaves conservative pins until reconciliation proves the owner disappeared. Future bulk deletes must use that action or be explicitly adapted, not assume Eloquent events run.

Admission-row recreation prevention is still an application/DB privilege boundary: FKs alone do not forbid a privileged caller inserting a deleted parent again. The protocol prohibits it. If stronger database enforcement is chosen, a narrowly scoped trigger or separate database principal/procedure may be evaluated, but no unverified Hostinger trigger/privilege capability is required by this report. Raw write compatibility remains OPEN REF-01.

## 13. Filesystem and public storage design

Future managed bytes: one canonical private root under `storage/app/private/media`, persistent across release directories. Proposed layout: `objects/<uuid-prefix>/<uuid>/<trusted-extension>` and `incoming/<uuid>/<random-writer-token>.part`. The canonical object key is never supplied by a browser; path ownership follows the registry. Use exclusive creation, no overwrite, a trusted root with no user-controlled/symlink children, full write/flush/close, size/hash verification, and a same-filesystem sealing operation before Ready. If no safe no-overwrite rename is available, write exclusively to the canonical key while Reserved and expose it only after close+verification+Ready; public serving never exposes partial Reserved bytes.

**Recommended publication variant:** the verified private object is the permanent serving source. A named read route resolves the stable asset ID and its committed publication/authorization policy, then streams the file with trusted Content-Type, nosniff, ETag and bounded cache policy. No post-commit move is necessary for correctness. Admin previews can read a Ready reservation using authenticated reservation authorization; browser form inputs reference its asset ID, never a raw staged disk path. Draft/unaccepted photos stay private. Successful public business references can be immediately served after commit.

An optional future immutable public copy/cache may improve throughput, but is not required for feature restoration and is not in the initial implementation scope. If introduced: unique temp copy, verify digest, no-overwrite publish, serve private verified fallback until complete, never move/delete the only source, and forbid publishing or recreating a Retiring identity. An expiring worker lease alone cannot fence a stale copy worker from resurrecting a retired path; a qualified physical-operation lock and permanent DB barrier are required. Thus the initial design avoids that extra state machine.

Current audit: config declares `storage/app/public` and `public/storage -> storage/app/public`; local `storage/app/public` and `public/site/img` exist, while `public/storage` was not present in the inspected local checkout. This says nothing about the live account's link. Current CMS writes only to public/site/img and feature subdirectories; PublicAsset tests `public_path`, and many views call `asset(path)` directly. Future IDs/serving resolver require adapting those consumers, social/canonical metadata and editor/picker URLs. Historical URLs remain valid without renaming files.

The private serving route is a design endpoint, not a deployed URL. No project URL is shared without Boost resolution. Existing public legacy files remain directly served during migration; their current exposure is not recast as private. There is no requirement to move every production image into private storage.

## 14. Upload sequence — all twelve decisions

| Step / question | Exact design behavior |
|---|---|
| 1. Initial landing | Native PHP upload temp first; validated data then application-owned private Reserved object/part. Front-controller missing-temp behavior stays controlled |
| 2. Name | Server generates UUIDv4 and a trusted type extension; reserve registry key before application write |
| 3. Collision | 122 random UUIDv4 bits plus UNIQUE and exclusive filesystem creation; collision fails/reselects a fresh identity without overwriting. Digest is integrity metadata, not a shared content-addressed deletion key |
| 4. Validation | Authenticate/authorize, request shape/native upload error, size/MIME/extension and image decode/dimension bounds before acceptance; verify complete staged bytes/hash before Ready |
| 5. Asset row timing | Durable reservation before write; Ready + attachable parent only after verified immutable bytes; business row only in business tx |
| 6. Business boundary | Lock domain owner/related rows; validate revisions/relations; lock selected asset admission; atomically business fields + primary/embedded refs + mutation receipt + required outbox |
| 7. Visible when | Admin reservation preview after Ready with permission; public current asset only after committed business/public reference. No file existence inference |
| 8. Commit failure | Existing row/reference stays; no destructive compensation. Retain prepared bytes; query mutation receipt from fresh DB if outcome uncertain. Never resend non-idempotent create blindly |
| 9. PHP dies after commit | Complete selected bytes already exist; business/outbox/receipt persisted together. Minute scan finds work even if no queue push/callback ran |
| 10. Promotion failure | Recommended variant has no required post-commit promotion. Sealing failure before acceptance rejects upload and leaves existing reference intact. Optional future cache-copy failure serves canonical private bytes |
| 11. Retry/reconciliation | Retry by durable mutation/asset/op ID and payload digest. Scanner resolves Reserved/Ready orphans, ledger leases and byte integrity; no transaction-generation heuristic |
| 12. Staged paths/public transition | No arbitrary staged-path business values or public URL. References use Ready asset ID; resolver serves canonical complete bytes immediately after acceptance; unreadable files raise integrity alert/safe display fallback without claiming repair |

Intake creates internal DB state even if the business transaction later rolls back. This is intentional orphan bookkeeping, not partial creation of a Course/Blog. The helper never rolls back intake to infer business failure. A Ready-but-unattached reservation has an expiry/grace; GC must acquire admission lock and check current references before retiring it.

For multi-image Branding, prepare all requested new assets first. If the last fails, old settings stay untouched, earlier Ready reservations become retryable/orphan candidates; none are immediately deleted in an exception handler. The entire accepted settings/reference/mutation/outbox batch then commits together.

## 15. Replacement sequence and line-by-line crash analysis

Assume current A, owner revision r and media slot version v. The browser submits an explicit intent: preserve, remove, choose asset ID or new upload, plus expected relevant revision. An unchanged legacy path is preservation-only, never a command to restore stale A.

| Boundary | DB/file result after crash or failure |
|---|---|
| Read form showing A | No authority from browser snapshot; A remains current |
| Reserve B | Internal nonpublic row only; A unaffected |
| Write/verify/seal B | Complete B or partial private reservation; A unchanged; no A deletion |
| Mark B Ready | B usable/attachable, still no business acceptance; unreferenced B can later retire under barrier |
| Begin business tx and lock owner | Refresh current owner; stale expected media version conflicts, never overwrite winner |
| Lock admissions for old/current and B in deterministic order | Reject Retiring/Deleted or mismatched token; no file changes |
| Business SQL changes slot A -> B | Uncommitted B visible only to owner; rollback restores A; admission lock held |
| Synchronize all owner primary/embedded refs | Add B/remove only owner A refs; any peer A refs survive; rollback atomic |
| Insert ConsiderRetirement(A), cache work and mutation receipt | Same actual tx; outbox cannot survive a failed business update independently |
| Before/inside COMMIT | Outcome may be unknown. Keep both; resolve same mutation key on fresh DB, never compensate or control another root |
| COMMIT durable | Current B can be served immediately; A remains bytes during grace and while any reference exists |
| Process dies before notification | Ledger scanner recovers; successful replacement doesn't depend on enqueue |
| Worker considers A | Current zero-ref/admission barrier proof; if shared/legacy pin or incomplete coverage, retain |
| Barrier commit A -> Retiring | New A references forbidden. If barrier cannot commit, no unlink |
| Unlink A then completion | Missing bytes under permanently closed admission safe; duplicate worker repeats absence check and completes |

**Proof for admitted references:** (a) request staging never touches A; (b) business failure cannot publish cleanup work for A; (c) selected B already has complete bytes before commit; (d) removal of one A reference is not permission to delete A; (e) permanent admission closure separates the SQL decision from unlink; (f) retries address the same immutable identity, never a reused pathname. A stale worker cannot delete C because its operation contains A's registry identity/key, not 'current image'.

Two B/C replacements from version v: first accepted transaction increments the media/owner revision; second fails with a normal conflict unless explicitly rebased to the new current state. Its prepared C remains orphan/retryable, and no A/B cleanup is committed for its failed change. Rebased C uses B as the actual predecessor. Text-only updates preserve current slot under lock; they must not assign photo/image from a stale validated full-form path.

## 16. Record deletion, reference removal and physical deletion

**Record deletion:** authorize, lock/validate current revision, apply domain relationships, remove only that owner's references, delete owner and its slug history/pivots in one business transaction, persist cleanup considerations/cache/mutation receipt. Rollback restores all SQL and no physical work ran. Successful delete returns normal success; physical cleanup may be pending.

**Image removal:** owner remains; slot becomes null/fallback and only relevant refs are detached. Schema/domain required logo/hero/favicon rules remain validation rules. Not all branding images are currently removable; retain the catalogue's required/removable distinction rather than invent deletion rights.

**Vault delete:** require Admin, resolve ID/legacy alias, reject protected/in-use items. Remove its intentional vault pin only when product permits; synchronously check business references under admission lock. Accepted deletion request hides item from library and records retirement consideration. If another attachment wins first, refuse or report still in use; never detach unrelated business references to force deletion. Purge applies the same protocol per candidate, with batch bounds and actual accepted/pending counts.

**Physical delete:** only DeleteBytes worker after committed Retiring, with canonical managed key and no admission parent; never controller, rollback callback or model observer. `ENOENT` is idempotent success for a retired object. Permission/I/O error leaves Retiring + retry/Attention. Unknown filesystem type/symlink/key mismatch quarantines the operation rather than deleting arbitrary bytes.

Shared exact paths/aliases resolve to one asset ID. Distinct files containing identical bytes remain distinct objects; no deduplication adds shared-file ambiguity. Course/Blog history rows contain slugs, not byte paths, and are not media pins unless a future content revision actually stores media. Current six CMS models do not use SoftDeletes; Contact/JoinNow do, with no primary media slot. If revisions/soft deletion are later added, retained rows keep R until explicit permanent purge.

Historical public objects remain LegacyRetained until their reference closure is proved. Manual cleanup can be legitimate for audited imported runtime objects; static/protected/uncertain legacy bytes must never become eligible from a filename pattern or file age alone.

## 17. Durable ledger/outbox and atomicity

Required work is a database fact, not an in-memory afterCommit closure. A normal InnoDB commit can atomically include business update, complete reference mutations, mutation receipt and operations **only when all use the same actual connection/session/transaction**. Passing a connection name while ambient Eloquent relationships use another store is insufficient.

Operation keys: `sha256(kind | namespace | asset-id | mutation-uuid | source-slot/revision)`, deterministic for retries of the same accepted intent. Retirement produces one permanent `DeleteBytes` identity per asset, distinct from repeat ConsiderRetirement hints. Cache work is keyed by domain/mutation revision and coalescible. New detach after an earlier consideration found an asset referenced must create a new consideration or the periodic unreferenced scan must revisit it; a completed old hint cannot suppress all future cleanup.

Claims are acquired in a short worker-owned transaction using row lock and conditional state/token update. Commit the claim before slow I/O. Completion/error uses matching token; expired/stale worker cannot mark someone else's claim done. Physical safety comes from immutable identity + permanent admission closure, not lease exclusivity. No request afterCommit callback is required; an optional callback may enqueue only an operation ID after root commit as a best-effort wakeup. Installed Laravel callbacks and queue after-commit dispatch are in-memory, so process death before dispatch is recovered by polling. [Laravel queue transaction timing](https://laravel.com/framework/docs/13.x/queues).

Keep completed operations and optional mutation result metadata at least 90 days initially, sized by observed volume; retain Attention/unresolved records until resolved. **Permanently retain every compact committed mutation-key tombstone** with actor binding, action, payload digest and original result expiry. After the result window, the known old request key rejects as expired rather than being silently accepted again; pruning result metadata must never make its UUID look new. A matching replay within the window returns the original safe result without repeating business SQL. Asset tombstones/alias-to-retired identity barriers likewise remain permanent, independently of ledger pruning. Log bounded error class/code, correlation ID and timestamps; no plaintext upload token, image content, SQL bindings or full exception body in staff UI.

## 18. Queue and minute-cron execution model

Use both durable ledger polling and optional database queue jobs. A direct bounded minute media reconciler is the recovery owner; queued jobs speed processing only when existing WorkerSafety/ConsumptionCoverage qualify the actual selected connection, physical store, logical queue and timeout. Do not invent a queue name without configuring/qualifying consumption coverage. No `queue:listen`/daemon requirement.

| Policy | Initial design value / behavior |
|---|---|
| Minute work budget | Approximately 20 seconds direct scan, at most 100 ledger claims or 100 orphan candidates, whichever budget expires first; one local file per deletion action |
| Scan ordering | Indexed `(state,available_at,id)` / `(state,lease_until,id)`; keyset cursor, bounded batch; no recursive full disk scan each minute |
| Retry | Backoff 1, 5, 15, 60 minutes, then up to 6 hours with jitter; initial Attention after 10 failures/24h persistent failure; retain bytes/state and alert |
| Claim lease | Initially 120 seconds for bounded operations, DB UTC clock; renew only between bounded units, not indefinite single file work |
| Queue timeout | Existing 60 seconds, retry_after 90 seconds only when actual timeout is qualified; dedicated media units target substantially below 60 seconds |
| Overlap | Scheduler cache mutex reduces duplicate runs; DB claims/barrier remains safe if cache mutex expires/fails; stale physical operations still use immutable tombstone |
| Stuck reservation | Expired claim returns Pending; reserved ingest uses qualified physical writer coordination before expiry cleanup |
| Poison operation | Attention and diagnostic, no business rollback or destructive guessed repair; other assets proceed |
| Failed queue job | Job failure records evidence; durable operation stays retryable/Attention; pruning failed_jobs does not erase media ledger |
| Manual recovery | Inspect op/asset/reference inventory, repair permission/capacity cause, retry same op ID; no force-unlink or reopen retired asset |

Current queue config uses database `retry_after=90`, `after_commit=false`; current scheduler drains stop-when-empty, tries=3, timeout=60 every minute and has `withoutOverlapping(10)`. Do not change inquiry mail/topology silently. `--max-time`/application budget are between-job/cooperative bounds, not proof a blocked syscall is interruptible. A killed local delete can be retried safely after process death; enforceable wall-clock/resource limits must still be measured on target. No claim of universally exactly-once jobs: queues are at-least-once, operations idempotent.

Per-minute polling usually adds up to one cron interval plus backlog to **cleanup**, not successful image visibility in the recommended variant. Missed cron retains garbage safely; monitoring detects backlog/last-success age. It must eventually recover without a daemon. File-integrity/reconciliation batches run less frequently (hourly/daily cursor sweeps), and catch-up is bounded. Shared-host cron/process limits determine final budgets in qualification.

## 19. Reference safety and cleanup race proof

### 19.1 Audited reference locations

| Existing table/column | Current use and future protection |
|---|---|
| `courses.photo` | Typed primary asset ID + synchronized ref; old string alias projection |
| `blog_posts.image` | Same |
| `course_categories.image` | Same |
| `teachers.photo` | Same |
| `testimonials.photo` | Same |
| `notices.image` | Same; image changes participate in display_version |
| `site_settings.value` | Every value, not only type=image/catalogue IMAGE_KEYS; exact paths and embedded references, plus typed ID for primary image settings |
| `courses.description`, `courses.course_outline` | Persisted sanitized content + extracted local asset IDs atomically |
| `blog_posts.content` | Embedded refs |
| `f_a_q_s.answer` | Embedded refs; FAQ is currently allowed and cannot be omitted |
| `notices.subtitle` | Embedded refs |
| `teachers.bio` | Embedded refs |
| `course_categories.description` | Embedded refs |
| Additional string/JSON fields | Current old scanner does not enumerate all: Course fit_note/aeo/schema_markup, Testimonial content/SEO columns, ServicePillar summary/bullets/cta_url/schema_markup, other metadata/links can contain local URLs. Future extractor must classify accepted local media references in all renderable fields, including JSON-LD and links, or permanently pin unknown references until resolved |
| Static Blade/config/baseline content | Catalogue static fallback paths and protected originals; explicit permanent pins; migration never guesses unused from DB only |
| Historical/soft-deleted/revision content | No CMS revisions now; retain actual future reference-bearing history and recovery holds; slug_redirects alone has no media column |
| Other DBs sharing bytes | Already-open peer tests establish the hazard; see namespace rule below |

String paths alone are insufficient: multiple spellings, absolute same-origin URLs, query/fragment, rich HTML and stale selections need stable identity. Canonicalization must decode HTML entities, distinguish approved same-origin paths from external URLs, remove URL query/fragment for identity, handle known storage aliases exactly, reject traversal/encoded separators/NULs and preserve case-sensitive physical identity on Linux. Do not equate all lowercase basenames. HTML/JSON parsers, not the current narrow regex or substring LIKE, produce admitted reference sets. Unrecognized local constructs are conservatively pinned/rejected for new writes with a meaningful validation message; existing content must not be silently deleted.

### 19.2 Exact barrier protocol for admitted references

1. Reference creator locks registry/admission for asset a using current locking read; validates Ready, immutable metadata and namespace; inserts typed/ref FK while lock held, in the business transaction.
2. GC locks the same asset in its own short transaction. Use a **current** locking reference read, not an old REPEATABLE READ snapshot/count cached by an earlier query. Scan typed FK slots as well as refs; admission-parent DELETE with RESTRICT is the final SQL constraint.
3. If any reference/pin exists, defer. If zero and grace elapsed and coverage complete, delete the admission parent, mark registry Retiring and insert DeleteBytes atomically. A foreign-key conflict means retain/retry, never force.
4. Commit. Only then may the worker unlink the exact immutable key. New inserts targeting absent admission fail. Tombstone is irreversible; a duplicate unlink cannot harm a newly referenced incarnation because that incarnation cannot exist under the old key.

If attachment locks first, GC waits and then sees/reference-FK rejects retirement. If GC commits first, attachment fails admission and must choose/reupload a fresh object; it cannot resurrect a stale URL. This works under qualified READ COMMITTED or REPEATABLE READ with explicit current locking reads; it does not depend on gap locks accidentally protecting a count query. MariaDB FOR UPDATE must be inside a transaction to establish the intended InnoDB locks. [MariaDB row locking](https://mariadb.com/docs/server/reference/sql-statements/data-manipulation/selecting-data/for-update), [Laravel pessimistic locking](https://laravel.com/framework/docs/13.x/queries).

### 19.3 Raw compatibility and peer closure — unresolved

**OPEN REF-01:** the historical RV29 probe writes raw asset strings directly into `SiteSetting.value` with type=text, including query-builder writes in arbitrary rollback callbacks. An FK registry does not automatically protect those strings. Adding only primary IDs/observers, or rewriting the test to use the new reference service, is not proof that the old durable-reference outcome is preserved. A reconciliation scanner after unlink is too late.

All supported write entry points in section 5 must synchronously maintain R, including maintenance forceFill/save, upsert/bulk paths, FAQ, generic Settings and embedded content. Options for the final compatibility closure are: a fully specified managed-content write gateway with adapters and enforceable rejection of raw local-media assignments, or qualified database enforcement for retained raw compatibility, or conservative permanent retention for legacy namespaces until converted. An arbitrary new managed-path SQL write outside R cannot be safely supported concurrently with automatic GC by a path scan alone. This report has not established which raw/direct mutation contract must remain available, nor qualified a DB enforcement mechanism on Hostinger. **Do not activate managed GC/purge before this is resolved.** This is an incomplete-design gate, not a proposed final feature disablement.

**Peer rule:** new managed bytes belong to one registry namespace/database authority. Named connections to that same database obey its FK barrier. Independent test/staging/other databases receive separate physical roots/namespaces; they cannot silently share GC authority over production bytes. Existing cross-database shared legacy bytes are LegacyRetained, with explicit external pins until ownership/import is proven. If production truly needs multiple independent DBs referencing the same deletable object, use one shared authoritative reference registry protocol across them or retain those objects; scanning only currently open peers is not a complete durable inventory. No tenant model is introduced for this single-institution application.

**Unregistered orphan rule:** no-row plus old mtime is not deletion proof. Ingest registers before write. Scanner adopts a canonical key with a durable tombstone under the same unique key before deleting unknown managed leftovers; concurrent registration conflicts/waits and must restart with a fresh ID. Unknown public/legacy files are not assumed owned leftovers. A slow writer is coordinated as in section 11; mtime/expiry alone never fences it.

## 20. Concurrency model — C1 through C10

All safe conclusions below depend on closing OWN-01/REF-01 and implementing the admission protocol; they are design traces, not executed concurrency results.

| Case | Interleaving and required result | Structural reason |
|---|---|---|
| C1 Two Course image replacements | Both prepare B/C at v; transaction B locks Course and commits v+1; C locks current row and rejects stale v. A remains until GC, B stays referenced, C becomes orphan/retryable. Rebase C explicitly then uses B as predecessor | Locked current state + expected media/owner revision; no stale submitted pathname assignment; cleanup addresses asset IDs |
| C2 Image replacement and text edit | Text intent omits slot change and preserves locked current asset. If text field baseline conflicts, show conflict; nonconflicting text can merge after validating field revisions. It cannot restore old A | Intent-based allowlist, preserve current slot, conditional revisions; full-form hidden old image is not new selection |
| C3 Delete and replace | Lock current owner and expected revision. Delete wins: replacement gets missing/stale owner, no business/outbox changes; its B remains private orphan. Replace wins: stale delete conflicts; rebased delete detaches current B atomically | Owner serialization and revision; FK/pivot effects with owner SQL; no file deletion in either request |
| C4 GC and new reference | Attach first commits FK/ref and GC cannot remove parent. GC first commits admission removal/tombstone, attach fails. A never reopens and no stale browser can choose it | Same registry/admission lock + RESTRICT FK + permanent barrier |
| C5 Duplicate worker retry | Both see same operation/asset key; only current claim can complete DB state, but either duplicate unlink of Retiring key is harmless. No new object uses that key | Immutable keys/tombstones + conditional lease-token completion; no exactly-once assumption |
| C6 Death after commit before enqueue | Request SQL/ref/receipt/outbox already durable, selected complete bytes already exist; scanner eventually finds Pending op | Outbox atomic with business transaction, notification optional |
| C7 Reserved job then death | Database queue expires reservation; ledger lease expires; another worker retries exact ID. Business data never rolls back and cleanup eligibility is not lease-derived | Queue retry semantics + durable operation + irreversible barrier |
| C8 Unrelated reconnect | No shared attempt, compensation closure or native-generation capability exists in media. Reconnect on unrelated connection changes neither registry nor object. Workers use fresh explicit SQL contexts | Durable IDs instead of captured PDO/root; separate owner sessions |
| C9 Caller-owned root around CMS/service | SQL-only participant neither starts nor ends root; owner refs/outbox are pending with caller SQL. Caller rollback discards them, leaving B as prepared orphan; caller commit publishes all. Different connection root untouched. Caller owns any savepoint | No lifecycle calls in participant; same actual business session. Arbitrary native-root replacement inside facade remains OWN-01, not cured by depth checks |
| C10 Slug/history + media + FAQ in one request | Lock current owner, derive predecessor slug/photo from locked row, write current slug/history/FAQ/derived labels/ref/outbox/revision/receipt together; failure after any SQL restores all | One explicit ordinary owner transaction; SlugRedirectService must be connection-explicit instead of ambient; no media afterRollback callback |

Lock order must be one application convention across feature actions, global replacement and import: optional coarse CMS mutation/domain lock first; related Category/Teacher/Course domain rows in agreed type/ID order; owner rows in that order; selected registry IDs in sorted ascending order; admission/ref rows; outbox. Notice publication lock rows precede its domain rows; moves between bar/popup lock both in sorted order. GC locks only asset/admission/ref/operation rows and must never acquire an owner lock afterward. A preliminary unlocked read may discover lock IDs but every value/relation is revalidated after acquiring locks.

A coarse `cms_locks` row serializing writes is a serious initial simplification for this small institutional CMS and is included as an option within B: short SQL-only transactions avoid high traffic contention, and it reduces cross-feature rename/global replacement deadlocks. It does not replace asset admission/FKs or revisions, and must never be held during upload/copy or public reads. Later finer locks require evidence, not assumed throughput improvement.

Deadlock retries apply only to deterministic SQL-only owner transactions, using the same prepared bytes and mutation UUID. No retry closure repeats a file move, mail send, callback or non-idempotent external effect. Nested callers decide retry at their own boundary. Unknown COMMIT acknowledgement is resolved by the mutation receipt; a retry competing with an unresolved in-flight commit waits on unique receipt/owner locking and then returns the one result or commits once if the old work actually reverted.

## 21. Crash recovery model and administrator UX

### 21.1 Observable UX

| Operation | Normal response and visible media | Temporary failure |
|---|---|---|
| New image/create | Normal successful save after root commit; new verified image immediately available via resolver; admin library item exists with stable ID | Validation/sealing before commit fails visibly; no business row partially created. Ready orphan may be offered to authenticated same actor for retry |
| Replacement | Normal saved record shows B immediately; A bytes retained for shared refs/grace, not shown as current fallback unless an integrity fault occurs | SQL failure preserves A; no success fiction. Unknown commit shows reconciling result tied to mutation UUID until fresh DB outcome known |
| Image removal | Current slot cleared/fallback immediately after commit; cleanup pending invisibly unless staff opens library details | Shared bytes remain; physical error does not undo successful remove |
| Record delete | Record/history no longer selected after commit; success message; bytes reclaim asynchronously | Domain rule/stale revision rejects before deletion; cleanup backlog remains operational status |
| Vault delete/purge | Protected/in-use item gives ordinary reason; accepted candidates show removal pending and disappear from selectable list; counts distinguish accepted and actually reclaimed | Permission/I/O failure gives retry/attention in admin media status; other supported CRUD continues |

No public staged path, no normal containment 503. A successfully accepted image does not wait for cron because the canonical bytes are already complete. Optional post-commit cache invalidation can be delayed; it cannot delete the selected object or repeat the business mutation. Cache work belongs in the ledger for crash recovery and preserves the accepted Course operational-cache-failure behavior: saved data remains saved, subsequent keys can still be attempted, and diagnostics do not overwrite the primary persistence exception.

Public media access is separate from draft preview: only committed eligible public references grant public serving. Vault uploads without a published business reference remain selectable/admin-previewable; this is a privacy improvement but an explicit compatibility change for staff copying raw URLs. If the product requires a public library URL, add an explicit committed public-vault pin/action under authorization; guessing an opaque ID is never authorization. No supported upload capability is disabled.

Serving evaluates the current owner's public eligibility, including Category visibility and scheduled Blog/Notice times; an image FK alone does not publish a draft. Public grant/withdrawal actions and status/featured/publication paths must update `first_public_at`/`public_grace_until` under their owning SQL boundary when a retained legacy public URL policy is needed. The first field records prior publication only and must never itself grant indefinite public access. Explicit public-vault pins are distinguishable from ordinary private VaultPin records through their admitted slot/policy. Future scheduled eligibility can be evaluated at read time without a publication daemon; any grace bookkeeping is recoverable ledger work and must not falsely expose a never-published asset.

Cache/page staleness does not create durable DB authority. Initially retain superseded public bytes at least seven days, longer than measured public cache lifetimes, and retain Revision/RecoveryHold pins where required. Public serving of a superseded previously published object may remain valid during that grace by a durable retained-public-access flag; never derive it from a guessed filesystem path. After permanent retirement it is no longer selectable; a stale cached page can receive a safe fallback/404, but current committed references must still have exact bytes. External social crawlers may cache longer than any finite grace; stable IDs and explicit historical pins are needed where long-lived image URLs are product promises.

### 21.2 Reconciliation actions

| Disagreement | Safe convergence |
|---|---|
| Reserved row, no bytes | Expire/cancel under writer coordination; retire without business reference |
| Reserved row, complete bytes | Verify native metadata/hash and authenticated ingest provenance before Ready; otherwise retire/quarantine; never auto-publish |
| Ready row, no refs/pins | Respect ingest/grace window; perform barrier retirement; no mere age-based unlink |
| Ready referenced row, bytes missing/corrupt | Integrity Attention; keep DB reference/protection, restore exact bytes from matched backup under controlled repair; no silent reference switch or delete |
| Pending outbox, lost queue push | Claim from scanner, execute same op ID |
| Claimed op, expired lease | Return Pending/reclaim; stale worker completion fenced; physical idempotency retained |
| Retiring row, bytes present | Retry DeleteBytes; admission cannot reopen |
| Retiring row, bytes absent | Complete op/state to Deleted; duplicate absence is normal |
| Deleted row, bytes reappear | New bytes under old tombstone are never authoritative; investigate stale writer/deploy/restore cause, safely reclaim under same tombstone |
| Local bytes, no registry | Only managed namespace adoption/tombstone protocol; legacy unknown files retained/inventoried |
| Pointer/ref mismatch | Pin/Attention and repair transactionally; do not infer zero refs from the incomplete representation |
| Registry from newer DB with older restored files | Detect before release acceptance; matching restore set or explicit verified object repair; no blind scanner deletion |

Process death is covered by the ledger; power loss/filesystem/DB storage durability is not magically solved by `rename`. Qualification must verify write flush/close and available fsync behavior, matched backups and host durability guarantees. A DB commit cannot atomically guarantee a file survives a host disk failure. No other proposed disk-based option has that guarantee either; this report distinguishes recoverability from cross-resource atomicity.

## 22. Historical G03/RV attack matrix and acceptance deltas

Status codes: **N/A proposed** means the old authority path is removed in the specified new boundary, subject to implementation evidence. **Still applies** means the business/file invariant needs a new explicit regression. **OPEN** means a significant compatibility question prevents sign-off. Every original external probe remains unchanged as historical evidence; a future mechanism-delta ledger must link each obsolete internal assertion to an equal or stronger outcome assertion.

| Historical failure/control | Possible in proposed architecture? | Structural reason / unresolved condition | Required future regression |
|---|---|---|---|
| G03 native commit -> reconnect -> rollback-manager compensation | N/A proposed for media consequence | No rollback compensation/manager wrapper; committed refs protect immutable bytes | Independent durable row/path/hash before/immediately after reconnect and after caller replacement rollback |
| G03 native `commit`, `rollback` with no replacement | Still relevant DB outcome | Media doesn't infer rollback/commit from native flags | Both native outcomes retain exact bytes until admitted GC; preserve primary exception |
| G03 `commit-disconnect`, `rollback-disconnect`, `active-disconnect` | N/A proposed compensation; ownership OPEN | Disconnect not deletion authority; SQL-only participant has no disconnect lifecycle | No physical deletion on retirement; original session remains caller-controlled where retained |
| G03 `commit-reconnect-foreign`, `rollback-reconnect-foreign`, `active-reconnect-foreign` | Media safe by design; owner adapter OPEN | Worker gets op ID only; ordinary top-level wrapper must not roll back refreshed foreign root | Foreign PDO/native root/sentinel pending before caller completion; exact original exception |
| G03 `commit-same-pdo-fresh`, `rollback-same-pdo-fresh` | N/A proposed media authority; OWN-01 | Same-PDO equality never authorizes media lifecycle; top-level callback escape must be closed | Same-PDO newer root remains active/non-durable to independent peer |
| G03 `commit-replaced-pdo`, `rollback-replaced-pdo` | Same | No media capture of PDO; owner-only composition specification required | Replacement root untouched; pointer/hash outcome preserved |
| Disconnect retirement callback throws | Still applies to exception semantics | No compensation before/after callback; secondary error cannot change media authority | Exact primary object and durable byte preservation |
| Clean owned root/child rollback | Still applies with timing delta | DB rollback correct; B remains prepared orphan, GC later eligible | No business/ref/outbox survives child/root rollback; eventual exactly eligible deletion, not immediate unlink |
| Normal committed upload | Still applies | Complete bytes precede accepted reference | Independent peer reference + exact checksum, usable URL immediately |
| Nested retirement with later reference then throw | OPEN raw compatibility; admitted path safe | No synchronous rollback deletion; later reference must enter R before GC | Preserve hash before caller completes and after durability; exact primary |
| Missing private scope/recreated public savepoint | N/A proposed media proof | No private-marker receipt authorizes delete | Losing/reusing public marker cannot cause media unlink or caller-root lifecycle calls |
| Intact private scope with public-name reuse | N/A old mechanism; ordinary savepoint behavior applies | Media does not issue scope SQL | Caller-owned child rollback exact SQL, parent preserved, eventual orphan GC |
| Copied surviving sibling compensation closure borrows receipt | N/A proposed | No compensation closure or receipt exists; ops bind immutable IDs | Replayed/stale operation cannot retire a live referenced sibling asset |
| Begin-listener child staged/pending before refreshed marker | OWN-01; N/A file compensation | Byte preparation has no native transaction callback; business owner has deterministic SQL boundary | No pre-start listener crosses owned boundary; earlier refs/pending caller SQL retained |
| Begin-listener owner direct/rich reference before marker | OPEN raw compatibility | Durable ingest precedes business tx; R completeness still required | Both direct and rich reference protect staged bytes through failure |
| MySQL public fallback/recreated marker cleanup proof | N/A proposed | No savepoint fallback produces delete authority | No fallback receipt used; ordinary DB error propagated |
| Original private-scope/fallback first Throwable | Still applies primary-error policy | No diagnostic cleanup replaces primary | Exact exception instance with injected rollback/log failures |
| Independent peer direct/rich reference veto | Still applies; namespace closure required | Common DB registry or legacy external pins; open-peer scan alone insufficient | Independent sessions same DB plus independent legacy DB pins retain exact bytes |
| RV14 rollback-event-created references | Admitted path safe; raw path OPEN | No rollback deletion; created reference locks admission | Reference before/after rollback listener throw survives until caller chosen outcome |
| RV15 caller-root callback batches/sequences | Same | Eligibility depends on committed R, not callback enumeration | Root and nested multiple callbacks/multiple assets; fresh roots never replay destructive work |
| RV16 reentrant persistence / ancestor commits pending child | N/A SQL-only participant; owner OPEN | Participant never commits ancestor/child; no arbitrary helper callback in owner closure | Pending child sentinel remains non-durable, parent/child chosen outcome correct |
| RV17 true physical commit return/destructor and manager/PDO replacement | OWN-01 | Registry cannot protect foreign SQL; exclusive deterministic owner must remove entry opportunity | Destructor/listener/native replacement challenge of every adapter; ordinary owned failure still atomic |
| RV18 native/prepared SQL/root generation changes | N/A media-generation requirement | No media root/generation to counterfeit | Retained COMMIT/START statements, same handle active->active, no media lifecycle calls/delete authority |
| RV19 afterCommit/committed callback creates new root and throws | N/A stale media control; callback contract applies | Old request does no compensation after durable commit; worker context unrelated | Original business/ref durable; new sentinel pending untouched; same primary |
| RV20 persistence throws after native replacement | SQL-only safe; wrapper OWN-01 | No participant rollback; wrapper otherwise remains counterexample | Same/different PDO and foreign savepoint remain until caller completion |
| RV21 newest-peer callback binding | N/A callback-owner dependency | Durable outbox uses explicit business connection | Peer B commit cannot publish A's pending op; A rollback removes its own outbox |
| RV22 compound triggers, SQL literals/comments/trailing API-specific SQL | N/A parser witness | No first-keyword classifier or generation parser | Ordinary SQL works; ownership boundary rejects lifecycle SQL by API construction, not unreliable parsing |
| RV23 balanced late child rollback | Caller-owned SQL requirement | No media-owned boundary; compliant caller can manage children | Exact parent work/normal commit remains; no foreign lifecycle calls |
| RV24 mutation-owner registration/default drift | Still applies explicit SQL ownership | Business/ref/outbox passed same context, no ambient facade | Switch defaults/latest peer before each write; all SQL stays owner database |
| RV25 native/EXPLAIN/statement-class controls | N/A media witness; ordinary compatibility applies | Stock PDO behavior retained; no custom statement wrapper | Attributes/constraints unchanged; no native-generation API required |
| RV26 execution-owner drift through first/middle/final rich query | Still applies namespace ownership | Worker uses registry namespace, not closure default | Actual executed connection evidence through all reference checks and completion |
| RV27 Category image replace/caller rollback/shared peer | Still applies | Category/derived Course/ref/outbox same tx; old shared ref blocks GC | Both bytes intact before commit; rollback exact state; committed unshared old eventually deleted |
| RV28 Notice destroy/caller rollback/shared peer | Still applies | Logical delete/ref/outbox atomic; file worker separate | Notice/version state restored on rollback; shared/peer bytes retained |
| RV29 exact direct/rich Settings; two later callbacks; multiple uploads | OPEN REF-01 for raw writes | ID/FK table alone misses raw Settings text; admitted callbacks safe | Exact durable reference/hash all nine existing provider shapes; no use of type=image-only scan |
| RV29 root equivalent/reference-then-throw/arbitrary-no-reference | Still applies; raw clause OPEN | No callback-time unlink; orphan GC independent of arbitrary callback ordering | Hash at callback boundary; survivor ref; safe eventual cleanup for truly unreferenced objects |
| RV29 pending peer hides prior durable reference | Still applies legacy pin | Separate DB snapshot cannot prove absence; retain explicit peer namespace pin | Peer rollback restores its ref while bytes intact |
| RV29 surviving staged sibling | Still applies | Separate admitted refs; caller rollback only its SQL interval | Survivor remains durable/hash-correct; retired child's orphan eventually reclaimed |
| RV30 Course/Blog framework-fresh root | OWN-01, NOT claimed solved | Plain DB wrapper still rolls back callback-created root | Both models: level/native-active/owner-only sentinel; caller alone commits; exact primary; original model/history outcome |
| RV30 same-PDO native-generation and different-PDO replacement | Same OPEN | Only SQL-only participant is structurally lifecycle-free; public model adapter unresolved | Both variants before caller completion, no generation heuristic |
| RV30 foreign child versus genuinely owned child | Same OPEN | Child ownership cannot be guessed from numeric depth | Foreign child preserved; genuine owner child rollback restores model/history and completes idle |
| RV30 success/owned-failure/deleted-event failure | Still applies with hook compatibility OPEN | Success deletes owner/history together; old arbitrary deleted-event atomicity needs adapter decision | All eight provider outcomes for Course and Blog; no 'never rollback' shortcut |
| Operational cache failure after durable commit | Still applies | Ledger records invalidation, no file compensation | Accepted success/ref bytes persist; remaining keys attempted/logged; programming error not falsely classified outage |
| Old-file unlink error after durable replacement | Still applies | Retiring+retry operation, never business rollback | B/ref durable; A remains or absent safely; Attention evidence |
| Multi-Branding preparation fails late | Still applies with cleanup timing delta | Earlier reservations retained private; settings transaction not begun | Old settings/all old hashes exact, incomplete B never admitted, eventual orphan bound |
| Malformed path/replace arrays (GA01) | Still applies validation | Structured intent/ID shape validated before staging | 422 for arrays/nested/int/bool; old DB/hash snapshot exact; optional null means ordinary upload |
| Exclusive filename collision/static protected paths | Still applies | UUID UNIQUE + exclusive key; legacy/static pins | Existing bytes never overwritten/deleted, forced collision rejected safely |
| In-memory instance state after delete rollback/uncertain commit | Still applies | Reload/discard by verified mutation result, not media clone as DB truth | Same-instance retry behavior specified, old history/relations correct; uncertainty not false success |

The G03 transition provider's twelve exact datasets are individually named above. Its remaining parameterized staged/rich/peer cases are represented by their own rows. RV29's `rollbackBatches` provider covers `exact-direct`, `rich-settings`, `two-later-callbacks`, `multiple-uploads`, `peer-reference`, `pending-peer`, `root-equivalent`, `reference-then-throw`, `arbitrary-no-reference`; none is omitted. RV30's Course/Blog provider covers `success`, `owned-failure`, `fresh-root`, `native-generation`, `different-pdo`, `foreign-child`, `owned-child`, `deleted-failure` for each model.

Broad historical owner tests also cover bootstrap/setup ambiguity, callback listener interfaces/wildcards, failed callback restoration, sequential roots, cross-route active ancestors, multiple independent connections, parser-failure revocation and safe ordinary trigger/EXPLAIN work. These map to OWN-01/explicit SQL context/no media parser and remain in the future regression scope. This report is not an assertion that rewriting the probe to omit its hard native/root outcome is acceptable.

Immediate failed-upload compensation and immediate physical unlink assertions necessarily change to safe eventual GC. The owner already accepts temporary bytes; cleanup is still required to converge. Tests must retain their existing DB atomicity, primary exception, peer/durable hash, protected/shared and foreign-root assertions. Old generation/receipt/internal WeakMap assertions become new lifecycle-free-participant/ledger/barrier assertions with a case-by-case ledger. No blanket historical skip or deleting a test is authorized.

## 23. CMS feature mapping — concrete adaptation scope

| Feature/action | Plain DB transaction | Stage/registry | Ledger/finalization/cleanup | Concurrency/domain rules |
|---|---|---|---|---|
| Course create | Course + FAQ pivots + primary/embedded refs + mutation/outbox | New photo optional; chosen legacy/default admitted/pinned | Cache and cleanup considerations; bytes already usable | Category/Teacher existence/labels under domain locks, native slug unique/history conflicts, inactive staff defaults |
| Course update | Preserve accepted locked content/FAQ/history/inquiry/testimonial behavior | Explicit photo upload/select/remove supported; text intent preserves current slot | Old asset consideration in same tx; no old callbacks/compensation | Expected version; FAQ omission preserves, explicit empty/null/marker clears; inactive already-assigned policy; photo based on locked row |
| Course delete | Owner + slug redirects + course_faq/blog_course cascade + inquiry/testimonial association semantics + detach R | None | Consider retired photo/embedded refs after logical commit | Revision + owned SQL adapter; course_id null-on-delete historical names retained; no accidental relink by name |
| Blog create/update | Post/category string/publication time + blog_course + slug/history + R | Optional image/remove/select and embedded image admission | Cache, old primary/embedded considerations | Current row/revision, native collation/suffix width, active-or-existing Course relationships, scheduled publication visibility |
| Blog delete | Owner/history/pivot + R removal | None | Deferred image/embedded cleanup | Direct model compatibility OWN-01; no stale delete |
| Category create/update | Category + derived Course category/category_slug + R | Image supported | Cache and old-image/description considerations | Parent domain lock prevents Course assignment/deletion race; slug rules; preserve public active-child promotion |
| Category delete | Under parent lock validate **all** linked Courses absent; delete+detach R | None | Image/embedded cleanup | FK RESTRICT/actual schema remains final rule; alert text must not falsely imply only active Courses count |
| Teacher create/update | Teacher + derived Course.instructor + R | Photo and bio refs supported | Cache+superseded photo/bio work | Teacher domain lock/read current name; Courses attaching concurrently serialize and use committed name |
| Teacher delete | Teacher + FK null teacher_id/related consistency + detach R | None | Photo/bio cleanup | Existing instructor label retained as historical text unless explicit product decision; no delete of linked Courses |
| Testimonial create/update | Explicit course association + historical course_name + R | Photo optional/remove/select | Cache+old photo/embedded content work | Course lock/current name; explicit unlink stays null, never infer from matching string; revision |
| Testimonial delete | Owner + R | None | Photo cleanup | Revision/row lock; other Testimonial/Notice shared refs protect asset |
| Notice create/update | Notice/status/schedule/peer deactivation/display_version + R | Image supported | Cache+old image/subtitle cleanup | DB publication lock rows replace expiring cache correctness lock; bar and popup/standard surfaces; future schedule must not displace live; bump once for current public content/activation/reset, preserve zero trigger settings |
| Notice toggle/delete | Toggle version/peer semantics or owner+detach | No upload for toggle/delete | Durable cache/cleanup | Same publication locks even empty tables; direct toggle participates in revision; delete cannot race update |
| Branding text/contact/CTA | Catalogue-authorized settings batch + relevant embedded refs | No upload needed | Durable settings/public cache invalidation | Admin-sensitive catalogue; explicit omissions preserve; revision for multi-key form; preserve actual CTA rules |
| Branding image batch | Same settings/primary/embedded/ref tx | Prepare up to 11 new files before SQL, register selected aliases | Superseded consideration per slot; all-or-nothing acceptance | Lock singleton/keys; enforce required/removable catalogue; stale batch conflict |
| Branding/vault global replace | Discover affected owners provisionally, then lock coarse/domain/owner rows in section 20 order, lock sorted asset admissions, revalidate references and update admitted exact primary/settings slots and R atomically; restart SQL selection if discovery changed | B prepared once, reused across admitted references | A cleanup only after all refs/pins gone; B vault pin | Current operation replaces exact primary settings/model references; embedded links to A remain pinned unless an explicitly validated rewrite is requested. Increment affected owner revisions and Notice display_version when public image changes; no bulk-update bypass of these effects |
| Vault upload | Registry + durable VaultPin + mutation receipt; no business owner required | Complete private Ready B | Cache work; no automatic GC of intentionally retained unused library item | Admin/Staff upload permissions retained; explicit pin separates chosen library item from failed orphan |
| Vault delete/purge | Drop intentional pin for legitimately unused candidates, barrier under lock | None | Durable DeleteBytes, bounded batches, truthful pending/reclaimed counts | Cannot delete in-use/protected/uncertain legacy; no cached usedAssets authority |
| Media upload/replace/delete/cleanup | Uses same vault services; existing replace/delete routes through Branding | Same | Same | No alternate file sink, direct service auth/context validation |
| FAQ/noncontained content | FAQ/pivots + extracted R | Editor Media endpoint prepares assets | Detach embeds creates cleanup hints; cache durable | Must integrate before GC activation, even though not currently contained |
| Maintenance/seeder/import | Own controlled DB tx + ref synchronization | Existing file import, no renaming needed | Import audit/repair considerations | All forceFill/upsert/bulk paths adapted; production baseline seeder protection retained |

Every currently contained feature has explicit transaction, media, worker, concurrency and domain responsibilities. There is no 'same approach probably works' exemption. Plain text edits can use ordinary SQL with no byte staging but still need reference extraction if they contain local media links.

## 24. Existing media migration and backward compatibility

1. **Inventory offline/read-only design stage first:** enumerate DB direct/embedded values, static references, protected asset manifests and actual file aliases; record path/size/hash and missing/ambiguous cases without publishing sensitive content. Current audit did not query production rows or claim its exact inventory.
2. **Expand schema without selecting IDs yet:** create registry/admission/ref/aliases/outbox/revision columns. Default all imported files to LegacyRetained/protected pins, automatic legacy deletion off.
3. **Backfill in restartable small batches:** map existing path to a canonical verified physical identity, create registry/alias/admission rows, fill typed slots and refs. Do not infer shared identity merely by same basename/digest. Missing files become integrity Attention + retained original path, not an invented good asset. Unresolved aliases remain pinned.
4. **Implement dual-read, one-write:** new managed writes use IDs + atomic R and derive compatibility path/URL; legacy reads keep current static URL. Existing embedded legacy URLs continue working. No new raw string writer is permitted to evade reference synchronization once the boundary is activated.
5. **Controlled release window:** quiesce admissions and retire old request/worker processes; finish delta backfill and locked reference reconciliation; compare every committed slot/ref/alias and original file hashes; then activate new writers and readers together. Old callbacks/ownedUploads/receipts cannot survive into the new release.
6. **Enable managed GC only after REF-01 closure and repeated inventory parity:** new namespace can retire safely. Legacy objects remain retained until their complete same-database/static/external inventory and file ownership are proven, then qualify eligible groups for the same barrier. A finite legacy set can remain pinned without unbounded *new* orphan growth; legitimate purge still works for proven objects.
7. **Keep migration reversible at the application level initially:** old paths retained; additive tables and bytes not removed. Never roll back to historical advanced/PFS mode on Hostinger. A safe rollback build either reads new IDs or uses valid compatibility projections while GC paused and full media inventory retained.

No mass renaming, downtime requirement beyond bounded process cutover/delta verification, or rewrite of every historical HTML field. Historical production `public/site/img` and storage-public URLs remain valid. A legacy public filename containing a runtime-looking timestamp is not automatic ownership proof. Protected user assets/reports/probes stay unchanged.

New private `/media/<opaque-id>` URL projection is compatible with generic `asset(path)` only after request rules and PublicAsset existence checks are adapted; current `PublicAsset::path()` would otherwise test the virtual route as a local file and fall back. This concrete consumer issue belongs in migration acceptance, not an assumption that replacing database strings alone updates the UI.

## 25. Feature-by-feature containment retirement

All stages below are future conditional work. **Do not delete `EnforceReleaseContainment` now, and do not flip release_containment=false:** that selects the old custom MySQL/PFS factory and committing listener. Future normal stock factories must be independent of emergency admission flags. Transitional per-feature routing flags can admit reviewed new implementations while old advanced direct helpers stay guarded/unreachable.

Every row requires: implement the new boundary and its direct API adapters; add meaningful regression/failure tests; qualify on native MariaDB 11.8.9/PHP 8.4 with genuine denied PFS account; obtain fresh independent review; **only then** remove that feature's HTTP containment predicate. Feature-local rollback retains its block until requalified; it never re-enables the historical PFS-dependent route.

| Sequence | Feature gates and acceptance evidence | Remove only after acceptance |
|---|---|---|
| 0 | Close OWN-01/REF-01/STOR-01 design; core registry/admission/outbox/serving/GC proof; FAQ/Settings/maintenance coverage installed before any destructive managed GC | No broad feature unblock yet |
| 1 | Course create/full update/delete, FAQs/history/derived names, schema, exact foreign-root controls, real photo success/removal/replacement and failure hashes | Course store/update-media/destroy blocks, preserving current content path |
| 2 | Blog complete CRUD/category/course sync/history/schedule/embeds, direct delete/caller controls | Blog store/update/destroy |
| 3 | Category complete CRUD/image/derived fields/deletion-assignment race/public eligibility | Category store/update/destroy |
| 4 | Teacher complete CRUD/photo/bio/instructor consistency/FK deletion race | Teacher store/update/destroy |
| 5 | Testimonial complete CRUD/photo/explicit association/unlink/shared refs | Testimonial store/update/destroy |
| 6 | Notice complete CRUD/image/publication/scheduling/monotonic version/zero trigger settings/toggle race | Notice store/update/destroy; retained toggle adapted |
| 7 | Branding text/contact/CTA/multi-image atomic batch/cache/permissions | Branding update |
| 8 | Registry-backed vault upload/global replace/delete/purge and Media upload; every writer/ref location integrated, no alternate destructive helper | Branding storeAsset/destroyAsset/purgeAssets and Media store |
| 9 | Full no-PFS native historical/outcome qualification and independent review of combined candidate; fresh factory/cache/process gate | Retire broad policy entirely or retain default-off emergency switch |

Library intake can be internally developed before Course integration, but normal endpoint unblocking still follows independent acceptance. Cleanup maturity is a prerequisite for claiming final full media functionality, not a indefinitely deferred optional feature. A safety emergency switch may stop admissions/GC on an actual incident; it cannot be the expected daily operating state.

## 26. Media-specific security

- Preserve Admin/Staff authorization, verified sessions and CSRF. Existing Staff creation defaults to inactive/draft/nonfeatured; services require an explicit authorized actor/context and allowlisted action, not merely absence of HTTP middleware. Worker actor is system-scoped to ledger IDs, never arbitrary model/path input.
- Validate raw upload errors and shapes before MIME work, retain existing CaptureHttpRequest unavailable-temp 422 and PHP body 413 behavior, enforce dynamic 512–10,240 KiB image policy and actual lower web limits. Validate fileinfo MIME, trusted extension, decoded raster dimensions and total pixel bounds to prevent decoder resource exhaustion. Do not trust client basename or MIME declaration.
- Current upload rules allow JPEG/PNG/GIF; current `PublicMediaPath` also permits SVG/WebP and runtime regex permits SVG. Do not introduce executable SVG upload. Preserve known trusted static SVG via LegacyRetained/ProtectedStatic identity; new untrusted SVG requires separately specified sanitization/rasterization and CSP serving, not extension approval alone. WebP additions similarly need explicit validation/product scope; no dependency change now.
- Private Reserved/draft files never served through public/storage or a web-accessible quarantine. No direct PHP execution in uploads; route sets known Content-Type, nosniff and safe disposition, no user-supplied response headers. Do not make random naming the confidentiality policy.
- Canonical roots are deployment-owned; reject `..`, decoded traversal, NUL, absolute drive/UNC paths, wrappers, external schemes and user-controlled directories. lstat/realpath checks plus symlink exclusion and trusted parents are necessary; a path check alone is subject to time-of-check/time-of-use if another actor can replace a parent. Hosting filesystem coordination must be qualified, never solved with chmod 0777.
- Object keys and aliases are unique, immutable and namespace-scoped. No stale queue payload carries a writable destination pathname. Lookup asset ID -> trusted registry key before any I/O; Retiring is irreversible.
- Upload tickets bind actor, asset public ID, scope/expiry and metadata digest. Revocation/expiry cannot revoke an already committed reference; it only stops future admission. Stale signed/request data does not bypass current revision or admission locking.
- Parse local URLs in HTML/JSON without fetching remote content, preventing new SSRF behavior. External URLs are never cleanup targets; same-origin legacy aliases are explicitly mapped.
- No tenant machinery: one institution. Separate test/staging roots exist for ownership safety, not a multitenant product redesign.
- Error UI shows safe code/correlation ID, no upload path/private token/SQL/exception bodies. Audit records asset ID, actor/action/revision and bounded error class/code. Existing unrelated auth/security work remains outside scope.

## 27. Performance, storage and backup estimates

These are capacity formulas and initial policies, not measured production traffic forecasts.

| Component | Estimate / bound |
|---|---|
| Validated image size | Current default 2 MiB, configurable 0.5–10 MiB; actual PHP body/upload limits may be lower |
| Branding batch | 11 image keys: up to 22 MiB default or 110 MiB configured maximum, before web limits; no full request accepted beyond validated limits |
| Incoming staging | At most one writable part + one sealed object per active upload when sealing by copy; preferred same-file seal has approximately one image payload. Bound concurrent reservations/actor quotas and free-space reserve before allocation |
| Ready failed-upload orphans | Initial unbound ingest expiry 24 hours, plus two-interval observation/coordination; stronger deletion proof still required. Approx growth = accepted failed images/day * mean bytes * retention days + active incoming |
| Superseded committed objects | Initial seven-day grace plus actual shared/revision/recovery refs. At 20 replacements/day and 1 MiB mean, seven-day unshared backlog about 140 MiB, purely illustrative |
| Inodes | Approximately one file per complete object plus active parts and sharded directories; library pins/legacy originals dominate persistent count. Do not make one empty directory per worker attempt forever |
| Ledger | Roughly 1–3 small operations per mutated media slot plus cache work; at 100 mutations/day, 90 days is order 9,000–27,000 ops, not millions. Index/error payload sizing measured after implementation |
| Registry/ref DB | Order 0.5–2 KiB per object/ref/operation row including indexes is a planning allowance, not a MariaDB measurement. A few tens of thousands rows typically means tens of MiB; UUID/alias indexes and blob-free schema keep bounded growth |
| Upload latency | One private write, image validation/decode and streaming hash, then short SQL. No queue round-trip required for current-image availability; avoid hashing large files inside locked business tx |
| Reference queries | Indexed asset/ref lookups, not LIKE scans over every HTML field per unlink. Batch extraction/backfill is separate; error pins can temporarily increase retention |
| Cron | Bounded indexed batches and local unlink; daily cursor inventory/hash sampling. Scan resume cursor and pending age prevent unbounded full scans each minute |
| Backup | Must include registry/ref/outbox/mutation data, all referenced managed bytes, retained legacy bytes and recovery holds; include Reserved data for planned retry if promised. Immutable bytes support incremental backups; DB dump alone is insufficient |

Alert at 70%/85% measured disk or inode budget, oldest pending age above 15 minutes, last successful cron above five minutes, repeated integrity/Attention failures, and orphan bytes/count above the agreed reservation budget. Suggested thresholds require target calibration. A capacity refusal for new uploads is a normal operational error, preserving old data; avoid a blanket all-CMS 503. Failed deletion never silently resets backlog counters.

Garbage reclamation rate must exceed sustained incoming orphan/superseded rate; otherwise raise batch/budget within measured account limits and diagnose failures. Vault pins are intentional content, not garbage; staff deletion/purge remains the product reclamation control. Retained permanent tombstone identities grow with unique uploads but are compact and do not retain payload bytes. Ledger/error retention is bounded; unresolved pins need monitored resolution, not invisible indefinite orphan growth.

Backup/GC race: pin the DB backup's referenced asset IDs before physical cleanup or quiesce mutation+GC for a matched capture. Capture manifest and copy exact hashes before releasing holds. A long-lived dump without GC coordination can reference bytes deleted after its snapshot. Restore uses the matching DB/media pair, pauses GC, reconciles inventory and verifies references before serving. Do not restore an old admission row into a live namespace with still-running stale workers; controlled restore retires old processes and uses verified fresh namespace/operation policy.

## 28. Migration design and MariaDB implications

No migrations are created or run in this phase. Planned additive groups:

| Group | Design | Online/rollback considerations |
|---|---|---|
| M1 Registry + attachable + aliases | Empty new InnoDB tables, binary identity keys, constraints | Creation obtains metadata locks; not a business transaction; safe additive retention on rollback |
| M2 References + operations + mutation receipts + cms_locks | FKs/indexes, initial publication lock rows | Table creation/additive; deterministic lock seed separate from DDL; do not mix DDL/business DML |
| M3 Domain primary ID/revision columns, grouped by owner | Nullable IDs initially; revision default 0; exact unsigned types | ALTER may need metadata locks/copy even if some adds are instant. Do not assume INSTANT/LOCK=NONE for FK/index additions on MariaDB 11.8.9. Rehearse on actual schema sizes |
| M4 Validation/index/FK completion | Backfill then validate constraints, add needed indexes and restrictive FKs | Bounded paused writer interval if online lock budget exceeded; lock waits must abort safely rather than hold traffic indefinitely |
| M5 Authority cutover / later contract cleanup | Enable readers/new writer adapters; optional removal of writable legacy projection only after acceptance | Application rollback boundary changes after managed writes; dropping registry/ref tables then is unsafe and must not be offered as normal down() |

Expect roughly 4–8 migration files in future implementation, depending whether domain tables are altered separately for lock windows. Backfill is a resumable command/action with checkpoints and collision/missing-file audit, not one huge transaction or nontransactional data rewrite inside DDL. No existing migration is rewritten; existing fit_note/slug_redirect prerequisites remain required.

MariaDB implicit commits mean migration DDL cannot share the business/ref/outbox transaction; isolate migrations before traffic cutover. Failed DDL can still commit preceding transaction work, as MariaDB documents. [MariaDB implicit transaction boundaries](https://mariadb.com/docs/server/reference/sql-statements/transactions/sql-statements-that-cause-an-implicit-commit).

Defaults: new primary IDs nullable until backfilled/optional-media semantics; revisions NOT NULL 0; operation attempts 0; timestamps and states explicit. Existing nonnull legacy paths are never blanked merely because backfill failed. Database equality/collations for existing slug uniqueness/history remain as accepted; identity/path keys use binary semantics to avoid accidental case/accent alias collisions. Index lengths must fit InnoDB under actual charset; use ASCII/binary UUID and allowlisted short morph codes.

Rollback before cutover: new empty/additive schema can be retained inert. After new ID references are committed: keep schema and bytes, use tested compatibility build/forward fix. After bytes are deleted: a down migration cannot recover them; only matched backup can. Admission/tombstone tables are not automatically dropped in destructive down() on business data. This is an explicit intentionally limited rollback, not a false claim of reversible physical deletion. Release migration policy remains normal `php artisan migrate` in separately authorized work; no production fresh/force commands are introduced.

## 29. Test and failure-injection program — not executed

### 29.1 Required harness

Future PHPUnit classes, generated through Artisan in an authorized implementation phase. Use factories, isolated synthetic DBs/files, independent raw PDO observers and real image bytes/hashes. Fast SQLite checks support validation but cannot qualify InnoDB FK/admission/savepoint/race behavior. Use MariaDB 11.8.9/PHP 8.4/no-PFS account, native web upload transport, independently concurrent CLI processes and crash injection that actually kills only task-owned processes. Do not use production.

No new test/script is authored or run in this design-only phase. The normal 'every change tested' instruction is satisfied here by report structure/scope/preservation verification; runtime code/testing enforcement applies when implementation is authorized. No Pint is run because no PHP is modified.

### 29.2 Boundary matrix

Each test asserts I1–I15 as applicable, independent durability and exact bytes, not just a status code or successful worker exit.

| Injection boundary | Expected invariant/outcome |
|---|---|
| Before native/request staging | Controlled invalid upload/no mutation; original asset unchanged |
| After durable reservation, before writing | Reserved internal row only; no public file/reference; expiry converges |
| During partial staging write | Reserved unservable part, no current ref; writer coordination prevents scanner race |
| After staging before verification | No attachable parent/public grant; old reference untouched |
| After complete hash/seal before Ready SQL | Complete private orphan/reservation; reconciler verifies/provenance or retires, no auto-publication |
| After Ready/admission before business tx | Usable B with no business ref; A still current; later barrier checks live reservation/ref |
| Before transaction | No business/ref/outbox change; Ready B retry/orphan |
| After business SQL before ref synchronization | Owner rollback restores business; no external worker can observe uncommitted selection; bytes retained |
| After reference SQL before outbox insert | All business/ref work rolls back together; no cleanup work survives |
| After outbox insert before receipt/commit | Business/ref/outbox/receipt all committed or all absent; no partial acceptance |
| Immediately before commit | A protected; B complete; no physical operation |
| Native commit acknowledgement lost | Fresh observer+mutation UUID resolves one committed result; both bytes retained while uncertain; no foreign rollback |
| Immediately after commit | New current ref + complete B + durable outbox; process death cannot delete B |
| Before queue push/reservation | Minute poll recovers op; new image immediately serveable |
| Queue job reserved then killed | Queue/ledger lease reclaim; duplicate execution safe, no completed+failed business contradiction |
| During promotion/seal before acceptance | Partial private bytes never admitted; A remains. Recommended variant needs no post-commit move |
| Optional copy promotion after commit | Private canonical B still serves; duplicate/copy mismatch never overwrites/deletes source; optional extension must qualify stale-worker fencing |
| After promotion/seal before state update | Unaccepted Reserved complete bytes; reconciliation verifies; no fake Ready |
| During cleanup reference check | Attach-before waits/blocks barrier; GC-before admission rejects attach; current locking reads, no snapshot absence proof |
| After admission DELETE before tombstone/outbox/commit | Rollback restores admission, no unlink occurred; partial FK transaction not physical authority |
| After barrier commit before unlink | Retiring permanent; no new refs; scanner/worker retries |
| Immediately before unlink | Revalidate correct immutable key + committed Retiring; no caller transaction needed |
| During unlink/I/O error | Retiring and retry/Attention; no business rollback or reattach |
| After unlink before operation completion | Bytes absent with closed admission; duplicate unlink/absence completes safely |
| Worker timeout, lease expiry while old worker resumes | DB completion fenced; any repeated delete is retired immutable key only; no Ready/source mutation |
| Duplicate jobs with different lease tokens | One valid DB completion; both physical outcomes idempotent; no new incarnation |
| Scan old no-row object while ingest registers | UNIQUE reservation/tombstone conflict; registration loses/restarts, never select deleted key |
| Scanner expires slow active upload | Qualified writer lock/cancellation protocol; no recreation or admission after retirement |
| Reference extraction misses unknown local URL | Fail/pin before GC; no unlink; test all HTML entities/absolute aliases/JSON/Settings type=text |
| Raw callback writes managed path outside gateway | Exposes REF-01 if accepted untracked; no false green from only primary-FK checks |
| In-transaction hook rolls back root and starts foreign root | Exposes OWN-01 if facade retains hook; assert foreign sentinel active/pending and exact exception |
| After logical owner delete SQL, before history/ref SQL | Atomic rollback restores owner/history/pivots/refs; physical bytes unchanged |
| After history/ref deletion, domain failure | Same; both Course and Blog, direct and HTTP owner APIs |
| Cache error after durable business commit | Successful durable data/ref unchanged; invalidation recoverable; programming error not hidden |
| DB unavailable during worker | No new physical deletion unless permanent Retiring decision already known/verified; retain unknown eligibility |
| Permission/disk/inode exhaustion during staging | No old asset lost or partial reference accepted; capacity diagnostic, bounded part cleanup |
| Matched backup while GC races | Recovery pins/quiescence retain every dump-referenced object; restore hash comparison |
| Restore older DB while stale worker runs | Release procedure rejects mixed generation; no tombstone re-adoption without controlled fresh namespace |
| Replay mutation UUID after result metadata pruning/expiry | Permanent compact tombstone remains; expired result rejects without new business SQL/file acceptance; conflicting payload/actor/action never borrows the old result |

### 29.3 Retained and adapted suites

Retain `CourseSelectiveContainmentTest`, existing CourseManagement/CourseCreation/CourseFaqPhaseA/Migration/SlugRedirectHistory/production-data tests, all G03 and Ge0r2/21/22/31–313 ownership/media classes, Category/Notice concurrency/trigger tests, Admin Branding/SafeDeletion/CmsSynchronization/asset-survival suites, GA01/security-media/permission tests, public media/social/SEO/rendering tests, and queue G09–G13/R3/connection/coverage/worker safety outcomes. No removal of original tests/probes.

New native suites should include registry+FK admission, ingest/reservation serving, all writer/reference extraction coverage, source-owner adapter/composition, replacement/deletion/global vault semantics, outbox retry/reconciliation, C1–C10 concurrent processes, all crash boundaries, legacy import/alias/matched backup. Expected scope: 12–20 new PHPUnit classes and roughly 180–300 focused cases/data-provider variants, revised after fixture inventory rather than promised as an exact assertion count.

Native qualification must positively deny four PFS queries under the actual application credential in the isolated lab, then observe zero required PFS runtime queries while exercising full restored features. Privileged setup/observer credentials must not enter application execution. Existing queue timeout/falsey-name/store/coverage rules remain intact; no bypass to consume an unqualified queue.

First run affected singular tests after every future test change, then feature group/native gates. Full default and one fresh randomized combined suite follow focused success and new integration concerns; preserve every red, do not repeat unexplained races into green. Case-by-case timing/mechanism deltas documented; no turning native cases into blanket skips. Fresh independent review uses equivalent outcome probes, including every historical foreign-root and raw-reference hard criterion. Full-suite permission/choice belongs to that future phase; none is run here.

## 30. Ordered implementation program and rollback boundaries

All phases after A0 are **conditional plans**, not authority to start implementation. Each feature's native and independent review gate precedes its unblocking.

| Phase | Invariant / source scope | Regression scope | Acceptance criterion | Rollback boundary |
|---|---|---|---|---|
| A0 Design closure | OWN-01 exact direct-model/caller/hook adapter; REF-01 all string/bulk/peer writers; STOR-01 ingest coordination and serving | Read-only counterexample design, exact original probe trace mapping | Independent design review resolves significant open safety questions without dropping outcome guarantees | Current 25de7cc remains frozen; no code |
| A Registry/admission/ledger | I1/I3/I11/I12/I14; proposed models/schema/indexes, explicit DB context/owner interface | Native FK race/tombstone/no-reopen/idempotency/SQL-only lifecycle tests | Atomic business/ref/outbox prototype and zero foreign lifecycle calls, with no PFS | Additive inert schema, no feature admission/GC |
| B Intake and canonical serving | I4/I5/I8/I13; staging/reservations/validation/read resolver/tickets/PublicAsset | Native HTTP multipart/partial/size/type/private preview/death/seal/collision tests | Accepted refs always point to complete bytes; Reserved/drafts inaccessible publicly | Retain private prepared bytes; old read paths still valid |
| C Reference closure/import/recovery | I3/I6/I15; all content writers incl FAQ/Settings/commands/seeds, aliases/pins/dual read | Raw Settings text, rich/JSON URL variants, peers/static/backfill restart/mismatch tests | Every supported write admits R atomically; unknown legacy pinned; independent closure audit | GC off, additive pins/legacy paths retained |
| D GC/outbox worker/reconciler | I7/I8/I11/I12; claims/delete worker/scan/cron/manual retry | C4–C8, stale duplicate ops, death before/after unlink, ingest scan race | No current/shared reference can lose bytes; missed minute converges; bounded orphan backlog | Pause claims/GC and preserve tombstones/outbox/bytes, no reopen |
| E Course integration | I2/I4/I6/I9/I14; controller/request/action/slug-delete adapter/FAQ/derived relations/revisions | Accepted Course correction + entire Course historical outcome/photo/delete/missing-schema set | Native no-PFS complete Course functionality and independent review, no accepted FAQ/caller regression | Feature-local admission block; preserved accepted content path/compatible schema, never historical false flag |
| F Blog/Category/Teacher/Testimonial | Same invariants; four controllers/models/requests/direct adapters/public consumers | Each concrete row of section 23 + relation/slug/default/shared/lock races | Each feature independently qualifies before block removal | Per-feature rollback compatible readers; old paths/tombstones retained |
| G Notice | Atomic current publication/version; DB lock rows + notice action/toggle/reader | Bar/popup/schedule/activation/zero values/version+image/C3 races and browser trigger tests | Exact public version and activation semantics under concurrency; independent review | Keep notice compatible reader and feature-local mutation gate |
| H Branding/Media | Full text/contact/CTA/multi-image/vault add/replace/delete/purge; library UI/intents | 11-key failures, permissions, global exact slots/embeds/Notice versions, purge races | Full supported staff workflow, truthful pending UX, no physical endpoint sink | Feature-local gates, vault pins and prepared bytes retained |
| I Combined native safety qualification | All I/C/attack/boundary matrices and queue/public compatibility | MariaDB/PHP8.4 no-PFS focused and combined/default/random outcomes, original-probe delta ledger | Zero unresolved integrity/ownership failure, actual target-like serving/cron/storage evidence in lab | Freeze candidate, no target deployment; forward fix failures |
| J Fresh independent implementation review | Exact commit/artifact/source/evidence review | Independent outcome reproduction and preservation | Independent acceptance of combined full-functionality candidate, precise limitations | Candidate remains local frozen; reject if unresolved P0/P1 |
| K Separately authorized GE-0V | Live target release/runtime/migration/backup/process gates | Actual target facts and controlled private qualification | Separate target/release acceptance, not implied by design/local review | Approved recovery point/compatible build; no automatic deploy |

Core recovery is developed before claiming final restored functionality, not postponed until after destructive endpoints are enabled. A phased feature release still uses shared core coverage: leaving FAQ/generic settings writers outside the protocol would invalidate every media feature's GC.

No calendar estimate is offered. Changes to dependencies are not required by this design; if an implementation discovers a necessary package, seek separate approval as the repository requires. The owner has not authorized any implementation phase here.

## 31. Engineering scope estimate derived from this source

| Scope | Likely extent |
|---|---|
| Current media controllers | Exactly eight: Course, Blog, CourseCategory, Teacher, Testimonial, Notice, Branding, Media |
| Additional content entrypoints | FAQ mandatory; SEO/ServicePillar review/adaptation for accepted local references; four mutation-maintenance command families + baseline seeders/import |
| Existing ownership files | 14 historical transaction/support/concern/interface/connector files plus InteractsWithAssets/HasSlugRedirects/provider; preserve as historical until new reachability/probe delta is accepted; retire runtime wiring only in new normal mode |
| Current owner models | Six media CMS models + SiteSetting; FAQ/ServicePillar reference adapters; slug/history service explicit-context adaptation |
| New database models/tables | 6 media registry/admission/ref/alias/operation/mutation models plus optional CmsLock model; 4–8 migration files, no files created now |
| New services/actions | Order 8–12 core classes: ingest coordination, byte staging/validation, asset resolver/admission, reference extraction/sync, explicit SQL owner/participant, outbox claims, GC, reconciliation/import; 6–8 domain mutation actions/adapters |
| Worker/commands | 1–3 jobs depending queue acceleration; 3–5 commands for bounded reconciliation/import/inspection/retry; scheduler additions while retaining existing queue guards |
| Requests/UI/public consumers | Roughly 10–14 request/rule classes; six resource forms + branding/library/editor picker and shared resolver/social metadata views. Initial inventory identifies ~15–30 UI/consumer files, exact count depends centralized URL adapters |
| Existing tests | Approximately 35–55 directly relevant classes require review/adapter additions/timing deltas; many historical tests remain unchanged in a historical lane. Entire suite retained |
| New tests | Roughly 12–20 PHPUnit classes / 180–300 cases+provider variants, native process/HTTP/restore harness work outside production |
| Overall source | Order 45–70 existing source/template/config files reviewed or adapted, plus 25–40 new models/actions/jobs/commands/migrations; ranges overlap and must not be summed as exact file counts |

This is a cross-cutting architecture replacement, not a PDO swap or three-controller correction. Biggest unknown scope is direct model/Eloquent event compatibility and full string-reference enforcement; stronger DB compatibility enforcement could add schema/trigger/provisioning work and target prerequisites. The existing accepted Course fix supplies tested behavior and ready schema, saving a re-investigation rather than being thrown away.

## 32. Unresolved questions and explicit proof status

| ID | Question / exact unresolved point | Needed resolution; does it block sign-off? |
|---|---|---|
| OWN-01 | How do public direct Course/Blog delete/deleteOrFail/quiet/force and controller calls preserve exact foreign-root and owned-failure semantics if arbitrary Eloquent/framework hooks retain native lifecycle authority? | Final deterministic/private SQL owner + explicit caller-composition + hook compatibility specification, with preserved RV30 outcomes. **Blocks implementation-ready design.** A stock wrapper is disproved by historical counterexample |
| REF-01 | How are raw SiteSetting text/local-media writes, query-builder/upsert/forceFill/embedded fields and legacy peers synchronously admitted, rather than detected after unlink? | Complete writer contract/enforcement/adapters; precise raw compatibility guarantee; independent RV29 trace proof. **Blocks destructive managed GC and overall sign-off.** FKs alone protect admitted refs only |
| STOR-01 | Is proposed private root/seal/writer lock/canonical streaming safe on actual Hostinger filesystem and both PHP identities? | Later native/target qualification of private access, locking, no-overwrite seal, symlink exclusion, flush/close/fsync limits. No runtime failure root cause inferred |
| PUB-01 | Should unused vault items have explicit public URLs, or authenticated preview until business publication? | Specify public-vault pin vs default private policy; all upload/selection functionality remains supported. Does not justify arbitrary draft leakage |
| MIG-01 | Exact production path aliases, external database sharing, missing files and static references? | Read-only inventory during separately authorized follow-up; LegacyRetained pins preserve current URLs meanwhile |
| OPS-01 | Cron limits/queue timeout/retention/alerts on target? | Qualify budgets and existing queue safety under PHP8.4; direct scanner fallback remains durable recovery, no daemon |
| REL-01 | Native ALTER locking/table sizes/old pending jobs and process retirement? | Later release rehearsal and matched restore; no schema rollback optimism |
| REV-01 | Field-wise merge vs whole-record stale-form conflict? | Default strict relevant revision conflict, preserve locked current photo for text-only intent; UX can refine without weakening I9 |

**ARCHITECTURE SAFETY NOT YET PROVEN** applies to the integrated registry/owner/reference/recovery design pending these closures and implementation evidence. The two significant OPEN items are concrete unresolved compatibility/proof questions; the remaining runtime observations are qualification gates, not claims that Hostinger cannot support ordinary SQL/media.

Historical native filesystem failures FS-01 remain **ROOT CAUSE NOT PROVEN**. EX-01, MV-EX and Saroj retain **ROOT CAUSE NOT PROVEN**. The production Course missing fit_note cause is already independently proven; this audit does not label that root unknown, rework the pivot or propose a different remedy. Known missing fit_note/slug history prerequisites remain release schema work outside this phase.

No claim that this eliminates all bugs, no fresh independent acceptance, no live-target parity or recovery certificate. This design intentionally avoids replacing PFS with another weak transaction identity heuristic; its open issue is closing the ownership API and reference admission boundaries.

## 33. P0 / P1 / P2 architectural risk register

These are potential architectural failure severities/design gates, **not newly reproduced production defects**.

| Severity / ID | Risk | Disposition |
|---|---|---|
| P0 OWN-01 | Ordinary transaction catch can commit/rollback callback-created foreign root if native handle/hook escape remains | Significant unresolved design gate; no implementation-ready verdict |
| P0 REF-01 | Registry zero-ref check misses committed raw/rich/peer string reference and unlinks its bytes | Significant unresolved design gate; no GC activation without synchronous closure |
| P0 DEL-01 | Reopen admission or recycle a retired key while old worker still has unlink authority | Design prohibits permanently; must prove database/application enforcement and restore/process behavior |
| P1 ORPH-01 | Scanner deletes slow in-progress unregistered upload | Durable reservation first + coordinated writer/tombstone adoption; Hostinger lock behavior unproven |
| P1 ATOM-01 | Outbox/ref written on ambient/other connection; business commit without required recovery work | Same actual SQL context; drift/adversarial connection tests required |
| P1 BYTE-01 | Selected asset declared Ready before complete durable bytes | Validate/hash/close/seal before admission; no required post-commit move; power-loss recovery qualification |
| P1 CON-01 | Stale forms/global replacement bulk updates bypass revisions/Notice display semantics | Explicit intent/revisions/domain actions; native C1–C10 and global replacement acceptance |
| P1 MIG-01 | Legacy alias/static/peer references incompletely backfilled; rollback build incompatible | Retained legacy pins, dual-read/single-write cutover, matched inventory and safe rollback build |
| P1 REC-01 | DB/media backup mismatched or old DB restore reopens tombstone under live workers | Backup holds/quiescence, matching manifest, process retirement/new namespace restore |
| P2 OPS-01 | Missed cron/poison op/log accumulation/inode pressure | Bounded scans/backoff/Attention/alerts/retention; recoverable backlog never false eligibility |
| P2 UX-01 | Staff sees 'file deleted' before asynchronous bytes reclaimed or stale form silently loses media | Clear accepted/pending/conflict statuses; successful CRUD uses complete bytes immediately |
| P2 PERF-01 | Private image streaming exhausts shared PHP request capacity | Measure serving/ETag/batch resolve; optional qualified immutable static cache later, no dependency on it for safety |

## 34. Exact next action, report verification and preservation

**Next action is a separately authorized design-closure/independent review of OWN-01 and REF-01 against the original frozen RV29/RV30 traces**, including the exact direct-model/caller contract and every raw/settings/embedded write entry. Specify and challenge the exclusive SQL owner adapter and synchronous reference gateway/enforcement before authorizing Phase A implementation. This audit does not automatically create that task, message another chat, begin implementation or GE-0V.

When those significant gaps are closed, authorize the phased implementation program with native denied-PFS qualification and independent review before feature unblocking. Hostinger Business Web Hosting remains the target. Keep `25de7cc` frozen and preserve its Course correction. No permission to push/merge/deploy/production migrations is inferred from accepting this report.

Verification for this documentation-only task: programmatic required-section/invariant/C1–C10/feature/boundary coverage checks, source/evidence input hash comparison, unchanged exact HEAD, empty tracked/staged diffs and whitespace/file-scope checks. Application tests are **NOT RUN**, intentionally: no runtime code changed, and the user prohibits test edits/implementation. Historical test counts are not presented as new results. No PHP formatter, artisan mutation, migration, cache rebuild, production read or worker process action was run.

Input preservation snapshot: 533 files across application/bootstrap/config/database/routes/tests/resources and existing GE reports/AGENTS/dependency manifests, sorted absolute-path plus SHA-256 aggregate `9B8F2309D0BB611062D5B193D6887F1196BB4BFF354FE2D5FA6137A55CF94589`. The final comparison excludes this newly requested report. This scope does not pretend to be a full rehash of vendor/node_modules, all ignored historical raw evidence, production or external assets. Existing protected public/original image manifests and external frozen probe identities are separately retained and checked without mutation. Final verification findings are appended after checks.

Final verification: all 35 numbered sections present in sequence; I1–I15, C1–C10 and all eight actual asset controllers present; Markdown tables/fences and trailing-whitespace checks pass. The original 533-file aggregate remains exact, with no missing/count/hash change; protected assets 25/25 and frozen probe paths 18/18 match their retained expected SHA-256 values. HEAD remains `25de7cccafc977cc021e1f780c50ec3d0928d2a3`, tracked/staged diffs empty. Git's existing CRLF normalization notices for the historical G03 report and favicon are informational; neither file's bytes changed. The only audit-created workspace artifact is this report. Application tests remain NOT RUN and no test pass is inferred from these documentation checks.

## 35. Final verdict

**FULL SHARED-HOSTING ARCHITECTURE DESIGN INCOMPLETE — SAFETY QUESTIONS REMAIN**

Recommend **Option B: immutable stable asset registry + FK admission barrier + durable outbox + complete reference admission + deferred deletion**, with sealed private bytes available before acceptance and lifecycle-free media participants. It gives a concrete shared-host-compatible replacement for transaction-dependent file compensation and supports full normal CMS/media functionality in the specified product mapping.

It is not yet defensible to claim the full integrated architecture proven feasible in design while OWN-01 and REF-01 remain unresolved under the exact retained historical guarantees. Those gaps concern **foreign transaction protection and durable reference completeness**, not a missing PFS substitute. Their resolution must not discard the accepted Course/FAQ behavior, reinterpret raw committed references as disposable, or permanently contain normal features. No impossibility conclusion or VPS recommendation follows from this incomplete verdict.

**ARCHITECTURE SAFETY NOT YET PROVEN.** No implementation, test edit, migration file, correction commit, push, merge, deployment, production action or GE-0V start occurred.
