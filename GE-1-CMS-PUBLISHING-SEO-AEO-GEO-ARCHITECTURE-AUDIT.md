# Golden Eye Academy — GE-1 CMS publishing, SEO, AEO and GEO architecture audit

27 October 2026, Asia/Katmandu. Discovery, verification and planning only.

## 1. Verdict, authority and evidence limits

**Course and Blog records drive reusable public pages dynamically. They do not provide a completely configurable page, an editorial verification system, or an unrestricted publishing service under the default contained configuration.** Course/Blog URLs, basic metadata, schema, lists, associations and sitemap eligibility are substantially automatic. Content quality, contextual links, factual approvals and several presentation decisions remain editorial or hardcoded.

The inspected HEAD is the accepted, frozen GE-0 commit `7f87e5cdb2cac6d862f67fbfddd7a395df4c2152`. The October 27 `GE-0-LOCAL-ACCEPTANCE-AND-CLOSURE.md` governs acceptance. The earlier integrated audit describes five findings subsequently corrected; those five are **not reopened** here. The closure, complete integrated audit and complete corrections independent review were read. Application source, committed tests, dependencies, migrations and frontend assets were not edited.

**Canonical roadmap:** the owner supplied `C:/xampp/htdocs/antigravity projects/GoldenEye_Master_Vision_Roadmap_Handover_2026-10-15.md` during this audit. All 39 sections were read. Its strategic phase definitions govern this work; its October 15 implementation checkpoint/status is superseded by the October 27 GE-0 closure. Historical `PHASE_0_TO_10_UPGRADE_DOCUMENTATION.md`, brand/content handovers and older reports are context, not a replacement phase system. The roadmap's destination remains qualified inquiry → office visit → admission → measurable revenue.

Evidence directory **E** is `storage/app/ge1-audit-20261027/`. Paths in this document are relative to the repository root unless stated otherwise. E contains reviewer-owned PHP fixtures, raw JUnit/logs, public-content JSON, captured HTML, the link graph, browser observations/screenshots and preservation records. These are audit evidence, not new application components or committed tests.

The ordinary SQLite database was opened in read-only URI mode with `PRAGMA query_only=ON`; only public-content tables were exported. Private submissions/users were not copied. Sensitive setting names were excluded. Its SHA-256 remained `665c922968bbda13098a3e32257c4d7aaa530be04c9495c877a26f9699d48ea3`. Public rendering used an imported disposable database; lifecycle tests used separate disposable databases. This is a **local content snapshot**, not an inventory of deployed production content.

Classification used throughout all three GE-1 documents:

- **Existing and working** — demonstrated at the stated source/runtime scope.
- **Existing but defective** — a concrete incorrect response or incompatible workflow was reproduced.
- **Partially implemented** — useful capability exists with a stated gap.
- **Missing and required** — necessary for the proposed bounded user experience, not a claim that GE-0 promised it.
- **Planned for a later GE phase** — retain the phase boundary supplied in this request.
- **Requires owner content verification** — code or stored copy is not independent factual proof.
- **Cannot be concluded from available evidence** — missing input, production observation or external qualification.

## 2. Actual request and ownership map

| Path | Route/action and source ownership | Eligibility/authority | Relevant tests |
|---|---|---|---|
| Public homepage, About, catalogue, four audience pages, FAQ, policies | `routes/web.php`; `Site/SiteController::{index,about,catalogue,audienceLandingPage,faq,privacyPolicy,termsAndConditions}` | Server-rendered Blade; settings/visibility helpers; public scopes | `PublicCatalogueTest`, `PublicAudienceLandingPageTest`, `Phase6VerifiedContentTrustTest` |
| Course discovery | `courses` → `CoursesController::courses` → 301; `courses-all` → `coursesAll` | `Course::scopePubliclyVisible`, tokenized search, category filter, nine-per-page, sales ordering | `PublicCourseVisibilityTest`, `CategorySeoArchitectureReliabilityTest`, `CourseDiscoveryTest` |
| Course detail | `courses-detail`, `/courses/{slug}` → `CoursesController::{coursesDetail,courseDetailViewData}` | Active Course; non-null slug; category absent or active; usable managed presentation when applicable | `PublicCourseExperienceTest`, `PublicCourseVisibilityTest`; reviewer lifecycle |
| Blog index/detail | `blog`, `blog-detail` → `Site/BlogController::{index,show,blogDetailViewData}` | Published, nonempty slug, publication date present and due; usable presentation | `PublicBlogVisibilityTest`, `ScheduledBlogPublicationReliabilityTest`; reviewer lifecycle |
| Course CMS | `admin.courses.*` → `Admin/CourseController::{store,update,toggleStatus,toggleFeatured,destroy}` | `CourseRequest`, `CMSRequest`, role and release gates | `Admin/CourseManagementTest`, `CourseCreationReliabilityTest`, `SharedHostingCourseHttpTest`; reviewer lifecycle |
| Blog CMS | `admin.blog.*` → `Admin/BlogController::{store,update,toggleStatus,destroy}` | `BlogRequest`, `CMSRequest`, numeric record routes and release gates | `BlogMetadataStaffTest`, `SharedHostingBlogNativeQualificationTest`, slug/scheduling tests |
| Categories and trust relationships | Category/Teacher/Testimonial/FAQ controllers and requests; real model relationships | Category/Teacher foreign keys; FAQ and Blog pivots; exact selected identities | `CourseFaqPhaseATest`, `Phase5bDynamicContentArchitectureTest`, accepted GE-0 native integration |
| Shared identity/page copy | `BrandingController::{index,update,saveNativeBranding}`, `BrandingRequest`, `BrandingFieldCatalogue`, `CmsPublicContent` | Admin; finite setting versions when native G enabled | `SharedHostingBrandingRestorationTest`, `PublicAudienceLandingPageTest` |
| SEO Center | `admin.seo.index/update` → `SEOController::{index,update}`, `SEORequest` | Admin; overlapping native Branding write boundary described below | `PublicSeoRenderingTest`, `Ge0AuditCorrectionsTest`; reviewer SEO boundary |
| XML/robots | `sitemap` → `SitemapController::index`; `/robots.txt` → `RobotsController::__invoke/policy` | Public scopes, settings/audience state, configured canonical origin | `PublicSitemapTest`, `SitemapReleaseRuntimeTest`, `Admin/SeoRobotsTxtGuardrailTest` |
| Managed images | `courses.managed-media` → `ManagedCourseMediaController`; `ManagedCourseMedia::{stage,snapshot,openHeldImage,heldFile}` | Committed document/asset admission and hold; preview audience additionally authenticated | `SharedHostingCourseHttpTest`, `ManagedBrandingLogoSchemaTest`, retained native media evidence; reviewer image test |
| Inquiry context | `join-now` → `ContactController::joinNow`; `JoinNowRequest`, `PublicTrackingContext` | Public, validated visible Course or undecided; throttled submission | `PublicCtaRenderingTest`, `InquiryReliabilityTest`, `ConversionSubmissionTest` |

`bootstrap/app.php` registers `auth`/verification usage, Spatie role aliases, release containment, image limits, security headers and Branding response capture. Course/Blog CMS pages are conventional controller/Form Request/Blade forms with Jodit. Livewire/Flux support the application shell and account/settings surfaces; they are not a visual page-builder runtime.

### Default versus opted-in operation

Fresh isolated configuration inspection confirms release containment **ON**, and all eight `phase_iv_*` flags **OFF** (`E/effective-config.json`). Default Course/Blog creation is refused with 503. Accepted content-only Course updates and other selective exceptions remain; containment is not a blanket refusal of every write. Staff can propose inactive Courses/draft Blogs only when the relevant operation is admitted. `CMSRequest::prepareForValidation` forces Staff proposals inactive/draft, unfeatured and without a publication date. Existing-record edit/update, publication controls and deletion require Admin. Course/Blog previews are authenticated CMS routes and use `noindex, nofollow, noarchive` in both page metadata and `X-Robots-Tag`.

In the contained opt-in path, the controller compiles validated inputs and an explicit mutation UUID/scope/actor. `CourseMutation::save/saveBlog` calls finite `writeCourse/writeBlog`, atomically maintaining business fields, redirects, supported relationships, immutable content documents, admissions/references and durable cache work. Models expose a checked snapshot through `getAttribute`, `photoUrl/imageUrl` and `hasPresentation`. There is no separate conventional Course DTO: the **Eloquent model is the presentation adapter**. Native ownership, caller/savepoint, uncertainty, cache-recovery and media-hold boundaries remain the frozen GE-0 design.

Production use of these opt-ins still requires separately approved release qualification. Test-only flag enablement does not activate the ordinary workspace or production. The canonical roadmap rejects permanent 503 containment in the finished product; today's accepted local safety gates must therefore have an intentional qualified release path, not become the final staff experience. This audit neither disables them nor equates local freeze with production completion.

## 3. Database and field-to-render pipeline

Schema ownership is grounded in the migrations, not inferred from form labels:

- `2024_09_26_091401_create_courses_table.php` and subsequent category-string, status/featured, badge, display-order, SEO/AEO and fit-note migrations establish Course fields. `2026_05_02_142738_add_unique_index_to_courses_slug.php` enforces Course slug uniqueness.
- `2026_04_14_203704_create_blog_posts_table.php`, `2026_05_02_173802_add_category_to_blog_posts_table.php` and SEO/AEO additions establish Blog fields. Blog category is **text**.
- `2026_04_26_083914_add_featured_and_categories_tables.php` adds `courses.category_id`; `2026_08_23_211802_add_stable_public_trust_relationships.php` adds `teacher_id` and `testimonials.course_id`, with exact-name legacy backfill and null-on-delete relationships.
- `2026_08_06_230629_rebuild_course_faq_table.php` defines the guarded Course–FAQ membership; `2026_08_23_220350_create_blog_course_table.php` defines the composite-key `blog_course` pivot with cascade deletion.
- `2026_10_02_125107_create_slug_redirects_table.php` defines polymorphic history, unique by entity type/old slug. Category does not use this history trait.
- The October managed-authority migrations add owner incarnation, content revision, admitted current-document and primary-image asset references. New disposable schemas were built from the unchanged migration chain; no migration was run on the ordinary database.

### Course pipeline

Form sources: `resources/views/admin/courses/{create,edit}.blade.php`; shared SEO fields: `resources/views/components/seo-aeo-fields.blade.php`. Requests: `CourseRequest::{prepareForValidation,rules}` and `CMSRequest`. Native writer: `CourseMutation::{save,writeCourse}`. Presentation: `Course::{getAttribute,photoUrl,hasPresentation}` plus `CoursesController::courseDetailViewData`. Public template: `resources/views/site/courses/course-detail.blade.php`.

| CMS input → database | Backend transformation → presentation | Blade/JSON-LD/public consumer | Mode and limitation |
|---|---|---|---|
| `name` → `courses.name` | Required string; preserved in payload | H1, cards, breadcrumbs, inquiry label; `Course.name` schema; title fallback | Automatic output from editorial input |
| `slug` → `courses.slug` | Create UI derives an initial suggestion from name; server `Str::slug`; required/unique/current and historical conflicts rejected | Named `/courses/{slug}`, canonical, sitemap, CTA context | Manual editable URL; a name edit alone is not an automatic URL migration |
| `category_id` → FK, plus `category/category_slug` copies | Writer resolves selected Category name/slug; Category rename updates dependent Course documents | Visible category, filter links, breadcrumb | Automatic synchronization; Category history itself is absent |
| `price`, `duration` → string columns | Required strings; no numeric fee, currency, contact-hour or expiry model | Hero chips, quick facts, parent view, fee block, cards | Editorial facts; not automatic live pricing or timetable data |
| `teacher_id`, manual `instructor` → FK/name | Selected Teacher supplies instructor name; manual fallback required without selection | Instructor fact and active linked faculty card; other taught-course **names** | Conditional profile; no inferred identity matching on every public request |
| `capacity` → string | Required stored value | Template asks visitors to confirm seats instead of using it as stock | Stored field is not live batch inventory |
| `description` → long text | Stored content; template uses `strip_tags`, first sentence and case-sensitive “Best for” extraction | Hero summary, student tab, description fallback, Course schema | Jodit formatting is flattened here; no dedicated short-answer/prerequisite/level fields |
| `course_outline` → long text | Closing paragraphs/list items/BRs become line breaks; tags stripped; blank items removed | Ordered learning-area cards with template H2/H3 | Fixed rendering, not free layout; HTML-only blank input can pass required-string validation and render no outline |
| `fit_note` → nullable string | Blank falls back to a preparation question | Fourth course-fit card | One explicit optional staff override; other fit cards are template guidance |
| `photo` upload / `photo_path` selection → photo + optional asset ID | Stage/admit managed primary asset or validate legacy public path; `photoUrl` selects checked delivery/fallback | CSS hero background/preload, Course image schema/OG, listing card images | Primary alt text is derived from Course name on cards; no dedicated alt field; background is not a descriptive `<img>` |
| `meta_title` → nullable string | Max 70; `titleWithBrand` adds missing brand | `<title>`, OG/Twitter title | Automatic fallback to Course name; configured field is editorial |
| `meta_description` → nullable text | Max 500; helper strips tags/normalizes brand; blank falls back to description truncated to 155 characters, then factual confirmation text | HTML/social description; Course schema has its own description path | Custom text is not automatically trimmed to a universal snippet length |
| `meta_keywords`, `aeo_summary` → nullable text | Each max 500; AEO strips tags in Course view | Head keywords and custom `aeo-summary` meta | AEO is not visibly rendered as an answer block; blank Course value suppresses global AEO inheritance |
| `faqs[]` → `course_faq` | Active new FAQ IDs; retained inactive selections allowed; explicit present marker supports clearing | Active related FAQ accordion | Automatic visible relationship output; **no Course FAQPage JSON-LD** |
| Status/featured/order → respective columns | Admin controls; new defaults inactive, unfeatured, order 100 | Visibility, homepage/discovery order | No scheduled Course publication or editorial completeness approval |
| Blog associations → `blog_course` | Selected on Blog side; inverse relationship read on Course | Up to three public Helpful Guides | Automatic after editorial assignment; no Course-form Blog selector discovered |
| Legacy `schema_markup`, rating fields | Columns/model fields exist; shared form/request do not accept arbitrary schema; new ratings initialized to zero | Generated schema ignores stored raw Course schema and does not emit AggregateRating | Stored capability is not an active schema override or verified review system |

### Blog pipeline

Form sources: `resources/views/admin/blog/{create,edit}.blade.php`, `partials/related-courses.blade.php`. `BlogRequest`, `Admin/BlogController::{saveNativeBlog,store,update}` → `CourseMutation::writeBlog` → `BlogPost::{getAttribute,imageUrl,scopePubliclyVisible}` → `Site/BlogController::blogDetailViewData` → `resources/views/site/blog/show.blade.php` → `/blog/{slug}`.

| CMS input → database | Transformation/presentation | Public output | Mode and limitation |
|---|---|---|---|
| `title` → `blog_posts.title` | Required string | One template H1, cards, breadcrumb, headline schema/title fallback | Editorial; body can independently contain H1 |
| Optional `slug` → unique slug | Blank uses title; `HasUniqueSlug::generateUniqueSlug` normalizes and suffixes conflicts; history reserved against other records | URL, canonical, sitemap, related links | Auto-generation available; edit form supports explicit stable slug |
| `content` → long text | Stored HTML; `@sanitize` invokes `CmsContentSanitizer::html` during output | Article paragraphs, H2/H3, lists, tables, images, hyperlinks | Rich-text article, not a section builder; semantic/factual quality is not validated |
| `author` → nullable string | CMS create default is authenticated name; no author FK/profile/reviewer/source model | Visible author; BlogPosting Person for non-academy text, Organization for academy/blank | Blank author displays **Admin**, while schema describes the academy Organization; no identity verification |
| `category` → nullable string | Datalist from distinct existing Blog strings | Category label | No Course Category FK, category route, tags taxonomy or automatic category-based relationships |
| `image`, `image_path`, removal → image + optional asset | Checked managed/legacy primary image, removal and fallback rules | Visible featured image when present, preload, name-derived alt, Article schema, OG/Twitter | No separate primary alt/caption/credit fields; no explicit image uses site/social fallbacks in metadata |
| `status`, `published_at` → draft/published + datetime | Staff forced draft; blank initial publication gets current time; future Nepal staff input converted to UTC by `CmsDateTime` | Public only when due; author/date row, JSON-LD publication/modification dates | No cron needed to change published status at due time; read eligibility handles it |
| SEO fields → nullable fields | Limits: title 70, description 160, keywords 500, AEO 300 | Title/description/social/AEO head tags | Blank description falls back to stripped content; blank AEO overrides the global value with empty output |
| `courses[]` → `blog_course` | Distinct active new selections; existing inactive relationship may remain; submitted selection syncs membership | Up to three public Related Courses; inverse Helpful Guides | Relationship editorial; rendering automatic; no inferred mapping from Blog category |
| Body hyperlinks → part of `content` | Sanitized allowed URL schemes; anchors gain `noopener noreferrer` | Contextual editorial links | No automatic rewrite, unpublish removal or deleted-target cleanup |
| Raw schema column | Preserved legacy storage; no writable raw schema in shared form/request | Generated `StructuredData::articleSchema` only | No staff JSON-LD injection |

`resources/js/admin/rich-text-editor.js` provides Jodit 4.13.23 with paragraph/H2/H3/quote, lists, links, tables and the image-picker bridge; form submission synchronizes editor values. It names the live textbox and cleans up label listeners. Private managed primary images and legacy public rich-text images remain intentionally separate. The picker inserts an empty rich-text image alt by default; editors must describe meaningful images. Server sanitation blocks executable elements/attributes, unsafe schemes and managed-image embedding; it does not verify destinations, content assertions or heading hierarchy.

## 4. Complete lifecycle results

| Event | Course result | Blog result | Evidence/classification |
|---|---|---|---|
| Create incomplete/invalid | Required facts/slug/relationships reject without a row | Required title/content/status and metadata limits validate | Existing and working; reviewer rejects blank Course name; maintained validation coverage |
| Create draft/inactive | Public detail 404; sitemap excludes; authenticated preview 200/noindex | Draft detail 404; public lists/sitemap exclude | Existing and working; reviewer lifecycle |
| Publish | Active with eligible Category renders and joins public discovery/sitemap | Published and due renders; blank date initialized; future stays hidden | Existing and working in enabled fixture; not enabled by default |
| Edit content/SEO | New content and metadata render; fallbacks work; warmed homepage/sitemap refresh | Generated article and relationship cards reflect saved values | Existing and working; zero pending cache receipts at final Course/Blog lifecycle snapshot |
| Rename/change slug | Old current URL becomes 301 to latest eligible Course; query retained | Same for Blog; title and slug are separate editorial choices | Existing and working; history resolves by model identity, not URL-to-URL chains |
| Change Category/FAQ/Teacher | Category and instructor copies synchronize; FAQ clearing honored; related output eligibility checked | Course selections update both directions | Existing and working for supported plans; accepted GE-0 relationship/native evidence retained |
| Change Category **slug** | Generated Course links update; old category alias still redirects to old query filter, which returns 200 with zero matches | Editorial category-filter body links are unchanged | Partially implemented; reviewer category scenario confirms absent filter history |
| Unpublish | Current and historic Course URLs return 404; generated Related Course cards disappear; sitemap removes | Current/historic article URLs 404; Helpful Guides filter it out; sitemap removes | Existing and working; no redirect into unpublished content |
| Delete | Owner/history/pivots removed; related owned labels/unlinks handled; no invented substitute URL | Owner/history/Blog pivot removed | Existing and working; no soft-delete archive or 410 workflow inferred |
| Saved body link after target change | Old Course URL in Blog HTML remains literal; 301 works while target public; **404 after Course unpublication** | The corresponding editorial-link risk also applies to Blog targets | Confirmed editorial link-maintenance gap; generated relationships remain safe |

Legacy aliases such as `/catelogue`, `/all-courses`, `/about-detail`, `/privacy`, `/terms`, `/courses` and category spelling variants are intentional 301 compatibility routes. `SlugRedirectService::resolveRedirect` reads history without rewriting content. A current draft/inactive record owning the requested slug prevents redirect fallback. Historical slugs belonging to other records remain reserved; deletion removes that owner's history. No guarantee that external copies/bookmarks are rewritten is made.

## 5. Metadata, indexing, schema and discovery inventory

| Surface | Implemented output/inheritance | Status and boundary |
|---|---|---|
| Global SEO Center | `SEO_KEYS`: meta title/description/keywords; Analytics/Search Console/Bing verification; AEO summary; coordinates; site name/suffix; founding year. Stored in `site_settings` | Existing in legacy/default mode; Admin only. **With native Branding ON, ordinary SEO Center POST for `meta_title` returns 500**: `SiteSetting::upsert` hits `BrandingSettingBuilder::assertUnmanagedKey`. Saved authority remains unchanged. This is an overlapping UI/write integration gap, not a failed native guard or permission to bypass it |
| Homepage | Dedicated home metadata through `CmsPublicContent::homepage`; title/description, shared social image resolver and settings | Existing and working; dedicated overrides take precedence over global fields |
| Audience pages | Four predefined identities with page title, description, image, body/list/CTA settings and section/page visibility | Existing and working; no arbitrary new route/type can be created in this UI |
| Catalogue | Dedicated `catalogue_meta_title/description` and copy | Existing and working |
| About/listing/Blog index/FAQ/contact/policies | Mixed template-specific title/description settings and hardcoded defaults; shared head fallback only where section not overridden | Partially implemented as a universal SEO UI: not every page has independent equivalent controls; editing global metadata does not override every page |
| Course/Blog | Per-record title/description/keywords/AEO; generated canonical and schema | Existing and working within stated fallback rules; manual canonical/robots/schema override absent |
| Category SEO | Legacy SEO/AEO columns retained; edit template labels stored values as historical; active category routes redirect to filtered catalogue | Preserved storage, not a standalone indexable Category SEO page. Unused `courses-category.blade.php` is not evidence of a live route |
| Canonical | `CanonicalUrl::{current,route,to,normalize}` use configured `app.url`; tracking/search/category noise excluded; unfiltered pagination can retain page >1 | Existing and working locally; deployment must establish approved HTTPS origin and alternate-host redirects. A canonical is a preference signal, not an indexing guarantee |
| Robots | Dynamic route allows public paths, disallows admin/auth areas, advertises canonical sitemap | Existing and working; no distinct AI-bot policy or editable robots engine. robots disallow is not access control or universal noindex |
| Page noindex | Inquiry and filtered/searched Courses use `noindex, follow`; authenticated previews use `noindex, nofollow, noarchive`; hidden records 404 | Existing and working; no universal per-record robots switch. Staging protection remains deployment work |
| Sitemap | Static public routes; active audience pages; visible Courses; due published Blogs; timestamps. Course/category filter URLs, inquiries, auth and old slugs excluded | Existing and working; Category/Teacher/individual FAQ pages do not exist to add. Static lastmod derives from settings maximum, not a full content-revision journal |
| Global schema | `StructuredData::siteGraph`: EducationalOrganization + WebSite + WebPage; stable organization ID; configured identity/address/socials/coordinates, official email and corrected managed logo adapter | Existing and working at generated-output scope; factual values require verification |
| Course schema | Course ID/URL/name/description/image/provider; catalogue ItemList when unfiltered total >=3 | Existing and working as basic semantic markup. No invented CourseInstance, timetable, Offer, AggregateRating or certificate credentials. The guidance-conversation record needs product/type review before claiming Course eligibility |
| Article schema | BlogPosting, URL/mainEntityOfPage, headline, image, author, publisher, publication/modification dates | Existing and working; author text is not a verified entity/profile |
| Breadcrumbs | Visible Course/Blog breadcrumbs and generated BreadcrumbList | Existing and working; normalization drops Category query in schema, while the visible link still filters; no independent Category canonical is implied |
| FAQ schema | Global FAQ page emits FAQPage from active questions/answers | Existing and working as parsed JSON. Course FAQ accordion does **not** emit FAQPage; homepage FAQ cards likewise do not establish FAQ schema |
| Faculty entities | About emits Person name/designation/photo/bio, worksFor academy, optional social sameAs | Partially implemented entity graph: no standalone profile route/stable Person ID or Course instructor reference. Team-style profiles and personal social links require verification |
| Social previews | Shared OG/Twitter tags; Blog `og:type=article`; Course/Blog primary image adapters; homepage MIME/dimensions/image alt output | Existing and working locally. Custom per-image alt/credits and full per-page social overrides are not universal |
| Image metadata | Fixed template dimensions, lazy/eager choices, names as primary alts, hero preloads, managed byte delivery | Partially implemented; no responsive source-set pipeline or editorial primary alt field. Course hero background is decorative markup |
| Language/local identity | `<html lang="en">`; Pokhara geo placename; NP address; configured coordinates and contacts | Existing English/local baseline; no hreflang/multilingual publishing module. Coordinates are text inputs, not proof of geographic accuracy |
| AEO | Existing `aeo_summary` fields and head tag; question headings, visible FAQs, semantic article content and crawlable HTML | Partially implemented: short direct-answer body component absent, no auto-verification/answer extraction contract; blank per-record AEO does not inherit global value |
| GEO as generative search | Server-rendered content, internal links, institution schema and article structures can support discovery | **No separate generative-engine module**, AI citation monitor, special GEO field, llms file requirement or ranking guarantee found. UI calls coordinate controls “GEO (Geographic Search Optimization)”; that is a geographic label |

Google says its AI search features use ordinary SEO foundations and require no special AI markup; compliance does not guarantee inclusion. FAQ rich-result availability is restricted principally to authoritative government/health sites, so adding Course FAQ markup is not an academy rich-result promise. Course Info display was retired, while Course list documentation remains distinct. Preserve useful accurate semantic data and qualify actual search features separately. Sources: [Google AI features](https://developers.google.com/search/docs/appearance/ai-features), [FAQ changes](https://developers.google.com/search/blog/2023/08/howto-faq-changes), [retired search displays](https://developers.google.com/search/blog/2025/06/simplifying-search-results), [Course list](https://developers.google.com/search/docs/appearance/structured-data/course).

## 6. Cache, visibility and publication consistency

`SettingsServiceProvider` composes public settings, footer FAQs, notices and Category navigation. `SiteController` caches portable arrays for homepage data, then obtains current opted-in model presentations for relevant families. About/FAQ have bounded caches. Detail pages query current visibility and relationships. The sitemap bypasses its rendered cache when native Blog or Branding is on; otherwise its key includes canonical origin and its TTL accounts for scheduled Blog publication. `PublicSiteCache` also bounds homepage TTL by Blog/Notice transitions.

Legacy controller writes call `Controller::clearSiteCache`/`PublicCacheDependencies`. Native mutation receipts mark cache work pending; `CourseCacheInvalidation::flush` clears dependent keys after durable disposition and acknowledges receipts, preserving pending work on failure. `courses:recover` supplies bounded recovery; this audit does not replace the accepted Hostinger recovery qualification. Course/Blog renames and warmed homepage/sitemap changes passed in the reviewer lifecycle. Existing scheduled-publication tests passed. An additional native Blog became visible across a real short wall-clock boundary, avoiding a false test-clock assumption: native snapshot authorization deliberately uses real UTC time.

Public consistency is not an editorial guarantee. Required strings can contain no meaningful learning content; a valid status/slug can expose placeholder or unverified copy. No required proof, current-fee approval, single-H1, alt quality or source-citation publication check was found.

## 7. Page Maker capability verdict

| Capability | Verdict, types and limitation |
|---|---|
| A. Structured CMS field editing | **Existing and working.** Courses, Blogs, Categories, FAQs, faculty, testimonials, notices, service pillars, Branding/page/audience copy and SEO settings, subject to role/flag gates |
| B. Rich-text editing | **Existing and working.** Jodit for Blog content, Course description/outline and supported content areas. Output semantics differ: Blog retains sanitized HTML; Course flattens its two rich fields |
| C. Fixed dynamic Blade templates | **Existing and working.** Course/Blog details, four audience pages, homepage, catalogue and other public templates |
| D. Selectable page templates | **Not present; no need demonstrated for a selector.** No Page model, template selector or arbitrary CMS route authoring found. Existing audience identities share one fixed layout; one approved GE-2 intent template would not need a selector either |
| E. Reorderable predefined sections | **Partially implemented.** Homepage/audience section visibility exists; fixed definitions determine order. Record `display_order/sort_order` sorts records, not sections. No staff section reordering found |
| F. Full visual page builder | **Not present; not required for the demonstrated need.** No canvas, drag/drop layout, nested block authoring or generic page tree found |

A nontechnical **Admin** can prepare a reusable Course or article without a developer once its CMS path is separately admitted. A **Staff-role** user can propose content and preview allowed records but cannot edit/publish existing records. Historical handovers describing broad routine Staff editing are not current authorization evidence. Nobody can create an arbitrary commercial landing route or change Course section layout through the current UI.

Reuse Course and Blog sources of truth. Consider one constrained intent-landing template only after an actual search/student intent needs a distinct page. Do not turn audience settings, service pillars, Blog categories or duplicate Courses into a disguised general page builder.

## 8. Link graph and integrity

`E/current-content-link-graph.json` records source, destination, anchor text, kind, redirect chain, final status/canonical and server-markup visibility qualification. It includes navigation/footer, homepage audience/Course/Category cards, lists, pagination/filters, detail breadcrumbs, Blog body links, related cards, CTA variants, aliases, images and XML locs. The bounded queue exhausted at **190 local URL variants**, below its 400 limit: **10,295 local edge occurrences**, **1,393 external edge occurrences** and **24 redirected URL variants**. Occurrences include repeated shared navigation/footer links; they are not unique-link counts.

All 190 ended 200; no unexpected 4xx/5xx, missing referenced FAQ fragment or missing local image file was found. All **27 distinct local `<img src>` URLs** additionally returned real HTTP 200 from the loopback fixture (`E/static-image-http.json`). Six supplemental ordinary HTTP checks cover health/account entry: health, login and forgot-password 200; OTP/reset without recovery state redirect 302 to forgot-password, and 2FA challenge without login state redirects 302 to login (`E/account-health-http.json`). These are separate from the 190 content-graph URLs and do not qualify OTP/2FA delivery. Crawl HTML was parsed by Laravel HTTP/kernel tests; static-image delivery was ordinary HTTP. The graph's visibility label means present in server HTML, not a claim that every collapsed/menu/modal edge was visible. Representative actual browser visibility was checked separately.

| Link family | How produced | Rename/unpublish/delete behavior |
|---|---|---|
| Nav/footer/FAQ anchors | Named routes + active Category counts + active FAQ IDs | Current generated destinations; no broken sampled fragment |
| Home/list/catalogue cards | Public scopes and current slugs; record order | Refresh after mutations; inappropriate active fixture content is still eligible |
| Course ↔ Blog cards | Editorial `blog_course` membership; automatic public filtering | Current slugs automatic, hidden/deleted targets disappear; not automatic subject inference |
| Faculty/Testimonial content | Selected FK plus eligibility or manual fallback | Does not verify a teacher identity, testimonial consent or outcome |
| Recent articles | Latest public posts excluding current, max three | Recency rather than semantic similarity; current links automatic |
| Inquiry CTAs | Named route + selected Course/source/intent context | Current Course page CTA stays contextual; generic Blog sidebar remains undecided |
| Rich-text links | Literal sanitized editor HTML | Old Course/Blog slug can function through history; target unpublication/deletion leaves a literal 404 link until edited |
| Category historical links | Legacy route → query filter | Category slug history absent; renamed old filter can be 200/empty rather than redirect to new filter |
| External social/map/WhatsApp/review links | Configured destinations and constructed messages | Not independently qualified for destination ownership, delivery or availability |

The current eight articles contain **26 editorial anchors**. Five are direct Course-detail links across the web, Korean and Japanese guides; other anchors lead to indexes, audience/help pages or inquiry variants. There are **zero Blog–Course pivot rows** in the snapshot. Thus existing direct body links work while Related Courses/Helpful Guides remain empty: these are different link systems.

Confirmed gaps are stale editorial targets after visibility changes, Category-filter history and missing deliberate associations/context. They are not ten thousand broken links. Use meaningful links that answer a learner's next question; Google likewise recommends descriptive, crawlable contextual anchors rather than arbitrary link quotas ([link guidance](https://developers.google.com/search/docs/crawling-indexing/links-crawlable)).

## 9. Fresh tests, retained evidence and diagnostics

| Evidence | Result and scope |
|---|---|
| Fifteen selected committed feature files | **107 passed / 1,118 assertions** in the retained GE-0 legacy qualification profile, with only test-process containment false. Every selected identity, outcome and assertion count equals the retained full-suite ledger |
| Reviewer Course/Blog lifecycle, schedule/roles/default gate, semantics and current-content crawl | **4 passed / 117 assertions**, `reviewer-final.xml`; native Course/Blog fixture flags ON, containment ON; SQLite file/native PDO, not new MariaDB qualification |
| Reviewer managed Course/Blog primary images | **1 passed / 18 assertions**, `reviewer-images.xml`; actual HTTP-kernel streamed PNG bytes equal uploads; OG/schema image URLs and generated alts checked |
| SEO Center native-Branding and Category history probes | **2 passed / 19 assertions** within `reviewer-boundaries.xml`; the SEO probe intentionally asserts observed 500/preserved data, not a fixed feature |
| Existing article metadata edit-boundary probe | **1 passed / 4 assertions**, `reviewer-metadata-final.xml`; unchanged 75-character stored title rejected by current max-70 request |
| Final unique reviewer ledger | **8 cases / 158 assertions**, all final outcomes pass, including explicit defect reproductions; `E/evidence-summary.json` deduplicates latest results rather than counting diagnostic attempts |
| Chromium browser | Existing content copied to a loopback fixture; desktop 1536×730 and mobile 390×844; homepage/popup, Course/Parent View/inquiry, Blog, parent/study-abroad pages, About, catalogue/contact; zero observed broken loaded images or page-wide overflow in captures; recent warning/error list empty |

The initial maintained run with default containment ON had **87 passes/20 failures**, all at intentionally blocked legacy mutation expectations; this profile mismatch is retained in `maintained.xml/log`, not hidden as passing. Correct retained-profile execution follows. Initial reviewer failures were test-author issues: an unavailable PHPUnit assertion method, an incorrect expectation that flattened Course prose retained a second H1, a mocked clock that did not move native real-time publication authority, and later a missing reviewer import. Corrected reviewer oracles and real-time checks are retained alongside originals. Image setup first lacked GD; Artisan's child did not inherit a temporary extension setting. Direct PHPUnit with the installed GD extension enabled for that process passed. No php.ini was edited. Windows sandbox PHP readability/writability and local-socket restrictions required scoped execution outside the sandbox; no automatic approval rejection remained unresolved.

Retained GE-0 closure evidence remains historical: 3,401 cases, 2,840 passed, 561 portable skips, 29,363 assertions; forty maintained native lanes, 1,037 unique successes. **None is presented as freshly rerun here. The 97 historical unqualified identities remain unqualified.** No entire suite or forty-lane rerun was needed. Fresh browser review does not qualify production, full assistive technology/cross-browser behavior, Core Web Vitals, SMTP/CAPTCHA delivery, indexing/ranking/rich results or AI citations.

Final preservation rechecks all **722 tracked file hashes** and **91 protected environment/log/historical-report paths**, the ordinary database and canonical roadmap; evidence is `E/preservation-after.json` and `E/roadmap-provenance.json`. The temporary browser viewport was reset, the owned audit tab closed and the positively identified loopback PHP server stopped. Existing user browser tabs and historical evidence were preserved. Only the three requested root documents and reviewer-owned ignored evidence were added.

## 10. Confirmed gaps and handoff

| ID | Finding | Label and next action |
|---|---|---|
| A-01 | SEO Center valid save returns 500 when native Branding owns overlapping keys; state protected | **Existing but defective** at that UI integration; separately authorize a supported owner-aware adapter or an explanatory unavailable UI, preserving native guards |
| A-02 | Four actual Blog meta titles are 73–76 characters against current max 70; unchanged value can block edit | **Existing but defective** content/edit compatibility; shorten approved titles or explicitly reconcile policy in a reviewed change |
| A-03 | Literal editorial link becomes 404 when target unpublished/deleted | **Partially implemented** link maintenance; preserve slug history, add editorial review/checks before visibility changes; do not claim automatic rewriting |
| A-04 | Category rename lacks old-filter history | **Partially implemented**; retain stable slugs now; bounded compatibility mapping only if approved |
| A-05 | Additional Blog body H1 accepted and rendered; blank author becomes Admin while schema uses academy | **Partially implemented** semantics/authorship; structured editorial guidance and narrow validation/output repair before scaling publishing |
| A-06 | Per-record AEO blank suppresses global tag; populated AEO is head-only | **Partially implemented**; document current behavior, define a visible short-answer/default contract before adding fields |
| A-07 | No meaningful-content/provenance publication gate, custom primary alts or verified entity ownership | **Missing and required** for proposed staff publishing quality, scaled to actual needs; owner verification remains essential |
| A-08 | Zero Course–Blog associations, active local test-like Courses and incomplete faculty/proof relationships | **Requires owner content verification**; see Brand & Trust audit before design uses this dataset as an authoritative catalogue |
| A-09 | No arbitrary commercial landing-page authoring | **Missing and required only for demonstrated GE-2 intents**; propose constrained template, not generic builder |
| A-10 | Batch truth, proof expansion, homepage connections and detailed future search work | **Planned for later GE phases** GE-3/GE-4/GE-5/GE-8–GE-10; related lead protection, attribution, GBP, mobile and staff handover remain GE-6/GE-7/GE-12/GE-13/GE-14 respectively |

There is enough observed architecture, canonical roadmap context and representative runtime evidence to proceed to frontend design review for reusable Course/Blog pages and constrained GE-2 commercial landings. Factual content sign-off remains outstanding. No GE-2 implementation or release activation is authorized by this audit.
