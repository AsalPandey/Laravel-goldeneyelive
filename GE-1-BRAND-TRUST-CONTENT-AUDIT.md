# Golden Eye Academy — GE-1 Brand, Trust and Content Audit

27 October 2026, Asia/Katmandu. Discovery and planning only; no public copy or CMS record changed.

## 1. Executive assessment and governing scope

**The current frontend already communicates a recognizable Pokhara academy and a clear Course Help action. GE-1 should strengthen factual confidence and course-selection clarity while preserving that design foundation.** The largest observed risks are local test-like catalogue rows, unverified faculty/proof/certificate claims, absent Course–Blog assignments and repeated generic guidance where a learner needs a specific answer.

The complete owner-supplied master roadmap at `C:/xampp/htdocs/antigravity projects/GoldenEye_Master_Vision_Roadmap_Handover_2026-10-15.md` defines GE-1 as Brand / Positioning / Trust: who the academy is, what it teaches, whom it serves, why it is credible, how it differs from Brilliant, and why to contact or visit. Its older technical status does not override the October 27 accepted freeze at `7f87e5cdb2cac6d862f67fbfddd7a395df4c2152`.

GE-1 does not authorize the full GE-5 homepage redesign, GE-3 batch system, GE-4 proof system, GE-12 GBP work or GE-2 implementation. It supplies the positioning/content decisions those phases need. The status labels defined in the Architecture Audit apply to every recommendation here.

Evidence **E** means `storage/app/ge1-audit-20261027/`. The public-content snapshot was obtained with a read-only database connection. Browser review used a disposable import of those actual local rows, the accepted frontend assets and default flags. Screenshots/DOM observations are fresh; this is not a review of a newly invented demo design. Production content, customer identity/consent and live external-service delivery were not independently established.

## 2. What the current site gets right

| Strength | Evidence | Classification / preservation decision |
|---|---|---|
| Clear academy name/location | Navbar/logo, homepage, About, footer; shared `StructuredData::siteName`; Srijana Chowk/Pokhara text | **Existing and working.** Preserve Golden Eye Academy as primary identity and the local context |
| Coherent visual identity | Fresh desktop/mobile screenshots: dark navy, gold actions, Outfit/Inter, existing photography and structured cards | **Existing and working.** Refine hierarchy and density; no evidence supports discarding the brand system |
| Obvious next action | Header/hero/final Course Help, WhatsApp, Course detail contextual links | **Existing and working.** Keep one primary action and a useful alternative at each decision point |
| Course comparison facts | Course hero/quick facts/outline, fee/duration, catalogue and filters | **Existing and working.** Keep factual comparisons close to course choice |
| Parent consideration | Parent audience page and functioning Course Parent View | **Existing and working.** Retain shared factual authority; avoid separate conflicting parent copy |
| Realistic uncertainty | Current batch/seat/instructor confirmation wording; no native seat-inventory claim | **Existing and working.** Keep truthful fallback until GE-3 data is maintained |
| Golden Eye/Brilliant boundary | Current study-abroad page expressly separates preparation classes from broader consulting | **Existing and working.** Reuse this distinction; do not convert Academy CTAs into implicit processing offers |
| No invented external-review panel when empty | GBP URL and review screenshot empty; evidence-conditioned panel hidden | **Existing and working.** Do not fill the gap with generated ratings or fake reviews |
| Mobile navigation/form foundations | At 390×844, no page-wide overflow in inspected captures; mobile menu opens, Escape from menu content closes and returns focus; Course context reaches inquiry | **Existing and working** at representative Chromium scope, not full accessibility certification |

Useful retained design evidence: `E/home-desktop.png`, `home-mobile-390.png`, `course-desktop.png`, `course-parent-view-desktop.png`, `course-mobile-390.png`, `blog-mobile-390.png`, `about-desktop.png` and `browser-observations.json`.

## 3. Brand ownership and approved positioning direction

The canonical roadmap assigns language, applicable IELTS/test preparation, tuition/academic support, computer/IT classes and local learning products to Golden Eye Academy. Applicable study-abroad processing belongs with Brilliant. Do not describe the academy as merely a generic training centre, nor imply that a preparation class includes applications, admissions, visa handling, placements or guaranteed scores.

Proposed reusable positioning, derived from current verified scope rather than an invented service:

> Golden Eye Academy offers practical courses and classes in Pokhara. Compare the learning focus, fee and duration, then ask the academy about the current class that suits your starting point.

This is a **planning draft**, not published approved copy. Use the owner-confirmed establishment wording selectively. A class page should lead with the actual class; a consultancy boundary should appear when the visitor's intent could cross that boundary. Avoid repeatedly inserting Brilliant into unrelated Course, homepage or Blog copy.

The current study-abroad page has an effective explanation but no independently verified Brilliant destination/contact handoff was supplied. **Requires owner content verification:** confirm the precise referral wording, destination and responsibility before adding a link or billing/service statement. Current Academy Course Help remains for class questions.

Historical documents contain obsolete language and role assumptions. `BRAND_MANUAL.md` uses “GoldenEye” and older career-roadmap hooks; `PHASE_6_CONTENT_HANDOVER.md` contains content observations later superseded by current baseline copy; `PHASE_5R_6R_CONTENT_BASELINE.md` describes broader Staff editing than current routes permit. Use actual current code/data and the master roadmap. Do not reintroduce older claims merely because they remain in a handover.

## 4. Actual content census and factual confidence

| Observed local content | Actual state | Consequence |
|---|---|---|
| Courses | 24 total, 23 active. Thirteen established catalogue identities plus 11 “Adversarial Course 1790950610…” rows; ten of those 11 active | **Existing but defective local content condition.** They render public detail pages and enter discovery/sitemap. They are not evidence of real products or proof of production contamination. No rows were changed |
| Categories | Six active records; five populated public categories and “Empty Upcoming Category” with no visible Courses | Empty Category correctly excluded from generated category navigation. Test-like Category still needs owner review before a content export |
| Blogs | Eight published guides; all have academy author text; all have substantive H2 sections | Useful existing content. Four meta titles exceed the current max-70 edit rule; several AEO values end mid-word |
| Course–Blog associations | Zero pivot rows | Related Courses and inverse Helpful Guides have no selections despite useful body links. This is an editorial assignment gap, not missing relationship code |
| Course FAQs | 69 memberships across the snapshot; 24 FAQ records | Existing reusable FAQ mechanism; Course output can help answer real concerns without inventing a new FAQ system |
| Faculty | Seven active profiles. Among the thirteen established Course identities, five have a Teacher FK and eight rely on manual instructor strings | No evidence authorizes guessing the missing matches. IELTS/PTE show Saroj Giri while active faculty includes Aakash Subedi; computer/English/web/Chinese manual names also need current owner confirmation |
| Testimonials | Seven active; four linked to actual Course IDs, three unlinked | Course pages condition on the relation, but homepage can show unlinked feedback as “Academy experience.” A linked Course ID is not consent or independently verified attendance |
| Notices/campaign | Three Notice records: one active bar, two inactive popups/standard notices. Separate global campaign popup active | A popup and notice are independent controls. Do not assume one switch governs all interruptions |
| External review evidence | GBP URL, screenshot and proof note empty | No verified review profile or review evidence established by this snapshot |
| Metrics | Four statistic value/label pairs empty | Preserve absence; do not restore historical 15+, 5,000+ or response-time claims without evidence |

The read-only export/hash and fresh crawl are in E. Seeders and baseline classes are not a backup of later staff edits and were not run against the real database. The roadmap's German, tuition/Class 11–12 and Study in Nepal priorities do not prove that those products are currently offered. No German Course or corresponding verified offer was found; academic-support service-pillar text alone does not establish a complete Class 11–12 product.

### Claim register

| Claim/entity | Origin/control | Confidence and action |
|---|---|---|
| “Established in Pokhara since 2008” | `GoldenEyeContentBaseline`, settings, current About/footer; retained `PHASE_5R_6R_CONTENT_BASELINE.md` explicitly records owner confirmation | **Existing and working** as an owner-confirmed fact in project evidence. Documentary registration/history proof was not separately supplied; do not manufacture a founding certificate |
| Name/address/phone/email | CMS name/address/phone; official email from `config/goldeneye.php`; shared structured data | Consistent in inspected outputs: Golden Eye Academy, Srijana Chowk, Pokhara, Nepal; 061-572599; contact@goldeneye.edu.np. **Requires owner content verification** for current real-world accuracy and external listings |
| Opening hours | CMS “Sun-Fri: 7:00 AM - 6:00 PM” | Stored value is not independent verification. Confirm before promising a visit window |
| Coordinates | CMS 28.2126 / 83.9786 | Fields render to metadata/schema; academy entrance/map accuracy **cannot be concluded** from local code |
| Actual fees/durations | Course string fields; thirteen established product records | Displayed values are CMS-controlled. Confirm current scope, fee inclusions and duration before campaign launch; no new price, discount or batch was invented |
| Faculty roles/credentials/current teaching assignment | Teacher bio/designation/photo; Course FK or manual instructor | **Requires owner content verification.** Profile existence does not verify qualification, availability or current class responsibility |
| Course-completion certificate for every course | Current FAQ 10, parent content, two guide passages; `GoldenEyeContentBaseline::faqs` and `GoldenEyeArticleBaseline` | Already present in source/content, but no certificate specimen, issuing terms or explicit current owner evidence supplied for this audit. **Requires owner content verification**; do not label false, accredited or externally recognized from code alone |
| Testimonial identity, quotation and image permission | Active Testimonial rows and photo/initial avatar | **Requires owner content verification.** Verify exact wording, consent, course match and evidence before representing as proof |
| “Verified course:” on homepage feedback | Hardcoded label when `course_id`/relationship exists in `site/index.blade.php` | **Partially implemented trust semantics.** This only establishes a database link. Prefer a neutral course label unless a real verification process supports “verified” |
| Classroom/building/faculty images | Existing public assets and CMS image selection; About hardcodes “Golden Eye Academy Building” alt | **Requires owner content verification** of subject, recency and permission. A plausible image is not documentary evidence. Generic illustrations should not be called real class proof |
| Licences, external accreditation, partnerships, guaranteed score/job/visa outcomes | No supplied substantiating evidence | **Cannot be concluded from available evidence.** Do not add claims, stars, result counts, logos or promises |
| Privacy/terms completeness | Current CMS contains brief privacy and enrollment paragraphs, replacing longer template fallbacks | **Requires owner content verification** and appropriate policy review against actual operations. This audit does not provide a legal compliance verdict |

## 5. Public-page review and user journey

| Surface | What a student/parent receives now | Evidence-based improvement and classification |
|---|---|---|
| Homepage | Strong academy/location hero, Course Help + Course Details, audience paths, four displayed Courses, categories, trust/faculty/testimonial/parent/FAQ/final sections | **Existing and working** foundation. **Planned GE-5:** make it a shorter decision surface. GE-1 should approve factual positioning and proof labels first, not rebuild the page |
| First-visit popup | Active global campaign covers the hero with another general Course Help invitation | `home-popup-desktop.png` confirms interruption. **Partially implemented UX:** review trigger/purpose and dismissal persistence; roadmap GE-5 explicitly says not to repeatedly reopen after dismissal. It was dismissible; repeated reopening was not established as a defect |
| Course discovery | Search, Category filters, featured ordering, nine-per-page lists; category counts respond to active data | **Existing and working** mechanics. **Requires owner verification:** remove test-like products only through an approved content action; avoid a learner seeing fake offer names |
| Catalogue | Service support areas, categories and all visible Course cards with current facts | Useful comparison surface. **Partially implemented hierarchy:** seven generic support pillars precede products and the contaminated local catalogue is long. Prefer direct course comparison before broad support copy in a later reviewed design |
| Course detail | Specific name, summary, fee/duration, generic fit guidance, local contacts, Student/Parent tabs, outline, fee block, optional faculty/proof/FAQs and final action | **Existing and working** core. **Missing and required for GE-2 quality:** explicit short answer, verified audience/prerequisites/level/mode and certificate wording where meaningful. Consolidate repeated generic confirmation content without removing truthful uncertainty |
| Course faculty | Manual instructor shown even when no profile relation; active FK adds profile | **Partially implemented.** Preserve honest manual fallback; do not assign a convenient similar name. Have the owner approve the exact faculty list/roles |
| Course proof | A course-linked active testimonial can show; external-review panel requires URL/image | **Existing and working** conditional display. **Planned GE-4:** verified proof selection/reuse and provenance; do not fill every Course with unrelated quotes |
| Blog index/article | Eight useful guides with topical headings, illustrations, dates, academy byline, literal contextual links and recent articles | **Existing and working** editorial base. **Partially implemented:** no Related Courses selections, no review/source metadata, generic sidebar inquiry, truncated AEO summaries and four over-limit titles |
| Mobile Blog | Long uppercase title repeated in breadcrumb, a branded Blog label and large image before body | `blog-mobile-390.png` shows the first 844px largely consumed by header/image. **Missing and required design refinement:** shorten display breadcrumb, reduce repeated header space and place a concise answer near the article start |
| About | Academy history/purpose, four factual feature cards, location imagery and seven faculty cards | **Existing and working** base. **Requires owner verification:** history evidence, real facility identification, biographies/photos. Replace generic credibility with approved specifics, not louder superlatives |
| Student/parent audience pages | Explain decision factors and guide toward Course Help/details; parent page discusses realistic expectations | **Existing and working.** Keep paths concise and connect actual relevant products; do not infer individualized suitability from a webpage |
| Study-abroad preparation | Golden Eye classes clearly distinguished from Brilliant consulting | **Existing and working** brand boundary. **Requires owner verification:** approved handoff destination and service responsibility where a referral is added |
| Computer/job skills | Describes practical learning and comparison, avoids guaranteed placement | **Existing and working.** Align named beginner/office/web paths to real current products; the text “Basic Computer Skills” is not itself a separate product record |
| FAQ | Active questions, course/batch/fee/certificate guidance and working footer anchors | **Existing and working.** Review changing facts and universal certificate claim; retain concise answers, no rich-result promise |
| Contact/visit | Public business contacts, map integration and contact form | **Existing and working** locally. **Requires owner verification:** correct pin/hours and operational response. A reliable Directions/visit option belongs in the conversion hierarchy, with GE-7/GE-12 measurement later |
| Course Help | Three required initial details, optional expansion, privacy link; selected Course preserved from detail CTA | **Existing and working** low-friction flow. Keep it distinct from a guaranteed enrollment/admission and avoid enlarging the first form unnecessarily |
| Footer/policies | Consistent shared contact/navigation/FAQ links/newsletter; brief CMS policy copy | **Existing and working** links. Policy truth and completeness remain an owner review item; do not treat template text as a compliance certificate |

Browser captures show no page-wide horizontal overflow or broken loaded images in the inspected states. The mobile homepage was approximately 11,211 CSS pixels tall and Course detail 8,713; length alone is not a defect, but repetition increases the amount of scanning required. Many compact labels/byline controls use small text. Test readability/tap targets with representative parents/students; do not claim full WCAG compliance from these captures.

A narrow navigation check initially pressed Escape on the toggle itself, outside the menu's keydown listener. The supported menu-content Escape path was subsequently exercised and closed with focus return. This is retained as an observation, not a fabricated navigation failure.

## 6. Content and trust recommendations in priority order

Priority expresses student/parent value, admissions impact, search impact, maintenance burden and implementation risk. It does not authorize changes.

| Priority / action | Classification | Value / admissions / search | Maintenance and risk |
|---|---|---|---|
| 1. Approve a current product inventory; quarantine test-like local rows in a separately authorized content step | **Requires owner content verification**; defective local presentation confirmed | Very high / high / high: users and crawlers should see real courses | Low ongoing burden; medium content risk because real/protected records must not be guessed or removed during audit |
| 2. Approve one Golden Eye/Brilliant positioning statement, contact/NAP block and service handoff | **Existing and working** foundation with verification gaps | Very high / high / high | Low burden; low implementation risk after owner wording |
| 3. Verify faculty, certificate terms, feedback consent and image provenance; revise “verified” labels only with evidence | **Requires owner content verification** | Very high / high / medium-high | Editorial effort, low backend complexity; do not invent a new proof database before GE-4 needs it |
| 4. Make each Course answer fit, learning focus, fee/duration and next step concisely | **Partially implemented**, proposed GE-2 refinement | High / high / high | Reuse fields/templates first; limited new fields only for facts that cannot be represented safely |
| 5. Assign the most relevant existing Course–Blog relationships and improve first-answer/byline/source quality | **Partially implemented** | High / medium-high / high | Low editorial burden; no new relation required |
| 6. Simplify mobile article header and repeated Course confirmation sections; review popup timing | **Partially implemented**; later full homepage work GE-5 | High / high / medium | Low-medium presentation risk; retain CTA context/accessibility regressions |
| 7. Qualify current batches and proof at their intended phases | **Planned for GE-3/GE-4** | High / high / high | Do not claim live timing/seats before staff maintenance is defined |
| 8. Optimize image delivery and measure real mobile performance | **Planned for GE-13**, with GE-2 fundamentals | High / medium-high / medium-high | Current logo 1,210,710 bytes and hero 1,115,461 bytes justify review. Preserve real originals; derive optimized outputs in an authorized change |

No content recommendation here depends on adding a generic visual builder, redesigning accepted native transaction ownership, moving to a VPS or buying an SEO module.

## 7. GE-1 content approval packet and design readiness

The owner/content lead should provide or approve: current course list and applicable offer scope; fees/durations and inclusions; exact instructors/roles/photos; certificate issuing statement and sample/conditions; testimonial wording/consent/course links; real classroom/facility image identities and permission; phone/address/map/hours; Brilliant handoff; and any claims about outcomes, registrations or partnerships. These are **Requires owner content verification**, not missing code inferred from the absence of evidence.

A practical record can initially use existing draft/inactive controls and an editorial approval checklist. New fields should be justified by a real recurring staff task. The current Staff-role permissions are proposal/preview oriented; approval/publishing remains Admin, and real activation still needs release qualification. GE-14 should align the eventual operational handover with the actual chosen permissions.

**GE-1 has enough evidence to proceed to frontend design review.** The canonical vision, actual architecture, representative desktop/mobile experience and concrete content gaps are now known. That is not factual approval of every CMS statement, acceptance of GE-2 implementation or production authorization. The design plan should use verified content and explicit safe fallbacks while the owner resolves the remaining claim register.
