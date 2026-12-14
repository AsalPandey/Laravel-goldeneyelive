# GOLDEN EYE ACADEMY — GE-0 / PHASE IV
# Slice G — second targeted correction of G-CIR-01 and G-CIR-02

Implementation handoff dated 2026-10-24 (Asia/Kathmandu). This report establishes local implementation qualification and requests fresh independent re-review; it does not self-accept Branding or assess production readiness. Evidence root: `storage/app/phase-iv-g-cir-correction-20261024/` (**E/**). Counts below come from this task's raw logs/JUnit, not copied success summaries.

## 1. Exact baseline and parent

Starting HEAD was `74364707af1a5beba806b27875aaa43b0d7f8bdd`, sole parent `ce7e07952a5ae0425186e552bc528de1cb937738`, then frozen F `d8a2aec4e5382880b6b5345562cdc2303f770004`. Tracked and staged state were clean. `E/ancestry.json`, `initial-status.txt`, `baseline-head.tar` and `original-g-head.tar` preserve the exact starting/control source. Historical untracked reports and artwork were retained. The new correction's sole parent is the exact 7436470 baseline, recorded in section 19.

The current independent FAIL report and its immutable reviewer sources were read together with prior G reports, existing tests, accepted A–F material and relevant OWN/REF/S2 contracts. Exact read scopes/hashes are in `engineering-handoff.json` under `read_inventory`; no new architecture review or fresh independent acceptance is claimed.

## 2. Both independent findings

**G-CIR-01 (P2):** actual MariaDB key equality treats case/accent/padding variants as canonical identities, but strict PHP membership permitted inherited assignment of such an alias. A later qualified save completed a canonical-key document/receipt while retaining a variant row key, leaving canonical public presentation absent. A noncanonical Ready head could also bypass exact-key document checks. The bug was already present on the earlier G parent.

**G-CIR-02 (P2):** qualified unowned scalar upsert assignment `site_settings.value` was valid on ce7e079, but the first correction prefixed it again, yielding invalid `site_settings.site_settings.value` and SQLSTATE 42S22 / 1054. This was a correction regression. The authoritative review report SHA-256 remains `6517acfe99a71f5d81bb509c6185064d275aa53929e85642f2a477962d7790bc`; its evidence directory remains unchanged.

## 3. Original RED reproductions

Before any application edit, the unchanged independent `FreshCorrectionAuditTest.v5.php` executed against exact 7436470: **12 cases / 149 assertions / 3 failures / 1 errors / 0 skips; exit 2**. Eight cases passed; the three collation datasets failed canonical public-value assertions, and the qualified upsert raised actual 1054. Original executed SHA-256: `92591c90dbd2db973be4f90cb7792421e9e60d9cb5f258c4497f8158ccdcd42e`. Source identity, SQL/bindings, rows/documents/receipts/public maps/holds, raw log/JUnit and an early disposable DB dump are preserved.

Maintained regressions were generated with Artisan, formatted and run before application changes. First 61-case RED: **61 cases / 523 assertions / 32 failures / 7 errors / 0 skips; exit 2** — 22 passes, 32 failures and seven actual qualified-fallback SQL errors, with no fixture error. A separately added quiet/model helper case then ran RED: **1 cases / 5 assertions / 1 failures / 0 errors / 0 skips; exit 1**. Its addition did not change any of the first 61 method/provider tokens (`maintained-red-oracle-freeze.json`). Final 62-case source SHA-256 `e1a94ccc66c635aa6cf0f83682b3b349dbc5e3b71c0215448425a64dea2afd7b` was frozen before edits and remains byte-identical after GREEN.

The exact ce7e079 original G source, overlaid only with the new test instrumentation, passed all nine parent-supported unowned compiler forms: **9 cases / 81 assertions / 0 failures / 0 errors / 0 skips; exit 0**. This distinguishes supported existing behavior from an invented new SQL grammar capability.

The first inventory execution failed because Git quoted Unicode paths were interpreted literally on Windows. It was fixed solely by using NUL-delimited UTF-8 `git ls-files -z`; `prepare-first-harness-error.json` records the tooling failure. It is not a product failure. All original RED and any first unsuccessful evidence remains retained.

## 4. Collation and key-identity analysis

The actual test key column is a unique VARCHAR using `utf8mb4_unicode_ci`, as captured per case from `information_schema.COLUMNS`. All six tested identities are verified equivalent by actual SQL: canonical `hero_title`, uppercase `HERO_TITLE`, trailing-space `hero_title `, accented `héro_title`, combining-accent `he\u{0301}ro_title`, and width variant `ｈero_title`. No equivalence is inferred from PHP lowercasing, accent stripping or display normalization.

Guarding only existing selected rows cannot protect a missing identity or a newly assigned alias. Native SQL equality can also find a pre-existing legacy alias even when PHP does not classify its bytes as canonical. Thus incoming identity, native locked adoption and public document admission need compatible boundaries. No global database collation, table/index or existing catalogue member was changed.

## 5. G-CIR-01 correction

`BrandingSettingBuilder::isManagedKey` keeps immediate rejection for exact catalogue members. For other incoming strings on mysql/mariadb, it reads the actual key column's charset/collation and asks the database whether the value equals any of the 320 existing keys. Both reads explicitly use the writer PDO. The comparison uses `CONVERT(? USING <actual charset>) COLLATE <actual collation> IN (...)`; input and all catalogue values are bound. Only server-derived identifier names matching a strict alphanumeric/underscore pattern are interpolated. Missing/invalid metadata fails closed. A protected target row need not exist.

This finite guard covers supported inherited UPDATE/INSERT/UPSERT and model/quiet/helper insertion paths through the existing builder. The prior grouped final-DML exclusion remains intact. It adds two read-only queries for each noncanonical incoming key check while Branding is ON, with no global cache, normalizer, lock service or alternate owner. SQLite retains its existing strict catalogue behavior under the existing binary key semantics.

Under the existing native row lock/claim reread, `writeBranding` now rejects if the stored key's bytes differ from the requested canonical key, using the existing `branding_versions` rejection. Earlier members and the receipt roll back through the unchanged native transaction/savepoint protocol. This policy is **atomic rejection**, not automatic alias repair/adoption. Tests seed legacy aliases before native save and prove complete row/document/receipt/batch preservation.

`SiteSetting::readPublicProjection` now applies existing admission checks to every non-null document head and requires an exact catalogue identity. A poisoned noncanonical Ready head cannot bypass payload-key validation by falling outside strict catalogue membership. Ordinary uncatalogued null-head values retain their previous public/writable behavior. No display-only key mapping hides an incoherent row/document pair.

## 6. G-CIR-02 SQL correction

The conditional duplicate-assignment fallback preserves an already-qualified column; it prepends `site_settings.` only for an unqualified column, then uses the existing grammar wrapper. The left-hand assignment, incoming VALUES/excluded handling, expression semantics and binding order are unchanged. No qualifier is blindly stripped and no unbound user value is introduced.

For the reported operation, the existing-row fallback is now `site_settings.value`, rather than `site_settings.site_settings.value`. Actual MariaDB SQL/bindings and precise row outcomes pass for unqualified/qualified/case-variant scalar columns, qualified and unqualified expressions, list/uppercase-column-list updates, explicit-ID assignment, repeated upsert and unchanged/no-op value. All nine forms also passed against ce7e079. Protected explicit-ID collisions (including uppercase ID) still preserve the complete authority row for qualified scalar/expression and list modes. Mixed protected/unowned inputs still reject without partial effects. No separate MySQL-server/upsert-alias runtime certification is claimed.

## 7. Preserved unowned operations

Genuine uncatalogued identities remain unowned, including ordinary case/accent/padding behavior established by their own database equality. Tests retain insertion, update, numeric helpers, deletion, key-based and explicit-ID upsert, quoted scalar bindings, expressions, repeated/no-op data and empty upsert return 0, without creating Branding documents or receipts. Instance saveQuietly/saveOrFail/updateOrFail paths cannot create an SQL-equivalent protected identity.

Branding OFF keeps existing legacy behavior. Pre-existing noncanonical rows are not migrated or silently renamed; new qualified saves encountering them reject atomically. Historical invalid data repair is not performed by this patch. The 320-key catalogue, genuine unowned/security settings, forms, permissions and brand/product content remain unchanged.

## 8. Native concurrency and receipts

Ten schedules use a separate actual PHP process/native session to create canonical `hero_title` after a real inherited guard SELECT and before UPDATE/DELETE DML whose predicates use each of five alias spellings. Corrected final SQL preserves the entire qualified winner row, document, revision, receipt and canonical public value while the intended unowned work proceeds. The pre-existing canonical numeric/upsert races are freshly rerun in the prior correction lane.

Additional tests cover existing protected rows in broad/mixed targets, protected explicit-primary-key collisions, invalid alias states and earlier-member batch rollback. Native receipt scope remains `branding/v1`; sorted per-key locking, expected versions, replay/conflicts, callers/savepoints, first-exception preservation and uncertain-commit behavior remain under the accepted owner. The sole native method change is the strict identity check in `writeBranding`; the other 47 method bodies are unchanged. No parallel owner or additional global transaction/lock protocol was introduced.

## 9. Original G-IR-01/02/03 regressions

The unchanged original thirteen independent G probes pass: **13 cases / 570 assertions / 0 failures / 0 errors / 0 skips; exit 0**, source SHA-256 `c1abb2f4aa56db1d06611552855848230ee5929b689c0c9519eec055981d2a63`. They retain the original missing-key race, actual About/home rendered identity interleavings and Branding-only scheduler admission, plus the other preserved ownership/media witnesses.

The unchanged twelve-case G-CIR reviewer source now passes: **12 cases / 144 assertions / 0 failures / 0 errors / 0 skips; exit 0**. Its source hash remains the RED hash. Its assertion total changes 149→144 because aliases now take the probe's permitted rejection/early-return branch and the formerly erroneous unowned upsert completes its assertions. No test source was weakened. Maintained tests separately force existing legacy aliases through the native owner and assert full rejection/rollback, so those cases are not skipped by the probe's early return.

These are author-run regression repeats of preserved independent sources, not a fresh independent acceptance review.

## 10. Media, rendering and scheduler preservation

Response middleware/projection, image hold/native media owner, presentation helpers, views/forms, sitemap/cache implementation and scheduler files are unchanged. The repeated reviewer sources retain exact held-image bytes/MIME/dimensions, multi-image acquisition, bounded three-attempt exhaustion, next-request/error cleanup and actual scheduled Event::run pending-work processing under disposable native ini prerequisites.

Existing G functional/native/fault qualification preserves eleven image slots, eight removable slots, replacement-only hero/logo/favicon, uploads/legacy/library/held serving, shared references, old valid holds, rollback/uncertain commit, rich-text sanitation and escaped presentation. The existing single every-minute `courses:recover --limit=25`, overlap10 and Branding-only admission remain. No worker, extra loop or additional public caching was added. The 39 no-form compatibility keys and Brilliant Education/academy separation remain unchanged.

## 11. Frozen A–F regressions

All final maintained lanes below pass with no failures/errors/skips. Courses/FAQ, Blog, Categories, Teachers D-01/D-02, Testimonials, Notices F-01/F-02 gate/target/peer timing, shared media, S2 caller/receipt/fault, historical G03/RV29/RV30/RV17 and source/containment contracts are represented. The existing test files and frozen native business method bodies were not changed.

| Maintained final lane | Cases | Assertions | Mode |
|---|---:|---:|---|
| `gci-frozen-regression-command-final` | 29 | 566 | native |
| `gci-frozen-regression-teacher-native` | 15 | 134 | native |
| `gci-frozen-regression-teacher-engines` | 4 | 36 | engine |
| `gci-frozen-regression-teacher-faults` | 17 | 614 | fault |
| `gci-frozen-regression-course-profile` | 7 | 53 | native |
| `gci-frozen-regression-course-faults` | 16 | 612 | fault |
| `gci-frozen-regression-blog-business-concurrency` | 125 | 1001 | native |
| `gci-frozen-regression-blog-faults` | 17 | 614 | fault |
| `gci-frozen-regression-category-engines` | 4 | 36 | engine |
| `gci-frozen-regression-category-faults` | 17 | 614 | fault |
| `gci-frozen-regression-course-http-media` | 30 | 313 | native |
| `gci-frozen-regression-historical-source-contract` | 37 | 766 | native |
| `gci-frozen-regression-testimonial-functional` | 55 | 449 | native |
| `gci-frozen-regression-testimonial-native` | 15 | 131 | native |
| `gci-frozen-regression-testimonial-engines` | 4 | 36 | engine |
| `gci-frozen-teacher-functional-final` | 55 | 516 | native |
| `gci-frozen-course-faq-final` | 8 | 67 | native |
| `gci-frozen-category-functional-final` | 47 | 420 | native |
| `gci-frozen-course-engines-final` | 4 | 38 | engine |
| `gci-frozen-blog-engines-final` | 4 | 32 | engine |
| `gci-frozen-testimonial-faults-qualified-final` | 17 | 614 | fault |
| `gci-frozen-notice-final-all` | 38 | 624 | native |
| `gci-frozen-notice-engines-qualified-final` | 4 | 36 | engine |
| `gci-frozen-notice-faults-qualified-final` | 17 | 614 | fault |
| `gci-frozen-category-native-final` | 13 | 108 | native |
| `gci-frozen-peer-regression` | 12 | 264 | native |
| `gci-frozen-prior-correction-native` | 17 | 261 | native |
| `gci-frozen-editor-native` | 11 | 122 | native |
| `gci-g-focused` | 40 | 687 | native |
| `gci-g-engine` | 12 | 112 | engine |
| `gci-g-fault` | 10 | 497 | fault |
| `gci-correction-final` | 40 | 463 | native |
| `gci-cir-native-final` | 62 | 646 | native |

Preserved historical reviewer challenges also freshly pass, separately from maintained unique totals:

| Preserved reviewer group | Cases | Assertions |
|---|---:|---:|
| `gci-preserved-editor` | 14 | 225 |
| `gci-preserved-publication` | 14 | 396 |
| `gci-preserved-http-media` | 9 | 144 |
| `gci-preserved-deadlock-images` | 3 | 36 |
| `gci-preserved-original-qualified` | 11 | 127 |
| `gci-preserved-peer-sequence` | 11 | 349 |

These groups contribute 62 executions / 62 unique identities. Their existing observer-only adaptations remain explicitly recorded in source manifests; no business assertion was changed. The twelve and thirteen original G probe groups and nine-case parent control are reported separately rather than summed as new maintained unique cases.

## 12. Full PHPUnit/native ledger

Fresh complete application suite: **3,085 cases — 2,627 passed, 458 skipped, 25,837 assertions**, zero failures/errors. Baseline was 3,023 / 2,627 / 396 / 25,836. Exact new identities: **62**, all native-only; removed identities: **0**. The local full run's new cases intentionally skip on SQLite and are all exercised in actual MariaDB.

Maintained qualification: **33 lanes / 803 executions / 789 unique successes**, compared with prior 32 / 741 / 727. Overlaps remain overlaps, not artificial unique totals. Final CIR lane: **62 cases / 646 assertions / 0 failures / 0 errors / 0 skips; exit 0**. The pre-freeze combined G/CIR/source run passed 142 cases / 1,796 assertions. Full JUnit SHA-256: `823e3490774a8efef6b809b08d0ce9082e7e3e356f78abbab52d45c4514f9395`. `g-ledger-inputs.json` fixes the input set and `final-recount.json` lists every identity/outcome/skip match.

Existing-case assertion changes:

- `Tests\Feature\CmsRichTextEditorTest::test_legacy_editor_is_absent_from_cms_source_and_configuration`: 470 → 471 assertions.

The new native-only cases add no SQLite pass assertions; one added PHP test file increases the unchanged source scan by one. No original test identity, dataset or business expectation was removed or weakened.

## 13. Skip identity reconciliation

Exactly **361** skipped full-suite identities have successful native matches, including all 62 added native cases. The original **97** runtime/queue/target identities remain exactly unchanged and separately unqualified. The recount asserts set equality with the accepted historical ledger and requires every new skip to have a native success. All baseline skipped identities remain present.

As expressly instructed, those unchanged 97 qualifications and open production/security/Hostinger/content/backup gates do not invalidate an otherwise satisfied local implementation contract. No production gate is used as a reason to fail or delay this correction. Local completion still requires fresh independent re-review for Branding acceptance.

## 14. Changed paths and source hashes

Exactly four implementation paths are validated. Canonical runtime SHA-256 and Git blob SHA-1:

| Path | SHA-256 | Git blob |
|---|---|---|
| `app/Support/BrandingSettingBuilder.php` | `7ff1910595cfbc42419c12774331c560c8318f8fb1432519e09c4fce4437ca18` | `ab343376a9338d3077b17d956e6b5c6332c9bdca` |
| `app/Models/SiteSetting.php` | `beff3579ce5f48d8da0c5788fd134d470cb9f42f9969df036188b1cc9ef9d01f` | `01b3fc2f96651c5d7dd618901d281fea58f9832d` |
| `app/Services/CourseMutation.php` | `45196118fb7a677800967f6010d984cac6ca2af9628b3d5ee8d7e3659a9d5e62` | `bface4cb15a0bc79a53ec1068ea3cf3c1789bbd5` |
| `tests/Feature/SharedHostingBrandingCirCorrectionNativeTest.php` | `e1a94ccc66c635aa6cf0f83682b3b349dbc5e3b71c0215448425a64dea2afd7b` | `0d253dc91c6757c90a529cb26f4ce10e612052af` |

The exact baseline archive plus Git-filter-verified changes produce **765** canonical inputs, equal across all four candidate runtime fixtures. Source tar SHA-256: `fe91c04609cf44c3307fa11c969307aeadf22161e42ced9ec45ca54e7adbe914`. Raw workspace hashes are separately recorded, including permitted CRLF/LF representation differences. Only the three named existing application files changed; the fourth path is the additive PHPUnit file.

## 15. Syntax, formatting and Git checks

PHP8.4 syntax: four files pass. Required `php vendor/bin/pint --dirty --format agent`: pass; frozen hashes remain unchanged afterward. `git diff --check`: pass. `engineering-native-and-test-preservation.json` compares all 48 native method identities and shows only `writeBranding` differs in canonical bytes/tokens; all 201 prior PHP test files remain canonically byte-identical. The final new test remains exact frozen RED bytes.

Version-specific installed Boost SearchDocs was invoked before application changes and its response/exit0 are retained. No exposed Boost MCP tool was available, so the installed SearchDocs handler was used. No tinker or custom script substituted for PHPUnit business regressions. Existing readonly runtime dependencies match all 122 locked version/source/dist references; Composer files and real `.env` are unchanged. No dependency audit/remediation or release-readiness exercise was performed as part of this local correction.

## 16. Hostinger-compatible implementation constraints

Actual local qualification uses PHP/mysqlnd8.4.26, MariaDB11.8.9, UTC/READ COMMITTED and database-scoped `phase_iv_a` credentials. Main/probe Performance Schema is OFF; the separate historical observation fixture is ON, with application access still denied (1142). Key metadata/comparison queries execute successfully without global grants or privileged Performance Schema access. They use ordinary supported MariaDB expressions and own-table metadata.

No migration, new table/index, schema-wide collation change, package, global normalization service, queue worker, Redis, Supervisor, VPS requirement or additional schedule was introduced. All seven opt-in defaults remain OFF, release containment ON. Test-only flags/config/ini exist only in disposable fixtures. Actual Hostinger runtime, production cron, advisories, provenance, backups and cutover remain separate release work; this report neither performs nor authorizes it.

## 17. Preserved historical evidence

Preservation covers **9,238 unique existing entries**, no missing/unexpected changes, including real environment, historical reports, original first failures, previous reviewer sources, artwork and photographs. The only changed historical inputs are the three validated application paths. Earlier review runtime-interruption/recovery-rejection records remain untouched; this task uses newly authorized, separately named correction fixtures.

Raw original/maintained RED, supplemental RED, ce7 parent controls, GREEN, SQL/bindings, actual key metadata, complete rows/documents/receipts/public maps, source snapshots/hashes, timing and JUnit are retained. First inventory tooling failure remains explicit. Database snapshots were exported immediately after the material REDs and each subsequent completed MariaDB run, reducing dependence on final runtime availability. No historical evidence was rewritten into a new success claim.

## 18. Disposable runtime cleanup

Before shutdown all four candidate source copies and the final full JUnit bytes were rechecked. **45 per-run MariaDB dumps**, two early RED snapshots and **4 final database exports** remain alongside proxy controls/events and hash manifests. These are disposable fixture data, not production backups.

All **10** positively identified current-task containers, owned fault proxies and the current-task daemon were stopped. `cleanup.json` and `cleanup-exit-confirmation.json` verify the owned processes are gone, daemon inactive and no running containers remain. Earlier stopped fixtures and all repository assets were preserved. No unrelated runtime was stopped or deleted.

## 19. Exact correction commit and parent

- Branch: `codex/phase-iv-branding-g-cir-correction`.
- Local correction commit: `8bae9302fd89b815f06db71efc7f4f71a2d6c36f`.
- Required sole parent: `74364707af1a5beba806b27875aaa43b0d7f8bdd`.
- Exactly four committed implementation paths, matching the tested Git blobs in section 14.
- Tracked/staged state clean after the narrow implementation commit; historical unrelated untracked artifacts and this requested report remain retained.

The report is an untracked handoff artifact, consistent with earlier reports, so it can record the exact implementation commit without a self-referential hash. `local-commit.json` / `final-integrity.json` verify exact ancestry, committed paths, tested blobs, source preservation and report integrity. No push, merge, amendment, rebase or deployment occurred.

## 20. Final implementation verdict

**PHASE IV SHARED-HOSTING SLICE G CIR CORRECTION COMPLETE — READY FOR FRESH INDEPENDENT RE-REVIEW**

Both targeted findings have preserved actual RED and passing unchanged GREEN evidence with complete final local qualification. Submit this exact correction commit, report and evidence for fresh independent re-review. Do not self-accept Branding, authorize production, re-enable mixed maintenance or begin Slice H. This task stops after the local correction commit and report.
