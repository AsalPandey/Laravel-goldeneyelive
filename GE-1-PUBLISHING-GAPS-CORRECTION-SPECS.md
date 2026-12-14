# GE-1 — Publishing gaps: bounded correction specifications

27 October 2026, Asia/Katmandu. **Implementation briefs only. No fixes were implemented or freshly qualified.**

These five scopes derive from the completed GE-1 audit and targeted read-only source inspection. They do not reopen accepted A–H architecture. Retained reproductions are in `storage/app/ge1-audit-20261027/Ge1PublishingAuditTest.php` and its observations/JUnit. `evidence-summary.json` deduplicates eight final reviewer cases / 158 assertions. Those are historical evidence. `reviewer-boundaries.xml` contains two successful boundary identities and an earlier metadata import error; only the corrected `reviewer-metadata-final.xml` establishes the metadata probe’s final 1 case / 4 assertions.

Common frozen baseline: `7f87e5cdb2cac6d862f67fbfddd7a395df4c2152`. Keep finite native ownership, mutation identity/receipts/replay, actor/scope, expected versions, immutable document/admission consistency, caller transaction disposition and durable cache recovery. Keep media identity/reference/holds, replacement/removal and authenticated preview guarantees. Keep sanitizer security, Course/Blog slug reservation/history, public scopes, sitemap and contextual inquiry contracts. Staff proposal/Admin edit-publish boundaries remain. Eight opt-ins OFF, containment ON; future fixture enablement must be process-local. No new CMS columns are needed for these corrections.

## PG-01 — SEO Center HTTP 500 under native Branding

**Source boundary.** `app/Http/Controllers/Admin/SEOController.php::update` builds allowed `SEO_KEYS` then calls `SiteSetting::upsert`. With native Branding enabled, `SiteSetting::newBaseQueryBuilder` uses `BrandingSettingBuilder`; `assertUnmanagedKey` rejects managed keys. Existing `BrandingController::saveNativeBranding` is the supported finite/version-aware pattern. `BrandingFieldCatalogue`/`CmsPublicContent::textKeys` define actual membership, not the SEO screen label.

**Reproduced behavior / impact.** Retained `test_seo_center_write_boundary_with_native_branding` submits valid `meta_title`, receives HTTP 500, and observes unchanged authoritative data. Admin sees a server error instead of a supported save or clear instruction. This is an integration gap under that opt-in condition, not evidence of a default-mode failure or a failed native protection. This review only rendered the default-mode screen.

**Narrowest correction.** First approve an availability-only fix: in native mode show managed controls as read-only and direct Admin to the supported Branding controls; forged submissions touching unsupported managed keys fail with a clear field error **before any write**. Do not report “synchronized” after a refused save. Preserve successful legacy/default saves and normal validation. This is a bounded interim correction, not completed universal SEO editing.

If full native editing from this screen is required, scope a separate finite adapter following the existing Branding writer, expected field versions, explicit actor/scope and receipt/cache pattern. Enumerate keys and clear/omit behavior; do not invoke a generic unmanaged upsert, disable the guard, or use a direct database write. **`founding_year` is in `SEO_KEYS` but absent from the native Branding text catalogue.** Partition by actual membership and define an all-or-nothing mixed-request contract before implementation; do not partially save unmanaged fields then fail on managed ones. Do not widen native ownership merely to match a screen.

**Affected accepted contracts.** Branding key ownership/version conflicts; supported mutation/replay/transaction behavior; managed logo/schema identity; shared head/settings snapshots and cache invalidation; Admin-only permissions. Availability-only rejection leaves the native writer untouched. Adapter work requires the relevant focused independent native review.

**Required regressions.** Default valid save and malformed values; native read-only rendering; forged native managed POST rejects clearly with no mutation; mixed managed/unmanaged request cannot partially save; guest/Staff denial; omission versus explicit clear; unrelated Branding/logo unchanged. If adapter approved: missing/stale versions, replay, concurrent version conflict, failed write rollback, visible/head/schema refresh after warm cache and pending-cache recovery. Extend `PublicSeoRenderingTest`, `Ge0AuditCorrectionsTest` and applicable Branding restoration tests; do not rerun forty lanes for a read-only UI fix.

**Acceptance.** Valid supported action succeeds, or unsupported native action is explained before mutation. No ordinary overlap submission returns 500; no accepted guard is weakened.

## PG-02 — Existing Blog metadata cannot pass edit-time limits

**Source boundary.** `app/Http/Requests/Admin/BlogRequest.php::rules` limits meta title 70, description 160, keywords 500 and AEO 300. `resources/views/components/seo-aeo-fields.blade.php` receives Blog limits from create/edit views. The Blog writer/presentation must preserve the chosen value exactly; the shared title helper separately adds a missing brand.

**Reproduced behavior / impact.** `test_existing_article_metadata_limits_block_an_unchanged_title` proves an existing unchanged 75-character title blocks an otherwise valid edit. Actual local Blog titles exceed 70 at #2 (75), #3 (76), #4 (74), #5 (73). Other current metadata values fit their limits. Admin can be blocked while editing unrelated article content and browser `maxlength` does not resolve existing over-limit values.

**Narrowest correction / decision.** Keep current limits and request four owner-approved shorter titles as a separate factual/editorial edit. No code change is needed if that resolves the agreed workflow. Do not silently truncate existing records, edit seeders as a substitute, or widen every limit.

If retaining historical values while allowing unrelated edits is approved, permit **only an exact unchanged legacy value on that same existing Admin record**, while enforcing ordinary limits for new/changed values. Do not compare a submitted value against another row or an untrusted hidden “original.” Align browser `maxlength`/help text with that exception so the allowed server path is usable. No migration. Changes still require the existing native writer/presentation path. No unrestricted legacy exception for Staff create.

**Affected accepted contracts.** Request normalization and safe invalid redisplay; Admin existing-record permissions; authoritative Blog payload equality; metadata fallback; unchanged slug/date/status/image/related Courses. Slug history and media paths are outside this correction.

**Required regressions.** Exercise each of the four exact corpus lengths; unchanged legacy edit if policy chosen; owner-shortened edit; new/changed 71+ title rejection; exactly 70 accepted; empty fallback; Unicode lengths; unchanged over-limit description/AEO synthetic cases only if generic policy approved; browser input constraints and invalid redisplay; native saved payload/public head equality. Assert unrelated fields/relations/media unchanged and Staff cannot edit an existing record. Extend `BlogMetadataStaffTest` and focused native Blog HTTP tests.

**Acceptance.** The chosen content/policy path lets Admin edit legitimate articles without data loss, while new/changed invalid values are still rejected. Owner approves title wording before a later content change.

## PG-03 — Duplicate Blog H1 and blank-author fallback

**Source boundary.** `resources/views/site/blog/show.blade.php` emits the template H1, renders `@sanitize($post->content)`, and displays `$post->author ?? 'Admin'`. `CmsContentSanitizer::ALLOWED_TAGS` permits H1 for its shared consumers. `StructuredData::articleSchema` resolves a blank author to the academy Organization and other names to Person.

**Reproduced behavior / impact.** Retained `test_rendering_boundaries_and_observed_semantic_gaps` renders a submitted body H1 below the template H1 and normalized blank author as Admin while schema describes the academy. Raw empty string without normalization would instead display blank under `??`. The current eight actual articles have academy author values and no body H1: do not misreport all current pages as duplicated. The accepted input capability can produce misleading authorship and confusing heading hierarchy in future publishing.

**Narrowest correction.** Introduce an **article-specific sanitized rendering step** that demotes body H1 to H2, retaining text and safe children, without changing all CMS sanitizer consumers. Add concise editor guidance: article title supplies H1; body starts at H2 with H3 for subsections. Do not rewrite stored HTML in bulk or strip meaningful headings globally. Review existing heading depth where demotion would make a hierarchy ambiguous.

Resolve visible author and JSON-LD through the same meaningful value: null/empty/whitespace → Golden Eye Academy as responsible Organization; meaningful academy value stays Organization; a named person is displayed as supplied only after editorial verification. Do not invent credentials, author profiles, a review date or a “reviewed by” person. Preserve the original publication date; do not label `updated_at` as expert review.

**Affected accepted contracts.** Safe rich-text paragraphs/headings/images/tables/links; editor naming/listener fixes; CMS payload unchanged for rendering-only work; public/preview parity; truthful schema; existing image adapter and visibility scopes.

**Required regressions.** Exactly one page H1 for no/one/multiple/case-varied body H1; retained Unicode/safe inline children, H2/H3, lists, tables, images, links and IDs/fragments; no script/event/unsafe URL regression. Null/blank/whitespace/academy/named author matches visible text and JSON-LD type/name; public and authenticated preview agree; publication dates remain unchanged. Extend `CmsSanitizerTest`, `PublicBlogVisibilityTest`, `PublicSeoRenderingTest`; retain `Ge0AuditCorrectionsTest` editor semantics. Assert rendering does not mutate stored article bytes.

**Acceptance.** One meaningful page H1; accountable consistent author; no weakened sanitizer or invented factual identity.

## PG-04 — Head-only AEO and intentional visible-answer defaults

**Source boundary.** Course detail defines `aeo_summary` at `resources/views/site/courses/course-detail.blade.php`; Blog does likewise in `site/blog/show.blade.php`. Both explicitly define empty local sections, suppressing `site/layout/header.blade.php`’s global fallback. Populated local AEO is emitted in the head, not a visible answer component. Models remain the authoritative presentation adapters.

**Reproduced behavior / impact.** The retained semantics probe confirms blank per-record AEO produces no global marker. That is the existing contract, not necessarily a bug to reverse. Readers cannot see a custom summary merely because the head tag exists. Current Blog AEO content includes mid-word cuts and is unsuitable for automatic promotion without review.

**Narrowest correction.** Approve one shared plain-text resolution rule per page type: meaningful approved local `aeo_summary` first; otherwise a complete factual introductory sentence/paragraph from that record’s description/content. Decode entities, normalize whitespace, remove markup safely and reject meaningless HTML-only content. Use the resolved value visibly near the title and for the optional head tag. Do not use generic global academy copy as a product/article answer. If no meaningful local answer exists, omit the block and flag it in the editorial checklist; do not invent filler.

Avoid repeating an identical opening paragraph. The preview uses the existing complete Blog intro and removes only that displayed paragraph from its original position. A future implementation must define safe duplicate-intro handling without fragile string/regex deletion of arbitrary rich HTML. If it cannot confidently extract/reuse a paragraph, render the intro once in place before the image rather than copying it. Do not convert the whole article into plain text. Keep SEO description overrides independent where they legitimately differ, while requiring factual agreement.

**Affected accepted contracts.** Local-over-global inheritance remains deliberate; native/legacy presentation equality; sanitizer/escaping; warmed public/head/cache output; no duplicate content block; previews remain private; no new summary column or mutation authority.

**Required regressions.** Local populated/null/empty/whitespace/HTML-only values; complete local fallback; Unicode/entities/sentence boundaries; long paragraphs; malicious markup escaped; no global bleed; visible/head equality; no duplicate intro or lost body; native and legacy Course/Blog, public and preview; changed answers after warmed cache. Include unsupported claim fixtures to ensure no fabricated batch/price/certificate/result defaults. Extend `PublicCourseExperienceTest`, `PublicSeoRenderingTest`, `BlogMetadataStaffTest` and focused resolver/HTTP cases.

**Acceptance.** A learner sees a useful truthful local answer promptly. Blank is an intentional fallback/omission policy. No special GEO markup engine or AI-citation promise.

## PG-05 — Stale editorial targets and renamed Category filters

### PG-05A: editorial link maintenance

**Source boundary.** Literal anchors remain inside Blog `content`; sanitation validates safe syntax, not destination lifecycle. Course/Blog history resolution and generated `blog_course` cards are separate systems. Relevant code: `CmsContentSanitizer`, `SlugRedirectService`, public Blog/Course controllers and the existing Blog edit workflow.

**Reproduced behavior / impact.** Retained lifecycle lines 190–202 show a saved old Course URL continues through 301 while the target is public, then ends 404 after unpublish. The literal article anchor remains; generated related cards correctly disappear. The retained current crawl found no broken local destination at that snapshot, so this is a demonstrated lifecycle risk, not a claim of current mass breakage.

**Narrowest correction.** Start with an editorial incoming-link checklist before authorized unpublish/delete/rename. If staff need a code aid, provide a bounded internal-link report listing source Blog ID/title, exact anchor, target identity/status and proposed editorial action. Handle relative/canonical absolute URLs, queries and fragments. Query the local content graph only; no arbitrary remote fetch/crawl. Admin deliberately edits/replaces/removes anchors through the existing Blog CMS. Do not auto-rewrite HTML, auto-attach related products, redirect all removed targets to home, or make draft content public. Keep this aid separate from publication mutation ownership.

**Affected accepted contracts.** Existing 301 history/direct-to-latest behavior, hidden target 404, sanitized content, public related-card filtering and Admin write admission remain unchanged. A read-only report must not introduce a new native writer.

**Required regressions.** Exact incoming-anchor reporting for current/history URLs, relative/absolute/query/fragment/encoded forms; exclude external origins and unsafe schemes; no SSRF; no content mutation; renamed public target still resolves; unpublished/deleted target never exposed; generated related cards/sitemap still disappear; authorized editorial repair and safe escaped report output. Extend `SlugRedirectHistoryReliabilityTest`, `PublicBlogVisibilityTest` and focused report tests.

**Acceptance.** A named editor can find and resolve affected internal body links before approved removal; the tool does not pretend all literal links repair themselves.

### PG-05B: Category filter continuity

**Source boundary.** `Site/CoursesController::{courseCategory,courseCatagory}` redirects the supplied slug to `coursesAll`; `coursesAll` resolves current Category slug. Category rename synchronizes generated Course labels/documents, but Category has no Course/Blog-style slug history. Direct old query filters and old alias routes are both relevant.

**Reproduced behavior / impact.** Retained `test_category_slug_change_refreshes_generated_links_without_filter_history` confirms new generated links work; an old Category alias reaches the old filter, which returns 200 with zero matches. Visitors/bookmarks lose their comparison context without a clear failure.

**Narrowest correction.** Keep Category slugs stable now. If continuity is approved, define a finite explicit old-filter compatibility mapping at query/alias resolution. Resolve directly to the current eligible Category; preserve useful search terms, drop stale pagination, reject loops/current-slug collisions and unknown/inactive/deleted destinations safely. Both legacy spelling aliases and direct `?category=old` must converge without chains. Preserve filtered `noindex, follow`, clean unfiltered catalogue canonical and filter exclusion from sitemap. Storage/write scope for that mapping requires a separate small decision; do not casually add Category to frozen polymorphic Course/Blog history or alter native Category writes.

**Affected accepted contracts.** Current Category sync, public eligibility, query behavior, existing Course/Blog slug reservations, canonical/noindex/sitemap and cache dependencies. If mapping persistence changes a native Category payload, authorize and independently review that specific boundary; a finite route compatibility list must not become a second category authority.

**Required regressions.** Alias and direct-filter continuity, repeated rename direct-to-latest, query preservation/page reset, current slug collision/loop rejection, unknown/inactive/delete cases, no draft exposure, correct canonical/robots/sitemap, warm-cache refresh and unchanged generated Course links. Extend `CategorySeoArchitectureReliabilityTest`, `PublicSitemapTest` and only the native Category tests affected by an approved writer change.

**Acceptance.** Approved historical filters retain the intended active comparison; irrelevant/retired targets fail safely. No new indexable Category landing is created implicitly.

## Authorization boundary

Choose the content-first or code option for PG-02 and the availability-only or adapter option for PG-01 before assigning implementation. Track PG-05A/B separately. Each implementation slice must run the smallest meaningful PHPUnit selection and applicable browser checks, then obtain independent review where it touches a frozen technical boundary. Full-suite/native qualification remains a separate justified release decision. This design task stops without applying any of these corrections.
