# Golden Eye Academy — Phase IV Slice H correction independent review

Completed 25 October 2026, Asia/Katmandu. **INCOMPLETE — additional local resource-boundary evidence is required.**

Candidate: `533f7fdf27aa374a986e9cfdab6a5cab0fd1b2a2`. Sole parent: `5fe4fd11e2858b60c04c2c8a03dcabf335acb647`. Frozen G: `8c54ad5ec43c01c2014a1ea7514018c69e06c569`.

Evidence **E** means [phase-iv-h-correction-independent-review-20261025](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-h-correction-independent-review-20261025>). This review made no committed application/test edits, implementation fixes, commit, push, deployment or feature activation.

## 1. Exact ancestry and reviewer independence

Fresh Git checks establish the exact candidate, required sole parent, that parent's sole frozen-G parent, and accepted A/B/C/D-D02/E/F/G ancestry. Tracked and staged state were clean at entry and after execution. Existing untracked historical reports and artwork remain preserved. E/`read-and-ancestry-facts.json`, `ancestry.txt`, `git-before.txt` and `git-entry-windows.txt` retain the facts.

The primary reviewer began in a fresh agent context without implementing this candidate. The implementation-owning parent acted as coordinator and, on explicit reviewer requests, ran Windows preservation hashing, syntax/Pint-on-copies, Git-blob and token/fixture computations. Those operator outputs identify that role. The reviewer inspected and interpreted the source, authored the new cases, operated the disposable behavioral fixtures, wrote the recount and adjudicated the result. The parent did not decide findings or acceptance. Existing harness code was inspected and adapted; prior GREEN results were comparison inputs, not fresh proof. This is independent agent-context engineering review, not an external human audit.

All four required reports were read completely: correction implementation, original H independent review, original H implementation and G-CIR2 independent review. Relevant accepted A–F, OWN/REF media and S2 caller/receipt sections were consulted, without claiming every historical document was reread completely. The repository Laravel best-practices skill was activated. Its required read-only rule reader read the relevant rules and source; it made no edits, executed no tests and decided no verdict. Boost's installed SearchDocs handler was invoked; it returned a cURL getaddrinfo error. The first response-serialization mistake and corrected raw error remain in E. Installed source and primary format/PHP documentation supplied the local API context.

## 2. Complete ten-path correction diff

The complete sole-parent diff was inspected and is preserved in E/`complete.diff`. It contains exactly these ten paths:

| Path | Reviewed change |
|---|---|
| `app/Services/CourseMutation.php` | H target discovery, exact predicates, primary-ID locking and membership reread. |
| `app/Services/ManagedCourseMedia.php` | H-only bitmap validation before directory preparation/reservation. |
| `app/Support/MediaVaultBitmap.php` | New complete-content/frame/resource helper. |
| `tests/Feature/SharedHostingMediaVaultBoundaryTest.php` | One authorized positive PNG literal correction. |
| `tests/Feature/SharedHostingMediaVaultCorrectionTest.php` | 48 added image/admission/legacy cases. |
| `tests/Feature/SharedHostingMediaVaultExactPathNativeTest.php` | 37 added real-file SQL/locking cases. |
| `tests/Feature/SharedHostingMediaVaultNativeFaultTest.php` | One authorized positive PNG literal correction. |
| `tests/Feature/SharedHostingMediaVaultNativeTest.php` | One authorized positive PNG literal correction. |
| `tests/Feature/SharedHostingMediaVaultTest.php` | One authorized positive PNG literal correction. |
| `tests/Unit/MediaVaultBitmapTest.php` | Nine added codec/resource cases. |

There is no migration, dependency/lockfile, infrastructure/release configuration, controller, route, UI or unrelated application change. Every reviewed workspace file's Git-filtered blob matches the exact candidate. Fourteen frozen method bodies independently hash identically across frozen G, parent and candidate; see E/`windows-source-facts.json` and its retained token parser/source blobs. The nine private owner writers and five shared lifecycle bodies are intact.

## 3. H-IR-01 original RED reproduction

The byte-identical original reviewer PNG and GIF cases ran freshly against separate exact-parent and candidate sources. The PNG is the exact 33-byte signature/IHDR input, SHA-256 `c6143a55ef7224ebcdae13cca72550a2feb063757340d4f8b8f6888ca2af5593`; the GIF is the exact 13-byte GIF89a screen descriptor, SHA-256 `b725675ab08b318313d113c67bf427c181a2a7104c1e54a58c8bc680464b8f0c`. Their bytes are copied into E, with historical originals unchanged.

| Fresh run | Result |
|---|---|
| `hcir-original-parent-png` | One failure/five assertions; admitted invalid bytes, library selection and exact authenticated preview reproduced. |
| `hcir-original-parent-gif` | One failure/five assertions; the same invalid authority reproduced. |
| `hcir-original-candidate-png` | One pass/seven assertions; image validation error and empty asset/document authority. |
| `hcir-original-candidate-gif` | One pass/seven assertions; image validation error and empty asset/document authority. |

Raw XML/logs, input hashes, complete authority observations/private objects and dedicated SQL exports accompany every label. Candidate observations show no new admissions, references, pins or completed publish receipt. Maintained HTTP/direct-stage rejection cases additionally compare existing valid authority and private hashes, with no new staging directory for direct rejection. The original two bitmap-admission reproducers are resolved in these executions; that does not settle every resource case in section 6.

## 4. PNG validation findings

The helper checks chunk lengths against remaining bytes, CRCs, first/single IHDR, required contiguous IDAT, IEND and APNG sequence/control/frame data. Bounded zlib expansion must produce exactly the expected scanline bytes; filter bytes and Adam7 pass shapes are checked before reconstructed frames reach GD. APNG default-included and default-excluded images receive complete default/frame checks. The helper preserves the accepted opaque suffix compatibility after a complete container; this is explicit, not a claim of rejecting every trailing byte.

Fresh maintained image and unit lanes pass, including bad original positive CRC, missing IDAT/IEND, corrupted compressed data, excessive dimensions and interlaced PNG. New E/`IndependentBitmapReviewTest.php` independently exercises both APNG default modes and damaged later data, too few/extra decompressed pixels, invalid filters, dimension/pixel ceilings and the corrected positive image. A separate subprocess trap confirms an oversized PNG rejects without invoking its pixel decoder. Exact fixtures/results are retained under E/`observations/hcir-fresh-bitmap` and `hcir-decoder-boundary-v2`.

The complete-content checks resolve the historical header-only weakness. The initial encoded-file allocation remains the unresolved resource concern described below.

## 5. GIF/WebP/JPEG validation findings

GIF parsing checks its logical screen, color-table boundaries, descriptors/extensions, every frame's rectangle, complete subblocks and exact LZW pixel count/end code. Every frame is separately decoded. Fresh controls include complete multi-frame GIF, valid smaller offset later frame, damaged later frame, and the 100/101 frame boundary. The source-review suspicion that offset frames might be rejected was disproved by actual GD observations: the isolated subframe decodes to its frame dimensions and the valid animation is accepted. It is not a finding. PHP documents the first-frame behavior of [GIF decoding](https://www.php.net/manual/en/function.imagecreatefromgif.php); the [GIF89a specification](https://giflib.sourceforge.net/gifstandard/GIF89a.html) distinguishes screen and image rectangles.

WebP checks RIFF/chunk boundaries, VP8X flags, animation header, frame flags/rectangles, frame counts, one encoded image per frame and actual encoded dimensions before pixel decode. Fresh still/animation controls, malformed later frames and 100/101 frame limits pass. Maintained lossy/lossless and encoded-dimension traps also pass. All supported frames are examined rather than trusting first-frame recognition.

JPEG checks marker/segment lengths, frame headers, bounded scans, entropy and complete EOI, then decodes with warnings made rejecting and the previous GD setting restored in `finally`. Maintained baseline/progressive, missing ending, malformed/duplicate frame controls pass. The new JPEG-warning case observes actual decoder warnings, rejection, restored `gd.jpeg_ignore_warning`, preserved caller handler and a working handler sentinel. The first independent decoder-boundary run had one unit harness error from using Laravel `base_path()` in a bare PHPUnit class; the retained v2 uses the source-relative path and passes both cases/seven assertions. No candidate change repaired that harness.

## 6. Decode/resource-bounds qualification

Static bounds are 8,192 per dimension, 16,777,216 canvas pixels, 100 frames, 33,554,432 cumulative frame pixels and the existing 10,485,760-byte staging ceiling. Per-frame bounds and encoded WebP/JPEG dimensions precede pixel decoding. PNG decompression has an exact output limit; GIF LZW count is bounded. Fresh dimension/file/frame controls, low remaining memory with a small valid PNG, missing GD subprocess and maintained codec/resource cases pass. The native low-memory stage case rejects with unchanged authority and no new staging directory for that executed small input.

**A further encoded-input allocation check did not safely reject.** The executed isolated Windows PHP helper probe created a 9,437,252-byte input comprising the corrected complete 68-byte PNG plus 144 blocks of 65,536 opaque `x` bytes, within the staging ceiling and existing suffix compatibility. It set the memory limit to 10,485,760 with 2,097,152 bytes already allocated: 8 MiB remained. Calling `MediaVaultBitmap::accepts` emitted a fatal “Allowed memory size ... exhausted” requesting 9,445,472 bytes at `app/Support/MediaVaultBitmap.php:19`. The later boolean result was never printed. E/`preflight_input_copy_probe.php`, `input-copy-probe-first.log` and `memory-observation-scope.json` preserve the exact executed source, raw result and limitations. The PHP exit code was not separately saved; the shell wrapper's final `Get-Content` succeeded and must not be misreported as a successful PHP probe.

Source establishes the cause of this helper behavior: `file_get_contents` loads the encoded bytes at line 19, while the available-memory estimate is evaluated only at lines 24–27. The 10 MiB file ceiling bounds total input size but does not prove that size fits the process's remaining memory. `ManagedCourseMedia::stage` calls this helper before directory/reservation work, so the supported upload path reaches this ordering by static analysis. This is an observed helper resource failure and a concrete supported-path concern. A native/HTTP fatal outcome, existing-authority comparison for this large input, and admission/preview state after that outcome were **not executed** and are not claimed.

Automatic security screening interrupted further memory-pressure verification. Following the coordinator's explicit stop instruction, no further memory-pressure/fatal-allocation experiment or bypass was attempted. Newly authored `IndependentInputMemoryReviewTest.php` and `input_memory_worker.php` were never executed, supply no cases/assertions and are explicitly inventoried as unexecuted. The large temporary probe file was not exported: its path was not printed and the sandbox's temporary path could not be resolved from the shell. The deterministic source and reconstructed input hash remain, but this is not a claim of retaining that actual temporary file. This material resource-boundary evidence gap prevents a local freeze; it is not disguised as a green test or an independently proven authority regression.

## 7. Valid-image and legacy preservation

Fresh maintained H image qualification passes 48 cases/333 assertions, codec/resource qualification passes nine/31, and the independent bitmap set passes 33/100. These include complete JPEG/PNG/GIF/WebP, interlaced PNG, progressive JPEG, lossless WebP, valid animation, offset GIF and APNG default variants. HTTP tests verify actual MIME/dimensions, managed selection and exact authenticated preview bytes. New private SVG and unsupported extensions remain rejected; finite allowed MIME/extension disagreement still canonicalizes to the actual MIME-derived private extension.

Stricter validation is confined to the `$vault` staging branch. Legacy public images and the legacy-only rich-text picker retain their accepted behavior; no private rich-text type or arbitrary HTML rewrite was added. Preserved legacy and held-byte tests pass. Existing A–G documents are not retroactively decoded or rewritten. Hash preservation covers institutional artwork and all prior fixtures/evidence.

## 8. Original-versus-corrected positive fixture integrity

The old 68-byte “positive” PNG is invalid: its IDAT CRC disagrees with the actual bytes, and actual GD decoding fails. The corrected 68-byte PNG has valid CRCs and complete decoded data. Only byte offsets 53–55 change; header, 1×1 dimensions, MIME, compressed/decompressed pixel bytes are identical. The corrected image decodes to opaque white. Original SHA-256: `f208070f2d0c1ef55d80e6da4d684ca4262c4abf5ec2b345fbb201c2eaf0bd3e`; corrected: `5e3d382db4dd83d59aa5742793ad6b7903409e865c83bcbc54835049f043bc15`.

Each of the four existing H test files restores exact parent source by reversing only that literal replacement. Assertions, methods and providers retain their business meaning. Historical reviewer source is byte-identical to its preserved original. Its qualified copy restores that entire source by reversing the same one positive-helper literal; negative PNG/GIF inputs and business assertions are unchanged. E/`windows-source-facts.json`, original/corrected bytes, decoder observations and pre-execution hashes retain these comparisons.

The fresh unchanged whole original reviewer source has **31 cases: six passes, two failures, 23 errors, 124 assertions**, because its positive helper is correctly rejected. That unsuccessful diagnostic remains openly preserved. The unchanged PNG/GIF negatives separately pass. The authorized fixture-only qualified source passes **31/223**. Its dedicated original exact-path case passes **one/seven**. These are qualified-copy successes, not byte-identical-whole-original successes. A first qualified launch used a filename inconsistent with its unchanged PHPUnit class and executed no valid cases; its empty XML/log is retained and excluded.

## 9. H-IR-02 original RED reproduction

The exact original case-sensitive Linux legacy-file replacement case freshly fails on the exact parent: one failure/six assertions, with both Course rows changed and Vault affected count two. It freshly stops on the candidate's known defective positive PNG when run with byte-identical original source: one failure/five assertions at upload validation. This diagnostic does not establish a remaining path defect.

The authorized fixture-only source then passes the exact original scenario: only the chosen Course changes and the other real file's path is retained. Independently authored case/accent/trailing-space real-file cases also pass. The maintained 35-selector matrix records distinct Linux inodes, path hex, SQL collation equality one and binary equality zero, preserving alternate rows and their versions. Raw labels `hcir-original-parent-exact-path`, `hcir-original-candidate-exact-path` and `hcir-qualified-original-exact-path` retain separate XML/log/SQL/state evidence. The original RED is not overwritten by the qualified result.

## 10. Seven-selector byte-exact matching

All seven selectors retain ordinary equality for possible index use and add bound binary equality (`CAST(column AS BINARY)=CAST(? AS BINARY)`; BLOB casts on SQLite). The same loop covers `courses.photo`, `blog_posts.image`, `course_categories.image`, `teachers.photo`, `testimonials.photo`, `notices.image` and whole `site_settings.value`. No caller-controlled identifier is interpolated.

The fresh maintained path lane passes **37 cases/717 assertions**: five identity families for each selector (case, accent, combining Unicode, trailing padding and multibyte case), mixed unsupported-owner exclusion and concurrent different-path progress. Every pair uses two real files with distinct inodes. Actual SQL comparisons and EXPLAIN observations are retained. Only one selected row advances its native document/revision; the alternate full row and version stay identical; affected count, exact replay and stale rejection agree with the chosen set.

The plan's exact set drives participating-owner checks, versions, writes, references and receipts. A collation-equivalent unsupported whole setting is excluded; an actual exact unsupported setting still rejects the complete replacement in the preserved reviewer controls. Arbitrary substrings and rich HTML are not rewritten. No global collation or filename normalization was introduced.

## 11. Discovery, locking and membership verification

Discovery is a nonlocking byte-exact ordered read. Each discovered target is then locked by ascending primary ID with the exact predicate repeated. A final exact ID reread must equal the locked list. The final locked rows, asset/pin and exact path generation enter the expected fingerprint. Changed rows cannot authorize writes through stale discovery.

The new independent membership challenge uses a separate native PDO holder to lock an existing Course. A child replacement reaches its primary-ID `FOR UPDATE` wait; the test records the actual process list, inserts a newly matching row on another connection, releases the holder and observes rejection. Complete pre/post authoritative state is identical, with no completed receipt. The first attempted schedule did not reach the lock because the reviewer omitted the mandatory `zend.exception_ignore_args=1` child setting; the source/log remain, and only the reviewer launcher was corrected. The final native set passes seven cases/70 assertions, including this schedule.

Query plans confirm primary-key locking instead of an unindexed broad locking scan. Present unindexed path fields can still require a nonlocking read scan. This does not claim universal serialization of arbitrary legacy writers or universal deadlock freedom.

## 12. Native concurrency and competing operations

Fresh maintained/preserved cases cover same-asset replacements, stale requests, unrelated path progress, replacement/removal, replacement/attachment, removal/attachment and an owner changing its reference while replacement waits. Their complete rows, documents, pins, references, receipts and held-byte observations pass.

The new independent different-path challenge uses two case-distinct real Course files and distinct PHP/MariaDB sessions. One caller holds a provisional replacement and an open root; the other commits its own replacement before that root's disposition. Rolling back the first preserves the peer's committed Course and receipt while restoring the first Course and removing its provisional receipt. This is additional evidence beyond the maintained Branding different-path schedule.

All native and fault execution uses actual disposable MariaDB connections/processes, not mocked locks. No broad serialization workaround, application retry/reconnect or new infrastructure is present.

## 13. Cross-owner rollback and receipts

`media-vault/v1` and `vault-gate/v1` remain unchanged. Exact receipt replay, conflicting receipt rejection, stale versions, same-root composition and generation semantics pass freshly. Owner-specific documents/revisions and current references remain owned by their existing A–G writers. Only the intended exact path generation advances.

The new independent late failure injects a database trigger at final Vault document creation after provisional Course/Blog owner work. It compares all authoritative asset/admission/document/reference/hold/receipt and content rows, observes complete rollback and verifies retained staged bytes. The preserved reviewer suite separately passes caller-savepoint failure and root rollback controls. Failed/rejected replacements do not partially publish participating modules.

All ten H protocol-fault cases pass **501 assertions**; frozen A–G fault lanes pass too. First exception identity, secondary rollback diagnostics, acknowledged-commit uncertainty, matching-receipt observation and caller sentinels remain intact. There is no new permanent worker, callback boundary or post-COMMIT rollback.

## 14. Media pins, holds, preview and collector

Fresh H functional/native/boundary and preserved reviewer controls retain permanent library pins, shared references, immutable stored bytes, authenticated audience-bound previews, old valid public held URLs and content remaining after library removal. Wrong-user/guest/expired preview access rejects. Corrupted bytes/metadata fail closed in the existing selection/serving contracts.

Remove-from-library withdraws future selection without unlinking referenced/held bytes. Explicit bounded purge and clean physical collector controls pass, including actual deletion of eligible bytes and protection of current/held ones. Cache-pending recovery and the actual bounded scheduled event pass in the qualified original reviewer source. The stricter decoder does not replace lifecycle admission/hold authority. These executed protections are distinct from the unexecuted large-input memory authority challenge in section 6.

## 15. Authorization and containment

Fresh maintained and qualified reviewer HTTP checks preserve Admin/Staff upload, Admin-only destructive operations, guest/ordinary-user denials, native feature gating and required participating-owner opt-ins. Existing routes/forms/picker tests pass; correction changes no UI source. No new manual browser visual acceptance is claimed or required by this correction's unchanged UI boundary.

The actual workspace bootstrap independently reports all eight feature opt-ins **false** and release containment **true** in E/`workspace-effective-containment.json`. The real `.env` is byte-preserved. Disposable tests use explicit process/configuration overrides; the full portable runner's historical containment override is confined to its fixture. No Hostinger, production codec/configuration, cron, migration, backup/provenance, advisory remediation, deployment or activation operation was performed or required for this local review.

## 16. Fresh reviewer-authored challenges

Final independently authored executed source is `IndependentBitmapReviewTest.php`, `IndependentNativeReviewTest.php`, `IndependentDecoderBoundaryTest.php` and `review_peer.php`, outside committed application/test directories. Hashes were captured before execution. The final successful new set is **42 unique cases/177 assertions**: bitmap **33/100**, native **seven/70**, decoder boundaries **two/seven**. Earlier native v2 and diagnostics are separate executions, not extra unique cases.

The new set includes exact original negative bytes, corrected positive PNG, all four complete/truncated formats, multi-frame/offset/damaged GIF, APNG default variants, animated/damaged WebP, frame-count and image ceilings, missing GD, low-memory small-input staging with no authority, real case/accent/padding paths, different-path progress, membership expansion during locking, late cross-owner rollback and actual JPEG warning/handler restoration. It calls supported services directly and authors its own assertions, rather than invoking implementer test methods.

Separately, the isolated helper allocation probe observed the fatal behavior in section 6 and is not a successful PHPUnit case. The later native memory test/worker are **unexecuted** after screening; no assertion, admission observation or positive image decode is invented for them. Reviewer harness mistakes (bare `base_path`, missing child runtime setting, filename/class mismatch and initial response serialization) are retained separately from product behavior. No candidate fix or weakened maintained assertion repaired any harness.

## 17. Frozen A–G regression results

All **34 frozen maintained A–G lanes** freshly pass, retaining **850 executions/836 unique identities**. Course/FAQ, Blog, Categories, Teachers D-01/D-02, Testimonials, Notices F-01/F-02, Branding G-IR/G-CIR/G-CIR2, shared media, caller/receipts/faults, source and containment contracts match the correction's committed-source baseline case by case.

The three exact original G source groups pass **13/570**, **12/144** and **23/169**. Six preserved F reviewer groups pass **62 cases/1,277 assertions**. Together those nine supplemental groups are **110 cases/2,160 assertions**, separate from maintained counts and new reviewer cases. Original G source hashes and business expectations remain intact. The historically documented F publication observer-SQL adaptation is disclosed in the fresh copied source manifest; business mutations/assertions are unchanged.

Fourteen frozen native bodies are byte-identical across frozen G, parent and candidate. No frozen writer or committed test was modified during review.

## 18. Full suite, native ledger, skip reconciliation and source integrity

The independently authored E/`independent_recount.py` parses actual leaf JUnit identities/outcomes/assertions, rejects empty or duplicate ledgers, and verifies source-baseline records and SQL exports. It establishes:

| Measure | Fresh result |
|---|---:|
| Full application cases | 3,272 |
| Passed / skipped | 2,711 / 561 |
| Assertions | 26,370 |
| Failures / errors | 0 / 0 |
| Maintained lanes | 39 |
| Successful qualification executions | 990 |
| Unique maintained successes | 976 |
| Added / removed identities | 94 / 0 |
| Portable skips with native success | 464 |
| Unchanged separately unqualified historical identities | 97 |

The 94 additions are exactly 48 image, 37 exact-path and nine codec/resource identities. All old outcomes remain unchanged. The sole old portable assertion delta is the unchanged recursive editor-source scan, 479→483, for four new PHP files. Every fresh full-suite and maintained record equals the final correction raw baseline; the 97 unmatched skip identities equal the prior H review's exact historical set. Skips are not passes. The original failed reviewer/source diagnostics and empty-class launch are excluded from successful totals.

| Maintained raw XML label | Cases | Assertions |
|---|---:|---:|
| `hcir-frozen-regression-command-final` | 29 | 566 |
| `hcir-frozen-regression-teacher-native` | 15 | 134 |
| `hcir-frozen-regression-teacher-engines` | 4 | 36 |
| `hcir-frozen-regression-teacher-faults` | 17 | 614 |
| `hcir-frozen-regression-course-profile` | 7 | 53 |
| `hcir-frozen-regression-course-faults` | 16 | 612 |
| `hcir-frozen-regression-blog-business-concurrency` | 125 | 1001 |
| `hcir-frozen-regression-blog-faults` | 17 | 614 |
| `hcir-frozen-regression-category-engines` | 4 | 36 |
| `hcir-frozen-regression-category-faults` | 17 | 614 |
| `hcir-frozen-regression-course-http-media` | 30 | 313 |
| `hcir-frozen-regression-historical-source-contract` | 37 | 780 |
| `hcir-frozen-regression-testimonial-functional` | 55 | 449 |
| `hcir-frozen-regression-testimonial-native` | 15 | 131 |
| `hcir-frozen-regression-testimonial-engines` | 4 | 36 |
| `hcir-frozen-teacher-functional-final` | 55 | 516 |
| `hcir-frozen-course-faq-final` | 8 | 67 |
| `hcir-frozen-category-functional-final` | 47 | 420 |
| `hcir-frozen-course-engines-final` | 4 | 38 |
| `hcir-frozen-blog-engines-final` | 4 | 32 |
| `hcir-frozen-testimonial-faults-qualified-final` | 17 | 614 |
| `hcir-frozen-notice-final-all` | 38 | 638 |
| `hcir-frozen-notice-engines-qualified-final` | 4 | 36 |
| `hcir-frozen-notice-faults-qualified-final` | 17 | 614 |
| `hcir-frozen-category-native-final` | 13 | 108 |
| `hcir-frozen-peer-regression` | 12 | 264 |
| `hcir-frozen-prior-correction-native` | 17 | 261 |
| `hcir-frozen-editor-native` | 11 | 122 |
| `hcir-g-focused` | 40 | 701 |
| `hcir-g-engine` | 12 | 112 |
| `hcir-g-fault` | 10 | 497 |
| `hcir-correction-final` | 40 | 463 |
| `hcir-cir-native-final` | 62 | 646 |
| `hcir-storage-native-final` | 47 | 477 |
| `hcir-vault-functional-final` | 36 | 298 |
| `hcir-vault-fault-final` | 10 | 501 |
| `hcir-correction-images` | 48 | 333 |
| `hcir-correction-paths` | 37 | 717 |
| `hcir-correction-codecs` | 9 | 31 |

All 64 per-run SQL export records verify exit status, nonempty size and SHA-256, including diagnostic runs. Four final databases were exported before shutdown. Full-suite XML reread from live tmpfs equals the retained export exactly. Four candidate source copies each match all **784** source/report manifest paths, and the exact parent matches all **710** archive files. All **122** installed Composer package version/source/dist records match unchanged lock metadata. Runtime is PHP **8.4.26/mysqlnd**, MariaDB **11.8.9**, InnoDB, READ COMMITTED, an ordinary database-scoped account. Main/probe PFS is OFF and application PFS SELECT rejects with **1142**; frozen fixtures retain their ON preconditions without privileged application access. Both configured driver names run on MariaDB; a separate MySQL server is not claimed.

Cached JPEG/WebP GD capabilities were copied only into disposable fixtures, with before/after capability and binary hashes retained. No real PHP configuration or dependency was changed. Windows PHP **8.4.20** syntax passes all ten paths. Installed Pint `--format agent` on disposable candidate copies exits zero and changes none; Git whitespace passes. The first attempt to format newly authored ignored reviewer files under restricted Windows access reported unwritable files; Linux disposable reviewer copies were then formatted, hashed and executed. No original code was formatted.

All **18,623** pre-existing inventoried source/environment/report/evidence/artwork files remain byte-identical, zero missing/changed, in E/`windows-preservation-after.json`. Only this requested report and new ignored review evidence are deliverables. Cleanup stops exactly **nine** positively identified `ge-hcir-*` containers, **two** verified review fault proxies and the review-started daemon after exports. No historical container/image/source/evidence was removed. E/`cleanup.json`, `cleanup-complete.json`, `final-runtime-exports.json`, `runtime-source-parity.json`, `dependency-source-parity.json` and `independent-ledger.json` retain details.

## 19. Confirmed local findings and exact next action

The two original H-IR reproducers are resolved in the executed candidate/qualified-positive evidence. No additional confirmed byte-exact replacement, receipt, authorization or authority-publication defect was established in the executed supported scenarios. The new resource concern remains material and must not be overridden by the green maintained suites.

**Resource qualification remains open:** helper-level fatal allocation before memory preflight is directly observed; source proves the ordering and the H stage call path. The exact larger supported native/HTTP behavior and complete authority observations were not executed after security screening. Accordingly this report does not assign a proven supported-entry P2 authority defect, claim a safe native failure, or represent an unexecuted case as a pass. The result is an incomplete correction review rather than a local freeze. Static review identifies the narrow boundary for subsequent authorized work: H's encoded-input read and available-memory preflight, preserving the complete-image checks, immutable staging, owner bodies and default containment. No correction was implemented here.

The next action is focused resolution/qualification of that H resource boundary using the preserved source/diagnostic and bounded checks that do not repeat blocked fatal-allocation experiments. Document the intended ordinary validation rejection, pre-read resource ordering and supported staging/HTTP state before seeking a freeze. No broad rewrite, new dependency, A–G alteration, production task, redesign or next CMS phase follows from this report. Keep all eight opt-ins OFF and containment ON. Stop after this report and verdict.

## 20. Final independent verdict

**INCOMPLETE**

**PHASE IV SHARED-HOSTING SLICE H CORRECTION INDEPENDENT REVIEW INCOMPLETE — ADDITIONAL LOCAL EVIDENCE REQUIRED**

Candidate `533f7fdf27aa374a986e9cfdab6a5cab0fd1b2a2` is not frozen by this review. Maintained/full, original correction and fresh reviewer successes are preserved; they do not settle the observed preflight allocation concern. Automatic security screening prevented completion of further memory-pressure proof; no workaround or further such experiment was attempted. Production release remains outside scope.
