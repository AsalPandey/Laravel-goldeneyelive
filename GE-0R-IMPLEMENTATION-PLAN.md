# GE-0R Implementation Plan

Plan only; no implementation authorized by this audit. Exact frozen starting HEAD `322fc42a242f7624419588e0d7ab7bdc6675043b`, parent `d2bfd4d788b8daac3f10373fcfd33e0cdd6147fd`, audit branch `audit/ge0r-big-cleanup-optimization`. Q remains accepted/frozen. This plan shares the identical32-item recommendation register with the audit.

The highest-value first changes are R-001 repeated deadline SQL, R-003 global authenticated editor transfer, R-008 repeated display-path metadata and R-025 measured physical SQLite setup. R-010 reduces duplicated safety knowledge but is HIGH risk. No current serious correctness/security defect or R-P0; R-005 is a reproducible development factory capacity defect. Conditional native indexes, asset derivatives, CSS reduction and optional dependency deletion require their stated proof before an implementation is selected.

Use one separately reviewable responsibility per commit, capture an exact before/after identity, preserve original evidence/probes and keep rollback simple. Implementation starts only in a separately authorized task; this audit leaves source/tests/locks/assets untouched. No push, no merge, no deployment, no production access, no production migration, no external email. Auto-deploy is ON.

| Phase | Item IDs | Risk boundary |
| --- | --- | --- |
| R1 | R-017, R-018 | Delete only isolated proved dormant inputs. Preserve external redirects, active minified assets/licenses and original protected assets. |
| R2 | R-014, R-015, R-016, R-030 | Exactly copied data blocks and immutable knowledge move first; no new CRUD service or authorization policy redesign. |
| R3 | R-012, R-013 | HIGH risk. Topology structure can be shared; timeout, dispatch coverage, native selection and scheduled execution remain separate policies. |
| R4 | R-010, R-011 | HIGH risk. Centralize field declarations first; only then explicit state-group extraction. Do not cache native witnesses or live deletion references. |
| R5 | R-002, R-020, R-021, R-022, R-023, R-024 | Queries measured before tuning indexes. Add/drop only with native full catalog/EXPLAIN ANALYZE/write-cost proof; normal reversible new migrations. |
| R6 | R-001, R-007, R-008, R-009 | Request-only display/clock memoization and lazy TTLs; display metadata cache explicitly invalidated after writes. No boot DB cleanup because measured 0 boot SQL. |
| R7 | R-003, R-004, R-019, R-029 | Editor split before pruning; deterministic CSS scanning before any purge; optional derivatives keep original URLs/bytes. No redesign or framework replacement. |
| R8 | R-005, R-025, R-026, R-027 | Repair factory capacity first. Prototype migration/setup reuse or pure-case split independently; preserve historical files/scenarios/assertions/native transport effects. |
| R9 | R-006, R-028, R-031 | Only useful logging/state contract docs; no mass renaming/style sweep or historical report rewrite. Optional binary cleanup is separately conditional. |
| R10 | R-ACC-01 | Final acceptance is a new R candidate; Q historical acceptance remains frozen. No production/V permission inferred from local passes. |

## R1 — Dead / stale code removal

Prerequisites: Frozen candidate/preservation/reference ledger; R-017 can stand alone. R-018 remains conditional.

Control boundary: Delete only isolated proved dormant inputs. Preserve external redirects, active minified assets/licenses and original protected assets.

Phase acceptance: Review source/view/static URL references before deletion; targeted form/route/browser acceptance and Git/asset preservation after each deletion.

### R-017 — Delete the unused empty global status-toggle stub

**ID / type / category / priority / risk:** R-017 / DELETE / Cleanup / R-P3 / LOW.

**Files:** `resources/views/layouts/app/sidebar.blade.php:293`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** window.toggleStatus changes the badge to WAIT... then executes an empty try/catch with a comment that real status changes use forms.

**Exact evidence:** Whole tracked source/reference search finds no window.toggleStatus caller; real toggles are server form routes/controller methods. This JS stub has no request or persistence effect and one empty catch.

**Proposed change:** Delete this global function only after a browser/source caller check. Retain every real toggle form, route/controller and role guard.

**Expected benefit:** Remove misleading dormant behavior and a silent no-op catch.

**Expected impact:** One uncalled global stub and empty catch removed; status forms remain unchanged.

**Risk:** LOW. Delete only isolated proved dormant inputs. Preserve external redirects, active minified assets/licenses and original protected assets.

**Affected frozen invariants:** CMS status permissions, notice versioning, real public visibility invalidation. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Admin NoticeManagementTest; Admin CourseManagementTest; CmsAndPublicSmokeAcceptanceTest; source-reference/browser global check.

**Performance benchmark / non-performance equivalence gate:** No speed target; verify no call sites and real form toggle outcomes.

**Rollback strategy:** Restore the exact function block if an external caller is demonstrated; no data rollback.

**Selection condition:** Ready for separately authorized implementation.

### R-018 — Remove only proven unreferenced vendor development counterparts and unreachable views

**ID / type / category / priority / risk:** R-018 / DELETE / Cleanup / R-P3 / LOW.

**Files:** `public/site/lib/animate/animate.css; public/site/lib/owlcarousel/assets/owl.carousel.css; public/site/lib/owlcarousel/assets/owl.theme.default.css; resources/views/welcome.blade.php; resources/views/site/courses/courses.blade.php; resources/views/site/courses/courses-category.blade.php; resources/views/site/about/about-detail.blade.php`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Full/non-minified library CSS counterparts and legacy page templates remain despite current templates loading minified assets and legacy controller methods returning redirects.

**Exact evidence:** Tracked reference scan has no active include of these full CSS paths or named legacy templates; route:list shows redirect compatibility paths. A literal search cannot prove absence of externally served asset consumers.

**Proposed change:** Confirm route/view/component dynamic references and external static URL compatibility before deleting each individual candidate. Preserve licenses, minified runtime assets, redirect routes and all 25 protected business assets. If external use is unknown, leave the candidate.

**Expected benefit:** Reduce dormant repository baggage without changing active UI.

**Expected impact:** Delete only candidates with a recorded no-consumer proof; no blanket public/build purge or historical removal.

**Risk:** LOW. Delete only isolated proved dormant inputs. Preserve external redirects, active minified assets/licenses and original protected assets.

**Affected frozen invariants:** Legacy URLs/301 behavior, public UI/static asset consumers, protected asset manifest. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** PublicRouteCompatibilityTest; Phase7TechnicalSeoTest; PublicJourneyFixTest; production-manifest/link audit and desktop/mobile snapshots.

**Performance benchmark / non-performance equivalence gate:** Compare runtime loaded asset list, route/view references and page snapshots; no promised request speedup from unused bytes.

**Rollback strategy:** Restore each original file unchanged on consumer evidence; never remove protected or historical paths.

**Selection condition:** Conditional per-file consumer proof; deferral is acceptable.

## R2 — Duplication and structural simplification

Prerequisites: R1 optional; existing test contracts/producers and field inventories recorded. No cache-key deletion.

Control boundary: Exactly copied data blocks and immutable knowledge move first; no new CRUD service or authorization policy redesign.

Phase acceptance: Field/key/result set equality and affected public/CMS/CI locked-input tests; independently review coupling before moving catalogues.

### R-014 — Centralize cache key dependencies while retaining accepted legacy invalidations

**ID / type / category / priority / risk:** R-014 / CONSOLIDATE / Technical debt / R-P2 / MEDIUM.

**Files:** `app/Http/Controllers/Controller.php:16; app/Support/PublicSiteCache.php:96; app/Models/SiteSetting.php; app/Http/Controllers/Admin/BrandingController.php:402`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Cache key lists are repeated across generic CMS mutations, blog transitions, settings and asset operations, with current and legacy format keys.

**Exact evidence:** Base clearSiteCache and clearBlogCaches both forget homepage_data/homepage_data_v2/sitemap variants; SiteSetting per-key keys and site_used_assets have separate owners. Existing tests intentionally poison legacy keys, so no-producer text search does not permit dropping invalidation.

**Proposed change:** Create a small explicit surface-to-key dependency registry including canonical-origin sitemap variants and known legacy aliases; use it at existing successful mutation points. Keep cache-failure semantics separate from database success and retain key-generation functions.

**Expected benefit:** Reduce missed invalidations when changing a public surface.

**Expected impact:** One reviewed invalidation dependency declaration; same forget operations for each CMS action, including accepted legacy aliases.

**Risk:** MEDIUM. Exactly copied data blocks and immutable knowledge move first; no new CRUD service or authorization policy redesign.

**Affected frozen invariants:** G01 persisted success/cache failure, scheduled publications/notices, portable-cache compatibility. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** AdminCacheInvalidationTest; SiteSettingCacheTest; ScheduledBlogPublicationReliabilityTest; Ge0r2CourseCommitBoundaryTest; CMS synchronization tests.

**Performance benchmark / non-performance equivalence gate:** Compare cold/warm query counts and exact forgotten-key sets for create/update/toggle/delete; no generic global cache flush.

**Rollback strategy:** Revert registry consumers together; forget affected surface keys; preserve historical aliases.

**Selection condition:** Ready for separately authorized implementation.

### R-015 — Reuse blog detail view-data assembly between public detail and preview

**ID / type / category / priority / risk:** R-015 / CONSOLIDATE / Cleanup / R-P2 / LOW.

**Files:** `app/Http/Controllers/Site/BlogController.php:29,66`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Public show and authorized preview repeat related-course and recent-post query construction.

**Exact evidence:** The two blocks use the same publiclyVisible scopes, category eager load, course ordering/limit3 and recent published-post ordering/limit3. Course controller already has a private courseDetailViewData helper.

**Proposed change:** Extract private blogDetailViewData(BlogPost):array used by both paths. Leave slug-history lookup, visibility ownership, 301 query-string preservation, preview authorization and noindex response construction in their original paths.

**Expected benefit:** Prevent preview/public rendering drift.

**Expected impact:** Two copied query blocks become one; identical view variables/query counts with no new service layer.

**Risk:** LOW. Exactly copied data blocks and immutable knowledge move first; no new CRUD service or authorization policy redesign.

**Affected frozen invariants:** Public draft/scheduled concealment, slug ownership/collation/history, preview authorization/noindex. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** PublicBlogVisibilityTest; BlogMetadataStaffTest; ScheduledBlogPublicationReliabilityTest; Ge0r11BlogSlugCorrectionTest; SlugRedirectHistoryReliabilityTest.

**Performance benchmark / non-performance equivalence gate:** Exact query/result equivalence for public existing/hidden/redirect slugs and Admin/Staff preview; no speed claim.

**Rollback strategy:** Revert helper-only commit; no cache/schema changes.

**Selection condition:** Ready for separately authorized implementation.

### R-016 — Own the CMS content/image field catalogue outside its controller

**ID / type / category / priority / risk:** R-016 / MOVE / Technical debt / R-P2 / MEDIUM.

**Files:** `app/Http/Controllers/Admin/BrandingController.php:27; app/Http/Requests/Admin/BrandingRequest.php:143; resources/views/admin/branding/index.blade.php`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Branding controller carries a large content/image key catalogue used by request validation, creating a request-to-controller dependency alongside its file/persistence/UI responsibilities.

**Exact evidence:** BrandingRequest imports controller constants such as REMOVABLE_IMAGE_KEYS; Branding controller also performs settings updates, asset list display, destructive purge, file rewiring and compatibility values.

**Proposed change:** Move only the immutable field definitions into an existing-domain Support catalogue; keep public controller constants as compatibility aliases if tests/external callers depend on them. Do not move transaction/file ownership or change any setting key, default, textarea binding or sanitize rule.

**Expected benefit:** Clarify who owns the CMS field contract.

**Expected impact:** Validation, controller and existing Blade fields consume the same immutable definitions; all accepted CMS values still round-trip.

**Risk:** MEDIUM. Exactly copied data blocks and immutable knowledge move first; no new CRUD service or authorization policy redesign.

**Affected frozen invariants:** CMS authority/field preservation, CTA contracts, image clear precedence, canonical/site content trust. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Admin CmsFormValidationPreservationTest; Phase4bCmsStaffHandoverTest; Ge0r11BrandingCorrectionTest; BrandVoiceContentTest; PublicCtaGuardrailTest.

**Performance benchmark / non-performance equivalence gate:** Field-key/rule/form-name set equality and all failure-preservation cases; no performance claim.

**Rollback strategy:** Revert catalogue move/aliases and consumers together; no stored setting rename or migration.

**Selection condition:** Ready for separately authorized implementation.

### R-030 — Keep CI dependency installation faithful to frozen locks

**ID / type / category / priority / risk:** R-030 / DEPENDENCY / Technical debt / R-P2 / LOW.

**Files:** `.github/workflows/tests.yml:37; .github/workflows/lint.yml; package-lock.json`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** CI uses npm i/npm install even though the application has a committed exact lock; a deterministic release process is already part of accepted Q.

**Exact evidence:** Workflows contain install commands capable of updating lock resolution. Frozen npm lock and exact Jodit4.13.23 are required; no package update is authorized. composer install already uses the lock.

**Proposed change:** Change only CI installation to npm ci after validating the current lock on the existing supported Node22/Linux runner. Preserve package versions/locks. Verify CI invokes the same production input/build manifest gates as release acceptance; no automatic pushes/formatter commits.

**Expected benefit:** Reduce dependency/build drift between CI and accepted release.

**Expected impact:** Clean runner installation produces the same locked dependency graph and leaves both lockfiles byte-identical.

**Risk:** LOW. Exactly copied data blocks and immutable knowledge move first; no new CRUD service or authorization policy redesign.

**Affected frozen invariants:** Frozen lockfiles/artifact inputs, no auto-deploy-triggering push. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Isolated locked build; platform requirements; current CI suite/artifact manifest and source-diff checks.

**Performance benchmark / non-performance equivalence gate:** Clean installation/build hashes and lock hashes; no speed claim.

**Rollback strategy:** Revert workflow-only change; no dependency version changes or production actions.

**Selection condition:** Ready for separately authorized implementation.

## R3 — Queue / readiness simplification

Prerequisites: Stage after safer value; installed framework/source and current G09–G13 native matrix identity captured. Independent reviewer.

Control boundary: HIGH risk. Topology structure can be shared; timeout, dispatch coverage, native selection and scheduled execution remain separate policies.

Phase acceptance: Run five Queue* classes/readiness after each small change plus unchanged Linux PCNTL native timeout/retry/reservation/permanent-failure/concurrency/scheduler/ContactMail probes. Freeze outputs/negative controls.

### R-012 — Share failover topology traversal without merging qualification policies

**ID / type / category / priority / risk:** R-012 / CONSOLIDATE / Technical debt / R-P2 / HIGH.

**Files:** `app/Support/QueueWorkerSafety.php:87; app/Support/QueueConsumptionCoverage.php:84; app/Support/QueueConnectionResolution.php:13`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Worker timeout safety and consumer coverage independently traverse ordered failover children and validate list/name/cycle structure, while applying different leaf policies.

**Exact evidence:** Two recursive resolve methods repeat ordered children, nonempty array_is_list and cyclic-reference logic. Worker supports database/sync timeout policy; consumption requires equal database/table/queue stores and first-child pop coverage. Resolution separately preserves requested/command/manager falsey selections and runtime drift.

**Proposed change:** Extract an immutable ordered topology walk that retains raw configuration, ancestry, selection and diagnostics; keep timeout and consumption evaluators separate. Do not resolve unsupported connectors or discard malformed/falsey values. Snapshot applies only within one classification; scheduling must reclassify at execution.

**Expected benefit:** Reduce duplicated graph traversal while making distinct proof obligations visible.

**Expected impact:** One graph validator supplies two independently tested policies; exact supported/unsupported/unsafe/incompatible results and effective names match the current matrix. No broader transport certification.

**Risk:** HIGH. HIGH risk. Topology structure can be shared; timeout, dispatch coverage, native selection and scheduled execution remain separate policies.

**Affected frozen invariants:** G09–G13; native PCNTL timeout; retries/reservations; all-leaf equal physical stores; falsey/CLI/parser/routing/drift semantics. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** QueueConnectionResolutionTest; QueueWorkerSafetyTest; QueueFailoverSafetyTest; QueueConsumptionCoverageTest; QueueEffectiveNameTest; Phase9ProductionReadinessTest; preserved G09–G13 native verifier matrices.

**Performance benchmark / non-performance equivalence gate:** Structural duplication reduction and unchanged normalized diagnostics/status/store/command snapshots; real Linux PCNTL timeout/retry/concurrency effects after each extraction.

**Rollback strategy:** Revert topology and both consumers as one commit; restore accepted command bindings. Never deploy a broadened certification after only unit green.

**Selection condition:** Ready for separately authorized implementation.

### R-013 — Separate readiness evidence collection from status presentation

**ID / type / category / priority / risk:** R-013 / SIMPLIFY / Technical debt / R-P2 / HIGH.

**Files:** `app/Console/Commands/ProductionReadiness.php:153,256; routes/console.php`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** deliveryChecks mixes queue capability, scheduled-event execution-time proof, store query availability and presentation ternaries in a55-line method with 48 branch proxies.

**Exact evidence:** AST ranking number1. Pending count null intentionally means unproven/unavailable; an empty table is informational and cannot certify a running worker. The accepted local production fixture correctly refuses missing CAPTCHA/array mail.

**Proposed change:** Collect one explicit immutable delivery evidence result, then render the existing status rows from pure decisions. Keep scheduler filtersPass, exact generated command, native timeout qualification, coverage revalidation and explicit null states. Retain separate mail readiness.

**Expected benefit:** Prevent future simplification from turning absence or stale schedule data into a false PASS.

**Expected impact:** Evidence fields distinguish qualified mode, scheduled selection and store availability; existing PASS/WARN/FAIL truth table and exit status remain exactly the same.

**Risk:** HIGH. HIGH risk. Topology structure can be shared; timeout, dispatch coverage, native selection and scheduled execution remain separate policies.

**Affected frozen invariants:** G09–G13 readiness no-false-certification, selected jobs store, schedule drift, no secret diagnostics. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Phase9ProductionReadinessTest; all five Queue*Test classes; accepted native queue/scheduler matrices and negative controls.

**Performance benchmark / non-performance equivalence gate:** No speed target: compare every status/detail/exit on supported, unsafe, unsupported, synchronous, missing-store and selection-change inputs.

**Rollback strategy:** Revert collection/presentation extraction together; preserve original negative controls and no production certificates.

**Selection condition:** Ready for separately authorized implementation.

## R4 — Transaction / upload simplification

Prerequisites: Stage separately from R3; full G03/RV29/RV30/R3/R4 native owner/peer/callback matrix inventory and25 protected assets captured. Independent reviewer.

Control boundary: HIGH risk. Centralize field declarations first; only then explicit state-group extraction. Do not cache native witnesses or live deletion references.

Phase acceptance: Every selected native DB/file effect matrix after each extraction, SQLite/file SQLite/MySQL; retain uncertain bytes and primary exception; no coupled schema/frontend changes.

### R-010 — Centralize the asset reference field catalogue, preserve independent live checks

**ID / type / category / priority / risk:** R-010 / CONSOLIDATE / Technical debt / R-P1 / HIGH.

**Files:** `app/Traits/InteractsWithAssets.php:449,515; app/Http/Controllers/Admin/BrandingController.php:535`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** The same model-to-image-field knowledge is maintained separately in owner reference queries, peer veto queries and the cached display usage map.

**Exact evidence:** Source repeats Course/BlogPost/Teacher/Testimonial/Notice/Category/ServicePillar/SiteSetting asset mappings in three responsibilities. Cached getUsedAssets is not a proof of safe deletion; peer/native uncertainty must retain bytes.

**Proposed change:** Create one immutable typed field catalogue in existing Support structure. Consume it separately for fresh owner/peer proofs and advisory display usage. Preserve SiteSetting value handling, all URL normalizations, protected-name exclusions and uncertainty returns. Replace class_exists around the closed catalogue only after validating every model mapping.

**Expected benefit:** Reduce drift where a newly supported field is omitted from one reference scan.

**Expected impact:** Three field declarations become one reviewed source; owner/peer queries still execute at each destructive boundary. No query-count reduction through stale ownership caching is permitted.

**Risk:** HIGH. HIGH risk. Centralize field declarations first; only then explicit state-group extraction. Do not cache native witnesses or live deletion references.

**Affected frozen invariants:** G03, RV29/RV30, R3/R4; shared files, foreign/peer roots, protected assets, positive rollback proof. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Entire Ge0r2/Ge0r21/Ge0r22 and Ge0r31–313 upload/ownership matrix; Ge0gG03ReconnectIntegrityTest on SQLite/fileSQLite/MySQL; media survival/security tests.

**Performance benchmark / non-performance equivalence gate:** Compare exact retained/deleted bytes and references under every accepted owner/peer case; bounded scan query counts may change only with proven equivalence.

**Rollback strategy:** One catalogue-consumer commit; revert all consumers together, retain files by default during rollback, invalidate advisory site_used_assets only.

**Selection condition:** Ready for separately authorized implementation.

### R-011 — Make transaction attempt state groups explicit without removing witnesses

**ID / type / category / priority / risk:** R-011 / ARCHITECTURE / Technical debt / R-P2 / HIGH.

**Files:** `app/Support/UploadTransactionAttempt.php:13,102,177,234,353,622; app/Support/UploadTransactionSafety.php:36,83; app/Concerns/ProvesUploadRollback.php:37`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** One attempt object combines dispatcher proxying, begin selection, root/native identity, rollback authorization, callback ownership and restoration across many mutable fields.

**Exact evidence:** AST top20 includes dispatch31 branch proxies/29 mutations, rollbackOriginal28/18, rollbackPending17/31; persistWithUploadedAssets46/18. G03/RV29/RV30/R31–313 tests demonstrate why apparent repeated checks are necessary.

**Proposed change:** First extract immutable captured identity and separately owned callback authorization state, then expose named predicates for begin/commit/rollback decisions. Keep native PDO/root/generation reads at each original boundary. Change one state group per commit; stop extraction if it adds indirection without reducing duplicated state transitions.

**Expected benefit:** Make illegal state combinations and responsibilities easier to reason about.

**Expected impact:** A reviewer can trace each witness, invalidation and callback permission through one state group; prove unchanged native effects rather than target a shorter file. No raw PDO/PFS witness caching or generic transaction replacement.

**Risk:** HIGH. HIGH risk. Centralize field declarations first; only then explicit state-group extraction. Do not cache native witnesses or live deletion references.

**Affected frozen invariants:** G03/R3/R4/RV29/RV30 and every callback/reconnect/native continuity invariant. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Ge0r31 through Ge0r313 transaction classes, Ge0gG03ReconnectIntegrityTest, Ge0gMySqlApplicationTest and original frozen probe matrices; independent reviewer mandatory.

**Performance benchmark / non-performance equivalence gate:** Current structural proxy/state-field counts plus same physical DB/file/SQL callback effects. MySQL native witness cost measured separately if optimizing later.

**Rollback strategy:** Revert each isolated extraction immediately on any ownership/effect mismatch; keep all original probes unchanged and retain uncertain file bytes.

**Selection condition:** Ready for separately authorized implementation.

## R5 — Database / query / index optimization

Prerequisites: R-001 duplicate deadline work first where relevant; exact source/query/native schema snapshot; owned native MySQL capacity available for conditional items.

Control boundary: Queries measured before tuning indexes. Add/drop only with native full catalog/EXPLAIN ANALYZE/write-cost proof; normal reversible new migrations.

Phase acceptance: Returned IDs/order/count/page/visibility/slug/collation equivalent, schema forward/down and FK preservation; no SQLite optimizer claims or leading-% B-tree promises.

### R-002 — Share the public category query result at its existing ownership boundary

**ID / type / category / priority / risk:** R-002 / QUERY / Performance opportunities / R-P2 / MEDIUM.

**Files:** `app/Http/Controllers/Site/CoursesController.php:37; app/Providers/SettingsServiceProvider.php:67; app/Http/Controllers/Site/SiteController.php`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Controller and shared-data cache miss both compute active/public category lists with course counts; the composer discards its categories when the view already supplies categories.

**Exact evidence:** Cold /courses-all 30 queries versus warm23; both category SQL families appear in the cold query trace. SettingsServiceProvider checks offsetExists only after fetching activeCategories. Course visibility includes nullable category and active category rules.

**Proposed change:** Use a request-local category snapshot shared by controller and composer, or defer the composer category branch when the caller already owns categories. Keep counts and ordering exactly equivalent; keep cache invalidation when courses/category status changes.

**Expected benefit:** Remove an unnecessary complex category query on cold render.

**Expected impact:** One category aggregate/EXISTS query family per request instead of independent controller/composer copies, with identical result IDs/counts.

**Risk:** MEDIUM. Queries measured before tuning indexes. Add/drop only with native full catalog/EXPLAIN ANALYZE/write-cost proof; normal reversible new migrations.

**Affected frozen invariants:** Public course/category visibility, nullable category behavior, discovery ordering, CMS invalidation. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** PublicCourseVisibilityTest; CategorySeoArchitectureReliabilityTest; CourseDiscoveryTest; PublicCatalogueTest; AdminCacheInvalidationTest.

**Performance benchmark / non-performance equivalence gate:** Cold/warm SQL traces and category result ID/count equivalence at40/400 courses, inactive categories, uncategorized courses and zero-course categories.

**Rollback strategy:** Revert snapshot injection and composer ownership changes as one commit; invalidate only category-containing caches.

**Selection condition:** Ready for separately authorized implementation.

### R-020 — Evaluate a blog publication composite index against native plans

**ID / type / category / priority / risk:** R-020 / INDEX / Performance opportunities / R-P2 / MEDIUM.

**Files:** `app/Models/BlogPost.php:27,37; app/Http/Controllers/Site/BlogController.php:17,39; database/migrations (new reversible migration only after proof)`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Public and scheduled queries filter status and published_at, while the preserved schema has separate single-column status/published_at indexes.

**Exact evidence:** Actual warm trace includes status=published AND published_at<=? ordered published_at DESC/limit9 or3; scheduled TTL asks status=published AND published_at>? MIN(published_at). Q actual MySQL catalog confirms single-column indexes and slug_unique.

**Proposed change:** On an owned representative MySQL8.4 schema, EXPLAIN ANALYZE the current queries and candidate(status,published_at). Add only if rows examined/sort/latency materially improve without redundant write cost. Keep non-null/nonempty slug predicate and exact publication semantics.

**Expected benefit:** Potential bounded range/order scan for published and scheduled posts.

**Expected impact:** Measured native rows examined/filesort/latency improvement is required before an index migration; none is claimed from SQLite.

**Risk:** MEDIUM. Queries measured before tuning indexes. Add/drop only with native full catalog/EXPLAIN ANALYZE/write-cost proof; normal reversible new migrations.

**Affected frozen invariants:** Scheduled visibility; slug owner/collation/history; migration forward/rollback. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** PublicBlogVisibilityTest; ScheduledBlogPublicationReliabilityTest; Ge0gMySqlSlugCollationTest; MigrationRollbackSafetyTest.

**Performance benchmark / non-performance equivalence gate:** MySQL EXPLAIN ANALYZE + cardinality/skew cases and insert/update cost; compare no-index/current/candidate; save plans.

**Rollback strategy:** Reversible migration drops only the new index, restoring original catalog; keep data and unique slug constraints.

**Selection condition:** Conditional native EXPLAIN/benchmark proof; current audit has actual index catalog and query trace, no new MySQL runtime.

### R-021 — Evaluate notice transition range indexes after removing duplicate deadline work

**ID / type / category / priority / risk:** R-021 / INDEX / Performance opportunities / R-P2 / MEDIUM.

**Files:** `app/Support/PublicSiteCache.php:27,31; app/Models/Notice.php; database/migrations (new reversible migration only after proof)`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Notice deadline queries repeatedly filter active status and start/expiry ranges; actual notices table has PRIMARY only.

**Exact evidence:** Prepared SQL trace: SELECT MIN(starts_at) WHERE status=active AND starts_at>? and MIN(expires_at) WHERE status=active AND expires_at>=?. Q MySQL schema indexes contains only notices PRIMARY. Current fixture has 10 notices; no scaled native bottleneck established.

**Proposed change:** First implement R-001. Then test separate(status,starts_at) and(status,expires_at) candidates on realistic scheduled/expired/null distributions. Add only indexes whose independent MIN/range plan and write cost justify them; do not assume one index serves both different range columns.

**Expected benefit:** Potential reduce the remaining cold/miss transition scan at larger notice counts.

**Expected impact:** Native rows examined reduction on the remaining needed queries; no benefit forecast from tiny10-row fixture.

**Risk:** MEDIUM. Queries measured before tuning indexes. Add/drop only with native full catalog/EXPLAIN ANALYZE/write-cost proof; normal reversible new migrations.

**Affected frozen invariants:** Notice ordering, exclusion paths, version/trigger, active start/expiry and ceil+1 boundaries. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** PublicNoticeTest; Admin GlobalNoticeReliabilityTest; Ge0r3NoticeVersionConcurrencyTest; MigrationRollbackSafetyTest.

**Performance benchmark / non-performance equivalence gate:** MySQL EXPLAIN ANALYZE for each MIN range and eligible priority query with null/past/future ranges; measure write overhead.

**Rollback strategy:** Drop only candidate indexes through reversible migration; retain all notice data/version columns.

**Selection condition:** Conditional after R-001 and native plan evidence.

### R-022 — Evaluate the course visibility/order index with its full category predicate

**ID / type / category / priority / risk:** R-022 / INDEX / Performance opportunities / R-P2 / MEDIUM.

**Files:** `app/Models/Course.php:49,62; app/Http/Controllers/Site/CoursesController.php:58,95; database/migrations (new reversible migration only after proof)`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Course listing filters active visibility and orders featured DESC, display_order ASC, created_at DESC; schema has individual status/is_featured/display_order/category indexes.

**Exact evidence:** Actual SQL in course list/home queries and preserved MySQL catalog.40→400 query counts remain23 for listing, so this is not an N+1 fix. Nullable category OR related active category remains part of visibility.

**Proposed change:** Test native composite(status,is_featured DESC,display_order ASC,created_at DESC) using exact query/filter and real category distribution. Compare with current indexes; keep separate FK support and do not replace EXISTS with a join unless duplicates/null visibility equivalence is proven.

**Expected benefit:** Potential avoid filesort and reduce scanned active courses at larger cardinality.

**Expected impact:** Require native rows examined/order/latency win; preserve returned ID order and pagination/count semantics.

**Risk:** MEDIUM. Queries measured before tuning indexes. Add/drop only with native full catalog/EXPLAIN ANALYZE/write-cost proof; normal reversible new migrations.

**Affected frozen invariants:** Inactive category concealment, uncategorized courses, stable sales ordering, public search and slug ownership. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** CourseDiscoveryTest; PublicCourseVisibilityTest; PublicCatalogueTest; Ge0gMySqlApplicationTest; MigrationRollbackSafetyTest.

**Performance benchmark / non-performance equivalence gate:** MySQL EXPLAIN ANALYZE for unfiltered/category/search variants plus40/400/representative-large skew; ordinary B-tree is not claimed to optimize leading % search.

**Rollback strategy:** Drop new index only; preserve FK/unique/status originals until independently proved redundant.

**Selection condition:** Conditional native proof.

### R-023 — Evaluate a course testimonial lookup index

**ID / type / category / priority / risk:** R-023 / INDEX / Performance opportunities / R-P2 / MEDIUM.

**Files:** `app/Http/Controllers/Site/CoursesController.php:163; app/Models/Testimonial.php; database/migrations (new reversible migration only after proof)`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Course detail chooses one active course-linked testimonial by featured/newest; preserved indexes are PRIMARY and course_id foreign-key index.

**Exact evidence:** Actual detail trace filters course_id/status and orders is_featured DESC/created_at DESC LIMIT1. Homepage instead filters active without course_id, so the same left prefix cannot serve both automatically.

**Proposed change:** Test(course_id,status,is_featured DESC,created_at DESC) on owned MySQL with realistic per-course testimonial cardinality. Add only if existing course_id scan is measurably insufficient; do not also add a homepage index without separate proof.

**Expected benefit:** Potential bounded course-specific top testimonial lookup.

**Expected impact:** Measured native rows examined and latency improvement; no index needed if one/few testimonials per course remain inexpensive.

**Risk:** MEDIUM. Queries measured before tuning indexes. Add/drop only with native full catalog/EXPLAIN ANALYZE/write-cost proof; normal reversible new migrations.

**Affected frozen invariants:** Public trust/testimonial-course linkage, active visibility, protected media. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** PublicCourseExperienceTest; Ge0r2TestimonialLinkIntegrityTest; PublicServicePillarTest; MigrationRollbackSafetyTest.

**Performance benchmark / non-performance equivalence gate:** Native plan/row count before/after, course with zero/one/many testimonials, active/inactive/featured mix; write cost.

**Rollback strategy:** Drop only new composite; ensure original FK support remains.

**Selection condition:** Conditional native proof.

### R-024 — Verify and remove duplicate nonunique slug indexes only

**ID / type / category / priority / risk:** R-024 / DELETE / Cleanup / R-P2 / MEDIUM.

**Files:** `database/migrations/2026_05_02_143514_add_performance_indices_to_main_tables.php; database/migrations (new reversible index cleanup)`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** blog_posts and course_categories have both slug_index and slug_unique on the same column in the preserved MySQL catalog.

**Exact evidence:** Q linux-release-schema.json lists both named indexes for each table; actual slug queries use equality and no alternate prefix. Catalog row-level prefix/collation/visibility must still be checked before declaring operational redundancy.

**Proposed change:** Inspect SHOW INDEX details and native equality/prefix/order plans. Drop only the exactly redundant nonunique slug_index through a reversible migration, retain slug_unique and restore the dropped original in down(). Do not rewrite historical migrations.

**Expected benefit:** Reduce duplicate index storage and write maintenance.

**Expected impact:** At most two redundant physical indexes removed after proof; unique/collation behavior and query plans unchanged.

**Risk:** MEDIUM. Queries measured before tuning indexes. Add/drop only with native full catalog/EXPLAIN ANALYZE/write-cost proof; normal reversible new migrations.

**Affected frozen invariants:** Native slug uniqueness/collation; redirect history; migration safety. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Ge0gMySqlSlugCollationTest; SlugRedirectHistoryReliabilityTest; CategorySeoArchitectureReliabilityTest; MigrationRollbackSafetyTest.

**Performance benchmark / non-performance equivalence gate:** MySQL catalog/EXPLAIN plan equivalence, insert/update timings and index size before/after.

**Rollback strategy:** Migration down recreates exact original nonunique index definition; no data changes.

**Selection condition:** Conditional complete native catalog and plan equality.

## R6 — Cache / boot / filesystem optimization

Prerequisites: Canonical40/400 request/FS baseline and transition schedules available; frozen portable-cache contracts.

Control boundary: Request-only display/clock memoization and lazy TTLs; display metadata cache explicitly invalidated after writes. No boot DB cleanup because measured 0 boot SQL.

Phase acceptance: Cold/warm cache traces, clock-boundary/consecutive-request scope reset, degraded recovery, image missing/zero/remote fallback and media write-refresh tests.

### R-001 — Evaluate transition deadlines once per request / on cache miss

**ID / type / category / priority / risk:** R-001 / CACHE / Performance opportunities / R-P1 / MEDIUM.

**Files:** `app/Providers/SettingsServiceProvider.php:31; app/Support/PublicSiteCache.php:20,49,75; app/Http/Controllers/Site/SiteController.php`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Each nested site view evaluates the notice TTL before cache()->remember can return its cached data. The homepage also evaluates notice/blog deadlines for its own cache.

**Exact evidence:** request-baseline-40.json and request-baseline-400.json: warm homepage23 queries,18 exact duplicate excess; other public pages20–25 queries,15 duplicate excess. Warm homepage has 7 identical notice schema/start/expiry triplets; course/blog views have6. Installed Cache Repository.php:568–596 evaluates a closure TTL only when putting a missed value.

**Proposed change:** Pass a lazy TTL closure where possible and use a request-scoped transition snapshot for the shared-data/homepage/sitemap call graph. Capture one request clock. Keep start, expiry, scheduled-publication and ceil+1-second calculations, missing-schema fallback and invalidation unchanged. Flush/recreate the scope on subsequent long-lived worker requests.

**Expected benefit:** Avoid SQL work when the public data cache is warm.

**Expected impact:** Eliminate the measured 15–18 repeated SQL executions per public response; warm fully cached homepage should need no transition SQL unless its cache is actually missing. No latency percentage is promised.

**Risk:** MEDIUM. Request-only display/clock memoization and lazy TTLs; display metadata cache explicitly invalidated after writes. No boot DB cleanup because measured 0 boot SQL.

**Affected frozen invariants:** G01–G13 acceptance; notice version/trigger/schedule; scheduled-blog visibility; portable cached payloads. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** PublicNoticeTest; ScheduledBlogPublicationReliabilityTest; PublicBlogVisibilityTest; PublicSitemapTest; SiteSettingCacheTest; AdminCacheInvalidationTest; Ge0r3NoticeVersionConcurrencyTest; two consecutive request/clock-boundary tests.

**Performance benchmark / non-performance equivalence gate:** Reproduce40/400 fixtures, cold/warm samples and exact prepared SQL counts; additionally requests straddling starts_at/expires_at/published_at with cache hit/miss.

**Rollback strategy:** Revert TTL/composer changes together; forget only affected current cache keys; retain all accepted invalidation aliases.

**Selection condition:** Ready for separately authorized implementation.

### R-007 — Avoid caching partial shared-data failure as a normal long-lived snapshot

**ID / type / category / priority / risk:** R-007 / CACHE / Technical debt / R-P2 / MEDIUM.

**Files:** `app/Providers/SettingsServiceProvider.php:32,41,81,85`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** The catch inside the remember callback returns its partial/default arrays, which can then be cached using the normal notice TTL up to3600 seconds.

**Exact evidence:** Source returns settings/footer/categories/notices after an Exception; PublicSiteCache falls back to60 seconds only when its own deadline queries fail. A transient shared-data read failure can therefore be stored longer than its degraded condition. This was not injected into a business runtime.

**Proposed change:** Distinguish successful snapshot from degraded fallback. Preserve a renderable bootstrap fallback but skip storing partial failure or give it an explicit short degraded TTL, with restricted diagnostics. Avoid caching serialized ORM objects.

**Expected benefit:** Restore public data promptly after a transient data-source failure.

**Expected impact:** A successful subsequent request recovers without waiting for the normal one-hour shared-data TTL; no hard failure on missing schema during safe bootstrap.

**Risk:** MEDIUM. Request-only display/clock memoization and lazy TTLs; display metadata cache explicitly invalidated after writes. No boot DB cleanup because measured 0 boot SQL.

**Affected frozen invariants:** CMS authority, portable cache shapes, scheduled notices/blogs, error-page fallback. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** SiteSettingCacheTest; Phase4aCmsReliabilityTest; PublicNoticeTest; AdminCacheInvalidationTest; injected transient-query failure then recovery test.

**Performance benchmark / non-performance equivalence gate:** Request-query comparison under one simulated read failure and next successful request; bounded repeated-error log count.

**Rollback strategy:** Revert success/degraded cache distinction and clear site_shared_data only.

**Selection condition:** Ready for separately authorized implementation.

### R-008 — Memoize public asset existence/size checks for one request

**ID / type / category / priority / risk:** R-008 / CACHE / Performance opportunities / R-P2 / LOW.

**Files:** `app/Support/PublicAsset.php:33,73; resources/views/site/layout/header.blade.php; resources/views/admin/notices/index.blade.php`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Repeated URL/canonical/fallback resolution of the same path performs File::exists and File::size each time.

**Exact evidence:** Canonical40 fixture forwarding File facade: homepage22 repeated method calls; courses30; blog detail30; admin notice list38. Homepage logo exists/size each run5 times; the admin notice list performs each fallback exists/size method20 times, causing its38 repeated calls. These exclude native PHP/SplFileInfo calls.

**Proposed change:** Use a request-scoped path-validity map for normalized local path and resolved fallback. Keep remote URLs, zero-byte/missing fallbacks and canonical base generation unchanged. Do not share this memo with mutation/deletion/ownership logic.

**Expected benefit:** Reduce repeated synchronous filesystem metadata work.

**Expected impact:** At most one exists/size pair per distinct local path per request, eliminating the measured repeated calls; same asset URL strings and fallback semantics.

**Risk:** LOW. Request-only display/clock memoization and lazy TTLs; display metadata cache explicitly invalidated after writes. No boot DB cleanup because measured 0 boot SQL.

**Affected frozen invariants:** Protected original assets; fallback rendering; canonical/social URLs; fresh deletion proofs remain live. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** SocialMetadataTest; PublicSeoRenderingTest; Phase8PublicPerformanceAccessibilityTest; SiteSettingCacheTest; consecutive-request asset create/delete tests.

**Performance benchmark / non-performance equivalence gate:** Repeat File facade counter traces for all 15 surfaces; compare rendered URLs and validate scope reset between requests.

**Rollback strategy:** Revert PublicAsset memo only; no persistent cache to flush and no asset bytes change.

**Selection condition:** Ready for separately authorized implementation.

### R-009 — Reuse Media Vault listing metadata with explicit write invalidation

**ID / type / category / priority / risk:** R-009 / CACHE / Performance opportunities / R-P2 / MEDIUM.

**Files:** `app/Http/Controllers/Admin/MediaController.php:18; app/Http/Controllers/Admin/BrandingController.php:213,501; resources/views/layouts/app/sidebar.blade.php:223`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Every Media Vault open scans all public/site/img files, stats them and sorts them; the shared sidebar refetches the list on every open.

**Exact evidence:** Canonical /admin/media returns3330-byte JSON,1 role query and one allFiles scan every cold/warm request; median39.34ms in the local CLI fixture. Branding independently lists the same directory for its asset UI. No large directory latency was measured.

**Proposed change:** Cache only sorted display metadata under media_vault_listing:v1 for30 seconds or reuse the fetched client list until a known upload/delete/replace event. Invalidate this key after every successful upload/delete/replace/compensation write across Media/Branding/shared asset hooks; permit explicit refresh. Bounded external-file changes may be stale for up to30 seconds in this advisory UI only. Add loading=lazy and stable thumbnails for off-screen vault cards without changing selected paths.

**Expected benefit:** Avoid repeat recursive listing on an unchanged vault.

**Expected impact:** After one listing, repeat open has zero recursive scan until invalidation/TTL; selection remains current after every supported upload/delete. Cache is never authoritative evidence for safe purge.

**Risk:** MEDIUM. Request-only display/clock memoization and lazy TTLs; display metadata cache explicitly invalidated after writes. No boot DB cleanup because measured 0 boot SQL.

**Affected frozen invariants:** G03/R3/R4 ownership; protected assets; Staff media authorization; original path selection. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Security MediaAuthorizationTest; Phase3b2CmsMediaIntegrityTest; Admin TestAssetSurvivalRegressionTest; upload/delete/replace followed by media refresh.

**Performance benchmark / non-performance equivalence gate:** Directory sizes matching current fixture and bounded1000 generated files in an owned runtime; scan count, response bytes and listing latency before/after.

**Rollback strategy:** Revert metadata cache/client reuse; forget only listing metadata key. Keep live ownership/reference queries and all file bytes unchanged.

**Selection condition:** Ready for separately authorized implementation.

## R7 — Frontend bundle / CSS / assets optimization

Prerequisites: Frozen npm lock, module composition, current active manifest/CSS and desktop/mobile accepted UX; same exact content baseline.

Control boundary: Editor split before pruning; deterministic CSS scanning before any purge; optional derivatives keep original URLs/bytes. No redesign or framework replacement.

Phase acceptance: Functional editor/Media Vault/hidden tabs/navigation/form synchronization plus two reproducible clean builds and browser network/visual/viewport metrics.

### R-003 — Load the CMS editor only on pages that contain an editor

**ID / type / category / priority / risk:** R-003 / FRONTEND / Performance opportunities / R-P1 / MEDIUM.

**Files:** `resources/js/app.js:1; resources/js/admin/rich-text-editor.js:1; resources/views/layouts/app/sidebar.blade.php:5; resources/views/layouts/app/header.blade.php`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** The shared authenticated layout loads a single JS entry that statically imports Jodit, including pages without a rich-text textarea.

**Exact evidence:** Committed app-CRWgJY2L.js533444 bytes; isolated module build533485 bytes including 41-byte source-map trailer.424 modules,421 Jodit modules,27 language modules;788922/793657 pre-minification rendered bytes are Jodit. Public header loads CSS only; public pages do not load this editor JS.

**Proposed change:** Keep a small lifecycle entry and dynamically import a cached editor module when an eligible visible textarea appears. Let Vite load editor CSS with that module. Preserve the Media Vault selection, textarea value synchronization, hidden-tab reveal, form submit, navigating/destruction and global lifecycle API.

**Expected benefit:** Remove editor transfer/parse work from authenticated pages without editors.

**Expected impact:** Non-editor dashboard/list/settings requests should transfer no Jodit JS/CSS module; editor pages retain functional content and load the module once. Final saved bytes must be measured after build.

**Risk:** MEDIUM. Editor split before pruning; deterministic CSS scanning before any purge; optional derivatives keep original URLs/bytes. No redesign or framework replacement.

**Affected frozen invariants:** CMS authority, sanitized stored/public HTML, Flux/Livewire navigation, Staff permissions, editor/media behavior. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** CmsRichTextEditorTest; CmsRichContentRenderingTest; Phase4bCmsStaffHandoverTest; Settings profile/security and browser navigation/editor acceptance.

**Performance benchmark / non-performance equivalence gate:** Bundle module/manifest bytes and compressed bytes plus browser network/parse evidence for dashboard, courses index, course edit, branding tabs and Livewire navigation.

**Rollback strategy:** Revert entry/import changes and rebuild the paired manifest/assets from frozen locks; retain prior release artifact for rollback.

**Selection condition:** Ready for separately authorized implementation.

### R-004 — Scope editor mutation work to relevant added/revealed nodes

**ID / type / category / priority / risk:** R-004 / FRONTEND / Technical debt / R-P2 / MEDIUM.

**Files:** `resources/js/admin/rich-text-editor.js:149,172,178`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Every body subtree mutation runs pruneDetachedEditors and initialize(document), including mutations created by Jodit itself.

**Exact evidence:** Source observer watches document.body childList+subtree and re-queries all CMS textareas. The isolated bundle confirms this module runs on the global authenticated entry; browser CPU impact was not measured in this audit.

**Proposed change:** Batch pending mutation records into one scheduled pass; inspect added/revealed editor-containing nodes and detached tracked textareas. Keep explicit navigation hooks and a bounded full scan when a hidden CMS tab becomes visible.

**Expected benefit:** Reduce unnecessary selector work and make lifecycle ownership easier to test.

**Expected impact:** One initialization pass per relevant mutation batch; no editor duplicate/destruction/value-loss on unrelated DOM changes. This is structural opportunity, not a claimed measured browser slowdown.

**Risk:** MEDIUM. Editor split before pruning; deterministic CSS scanning before any purge; optional derivatives keep original URLs/bytes. No redesign or framework replacement.

**Affected frozen invariants:** Livewire/Flux lifecycle and hidden rich-text tab behavior. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** CmsRichTextEditorTest and browser repeated tab-switch/navigation/submit and mutation-storm regression.

**Performance benchmark / non-performance equivalence gate:** Count observer callbacks and editor-selector scans in the owned browser fixture before/after; require no functional regression, then report actual CPU result.

**Rollback strategy:** Revert observer batching only; preserve lazy-load module interface from R-003.

**Selection condition:** Ready for separately authorized implementation.

### R-019 — Make Tailwind build scanning inputs reproducible before CSS reduction

**ID / type / category / priority / risk:** R-019 / FRONTEND / Technical debt / R-P2 / MEDIUM.

**Files:** `resources/css/app.css:1; vite.config.js:1; public/build/manifest.json`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Equivalent locked JS builds have materially different generated app CSS under committed, copied-vendor release and junctioned audit fixtures; source scanner inputs are not yet proven equivalent.

**Exact evidence:** Committed manifest references298893-byte app-DbDcOX-Y.css. Accepted Q copied-vendor build app CSS35.51 KB; audit junction build223950 bytes. Jodit CSS161360 bytes is separately active. No missing-class/visual defect was demonstrated.

**Proposed change:** Record canonical clean release cwd, source roots, vendor/Flux stub handling and ignored-output boundary. Explicitly bound scanning only after identifying all live Flux/Livewire/template classes. Build twice in clean equivalent copied inputs and compare manifests/classes; then remove confirmed over-scan sources. Retain active assets until new manifest is accepted.

**Expected benefit:** Make CSS size/class output deterministic and create an evidence-based optimization boundary.

**Expected impact:** Equivalent release inputs yield equivalent CSS/module manifests; any byte reduction must pass mobile/desktop/Flux/hidden-tab visual acceptance. The differing current numbers are diagnostic evidence, not a promised reduction.

**Risk:** MEDIUM. Editor split before pruning; deterministic CSS scanning before any purge; optional derivatives keep original URLs/bytes. No redesign or framework replacement.

**Affected frozen invariants:** No visual regression; Flux stubs, Livewire forms, responsive/dark classes, production artifact/manifest integrity. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Phase8PublicPerformanceAccessibilityTest; CmsRichTextEditorTest; Settings UI tests; unchanged artifact/security scanner; browser desktop/mobile/dark acceptance.

**Performance benchmark / non-performance equivalence gate:** Two isolated clean copied-input locked builds; record scanner inputs, CSS class selectors, raw/gzip bytes and screenshot deltas.

**Rollback strategy:** Restore scanner/config sources and rebuild paired accepted manifest/assets; retain old active artifact until rollback window closes.

**Selection condition:** Ready for separately authorized implementation.

### R-029 — Use optional image derivatives without changing protected originals

**ID / type / category / priority / risk:** R-029 / FRONTEND / Performance opportunities / R-P2 / MEDIUM.

**Files:** `resources/views/site/index.blade.php; resources/views/site/layout/header.blade.php; app/Support/PublicAsset.php; public/site/img (new derivatives only after approval)`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Active referenced raster assets include multi-megabyte originals; some rendered images lack paired dimensions/lazy-loading. Mobile viewport/transfer measurements are still needed.

**Exact evidence:** Tracked byte/header inventory: carousel-2.jpg3369542, logo.png1210710, carousel-1.png1115461, cat-1.jpg783269. Actual dimensions and rendered img tags in image-evidence.json. Protected Google cover/logo duplicates are business assets, not deletion candidates.

**Proposed change:** Generate opt-in responsive modern-format derivatives and explicit intrinsic dimensions for audited active templates while keeping original URLs/bytes and reliable fallback. Lazy-load below-fold media only; preserve above-fold hero priority and notice popup dimensions/behavior. Resolve CMS dimensions from controlled metadata, not arbitrary URLs.

**Expected benefit:** Reduce image transfer on supported viewports without erasing original assets.

**Expected impact:** Measure transfer reduction and decode/LCP/CLS in owned desktop/mobile browser; all 25 original protected assets remain byte-identical. No current browser metric or compression ratio is claimed.

**Risk:** MEDIUM. Editor split before pruning; deterministic CSS scanning before any purge; optional derivatives keep original URLs/bytes. No redesign or framework replacement.

**Affected frozen invariants:** Protected asset filenames/hashes, CMS image authority/fallback, notice popup trigger and visual behavior. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Phase8PublicPerformanceAccessibilityTest; PublicNoticeTest; PublicCtaRenderingTest; SocialMetadataTest; mobile/desktop visual and URL fallback acceptance.

**Performance benchmark / non-performance equivalence gate:** Network bytes, natural/rendered dimensions, LCP/CLS under declared viewport/throttle using same content; verify social image URLs and fallback browser formats.

**Rollback strategy:** Revert template derivative references; original files continue to work. Retain accepted release artifact; never delete originals as rollback.

**Selection condition:** Ready for separately authorized implementation.

## R8 — Test architecture / performance optimization

Prerequisites: Current accepted valid JUnit and case/assertion inventory; owned DB/file/test cleanup scope proven.

Control boundary: Repair factory capacity first. Prototype migration/setup reuse or pure-case split independently; preserve historical files/scenarios/assertions/native transport effects.

Phase acceptance: Full affected classes and schema/restoration negatives; final default+one random order and native MySQL. Stop optimization if isolation or coverage differs.

### R-005 — Remove the four-category factory exhaustion limit

**ID / type / category / priority / risk:** R-005 / TEST / Defects / R-P2 / LOW.

**Files:** `database/factories/CourseCategoryFactory.php:18`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Faker unique()->randomElement is applied to four base category labels before the random suffix, so a fifth category exhausts the generator despite many possible full names.

**Exact evidence:** Initial owned fixture requested12 categories and threw OverflowException after10000 retries. Source has exactly four unique randomElement choices. Canonical fixtures use4; application runtime/Q gates are unaffected.

**Proposed change:** Generate uniqueness over the final name/slug or use a larger unique sequence while retaining readable category labels and factory states. Do not alter seeded business categories.

**Expected benefit:** Allow bounded larger test/benchmark fixtures.

**Expected impact:** Create at least100 categories with unique slugs in a test process without resetting Faker uniqueness; leave production seeders unchanged.

**Risk:** LOW. Repair factory capacity first. Prototype migration/setup reuse or pure-case split independently; preserve historical files/scenarios/assertions/native transport effects.

**Affected frozen invariants:** Factory-only change; course/category unique-slug semantics and production seeder containment. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Focused new CourseCategoryFactory capacity test; CategorySeoArchitectureReliabilityTest; CheckpointSeederTest.

**Performance benchmark / non-performance equivalence gate:** Create100 then1000 categories in a disposable fixture; report setup time and uniqueness, no production performance assertion.

**Rollback strategy:** Revert factory-only commit; no schema or business-data rollback required.

**Selection condition:** Ready for separately authorized implementation.

### R-025 — Reduce repeated physical SQLite migration setup without losing real commit tests

**ID / type / category / priority / risk:** R-025 / TEST / Performance opportunities / R-P1 / HIGH.

**Files:** `tests/Feature/Ge0gG03ReconnectIntegrityTest.php:35,50,101; phpunit.xml`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** The physical SQLite reconnect class resets RefreshDatabaseState::$migrated and rebuilds a unique on-disk schema for each test so native commit/reconnect effects can be observed.

**Exact evidence:** Accepted current default JUnit:29 tests189.467339s,35.6% of532.337878s total. Source intentionally uses file SQLite/DatabaseTruncation and resets migrated state; these cases cannot be replaced by outer rollback transactions.

**Proposed change:** Prototype an immutable normally migrated empty SQLite template copied to a unique file per test, or a safe per-worker migration reuse with complete table/connection cleanup. Keep a separate full migration/rollback test gate and verify triggers/schema hash. Native MySQL owner/peer tests remain real. Discard optimization if isolation/random order fails.

**Expected benefit:** Reduce the largest measured suite setup cost while retaining physical durability evidence.

**Expected impact:** Target setup overhead within the189.47-second class; report actual before/after class time, not a promised35.6% total reduction. Each test retains independent real commit boundaries.

**Risk:** HIGH. Repair factory capacity first. Prototype migration/setup reuse or pure-case split independently; preserve historical files/scenarios/assertions/native transport effects.

**Affected frozen invariants:** G03/RV29/RV30 and source/frozen probe identities; owner/peer DB isolation and disconnect uncertainty. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Ge0gG03ReconnectIntegrityTest all 29 unchanged; Ge0r31–313; MigrationRollbackSafetyTest; full default plus one random order; native MySQL unchanged.

**Performance benchmark / non-performance equivalence gate:** At least two matched runs of the class using same machine/runtime, separating migration/copy/HTTP time; schema/trigger equality and zero cross-test leftovers.

**Rollback strategy:** Revert fixture setup only; restore per-test migration path immediately if any isolation/schema mismatch; never reduce test cases/assertions.

**Selection condition:** Ready for separately authorized implementation.

### R-026 — Separate pure queue classification fixtures from database integration cases

**ID / type / category / priority / risk:** R-026 / TEST / Performance opportunities / R-P2 / MEDIUM.

**Files:** `tests/Feature/QueueConnectionResolutionTest.php; tests/Feature/QueueConsumptionCoverageTest.php; tests/Feature/QueueEffectiveNameTest.php; tests/Feature/QueueFailoverSafetyTest.php; tests/Feature/QueueWorkerSafetyTest.php`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Many configuration/parser/falsey/cycle cases share RefreshDatabase and app boot with tests that genuinely require queue store/scheduler/native side effects.

**Exact evidence:** Source reviewed all five queue classes; lexical duplication includes configuration fixture arrays and setUp helpers. Pure resolveWorkerQueue uses Symfony ArgvInput; actual enqueue/worker/store cases need DB/native coverage. Timings are available in accepted JUnit class ledger.

**Proposed change:** Move only cases proved independent of DB to isolated unit/container fixtures with explicit config/manager reset and unchanged datasets/assertions. Keep actual connector resolution, cached implementation drift and readiness DB/scheduler/native cases as integration tests.

**Expected benefit:** Reduce unnecessary schema setup and clarify proof boundaries.

**Expected impact:** Same named input matrix/assertions with fewer migrated fixtures; no blanket test conversion or loss of native connector behavior.

**Risk:** MEDIUM. Repair factory capacity first. Prototype migration/setup reuse or pure-case split independently; preserve historical files/scenarios/assertions/native transport effects.

**Affected frozen invariants:** G09–G13 falsey/default/parser/drift and native queue evidence. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** All five Queue*Test classes; Phase9ProductionReadinessTest; default/random suite; unchanged native timeout/retry/concurrency verifiers.

**Performance benchmark / non-performance equivalence gate:** Compare per-class setup/database interaction counts and JUnit time before/after; real integration/native assertion counts cannot fall.

**Rollback strategy:** Restore original test locations/traits/fixtures; retain coverage mapping between old and new case names.

**Selection condition:** Ready for separately authorized implementation.

### R-027 — Share owned media/database fixture restoration, keep historical scenarios intact

**ID / type / category / priority / risk:** R-027 / CONSOLIDATE / Technical debt / R-P2 / HIGH.

**Files:** `tests/Feature/Ge0r21IntegrityCorrectionTest.php; tests/Feature/Ge0r22FinalIntegrityCorrectionTest.php; tests/Feature/Ge0r31TransactionBeginSafetyTest.php through Ge0r313FinalLocalCorrectionTest.php; tests/Feature/Admin/TestAssetSurvivalRegressionTest.php`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Historical upload matrices repeat temporary public-path swaps, DB configuration restoration, file creation and teardown protocols.

**Exact evidence:** Inventory has 222 repeated12-line blocks across production/views/tests; many test copies are safety harness mechanics, while scenarios differ materially in callbacks, raw transactions and root identity. Count alone is not duplication proof.

**Proposed change:** Extract only an owned fixture harness into existing Tests support structure after mapping each teardown obligation. Keep all historical test files/data providers/scenario names and assertions; add failure-during-setup and teardown restoration tests. Leave intentional semantic repetition visible.

**Expected benefit:** Reduce accidental test cleanup collisions and state leakage.

**Expected impact:** One tested resource ownership/restore protocol serves equivalent harnesses; historical matrix remains fully traceable with no removed cases.

**Risk:** HIGH. Repair factory capacity first. Prototype migration/setup reuse or pure-case split independently; preserve historical files/scenarios/assertions/native transport effects.

**Affected frozen invariants:** All G03/R3/R4/native/frozen matrices; protected business assets; test containment. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Affected Ge0r2/21/22/31–313 classes; TestAssetSurvivalRegressionTest; SeederContainmentTest; default/random runs.

**Performance benchmark / non-performance equivalence gate:** Compare full case/assertion inventory, files restored, DB aliases closed and residue hashes after success/setup failure/teardown failure; timings secondary.

**Rollback strategy:** Revert harness extraction and restore original teardown blocks together; retain all fixture data/evidence until containment verified.

**Selection condition:** Ready for separately authorized implementation.

## R9 — Useful final diagnostics / documentation / dependency cleanup

Prerequisites: R3/R4 final state vocabulary if changed; protected sensitive diagnostic examples; optional dependency consumer trace and explicit lock authorization.

Control boundary: Only useful logging/state contract docs; no mass renaming/style sweep or historical report rewrite. Optional binary cleanup is separately conditional.

Phase acceptance: Synthetic secret-message redaction, unchanged user/durable outcomes, docs linked to actual tests; locked platform/build gates for optional package change.

### R-006 — Redact raw transport/database text in fallback logs

**ID / type / category / priority / risk:** R-006 / SIMPLIFY / Technical debt / R-P2 / LOW.

**Files:** `app/Http/Controllers/Admin/StaffController.php:50; app/Providers/SettingsServiceProvider.php:82; app/Traits/InteractsWithAssets.php:227,377`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Several fallback warnings concatenate exception messages, whereas OTP/readiness already use restricted diagnostics. Driver/transport messages may contain endpoints or payload details.

**Exact evidence:** source-inventory.json lists25 logging/report sites; StaffController logs getMessage after successful account persistence, Settings provider logs getMessage, asset cleanup context includes message. No secret leak was reproduced and no P0 claim is made.

**Proposed change:** Use structured operation, exception class and safe state identifiers. Keep the original exception reporting policy only where configured handlers demonstrably redact sensitive context; never log OTP, mail credentials, submitted inquiry body or SQL bindings.

**Expected benefit:** Make operational failures observable without expanding secret exposure.

**Expected impact:** Three identified message-bearing boundaries use a tested safe diagnostic schema; persisted-success warnings and original exceptions retain their existing user semantics.

**Risk:** LOW. Only useful logging/state contract docs; no mass renaming/style sweep or historical report rewrite. Optional binary cleanup is separately conditional.

**Affected frozen invariants:** G07 no-store and OTP enumeration/TTL; durable lead/account success; ownership primary exception. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** StaffManagementTest; InquiryReliabilityTest; Ge0r11UploadCorrectionTest; Auth PasswordResetTest; redaction tests with synthetic credential-like exception messages.

**Performance benchmark / non-performance equivalence gate:** No speed target. Assert log payload fields and failure/success responses; retained cleanup failures remain diagnosable.

**Rollback strategy:** Revert logging changes only; do not change persistence, catch filters or response contracts.

**Selection condition:** Ready for separately authorized implementation.

### R-028 — Document the native proof boundaries next to the state they protect

**ID / type / category / priority / risk:** R-028 / DOCUMENT / Technical debt / R-P2 / LOW.

**Files:** `app/Support/UploadTransactionAttempt.php:212,325,443,503; app/Support/UploadTransactionMySqlPdo.php; app/Support/QueueConsumptionCoverage.php:13; app/Support/QueueConnectionResolution.php:13`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Large safety objects depend on subtle differences between framework level, native PDO root, generation, callback owner and diagnostic selection fields.

**Exact evidence:** Top20 structural ledger and accepted G03/RV29/RV30/G09–G13 failures show why simple transactionLevel/is_string/queue-empty checks are insufficient. Existing array-shape docs are useful but do not map every witness to invalidation event.

**Proposed change:** After any R3/R4 structural change, add concise PHPDoc state/invalidator tables and links to exact unchanged scenario tests. Clarify requested/command/manager selection and store proof versus running worker proof. Keep comments beside owners; avoid historical report rewrites or style-only renaming.

**Expected benefit:** Make future reviews less likely to remove a necessary safety distinction.

**Expected impact:** Each extracted state group has a documented witness source, invalidation event and covering test; no new runtime behavior.

**Risk:** LOW. Only useful logging/state contract docs; no mass renaming/style sweep or historical report rewrite. Optional binary cleanup is separately conditional.

**Affected frozen invariants:** All frozen queue/transaction/file invariants and no secret diagnostics. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Documentation-to-test-name consistency review; affected native matrix when code accompanies comments.

**Performance benchmark / non-performance equivalence gate:** No performance target; verify documented predicates against installed framework and unchanged tests.

**Rollback strategy:** Revert comments only if misleading; never rewrite prior evidence/report verdicts.

**Selection condition:** Ready for separately authorized implementation.

### R-031 — Revalidate obsolete optional build binary declarations separately

**ID / type / category / priority / risk:** R-031 / DEPENDENCY / Cleanup / R-P3 / LOW.

**Files:** `package.json:24; package-lock.json:441,1756`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** A direct optional @rollup/rollup-linux-x64-gnu4.9.5 declaration remains, while locked Vite8 uses rolldown1.0.3.

**Exact evidence:** Lock root explicitly requests the Rollup binary; Vite8 dependencies list Rolldown, not this direct Rollup binary. This audit did not remove/install any dependency or prove all Linux build tool consumers absent.

**Proposed change:** Trace the locked dependency graph and build config on an owned Linux runner. Remove the optional declaration only if no current tool consumes it and native Linux/Windows builds/platform gates remain equivalent. Requires separately authorized lock change; no framework/library upgrades bundled.

**Expected benefit:** Avoid carrying a demonstrably obsolete platform package.

**Expected impact:** One optional package removed only after platform proof; no runtime feature or version changes.

**Risk:** LOW. Only useful logging/state contract docs; no mass renaming/style sweep or historical report rewrite. Optional binary cleanup is separately conditional.

**Affected frozen invariants:** Platform/native production artifact compatibility and locks remain frozen until future authorized item. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Linux/Windows locked builds, composer platform checks, artifact source/build scanner.

**Performance benchmark / non-performance equivalence gate:** Graph consumer proof, installation/package byte difference and build equivalence; no request speed claim.

**Rollback strategy:** Restore manifest/lock pair and rebuild accepted assets.

**Selection condition:** Conditional dependency consumer proof and explicit authorization to change locks.

## R10 — Independent R acceptance

Prerequisites: All selected phases have targeted passes, exact source identity and before/after evidence; fresh independent reviewer not R implementer.

Control boundary: Final acceptance is a new R candidate; Q historical acceptance remains frozen. No production/V permission inferred from local passes.

Phase acceptance: Complete native/artifact/browser/security/default/random and benchmark acceptance with every red classified, no deleted probes/tests or reduced semantic coverage.

### R-ACC-01 — Independent acceptance of the implemented R candidate

**ID / type / category / priority / risk:** R-ACC-01 / TEST / Technical debt / R-P1 / HIGH.

**Files:** `All changed files; GE-0G/GE-0Q governing evidence and immutable probes; own future R acceptance evidence root`. Existing path/line references are frozen-candidate evidence; new index/catalogue/test support files are proposed only in the existing domain structure during future implementation.

**Current problem:** Cleanup across cache/queue/ownership/frontend/test fixtures can silently alter accepted behavior if acceptance uses only shallow unit tests.

**Exact evidence:** The frozen Q baseline has valid2104/20717 default and random suites,83/1118 MySQL, native queue/probe matrices, locked artifact/caches and source/asset/probe preservation. This audit changes none of those inputs.

**Proposed change:** Have a reviewer who did not implement R validate each phase and final exact HEAD/parent/locks/source/artifact, all affected frozen matrices and new benchmarks. Run minimum targeted tests per phase; final full default+one random order, native MySQL/PHP8.4/queue/timeouts/concurrency, browser/mobile/artifact/security/caches and backup/restore gates on owned fixtures.

**Expected benefit:** Make each claimed simplification/optimization independently reviewable.

**Expected impact:** No lost cases/assertions, byte/DB effects and external contracts; report measured before/after and all remaining uncertainties without fake production readiness.

**Risk:** HIGH. Final acceptance is a new R candidate; Q historical acceptance remains frozen. No production/V permission inferred from local passes.

**Affected frozen invariants:** Every G01–G13, R1–R4, G03/RV29/RV30/G07 and release/security/asset invariant. All original source/locks/protected assets/probes/evidence remain the immutable comparison baseline.

**Targeted tests:** Complete unchanged governing acceptance matrix plus new scoped regression/benchmark tests; no original probes edits.

**Performance benchmark / non-performance equivalence gate:** Matched current baseline methodology, raw artifact/query/FS/bundle/JUnit/native effect comparisons; production target remains independently unauthorized.

**Rollback strategy:** Revert failing phase or whole R branch to frozen parent; keep historical evidence and owned failing results; no cleanup of original roots.

**Selection condition:** Ready for separately authorized implementation.

## Controlled sequencing and stop rules

Recommended execution order: R1 proved small deletion; R2 copied data/immutable catalogue/key/CI ownership; R6 deadline/stat memoization; R5 category reuse and only proven native indexes; R7 editor split/deterministic scanner/approved derivatives; R8 factory capacity and isolated setup pilots; R9 restricted diagnostics/useful docs. R3 and R4 are separately staged HIGH-risk projects after safer gains, never folded into a cosmetic cleanup batch. R10 independently accepts the combined final candidate. This execution order changes no phase's risk or mandatory gates.

For each selected item, record original and changed commit IDs, source/lock/asset/probe identities, raw targeted test output, actual benchmark fixture/runtime/config/cardinality and exact query or native DB/file effects. Do not edit accepted probe programs to make a new behavior pass. If a test fails, classify source versus fixture failure and preserve its raw output; do not repeatedly rerun an application failure into green. If an extraction adds indirection without demonstrated duplication/state benefit, stop it and retain the accepted design.

No action list: broad repository/CRUD services, generic componentization/Livewire conversion, style-only signature/import/enum/rename sweeps, legacy URL/field/test renaming, unproved dead-relation/command deletion, blanket cache/guard/catch removal, transactionLevel-only/native witness replacement, cached deletion authority, speculative full-text/indexes, active compiled-CSS purge, original image deletion, dependency upgrades and historical evidence cleanup.

Rollback is always the smallest affected responsibility: restore its source/manifest/schema pair, use migration down only for newly added/dropped indexes, invalidate only affected current cache surfaces, retain all original asset bytes and replay the unchanged targeted/native gates. Never roll back a successful business transaction solely because post-commit cache/mail fails. No production rollback or data migration is performed by this task.

## Final acceptance evidence checklist

Identity/preservation: exact R candidate/parent and frozen ancestors; unchanged original asset/probe/evidence hashes; permitted dependency/lock changes independently scoped; source diff contains only selected approved items. Programmatic coverage mapping preserves2104 current tests/20717 assertion baseline semantics and all native83/1118 MySQL scenarios; new tests may increase counts, old scenarios cannot disappear without separately explicit approval.

Runtime/artifact: installed supported PHP8.4 native extensions/PCNTL, normal fresh migrations/schema/rollback, locked no-dev optimized autoload/platform requirements, config/route/view caches, deterministic artifact/source allowlist/public exclusions, extracted FPM health/auth/CSRF/no-store/security behavior. Existing owned backup/restore media/table integrity gate stays required; no production parity inferred.

Queue: unchanged requested/command/manager/CLI/falsey/runtime drift and ordered failover proof; actual native timeout/retry-after reservation/success/fail-once/permanent failure/two-worker effects/real ContactMail/scheduler rows and attempts. Logs/worker exits alone cannot certify side effects or production persistent workers.

Uploads: positive native rollback/root/PDO/generation/callback/manager/peer ownership; raw SQL/compound/trigger/EXPLAIN boundaries; all uncertainty retains protected/shared/foreign/sibling bytes; successful commit and cache failure preserve entity/media; exact frozen probes unchanged.

Performance/frontend/tests: compare the same canonical40/400 cold/warm queries/time/memory/HTML/FS/module metrics with declared fixture limitations; native EXPLAIN before indexes; browser desktop/mobile/hidden tab/editor/navigation/notice/SEO/CTA/image URLs and paired CSS/module manifest; matched JUnit/setup/case/assertion inventory and full default+one random-order run. Report actual gains and proof gaps, no guessed percentages or target load.

The independent final reviewer writes a new R acceptance report, keeps all failing/valid raw outputs with classification and confirms no push/merge/deployment/production access/migration occurred. Production/V remains separately unauthorized even when local R passes.

GE-0R BIG AUDIT COMPLETE — CONSOLIDATED CLEANUP/OPTIMIZATION PLAN READY FOR IMPLEMENTATION
