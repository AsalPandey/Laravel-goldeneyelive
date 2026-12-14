# Golden Eye — Hostinger feature containment audit

Date: 2026-10-13, Asia/Katmandu. **AUDIT ONLY.** Source-level feasibility is established for the explicit containment boundary below. No implementation or native qualification was performed. This is not release approval. Evidence: `storage/app/ge0v-feature-containment/`.

## 1. Exact candidate and governing material

Frozen HEAD `68e646a55d51cf2de794dd2fd3b1a2c73a3f9f25`, branch `review/ge0r-r3-ir001-independent`, tracked/staged clean. The three GE-0V reports, G03 correction/runtime qualification and final G/Q, original external RV29/RV30 and current transaction owners previously read in this conversation are preserved and reused after hash comparison. Current controllers, routes, services, models, providers, scheduled commands and installed queue/transaction integration were additionally traced for containment.

Laravel best-practices, Fortify and Livewire skills were applied. The skill-required read-only rule reviewer independently challenged non-HTTP and ordinary-flow closure. No source or target action was delegated. Boost search-docs is unavailable; installed framework source supplies exact transaction APIs. No change requiring a documentation search was made.

Entry preservation captures **34,461 original files**, including all 34,448 previous correction-audit inputs unchanged plus that report/evidence. Final preservation is recorded separately.

## 2. Global witness dependency graph

```text
AppServiceProvider::register
  db.connector.mysql -> UploadTransactionMySqlConnector
    -> UploadTransactionMySqlPdo -> PFS own thread/event/instrument/consumers
  mysql Connection resolver -> UploadTransactionMySqlConnection
    -> ProvesUploadRollback (native/private interval rollback proof)

ordinary Laravel begin/commit/rollback, DatabaseQueue, batch repository
  -> globally supplied connection/PDO -> witness, even without media

InteractsWithAssets::persistWithUploadedAssets
  -> UploadTransactionSafety::beginAttempt + bindCallbacksToConnection
    -> UploadTransactionAttempt + wrapped UploadRollbackTransactionsManager
      -> exact PDO/generation/root/record guards
      -> origin-bound one-use rollback receipts
      -> whole-batch retention veto -> compensation -> physical deletion

Course / BlogPost -> HasSlugRedirects::delete
  -> same attempt -> guarded model/history SQL rollback (no upload required)

InteractsWithAssets::afterAssetCommit / deleteAsset / destroyWithAsset
  -> generation + owner + reference/peer checks -> explicit file deletion

AppServiceProvider::boot -> TransactionCommitting listener
  -> UploadTransactionSafety::committing (also runs on ordinary root commit)
```

Classification is **D: a mixed set**. Ordinary transaction and queue APIs do not intrinsically require advanced receipts. Their current PFS dependency is global wiring. Advanced application consumers include uploads, explicit media deletion, full CMS writes that always use the helper/callback, and Course/Blog deletion with no media. C alone is false.

Removing only the connector leaves a custom connection resolver and global listener. Removing both registrations alone leaves guarded callers that reject plain PDO commits or lose their stronger SQL ownership guards if bypassed. Containment must close those callers first in a fresh process.

## 3. Exact G03-dependent callers

All HTTP callers are under the authenticated/verified `admin.*` routes in `routes/web.php`; upload access requires Admin/Staff and destructive operations require Admin. There is no public upload route in this family.

| Controller / method | Exact endpoint | Advanced entry / classification |
| --- | --- | --- |
| CourseController store | POST `/admin/courses` | Always persistWithUploadedAssets, even no photo; CMS create |
| CourseController update | PUT/PATCH `/admin/courses/{course}` | Always attempt and afterAssetCommit; CMS text/media update |
| BlogController store | POST `/admin/blog` | Uploaded image invokes uploadAsset and failure secureAssetDeletion; otherwise stock transaction/cache callback |
| BlogController update | PUT/PATCH `/admin/blog/{blog}` | Unconditional afterAssetCommit after SQL/pivots/slug work; upload failure deletion conditional |
| CourseCategoryController store | POST `/admin/categories` | Upload path conditional; plain create otherwise |
| CourseCategoryController update | PUT/PATCH `/admin/categories/{category}` | Always attempt, related Course updates, asset callback |
| TeacherController store | POST `/admin/teachers` | Upload path conditional; plain create otherwise |
| TeacherController update | PUT/PATCH `/admin/teachers/{teacher}` | Stock transaction but unconditional asset callback after teacher/related Course SQL |
| TestimonialController store/update | POST `/admin/testimonials`; PUT/PATCH `/admin/testimonials/{testimonial}` | Always attempt, with or without photo; update also asset callback |
| NoticeController store | POST `/admin/notices` | Conditional upload/failure deletion; otherwise publication lock + ordinary transaction |
| NoticeController update | PUT/PATCH `/admin/notices/{notice}` | Upload before lock; always attempt and asset callback; pre-persistence compensation catch |
| Six controllers above, destroy | DELETE `/admin/{courses,blog,categories,teachers,testimonials,notices}/{resource-id}` | destroyWithAsset; Course/Blog additionally HasSlugRedirects; entity/media deletion |
| BrandingController update | POST `/admin/branding/update` | Nonempty text or image settings use attempt; afterAssetCommit unconditional, even empty request |
| BrandingController storeAsset | POST `/admin/branding/asset` | Upload always; replacement attempt/reference updates/callback conditional |
| BrandingController destroyAsset | DELETE `/admin/branding/asset` | Explicit guarded deletion |
| BrandingController purgeAssets | POST `/admin/branding/asset/purge` | Manual recursive guarded deletion |
| MediaController store | POST `/admin/media` | Upload and filesystem-failure compensation |

Only these eight controllers use InteractsWithAssets. Only Course and BlogPost use HasSlugRedirects. `SlugRedirectService::recordSlugChange` deletes redirect-table rows and upserts history; it does not delete a Course/Blog model or invoke an attempt. Public redirect resolution is read-only.

## 4. Ordinary transaction callers and non-HTTP paths

Retainable ordinary HTTP callers: FAQ store/update transactions and pivot sync; Staff store/delete transactions; Notice status-toggle publication lock/transaction; Blog/Notice file-free creation; direct saves/status toggles; inquiry/newsletter/analytics saves and mail enqueue; SEO upsert; ServicePillar CRUD; submission status/delete/restore/bulk actions; User/Fortify/OTP/Livewire settings writes. No G03 model boot observers or application event subscribers were found that enroll these saves into an upload attempt. SettingsServiceProvider reads CMS data and populates cache only.

Commands use stock transactions or direct saves without advanced media callbacks: `course-faq:apply-deployment-data`, `goldeneye:publish-content-baseline`, `goldeneye:reconcile-teacher-social-links`, privileged-user provisioning, brand-copy/public-settings normalization; audit/readiness commands perform inspections. Normalizers and baseline publication can change text, rich text or media-reference values. They are **not hidden compensation entry points** and do not move/delete media bytes. They must not be described as a universal CMS/reference freeze. They remain maintenance operations, not new release/deployment authorization. No command was run here.

Course/Blog model `delete`, `deleteOrFail`, and model-driven `destroy` need an entry guard for direct/non-HTTP callers. Query-builder bulk SQL deletion bypasses the model trait, but no retained application command/endpoint was found performing bulk Course/Blog deletion; arbitrary console/tinker SQL is not an enabled product flow. Future additions must be re-audited.

## 5. Queue dependency analysis

Installed DatabaseQueue `pop` uses a normal connection transaction for selection/reservation; `deleteReserved` and `deleteAndRelease` use normal transactions. DatabaseBatchRepository wraps its callback with normal `transaction` and ordinary root rollback. None calls upload receipts, attempts, generation or physical compensation. App QueueWorkCommand/QueueListenCommand call QueueWorkerSafety, and scheduled coverage uses QueueConsumptionCoverage; those owners remain unchanged.

Current application enqueues ContactMail for contact and Join Now. It has no attachments or media mutation. No bespoke `app/Jobs` class, media job or scheduled media collector was found. StaffWelcomeMail and PasswordOtpMail are sent through ordinary mail paths. Queue retry/failure bookkeeping is distinct from upload compensation.

Therefore stock Laravel/PDO removes the global PFS transaction barrier without removing a materially used queue-specific G03 guarantee. This is source dependency proof, **not fresh native queue acceptance**. Unknown legacy queued payloads are not inspected or certified; a future release must identify supported pending payloads without logging personal/secret content and must not assume arbitrary serialized jobs are safe. Shared feature guards still block direct advanced entry from a future job.

## 6. CMS feature matrix

“Enabled” below means permitted by the proposed containment, subject to future tests and other release gates. No route is actually disabled by this audit.

| Feature | Requires G03 witness? | Can remain enabled? | If disabled, why? |
| --- | --- | --- | --- |
| Course create/update, including text-only, FAQ assignments and slug/name edits through full form | Yes, always attempt | No | Cannot split by uploaded-file presence without redesign |
| Blog create without uploaded file | No advanced call on this branch | Yes, early reject every supplied file | Existing image-path selection/rich text can reference existing bytes; no physical mutation |
| Blog full update, including text-only/pivots | Yes, unconditional asset callback | No | SQL occurs before callback; endpoint must gate before SQL |
| Category and Faculty create without file | No advanced call on this branch | Yes, early file gate | Optional existing vault path/reference allowed; upload branch blocked |
| Category/Faculty full update, including text-only | Yes | No | Attempt or unconditional media callback |
| Notice create without file | No advanced call on this branch | Yes, early file gate | Ordinary publication transaction/cache callback retained |
| Notice full update, including text-only/dismissal settings | Yes | No | Always attempt; file movement precedes publication lock |
| Testimonial create/update, including text-only | Yes | No | Always attempt |
| Delete Course/Blog/Category/Faculty/Testimonial/Notice | Yes through asset owner; Course/Blog also no-file model guard | No | Media deletion or advanced SQL ownership |
| Status/featured toggles on existing entities | No advanced owner call | Yes | Separate status-only actions; Notice preserves ordinary lock/transaction |
| Branding save, including text/contact details/CTA copy | Yes, even text-only | No | Combined method enters attempt/callback regardless of upload |
| Media/branding upload, replace, explicit delete, purge | Yes or physical compensation entry | No | Gate before any file move/reference update/delete |
| Existing Media Vault listing | No mutation | Yes | Read-only listing; selection only works in remaining supported forms |
| Rich-text existing references in permitted FAQ/new Blog/new Category/new Faculty/new Notice | No byte mutation by saving a string | Yes | Upload buttons/API blocked; no existing-reference rewrite/delete required |
| Rich-text changes through disabled Course/Blog/Faculty/Category/Notice full update or Branding | Yes via enclosing method | No | Entire endpoint disabled, not just editor upload |
| FAQ CRUD/pivots; ServicePillar CRUD; SEO text settings | No | Yes | Ordinary database/cache paths; existing rich-text media reads unaffected |
| Staff and inquiry/submission administration | No | Yes | User/submission models do not use slug deletion or media traits |
| Join Now/contact/newsletter/analytics | No | Yes | DB saves and ContactMail enqueue only |
| ContactMail/queue jobs/cron | No intrinsic G03 requirement | Yes for audited workload | Native lifecycle/concurrency/transport and pending-payload checks still required |

## 7. Early-gating feasibility

The boundary exists before each controller method and before FormRequest/controller persistence. Use a release containment gate on exact route/action/HTTP method, ordered before CheckImageSize and FormRequest resolution; retain normal authorization. For four conditional create actions (Blog, Category, Faculty, Notice), inspect **raw file presence**, not just `hasFile` validity, and reject any supplied file, including malformed/nested/error uploads, before the controller. A simpler separate implementation may block all four create endpoints too, with the additional lost functionality explicitly reported.

PHP/web server may already have created a request temporary upload before application middleware. The guarantee is no application public-file move/reservation/delete or business persistence/advanced transaction enrollment, not preventing the server's multipart parser. Normal security/session/rate-limit infrastructure writes must be measured separately from business mutation; native tests can use isolated file sessions/cache to demonstrate unchanged business DB snapshots.

Current FormRequest preparation/authorization does input normalization, authorization and reads rather than public-media moves or business saves. Nevertheless middleware-first gating avoids relying on that remaining true. Existing controller construction does not start a parent transaction. Auth/model-binding reads are not native root creation. If a direct caller already has a parent transaction, service guards throw before joining, committing or rolling it back.

Late guards alone are insufficient: uploadAsset moves before persistWithUploadedAssets; Blog/Teacher update mutate SQL before afterAssetCommit; Testimonial update persists before its callback registration; Branding and Notice have earlier file preparation. Endpoint blocks must cover these full methods. A guard placed only in afterAssetCommit would violate no-partial-execution.

## 8. Public functionality impact

Source shows no required advanced calls in homepage, about/catalogue, course/category/detail, blog/detail, audience pages, FAQ/privacy/terms, sitemap/robots, contact/Join Now/newsletter submissions, login/admin login, logout, OTP/password recovery and settings/2FA. Existing public redirects remain read-only. Public registration remains disabled by existing Fortify configuration; containment does not enable it.

Queue/cron/SMTP can remain functionally available under the proposed source boundary. Actual cron command/cadence, web PHP, SMTP behavior, recovery and other GE-0V gates are not proved here. “Available under containment” does not mean current Hostinger deployment is qualified.

## 9. CMS/admin impact

Lists, previews and existing media display can remain. Existing status/featured controls can remain. Creation/edit screens should clearly explain disabled saves rather than appear to succeed. Full text-only Course, Blog, Category, Faculty, Notice and Testimonial edits are lost along with image edits; Course/Testimonial creation is lost; combined Branding text/image settings cannot be saved. SEO, FAQ, ServicePillar, Staff and submission workflows remain usable.

Four file-free creation actions can remain, as described above. A UI message such as “This media operation is temporarily unavailable” is suitable for uploads; full CMS save/deletion blocks should state the whole operation is unavailable so users do not assume text edits were saved.

## 10. Stale callback, receipt and foreign-transaction analysis

Closure requires **new application/worker processes**, not hot-swapping the connector on an active Connection. Old attempts, dispatcher proxies, wrapped managers, PDO commit guards and rollback callbacks are in-memory objects. They are not durable receipts stored in the application database. They may still execute in old workers/in-flight requests; those must finish/retire before activating the contained release. No production process was touched here.

In a fresh contained process: stock mysql connector/resolver; no global G03 TransactionCommitting listener; blocked HTTP advanced actions; guarded shared entry points and Course/Blog model deletion. Therefore no new attempt, wrapped callback manager, compensation callback or receipt is enrolled by an allowed source path. Ordinary transactions do not have stale G03 records to retire during reconnect.

Required shared first-instruction guards: uploadAsset; persistWithUploadedAssets; compensateUploadedAssets; deleteAsset/destroyWithAsset/afterAssetCommit; UploadTransactionSafety beginAttempt, bindCallbacksToConnection and compensationCallback; HasSlugRedirects delete (before even its existing-model branch). Wrappers deleteOrFail/model destroy must flow into that guard. These are source-level defense against direct calls, not replacements for route gates. Historical owner internals remain intact but unreachable from supported operations.

Stock transactions do **not** reproduce RV30 when arbitrary callbacks replace roots on the same PDO. Those advanced operations are disabled, not weakened to pass. Allowed ordinary callbacks perform audited DML/pivots/cache work, not native root replacement/DDL/reconnect or advanced compensation. Tests must show a rejected direct call inside an active caller root leaves the root and sentinel untouched. No rollback-on-service-unavailable wrapper may be added around a foreign caller root.

## 11. Existing media safety

Containment changes no URL, stored path, static file, storage symlink or public serving rule. Existing images remain served directly and existing DB references are retained. Site cache/view/slug reads do not enroll cleanup. Scheduler contains queue work and failed-job pruning, not media cleanup. Manual purge and all physical mutation endpoints are blocked.

Source feasibility does not certify live CDN byte behavior: the prior GE-0V origin/edge discrepancy remains at its recorded scope. Future before/after DB reference and exact file-size/hash snapshots must establish that implementation/disabled requests/queue tests leave originals unchanged. Never execute purge as validation.

## 12. Smallest future code boundary

1. AppServiceProvider: restore stock mysql connector **and** Connection resolver; remove the global G03 committing listener in containment. Do not change queue Work/Listen extensions or topology/readiness. Use one explicit containment policy, not hostname detection or a catch-1142 fallback.
2. An early route/action gate plus bootstrap alias/order and routes/web attachment for the exact operations in sections 3/6. It must return a controlled unavailable response before controller/FormRequest mutation. The four conditional file-free create branches need explicit raw-file rejection; optionally disable the entire actions for a smaller all-or-nothing boundary.
3. First-entry guards in InteractsWithAssets, UploadTransactionSafety and HasSlugRedirects, closing direct/non-HTTP access. Keep historical PDO/connector/attempt/receipt safety code preserved. Do not delete it as cleanup or mint substitute identities.
4. Minimal form/action notice for disabled controls, if included in the separate implementation. No general frontend redesign, dependency upgrade, migration or queue algorithm change.

Invariants intentionally unavailable with stock PDO: independent thread/event generation; native root replacement detection; commit-return/reentrant foreign-root guard; exact original rollback interval and one-use cleanup proof; generation-bound explicit deletion; original persistent-PDO constructor refusal. The advanced features that needed these are blocked. Current mysql config does not opt into persistent PDO; the future artifact must continue to reject/avoid persistent sessions without relying on that removed constructor.

Do not retain the custom resolver accidentally or select a different driver merely to bypass the registration. Both mysql and any configured mariadb connection must be verified as their intended ordinary framework factories in a fresh process. SQLite historical tracking is not MariaDB qualification.

## 13. Required tests before release

Test-first in the separately authorized implementation, with real bytes and independently read DB state:

- Normal root commit/rollback/savepoints; nested ordinary callbacks; cache callbacks; inquiry/contact/newsletter; login/session/OTP/2FA; FAQ/pivot/Staff/Notice-toggle/SEO/ServicePillar non-media writes.
- Every disabled route with and without file, text-only payload, selected path, removal flag, method override, invalid upload and JSON/browser requests: controlled rejection, unchanged business rows/file hashes, zero advanced attempt/manager/receipt enrollment and no prohibited transaction start.
- Four file-free create controls: actual creation succeeds; existing reference bytes survive; every raw file shape is rejected before moves/DB writes. If whole actions are disabled, reflect that explicit acceptance delta.
- Direct trait/service calls and Course/Blog delete/deleteOrFail/model destroy: reject before mutation; already-active same-PDO/different-PDO caller sentinel remains pending/active and exact primary error preserved. No helper cleanup/rollback on rejection.
- Fresh-process factory/dispatcher/manager checks: ordinary PDO/connection, no advanced listener, no PFS query, no old wrapped manager/receipt. Preserve historical RV29/RV30 assertions as evidence; add containment rejection controls instead of pretending stock PDO meets the old operational contract.
- Queue reservation/delete/release; successful job, retry, permanent failure, batch repository operations; two independent workers with exactly-once completed records and no completed+failed contradiction; isolated ContactMail transport. Re-run G09–G13, R3 topology/readiness and engine qualification without source weakening.
- Existing public routes/media/reference hashes and disabled mutation snapshots; then frozen default/random/broad suites with an exact ledger of intentionally unavailable features. No blanket skips, unexplained red reruns or manufactured green.

No tests were authored or run in this audit.

## 14. Hostinger-native validation plan

Fresh isolated MariaDB 11.8.x + PHP 8.4 PDO MySQL, application credential without PFS SELECT, own schemas/media/output directories. Assert denied PFS capability with a bounded diagnostic, then show the contained application never requires it. Native ordinary commit/rollback/savepoints/reconnect, supported public/admin workflows, denied advanced entries, queue/batches/lifecycle/concurrency and mail transport must all pass. Privileged diagnostic connections may observe truth in the isolated lab, never supply production application authority.

No production write tests, staging recreation, migration or native daemon was started here. Hostinger web/cron/upload limits/backup and restore gates remain separate. Before any release, old-process retirement and pending-job compatibility must be concretely verified; this audit is not permission to operate them.

## 15. Exact temporary release loss

The public educational/inquiry site can operate with existing content/media. Owners cannot create Courses or Testimonials; cannot save full edits to Courses, Blogs, Categories, Faculty, Notices or Testimonials, even text-only; cannot delete those entities; cannot save Branding public copy/contact details/CTAs or images; cannot upload, replace, remove or purge media. Four supported file-free create forms can add Blog/Category/Faculty/Notice records using defaults or existing public images. Existing status/featured toggles, FAQ/ServicePillar/SEO/Staff/submission operations and public inquiry/mail/queue remain candidates for availability.

Rich-text edits are not universally frozen: allowed FAQ/new-record and separately operated maintenance commands can reference existing media, while disabled full-edit endpoints cannot save any edits. Existing media bytes are never cleaned by containment. This distinction must be presented to the owner; no claim that every normal non-media CMS edit remains available is made.

## 16. Risks and limitations

No new P0/P1/P2 is demonstrated or induced. Principal implementation risks: missing an endpoint/direct model call, checking only valid files, late gating after SQL/move, leaving custom resolver/global listener active, hot-switching an old process, or processing unsupported legacy payloads. All have concrete early/fresh-process test boundaries above.

No source evidence forces public/auth/ordinary queue operations to rely on G03 receipts. The administrative restriction is substantial but does not intrinsically prevent a read/inquiry-focused release. Whether it is operationally acceptable is the owner's decision on this exact matrix. Prior GE-0V blockers and native runtime requirements are not waived by feasibility.

## 17. Recommendation

Proceed only to a **separately authorized containment implementation** of the explicit boundary, if the owner accepts the CMS losses. Prefer complete early blocking of always-dependent actions and shared/model defense. Keep the four file-free creation exceptions only with precise payload tests; blocking them entirely is a simpler optional restriction, not an invisible change.

Unlike retain-only compensation, containment can remove the non-compensation witness consumers from reachable product execution instead of weakening their foreign-root checks. This is why the previous correction stop condition does not automatically block this different scope. No equivalent witness claim is needed or supplied.

## 18. Exact next action

Owner reviews the feature matrix and authorizes a separate implementation scope, including whether to retain the four file-free create branches. That future task must implement tests first, qualify native MariaDB/no-PFS and full regression, preserve historical evidence, and obtain fresh independent review before resumed GE-0V/release decisions. No implementation/review/GE-0V or deployment begins automatically.

## 19. No source or target modification

Only this requested audit report and ignored local preservation/search/review/validation records were created. No application/test/vendor/config/route/migration/frontend/dependency change, commit, push, merge, production access, cron/process action or deployment. Original evidence and assets remain preserved. Final `integrity.py final` records exact preservation and unchanged HEAD/tracked/staged state.

## 20. Final verdict

**HOSTINGER RELEASE CONTAINMENT PROVEN FEASIBLE — READY FOR SEPARATE IMPLEMENTATION**

This verdict establishes a source-level containment boundary for the stated reduced feature set, not a tested implementation or qualification of the unchanged frozen release. Public/ordinary queue safety still requires the exact future test/native/release gates above. No G03 guarantee is assigned to stock Laravel.
