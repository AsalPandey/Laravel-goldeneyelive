# Golden Eye Academy brand file inventory

Historical snapshot taken before v0.4. For current work, open the [v0.4 brand library](brand/GoldenEye-Brand-System-v0.4/index.html).

19 November 2026. Project `C:\xampp\htdocs\antigravity projects\Laravel-Goldeneye`. Folder inspected `docs/brand/`.

At the time of this snapshot, v0.3 was the current standard. Its quick reference, visual manual, digital manual and executive handoff are indexed below as historical material.

## Folder contents

There are **390 files on disk** across four top-level files and two folders. The brand system contains 294 files and the editable pilot contains 92. ZIP members are counted separately below. The six top-level entries occupy 98.3 MiB in total.

| Top-level entry | Contents | Purpose and place in this project |
| --- | --- | --- |
| [GoldenEye-Brand-System-v0.3/](<brand/GoldenEye-Brand-System-v0.3/>) | Folder, 294 files | **Current brand reference.** Manuals, logo and icon references, tokens, editable layouts, finished examples and release evidence. |
| [GoldenEye-v0.3-Editable-Pilot/](<brand/GoldenEye-v0.3-Editable-Pilot/>) | Folder, 92 files | **Staff pilot.** Local course editor and example ads/pages for Computer, Korean and IELTS. Use for the editing workflow or a brand demonstration. |
| [GOLDEN_EYE_INDEPENDENT_BRAND_AUDIT.md](<brand/GOLDEN_EYE_INDEPENDENT_BRAND_AUDIT.md>) | Markdown report | **Historical assessment.** Reviews v0.1 and the public-site evidence available then. The 55/100 assessment applies to that review. |
| [GoldenEye-Brand-System-v0.1.zip](<brand/GoldenEye-Brand-System-v0.1.zip>) | ZIP, 199 file members | **Historical proposal with a current dependency.** Contains the first system, early screenshots and the exact fonts the two current rendering tools look for. |
| [GoldenEye-Brand-System-v0.3.zip](<brand/GoldenEye-Brand-System-v0.3.zip>) | ZIP, 294 file members | **Delivery copy.** Every file path and every file’s SHA-256 matches the extracted brand system. Keep for handoff or backup. |
| [GoldenEye-v0.3-Editable-Pilot.zip](<brand/GoldenEye-v0.3-Editable-Pilot.zip>) | ZIP, 92 file members | **Delivery copy.** Every file path and every file’s SHA-256 matches the extracted staff pilot. |

## Relevance to the Laravel project

The public website uses the same original crest and the navy `#050C1C` and gold `#C5A059` recorded in v0.3. The two packaged crest PNGs match `public/site/img/logo.png` byte for byte. The project theme also declares Inter for body text and Outfit for headings. A search of the application, routes, configuration, public and frontend sources and build entry files found no direct reference to either brand package. The PHP/Blade and frontend styles in the project describe the implemented website. The v0.3 manuals describe the recommended standard for new design work. [Project logo](../public/site/img/logo.png) · [Public site styles](../public/site/css/style.css) · [Theme styles](../resources/css/app.css) · [Public header](../resources/views/site/layout/header.blade.php).

- **For a website design task**, use the quick reference, strategy, visual identity, voice, digital guidelines, tokens and technical handoff. The full master Markdown and illustrated PDF work well as handoffs. [01_MASTER_BRAND_GUIDELINES.md](<brand/GoldenEye-Brand-System-v0.3/01_MASTER_BRAND_GUIDELINES.md>) · [GOLDEN_EYE_BRAND_BOOK_v0.3.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/GOLDEN_EYE_BRAND_BOOK_v0.3.pdf>) · [09_BRAND_TOKENS.json](<brand/GoldenEye-Brand-System-v0.3/09_BRAND_TOKENS.json>).
- **For academy-wide design**, the print, academic publishing, event, signage and stationery material is current and relevant. A website-only reading pack can omit those chapters and examples. [06_PRINT_AND_EDUCATIONAL_PUBLISHING.md](<brand/GoldenEye-Brand-System-v0.3/06_PRINT_AND_EDUCATIONAL_PUBLISHING.md>) · [07_EVENTS_AND_ENVIRONMENTAL_BRANDING.md](<brand/GoldenEye-Brand-System-v0.3/07_EVENTS_AND_ENVIRONMENTAL_BRANDING.md>).
- **For staff editing**, use the pilot. Its three course records are review examples and its inquiry form runs locally. Its course prices, shifts or wording do not establish current public offers. The pilot’s `package.json`, JavaScript, Python tools and tests all belong to that separate package. [README.md](<brand/GoldenEye-v0.3-Editable-Pilot/README.md>) · [STAFF_GUIDE.md](<brand/GoldenEye-v0.3-Editable-Pilot/STAFF_GUIDE.md>).

## Old, duplicated and outside the public brand guide

- **Superseded design guidance.** The v0.1 ZIP and independent audit belong in project history. The v0.3 decision register records which earlier ideas were adopted. The v0.1 ad inside the pilot is deliberately retained as a before image. [13_DECISION_AND_SOURCE_REGISTER.md](<brand/GoldenEye-Brand-System-v0.3/13_DECISION_AND_SOURCE_REGISTER.md>) · [historical-v01-ad.png](<brand/GoldenEye-v0.3-Editable-Pilot/assets/reference/historical-v01-ad.png>).
- **Keep the v0.1 ZIP available for rendering.** Both current renderers look in the sibling ZIP for the three original fonts. Their SHA-256 values match the v0.3 font manifest. Moving the archive would affect that default workflow. [render_verify.cjs](<brand/GoldenEye-Brand-System-v0.3/tools/render_verify.cjs>) · [browser_runtime.cjs](<brand/GoldenEye-v0.3-Editable-Pilot/tools/browser_runtime.cjs>) · [FONT_SOURCES.json](<brand/GoldenEye-Brand-System-v0.3/assets/FONT_SOURCES.json>).
- **Outside the public brand brief.** `current-cms-branding-1440-first.png` and `current-cms-seo-1440-first.png` inside the v0.1 ZIP show internal admin screens. Their purpose is historical audit evidence. They can be excluded from a designer’s public website handoff.
- **Secondary for daily reading.** The PDF page rasters, contact sheets, test logs, hashes and Playwright inspection crops support production or QA. Some previews are embedded in the gallery or illustrated book, and both builders use their generated-file hash lists. Keep those relationships intact when handling a complete package.
- **Distribution duplicates.** The two v0.3 ZIPs reproduce the expanded folders. Staff can read the expanded files or receive a ZIP. The current package filenames and purposes below also index both ZIPs, since the member paths match their corresponding folder paths exactly.
- **Historical reference missing from this directory.** The 3 November preservation baseline lists `GoldenEye-Brand-System-v0.2.zip`. The current directory has neither that ZIP nor an extracted v0.2 folder. Repeating the historical preservation check against that path would flag it as missing. [preservation-before.json](<brand/GoldenEye-Brand-System-v0.3/evidence/preservation-before.json>).

## How to read the inventory

Each row gives one filename and its purpose. For files inside a package, the filename is relative to the folder heading. All on-disk filenames are clickable. Archive-only members are shown as text with their exact internal paths relative to the named archive folder.

**Core** marks the current reference material. **Academy-wide** marks current standards specific to print or physical use. **Source** marks editable inputs or preserved artwork. **Output** marks the built examples, gallery files or exports. **Evidence** and **Tool** identify QA and production support. **Pilot** marks files used for the standalone staff workflow. **Historical**, **Font input** and **Outside scope** distinguish the earlier proposal, its still-used font binaries and its internal admin captures.

[Current brand system](#current-brand-system) · [Editable pilot](#editable-pilot) · [Archived v01 file members](#archived-v01-file-members) · [Identical files](#identical-files)

## Current brand system

Root `docs/brand/GoldenEye-Brand-System-v0.3/`. These same 294 paths also appear inside `GoldenEye-Brand-System-v0.3.zip` under its `GoldenEye-Brand-System-v0.3/` prefix.

### Guidelines and entry points (18)

| File | Use | Purpose |
| --- | --- | --- |
| [01_MASTER_BRAND_GUIDELINES.md](<brand/GoldenEye-Brand-System-v0.3/01_MASTER_BRAND_GUIDELINES.md>) | Core | Complete searchable compilation of the numbered chapters. Read or share this file. Make editorial changes in the individual chapters. |
| [02_BRAND_STRATEGY.md](<brand/GoldenEye-Brand-System-v0.3/02_BRAND_STRATEGY.md>) | Core | Defines the academy’s positioning, audiences, promise, tagline and relationship to Brilliant Education. |
| [03_VISUAL_IDENTITY_MANUAL.md](<brand/GoldenEye-Brand-System-v0.3/03_VISUAL_IDENTITY_MANUAL.md>) | Core | Defines which crest to use and how to apply color, typography, spacing, imagery and accessible combinations. |
| [04_BRAND_VOICE_MANUAL.md](<brand/GoldenEye-Brand-System-v0.3/04_BRAND_VOICE_MANUAL.md>) | Core | Sets the tone, claim limits, calls to action and English/Nepali wording for students, parents and partners. |
| [05_DIGITAL_DESIGN_GUIDELINES.md](<brand/GoldenEye-Brand-System-v0.3/05_DIGITAL_DESIGN_GUIDELINES.md>) | Core | Gives the public website team rules for navigation, course pages, mobile actions, accessibility and campaign graphics. |
| [06_PRINT_AND_EDUCATIONAL_PUBLISHING.md](<brand/GoldenEye-Brand-System-v0.3/06_PRINT_AND_EDUCATIONAL_PUBLISHING.md>) | Academy-wide | Specifies books, worksheets, certificates, stationery, dimensions and printer handoff. |
| [07_EVENTS_AND_ENVIRONMENTAL_BRANDING.md](<brand/GoldenEye-Brand-System-v0.3/07_EVENTS_AND_ENVIRONMENTAL_BRANDING.md>) | Academy-wide | Specifies physical applications such as signs, reception graphics, event backdrops and banners. |
| [08_BRAND_OPERATIONS_AND_GOVERNANCE.md](<brand/GoldenEye-Brand-System-v0.3/08_BRAND_OPERATIONS_AND_GOVERNANCE.md>) | Core | Defines who verifies facts and artwork, approves materials, archives sources and handles corrections. |
| [09_BRAND_TOKENS.json](<brand/GoldenEye-Brand-System-v0.3/09_BRAND_TOKENS.json>) | Core | Master machine-readable v0.3 palette, type, spacing, logo and layout values. Source for the package’s generated styles. |
| [09_TECHNICAL_HANDOFF.md](<brand/GoldenEye-Brand-System-v0.3/09_TECHNICAL_HANDOFF.md>) | Core | Explains how designers and developers use the tokens, edit sources, rebuild outputs and map the rules to future website work. |
| [10_TEMPLATE_LIBRARY.md](<brand/GoldenEye-Brand-System-v0.3/10_TEMPLATE_LIBRARY.md>) | Core | Guide to the 29 editable layouts, their intended uses and where to find the corresponding exports. |
| [11_PRODUCTION_ASSETS_AND_REFERENCES.md](<brand/GoldenEye-Brand-System-v0.3/11_PRODUCTION_ASSETS_AND_REFERENCES.md>) | Core | Identifies the genuine crest and icons, font sources, rights considerations and production limits. |
| [12_QUICK_REFERENCE.md](<brand/GoldenEye-Brand-System-v0.3/12_QUICK_REFERENCE.md>) | Core | Short daily reference for the name, logo, colors, type, voice and release checks. |
| [13_DECISION_AND_SOURCE_REGISTER.md](<brand/GoldenEye-Brand-System-v0.3/13_DECISION_AND_SOURCE_REGISTER.md>) | Core | Records which website, v0.1 and v0.2 decisions were kept or rejected and which factual questions remain open. |
| [EXECUTIVE_HANDOFF.md](<brand/GoldenEye-Brand-System-v0.3/EXECUTIVE_HANDOFF.md>) | Core | Explains the final recommended design, what was delivered and how to apply it to future GE-2 design work. |
| [index.html](<brand/GoldenEye-Brand-System-v0.3/index.html>) | Output | Browsable gallery of all 29 layouts with previews, source files, print exports and links to the standards. |
| [PRODUCTION_QA_CHECKLIST.md](<brand/GoldenEye-Brand-System-v0.3/PRODUCTION_QA_CHECKLIST.md>) | Core | Reusable final review sheet for facts, identity, legibility, permissions and output quality. |
| [README.md](<brand/GoldenEye-Brand-System-v0.3/README.md>) | Core | Starting point for the full v0.3 brand package, source layout, reading order and release conditions. |

### Original website artwork (4)

| File | Use | Purpose |
| --- | --- | --- |
| [assets/reference/apple-touch-existing.png](<brand/GoldenEye-Brand-System-v0.3/assets/reference/apple-touch-existing.png>) | Source | Exact copy of the Laravel project’s Apple touch icon for saved mobile shortcuts. |
| [assets/reference/crest-original.png](<brand/GoldenEye-Brand-System-v0.3/assets/reference/crest-original.png>) | Source | Exact 1000 × 1000 full-color crest from public/site/img/logo.png. Reference for identity and artwork. |
| [assets/reference/favicon-existing.ico](<brand/GoldenEye-Brand-System-v0.3/assets/reference/favicon-existing.ico>) | Source | Exact copy of the browser tab icon supplied in the project’s public directory. |
| [assets/reference/favicon-existing.svg](<brand/GoldenEye-Brand-System-v0.3/assets/reference/favicon-existing.svg>) | Source | Exact copy of the public SVG favicon. It contains raster artwork and serves as a browser icon. |

### Font sources (1)

| File | Use | Purpose |
| --- | --- | --- |
| [assets/FONT_SOURCES.json](<brand/GoldenEye-Brand-System-v0.3/assets/FONT_SOURCES.json>) | Source | Identifies the three typefaces, their source URLs, licenses and file hashes for reproducing the typography. |

### Font notices (3)

| File | Use | Purpose |
| --- | --- | --- |
| [assets/licenses/Inter-OFL.txt](<brand/GoldenEye-Brand-System-v0.3/assets/licenses/Inter-OFL.txt>) | Source | SIL Open Font License notice for Inter. Preserve with the font provenance. |
| [assets/licenses/NotoSansDevanagari-OFL.txt](<brand/GoldenEye-Brand-System-v0.3/assets/licenses/NotoSansDevanagari-OFL.txt>) | Source | SIL Open Font License notice for Noto Sans Devanagari. Preserve with the font provenance. |
| [assets/licenses/Outfit-OFL.txt](<brand/GoldenEye-Brand-System-v0.3/assets/licenses/Outfit-OFL.txt>) | Source | SIL Open Font License notice for Outfit. Preserve with the font provenance. |

### Shared data and production forms (4)

| File | Use | Purpose |
| --- | --- | --- |
| [data/applications.json](<brand/GoldenEye-Brand-System-v0.3/data/applications.json>) | Source | Catalogue linking each of the 29 designs to its dimensions, editable source, export and readiness conditions. |
| [data/brand-content.json](<brand/GoldenEye-Brand-System-v0.3/data/brand-content.json>) | Source | Shared academy name, sample learning task, tagline, course-help action and consultancy wording used to build examples. |
| [data/creative-brief.json](<brand/GoldenEye-Brand-System-v0.3/data/creative-brief.json>) | Source | Reusable brief for a campaign’s audience, message, supporting facts, artwork rights, action and destination. |
| [data/print-production-ticket.json](<brand/GoldenEye-Brand-System-v0.3/data/print-production-ticket.json>) | Source | Printer handoff form for trim, bleed, stock, binding, color profile, proof and sign-off. |

### Editable book and identity foundations (3)

| File | Use | Purpose |
| --- | --- | --- |
| [source/book.css](<brand/GoldenEye-Brand-System-v0.3/source/book.css>) | Source | Editable typography and page-layout rules used to build the illustrated brand book. |
| [source/brand.css](<brand/GoldenEye-Brand-System-v0.3/source/brand.css>) | Source | Editable shared styling for the brand gallery and application examples. |
| [source/identity.html](<brand/GoldenEye-Brand-System-v0.3/source/identity.html>) | Source | Reusable identity layout that places the original crest beside the Golden Eye Academy name. |

### Editable illustrated book pages (32)

| File | Use | Purpose |
| --- | --- | --- |
| [source/book/01.html](<brand/GoldenEye-Brand-System-v0.3/source/book/01.html>) | Source | Editable illustrated book page 1, “Practical learning. Clear direction.”. |
| [source/book/02.html](<brand/GoldenEye-Brand-System-v0.3/source/book/02.html>) | Source | Editable illustrated book page 2, “Use one coherent system”. |
| [source/book/03.html](<brand/GoldenEye-Brand-System-v0.3/source/book/03.html>) | Source | Editable illustrated book page 3, “Clarity for learning”. |
| [source/book/04.html](<brand/GoldenEye-Brand-System-v0.3/source/book/04.html>) | Source | Editable illustrated book page 4, “Meet the decision”. |
| [source/book/05.html](<brand/GoldenEye-Brand-System-v0.3/source/book/05.html>) | Source | Editable illustrated book page 5, “One academy. Descriptive offers.”. |
| [source/book/06.html](<brand/GoldenEye-Brand-System-v0.3/source/book/06.html>) | Source | Editable illustrated book page 6, “A teacher who welcomes questions”. |
| [source/book/07.html](<brand/GoldenEye-Brand-System-v0.3/source/book/07.html>) | Source | Editable illustrated book page 7, “Write naturally in both scripts”. |
| [source/book/08.html](<brand/GoldenEye-Brand-System-v0.3/source/book/08.html>) | Source | Editable illustrated book page 8, “The original crest stays intact”. |
| [source/book/09.html](<brand/GoldenEye-Brand-System-v0.3/source/book/09.html>) | Source | Editable illustrated book page 9, “Space protects recognition”. |
| [source/book/10.html](<brand/GoldenEye-Brand-System-v0.3/source/book/10.html>) | Source | Editable illustrated book page 10, “Protect the artwork”. |
| [source/book/11.html](<brand/GoldenEye-Brand-System-v0.3/source/book/11.html>) | Source | Editable illustrated book page 11, “Gold has a clear role”. |
| [source/book/12.html](<brand/GoldenEye-Brand-System-v0.3/source/book/12.html>) | Source | Editable illustrated book page 12, “Measure the actual pairing”. |
| [source/book/13.html](<brand/GoldenEye-Brand-System-v0.3/source/book/13.html>) | Source | Editable illustrated book page 13, “Type should welcome the reader”. |
| [source/book/14.html](<brand/GoldenEye-Brand-System-v0.3/source/book/14.html>) | Source | Editable illustrated book page 14, “Order, space and a clear focal point”. |
| [source/book/15.html](<brand/GoldenEye-Brand-System-v0.3/source/book/15.html>) | Source | Editable illustrated book page 15, “Use evidence with care”. |
| [source/book/16.html](<brand/GoldenEye-Brand-System-v0.3/source/book/16.html>) | Source | Editable illustrated book page 16, “Make course choices understandable”. |
| [source/book/17.html](<brand/GoldenEye-Brand-System-v0.3/source/book/17.html>) | Source | Editable illustrated book page 17, “Give each campaign a useful role”. |
| [source/book/18.html](<brand/GoldenEye-Brand-System-v0.3/source/book/18.html>) | Source | Editable illustrated book page 18, “Print for the actual process”. |
| [source/book/19.html](<brand/GoldenEye-Brand-System-v0.3/source/book/19.html>) | Source | Editable illustrated book page 19, “A learning resource is not a stretched ad”. |
| [source/book/20.html](<brand/GoldenEye-Brand-System-v0.3/source/book/20.html>) | Source | Editable illustrated book page 20, “Proof the book, not only the cover”. |
| [source/book/21.html](<brand/GoldenEye-Brand-System-v0.3/source/book/21.html>) | Source | Editable illustrated book page 21, “Read it at the intended distance”. |
| [source/book/22.html](<brand/GoldenEye-Brand-System-v0.3/source/book/22.html>) | Source | Editable illustrated book page 22, “A small team can maintain this”. |
| [source/book/23.html](<brand/GoldenEye-Brand-System-v0.3/source/book/23.html>) | Source | Editable illustrated book page 23, “Sources stay editable”. |
| [source/book/24.html](<brand/GoldenEye-Brand-System-v0.3/source/book/24.html>) | Source | Editable illustrated book page 24, “Retain the foundation. Improve the use.”. |
| [source/book/25.html](<brand/GoldenEye-Brand-System-v0.3/source/book/25.html>) | Source | Editable illustrated book page 25, “Know what is ready”. |
| [source/book/26.html](<brand/GoldenEye-Brand-System-v0.3/source/book/26.html>) | Source | Editable illustrated book page 26, “Course information on paper”. |
| [source/book/27.html](<brand/GoldenEye-Brand-System-v0.3/source/book/27.html>) | Source | Editable illustrated book page 27, “A certificate must say what it means”. |
| [source/book/28.html](<brand/GoldenEye-Brand-System-v0.3/source/book/28.html>) | Source | Editable illustrated book page 28, “Make practice usable”. |
| [source/book/29.html](<brand/GoldenEye-Brand-System-v0.3/source/book/29.html>) | Source | Editable illustrated book page 29, “Institutional correspondence”. |
| [source/book/30.html](<brand/GoldenEye-Brand-System-v0.3/source/book/30.html>) | Source | Editable illustrated book page 30, “Teach with a clear slide”. |
| [source/book/31.html](<brand/GoldenEye-Brand-System-v0.3/source/book/31.html>) | Source | Editable illustrated book page 31, “Guide people and identify roles”. |
| [source/book/32.html](<brand/GoldenEye-Brand-System-v0.3/source/book/32.html>) | Source | Editable illustrated book page 32, “Start from the current master”. |

### Editable application layouts (29)

| File | Use | Purpose |
| --- | --- | --- |
| [source/templates/a4-brochure.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/a4-brochure.html>) | Source | Editable layout for the A4 single-sheet course-choice brochure. |
| [source/templates/blog-graphic.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/blog-graphic.html>) | Source | Editable layout for the article and social-link preview graphic. |
| [source/templates/book-cover.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/book-cover.html>) | Source | Editable layout for the B5 workbook front cover. |
| [source/templates/book-interior.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/book-interior.html>) | Source | Editable layout for the B5 workbook exercise page. |
| [source/templates/book-wrap.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/book-wrap.html>) | Source | Editable layout for the B5 book wrap with back, front and an 8 mm sample spine. |
| [source/templates/business-card-back.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/business-card-back.html>) | Source | Editable layout for the business card contact side with staff and contact fields. |
| [source/templates/business-card.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/business-card.html>) | Source | Editable layout for the business card showing the academy identity on the front. |
| [source/templates/certificate.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/certificate.html>) | Source | Editable layout for the landscape sample completion certificate marked invalid for issue. |
| [source/templates/course-ad.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/course-ad.html>) | Source | Editable layout for the course advertisement with an illustrative office-skills exercise. |
| [source/templates/digital-reference.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/digital-reference.html>) | Source | Editable layout for the reference sheet for the palette, type, and accessible web controls. |
| [source/templates/directional-sign.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/directional-sign.html>) | Source | Editable layout for the directional sign with an arrow and destination. |
| [source/templates/email-header.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/email-header.html>) | Source | Editable layout for the academy email header and signature. |
| [source/templates/event-backdrop.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/event-backdrop.html>) | Source | Editable layout for the stage backdrop for a 3 × 2 m event display. |
| [source/templates/event-poster.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/event-poster.html>) | Source | Editable layout for the A3 workshop poster with a place for confirmed event details. |
| [source/templates/identity-reference.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/identity-reference.html>) | Source | Editable layout for the crest sizing and correct and incorrect logo treatments. |
| [source/templates/landing-page.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/landing-page.html>) | Source | Editable layout for the responsive public course-choice and inquiry design example. |
| [source/templates/language-card.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/language-card.html>) | Source | Editable layout for the social post showing an illustrative language exercise. |
| [source/templates/letterhead.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/letterhead.html>) | Source | Editable layout for the A4 institutional letterhead. |
| [source/templates/parent-card.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/parent-card.html>) | Source | Editable layout for the parent guidance card with English and Nepali copy. |
| [source/templates/partner-panel.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/partner-panel.html>) | Source | Editable layout for the co-branding panel identifying each partner’s role. |
| [source/templates/presentation-content.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/presentation-content.html>) | Source | Editable layout for the teaching slide with a learning task. |
| [source/templates/presentation-title.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/presentation-title.html>) | Source | Editable layout for the presentation title slide. |
| [source/templates/roll-up.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/roll-up.html>) | Source | Editable layout for the 850 × 2000 mm roll-up banner. |
| [source/templates/social-avatar.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/social-avatar.html>) | Source | Editable layout for the square social profile image using the intact crest. |
| [source/templates/social-square.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/social-square.html>) | Source | Editable layout for the square educational social post. |
| [source/templates/story.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/story.html>) | Source | Editable layout for the vertical promotional story. |
| [source/templates/video-lower-third.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/video-lower-third.html>) | Source | Editable layout for the on-screen video caption identifying a speaker or topic. |
| [source/templates/worksheet.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/worksheet.html>) | Source | Editable layout for the A4 classroom attendance-practice worksheet. |
| [source/templates/youtube-thumbnail.html](<brand/GoldenEye-Brand-System-v0.3/source/templates/youtube-thumbnail.html>) | Source | Editable layout for the 16:9 thumbnail for an educational video. |

### Built browser examples (29)

| File | Use | Purpose |
| --- | --- | --- |
| [templates/a4-brochure.html](<brand/GoldenEye-Brand-System-v0.3/templates/a4-brochure.html>) | Output | Built HTML example for the A4 single-sheet course-choice brochure. Its matching source is in source/templates. |
| [templates/blog-graphic.html](<brand/GoldenEye-Brand-System-v0.3/templates/blog-graphic.html>) | Output | Built HTML example for the article and social-link preview graphic. Its matching source is in source/templates. |
| [templates/book-cover.html](<brand/GoldenEye-Brand-System-v0.3/templates/book-cover.html>) | Output | Built HTML example for the B5 workbook front cover. Its matching source is in source/templates. |
| [templates/book-interior.html](<brand/GoldenEye-Brand-System-v0.3/templates/book-interior.html>) | Output | Built HTML example for the B5 workbook exercise page. Its matching source is in source/templates. |
| [templates/book-wrap.html](<brand/GoldenEye-Brand-System-v0.3/templates/book-wrap.html>) | Output | Built HTML example for the B5 book wrap with back, front and an 8 mm sample spine. Its matching source is in source/templates. |
| [templates/business-card-back.html](<brand/GoldenEye-Brand-System-v0.3/templates/business-card-back.html>) | Output | Built HTML example for the business card contact side with staff and contact fields. Its matching source is in source/templates. |
| [templates/business-card.html](<brand/GoldenEye-Brand-System-v0.3/templates/business-card.html>) | Output | Built HTML example for the business card showing the academy identity on the front. Its matching source is in source/templates. |
| [templates/certificate.html](<brand/GoldenEye-Brand-System-v0.3/templates/certificate.html>) | Output | Built HTML example for the landscape sample completion certificate marked invalid for issue. Its matching source is in source/templates. |
| [templates/course-ad.html](<brand/GoldenEye-Brand-System-v0.3/templates/course-ad.html>) | Output | Built HTML example for the course advertisement with an illustrative office-skills exercise. Its matching source is in source/templates. |
| [templates/digital-reference.html](<brand/GoldenEye-Brand-System-v0.3/templates/digital-reference.html>) | Output | Built HTML example for the reference sheet for the palette, type, and accessible web controls. Its matching source is in source/templates. |
| [templates/directional-sign.html](<brand/GoldenEye-Brand-System-v0.3/templates/directional-sign.html>) | Output | Built HTML example for the directional sign with an arrow and destination. Its matching source is in source/templates. |
| [templates/email-header.html](<brand/GoldenEye-Brand-System-v0.3/templates/email-header.html>) | Output | Built HTML example for the academy email header and signature. Its matching source is in source/templates. |
| [templates/event-backdrop.html](<brand/GoldenEye-Brand-System-v0.3/templates/event-backdrop.html>) | Output | Built HTML example for the stage backdrop for a 3 × 2 m event display. Its matching source is in source/templates. |
| [templates/event-poster.html](<brand/GoldenEye-Brand-System-v0.3/templates/event-poster.html>) | Output | Built HTML example for the A3 workshop poster with a place for confirmed event details. Its matching source is in source/templates. |
| [templates/identity-reference.html](<brand/GoldenEye-Brand-System-v0.3/templates/identity-reference.html>) | Output | Built HTML example for the crest sizing and correct and incorrect logo treatments. Its matching source is in source/templates. |
| [templates/landing-page.html](<brand/GoldenEye-Brand-System-v0.3/templates/landing-page.html>) | Output | Built HTML example for the responsive public course-choice and inquiry design example. Its matching source is in source/templates. |
| [templates/language-card.html](<brand/GoldenEye-Brand-System-v0.3/templates/language-card.html>) | Output | Built HTML example for the social post showing an illustrative language exercise. Its matching source is in source/templates. |
| [templates/letterhead.html](<brand/GoldenEye-Brand-System-v0.3/templates/letterhead.html>) | Output | Built HTML example for the A4 institutional letterhead. Its matching source is in source/templates. |
| [templates/parent-card.html](<brand/GoldenEye-Brand-System-v0.3/templates/parent-card.html>) | Output | Built HTML example for the parent guidance card with English and Nepali copy. Its matching source is in source/templates. |
| [templates/partner-panel.html](<brand/GoldenEye-Brand-System-v0.3/templates/partner-panel.html>) | Output | Built HTML example for the co-branding panel identifying each partner’s role. Its matching source is in source/templates. |
| [templates/presentation-content.html](<brand/GoldenEye-Brand-System-v0.3/templates/presentation-content.html>) | Output | Built HTML example for the teaching slide with a learning task. Its matching source is in source/templates. |
| [templates/presentation-title.html](<brand/GoldenEye-Brand-System-v0.3/templates/presentation-title.html>) | Output | Built HTML example for the presentation title slide. Its matching source is in source/templates. |
| [templates/roll-up.html](<brand/GoldenEye-Brand-System-v0.3/templates/roll-up.html>) | Output | Built HTML example for the 850 × 2000 mm roll-up banner. Its matching source is in source/templates. |
| [templates/social-avatar.html](<brand/GoldenEye-Brand-System-v0.3/templates/social-avatar.html>) | Output | Built HTML example for the square social profile image using the intact crest. Its matching source is in source/templates. |
| [templates/social-square.html](<brand/GoldenEye-Brand-System-v0.3/templates/social-square.html>) | Output | Built HTML example for the square educational social post. Its matching source is in source/templates. |
| [templates/story.html](<brand/GoldenEye-Brand-System-v0.3/templates/story.html>) | Output | Built HTML example for the vertical promotional story. Its matching source is in source/templates. |
| [templates/video-lower-third.html](<brand/GoldenEye-Brand-System-v0.3/templates/video-lower-third.html>) | Output | Built HTML example for the on-screen video caption identifying a speaker or topic. Its matching source is in source/templates. |
| [templates/worksheet.html](<brand/GoldenEye-Brand-System-v0.3/templates/worksheet.html>) | Output | Built HTML example for the A4 classroom attendance-practice worksheet. Its matching source is in source/templates. |
| [templates/youtube-thumbnail.html](<brand/GoldenEye-Brand-System-v0.3/templates/youtube-thumbnail.html>) | Output | Built HTML example for the 16:9 thumbnail for an educational video. Its matching source is in source/templates. |

### Built stylesheets (3)

| File | Use | Purpose |
| --- | --- | --- |
| [styles/book.css](<brand/GoldenEye-Brand-System-v0.3/styles/book.css>) | Output | Built book stylesheet loaded by the published HTML book. Edit source/book.css. |
| [styles/brand.css](<brand/GoldenEye-Brand-System-v0.3/styles/brand.css>) | Output | Built shared stylesheet loaded by galleries and templates. Edit source/brand.css. |
| [styles/tokens.css](<brand/GoldenEye-Brand-System-v0.3/styles/tokens.css>) | Output | Generated CSS variables and font declarations for these standalone examples. |

### Readable brand-book exports (3)

| File | Use | Purpose |
| --- | --- | --- |
| [exports/detailed-reference.html](<brand/GoldenEye-Brand-System-v0.3/exports/detailed-reference.html>) | Output | Browser-readable version of the complete written standards compiled from the Markdown chapters. |
| [exports/GOLDEN_EYE_BRAND_BOOK_v0.3.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/GOLDEN_EYE_BRAND_BOOK_v0.3.pdf>) | Core | Illustrated 32-page brand book for sharing and design review, with examples and bookmarks. |
| [exports/master-brand-book.html](<brand/GoldenEye-Brand-System-v0.3/exports/master-brand-book.html>) | Output | Browser version of the illustrated book, assembled from the 32 files in source/book. |

### Print PDFs (13)

| File | Use | Purpose |
| --- | --- | --- |
| [exports/print/a4-brochure.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/a4-brochure.rgb.pdf>) | Output | Native-size RGB print export for the A4 single-sheet course-choice brochure. |
| [exports/print/book-cover.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/book-cover.rgb.pdf>) | Output | Native-size RGB print export for the B5 workbook front cover. |
| [exports/print/book-interior.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/book-interior.rgb.pdf>) | Output | Native-size RGB print export for the B5 workbook exercise page. |
| [exports/print/book-wrap.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/book-wrap.rgb.pdf>) | Output | Native-size RGB print export for the B5 book wrap with back, front and an 8 mm sample spine. |
| [exports/print/business-card-back.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/business-card-back.rgb.pdf>) | Output | Native-size RGB print export for the business card contact side with staff and contact fields. |
| [exports/print/business-card.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/business-card.rgb.pdf>) | Output | Native-size RGB print export for the business card showing the academy identity on the front. |
| [exports/print/certificate.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/certificate.rgb.pdf>) | Output | Native-size RGB print export for the landscape sample completion certificate marked invalid for issue. |
| [exports/print/directional-sign.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/directional-sign.rgb.pdf>) | Output | Native-size RGB print export for the directional sign with an arrow and destination. |
| [exports/print/event-backdrop.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/event-backdrop.rgb.pdf>) | Output | Native-size RGB print export for the stage backdrop for a 3 × 2 m event display. |
| [exports/print/event-poster.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/event-poster.rgb.pdf>) | Output | Native-size RGB print export for the A3 workshop poster with a place for confirmed event details. |
| [exports/print/letterhead.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/letterhead.rgb.pdf>) | Output | Native-size RGB print export for the A4 institutional letterhead. |
| [exports/print/roll-up.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/roll-up.rgb.pdf>) | Output | Native-size RGB print export for the 850 × 2000 mm roll-up banner. |
| [exports/print/worksheet.rgb.pdf](<brand/GoldenEye-Brand-System-v0.3/exports/print/worksheet.rgb.pdf>) | Output | Native-size RGB print export for the A4 classroom attendance-practice worksheet. |

### Book, gallery and application previews (77)

| File | Use | Purpose |
| --- | --- | --- |
| [previews/a4-brochure.png](<brand/GoldenEye-Brand-System-v0.3/previews/a4-brochure.png>) | Output | Native-size PNG preview of the A4 single-sheet course-choice brochure. |
| [previews/blog-graphic.png](<brand/GoldenEye-Brand-System-v0.3/previews/blog-graphic.png>) | Output | Native-size PNG preview of the article and social-link preview graphic. |
| [previews/book-cover.png](<brand/GoldenEye-Brand-System-v0.3/previews/book-cover.png>) | Output | Native-size PNG preview of the B5 workbook front cover. |
| [previews/book-interior.png](<brand/GoldenEye-Brand-System-v0.3/previews/book-interior.png>) | Output | Native-size PNG preview of the B5 workbook exercise page. |
| [previews/book-wrap.png](<brand/GoldenEye-Brand-System-v0.3/previews/book-wrap.png>) | Output | Native-size PNG preview of the B5 book wrap with back, front and an 8 mm sample spine. |
| [previews/brand-book-01.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-01.png>) | Output | Browser preview of book page 1, “Practical learning. Clear direction.”. |
| [previews/brand-book-02.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-02.png>) | Output | Browser preview of book page 2, “Use one coherent system”. |
| [previews/brand-book-03.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-03.png>) | Output | Browser preview of book page 3, “Clarity for learning”. |
| [previews/brand-book-04.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-04.png>) | Output | Browser preview of book page 4, “Meet the decision”. |
| [previews/brand-book-05.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-05.png>) | Output | Browser preview of book page 5, “One academy. Descriptive offers.”. |
| [previews/brand-book-06.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-06.png>) | Output | Browser preview of book page 6, “A teacher who welcomes questions”. |
| [previews/brand-book-07.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-07.png>) | Output | Browser preview of book page 7, “Write naturally in both scripts”. |
| [previews/brand-book-08.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-08.png>) | Output | Browser preview of book page 8, “The original crest stays intact”. |
| [previews/brand-book-09.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-09.png>) | Output | Browser preview of book page 9, “Space protects recognition”. |
| [previews/brand-book-10.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-10.png>) | Output | Browser preview of book page 10, “Protect the artwork”. |
| [previews/brand-book-11.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-11.png>) | Output | Browser preview of book page 11, “Gold has a clear role”. |
| [previews/brand-book-12.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-12.png>) | Output | Browser preview of book page 12, “Measure the actual pairing”. |
| [previews/brand-book-13.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-13.png>) | Output | Browser preview of book page 13, “Type should welcome the reader”. |
| [previews/brand-book-14.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-14.png>) | Output | Browser preview of book page 14, “Order, space and a clear focal point”. |
| [previews/brand-book-15.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-15.png>) | Output | Browser preview of book page 15, “Use evidence with care”. |
| [previews/brand-book-16.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-16.png>) | Output | Browser preview of book page 16, “Make course choices understandable”. |
| [previews/brand-book-17.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-17.png>) | Output | Browser preview of book page 17, “Give each campaign a useful role”. |
| [previews/brand-book-18.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-18.png>) | Output | Browser preview of book page 18, “Print for the actual process”. |
| [previews/brand-book-19.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-19.png>) | Output | Browser preview of book page 19, “A learning resource is not a stretched ad”. |
| [previews/brand-book-20.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-20.png>) | Output | Browser preview of book page 20, “Proof the book, not only the cover”. |
| [previews/brand-book-21.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-21.png>) | Output | Browser preview of book page 21, “Read it at the intended distance”. |
| [previews/brand-book-22.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-22.png>) | Output | Browser preview of book page 22, “A small team can maintain this”. |
| [previews/brand-book-23.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-23.png>) | Output | Browser preview of book page 23, “Sources stay editable”. |
| [previews/brand-book-24.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-24.png>) | Output | Browser preview of book page 24, “Retain the foundation. Improve the use.”. |
| [previews/brand-book-25.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-25.png>) | Output | Browser preview of book page 25, “Know what is ready”. |
| [previews/brand-book-26.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-26.png>) | Output | Browser preview of book page 26, “Course information on paper”. |
| [previews/brand-book-27.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-27.png>) | Output | Browser preview of book page 27, “A certificate must say what it means”. |
| [previews/brand-book-28.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-28.png>) | Output | Browser preview of book page 28, “Make practice usable”. |
| [previews/brand-book-29.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-29.png>) | Output | Browser preview of book page 29, “Institutional correspondence”. |
| [previews/brand-book-30.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-30.png>) | Output | Browser preview of book page 30, “Teach with a clear slide”. |
| [previews/brand-book-31.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-31.png>) | Output | Browser preview of book page 31, “Guide people and identify roles”. |
| [previews/brand-book-32.png](<brand/GoldenEye-Brand-System-v0.3/previews/brand-book-32.png>) | Output | Browser preview of book page 32, “Start from the current master”. |
| [previews/business-card-back.png](<brand/GoldenEye-Brand-System-v0.3/previews/business-card-back.png>) | Output | Native-size PNG preview of the business card contact side with staff and contact fields. |
| [previews/business-card.png](<brand/GoldenEye-Brand-System-v0.3/previews/business-card.png>) | Output | Native-size PNG preview of the business card showing the academy identity on the front. |
| [previews/certificate.png](<brand/GoldenEye-Brand-System-v0.3/previews/certificate.png>) | Output | Native-size PNG preview of the landscape sample completion certificate marked invalid for issue. |
| [previews/course-ad-phone-320.png](<brand/GoldenEye-Brand-System-v0.3/previews/course-ad-phone-320.png>) | Output | 320 px reduction of the course advertisement with an illustrative office-skills exercise for checking legibility on a phone. |
| [previews/course-ad.png](<brand/GoldenEye-Brand-System-v0.3/previews/course-ad.png>) | Output | Native-size PNG preview of the course advertisement with an illustrative office-skills exercise. |
| [previews/digital-reference-320.png](<brand/GoldenEye-Brand-System-v0.3/previews/digital-reference-320.png>) | Output | Full-page browser preview of the reference sheet for the palette, type, and accessible web controls at 320 px wide. |
| [previews/digital-reference-390.png](<brand/GoldenEye-Brand-System-v0.3/previews/digital-reference-390.png>) | Output | Full-page browser preview of the reference sheet for the palette, type, and accessible web controls at 390 px wide. |
| [previews/digital-reference-desktop.png](<brand/GoldenEye-Brand-System-v0.3/previews/digital-reference-desktop.png>) | Output | Full-page browser preview of the reference sheet for the palette, type, and accessible web controls at 1440 px wide. |
| [previews/directional-sign.png](<brand/GoldenEye-Brand-System-v0.3/previews/directional-sign.png>) | Output | Native-size PNG preview of the directional sign with an arrow and destination. |
| [previews/email-header.png](<brand/GoldenEye-Brand-System-v0.3/previews/email-header.png>) | Output | Native-size PNG preview of the academy email header and signature. |
| [previews/event-backdrop.png](<brand/GoldenEye-Brand-System-v0.3/previews/event-backdrop.png>) | Output | Native-size PNG preview of the stage backdrop for a 3 × 2 m event display. |
| [previews/event-poster.png](<brand/GoldenEye-Brand-System-v0.3/previews/event-poster.png>) | Output | Native-size PNG preview of the A3 workshop poster with a place for confirmed event details. |
| [previews/gallery-320.png](<brand/GoldenEye-Brand-System-v0.3/previews/gallery-320.png>) | Output | First-screen preview of the full brand gallery at 320 px wide. |
| [previews/gallery-390.png](<brand/GoldenEye-Brand-System-v0.3/previews/gallery-390.png>) | Output | First-screen preview of the full brand gallery at 390 px wide. |
| [previews/gallery-1440.png](<brand/GoldenEye-Brand-System-v0.3/previews/gallery-1440.png>) | Output | First-screen preview of the full brand gallery at 1440 px wide. |
| [previews/identity-reference-320.png](<brand/GoldenEye-Brand-System-v0.3/previews/identity-reference-320.png>) | Output | Full-page browser preview of the crest sizing and correct and incorrect logo treatments at 320 px wide. |
| [previews/identity-reference-390.png](<brand/GoldenEye-Brand-System-v0.3/previews/identity-reference-390.png>) | Output | Full-page browser preview of the crest sizing and correct and incorrect logo treatments at 390 px wide. |
| [previews/identity-reference-desktop.png](<brand/GoldenEye-Brand-System-v0.3/previews/identity-reference-desktop.png>) | Output | Full-page browser preview of the crest sizing and correct and incorrect logo treatments at 1440 px wide. |
| [previews/landing-page-320.png](<brand/GoldenEye-Brand-System-v0.3/previews/landing-page-320.png>) | Output | Full-page browser preview of the responsive public course-choice and inquiry design example at 320 px wide. |
| [previews/landing-page-390-first.png](<brand/GoldenEye-Brand-System-v0.3/previews/landing-page-390-first.png>) | Output | First-screen crop of the responsive public course-choice and inquiry design example at 390 px wide. |
| [previews/landing-page-390.png](<brand/GoldenEye-Brand-System-v0.3/previews/landing-page-390.png>) | Output | Full-page browser preview of the responsive public course-choice and inquiry design example at 390 px wide. |
| [previews/landing-page-desktop.png](<brand/GoldenEye-Brand-System-v0.3/previews/landing-page-desktop.png>) | Output | Full-page browser preview of the responsive public course-choice and inquiry design example at 1440 px wide. |
| [previews/language-card-phone-320.png](<brand/GoldenEye-Brand-System-v0.3/previews/language-card-phone-320.png>) | Output | 320 px reduction of the social post showing an illustrative language exercise for checking legibility on a phone. |
| [previews/language-card.png](<brand/GoldenEye-Brand-System-v0.3/previews/language-card.png>) | Output | Native-size PNG preview of the social post showing an illustrative language exercise. |
| [previews/letterhead.png](<brand/GoldenEye-Brand-System-v0.3/previews/letterhead.png>) | Output | Native-size PNG preview of the A4 institutional letterhead. |
| [previews/parent-card-phone-320.png](<brand/GoldenEye-Brand-System-v0.3/previews/parent-card-phone-320.png>) | Output | 320 px reduction of the parent guidance card with English and Nepali copy for checking legibility on a phone. |
| [previews/parent-card.png](<brand/GoldenEye-Brand-System-v0.3/previews/parent-card.png>) | Output | Native-size PNG preview of the parent guidance card with English and Nepali copy. |
| [previews/partner-panel.png](<brand/GoldenEye-Brand-System-v0.3/previews/partner-panel.png>) | Output | Native-size PNG preview of the co-branding panel identifying each partner’s role. |
| [previews/presentation-content.png](<brand/GoldenEye-Brand-System-v0.3/previews/presentation-content.png>) | Output | Native-size PNG preview of the teaching slide with a learning task. |
| [previews/presentation-title.png](<brand/GoldenEye-Brand-System-v0.3/previews/presentation-title.png>) | Output | Native-size PNG preview of the presentation title slide. |
| [previews/roll-up.png](<brand/GoldenEye-Brand-System-v0.3/previews/roll-up.png>) | Output | Native-size PNG preview of the 850 × 2000 mm roll-up banner. |
| [previews/social-avatar.png](<brand/GoldenEye-Brand-System-v0.3/previews/social-avatar.png>) | Output | Native-size PNG preview of the square social profile image using the intact crest. |
| [previews/social-square-phone-320.png](<brand/GoldenEye-Brand-System-v0.3/previews/social-square-phone-320.png>) | Output | 320 px reduction of the square educational social post for checking legibility on a phone. |
| [previews/social-square.png](<brand/GoldenEye-Brand-System-v0.3/previews/social-square.png>) | Output | Native-size PNG preview of the square educational social post. |
| [previews/story-phone-320.png](<brand/GoldenEye-Brand-System-v0.3/previews/story-phone-320.png>) | Output | 320 px reduction of the vertical promotional story for checking legibility on a phone. |
| [previews/story.png](<brand/GoldenEye-Brand-System-v0.3/previews/story.png>) | Output | Native-size PNG preview of the vertical promotional story. |
| [previews/video-lower-third.png](<brand/GoldenEye-Brand-System-v0.3/previews/video-lower-third.png>) | Output | Native-size PNG preview of the on-screen video caption identifying a speaker or topic. |
| [previews/worksheet.png](<brand/GoldenEye-Brand-System-v0.3/previews/worksheet.png>) | Output | Native-size PNG preview of the A4 classroom attendance-practice worksheet. |
| [previews/youtube-thumbnail-phone-320.png](<brand/GoldenEye-Brand-System-v0.3/previews/youtube-thumbnail-phone-320.png>) | Output | 320 px reduction of the 16:9 thumbnail for an educational video for checking legibility on a phone. |
| [previews/youtube-thumbnail.png](<brand/GoldenEye-Brand-System-v0.3/previews/youtube-thumbnail.png>) | Output | Native-size PNG preview of the 16:9 thumbnail for an educational video. |

### Release records and inspection sheets (23)

| File | Use | Purpose |
| --- | --- | --- |
| [evidence/application-inspection-01.jpg](<brand/GoldenEye-Brand-System-v0.3/evidence/application-inspection-01.jpg>) | Evidence | Visual review sheet 1 for application previews. Includes a4-brochure through course-ad. |
| [evidence/application-inspection-02.jpg](<brand/GoldenEye-Brand-System-v0.3/evidence/application-inspection-02.jpg>) | Evidence | Visual review sheet 2 for application previews. Includes digital-reference-desktop through letterhead. |
| [evidence/application-inspection-03.jpg](<brand/GoldenEye-Brand-System-v0.3/evidence/application-inspection-03.jpg>) | Evidence | Visual review sheet 3 for application previews. Includes parent-card through video-lower-third. |
| [evidence/application-inspection-04.jpg](<brand/GoldenEye-Brand-System-v0.3/evidence/application-inspection-04.jpg>) | Evidence | Visual review sheet 4 for application previews. Includes worksheet through youtube-thumbnail. |
| [evidence/artifact-check-results.json](<brand/GoldenEye-Brand-System-v0.3/evidence/artifact-check-results.json>) | Evidence | Individual checks from the v0.3 delivery covering files, sizes, links, contrast, fonts, PDFs and source preservation. |
| [evidence/book-inspection-01.jpg](<brand/GoldenEye-Brand-System-v0.3/evidence/book-inspection-01.jpg>) | Evidence | Visual review sheet 1 for book PDF pages and book-related print proofs. Includes book-01 through book-09. |
| [evidence/book-inspection-02.jpg](<brand/GoldenEye-Brand-System-v0.3/evidence/book-inspection-02.jpg>) | Evidence | Visual review sheet 2 for book PDF pages and book-related print proofs. Includes book-10 through book-18. |
| [evidence/book-inspection-03.jpg](<brand/GoldenEye-Brand-System-v0.3/evidence/book-inspection-03.jpg>) | Evidence | Visual review sheet 3 for book PDF pages and book-related print proofs. Includes book-19 through book-27. |
| [evidence/book-inspection-04.jpg](<brand/GoldenEye-Brand-System-v0.3/evidence/book-inspection-04.jpg>) | Evidence | Visual review sheet 4 for book PDF pages and book-related print proofs. Includes book-28 through book-wrap.rgb-1. |
| [evidence/browser-results.json](<brand/GoldenEye-Brand-System-v0.3/evidence/browser-results.json>) | Evidence | Recorded browser checks of fixed and responsive layouts, required fonts, interaction and overflow. |
| [evidence/build-survival.json](<brand/GoldenEye-Brand-System-v0.3/evidence/build-survival.json>) | Evidence | Records the two-build test for retaining source edits and refusing accidental changes to generated files. |
| [evidence/contrast-results.json](<brand/GoldenEye-Brand-System-v0.3/evidence/contrast-results.json>) | Evidence | Calculated contrast ratios and allowed uses for the tested color pairings. |
| [evidence/generated-hashes.json](<brand/GoldenEye-Brand-System-v0.3/evidence/generated-hashes.json>) | Tool | Builder’s record of generated-file hashes. Used to detect manual edits before overwriting generated output. |
| [evidence/package-manifest.json](<brand/GoldenEye-Brand-System-v0.3/evidence/package-manifest.json>) | Evidence | Release inventory with file sizes, SHA-256 hashes, roles and use conditions for this package. |
| [evidence/pdf-font-results.json](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-font-results.json>) | Evidence | Font resource names inspected in the book and print PDFs. |
| [evidence/pdf-results.json](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-results.json>) | Evidence | Recorded PDF dimensions, bleed/trim boxes and master-book navigation checks. |
| [evidence/preservation-before.json](<brand/GoldenEye-Brand-System-v0.3/evidence/preservation-before.json>) | Evidence | Baseline hashes for the protected original sources. Includes the historical path of the v0.2 ZIP. |
| [evidence/preservation-results.json](<brand/GoldenEye-Brand-System-v0.3/evidence/preservation-results.json>) | Evidence | Result of the original-file preservation check at the 3 November handoff. |
| [evidence/print-inspection-01.jpg](<brand/GoldenEye-Brand-System-v0.3/evidence/print-inspection-01.jpg>) | Evidence | Visual review sheet 1 for print PDF proofs. Includes a4-brochure.rgb-1 through roll-up.rgb-1. |
| [evidence/print-inspection-02.jpg](<brand/GoldenEye-Brand-System-v0.3/evidence/print-inspection-02.jpg>) | Evidence | Visual review sheet 2 for print PDF proofs. Includes worksheet.rgb-1. |
| [evidence/QA_REPORT.md](<brand/GoldenEye-Brand-System-v0.3/evidence/QA_REPORT.md>) | Evidence | Release QA report for the 3 November package, including what was tested and the conditions on public use. |
| [evidence/readiness.json](<brand/GoldenEye-Brand-System-v0.3/evidence/readiness.json>) | Evidence | Maps each brand application to its intended use and any factual, language, artwork or supplier conditions. |
| [evidence/source-inventory.csv](<brand/GoldenEye-Brand-System-v0.3/evidence/source-inventory.csv>) | Evidence | Lists sources considered during consolidation, including earlier archive members and public frontend assets. |

### Proof images rendered from the final PDFs (45)

| File | Use | Purpose |
| --- | --- | --- |
| [evidence/pdf-review/a4-brochure.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/a4-brochure.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the A4 single-sheet course-choice brochure. |
| [evidence/pdf-review/book-01.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-01.png>) | Evidence | Image rendered from final PDF page 1, “Practical learning. Clear direction.”, to check the printed layout. |
| [evidence/pdf-review/book-02.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-02.png>) | Evidence | Image rendered from final PDF page 2, “Use one coherent system”, to check the printed layout. |
| [evidence/pdf-review/book-03.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-03.png>) | Evidence | Image rendered from final PDF page 3, “Clarity for learning”, to check the printed layout. |
| [evidence/pdf-review/book-04.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-04.png>) | Evidence | Image rendered from final PDF page 4, “Meet the decision”, to check the printed layout. |
| [evidence/pdf-review/book-05.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-05.png>) | Evidence | Image rendered from final PDF page 5, “One academy. Descriptive offers.”, to check the printed layout. |
| [evidence/pdf-review/book-06.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-06.png>) | Evidence | Image rendered from final PDF page 6, “A teacher who welcomes questions”, to check the printed layout. |
| [evidence/pdf-review/book-07.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-07.png>) | Evidence | Image rendered from final PDF page 7, “Write naturally in both scripts”, to check the printed layout. |
| [evidence/pdf-review/book-08.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-08.png>) | Evidence | Image rendered from final PDF page 8, “The original crest stays intact”, to check the printed layout. |
| [evidence/pdf-review/book-09.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-09.png>) | Evidence | Image rendered from final PDF page 9, “Space protects recognition”, to check the printed layout. |
| [evidence/pdf-review/book-10.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-10.png>) | Evidence | Image rendered from final PDF page 10, “Protect the artwork”, to check the printed layout. |
| [evidence/pdf-review/book-11.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-11.png>) | Evidence | Image rendered from final PDF page 11, “Gold has a clear role”, to check the printed layout. |
| [evidence/pdf-review/book-12.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-12.png>) | Evidence | Image rendered from final PDF page 12, “Measure the actual pairing”, to check the printed layout. |
| [evidence/pdf-review/book-13.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-13.png>) | Evidence | Image rendered from final PDF page 13, “Type should welcome the reader”, to check the printed layout. |
| [evidence/pdf-review/book-14.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-14.png>) | Evidence | Image rendered from final PDF page 14, “Order, space and a clear focal point”, to check the printed layout. |
| [evidence/pdf-review/book-15.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-15.png>) | Evidence | Image rendered from final PDF page 15, “Use evidence with care”, to check the printed layout. |
| [evidence/pdf-review/book-16.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-16.png>) | Evidence | Image rendered from final PDF page 16, “Make course choices understandable”, to check the printed layout. |
| [evidence/pdf-review/book-17.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-17.png>) | Evidence | Image rendered from final PDF page 17, “Give each campaign a useful role”, to check the printed layout. |
| [evidence/pdf-review/book-18.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-18.png>) | Evidence | Image rendered from final PDF page 18, “Print for the actual process”, to check the printed layout. |
| [evidence/pdf-review/book-19.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-19.png>) | Evidence | Image rendered from final PDF page 19, “A learning resource is not a stretched ad”, to check the printed layout. |
| [evidence/pdf-review/book-20.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-20.png>) | Evidence | Image rendered from final PDF page 20, “Proof the book, not only the cover”, to check the printed layout. |
| [evidence/pdf-review/book-21.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-21.png>) | Evidence | Image rendered from final PDF page 21, “Read it at the intended distance”, to check the printed layout. |
| [evidence/pdf-review/book-22.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-22.png>) | Evidence | Image rendered from final PDF page 22, “A small team can maintain this”, to check the printed layout. |
| [evidence/pdf-review/book-23.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-23.png>) | Evidence | Image rendered from final PDF page 23, “Sources stay editable”, to check the printed layout. |
| [evidence/pdf-review/book-24.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-24.png>) | Evidence | Image rendered from final PDF page 24, “Retain the foundation. Improve the use.”, to check the printed layout. |
| [evidence/pdf-review/book-25.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-25.png>) | Evidence | Image rendered from final PDF page 25, “Know what is ready”, to check the printed layout. |
| [evidence/pdf-review/book-26.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-26.png>) | Evidence | Image rendered from final PDF page 26, “Course information on paper”, to check the printed layout. |
| [evidence/pdf-review/book-27.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-27.png>) | Evidence | Image rendered from final PDF page 27, “A certificate must say what it means”, to check the printed layout. |
| [evidence/pdf-review/book-28.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-28.png>) | Evidence | Image rendered from final PDF page 28, “Make practice usable”, to check the printed layout. |
| [evidence/pdf-review/book-29.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-29.png>) | Evidence | Image rendered from final PDF page 29, “Institutional correspondence”, to check the printed layout. |
| [evidence/pdf-review/book-30.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-30.png>) | Evidence | Image rendered from final PDF page 30, “Teach with a clear slide”, to check the printed layout. |
| [evidence/pdf-review/book-31.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-31.png>) | Evidence | Image rendered from final PDF page 31, “Guide people and identify roles”, to check the printed layout. |
| [evidence/pdf-review/book-32.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-32.png>) | Evidence | Image rendered from final PDF page 32, “Start from the current master”, to check the printed layout. |
| [evidence/pdf-review/book-cover.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-cover.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the B5 workbook front cover. |
| [evidence/pdf-review/book-interior.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-interior.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the B5 workbook exercise page. |
| [evidence/pdf-review/book-wrap.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/book-wrap.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the B5 book wrap with back, front and an 8 mm sample spine. |
| [evidence/pdf-review/business-card-back.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/business-card-back.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the business card contact side with staff and contact fields. |
| [evidence/pdf-review/business-card.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/business-card.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the business card showing the academy identity on the front. |
| [evidence/pdf-review/certificate.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/certificate.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the landscape sample completion certificate marked invalid for issue. |
| [evidence/pdf-review/directional-sign.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/directional-sign.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the directional sign with an arrow and destination. |
| [evidence/pdf-review/event-backdrop.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/event-backdrop.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the stage backdrop for a 3 × 2 m event display. |
| [evidence/pdf-review/event-poster.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/event-poster.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the A3 workshop poster with a place for confirmed event details. |
| [evidence/pdf-review/letterhead.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/letterhead.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the A4 institutional letterhead. |
| [evidence/pdf-review/roll-up.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/roll-up.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the 850 × 2000 mm roll-up banner. |
| [evidence/pdf-review/worksheet.rgb-1.png](<brand/GoldenEye-Brand-System-v0.3/evidence/pdf-review/worksheet.rgb-1.png>) | Evidence | First and only page rendered from the final print PDF for the A4 classroom attendance-practice worksheet. |

### Build and verification tools (7)

| File | Use | Purpose |
| --- | --- | --- |
| [tools/build_package.py](<brand/GoldenEye-Brand-System-v0.3/tools/build_package.py>) | Tool | Compiles source chapters, data and templates into brand documentation and examples and protects edited outputs. |
| [tools/create_manifest.py](<brand/GoldenEye-Brand-System-v0.3/tools/create_manifest.py>) | Tool | Writes the release inventory and SHA-256 values after the package files are ready. |
| [tools/finalize_pdfs.py](<brand/GoldenEye-Brand-System-v0.3/tools/finalize_pdfs.py>) | Tool | Sets precise print-page boxes and adds navigation and metadata to the final book. |
| [tools/inspection_sheets.py](<brand/GoldenEye-Brand-System-v0.3/tools/inspection_sheets.py>) | Tool | Renders the final PDFs to images and assembles contact sheets for visual inspection. |
| [tools/README.md](<brand/GoldenEye-Brand-System-v0.3/tools/README.md>) | Tool | Documents the build and inspection commands, font inputs and runtime requirements. |
| [tools/render_verify.cjs](<brand/GoldenEye-Brand-System-v0.3/tools/render_verify.cjs>) | Tool | Renders the browser examples and PDFs and checks layout and interactions. Looks for fonts in the sibling v0.1 ZIP. |
| [tools/verify_package.py](<brand/GoldenEye-Brand-System-v0.3/tools/verify_package.py>) | Tool | Checks the delivered package, local references, PDF geometry, source hashes and optional repeated builds. |

## Editable pilot

Root `docs/brand/GoldenEye-v0.3-Editable-Pilot/`. All 92 paths also appear inside `GoldenEye-v0.3-Editable-Pilot.zip` under its `GoldenEye-v0.3-Editable-Pilot/` prefix. Course #11 is computer and office skills, #6 is beginner Korean and #1 is IELTS preparation.

### Launch, editing and instructions (7)

| File | Use | Purpose |
| --- | --- | --- |
| [editor.html](<brand/GoldenEye-v0.3-Editable-Pilot/editor.html>) | Pilot | Built Course studio page where staff edit the three course records and preview the resulting ad and course page. |
| [index.html](<brand/GoldenEye-v0.3-Editable-Pilot/index.html>) | Pilot | Pilot review gallery with downloadable ads, mobile pages and historical comparisons. |
| [package.json](<brand/GoldenEye-v0.3-Editable-Pilot/package.json>) | Pilot | Node settings and script shortcuts for the standalone pilot’s build, render and tests. |
| [README.md](<brand/GoldenEye-v0.3-Editable-Pilot/README.md>) | Pilot | Overview of the editable pilot, its three course records and the starter workflow. |
| [STAFF_GUIDE.md](<brand/GoldenEye-v0.3-Editable-Pilot/STAFF_GUIDE.md>) | Pilot | Explains Save, browser storage, JSON backup and import, fee display, and generating updated artwork. |
| [Start-Pilot.cmd](<brand/GoldenEye-v0.3-Editable-Pilot/Start-Pilot.cmd>) | Pilot | Windows launcher for the pilot’s read-only local server and browser editor. |
| [TECHNICAL_HANDOFF.md](<brand/GoldenEye-v0.3-Editable-Pilot/TECHNICAL_HANDOFF.md>) | Pilot | Describes the data schema, approval rules, public exports, build tools and tests for maintaining the editor. |

### Pilot inputs (2)

| File | Use | Purpose |
| --- | --- | --- |
| [data/brand-tokens.json](<brand/GoldenEye-v0.3-Editable-Pilot/data/brand-tokens.json>) | Pilot | Pilot-local copy of the brand-system token file. It matched the master JSON byte for byte at inventory time. |
| [data/courses.json](<brand/GoldenEye-v0.3-Editable-Pilot/data/courses.json>) | Pilot | Editable pilot records for Computer/office #11, Korean #6 and IELTS #1. Supplies the demo titles, exercises, draft offers and display modes. |

### Editable pilot sources (8)

| File | Use | Purpose |
| --- | --- | --- |
| [source/ad.html](<brand/GoldenEye-v0.3-Editable-Pilot/source/ad.html>) | Pilot | Editable HTML shell that loads the shared renderer for the 1080 × 1350 ad. |
| [source/course.html](<brand/GoldenEye-v0.3-Editable-Pilot/source/course.html>) | Pilot | Editable HTML shell for the standalone course page and simulated inquiry. |
| [source/domain.js](<brand/GoldenEye-v0.3-Editable-Pilot/source/domain.js>) | Pilot | Editable validation, approval, public-data and persistence rules shared by editor and builder. |
| [source/editor.html](<brand/GoldenEye-v0.3-Editable-Pilot/source/editor.html>) | Pilot | Editable markup for the staff form, save controls and live preview workspace. |
| [source/editor.js](<brand/GoldenEye-v0.3-Editable-Pilot/source/editor.js>) | Pilot | Editable behavior for course switching, validation, local Save, backups, imports and preview updates. |
| [source/gallery.html](<brand/GoldenEye-v0.3-Editable-Pilot/source/gallery.html>) | Pilot | Editable source of the pilot review gallery and its historical comparison. |
| [source/pilot.css](<brand/GoldenEye-v0.3-Editable-Pilot/source/pilot.css>) | Pilot | Editable visual layout for the editor, ad, demo page and gallery. |
| [source/render.js](<brand/GoldenEye-v0.3-Editable-Pilot/source/render.js>) | Pilot | Editable ad and course-page markup, course selection, contact states and simulated inquiry feedback. |

### Comparison artwork and crest (3)

| File | Use | Purpose |
| --- | --- | --- |
| [assets/reference/crest-original.png](<brand/GoldenEye-v0.3-Editable-Pilot/assets/reference/crest-original.png>) | Pilot | Official-site crest artwork copied byte for byte into the pilot for its ads, pages and editor. |
| [assets/reference/historical-v01-ad.png](<brand/GoldenEye-v0.3-Editable-Pilot/assets/reference/historical-v01-ad.png>) | Historical | Historical v0.1 ad shown as the earlier reference in the pilot gallery. Its bytes match the archived course-ad-01.png. |
| [assets/reference/v03-course-ad.png](<brand/GoldenEye-v0.3-Editable-Pilot/assets/reference/v03-course-ad.png>) | Pilot | Original delivered v0.3 ad used for comparison against the pilot’s editable ad. |

### Browser runtime files and font sources (8)

| File | Use | Purpose |
| --- | --- | --- |
| [assets/domain.js](<brand/GoldenEye-v0.3-Editable-Pilot/assets/domain.js>) | Pilot | Runtime copy of the course validation, offer-display and browser persistence logic loaded by the editor and previews. |
| [assets/editor.js](<brand/GoldenEye-v0.3-Editable-Pilot/assets/editor.js>) | Pilot | Runtime copy of the staff editor behavior for editing, saving, importing and exporting records. |
| [assets/FONT_SOURCES.json](<brand/GoldenEye-v0.3-Editable-Pilot/assets/FONT_SOURCES.json>) | Pilot | Copy of v0.3’s font source URLs, license information and expected hashes used for the pilot renders. |
| [assets/pilot.css](<brand/GoldenEye-v0.3-Editable-Pilot/assets/pilot.css>) | Pilot | Built styling for the editor, ad, demo course page and pilot gallery. |
| [assets/public-data.js](<brand/GoldenEye-v0.3-Editable-Pilot/assets/public-data.js>) | Pilot | Generated customer-facing course fields loaded by the ad and page views. |
| [assets/render.js](<brand/GoldenEye-v0.3-Editable-Pilot/assets/render.js>) | Pilot | Runtime rendering code used by the ad, demo course page and local inquiry interaction. |
| [assets/seed.js](<brand/GoldenEye-v0.3-Editable-Pilot/assets/seed.js>) | Pilot | Starting staff dataset embedded for the browser editor. Includes draft fields and internal notes. |
| [assets/tokens.css](<brand/GoldenEye-v0.3-Editable-Pilot/assets/tokens.css>) | Pilot | Browser font declarations and CSS variables generated from the pilot’s copy of the brand tokens. |

### Pilot font notices (3)

| File | Use | Purpose |
| --- | --- | --- |
| [assets/licenses/Inter-OFL.txt](<brand/GoldenEye-v0.3-Editable-Pilot/assets/licenses/Inter-OFL.txt>) | Pilot | SIL Open Font License for Inter, copied into the pilot with its typography provenance. |
| [assets/licenses/NotoSansDevanagari-OFL.txt](<brand/GoldenEye-v0.3-Editable-Pilot/assets/licenses/NotoSansDevanagari-OFL.txt>) | Pilot | SIL Open Font License for Noto Sans Devanagari, copied into the pilot with its typography provenance. |
| [assets/licenses/Outfit-OFL.txt](<brand/GoldenEye-v0.3-Editable-Pilot/assets/licenses/Outfit-OFL.txt>) | Pilot | SIL Open Font License for Outfit, copied into the pilot with its typography provenance. |

### Built interactive views (2)

| File | Use | Purpose |
| --- | --- | --- |
| [views/ad.html](<brand/GoldenEye-v0.3-Editable-Pilot/views/ad.html>) | Pilot | Built browser view of the selected course’s ad, loaded by the editor or opened from the gallery. |
| [views/course.html](<brand/GoldenEye-v0.3-Editable-Pilot/views/course.html>) | Pilot | Built browser view of the chosen teaching course with local inquiry simulation. |

### Pilot ads and public data (4)

| File | Use | Purpose |
| --- | --- | --- |
| [exports/course-1-ad-1080x1350.png](<brand/GoldenEye-v0.3-Editable-Pilot/exports/course-1-ad-1080x1350.png>) | Pilot | Full-size 1080 × 1350 sample advertisement for IELTS preparation (Course #1). |
| [exports/course-6-ad-1080x1350.png](<brand/GoldenEye-v0.3-Editable-Pilot/exports/course-6-ad-1080x1350.png>) | Pilot | Full-size 1080 × 1350 sample advertisement for beginner Korean (Course #6). |
| [exports/course-11-ad-1080x1350.png](<brand/GoldenEye-v0.3-Editable-Pilot/exports/course-11-ad-1080x1350.png>) | Pilot | Full-size 1080 × 1350 sample advertisement for computer and office skills (Course #11). |
| [exports/public-course-data.json](<brand/GoldenEye-v0.3-Editable-Pilot/exports/public-course-data.json>) | Pilot | Export of the pilot course fields that can appear in customer artwork, with staff notes and draft offers excluded. |

### Screen-size previews (24)

| File | Use | Purpose |
| --- | --- | --- |
| [previews/ad-1-320.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/ad-1-320.png>) | Pilot | 320 px phone-size rendering of the IELTS preparation (Course #1) advertisement. |
| [previews/ad-1-390.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/ad-1-390.png>) | Pilot | 390 px phone-size rendering of the IELTS preparation (Course #1) advertisement. |
| [previews/ad-6-320.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/ad-6-320.png>) | Pilot | 320 px phone-size rendering of the beginner Korean (Course #6) advertisement. |
| [previews/ad-6-390.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/ad-6-390.png>) | Pilot | 390 px phone-size rendering of the beginner Korean (Course #6) advertisement. |
| [previews/ad-11-320.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/ad-11-320.png>) | Pilot | 320 px phone-size rendering of the computer and office skills (Course #11) advertisement. |
| [previews/ad-11-390.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/ad-11-390.png>) | Pilot | 390 px phone-size rendering of the computer and office skills (Course #11) advertisement. |
| [previews/course-1-320.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-1-320.png>) | Pilot | Full-page capture of the IELTS preparation (Course #1) page at 320 px wide. |
| [previews/course-1-390-first.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-1-390-first.png>) | Pilot | First-screen crop of the IELTS preparation (Course #1) page at 390 px wide. |
| [previews/course-1-390.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-1-390.png>) | Pilot | Full-page capture of the IELTS preparation (Course #1) page at 390 px wide. |
| [previews/course-1-1440.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-1-1440.png>) | Pilot | Full-page capture of the IELTS preparation (Course #1) page at 1440 px wide. |
| [previews/course-6-320.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-6-320.png>) | Pilot | Full-page capture of the beginner Korean (Course #6) page at 320 px wide. |
| [previews/course-6-390-first.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-6-390-first.png>) | Pilot | First-screen crop of the beginner Korean (Course #6) page at 390 px wide. |
| [previews/course-6-390.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-6-390.png>) | Pilot | Full-page capture of the beginner Korean (Course #6) page at 390 px wide. |
| [previews/course-6-1440.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-6-1440.png>) | Pilot | Full-page capture of the beginner Korean (Course #6) page at 1440 px wide. |
| [previews/course-11-320.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-11-320.png>) | Pilot | Full-page capture of the computer and office skills (Course #11) page at 320 px wide. |
| [previews/course-11-390-first.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-11-390-first.png>) | Pilot | First-screen crop of the computer and office skills (Course #11) page at 390 px wide. |
| [previews/course-11-390.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-11-390.png>) | Pilot | Full-page capture of the computer and office skills (Course #11) page at 390 px wide. |
| [previews/course-11-1440.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/course-11-1440.png>) | Pilot | Full-page capture of the computer and office skills (Course #11) page at 1440 px wide. |
| [previews/editor-320.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/editor-320.png>) | Pilot | Browser screenshot of the staff course editor at 320 px wide. |
| [previews/editor-390.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/editor-390.png>) | Pilot | Browser screenshot of the staff course editor at 390 px wide. |
| [previews/editor-1440.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/editor-1440.png>) | Pilot | Browser screenshot of the staff course editor at 1440 px wide. |
| [previews/index-320.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/index-320.png>) | Pilot | Browser screenshot of the pilot review gallery at 320 px wide. |
| [previews/index-390.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/index-390.png>) | Pilot | Browser screenshot of the pilot review gallery at 390 px wide. |
| [previews/index-1440.png](<brand/GoldenEye-v0.3-Editable-Pilot/previews/index-1440.png>) | Pilot | Browser screenshot of the pilot review gallery at 1440 px wide. |

### Pilot test and delivery evidence (16)

| File | Use | Purpose |
| --- | --- | --- |
| [evidence/artifact-results.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/artifact-results.json>) | Pilot | Recorded pilot artifact checks for geometry, links, hashes, contrast and original-file preservation. |
| [evidence/browser-test-results.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/browser-test-results.json>) | Pilot | Results of browser tests for saving, reopening, JSON round trips, validation and inquiry simulation. |
| [evidence/clean-zip-results.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/clean-zip-results.json>) | Pilot | Results from extracting a delivery ZIP, using the editor and rebuilding artwork in a clean directory. |
| [evidence/contrast-results.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/contrast-results.json>) | Pilot | Contrast measurements for the text, actions and control boundaries in the pilot. |
| [evidence/generated-hashes.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/generated-hashes.json>) | Pilot | Hashes the pilot builder uses to detect edits to generated files before replacing them. |
| [evidence/integration-results.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/integration-results.json>) | Pilot | Results from running both builders in isolated copies and checking that saved content, layout and token changes reached exports. |
| [evidence/last-build.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/last-build.json>) | Pilot | Identifies the input JSON, its hash and the outputs of the most recently recorded build. |
| [evidence/package-manifest.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/package-manifest.json>) | Pilot | Delivery inventory with sizes, hashes, roles and intended use of pilot files. |
| [evidence/preservation-before.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/preservation-before.json>) | Pilot | Snapshot of original project and brand file hashes used to check preservation when building the pilot. |
| [evidence/preservation-results.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/preservation-results.json>) | Pilot | Recorded preservation outcome and project revision at the 11 November pilot handoff. |
| [evidence/QA_REPORT.md](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/QA_REPORT.md>) | Pilot | Human-readable account of what was verified in the pilot release and what still requires confirmation. |
| [evidence/readiness.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/readiness.json>) | Pilot | Records the intended local use and factual, rights, language and placement conditions for publication. |
| [evidence/render-results.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/render-results.json>) | Pilot | Browser layout and native ad export measurements, including viewport, font and overflow checks. |
| [evidence/source-review.json](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/source-review.json>) | Pilot | Provenance note covering the v0.3 source, the earlier Gemini proof and course IDs used for review. |
| [evidence/unit-tests.tap](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/unit-tests.tap>) | Pilot | Text output from the pilot’s JavaScript unit tests. |
| [evidence/visual-inspection.png](<brand/GoldenEye-v0.3-Editable-Pilot/evidence/visual-inspection.png>) | Pilot | Contact sheet showing the three exported ads beside a matching mobile course page. |

### Additional visual review crops (3)

| File | Use | Purpose |
| --- | --- | --- |
| [output/playwright/review-editor-320.png](<brand/GoldenEye-v0.3-Editable-Pilot/output/playwright/review-editor-320.png>) | Pilot | Inspection crop of the staff editor at 320 px wide used for the release review. |
| [output/playwright/review-editor-1440.png](<brand/GoldenEye-v0.3-Editable-Pilot/output/playwright/review-editor-1440.png>) | Pilot | Inspection crop of the staff editor at 1440 px wide used for the release review. |
| [output/playwright/review-index-1440.png](<brand/GoldenEye-v0.3-Editable-Pilot/output/playwright/review-index-1440.png>) | Pilot | Inspection crop of the pilot gallery at 1440 px wide used for the release review. |

### Pilot policy tests (1)

| File | Use | Purpose |
| --- | --- | --- |
| [tests/domain.test.cjs](<brand/GoldenEye-v0.3-Editable-Pilot/tests/domain.test.cjs>) | Pilot | Unit tests covering the pilot’s course records, approval rules, persistence and inquiry validation. |

### Local build, import, server and verification commands (11)

| File | Use | Purpose |
| --- | --- | --- |
| [tools/browser_runtime.cjs](<brand/GoldenEye-v0.3-Editable-Pilot/tools/browser_runtime.cjs>) | Pilot | Locates the browser and fonts and serves local file content for repeatable browser tests and rendering. |
| [tools/browser_tests.cjs](<brand/GoldenEye-v0.3-Editable-Pilot/tools/browser_tests.cjs>) | Pilot | Exercises staff saves, course switching, reimport, contact links, accessible validation and mobile behavior. |
| [tools/build_package.py](<brand/GoldenEye-v0.3-Editable-Pilot/tools/build_package.py>) | Pilot | Python command-line entry point for the pilot’s Node builder. |
| [tools/build.cjs](<brand/GoldenEye-v0.3-Editable-Pilot/tools/build.cjs>) | Pilot | Builds the browser editor, views, public data and CSS from saved records and editable sources. |
| [tools/clean_zip_test.py](<brand/GoldenEye-v0.3-Editable-Pilot/tools/clean_zip_test.py>) | Pilot | Checks the staff workflow and server from a newly extracted pilot ZIP. |
| [tools/import_data.cjs](<brand/GoldenEye-v0.3-Editable-Pilot/tools/import_data.cjs>) | Pilot | Validates a staff JSON export, backs up the existing course file and imports the records as the pilot’s build input. |
| [tools/import_data.py](<brand/GoldenEye-v0.3-Editable-Pilot/tools/import_data.py>) | Pilot | Python command-line entry point for importing staff JSON into the pilot’s course file. |
| [tools/integration_tests.py](<brand/GoldenEye-v0.3-Editable-Pilot/tools/integration_tests.py>) | Pilot | Tests both the pilot and original v0.3 builders in disposable copies with edited inputs. |
| [tools/render_verify.cjs](<brand/GoldenEye-v0.3-Editable-Pilot/tools/render_verify.cjs>) | Pilot | Renders the three native ad PNGs and responsive screenshots and checks that content fits. |
| [tools/serve.py](<brand/GoldenEye-v0.3-Editable-Pilot/tools/serve.py>) | Pilot | Starts the pilot’s read-only local HTTP server for the staff editor. |
| [tools/verify_package.py](<brand/GoldenEye-v0.3-Editable-Pilot/tools/verify_package.py>) | Pilot | Checks delivered files, links, geometry, generated hashes, public fields and preservation evidence. |

## Archived v01 file members

Archive `docs/brand/GoldenEye-Brand-System-v0.1.zip`, inner folder `GoldenEye-Brand-System-v0.1/`. The following 199 files exist inside the ZIP. Directory placeholders are excluded. There is no separate expanded v0.1 folder here.

### Earlier standards and handoff (20)

| File | Use | Purpose |
| --- | --- | --- |
| `00_EXISTING_BRAND_AUDIT.md` | Historical | Baseline assessment of the website identity, original assets and the evidence available when v0.1 was developed. |
| `01_BRAND_STRATEGY_AND_POSITIONING.md` | Historical | Initial positioning, audience and value-proposition proposal. |
| `02_VISUAL_IDENTITY_GUIDELINES.md` | Historical | Early recommendations for crest use, color, type and layout. |
| `03_BRAND_VOICE_AND_MESSAGING.md` | Historical | Earlier voice, tagline options, claims and messaging guidance. |
| `04_DIGITAL_AND_UI_BRAND_SYSTEM.md` | Historical | First proposed web and UI component, accessibility and course-page standards. |
| `05_MARKETING_AND_SOCIAL_MEDIA_GUIDELINES.md` | Historical | Earlier rules for campaign creative, advertising and social media. |
| `06_BOOKS_ACADEMIC_MATERIALS_AND_CERTIFICATES.md` | Historical | Original proposals for academic publications, workbooks and certificates. |
| `07_EVENTS_SIGNAGE_AND_PRINT_APPLICATIONS.md` | Historical | Early event, stationery, signage and print application specifications. |
| `08_BRAND_GOVERNANCE_AND_SOP.md` | Historical | Original roles, approvals, asset handling and review procedure. |
| `09_TEMPLATE_AND_ASSET_CATALOGUE.md` | Historical | Guide to v0.1’s 22 HTML specimens and supporting assets. |
| `10_BRAND_IMPROVEMENT_AND_APPROVAL_ROADMAP.md` | Historical | Historical proposed sequence for decisions, reviews and alignment with project phases. |
| `BRAND_ASSET_INVENTORY.csv` | Historical | Original stocktake of project artwork, dimensions, hashes, quality and rights observations. |
| `BRAND_DECISION_REGISTER.md` | Historical | Record of design questions open at v0.1 and the proposed decisions. |
| `BRAND_QA_CHECKLIST.md` | Historical | Checklist used for design and release review in the first package. |
| `BRAND_TOKENS.json` | Historical | Machine-readable original proposal for colors, type, spacing and brand roles. |
| `EXECUTIVE_REVIEW.md` | Historical | Summary of v0.1 for the academy’s review at the time. |
| `GOLDEN_EYE_BRAND_QUICK_REFERENCE.md` | Historical | Short reference sheet for the first brand proposal. |
| `GOLDEN_EYE_MASTER_BRAND_GUIDELINES.md` | Historical | Consolidated text of the v0.1 guidelines. |
| `index.html` | Historical | Entry page for browsing the earlier design gallery. |
| `README.md` | Historical | Orientation and file/use instructions delivered with v0.1. |

### Original reference artwork in the archive (4)

| File | Use | Purpose |
| --- | --- | --- |
| `artwork-references/apple-touch-existing.png` | Historical | Apple touch icon copied from the project for the original identity review. |
| `artwork-references/crest-original.png` | Historical | Copy of the website crest preserved with the first proposal. |
| `artwork-references/favicon-existing.ico` | Historical | Windows/browser favicon reference retained in v0.1. |
| `artwork-references/favicon-existing.svg` | Historical | SVG favicon reference containing raster artwork, retained with the first proposal. |

### Archived fonts and notices (7)

| File | Use | Purpose |
| --- | --- | --- |
| `fonts/FONT_MANIFEST.json` | Historical | Source URLs, hashes and license information for the three archived font files. |
| `fonts/Inter-OFL.txt` | Historical | SIL Open Font License accompanying the archived Inter font. |
| `fonts/Inter.ttf` | Font input | Inter font binary. Both current renderers can load these exact bytes from the archive to reproduce the body typography. |
| `fonts/NotoSansDevanagari-OFL.txt` | Historical | SIL Open Font License accompanying the archived Noto Sans Devanagari font. |
| `fonts/NotoSansDevanagari.ttf` | Font input | Noto Sans Devanagari font binary. Both current renderers can load these exact bytes from the archive to reproduce the Nepali typography. |
| `fonts/Outfit-OFL.txt` | Historical | SIL Open Font License accompanying the archived Outfit font. |
| `fonts/Outfit.ttf` | Font input | Outfit font binary. Both current renderers can load these exact bytes from the archive to reproduce the heading typography. |

### Earlier templates and template metadata (26)

| File | Use | Purpose |
| --- | --- | --- |
| `templates/a4-flyer.html` | Historical | Earlier editable HTML specimen for a4 brochure and flyer. |
| `templates/avatar-favicon.html` | Historical | Earlier editable HTML specimen for avatar and existing favicon references. |
| `templates/book-cover.html` | Historical | Earlier editable HTML specimen for editable book-cover concept. |
| `templates/book-production-ticket.json` | Historical | Original print production form for recording dimensions, stock, cover and binding information. |
| `templates/brand.css` | Historical | Shared styling of the v0.1 template family. |
| `templates/business-card.html` | Historical | Earlier editable HTML specimen for business card, front and back. |
| `templates/catalogue.json` | Historical | Machine-readable v0.1 list of template names, canvases and preview paths. |
| `templates/certificate.html` | Historical | Earlier editable HTML specimen for provisional certificate. |
| `templates/course-ad.html` | Historical | Earlier editable HTML specimen for course advertisement. |
| `templates/creative-brief.json` | Historical | Initial reusable brief used to commission an individual design. |
| `templates/digital-reference.html` | Historical | Earlier editable HTML specimen for digital color and type reference. |
| `templates/email-signature.html` | Historical | Earlier editable HTML specimen for email header and signature. |
| `templates/event-backdrop.html` | Historical | Earlier editable HTML specimen for event backdrop concept. |
| `templates/event-poster.html` | Historical | Earlier editable HTML specimen for event poster. |
| `templates/identity-presentation.html` | Historical | Earlier editable HTML specimen for primary identity presentation. |
| `templates/landing-page.html` | Historical | Earlier editable HTML specimen for website / landing identity application. |
| `templates/letterhead.html` | Historical | Earlier editable HTML specimen for letterhead. |
| `templates/logo-usage.html` | Historical | Earlier editable HTML specimen for genuine artwork and usage. |
| `templates/og-image.html` | Historical | Earlier editable HTML specimen for social / og image concept. |
| `templates/presentation-content.html` | Historical | Earlier editable HTML specimen for presentation content example. |
| `templates/presentation-title.html` | Historical | Earlier editable HTML specimen for presentation title example. |
| `templates/social-square.html` | Historical | Earlier editable HTML specimen for course-choice social square. |
| `templates/story.html` | Historical | Earlier editable HTML specimen for vertical story. |
| `templates/video-frames.html` | Historical | Earlier editable HTML specimen for video lower third and outro. |
| `templates/workbook-spread.html` | Historical | Earlier editable HTML specimen for workbook interior spread. |
| `templates/youtube-thumbnail.html` | Historical | Earlier editable HTML specimen for youtube thumbnail concept. |

### Earlier exported book (2)

| File | Use | Purpose |
| --- | --- | --- |
| `exports/GOLDEN_EYE_MASTER_BRAND_BOOK_v0.1.pdf` | Historical | 51-page illustrated book from the original proposal. |
| `exports/master-brand-book.html` | Historical | HTML version of the earlier master book used for browser viewing and export. |

### Earlier design and gallery previews (43)

| File | Use | Purpose |
| --- | --- | --- |
| `previews/a4-flyer-01.png` | Historical | Rendered v0.1 preview for a4 brochure and flyer. |
| `previews/avatar-favicon-desktop.png` | Historical | Desktop preview of the earlier avatar and existing favicon references. |
| `previews/avatar-favicon-mobile.png` | Historical | Mobile preview of the earlier avatar and existing favicon references. |
| `previews/book-cover-01.png` | Historical | Rendered v0.1 preview for editable book-cover concept. |
| `previews/business-card-01.png` | Historical | Earlier business card preview showing the front. |
| `previews/business-card-02.png` | Historical | Earlier business card preview showing the back. |
| `previews/business-card-combined.png` | Historical | Both faces of the earlier business card in one review image. |
| `previews/certificate-01.png` | Historical | Rendered v0.1 preview for provisional certificate. |
| `previews/course-ad-01.png` | Historical | Original course ad. The editable pilot retains an exact copy as historical-v01-ad.png for comparison. |
| `previews/digital-reference-desktop.png` | Historical | Desktop preview of the earlier digital color and type reference. |
| `previews/digital-reference-mobile.png` | Historical | Mobile preview of the earlier digital color and type reference. |
| `previews/email-signature-01.png` | Historical | Rendered v0.1 preview for email header and signature. |
| `previews/event-backdrop-01.png` | Historical | Rendered v0.1 preview for event backdrop concept. |
| `previews/event-poster-01.png` | Historical | Rendered v0.1 preview for event poster. |
| `previews/gallery-desktop-first.png` | Historical | First-screen screenshot of the original gallery in its desktop layout. |
| `previews/gallery-desktop.png` | Historical | Full-page screenshot of the original gallery in its desktop layout. |
| `previews/gallery-mobile-first.png` | Historical | First-screen screenshot of the original gallery in its mobile layout. |
| `previews/gallery-mobile.png` | Historical | Full-page screenshot of the original gallery in its mobile layout. |
| `previews/identity-presentation-01.png` | Historical | Earlier primary identity presentation preview showing the cover. |
| `previews/identity-presentation-02.png` | Historical | Earlier primary identity presentation preview showing the observed source identity. |
| `previews/identity-presentation-03.png` | Historical | Earlier primary identity presentation preview showing the recommended direction. |
| `previews/identity-presentation-04.png` | Historical | Earlier primary identity presentation preview showing the academy and course naming. |
| `previews/identity-presentation-05.png` | Historical | Earlier primary identity presentation preview showing the role of gold. |
| `previews/identity-presentation-06.png` | Historical | Earlier primary identity presentation preview showing the typography. |
| `previews/identity-presentation-07.png` | Historical | Earlier primary identity presentation preview showing the visible learning. |
| `previews/identity-presentation-08.png` | Historical | Earlier primary identity presentation preview showing the support for public claims. |
| `previews/identity-presentation-09.png` | Historical | Earlier primary identity presentation preview showing the operation and approval. |
| `previews/landing-page-desktop.png` | Historical | Desktop preview of the earlier website / landing identity application. |
| `previews/landing-page-mobile.png` | Historical | Mobile preview of the earlier website / landing identity application. |
| `previews/letterhead-01.png` | Historical | Rendered v0.1 preview for letterhead. |
| `previews/logo-usage-desktop.png` | Historical | Desktop preview of the earlier genuine artwork and usage. |
| `previews/logo-usage-mobile.png` | Historical | Mobile preview of the earlier genuine artwork and usage. |
| `previews/og-image-01.png` | Historical | Rendered v0.1 preview for social / og image concept. |
| `previews/presentation-content-01.png` | Historical | Rendered v0.1 preview for presentation content example. |
| `previews/presentation-title-01.png` | Historical | Rendered v0.1 preview for presentation title example. |
| `previews/social-square-01.png` | Historical | Rendered v0.1 preview for course-choice social square. |
| `previews/story-01.png` | Historical | Rendered v0.1 preview for vertical story. |
| `previews/video-frames-01.png` | Historical | Earlier video lower third and outro preview showing the lower third. |
| `previews/video-frames-02.png` | Historical | Earlier video lower third and outro preview showing the outro. |
| `previews/workbook-spread-01.png` | Historical | Earlier workbook interior spread preview showing the first exercise page. |
| `previews/workbook-spread-02.png` | Historical | Earlier workbook interior spread preview showing the second exercise page. |
| `previews/workbook-spread-combined.png` | Historical | Both workbook pages in one review image. |
| `previews/youtube-thumbnail-01.png` | Historical | Rendered v0.1 preview for youtube thumbnail concept. |

### Earlier release records and sheets (28)

| File | Use | Purpose |
| --- | --- | --- |
| `evidence/artifact-check-results.json` | Historical | Delivery check results for the original v0.1 files. |
| `evidence/browser-results.json` | Historical | Recorded browser, viewport and rendering checks for the first package. |
| `evidence/contrast-results.json` | Historical | Historical measurements of the v0.1 foreground and background pairs. |
| `evidence/design-all-pages-01.jpg` | Historical | Contact sheet 1 of the v0.1 design previews. |
| `evidence/design-all-pages-02.jpg` | Historical | Contact sheet 2 of the v0.1 design previews. |
| `evidence/design-all-pages-03.jpg` | Historical | Contact sheet 3 of the v0.1 design previews. |
| `evidence/design-all-pages-04.jpg` | Historical | Contact sheet 4 of the v0.1 design previews. |
| `evidence/design-all-pages-05.jpg` | Historical | Contact sheet 5 of the v0.1 design previews. |
| `evidence/design-all-pages-06.jpg` | Historical | Contact sheet 6 of the v0.1 design previews. |
| `evidence/design-all-pages-07.jpg` | Historical | Contact sheet 7 of the v0.1 design previews. |
| `evidence/package-artifact-manifest.json` | Historical | Inventory of artifacts produced for the first release. |
| `evidence/pdf-all-pages-01.jpg` | Historical | Contact sheet 1 of the v0.1 PDF pages. Covers pages 1–6. |
| `evidence/pdf-all-pages-02.jpg` | Historical | Contact sheet 2 of the v0.1 PDF pages. Covers pages 7–12. |
| `evidence/pdf-all-pages-03.jpg` | Historical | Contact sheet 3 of the v0.1 PDF pages. Covers pages 13–18. |
| `evidence/pdf-all-pages-04.jpg` | Historical | Contact sheet 4 of the v0.1 PDF pages. Covers pages 19–24. |
| `evidence/pdf-all-pages-05.jpg` | Historical | Contact sheet 5 of the v0.1 PDF pages. Covers pages 25–30. |
| `evidence/pdf-all-pages-06.jpg` | Historical | Contact sheet 6 of the v0.1 PDF pages. Covers pages 31–36. |
| `evidence/pdf-all-pages-07.jpg` | Historical | Contact sheet 7 of the v0.1 PDF pages. Covers pages 37–42. |
| `evidence/pdf-all-pages-08.jpg` | Historical | Contact sheet 8 of the v0.1 PDF pages. Covers pages 43–48. |
| `evidence/pdf-all-pages-09.jpg` | Historical | Contact sheet 9 of the v0.1 PDF pages. Covers pages 49–51. |
| `evidence/preservation-after.json` | Historical | File-hash snapshot taken after the first package was created. |
| `evidence/preservation-before.json` | Historical | Original file hashes taken before creating the first package. |
| `evidence/SOURCES.md` | Historical | Source register for the first audit and design proposal. |
| `evidence/template-inspection-01.jpg` | Historical | Contact sheet 1 of the v0.1 template inspections. |
| `evidence/template-inspection-02.jpg` | Historical | Contact sheet 2 of the v0.1 template inspections. |
| `evidence/template-inspection-03.jpg` | Historical | Contact sheet 3 of the v0.1 template inspections. |
| `evidence/template-inspection-04.jpg` | Historical | Contact sheet 4 of the v0.1 template inspections. |
| `evidence/VERIFICATION_REPORT.md` | Historical | Written acceptance and verification record dated 28 October 2026. |

### Public and internal screens captured on 27 October (9)

| File | Use | Purpose |
| --- | --- | --- |
| `evidence/current/capture-provenance.json` | Historical | Records the origin and capture conditions of the 27 October public and admin screenshots. |
| `evidence/current/current-about-1440-first.png` | Historical | 27 October first-screen screenshot of the public About page at 1440 px wide. |
| `evidence/current/current-blog-390-first.png` | Historical | 27 October first-screen screenshot of the public blog at 390 px wide. |
| `evidence/current/current-cms-branding-1440-first.png` | Outside scope | 27 October first-screen screenshot of the CMS Branding screen at 1440 px wide. Internal administration evidence. Omit from a public website brand reading pack. |
| `evidence/current/current-cms-seo-1440-first.png` | Outside scope | 27 October first-screen screenshot of the CMS SEO screen at 1440 px wide. Internal administration evidence. Omit from a public website brand reading pack. |
| `evidence/current/current-course-390-first.png` | Historical | 27 October first-screen screenshot of the public course page at 390 px wide. |
| `evidence/current/current-course-1440-first.png` | Historical | 27 October first-screen screenshot of the public course page at 1440 px wide. |
| `evidence/current/current-home-390-first.png` | Historical | 27 October first-screen screenshot of the public homepage at 390 px wide. |
| `evidence/current/current-home-1440-first.png` | Historical | 27 October first-screen screenshot of the public homepage at 1440 px wide. |

### Evidence used for the first identity audit (3)

| File | Use | Purpose |
| --- | --- | --- |
| `evidence/source/asset-contact-sheet.jpg` | Historical | Contact sheet used to compare original project artwork during the first audit. |
| `evidence/source/color-usage.json` | Historical | Measured color usage used to derive the original palette recommendations. |
| `evidence/source/logo-measurements.json` | Historical | Pixel geometry, transparent bounds and print-resolution limits of the original crest. |

### Earlier book pages rendered as images (51)

| File | Use | Purpose |
| --- | --- | --- |
| `evidence/pdf-pages/brand-book-01.png` | Historical | Raster proof of the old PDF, page 1, covering cover. |
| `evidence/pdf-pages/brand-book-02.png` | Historical | Raster proof of the old PDF, page 2, covering how to use the book. |
| `evidence/pdf-pages/brand-book-03.png` | Historical | Raster proof of the old PDF, page 3, covering executive handoff. |
| `evidence/pdf-pages/brand-book-04.png` | Historical | Raster proof of the old PDF, page 4, covering existing-brand audit. |
| `evidence/pdf-pages/brand-book-05.png` | Historical | Raster proof of the old PDF, page 5, covering inventory of observed brand elements. |
| `evidence/pdf-pages/brand-book-06.png` | Historical | Raster proof of the old PDF, page 6, covering website layout and promotional treatments. |
| `evidence/pdf-pages/brand-book-07.png` | Historical | Raster proof of the old PDF, page 7, covering recommended positioning. |
| `evidence/pdf-pages/brand-book-08.png` | Historical | Raster proof of the old PDF, page 8, covering audience needs and evidence. |
| `evidence/pdf-pages/brand-book-09.png` | Historical | Raster proof of the old PDF, page 9, covering brand architecture and naming. |
| `evidence/pdf-pages/brand-book-10.png` | Historical | Raster proof of the old PDF, page 10, covering logo sources and identity rules. |
| `evidence/pdf-pages/brand-book-11.png` | Historical | Raster proof of the old PDF, page 11, covering crest reproduction and source recovery. |
| `evidence/pdf-pages/brand-book-12.png` | Historical | Raster proof of the old PDF, page 12, covering color contrast and usage. |
| `evidence/pdf-pages/brand-book-13.png` | Historical | Raster proof of the old PDF, page 13, covering type fallbacks and typography. |
| `evidence/pdf-pages/brand-book-14.png` | Historical | Raster proof of the old PDF, page 14, covering brand voice. |
| `evidence/pdf-pages/brand-book-15.png` | Historical | Raster proof of the old PDF, page 15, covering tagline options. |
| `evidence/pdf-pages/brand-book-16.png` | Historical | Raster proof of the old PDF, page 16, covering claims and supporting evidence. |
| `evidence/pdf-pages/brand-book-17.png` | Historical | Raster proof of the old PDF, page 17, covering digital and UI standards. |
| `evidence/pdf-pages/brand-book-18.png` | Historical | Raster proof of the old PDF, page 18, covering UI component specifications. |
| `evidence/pdf-pages/brand-book-19.png` | Historical | Raster proof of the old PDF, page 19, covering digital contact and email guidance. |
| `evidence/pdf-pages/brand-book-20.png` | Historical | Raster proof of the old PDF, page 20, covering campaign composition. |
| `evidence/pdf-pages/brand-book-21.png` | Historical | Raster proof of the old PDF, page 21, covering social and advertising formats. |
| `evidence/pdf-pages/brand-book-22.png` | Historical | Raster proof of the old PDF, page 22, covering educational publishing. |
| `evidence/pdf-pages/brand-book-23.png` | Historical | Raster proof of the old PDF, page 23, covering numbering, exercises and figure references. |
| `evidence/pdf-pages/brand-book-24.png` | Historical | Raster proof of the old PDF, page 24, covering teaching and attendance materials. |
| `evidence/pdf-pages/brand-book-25.png` | Historical | Raster proof of the old PDF, page 25, covering event and print production. |
| `evidence/pdf-pages/brand-book-26.png` | Historical | Raster proof of the old PDF, page 26, covering physical application dimensions. |
| `evidence/pdf-pages/brand-book-27.png` | Historical | Raster proof of the old PDF, page 27, covering brand governance and responsibilities. |
| `evidence/pdf-pages/brand-book-28.png` | Historical | Raster proof of the old PDF, page 28, covering approval and archiving workflow. |
| `evidence/pdf-pages/brand-book-29.png` | Historical | Raster proof of the old PDF, page 29, covering corrections and reprints. |
| `evidence/pdf-pages/brand-book-30.png` | Historical | Raster proof of the old PDF, page 30, covering template and asset catalogue. |
| `evidence/pdf-pages/brand-book-31.png` | Historical | Raster proof of the old PDF, page 31, covering template dimensions and uses. |
| `evidence/pdf-pages/brand-book-32.png` | Historical | Raster proof of the old PDF, page 32, covering iteration and approval roadmap. |
| `evidence/pdf-pages/brand-book-33.png` | Historical | Raster proof of the old PDF, page 33, covering alignment with Golden Eye project phases. |
| `evidence/pdf-pages/brand-book-34.png` | Historical | Raster proof of the old PDF, page 34, covering decision register. |
| `evidence/pdf-pages/brand-book-35.png` | Historical | Raster proof of the old PDF, page 35, covering quick reference. |
| `evidence/pdf-pages/brand-book-36.png` | Historical | Raster proof of the old PDF, page 36, covering QA checklist. |
| `evidence/pdf-pages/brand-book-37.png` | Historical | Raster proof of the old PDF, page 37, covering course-choice social square. |
| `evidence/pdf-pages/brand-book-38.png` | Historical | Raster proof of the old PDF, page 38, covering vertical story example. |
| `evidence/pdf-pages/brand-book-39.png` | Historical | Raster proof of the old PDF, page 39, covering course advertisement. |
| `evidence/pdf-pages/brand-book-40.png` | Historical | Raster proof of the old PDF, page 40, covering event poster. |
| `evidence/pdf-pages/brand-book-41.png` | Historical | Raster proof of the old PDF, page 41, covering event backdrop. |
| `evidence/pdf-pages/brand-book-42.png` | Historical | Raster proof of the old PDF, page 42, covering A4 brochure and flyer. |
| `evidence/pdf-pages/brand-book-43.png` | Historical | Raster proof of the old PDF, page 43, covering two-sided business card. |
| `evidence/pdf-pages/brand-book-44.png` | Historical | Raster proof of the old PDF, page 44, covering letterhead. |
| `evidence/pdf-pages/brand-book-45.png` | Historical | Raster proof of the old PDF, page 45, covering presentation title slide. |
| `evidence/pdf-pages/brand-book-46.png` | Historical | Raster proof of the old PDF, page 46, covering presentation content slide. |
| `evidence/pdf-pages/brand-book-47.png` | Historical | Raster proof of the old PDF, page 47, covering workbook cover. |
| `evidence/pdf-pages/brand-book-48.png` | Historical | Raster proof of the old PDF, page 48, covering workbook interior spread. |
| `evidence/pdf-pages/brand-book-49.png` | Historical | Raster proof of the old PDF, page 49, covering sample certificate. |
| `evidence/pdf-pages/brand-book-50.png` | Historical | Raster proof of the old PDF, page 50, covering email header and signature. |
| `evidence/pdf-pages/brand-book-51.png` | Historical | Raster proof of the old PDF, page 51, covering social link-preview graphic. |

### Original audit and build utilities (6)

| File | Use | Purpose |
| --- | --- | --- |
| `tools/audit_sources.py` | Historical | Collects project assets, measurements and retained screenshot evidence for the original review. |
| `tools/build_package.py` | Historical | Legacy generator for v0.1. It regenerates files that the old package describes as editable. |
| `tools/fetch_fonts.py` | Historical | Retrieves and records the fonts used to reproduce the first package. |
| `tools/inspection_sheets.py` | Historical | Assembles contact sheets of v0.1 book pages and design previews. |
| `tools/render_verify.cjs` | Historical | Renders and checks the original templates and produces browser evidence. |
| `tools/verify_package.py` | Historical | Validates the first package’s artifacts and original-source preservation. |

## Identical files

In addition to the two complete release ZIPs, 15 pairs of on-disk files share identical bytes. The following paths are relative to `docs/brand/`. Shared artwork, font notices and runtime copies each have a specific consumer. Removing an individual copy would require checking that consumer.

| File | Identical file | Reason both paths exist |
| --- | --- | --- |
| [GoldenEye-Brand-System-v0.3/09_BRAND_TOKENS.json](<brand/GoldenEye-Brand-System-v0.3/09_BRAND_TOKENS.json>) | [GoldenEye-v0.3-Editable-Pilot/data/brand-tokens.json](<brand/GoldenEye-v0.3-Editable-Pilot/data/brand-tokens.json>) | Master recommendation and pilot-local build input. |
| [GoldenEye-Brand-System-v0.3/assets/FONT_SOURCES.json](<brand/GoldenEye-Brand-System-v0.3/assets/FONT_SOURCES.json>) | [GoldenEye-v0.3-Editable-Pilot/assets/FONT_SOURCES.json](<brand/GoldenEye-v0.3-Editable-Pilot/assets/FONT_SOURCES.json>) | Both packages record the same font sources and hashes. |
| [GoldenEye-Brand-System-v0.3/assets/licenses/Inter-OFL.txt](<brand/GoldenEye-Brand-System-v0.3/assets/licenses/Inter-OFL.txt>) | [GoldenEye-v0.3-Editable-Pilot/assets/licenses/Inter-OFL.txt](<brand/GoldenEye-v0.3-Editable-Pilot/assets/licenses/Inter-OFL.txt>) | Each package includes its own copy of the applicable license notice. |
| [GoldenEye-Brand-System-v0.3/assets/licenses/NotoSansDevanagari-OFL.txt](<brand/GoldenEye-Brand-System-v0.3/assets/licenses/NotoSansDevanagari-OFL.txt>) | [GoldenEye-v0.3-Editable-Pilot/assets/licenses/NotoSansDevanagari-OFL.txt](<brand/GoldenEye-v0.3-Editable-Pilot/assets/licenses/NotoSansDevanagari-OFL.txt>) | Each package includes its own copy of the applicable license notice. |
| [GoldenEye-Brand-System-v0.3/assets/licenses/Outfit-OFL.txt](<brand/GoldenEye-Brand-System-v0.3/assets/licenses/Outfit-OFL.txt>) | [GoldenEye-v0.3-Editable-Pilot/assets/licenses/Outfit-OFL.txt](<brand/GoldenEye-v0.3-Editable-Pilot/assets/licenses/Outfit-OFL.txt>) | Each package includes its own copy of the applicable license notice. |
| [GoldenEye-Brand-System-v0.3/assets/reference/crest-original.png](<brand/GoldenEye-Brand-System-v0.3/assets/reference/crest-original.png>) | [GoldenEye-v0.3-Editable-Pilot/assets/reference/crest-original.png](<brand/GoldenEye-v0.3-Editable-Pilot/assets/reference/crest-original.png>) | Each standalone package includes the academy’s genuine crest. |
| [GoldenEye-Brand-System-v0.3/previews/course-ad.png](<brand/GoldenEye-Brand-System-v0.3/previews/course-ad.png>) | [GoldenEye-v0.3-Editable-Pilot/assets/reference/v03-course-ad.png](<brand/GoldenEye-v0.3-Editable-Pilot/assets/reference/v03-course-ad.png>) | The pilot shows the delivered v0.3 ad for comparison. |
| [GoldenEye-v0.3-Editable-Pilot/assets/domain.js](<brand/GoldenEye-v0.3-Editable-Pilot/assets/domain.js>) | [GoldenEye-v0.3-Editable-Pilot/source/domain.js](<brand/GoldenEye-v0.3-Editable-Pilot/source/domain.js>) | The pilot builder copies the editable source to the path used by the browser. |
| [GoldenEye-v0.3-Editable-Pilot/assets/editor.js](<brand/GoldenEye-v0.3-Editable-Pilot/assets/editor.js>) | [GoldenEye-v0.3-Editable-Pilot/source/editor.js](<brand/GoldenEye-v0.3-Editable-Pilot/source/editor.js>) | The pilot builder copies the editable source to the path used by the browser. |
| [GoldenEye-v0.3-Editable-Pilot/assets/pilot.css](<brand/GoldenEye-v0.3-Editable-Pilot/assets/pilot.css>) | [GoldenEye-v0.3-Editable-Pilot/source/pilot.css](<brand/GoldenEye-v0.3-Editable-Pilot/source/pilot.css>) | The pilot builder copies the editable source to the path used by the browser. |
| [GoldenEye-v0.3-Editable-Pilot/assets/render.js](<brand/GoldenEye-v0.3-Editable-Pilot/assets/render.js>) | [GoldenEye-v0.3-Editable-Pilot/source/render.js](<brand/GoldenEye-v0.3-Editable-Pilot/source/render.js>) | The pilot builder copies the editable source to the path used by the browser. |
| [GoldenEye-v0.3-Editable-Pilot/editor.html](<brand/GoldenEye-v0.3-Editable-Pilot/editor.html>) | [GoldenEye-v0.3-Editable-Pilot/source/editor.html](<brand/GoldenEye-v0.3-Editable-Pilot/source/editor.html>) | The pilot builder copies the editable source to the path used by the browser. |
| [GoldenEye-v0.3-Editable-Pilot/index.html](<brand/GoldenEye-v0.3-Editable-Pilot/index.html>) | [GoldenEye-v0.3-Editable-Pilot/source/gallery.html](<brand/GoldenEye-v0.3-Editable-Pilot/source/gallery.html>) | The pilot builder copies the editable source to the path used by the browser. |
| [GoldenEye-v0.3-Editable-Pilot/source/ad.html](<brand/GoldenEye-v0.3-Editable-Pilot/source/ad.html>) | [GoldenEye-v0.3-Editable-Pilot/views/ad.html](<brand/GoldenEye-v0.3-Editable-Pilot/views/ad.html>) | The pilot builder copies the editable source to the path used by the browser. |
| [GoldenEye-v0.3-Editable-Pilot/source/course.html](<brand/GoldenEye-v0.3-Editable-Pilot/source/course.html>) | [GoldenEye-v0.3-Editable-Pilot/views/course.html](<brand/GoldenEye-v0.3-Editable-Pilot/views/course.html>) | The pilot builder copies the editable source to the path used by the browser. |

The pilot’s historical ad also matches the v0.1 ZIP member `GoldenEye-Brand-System-v0.1/previews/course-ad-01.png`. The v0.1 font members likewise match the recorded source hashes. Their locations inside the legacy ZIP explain why they do not appear in the on-disk duplicate table.

