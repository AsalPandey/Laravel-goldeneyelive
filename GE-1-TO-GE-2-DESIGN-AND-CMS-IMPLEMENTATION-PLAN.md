# Golden Eye Academy — GE-1 to GE-2 design and CMS implementation plan

27 October 2026, Asia/Katmandu. Proposed work only. **No implementation, migration, feature activation, push, merge or deployment is authorized by this document.**

## 1. Decision and governing vision

**Proceed to frontend design review using the existing dynamic Course/Blog architecture. Do not purchase or build a generic visual Page Maker.** Resolve the factual content register and agree the first verified commercial intents before authorizing GE-2 implementation.

The canonical master roadmap was read completely from `C:/xampp/htdocs/antigravity projects/GoldenEye_Master_Vision_Roadmap_Handover_2026-10-15.md`. Its product vision governs: stable foundation → commercial landing pages → trust/current information → qualified inquiries → visits → admissions → measurable revenue. The October 27 accepted GE-0 freeze at `7f87e5cdb2cac6d862f67fbfddd7a395df4c2152` supersedes the roadmap's older implementation-status statements.

Priorities remain UI/UX, admissions conversion, SEO, AEO, GEO/AI visibility, verified trust, mobile/accessibility/performance and backend only where needed. Preserve Laravel 13/PHP 8.4 and Hostinger Business shared-host compatibility. The last live frontend is considered strong by the owner; fresh local browser review supports preserving the visual identity, primary action, existing navigation and useful course-decision patterns.

The accompanying Architecture Audit maps the actual fields, code and lifecycles; the Brand & Trust Audit records factual approvals still needed. Their seven status labels also apply here. All recommendations below are conditional planning, not a new phase system.

## 2. Priority decisions before implementation

| Order / proposed action | Evidence and classification | Student/parent / admissions / search value | Burden / implementation risk | Acceptance decision |
|---|---|---|---|---|
| 1. Approve the actual public product catalogue and remove test-like local content in a separate authorized step | Read-only snapshot has ten active “Adversarial Course” rows; **Requires owner content verification**, with defective local presentation confirmed | Very high / high / high | Low recurring burden; medium risk if a real record is misidentified | Named approved records; protected identities preserved; ordinary database unchanged by this audit |
| 2. Approve positioning, NAP, faculty/certificate/proof wording and Brilliant handoff | Brand claim register; **Requires owner content verification** | Very high / high / high | Editorial work; low code risk | Content lead signs off facts and permission; no invented offer or proof |
| 3. Design the reusable Course view and compact article view around real questions | Existing templates/Parent View/contextual CTA work; repeated generic confirmation and tall mobile Blog header; **Partially implemented** | High / very high / high | Low-medium frontend risk | Desktop/mobile prototype with actual approved copy, one clear next action and preserved dynamic consumers |
| 4. Choose two or three distinct GE-2 commercial intents supported by real offers | Roadmap GE-2 list, current Course inventory and four fixed audience pages; **Missing and required** for approved intent coverage | High / very high / high | Low editorial burden if facts reused; medium new-page risk | Intent-to-Course map; no duplicate product record or unverified German/tuition offer |
| 5. Use existing editorial relationships and fix bounded publishing seams | Zero Blog–Course selections; SEO Center/native Branding 500; over-limit stored meta titles; **Partially implemented / Existing but defective** | Medium-high / high / high | Low relationship work; medium owner-aware write integration risk | Supported updates, clear validation, current links; native guards retained |
| 6. Add only the CMS controls the approved designs actually consume | Existing field/template audit; **Missing and required** only where demonstrated | High / high / medium-high | Keep small; native document coverage makes careless field additions risky | Each field has a source, default, owner, validation and visible consumer |
| 7. Optimize heavy assets and validate mobile fundamentals in the touched templates | Delivered logo ~1.21 MB, hero ~1.12 MB; readable hierarchy matters; **Partially implemented**, broader GE-13 later | High / high / medium-high | Low-medium risk if derived assets preserve originals and delivery contracts | Measured payload/layout improvement without broken media/CMS behavior |

Do not restart transaction-isolation architecture research or relabel successful accepted native safeguards as a reason to rebuild CRUD. The SEO Center overlap is a concrete consumer integration issue; it deserves a bounded supported path or explanatory UI, not removal of authoritative write guards.

## 3. Course product page versus commercial landing page

| Question | Course product page | Commercial search-intent landing page |
|---|---|---|
| What does it represent? | One actual education product | One learner/search intent, possibly comparing several products |
| Example | Existing Professional Web Development Course | Proposed “Computer courses in Pokhara” comparison/choice page |
| Source of fee/duration/faculty | Authoritative Course data, later current Batch relation | The same linked Course/Batch records; no manually copied parallel facts |
| Main job | Explain suitability, learning commitment, curriculum, proof and how to inquire | Help the visitor understand options and choose a relevant next page/action |
| Search intent | Product-specific | Broader commercial category, audience or problem intent |
| Canonical | Existing product URL, retained | A distinct self-canonical only when content/purpose is genuinely distinct |
| Conversion | Contextual Course Help/WhatsApp, with call/visit where useful | Compare options → specific Course or appropriate inquiry; preserve chosen intent/source |
| CMS | Existing Course plus justified optional fields | One constrained landing template/record only if existing audience pages are insufficient |

A filtered `/courses-all?category=...` state is currently a useful noindex comparison tool, not a fully authored commercial landing page. Do not make every filter indexable. A Blog is an educational guide, not a substitute product or a disguised fee landing. A service pillar is a support-area card, not proof that a whole standalone education product exists.

### First-intent readiness

The following is an offer-readiness map, **not keyword-volume research or a guaranteed traffic forecast**:

| Canonical GE-2 topic | Existing evidence | Design decision / classification |
|---|---|---|
| Computer/office classes | Advanced Diploma in Computer Science and Corporate Office/Admin records; job-computer-skills audience page | Strong candidate comparison intent; **Existing and working** products, facts require current owner approval |
| Korean classes | Basic Korean and EPS-TOPIK products | Strong candidate with beginner/exam distinction; **Partially implemented** comparison journey |
| Japanese classes | JLPT N5 and N4 products | Strong candidate with prerequisites/progression; **Partially implemented** comparison journey |
| IELTS / relevant PTE choice | Two test-preparation products and comparison guide | Choose useful separate IELTS landing and/or comparison intent without duplicating both Course pages; **Partially implemented** |
| English classes | Basic foundation and professional-track products | Appropriate level-choice comparison after owner verifies current delivery; **Requires owner content verification** |
| Web/IT courses actually offered | One web-development product | Begin with its product page; add a separate broader landing only if a real distinct intent/content need is demonstrated |
| German classes | No corresponding current Course/verified offer found | **Requires owner content verification.** Do not publish an active offer or empty indexable placeholder simply because roadmap lists it |
| Tuition/Class 11–12/academic support | Service-pillar/support copy; no sufficiently detailed product inventory supplied | **Requires owner content verification** of subjects, scope, faculty and current delivery before commercial copy |
| Study in Nepal / consultancy pathways | Canonical roadmap priority, but no verified corresponding offer/ownership details supplied | **Cannot be concluded from available evidence.** Obtain real offer and Golden Eye/Brilliant responsibility first |
| Chinese | Existing Course outside the roadmap's listed initial priorities | Keep accurate product page; do not remove or invent demand. Prioritize after owner intent decisions |

Select the initial two or three with the owner using real current capacity, demand evidence and admissions priorities. Do not assume the list order above is the owner's launch order.

## 4. Proposed reusable templates

### Course detail — one existing Course as authority

Preserve the recognizable hero/brand, breadcrumbs, relevant quick facts, useful parent view, sanitized outline, active related FAQ and contextual inquiry wiring. Prototype this order against actual approved content:

1. Course name and a concise factual answer/value sentence; truthful location/mode where known; fee/duration highlights; one primary Course Help action and a useful WhatsApp alternative.
2. Compact decision facts: fee guidance, duration, level/prerequisites, mode/location and verified faculty. Until GE-3, use one clear current-batch confirmation message.
3. Who it suits and the real starting requirements. Avoid four nearly identical “ask the academy” cards.
4. What learners practise and curriculum/modules, kept distinct only when approved content supports the distinction.
5. Real project/activity examples where available. Omit rather than fabricate.
6. Verified faculty and course-specific completion/certificate wording where approved.
7. Relevant approved proof and linked guides; omit unavailable evidence without fake placeholders.
8. Related FAQs and final contextual next action, including call/visit when it helps the decision.

Use a short in-page section navigation only if the real page length warrants it. Keep essential content server-rendered and accessible outside tabs/animations. Retain Parent View only if it adds scanning value without duplicating the same six facts in three places. GE-3 supplies live batch rows later; GE-4 supplies a fuller reusable proof system. No empty date/seat/certificate badges should be displayed as facts.

### Commercial intent landing — constrained comparison

Proposed fixed sections: clear intent/local offer and factual answer; who needs which option; linked real Course comparison; relevant faculty/proof; practical attendance/location/price guidance; intent FAQs; next-step CTA. The comparison should consume Course names, fees, duration, prerequisites and status from the real records. Do not copy those values into landing body text where they will drift.

A minimal first implementation, **only if separately approved**, is one explicit landing-record type using one Blade template and meaningful fields/relationships. With one template, there is no need for a template selector. Public slugs, active/draft state, authenticated preview and normal role validation are sufficient; no generic Page tree, nested layout blocks or drag/drop canvas is justified.

Reuse the current audience pages for general student/parent/preparation guidance. A new intent landing is justified when those fixed pages cannot answer the commercial question well. Optional reusable sections should be finite and added only after the first real GE-2 pages demonstrate a need. No second Course or Blog source of truth is created.

### Blog/guide detail — useful answer leading to a relevant choice

Retain existing slugs and substantive H2 content. Use a shorter mobile header/breadcrumb, visible academy or verified named byline, appropriate publication/review date and a concise opening answer. Make large imagery support the article rather than defer all useful text below the initial viewport. Add sources inline where factual claims depend on official exam/provider requirements; do not invent a reviewed-by person.

Use the existing related-Course selection. Prefer topical next guides when demonstrably useful; current recent-article logic can remain as a simple fallback. The sidebar may remain generic if the article covers multiple courses; a selected Course action must preserve context when it is explicit. Avoid automatic keyword-insertion links, generated filler and fake author credentials.

## 5. Minimal CMS field and section matrix

This is a **proposal matrix, not a migration specification**. Resolve it with approved real content before adding columns. Default principle: store a fact once, reuse it across templates and metadata, omit unsupported optional claims.

| Fact/control | Existing reusable source | Gap/status | Safe default and optional override | Publication check / relationship | Frontend consumer |
|---|---|---|---|---|---|
| Product name/slug/Category | Course name/slug/category_id and synchronized labels | **Existing and working** | Keep current slug; explicit intentional change only | Current/history uniqueness; eligible Category | Course, comparison, breadcrumb, sitemap, inquiry |
| Fee/duration | Course price/duration strings | **Existing and working**, facts need verification | Truthful confirmation text allowed; no invented amount | Nonblank useful text; current owner-approved inclusions | Quick facts, cards, landing comparisons |
| Concise Course answer | Existing `aeo_summary` plus description fallback | **Partially implemented**: currently head-only AEO | Prefer reuse as visible concise answer; fallback to approved description excerpt. Add a separate field only if a real different consumer requires it | Matches visible product; no score/job guarantee | Hero/opening answer, head summary, appropriate schema description |
| Detailed description/curriculum | Description and course_outline | **Existing and working** storage, fixed flattening behavior | Preserve present content; render intentional semantics instead of accidental tag stripping | Meaningful visible content, sanitized HTML, one page H1 | Overview and curriculum |
| Audience/prerequisites/level | Description and one `fit_note` only | **Missing and required** where the design needs specific distinctions | Initially use approved copy. Add optional short level/prerequisite/audience values on Course only when pilot content proves repeated need | No inferred suitability or equivalent qualification | Fit/comparison/starting-point sections |
| Outcomes versus modules | Outline/description can contain both | **Partially implemented** | Reuse existing content first; separate short outcomes list only when real content differs | Explicit learning outcomes; no promised employment/result | Comparison and what learners practise |
| Mode/location | Shared address; no Course mode field | **Missing and required** when delivery differs | Shared academy address only when that class actually meets there; unknown mode omitted. Optional finite mode/local override if confirmed | Owner verifies in-person/online/hybrid and venue | Hero/facts/visit guidance |
| Faculty | Course teacher_id/manual instructor and Teacher profile | **Existing and working**, relationship coverage incomplete | Honest manual team fallback; no guessed profile | Exact owner-approved active relationship; designation/photo verified | Facts, profile, future entity graph |
| Certificate/completion statement | Global FAQ/parent/guide wording | **Requires owner content verification**; no Course-specific field | Omit unsupported badge; use one approved shared statement. Add a nullable Course-specific statement only for real exceptions/requirements | Issuer, scope and conditions verified; no implied external accreditation | Course decision/proof/FAQ |
| Current batch/admission state | Status + shared confirmation note; no live Batch model | **Planned GE-3** | Contact for current batch. Future finite truthful states before precise dates/seats | Actual maintained Batch relation; expiry/visibility rules | Course/intent comparison/home current opportunities |
| Course FAQ | Existing many-to-many FAQ | **Existing and working** | Select relevant active items; no universal duplication requirement | Approved answer; active membership; omitted-versus-empty preserved | Accordion, optional accurate future schema |
| Course–Blog | Existing blog_course, edited on Blog | **Existing and working**, zero current assignments | Editorial selection; no inferred text-category join | Eligible targets; hide unpublished/deleted targets | Related Courses / Helpful Guides |
| Proof/testimonial | Existing testimonial Course FK; shared external-proof settings | **Partially implemented**, fuller system **GE-4** | Hide missing proof; neutral relationship labels | Consent, quotation, context and exact product verified | Relevant trust sections |
| Gallery/projects/results | Rich-text images/legacy paths; no full reusable proof collection | **Planned GE-4** | Omit absent evidence; reuse admitted real images only | Ownership, consent, caption/context; accepted media-reference invariants | Project/facility/student-work proof |
| Primary image alt | Name-derived alt; Course CSS background | **Missing and required** for meaningful nondecorative images needing a different description | Name is a fallback, not an image description guarantee; add optional alt override without duplicating image identity | Describe actual image; decorative choice explicit; no keyword stuffing | Course/Blog images/cards/social where applicable |
| Blog authorship/review/source | Author text, timestamps, body anchors | **Partially implemented** | Academy byline when responsible; no “Admin” public fallback. Inline sources first; add review date/verified author relation only when used | Current person/academy accountability and truthful dates | Article byline/JSON-LD/direct-answer trust |
| Metadata | Existing Course/Blog fields, home/audience/catalogue settings | **Existing and working** with limits/inheritance seams | Generated canonical, title/description fallback, safe schema | Resolve four over-limit titles; factual agreement; no raw scripts | Head, social, schema, sitemap |
| Landing identity/content | Four fixed audience definitions; no arbitrary landing record | **Missing and required** only for approved GE-2 intents | Proposed landing title/slug, concise answer/intro, audience/choice guidance, draft/active state; one fixed template | Distinct useful intent; approved actual offer; no empty indexable page | Intent hero/guide/CTA |
| Landing relationships | Course/FAQ/proof sources already exist separately | **Missing and required** if landing type approved | Select real Course IDs and relevant FAQs; proof references only when GE-4 appropriate | No copied fee/faculty/batch fields; public target filtering | Comparison and proof sections |
| Section visibility/order | Homepage/audience visibility controls, fixed order | **Partially implemented** | Fixed understandable order; optional sections hide when empty | Required H1/main content/CTA cannot disappear unintentionally | Existing and proposed templates |
| Staff review/publish | Staff proposals; Admin existing-record edits/publication | **Existing and working** technical roles; eventual operation **GE-14** | Use existing drafts/inactive states; no new approval engine by default | Named responsible reviewer; owner approves eventual permission changes | CMS workflow and preview |

The matrix intentionally avoids adding a second short summary, multiple competing SEO fields, separate mirrored fee text, live-seat counters without an operator, or a template selector for a single template. A simple content checklist is preferable to a new approval/workflow subsystem unless actual staff usage proves otherwise.

## 6. Search, answers and entity requirements built into GE-2

These are design requirements now; the detailed work remains in the canonical later phases.

| Phase | Existing baseline to reuse | GE-2 design requirement | Later qualification |
|---|---|---|---|
| GE-8 Technical SEO | Canonicals, sitemap, robots, redirects, public scopes, filtered noindex | Distinct intent/product URLs and title purpose; one H1; server-rendered useful text; intentional filter/pagination policy; clean links/images/statuses | Production origin/HTTPS/alternate hosts, crawl/index diagnostics, duplicate/thin control and measured speed |
| GE-9 Structured Data / Entity SEO | EducationalOrganization/WebSite/WebPage, Course, BlogPosting, BreadcrumbList, global FAQ and About faculty | Schema from the same visible facts and relationships; stable IDs where real; guidance consultation must not automatically be treated as a taught Course | Validate actual eligible types and references; add Offer/LocalBusiness/CourseInstance only when facts/type/current scope justify them |
| GE-10 AEO / GEO Authority Content | AEO fields, visible questions/headings/guides | Concise direct answer, clear comparisons, local context and original verified expertise; reuse one factual answer across visible/meta consumers | Editorial authority and query usefulness, measured search/referral evidence; no special “GEO engine” or citation promise |
| GE-12 GBP / Local Presence | Stored name/address/phone/socials/coordinates | Consistent visible business identity; useful call/directions/visit path | Owner-controlled GBP, maps, profile/photos/review strategy/NAP consistency; real external verification |
| GE-13 Mobile / Accessibility / Performance | Responsive templates, named forms, menu focus, lazy images and preloads | Readable compact hierarchy, accessible semantics/tabs, clear tap actions, intentional image sizes and no overflow | Broader device/assistive technology, Core Web Vitals and real-network measurement |

Google's [AI feature guidance](https://developers.google.com/search/docs/appearance/ai-features) supports ordinary helpful, crawlable, text-based content and accurate structured data; it does not prescribe a special AI schema/file. Do not turn a custom `aeo-summary` tag or geographic coordinates into a claim of AI citations. Google [FAQ availability](https://developers.google.com/search/blog/2023/08/howto-faq-changes) and [Course list rules](https://developers.google.com/search/docs/appearance/structured-data/course) need independent eligibility review. Valid JSON alone is not an external search acceptance result.

## 7. Internal-link and conversion architecture

```mermaid
flowchart LR
    Traffic[Search / Maps / social / AI / direct] --> Intent[Relevant intent landing or homepage]
    Intent --> Course[Actual Course product pages]
    Intent --> Guide[Useful educational guides]
    Guide --> Course
    Course --> Guide
    Course --> Help[Course Help / WhatsApp / call / visit]
    Intent --> Help
    Help --> Inquiry[Qualified inquiry]
    Inquiry --> Visit[Office visit]
    Visit --> Admission[Admission]
```

The Course–guide arrows are existing editorial relationships with automatic public rendering. Landing–Course links would consume real selected products. Inquiry → visit → admission needs operational follow-up; it is not already proven merely because click tracking exists.

Proposed meaningful assignments using existing products, subject to editorial approval:

| Guide | Relevant next product/decision | Link behavior |
|---|---|---|
| IELTS or PTE comparison | Existing IELTS and PTE records | Select both on Blog; add descriptive in-context links when they answer the comparison |
| Korean beginner checklist | Basic Korean and EPS-TOPIK | Existing body links already work; populate the actual pivot for inverse discovery |
| JLPT N5 study plan | N5, with N4 only as progression context | Preserve prerequisite distinction; no implication that beginner can skip the starting level |
| Office skills guide | Computer diploma/office package | Let readers compare actual scope rather than treat one generic “computer course” as all products |
| Web portfolio guide | Professional Web Development | Existing direct body link can be supplemented by the pivot; no placement promise |
| Parent / enrollment / after-SEE guides | Parent/student pages and selected relevant products | Broad guides can remain undecided for inquiry; do not attach every Course merely to increase links |

Use current named routes for generated links and stable record IDs for relationships. Preserve old Course/Blog history redirects; update editorial body URLs deliberately after a rename. Before unpublish/delete, identify incoming body links and replace/remove them or explain an approved alternative. Do not automatically redirect every removed product to the homepage. Keep Category slugs stable; if a rename is approved, a small explicit old-filter compatibility mapping can preserve user intent without pretending Category currently has model history.

Keep the first inquiry form short. Course/landing/guide CTAs should retain source page/section, selected Course or intent and audience context. Existing analytics/submission context is a foundation for GE-6 Lead Protection and GE-7 Attribution; do not replace it or claim revenue attribution is already complete. Add call/directions events where useful in those phases without flooding each section with competing buttons.

## 8. Bounded implementation packages after review

| Package | Authorized future scope to request | Dependencies and exit criteria |
|---|---|---|
| GE-1 factual closure | Approved positioning, brand boundary, claim register and public product/proof inventory | Owner facts/consent; preserve existing real records/artwork; no invented testimonials, credentials or offers |
| GE-2 design approval | Reusable Course and Blog designs; first intent landing prototype; mobile content hierarchy | Real copy and existing components; explicit approval of initial intents and any new CMS fields |
| GE-2 minimal implementation | Reuse views/fields; implement only agreed missing controls and constrained landing type if needed | No dependency change without approval; normal Laravel patterns; named routes; existing staff/admin policy applied intentionally |
| Publishing seam correction | SEO Center owner-aware save/availability, metadata edit compatibility, Blog byline/H1 handling and deliberate AEO fallback | Reproduce listed failures first; preserve native protections; focused independent review for meaningful technical changes |
| GE-3 Current Batches | Maintained state/timing/fee/faculty, truthful availability; exact seats only if reliable | Named staff operator and update process, no invented live data; future Course relation rather than duplicate landing facts |
| GE-4 Proof | Reusable consented, relevant photos/quotes/projects/results/certificates | Owner provenance and permissions; preserve existing media authority |
| GE-5 Homepage/Customer Journey | Short decision/navigation surface connecting approved intent pages, proof and current opportunities | Learn from first GE-2 pages; retain popup dismissal and useful audience paths |
| GE-6 / GE-7 | Inquiry protection and source → inquiry → visit → admission measurement | Actual operational handoff; no duplicate call-centre replacement |
| GE-8–GE-10 | Technical SEO, entity schema and authority answers | Existing baseline extended only with truthful visible facts; real search validation kept separate |
| GE-11 / GE-12 | Institutional offers and GBP/local presence | Only actually delivered programs and real external entity/control evidence |
| GE-13 / GE-14 | Broader mobile/performance/accessibility and staff handover | Representative device/user testing, understandable meaningful controls, actual role capability documentation |
| GE-15 / GE-16 | Production handover and continuous conversion optimization | Intentional approved release/rollback and measured qualified inquiries/visits/admissions |

This order does not demand finishing every later phase before designing GE-2. It preserves dependencies and prevents a general backend project from absorbing the growth roadmap.

### Frozen architecture and release dependencies

New Course/Blog fields cannot be implemented by adding a Blade input and a model fillable alone: native writer field allowlists, complete document payloads, presentation readers and consumer tests must agree. Any such change to accepted frozen boundaries requires explicit scoped authorization and independent review. Prefer reusing existing content until the frontend need is clear. Do not bypass versioned Branding authority to make the SEO Center appear functional.

Do not add Redis, Supervisor, a daemon, Docker, privileged Performance Schema or VPS requirements to ordinary staff operations. Use the accepted shared-host-compatible architecture and bounded recovery. New simple landing text/selection CRUD should use ordinary Laravel/database conventions where sufficient; a new media ownership family is not justified merely to reuse a Course/Branding hero.

All eight feature flags remain OFF by default and release containment ON during this audit. The roadmap's finished product must not leave ordinary staff work permanently behind 503s, but production enablement belongs to a separately approved qualification/release process. Hostinger runtime, current dependency advisories, backups/restore/rollback, migration/data admission, cron/queue/mail, canonical HTTPS/indexing and external service checks remain outstanding at their retained scope. Pushing `main` can auto-deploy; no push/merge/deployment is authorized.

## 9. Regression and acceptance requirements

Use small affected test selections, plus new feature tests that exercise the real failure/behavior. Existing accepted results are not to be mechanically rerun as forty lanes for a text/layout change; native owner/document/media changes require the relevant accepted qualification scope.

| Change area | Minimum meaningful verification |
|---|---|
| Reusable Course layout | Real CMS fields render consistently; exactly one H1; meaningful curriculum/FAQ visibility; Student/Parent behavior; selected-Course inquiry/WhatsApp context; mobile overflow/keyboard/CTA coverage |
| Blog layout and semantics | Sanitized paragraphs/headings/images/links; no duplicate H1; truthful author and publication/review dates; related public Courses; readable narrow header; title/description/AEO defaults |
| Any new Course/Blog field | Valid/invalid/blank behavior through actual CMS HTTP; persisted field + managed payload + presentation equality; fallback/clearing; no unqualified field bypass |
| Landing page | Draft/preview/public visibility, unique stable slug, approved Course/FAQ relations, zero copied product-fact drift, empty/hidden/deleted relation behavior, canonical/sitemap/breadcrumb/CTA context |
| Slug/Category changes | Current and historic URLs, direct-to-latest redirect, query preservation, inactive collision, old Category-filter behavior, editorial incoming links |
| Unpublish/delete | Current/old detail 404; generated lists/related cards/sitemap remove target; editorial links reviewed; no forced homepage redirect |
| Metadata/SEO Center | Valid save, malformed field validation, native Branding state protection, Staff denial, current over-limit legacy values, one canonical, parseable factual JSON-LD |
| Images/assets | Correct visible/OG/schema bytes and appropriate alts; fallback/removal; authenticated previews stay private; original media/reference/hold/replacement invariants retained |
| Cache/schedule | Warm cache before edit/visibility/date boundary; correct public values and sitemap after commit; bounded pending recovery respected |
| Public experience | Bounded local crawl including sitemap/aliases/fragments; desktop/mobile browser checks; focus/labels/tabs/forms; no fake proof or unsupported offers |
| Business acceptance | Student can choose an appropriate starting option; parent can find fee/duration/faculty questions; intent survives inquiry; office team can explain the follow-up process |

Fresh audit baseline is 107 maintained passes matching retained identities/assertions, plus eight unique reviewer scenarios/158 assertions, a 190-URL bounded crawl and representative Chromium review. Some reviewer tests deliberately reproduce bad behavior; their pass is evidence of the finding, not its correction. Retained 97 unqualified historical identities remain unqualified. No new production, ranking, AI-citation or complete accessibility certification is implied.

## 10. Review decision and stopping point

**Enough evidence exists for frontend design review.** The first review should approve the positioning system, real offer inventory, initial commercial intents, Course/Blog information hierarchy and the minimal field matrix. Content verification can proceed in parallel, but unverified facts must not be presented as approved design content.

After that review, request separate authorization for the bounded GE-2 implementation and any specific frozen-boundary correction. This audit stops after the three documents and executive findings. No application behavior, source schema, frontend asset, real `.env` or ordinary database was changed; no next-phase implementation has started.
