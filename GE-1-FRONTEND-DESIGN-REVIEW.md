# GE-1 — Frontend design review

27 October 2026, Asia/Katmandu. **Design proposal; no application implementation or content approval.**

## Decision and governing evidence

Preserve the academy’s recognizable identity and existing discovery/inquiry foundations. Approve a more compact information hierarchy for Course and Blog details, then consider one constrained commercial comparison template. A whole-site visual replacement is not justified by the reviewed student and parent tasks.

Read completely: the three GE-1 audits/plan, `GE-0-LOCAL-ACCEPTANCE-AND-CLOSURE.md`, and the canonical roadmap at `C:/xampp/htdocs/antigravity projects/GoldenEye_Master_Vision_Roadmap_Handover_2026-10-15.md`. The roadmap’s phase definitions govern; the October 27 freeze supersedes its older technical checkpoint. GE-0 remains frozen at `7f87e5cdb2cac6d862f67fbfddd7a395df4c2152`. Accepted A–H disputes are not reopened.

Evidence locations:

- **E:** `C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/ge1-audit-20261027/`, the retained audits’ snapshot, probes and browser evidence.
- **P:** `C:/Users/acer/.codex/visualizations/2026/10/27/01a17ce7-33cf-72c1-a844-12492f18f397/ge1-design-review/`, this review’s independent static previews, read-only page captures, screenshots, measurements and preservation manifests.
- [Open the clickable design review hub](<C:/Users/acer/.codex/visualizations/2026/10/27/01a17ce7-33cf-72c1-a844-12492f18f397/ge1-design-review/index.html>). Proposed pages work as local files; current-page HTML needs the included GET-only mirror for original asset URLs. The preserved PNGs need no server.
- [Open matching before/proposed screenshot comparisons](<C:/Users/acer/.codex/visualizations/2026/10/27/01a17ce7-33cf-72c1-a844-12492f18f397/ge1-design-review/comparison.html>), including the mobile inquiry handoff. This gallery works directly from files.

The actual ordinary SQLite SHA-256 still equals the retained public snapshot’s `665c922968bbda13098a3e32257c4d7aaa530be04c9495c877a26f9699d48ea3`. Thus record facts below are grounded in the unchanged **local CMS**, not asserted production inventory. Current captures were rendered through the accepted application using a disposable database copy with `PRAGMA query_only=ON`, array cache/session, external view storage and a synthetic in-memory Admin identity. Thirteen GET responses returned 200: homepage, Course #10, Blog #3, catalogue, About, students, parents, FAQ, Contact, Course edit, Blog edit, Branding and SEO Center. No real user account was used or created.

## What the current experience supports

| Surface / visitor task | Current observation | Preserve / design response |
|---|---|---|
| Homepage: “What is this academy and where do I begin?” | Golden Eye name/logo, Pokhara context, navy/gold, audience paths, Course Help and course links already orient visitors. General campaign popup can interrupt the first view. | Preserve identity/navigation and useful trust sections. Popup purpose/timing is an owner/GE-5 decision; no automatic reopening defect is newly alleged. No homepage redesign in this task. |
| Catalogue: “Which real option matches my goal?” | Categories, current fee/duration cards and search are useful; seven broad support pillars precede products. Local test-like rows contaminate comparisons. | Keep discovery/filtering; show two relevant real options early on candidate landings. Product-inventory approval precedes any catalogue cleanup. |
| Course: student compares scope and commitment | Course facts, learning outline, FAQ, current-batch uncertainty and contextual CTA exist. Facts/confirmation prompts recur across hero, quick facts, fit, parent tab and fee section. | Consolidate the decision facts; keep detailed topics and truthful uncertainty. Do not turn capacity into live seats. |
| Course: parent checks fee, faculty and effort | Existing Parent View is useful but repeats the same factual grid. | Retain an explicit parent disclosure with attendance/practice/progress questions referencing the shared facts. Do not create separate parent fee content. |
| Blog: “Answer my question quickly” | Useful structured H2 content and illustrations; a long uppercase title/breadcrumb plus image delays the first useful paragraph on mobile. | Use one sentence-case H1, short breadcrumb, readable byline and complete answer before the image. |
| About: “Who teaches here and can I visit?” | History, four feature cards, location imagery and seven faculty profiles. | Preserve layout foundations. Approve current biographies, photos and facility identity; no stronger credibility wording without evidence. |
| Student/parent pages: “How should we decide?” | Existing audience guidance and CTA paths are useful. | Preserve them and link from relevant detail/intent pages. New intent pages compare products rather than duplicate audience advice. |
| CMS: “Can I maintain this without designing a page?” | Course editor already has description/outline, price, duration, manual/linked faculty, fit note, FAQ and SEO controls. Blog editor has rich content, related Course selector, author, dates and SEO. Branding controls finite shared copy. | Keep conventional forms and fixed templates. Related-Course selector currently includes active test-like rows; owner must approve the inventory before assignments. No Page Maker or Livewire rewrite is needed. |

Fresh desktop/mobile captures are `P/screenshots/current-{home,course,blog,catalogue,about,students,parents,faq,contact,cms-course,cms-blog,cms-branding,cms-seo}-{1440,390}.png`; `-first.png` versions preserve the first viewport. CMS interaction in this mirror is limited: form submission is blocked, analytics POST is refused, and dynamic Flux/Livewire asset endpoints are unavailable. These mirror diagnostics are not new application defects. Retained E evidence supplies the previously exercised menu focus/Escape, Student/Parent tabs and real Course-to-inquiry path. No fresh CMS save or native defect reproduction was performed.

At 390px the mirror measured a small CMS Blog overflow (393px document width) and Branding overflow (414px). Record these for a later live-CMS responsive check; the mirror lacks dynamic shell endpoints, so cause and live-runtime parity are not established. Public captures did not show page-wide overflow. This does not expand the five publishing correction scopes.

## Actual designs and reasons for the changes

All previews use the existing logo, `#050C1C` navy, `#C5A059` gold, `#A6803B` accent, Outfit headings, Inter body, rounded bordered cards and gold actions. They are manually authored static review artifacts outside Laravel source. Online font loading has an Arial fallback. Review annotations, record IDs and approval warnings are reviewer aids, not accepted public copy.

| Preview | Desktop / mobile evidence | Major change and exact reason |
|---|---|---|
| [Course #10](<C:/Users/acer/.codex/visualizations/2026/10/27/01a17ce7-33cf-72c1-a844-12492f18f397/ge1-design-review/course-10.html>) | `P/screenshots/proposed-course-10-{1440,390}.png` | **C1:** concise local answer and one fee/duration/batch group in the hero reduce hunting. Short breadcrumb avoids repeating a long name. A compact navy hero omits the tall decorative image, which adds no decision fact; meaningful approved imagery remains optional below. The existing name remains the product identity. |
| Course starting point / parent disclosure | Same files; compare matching `current-course-*`, not only the retained IELTS example | **C2:** description supplies actual fit; a native disclosure preserves parent usefulness without a second fact grid or generic four-card confirmation wall. One shared grid prevents factual drift. |
| Course outline / FAQs | Same files | **C3:** compact semantic numbered topics replace oversized repetitive learning-area cards. Related active FAQs stay attached to the same Course; the certificate claim is flagged for approval rather than displayed as established fact. |
| Course faculty / proof | Same files | **C4:** stored instructor is visibly identified as awaiting current assignment approval. An annotated optional proof location demonstrates the hide-when-empty rule. No invented portrait, project, rating or testimonial fills it. |
| Course conversion | Same files and `P/inquiry.html` | **C5:** hero and final actions retain Course context. Mobile follow-up action appears after the hero leaves view and hides near the footer, reducing competing buttons; keyboard order is unchanged. It needs implementation testing before adoption. |
| [Blog #3](<C:/Users/acer/.codex/visualizations/2026/10/27/01a17ce7-33cf-72c1-a844-12492f18f397/ge1-design-review/blog-3.html>) | `P/screenshots/proposed-blog-3-{1440,390}.png` | **B1:** existing complete introductory paragraph precedes the illustration. It gives a useful answer on mobile, preserves the subject and avoids promoting a truncated AEO value. The same paragraph is removed from its old body position. |
| Blog decision support | Same files | **B2:** comparison link is topical; broad advice may still use undecided inquiry. Preserve structured body, truthful original publication date, relevant images, source links and recent-guide fallback. Never invent “reviewed by” names/dates. |
| Blog ↔ Course | Same files | **B3:** proposed editorial Course selections make the next step explicit and support inverse Helpful Guides. Existing pivot is sufficient; the snapshot has zero selections, so these are proposals, not current output. |
| [Computer landing](<C:/Users/acer/.codex/visualizations/2026/10/27/01a17ce7-33cf-72c1-a844-12492f18f397/ge1-design-review/landing-computer.html>) | `P/screenshots/proposed-landing-computer-{1440,390}.png` | **L1:** answer the intent with a short comparison rather than a new product. **L2:** two task-oriented cards expose real Course names/fees/durations early. **L3:** one class-confirmation/local visit block avoids invented schedules and repeated generic sections. |
| [Korean landing](<C:/Users/acer/.codex/visualizations/2026/10/27/01a17ce7-33cf-72c1-a844-12492f18f397/ge1-design-review/landing-korean.html>) / [Japanese landing](<C:/Users/acer/.codex/visualizations/2026/10/27/01a17ce7-33cf-72c1-a844-12492f18f397/ge1-design-review/landing-japanese.html>) | `P/screenshots/proposed-landing-{korean,japanese}-{1440,390}.png` | Reuse exactly the same template. Explain beginner versus exam/progression choices instead of implying interchangeable levels. Keep Golden Eye classes distinct from Brilliant processing. |

### Course design contract

Order: product H1 → concise local answer → fee/duration/current-batch confirmation → contextual help/WhatsApp → starting point with parent disclosure → real outline → relevant FAQs → conditional verified faculty/proof/helpful guides → final help action. Desktop has a secondary decision sidebar; mobile stacks the main content before optional support. Essential content remains server-rendered; no new tab state is required to discover the fee or curriculum.

The primary example is **Course #10**, Advanced Diploma in Computer Science: stored Rs. 14,000 / 3 Months; its actual description covers documents, spreadsheets, presentations, databases, email and everyday workflows. These values are locally verified storage, **not current owner-approved commercial facts**. No new outcomes/prerequisites/mode are invented. Faculty manual value Sanju Khanal is flagged; there is no Teacher FK on #10. “Diploma” in a product name does not establish accreditation.

Additional working detail variants are `course-{11,6,5,3,4}.html`. Their outline/description/FAQ membership comes from the same snapshot. Certificate FAQ #10 is replaced only within prototypes by an approval notice. The real record remains unchanged. Project/certificate/proof sections hide in an eventual public implementation until approved facts exist.

### Blog design contract

Order: Home / Guides breadcrumb → category → one H1 → meaningful author/publication row → visible complete answer → supporting image → sanitized H2/H3 body → factual references as needed → relevant Course cards → useful next guide or undecided help. Keep text about 65–75 characters wide on desktop; mobile uses 16px body text and 44–48px primary interaction targets.

The examples use actual **Blog #3**, plus **#5** Korean checklist and **#6** JLPT N5 plan. Existing introductions are preserved, not factually rewritten. Current AEO values are 240-character cuts and some end mid-word. Their promotion to visible copy requires editorial repair. A Blog body H1 can reproduce duplicate H1s, but the actual eight current articles do not contain body H1s. Blank-author fallback is a capability defect, not a claim that these eight academy-authored articles show Admin.

Prototype body links are adapted to working local Course, comparison and inquiry destinations to demonstrate the proposed journey. Original stored article HTML remains unchanged. This is intentional prototype navigation, not a claim of automatic editorial-link repair in Laravel.

### Three candidate intent examples, one template

| Intent | Course identities selected in the prototype | Real choice / constraints |
|---|---|---|
| Computer / office in Pokhara | #10 `advanced-computer-diploma`; #11 `corporate-office-package` | Broader computer tasks versus office workflows. Do not invent a separate “Basic Computer” product from audience copy. |
| Korean in Pokhara | #6 `basic-korean-course`; #5 `professional-korean-eps` | Beginner foundation versus EPS-TOPIK preparation; no job, placement or examination guarantee. |
| Japanese in Pokhara | #3 `jlpt-n5-elite`; #4 `jlpt-n4` | N5 foundation versus continuing N4. Existing #4 description asks for N5 first and academy confirmation of equivalent study. |

These are neither a demand ranking nor authorization to publish. Owner approves actual availability and launch shortlist. Each prototype reads its selected Course facts during generation. A future public template must query current authoritative Course presentations on every rendered/cached version; static preview files are not the data architecture.

The four fixed audience pages cannot currently author these arbitrary comparison routes. If distinct pages are approved, propose one finite landing record/template: title, stable slug, concise intent answer, choice guidance, draft/active state, ordered Course IDs and optional active FAQ IDs, with existing metadata overrides and authenticated noindex preview. No fee, duration, faculty, capacity, copied product image or free-form layout field belongs on that record. Shared Branding supplies contact/location. No template selector or Page Maker. Exact schema/route implementation needs a separately authorized brief.

## Main transitions and inquiry context

```mermaid
flowchart LR
    I[Intent comparison] --> C[One real Course]
    I --> B[Useful guide]
    B --> C
    C --> B
    C --> Q[Course Help with selected Course]
    I --> U[Help choosing: undecided Course]
    B --> U
    Q --> V[Office discussion and visit]
    U --> V
```

Clicking a specific Course chooses its current slug. The existing public contract carries `course`, `selected_course`, `source_page`, `source_section`, `audience_type` where relevant, and `inquiry_intent=course_guidance`. General landing help keeps Course undecided; preserve the intent via the existing `landing_page`/specific `source_page` and optional valid `help_topic` rather than pretending a Course has been selected. The preview’s extra `intent` and `channel` query values are demonstration labels, **not existing persisted inquiry fields**. WhatsApp links in the previews demonstrate the handoff; they send nothing. Future WhatsApp messages must use the current approved destination and same selected-Course context.

## Dynamic SEO / AEO / GEO design contract

This table specifies **target behavior**, distinguishing existing mechanisms from proposed visible-answer/landing work. Staff edit facts and meaningful optional overrides; URLs, eligibility and schema remain generated. Current limits remain until the separate metadata decision: Course title 70 / description 500 / AEO 500; Blog title 70 / description 160 / AEO 300. The SEO tag is not a substitute for visible content.

| Concern | Course detail | Blog detail | Constrained intent landing, if approved |
|---|---|---|---|
| Title source | Existing `meta_title` else `name`; shared brand suffix only once | Existing `meta_title` else `title`; one shared brand suffix | Landing metadata override else distinct intent title + brand; never copy a Course title to imply one product |
| Description source | Optional existing description override; otherwise complete local answer/description excerpt, stripped and whitespace-normalized | Optional existing override; otherwise complete local introduction; avoid mid-word cuts | Override else approved concise intent answer; no mirrored fee/instructor sentences |
| Slug / canonical | Course owns current slug and existing model history; named route + `CanonicalUrl` configured origin | Blog owns current slug/history; title edits alone need not change URLs | Landing owns unique stable slug in a deliberately scoped route namespace; self-canonical for distinct useful content. Own rename compatibility policy required; do not silently attach frozen history machinery |
| Publication / index eligibility | Existing public scope: active, usable slug, eligible Category/presentation. Add editorial approval checklist, not a new automated factual guarantee | Existing published + due date + usable slug/presentation; draft/future private. Existing semantic capability gaps corrected separately | Draft default; explicit Admin approval; meaningful intent/answer and at least one eligible selected real Course. Preview authenticated/noindex. No empty or unapproved indexable shell |
| Sitemap | Existing public Course URL, never historical slug or preview | Existing due public Blog URL; scheduled boundary respected | Add only current eligible landing URL after approval; exclude drafts, empty/hidden pages and historic URLs; lastmod tracks its own editorial change and material selected-product changes |
| Structured data | Existing Course + BreadcrumbList and shared EducationalOrganization graph. Use same visible name/answer/image/provider; no guessed Offer, CourseInstance, rating or accreditation | Existing BlogPosting + BreadcrumbList; author fallback and headline/image/dates agree with visible article | WebPage/CollectionPage + BreadcrumbList and factual ItemList of visible Course links. Reuse academy entity. Two compared products do not justify a three-course search-feature claim |
| Visible answer | Existing meaningful `aeo_summary` after editorial approval, else complete description sentence. Show once; omit if meaningless | Existing meaningful summary else complete first paragraph. Show once before image; do not duplicate intro below | Approved local comparison answer; choice notes clarify genuinely different records |
| Headings | One product H1; H2 fit/outline/FAQs/next step; H3 only real subtopics | One title H1; sanitized body H1 demoted in article-specific rendering; preserve H2/H3 relationships | One intent H1; H2 comparison/decision guidance/questions; Course card titles H3 |
| Contextual links | Current Category comparison, selected public FAQs, eligible Helpful Guides; relevant parent guidance | Descriptive body anchors + selected Related Courses; topical next guide or current recent-public fallback | Current selected Course routes, relevant guide and parent path; no arbitrary link quota or auto-keyword linking |
| Images / alt | Existing checked primary asset/image adapter; decorative backgrounds stay decorative. Meaningful images need true descriptions; name fallback is not proof of alt quality | Keep primary adapter; actual illustration is decorative in this prototype. Meaningful body images need editorial alt, safe captions/credit if necessary | Reuse selected Course images through their adapters if useful; never duplicate image ownership for decoration. Hide unsupported facility/proof images |
| Course / Blog relationships | Existing inverse `blog_course`, up to current supported public limit; no new Course-side selector needed | Existing Blog-side selected Course IDs; no inference from text Category | Ordered selection references real Course IDs; optional guide references use public Blog identities, not copied article/product data |
| Social preview | Generated branded title/description + current checked Course image / existing fallback, consistent with visible product | Existing article OG type, branded title/description + current checked image/fallback | Intent title/answer + shared admitted brand or selected Course image with intentional editorial choice; no image upload family needed for pilot |
| CTA / inquiry | Current selected Course slug and section; invalid/hidden selection must fail safely or prompt reselection | Explicit product card selects Course; broad article guidance remains undecided with article source | Comparison → selected Course; general help undecided with intent landing source; no new lead workflow or guaranteed seat |
| Update / cache | Existing current model presentation; Course mutations invalidate dependent home/list/sitemap. Extend dependency to related landing comparisons, never cache copied stale facts | Existing date-aware public scope/cache rules and relation refresh; changing answer updates visible/head together | Resolve only eligible authoritative targets; cache key/dependencies include landing revision, Course changes and shared Branding. Invalidate after durable commit; no Redis/tag requirement |
| Draft / inactive targets | Existing current and historic detail 404; generated cards disappear. Literal body links need editorial review | Draft/future articles stay out of lists/sitemap and Course guides; public preview protection preserved | Hide inactive selected targets immediately; if none remain, public 404 and sitemap removal rather than an empty 200. Admin preview explains missing selections |
| Rename / delete safety | Keep direct-to-latest existing history and query behavior; deleted/unpublished 404, no homepage substitution. See PG-05 for editorial links/Category filters | Same model-history guarantees; update literal anchors deliberately, do not regex-rewrite entire content | Current links follow selected IDs; historic landing URL redirects only to current eligible successor. Deleted/draft successor never exposed; explicit collisions/query policy tested |

Current Course FAQs do not emit FAQPage schema; no new FAQ markup is required for this design. Geography means approved name/address/coordinates/hours and local usefulness. Generative-search visibility means helpful crawlable answers and credible evidence; they are distinct concerns. Google describes ordinary SEO foundations for its AI features, with no special AI markup requirement; inclusion is not promised. [Google AI features](https://developers.google.com/search/docs/appearance/ai-features). Structured data must describe visible factual content and does not guarantee a search display. [Google structured-data policies](https://developers.google.com/search/docs/appearance/structured-data/sd-policies). Course-list search eligibility has its own requirements; these two-product prototypes do not claim that display. [Google Course list](https://developers.google.com/search/docs/appearance/structured-data/course).

## Minimum controls and review outcome

Existing controls suffice for product names/fees/duration/description/outline, manual or exact linked faculty, fit note, selected FAQs, Blog relationships/content/author/date, per-record metadata/AEO, shared identity/contact and audience content. Do not add Course level/mode/prerequisite/outcome/certificate/alt columns until approved pilot copy demonstrates a recurring fact that cannot safely live in existing content. Any later field needs request → writer allowlist → immutable payload → presentation → public/schema/cache coverage.

Code gaps are the five separately specified publishing seams and, only after design/intent approval, one constrained landing type. Broader batches, proof, homepage, attribution, GBP and full accessibility/performance remain their roadmap phases. Owner approves products, current facts, consent, certificate terms, map/hours and Brilliant handoff using the companion packet.

Artifact checks cover fifteen HTML preview/review files at 1440×1000 and 390×844 (**30 views**): one H1 each, no page-wide overflow and no broken loaded images. Browser metrics are `P/prototype-browser-results.json`. All **530** local link/asset occurrences resolve, including fragments; **64** inquiry links contain consistent required Course/source context. Matching Blog #3 at 390px moves the complete answer start from **882px to 367px** below the document top, including reviewer annotations/header. This measures information access, not ranking or conversion uplift. The mobile Course CTA was verified hidden at hero/footer and visible between them; the selected Course/source/section reached the inquiry demonstration.

`P/artifact-check-results.json` checks **806 protected paths**, including all 722 tracked paths, `.env`, ordinary database, historical reports and canonical roadmap: no changes. The disposable read-only render database also remains byte-identical to its retained source. A first prototype scroll check raced smooth scrolling; its diagnostic is retained in `browser-interactions-initial.log`, and the final check uses instantaneous positioning before measurement. These are static-prototype checks, not application regression, full accessibility, production, ranking or AI-citation qualification. No full-suite/native rerun was justified. All eight opt-ins remain OFF and release containment ON. Stop at design-review handoff.
