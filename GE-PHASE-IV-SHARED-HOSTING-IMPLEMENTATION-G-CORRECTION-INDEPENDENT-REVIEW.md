# GOLDEN EYE ACADEMY — GE-0 / PHASE IV
# Slice G — fresh independent correction review

Review date: 2026-10-24 (Asia/Kathmandu). **Local verdict: FAIL — two confirmed P2 implementation defects.** Branding is not frozen by this candidate. Production readiness remains a separate assessment.

## 1. Exact Git ancestry and reviewer independence

Independent Git inspection confirms candidate `74364707af1a5beba806b27875aaa43b0d7f8bdd`, sole parent `ce7e07952a5ae0425186e552bc528de1cb937738`, and empty tracked/staged diffs. Frozen F is `d8a2aec4e5382880b6b5345562cdc2303f770004`. The operator's ancestry, blob/runtime parity and preservation artifacts provide the fuller inventory; their raw results are assessed separately from implementation claims.

The fresh delegated reviewer did not implement this correction and received no implementation history. The coordinating root **did implement the correction** and operates disposable fixtures, maintained/full suites, evidence export and report integration. Independent source interpretation, novel probe authorship, failure adjudication and this verdict belong to the delegated reviewer. This is agent-context independence, not an external human audit. The three G reports, final F peer PASS, accepted A/B correction/C/D-D02/E reviews, original reviewer probes, maintained correction tests and relevant OWN/REF/S2 contract sections were read. Laravel best-practices and its relevant security, query, cache, Eloquent, testing, scheduling, error-handling and Blade rules were applied through this delegation. No application correction was made.

## 2. Complete eleven-path correction diff

All eleven actual changed paths were independently inspected against the sole parent. No migration, dependency, new table, generic persistence framework or frontend redesign is added.

| Path | Necessity and assessment |
|---|---|
| `app/Support/BrandingSettingBuilder.php` | Necessary final-DML exclusion, OR grouping, cloned writes, callback consumption and guarded duplicate assignments. Canonical missing-key races are corrected; two supported-boundary findings remain below. |
| `app/Models/SiteSetting.php` | Necessary request-aware public gateway and admitted managed-image ID collection. Existing joined authority checks retained; strict row-key identity participates in G-CIR-01. |
| `app/Support/BrandingPresentation.php` | Necessary captured-hold reuse in public response; existing fresh/admin snapshot path retained outside scope. |
| `app/Support/SocialImage.php` | Necessary metadata reuse of captured hold; held bytes still determine MIME/dimensions. |
| `bootstrap/app.php` | Necessary web middleware registration; existing containment/role/security registrations retained. |
| `routes/console.php` | Necessary single Branding admission disjunct; exact existing event retained. |
| `app/Support/BrandingResponseProjection.php` | Necessary per-request lazy values/holds; maximum three capture attempts; no permanent cache or new owner. |
| `app/Http/Middleware/CaptureBrandingResponse.php` | Necessary public request lifetime and finally cleanup, excludes admin paths and Branding OFF. |
| `tests/Feature/SharedHostingBrandingCorrectionTest.php` | Additive actual HTML/cache/image/cleanup/schedule controls; next requests checked. Does not independently cover several-image acquisition or retry exhaustion. |
| `tests/Feature/SharedHostingBrandingCorrectionNativeTest.php` | Additive separate-process DML/upsert races with complete authority comparisons; incoming key-value collation and qualified upsert fallback omitted. |
| `tests/Feature/SharedHostingBrandingCorrectionBoundaryTest.php` | Additive callback/reuse/qualified key-column/uppercase column/flat-row and binding controls. Case-insensitive column spelling coverage does not prove database identity of key values. |

No prior maintained test is changed or removed by this eleven-path correction. SQL identifier/value handling is assessed on actual compiled statements, not inferred from the test names.

## 3. G-IR-01 original and candidate reproduction

The unchanged original thirteen reviewer identities freshly reproduce four parent failures, including the canonical missing-key overwrite, two rendering witnesses and Branding-only event omission; all thirteen pass on candidate. The independently authored nested-OR/expression witness additionally starts with `hero_title` missing, completes the inherited guard SELECT, commits `hero_title=NATIVE-OR-WINNER` through another actual PHP process/native session, then resumes the inherited mixed UPDATE. Parent changes the protected value to `NATIVE-OR-WINNER-EXPRESSION`; candidate changes only the unowned row, retaining native value/revision/document/receipt/public map. Exact SQL, bindings and final state are exported.

This closes the original canonical check-then-write counterexample in the executed operations. It does not close the separate collated-key identity failure in section 18.

## 4. Atomic bulk DML/upsert correctness

Candidate UPDATE/DELETE group the entire prior predicate before adding final `site_settings.key NOT IN (...)`. The clause is inside final DML, including every OR branch; it is not merely another advisory read. Numeric helpers converge on UPDATE. The fresh mixed nested-OR expression case passes with a genuinely concurrent qualified creator.

Duplicate-key assignments independently condition every updated column on the existing row key. The fresh uppercase `ID` collision bypasses the lowercase advisory-ID check intentionally, then attempts all identity/value/type/timestamp/authority columns in one upsert. Candidate preserves the complete protected row; parent overwrites it. The scalar uppercase `KEY` assignment to canonical `hero_title` also rejects on candidate and succeeds improperly on parent. No column is assumed protected solely because value/revision stayed unchanged.

The conditional compiler nevertheless breaks a formerly valid qualified unowned assignment (G-CIR-02). Its SQL membership also differs from PHP catalogue membership for collated variants (G-CIR-01). MariaDB execution does not qualify a separate MySQL server or configured MySQL upsert-alias runtime.

## 5. Unowned SiteSetting preservation

Ordinary unowned expressions and two successive writes on one builder pass. A registered beforeQuery callback runs once total; later reads retain the original OR target set rather than acquiring the write-only protected exclusion. Existing maintained numeric/delete/key-only and explicit-ID upsert controls add positive coverage.

Preservation is incomplete: `['site_settings.value' => 'after']` is a legitimate unowned scalar upsert assignment that succeeds on parent and errors on candidate. Collated variants also cannot safely be called independent unowned identities when the actual unique constraint and native lookup identify them with a managed key. Both issues need targeted correction without restricting genuine unowned settings unnecessarily.

## 6. G-IR-02 original and candidate rendering

The unchanged original About/home rendering interleavings are sensitive on parent and pass on candidate. They perform a qualified native batch between actual rendering stages, check exact HTML and compare title/metadata/hero identities. The correction establishes one lazy request projection shared by existing composer calls and scalar helpers. The next independent request reads the later committed state; no whole-response database transaction is added.

The fresh lifecycle challenge commits a name/suffix change during navbar composition, throws, then reuses the same Laravel application for subsequent About requests, Branding OFF/ON transitions and another qualified identity save. Follow-up HTML contains only the expected new identity. Its function name includes admin scope, but **the authored case does not authenticate/request an admin route**; admin exclusions are source-inspected and covered by maintained/original admin tests, not invented new runtime proof.

## 7. Middleware/request lifetime

CaptureBrandingResponse appends to the web group, installs a new object on the current Request only when Branding is ON/public path, and removes it in finally. The object holds values and images in instance properties; there is no static settings cache or mutable singleton. Existing containment/auth/role registration is retained. CLI/scheduler calls do not have the middleware attribute and preserve fresh reads. Admin path exclusion preserves existing admin read behavior.

Fresh repeated requests, rendering exception cleanup and isolated flag transitions pass. Direct `BrandingResponseProjection::current()` returns null after failed and successful requests. Exception assertions run through the reused application, not a freshly recreated application per request. A source exclusion is distinguished from a newly executed admin-route assertion above.

## 8. Managed image snapshot consistency

Before any settings escape, the projection obtains native committed holds for admitted managed paths and checks that each held payload still matches the joined path. A changed image restarts initial capture, at most three attempts. A later native replacement cannot revoke a still-valid earlier public hold.

The fresh multi-image challenge commits an atomic hero/logo/name replacement after the first hold exists but before resolving the second snapshot. Candidate recaptures a coherent newer projection; actual HTML contains both new image identities/name and no old hero. The fresh exhaustion challenge makes three successive qualified replacements after each joined read. Exactly three native holds are retained, capture throws its explicit coherent-projection error, the request attribute is cleared and the next request renders the latest asset/name. No mixed values are emitted as a successful page and no private filesystem path is exposed. Partial attempts retain bounded ordinary public holds with the existing expiry/collector lifecycle; valid old holds are not required to disappear early.

Fresh additive v5 passes the expanded multi-image case with **79 assertions**. It parses actual hero/logo held URLs from the rendered HTML, fetches exact PNG plus distinct marker bytes over HTTP, verifies image/png and 1×1 dimensions, and records SHA-256. After another qualified two-image/name replacement, both previously captured URLs still serve their exact bytes; the next page uses the latest two images/name. Every retained partial/successful hold has public/PublicSnapshot authority and a future expiry no more than 86,402 seconds away. The original and maintained media runs additionally cover removal/shared references and pending invalidation. V4 itself did not assert streamed bytes; v5 adds them without removing its business expectations.

## 9. Public rendering, sitemap and cache

The existing public composer and scalar/image-limit consumers converge on SiteSetting::publicValues. Header/navbar/footer, homepage, About, Contact, course listing/detail, FAQ, Blog fallback metadata, Join Now, four audiences, marketing popup, logo/favicon/social metadata and sitemap were traced. Existing template escaping, rich-text sanitation, fallbacks, named held routes and authenticated-preview audience checks are unchanged. Branding values share the request projection; unrelated Notice publication/eligibility remains independently refreshed and is not captured as Branding-owned state.

Authoritative current reads continue to bypass stale Branding/shared/sitemap cache data when ON. Existing unchanged reviewer sitemap/visibility and maintained cache-failure controls provide runtime coverage; the correction does not invent a snapshot requirement for unrelated CMS content. The collated-key case remains a concrete exception to canonical public identity and is reported as a defect, not hidden behind these green consumers.

## 10. G-IR-03 scheduled recovery

The actual configured event remains exactly one `courses:recover --limit=25`, every minute, `withoutOverlapping(10)`. The single added disjunct admits Branding-only configuration. Maintained event-filter datasets cover Courses-only, Notices-only, all OFF and multiple ON with containment ON.

The fresh reviewer does more than inspect a Boolean or call Artisan directly: it creates an actual native `branding/v1` receipt with `cache_pending=1`, obtains the configured event and invokes Event::run. With only Branding enabled in the disposable child environment, the actual scheduler subprocess exits 0, clears pending work to zero and preserves canonical public `site_name=SCHEDULED-NATIVE`. Existing maintained recovery fixtures additionally check document/media retirement and current-media retention.

First scheduler failures are retained transparently: v1/v2 did not update all Symfony Process environment sources, so the child saw disabled flags; v3 corrected that but failed the explicit native `zend.exception_ignore_args=On` precondition because outer PHP `-d` options do not propagate to a scheduler child. V4 supplies an extra reviewer-only PHP ini scan directory while preserving default extensions and restores process/ENV/SERVER values in finally. No application event, command/cadence or workspace environment was changed. Actual Hostinger cron/ini execution remains separately unqualified.

## 11. Branding catalogue and module containment

The eleven-path diff changes no catalogue membership, forms, validation/removal rules or business content. The inherited catalogue remains 320 keys: 141 explicit text, 168 generated text, eleven images; eight removable slots, hero/logo/favicon replacement-only. The 39 older no-form compatibility keys are unchanged and are not fabricated new defects.

Uncatalogued/security settings and Notice publication retain separate ownership. All seven defaults remain OFF; containment remains ON. No Media Vault, mixed-maintenance apply, external publishing or production operation occurs. Collated aliases are reported because SQL already identifies them with managed keys, not because every SiteSetting key is being adopted into Branding.

## 12. Native receipts/caller/fault behavior

The correction does not edit native CourseMutation, CourseCallerContext, connection qualification, media owner or collector. Existing `branding/v1`, canonical sorted per-key plans, missing-key unique claim/reread, expected versions, immutable admitted documents and atomic receipt/outbox behavior remain. Exact replay precedes business SQL; accepted old replay cannot republish old heads. Caller savepoints and the first-exception/uncertain-commit observer protocol remain unchanged.

Fresh native/fault and original reviewer results must be read as executed evidence, not accepted from the correction report. They cover caller commit/rollback, failed child/succeeding sibling, late document failure, stale batches, observer and transport acknowledgment faults, durable cache pending and held references. The collated-alias probe proves an additional native-adoption identity gap despite a completed receipt; it is not a new transaction owner failure or a speculative S1 callback requirement.

## 13. New independently authored challenges

Reviewer-only FreshCorrectionAuditTest lives under the new ignored evidence directory, with immutable v1/v2/v3/v4/v5 sources/hashes. V4 executes twelve identities: eight passes, three failures and one error, 83 assertions, zero skips. Final additive v5 executes the same twelve identities: **eight passes, three failures and one error, 149 assertions, zero skips**, with the exact same two product defects and no new fixture failure. Three failing datasets are one collation defect; the qualified-upsert QueryException is a second confirmed product defect, not a harness error. A seven-case same-source parent comparison has six failures/one pass; its sole pass is the formerly functional qualified unowned upsert. A separate repeated parent qualified case passes three assertions. Repetitions are not new unique cases.

Positive new cases include true separate-process nested-OR/expression missing-key race, all-authority uppercase-ID upsert collision, scalar uppercase KEY guard, two-write callback/reuse, multiple-image capture/byte/hold serving, retry exhaustion with next-request recovery, rendering-error/flag lifecycle, and the actual configured scheduled subprocess with genuine pending work. Raw JUnit, SQL/bindings, collation, rows/documents/receipts/public maps/holds and first fixture errors remain exported. V5 adds byte/hold assertions without weakening v4 business expectations.

## 14. Frozen A–F regressions

Fresh qualification ran against the exact candidate archive. All **32 maintained lanes** pass with **741 executions / 727 unique successful identities**, zero lane failures/errors/skips. The first 28 lanes protect A–F; the final four qualify G functional/native, engine, faults and the three additive correction classes. Overlapping engine/source-contract executions are not counted twice as unique cases. Native business writers and historical maintained test assertions remain unchanged.

| Fresh maintained lane | Cases | Assertions | Mode |
|---|---:|---:|---|
| `gcr-frozen-regression-command-final` | 29 | 566 | native |
| `gcr-frozen-regression-teacher-native` | 15 | 134 | native |
| `gcr-frozen-regression-teacher-engines` | 4 | 36 | engine |
| `gcr-frozen-regression-teacher-faults` | 17 | 614 | fault |
| `gcr-frozen-regression-course-profile` | 7 | 53 | native |
| `gcr-frozen-regression-course-faults` | 16 | 612 | fault |
| `gcr-frozen-regression-blog-business-concurrency` | 125 | 1001 | native |
| `gcr-frozen-regression-blog-faults` | 17 | 614 | fault |
| `gcr-frozen-regression-category-engines` | 4 | 36 | engine |
| `gcr-frozen-regression-category-faults` | 17 | 614 | fault |
| `gcr-frozen-regression-course-http-media` | 30 | 313 | native |
| `gcr-frozen-regression-historical-source-contract` | 37 | 766 | native |
| `gcr-frozen-regression-testimonial-functional` | 55 | 449 | native |
| `gcr-frozen-regression-testimonial-native` | 15 | 131 | native |
| `gcr-frozen-regression-testimonial-engines` | 4 | 36 | engine |
| `gcr-frozen-teacher-functional-final` | 55 | 516 | native |
| `gcr-frozen-course-faq-final` | 8 | 67 | native |
| `gcr-frozen-category-functional-final` | 47 | 420 | native |
| `gcr-frozen-course-engines-final` | 4 | 38 | engine |
| `gcr-frozen-blog-engines-final` | 4 | 32 | engine |
| `gcr-frozen-testimonial-faults-qualified-final` | 17 | 614 | fault |
| `gcr-frozen-notice-final-all` | 38 | 624 | native |
| `gcr-frozen-notice-engines-qualified-final` | 4 | 36 | engine |
| `gcr-frozen-notice-faults-qualified-final` | 17 | 614 | fault |
| `gcr-frozen-category-native-final` | 13 | 108 | native |
| `gcr-frozen-peer-regression` | 12 | 264 | native |
| `gcr-frozen-prior-correction-native` | 17 | 261 | native |
| `gcr-frozen-editor-native` | 11 | 122 | native |
| `gcr-g-focused` | 40 | 687 | native |
| `gcr-g-engine` | 12 | 112 | engine |
| `gcr-g-fault` | 10 | 497 | fault |
| `gcr-correction-final` | 40 | 463 | native |

Courses/FAQ, Blog, Categories, Teachers D-01/D-02/social reconciliation, Testimonials, Notices F-01 and F-02 gate/target/peer, shared media/reference collectors, S2 caller/receipt/transport and G03/RV29/RV30/RV17/source/containment histories all remain represented. These passes protect frozen behavior but do not override section 18's fresh supported-boundary failures.

The following separately preserved reviewer groups also freshly pass:

| Preserved reviewer group | Cases | Assertions |
|---|---:|---:|
| `gcr-preserved-editor` | 14 | 225 |
| `gcr-preserved-publication` | 14 | 396 |
| `gcr-preserved-http-media` | 9 | 144 |
| `gcr-preserved-deadlock-images` | 3 | 36 |
| `gcr-preserved-original-qualified` | 11 | 127 |
| `gcr-preserved-peer-sequence` | 11 | 349 |

These are **62 executions / 62 unique identities**, separate from the 741 maintained executions and twelve fresh reviewer identities. Existing historical observer-only adaptations remain explicitly recorded in source manifests; no business assertion was weakened. Raw commands, durations, process environment options, logs, JUnit and SQL/proxy observations are in this review's evidence directory.

## 15. Fresh full-suite/native execution ledger

The fresh full application suite contains **3,023 cases: 2,627 passed, 396 skipped, 25,836 assertions**, zero failures/errors. It exactly matches the correction handoff by identity, outcome and existing-case assertion counts. Full JUnit SHA-256: `f19b4f9b0fb6931a8e7159130a8990b518807ee4c08513bae07a673136d03640`. All results are from this review's new runtime, not copied green logs.

Two separate parsers independently recount the XML: coordinator `recount_g.py` and fresh reviewer's authored `reviewer_recount.py` (executed by the operator after the final lane). Their 32-lane/741-execution/727-unique and skip/addition results agree. The raw identity ledger is retained in `reviewer-independent-raw-case-ledger.json`, with compact reconciliation in `reviewer-independent-recount.json` and `final-recount.json`.

| Full-suite reference | Cases | Passed | Skipped | Assertions |
|---|---:|---:|---:|---:|
| Original G independent baseline | 2,983 | 2,598 | 385 | 25,551 |
| Correction handoff | 3,023 | 2,627 | 396 | 25,836 |
| This fresh review | 3,023 | 2,627 | 396 | 25,836 |

Against original G, exactly **40** new identities exist: **29 portable passes and 11 native-only skips**, with no removed identities. The 285 assertion increase is 280 new portable assertions plus five additional files scanned by unchanged `CmsRichTextEditorTest::test_legacy_editor_is_absent_from_cms_source_and_configuration` (465→470). No historical business assertion was changed. Against the correction handoff, added/removed identities and assertion deltas are all zero.

The unchanged original G reviewer source independently ran on both exact revisions: parent **9 pass / 4 fail / 570 assertions**, candidate **13 pass / 570 assertions**. Source SHA-256 is `c1abb2f4aa56db1d06611552855848230ee5929b689c0c9519eec055981d2a63` in both. The twelve new reviewer identities are separate: final v5 **8 pass / 3 failures / 1 error / 149 assertions**, zero skips. The three failures are the three variants of G-CIR-01; the one QueryException is G-CIR-02. Repeated v1–v5/parent executions are not invented extra unique cases. The new counterexamples prevent acceptance despite the maintained full suite's green result.

## 16. Skip reconciliation and outstanding requirements

Exactly **299** of 396 full-suite skipped identities have fresh successful native matches (the earlier 288 plus all eleven new native correction identities). The remaining **97** are the exact original runtime/queue/target set, with no additions/removals or silent promotion to passed. Both parsers compare the complete identity sets; `final-recount.json` records every skipped identity and matching native success. Skips are not subtracted from the application case count or summed as another unique suite.

These unchanged 97 requirements and actual Hostinger runtime/cron/content/provenance/backup/restore/cutover remain separate gates. They do not manufacture a new local defect or an INCOMPLETE verdict here. The local FAIL is based on the two reproduced P2 implementation findings, not security audit status or target-host prerequisites. No production readiness or next-slice authorization is granted.

## 17. Composer advisories and Hostinger gates

Fresh `composer validate --strict --no-interaction`: exit **0**, valid. The first locked audit exited **100** because sandbox DNS could not start its resolver; its stdout/stderr/result remain retained. The network-enabled read-only repeat completed with exit **1** and the actual following findings, without a dependency update:

- `livewire/livewire` v4.3.4: Livewire: Authorization bypass in #[Authorize] via reordered parameter keys and #[Json] execution order — [PKSA-xhv3-nr94-h8db](https://github.com/advisories/GHSA-mhf7-xp6r-6qrc).
- `symfony/http-foundation` v8.0.13: CVE-2026-108082: ReDoS in HeaderUtils::split() Reachable Through the Cache-Control Request Header — [CVE-2026-108082](https://symfony.com/cve-2026-108082).
- `symfony/yaml` v8.0.12: CVE-2026-109413: Unbounded Recursion in the YAML Inline Lexer Lets a Single Document Crash the Process — [CVE-2026-109413](https://symfony.com/cve-2026-109413).

No other advisory/abandoned package is reported by this completed locked audit. All **122** installed packages match locked version/source/dist references in native, probe and full fixtures. Composer files are byte-preserved. The three advisories remain an open pre-production security gate; they are not the reason for local implementation FAIL and no dependency remediation was attempted.

Fresh native runtime: PHP **8.4.26**, client **mysqlnd 8.4.26**, MariaDB **11.8.9-MariaDB-ubu2404**, READ COMMITTED/UTC, database-scoped account `ge_fc_local` on disposable `phase_iv_a`. Main/probe/parent Performance Schema is OFF; historical frozen observation fixture is ON. Application SELECT on Performance Schema is denied with SQLSTATE 42000 / driver 1142; no privileged application dependency is introduced. Exact grants, isolation and versions are retained in `runtime-metadata.json`.

Only pinned pre-existing Docker images and Node 22.14.0 were used for local tests. The target remains ordinary Hostinger Business PHP8.4/MariaDB/InnoDB without Redis, Supervisor, VPS, permanent workers or privileged Performance Schema access. All seven module defaults remain false and release containment default true; real `.env` bytes remain unchanged. Suite-specific process flags/ini settings exist only in disposable fixtures, including the native `zend.exception_ignore_args=On` child-process precondition. Actual Hostinger cron/ini, content verification, security remediation, backup/restore and production cutover are not qualified by this local review.

## 18. Source/evidence preservation and confirmed defects

No application, committed test or dependency was changed by the independent reviewer. Exact raw source, first red outputs and every diagnostic-only version remain retained. Preservation, syntax, disposable Pint, dependency audit, complete runtime parity and cleanup qualifications belong with their actual raw final results; no missing check is inferred from an old green report.

Final operator evidence: **11/11 PHP8.4 syntax checks pass**; Pint runs only on a separate disposable copy and leaves all eleven copied files byte-identical; Git committed whitespace check passes. **763** canonical source inputs match each of four candidate runtime copies before shutdown; all committed parent files remain exact in the parent fixture. Source hashes are unchanged during review. Source-normalization/Git archive provenance, exact eleven-path diff, complete read inventory and workspace hashes are retained. Historical preservation verifies **8,513 unique entries**, with no changed/missing files, including `.env`, prior reports/evidence, original first failures, artwork and photographs. The count is normalized unique paths rather than earlier mixed-separator aliases.

The final raw JUnit, commands, SQL observations and per-case row/document/receipt/public/hold/byte evidence had already been exported and independently recounted. At final export, the disposable daemon was unexpectedly unavailable and its recorded process absent. **No final database dumps were obtained**, and the live container full-JUnit re-export could not be repeated. This is a disclosed runtime/evidence-export limitation, not fabricated successful cleanup or a new application finding. A read-only inspection matches all **10** recorded reviewer container IDs, owned proxy identities and the daemon path against live process/cgroup state: no owned matches remain, and Docker info fails because the daemon is inactive. Stored Docker running flags may be stale; they were not reconciled or rewritten. See `cleanup.json`, `cleanup-exit-confirmation.json` and `parent-final-source-parity.json`. The already-exported source, JUnit and exact failing SQL/state evidence remain intact, so the two conclusive local P2 findings still support FAIL. Automatic approval review rejected a proposed daemon/layer/fixture recovery as beyond read-only scope; it was not performed. The safe read-only verification and limitation disclosure were completed instead. This review creates only reviewer-only ignored evidence and this untracked report; it makes no application/committed-test/dependency/env change and no new Git commit, push, merge, deployment or Slice H work.

The review's final source decision and narrative were authored by the fresh delegated reviewer before its usage limit interrupted a final mechanical follow-up. Its own independent JUnit parser was then executed unchanged by the operator and cross-checked against the operator parser. No independent human review or additional agent ledger-inspection turn is claimed. The conclusive P2 reproductions and reviewer-authored FAIL verdict were already preserved; the operator completed counting, export and cleanup.

Evidence root: `storage/app/phase-iv-g-correction-independent-review-20261024/` (**E/**). Read inventory: `13` exact hashed reports/instruction/contract sources, with full-report versus relevant-contract-section scope stated honestly in `reviewer-read-inventory.json`. Original parent/candidate HTML/JSON is under `gcr-original-*-outputs/`. Novel raw SQL/bindings/rows/documents/receipts/public maps/holds/byte hashes are under `observations/gcr-fresh-candidate-v5/` and the corresponding parent/earlier version directories. Immutable reviewer source snapshots `FreshCorrectionAuditTest.v1.php` through `.v5.php`, their SHA manifests, first fixture failures and all raw JUnit/commands remain intact. Final v5 executed source SHA-256: `92591c90dbd2db973be4f90cb7792421e9e60d9cb5f258c4497f8158ccdcd42e`.

### G-CIR-01 — P2: collated key alias poisons a successful native save

**Entry/reproducer:** with Branding ON and canonical hero_title absent, create unowned scratch_alias, then call `SiteSetting::where('key','scratch_alias')->toBase()->update(['site_settings.KEY'=>'HERO_TITLE'])`. Repeat with `hero_title ` and `héro_title`. Actual column collation is utf8mb4_unicode_ci; lookup by canonical hero_title finds each variant. Submit qualified `saveBranding` for canonical hero_title using the current version and value NATIVE-ADMITTED.

**Expected:** reject or preserve canonical managed identity, and every completed native save remains visible under canonical public hero_title. **Observed on both parent and candidate:** inherited assignment succeeds; native save completes revision 1, Ready admitted document with payload key hero_title and a completed branding/v1 receipt; row key remains the variant; publicValues returns the variant map key while canonical hero_title is absent. The managed validation branch is skipped because PHP strict catalogue membership does not recognize the row key. This is newly found but inherited from the parent, and **is not an overwrite of an already canonical protected row**.

**Proven root cause:** PHP exact key membership disagrees with actual SQL unique/equality collation. Native lookup selects the collated row but uses canonical submitted key in its document and never normalizes/rejects the existing row key. Relevant locations: BrandingSettingBuilder.php:26–31, CourseMutation.php:733–779 and SiteSetting.php:95–107. **Smallest correction boundary:** align finite key identity across inherited input/assignment, native adoption and public admission with the actual unique-key semantics; preserve genuine unowned values and add targeted case/accent/padding controls. No arbitrary raw-SQL sandbox or generic CMS framework is required. Exact SQL, bindings, collation and row/document/receipt/public state are retained in fresh v1/v4 and parent-v1b observations.

### G-CIR-02 — P2: qualified unowned upsert regresses to SQL error

**Entry/reproducer:** create scratch_qualified=before, then call `SiteSetting::query()->toBase()->upsert([['key'=>'scratch_qualified','value'=>'incoming']], ['key'], ['site_settings.value'=>'after'])` with Branding ON. **Expected:** update this unowned value normally without Branding receipts/documents. **Parent:** succeeds and stores after. **Candidate:** SQLSTATE 42S22 / 1054, unknown column site_settings.site_settings.value, and row remains before.

Parent SQL is `insert into site_settings (key,value) values (?,?) on duplicate key update site_settings.value = ?`; exact bindings are `[scratch_qualified,incoming,after]`. Candidate adds `CASE WHEN site_settings.key NOT IN (...) THEN ? ELSE site_settings.site_settings.value END`. Raw quoted SQL and all 320 trusted literals are retained in the failed-query observation; no shortened snippet is claimed to be the complete statement.

**Proven root cause:** BrandingSettingBuilder.php:99 blindly prefixes `site_settings.` to an already qualified update column, producing the invalid three-part fallback used at :112. This is introduced by the correction. **Smallest correction boundary:** qualify the existing assignment column once in this conditional upsert compiler, preserving bound values and protected-row exclusion, plus qualified unowned scalar/list coverage. No native-owner/schema/dependency change is justified. The same source passes against parent (including a separate repeat) and errors against candidate; candidate v4 stores exact failed SQL/bindings/errorInfo.

No confirmed P0/P1 is assigned. Passing maintained/full suites cannot supersede these two supported-boundary P2 findings. Reviewer subprocess environment/ini failures are explicitly fixture failures and are not promoted to a third defect.

## 19. Exact next action

Do not freeze Branding or authorize Slice H from this candidate. Obtain a narrowly scoped correction for G-CIR-01 and G-CIR-02, preserve the new first-red witnesses and all frozen A–F contracts, then obtain fresh independent review of the resulting exact commit. The original three corrections may remain; they do not need a broader redesign. Keep every opt-in OFF and containment ON. Resolve security advisories and actual Hostinger/content/backup/restore/deployment requirements through their separate release gates. No correction, activation, production migration, dependency change, push/merge/deploy, mixed maintenance or next-slice implementation is performed here.

## 20. Final verdict

**FAIL**

**PHASE IV SHARED-HOSTING SLICE G CORRECTION INDEPENDENT REVIEW FAILED — TARGETED CORRECTION REQUIRED**

Two independently reproduced P2 defects prevent local Branding freeze. The original missing-key/rendering/scheduler counterexamples passing does not waive canonical key identity or unowned upsert compatibility. This verdict grants no production or next-slice authorization.
