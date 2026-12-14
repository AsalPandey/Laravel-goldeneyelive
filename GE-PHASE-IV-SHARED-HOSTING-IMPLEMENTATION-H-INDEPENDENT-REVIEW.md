# Golden Eye Academy — Phase IV Slice H independent review

Completed 25 October 2026, Asia/Katmandu. **FAIL — two targeted local corrections are required.**

Candidate: `5fe4fd11e2858b60c04c2c8a03dcabf335acb647`. Sole parent: frozen G `8c54ad5ec43c01c2014a1ea7514018c69e06c569`. Branch: `codex/phase-iv-media-vault-h`.

Evidence directory **E** below means [phase-iv-h-independent-review-20261025](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-h-independent-review-20261025>). Application code and committed tests were not modified. The report and reviewer-only evidence are the deliverables. All reported executions were fresh; historical implementation results supplied comparison inputs, not independent acceptance.

## 1. Exact Git ancestry and reviewer independence

HEAD and its single parent exactly match the requested identities. Accepted A `b9be002a65fdd3f1832e9c75d727a4137d75e18a`, B `a99efab56f1fdc504e07bbeb2586b2ff38d5bea6`, C `5d2c07dc516829c42cc8494749da446e3db4e483`, final D-D02 `184ab38c8ad7accaeb884a54a1d7c65a7fb59684`, E `4b1d5ed0e0316d7f82f11e1065a8bc5546117b76`, F `d8a2aec4e5382880b6b5345562cdc2303f770004`, and G remain ancestors. Tracked and staged state were clean at entry and after review. Pre-existing untracked reports and artwork were preserved.

This reviewer did not implement Slice H and received the candidate as a fresh review assignment. Source interpretation, probe authorship, execution adjudication, recount and verdict belong to this review. This is independent agent-context engineering review, not an external human audit. The Laravel best-practices skill explicitly required a sub-agent to explore rule files. That agent read guidance, made no changes, executed no tests, and suggested a MIME/extension question; it did not determine acceptance.

The complete H implementation report and accepted G-CIR2 independent PASS were read. Relevant accepted A–F review sections, OWN/REF closure, supported-isolation S2 requirements, source and maintained tests were consulted. The scope of that historical consultation is relevant sections, not a claim that every historical report was reread completely. Boost tools were not exposed directly; an invocation of the installed SearchDocs handler returned a cURL name-resolution failure. Its response is retained in E/`search-docs-response.json`; exit zero is not counted as successful documentation retrieval. Installed framework/source behavior supplies the local API evidence.

`ancestry.txt`, `git-before.txt`, `git-after.txt`, `complete.diff`, `source-manifest.json`, `static-results.json`, `runtime-source-parity.json`, and `preservation-after.json` retain identity and preservation evidence. All 31 changed workspace paths match their committed Git-filtered blobs. Four disposable runtime copies each match the 778-entry source/report manifest after execution. All 15,320 inventoried pre-existing files remain byte-identical.

## 2. Complete 31-path implementation diff

The exact diff contains **24 modified existing paths and seven added paths**. Every changed path was inspected. No migration, schema definition, dependency/lockfile, real environment, deployment configuration, historical report or artwork change is part of the candidate.

| # | Path | Review assessment |
|---:|---|---|
| 1 | `.env.example` | Adds the one H opt-in, false. |
| 2 | `app/Console/Commands/RecoverCourseMedia.php` | Adds H admission/cache recovery to the existing command; collector remains shared. |
| 3 | `app/Http/Controllers/Admin/BlogController.php` | Resolves a selected library token into the existing native image argument. |
| 4 | `app/Http/Controllers/Admin/BrandingController.php` | Integrates Vault inventory, primary selection, shared upload, remove and purge routes. |
| 5 | `app/Http/Controllers/Admin/CourseCategoryController.php` | Existing Category writer receives selected managed asset identity. |
| 6 | `app/Http/Controllers/Admin/CourseController.php` | Existing Course writer receives selected managed asset identity. |
| 7 | `app/Http/Controllers/Admin/MediaController.php` | H inventory/upload/version HTTP adapters; shared legacy Request signature preserved. |
| 8 | `app/Http/Controllers/Admin/NoticeController.php` | Existing Notice writer receives selected managed image identity. |
| 9 | `app/Http/Controllers/Admin/TeacherController.php` | Existing Teacher writer receives selected managed photo identity. |
| 10 | `app/Http/Controllers/Admin/TestimonialController.php` | Existing Testimonial writer receives selected managed photo identity. |
| 11 | `app/Http/Controllers/ManagedCourseMediaController.php` | H-only serving admission; existing audience/hold authorization retained. |
| 12 | `app/Http/Requests/Admin/MediaVaultRequest.php` — new | Finite request shapes and role rules; image-content qualification is insufficient, H-IR-01. |
| 13 | `app/Rules/PublicMediaPath.php` | Admitted library selection branch; old public path validation retained. |
| 14 | `app/Services/CourseCacheInvalidation.php` | Vault receipt scope clears Branding and CMS dependency keys before acknowledgment. |
| 15 | `app/Services/CourseMutation.php` | Finite native commands, gates, global owner plan and pin authority; non-byte-exact target selector is H-IR-02. |
| 16 | `app/Services/ManagedCourseMedia.php` | H staging, library metadata/selection and preview checks; header detection permits pixel-less images, H-IR-01. |
| 17 | `app/Services/MediaVault.php` — new | Upload/replay adapter, legacy/private inventory and usage presentation. |
| 18 | `app/Support/CourseCallerContext.php` | Typed Vault child uses the existing savepoint/root ownership protocol. |
| 19 | `app/Support/ReleaseContainment.php` | Allows only finite H upload/remove/purge adapters when H is enabled. |
| 20 | `app/Traits/InteractsWithAssets.php` | Managed token resolution; unavailable library entries become validation errors. |
| 21 | `config/goldeneye.php` | New H flag defaults false; containment and A–G defaults preserved. |
| 22 | `resources/views/admin/branding/index.blade.php` | Management cards, usage, external forms, current-version replacement and removal controls. |
| 23 | `resources/views/layouts/app/sidebar.blade.php` | Distinct picker grid ID, private preview URLs, safe text insertion, legacy-only rich-text mode. |
| 24 | `routes/console.php` | H joins the existing single bounded minute recovery event. |
| 25 | `routes/web.php` | Adds Admin-only current-selection version endpoint. |
| 26 | `tests/Feature/SharedHostingMediaVaultBoundaryTest.php` — new | Boundary, corruption, scheduler, DOM, cache and null-name qualification. |
| 27 | `tests/Feature/SharedHostingMediaVaultNativeFaultTest.php` — new | Ten real protocol faults, first-exception capture and byte/caller observations. |
| 28 | `tests/Feature/SharedHostingMediaVaultNativeTest.php` — new | Native ownership, seven-module replacement, sessions, engine admission and late rollback. |
| 29 | `tests/Feature/SharedHostingMediaVaultTest.php` — new | Portable/HTTP upload, roles, selection, replay, removal and collector qualification. |
| 30 | `tests/Unit/SharedHostingSourceContractTest.php` | Exactly five finite H method names added; removing those names restores the parent file exactly. |
| 31 | `tests/phase_iv_media_vault_worker.php` — new | Separate-process native qualification worker; scalar command/output protocol. |

PHP syntax passes for all 28 changed PHP paths other than the two Blade files. Installed Pint `--format agent` was run on disposable copies of those PHP files and changed none. Git whitespace passes. The production Vite build passes. These checks do not override either behavioral finding.

## 3. Existing-versus-added Media Vault inventory

| Accepted workflow | Existing foundation / H addition | Classification |
|---|---|---|
| 1. Page/list/grid | Existing Branding tab; H includes private admitted entries. | PASS for rendering/reachability. |
| 2. Filtering/navigation | Existing name filter and navigation retained. | PASS for source/rendered integration. |
| 3. Shared picker | Existing picker gains managed tokens/held previews and distinct ID. | PASS. |
| 4. Private upload | New immutable private staging/admission. | **CONFIRMED DEFECT**, H-IR-01. |
| 5. Immutable library admission | Existing native assets/documents reused with Vault pin. | PASS for immutable identity/SQL behavior; invalid-image eligibility remains H-IR-01. |
| 6. Primary selection | New managed-token resolution into existing owner writers. | PASS for authority/stale checks; admits the invalid images from H-IR-01. |
| 7. Private previews | Existing held serving gains authenticated Vault holds. | PASS for authorization, hashes and exact bytes; invalid bitmap content can be served. |
| 8. Finite replacement | New versioned native command and UI forms. | PASS for receipts/rollback; selector defect in global target matching. |
| 9. Global exact-primary replacement | Existing primary fields, new same-root owner plan. | **CONFIRMED DEFECT**, H-IR-02. |
| 10. Remove from library | New versioned pin removal. | PASS. |
| 11. Bounded purge | New explicit candidate map using existing collector semantics. | PASS. |
| 12. Reference/held-byte protection | Existing references, admissions and holds retained. | PASS. |
| 13. Usage information | Existing content usage presentation extended to private snapshots. | PASS. |
| 14. Pending recovery | Existing cache outbox/collector/schedule extended to H. | PASS. |
| 15. Containment/authorization | Existing roles and global containment with one finite H opt-in. | PASS. |

The routes/forms are actual entry points, not merely internal methods. Interactive browser/mobile/keyboard visual acceptance is **INCOMPLETE EVIDENCE**: no manual browser session was performed. Rendered HTTP/DOM checks, source inspection and a real build are the UI evidence. Private rich-text embedding is **INTENTIONALLY OUT OF SCOPE**.

## 4. Human-selected primary/rich-text boundary

The implementation follows the owner's private-managed-primary / legacy-public-rich-text choice. The rich-text picker requests `legacy=1` and hides private upload controls. Private entries have `can_embed=false`. Existing public JPEG/PNG/GIF/WebP/SVG selection remains. New private SVG uploads reject. The seven-owner replacement test preserves embedded legacy HTML and legacy file hashes. No new managed rich-text manifest/rendering protocol or arbitrary HTML rewrite was introduced.

The review does not impose private rich-text embedding, a general asset manager, multi-tenancy, universal serialization of legacy writers, or a replacement storage system. Existing legacy functions are not called missing H functionality.

## 5. Vault native ownership and receipts

`CourseMutation::vault` accepts exactly `publish`, `replace`, `remove`, and `purge` with fixed required/permitted key sets. Receipt UUID/actor handling, canonical digest, `media-vault/v1` scope, typed inputs and result decoding reuse the native boundary. There is no caller-supplied SQL or executable callback. Present null name/asset/path cases reject rather than bypassing `isset` checks.

Library publication creates an admitted Ready Vault document, one image manifest/reference and permanent `VaultPin` for audience `library`. Content remains owned by Course, Blog, Category, Teacher, Testimonial, Notice and Branding documents. A composite Vault receipt represents the global command; existing individual owner receipts remain intact.

The deterministic `vault-gate/v1` row serializes each submitted path and records generation. Expected versions fingerprint path, generation, asset, pin and matching rows. Empty-target replacement independently advances generation to one. Rejected/stale commands preserve admitted state. Matching receipt replay returns its prior outcome after subsequent changes, without restoring the old pin or rewinding current references; conflicting reuse rejects. The target fingerprint is internally consistent but its selector is too broad under case-insensitive collation, as documented in H-IR-02.

## 6. Upload validation and immutable admission

Request rules preserve `SiteSetting::getImageSizeLimit()`; H staging independently caps bytes at 10,485,760. The maintained oversize lane verifies the existing middleware alert and absence of staging. New private JPEG/PNG/GIF/WebP MIME/extension families are finite; SVG, a wrong executable extension, PHP disguised as an image, empty/missing/null inputs and an extremely short PNG signature reject. Original names are limited to 180 characters and stripped of path/control characters; random object keys determine storage paths.

Fresh real-file MIME/extension disagreement testing finds PNG bytes named `.jpg` accepted and stored under a `.png` object key, served as `image/png`. The implementation report's blanket “matching extension” description is too strong. The request allows the finite MIME and extension families independently and storage canonicalizes to detected MIME. This review records that behavior without claiming an execution vulnerability or inventing a separate rejection requirement.

Immutable receipt reuse with changed bytes rejects while preserving the earlier object; exact replay returns the earlier outcome. Equal display filenames under different receipts can represent different immutable bytes. Failed database admission preserves already staged bytes. Stored-byte size/hash corruption and malformed document payload/manifest/reference cases fail closed for selection. A foreign key prevents deleting a still-pinned document admission.

**H-IR-01 remains blocking:** complete-looking image headers without any pixel payload pass request and H staging checks, receive Ready/admitted library authority, remain selectable, and serve exact invalid bytes with an image MIME. Section 19 contains the isolated reproductions. This is a bitmap-validation failure, not an immutable hash mismatch.

## 7. Picker selection and managed tokens

The picker returns a canonical `cms-managed/<object-key>` token, not a storage path accepted on client assertion alone. `vaultSelection` checks Ready state, asset/document admissions, library pin, exact payload/manifest/reference agreement and stored size/hash. Controllers resolve tokens into the existing native asset argument.

The final pin check runs after the unchanged private writer has obtained the asset lock. Fresh removal-versus-attachment and replacement-versus-attachment sessions reject the waiting attachment once the old pin is removed. A stale HTTP Branding selection rejects, and direct native attachment also rolls back without a new reference. Existing content references remain valid after library removal. These authority properties pass independently of the invalid-image eligibility finding.

## 8. Cross-module exact-primary replacement

The native plan enumerates `courses.photo`, `blog_posts.image`, `course_categories.image`, `teachers.photo`, `testimonials.photo`, `notices.image`, and whole `site_settings.value`. It locks the path gate, old asset and matching rows, compares the expected fingerprint, checks all participating owner flags, rejects unsupported Branding participants and invokes existing private writers inside one root.

Fresh maintained qualification revises all seven participating owners with proper owner-specific documents/revisions/references and a consistent new library pin. Independent disabled-Blog, uncatalogued whole-setting and non-image whole-setting cases reject the entire operation. A late trigger on final Vault publication rolls back provisional Course and Blog writes, documents, references, receipts and gate changes while retaining staged bytes. The same failure under a caller savepoint preserves the caller's pending sentinel and root authority.

The SQL uses `WHERE <primary-column>=?`, which follows column collation rather than byte-exact file identity. Under actual `utf8mb4_unicode_ci`, two real Linux legacy files whose names differ only by case both participate when only one path is selected. The new Vault command commits both references and reports `affected=2`. This violates the finite exact-primary contract: **H-IR-02**. The shared loop uses that predicate for all seven selectors. Only Course is claimed as the executed case-collision reproducer; broad exposure follows source inspection of the common loop.

## 9. Concurrent replacement and stale requests

Actual separate MariaDB processes/sessions establish the supported serialization behavior. Maintained H lanes show two replacements of one asset produce one committed winner/one stale rejection, and a different asset progresses while a caller holds removal on the first. Independent controls add removal versus new attachment, replacement versus removal, replacement versus new attachment, and another Course owner updating a primary reference while replacement waits.

Observed winning content rows, pins, native documents/references and receipts are coherent; waiting stale/removed selections reject. Exact old public held bytes survive committed replacement. Exact receipt replay after later library removal leaves current authority unchanged. Per-case observations retain peer session IDs, operation results and full authority state. The review does not infer universal deadlock freedom or serialization of every unrelated legacy writer.

## 10. Removal, purge and retirement

Remove deletes the private library pin and advances generation, retaining content references and valid holds. Future selection rejects. It does not remove the primary field from an existing owner or immediately unlink private bytes.

Purge takes an explicit version map, validates/canonicalizes paths and versions, and limits candidates to 25. Unbounded, malformed and stale maps reject without partial authority changes. Arrays/maps cannot represent duplicate identical keys as distinct candidates; H canonicalizes the map before hashing. Current targets and non-library document references protect candidates. Clean pins can be removed. A previously registered/removed library identity cannot be republished as a new item. Legacy public removal/purge rejects and legacy artwork hashes remain intact.

Physical deletion remains the existing collector's responsibility after retirement/grace, admissions, current heads, references and holds allow it. Fresh clean negative controls actually delete eligible bytes and mark assets Deleted; current-reference controls remain Ready with their bytes present. No immediate SQL-failure compensation deletes staged objects.

## 11. Shared references and held-byte protection

Seven-owner sharing, multiple current/historical documents, content remaining after library removal, old public holds and authenticated Vault holds are exercised. Fresh HTTP serving after committed replacement returns the exact old PNG bytes and image MIME. Missing/modified bytes and incorrect saved hash/size reject through the relevant selection/serving checks. Malformed payload/manifest/reference metadata rejects selection/preview issuance. Pinned document admission removal is prevented relationally.

Preview credentials are audience-bound, expire, and cannot be reused by another authenticated user or by a guest. Omitting preview mode does not turn a private-library hold into a public hold. Responses do not expose physical storage paths; the serving controller uses `nosniff` and private cache headers. These protections do not establish bitmap decodability: H-IR-01's 33-/13-byte objects have correct hashes and still are invalid images.

## 12. Authorization and containment

Actual routes retain Admin/Staff list/upload access and require Admin for destructive operations/current-version selection. Staff ordinary upload succeeds; Staff replacement/remove/purge and ordinary unprivileged user upload reject before staging. Private previews require the correct authenticated audience. Guest access rejects.

The sole new flag is `GOLDENEYE_PHASE_IV_MEDIA_VAULT`, mapped to `goldeneye.phase_iv_media_vault`, default false. All A–G defaults remain false and global release containment defaults true. H alone permits only its finite media workflows; unrelated Branding saves remain contained. Participating module flags are required for global replacement. A newly constructed native writer with H disabled rejects Vault commands. The real `.env` has no Phase IV enabling overrides and was byte-preserved; tests used only isolated process/configuration overrides.

## 13. Admin UI and frontend build

Rendered HTTP/DOM tests verify discoverable Branding Media Library, management/picker IDs `vaultGrid` and `mediaVaultGrid`, external nonnested forms, CSRF fields, escaped hostile filenames, replacement/removal controls, and disabled empty private purge. Replacement JavaScript fetches the current version before submission. Picker metadata uses `textContent`; file names are not interpolated into executable markup. Existing grid/filter/navigation source remains connected. Rich-text mode remains legacy-only.

Node 22.14.0 / Vite 8.0.16 performs a fresh production build into E/`frontend-build`, producing four artifacts. The existing >500 kB bundle warning remains informational. E/`frontend-build.log` and `static-results.json` record the actual result/hashes. The first npm/PowerShell invocation lost the intended option and treated the output path as an entry root; that unsuccessful harness invocation is not counted as a production-build success. Direct Node invocation with an argument array then passed.

No manual browser/mobile/keyboard visual acceptance is claimed. Source and DOM checks show no additional blocking UI defect, but they are not equivalent to a manual interactive session. No redesign or copy correction was performed.

## 14. Native root/savepoint/fault behavior

Qualification used actual PHP 8.4.26/mysqlnd 8.4.26, Laravel 13.34.0 and MariaDB 11.8.9/InnoDB, READ COMMITTED, with an ordinary database-scoped account. Main/probe fixtures have Performance Schema off. The frozen fixture has it on only for existing qualification preconditions; the application account is denied SELECT with 1142 in all fixtures. No privileged PFS dependency is needed by H. Both native driver names and a nontransactional engine negative control run.

All ten maintained H wire-fault cases pass: malformed construction, BEGIN acknowledgment, early/late business SQL loss, rollback acknowledgment loss, lost/not-delivered/delayed COMMIT, observer construction failure and observer read failure. Existing A–G fault lanes also pass freshly. The exact first exception object survives; rollback failure is secondary; a durable matching receipt alone establishes acknowledged-commit uncertainty; absence/observer failure remains Attention. There is no added retry/reconnect or application rollback after attempted COMMIT. Captured-source reconstruction and raw proxy transcripts are retained.

Independent late multi-owner failure, late child/savepoint failure and caller-root rollback controls verify authority and staged bytes, not just exception occurrence. Caller sentinel visibility/disposition remains with its owner. Existing error-handler, reporting-mask and GC-disposition protections remain exercised by the fault lanes.

## 15. Bounded recovery and collector

H joins exactly one existing `courses:recover --limit=25` event, every minute, with `withoutOverlapping(10)`. The H-only filter is tested. A fresh independent case creates two genuinely pending Vault receipts, forces an acknowledged cache failure, then runs the actual scheduled event using an explicitly configured disposable child CLI and shared file cache. It clears the stale cache and acknowledges both receipts. Repeated limit-one recovery is safe. Maintained limit-one collection and clean negatives prove progress and actual physical deletion; referenced/held controls remain protected.

The first reviewer scheduler attempt configured only the parent process, and failed because the spawned CLI did not inherit the fixture flag. Later fixture setup explicitly supplies the child environment/CLI setting and shared cache. That setup failure is not an application recovery finding. No production cron, queue worker or additional scheduler infrastructure was installed. Actual Hostinger cron remains a separate release gate.

## 16. Independently authored reviewer probes

Reviewer PHPUnit source is outside committed application/test paths: E/`ReviewerVaultTest.php`, with exact executed copies under E/`executed-sources/hir-reviewer-complete/`. The separate reviewer peer is E/`peer.php`. These are newly authored tests, not calls into implementer test methods.

The final executed class has **31 unique cases: 28 passes, three failures, zero errors/skips, 218 assertions**. The failures are PNG header-only admission, GIF header-only admission, and non-byte-exact replacement. The two bitmap cases establish one root-cause finding. Three isolated one-case reruns retain dedicated SQL dumps and repeat those same failures; they are not additional unique identities.

Passing independent boundaries include real misleading-type upload, missing/null required fields, immutable conflict/replay, same filename/different bytes, stale picker HTTP/native authority, removal/attachment race, disabled participant, unsupported whole settings, late multi-owner rollback, stale/replay behavior, old held HTTP bytes, collector positive/negative controls, wrong-user/guest/expired preview denial, genuine H-only scheduled recovery, metadata damage, purge bounds, historical republish refusal, empty-target generation, authorization/native gate, replacement/attachment race, owner-update race and caller-savepoint preservation.

First results remain preserved: first run 18 cases, 12 passed/four failures/two diagnostic errors, 115 assertions; second 18/15 passed/three failures, 129 assertions; third 19/16 passed/three failures, 145 assertions; expanded initial run 28/24 passed/three failures/one fixture error, 194 assertions; qualified 28/25 passed/three failures, 196 assertions. The final 31/28/three/218 run supersedes fixture errors without erasing them.

Fixture mistakes were: treating this application's session error array as an object, using an extension-sensitive fake file to reason about real MIME detection, incomplete scheduled child environment, and attempting an admission deletion that its intended foreign key correctly blocks. None was repaired in application source. The final tests record the foreign-key denial as the safety result. No zero-test invocation is counted.

## 17. Frozen A–G regression qualification

All **34 frozen maintained lanes pass freshly: 850 executions, 836 unique successful identities**. They preserve Course/FAQ ownership, Blog association/publication, Category behavior, Teacher D-01/D-02, Testimonial, Notice F-01/F-02, native S2/caller/fault/source/containment contracts, and corrected Branding G-IR/G-CIR/G-CIR2 behavior.

The exact preserved G original13/original12/original23 sources also pass: **13/570**, **12/144**, and **23/169** cases/assertions. These retain original bulk-write races, response-scoped scalar/image coherence and held bytes, Branding-only recovery, collation/canonical identity and qualified unowned UPSERT/storage-conversion challenges. Six preserved F reviewer groups pass **62 cases / 1,277 assertions**, separately from maintained counts. Their historically documented publication observer SQL adaptation is disclosed in the copied source manifest; business writes/assertions were not changed by this review.

The fourteen frozen native body hashes are independently recomputed from parent/candidate Git blobs and are byte-identical: nine private CourseMutation writers plus snapshot, heldFile, collect, retireUnusedDocuments and assetChange. The source-capability test adds exactly `CourseMutation::vault/vaultVersion`, `ManagedCourseMedia::vaultSelection/vaultPreview`, and `CourseCallerContext::vault`. Removing those five names restores the parent source exactly. No old business expectation was edited or removed.

## 18. Full-suite/native/skip identity ledger

E/`recount_review.py` independently reads leaf JUnit testcase identities/outcomes/assertions, rejects empty/duplicate case ledgers and separates executions from unique identities. E/`independent-ledger.json` retains every identity and comparison.

| Measure | Frozen G | Fresh H review |
|---|---:|---:|
| Application cases | 3,132 | 3,178 |
| Passed | 2,627 | 2,654 |
| Skipped | 505 | 524 |
| Assertions | 25,838 | 26,050 |
| Failures/errors | 0/0 | 0/0 |
| Maintained qualification lanes | 34 | 36 |
| Successful executions | 850 | 896 |
| Unique successful identities | 836 | 882 |
| Portable skips matched to native success | 408 | 427 |
| Unmatched original target/runtime/queue identities | 97 | 97 |

The fresh full-suite records exactly match the H implementation's retained raw JUnit, case by case. There are **46 additions, zero removed identities and zero changed old outcomes**: 27 portable additions and 19 native-only additions. The remaining 97 skips exactly equal the original G set. Old assertion differences are only the source-capability loop **215→229** and recursive editor-source scan **472→479**, consistent with fourteen added typed parameters and seven added PHP files. No overlapping lane is counted twice as a unique success.

The 36 maintained lane counts/assertions are:

| Lane suffix after `hir-` | Cases | Assertions |
|---|---:|---:|
| frozen-regression-command-final | 29 | 566 |
| frozen-regression-teacher-native | 15 | 134 |
| frozen-regression-teacher-engines | 4 | 36 |
| frozen-regression-teacher-faults | 17 | 614 |
| frozen-regression-course-profile | 7 | 53 |
| frozen-regression-course-faults | 16 | 612 |
| frozen-regression-blog-business-concurrency | 125 | 1,001 |
| frozen-regression-blog-faults | 17 | 614 |
| frozen-regression-category-engines | 4 | 36 |
| frozen-regression-category-faults | 17 | 614 |
| frozen-regression-course-http-media | 30 | 313 |
| frozen-regression-historical-source-contract | 37 | 780 |
| frozen-regression-testimonial-functional | 55 | 449 |
| frozen-regression-testimonial-native | 15 | 131 |
| frozen-regression-testimonial-engines | 4 | 36 |
| frozen-teacher-functional-final | 55 | 516 |
| frozen-course-faq-final | 8 | 67 |
| frozen-category-functional-final | 47 | 420 |
| frozen-course-engines-final | 4 | 38 |
| frozen-blog-engines-final | 4 | 32 |
| frozen-testimonial-faults-qualified-final | 17 | 614 |
| frozen-notice-final-all | 38 | 638 |
| frozen-notice-engines-qualified-final | 4 | 36 |
| frozen-notice-faults-qualified-final | 17 | 614 |
| frozen-category-native-final | 13 | 108 |
| frozen-peer-regression | 12 | 264 |
| frozen-prior-correction-native | 17 | 261 |
| frozen-editor-native | 11 | 122 |
| g-focused | 40 | 701 |
| g-engine | 12 | 112 |
| g-fault | 10 | 497 |
| correction-final | 40 | 463 |
| cir-native-final | 62 | 646 |
| storage-native-final | 47 | 477 |
| vault-functional-final | 36 | 298 |
| vault-fault-final | 10 | 501 |

Each row has matching raw `.xml`, `.log`, `-result.json` and database export under E. All have zero failures/errors/skips. Supplemental 48 G and 62 F cases and the 31 reviewer cases remain separate ledgers.

Source/environment/report/artwork preservation covers 15,320 pre-existing files. No dependency change occurred; installed Composer metadata matches the unchanged lock. E retains 54 validated per-run SQL exports plus three final database exports, raw private objects/hash observations, the actual full-suite XML reread from its live tmpfs container, and fault transcripts. Disposable source copies retain exact source parity. Cleanup stops only the seven reviewer containers, two verified reviewer proxies and reviewer daemon; no historical container, image, source copy or evidence is removed. E/`cleanup.json`, `final-runtime-exports.json` and `preservation-after.json` record the checks.

Additional harness limitations: the first broad WSL preservation traversal was stopped before tests and replaced with native Windows hashing of the explicit historical inventory; the first final lock reader used Windows' default text encoding and failed on UTF-8 metadata, then was corrected to UTF-8. Cleanup's first verifier incorrectly required `/proc` disappearance while the stopped daemon awaited reaping by the supervising process; the final check verifies terminated process state and persisted stopped-container identities before releasing that supervisor. These affected accounting only, not source or database authority. The failed Boost response, unavailable optional local Pillow import and first failed build invocation supply no acceptance evidence. Bitmap invalidity follows the retained header structure and absence of image payload, not an unexecuted Pillow decode.

## 19. Confirmed defects, evidence and next action

**H-IR-01 — P2, invalid bitmap headers receive admitted/selectable private library authority.**

Supported entry point: authenticated Admin/Staff `POST admin.media.store`; Branding upload delegates to the same path. Reproduction: submit a valid receipt/scope and a real uploaded `header.png` containing only the first 33 bytes of the supplied PNG (signature plus IHDR, no IDAT/IEND), or `header.gif` containing `GIF89a` plus the seven-byte screen descriptor (13 bytes, no image data). Expected: image validation failure before staging/library admission. Observed: HTTP 302 without errors, a Ready asset and asset admission, Ready Vault document/document admission, exact image reference, permanent library pin and completed publish receipt. The asset is listed, `vaultSelection` returns its ID, and authenticated preview returns HTTP 200 with the exact 33/13 bytes and image/png or image/gif.

The PNG SHA-256 is `c6143a55ef7224ebcdae13cca72550a2feb063757340d4f8b8f6888ca2af5593`; GIF SHA-256 is `b725675ab08b318313d113c67bf427c181a2a7104c1e54a58c8bc680464b8f0c`. Stored size/hash and payload metadata agree with these invalid bytes. Dedicated evidence: E/`hir-defect-png.xml`, `hir-defect-gif.xml`, corresponding logs/results/SQL dumps, and `observations/hir-defect-png/bd870a36a8ad82563250/observation.json` plus the corresponding GIF observation/private objects.

Proven root cause: the request's image/MIME rules and H `ManagedCourseMedia::stage` use header/type/dimension recognition, including `getimagesize`, without verifying a complete usable bitmap. Header detection succeeds on these pixel-less inputs. Immutability checks then faithfully preserve the invalid content. Impact: supported uploads can produce admitted, selectable broken primary images. No executable-upload or cross-user disclosure is established.

Smallest correction boundary: H-specific pre-staging validation/admission must reliably reject truncated/invalid bitmap content across its four supported formats. Add maintained regression oracles for these exact files and appropriate complete-image controls; preserve immutable staging/failed-SQL retention and frozen A–G writer bodies. This review does not select a new dependency or implement the correction.

**H-IR-02 — P2, global “exact-primary” replacement captures a distinct case-sensitive legacy file.**

Supported entry points: Admin `GET admin.media.selection` followed by `POST admin.branding.asset.store` with replacement path/current version, as used by the card controls. Reproduction in a disposable Linux fixture: create two actual public JPEG files `site/img/reviewer-<uuid>.jpg` and `site/img/REVIEWER-<UUID>.JPG`; create one Course referencing each while ownership is off; enable Courses/H; obtain the lowercase path's current version and upload its replacement. Expected: only the exact lowercase primary changes, and the second Course continues referencing its distinct uppercase file. Observed: successful redirect; both Courses change to the same managed image, two Course documents/references are written, Vault receipt reports `affected=2`, and generation advances to one.

Dedicated evidence: E/`hir-defect-exact-path.xml`, `.log`, `-result.json`, SQL dump, and `observations/hir-defect-exact-path/449ef844241bed5a99c6/observation.json`. Actual `courses.photo` is VARCHAR(255), `utf8mb4_unicode_ci`. In the isolated run both rows become `cms-managed/e0cae8fa-b76c-46e0-8635-43967342afbc.png`, asset `65a4a313-1ea3-44ea-8785-bf7cf9d37e63`. The second path was a different real Linux file, not a substring or rich-text embed.

Proven root cause: `CourseMutation::vaultState`, especially the shared target query near line 646, uses collation-sensitive equality for all seven primary columns. Its locked target set and version fingerprint therefore include collation-equivalent but byte-distinct file references. Transactional atomicity works over the wrong set. Impact: a supported replacement unintentionally changes unrelated primary image selections. This is a failure of H's new finite exact-primary contract, even though the equality pattern originated in legacy code; it does not require a general rewrite of legacy writers.

Smallest correction boundary: use qualified byte-exact path matching consistently for H target discovery, locking and version computation across the seven supported columns; retain owner flags, unsupported-setting rejection, gates, receipts and same-root writers. Add a real MariaDB case-distinct legacy-file regression and controls for the other selectors. No schema-wide collation change, rich-text rewrite or A–G business rewrite is justified.

Next action: a narrowly scoped H correction for these two findings, followed by fresh independent review of the correction and frozen regressions. Keep this candidate and all RED evidence intact. No correction was implemented during this review.

## 20. Final independent verdict

**FAIL**

**PHASE IV SHARED-HOSTING SLICE H INDEPENDENT REVIEW FAILED — TARGETED CORRECTION REQUIRED**

The candidate is not frozen or accepted as Slice H. Green maintained/full suites do not override the two confirmed supported-boundary defects. The conclusion is local implementation correctness; the unchanged 97 historical skips and deferred production requirements are not invented failure reasons.

Composer advisory remediation, dependency upgrades, actual Hostinger qualification, live cron, production runtime/database/migration checks, provenance, backups/restoration, activation, deployment and cutover remain separate release gates and were not performed. There was no push, merge, deployment, feature activation, frontend redesign or next implementation phase. Work stops after this report and verdict.
