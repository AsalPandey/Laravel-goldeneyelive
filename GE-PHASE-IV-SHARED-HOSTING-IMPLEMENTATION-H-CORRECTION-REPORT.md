# Golden Eye Academy — Phase IV Slice H correction report

Completed 25 October 2026, Asia/Katmandu. Local implementation correction only.

**SUCCESS**

**PHASE IV SHARED-HOSTING SLICE H CORRECTION COMPLETE — READY FOR FRESH INDEPENDENT RE-REVIEW**

Correction commit: `533f7fdf27aa374a986e9cfdab6a5cab0fd1b2a2`. Sole parent: `5fe4fd11e2858b60c04c2c8a03dcabf335acb647`. Slice H is not independently accepted or frozen.

Evidence **E** means `storage/app/phase-iv-h-correction-20261025/`. Final qualification labels begin `hc2-`. Earlier RED, unsuccessful diagnostics, the complete first GREEN qualification and its exports remain preserved separately. Results below use final source and leaf JUnit identities, not historical implementation claims.

## 1. Exact Git baseline and ancestry

Entry HEAD was exactly `5fe4fd11e2858b60c04c2c8a03dcabf335acb647`, with sole parent frozen G `8c54ad5ec43c01c2014a1ea7514018c69e06c569`. Tracked and staged state were clean. Existing untracked historical reports and institutional artwork were preserved. Accepted A/B/C/D-D02/E/F/G remain ancestors. E/`ancestry.txt`, `git-before.txt`, `source-manifest.json`, `candidate.tar` and final commit metadata retain the chain and source inventory.

The H independent FAIL, H implementation report and G-CIR2 independent PASS were read completely. Relevant accepted A–F, OWN/REF and S2 sections, installed application/framework code and maintained tests were inspected. The Laravel best-practices skill was applied, including its required read-only delegated rule reader. That reader made no edits and determined no acceptance verdict.

## 2. Independent H-IR-01 and H-IR-02 findings

H-IR-01 is the P2 admission of pixel-less PNG/GIF headers as selectable private library images. H-IR-02 is the P2 expansion of an exact primary-path replacement to a different real Linux file under `utf8mb4_unicode_ci`. Both original independent findings remain valid historical results; the original FAIL report was not edited.

The correction is confined to H bitmap preparation and H replacement target selection/locking. No frozen owner business implementation, schema, dependency, controller, UI, scheduler or production-release configuration changes.

## 3. Preserved original RED evidence

Before application changes, unchanged reviewer source reproduced each defect against the exact entry candidate:

| Original case | Expected | Actual RED |
|---|---|---|
| 33-byte PNG, signature and IHDR only | Reject before staging/admission | HTTP success, Ready asset/document, admissions, reference, permanent pin, completed receipt, selection and exact invalid preview bytes; one failure/five assertions |
| 13-byte GIF89a screen descriptor only | Reject before staging/admission | Same admitted/selectable/preview authority; one failure/five assertions |
| Two case-distinct real Course files | Change only selected path | Both Courses changed; receipt affected two; one failure/six assertions |

E/`red-original-png`, `red-original-gif` and `red-original-exact-path` each retain raw XML/log/result, SQL export and observations/private bytes. The PNG fixture SHA-256 remains `c6143a55ef7224ebcdae13cca72550a2feb063757340d4f8b8f6888ca2af5593`; GIF remains `b725675ab08b318313d113c67bf427c181a2a7104c1e54a58c8bc680464b8f0c`. Historical reviewer source, its hashes, old database exports and original file observations remain byte-identical.

The final 85 image/path pre-implementation oracles are retained under E/`frozen-tests-v2`: image suite 48 cases, 40 failures/eight passes, no errors; path suite 37 cases, 36 failures plus the product rejection of an incorrectly participating unsupported owner. The additive final codec/resource oracle is E/`frozen-MediaVaultBitmapTest-v3.php`. E/`regression-freeze.json` records all three final hashes. No failed diagnostic is counted as acceptance.

## 4. Image-validation root cause

Laravel MIME/image header checks and the former H `getimagesize()` check establish recognizable type/dimensions, not complete pixel data or all animation frames. Immutable SHA/size checks then faithfully preserve invalid bytes. Correct hashes are not image-validity proof.

The request still enforces its existing authorization, MIME/extension families and configured site upload ceiling. The complete-content boundary is H `ManagedCourseMedia::stage`, before directory preparation, asset reservation, file writes, sealing or admission. Other owner staging branches and accepted legacy records are unchanged.

## 5. Image-validation correction

The finite H-only `MediaVaultBitmap` helper combines structural validation and the existing GD codecs. It checks PNG chunk bounds/CRCs, required data/end, bounded zlib output, scanline shape and complete default/APNG frame decoding. It checks GIF framing, every frame, exact LZW pixel output and end codes. It checks WebP RIFF/chunk bounds, animation headers/flags and every frame. JPEG requires complete marker/scan/end structure and rejects decoder warnings with the previous GD warning setting restored.

No first-frame-only success authorizes an animation. [PHP documents that GIF decoding returns only the first frame](https://www.php.net/manual/en/function.imagecreatefromgif.php); each supported animation frame is therefore separately qualified. [GD decoding](https://www.php.net/manual/en/function.imagecreatefromstring.php) complements the framing and complete-content checks.

The existing site limit and 10,485,760-byte staging ceiling remain. New bounds are 8,192 per dimension, 16,777,216 canvas pixels, 100 animation frames and 33,554,432 cumulative decoded frame pixels. JPEG scans are bounded. Preflight memory estimation accounts for decoded pixels, input copies and a fixed margin, rejects insufficient remaining PHP memory, and has its own ceiling. PNG decompression has an exact bounded output length.

A final source check found WebP canvas metadata could hide different encoded frame dimensions until after allocation. Additive subprocess controls deliberately throw if a pixel decoder is reached; all three first failed, including a repeated JPEG frame-header control. The final guard inspects encoded WebP dimensions and JPEG frame headers before decoding. Unchanged controls then pass. E/`predecode-bounds-red.xml` and `predecode-bounds-green.xml` preserve this RED/GREEN. The complete suite/native qualification was repeated afterward; the earlier GREEN ledger was preserved, not substituted for final qualification.

## 6. Valid-image and legacy behavior preservation

Final maintained image cases pass **48/333 assertions**, and codec/resource controls pass **9/31**. Controls include complete JPEG/PNG/GIF/WebP, one-pixel PNG, valid animation, later-frame corruption, incomplete payloads/endings, invalid CRC, dimension bombs, interlaced PNG, full-dictionary GIF, progressive JPEG, lossless WebP and low-memory rejection. HTTP tests prove valid uploads remain selectable and authenticated previews return exact original bytes. Rejected uploads preserve all existing asset/admission/document/reference/hold/receipt rows and private hashes, and direct invalid H staging creates no storage directory.

Content MIME still canonicalizes the private extension: valid PNG named `.jpg` becomes a `.png` object. Unsupported extensions/private SVG reject. Legacy public selection and rich-text embedding remain available. Private rich-text embedding was not added. Existing private selection, immutable conflict/replay and old public held bytes remain qualified. Existing opaque data after a complete image container remains compatible with the preserved immutable-byte fixture controls; required image data, checksums and format endings are validated before that boundary.

The owner explicitly authorized correcting invalid positive PNG fixture bytes. The original 68-byte PNG has a bad IDAT CRC. Only byte offsets 53–55 changed; dimensions, MIME and compressed pixels are identical. Original SHA-256: `f208070f2d0c1ef55d80e6da4d684ca4262c4abf5ec2b345fbb201c2eaf0bd3e`. Corrected SHA-256: `5e3d382db4dd83d59aa5742793ad6b7903409e865c83bcbc54835049f043bc15`. Every corrected chunk CRC and complete GD decoding were verified.

Only the four H positive helper literals changed; all original business assertion bytes remain identical:

- `tests/Feature/SharedHostingMediaVaultTest.php`: original source SHA-256 `57dd9c29efe18687980cd6826387d3f5d009a729a7292a2dbe28f1b57571605a`; final `5794517209b87ad981e8e59eb3f6a459990aa63b84a58316cc824d4efc45c04d`.
- `tests/Feature/SharedHostingMediaVaultNativeTest.php`: original source SHA-256 `f8ff62330f5a94537583d9f2539e827befbfd03be5f20c04f758408b382f2e94`; final `73f573327679b2faa25a617cedaf52302b0d3422446ba9ae52dcc7dc02f292cc`.
- `tests/Feature/SharedHostingMediaVaultNativeFaultTest.php`: original source SHA-256 `00ed4cc8f56becee8f30021e5c70fa708e236503fbb576bcb3d7edf4da68d891`; final `83df10438411a19f19eb790f0ca579270965968ac8115d64a98a6a1bf126573d`.
- `tests/Feature/SharedHostingMediaVaultBoundaryTest.php`: original source SHA-256 `73b6b7fef938e17f4d988775b0dfe57534bd9f9a1f7636201ffee0470cbe05b4`; final `ee9e790222e614fbb5930e609ab34b87dfd0a7b79559eb39817616637fc5c3cf`.

The original reviewer source is untouched in both historical evidence and E/`ReviewerVaultTest.php`. E/`ReviewerVaultTest.corrected.php` changes only its positive helper literal, with every assertion identical. The final unchanged-original whole-source diagnostic has 31 cases: 6 passed, 2 failures and 23 errors because its positive fixture is correctly rejected. This is retained openly. Its unchanged original PNG/GIF negative cases separately pass. The documented positive-fixture copy passes **31 cases / 223 assertions**, including the original Course case-replacement scenario. Neither the diagnostic nor earlier duplicate executions inflate acceptance totals.

## 7. Exact-path selector root cause

The old H target query used ordinary equality on all seven primary columns. Actual MariaDB `utf8mb4_unicode_ci` considers byte-distinct case/accent/padding/Unicode identities equivalent. Locking and version fingerprinting were internally consistent over an incorrect target set, broadening owner participation and the receipt count.

## 8. Exact-path correction across seven selectors

All seven selectors now conjoin the original equality with `CAST(column AS BINARY)=CAST(? AS BINARY)` using bound path values. SQLite uses BLOB casts. This is SQL byte identity, not PHP filtering or a different character collation. [MariaDB binary comparison](https://mariadb.com/docs/server/reference/sql-functions/string-functions/binary-operator) makes byte differences and trailing spaces significant.

The corrected set drives version computation, owner participation, native writes, receipts, affected counts and stale detection for `courses.photo`, `blog_posts.image`, `course_categories.image`, `teachers.photo`, `testimonials.photo`, `notices.image` and whole `site_settings.value`. Branding retains its finite image catalogue and whole-setting restriction. Embedded text/substrings and unrelated settings are not rewritten.

A first SQL-only correction exposed an actual unrelated-path wait: the unindexed locking scan waited on another path's row. Final H discovery is a nonlocking byte-exact SQL read. Locks then use ascending primary IDs with the exact path predicate repeated, followed by a current exact-membership check. Changed/expanded membership rejects; final row data and generation still enter the fingerprint. No frozen writer changes or index/migration are needed.

## 9. Real filesystem/database comparison evidence

The new native matrix passes 35 owner/identity combinations plus mixed-owner and concurrent-path controls: **37 cases / 717 assertions**. Every pair consists of two real Linux files with different inodes, recorded path hex and preserved JPEG hashes. Case, accent, combining characters, trailing padding and multibyte case are exercised for every selector. Actual SQL reports collation equality one and binary equality zero.

The preserved row remains completely identical; only the selected row gains its native image/document revision. Tests verify exactly one affected owner, two admitted documents/references including the new Vault pin, requested generation one, unchanged alternate-path version, exact replay stability and stale rejection. Unsupported collated-only owners do not participate; actual unsupported exact owners still reject the entire operation.

E/`runtime-metadata.json` and per-case observations retain actual columns, indexes, EXPLAIN results, SQL comparison values, sessions, complete authority state and file observations. Discovery retains the original equality for available indexes; present unindexed fields still require a read scan. Crucially, row locks are bounded to primary IDs in the exact set. No global collation or filename change occurred. This does not claim universal serialization of arbitrary legacy writers.

## 10. Global replacement authority and receipts

`media-vault/v1` remains unchanged, including publish/replace/remove/purge, actor/digest conflicts and exact completed receipt replay. `vault-gate/v1` remains keyed by exact path bytes. Only the requested path generation advances. A replay does not alter the case-distinct preserved path or rewind authority. The actual affected count is derived from the exact native owner plan.

Vault retains library documents/pins and the composite receipt; native CMS modules retain their own content documents, revisions and references. The fourteen frozen bodies include every private owner writer and the accepted shared media lifecycle methods; all hashes match frozen G.

## 11. Multi-owner rollback and stale behavior

Final preserved reviewer and native cases cover mixed Course/Blog replacement, disabled/unsupported participants, late SQL failure after provisional owner writes, caller savepoint preservation and caller-root rollback. Complete authoritative row sets, admissions, documents, references, pins, receipts and retained staged/public bytes are compared. No partial replacement or completed rejected receipt is accepted.

Current-reference changes while replacement waits retain stale rejection. The final membership reread strengthens rejection of a discovered target expansion without transferring ownership or introducing retry/worker architecture. Caller savepoint/root disposition remains with its owner.

## 12. Concurrency and native fault behavior

Actual separate PHP/MariaDB sessions qualify competing replacement winners/stale losers, different-asset progress, replacement/removal, replacement/attachment, removal/attachment and participating owner changes. The new case-distinct schedule first reproduced a real wait, then proves the peer commits while the first caller root remains open; rolling back that caller preserves the peer commit. Recorded session IDs are distinct.

All ten H protocol-fault cases pass **501 assertions**, and all required A–G fault lanes pass. First-exception identity, secondary rollback diagnostics, caller sentinels, lost/not-delivered/delayed COMMIT, observer failures and uncertain outcomes remain unchanged. No application retry/reconnect, post-attempt rollback, global handler or permanent worker was added.

Qualification uses PHP 8.4.26/mysqlnd, MariaDB 11.8.9/InnoDB, READ COMMITTED and an ordinary database-scoped account. Main/probe PFS is OFF; existing frozen fixture preconditions use ON while application SELECT remains denied with 1142. Both configured native driver names are exercised on MariaDB; a separate MySQL-server qualification is not claimed.

The cached Linux GD build originally lacked JPEG/WebP codecs. Only disposable fixture GD was rebuilt with those existing extension capabilities; exact module/library hashes and build output are retained. Windows PHP 8.4.20 has an installed GD DLL, enabled explicitly for focused codec checks. No persistent real PHP configuration, application dependency/lockfile or external image service changed. Missing codec support fails closed.

## 13. Media pins, holds and collector preservation

Permanent library pins, immutable staging/admission, authenticated audience-bound previews, old content snapshots and reference accounting remain. Remove/purge do not destroy referenced/held bytes. Genuine clean collector controls still physically delete eligible bytes after the accepted grace/admission checks; protected current/held objects remain. Cache-pending recovery and the existing bounded scheduler remain qualified.

Original review evidence, all institutional artwork and public held-image hashes are preserved. Final raw SQL, private byte observations, fault transcripts and live full-suite XML were exported before owned runtime shutdown. Evidence distinguishes per-case test cleanup from final runtime cleanup.

## 14. Authorization and feature containment

Admin/Staff upload access, Admin destructive permissions, guest/wrong-user/expired preview denials and participating owner flags pass. All eight actual feature defaults remain OFF. The real `.env` is byte-identical and has no Phase IV overrides; its containment key is absent and the unchanged configured default is TRUE. Nothing was enabled. The full portable test process uses its historical containment override solely inside its disposable fixture.

No production Hostinger access, production SQL/migrations/cron, dependency/advisory remediation, backup drill, provenance review, activation, deployment, push, merge or rebase occurred.

## 15. Frozen A–G regression results

All **34 original frozen A–G maintained lanes** pass freshly on final source: **850 executions / 836 unique identities**. Course/FAQ, Blog, Categories, Teachers D-01/D-02, Testimonials, Notices F-01/F-02, Branding G-IR/G-CIR/G-CIR2, shared references/media, native caller/receipts/faults, source and containment contracts are retained. Their original native per-case outcomes/assertions match; the four H positive fixture literals are the only changes to existing tests.

The original H functional/native and fault lanes also retain **36/298** and **10/501** cases/assertions. Supplemental preserved reviewer results are separate from maintained totals:

| Final preserved group | Cases | Assertions |
|---|---:|---:|
| `hc2-g-original13` | 13 | 570 |
| `hc2-g-original12` | 12 | 144 |
| `hc2-g-original23` | 23 | 169 |
| `hc2-preserved-editor` | 14 | 225 |
| `hc2-preserved-publication` | 14 | 396 |
| `hc2-preserved-http-media` | 9 | 144 |
| `hc2-preserved-deadlock-images` | 3 | 36 |
| `hc2-preserved-original-qualified` | 11 | 127 |
| `hc2-preserved-peer-sequence` | 11 | 349 |

Original G sources remain byte-identical. The already documented F publication observer-SQL adaptation is retained; business writes/assertions are unchanged.

## 16. Complete full-suite/native ledger

| Measure | Entry H baseline | Final correction |
|---|---:|---:|
| Application cases | 3,178 | 3,272 |
| Passed | 2,654 | 2,711 |
| Skipped | 524 | 561 |
| Assertions | 26,050 | 26,370 |
| Failures / errors | 0 / 0 | 0 / 0 |
| Maintained qualification lanes | 36 | 39 |
| Successful executions | 896 | 990 |
| Unique successful identities | 882 | 976 |
| Portable skips matched to native success | 427 | 464 |
| Unmatched historical identities | 97 | 97 |

Every final maintained lane has zero failures/errors/skips:

| Final lane | Cases | Assertions |
|---|---:|---:|
| `hc2-frozen-regression-command-final` | 29 | 566 |
| `hc2-frozen-regression-teacher-native` | 15 | 134 |
| `hc2-frozen-regression-teacher-engines` | 4 | 36 |
| `hc2-frozen-regression-teacher-faults` | 17 | 614 |
| `hc2-frozen-regression-course-profile` | 7 | 53 |
| `hc2-frozen-regression-course-faults` | 16 | 612 |
| `hc2-frozen-regression-blog-business-concurrency` | 125 | 1001 |
| `hc2-frozen-regression-blog-faults` | 17 | 614 |
| `hc2-frozen-regression-category-engines` | 4 | 36 |
| `hc2-frozen-regression-category-faults` | 17 | 614 |
| `hc2-frozen-regression-course-http-media` | 30 | 313 |
| `hc2-frozen-regression-historical-source-contract` | 37 | 780 |
| `hc2-frozen-regression-testimonial-functional` | 55 | 449 |
| `hc2-frozen-regression-testimonial-native` | 15 | 131 |
| `hc2-frozen-regression-testimonial-engines` | 4 | 36 |
| `hc2-frozen-teacher-functional-final` | 55 | 516 |
| `hc2-frozen-course-faq-final` | 8 | 67 |
| `hc2-frozen-category-functional-final` | 47 | 420 |
| `hc2-frozen-course-engines-final` | 4 | 38 |
| `hc2-frozen-blog-engines-final` | 4 | 32 |
| `hc2-frozen-testimonial-faults-qualified-final` | 17 | 614 |
| `hc2-frozen-notice-final-all` | 38 | 638 |
| `hc2-frozen-notice-engines-qualified-final` | 4 | 36 |
| `hc2-frozen-notice-faults-qualified-final` | 17 | 614 |
| `hc2-frozen-category-native-final` | 13 | 108 |
| `hc2-frozen-peer-regression` | 12 | 264 |
| `hc2-frozen-prior-correction-native` | 17 | 261 |
| `hc2-frozen-editor-native` | 11 | 122 |
| `hc2-g-focused` | 40 | 701 |
| `hc2-g-engine` | 12 | 112 |
| `hc2-g-fault` | 10 | 497 |
| `hc2-correction-final` | 40 | 463 |
| `hc2-cir-native-final` | 62 | 646 |
| `hc2-storage-native-final` | 47 | 477 |
| `hc2-vault-functional-final` | 36 | 298 |
| `hc2-vault-fault-final` | 10 | 501 |
| `hc2-correction-images` | 48 | 333 |
| `hc2-correction-paths` | 37 | 717 |
| `hc2-correction-codecs` | 9 | 31 |

E/`correction-ledger.json` independently parses raw leaf JUnit cases, rejects duplicate/empty ledgers and retains complete identities/outcomes/assertion deltas. `jobs.json` and each result retain exact commands/environments/durations. All 121 retained per-run database exports have verified exits, lengths and SHA-256 values; additional final database exports and live JUnit parity are recorded separately. Earlier diagnostic/duplicate runs are not added to unique final successes.

## 17. Added/skipped/removed test reconciliation

Exactly **94 identities added, zero removed**: 48 image cases, 37 native exact-path cases and nine codec/resource controls. There are 57 added portable passes and 37 native-only additions. All 3,178 old portable outcomes are unchanged. All 882 original native-success identities remain successful. Of 561 portable skips, 464 match native success; the remaining 97 exactly equal the original historical set.

The only old portable assertion difference is:

- `Tests.Feature.CmsRichTextEditorTest::test_legacy_editor_is_absent_from_cms_source_and_configuration`: 479 → 483 assertions.

That unchanged source-scan test sees four additive PHP files. All other old portable per-case assertion counts are identical. Final reviewer source-oracle differences are separately enumerated in the ledger; the positive fixture correction changes no business assertion. Frozen maintained source hashes, the original/final fixture-only source comparisons and all first unsuccessful diagnostics remain available.

## 18. Source, historical evidence and cleanup

Of **16,579** inventoried pre-existing files, **16,573** are byte-identical and exactly six have authorized changes: two H service boundaries and four H positive fixture literals. None is missing or unexpectedly changed. Historical independent FAIL reports, reviewer fixtures/source/SQL, artwork, the real environment and dependency manifests remain unchanged. Four new maintained files are additive.

All fourteen frozen body hashes match. Every one of the four final runtime source copies matches all 783 final manifest paths. PHP syntax checks pass for all ten deliverable PHP paths; required Pint `--dirty --format agent` passes. No frontend source was affected, so no new frontend build was required; the prior accepted build artifacts were preserved.

First unsuccessful harness runs are disclosed: missing JPEG/WebP capabilities, fake MIME behavior corrected to real uploads, unsupported SHOW-LIKE placeholder, wrong new-test revision field, palette comma mistaken for a GIF frame separator, a first run loading source before synchronization completed, and an effective-containment check incorrectly assuming an explicit `.env` key. The final restart also required remounting the cached read-only Docker layers. None was repaired by weakening an old business assertion. Source refinements and new oracles were frozen and rerun, with original evidence retained. Boost SearchDocs was attempted before code changes and returned a preserved network-resolution error; installed source and official primary documentation supplied the fallback.

The first complete GREEN run and exports were preserved before the final pre-decode guard was added. The full final qualification was then rerun. Cleanup stops only eight identified owned containers, two verified fault proxies and the owned daemon after exports. No historical container, source directory, cached image, original evidence or artwork is removed. E/`cleanup.json`, `final-runtime-exports.json`, `runtime-source-parity.json`, `static-results.json` and `preservation-after.json` record the final checks.

## 19. Exact correction commit and sole parent

- Correction commit: `533f7fdf27aa374a986e9cfdab6a5cab0fd1b2a2`.
- Sole parent: `5fe4fd11e2858b60c04c2c8a03dcabf335acb647`.
- That candidate's required sole parent remains frozen G `8c54ad5ec43c01c2014a1ea7514018c69e06c569`.
- Branch: `codex/phase-iv-media-vault-h`.
- Committed scope: ten validated application/test files, with committed blobs matching tested source.
- Tracked and staged state: clean after commit. Historical untracked artifacts and this requested report remain local handoff artifacts.
- No push, merge, rebase or production operation.

The report is outside the code commit so it can record the actual commit identity, following the preserved H handoff convention.

## 20. Final implementation verdict and independent-review handoff

**SUCCESS**

**PHASE IV SHARED-HOSTING SLICE H CORRECTION COMPLETE — READY FOR FRESH INDEPENDENT RE-REVIEW**

Request fresh independent re-review of `533f7fdf27aa374a986e9cfdab6a5cab0fd1b2a2` against parent `5fe4fd11e2858b60c04c2c8a03dcabf335acb647`, preserving the original H FAIL and all RED evidence. Challenge complete-content/all-frame validation, pre-decode resource bounds, SQL byte identity/primary-ID locks, the unchanged reviewer business oracles with the documented valid positive fixture, and frozen A–G behavior.

This is implementation qualification, not independent acceptance or a Slice H freeze. Separate production release gates remain untouched. No GE-1, redesign or next slice is begun. Work stops after the local correction commit and this report.
