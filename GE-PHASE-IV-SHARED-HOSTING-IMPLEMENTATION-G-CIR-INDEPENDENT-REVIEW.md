# GOLDEN EYE ACADEMY — PHASE IV
# Slice G — Second Correction Independent Review

Review completed: **2026-10-25 (Asia/Katmandu)**. Scope: authorized local implementation review only.

Candidate: `8bae9302fd89b815f06db71efc7f4f71a2d6c36f`.
Required sole parent: `74364707af1a5beba806b27875aaa43b0d7f8bdd`.

**FAIL — one confirmed P2 (G-CIR2-01). Branding is not frozen.** Original ordinary-alias/native/public and qualified-UPSERT corrections pass their executed regressions; a supported inherited INSERT IGNORE still creates a protected-equivalent identity after storage truncation.

Repository: `C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye`.
Evidence: [phase-iv-g-cir-independent-review-20261024](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024>). Application code and committed tests were not modified. Fresh delegated source review and coordinated evidence duties are disclosed in section 1.

## 1. Git ancestry and reviewer independence

Independent Git inspection confirms candidate `8bae9302fd89b815f06db71efc7f4f71a2d6c36f`, exactly one parent `74364707af1a5beba806b27875aaa43b0d7f8bdd`, and frozen F `d8a2aec4e5382880b6b5345562cdc2303f770004` as an ancestor. Tracked and staged diffs were empty. Every one of the four changed workspace paths hashes, through its Git path filter, to the committed blob. Git whitespace checking passes. The operator's exact archives and preservation manifests supply the complete source inventory; none is accepted merely because its filename says PASS.

This is a fresh delegated agent context that did not implement this candidate and did not receive implementation-chat history. The coordinating root implemented the candidate and operates the disposable runtime, full/maintained suites, exports, preservation and final report integration. Independent source interpretation, new reviewer-only probe authorship and execution, raw-evidence inspection, failure adjudication and this verdict belong to the delegated reviewer. The coordinator suggested the specific storage-truncation schedule after reading the reviewer's initial length tests; the reviewer independently authored and executed that witness and owns its classification. This is agent-context independence, not an external human audit.

The complete user brief, current correction report, prior G correction FAIL, earlier G implementation/correction/review material, accepted A–F contract sections and relevant OWN/REF/S2 sections were read. [reviewer-read-inventory.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/reviewer-read-inventory.json>) records source hashes and actual scopes rather than claiming every historical report was read in full. The Laravel best-practices skill's delegated rule-reading requirement is fulfilled by this fresh reviewer. Relevant security, query, Eloquent, testing, cache, scheduling, error, performance and architecture rules were inspected. Boost MCP tools were not exposed; the operator executed the installed version-specific SearchDocs handler successfully, and the reviewer inspected installed framework query grammar and callback consumption. No application correction was made.

## 2. Four-path correction diff

The complete parent-to-candidate diff is exactly four paths, 396 additions/five deletions:

| Path | Independent assessment |
|---|---|
| [app/Support/BrandingSettingBuilder.php](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/app/Support/BrandingSettingBuilder.php>) | Adds actual-column charset/collation comparison for incoming identities and qualifies an existing UPSERT column once. Binding and writer-PDO selection are sound. Full-input comparison still misses a demonstrated storage-truncation admission case. Existing grouped final-DML exclusion remains. |
| [app/Services/CourseMutation.php](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/app/Services/CourseMutation.php>) | Adds exact stored-key equality under the existing locked lookup/claim reread. Correctly rejects noncanonical aliases and uses the existing atomic transaction/savepoint disposition. |
| [app/Models/SiteSetting.php](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/app/Models/SiteSetting.php>) | Applies document admission checks to every non-null head, requiring exact catalogue identity. Correctly excludes noncanonical Ready heads, including a matching forged alias payload in reviewer tests. |
| [tests/Feature/SharedHostingBrandingCirCorrectionNativeTest.php](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/tests/Feature/SharedHostingBrandingCirCorrectionNativeTest.php>) | Adds 62 native-only identities. Covers ordinary collation aliases, native batch rollback, qualified UPSERT forms and separate-process creation races; no prior maintained test is modified. Its ordinary alias/overlength coverage does not cover the newly demonstrated unequal-full-input/equivalent-stored-prefix conversion. |

The three production blobs are `ab343376a9338d3077b17d956e6b5c6332c9bdca`, `bface4cb15a0bc79a53ec1068ea3cf3c1789bbd5`, and `01b3fc2f96651c5d7dd618901d281fea58f9832d`; the new maintained test blob is `0d253dc91c6757c90a529cb26f4ce10e612052af`. No migration, schema change, new production class, dependency, form or content change is introduced.

## 3. Original G-CIR-01 reproduction

The unchanged original twelve-case reviewer source, SHA-256 `92591c90dbd2db973be4f90cb7792421e9e60d9cb5f258c4497f8158ccdcd42e`, freshly reproduces the original sole-parent result: 12 cases, three failures/one error, 149 assertions, no skips. The three collation datasets complete native saves but lack canonical public `hero_title`; the qualified unowned UPSERT raises actual 1054. Candidate executes the exact same source with 12 passes/144 assertions. The assertion change follows its existing allowed rejection branch; no business assertion was edited.

The reviewer therefore separately forced existing legacy aliases through native saves rather than relying on that early return. Those five candidate cases pass complete rollback assertions. The original G-CIR-01 native adoption and public-head defects are corrected for the executed aliases. A distinct inherited storage-admission gap remains in section 18.

## 4. Collation-aware inherited-write verification

On the actual `VARCHAR(255)`/`utf8mb4_unicode_ci` key column, explicit SQL confirms case, padding, accent, combining-accent and fully width-equivalent inputs equal canonical `hero_title`. The fresh mixed-OR assignment cases reject before changing any rows. The maintained 62-case lane additionally qualifies canonical and ordinary aliases across model, quiet/OrFail, insert, update, delete, key/ID upsert and mixed targets; its raw result belongs in the final ledger.

The new guard reads `information_schema.COLUMNS` for the actual unique column on the writer connection; it does not infer equality from PHP lowercasing, configured collation or an existing protected row. Metadata-derived charset/collation identifiers are constrained to alphanumeric/underscore names. Table, column, input and all 320 catalogue keys are bound. Missing or malformed metadata fails closed. No privileged Performance Schema access, external service, global collation change or legacy normalization is needed.

The fresh reused-builder case changes only its disposable fixture column from unicode_ci to binary and back, deliberately makes configured collation disagree, and proves actual binary uppercase identities remain unowned while unicode_ci rejects them again. No stale metadata cache or configuration-based misclassification was observed. Normal SQL storage conversion is a separate boundary: full-input equality alone is insufficient for `INSERT IGNORE`, as proved below.

## 5. Native canonical identity and rollback verification

For each of five pre-existing aliases, a fresh three-member qualified batch first updates an already admitted canonical setting, then creates another canonical setting, and finally encounters the alias. Candidate throws `branding_versions` and preserves the complete pre-batch rows, documents, admissions and receipts. The earlier existing value stays unchanged, the earlier absent member remains absent, and no rejected receipt exists. These are atomic rejection cases, not repair/adoption or migration tests.

The source check is inside `writeBranding` after the existing row lock or missing-key claim/reread and before constructing the affected setting's document. The new equality check does not change the surrounding finite owner, caller composition, revision, replay or exception protocol. The storage-truncation finding does not demonstrate another successful qualified incoherent native commit; the existing-alias native rejection is working.

## 6. Public projection and document admission

The changed public branch checks every non-null document head and requires exact finite catalogue membership alongside the existing Ready/admission, owner type/key/incarnation, revision, coverage, payload/manifest hash and exact payload checks. Five reviewer cases start with a valid native head, poison its row key and also rewrite its document payload/hash to match that alias. All remain excluded from the public map. This proves the exact-key requirement independently of an incidental payload mismatch.

Legacy null-head unowned values retain their existing public behavior. The newly created truncated null-head alias is therefore present under its padded bytes while canonical `hero_title` is absent; no Ready document admission is involved in that finding. The unchanged response projection and middleware still provide request-scoped values/managed holds and finally cleanup.

## 7. Original G-CIR-02 reproduction

The exact sole parent freshly raises SQLSTATE 42S22/1054 for supported `['site_settings.value' => 'after']` through the original unchanged reviewer source. The raw failed statement contains `site_settings.site_settings.value`. Candidate passes that exact case. Earlier immutable evidence also establishes the original G implementation accepted this qualified form; no separate new feature is being required.

The changed fallback checks whether the update column is already qualified and wraps it once. The UPDATE assignment compiler, binding order, expression dispatch and VALUES form are otherwise unchanged. Source interpretation and actual MariaDB success agree.

## 8. Qualified/unqualified UPSERT verification

The reviewer-authored mixed-array case repeatedly combines qualified uppercase-column arithmetic expression assignment with an unqualified list member, reuses the same builder, and then uses numeric UPDATE. Values progress 10→12→14, the registered beforeQuery callback runs once total, and no Branding documents/receipts are created. The fresh uppercase-ID collision tries key, ID, value expression, type, revision, incarnation, document/image heads and timestamps together; the entire admitted protected row/document/receipt remains unchanged.

Two fresh schedules trigger another actual PHP process only after the real inherited guard SELECT has executed. One races numeric mixed-OR DML using the fully wide alias; the other races a qualified all-authority explicit-ID upsert collision. Both preserve the creator's entire row, document, admissions, receipt and canonical public value. The intended unowned numeric update proceeds. These are distinct native processes/sessions, not mocks or a sequential raw update substituted for native creation.

Maintained scalar, unqualified/qualified/case-identifier, list, explicit-ID/key collision, repeated and no-op forms supply the broader unchanged coverage. MariaDB execution does not separately certify a MySQL server or its configured upsert-alias syntax.

## 9. Genuine unowned settings preservation

The fresh maximum-length case stores an unrelated 255-character Unicode key, proves strict 256-character insertion raises actual 1406, and proves an ignored overlength duplicate preserves the earlier row. Qualified expression upsert still updates that genuine unowned Unicode row without receipts/documents. A 300-space suffix already equal to the canonical key is rejected. These positive controls distinguish ordinary unowned preservation from the more specific storage-coercion failure.

Actual SQL identifies long-s `ſite_name` and a zero-width-joiner variant of `hero_title` as protected equivalents, so candidate rejects them. It identifies the tested soft-hyphen variant as unequal, so candidate permits that genuinely unowned value. The test does not assume visual similarity implies database equality. The binary-column case also permits uppercase `HERO_TITLE` when actual SQL treats it as distinct.

## 10. Additional independent cases

[FreshCirIndependentTest.v1.php](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/FreshCirIndependentTest.v1.php>) is the preserved first draft. Executed additive v2 SHA-256 is `dd2fe98eca9fd85a09ad4a238ba4d46112670cc162f28d52fbc5f7d60d82ec4b`; copied runtime bytes match. Candidate: **23 cases, 22 passes/one failure, 167 assertions, zero errors/skips**. Exact sole parent: **23 cases, one pass/19 failures/three errors, 118 assertions, zero skips**. Parent errors are the still-broken qualified fallback forms, not candidate fixture failures. Raw XML, complete SQL/bindings, actual metadata, rows/documents/receipts/admissions/public values, separate-process outputs and successful database exports are retained for both.

The 23 identities cover five absent mixed-OR aliases, five existing/new/alias batch rollbacks, one actual metadata-change/reuse case, one maximum Unicode-length/strict/ignore case, one new storage-coercion witness, one long-s/ignorable comparison case, one all-authority ID collision, one mixed expression/list/callback reuse case, five matching-payload poisoned Ready heads, and two separate-process races. The one failed candidate identity is the confirmed P2 in section 18. First raw evidence is not overwritten or recast as green.

[reviewer-fresh-raw-identities.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/reviewer-fresh-raw-identities.json>) independently parses the fresh candidate testcase outcomes. The separately authored [reviewer_recount.py](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/reviewer_recount.py>) has now executed unchanged through the coordinating operator, and the fresh reviewer inspected its exported raw-identity ledger. It confirms full 3,085 cases/2,627 passes/458 skips/25,837 assertions; 33 maintained lanes/803 executions/789 unique successful identities; 361 native-matched skips; the exact unchanged 97 unqualified identities; 62 added native-only identities, zero removals, all 62 successful natively; and 62 preserved executions/62 unique successes. Identity, outcome and assertion differences against the implementation's full-suite raw ledger are all zero. This uses leaf testcase elements, not suite-summary counts.

Two later operator-run labels, `gcir-storage-coercion-candidate-repeat` and `gcir-storage-coercion-parent-repeat`, do **not** reproduce the defect. The operator supplied the nonexistent filter `test_ignore_storage_truncation_cannot_create_a_protected_equivalent_identity`; the actual v2 method and XML identity are `test_ignore_storage_truncation_cannot_create_a_previously_absent_protected_identity`. Each repeat has `<testsuites/>`, zero testcase elements/zero assertions and `INFO No tests found`, despite exit 1. They are retained harness failures, excluded from all executed-case and reproduction claims. The original 23-case candidate and parent runs each actually execute the correct failing identity and retain valid SQL/warning/row evidence. No successful repeat is claimed.

## 11. Original G-IR-01/02/03 regressions

The unchanged thirteen-case original G reviewer source SHA-256 `c1abb2f4aa56db1d06611552855848230ee5929b689c0c9519eec055981d2a63` freshly passes on candidate: **13 cases/570 assertions**, no failures/errors/skips. It also passes on exact 7436470, where those original corrections already exist. A first parent invocation had two errors solely because the original source expected `storage/app/reviewer` to exist for its output files. Its raw log/XML/dump remain retained; creating only that disposable output directory and using a new label restored the unchanged 13-case run. No source or assertion was changed.

Source inspection confirms the final DML still groups all original predicates before the protected-key exclusion. Numeric helpers converge on guarded UPDATE. `BrandingResponseProjection` remains one object on the current request, captures values before exposure, acquires managed image holds and retries only initial capture, at most three attempts. Middleware removes its request attribute in finally and excludes admin paths. The existing original CIR reviewer source retains multi-image acquisition, exact byte/hold serving, three-attempt exhaustion, rendering-error cleanup and next-request freshness; all twelve candidate identities pass.

The single existing scheduled event remains `courses:recover --limit=25`, every minute, `withoutOverlapping(10)`, with Branding included in its admission predicate. Original and maintained scheduler checks preserve Branding-only operation. No second cron, permanent worker, response transaction or different owner is introduced.

## 12. Branding media/rendering preservation

The four-path diff does not change the 320-key catalogue, Admin forms/authorization, eleven image slots, eight removal permissions, replacement-only hero/logo/favicon, current/native media owner, held serving, sanitation, sitemap/audience logic, cache invalidation, marketing popup, Notice publication or Golden Eye Academy/Brilliant Education wording. Existing response-scope and managed-hold code remains intact.

Fresh original reviewer runs retain native missing-key/stale/replay/caller/media/HTML/sitemap and image-byte behavior. Maintained G functional/native/fault/engine and frozen A–F lanes provide the full preservation ledger; their fresh raw results must be included rather than substituted with old implementation counts. No new product requirement, site redesign, key normalization or media feature is inferred.

## 13. Frozen A–F regressions

All 28 frozen qualification lanes completed with zero failures, errors or skips. They cover Courses/FAQ and native profile/caller behavior, Blog concurrent business writes, Categories, Teachers D-01/D-02, Testimonials, Notices F-01/F-02, peer timing/publication, editor surfaces, HTTP/media serving, historical G03/RV29/RV30/RV17, shared collectors, S2 owners/receipts and source/containment contracts. Section 14 lists every lane with its fresh raw case and assertion counts. No old PASS report substitutes for those executions.

The six further preserved reviewer groups execute 62 cases, all successful, including Notice editor/publication, HTTP/media, deadlock/image cases, original qualified controls and the peer sequence. Some historical read-only observer queries require the already documented portable lock-observer adaptation; business mutations and assertions remain unchanged. The exact original/copied hashes and observer-only changes are retained in [reviewer-controls-complete.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/reviewer-controls-complete.json>), [original-controls-qualified-source.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/original-controls-qualified-source.json>) and [peer-sequence-preserved-source.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/peer-sequence-preserved-source.json>). These are separate supplemental executions, not counted again as additional maintained identities.

No frozen business implementation or maintained test was changed. In the shared CourseMutation service, the sole parent/candidate hunk is the exact-key condition inside writeBranding; the frozen A–F owner methods have no diff. See [common-owner-diff.txt](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/common-owner-diff.txt>). Other changed production paths concern the shared settings model/builder and their Branding boundary; fresh regression lanes verify their existing unowned/frozen behavior.

## 14. Full test suite and native ledger

The fresh complete portable SQLite suite has **3,085 cases: 2,627 passed, 458 skipped, 25,837 assertions, zero failures/errors**. It completed in 751.26 seconds. The portable suite alone does not qualify native semantics. Raw evidence: [gcir-full.xml](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-full.xml>), [gcir-full.log](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-full.log>) and [gcir-full-result.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-full-result.json>).

All **33 maintained qualification lanes pass: 803 executions, 789 unique successful identities**, with no failures/errors/skips in those lanes. Repeated lane identities explain 803 versus 789. Engine and fault modes retain actual native MariaDB sessions and the existing local fault-proxy/engine schedules, rather than replacing them with portable fakes. Native source/functional lanes are labelled explicitly in the mode column.

| Maintained lane (raw XML) | Mode | Passed cases | Assertions |
|---|---|---:|---:|
| [gcir-frozen-regression-command-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-command-final.xml>) | native | 29 | 566 |
| [gcir-frozen-regression-teacher-native](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-teacher-native.xml>) | native | 15 | 134 |
| [gcir-frozen-regression-teacher-engines](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-teacher-engines.xml>) | engine | 4 | 36 |
| [gcir-frozen-regression-teacher-faults](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-teacher-faults.xml>) | fault | 17 | 614 |
| [gcir-frozen-regression-course-profile](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-course-profile.xml>) | native | 7 | 53 |
| [gcir-frozen-regression-course-faults](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-course-faults.xml>) | fault | 16 | 612 |
| [gcir-frozen-regression-blog-business-concurrency](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-blog-business-concurrency.xml>) | native | 125 | 1001 |
| [gcir-frozen-regression-blog-faults](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-blog-faults.xml>) | fault | 17 | 614 |
| [gcir-frozen-regression-category-engines](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-category-engines.xml>) | engine | 4 | 36 |
| [gcir-frozen-regression-category-faults](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-category-faults.xml>) | fault | 17 | 614 |
| [gcir-frozen-regression-course-http-media](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-course-http-media.xml>) | native | 30 | 313 |
| [gcir-frozen-regression-historical-source-contract](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-historical-source-contract.xml>) | native | 37 | 766 |
| [gcir-frozen-regression-testimonial-functional](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-testimonial-functional.xml>) | native | 55 | 449 |
| [gcir-frozen-regression-testimonial-native](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-testimonial-native.xml>) | native | 15 | 131 |
| [gcir-frozen-regression-testimonial-engines](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-regression-testimonial-engines.xml>) | engine | 4 | 36 |
| [gcir-frozen-teacher-functional-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-teacher-functional-final.xml>) | native | 55 | 516 |
| [gcir-frozen-course-faq-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-course-faq-final.xml>) | native | 8 | 67 |
| [gcir-frozen-category-functional-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-category-functional-final.xml>) | native | 47 | 420 |
| [gcir-frozen-course-engines-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-course-engines-final.xml>) | engine | 4 | 38 |
| [gcir-frozen-blog-engines-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-blog-engines-final.xml>) | engine | 4 | 32 |
| [gcir-frozen-testimonial-faults-qualified-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-testimonial-faults-qualified-final.xml>) | fault | 17 | 614 |
| [gcir-frozen-notice-final-all](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-notice-final-all.xml>) | native | 38 | 624 |
| [gcir-frozen-notice-engines-qualified-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-notice-engines-qualified-final.xml>) | engine | 4 | 36 |
| [gcir-frozen-notice-faults-qualified-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-notice-faults-qualified-final.xml>) | fault | 17 | 614 |
| [gcir-frozen-category-native-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-category-native-final.xml>) | native | 13 | 108 |
| [gcir-frozen-peer-regression](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-peer-regression.xml>) | native | 12 | 264 |
| [gcir-frozen-prior-correction-native](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-prior-correction-native.xml>) | native | 17 | 261 |
| [gcir-frozen-editor-native](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-frozen-editor-native.xml>) | native | 11 | 122 |
| [gcir-g-focused](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-g-focused.xml>) | native | 40 | 687 |
| [gcir-g-engine](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-g-engine.xml>) | engine | 12 | 112 |
| [gcir-g-fault](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-g-fault.xml>) | fault | 10 | 497 |
| [gcir-correction-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-correction-final.xml>) | native | 40 | 463 |
| [gcir-cir-native-final](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-cir-native-final.xml>) | native | 62 | 646 |

The 62-case new correction lane passes all 62 maintained identities. The 40-case previous G correction lane and existing G focused/engine/fault lanes also pass. Their successes do not cover or waive the separate new failing reviewer input.

| Supplemental preserved lane | Passed cases | Assertions |
|---|---:|---:|
| [gcir-preserved-editor](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-preserved-editor.xml>) | 14 | 225 |
| [gcir-preserved-publication](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-preserved-publication.xml>) | 14 | 396 |
| [gcir-preserved-http-media](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-preserved-http-media.xml>) | 9 | 144 |
| [gcir-preserved-deadlock-images](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-preserved-deadlock-images.xml>) | 3 | 36 |
| [gcir-preserved-original-qualified](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-preserved-original-qualified.xml>) | 11 | 127 |
| [gcir-preserved-peer-sequence](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-preserved-peer-sequence.xml>) | 11 | 349 |

The preserved groups total **62 executions and 62 unique successful identities**. Independent reviewer and original-failure runs are separately listed below, without adding their RED controls into maintained qualification totals. All listed reviewer runs have zero skipped identities.

| Reviewer execution | Cases | Passed | Failed | Errors | Assertions |
|---|---:|---:|---:|---:|---:|
| [gcir-original-cir-parent-red](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-original-cir-parent-red.xml>) | 12 | 8 | 3 | 1 | 149 |
| [gcir-original-cir-candidate-green](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-original-cir-candidate-green.xml>) | 12 | 12 | 0 | 0 | 144 |
| [gcir-original-g-parent-control-v2](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-original-g-parent-control-v2.xml>) | 13 | 13 | 0 | 0 | 570 |
| [gcir-original-g-candidate-green](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-original-g-candidate-green.xml>) | 13 | 13 | 0 | 0 | 570 |
| [gcir-fresh-parent-v2](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-fresh-parent-v2.xml>) | 23 | 1 | 19 | 3 | 118 |
| [gcir-fresh-candidate-v2](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/gcir-fresh-candidate-v2.xml>) | 23 | 22 | 1 | 0 | 167 |

The first parent original-G run with two missing-output-directory errors and the two zero-test repeat labels remain preserved as harness failures, excluded from successful qualification/reproduction totals. Their limitations are described in sections 10–11 and 17.

Two independent parsers agree: [final-recount.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/final-recount.json>) and [reviewer-independent-recount.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/reviewer-independent-recount.json>). The fresh reviewer authored the latter parser independently, the coordinator executed it unchanged, and the reviewer inspected its result in [reviewer-final-ledger-adjudication.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/reviewer-final-ledger-adjudication.json>). Raw testcase identities are retained in [reviewer-independent-raw-identities.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/reviewer-independent-raw-identities.json>). No verdict is inferred merely from a console exit code or XML testsuite summary.

## 15. Skip identity reconciliation

Compared with the original 3,023-case G-correction review ledger, the candidate adds exactly **62 native-only identities**, removes zero identities, and retains every original skip identity. Every new identity is skipped in the portable SQLite run and passes in the fresh native correction lane.

Of the full suite's 458 skipped identities, **361 match successful native qualification identities**. The remaining **97 are the exact original runtime/queue/target-dependent identities**, unchanged from the prior accepted ledger. They are not converted into passes or treated as a new local implementation blocker. The comparison uses full class/method/data-set identity, rather than matching only method names or totals.

Against the candidate implementation's 3,085-case raw ledger, the fresh run has **zero identity, outcome or per-case assertion differences**. Root and independent parsers both confirm no assertion deltas. All 62 additions are found in the native successful set. Complete matched, unmatched, added and removed lists are in [reviewer-independent-recount.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/reviewer-independent-recount.json>) and [final-recount.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/final-recount.json>).

## 16. Source and historical preservation

Final preservation verification confirms the exact candidate/sole parent, clean tracked and staged state, the same four correction paths, and matching workspace/committed blobs. All **766 raw source/report runtime inputs**, **201 pre-existing PHP test files** and **10,175 unique historical preservation entries** remain unchanged. The historical set includes the environment file, tracked files, prior reports, original RED evidence and preserved artwork; the original 934-entry CIR evidence tree is preserved within that baseline. The root source manifest and all four disposable candidate filesystem copies also retain their original 766 canonical input hashes. The parent archive has separate 701-input exact parity. See [scope-preservation.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/scope-preservation.json>), [cleanup.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/cleanup.json>), [parent-source-parity.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/parent-source-parity.json>), [raw-source-manifest.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/raw-source-manifest.json>) and [preservation-baseline.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/preservation-baseline.json>).

PHP syntax passes for all four correction paths. Installed Pint ran with `--format agent` only against four ignored disposable copies; exit zero and all copy bytes unchanged. Application files and committed tests were never formatted or edited. Final static checks used Windows PHP **8.4.20** after the behavioral PHP **8.4.26** runtime became inactive; the version distinction is recorded rather than hidden. Git parent/candidate whitespace checking passes. See [syntax-pint.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/syntax-pint.json>) and [pint-disposable.log](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/pint-disposable.log>).

Exact candidate/parent Git archives, original v1 and executed additive v2 reviewer sources, prior independent 12/13 sources and their hashes remain retained. Neither the original RED witnesses nor historical acceptance reports were rewritten. All new reviewer-only source and helpers reside under ignored storage evidence. Only this explicitly requested root Markdown report is a new review deliverable. No Git commit, dependency update, application/test change, push or deployment occurs.

## 17. Environment and runtime evidence

Behavioral execution used the pinned cached PHP **8.4.26/mysqlnd 8.4.26** image and actual **MariaDB 11.8.9**, READ COMMITTED, database `phase_iv_a`. The application account has database-scoped privileges only; no global privilege or Performance Schema read access. Main/probe fixtures have Performance Schema OFF; the frozen fixture has it ON while application SELECT still fails with 1142. Actual column metadata and SQL-mode observations accompany each fresh probe. All runtime containers use network-none or the corresponding network-none database namespace. Installed Composer metadata matches all **122 locked packages**, including version/source/dist references, without unexpected packages. Node 22.14.0 executable hash is `1abce2374a485bddae3c27b17a3e3143e2780232026e627c4fe74ddde3f380a1`. No dependency install/upgrade or external service is involved. These tests do not separately qualify a MySQL server.

Runtime and dependency evidence: [runtime.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/runtime.json>), [runtime-metadata.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/runtime-metadata.json>) and [vendor-lock-parity-runtime.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/vendor-lock-parity-runtime.json>). Version-specific docs were consulted through the installed Boost SearchDocs handler, exit zero: [search-docs-result.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/search-docs-result.json>) and [search-docs-response.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/search-docs-response.json>). Every test run retains its exact argument array, environment overrides, elapsed time, exit status, raw log and XML in its label-result files; [run.py](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/run.py>) records the invocation mechanism. `zend.exception_ignore_args=1` protects exception traces from connection-argument exposure.

Real configuration and the environment file remain unchanged: all seven feature defaults OFF and global release containment ON. Tests opt in only within isolated test configuration; the historical complete-suite runner supplies containment false only to its disposable process to exercise existing portable expectations. This is neither a real feature activation nor a change to release defaults. See [feature-defaults-preservation.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/feature-defaults-preservation.json>).

**Export/interruption limitation:** on continuation the owned Docker daemon was unavailable, and its proxies/container processes were inactive. The interruption's cause is not established. Four final live-database dumps and direct re-reading of the tmpfs full-suite XML from the live container could no longer be completed. No final export or explicit ten-container stop is claimed, and no database was recreated to fabricate lost state. The original raw exported XML is available, hashed and independently parsed.

The runner had already exported a database dump after each completed non-full invocation. **48 per-run dumps** are present and verified against their recorded byte lengths/SHA-256/exit-zero metadata. This total includes RED and harness runs and is not a count of passing behavioral tests. In particular, valid full fresh23 candidate/parent runs have successful dumps; their precise failing-case authority state is captured in the immediate per-case SQL/JSON observations. Because the 23-case suite continues after that failure, its end-of-run database dump is **not claimed to be the failing-case snapshot**. The two later incorrectly filtered repeat dumps likewise are **not failing-state witnesses**. The direct original per-case observations and actual leaf failure remain the finding's evidence.

[cleanup.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/cleanup.json>) lists every verified per-run dump and records the limitations. [cleanup-exit-confirmation.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/cleanup-exit-confirmation.json>) confirms no owned daemon/proxy/container processes remain active. Runtime resources were already inactive; no unrelated stopped fixture was started or stopped. Source-copy parity was still verified from preserved files. The failed first final-static Docker attempt is retained as a runtime limitation; local PHP/Pint checks completed without restarting the database runtime.

**Harness corrections and exclusions:** the original parent G13 attempt needed an existing output directory; its unchanged valid rerun is separately labelled. The later two storage-coercion repeat commands selected a nonexistent method and executed zero cases; their exit 1 does not support the defect. All original outputs remain intact. [original-pairs-first-harness-error.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/original-pairs-first-harness-error.json>) and [reviewer-final-ledger-adjudication.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/reviewer-final-ledger-adjudication.json>) record those distinctions.

Local implementation correctness alone determines FAIL. Composer advisories/upgrades, Hostinger runtime/cron, production migration/backup/restore, real-content provenance and cutover remain deferred release gates. They were not performed or imposed here. No Slice H work began. A preservation/hash index and the final report integrity record are [artifact-index.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/artifact-index.json>) and [final-integrity.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/final-integrity.json>).

## 18. Confirmed implementation defect

### G-CIR2-01 — P2: INSERT IGNORE can store a protected identity after truncation

**Entry point:** Branding ON, canonical `hero_title` initially absent; call:

```php
SiteSetting::query()->toBase()->insertOrIgnore([
    'key' => 'hero_title'.str_repeat(' ', 245).'X',
    'value' => 'UNRECEIPTED-TRUNCATED-PROTECTED',
    'type' => 'text',
]);
```

The input is exactly 256 characters. Actual metadata is `VARCHAR(255)`, `utf8mb4`, `utf8mb4_unicode_ci`; the ordinary session retains `STRICT_TRANS_TABLES`. Explicit SQL proves complete input equality to canonical `hero_title` is **0**, while equality of the first 255 characters is **1**. No collation or SQL-mode change is made in this case.

**Expected:** the supported inherited insert rejects, or leaves the canonical SQL identity absent, because storage conversion must not create a protected Branding setting outside its finite owner. **Observed:** actual `insert ignore into site_settings (key,value,type) values (?,?,?)` returns affected count **1**, issues warning **1265** (`Data truncated for column 'key' at row 1`), and stores `hero_title` plus 245 spaces. Canonical lookup returns that row. Its incarnation/document/image heads are null, revision is 0, and documents, receipts and admissions are empty. Public values contain the padded null-head alias and lack canonical `hero_title`. The exact parent reproduces the same failure.

This is within the supported contract: `insertOrIgnore` is an explicitly supported inherited surface, the guard accepts arbitrary string keys without a precondition excluding overlength inputs, and the brief explicitly requires different key lengths/normal SQL conversions to be tested. Strict-mode protection of normal INSERT does not disqualify the actual IGNORE behavior. No privileged tampering, arbitrary SQL bypass, schema change, external target or unsupported PHP callback is used to create this row.

**Root cause:** `BrandingSettingBuilder::isManagedKey` at lines 37–60 compares the complete input with the actual collation but does not qualify the identity after finite-column conversion. `insertOrIgnore` at lines 189–193 then delegates to SQL, whose truncation changes catalogue membership. The guard correctly rejects ordinary collated aliases and still admits this initially unequal input. The correction is therefore incomplete at inherited storage admission.

**Impact/boundary:** an inherited API creates an unreceipted protected-equivalent row and occupies the canonical unique identity. This is P2. The native stored-key rejection and Ready-head admission fixes remain valid. The new witness does **not** prove a subsequent qualified native bad commit; none is claimed. A narrow correction belongs in the existing incoming-identity guard/storage qualification, preserving genuine unowned operations and current native alias rejection. No global migration, automatic legacy-data normalization, dependency change, new owner or broader CMS redesign is justified.

Evidence is [observations/gcir-fresh-candidate-v2/fresh-dfb368baa911cbf88fde.json](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-g-cir-independent-review-20261024/observations/gcir-fresh-candidate-v2/fresh-dfb368baa911cbf88fde.json>) and its exact-parent counterpart, with full SQL/bindings, immediate SHOW WARNINGS, key hexadecimal/byte/character lengths and complete authority/public state. The corresponding immutable v2 source, candidate/parent raw XML/logs/result JSON and per-run database dumps remain retained. No untested concern is promoted to a second finding.

## 19. Next local engineering action

Do not freeze this exact candidate or begin Slice H. Obtain a targeted correction for G-CIR2-01, preserve this first failing witness and all original G-CIR/G-IR evidence, and obtain fresh independent review of the resulting exact commit. Keep all seven opt-ins OFF by default and global containment ON. The current review makes no application, committed-test, dependency, environment, Git, activation, push, merge or deployment change.

Production advisory remediation, Hostinger runtime/cron, backups/restores, real content/provenance and deployment remain separate deferred gates and do not influence this local implementation verdict.

## 20. Final verdict

**FAIL**

**PHASE IV SHARED-HOSTING SLICE G CIR INDEPENDENT REVIEW FAILED — TARGETED CORRECTION REQUIRED**

One actual supported-boundary P2 prevents local Branding freeze. The original native alias rejection, public admission and qualified UPSERT corrections pass their executed regression cases; those successes do not waive the independently reproduced storage-admission counterexample. This verdict authorizes no production release or next-slice implementation.
