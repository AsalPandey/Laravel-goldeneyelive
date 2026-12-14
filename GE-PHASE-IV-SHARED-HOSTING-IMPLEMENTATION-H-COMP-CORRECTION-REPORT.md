# Golden Eye Academy — Phase IV / Slice H — H-COMP-01 correction report

Local implementation handoff, 26 October 2026 (Asia/Katmandu). Evidence directory **E** is `storage/app/phase-iv-h-comp-correction-20261026`. This report records implementation qualification and does not grant independent acceptance or production release readiness.

## 1. Exact Git baseline and ancestry

Baseline: `533f7fdf27aa374a986e9cfdab6a5cab0fd1b2a2`; its sole parent remains `5fe4fd11e2858b60c04c2c8a03dcabf335acb647`. Frozen G remains `8c54ad5ec43c01c2014a1ea7514018c69e06c569`, with the preserved A–G ancestry. Tracked/staged state was clean before implementation. E/`git-before.txt`, `ancestry.txt`, `source-manifest.json` and `original-helper.php` preserve the starting state. Historical untracked reports and artwork were retained.

## 2. H-COMP-01 original independent finding

The focused independent completion report identified P2 H-COMP-01: `MediaVaultBitmap::accepts()` called `file_get_contents($path, length: 10485761)` before reading the memory limit or current usage. Its later guard could reject an image only after the encoded input had already been allocated. Historical FAIL/INCOMPLETE reports, the earlier interrupted/pressure observation, original reviewer PHP, fixture bytes and original hashes are unchanged. No historical fatal/pressure experiment was rerun.

The exact bounded witness is a complete corrected 1×1 PNG followed by 144 × 65,536 `x` bytes: **9,437,252 bytes**, SHA-256 `c0d591a832e6b2bb8e6876edf63076cc1987d29f3bc50a1b96b6216f63df3e6d`. The absent temporary input was reconstructed by streaming bounded chunks and verified against the original size/hash.

## 3. Original RED reproduction and frozen regressions

The unchanged original reviewer source reproduced **6 passes, 2 failures, 78 assertions** on baseline 533f7fd; native staging and authenticated HTTP reached the prohibited read before any budget observation. E/`hcc-original-red.xml`, `.log`, `-result.json`, `.sql`, `original-reviewer-source-hashes.json` and `observations/hcc-original-red` preserve the exact execution.

All probes use an actual **512M** PHP process limit, a virtual **10M** limit and **2 MiB** usage where applicable, plus a sentinel that prevents the encoded read before allocation. There is no real memory-pressure experiment. The maintained regression adds **61 identities** across direct helper, native stage/publish and authenticated upload paths. Against unchanged production source its initial frozen native run recorded **13 passes, 28 assertion failures and 20 prevented-operation errors, 259 assertions**. These are bounded ordering/resource failures, not OOMs. E/`hcc-maintained-frozen-red.*` and `frozen-regression-hashes.json` retain RED and the initial source hashes.

The first full application execution exposed a new-test fixture mistake: the SQLite workflow used `:memory:`, which the existing shared native connection profile explicitly refuses. That run is retained in `hcc-full.*`: **2,744 passed, 561 skipped, 28 setup errors, 26,566 assertions**; all old testcase outcomes remained intact. The only subsequent test-source change is in `prepareWorkflow()`, adding the existing project's isolated SQLite-file convention. Every test method, data provider and business assertion body remains byte-identical to the initial freeze, as independently token-hashed in `portable-fixture-only-delta.json`. No production change was made for this fixture repair.

The final test sources were frozen in `frozen-portable-regression-hashes.json`, then executed against the preserved original helper: **13 passes, 28 assertion failures, 20 prevented-operation errors, 231 assertions**. The exact same sources pass against the correction: **61/61, 378 assertions** on portable SQLite. The final full application suite and all 40 native lanes were then rerun with those sources unchanged; final qualification labels use `hcc2-`. Earlier diagnostic/qualification runs remain separate and are not added to final unique totals.

The first diagnostic test run used a custom exception whose class was unavailable to PHPUnit's parent deserializer; the sentinel was changed to built-in `RuntimeException` before the frozen RED run. Original diagnostic outputs are retained. No business expectation was weakened.

## 4. Precise allocation path and root cause

Real Symfony/Laravel `UploadedFile` objects retain a pathname and metadata, rather than an additional complete encoded image string. The HTTP image rule performs MIME/extension/size validation. Symfony MIME inspection delegates to fileinfo; PHP's libmagic file path reads into its bounded inspection buffer rather than materializing the complete uploaded file. See the installed Symfony sources and [PHP 8.4 fileinfo source](https://raw.githubusercontent.com/php/php-src/PHP-8.4/ext/fileinfo/libmagic/magic.c). The existing stage boundary obtains file size, MIME and header dimensions, then calls the bitmap helper. These metadata observations precede the helper's current-process usage measurement.

For the four allowed formats, `getimagesize($path)` performs header inspection without GD pixel decoding; no extended metadata argument is requested. PHP's [image header implementation](https://raw.githubusercontent.com/php/php-src/PHP-8.4/ext/standard/image.c) was inspected for these paths. It does not establish complete content validity. The original helper then introduced the avoidable whole-input string at line 19, before its memory check. Byte substring/concatenation buffers, PNG inflation and frame decoding occur later in the existing parsers.

On success only, staging next calculates identity/hash, prepares the private directory, reserves the asset, streams immutable bytes, verifies size/hash and seals the asset. Vault publication then creates admissions, document/reference/pin and receipt authority. No changes to those boundaries were necessary.

## 5. Narrow implementation correction

Only `app/Support/MediaVaultBitmap.php` changes production behavior. `accepts()` now validates size and establishes memory headroom before header inspection or whole-input reading, obtains dimensions through the file path, and qualifies decoder working memory before the read. The bounded read requests qualified size + 1, rejects false reads or size drift, verifies actual byte-header dimensions/MIME against the preflight header and checks live headroom again before parsing, inflation or decode.

Two private methods parse a trustworthy finite limit and compare cost to remaining memory. Every old bitmap method other than `accepts()` is byte-identical at the method-body level: PNG CRC/content/frame validation, GIF dictionary/frame validation, JPEG completeness and WebP frame validation are unchanged. `CourseMutation.php`, `ManagedCourseMedia.php`, HTTP controllers, routes, migrations, dependencies and all old tests remain byte-identical to baseline.

## 6. Pre-allocation resource qualification

The accepted limits remain: **10,485,760 encoded bytes**, **8,192 per dimension**, **16,777,216 canvas pixels**, **100 frames**, **33,554,432 aggregate frame pixels** and **402,653,184 bytes** of estimated work. The existing estimate remains `pixels × 16 + encoded bytes × 4 + 16 MiB`. Pre-read qualification additionally accounts for the initial encoded string; post-read qualification observes that string in live usage. Initial metadata inspection has an encoded-copy/margin budget before it runs. Existing canvas/frame bounds still precede the corresponding per-frame inflation/decoding.

Only `-1` means unlimited PHP memory; the finite application work cap still applies. Decimal, K/M/G, hex, octal, binary, optional plus and valid spacing forms are preserved. Zero, other negatives, malformed and overflowing limits fail closed without PHP parsing warnings or process-state changes. Checked digit accumulation/multiplication and subtraction-based headroom comparison avoid integer overflow. Failed/negative/oversized sizes and extreme usage are rejected before the protected operation. Tests cover exact fit and one byte short, changed input size, read failure and headroom lost after reading. This retains conservative admission estimates; it does not claim a universal OS-level allocation guarantee or change the accepted image policy.

## 7. Native and authenticated HTTP GREEN

Final maintained lane `hcc2-memory-final`: **61 passed, 406 assertions**, zero failures/errors/skips, on the unchanged final frozen tests and final production source. Native and authenticated HTTP cases include the exact original witness, low copy headroom, anticipated 4096² decoded pixels, malformed limits, corrupt CRC, truncated data, invalid later GIF frame and missing WebP decoder. The insufficient-budget traces contain memory qualification and no input-copy attempt; decoder/inflate sentinels establish that rejected resource qualification cannot fall through to the protected operation. Generous-budget controls establish that qualification precedes the input read on accepted paths too.

The exact original reviewer source rerun records **7 passes, 1 historical trace-oracle failure, 78 assertions**: both defect cases now pass. Its small-input control explicitly requires the defective sequence `input-copy-attempt → memory-limit-read → memory-usage-read`; the corrected trace is `memory-limit-read → memory-usage-read`, with the original image-validation and authority/file assertions still passing. That original source/output is preserved, not counted as an all-green run. A separately identified copy changes only that trace observation and passes **8/8, 78 assertions**. E/`qualified-reviewer-delta.json` documents the exact one-line delta and both hashes. Witness bytes, allocation sentinel and every business assertion are unchanged.

## 8. Valid image and codec preservation

Native and HTTP controls preserve PNG, JPEG, GIF, WebP, valid multiframe GIF, the exact witness and the 10 MiB encoded ceiling. Successful uploads preserve original SHA-256/size and exact stored bytes. Existing tests additionally preserve APNG/WebP animation, interlaced PNG, progressive JPEG and nontrivial codec output. Incomplete containers, corrupt CRC/pixels and invalid later frames remain rejected. Missing GD/WebP function availability is exercised by isolated capability probes before any prohibited decode.

The positive PNG correction from 533f7fd is retained: SHA-256 `5e3d382db4dd83d59aa5742793ad6b7903409e865c83bcbc54835049f043bc15`, complete pixel data, valid chunk CRCs. **No existing fixture bytes changed in this correction.** Historical defective fixture/source evidence remains unchanged; there is no permissive CRC validator. The existing cached native GD module supplies all four formats in disposable runtimes only; application dependencies were not changed.

## 9. Rejected-upload zero-authority proof

Every new rejected native/HTTP case snapshots and compares complete rows from `cms_media_assets`, `cms_asset_admissions`, `cms_content_documents`, `cms_document_admissions`, `cms_media_references`, `cms_document_holds` and `cms_mutations`, together with recursive private-file SHA-256 values. Each fixture first publishes a valid private asset and permanent Vault pin. Those identities, rows and bytes remain identical after rejection, and the attempted receipt is absent. Thus no staged/sealed file, Ready asset/admission, Vault document/admission, reference/pin or completed receipt is introduced. Memory limit, JPEG warning setting, error reporting and PHP error-handler identity are also unchanged. Raw before/after rows, file hashes, actual process observations and operation traces are in E/`observations/hcc2-memory-final`.

## 10. H-IR-01 and H-IR-02 preservation

The unchanged maintained image correction suite passes **48/48, 333 assertions**; the exact-path matrix passes **37/37, 717 assertions** across all seven selectors. Original corrected-fixture H reviewer scenarios pass **31/31, 223 assertions**; reused independent bitmap/native/decoder-boundary controls pass **33/33 (100)**, **7/7 (70)** and **2/2 (7)** respectively. Their historical PHP source is copied unchanged with recorded hashes. The native `media-vault/v1` and `vault-gate/v1` contracts, exact selected primary identity, collation-distinct exclusion, same-root cross-owner replacement, replay/stale handling, caller rollback, old image holds, authenticated preview, removal/purge/collection, recovery and Admin/Staff/legacy boundaries remain covered by existing H lanes.

The first original H scenario run had four concurrency harness failures because its unchanged worker was copied beside the test rather than to its hardcoded `storage/app/reviewer/peer.php` path. After copying the same worker bytes to the required path, all 31 unchanged scenarios passed. Both executions and `original-worker-path-correction.json` are retained; no application code or test assertion changed to fix that invocation.

## 11. Frozen A–G regression results

All original **39 maintained lanes** pass with the same testcase outcomes and per-case assertion counts as the prior accepted implementation qualification. The added memory lane brings the total to **40**. Courses/FAQ, Blog, Categories, Teachers D-01/D-02, Testimonials, Notices F-01/F-02, Branding G-IR/G-CIR/G-CIR2, shared/held media, native receipts, caller savepoints, engine refusals, fault recovery and source/containment contracts were executed freshly. All **fourteen frozen native body hashes** match G, 533f7fd and current source. Reused G/F reviewer controls also pass; supplemental identities are kept separate from maintained totals.

| Maintained lane | Cases | Assertions |
|---|---:|---:|
| `hcc2-frozen-regression-command-final` | 29 | 566 |
| `hcc2-frozen-regression-teacher-native` | 15 | 134 |
| `hcc2-frozen-regression-teacher-engines` | 4 | 36 |
| `hcc2-frozen-regression-teacher-faults` | 17 | 614 |
| `hcc2-frozen-regression-course-profile` | 7 | 53 |
| `hcc2-frozen-regression-course-faults` | 16 | 612 |
| `hcc2-frozen-regression-blog-business-concurrency` | 125 | 1001 |
| `hcc2-frozen-regression-blog-faults` | 17 | 614 |
| `hcc2-frozen-regression-category-engines` | 4 | 36 |
| `hcc2-frozen-regression-category-faults` | 17 | 614 |
| `hcc2-frozen-regression-course-http-media` | 30 | 313 |
| `hcc2-frozen-regression-historical-source-contract` | 37 | 780 |
| `hcc2-frozen-regression-testimonial-functional` | 55 | 449 |
| `hcc2-frozen-regression-testimonial-native` | 15 | 131 |
| `hcc2-frozen-regression-testimonial-engines` | 4 | 36 |
| `hcc2-frozen-teacher-functional-final` | 55 | 516 |
| `hcc2-frozen-course-faq-final` | 8 | 67 |
| `hcc2-frozen-category-functional-final` | 47 | 420 |
| `hcc2-frozen-course-engines-final` | 4 | 38 |
| `hcc2-frozen-blog-engines-final` | 4 | 32 |
| `hcc2-frozen-testimonial-faults-qualified-final` | 17 | 614 |
| `hcc2-frozen-notice-final-all` | 38 | 638 |
| `hcc2-frozen-notice-engines-qualified-final` | 4 | 36 |
| `hcc2-frozen-notice-faults-qualified-final` | 17 | 614 |
| `hcc2-frozen-category-native-final` | 13 | 108 |
| `hcc2-frozen-peer-regression` | 12 | 264 |
| `hcc2-frozen-prior-correction-native` | 17 | 261 |
| `hcc2-frozen-editor-native` | 11 | 122 |
| `hcc2-g-focused` | 40 | 701 |
| `hcc2-g-engine` | 12 | 112 |
| `hcc2-g-fault` | 10 | 497 |
| `hcc2-correction-final` | 40 | 463 |
| `hcc2-cir-native-final` | 62 | 646 |
| `hcc2-storage-native-final` | 47 | 477 |
| `hcc2-vault-functional-final` | 36 | 298 |
| `hcc2-vault-fault-final` | 10 | 501 |
| `hcc2-correction-images` | 48 | 333 |
| `hcc2-correction-paths` | 37 | 717 |
| `hcc2-correction-codecs` | 9 | 31 |
| `hcc2-memory-final` | 61 | 406 |

## 12. Complete application/native identity ledger

The complete application suite passes **3,333 cases: 2,772 passed, 561 skipped, 26,750 assertions**, zero failures/errors. Baseline was 3,272 / 2,711 / 561 / 26,370. Exactly **61 identities added, zero removed**; every old outcome is unchanged. The sole old assertion-count change is the unchanged source-inventory test `CmsRichTextEditorTest::test_legacy_editor_is_absent_from_cms_source_and_configuration`, **483 → 485**, because it sees the two additive PHP test files. The new portable cases contribute 378 assertions.

The **40 maintained lanes** contain **1,051 successful executions** and **1,037 unique successful identities**, preserving all previous 990 executions / 976 identities. Of 561 portable skips, **464** match native passes; the same **97 historical identities** remain unqualified. E/`correction-ledger.json` retains complete identities, outcomes, assertion differences, added/removed sets and deduplication. Every final old maintained record is compared with the old JUnit records. Diagnostic repeats and supplemental runs are excluded from unique maintained totals.

| Reused reviewer / supplemental lane | Cases | Assertions |
|---|---:|---:|
| `hcc-qualified-order` | 8 | 78 |
| `hcc-fresh-bitmap` | 33 | 100 |
| `hcc-fresh-native` | 7 | 70 |
| `hcc-decoder-boundary` | 2 | 7 |
| `hcc-qualified-original-final` | 31 | 223 |
| `hcc-g-original13` | 13 | 570 |
| `hcc-g-original12` | 12 | 144 |
| `hcc-g-original23` | 23 | 169 |
| `hcc-preserved-editor` | 14 | 225 |
| `hcc-preserved-publication` | 14 | 396 |
| `hcc-preserved-http-media` | 9 | 144 |
| `hcc-preserved-deadlock-images` | 3 | 36 |
| `hcc-preserved-original-qualified` | 11 | 127 |
| `hcc-preserved-peer-sequence` | 11 | 349 |

Exact commands, environment arguments, result exits, raw JUnit, log output and per-run database exports are retained beside the ledger. Ordinary native profile: PHP **8.4.26**, MariaDB **11.8.9-MariaDB-ubu2404**, **READ-COMMITTED**, Performance Schema OFF and application PFS access denied with driver code 1142. Separate engine/PFS and fault-proxy fixtures retain their existing profiles. The full application suite runs with portable SQLite in its isolated fixture. No production database or environment is involved.

## 13. Source hashes and historical preservation

Of **19,820** inventoried pre-existing files, **19,819** are byte-identical and exactly one has the authorized production correction: `app/Support/MediaVaultBitmap.php`. None is missing or unexpectedly changed. Two maintained PHP test files are additive. Original reports, reviewer evidence/bytes/hashes/SQL, all old test sources, environment, dependencies and historical artwork remain intact. All four final runtime source copies match **788** manifest paths; dependency source/version/lock parity covers all 122 installed packages. PHP syntax, required Pint `--dirty --format agent`, Git whitespace and frozen-source checks pass.

| Deliverable source | Tested SHA-256 |
|---|---|
| `app/Support/MediaVaultBitmap.php` | `c2befb17836ae55fdf960b080e40f2bcc10a9cc930791ebd2c262fe333e60e61` |
| `tests/Feature/SharedHostingMediaVaultMemoryBudgetTest.php` | `8d3283acc7ce44e8d11e9f2623ef3132e944d04a0e897d139748738d9e77ccc3` |
| `tests/phase_iv_vault_memory_instrumentation.php` | `c1fe2b78ca64750cc64fb57512100d22a0d23fcad26f44a997655330e4cddcab` |

E/`static-results.json`, `final-source-manifest.json`, `runtime-source-parity.json`, `dependency-source-parity.json`, `commit-verification.json` and frozen regression hashes provide exact comparisons. No frontend source changed; existing build artifacts are preserved. Laravel best-practice skill/rules were read; Boost SearchDocs was attempted before changes and its network-resolution failure is recorded in `search-docs-response.json`. Installed source and official PHP documentation supplied the fallback. An evidence-only re-counter initially treated PHP's empty JSON options array as an object; the original script/diagnostic is retained, and normalization changed no test source, result or business assertion.

## 14. Evidence export and owned cleanup

Raw RED/GREEN commands, source hashes, JUnit, traces, zero-authority observations and per-run SQL exports are retained in E. Every recorded per-run export is verified by successful exit, byte length and SHA-256; three final SQL exports and byte-identical live/exported full-suite JUnit are recorded in `final-runtime-exports.json`. Fault transcripts and actual runtime metadata are exported before shutdown. Cleanup stops only **seven named owned containers**, **two verified owned fault proxies** and the owned disposable daemon. No historical source, container, cached image, artwork or media is removed. E/`cleanup.json` and `cleanup-complete.json` record verified shutdown.

## 15. Exact correction commit and sole parent

- New local correction commit: `4e1bc6cdafe121bfbb00bee185762d328b220aef`.
- Sole parent: `533f7fdf27aa374a986e9cfdab6a5cab0fd1b2a2`.
- Branch: `codex/phase-iv-media-vault-h`.
- Scope: one production helper and two additive regression/instrumentation files; committed blobs equal tested source.
- Tracked and staged state is clean. This report and historical untracked artifacts remain local handoff files, following the existing H reporting convention so the report can record the actual commit identity.
- No push, merge, rebase, dependency change, deployment or feature activation.

## 16. Implementation verdict and independent-review handoff

**SUCCESS**

**PHASE IV SHARED-HOSTING SLICE H H-COMP-01 CORRECTION COMPLETE — READY FOR FRESH INDEPENDENT RE-REVIEW**

Fresh independent review should compare `4e1bc6cdafe121bfbb00bee185762d328b220aef` with sole parent 533f7fd and challenge the frozen RED/GREEN ordering witness, full input-copy accounting, malformed/unlimited limits, pre-decode/frame bounds, actual authenticated upload, zero-authority rejection and old H/A–G contracts. Reused reviewer tests here are implementation regression evidence, not a fresh independent review or self-approval. Slice H is not frozen.

All eight application feature defaults remain OFF and global release containment remains ON. Composer advisories, Hostinger/runtime verification, production cron, migrations, backup/restore drills, live content checks and deployment remain separate production release gates and were not performed for this local correction. No GE-1 or next-slice work is begun. Work stops after the local correction commit and this report.
