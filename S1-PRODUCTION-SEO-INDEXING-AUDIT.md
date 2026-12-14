# S1 | Production SEO and indexing audit

Golden Eye Academy · 14 December 2026 · [Live site](https://goldeneye.edu.np/) · [URL evidence](S1-URL-INDEXABILITY-INVENTORY.csv) · [Traffic analysis](S1-TRAFFIC-DECLINE-ROOT-CAUSE-ANALYSIS.md) · [Local release priorities](S1-PRIORITIZED-SEO-FIXES.md)

**Six of twelve commercial courses are absent from the indexed examples and confirmed outside Google in URL Inspection.** Each currently serves useful HTML with a 200, a self-canonical and no indexing prohibition to the audit client. Prioritize IELTS and Japanese, preserve the indexed Korean page, give students direct routes to courses and protect inquiry saves through the database upgrade. The owner's 22% observation cannot be attributed to these exclusions.

## Evidence boundary

| Layer | Verified state | How to use it |
|---|---|---|
| Old live site | Hostinger showed a completed `main` deployment on 30 September at 16:40, source `f4155710`. [GitHub main](https://github.com/AsalPandey/Laravel-goldeneyelive/commit/f415571068eab9b97448707798310291eff2c0ef) and the local remote-tracking ref agreed on `f415571068eab9b97448707798310291eff2c0ef`. | Production behavior below comes from public responses and the owner's reports. Deployment metadata identifies the reference revision without proving every server file matches it. |
| Newer local application | `codex/phase-iv-media-vault-h` at `7f87e5cdb2cac6d862f67fbfddd7a395df4c2152`, 114 commits ahead of main and zero behind. This is the locally accepted GE-0 checkpoint. | Target for later work. Eleven tracked files were already modified, including a separate notice change and tests. Untracked files included discovery code, tests, reports and artwork. No final release candidate exists in this audit. |
| Old production data | Owner-supplied `u397605962_goldeneye2008.sql`, dump header 14 Dec 03:21, MariaDB 12.3.4. | Static comparison only. No import, queries against live data, migration, configuration or activation. No proof of compatibility with the newer application. |

The October master roadmap, `GE-0-LOCAL-ACCEPTANCE-AND-CLOSURE.md`, GE-0V predeployment assessment, GE-1 brand/trust audit, owner packet, CMS publishing audit, publishing-gap specifications and GE-1 to GE-2 plan were reviewed alongside `PHASE_7_SEO_HANDOVER.md` and `HOSTINGER_DEPLOYMENT_GUIDE.md`. Retain stable Course/Blog URLs, existing editorial roles, approved facts, intentional filter exclusions and the Golden Eye/Brilliant boundary. Local acceptance froze the foundation. The old release guide and prior local fixture findings do not certify a new deployment. No redesign or general architecture review is needed.

## 1. Existing production findings

### What Google reports

[Page indexing](https://search.google.com/search-console/index?resource_id=sc-domain%3Agoldeneye.edu.np), updated 11 December, showed **25 indexed and 82 excluded**. All 107 example URLs were matched to the inventory, including both hosts and the encoded literal template path. These are report snapshots and individual inspection results can differ.

| Google category | Count | URL-level disposition |
|---|---:|---|
| Indexed | 25 | 23 exact sitemap URLs, `/courses-all?page=2` and `https://www.goldeneye.edu.np/faq` |
| Alternative page with proper canonical | 24 | 4 www pages, 11 parameterized inquiries and 9 course filters. Consolidate hosts. The 20 utility variants now explicitly say noindex |
| Excluded by noindex | 15 | 9 inquiry URLs including bare `/join-now`, 5 filters and one old category alias now redirecting to a noindex filter. Intended |
| Not found | 11 | Two category spellings now 301, nine still 404. Separate lost aliases from intentionally unavailable pages below |
| Page with redirect | 4 | Both HTTP homepages, www `/courses` and www `/about-detail`. Redirects work, but www persists |
| Crawled, currently not indexed | 18 | 16 inquiry variants and `/courses-all?search=Web` now noindex. One article deserves review |
| Discovered, currently not indexed | 10 | Six courses plus `/catalogue`, `/faq`, `/for-students` and `/job-computer-skills`. All ten are in today's XML |
| Google chose a different canonical, duplicate report bucket | 0 | Check the FAQ inspection separately. A zero count here does not certify every host choice |

**Only 11 of the 82 exclusions are current sitemap targets.** Of those, one has a www version indexed. The [submitted sitemap](https://search.google.com/search-console/sitemaps?resource_id=sc-domain%3Agoldeneye.edu.np) was submitted 14 September, read 8 December, successful with 34 pages and zero videos. The live XML contains 13 general/audience pages, 12 courses and nine articles. No missing active course or published article relative to dump slugs. Do not submit the utility variants.

### Stored URL Inspection on 14 December

- IELTS, JLPT N5 and apex FAQ returned “URL is unknown to Google”, no detected referring sitemap or page and no crawl date. Page indexing lists them as discovered. Preserve both observations. Their URLs appear verbatim in the current successful sitemap.
- JLPT N4, Basic English, Basic Korean and Chinese showed discovered, sitemap present and no last crawl. Old `/courses-catagory/language-classes` appeared as a referrer. N4 also showed www course listing. Crawl Stats independently records a Chinese course HTTP 200 on 17 September. “N/A” cannot establish that no Google system ever requested the URL.
- Catalogue and job skills showed the sitemap and no detected referring page. Students showed the homepage. All three were discovered with no last crawl. The current graph does link job skills.
- `/blog/why-office-skills-still-matter-for-job-seekers` was fetched successfully by Googlebot smartphone on 9 October, crawl and indexing allowed, inspected URL selected, still excluded. PTE was indexed with the same positive checks on 24 November and one valid breadcrumb. Both inspections displayed “Temporary processing error” under Sitemaps. The successful overall submission and indexed PTE control argue against inferring a sitewide XML failure.
- Googlebot smartphone fetched www FAQ successfully on 1 December. Google selected **www** despite the declaration of the apex URL. This is a demonstrated conflict. No live-test or indexing request was sent.

### Course coverage and commercial intent

All paths in the first column follow `/courses/`. Inlinks count distinct other pages among the 34 sitemap pages plus valid listing page two. They include the orphan catalogue. Figures describe the site on the audit date. Fees, staff, schedules, results and certificates still require business confirmation.

| Slug | Google | Inlinks | Best existing destination and next decision |
|---|---|---:|---|
| `ielts-masterclass` | Unknown in inspection | 4 | IELTS classes in Pokhara. Published six weeks and Rs 7,000. Verify mocks, feedback, handbook and instructor claims. State that 7+ is a goal |
| `pte-elite-training` | Indexed | 4 | PTE Academic in Pokhara. Same listed duration and fee. Show verified computer practice and feedback differences |
| `jlpt-n5-elite` | Unknown in inspection | 5 | Use for beginner Japanese and N5. Explain starting script skills and progression |
| `jlpt-n4` | Discovered | 3 | N4 for continuing learners. Link both ways with N5 and state prerequisites |
| `professional-korean-eps` | Indexed | 5 | Primary EPS-TOPIK intent. Retain the URL, explain exam practice, fee inclusions and limits on job outcomes |
| `basic-korean-course` | Discovered | 4 | Beginner Korean. Clarify the difference from EPS preparation |
| `global-english-pro` | Indexed | 2 | Practical English for study and work. Verify speaking focus before targeting spoken English. Add Pokhara where helpful |
| `basic-english-course` | Discovered | 2 | Beginner English. Give an example of a first speaking task and progression |
| `professional-web-development` | Indexed | 3 | Laravel/web development in Pokhara. Link the portfolio guide and show a verified project |
| `advanced-computer-diploma` | Indexed | 2 | Advanced computer training. Confirm credential issuer and syllabus |
| `corporate-office-package` | Indexed | 2 | Office and basic computer skills. Show an example spreadsheet or document task |
| `chinese-language-course` | Discovered | 2 | Beginner Chinese. Verify current intake and link from the language selection path |

Keep `/courses-all` for browsing, `/catalogue` for comparison, `/job-computer-skills` for office vs diploma vs web, and `/study-abroad-guidance` for preparation vs consulting. Students and parents can select by experience and goal. Golden Eye teaches classes. The site refers broader consulting questions to Brilliant Education Pokhara. No evidence warrants a parallel city page for each product. A Japanese or Korean comparison page would need genuinely distinct multi-level selection content and sustained generic query demand beyond the existing guide and product pages. No new landing is necessary now.

Local searches found [SD Miracle Pokhara](https://pokhara.sdmiracle.com.np/test-preparation/ielts) describing materials and mock tests, [Right & Associates](https://www.rassociates.edu.np/blog/best-ielts-pte-classes-pokhara) comparing test options, [SND](https://sndnepal.com.np/) differentiating Japanese levels and [Websoft Nepal](https://www.websoftnepal.com.np/software-development-training.php) describing software training in Srijana Chowk. These are public positioning examples, not independent outcome or ranking evidence. Use verified inclusions, starting level, practice examples, total fee and how to check the next batch. The [query analysis](S1-TRAFFIC-DECLINE-ROOT-CAUSE-ANALYSIS.md) is the available demand signal. No market volume estimate was used.

### Delivery, redirects and crawling

| Test | Production observation | Consequence |
|---|---|---|
| HTTP and hosts | HTTP apex home and IELTS 301 to HTTPS apex. HTTP www 301 to HTTPS www. HTTPS www home, FAQ, about, contact, blog, courses and IELTS serve 200 at the tested content destinations. All 24 distinct internal home targets on www stayed on www. | Canonical tags alone have not unified the hosts. Use a single external redirect to the clean HTTPS apex. See [Google's canonicalization guidance](https://developers.google.com/search/docs/crawling-indexing/canonicalization). |
| Directory exposure | `/courses-all/`, `/about/` and `/courses/ielts-masterclass/` redirect to `/public/...` and return 200. Public-prefixed IELTS and `/public/index.php/courses/ielts-masterclass` self-canonicalize. `/index.php` and `/public/index.php` return homepage copies with exposed internal paths. `/public/` returns 405. | Genuine duplicate URL space. Root rewrite followed by the public trailing-slash rule is consistent with the leak. Exact server overrides remain unverified. |
| Historical routes | `/courses` and `/all-courses` → `/courses-all`, `/catelogue` → `/catalogue`, `/privacy`, `/terms` and `/about-detail` → corresponding clean pages. Tested category, catagory and category-legacy routes redirect to filters. All 22 sampled redirects ended in one hop without a loop. | Keep successful aliases. Nine GSC 404s still need decisions below. |
| Pagination | Listing shows nine regular products and page two three more, plus repeated popular cards. Page two is indexed and self-canonical. Page one parameters canonicalize to the base. Listing pages 3 and 999 and blog pages 2 and 999 return empty regular results with 200 and self-canonicals. `/about?page=2` reproduces About with its own canonical. | Soft-404 candidates and duplicate paths. Google did not report a soft-404 bucket. Random missing detail controls correctly returned 404. |
| Filters and tracking | All 86 sampled inquiry URLs and 25 filter/search combinations serve noindex, follow. Filter canonicals point to `/courses-all`. IELTS tracking parameter canonicalizes cleanly. The homepage advertises Academic Support and Events with zero courses. | Preserve exclusion and selection context. Remove the empty path from promoted choices until it has content. |
| Robots and XML | Both HTTPS robots files allow public crawling and restrict admin, dashboard and account paths. HTTP versions redirect to HTTPS. Both HTTPS XML responses matched. No X-Robots-Tag observed. No static sitemap or robots override found in the reviewed source. | No general public block. The XML route is consistent with Laravel output. Response headers cannot rule out filesystem overrides or stale content on every edge. |
| Public HTML | Core pages delivered gzip, private/no-cache and HCDN DYNAMIC. One observation per sitemap URL gave 168–374 ms to first byte, median 200 ms from this client. Five browser-header comparisons matched the raw client's core HTML fields or file bodies. Markdown Accept returned HTML. | Server timing is a point sample. It does not measure mobile paint or Googlebot treatment. |
| Browser exception | Ordinary Chrome rendered the homepage. Two separate headless mobile homepage attempts with JS off and on received HCDN 403 “Checking your browser” at initial navigation. The automated run stopped there. | Environment-dependent access risk. The trigger is unknown. Compare verified Google fetches and genuine devices before altering delivery rules. No 429, 500 or 503 appeared in the inventory. |

**Old 404 decisions.** Both `/index.html` variants are candidates for one-hop home redirects after confirming historical use. Verify old www `/courses/ielts-preparation-course`, `/courses/basic-web-development` and `/courses/advance-computer-course` against IELTS, professional web and diploma respectively. Apex variants also returned 404. Confirm equivalence for `/courses/Korean-language-course` and `/courses/advanced-english-course` before choosing beginner vs advanced pathways. The dump explicitly marks `/courses/free-course-roadmap-help` inactive. Keep it unavailable unless the business reinstates it. The literal `/{{url('sitemap.xml')}}` is malformed and should stay 404. No core link points to it. Old computer and language category misspellings in the 404 report already redirect.

[Google Crawl Stats](https://search.google.com/search-console/settings/crawl-stats?resource_id=sc-domain%3Agoldeneye.edu.np) through 12 Dec showed 1,072 requests, 29,312,162 bytes and 466 ms average response. Apex had 691, www 381, both with past problems. 89% were 200, 6% 404 and 5% 301 (rounded). Four 5xx examples affected three CSS/JS files on 5 Dec at 02:59 and a www apple icon on 23 Oct. All four later returned 200 here. A single robots-unavailable example on 19 Nov concerned `/index.html`. Ten discovery requests included one course, two articles, four utility URLs and three assets. Refresh was 99%. Page resources represented 51% by bot type and smartphone 28%. This is limited discovery evidence, not proof that filter links exhausted a crawl budget.

### Content, usability and local identity

- The 35 core documents linked to 107 distinct same-site destinations, all fetched with 200. `/catalogue` had no incoming HTML anchor even across the wider sample, despite linking to all 12 courses. Students and preparation guidance each had only the home link. None of the four audience pages linked directly to a course in main content. The exam comparison and office article linked to noindex filters. The dump has only two Blog–Course associations, both on the long Korean article. Inline body links explain other article-to-course links.
- Each sitemap page had one H1, a distinct title and description, a distinct main-text sample when compared in full, and a self-canonical. Page two repeats listing metadata. No core internal anchor used nofollow. Course pages had 512–618 whitespace-delimited main words including repeated guidance. Improve specific decisions before adding copy. Terms and privacy each contain one substantive sentence. Review them against actual operations without treating them as commercial priorities.
- JSON-LD parsed throughout. The site uses EducationalOrganization, WebSite and WebPage, Course and BreadcrumbList on details, BlogPosting on articles, FAQPage on FAQ and ItemList on listings. All 12 course breadcrumbs collapse category and listing to the same URL. The long Korean article skips H2 before its first H3 and presents “GoldenEye Admin” as a Person. Current pages did not reproduce duplicate H1s. Google Overview showed two valid and zero invalid breadcrumbs, which does not validate the whole graph.
- Across the sitemap, 170 image elements had sizing and alt attributes, including four empty testimonial alts. Check adjacent attribution before changing decorative portraits. The 42 first-party image, stylesheet, script and icon references from core pages plus inquiry, and the historical www icon, returned 200 with expected media types. The logo transferred 1,055,262 bytes and the high-priority home background 967,330. Count the background once for a normal page, excluding its separate social URL.
- Offline Chrome replay at 360 × 800 with JavaScript disabled and saved first-party CSS showed one visible H1 and no document-width overflow on all 167 successful HTML URLs. Home and IELTS inquiry links measured 336 × 47 CSS pixels. Third-party styles, real image decoding, web fonts, live interaction and consent flows were outside replay. Normal Chrome at 1536 × 639 showed the fixed WhatsApp control covering about 131 × 48 pixels of the home inquiry button. The attempted live narrow viewport stayed desktop-sized, so no live mobile pass is claimed. [Core Web Vitals](https://search.google.com/search-console/core-web-vitals?resource_id=sc-domain%3Agoldeneye.edu.np) on 13 December had insufficient field data for both devices. Manual Actions and Security Issues each reported no issues.
- [Google Maps](https://www.google.com/maps/search/Golden+Eye+Academy+Pokhara+Nepal) showed Golden Eye Academy, Coaching center, Srijana Chowk, Pokhara 33700, open Sunday–Friday 07:00–18:00 and closed Saturday. Hours and general address match [contact](https://goldeneye.edu.np/contact). Maps phone 985-6058599 matches site WhatsApp. Main site and schema phone 061-572599 is a landline. Label both after verification. The profile website leads to HTTP. The Maps pin is 28.2118125, 83.9809375. Dump and live schema give 28.2126, 83.9786, about 246 m apart. The live iframe uses a different place ID. Verify the actual entrance before changing coordinates.

## 2. Already implemented locally

- **Map destination fixed in source.** `resources/views/site/contact/contact.blade.php:202` now uses the current Maps place identifier ending `1971ef66310b97ae`. Live still uses `cf953250b7312903`. Preserve the local change and verify the pin separately.
- **Slug history exists.** Live revision `CoursesController:91` and `BlogController:21` use firstOrFail. Local `app/Http/Controllers/Site/CoursesController.php:99–126` and `BlogController.php:25–49` use `app/Services/SlugRedirectService.php` and preserve queries. The creation migration does not reconstruct pre-existing aliases.
- **Publication and media handling exist.** Local controllers check presentation availability, use managed image readers and conditionally render or expire sitemaps at content transitions. See `app/Http/Controllers/Site/SitemapController.php:18–77`, `app/Support/PublicSiteCache.php` and `app/Models/Course.php:299–316`. Legacy rows can still render without a current document. Validate actual rows before any later activation.
- **Inquiry compatibility work exists.** Local contact handling normalizes tracking context and stores null for omitted optional fields. The matching nullable migration must precede those writes. Notice controls and schema migrations also already exist.

### Seven agent-readiness changes

All seven are **in the local working tree, uncommitted, absent from the deployed revision**. The last row groups the server card and transport as one capability. The untracked `tests/Feature/AgentDiscoveryTest.php` and modified SEO tests describe intended behavior. No test execution or feature activation is implied.

| Local capability | Local evidence | Old public result |
|---|---|---|
| Content-use directive | `RobotsController.php:22` | No Content-Signal |
| Explicit Organization plus EducationalOrganization | `app/Support/StructuredData.php:188` | Academy node uses EducationalOrganization alone |
| Plain-text academy guide | `routes/web.php`, `SiteController.php:46`, untracked `resources/views/site/academy-guide.blade.php` | `/llms.txt` 404 |
| Preferred Markdown home representation | `SiteController.php:27–37` | Markdown Accept still served HTML, Vary only Accept-Encoding |
| Link discovery header | `SiteController.php:39–43` | No Link header on home |
| Browser WebMCP tools | `resources/views/site/layout/header.blade.php` and untracked `public/site/js/webmcp.js` | No inclusion and script 404 |
| MCP card and read-only service | `routes/web.php:38–41` and untracked `app/Http/Controllers/Site/McpController.php` | Card 404. No POST attempted |

These are release-scope decisions. Reimplementing them cannot explain historical traffic. If retained together, test default HTML, variant separation, public-only data and the exact files in an isolated candidate.

## 3. Remaining local issues

The same rewrite files, canonical page handling, sparse HTML routes to comparison content, audience listing links, generic course guidance, repeated breadcrumb URL, article validation limits, fixed WhatsApp control and large image paths remain. Content assignments, geo settings, policy text, aliases and actual image bytes depend on migrated data. GSC states, CDN responses and host policies are external outcomes, never local test results. The [issue register](S1-PRIORITIZED-SEO-FIXES.md) assigns evidence, source boundaries, priorities and acceptance checks.

## 4. Production migration and deployment requirements

**Release on hold pending a separately authorized isolated rehearsal.** The dump has 29 InnoDB tables and 49 migration ledger entries. Thirteen migration files are still unmatched. Preserve the 12 active products, one inactive product, nine published articles, five categories, 40 FAQs, 68 Course–FAQ links, two Blog–Course links and all inquiry/deletion states. The active notice image is served publicly but absent locally. Model history, managed media, old content, forms, flags, backups and rollback need proof against the final candidate. See the [rehearsal sequence](S1-PRIORITIZED-SEO-FIXES.md#isolated-release-rehearsal). No changes to application, database, production settings, deployment or indexing were made.

## Reading the inventory

The CSV contains **255 distinct requested URLs** from bounded public GETs on 14 December, approximately 09:32–09:52 UTC. 214 returned 200, 22 returned 301, 18 returned 404 and one returned 405. Six additional representation comparisons used the same URLs. Automated mobile 403s are separate observations on the homepage row. The crawl used an identified GoldenEyeAudit client with no JavaScript, a Chrome-style header comparison on home, listing, IELTS, robots and XML, and ordinary Chrome for visual confirmation. No client impersonated verified Googlebot.

Discovery used robots, XML, public anchors, GSC examples, selected routes and diagnostic controls. The crawl stopped expansion at duplicate host/path spaces and parameter combinations. The main graph covers all distinct anchor destinations of the 35 core pages. Asset checks exclude external providers and recursive CSS dependencies. No forms, private URLs, administrative actions or index submissions were exercised.

- Original status, headers, canonical and content refer to the requested URL. Follow `final_url` to its own row for destination metadata. Blank fields mean absent or inapplicable. The bare host and slash root were normalized together.
- Link sets are pipe-separated. Relative paths use `https://goldeneye.edu.np`. Alternate hosts stay absolute. Incoming links count distinct other successful HTML documents. `core_in_count` removes diagnostic sources. Outgoing sets include self-links but omit fragment-only links. The asset column identifies sampled referencing documents.
- `main_words` and `text_sample` derive from the JavaScript-disabled main region, including any repeated controls. The mobile column reports replay width, H1 visibility and where present the first main inquiry link or submit control's top offset, width and height in CSS pixels. Eligibility is a technical screen. GSC membership and inspection evidence are separate columns. A blank GSC cell establishes no index verdict.
