# GE Phase IV shared-hosting implementation F — Notices

20 October 2026, Asia/Katmandu. Local implementation only; independent acceptance is the next task.

Evidence **E** is `storage/app/phase-iv-f-20261020/`. Disposable runtime **B** is `/var/tmp/ge-phase-iv-f-20261020/`. Commands, exit codes, timings and JUnit counts are retained in each `*-result.json`; raw outputs/XML and unsuccessful first runs remain beside them. This report describes the final candidate, without independently accepting it.

## 1. Verified Git baseline

Initial HEAD exactly `4b1d5ed0e0316d7f82f11e1065a8bc5546117b76`, sole parent `184ab38c8ad7accaeb884a54a1d7c65a7fb59684`. Tracked/staged state was clean. Existing untracked reports, artwork and photographs were preserved. `ancestry.json` verifies accepted A/B/C, D/D-01/D-02 and E ancestry. Final E and D-02 independent PASS reports, accepted A/B correction/C reviews, OWN/REF closure, supported S2 isolation, roadmap and containment inputs govern this finite restoration. Frozen commits are not rewritten.

## 2. Notices functionality inventory

| Existing area | Audited behavior and disposition |
|---|---|
| Model/schema | Title/subtitle, badge, image/library path, CTA link/text, active/inactive, urgent, popup/bar/legacy standard, UTC start/expiry, dismissal version and trigger controls. Existing SEO fields are preserved. No associations. |
| Admin | Existing index/search by title or subtitle, newest order, 15-row pagination, create/edit/delete, quick toggle and authenticated homepage preview. Same routes, navigation, form layouts and deletion confirmation. |
| Publication | Active, start reached, expiry not passed (inclusive equality); urgent, scheduled-start and updated/id priority. One selected bar and one selected popup/standard. Future schedules can temporarily take priority then fall back. |
| Activation | Create-active, inactive-to-active and active surface change deactivate only currently live same-surface peers. Ordinary content edits preserve queued/live peers. Future/expired activation preserves current live peers. |
| Popup | Existing delay/scroll/immediate rules, exclusions, dismissal hours and version reset. Separate SiteSetting marketing popup remains independent. |
| Media | Existing single photograph/library selection, replacement and removal. No PDF, attachment collection, categories, pinning, manual ordering, Notice detail page or approval system exists; none is invented. |
| Contained/broken baseline | Ordinary writes intentionally 503 under release containment; quick toggle bypassed it; Notice lacked qualified owner/documents/receipts and stale-form rejection. |
| Maintenance | NoticeSeeder/LiveSiteSeeder retain original nonproduction-baseline safeguards/content. Mixed brand/public-settings normalizers are now contained before writes; dry-run remains available. Existing bounded recovery is extended. |
| Deferred | Branding/Media Vault and other modules retain their boundaries. New products, infrastructure, redesign and production activation remain outside this slice. |

Read-only Boost schema/data evidence records three workspace legacy notices: inactive Course Information Before Enrollment, active bar Ask About Current Batch Timings, and inactive standard Parent and Student Support Desk, all with original 6 September timestamps and public image paths. Workspace data was not migrated or edited.

## 3. Reproduced failures

`red-frozen` records the initial nine assertions/cases against frozen application behavior: four assertion failures and five missing-adapter/result errors. Missing APIs are restoration gaps, not nine separate bugs. `exact-final-tests-frozen-parent` runs three unchanged final tests against an exact Git archive of E: three failures prove contained creation, quick-toggle bypass and stale-edit loss. Final assertions remain unchanged.

`bar-and-command-red` proves the newly integrated held-image URL caused changing bar dismissal identities and that mixed brand normalization bypassed containment. `date-replay-red` proves original second precision was lost when replaying an old request after a later date edit. `rendered-images-red` additionally proves legacy path sanitization discarded valid held image URLs. Its final unchanged regression passes on public/admin/edit/preview consumers after adding a Notice-specific image URL adapter. These targeted failures precede their corrections. A Windows editing helper briefly altered template Unicode during integration; original non-ASCII Blade text was restored from exact Git inputs and checked. The original Windows attempt failed before PHPUnit bootstrap; `first-green` used stale source after the source-copy helper failed to read Git through WSL. Superseded full runs were stopped with partial output/empty JUnit retained; one lacked the existing JS tests' Node prerequisite. The final full fixture supplies the retained, hash-verified Node executable. These interrupted runs are not passed suites. Both tooling failures are retained separately.

## 4. Exact implementation scope

The independent `GOLDENEYE_PHASE_IV_NOTICES` opt-in defaults OFF. Notice-specific save/delete/toggle, `notice/v1` receipt scope, caller save/delete children, model/writer/uncertainty guards, image snapshot/collector adapters, request/form identity and revision, current public reading and bounded recovery extend existing services. One narrow migration adds owner incarnation/revision, document head and image admission columns/FKs to `notices`. No new table, service class, transaction manager, queue, dependency or frontend bundle is added.

## 5. CRUD and authorization

Actual HTTP tests verify Admin creation/edit/delete/toggle, replay/conflict, missing/stale edits, normal validation and identity fields. Existing CMSRequest forces Staff creation inactive; Staff cannot edit/toggle/delete. Anonymous mutation redirects to login. Image validation happens before staging. Managed paths are never placed into editable library-path inputs. Unsupported inherited bulk/numeric/recursive writers reject; changed persisted owner keys and saving confirmed deleted instances reject.

## 6. Publication and visibility

Existing rules in section 2 remain. Activation republishes each affected peer's immutable inactive document inside the same native root, then publishes the target. Start/expiry and original creation dates are retained. Staff-local input uses the existing Kathmandu/UTC converter; exact receipt replay uses its original accepted date precision. Public eligibility is checked again before issuing a held Notice snapshot. Inactive/future content can be previewed only with the established authenticated audience.

## 7. Homepage, announcements and popups

The existing global layout serves bars and notice popups; no new surface or automatic popup is introduced. Existing SiteSetting marketing-popup fallback, trigger, exclusion and dismissal code remains. A stable stored-content fingerprint protects bar dismissal when held image URLs change per request. Popup dismissal retains its explicit display version. Existing preview uses noindex/nofollow/noarchive. Kernel/rendered-HTML tests are not represented as interactive browser/visual qualification.

## 8. Media handling

Notice images use existing private immutable bytes, staged reservations/admissions, document manifests, held URLs and reference retirement. Notice heads participate in both document and asset collection checks. Replacement/deletion never compensates by deleting physical bytes. Tests cover serving an old hold after removal/deletion, shared Notice/Course asset protection, authenticated audience boundaries through the shared serving route, replacement races and deferred orphan collection. Legacy public paths/artwork remain untouched.

## 9. Native transactions and receipts

MariaDB/InnoDB, qualified READ COMMITTED, the existing sealed PDO owner/observer, S2 boundary, actor/action/payload identity, receipt replay/conflict, caller-owned child savepoints and uncertain-commit reconciliation are retained. Finite source-contract additions name only the new capabilities and retain every forbidden-callback/reconnect assertion.

A reserved `notice/publication/v1` row in the existing `cms_mutations` table serializes Notice publication, including concurrent creates with no existing Notices. It is fixed internal lock metadata (system actor, completed empty result, cache_pending=0), separate from business receipt identity. Its insert/upsert lock lives in the same transaction/savepoint and rolls back with it. It creates no business notice, external lock, server setting or service. All Notice writers acquire it before Notice row locks; peer documents and target share atomic disposition. The narrower ordinary-business receipt remains the success/replay authority.

## 10. Cache and public synchronization

Committed Notice receipts retain durable bounded cache work for existing CourseCacheInvalidation. Failure reports pending work; current Notice readers bypass stale portable shared arrays while the opt-in is enabled. `courses:recover --limit` and its existing cron condition admit the Notice scope. No Redis, Supervisor or permanent worker is required. Cache failure/recovery and next-request current content/deletion are tested.

## 11. Concurrency and failures

Independent PHP client processes use separate MariaDB sessions and observe actual waiting statements through unprivileged SHOW FULL PROCESSLIST. Tests cover simultaneous edits, stale edit versus edit, edit versus delete, current status toggle, empty-set simultaneous activation for bar/popup, image snapshot versus replacement with commit/rollback, and cleanup during pending work. Caller rollback and failed-child continuation preserve parent state.

Fault controls cover handshake/begin/early SQL/late SQL/rollback, delivered/lost/delayed commit, observer connection/read failures, exact first exception, unrelated caller roots and immutable bytes. Matching committed receipts reconcile uncertainty; absence remains unresolved. No test success is inferred from an uncertain acknowledgement. The final native ledger contains 25 green lanes, 599 executions and 596 unique passed test identities, including the source-contract lane; this is distinct from the full application suite.

## 12. Migration and engine qualification

The additive migration preserves legacy rows/metadata/dates/paths. Both Laravel mysql and mariadb driver names execute against real MariaDB. InnoDB admission, MyISAM rejection before authority DDL, late-failure atomic rollback and authority rollback/reapply run in disposable databases. The established latin1 fixture is used only for legacy MyISAM index width; normal operation uses utf8mb4. No production/workspace migration ran.

## 13. Frozen Slice A–E regressions

Course/FAQ, Blog, Category, Teacher including D-01/D-02 reconciliation, Testimonial, shared media, S2 faults and maintained G03/RV29/RV30/RV17 outcomes are retained. Five existing fixture files require only Notice migration-history/dependency setup updates: rollback distance increases by one, and Blog foundation teardown first removes Notice admission FKs. Those migration fixtures retain their original behavior/data assertions; original unsuccessful runs remain. The completed first qualified full run had exactly one failure: HostingerSupportedOperationsTest still required the disabled Notice toggle bypass (302/active). The current explicit containment requirement closes that bypass, so only its Notice expectations are strengthened to 503/inactive; existing Course toggle/media assertions and the test identity remain unchanged. The entire eight-case file then passes. This is a disclosed safety-contract correction, not removal or relaxation of a regression. `fixture-delta.json` identifies the exact setup changes. No historical test is removed or weakened. The first complete qualified run remains preserved as 2,560 passed, 331 skipped, one failure and zero errors; the fresh complete repeat is separately identified below.

## 14. Full suite and native execution ledger

Complete application: **2,561 passed; 331 skipped; zero failures/errors** (2,892 cases; 25,220 assertions). E baseline was 2,541 passed/295 skipped: exactly +20 passing Notice functional cases and +36 native-only skipped identities. Existing case identities are retained.

| Lane | Cases | Result |
|---|---:|---|
| regression-command-final | 29 | PASS |
| regression-teacher-native | 15 | PASS |
| regression-teacher-engines | 4 | PASS |
| regression-teacher-faults | 17 | PASS |
| regression-course-profile | 7 | PASS |
| regression-course-faults | 16 | PASS |
| regression-blog-business-concurrency | 125 | PASS |
| regression-blog-faults | 17 | PASS |
| regression-category-engines | 4 | PASS |
| regression-category-faults | 17 | PASS |
| regression-course-http-media | 30 | PASS |
| regression-historical-source-contract | 37 | PASS |
| regression-testimonial-functional | 55 | PASS |
| regression-testimonial-native | 15 | PASS |
| regression-testimonial-engines | 4 | PASS |
| teacher-functional-final | 55 | PASS |
| course-faq-final | 8 | PASS |
| category-functional-final | 47 | PASS |
| course-engines-final | 4 | PASS |
| blog-engines-final | 4 | PASS |
| testimonial-faults-qualified-final | 17 | PASS |
| notice-final-all | 38 | PASS |
| notice-engines-qualified-final | 4 | PASS |
| notice-faults-qualified-final | 17 | PASS |
| category-native-final | 13 | PASS |

Exact commands/exits/timings are in each named result JSON. `final-native-ledger.json` records the deduplicated native ledger, distinct from portable full-suite results. Original unsuccessful/interrupted logs remain; only complete green lanes above form final qualification.

## 15. Skips and unqualified requirements

All 295 baseline skip identities are retained, with zero removed skips. The 36 added skips are exactly SharedHostingNoticeNativeTest (19) and SharedHostingNoticeNativeFaultTest (17); all 36 pass in separate MariaDB lanes. **234 of 331 full-suite skips have exact successful native identity matches; 97 remain unqualified.** `final-suite-skip-ledger.json` contains every added/removed/unqualified identity and class-by-class counts; no skipped case is represented as a portable pass.

The final standalone 13-case Category native run closes a ledger omission from the earlier mixed Category group, whose separate restoration fixture failed. Its first container restart lacked retained read-only image mounts; that setup failure is separate from PHPUnit and was corrected before the standalone pass.

The original 97 runtime/queue/Hostinger cases unqualified in E remain separately unqualified. Maintained replacement historical-outcome tests do not certify those original runtime prerequisites. Real Hostinger web/CLI/filesystem/session/private-serving/cron/storage-durability, content provenance, backup/restore, migration and cutover remain separate release gates.

## 16. Architecture and complexity

This is a finite Notice adapter within accepted ownership/media/cache services. PFS-OFF MariaDB and an unprivileged database-scoped application account qualify new native/fault cases and demonstrate PFS-table access denial. Some unchanged frozen cases use their separate PFS-ON fixture without application PFS privileges. Executed PHP is Linux 8.4.26/mysqlnd 8.4 with MariaDB 11.8.9; Windows PHP 8.4.20 supplies separate syntax/CLI checks. Installed package/lock parity covers all 122 packages. Local WSL/root/container provisioning is disposable qualification infrastructure, not a hosting requirement. No cross-module product or approval system is introduced.

## 17. Composer security gate

`composer validate --strict --no-interaction` exits 0. Initial restricted locked audit fails DNS/getaddrinfo and is retained. The network-enabled locked audit completes with exit 1 and exactly the existing Symfony advisories: http-foundation CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4 and yaml CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z. JSON severity is null; none is invented. This is an unresolved pre-production security gate, independent of local slice qualification. Dependencies and lockfiles remain unchanged.

## 18. Historical preservation and tooling

`preservation-final.json` checks 1,241 original bounded baseline paths with zero missing/unexpected changes; only the declared source/test edits differ. All 43 historical Expected artwork/probe hashes match, and `.env` matches the prior frozen SHA-256. All 684 final runtime input paths match the final workspace manifest. The final full JUnit is exported before temporary runtime storage is stopped. No claim is made to hash every ignored historical/vendor tree. Cleanup/dumps/source parity are separately recorded in E. `cleanup.json` records two synthetic database dumps and all ten task containers stopped; `cleanup-supplement.json` records both restarted Category qualification containers stopped, no remaining running containers, and the task daemon exited. No retained source, dump, image store or historical evidence was deleted.

The Laravel best-practices skill and its explicitly required read-only rule-reader delegation were applied. Boost SearchDocs was invoked before code changes; its network failure is retained. Official Laravel 13 [database](https://laravel.com/docs/13.x/database) and [validation](https://laravel.com/docs/13.x/validation) documentation was consulted as fallback. Boost DatabaseSchema was used before authority changes and DatabaseQuery only for read-only local inventory. No Tinker/verification model creation occurred.

Windows dirty Pint was attempted and failed its writability check; explicit changed-path Pint ran successfully in a disposable Linux copy and formatted bytes were returned. Subsequent tests execute those bytes. Syntax/whitespace/vendor-lock/source parity evidence is retained. Original reports, failed probes and 43 protected Expected hashes remain intact. No unrelated report/artwork is staged or committed.

## 19. Exact implementation commit and parent

Implementation commit: `2677768243f4834f623509213053b7ef32d8c0b7`. Exact sole parent: `4b1d5ed0e0316d7f82f11e1065a8bc5546117b76`. Local branch: `codex/phase-iv-notices-native-ownership`. The commit contains only the 30 validated implementation/test paths listed in E/`candidate-paths.json`; no unrelated untracked report/artwork is included. This report is saved in a subsequent report-only local checkpoint, without changing implementation bytes.

## 20. Final verdict and next action

PHASE IV SHARED-HOSTING IMPLEMENTATION SLICE F COMPLETE — NOTICES READY FOR FRESH INDEPENDENT REVIEW

Stop after the local implementation commit and this report. Request a fresh independent review; this implementation does not independently accept itself. Keep all six feature opt-ins OFF and global release containment ON. No push, merge, deployment, production migration/data change, feature activation or security-dependency update occurred.
