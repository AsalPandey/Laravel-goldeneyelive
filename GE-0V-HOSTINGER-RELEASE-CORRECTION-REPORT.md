# Golden Eye — Hostinger conservative media retention release audit

Date: 2026-10-13, Asia/Katmandu. **Audit stopped before implementation under the owner's section 22 stop conditions.** Retaining orphan bytes is accepted; foreign database commit/rollback is not. No replacement witness was attempted. Evidence: `storage/app/ge0v-hostinger-release-correction/`.

## 1. Starting candidate

HEAD `68e646a55d51cf2de794dd2fd3b1a2c73a3f9f25`, branch `review/ge0r-r3-ir001-independent`. Tracked and staged diffs were empty at entry. This audit does not replace earlier G/Q, R3 or GE-0V evidence or infer a release pass from them.

The current G03 owners, installed Laravel transaction/queue integration and original external RV29/RV30 were examined. Governing G03, final G/Q and GE-0V reports previously read in this conversation remain inputs; their bytes are checked by the preservation manifest. Their historical results are not new executions. Laravel best-practices was applied, with a read-only rule helper; the installed framework supplies exact API behavior where Boost search-docs is not exposed.

## 2. Hostinger constraint

The owner has chosen Business Web Hosting. The supplied provider conclusion is that the application account cannot obtain the required Performance Schema reads. Prior read-only evidence identifies MariaDB 11.8.9 and an explicit PHP 8.4 binary. Those are preserved prior observations, not newly executed target checks. No production/staging environment was created or altered.

## 3. Old PFS dependency

`AppServiceProvider.php:37` binds the global mysql connector; line 38 installs the custom connection resolver. `UploadTransactionMySqlConnector.php:12` constructs `UploadTransactionMySqlPdo`. Its native generation observer reads own thread/current event plus transaction instrument and three consumers. `beginTransaction():94` requires that observer before native begin. Thus ordinary database queue and business transactions encounter the privilege requirement before their callbacks execute.

Commit and rollback also observe native completion. This is not an isolated cleanup query that can simply be removed from a compensation callback.

## 4. Database correctness versus media deletion authority

They are separate requirements. Preventing compensation from deleting bytes would address the physical-media half of G03 without establishing authority for subsequent SQL operations.

`UploadTransactionAttempt::confirmCommitOwnership():503` requires the original native generation before committing. `mayRollbackConnection():173`, `ownsNativeRollbackTarget():212` and `rollbackOriginal():361` restrict rollback to the original owner/interval. `HasSlugRedirects.php:44` uses this attempt for Course/Blog database deletion and slug-history atomicity, including operations with no uploaded file. Its catch path calls `mayRollbackConnection()` before `rollbackPending()`.

These are essential **non-compensation database responsibilities**. They still implement the owner's prohibition on touching a foreign transaction. This triggers section 22 independently of whether compensation is disabled.

## 5. Proposed conservative invariant

The requested policy is accepted as the design objective: no automatic physical deletion on rollback, reconnect, bookkeeping retirement or uncertain outcome without independent positive safe authority; otherwise retain bytes. No unavailable-as-success witness, artificial generation, borrowed receipt, depth/activity ownership inference or savepoint-as-equivalent witness is permitted.

The policy does not grant a stale helper permission to commit or roll back SQL. No implementation of the new policy is claimed here.

## 6. Owner-approved orphan tradeoff

An unreferenced orphan after failed persistence is an intentional acceptable degradation. The old positive automatic cleanup requirement no longer blocks this proposal. That change does not relax durable/peer media protection, primary throwable identity, ordinary owned database rollback or RV30 foreign-root preservation. No garbage collector is added.

## 7. Exposure and privacy analysis

Current uploads use `public_path($directory)` and are moved before database persistence. Destinations are `site/img`, `site/img/courses`, `site/img/categories`, `site/img/blog`, `site/img/notices`, `site/img/teachers` and `site/img/testimonials`. A known URL is publicly served independently of model publication or transaction state. Retention would extend that existing pre-commit exposure after failure.

Names are timestamp + five `Str::random` alphanumeric characters + server-derived extension. The client basename is not used. Installed `Str::random` uses `random_bytes`; five base-62 characters give 916,132,832 possible suffixes, approximately 29.77 bits. The timestamp narrows a guessed upload window. This is collision avoidance, not private-file authorization. No filename strengthening was performed.

Upload and Media Vault routes require authenticated, verified Admin/Staff; destructive vault actions require Admin. `MediaController::index` recursively lists files, including orphans, for those roles. The checked public rewrite configuration disables directory indexes conditionally; no unconditional live-host enumeration guarantee is inferred. Public requests do not route through model authorization for an existing static image.

Accepted inputs are CMS images, including teacher/student portraits and branding/review screenshots. Images can contain personal or unpublished content; image validation does not prove consent or non-sensitivity. No student document/private attachment upload path was found in this compensation family. Existing plain vault upload intentionally creates public unreferenced images. Therefore this audit establishes public orphan reachability, **not a newly demonstrated material sensitive-file disclosure**. It does not certify uploads as confidential or claim the dedicated exposure-risk verdict has been proven. A broader implementation must resolve any requirement that failed/draft personal images remain private; random naming cannot provide it. The database stop condition already prevents implementation.

## 8. Storage-pressure analysis

`SiteSetting` defaults to 2,048 KiB per image and clamps valid configuration to 512–10,240 KiB; invalid values fall back to default. Request rules and `CheckImageSize` enforce image size before move. Maximum accepted application file size is 10 MiB, with lower effective web/PHP request limits possible and not requalified here.

Ordinary single-image actions can retain at most one accepted image's payload per attempt. Branding update has 11 enumerated image keys: at most 22 MiB at the default limit or 110 MiB at the maximum, before lower request limits. For U retained accepted images and effective KiB limit L, payload growth is bounded by `U × L × 1024` bytes, plus filesystem overhead and possible failed-move reservations. There is no aggregate lifetime bound or proven remaining account quota.

The 16-iteration loop reserves an exclusive name; it does not retry database persistence or copy the full upload 16 times. Collisions do not overwrite prior files. Repeated user submissions, or repeated jobs that actually execute upload code, can create distinct files per invocation. No recursive duplication mechanism or new retry is introduced by this audit. No traffic forecast is invented.

Existing Admin `destroyAsset` and manually invoked `purgeAssets` call guarded `deleteAsset`; this is a cleanup mechanism, not an automatic orphan collector. Their PFS-dependent deletion context is part of the unresolved integration. Manual availability is not claimed as newly qualified on Hostinger.

## 9. Explicit dependency map

| PFS feature / linked mechanism | Consumer | Safety purpose | Still required under proposed policy? |
| --- | --- | --- | --- |
| Thread/event observation and enabled instrument/consumers | MySqlPdo `nativeTransactionGeneration` | Independent original root distinction after native/prepared/implicit boundaries | Not for unconditional byte retention; still supplies current SQL ownership guards |
| Pre/post begin observation | MySqlPdo begin; Attempt begin/dispatch/completedBeginning | Bind final native begin, PDO and logical record despite listeners | Ordinary framework begin needs no PFS; existing guarded-attempt ownership remains unresolved without it |
| Original generation / exact PDO | Attempt `mayRollbackConnection`, `ownsNativeRollbackTarget`, `rollbackOriginal`, release | Avoid rolling back or releasing state belonging to a newer root | **Yes, SQL protection remains; no accepted replacement is established** |
| Original generation at final commit | Attempt `confirmCommitOwnership`, commit dispatcher; MySqlConnection and MySqlPdo commit guards | Prevent stale/reentrant helper from committing a foreign root | **Yes, independent of physical compensation** |
| Post-commit generation checkpoint | MySqlPdo / rollback-manager commit / Attempt `completedNativeCommit` | Mark original work durable before callbacks; prevent later stale rollback | Yes for current attempt SQL lifecycle; byte retention alone can dispense with cleanup authority |
| Native interval/generation before and after rollback | ProvesUploadRollback createSavepoint/performRollBack | Distinguish successful original rollback from public fallback or logical retirement | Compensation proof could be retired; ordinary database rollback must remain correct |
| Origin-bound rollback receipt | Manager prepare/authorize/rollback; Attempt prove/consume authorization; Safety compensation callback | One-use permission for the exact physical cleanup callback | No permission needed if no compensation deletion occurs; never mint a substitute receipt |
| Root records and whole-batch retention veto | Safety roots/protectRollback; Manager retiringRecords; Attempt callback handling | Later sibling/arbitrary callback wins before destructive cleanup, retire originals before reentrant roots | Cleanup-only authorization could be removed; callback/SQL lifecycle cannot be discarded blindly |
| Generation around explicit file deletion | InteractsWithAssets `deleteAsset`, `destroyWithAsset`, `afterAssetCommit` | Do not borrow stale deletion context after hook/reconnect/native replacement | Explicit deletion must preserve its safety contract; current generation checks cannot silently vanish |
| Reference checks, ownership reservation, peer context | InteractsWithAssets direct/rich/peer scanners and deletion guards | Protect originating, peer, historical/static and in-use media | **Yes; independent vetoes remain required and unchanged** |
| Custom global PDO construction | Provider mysql binding/resolver and MySqlConnector | Makes native tracking available to all potential parent roots | Ordinary queue/batch/business transactions need no PFS intrinsically; removing registration alone breaks existing guarded consumers |
| Slug deletion guarded attempt | Course/Blog `HasSlugRedirects::delete` / deleteOrFail | Atomic deletion/history restoration and foreign-root isolation | **Yes, entirely non-compensation responsibility in no-upload cases** |

`dependency-search.txt` records all application continuity/guard/safety/compensation call sites, including SQLite adapter use. SQLite tracking is separate and no SQLite source is changed.

## 10. Removed or bypassed PFS behavior

None. Disabling only compensation leaves global ordinary begin blocked. Removing only the PDO registration leaves `confirmCommitOwnership` rejecting normal upload commits because a plain PDO lacks the required continuity interface. Replacing the entire helper with ordinary `transaction()`/try-catch rollback removes the current foreign-root protection. None satisfies both required behaviors.

Concrete source trace: RV30 starts an original root, then a model-deleting callback directly rolls it back, starts a newer root on the **same PDO**, inserts a pending sentinel and throws the primary exception. Original Laravel record/depth can remain unchanged. The installed framework root rollback acts on the current active PDO. An unconditional catch rollback therefore targets the newer caller root. Retaining every image does not protect that sentinel. The current generation check rejects that target. A committing callback can similarly replace the active root before a plain native commit.

This is a source-derived counterexample to the proposed **simple removal**, not a new MariaDB execution or proof that every future redesign is impossible. Laravel documents that native implicit commits can leave framework transaction level stale; MariaDB documents transaction-control/DDL implicit boundaries. [Laravel 13 database documentation](https://github.com/laravel/docs/blob/13.x/database.md), [MariaDB implicit commits](https://mariadb.com/docs/server/reference/sql-statements/transactions/sql-statements-that-cause-an-implicit-commit).

## 11. Exact source diff

Application, tests, vendor, routes, configuration, migrations, frontend, queue/readiness and dependency files: **zero diff**. Only this requested report and new ignored local audit evidence are added. No branch, commit or registration change.

Media creation remains: validated upload → exclusive physical reservation/move → attempt begin/listeners → register rollback/commit callbacks → model/business persistence → ownership confirmation → native commit → callbacks. Plain vault upload has no DB reference transaction. Branding multi-file preparation and Notice publication-lock failure have additional direct compensation call sites before persistence. All would need the new retention policy if a later safe implementation proceeds.

Outcome design classification: successful durable commit retains; clean rollback may orphan; uncertain commit/rollback retains; reconnect/replacement retains; exception after move before callback retains by default. This classification is the requested future contract, not current source behavior.

## 12. Regression tests

No test was authored, modified or executed after the audit stop condition. Test-first applies before an authorized implementation; the owner expressly requires stopping without implementation when essential non-compensation duties exist. Creating a partial replacement to manufacture failing/green proof would cross that boundary.

All 16 requested regression families remain **NOT RUN FOR A CORRECTION**: ordinary no-PFS roots; queue reservation; successful exact bytes; failed upload retention; native commit/retirement; durable reconnect; same-PDO root; different-PDO root; callback-created foreign root; sibling reference; direct/rich peer reference; uncertain commit; uncertain rollback; explicit legitimate deletion; clean DB rollback; queue success/retry/failure. No blanket skip or altered assertion is used.

## 13. Historical G03 reproduction

Historical mechanism: direct native commit makes a reference durable; reconnect calls connection `disconnect`, which retires manager records through rollback callbacks before PDO detachment; logical retirement was incorrectly used as file-delete authority. Original accepted G03 evidence demonstrates this and its corrected durable-byte control.

The current exact test also begins replacement sentinel work after reconnect and requires it to remain caller-owned. Retain-only removes the destructive file consequence conceptually, but does not authorize the stale helper to complete that replacement SQL. **No fresh reproduction under a new architecture exists**, because no architecture was implemented. Earlier MySQL proof is not relabeled MariaDB/no-PFS proof.

## 14. RV29/RV30 acceptance-delta ledger

| Exact original control | Old acceptance | Intended new contract | Actual change / execution |
| --- | --- | --- | --- |
| RV29 `test_rv29_nested_without_arbitrary_callback_compensates` / `nestedRollback('clean-negative')` | No durable reference; file absent; parent commit completes normally | Same DB outcome, retained exact orphan allowed when proof unavailable | No assertion/source edit; not rerun |
| G03 `test_ordinary_owned_root_and_child_rollbacks_remove_unreferenced_operation_bytes` | Original row undone and owned bytes removed | Original row undone; retained bytes allowed without cleanup proof | No assertion/source edit; not rerun |
| RV29 later sibling, second callback reference, reference-then-throw, root-batch | Exact bytes survive; correct durable SQL; exact primary where applicable | Unchanged | Preserved; not rerun |
| RV30 Course/Blog framework-fresh, same-PDO native replacement, different-PDO replacement | Foreign sentinel pending/active before caller commit; primary object and model survive | **Unchanged; orphan concession irrelevant** | Preserved; non-compensation blocker |
| RV30 ordinary owned failure, Course and Blog | Original model/history restored, owned sentinel rolled back, idle | **Unchanged** | Preserved; never-rollback is not an acceptable workaround |
| PFS unavailable fail-closed/native event diagnostics | Witness rejects unreadable/uninstrumented operation | Ordinary no-PFS transactions must work under a proven new design | Historical mechanism control preserved; no new accepted replacement |

This is a proposed delta inventory, not a comprehensive implementation assertion-change ledger: no assertions have changed. A future implementation must enumerate every additional affected positive-cleanup assertion before changing it; it may not silently rewrite the frozen external originals.

## 15. Explicit media deletion behavior

Unchanged. `deleteAsset` checks normalized runtime path, static/protected names, canonical public containment, native/framework transaction context, originating references, direct/rich-text fields and already-open peer references before physical delete. It defers deletion through `afterAssetCommit` inside a transaction. `destroyWithAsset` captures context before model hooks; `deleteReplacedAsset` delegates through the same guarded explicit path.

The generation checks in all three owners also depend on the custom PDO. Their removal needs its own positive safety evidence; simply keeping the scanner is not proof that a callback may borrow a newer root's deletion context. A manual vault delete remains distinct from rollback compensation. No “never delete anything” change was made.

## 16. Native MariaDB proof

**NOT RUN.** No fresh MariaDB 11.8/PHP 8.4/no-PFS runtime, credential or test result was created. The audit stop condition occurs before implementation qualification. Normal commit/rollback/savepoints, queue lifecycle, reconnect, media commit/retained orphan and exact G03 must all be demonstrated in the owner's specified isolated native fixture before any future correction can be accepted. Production remains read-only and was not accessed in this task.

## 17. Queue proof

**No new queue qualification.** G09–G13, R3 topology/readiness, engine qualification, native lifecycle, two-worker concurrency and isolated ContactMail remain preserved historical results. Queue sources were inspected: DatabaseQueue reservation, delete/release and batch operations use ordinary framework transactions, so the global custom begin is an execution blocker. That proves the dependency, not the correctness of a removed adapter. The original SQLite completed+failed concurrency P2 remains historical evidence and was neither rerun nor erased.

## 18. Full regression

**NOT RUN.** No targeted correction passed or existed to justify default/random/broad qualification. No prior suite is presented as fresh acceptance. No test removed, skipped or weakened. Documentation/evidence validation and byte-preservation checks are separate from application regression.

## 19. Findings

F1: Compensation-only retention and database transaction ownership are separable policies, but the current native witness serves both. Essential non-compensation consumers include guarded upload commit/rollback and no-upload slug-owner deletion.

F2: Two minimal shortcuts fail different requirements: retain callbacks alone does not unblock ordinary begin; global removal alone either rejects guarded application writes or removes foreign-root safeguards. No safe narrow integration boundary was proved.

F3: Retained CMS images remain public at known URLs and discoverable to authenticated vault users; filename entropy is not privacy. Material sensitive-orphan disclosure is not newly reproduced. Storage cost is measurable per file/request but cumulative growth and account quota remain unbounded/unverified.

## 20. P0/P1/P2 register

No new deployed or runtime-reproduced application P0/P1/P2 is asserted or induced. The source-derived foreign-root trace is a release-critical rejection of naive removal, with native reproduction unperformed. Existing PFS hosting blocker, original SQLite queue P2 and prior FS-01 evidence remain valid at their recorded scope. No claim of zero release blockers is made.

## 21. Preservation

Entry capture: **34,448 original files**, with all 34,434 prior architecture inputs matching their prior manifest, plus the architecture report/evidence. Includes source, dependencies, earlier reports/results, locks, 25 protected assets and 18 frozen probes. Final exact preservation and clean tracked/staged state are checked independently by `integrity.py final`; its JSON records are authoritative. No evidence cleanup, cache clearing or historical runtime restart.

## 22. Commit identity

No new commit. HEAD remains `68e646a55d51cf2de794dd2fd3b1a2c73a3f9f25`. This report cannot serve as an implemented release candidate or fresh independent implementation review.

## 23. No production modification

No production access or command, query, transaction, upload, mail, grant, instrumentation, configuration, permission, cron, migration, restore or deployment action. The deleted testing site is ignored; no staging or production clone was created.

## 24. No push or deployment

No push, merge, deploy, remote repository change or auto-deploy trigger. R4–R10, frontend and readiness topology remain outside this work. No independent release review or GE-0V revalidation was started.

## 25. Exact next action

The release stays on hold. The next source-design task must first isolate **database foreign-root protection independently of destructive compensation**, preserving RV30 and ordinary owned rollback, and define a compatible explicit-deletion boundary. It must not use a fake root witness, activity/depth ownership, or an equivalent-PFS claim. If those retained requirements cannot be proved together with ordinary no-PFS MariaDB operation, implementation must remain blocked.

This report does not require changing the owner's hosting decision or ask to relax foreign-root safety. Any broader redesign needs an explicit scope rather than being silently included in this focused correction. Native qualification and the full requested test program become mandatory only after a safe implementation boundary is established; no release sign-off is supplied now.

## 26. Final verdict

**HOSTINGER RELEASE CORRECTION BLOCKED — SAFE CONSERVATIVE BOUNDARY NOT PROVEN**

Triggered owner stop conditions: the custom witness has essential non-compensation transaction responsibilities; a narrow removal/bypass preserving those duties is not proved. Audit complete, implementation unstarted. Retaining orphan bytes remains an accepted policy, but does not itself establish database ownership safety.
