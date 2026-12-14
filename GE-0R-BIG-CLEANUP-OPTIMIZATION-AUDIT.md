# GE-0R Big Cleanup / Optimization Audit

Audit and plan only. Fresh independent reviewer at the frozen candidate; no application implementation. Generated 2026-10-12 from retained local evidence. Q remains accepted and frozen.

## 1. Exact candidate identity

Repository: `C:\xampp\htdocs\antigravity projects\Laravel-Goldeneye`. Initial branch `review/ge0-gq-final-independent`; requested audit branch `audit/ge0r-big-cleanup-optimization` created at the exact same HEAD. HEAD `322fc42a242f7624419588e0d7ab7bdc6675043b`; parent `d2bfd4d788b8daac3f10373fcfd33e0cdd6147fd`. Initial tracked/staged diffs empty;599 tracked paths;39 preexisting individual untracked paths retained. All seven governing ancestry checks exit 0. `start-identity.json`, `source-origin-witness.json`, `final-preservation.json` provide raw identities.

The full 50-section user request and FULL 56-section `GE-0-GQ-FINAL-INDEPENDENT-QUALIFICATION-REPORT.md` govern this review. Relevant historical G03/RV29/RV30/R1–R4/G07/G09–G13 contracts were read; Q is not reopened merely because cleanup is possible. The audit owner is a newly delegated reviewer, not the historical G13 implementer. A skill-required read-only Laravel rules reader checked the relevant review rules; it changed nothing.

Applied project skills: Laravel best practices (`vendor/laravel/boost/.ai/laravel/skill/laravel-best-practices/SKILL.md`); Fortify (`vendor/laravel/fortify/resources/boost/skills/fortify-development/SKILL.md`); Tailwind (`vendor/laravel/boost/.ai/tailwindcss/4/skill/tailwindcss-development/SKILL.md`); installed Flux and Livewire templates (`vendor/laravel/boost/.ai/fluxui-free/skill/fluxui-development/SKILL.blade.php`, `vendor/laravel/boost/.ai/livewire/4/skill/livewire-development/SKILL.blade.php`). The first skill explicitly required the read-only rules helper; no other agent was spawned. Boost MCP tools were unavailable; installed version-specific framework/package source was the read-only fallback.

## 2. Preservation baseline

The initial fresh manifest records 12,517 file identities, combining original tracked inputs, historical reports, the governing Q9,026 baseline, protected 25-asset and18-probe manifests, Q raw evidence and copied application inputs. Duplicate dependency working trees named vendor/node_modules/.git inside Q fixtures are retained and never mutated; these runtime byproducts were excluded from extra recursive hashing, with exact exclusions recorded in `start-identity.json`. The original governing 9,026 paths remain independently checked. Historical evidence roots, probes and stopped runtimes were preserved; none was cleaned or restarted.

Composer SHA-256 `C09827B1A1593405CBFE739CFF085B0AF4ADD386A008CC7A4652EB34D5BBFFFC`; npm `7FC3D743AA5B95BBA0AAD8C40A8AD7666AB7EE9C26D0F5FEE6F6F7612FFCB9CD`. No tracked source/asset/lock/test changes; no frozen probe/report edits. Only the two user-requested root Markdown files and ignored `storage/app/ge0r-big-cleanup-audit/` reviewer evidence are created. Final manifest comparison and Git status are the completion gate; see section47. No source commit.

## 3. Architecture map

| Layer | Owners | Dependency / behavior flow | Audit result |
| --- | --- | --- | --- |
| HTTP entry | public/index.php; bootstrap/app.php | CaptureHttpRequest -> Laravel kernel -> global security headers -> web/auth/role/image middleware | G07 early upload capture and role-before-binding remain |
| Public read surfaces | Site controllers + public model scopes + SettingsServiceProvider | Courses/blog visibility, homepage/shared portable caches, settings/SEO/CTA/notice content -> site Blade | TTL query duplication is R-001; not a boot SQL problem |
| Admin writes | Admin controllers + CMS FormRequests + InteractsWithAssets | Validation/Staff field coercion -> durable DB mutation -> cache/secondary mail -> owned file cleanup | Do not collapse persistence and post-commit effects |
| Authentication | Fortify provider/actions; PasswordOtpService; Livewire settings | Registration/login/email verification/2FA + custom session/cache OTP reset -> role contracts | OTP enumeration, rate limits, token lifetime and no-store retained |
| Durability/file proof | UploadTransactionSafety/Attempt; native PDO/Connection wrappers; transaction manager | Exact owner/root/native generation -> callback permission -> positive rollback proof -> compensation | Architecture debt, not permission to replace with transactionLevel |
| Queue processing | QueueConnectionResolution -> WorkerSafety / ConsumptionCoverage -> command wrappers / console schedule | Raw selections/ordered failover -> native timeout and equal-store proof -> guarded cron worker | Timeout qualification and consumption proof are independent |
| Deployment/readiness | ProductionReadiness + guarded production baseline/data commands + locked artifact workflow | Read-only diagnostics, expected negative controls, explicit approved data plan/apply contracts | Local evidence does not certify production/Hostinger |

The codebase is a server-rendered Laravel13 application with two UI systems: a Bootstrap/jQuery public site and a Tailwind/Flux/Livewire authenticated shell. The editorial rich-text module is Jodit. Database models remain thin except cache/slug/durability hooks; substantial complexity sits in native transaction ownership and queue qualification. FormRequests and model scopes already centralize many business rules. Keep these existing ownership boundaries; a generic repository/service layer would add indirection without evidence of benefit.

| Subsystem | Controllers / models | Support / middleware / command / mail / authorization | Tests and DB / storage ownership |
| --- | --- | --- | --- |
| Public website | SiteController/CoursesController/BlogController; public models | Settings provider, PublicSiteCache, PublicAsset, CTA/SEO/content helpers; SecurityHeaders | Public* visibility/journey/SEO/notice suites; read DB +portable caches +original public media |
| Admin / CMS | 14 Admin controllers; SiteSetting/content models | CMS FormRequests; role before binding; image middleware; SweetAlert; Branding key catalogue | Admin*/CMS preservation/Staff suites; durable DB writes +owned images +secondary cache |
| Authentication | PasswordOtpController; User | Fortify provider/actions, OTP service/mail, Livewire settings; auth/roles/throttles | Auth/Settings/security suites; user DB +session/cache locks; no external email |
| Uploads / media | Media/Branding/content controllers; image columns | InteractsWithAssets, native upload adapters, PublicMediaPath; Admin/Staff media guards | MediaAuthorization/asset survival and Ge0r ownership matrix; public/site/img owned generated writes, protected originals |
| Courses | Admin Course/Category, Site Courses; Course/Category | Course/Category requests, visibility/sales scopes, slug traits, approved course/FAQ commands | CourseDiscovery/Visibility/management/FAQ/concurrency; course/category/pivots +owned images |
| Blogs | Admin/Site Blog; BlogPost | BlogRequest, publication scopes, slug service, PublicSiteCache | BlogVisibility/ScheduledPublication/Metadata/slug; blog+pivot DB, portable cache, photos |
| Testimonials | Admin Testimonial; Testimonial/Course | TestimonialRequest, featured/status/course trust relation | TestimonialLinkIntegrity/PublicCourseExperience; testimonials DB +photo owner |
| Notices | Admin Notice, homepage/shared composer; Notice | NoticeRequest, eligibility/priority/version/exclusion/trigger; PublicSiteCache | NoticeVersionConcurrency/GlobalNotice/trigger probes; notice DB +photo +client storage |
| Leads / forms | Site Contact/Admin Submission; Contact/JoinNowQuery/NewsLetter | Public requests, NepalPhone, Recaptcha, CTA context; role/soft archive rules | Submission/Inquiry/Conversion/Admin Inquiry suites; durable lead DB before secondary effects |
| Email | Staff/Contact/OTP controllers/services; User/leads | ContactMail queued, StaffWelcomeMail, PasswordOtpMail; Laravel SendQueuedMailable, no custom app Jobs directory | Inquiry/Staff/PasswordReset/native ContactMail; mail transport +jobs store; no audit external sending |
| Queue | No HTTP owner; native queue implementations | ConnectionResolution/WorkerSafety/ConsumptionCoverage; guarded Work/Listen commands | Five Queue* classes +native G09–G13 probes; proven DB/table/queue, PCNTL and retry reservations |
| Scheduler | routes/console.php | Guarded exact generated cron command and execution-time reclassification | Phase9/native schedule and effect rows; shared cache overlap/store assumptions remain explicit |
| Production readiness | ProductionReadiness command | Queue/data/filesystem/build/platform/CAPTCHA/mail read-only evidence; approved deployment-data plan/apply owners | Phase9 and native artifact/extraction/control gates; target configuration remains unknown |
| Slug history | Course/Category/Blog and public detail controllers; SlugRedirect | HasUniqueSlug/HasSlugRedirects/SlugRedirectService; transactional rename/delete | SlugHistory/collation/rename/deletion matrices; native unique/collation/FK +history DB |
| Caching | Controller invalidations, SiteSetting, providers | PublicSiteCache portable shapes, per-key settings, canonical sitemap key; array profiler/database Q store | SiteSetting/AdminInvalidation/ScheduledPublication; current and legacy aliases retained |
| Storage | Media/Branding/InteractsWithAssets | File facade/native checks, advisory vault index vs live reference ownership | Media/owned-byte tests; public media and storage cache/session/log paths, no audit cleanup |
| Database ownership / transactions | Upload-persisting CMS actions | Native PDO/Connection/Statement, rollback manager, Safety/Attempt and callback permission | G03/RV29/RV30/R3/R4 fileSQLite/MySQL owner/peer matrix; exact native root/generation proof |
| Asset pipeline | Vite input JS/CSS and shared layouts | Tailwind/Flux/Jodit, local public theme scripts; CI/release artifact | Editor/UI/performance/manifest/scanner tests; locked dependencies, paired public build manifest/assets |

## 4. Dependency map

| Consumer | Direct collaborators | Contract / coupling |
| --- | --- | --- |
| Site controllers | Course/Category/Blog/Teacher/Testimonial/FAQ/Notice/Settings; CmsPublicContent; CanonicalUrl; PublicSiteCache; PublicAsset | Read visibility and canonical/public content; query/caching change must retain exact IDs/order |
| Admin controllers | FormRequests; DB; models; InteractsWithAssets; SweetAlert | Validated payload, durable writes, independent post-commit UI/cache/mail effects |
| InteractsWithAssets | 8 model field families; SiteSetting values; File; UploadTransactionSafety; owner/peer DB connections | Three duplicated field catalogues are R-010; live checks cannot use advisory cache |
| Upload safety | Laravel Connection/DatabaseTransactionRecord/DatabaseTransactionsManager; Event dispatcher; SQLite/MySQL native PDO | Framework-internal/version-sensitive adapter; central witnesses deliberately explicit |
| Queue qualification | QueueManager/DatabaseQueue/SyncQueue/NullQueue/FailoverQueue; Symfony ArgvInput; native PCNTL | String/falsey semantics, runtime implementation drift, ordered pop/store proof |
| Fortify/OTP | User, role provisioning, cache locks/session, PasswordValidationRules, PasswordOtpMail | Secret lifetime and uniform account-enumeration responses |
| BrandingRequest | BrandingController immutable field constants | R-016 moves definitions while preserving compatibility keys |
| Authenticated UI | Flux/Livewire/Alpine lifecycle; Tailwind; Jodit; Media Vault JSON | Global Jodit import creates measured route-independent editor transfer |
| Public UI | local Bootstrap/CSS; jQuery/CDN Bootstrap/Waypoints/Owl/WOW; public main.js; inline notice/analytics | Legacy/theme dependencies actively support current controls; no blanket rewrite |
| Tests | factories, migrations, temporary public paths, native owner/peer schemas, unchanged probes | Expensive setup and restoration duplication; coverage must remain |

Transitive package graph is inventoried by the unchanged composer.lock/package-lock.json. Direct dependency decisions are in section28. No packages installed, updated or removed. Installed Laravel/framework sources and a read-only rules reader supplied version-specific semantics because Boost MCP search-docs/database tools were not available in this session.

Configuration coverage: config/app.php, config/auth.php, config/cache.php, config/database.php, config/filesystems.php, config/fortify.php, config/goldeneye.php, config/logging.php, config/mail.php, config/permission.php, config/queue.php, config/security.php, config/services.php, config/session.php, config/sweetalert.php. Auth/Fortify/permission files own identity/roles; database/queue/cache/session/mail/filesystems/logging own runtime stores; goldeneye/services/security/sweetalert/app own organization/transport/CAPTCHA/headers/UI defaults. Framework configs are dynamic contracts; no key removal is justified by absence of a literal application call.

## 5. Current runtime baseline

| Runtime / gate | Actual local evidence |
| --- | --- |
| Fresh profiling | Windows PHP8.4.20; Laravel13.34.0; SQLite :memory:; Node22.14.0/npm10.9.2; array cache/session/mail; sync queue |
| Archived application source | Git archive of exact frozen HEAD; App/Factories/Seeders PSR-4 AND optimized Composer classmap remapped; Reflection path/hash witnesses saved |
| Read-only installed dependencies | Fixture vendor/node_modules junctions point at existing installed trees; no dependency files modified; no composer dump-autoload through junction |
| Data isolation | All DB writes are factory/normal migration rows in :memory: owned fixture; synthetic invalid HTTPS URL, private key, fake Admin; no user/business DB |
| Provider boot | Actual listener registered before provider boot:0 SQL queries; local boot ms in canonical raw runtime |
| Cache gates | config:cache, route:cache, view:cache, route:list all exit 0; fixture-only caches cleared afterward |
| Accepted native/release reference | Q unchanged Linux PHP CLI/FPM8.4.26/MySQL8.4.11/Nginx1.28.0 locked no-dev optimized artifact and cache/native gates; production target parity unknown |

Method: normal 54 migrations and existing factories,4 categories/8 teachers/40 blogs/20 FAQs/20 testimonials/10 notices/20 contacts/12 inquiries;40 then400 active courses with 4 FAQ/blog links each.15 requested surfaces, one data-cache-cold and five warm requests each =90 requests per cardinality, all 200. Auth principal injected and its role relation cleared each request; role DB queries count, session/auth user lookup cost does not. HTTP kernel timing excludes migration/factory setup; includes controller, middleware, Blade and composers. Compiled views and OS caches vary on first request; no throughput/concurrency/network/browser performance claim. PHP peak memory resets per sample but the process retains seeded models and previously loaded classes; the reported peak is that local process, not isolated per-endpoint memory. Raw timings/HTML/query lists are retained.

External fixture issues were retained and corrected only in own evidence: initial missing-package discovery due to absent dependency junction; initial sandbox writable check; original Composer classmap source origin (identical unchanged frozen source) corrected and prior runs renamed; initial12-category factory exhaustion is the concrete development defect R-005. None is manufactured into a Q runtime failure.

## 6. Current query baseline

| Surface / actual path | Cold / warm SQL40 | Exact duplicate excess | Median warm ms40 /400 | Median SQL ms40 | HTML/JSON bytes40 | Peak MiB40 | Warm SQL400 |
| --- | --- | --- | --- | --- | --- | --- | --- |
| homepage / | 39 / 23 | 18 | 41.18 / 41.57 | 1.83 | 101012 | 48.0 | 23 |
| courses /courses-all | 30 / 23 | 15 | 30.93 / 33.11 | 2.56 | 105894 | 48.0 | 23 |
| course-detail /courses/audit-course-0 | 32 / 25 | 15 | 30.73 / 30.86 | 2.49 | 105111 | 50.0 | 25 |
| blogs /blog | 27 / 20 | 15 | 25.12 / 25.01 | 1.75 | 85631 | 50.0 | 20 |
| blog-detail /blog/cupiditate-dolores-minima-corrupti-delectus-deleniti-in | 29 / 22 | 15 | 27.21 / 27.02 | 2.22 | 68830 | 50.0 | 22 |
| testimonials-home / | 39 / 23 | 18 | 41.10 / 40.70 | 1.83 | 101012 | 50.0 | 23 |
| notices-home / | 39 / 23 | 18 | 41.21 / 41.15 | 1.80 | 101012 | 50.0 | 23 |
| dashboard /admin/dashboard | 12 / 12 | 0 | 151.46 / 146.33 | 1.02 | 108014 | 52.0 | 12 |
| admin-courses /admin/courses | 3 / 3 | 0 | 155.42 / 155.67 | 0.55 | 190281 | 54.0 | 3 |
| admin-course-edit /admin/courses/1/edit | 7 / 7 | 0 | 149.35 / 147.11 | 0.90 | 120530 | 54.0 | 7 |
| admin-media /admin/media | 1 / 1 | 0 | 39.34 / 38.24 | 0.16 | 3330 | 54.0 | 1 |
| admin-testimonials /admin/testimonials | 3 / 3 | 0 | 154.68 / 154.01 | 0.40 | 182936 | 54.0 | 3 |
| admin-notices /admin/notices | 4 / 4 | 0 | 167.75 / 159.72 | 0.55 | 194993 | 54.0 | 4 |
| admin-inquiries /admin/submissions/enrollments | 3 / 3 | 0 | 156.91 / 158.63 | 0.49 | 174973 | 54.0 | 3 |
| admin-contacts /admin/submissions/contacts | 3 / 3 | 0 | 166.26 / 164.00 | 0.45 | 193758 | 56.0 | 3 |

`request-baseline-40.json`, `request-baseline-400.json` and `request-summary-canonical.json` hold actual prepared SQL+bindings, duplicate groups, views, timing and memory, not estimates. “Exact duplicate excess” counts repeated SQL AND prepared bindings beyond first execution in one request, not different queries that merely share a shape. Five warm samples establish local medians only. Testimonials/notices have no separate public list route: their real homepage sections were measured, plus their admin list routes. /admin/media is JSON. No N+1 growth was observed when courses rose40→400; the expensive repeated deadline triplet stays constant because it follows nested view rendering.

## 7. Queue/readiness architecture

QueueConnectionResolution.php:13–76 preserves requested input, WorkCommand selection and QueueManager selection separately. PHP falsey/default behavior, absent null, literal null transport, malformed typed values, unsafe/dotted names, configured implementation and already-resolved config/class drift are explicit. These checks are not defensive noise.

QueueWorkerSafety.php:25–82 determines qualified/unsafe/unsupported/synchronous status from ordered leaves, true native PCNTL alarm/signal availability, positive timeout strictly below positive retry_after, and once/listen behavior. Recursive failover leaves and cyclic/malformed lists remain fail closed. QueueConsumptionCoverage.php:13–136 separately proves every reachable leaf selects the same physical database/table/logical queue, verifies CLI ArgvInput/effective queue semantics and refuses forwarded queue mismatches. Failover pop's first-child behavior is not equivalent to multi-store consumption.

QueueWorkCommand/QueueListenCommand guard parent native commands; routes/console.php regenerates/rechecks the exact cron command at execution. ProductionReadiness pending-null is unknown/unavailable, zero pending is informational, external persistent workers remain unverified. Native timeout/reservation/retry/terminal-failure/concurrency/ContactMail/scheduler effects are frozen G09–G13 facts, not rerun or generalized by this audit. R-012 consolidates only graph traversal; R-013 separates evidence/presentation. Both HIGH risk with native acceptance, never blanket native-command replacement.

## 8. Transaction / file ownership architecture

AppServiceProvider registers custom SQLite/MySQL connectors/connections/native PDO wrappers, upload safety scope, commit guards and rollback transaction manager integration. InteractsWithAssets owns exclusive generated file reservations, protected static assets, path normalization, upload/delete/reference semantics and primary-exception-preserving compensation.

UploadTransactionAttempt coordinates dispatcher proxying, exact begin record/native witness selection, original manager/connection/PDO identity, generation, owner/root continuity, callback permission and restoration. ProvesUploadRollback requires positive native rollback proof before compensation. TracksUploadTransactionContinuity / UploadTransactionStatement / SQLite native boundary analysis protect raw SQL boundaries, compound statements/triggers/EXPLAIN. MySQL native witness uses bounded performance_schema thread/transaction evidence; it does not infer root identity from transactionLevel or inTransaction alone. Raw PDO queries are outside Laravel DB listener, so read-only SQLite query metrics do not measure MySQL upload witness cost.

Peer uncertainty, callback-induced replacement roots, nested/sibling/foreign transactions, reconnect/disconnect and manager drift retain bytes. Stale advisory asset usage is never proof for deletion. Successful durable DB writes survive secondary operational cache/mail failures; replaced file cleanup follows verified owning commit. These are accepted G03/RV29/RV30/R3/R4 contracts. R-010 removes duplicated field declarations without weakening live proofs. R-011 groups state while keeping each witness at the same native/callback boundary. Do not remove repeated witnesses or “simplify” to DB::transaction with unconditional unlink.

## 9. Controller audit

| Every controller | Lines / methods | Reviewed responsibility and result |
| --- | --- | --- |
| app/Http/Controllers/Admin/BlogController.php | 214 / 9 | CMS CRUD/toggle; validated visibility/scheduling; uploads and slug history. Keep primary exception/cleanup; cache registry applies. |
| app/Http/Controllers/Admin/BrandingController.php | 598 / 6 | CMS key catalogue + settings + vault + replacement/purge. R-016 key ownership, R-009 display metadata, R-010 live reference catalogue. |
| app/Http/Controllers/Admin/CourseCategoryController.php | 144 / 8 | Category CRUD/status with image and course-delete veto; count-to-exists is low-value unless measured; no blanket extraction. |
| app/Http/Controllers/Admin/CourseController.php | 285 / 11 | Validated payload/course/pivots, upload attempts, post-commit operational-only cache catch; primary durability intact. Do not merge upload boundary into generic CRUD. |
| app/Http/Controllers/Admin/DashboardController.php | 44 / 1 | 8 independent count metrics +2 recent bounded lists+role.12 queries,0duplicates; counts not intrinsically wasteful; no caching without freshness policy. |
| app/Http/Controllers/Admin/FAQController.php | 120 / 8 | Bounded CRUD/toggle and cache invalidation. Simple actions remain local. |
| app/Http/Controllers/Admin/MediaController.php | 69 / 2 | Recursive allFiles display metadata each open; R-009. Upload validation/live ownership retained. |
| app/Http/Controllers/Admin/NoticeController.php | 293 / 11 | Optimistic version/concurrency/schedule/trigger/photo clear and create/update. Top20 update; preserve version increment and file proof. |
| app/Http/Controllers/Admin/SEOController.php | 68 / 2 | Robots/SEO settings, approved structured data/canonical contracts; do not turn robots into authorization. |
| app/Http/Controllers/Admin/ServicePillarController.php | 133 / 9 | CRUD/image/public-content/status rules; existing reusable _form shows appropriate template sharing. |
| app/Http/Controllers/Admin/StaffController.php | 72 / 4 | Admin provisioning policy/roles DB transaction; mail after persistence; FK deletion/permanent Admin protections. R-006 restricted diagnostics. |
| app/Http/Controllers/Admin/SubmissionController.php | 254 / 11 | Soft archive/restore contacts/enrollments, newsletter removal, bulk role rules/status/notes and secondary analytics. Search leading% not solvable with ordinary index. |
| app/Http/Controllers/Admin/TeacherController.php | 145 / 9 | CRUD/photo/social URLs/status with linked public instructor behavior. Retained bytes on uncertainty are accepted; no speculative orphan purge. |
| app/Http/Controllers/Admin/TestimonialController.php | 151 / 9 | CRUD/photo/course trust linkage/status. Keep ownership and relation validation. |
| app/Http/Controllers/Auth/PasswordOtpController.php | 56 / 6 | Small validation/session actions delegated to PasswordOtpService; uniform request response/403 reset check; no generic service rewrite. |
| app/Http/Controllers/Controller.php | 42 / 2 | Shared cache invalidation. Current/legacy keys remain contract; R-014. |
| app/Http/Controllers/Site/AnalyticsEventController.php | 59 / 1 | Allowlist validator; disabled/error tracking soft202; secondary effect never breaks main journey. Preserve intentional catches. |
| app/Http/Controllers/Site/BlogController.php | 87 / 3 | Public visibility +slug owner/history301/query string +authorized noindex preview. R-015 duplicated query block; R-020 conditional native index. |
| app/Http/Controllers/Site/ContactController.php | 295 / 9 | Durable inquiry/newsletter/enrollment before optional queued mail/analytics; normalized context/captcha/phone and success contract. No rollback on mail failure. |
| app/Http/Controllers/Site/CoursesController.php | 188 / 7 | Bounded search tokens/eager loads/withCount/9 pagination +category/featured queries; detail bounded related queries; legacy redirects. R-002 and conditional R-022/R-023. |
| app/Http/Controllers/Site/RobotsController.php | 33 / 2 | Deterministic policy/canonical sitemap; not an access control boundary; retained. |
| app/Http/Controllers/Site/SiteController.php | 213 / 14 | Portable homepage/about/FAQ caches +public curated relationships +CTA/content authorities; R-001 shared deadline and R-002 category ownership. |
| app/Http/Controllers/Site/SitemapController.php | 77 / 1 | Canonical-origin cache key, public scopes, explicit scalar selects and scheduled blog deadline; no change to payload/sitemap contract. |

All controllers are inventoried, public/Admin/auth flows and query/exception boundaries reviewed. Controller size alone is not a defect. Branding/Notice/Course own several responsibilities for concrete reasons; extract immutable catalogues or exactly copied read-data assembly before introducing a broad service layer. Source-wide return-type gaps exist in older simple actions, but cosmetic signature normalization is not prioritized over measured/contract work.

## 10. Model audit

| Every model | Lines / methods | Reviewed result |
| --- | --- | --- |
| app/Models/AnalyticsEvent.php | 151 / 6 | Allowed event/metadata filtering, public tracking setting; soft secondary effect. No blanket PII logging. |
| app/Models/BlogPost.php | 60 / 5 | PubliclyVisible/scheduled deadline/casts/course pivot/slugs; published_at timing retained. Conditional R-020. |
| app/Models/Contact.php | 48 / 1 | SoftDeletes, state labels and reply timestamp; archive versus delete kept. |
| app/Models/Course.php | 69 / 7 | Public visibility handles nullable category or active relation; sales ordering; FAQs/blogs/teacher/testimonials; casts/slugs. No N+1 observed. |
| app/Models/CourseCategory.php | 32 / 2 | Visible active categories with public-course EXISTS/counts; conditional duplicate slug index R-024; factory issue R-005 separate. |
| app/Models/FAQ.php | 21 / 1 | Active ordered FAQ and course pivot with selected related content; no broad all()-to-cursor conversion. |
| app/Models/JoinNowQuery.php | 72 / 1 | Lead/context/status/timestamps/casts and course relationship; soft archive; firstName/legacy stored keys retained. |
| app/Models/NewsLetter.php | 24 / 1 | Subscriber persistence/validation; no soft-delete contract imposed. |
| app/Models/Notice.php | 108 / 6 | Eligibility/priority/paths/display version/trigger timing, casts; no native index exceptPRIMARY in accepted snapshot. |
| app/Models/ServicePillar.php | 51 / 3 | Public active ordered/content/icon/photo contract; simple scope ownership. |
| app/Models/SiteSetting.php | 71 / 2 | Scalar-only per-key cache, default/type/image size guard; lifecycle invalidation. Missing key/default shape compatibility retained. |
| app/Models/SlugRedirect.php | 26 / 1 | Unique historical slug identity/type/target contract; model/service resolves chain safely; no delete as unused. |
| app/Models/Teacher.php | 19 / 1 | Course relation and approved social URL/public instructor state; relation is public domain contract even if no current direct call. |
| app/Models/Testimonial.php | 19 / 1 | Course relation/featured/status/photo trust; conditional R-023. |
| app/Models/User.php | 55 / 3 | Fortify2FA/notifiable/roles/password casts; role/policy/protected Admin and hashed password contract. |

Fillable/casts/scopes/relationships were checked against query use and FormRequests. Relations, hidden fields and legacy DB attribute names can be consumed dynamically; absence of a static call is insufficient deletion proof. Course/category nested EXISTS protects business visibility; an ordinary join risks duplicates/null semantics. Native query APIs already provide whereHas/withCount/eager load; no repository abstraction needed.

## 11. Service / support audit

| Every supporting owner | Lines | Methods | Result |
| --- | --- | --- | --- |
| app/Actions/Fortify/CreateNewUser.php | 37 | 1 | Authentication/secret/role boundary; retain enumeration/rate-limit/password/2FA contracts. |
| app/Actions/Fortify/ResetUserPassword.php | 29 | 1 | Authentication/secret/role boundary; retain enumeration/rate-limit/password/2FA contracts. |
| app/Concerns/PasswordValidationRules.php | 29 | 2 | Authentication/secret/role boundary; retain enumeration/rate-limit/password/2FA contracts. |
| app/Concerns/ProfileValidationRules.php | 51 | 3 | Authentication/secret/role boundary; retain enumeration/rate-limit/password/2FA contracts. |
| app/Concerns/ProvesUploadRollback.php | 103 | 2 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Console/Commands/ApplyApprovedCourseFaqDeploymentData.php | 742 | 12 | Explicitly approved plan/apply or contained normalization command; no audit execution against business data. |
| app/Console/Commands/AuditCourseFaqReadiness.php | 140 | 1 | Explicitly approved plan/apply or contained normalization command; no audit execution against business data. |
| app/Console/Commands/NormalizeBrandCopy.php | 385 | 10 | Explicitly approved plan/apply or contained normalization command; no audit execution against business data. |
| app/Console/Commands/NormalizePublicSettings.php | 323 | 12 | Explicitly approved plan/apply or contained normalization command; no audit execution against business data. |
| app/Console/Commands/ProductionReadiness.php | 269 | 8 | Queue selection/topology/timeout/store/readiness proof; R-012/R-013 HIGH risk. |
| app/Console/Commands/ProvisionPrivilegedUser.php | 92 | 1 | Explicitly approved plan/apply or contained normalization command; no audit execution against business data. |
| app/Console/Commands/PublishGoldenEyeContentBaseline.php | 520 | 21 | Explicitly approved plan/apply or contained normalization command; no audit execution against business data. |
| app/Console/Commands/ReconcileTeacherSocialLinks.php | 64 | 1 | Explicitly approved plan/apply or contained normalization command; no audit execution against business data. |
| app/Livewire/Actions/Logout.php | 22 | 1 | Authentication/secret/role boundary; retain enumeration/rate-limit/password/2FA contracts. |
| app/Mail/ContactMail.php | 55 | 4 | Mail payload/retry/ShouldQueue contract; external sending not performed. |
| app/Mail/PasswordOtpMail.php | 26 | 3 | Mail payload/retry/ShouldQueue contract; external sending not performed. |
| app/Mail/StaffWelcomeMail.php | 31 | 3 | Mail payload/retry/ShouldQueue contract; external sending not performed. |
| app/Providers/AppServiceProvider.php | 81 | 3 | Bindings/directives/native adapters; measured boot0 SQL; no eager DB cleanup recommendation. |
| app/Providers/FortifyServiceProvider.php | 85 | 5 | Authentication/secret/role boundary; retain enumeration/rate-limit/password/2FA contracts. |
| app/Providers/SettingsServiceProvider.php | 106 | 2 | Measured read/cache work: R-001/R-007/R-008; preserve fallback/TTL. |
| app/Services/PasswordOtpService.php | 148 | 7 | Authentication/secret/role boundary; retain enumeration/rate-limit/password/2FA contracts. |
| app/Services/SlugRedirectService.php | 109 | 3 | Slug uniqueness/history/atomic rename/deletion and native collation; preserve. |
| app/Support/ApprovedCourseFaqDeploymentData.php | 138 | 5 | Explicitly approved plan/apply or contained normalization command; no audit execution against business data. |
| app/Support/CanonicalUrl.php | 57 | 5 | Trust/canonical/CTA/phone/captcha/early-upload contract; typed fail-closed/fallback behavior retained. |
| app/Support/CaptureHttpRequest.php | 33 | 1 | Trust/canonical/CTA/phone/captcha/early-upload contract; typed fail-closed/fallback behavior retained. |
| app/Support/CmsContentSanitizer.php | 233 | 6 | Trust/canonical/CTA/phone/captcha/early-upload contract; typed fail-closed/fallback behavior retained. |
| app/Support/CmsDateTime.php | 50 | 3 | Reviewed field/validation/domain helper; no supported deletion or generic replacement. |
| app/Support/CmsPublicContent.php | 512 | 10 | Trust/canonical/CTA/phone/captcha/early-upload contract; typed fail-closed/fallback behavior retained. |
| app/Support/ContactPhones.php | 36 | 1 | Reviewed field/validation/domain helper; no supported deletion or generic replacement. |
| app/Support/GoldenEyeArticleBaseline.php | 467 | 4 | Curated authoritative public content/article/production seeder data; do not delete as large literals. |
| app/Support/GoldenEyeContentBaseline.php | 782 | 14 | Curated authoritative public content/article/production seeder data; do not delete as large literals. |
| app/Support/GuardsUploadTransactionCommit.php | 10 | 2 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/NepalPhone.php | 51 | 2 | Trust/canonical/CTA/phone/captcha/early-upload contract; typed fail-closed/fallback behavior retained. |
| app/Support/PublicAsset.php | 74 | 5 | Measured read/cache work: R-001/R-007/R-008; preserve fallback/TTL. |
| app/Support/PublicCtaContract.php | 338 | 14 | Trust/canonical/CTA/phone/captcha/early-upload contract; typed fail-closed/fallback behavior retained. |
| app/Support/PublicSiteCache.php | 101 | 5 | Measured read/cache work: R-001/R-007/R-008; preserve fallback/TTL. |
| app/Support/QueueConnectionResolution.php | 77 | 1 | Queue selection/topology/timeout/store/readiness proof; R-012/R-013 HIGH risk. |
| app/Support/QueueConsumptionCoverage.php | 137 | 5 | Queue selection/topology/timeout/store/readiness proof; R-012/R-013 HIGH risk. |
| app/Support/QueueListenCommand.php | 19 | 1 | Queue selection/topology/timeout/store/readiness proof; R-012/R-013 HIGH risk. |
| app/Support/QueueWorkCommand.php | 19 | 1 | Queue selection/topology/timeout/store/readiness proof; R-012/R-013 HIGH risk. |
| app/Support/QueueWorkerSafety.php | 135 | 4 | Queue selection/topology/timeout/store/readiness proof; R-012/R-013 HIGH risk. |
| app/Support/Recaptcha.php | 117 | 9 | Trust/canonical/CTA/phone/captcha/early-upload contract; typed fail-closed/fallback behavior retained. |
| app/Support/SocialImage.php | 44 | 1 | Trust/canonical/CTA/phone/captcha/early-upload contract; typed fail-closed/fallback behavior retained. |
| app/Support/StructuredData.php | 293 | 12 | Trust/canonical/CTA/phone/captcha/early-upload contract; typed fail-closed/fallback behavior retained. |
| app/Support/TracksUploadTransactionContinuity.php | 16 | 4 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/UploadRollbackTransactionsManager.php | 221 | 17 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/UploadTransactionAttempt.php | 863 | 43 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/UploadTransactionMySqlConnection.php | 44 | 3 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/UploadTransactionMySqlConnector.php | 14 | 1 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/UploadTransactionMySqlPdo.php | 177 | 10 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/UploadTransactionSafety.php | 207 | 15 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/UploadTransactionSqliteConnection.php | 45 | 3 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/UploadTransactionSqliteConnector.php | 15 | 1 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/UploadTransactionSqlitePdo.php | 202 | 15 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Support/UploadTransactionStatement.php | 17 | 2 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |
| app/Traits/HasSlugRedirects.php | 115 | 4 | Slug uniqueness/history/atomic rename/deletion and native collation; preserve. |
| app/Traits/HasUniqueSlug.php | 84 | 1 | Slug uniqueness/history/atomic rename/deletion and native collation; preserve. |
| app/Traits/InteractsWithAssets.php | 610 | 17 | Native owner/witness/compensation contract; R-010/R-011 HIGH risk; no guard deletion. |

The ledger explicitly includes all Support/Services/Traits/Concerns/Providers/Actions/Livewire/Mail/Commands inputs, including native adapters and curated content classes. A method inventory is evidence of coverage, not a claim that every method is problematic. Approved deployment-data command buildPlan/assertPostApplyState are Top20 because they reconcile trusted approved manifests, FK/column/version state and post-apply proof; do not execute their apply mode or delete those guards during an audit.

## 12. Validation audit

| Every request/rule/middleware | Methods | Audit obligation |
| --- | --- | --- |
| app/Http/Middleware/CheckImageSize.php | handle | Public input normalization/context/captcha/phone/approved URLs or security/size middleware |
| app/Http/Middleware/SecurityHeaders.php | handle | Public input normalization/context/captcha/phone/approved URLs or security/size middleware |
| app/Http/Requests/Admin/BlogRequest.php | prepareForValidation, rules, messages | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/BrandingRequest.php | authorize, prepareForValidation, withValidator, rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/CMSRequest.php | authorize, prepareForValidation, rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/CategoryRequest.php | prepareForValidation, rules, messages | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/CourseRequest.php | prepareForValidation, rules, messages | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/DestroyAssetRequest.php | authorize, rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/FAQRequest.php | prepareForValidation, rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/NoticeRequest.php | prepareForValidation, rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/SEORequest.php | authorize, prepareForValidation, rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/ServicePillarRequest.php | prepareForValidation, rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/StoreAssetRequest.php | authorize, rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/StoreStaffRequest.php | authorize, prepareForValidation, after, rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/TeacherRequest.php | rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Admin/TestimonialRequest.php | rules | Admin role/Staff create coercion + whitelisted payload/image/CMS rules |
| app/Http/Requests/Site/ContactRequest.php | authorize, prepareForValidation, rules, messages, failedValidation | Public input normalization/context/captcha/phone/approved URLs or security/size middleware |
| app/Http/Requests/Site/JoinNowRequest.php | helpTopics, authorize, prepareForValidation, allowsDefault, rules, messages, failedValidation | Public input normalization/context/captcha/phone/approved URLs or security/size middleware |
| app/Http/Requests/Site/NewsletterRequest.php | authorize, prepareForValidation, rules, messages, failedValidation | Public input normalization/context/captcha/phone/approved URLs or security/size middleware |
| app/Rules/ApprovedMapEmbedUrl.php | isValid, validate | Public input normalization/context/captcha/phone/approved URLs or security/size middleware |
| app/Rules/OrganizationEmail.php | validate | Public input normalization/context/captcha/phone/approved URLs or security/size middleware |
| app/Rules/PublicMediaPath.php | validate | Public input normalization/context/captcha/phone/approved URLs or security/size middleware |

CMSRequest owns authorization and Staff draft/inactive/not-featured behavior; routes guard sensitive update/delete/role operations before binding. This is useful defense in depth, not redundant removal. BrandingRequest preserves rejected form values and image clear/upload precedence; category/course/blog/testimonial/notice requests enforce content/relationship/JSON/media bounds. Public requests normalize untrusted arrays/non-strings and cap search/context inputs. Contact/JoinNow failedValidation analytics catches must not replace the original validation failure.

Image `mimes` validates content-derived MIME extension, not the browser filename alone. Recaptcha failures remain fail closed outside accepted testing bypass. ApprovedMapEmbedUrl, PublicMediaPath and OrganizationEmail constrain external values. SecurityHeaders and CheckImageSize preserve G07 response and transport limits. R-016 moves immutable definitions only; no validation-rule relaxation or generic FormRequest conversion.

## 13. Exception handling

| Classified catch family | Sites |
| --- | --- |
| transaction ownership / uncertain cleanup: retain primary exception and fail closed | 38 |
| bounded command failure / diagnostics: retain failure exit and no-secret detail | 7 |
| uploaded-file cleanup plus rethrow: preserve ownership | 4 |
| unreadable file/owned upload compensation: retain boundary guard | 3 |
| operational-only post-commit cache failure: programming exceptions rethrown | 1 |
| persisted onboarding / FK deletion failure: redact transport text (R-006) | 2 |
| secondary analytics/mail effect: retain durable primary operation or validation response | 10 |
| degraded shared-data read: review partial-cache TTL (R-007) | 1 |
| OTP transport/token failure: retain uniform response and secret protection | 2 |
| specific early missing temporary upload: retain G07 response contract | 1 |
| invalid CMS markup/JSON: narrow JsonException safe fallback | 2 |
| missing/unavailable transition source: bounded 60-second fallback | 2 |
| remote security check failure: fail closed | 1 |
| UI transport/storage/recovery failure: bounded user feedback or noncritical fallback | 10 |
| unused empty status stub: DELETE R-017 | 1 |

All85 catch sites have exact file/line/context in `catch-classification.json`.38 are transaction/native ownership boundaries where suppressing secondary cleanup errors and retaining primary exceptions is intentional. Upload cleanup rethrows its primary failure; Course cache failures are filtered to operational exceptions and programming errors are rethrown. Command failures retain truthful failure/unknown diagnostics. OTP transport errors intentionally avoid secret-bearing log text and retain uniform responses. Analytics/mail failures remain secondary to durable leads/accounts. CMS JSON catches are narrow expected invalid-input fallbacks; early CaptureHttpRequest catches only missing upload temp files.

Actionable cases are R-006 log redaction, R-007 degraded snapshot TTL and R-017 unused empty JS catch. PublicSiteCache's60-second fallback is retained, not narrowed to a fragile driver exception list. No broad catch was removed or current serious hidden failure inferred from catch count alone.

## 14. Defensive guards

| Guard family | Lexical sites |
| --- | --- |
| native boundary / owner / peer / bytes retention | 30 |
| domain optionality / typed input / existence / compatibility | 231 |
| runtime/configuration qualification and unknown-state handling | 49 |
| untrusted input / authorization / secret lifetime | 50 |
| bootstrap/schema/cache-format safety; memoize repeated work only | 14 |
| schema migration compatibility | 65 |
| production containment / checkpoint idempotence | 15 |
| view/JS dynamic state / fallback / legacy data format | 450 |

`guard-classification.json` records 904 lexical guard/coalesce/environment/schema/type sites with file/line. This count includes ordinary fallback values, not904 unnecessary branches. Keep native root/PDO/generation/callback-owner guards, queue malformed/falsey/runtime drift/cycle checks, authorization/input bounds, production seeder containment and migration schema compatibility. No blanket is_string/method_exists/hasTable cleanup.

Repeated Schema::hasTable deadline calls are measured and can be scoped/lazily evaluated in R-001 without removing safe missing-schema behavior. class_exists around a fixed asset model catalogue is a candidate only inside R-010 after closed-map validation. Legacy portable cache object shapes and notice view path-method alternatives stay until explicit format migration/compatibility proof. Cross-request/global static memoization of native ownership, clock transitions or file deletion validity is forbidden.

## 15. Dead code

One high-confidence small candidate: uncalled window.toggleStatus at sidebar:293–300, whose try/catch is empty and whose comment confirms real UI forms own toggles (R-017). Do not confuse it with actual controller toggleStatus methods/routes, which are used.

Conditional candidates (R-018): non-minified animate/owl counterparts and legacy welcome/course/category/about-detail templates with no tracked route/view includes. Public legacy URLs remain301 contracts. Public static assets can have external consumers; each deletion requires proof beyond literal grep. HasSlugRedirects, teacher/course relations, baseline content classes and explicit production normalization commands are dynamically referenced/public operational contracts, not “dead” because a direct call is absent. Current compiled build assets are all manifest-active; no safe current CSS deletion established.

## 16. Duplication

The12-line normalized scanner found222 cross-file repeated blocks (`source-inventory.json`). Manual semantic classification narrows this to actionable duplication: three asset field catalogues (R-010), two ordered failover traversals with separate policies (R-012), blog show/preview data blocks (R-015), repeated invalidation key families (R-014), shared CMS immutable field ownership (R-016), and equivalent owned-test setup/restore mechanics (R-027). Public category fetching is runtime repeated work (R-002), not merely copied text.

Keep intentional independent queue policies/native witnesses, explicit small controller methods, historical semantic test cases, parallel public/Admin trust boundaries and repeated parameterized validation syntax. Similar create/edit form markup is not sufficient to force generic form builders; the service-pillar _form and SEO/AEO component already show useful existing reuse. No recommendation is based solely on a duplicate-line percentage.

## 17. Database queries

Measured SQL families: deadline Schema existence +future MIN starts/expiry repeated by composers; blog count/list/scheduled MIN; course visibility/count/pagination/category aggregate/featured and eager relation fetch; detail instructor+related course names/testimonial+FAQ/blog pivots; bounded Admin pagination+role queries; dashboard independent statistics; notice list count/eligible set.40→400 has stable counts for every measured surface. with()/loadMissing()/withCount()/limits/paginate already avoid per-card relation N+1 in the inspected paths.

PublicSiteCache triplets are the clear query-count optimization R-001; cold category duplication R-002 follows. Do not use cursor for rendered paginated relationships because cursor cannot eager load; do not replace whereHas just because EXISTS looks long. Leading `%token%` public/admin search cannot be fixed by a normal B-tree and remains bounded by8 tokens/pagination; a search-engine/full-text feature change is outside this cleanup. Dashboard12 queries include8 distinct metrics, not duplicate queries. Native upload raw-PDO witness queries are not captured by these read-only Laravel listener traces; separate native write measurement is required before proposing optimization there.

## 18. Index opportunities

| Actual preserved MySQL table | Actual catalog indexes |
| --- | --- |
| blog_posts | blog_posts_category_index(category); blog_posts_published_at_index(published_at); blog_posts_slug_index(slug); blog_posts_slug_unique(slug) UNIQUE; blog_posts_status_index(status); PRIMARY(id) UNIQUE |
| course_categories | course_categories_order_priority_index(order_priority); course_categories_slug_index(slug); course_categories_slug_unique(slug) UNIQUE; course_categories_status_index(status); PRIMARY(id) UNIQUE |
| courses | courses_category_id_index(category_id); courses_display_order_index(display_order); courses_is_featured_index(is_featured); courses_slug_unique(slug) UNIQUE; courses_status_index(status); courses_teacher_id_foreign(teacher_id); PRIMARY(id) UNIQUE |
| notices | PRIMARY(id) UNIQUE |
| teachers | PRIMARY(id) UNIQUE |
| testimonials | PRIMARY(id) UNIQUE; testimonials_course_id_foreign(course_id) |
| f_a_q_s | PRIMARY(id) UNIQUE |
| join_now_queries | join_now_queries_audience_type_index(audience_type); join_now_queries_course_id_foreign(course_id); join_now_queries_cta_id_index(cta_id); join_now_queries_help_topic_index(help_topic); join_now_queries_inquiry_intent_index(inquiry_intent); join_now_queries_lead_score_index(lead_score); join_now_queries_lead_source_index(lead_source); join_now_queries_lead_status_index(lead_status); join_now_queries_selected_course_index(selected_course); join_now_queries_source_section_index(source_section); PRIMARY(id) UNIQUE |
| contacts | contacts_cta_id_index(cta_id); contacts_lead_source_index(lead_source); PRIMARY(id) UNIQUE |
| analytics_events | analytics_events_audience_type_index(audience_type); analytics_events_device_type_index(device_type); analytics_events_event_name_index(event_name); analytics_events_inquiry_intent_index(inquiry_intent); analytics_events_occurred_at_index(occurred_at); analytics_events_selected_course_index(selected_course); analytics_events_source_section_index(source_section); PRIMARY(id) UNIQUE |
| blog_course | blog_course_course_id_foreign(course_id); PRIMARY(blog_id, course_id) UNIQUE |
| course_faq | course_faq_faq_id_foreign(faq_id); PRIMARY(course_id, faq_id) UNIQUE |
| slug_redirects | PRIMARY(id) UNIQUE; slug_redirects_redirectable_type_old_slug_unique(old_slug, redirectable_type) UNIQUE; slug_redirects_redirectable_type_redirectable_id_index(redirectable_id, redirectable_type) |

Source of actual indexes: unchanged Q `linux-release-schema.json`, collected from native MySQL8.4.11 normal 54 migrations,30 InnoDB tables with utf8mb4_unicode_ci,102 index-column rows and53 constraint rows. This is an actual inspected native schema, not an assumption from migration names. Its path/hash is part of governing preservation. The current audit did not start a new MySQL runtime: only about 2GB physical host capacity was initially available and historical native runtimes remained stopped. SQLite EXPLAIN is not substituted for native MySQL optimizer evidence.

Conditional proposals are R-020 blog(status,published_at), R-021 separate notice(status,starts_at)/(status,expires_at), R-022 course(status,is_featured DESC,display_order ASC,created_at DESC), R-023 testimonial(course_id,status,is_featured DESC,created_at DESC). Each is tied to observed query SQL and actual missing composite catalog entries; full native EXPLAIN ANALYZE, cardinality/skew/write-cost proof is an implementation gate. They are opportunities, not known missing-index defects or guaranteed latency savings. R-024 evaluates exactly redundant nonunique blog/category slug indexes against native full index definitions/plans. Existing FK/unique constraints stay. No teacher/homepage testimonial/contacts/analytics index is proposed without a demonstrated query bottleneck; their small bounded lists and status/search conditions need native workload evidence first.

## 19. Caching

Public caches contain portable arrays/scalars and reject invalid legacy ORM shapes; SiteSetting returns scalar-only values and invalidates per-key cache on mutations. Homepage/shared/sitemap TTLs account for notice starts/expiry and future blog publication. Canonical-origin sitemap keys prevent origin leakage. Current/legacy invalidation aliases are tested and retained. Array cache is the fresh profiler scope; accepted Q covers real database cache/session and production extraction.

R-001 lazy/request-scoped transition reads, R-007 successful/degraded snapshot distinction, R-014 key dependency registry and R-008 request-only asset metadata memo have specific owners. R-009 vault display metadata can be cached with writes/TTL invalidation. Never put native rollback ownership, peer references, destructive purge authority or callback safety behind a cached advisory result. Do not globally memoize clocks/PDO identities or assume cache tags supported by every configured store. Missing settings/safe defaults must remain recoverable after CMS edits; no negative-cache policy change is recommended without dedicated invalidation proof.

| Item / cache owner | Key and lifetime | Invalidation / acceptable staleness |
| --- | --- | --- |
| R-001 public shared/home/sitemap | Existing site_shared_data/homepage_data/canonical-origin sitemap keys; lazy deadline bounded by existing3600/86400 maxima; transition snapshot request-only | Existing CMS invalidations and scheduled start/expiry/publication deadlines retained; no additional cross-request clock staleness |
| R-002 categories | Request-owned public category snapshot (no persistent key) | Discard after request; when stored within shared/home payload, existing course/category invalidations retained |
| R-007 degraded snapshot | Existing site_shared_data; success uses current schedule TTL, degraded failure skips put or maximum60 seconds | Next successful request recovers; failed partial/default result cannot remain for normal 3600-second TTL |
| R-008 display path validity | Normalized local path validity in request-scoped object; no persistent cache key | Discard at request end; disable/revalidate memo across same-request file mutation; deletion/owner proofs always live |
| R-009 advisory vault metadata | media_vault_listing:v1,30 seconds +explicit refresh/client invalidation | Invalidate after every successful supported upload/delete/replace/compensation write; external file changes may be stale <=30 seconds in UI only |
| R-014 dependency registry | Same current per-setting/home/shared/sitemap/used-assets keys and accepted legacy aliases | No global cache flush or unproved alias deletion; successful mutation boundaries preserve cache-failure semantics |

## 20. Boot / runtime cost

Fresh provider-boot listener recorded 0 SQL queries. AppServiceProvider registers connectors/scopes/events/directives; SettingsServiceProvider registers composers and delays DB reads until render; Fortify registers auth/rate-limit responses. There is no measured eager provider DB loop to remove. The avoidable reads occur repeatedly during nested view rendering, evidenced in R-001.

Fresh config/route/view cache gates all pass in the archive fixture. Optimized installed autoload works with explicit archive classmap remap; accepted unchanged Q locked no-dev optimized-autoload artifact proof remains authoritative. No composer dump-autoload was executed through the read-only vendor junction. CLI local boot/timing excludes FPM/OPcache/network/concurrency; do not turn first Blade/Flux compilation milliseconds into production latency forecasts. Authenticated HTML150–168ms warm with <=1.02ms median SQL indicates rendering/layout work dominates this local sample, but full framework/Flux profiling is needed before recommending fragment caching.

## 21. Filesystem / storage

| Surface | Measured repeated File facade calls / allFiles |
| --- | --- |
| homepage | 22 repeated; 0 recursive list |
| courses | 30 repeated; 0 recursive list |
| course-detail | 18 repeated; 0 recursive list |
| blogs | 26 repeated; 0 recursive list |
| blog-detail | 30 repeated; 0 recursive list |
| testimonials-home | 22 repeated; 0 recursive list |
| notices-home | 22 repeated; 0 recursive list |
| dashboard | 0 repeated; 0 recursive list |
| admin-courses | 0 repeated; 0 recursive list |
| admin-course-edit | 0 repeated; 0 recursive list |
| admin-media | 0 repeated; 1 recursive list |
| admin-testimonials | 0 repeated; 0 recursive list |
| admin-notices | 38 repeated; 0 recursive list |
| admin-inquiries | 0 repeated; 0 recursive list |
| admin-contacts | 0 repeated; 0 recursive list |

Counters forward unmodified File facade exists/size/isDirectory/allFiles to Laravel Filesystem, scoped to the HTTP request; they exclude native stat, SplFileInfo and framework calls outside that facade. Repetition is exact method+path. PublicAsset repeats exists/size for the same display path (R-008); MediaController performs one fresh recursive list each open (R-009). Current vault JSON3330 bytes and local39.34ms are actual small-directory baseline, not a large-directory scalability prediction.

InteractsWithAssets uses live existence/reference/native-owner checks at mutation boundaries; no cache there. File write APIs may return false or throw; creation/deletion positive result checks remain. Generated file names/exclusive reservation and protected original names remain. Branding purge consumes advisory used-assets for listing but final secure deletion must retain live checks. Whole public directory/original upload deletion and audit-root cleanup are prohibited. No storage permissions/links/upload bytes changed.

## 22. Blade / rendering

All tracked Blade inputs are inventoried in coverage-ledger; actual rendered view lists and cold HTML for15 surfaces are retained. Public views share header/navbar/footer/analytics and portable composer data. Nested `site.*` composition is the runtime source of deadline multiplication. Category ownership should be handled before unused composer work, not by removing all shared view data.

Authenticated pages include the Flux/Tailwind shell, roles, media selection, form validation/old values, preview/status/destructive controls and Livewire settings. HTML bodies range~68 KB public blog detail to~195 KB admin lists in this synthetic fixture; bytes are measured, but compression/network/DOM cost is not. Role authorization must not be moved solely into Blade. Components already reuse SEO/AEO fields, recaptcha and testimonial avatars; no generic “componentize everything” recommendation. R-015 shared read data and R-016 immutable field catalogue avoid preview/CMS drift without altering rendered structure. Existing escaped text, sanitized rich HTML and contained JSON-LD must retain their trust separation.

## 23. Routes

Fresh fixture `route:list --json` produced173 actual routes; duplicate method/domain/URI tuples:0. Source route files web/settings/console are included in the ledger. Public legacy course/category/catelogue/about/privacy/terms endpoints retain compatibility301 behavior and query parameters where contractual. Preview routes require auth/roles and noindex; Student dashboard behavior differs from privileged stats.

Admin role middleware runs before bindings. Public inquiry/analytics/captcha/throttle and auth/OTP/no-store routes retain existing methods/middleware; status-changing actions remain CSRF-protected server routes. Fortify and Livewire vendor routes are expected. No duplicate-route cleanup or authorization removal found. R-018 may remove unreachable templates only after dynamic-reference proof, never the legacy redirect paths.

## 24. CMS / admin

CMS authority is database-controlled approved content/settings, not a fallback source rewrite. Branding content/image keys, CTA identity/context and SEO/JSON-LD policies are shared with public pages. Staff can create restricted draft/inactive content and manage permitted leads/media, while Admin-only sensitive editing/destructive/newsletter/staff actions remain separate. Image replace/clear/gallery precedence, failed form preservation and optimistic notice/course version checks are frozen.

R-016 clarifies immutable key ownership; R-014 preserves invalidation; R-003/R-004 improve the rich-text lifecycle; R-009 display listing cache is advisory. Do not replace current public business copy/URLs, introduce a new CMS UI, convert standard forms to Livewire, or use cleanup as a reason to relax Staff restrictions. Existing small methods and explicit form fields are often easier to review than a general configurable CRUD engine.

## 25. Frontend JavaScript

| Artifact/module evidence | Measured value |
| --- | --- |
| Committed global authenticated JS | 533444 bytes; gzip 161707 bytes (Python default gzip; build output compression can differ) |
| Isolated source module build | 533485 bytes including 41-byte source-map trailer;424 modules |
| Jodit contribution | 421 modules;788922 of793657 rendered pre-minified bytes (~99.4%);27 language modules |
| Top modules | Selection28022; Jodit24720; table17200; image editor15768; DOM15354; dialog13258 rendered bytes |
| Public load boundary | Public header @vite CSS only; public footer own theme scripts. No public Jodit JS leak demonstrated |

Vite's existing installed analysis plugin recorded actual chunk.modules/renderedLength without new dependency installation or original build edits. Pre-minification module bytes are not additive final compressed bytes; no false per-package final gzip attribution. Rich-text toolbar has a constrained UI but its top-level package import still includes broad editor/language/plugin modules. R-003 route/textarea-triggered dynamic import is the first useful split; aggressive plugin/language pruning is deferred until package-supported entry semantics and full editor behavior are proved.

R-004 batches/scopes MutationObserver work after preserving editor destruction/value synchronization/navigation. Public main.js supports current carousel/WOW/back-to-top/theme behavior; inline notice exclusion/version/storage/timing logic and analytics soft failures are accepted contracts. No blanket jQuery/Bootstrap rewrite or removal of active CDN scripts. R-017 alone removes a proved dormant empty stub.

## 26. Frontend CSS

Committed active generated assets are app-DbDcOX-Y.css298893 bytes, Jodit app-BC2rb0sg.css161360 bytes and authenticated app JS533444 bytes. Current manifest references both CSS files; neither CSS is safe to delete as unused. Q's fresh release build retained an old committed CSS beside fresh35.51 KB app CSS; that artifact observation is not proof the current manifest asset is dead.

The audit's locked junctioned vendor/node_modules build produced223950-byte app CSS, exposing scanner/input sensitivity versus copied-vendor Q and committed inputs. R-019 requires canonical scanner roots/cwd/Flux stub handling and repeatable clean copied-input builds before claiming unused Tailwind selectors. CSS imports Tailwind and Flux; explicit source stubs/Blade/pagination coexist with automatic detection. Absent flux-pro stub path alone does not prove a runtime issue. No visual defect or safe purge ratio established.

Public Bootstrap/style/animate/owl CSS remains the current theme. Non-minified counterparts are conditional R-018 cleanup; active minified/theme files stay. Existing framework public CSS size/style differences are not a license for redesign. Conditional image dimensions/lazy loading belongs R-029, with no CSS-only aesthetic modernization item.

## 27. Images / assets

| Largest tracked raster | Bytes | Actual header dimensions | Reference note |
| --- | --- | --- | --- |
| public/site/img/carousel-2.jpg | 3369542 | [4000, 3000] | Protected originals retained; text references are not DB usage proof |
| public/site/img/logo.png | 1210710 | [1000, 1000] | Protected originals retained; text references are not DB usage proof |
| public/site/img/carousel-1.png | 1115461 | [1001, 561] | DB/template/external consumer must be checked before deletion |
| public/site/uploads/notices/notices.png | 870994 | [1024, 1024] | DB/template/external consumer must be checked before deletion |
| public/site/img/cat-1.jpg | 783269 | [1023, 512] | DB/template/external consumer must be checked before deletion |
| public/site/uploads/notices/give-away.png | 544961 | [884, 740] | DB/template/external consumer must be checked before deletion |
| public/site/img/14054374_1133660613339456_7712155567464271665_o.jpg | 392133 | [2048, 1990] | DB/template/external consumer must be checked before deletion |
| public/site/img/chinese-course.jpg | 339717 | [585, 413] | DB/template/external consumer must be checked before deletion |
| public/site/img/basic-korean.jpg | 306290 | [876, 641] | DB/template/external consumer must be checked before deletion |
| public/site/img/eps-topik.jpg | 303858 | [869, 647] | DB/template/external consumer must be checked before deletion |
| public/site/img/cat-3.jpg | 290620 | [789, 365] | DB/template/external consumer must be checked before deletion |
| public/site/uploads/notices/dasain-special-webdevelopment-class.png | 269248 | [940, 788] | DB/template/external consumer must be checked before deletion |

Header inspection is read-only; no imaging library installed and no image transformed. image-evidence.json includes all inspected image headers and actual rendered img tags/paired dimensions/lazy attributes. Some images lack explicit width/height; this is a layout optimization opportunity, not measured CLS. R-029 introduces only optional approved derivatives/fallbacks after browser byte/LCP/CLS proof and preserves every original protected file/hash. Above-fold heroes should not be blindly lazy-loaded.

Google profile cover/logo copies matching public originals and8 untracked book-cover assets are business material, not accidental duplicates. All25 protected assets remain. No source-text reference does not prove an asset unused in CMS settings/model rows or external URLs. No proposed asset purge relies on the synthetic fixture's business contents.

## 28. Dependency audit

| Scope | Every direct requirement | Constraint / pin | Decision |
| --- | --- | --- | --- |
| Composer require | php | ^8.4 | Installed platform/dev tooling; retain, no upgrade/removal recommendation |
| Composer require | laravel/fortify | ^1.34 | Auth routes/actions/2FA integration retained |
| Composer require | laravel/framework | ^13.0 | Native HTTP/DB/queue/cache/testing contract retained |
| Composer require | laravel/tinker | ^3.0 | Development/operational package; no removal based on current call search |
| Composer require | livewire/flux | ^2.13.1 | Authenticated UI/forms/components retained |
| Composer require | livewire/livewire | ^4.1 | Settings/lifecycle/vendor routes retained |
| Composer require | realrashid/sweet-alert | ^7.3 | Current controller response alerts retained |
| Composer require | spatie/laravel-permission | ^7.3 | Roles/middleware/provisioning retained |
| Composer require-dev | fakerphp/faker | ^1.24 | Installed platform/dev tooling; retain, no upgrade/removal recommendation |
| Composer require-dev | laravel/boost | ^2.2 | Installed platform/dev tooling; retain, no upgrade/removal recommendation |
| Composer require-dev | laravel/pail | ^1.2.5 | Installed platform/dev tooling; retain, no upgrade/removal recommendation |
| Composer require-dev | laravel/pint | ^1.27 | Installed platform/dev tooling; retain, no upgrade/removal recommendation |
| Composer require-dev | laravel/sail | ^1.53 | Installed platform/dev tooling; retain, no upgrade/removal recommendation |
| Composer require-dev | mockery/mockery | ^1.6 | Installed platform/dev tooling; retain, no upgrade/removal recommendation |
| Composer require-dev | nunomaduro/collision | ^8.9 | Installed platform/dev tooling; retain, no upgrade/removal recommendation |
| Composer require-dev | phpunit/phpunit | ^12.5.12 | Installed platform/dev tooling; retain, no upgrade/removal recommendation |
| npm dependencies | jodit | 4.13.23 | Actual dominant editor module; split load R-003, no replacement |
| npm devDependencies | @tailwindcss/vite | ^4.1.11 | Locked build/compiler integration retained |
| npm devDependencies | autoprefixer | ^10.4.20 | Build dependency; trace before removal |
| npm devDependencies | concurrently | ^9.0.1 | composer dev process runner; retained |
| npm devDependencies | laravel-vite-plugin | ^3.0.0 | Locked build/compiler integration retained |
| npm devDependencies | tailwindcss | ^4.0.7 | Locked build/compiler integration retained |
| npm devDependencies | vite | ^8.0.0 | Locked build/compiler integration retained |
| npm optionalDependencies | @rollup/rollup-linux-x64-gnu | 4.9.5 | Conditional obsolete optional direct binary R-031 |
| npm optionalDependencies | @tailwindcss/oxide-linux-x64-gnu | ^4.0.1 | Platform compiler package; retain until native build proof |
| npm optionalDependencies | lightningcss-linux-x64-gnu | ^1.29.1 | Platform CSS compiler; retain |

Locked graphs contain86 Composer production and36 development packages and120 npm lock package entries (includes root/platform optionals). Constraints shown are manifest requirements, not current installed version assertions. Q actual package/runtime inventory and locked no-dev86-package release graph remain preserved. Current audit uses only existing tools/framework sources; no heavy static dependency, npm update/audit fix, composer update or package installation.

R-030 makes CI install lock-faithful; R-031 is a conditional separate future dependency cleanup. No current unused production package is proved. Cached Q vulnerability audits remain their accepted timestamp scope; this audit makes no fresh global advisory claim and does not mutate locks to address hypothetical advisories. Native platform/image/extension/tool constraints stay explicitly unknown for the production target.

## 29. Static-quality observations

All599 tracked paths inventoried;517 text files read/scanned across app/bootstrap/config/routes/database/resources/tests/CI/public inputs,98,672 total text lines including committed/minified libraries. Existing nikic parser inspected PHP inputs in those production/domain directories:760 methods,0 parse errors; Blade-embedded class methods included where parsable. This is structural analysis, not full type/taint proof or a substitute for tests. No new PHPStan/Rector tool installed.

Findings use actual responsibilities/effects, not blanket modern syntax. Older controller methods lack return/parameter types and import/FQCN styles vary; no pure-style batch is prioritized. Native adapters use framework internals/reflection intentionally because public transaction APIs cannot establish all frozen owner/callback facts. Unknown-state guards and explicit narrow trusted-content sanitizers remain. Real categories are recorded in section41; no cosmetic item is inflated into P1/P2.

## 30. Top20 complexity hotspots

| Rank | Exact method | Lines | Branch nodes | Decision proxy | Explicit deps | Mutations | Responsibility | Test difficulty / risk |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| 1 | app/Console/Commands/ProductionReadiness.php:153 deliveryChecks | 55 | 48 | 49 | 1 | 26 | Queue status/store/scheduler/mail evidence | HIGH: false PASS risk; native/status truth-table tests |
| 2 | app/Traits/InteractsWithAssets.php:242 persistWithUploadedAssets | 109 | 46 | 47 | 1 | 18 | Persistence, exclusive upload reservation, ownership-aware compensation | HIGH: physical DB/file effects; broad native callback matrix |
| 3 | app/Console/Commands/ApplyApprovedCourseFaqDeploymentData.php:106 buildPlan | 195 | 27 | 28 | 5 | 46 | Approved data/FK/schema/version reconciliation | HIGH: manifest/plan/apply replay/idempotence tests |
| 4 | app/Http/Controllers/Admin/NoticeController.php:125 update | 78 | 35 | 36 | 4 | 26 | Notice optimistic version +file/DB/cache effects | HIGH: concurrency/clear/photo/trigger/version tests |
| 5 | app/Support/UploadTransactionAttempt.php:234 dispatch | 90 | 31 | 32 | 1 | 29 | Event dispatcher proxy +root/callback permission | HIGH: arbitrary listener/replacement roots |
| 6 | app/Console/Commands/ApplyApprovedCourseFaqDeploymentData.php:595 assertPostApplyState | 120 | 24 | 25 | 5 | 29 | Positive proof of approved course/FAQ data | HIGH: separate post-apply assertions/failure recovery |
| 7 | app/Http/Controllers/Site/ContactController.php:118 joinNowSubmit | 93 | 30 | 31 | 10 | 11 | Validated durable lead +secondary analytics/mail | MEDIUM: mail unavailable must retain lead |
| 8 | app/Support/UploadTransactionAttempt.php:353 rollbackOriginal | 75 | 28 | 29 | 0 | 18 | Exact original transaction manager/root retirement | HIGH: owner/peer/native-level divergence |
| 9 | app/Concerns/ProvesUploadRollback.php:37 performRollBack | 66 | 29 | 30 | 1 | 15 | Positive native rollback before callbacks | HIGH: SQL/PDO generation/exception matrix |
| 10 | app/Support/QueueConnectionResolution.php:13 resolve | 64 | 28 | 29 | 0 | 18 | Typed queue topology/configuration selection | HIGH: malformed/falsey/cycles/drift |
| 11 | app/Http/Controllers/Admin/BrandingController.php:310 update | 113 | 23 | 24 | 4 | 22 | CMS keys +settings persistence +owned image cleanup | HIGH: setting/image preservation and arbitrary callbacks |
| 12 | app/Support/QueueConsumptionCoverage.php:84 resolve | 53 | 27 | 28 | 0 | 14 | Ordered failover leaves ->exact physical store/queue proof | HIGH: same-store/native CLI/parser drift matrix |
| 13 | app/Support/UploadTransactionAttempt.php:622 rollbackPending | 76 | 17 | 18 | 1 | 31 | Detach/retire pending callback ownership | HIGH: sibling/descendant/detached callback batches |
| 14 | app/Console/Commands/ProductionReadiness.php:77 databaseChecks | 75 | 21 | 22 | 3 | 15 | Migration/data/readiness state | MEDIUM: missing/connectivity/approved data unknowns |
| 15 | app/Providers/SettingsServiceProvider.php:28 boot | 78 | 18 | 19 | 8 | 16 | Composer read-cache population/display shaping | MEDIUM: scheduled data/cache failure/recovery |
| 16 | app/Support/QueueWorkerSafety.php:25 classify | 58 | 18 | 19 | 0 | 17 | Native worker policy/transport results | HIGH: PCNTL/reservation timeout truth table |
| 17 | app/Support/UploadTransactionSqlitePdo.php:141 changesNativeBoundary | 55 | 17 | 18 | 0 | 13 | Raw SQLite boundary/compound SQL recognition | HIGH: triggers/EXPLAIN/raw transaction effects |
| 18 | database/migrations/2026_04_29_071915_add_seo_and_aeo_fields_to_models.php:12 up | 86 | 20 | 21 | 1 | 0 | Cross-model SEO/AEO schema additions | MEDIUM: normal forward/reverse migration |
| 19 | app/Http/Requests/Site/JoinNowRequest.php:38 prepareForValidation | 43 | 17 | 18 | 1 | 13 | Public context/phone/untrusted type normalization | MEDIUM: array/malformed input and preservation |
| 20 | app/Traits/HasSlugRedirects.php:18 delete | 73 | 15 | 16 | 2 | 16 | Atomic slug-history/target deletion | HIGH: FK/redirect/concurrency atomicity |

Ranking proxy = branch nodes×3 +mutations +lines/10, where branches include nested closures, if/elseif/loops/catch/case/boolean and/or/coalesce/ternary/match arms. Decision proxy =1+branch nodes; not formal cyclomatic complexity. Dependencies count distinct explicit static/new targets, not injected/global/dynamic graph width. Mutations include locals and properties, not only external state. complexity.json retains all 760 methods and methodology. This explains test/review hotspots without claiming large methods are incorrect; high-risk extraction R-011/R-012/R-013 is gated by semantic/native effects.

## 31. Test architecture

144 inventoried tracked test/harness text inputs. PHPUnit classes are the project's test system. tests/TestCase.php boots Laravel, flushes cache and disables request-forgery middleware for ordinary test helpers; real CSRF enforcement is covered by accepted owned native FPM controls, not inferred from those feature tests. Auth/Settings/roles/security/CMS/content/SEO/public submission/model visibility/slug/concurrency/queue/readiness are represented. Historical Ge0r* transaction classes retain explicit event/raw native/failure matrices and controlled public-path/database swaps.

DatabaseRefresh is appropriate for most feature isolation but cannot substitute for physical file SQLite/native MySQL commit/reconnect tests. The authoritative G03 program uses on-disk SQLite and separate MySQL schemas to expose physical boundaries. Frozen probes and disposable browser wrappers remain unchanged. R-025/R-026/R-027 optimize only equivalent setup or pure cases; never drop test files, scenarios, assertions or native transport coverage. Test names are contract traces rather than cosmetic naming candidates.

## 32. Test duplication

The222 repeated12-line blocks include role/category seeding, approved model payloads, temporary file harness restoration and repeated historical setup. Different callback/root/driver/commit/rollback scenarios often intentionally share fixtures and expected retention logic. Do not merge them solely because text overlaps.

R-027 consolidates a proven-equivalent owned resource fixture, with explicit setup-failure and teardown-failure restoration tests. R-026 splits only pure parser/config cases from database integration; cached implementation drift and actual connector resolution remain integration cases. R-005 repairs the four-category factory exhaustion and enables controlled scale tests. Existing Admin/Staff/Student matrix and historical filenames/data providers remain. An assertion/case mapping ledger is required for future test architecture changes.

## 33. Test performance

| Accepted current-valid program | Tests / assertions | Time seconds | Result |
| --- | --- | --- | --- |
| Linux PHP8.4.26 default SQLite | 2104 /20717 | 532.337878 | 2049 passed,55 intentional MySQL skips,0 errors/failures |
| Windows PHP8.4.20 random seed903728228 | 2104 /20717 | 653.898802 | 2049 passed,55 intentional MySQL skips,0 errors/failures |
| Linux native MySQL sequential | 83 /1118 | 269.700455 | 83 passed,0 skips/errors/failures |

| Slow accepted default classes | Tests | Seconds | Share of532.337878s |
| --- | --- | --- | --- |
| Tests\Feature\Ge0gG03ReconnectIntegrityTest | 29 | 189.467339 | 35.6% |
| Tests\Feature\Ge0r21IntegrityCorrectionTest | 117 | 29.148329 | 5.5% |
| Tests\Feature\Ge0r38RollbackEventRootCallbackOwnershipTest | 109 | 28.269597 | 5.3% |
| Tests\Feature\Ge0r310ConsolidatedArchitectureTest | 92 | 23.226907 | 4.4% |
| Tests\Feature\Ge0r312DurableDestructiveCleanupTest | 72 | 18.008156 | 3.4% |
| Tests\Feature\Ge0r311MutationOwnerExplainTest | 72 | 17.756696 | 3.3% |
| Tests\Feature\Ge0r39TrueCommitBoundaryNativeContinuityTest | 70 | 17.750669 | 3.3% |
| Tests\Feature\Ge0r37CompleteRollbackCallbackSafetyTest | 52 | 13.041136 | 2.4% |
| Tests\Feature\Ge0r22FinalIntegrityCorrectionTest | 53 | 12.314540 | 2.3% |
| Tests\Feature\Ge0r313FinalLocalCorrectionTest | 48 | 11.944468 | 2.2% |

JUnit inputs are preserved current-candidate valid Q runs, not invalid concurrent/setup attempts. This audit did not rerun the2104 suite because no application code changed. Original bad external fixture runs remain explicitly invalid and never count as passes. G03 reconnect29 tests consumes189.467339s (35.6%) on the default file SQLite path; class setup repeatedly resets migration state and normally migrates unique files. R-025 tests a copied normally-migrated template while preserving physical boundaries/schema triggers/random isolation. Profiling must separate setup from native assertion time before promising savings. Native MySQL269.70s has a different runtime/workload and is not comparable to SQLite per-class speed.

## 34. Logging

All25 logging/report source sites are inventoried with file/line in source-inventory.json. Ownership compensation logs preserve primary exceptions and uncertainty/bytes-retained diagnostics; they must remain observable without throwing another cleanup error. Queue/readiness intentionally emits restricted classes/status/detail rather than secrets. OTP send/token failures intentionally avoid raw transport message logs and clear sensitive session/cache state.

R-006 addresses three identified raw exception-message boundaries, using class/operation/safe state identifiers and synthetic redaction tests. No credential leak was reproduced. Analytics failure reporting is secondary and validation analytics must leave the original 422 intact. Do not add high-volume per-view notice fallback warnings that would amplify transient DB failures; degradation diagnostics should be bounded. No log retention/purge or historical log edits performed.

## 35. Security cleanup

No demonstrated serious current security/correctness defect was found in this bounded audit; no R-P0. Current Q's security/auth/artifact/FPM/no-secret/no-store qualification remains accepted with its actual limits. Routes and FormRequests retain Admin/Staff/Student privileges; Fortify/OTP enumeration/locking/TTL/attempt/single-use boundaries; request CSRF; approved organization/map/media URL validation; sanitized public HTML and contained JSON-LD; canonical generation; CAPTCHA fail closed outside tests; protected assets and owned cleanup.

R-006 restricts log messages as preventive debt, not a claimed leak. R-017 removes a dormant empty catch. Never substitute hidden UI/robots for server authorization, skip validation for performance, use cached reference data as deletion authorization, print .env/keys/SMTP/OTP/submitted PII, or widen supported queue/native transports without qualification. No production system or business database was accessed.

## 36. Comments / documentation

Existing curated baseline content literals and historical reports contain business/evidence authority, not stale comments to delete wholesale. Native transaction and queue docs already describe important distinctions; R-028 adds witness/invalidator/test maps next to changed state owners. Keep code comments that explain foreign/sibling callback/root uncertainty and why bytes are retained. Replace the uncalled empty-status “logic would go here” stub by deletion R-017.

Do not rewrite governing historical reports or accepted verdicts. No unsolicited README/document creation: only these two user-requested reports and own evidence exist. Useful future implementation docs must describe final behavior, field ownership and rollback; no long narrative of abandoned refactors or pure formatting cleanup.

## 37. Naming

Legacy firstName/lastName, contact_display/join_now_display, courseCatagory and route/view spelling reflect stored/URL contracts. No cosmetic rename priority. A route/controller compatibility alias may be useful even when misspelled; removing it risks existing links. Queue requested/command/manager names are deliberately separate for native falsey semantics; collapsing them to a generic connection erases meaning. R-011/R-028 use explicit witness/owner/callback vocabulary only when grouping responsibilities, with compatibility preserved. No unrelated mass type/import/member rename proposed.

## 38. Laravel-native replacements

Installed framework source confirms Cache Repository::remember accepts a lazy TTL value/closure evaluated on miss (R-001), avoiding custom cache machinery. Existing withCount/whereHas/eager loads/pagination, FormRequests, DB transactions, afterCommit/afterRollBack, route names, Fortify actions, framework queue commands and normal migrations are already native foundations. R-015 uses a private typed helper; R-014 a small key registry; no generic repository/DTO explosion.

Native APIs alone do not prove frozen transaction owner continuity across arbitrary callbacks/reconnect/raw PDO roots; custom native adapters remain. Native worker command semantics require project guard wrappers to preserve PCNTL/once/listen/timeout qualification. cursor lacks eager-loading behavior; changing render queries to cursor is unsupported. RetryUntil can dominate tries; existing queue retry contracts must not be simplified to a tries flag. Filesystem methods can return false as well as throw. No new framework feature/version guessed without installed source proof.

## 39. Measured performance opportunities

| Item | Current measured waste | Proposed measurable acceptance | Scope limitation |
| --- | --- | --- | --- |
| R-001 | 15–18 exact repeated SQL executions per warm public response | Lazy hit path/no repeated deadline triplet; cold boundaries unchanged | Local array cache/SQLite; native latency separately measured |
| R-002 | Controller+composer cold category aggregate duplicates | At most one equivalent request category query | Cannot change visibility/count/order |
| R-003 | 533444-byte global authenticated editor JS;421 Jodit modules | No editor transfer on no-textarea page; paired manifest acceptance | Public JS already does not load it |
| R-008 | 22/30/38 repeated File facade exists/size calls | One pair per distinct display path per request | Never memoize destructive owner/reference proofs |
| R-009 | One full recursive media list on every open | No repeat scan until explicit invalidation/TTL | Current small fixture, no large-dir promise |
| R-025 | G03 fileSQLite29 tests189.47s,35.6% accepted default time | Matched setup time lower, same native/schema/case effects | No outer transaction substitution |
| R-029 | Multi-MB active rasters measured in source/header inventory | Actual viewport transfer/LCP/CLS reduction with originals unchanged | Browser metrics remain future proof |
| R-020–024 | Observed native-query shapes +actual schema, not native optimizer timing | EXPLAIN ANALYZE/size/write-cost win before migration | Conditional, not current defects |

No percentage latency/CPU savings fabricated. R-004 observer scope, R-019 deterministic CSS and R-026 pure fixtures require additional bounded before/after measurement during implementation. They are structural/reproducibility opportunities, not measured current CPU defects. Preserve a reproducible benchmark fixture and raw inputs with every claimed improvement.

## 40. GE-0 invariant risk map

| Frozen contract | Affected items | Non-negotiable acceptance |
| --- | --- | --- |
| G01/G02 durable CRUD/validation/cache/mail semantics | R-006/007/014/015/016 | Committed entity/lead remains after secondary failures; rejected form/content/image values preserved |
| G03 native owner continuity +RV29/RV30 | R-010/011/025/027 | Exact root/PDO/generation/callback owner, positive rollback proof, no foreign/sibling compensation; uncertain bytes retained |
| R1–R4 historical transaction/upload corrections | R-009/010/011/027 | Live destructive references, protected originals, root/callback/teardown ownership; no blanket unlink or cleanup |
| G04–G06 accepted public/content/role/slug/data contracts | R-002/014/015/016/018/020/022/023/024/029 | Exact visibility/order/redirect/canonical/CTA/Staff role, approved content/data contracts unchanged |
| G07 early request upload transport handling | R-006/R-ACC-01 | 422 JSON/HTML/XHR, sensitive response no-store, unrelated exceptions500, no secret flash/log regression |
| G08 current release/schema/artifact baseline | R-019/030/031/R-ACC-01 | Frozen lock/source/manifest/public exclusions, normal/reversible migrations and optimized production artifact |
| G09–G13 queue selection/worker/readiness | R-012/013/026/028 | Native PCNTL timeout, retry_after reservation/retries/terminal failures/concurrency; falsey/CLI/config/class drift, first-pop equal-store proof, execution schedule revalidation |
| CMS/notice/editor/security/asset acceptance across whole chain | R-001/003/004/007/008/009/014/016/017/019/029 | Scheduled starts/expiry/publications/version/trigger, sanitized authority, no visual regression, original protected 25 assets and18 probes exact |

The table groups governing contracts for risk routing; historical report semantics remain authoritative at their exact source identities, not replaced by these short labels. All seven accepted ancestors remain ancestors of the audit branch. Q is frozen; a future R implementation forms a new candidate and must independently requalify affected and final gates. No serious new defect reopened Q.

## 41. Finding register

| ID | Type | Category | Priority | Risk | Specific finding / impact |
| --- | --- | --- | --- | --- | --- |
| R-001 | CACHE | Performance opportunities | R-P1 | MEDIUM | Evaluate transition deadlines once per request / on cache miss — Eliminate the measured 15–18 repeated SQL executions per public response; warm fully cached homepage should need no transition SQL unless its cache is actually missing. No latency percentage is promised. |
| R-002 | QUERY | Performance opportunities | R-P2 | MEDIUM | Share the public category query result at its existing ownership boundary — One category aggregate/EXISTS query family per request instead of independent controller/composer copies, with identical result IDs/counts. |
| R-003 | FRONTEND | Performance opportunities | R-P1 | MEDIUM | Load the CMS editor only on pages that contain an editor — Non-editor dashboard/list/settings requests should transfer no Jodit JS/CSS module; editor pages retain functional content and load the module once. Final saved bytes must be measured after build. |
| R-004 | FRONTEND | Technical debt | R-P2 | MEDIUM | Scope editor mutation work to relevant added/revealed nodes — One initialization pass per relevant mutation batch; no editor duplicate/destruction/value-loss on unrelated DOM changes. This is structural opportunity, not a claimed measured browser slowdown. |
| R-005 | TEST | Defects | R-P2 | LOW | Remove the four-category factory exhaustion limit — Create at least100 categories with unique slugs in a test process without resetting Faker uniqueness; leave production seeders unchanged. |
| R-006 | SIMPLIFY | Technical debt | R-P2 | LOW | Redact raw transport/database text in fallback logs — Three identified message-bearing boundaries use a tested safe diagnostic schema; persisted-success warnings and original exceptions retain their existing user semantics. |
| R-007 | CACHE | Technical debt | R-P2 | MEDIUM | Avoid caching partial shared-data failure as a normal long-lived snapshot — A successful subsequent request recovers without waiting for the normal one-hour shared-data TTL; no hard failure on missing schema during safe bootstrap. |
| R-008 | CACHE | Performance opportunities | R-P2 | LOW | Memoize public asset existence/size checks for one request — At most one exists/size pair per distinct local path per request, eliminating the measured repeated calls; same asset URL strings and fallback semantics. |
| R-009 | CACHE | Performance opportunities | R-P2 | MEDIUM | Reuse Media Vault listing metadata with explicit write invalidation — After one listing, repeat open has zero recursive scan until invalidation/TTL; selection remains current after every supported upload/delete. Cache is never authoritative evidence for safe purge. |
| R-010 | CONSOLIDATE | Technical debt | R-P1 | HIGH | Centralize the asset reference field catalogue, preserve independent live checks — Three field declarations become one reviewed source; owner/peer queries still execute at each destructive boundary. No query-count reduction through stale ownership caching is permitted. |
| R-011 | ARCHITECTURE | Technical debt | R-P2 | HIGH | Make transaction attempt state groups explicit without removing witnesses — A reviewer can trace each witness, invalidation and callback permission through one state group; prove unchanged native effects rather than target a shorter file. No raw PDO/PFS witness caching or generic transaction replacement. |
| R-012 | CONSOLIDATE | Technical debt | R-P2 | HIGH | Share failover topology traversal without merging qualification policies — One graph validator supplies two independently tested policies; exact supported/unsupported/unsafe/incompatible results and effective names match the current matrix. No broader transport certification. |
| R-013 | SIMPLIFY | Technical debt | R-P2 | HIGH | Separate readiness evidence collection from status presentation — Evidence fields distinguish qualified mode, scheduled selection and store availability; existing PASS/WARN/FAIL truth table and exit status remain exactly the same. |
| R-014 | CONSOLIDATE | Technical debt | R-P2 | MEDIUM | Centralize cache key dependencies while retaining accepted legacy invalidations — One reviewed invalidation dependency declaration; same forget operations for each CMS action, including accepted legacy aliases. |
| R-015 | CONSOLIDATE | Cleanup | R-P2 | LOW | Reuse blog detail view-data assembly between public detail and preview — Two copied query blocks become one; identical view variables/query counts with no new service layer. |
| R-016 | MOVE | Technical debt | R-P2 | MEDIUM | Own the CMS content/image field catalogue outside its controller — Validation, controller and existing Blade fields consume the same immutable definitions; all accepted CMS values still round-trip. |
| R-017 | DELETE | Cleanup | R-P3 | LOW | Delete the unused empty global status-toggle stub — One uncalled global stub and empty catch removed; status forms remain unchanged. |
| R-018 | DELETE | Cleanup | R-P3 | LOW | Remove only proven unreferenced vendor development counterparts and unreachable views — Delete only candidates with a recorded no-consumer proof; no blanket public/build purge or historical removal. |
| R-019 | FRONTEND | Technical debt | R-P2 | MEDIUM | Make Tailwind build scanning inputs reproducible before CSS reduction — Equivalent release inputs yield equivalent CSS/module manifests; any byte reduction must pass mobile/desktop/Flux/hidden-tab visual acceptance. The differing current numbers are diagnostic evidence, not a promised reduction. |
| R-020 | INDEX | Performance opportunities | R-P2 | MEDIUM | Evaluate a blog publication composite index against native plans — Measured native rows examined/filesort/latency improvement is required before an index migration; none is claimed from SQLite. |
| R-021 | INDEX | Performance opportunities | R-P2 | MEDIUM | Evaluate notice transition range indexes after removing duplicate deadline work — Native rows examined reduction on the remaining needed queries; no benefit forecast from tiny10-row fixture. |
| R-022 | INDEX | Performance opportunities | R-P2 | MEDIUM | Evaluate the course visibility/order index with its full category predicate — Require native rows examined/order/latency win; preserve returned ID order and pagination/count semantics. |
| R-023 | INDEX | Performance opportunities | R-P2 | MEDIUM | Evaluate a course testimonial lookup index — Measured native rows examined and latency improvement; no index needed if one/few testimonials per course remain inexpensive. |
| R-024 | DELETE | Cleanup | R-P2 | MEDIUM | Verify and remove duplicate nonunique slug indexes only — At most two redundant physical indexes removed after proof; unique/collation behavior and query plans unchanged. |
| R-025 | TEST | Performance opportunities | R-P1 | HIGH | Reduce repeated physical SQLite migration setup without losing real commit tests — Target setup overhead within the189.47-second class; report actual before/after class time, not a promised35.6% total reduction. Each test retains independent real commit boundaries. |
| R-026 | TEST | Performance opportunities | R-P2 | MEDIUM | Separate pure queue classification fixtures from database integration cases — Same named input matrix/assertions with fewer migrated fixtures; no blanket test conversion or loss of native connector behavior. |
| R-027 | CONSOLIDATE | Technical debt | R-P2 | HIGH | Share owned media/database fixture restoration, keep historical scenarios intact — One tested resource ownership/restore protocol serves equivalent harnesses; historical matrix remains fully traceable with no removed cases. |
| R-028 | DOCUMENT | Technical debt | R-P2 | LOW | Document the native proof boundaries next to the state they protect — Each extracted state group has a documented witness source, invalidation event and covering test; no new runtime behavior. |
| R-029 | FRONTEND | Performance opportunities | R-P2 | MEDIUM | Use optional image derivatives without changing protected originals — Measure transfer reduction and decode/LCP/CLS in owned desktop/mobile browser; all 25 original protected assets remain byte-identical. No current browser metric or compression ratio is claimed. |
| R-030 | DEPENDENCY | Technical debt | R-P2 | LOW | Keep CI dependency installation faithful to frozen locks — Clean runner installation produces the same locked dependency graph and leaves both lockfiles byte-identical. |
| R-031 | DEPENDENCY | Cleanup | R-P3 | LOW | Revalidate obsolete optional build binary declarations separately — One optional package removed only after platform proof; no runtime feature or version changes. |
| R-ACC-01 | TEST | Technical debt | R-P1 | HIGH | Independent acceptance of the implemented R candidate — No lost cases/assertions, byte/DB effects and external contracts; report measured before/after and all remaining uncertainties without fake production readiness. |

Categories are distinct: one concrete development defect R-005, correct-but-risky technical debt, measured or conditional performance opportunities, evidence-backed/conditional cleanup, and cosmetic observations with no planned action. R-P0 current serious defect: none. R-P1 high-value measured load/risk items: R-001/R-003/R-010/R-025 and final acceptance; style is never P1/P2. R-P2 important scoped maintenance/performance; R-P3 optional low-benefit cleanup. Conditional index/image/observer claims retain their proof gaps.

Full per-item files/current problem/exact evidence/proposed change/benefit/risk/impact/invariants/tests/benchmark/rollback/condition are in the implementation plan and identical `recommendation-register.json`. For review completeness, the next register detail is authoritative rather than only this compact table:
### R-001 — Evaluate transition deadlines once per request / on cache miss

Type **CACHE**; category **Performance opportunities**; **R-P1**; risk **MEDIUM**.

Files: `app/Providers/SettingsServiceProvider.php:31; app/Support/PublicSiteCache.php:20,49,75; app/Http/Controllers/Site/SiteController.php`.

Evidence: request-baseline-40.json and request-baseline-400.json: warm homepage23 queries,18 exact duplicate excess; other public pages20–25 queries,15 duplicate excess. Warm homepage has 7 identical notice schema/start/expiry triplets; course/blog views have6. Installed Cache Repository.php:568–596 evaluates a closure TTL only when putting a missed value.

Current problem: Each nested site view evaluates the notice TTL before cache()->remember can return its cached data. The homepage also evaluates notice/blog deadlines for its own cache.

Recommendation: Pass a lazy TTL closure where possible and use a request-scoped transition snapshot for the shared-data/homepage/sitemap call graph. Capture one request clock. Keep start, expiry, scheduled-publication and ceil+1-second calculations, missing-schema fallback and invalidation unchanged. Flush/recreate the scope on subsequent long-lived worker requests.

Benefit: Avoid SQL work when the public data cache is warm. Expected impact: Eliminate the measured 15–18 repeated SQL executions per public response; warm fully cached homepage should need no transition SQL unless its cache is actually missing. No latency percentage is promised.

Condition: Ready for separately authorized implementation

### R-002 — Share the public category query result at its existing ownership boundary

Type **QUERY**; category **Performance opportunities**; **R-P2**; risk **MEDIUM**.

Files: `app/Http/Controllers/Site/CoursesController.php:37; app/Providers/SettingsServiceProvider.php:67; app/Http/Controllers/Site/SiteController.php`.

Evidence: Cold /courses-all 30 queries versus warm23; both category SQL families appear in the cold query trace. SettingsServiceProvider checks offsetExists only after fetching activeCategories. Course visibility includes nullable category and active category rules.

Current problem: Controller and shared-data cache miss both compute active/public category lists with course counts; the composer discards its categories when the view already supplies categories.

Recommendation: Use a request-local category snapshot shared by controller and composer, or defer the composer category branch when the caller already owns categories. Keep counts and ordering exactly equivalent; keep cache invalidation when courses/category status changes.

Benefit: Remove an unnecessary complex category query on cold render. Expected impact: One category aggregate/EXISTS query family per request instead of independent controller/composer copies, with identical result IDs/counts.

Condition: Ready for separately authorized implementation

### R-003 — Load the CMS editor only on pages that contain an editor

Type **FRONTEND**; category **Performance opportunities**; **R-P1**; risk **MEDIUM**.

Files: `resources/js/app.js:1; resources/js/admin/rich-text-editor.js:1; resources/views/layouts/app/sidebar.blade.php:5; resources/views/layouts/app/header.blade.php`.

Evidence: Committed app-CRWgJY2L.js533444 bytes; isolated module build533485 bytes including 41-byte source-map trailer.424 modules,421 Jodit modules,27 language modules;788922/793657 pre-minification rendered bytes are Jodit. Public header loads CSS only; public pages do not load this editor JS.

Current problem: The shared authenticated layout loads a single JS entry that statically imports Jodit, including pages without a rich-text textarea.

Recommendation: Keep a small lifecycle entry and dynamically import a cached editor module when an eligible visible textarea appears. Let Vite load editor CSS with that module. Preserve the Media Vault selection, textarea value synchronization, hidden-tab reveal, form submit, navigating/destruction and global lifecycle API.

Benefit: Remove editor transfer/parse work from authenticated pages without editors. Expected impact: Non-editor dashboard/list/settings requests should transfer no Jodit JS/CSS module; editor pages retain functional content and load the module once. Final saved bytes must be measured after build.

Condition: Ready for separately authorized implementation

### R-004 — Scope editor mutation work to relevant added/revealed nodes

Type **FRONTEND**; category **Technical debt**; **R-P2**; risk **MEDIUM**.

Files: `resources/js/admin/rich-text-editor.js:149,172,178`.

Evidence: Source observer watches document.body childList+subtree and re-queries all CMS textareas. The isolated bundle confirms this module runs on the global authenticated entry; browser CPU impact was not measured in this audit.

Current problem: Every body subtree mutation runs pruneDetachedEditors and initialize(document), including mutations created by Jodit itself.

Recommendation: Batch pending mutation records into one scheduled pass; inspect added/revealed editor-containing nodes and detached tracked textareas. Keep explicit navigation hooks and a bounded full scan when a hidden CMS tab becomes visible.

Benefit: Reduce unnecessary selector work and make lifecycle ownership easier to test. Expected impact: One initialization pass per relevant mutation batch; no editor duplicate/destruction/value-loss on unrelated DOM changes. This is structural opportunity, not a claimed measured browser slowdown.

Condition: Ready for separately authorized implementation

### R-005 — Remove the four-category factory exhaustion limit

Type **TEST**; category **Defects**; **R-P2**; risk **LOW**.

Files: `database/factories/CourseCategoryFactory.php:18`.

Evidence: Initial owned fixture requested12 categories and threw OverflowException after10000 retries. Source has exactly four unique randomElement choices. Canonical fixtures use4; application runtime/Q gates are unaffected.

Current problem: Faker unique()->randomElement is applied to four base category labels before the random suffix, so a fifth category exhausts the generator despite many possible full names.

Recommendation: Generate uniqueness over the final name/slug or use a larger unique sequence while retaining readable category labels and factory states. Do not alter seeded business categories.

Benefit: Allow bounded larger test/benchmark fixtures. Expected impact: Create at least100 categories with unique slugs in a test process without resetting Faker uniqueness; leave production seeders unchanged.

Condition: Ready for separately authorized implementation

### R-006 — Redact raw transport/database text in fallback logs

Type **SIMPLIFY**; category **Technical debt**; **R-P2**; risk **LOW**.

Files: `app/Http/Controllers/Admin/StaffController.php:50; app/Providers/SettingsServiceProvider.php:82; app/Traits/InteractsWithAssets.php:227,377`.

Evidence: source-inventory.json lists25 logging/report sites; StaffController logs getMessage after successful account persistence, Settings provider logs getMessage, asset cleanup context includes message. No secret leak was reproduced and no P0 claim is made.

Current problem: Several fallback warnings concatenate exception messages, whereas OTP/readiness already use restricted diagnostics. Driver/transport messages may contain endpoints or payload details.

Recommendation: Use structured operation, exception class and safe state identifiers. Keep the original exception reporting policy only where configured handlers demonstrably redact sensitive context; never log OTP, mail credentials, submitted inquiry body or SQL bindings.

Benefit: Make operational failures observable without expanding secret exposure. Expected impact: Three identified message-bearing boundaries use a tested safe diagnostic schema; persisted-success warnings and original exceptions retain their existing user semantics.

Condition: Ready for separately authorized implementation

### R-007 — Avoid caching partial shared-data failure as a normal long-lived snapshot

Type **CACHE**; category **Technical debt**; **R-P2**; risk **MEDIUM**.

Files: `app/Providers/SettingsServiceProvider.php:32,41,81,85`.

Evidence: Source returns settings/footer/categories/notices after an Exception; PublicSiteCache falls back to60 seconds only when its own deadline queries fail. A transient shared-data read failure can therefore be stored longer than its degraded condition. This was not injected into a business runtime.

Current problem: The catch inside the remember callback returns its partial/default arrays, which can then be cached using the normal notice TTL up to3600 seconds.

Recommendation: Distinguish successful snapshot from degraded fallback. Preserve a renderable bootstrap fallback but skip storing partial failure or give it an explicit short degraded TTL, with restricted diagnostics. Avoid caching serialized ORM objects.

Benefit: Restore public data promptly after a transient data-source failure. Expected impact: A successful subsequent request recovers without waiting for the normal one-hour shared-data TTL; no hard failure on missing schema during safe bootstrap.

Condition: Ready for separately authorized implementation

### R-008 — Memoize public asset existence/size checks for one request

Type **CACHE**; category **Performance opportunities**; **R-P2**; risk **LOW**.

Files: `app/Support/PublicAsset.php:33,73; resources/views/site/layout/header.blade.php; resources/views/admin/notices/index.blade.php`.

Evidence: Canonical40 fixture forwarding File facade: homepage22 repeated method calls; courses30; blog detail30; admin notice list38. Homepage logo exists/size each run5 times; the admin notice list performs each fallback exists/size method20 times, causing its38 repeated calls. These exclude native PHP/SplFileInfo calls.

Current problem: Repeated URL/canonical/fallback resolution of the same path performs File::exists and File::size each time.

Recommendation: Use a request-scoped path-validity map for normalized local path and resolved fallback. Keep remote URLs, zero-byte/missing fallbacks and canonical base generation unchanged. Do not share this memo with mutation/deletion/ownership logic.

Benefit: Reduce repeated synchronous filesystem metadata work. Expected impact: At most one exists/size pair per distinct local path per request, eliminating the measured repeated calls; same asset URL strings and fallback semantics.

Condition: Ready for separately authorized implementation

### R-009 — Reuse Media Vault listing metadata with explicit write invalidation

Type **CACHE**; category **Performance opportunities**; **R-P2**; risk **MEDIUM**.

Files: `app/Http/Controllers/Admin/MediaController.php:18; app/Http/Controllers/Admin/BrandingController.php:213,501; resources/views/layouts/app/sidebar.blade.php:223`.

Evidence: Canonical /admin/media returns3330-byte JSON,1 role query and one allFiles scan every cold/warm request; median39.34ms in the local CLI fixture. Branding independently lists the same directory for its asset UI. No large directory latency was measured.

Current problem: Every Media Vault open scans all public/site/img files, stats them and sorts them; the shared sidebar refetches the list on every open.

Recommendation: Cache only sorted display metadata under media_vault_listing:v1 for30 seconds or reuse the fetched client list until a known upload/delete/replace event. Invalidate this key after every successful upload/delete/replace/compensation write across Media/Branding/shared asset hooks; permit explicit refresh. Bounded external-file changes may be stale for up to30 seconds in this advisory UI only. Add loading=lazy and stable thumbnails for off-screen vault cards without changing selected paths.

Benefit: Avoid repeat recursive listing on an unchanged vault. Expected impact: After one listing, repeat open has zero recursive scan until invalidation/TTL; selection remains current after every supported upload/delete. Cache is never authoritative evidence for safe purge.

Condition: Ready for separately authorized implementation

### R-010 — Centralize the asset reference field catalogue, preserve independent live checks

Type **CONSOLIDATE**; category **Technical debt**; **R-P1**; risk **HIGH**.

Files: `app/Traits/InteractsWithAssets.php:449,515; app/Http/Controllers/Admin/BrandingController.php:535`.

Evidence: Source repeats Course/BlogPost/Teacher/Testimonial/Notice/Category/ServicePillar/SiteSetting asset mappings in three responsibilities. Cached getUsedAssets is not a proof of safe deletion; peer/native uncertainty must retain bytes.

Current problem: The same model-to-image-field knowledge is maintained separately in owner reference queries, peer veto queries and the cached display usage map.

Recommendation: Create one immutable typed field catalogue in existing Support structure. Consume it separately for fresh owner/peer proofs and advisory display usage. Preserve SiteSetting value handling, all URL normalizations, protected-name exclusions and uncertainty returns. Replace class_exists around the closed catalogue only after validating every model mapping.

Benefit: Reduce drift where a newly supported field is omitted from one reference scan. Expected impact: Three field declarations become one reviewed source; owner/peer queries still execute at each destructive boundary. No query-count reduction through stale ownership caching is permitted.

Condition: Ready for separately authorized implementation

### R-011 — Make transaction attempt state groups explicit without removing witnesses

Type **ARCHITECTURE**; category **Technical debt**; **R-P2**; risk **HIGH**.

Files: `app/Support/UploadTransactionAttempt.php:13,102,177,234,353,622; app/Support/UploadTransactionSafety.php:36,83; app/Concerns/ProvesUploadRollback.php:37`.

Evidence: AST top20 includes dispatch31 branch proxies/29 mutations, rollbackOriginal28/18, rollbackPending17/31; persistWithUploadedAssets46/18. G03/RV29/RV30/R31–313 tests demonstrate why apparent repeated checks are necessary.

Current problem: One attempt object combines dispatcher proxying, begin selection, root/native identity, rollback authorization, callback ownership and restoration across many mutable fields.

Recommendation: First extract immutable captured identity and separately owned callback authorization state, then expose named predicates for begin/commit/rollback decisions. Keep native PDO/root/generation reads at each original boundary. Change one state group per commit; stop extraction if it adds indirection without reducing duplicated state transitions.

Benefit: Make illegal state combinations and responsibilities easier to reason about. Expected impact: A reviewer can trace each witness, invalidation and callback permission through one state group; prove unchanged native effects rather than target a shorter file. No raw PDO/PFS witness caching or generic transaction replacement.

Condition: Ready for separately authorized implementation

### R-012 — Share failover topology traversal without merging qualification policies

Type **CONSOLIDATE**; category **Technical debt**; **R-P2**; risk **HIGH**.

Files: `app/Support/QueueWorkerSafety.php:87; app/Support/QueueConsumptionCoverage.php:84; app/Support/QueueConnectionResolution.php:13`.

Evidence: Two recursive resolve methods repeat ordered children, nonempty array_is_list and cyclic-reference logic. Worker supports database/sync timeout policy; consumption requires equal database/table/queue stores and first-child pop coverage. Resolution separately preserves requested/command/manager falsey selections and runtime drift.

Current problem: Worker timeout safety and consumer coverage independently traverse ordered failover children and validate list/name/cycle structure, while applying different leaf policies.

Recommendation: Extract an immutable ordered topology walk that retains raw configuration, ancestry, selection and diagnostics; keep timeout and consumption evaluators separate. Do not resolve unsupported connectors or discard malformed/falsey values. Snapshot applies only within one classification; scheduling must reclassify at execution.

Benefit: Reduce duplicated graph traversal while making distinct proof obligations visible. Expected impact: One graph validator supplies two independently tested policies; exact supported/unsupported/unsafe/incompatible results and effective names match the current matrix. No broader transport certification.

Condition: Ready for separately authorized implementation

### R-013 — Separate readiness evidence collection from status presentation

Type **SIMPLIFY**; category **Technical debt**; **R-P2**; risk **HIGH**.

Files: `app/Console/Commands/ProductionReadiness.php:153,256; routes/console.php`.

Evidence: AST ranking number1. Pending count null intentionally means unproven/unavailable; an empty table is informational and cannot certify a running worker. The accepted local production fixture correctly refuses missing CAPTCHA/array mail.

Current problem: deliveryChecks mixes queue capability, scheduled-event execution-time proof, store query availability and presentation ternaries in a55-line method with 48 branch proxies.

Recommendation: Collect one explicit immutable delivery evidence result, then render the existing status rows from pure decisions. Keep scheduler filtersPass, exact generated command, native timeout qualification, coverage revalidation and explicit null states. Retain separate mail readiness.

Benefit: Prevent future simplification from turning absence or stale schedule data into a false PASS. Expected impact: Evidence fields distinguish qualified mode, scheduled selection and store availability; existing PASS/WARN/FAIL truth table and exit status remain exactly the same.

Condition: Ready for separately authorized implementation

### R-014 — Centralize cache key dependencies while retaining accepted legacy invalidations

Type **CONSOLIDATE**; category **Technical debt**; **R-P2**; risk **MEDIUM**.

Files: `app/Http/Controllers/Controller.php:16; app/Support/PublicSiteCache.php:96; app/Models/SiteSetting.php; app/Http/Controllers/Admin/BrandingController.php:402`.

Evidence: Base clearSiteCache and clearBlogCaches both forget homepage_data/homepage_data_v2/sitemap variants; SiteSetting per-key keys and site_used_assets have separate owners. Existing tests intentionally poison legacy keys, so no-producer text search does not permit dropping invalidation.

Current problem: Cache key lists are repeated across generic CMS mutations, blog transitions, settings and asset operations, with current and legacy format keys.

Recommendation: Create a small explicit surface-to-key dependency registry including canonical-origin sitemap variants and known legacy aliases; use it at existing successful mutation points. Keep cache-failure semantics separate from database success and retain key-generation functions.

Benefit: Reduce missed invalidations when changing a public surface. Expected impact: One reviewed invalidation dependency declaration; same forget operations for each CMS action, including accepted legacy aliases.

Condition: Ready for separately authorized implementation

### R-015 — Reuse blog detail view-data assembly between public detail and preview

Type **CONSOLIDATE**; category **Cleanup**; **R-P2**; risk **LOW**.

Files: `app/Http/Controllers/Site/BlogController.php:29,66`.

Evidence: The two blocks use the same publiclyVisible scopes, category eager load, course ordering/limit3 and recent published-post ordering/limit3. Course controller already has a private courseDetailViewData helper.

Current problem: Public show and authorized preview repeat related-course and recent-post query construction.

Recommendation: Extract private blogDetailViewData(BlogPost):array used by both paths. Leave slug-history lookup, visibility ownership, 301 query-string preservation, preview authorization and noindex response construction in their original paths.

Benefit: Prevent preview/public rendering drift. Expected impact: Two copied query blocks become one; identical view variables/query counts with no new service layer.

Condition: Ready for separately authorized implementation

### R-016 — Own the CMS content/image field catalogue outside its controller

Type **MOVE**; category **Technical debt**; **R-P2**; risk **MEDIUM**.

Files: `app/Http/Controllers/Admin/BrandingController.php:27; app/Http/Requests/Admin/BrandingRequest.php:143; resources/views/admin/branding/index.blade.php`.

Evidence: BrandingRequest imports controller constants such as REMOVABLE_IMAGE_KEYS; Branding controller also performs settings updates, asset list display, destructive purge, file rewiring and compatibility values.

Current problem: Branding controller carries a large content/image key catalogue used by request validation, creating a request-to-controller dependency alongside its file/persistence/UI responsibilities.

Recommendation: Move only the immutable field definitions into an existing-domain Support catalogue; keep public controller constants as compatibility aliases if tests/external callers depend on them. Do not move transaction/file ownership or change any setting key, default, textarea binding or sanitize rule.

Benefit: Clarify who owns the CMS field contract. Expected impact: Validation, controller and existing Blade fields consume the same immutable definitions; all accepted CMS values still round-trip.

Condition: Ready for separately authorized implementation

### R-017 — Delete the unused empty global status-toggle stub

Type **DELETE**; category **Cleanup**; **R-P3**; risk **LOW**.

Files: `resources/views/layouts/app/sidebar.blade.php:293`.

Evidence: Whole tracked source/reference search finds no window.toggleStatus caller; real toggles are server form routes/controller methods. This JS stub has no request or persistence effect and one empty catch.

Current problem: window.toggleStatus changes the badge to WAIT... then executes an empty try/catch with a comment that real status changes use forms.

Recommendation: Delete this global function only after a browser/source caller check. Retain every real toggle form, route/controller and role guard.

Benefit: Remove misleading dormant behavior and a silent no-op catch. Expected impact: One uncalled global stub and empty catch removed; status forms remain unchanged.

Condition: Ready for separately authorized implementation

### R-018 — Remove only proven unreferenced vendor development counterparts and unreachable views

Type **DELETE**; category **Cleanup**; **R-P3**; risk **LOW**.

Files: `public/site/lib/animate/animate.css; public/site/lib/owlcarousel/assets/owl.carousel.css; public/site/lib/owlcarousel/assets/owl.theme.default.css; resources/views/welcome.blade.php; resources/views/site/courses/courses.blade.php; resources/views/site/courses/courses-category.blade.php; resources/views/site/about/about-detail.blade.php`.

Evidence: Tracked reference scan has no active include of these full CSS paths or named legacy templates; route:list shows redirect compatibility paths. A literal search cannot prove absence of externally served asset consumers.

Current problem: Full/non-minified library CSS counterparts and legacy page templates remain despite current templates loading minified assets and legacy controller methods returning redirects.

Recommendation: Confirm route/view/component dynamic references and external static URL compatibility before deleting each individual candidate. Preserve licenses, minified runtime assets, redirect routes and all 25 protected business assets. If external use is unknown, leave the candidate.

Benefit: Reduce dormant repository baggage without changing active UI. Expected impact: Delete only candidates with a recorded no-consumer proof; no blanket public/build purge or historical removal.

Condition: Conditional per-file consumer proof; deferral is acceptable

### R-019 — Make Tailwind build scanning inputs reproducible before CSS reduction

Type **FRONTEND**; category **Technical debt**; **R-P2**; risk **MEDIUM**.

Files: `resources/css/app.css:1; vite.config.js:1; public/build/manifest.json`.

Evidence: Committed manifest references298893-byte app-DbDcOX-Y.css. Accepted Q copied-vendor build app CSS35.51 KB; audit junction build223950 bytes. Jodit CSS161360 bytes is separately active. No missing-class/visual defect was demonstrated.

Current problem: Equivalent locked JS builds have materially different generated app CSS under committed, copied-vendor release and junctioned audit fixtures; source scanner inputs are not yet proven equivalent.

Recommendation: Record canonical clean release cwd, source roots, vendor/Flux stub handling and ignored-output boundary. Explicitly bound scanning only after identifying all live Flux/Livewire/template classes. Build twice in clean equivalent copied inputs and compare manifests/classes; then remove confirmed over-scan sources. Retain active assets until new manifest is accepted.

Benefit: Make CSS size/class output deterministic and create an evidence-based optimization boundary. Expected impact: Equivalent release inputs yield equivalent CSS/module manifests; any byte reduction must pass mobile/desktop/Flux/hidden-tab visual acceptance. The differing current numbers are diagnostic evidence, not a promised reduction.

Condition: Ready for separately authorized implementation

### R-020 — Evaluate a blog publication composite index against native plans

Type **INDEX**; category **Performance opportunities**; **R-P2**; risk **MEDIUM**.

Files: `app/Models/BlogPost.php:27,37; app/Http/Controllers/Site/BlogController.php:17,39; database/migrations (new reversible migration only after proof)`.

Evidence: Actual warm trace includes status=published AND published_at<=? ordered published_at DESC/limit9 or3; scheduled TTL asks status=published AND published_at>? MIN(published_at). Q actual MySQL catalog confirms single-column indexes and slug_unique.

Current problem: Public and scheduled queries filter status and published_at, while the preserved schema has separate single-column status/published_at indexes.

Recommendation: On an owned representative MySQL8.4 schema, EXPLAIN ANALYZE the current queries and candidate(status,published_at). Add only if rows examined/sort/latency materially improve without redundant write cost. Keep non-null/nonempty slug predicate and exact publication semantics.

Benefit: Potential bounded range/order scan for published and scheduled posts. Expected impact: Measured native rows examined/filesort/latency improvement is required before an index migration; none is claimed from SQLite.

Condition: Conditional native EXPLAIN/benchmark proof; current audit has actual index catalog and query trace, no new MySQL runtime

### R-021 — Evaluate notice transition range indexes after removing duplicate deadline work

Type **INDEX**; category **Performance opportunities**; **R-P2**; risk **MEDIUM**.

Files: `app/Support/PublicSiteCache.php:27,31; app/Models/Notice.php; database/migrations (new reversible migration only after proof)`.

Evidence: Prepared SQL trace: SELECT MIN(starts_at) WHERE status=active AND starts_at>? and MIN(expires_at) WHERE status=active AND expires_at>=?. Q MySQL schema indexes contains only notices PRIMARY. Current fixture has 10 notices; no scaled native bottleneck established.

Current problem: Notice deadline queries repeatedly filter active status and start/expiry ranges; actual notices table has PRIMARY only.

Recommendation: First implement R-001. Then test separate(status,starts_at) and(status,expires_at) candidates on realistic scheduled/expired/null distributions. Add only indexes whose independent MIN/range plan and write cost justify them; do not assume one index serves both different range columns.

Benefit: Potential reduce the remaining cold/miss transition scan at larger notice counts. Expected impact: Native rows examined reduction on the remaining needed queries; no benefit forecast from tiny10-row fixture.

Condition: Conditional after R-001 and native plan evidence

### R-022 — Evaluate the course visibility/order index with its full category predicate

Type **INDEX**; category **Performance opportunities**; **R-P2**; risk **MEDIUM**.

Files: `app/Models/Course.php:49,62; app/Http/Controllers/Site/CoursesController.php:58,95; database/migrations (new reversible migration only after proof)`.

Evidence: Actual SQL in course list/home queries and preserved MySQL catalog.40→400 query counts remain23 for listing, so this is not an N+1 fix. Nullable category OR related active category remains part of visibility.

Current problem: Course listing filters active visibility and orders featured DESC, display_order ASC, created_at DESC; schema has individual status/is_featured/display_order/category indexes.

Recommendation: Test native composite(status,is_featured DESC,display_order ASC,created_at DESC) using exact query/filter and real category distribution. Compare with current indexes; keep separate FK support and do not replace EXISTS with a join unless duplicates/null visibility equivalence is proven.

Benefit: Potential avoid filesort and reduce scanned active courses at larger cardinality. Expected impact: Require native rows examined/order/latency win; preserve returned ID order and pagination/count semantics.

Condition: Conditional native proof

### R-023 — Evaluate a course testimonial lookup index

Type **INDEX**; category **Performance opportunities**; **R-P2**; risk **MEDIUM**.

Files: `app/Http/Controllers/Site/CoursesController.php:163; app/Models/Testimonial.php; database/migrations (new reversible migration only after proof)`.

Evidence: Actual detail trace filters course_id/status and orders is_featured DESC/created_at DESC LIMIT1. Homepage instead filters active without course_id, so the same left prefix cannot serve both automatically.

Current problem: Course detail chooses one active course-linked testimonial by featured/newest; preserved indexes are PRIMARY and course_id foreign-key index.

Recommendation: Test(course_id,status,is_featured DESC,created_at DESC) on owned MySQL with realistic per-course testimonial cardinality. Add only if existing course_id scan is measurably insufficient; do not also add a homepage index without separate proof.

Benefit: Potential bounded course-specific top testimonial lookup. Expected impact: Measured native rows examined and latency improvement; no index needed if one/few testimonials per course remain inexpensive.

Condition: Conditional native proof

### R-024 — Verify and remove duplicate nonunique slug indexes only

Type **DELETE**; category **Cleanup**; **R-P2**; risk **MEDIUM**.

Files: `database/migrations/2026_05_02_143514_add_performance_indices_to_main_tables.php; database/migrations (new reversible index cleanup)`.

Evidence: Q linux-release-schema.json lists both named indexes for each table; actual slug queries use equality and no alternate prefix. Catalog row-level prefix/collation/visibility must still be checked before declaring operational redundancy.

Current problem: blog_posts and course_categories have both slug_index and slug_unique on the same column in the preserved MySQL catalog.

Recommendation: Inspect SHOW INDEX details and native equality/prefix/order plans. Drop only the exactly redundant nonunique slug_index through a reversible migration, retain slug_unique and restore the dropped original in down(). Do not rewrite historical migrations.

Benefit: Reduce duplicate index storage and write maintenance. Expected impact: At most two redundant physical indexes removed after proof; unique/collation behavior and query plans unchanged.

Condition: Conditional complete native catalog and plan equality

### R-025 — Reduce repeated physical SQLite migration setup without losing real commit tests

Type **TEST**; category **Performance opportunities**; **R-P1**; risk **HIGH**.

Files: `tests/Feature/Ge0gG03ReconnectIntegrityTest.php:35,50,101; phpunit.xml`.

Evidence: Accepted current default JUnit:29 tests189.467339s,35.6% of532.337878s total. Source intentionally uses file SQLite/DatabaseTruncation and resets migrated state; these cases cannot be replaced by outer rollback transactions.

Current problem: The physical SQLite reconnect class resets RefreshDatabaseState::$migrated and rebuilds a unique on-disk schema for each test so native commit/reconnect effects can be observed.

Recommendation: Prototype an immutable normally migrated empty SQLite template copied to a unique file per test, or a safe per-worker migration reuse with complete table/connection cleanup. Keep a separate full migration/rollback test gate and verify triggers/schema hash. Native MySQL owner/peer tests remain real. Discard optimization if isolation/random order fails.

Benefit: Reduce the largest measured suite setup cost while retaining physical durability evidence. Expected impact: Target setup overhead within the189.47-second class; report actual before/after class time, not a promised35.6% total reduction. Each test retains independent real commit boundaries.

Condition: Ready for separately authorized implementation

### R-026 — Separate pure queue classification fixtures from database integration cases

Type **TEST**; category **Performance opportunities**; **R-P2**; risk **MEDIUM**.

Files: `tests/Feature/QueueConnectionResolutionTest.php; tests/Feature/QueueConsumptionCoverageTest.php; tests/Feature/QueueEffectiveNameTest.php; tests/Feature/QueueFailoverSafetyTest.php; tests/Feature/QueueWorkerSafetyTest.php`.

Evidence: Source reviewed all five queue classes; lexical duplication includes configuration fixture arrays and setUp helpers. Pure resolveWorkerQueue uses Symfony ArgvInput; actual enqueue/worker/store cases need DB/native coverage. Timings are available in accepted JUnit class ledger.

Current problem: Many configuration/parser/falsey/cycle cases share RefreshDatabase and app boot with tests that genuinely require queue store/scheduler/native side effects.

Recommendation: Move only cases proved independent of DB to isolated unit/container fixtures with explicit config/manager reset and unchanged datasets/assertions. Keep actual connector resolution, cached implementation drift and readiness DB/scheduler/native cases as integration tests.

Benefit: Reduce unnecessary schema setup and clarify proof boundaries. Expected impact: Same named input matrix/assertions with fewer migrated fixtures; no blanket test conversion or loss of native connector behavior.

Condition: Ready for separately authorized implementation

### R-027 — Share owned media/database fixture restoration, keep historical scenarios intact

Type **CONSOLIDATE**; category **Technical debt**; **R-P2**; risk **HIGH**.

Files: `tests/Feature/Ge0r21IntegrityCorrectionTest.php; tests/Feature/Ge0r22FinalIntegrityCorrectionTest.php; tests/Feature/Ge0r31TransactionBeginSafetyTest.php through Ge0r313FinalLocalCorrectionTest.php; tests/Feature/Admin/TestAssetSurvivalRegressionTest.php`.

Evidence: Inventory has 222 repeated12-line blocks across production/views/tests; many test copies are safety harness mechanics, while scenarios differ materially in callbacks, raw transactions and root identity. Count alone is not duplication proof.

Current problem: Historical upload matrices repeat temporary public-path swaps, DB configuration restoration, file creation and teardown protocols.

Recommendation: Extract only an owned fixture harness into existing Tests support structure after mapping each teardown obligation. Keep all historical test files/data providers/scenario names and assertions; add failure-during-setup and teardown restoration tests. Leave intentional semantic repetition visible.

Benefit: Reduce accidental test cleanup collisions and state leakage. Expected impact: One tested resource ownership/restore protocol serves equivalent harnesses; historical matrix remains fully traceable with no removed cases.

Condition: Ready for separately authorized implementation

### R-028 — Document the native proof boundaries next to the state they protect

Type **DOCUMENT**; category **Technical debt**; **R-P2**; risk **LOW**.

Files: `app/Support/UploadTransactionAttempt.php:212,325,443,503; app/Support/UploadTransactionMySqlPdo.php; app/Support/QueueConsumptionCoverage.php:13; app/Support/QueueConnectionResolution.php:13`.

Evidence: Top20 structural ledger and accepted G03/RV29/RV30/G09–G13 failures show why simple transactionLevel/is_string/queue-empty checks are insufficient. Existing array-shape docs are useful but do not map every witness to invalidation event.

Current problem: Large safety objects depend on subtle differences between framework level, native PDO root, generation, callback owner and diagnostic selection fields.

Recommendation: After any R3/R4 structural change, add concise PHPDoc state/invalidator tables and links to exact unchanged scenario tests. Clarify requested/command/manager selection and store proof versus running worker proof. Keep comments beside owners; avoid historical report rewrites or style-only renaming.

Benefit: Make future reviews less likely to remove a necessary safety distinction. Expected impact: Each extracted state group has a documented witness source, invalidation event and covering test; no new runtime behavior.

Condition: Ready for separately authorized implementation

### R-029 — Use optional image derivatives without changing protected originals

Type **FRONTEND**; category **Performance opportunities**; **R-P2**; risk **MEDIUM**.

Files: `resources/views/site/index.blade.php; resources/views/site/layout/header.blade.php; app/Support/PublicAsset.php; public/site/img (new derivatives only after approval)`.

Evidence: Tracked byte/header inventory: carousel-2.jpg3369542, logo.png1210710, carousel-1.png1115461, cat-1.jpg783269. Actual dimensions and rendered img tags in image-evidence.json. Protected Google cover/logo duplicates are business assets, not deletion candidates.

Current problem: Active referenced raster assets include multi-megabyte originals; some rendered images lack paired dimensions/lazy-loading. Mobile viewport/transfer measurements are still needed.

Recommendation: Generate opt-in responsive modern-format derivatives and explicit intrinsic dimensions for audited active templates while keeping original URLs/bytes and reliable fallback. Lazy-load below-fold media only; preserve above-fold hero priority and notice popup dimensions/behavior. Resolve CMS dimensions from controlled metadata, not arbitrary URLs.

Benefit: Reduce image transfer on supported viewports without erasing original assets. Expected impact: Measure transfer reduction and decode/LCP/CLS in owned desktop/mobile browser; all 25 original protected assets remain byte-identical. No current browser metric or compression ratio is claimed.

Condition: Ready for separately authorized implementation

### R-030 — Keep CI dependency installation faithful to frozen locks

Type **DEPENDENCY**; category **Technical debt**; **R-P2**; risk **LOW**.

Files: `.github/workflows/tests.yml:37; .github/workflows/lint.yml; package-lock.json`.

Evidence: Workflows contain install commands capable of updating lock resolution. Frozen npm lock and exact Jodit4.13.23 are required; no package update is authorized. composer install already uses the lock.

Current problem: CI uses npm i/npm install even though the application has a committed exact lock; a deterministic release process is already part of accepted Q.

Recommendation: Change only CI installation to npm ci after validating the current lock on the existing supported Node22/Linux runner. Preserve package versions/locks. Verify CI invokes the same production input/build manifest gates as release acceptance; no automatic pushes/formatter commits.

Benefit: Reduce dependency/build drift between CI and accepted release. Expected impact: Clean runner installation produces the same locked dependency graph and leaves both lockfiles byte-identical.

Condition: Ready for separately authorized implementation

### R-031 — Revalidate obsolete optional build binary declarations separately

Type **DEPENDENCY**; category **Cleanup**; **R-P3**; risk **LOW**.

Files: `package.json:24; package-lock.json:441,1756`.

Evidence: Lock root explicitly requests the Rollup binary; Vite8 dependencies list Rolldown, not this direct Rollup binary. This audit did not remove/install any dependency or prove all Linux build tool consumers absent.

Current problem: A direct optional @rollup/rollup-linux-x64-gnu4.9.5 declaration remains, while locked Vite8 uses rolldown1.0.3.

Recommendation: Trace the locked dependency graph and build config on an owned Linux runner. Remove the optional declaration only if no current tool consumes it and native Linux/Windows builds/platform gates remain equivalent. Requires separately authorized lock change; no framework/library upgrades bundled.

Benefit: Avoid carrying a demonstrably obsolete platform package. Expected impact: One optional package removed only after platform proof; no runtime feature or version changes.

Condition: Conditional dependency consumer proof and explicit authorization to change locks

### R-ACC-01 — Independent acceptance of the implemented R candidate

Type **TEST**; category **Technical debt**; **R-P1**; risk **HIGH**.

Files: `All changed files; GE-0G/GE-0Q governing evidence and immutable probes; own future R acceptance evidence root`.

Evidence: The frozen Q baseline has valid2104/20717 default and random suites,83/1118 MySQL, native queue/probe matrices, locked artifact/caches and source/asset/probe preservation. This audit changes none of those inputs.

Current problem: Cleanup across cache/queue/ownership/frontend/test fixtures can silently alter accepted behavior if acceptance uses only shallow unit tests.

Recommendation: Have a reviewer who did not implement R validate each phase and final exact HEAD/parent/locks/source/artifact, all affected frozen matrices and new benchmarks. Run minimum targeted tests per phase; final full default+one random order, native MySQL/PHP8.4/queue/timeouts/concurrency, browser/mobile/artifact/security/caches and backup/restore gates on owned fixtures.

Benefit: Make each claimed simplification/optimization independently reviewable. Expected impact: No lost cases/assertions, byte/DB effects and external contracts; report measured before/after and all remaining uncertainties without fake production readiness.

Condition: Ready for separately authorized implementation

## 42. Deletion candidates

R-017: exact uncalled empty global toggle stub, LOW risk, real server forms retained. R-018: conditional full/minified library counterparts and unreachable templates, per-file proof required; redirect URLs/licenses/protected business assets retained. R-024: at most two exactly redundant native nonunique slug indexes, requires catalog+plan equality and reversible migration; no historical migration edit. R-031: conditional optional build binary, separate dependency/lock authorization and platform proof required.

No unconditional current compiled-CSS deletion, original image deletion, test removal, historical report/evidence/probe deletion, public upload purge, frozen command removal or legacy route deletion. A lack of literal reference alone is a candidate, not safe deletion authorization.

## 43. Consolidation candidates

R-010 asset field catalogue: centralize declarations, keep fresh owner/peer/display responsibilities separate. R-012 ordered topology traversal: centralize structural traversal, keep worker timeout and consumer store policies separate. R-014 invalidation key dependencies: preserve current/legacy aliases. R-015 exact blog view data block: private helper analogous to existing course helper. R-016 immutable CMS field owner: move definitions without stored key changes. R-027 owned test mechanics: preserve scenario visibility/cases/assertions. R-011 groups explicit native state, with one independent proof boundary per commit.

Avoid generic CRUD services, broad repositories, component-for-every-snippet refactors, policy authorization removal, collapsing all guard predicates or introducing caches for destructive certainty. Consolidation must reduce real duplicated knowledge/state without blurring distinct invariants.

## 44. Optimization candidates

First R-001 lazy/request-scoped cache deadlines and R-008 repeated display path stats; then R-002 cold category reuse. R-003 editor module split avoids measured global non-editor transfer; R-004 observer scoping follows functional lifecycle tests. R-009 metadata listing cache is separate from deletion authority. R-025/R-026 test setup work is changed only with matched timings and full isolation/coverage. R-029 responsive derivatives preserve originals and require browser evidence.

R-020–024 native indexes remain conditional; evaluate only after duplicate queries are removed and realistic optimizer/size/write-cost evidence exists. R-019 first stabilizes scanner input; no speculative selector purge. R-007 recovery caching and R-030 lock-faithful CI improve reliability, with no fabricated speed claims.

## 45. Low-value / no-action findings

No planned action: cosmetic return-type/import/comment format sweeps; blanket enums/value objects/repository layer; controller line-count targets; renaming historical tests/routes/storage fields; replacing all Blade with components/Livewire; replacing jQuery/Bootstrap or active dependencies; speculative full-text/indexes; generic dashboard caching; negative-setting-cache tweaks without measured workload; cursor conversion of paginated eager loads; caching PFS/native ownership evidence; blanket catch/guard narrowing; automatic image/orphan/file purge; removing cached legacy key aliases; declaring active generated CSS unused from Q's extra artifact copy.

Small count()->exists opportunities on delete-veto checks are reasonable only when a measured large relation warrants them; no current demonstrated bottleneck or priority. Teacher/home testimonial/etc indexes deferred for insufficient native workload proof. Optional deletion candidates remain if external consumers are unknown. These observations are recorded to avoid widening implementation into style work.

## 46. Recommended implementation sequence

Maintain controlled R1–R10 boundaries, one reviewable responsibility per commit, no combined dependency/schema/ownership/frontend sweep. Start R1 R-017 and proven conditional R-018 only. R2 R-015/R-016/R-014/R-030 follows with targeted contracts. Prioritize measured R6 R-001/R-008, then R5 R-002 and conditional indexes after native evidence; R7 lazy editor/deterministic CSS/image/browser gates; R8 factory/test setup pilots; R9 restricted logs/useful witness docs/conditional optional binary.

R3 queue and R4 native upload are separately staged HIGH-risk work after safer value is demonstrated, with an independent reviewer and native matrices after every extraction. They may be deferred if their abstraction benefit is not demonstrated; do not weaken code just to complete a phase. R10 reviews final exact candidate and all gates/benchmarks. The plan lists prerequisites and explicit acceptance/rollback for every item; no implementation is performed here.

## 47. Expected verification requirements

Audit completion gates: exact HEAD/parent/requested branch and ancestry; empty tracked/staged diffs; unchanged two lock hashes; original 25 protected assets/18 probes exact; all 39 preexisting individual untracked paths retained; governing 9,026 and fresh12,517 manifest comparisons zero mismatches. Fresh90+90 canonical requests all 200; archived source-origin witnesses; no guessed SQL/time/memory/HTML; actual preserved native schema, complete catch/guard/coverage/hotspot/bundle/test timing evidence. Fresh config/route/view caches and route:list exit 0. Static parser0 errors; own report validator requires48 sections,32 full items,10 controlled phases and exact verdict. Final source diff/status/protection files retained.

No application tests/probes rewritten or full suite rerun for this audit-only request. Future implementation requires the item-specific tests, native MySQL/PCNTL/owner-peer/timeouts/retries/concurrency, artifact/caches/source/manifest/platform/security, desktop/mobile/Flux/editor acceptance and matched benchmarks; final default+one random-order full suite with equivalent case/assertion inventory. Optimized no-dev autoload was not mutated; unchanged accepted Q proof is reused, explicitly scoped. No fresh native EXPLAIN, browser LCP/CLS or production target performance claims. Those are conditional future proof obligations, not incomplete current observations.

Final report/evidence generator outputs are checked programmatically and parent reviewer reviews documentation consistency only. No push, no merge, no deployment, no production access, no production migration, no external email. Auto-deploy is ON. No source commit, source refactor, dependency update, runtime-root cleanup or original evidence modification.

## 48. Final audit verdict

The bounded whole-codebase audit is complete with a consolidated evidence-backed32-item register and controlled implementation plan. The concrete factory capacity defect is a development fixture issue; no demonstrated new serious correctness/security defect or Q qualification failure. Performance recommendations use actual local request/SQL/FS/bundle/JUnit evidence; conditional native indexes and browser/asset/CSS opportunities state their missing proof instead of inventing outcomes. Frozen invariants and preservation gates remain mandatory.

No implementation, push, merge, deployment, production access or production migration. Hostinger auto-deploy remains ON; production/V remains unauthorized.

GE-0R BIG AUDIT COMPLETE — CONSOLIDATED CLEANUP/OPTIMIZATION PLAN READY FOR IMPLEMENTATION
