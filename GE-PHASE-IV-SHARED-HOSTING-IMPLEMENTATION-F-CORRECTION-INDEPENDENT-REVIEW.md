# Phase IV Slice F correction — fresh independent review

Completed 23 October 2026, Asia/Katmandu. **Review result: F-01 is corrected; a confirmed P2 publication-timing defect remains in F-02. Notices cannot be frozen.** This is a read-only local review; no application correction was made.

Evidence **E** is `storage/app/phase-iv-f-correction-independent-review-20261021/`. Disposable runtime **B** is `/var/tmp/ge-phase-iv-f-correction-independent-review-20261021/`. Qualification runs preceded the task pause; exact UTC times remain in the evidence, including the 20 October UTC contention schedules (21 October locally). The report completion date and preserved directory label do not represent new qualification executions on 23 October. Exact commands, selected environment, exit codes, raw logs/XML, source versions and observations remain in E.

## 1. Exact Git candidate and parent

Independently checked HEAD is **`f6df03816e5240cfebd8e7d769e6bfa5786f86f7`**, with exactly one parent, **`5f99d268b0b4fe38953a532fb933fba37c1e4915`**. Original Slice F is `2677768243f4834f623509213053b7ef32d8c0b7`; accepted Slice E is `4b1d5ed0e0316d7f82f11e1065a8bc5546117b76`. The parent is the unchanged original implementation plus its report checkpoint. Frozen A/B/C/D/D-02/E ancestry remains intact. Tracked and staged differences are empty. The correction contains exactly the five paths in section 3.

The disposable parent application's application code uses the exact uncorrected parent. Its fixture also contains the three candidate-only test/helper files copied by common source setup; those files were not executed on the parent. Parent sensitivity commands run only preserved or independently authored probes under ignored storage. This overlay is disclosed rather than describing every file in that fixture as a pristine parent archive.

## 2. Reviewer independence and source preservation

This reviewer is a fresh agent context that did not implement the correction. The coordinating agent implemented it and supplied fresh disposable infrastructure, maintained-suite execution, static checks and cleanup. This reviewer independently read the source, authored additional probes, directly executed the parent/candidate challenges, inspected SQL and rows, independently parsed individual raw JUnit identities, and owns the findings and verdict. This is agent-context independence, not an external human audit or an assertion that the implementer was absent from infrastructure coordination.

The full F implementation, original independent review, correction report and final E independent review were read as history and claims. Relevant OWN/REF closure, accepted S2 isolation, A/B correction reviews, C review and D/D-01/D-02 reviews govern the frozen obligations. The Laravel best-practices skill and relevant security, caching, testing, error-handling and Blade rules were applied through this delegated review. No application code change was made; no pre-change documentation search is represented as having occurred. Existing installed source and accepted contracts govern this assessment.

All new probes are confined to ignored E and disposable B. Historical failed probes, original reports, application/tests, images, dependency files and `.env` were preserved. The original independent FAIL report is unchanged; this new report does not rewrite it.

## 3. Complete five-path correction diff

The literal complete diff is retained as E/`five-path.diff`: **456 additions and three deletions**. All five paths were inspected; only two are existing application paths, totaling four additions/three deletions.

| Path | Complete change assessment |
|---|---|
| `app/Services/CourseMutation.php` | Adds one UTC publication-decision sample after the gate and target/media lock reads; substitutes it for `$now` in target eligibility and both peer-date bindings. Metadata/receipt `$now` is unchanged. **The subsequent peer locking query can still wait after this new sample; section 18 proves the remaining defect.** |
| `resources/views/admin/notices/edit.blade.php` | Adds `?? ''` only to the raw-image argument of `PublicAsset::isManagedPath()`. Existing old-input fallback, managed-path exclusion, escaping and markup remain. |
| `tests/Feature/SharedHostingNoticeCorrectionNativeTest.php` | Adds 265 lines/17 native-only cases: six gate-wait schedules, one target-row wait, ten fixed-clock boundary controls, with row/receipt/public checks. It does not challenge a later peer-row wait. |
| `tests/Feature/SharedHostingNoticeCorrectionTest.php` | Adds 147 lines/11 editor cases: five image states × feature ON/OFF and old-input escaping. |
| `tests/phase_iv_notice_correction_peer.php` | Adds 40 lines for isolated PHP processes and a test-process-only namespaced clock control. No production clock abstraction or endpoint is added. |

No dependency, migration, service class, framework, retry policy, feature default or frozen module implementation changes. The global string-only `PublicAsset` contract is unmodified.

## 4. Original F-01 parent failure and candidate result

The original `IndependentNoticeBoundaryTest.v2.php` assertions were rerun unchanged. `original-null-parent` has **two failures/10 assertions**, both the original nullable-image TypeError/HTTP 500: newly created managed text-only Notice with feature ON and legacy NULL image with feature OFF. `original-null-candidate` has **two passes/10 assertions** using identical source hashes.

The preserved original probe contains two cases, not four. The independently authored final matrix supplies all four requested combinations: created NULL and legacy NULL, each with feature OFF/ON. `new-editor-parent-v4` has **four TypeError failures/20 assertions**. The exact same final probe bytes pass those four cases within `new-editor-candidate-v4`. All copied sources and hashes remain under E/`independent-executions/` and the `*-probe-source.json` manifests.

The candidate returns HTTP 200 with one empty library-path input, a usable existing edit form, and no TypeError for valid absent images. Managed values remain absent from editable legacy-path inputs.

## 5. Independent null-image editor matrix

`FreshNoticeEditorTest.php` independently exercises **14 passing cases/225 assertions**, separate from the implementer's maintained 11 cases. Each state runs with feature OFF and ON:

| Image/input state | Observed result |
|---|---|
| Newly created without image; legacy NULL | HTTP 200, empty library input and established fallback preview. |
| Image explicitly removed after upload | Stored image NULL; subsequent editor renders normally. |
| Valid legacy public path | Exact `site/img/carousel-1.png` remains editable and previewable. |
| Managed private image | Editable legacy input stays empty; ON preview uses held media; OFF preserves its existing fallback. |
| Original submitted input over NULL | Original input survives escaped, without eager nullable fallback failure. |
| Unsafe stored legacy path | Input is escaped; no injected image element with attacker source appears; preview remains safe fallback. |

Every edit GET compares complete Notice rows, business/internal mutation receipts, immutable documents, document admissions, media assets, asset admissions and references before/after: unchanged. Existing read holds may be issued. Inactive managed media still refuses a public snapshot while authenticated preview receives `AuthenticatedPreview` authority. The form retains its CSRF token and PUT method.

Three first editor runs failed reviewer DOM observations: the existing preview legitimately has a fallback `onerror`, and both the editor and Media Vault use multipart forms/CSRF. The final oracle targets injected source and the exact Notice form action. No escaping, business-state or preview-authority assertion was relaxed. Original v1/v2/v3 sources, logs/XML and all unsuccessful outputs remain preserved. The first publication probe also used a helper name colliding with PHPUnit's final `result()`; that pre-test fatal is retained, and only the reviewer helper name changed. Two shell filter quoting errors and the preservation path-separator fixture error are separately retained; none is represented as a product failure or passing test.

## 6. Original F-02 parent failure and candidate result

The unchanged positive acceptance oracle is `IndependentNoticeChallengeTest.v1.php`, not the later historical witness asserting the broken result. `original-expiry-parent-1` and `-2` each fail **one case/eight assertions**. B waits on the publication gate, expires, then commits active/expired while A becomes inactive and eligible selection is empty. `original-expiry-candidate-1` and `-2` each pass the same case/eight assertions; A remains active and eligible.

| Original gate-expiry schedule, UTC 20 October | Parent | Candidate |
|---|---|---|
| First expiry / release | 23:48:00 / 23:48:01 | 23:48:01 / 23:48:02 |
| Second expiry / release | 23:48:15 / 23:48:16 | 23:48:15 / 23:48:16 |
| Final A / eligible bar | Inactive / none, both runs | Active / current live bar, both runs |

Actual gate upsert SQL, separate session identities, worker commands/results, UTC boundaries, final rows and receipts are retained in each execution's `observations/`. The new stronger gate-expiry challenges also compare A's complete row/head/revision, target document/receipt metadata and rendered homepage. Those pass. Thus the originally reproduced gate wait is corrected, but it does not close the later peer-row wait established in section 18.

## 7. Independent publication contention challenges

`new-publication-candidate-v2` passes **13 cases/368 assertions**: eleven actual overlapping-process schedules and two deterministic equality controls. Real waits must be observed in the same independent MariaDB session twice, 150 ms apart, while the worker remains running. These are not sequential substitutions or mocked PDO calls.

| New independent challenge | Fresh candidate result |
|---|---|
| Expiry during gate wait, two schedules | Current live peer row/head/revision unchanged; A remains on homepage. |
| Scheduled start reached during gate wait | Target publishes and displaces eligible same-surface peer. |
| Target still future after gate | Existing peer preserved and displayed. |
| Target still eligible after gate | Target publishes with coherent document/receipt/public state. |
| Expiry during target-row wait after gate | Existing peer preserved. |
| Peer expires during gate contention | Expired peer row/head remains unchanged; eligible new target displays. |
| Competing bar/bar and popup/standard | Serial same-surface winner; current eligible rows/documents agree. |
| Bar versus popup and bar versus standard | Both independent surfaces remain eligible. |
| Exact start and expiry equality | Both inclusive; distinct metadata and decision clocks preserved. |
| **Additional expiry during peer-row wait** | **Fails twice unchanged on candidate; same counterexample also fails on parent.** |

For real timing cases, public HTTP rendering, actual rows, immutable payload hashes/head/revision, business actor/action/receipt and cache-pending state are asserted. Deterministic equality controls use a namespaced function only in the isolated worker and Carbon for the public eligibility query; they are not claimed as contention or fixed-clock managed-media/homepage proof. Real contention cases use the system clock with no fixed override.

The five positive reviewer groups contain **50 distinct passing identities/900 assertions**: 27 new independent cases and the 23 preserved reviewer cases. The remaining peer-row defect is one additional failing identity, executed twice on the candidate, **26 assertions each**. Repeats do not create additional unique cases or defects.

## 8. Time-of-decision and metadata separation

Source ordering is explicit: mutation `$now` is captured in `CourseMutation.php:367`; the business receipt is claimed; `writeNotice()` acquires `notice/publication/v1` at lines 691–694; target and optional media rows are locked/read; line 760 samples `$publicationDecisionTime`; line 763 then executes the peer `SELECT ... FOR UPDATE`.

Target and peer predicates use one consistent sample. That sample is fresh after the gate/target waits, **but before a potentially blocking peer-row wait**. This distinction is the remaining F-02 gap, not evidence that all publication waits are covered.

Original `$now` still supplies creation/update metadata, recursively republished peers, immutable-document content and business receipt completion. The new sample does not enter payload identity. Fresh real waits preserve pre-wait metadata seconds; the exact controls use `2030-05-09 10:10:00` metadata and `10:11:12` decision without drift. There is no unconditional replacement of mutation timestamps.

## 9. Inclusive start/expiry boundaries

The target retains `starts_at <= decision` and `expires_at >= decision`; peers use the same inclusive SQL bindings. Independent equality controls and all ten maintained exact UTC controls pass. Existing UTC/Kathmandu conversion, urgent/scheduled priority, future exclusion, expired exclusion and scheduled fallback pass in preserved and maintained cases.

An expired requested-active target may retain active status under existing semantics; it must preserve an otherwise-live peer when ineligible after the relevant publication waits. The new defect concerns that lost live peer, not the mere presence of an active-but-expired row or an invented scheduling requirement.

## 10. Publication gate and lock ordering

The fixed identity remains scope `notice/publication/v1`, UUID `00000000-0000-4000-8000-000000000001`, system actor, empty completed result and `cache_pending=0`. Scope separates it from ordinary `notice/v1` business receipts even when UUIDs match. The preserved collision control passes, and the internal gate does not become pending cache work.

The gate is acquired inside the native root/caller child savepoint before Notice row locks. No second incompatible lock, cache lease or outside transaction was introduced. Concurrent empty-set publication serializes, root rollback removes provisional work, and late target-document failure rolls back peer/target documents and business receipt together. However, an enrolled caller can already hold a Notice row before another writer takes the gate; the gate does not eliminate that later row-lock wait. Section 18 proves its consequence.

## 11. Caller, savepoint, receipt and fault behavior

Receipt scope/UUID/actor/action/payload binding, exact accepted replay and conflict rejection remain unchanged. Preserved HTTP replay after a later schedule edit retains the original accepted receipt/date precision while leaving the later row intact. Completed replay bypasses `writeNotice()`; it does not recalculate publication or rewrite timestamps. Current documents and receipt results agree in successful new challenges.

Caller children remain provisional until caller disposition. Late child failure, parent preservation, sibling continuation and root rollback pass. Fresh preserved timeout evidence records **1205** with no partial business success. Fresh deadlock evidence records primary **1213**, caller `Attention`, and diagnostic missing-savepoint **1305**; only the survivor commits. Exact primary exception and native transport/finalizer controls pass in the fresh fault lanes. No automatic unbounded retry, blind reconnect, rollback after attempted commit or hidden success is introduced.

Cache pending remains durable; recovery acknowledges completed cache work only. Matching receipt reconciliation after ambiguous acknowledgement and unresolved absence behavior pass. The remaining publication defect commits a coherent but wrong business decision; it is not torn SQL, receipt corruption or false rollback handling.

## 12. Notice, media and frontend regressions

The three preserved reviewer groups freshly pass **23 distinct cases/307 assertions**: 11 concurrency/ownership (127), nine HTTP/media/popup/maintenance (144), and three deadlock/image-race controls (36). Their source is unchanged. The original positive v1 expiry case is used in the full concurrency group; the later broken-result witness is selected only for its separate positive deadlock/image methods.

Admin CRUD, Staff inactive creation and edit/toggle/delete denial, guest restrictions, validation/stale forms, search/pagination, active/inactive, public priority/schedules, bar/popup-standard grouping, SiteSetting marketing-popup independence, dismissal fingerprint/version reset and immediate/delay/scroll controls remain covered. Preview, legacy images, managed upload/replacement/removal, authenticated/public held serving, old exact bytes, reference retirement, pending-cache recovery and mixed-maintenance containment pass. Real replacement/snapshot commit/rollback waits preserve the selected exact bytes and prior holds.

These are HTTP-kernel/rendered-HTML, database, native-process and existing JavaScript tests with the verified Node prerequisite. No interactive visual browser or production content/provenance qualification is claimed. No new scheduling, attachment or approval feature was required.

## 13. Frozen Slice A–E regressions

All 25 inherited qualification lanes pass freshly, covering Course/FAQ, Blog, Category, Teacher including D-01/D-02 social reconciliation, Testimonial, shared media/collectors, native owners/callers, receipts/faults and finite source contracts. The historical/source lane retains 34 managed-owner G03/RV29/RV30/RV17 outcome cases plus three source-contract cases. Frozen module implementation and accepted tests were not edited by the reviewer or this correction.

No A–E regression is established. Replacement historical outcome passes do not qualify the original dedicated runtime/queue/target classes skipped below. Green frozen/full suites also do not erase the independently failing Notice publication challenge.

## 14. Fresh full-suite and native execution ledger

This reviewer independently parsed individual `<testcase>` nodes by class and complete dataset name using E/`reviewer_recount.py`. Fresh complete suite `fresh-full`: **2,920 unique identities; 2,572 passed; 348 skipped; 25,323 assertions; zero failures/errors; exit 0; 694.04 seconds**. It is a fresh execution, not copied correction-handoff XML. SHA-256 is `a005350ac568180300ae55feb66ec64273ce335ee14d5b200a91bd858c91c9dc`.

| Fresh maintained qualification lane | Cases, all passed | Assertions | Exit |
|---|---:|---:|---:|
| `fresh-regression-command-final` | 29 | 566 | 0 |
| `fresh-regression-teacher-native` | 15 | 134 | 0 |
| `fresh-regression-teacher-engines` | 4 | 36 | 0 |
| `fresh-regression-teacher-faults` | 17 | 614 | 0 |
| `fresh-regression-course-profile` | 7 | 53 | 0 |
| `fresh-regression-course-faults` | 16 | 612 | 0 |
| `fresh-regression-blog-business-concurrency` | 125 | 1001 | 0 |
| `fresh-regression-blog-faults` | 17 | 614 | 0 |
| `fresh-regression-category-engines` | 4 | 36 | 0 |
| `fresh-regression-category-faults` | 17 | 614 | 0 |
| `fresh-regression-course-http-media` | 30 | 313 | 0 |
| `fresh-regression-historical-source-contract` | 37 | 741 | 0 |
| `fresh-regression-testimonial-functional` | 55 | 449 | 0 |
| `fresh-regression-testimonial-native` | 15 | 131 | 0 |
| `fresh-regression-testimonial-engines` | 4 | 36 | 0 |
| `fresh-teacher-functional-final` | 55 | 516 | 0 |
| `fresh-course-faq-final` | 8 | 67 | 0 |
| `fresh-category-functional-final` | 47 | 420 | 0 |
| `fresh-course-engines-final` | 4 | 38 | 0 |
| `fresh-blog-engines-final` | 4 | 32 | 0 |
| `fresh-testimonial-faults-qualified-final` | 17 | 614 | 0 |
| `fresh-notice-final-all` | 38 | 599 | 0 |
| `fresh-notice-engines-qualified-final` | 4 | 36 | 0 |
| `fresh-notice-faults-qualified-final` | 17 | 614 | 0 |
| `fresh-category-native-final` | 13 | 108 | 0 |
| `fresh-correction-publication` | 17 | 261 | 0 |
| `fresh-correction-editor-native` | 11 | 122 | 0 |

The 27 lanes contain **627 executions and 624 unique successful identities**. Overlapping groups are not added to the full-suite total. Reviewer-positive groups, parent failures, candidate counterexample repeats and fixture failures are separately identified in `independent-probes-complete.json`; the reviewer total is not added as application-suite identities. Every label retains exact command arrays, selected environment, exit, timing, raw `.log` and `.xml`. First unsuccessful runs remain available.

Runtime evidence identifies PHP/mysqlnd 8.4.26, PHPUnit 12.5.19, MariaDB 11.8.9 and verified Node 22.14.0. Full uses the isolated SQLite compatibility fixture and process-local containment=false; native uses owned `phase_iv_a` databases, unprivileged database-scoped accounts, UTC/READ COMMITTED and `zend.exception_ignore_args=1`. Notice/probe lanes use PFS OFF; some frozen controls use a separate PFS-ON fixture without application PFS access. Engine probes alone use their established Latin1 MyISAM fixture. Both Laravel driver names on MariaDB do not certify a separate MySQL server.

## 15. Skips and remaining qualification limits

Raw baseline comparison shows **28 added identities, zero removed**, including 11 editor passes and exactly **17 additional native-only Notice correction skips**. All previous 331 skips remain; none was removed. All 17 belong to `SharedHostingNoticeCorrectionNativeTest` and have exact fresh MariaDB pass matches. **251 of 348 skips** match fresh successful native identities; **97** original runtime/queue/target cases remain unqualified:

| Original unqualified class | Cases |
|---|---:|
| `CourseSelectiveContainmentTest` | 4 |
| `Ge0gG03ReconnectIntegrityTest` | 1 |
| `Ge0gMySqlApplicationTest` | 32 |
| `Ge0gMySqlSlugCollationTest` | 5 |
| `Ge0gNativeRuntimeTest` | 13 |
| `Ge0gRuntimePreflightTest` | 4 |
| `Ge0rR3DatabaseEngineQualificationTest` | 4 |
| `Ge0rR3DeliveryEvidenceTest` | 3 |
| `Ge0rR3QueueTopologyTest` | 4 |
| `HostingerNativeContainmentTest` | 3 |
| `QueueConnectionResolutionTest` | 6 |
| `QueueConsumptionCoverageTest` | 11 |
| `QueueEffectiveNameTest` | 6 |
| `QueueFailoverSafetyTest` | 1 |

Exact identities and all added/removed/matched skip sets are preserved in `reviewer-independent-recount.json`. No skipped case is called a portable pass, and no sum of overlapping lanes is presented as unique coverage.

## 16. Composer advisories and Hostinger release gates

Fresh `composer validate --strict --no-interaction` exits **0**. Restricted `composer audit --locked --format=json --no-interaction` exits **100** with a network/DNS retrieval failure; it is not a clean audit. The separately completed network-enabled locked audit exits **1**, reporting exactly the existing Symfony HTTP Foundation **CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4** and Symfony YAML **CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z** advisories. Raw JSON supplies null severity; none is invented. Dependencies/locks were not changed. These remain separate pre-production security gates.

All six persisted feature opt-ins are OFF and `GOLDENEYE_RELEASE_CONTAINMENT=true`. Actual Hostinger web/CLI/PDO/filesystem/private-serving/cron/storage durability, backup/restore, real content verification, legacy-data provenance, migration and cutover remain separate. This review authorizes no production action, activation, dependency remediation, Branding, Media Vault or mixed-maintenance migration.

## 17. Exact source/historical preservation and cleanup

The reviewer independently rehashed **5,299 baseline entries representing 4,816 distinct resolved files**, with zero missing/changed files, and all **43 original Expected artwork/probe hashes**, with zero mismatches. Exact five candidate blobs match workspace bytes. `.env` remains SHA-256 `6df6ba5b8d50124e9ec2de0167037d5152b8114d4e32f436def0f1cb82cdc47f`; tracked/staged diffs are empty and HEAD unchanged (`reviewer-preservation-independent.json`). The first reviewer rehash misread historical backslash-relative paths on Linux; its original result is retained separately, and normalization changes only reviewer path resolution.

Syntax passes all five changed PHP/Blade paths. Pint on four non-Blade PHP copies exits 0 with no byte differences; no formatter touched candidate source. Git whitespace passes. All 122 installed package version/source/dist records match the unchanged lock. The preservation inventory is bounded, not an assertion about every ignored/vendor/runtime file. Original F candidate/FAIL report, first red probes/results, frozen tests, artwork, photographs and manifests remain intact.

Cleanup was interrupted by the task pause and WSL restart. The original daemon and both fault proxies had already disappeared when the review resumed; the disposable MariaDB data had used tmpfs. **No final whole-database dumps were created, and those live tmpfs databases were no longer available.** This limitation is explicit: no replacement database or invented dump is claimed. All raw full/native/reviewer JUnit, exact commands, failure logs and exported per-case SQL/session/UTC/row/document/receipt/public observations already existed before that interruption and remain available, including both decisive candidate failures.

Post-pause recovery started an inspection-only daemon without restarting database containers or tests. E/`cleanup.json` verifies all ten identified review containers are stopped, both original proxies are absent, no remaining running containers, and parity for all 743 declared source/document inputs in each of four application copies with zero mismatches (the parent uses its expected original application blobs). Persisted proxy logs were exported; the recorded full-suite XML SHA-256 is for the already-exported raw XML in E. No second comparison with a live runtime copy was possible after the restart because that tmpfs copy was lost. E/`cleanup-exit-confirmation.json` verifies the inspection daemon exited, its process and the original proxy identities are absent, and Docker is inactive. Source copies, exported observations/media and historical evidence were retained. This is interruption recovery and verified final inactivity, not a claim of a controlled shutdown or complete database export before the restart.

Only this requested report and ignored review evidence were created. No commit, push, merge, deployment, production migration/data change, feature activation or dependency update occurred.

## 18. Confirmed new P0/P1/P2 defects

No new P0/P1 defect is established. **One P2 remains: F-02 — a target expiring during the peer-row lock wait can still remove the current live announcement.** This is an additional confirmed boundary of the original timing defect; the identical parent also fails, so it is not described as a newly introduced correction regression.

**Entry point:** supported `CourseMutation::saveNotice()` activation/create with an enrolled same-database caller already holding the current live peer row. `CourseCallerContext::enroll()/begin()` explicitly retains the caller's stock PDO/root authority. The caller takes only a locking read and later commits its own root. There is no unsupported mutation callback, transaction hijack, protected raw write, SQL trigger or mock. This is the same kind of pre-existing row wait expressly required for the target-row challenge, applied to the peer selected by publication.

**Deterministic reproduction:** create active unscheduled bar A without expiry; enroll C and begin its root; C runs `SELECT id FROM notices WHERE id=A FOR UPDATE` and consumes the result. Launch a separate PHP process saving active bar B with expiry UTC now+4 seconds. Positively observe B twice in the same independent session executing:

```sql
SELECT id FROM notices WHERE status=? AND display_type IN (?,?) AND id<>?
AND (starts_at IS NULL OR starts_at<=?) AND (expires_at IS NULL OR expires_at>=?)
ORDER BY id FOR UPDATE
```

The worker is still running and blocked behind C's row lock, having passed the publication gate. Wait strictly beyond B's expiry; commit C; allow B to finish; inspect complete rows/documents/receipts, eligibility and actual homepage.

| Fresh candidate schedule, UTC 20 October | First | Unchanged repeat |
|---|---|---|
| Holder / waiting writer sessions | 700 / 701 | 706 / 707 |
| Sustained wait observed | 23:53:21 | 23:53:43 |
| B expiry / C release | 23:53:24 / 23:53:25 | 23:53:47 / 23:53:48 |
| Final A | Inactive; revision 1→2, new head | Inactive; revision 1→2, new head |
| B / receipt | Active but expired / Committed | Active but expired / Committed |
| Eligible Notices / homepage bar | Empty / absent | Empty / absent |

**Expected:** ineligible B preserves A's complete current row/head/document; A remains eligible and visible. **Observed:** A is atomically republished inactive, its revision/head advance, B commits expired, and both eligible selection and public announcement bar disappear. The new inactive A document, target payload/hash/head, business actor/action/receipt/pending state and HTML observations are retained. Each candidate run fails the unchanged preservation assertion: **one failure/26 assertions**, zero errors/skips; the identical parent probe fails too.

**Root cause proven:** `CourseMutation.php:760` samples publication time before line 763's blocking peer query. That stale time already authorizes B and binds peer eligibility. When the query returns after expiry, lines 764–765 deactivate A without refreshing/rechecking B or current peer eligibility. Gate/target-row freshness therefore leaves a later relevant Notice-row wait uncovered. Atomicity and coherent receipts do not make that publication decision correct.

**Smallest correction boundary:** the Notice publication decision/peer-locking block. Ensure target and peer eligibility share one fresh decision after relevant peer locks are acquired, before any peer deactivation; retain sufficient locked current peer data to handle schedule boundaries reached during the wait. Preserve the existing gate/root/savepoint, inclusive boundaries, metadata `$now`, receipt identity/replay and document atomicity. Add this unchanged real-session counterexample as a regression. No global timestamp rewrite, owner redesign, retry or dependency change is warranted by the evidence. No correction was implemented.

Sources and complete failures: E/`FreshNoticePublicationTest.php`, `new-peer-row-expiry-candidate*`, `new-peer-row-expiry-parent*`, and E/`independent-executions/<label>/fresh-publication-test_target_expiry_during_peer_row_wait_preserves_live_peer.json`. Positive 13-case v2 source and all original failed/probe versions remain separately preserved.

## 19. Required next action

Authorize a targeted remaining F-02 correction limited to the Notice publication decision after peer-row waits, then request a fresh independent re-review of the exact resulting commit/parent. Preserve this failing probe, both candidate failures, parent sensitivity and all prior original F-01/F-02 evidence. Retest existing gate/target/start/expiry controls, receipts/caller/fault/media behavior and frozen A–E regressions without weakening their assertions.

F-01 may be regarded as locally corrected; Notices remain unfrozen because F-02 is not fully closed. Keep six opt-ins OFF and containment ON. Do not begin the next CMS slice or production work under this review. Security and actual Hostinger/content/provenance gates remain separate. Review work stops after this report and verdict.

## 20. Final verdict

**FAIL**

**PHASE IV SHARED-HOSTING SLICE F CORRECTION INDEPENDENT REVIEW FAILED — TARGETED CORRECTION REQUIRED**
