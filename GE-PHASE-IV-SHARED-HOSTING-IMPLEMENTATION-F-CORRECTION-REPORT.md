# GE Phase IV Slice F — targeted correction F-01 and F-02

21 October 2026, Asia/Katmandu. Local correction only; Notices require a fresh independent re-review before acceptance.

Evidence **E** is `storage/app/phase-iv-f-correction-20261021/`. Disposable runtime **B** is `/var/tmp/ge-phase-iv-f-correction-20261021/`. Named execution stems retain raw `.log`, `.xml` and `-result.json` files with command arrays, exit statuses and timings. Previous implementation/reviewer evidence is preserved separately.

## 1. Exact Git baseline and parent

Initial HEAD is exactly `5f99d268b0b4fe38953a532fb933fba37c1e4915`, sole parent `2677768243f4834f623509213053b7ef32d8c0b7`. That checkpoint adds only the implementation report. The original implementation candidate has sole parent `4b1d5ed0e0316d7f82f11e1065a8bc5546117b76`, the frozen Slice E implementation. Tracked/staged state was clean before the correction; unrelated untracked reports/artwork were inventoried and retained. No frozen commit was rewritten.

The complete independent FAIL report, F implementation report, E independent PASS review, relevant OWN/REF/S2 contracts, Notice functional/native/fault sources, original reviewer probes and observations govern this correction. The independent findings remain authoritative historical inputs. This report does not replace that FAIL report or independently accept the correction.

## 2. Independent findings F-01 and F-02

**F-01:** the edit view passed nullable raw `image` into the existing string-only `PublicAsset::isManagedPath()`, causing HTTP 500 for valid text-only and image-removed Notices, including feature-OFF legacy reads.

**F-02:** Notice publication reused mutation metadata time captured before the publication gate wait. A target expiring while blocked could deactivate an otherwise-live same-surface peer, leaving no eligible public announcement. A scheduled start crossed during the same wait was also evaluated against that stale time.

Only these two correction boundaries were implemented. Existing serialization, public priorities, receipt/media architecture and other CMS products retain their contracts.

## 3. Verified original reproducers

The original source was archived from exact HEAD before any application edit. Unchanged reviewer source was copied into a separate disposable probe application, with original bytes/hashes recorded:

| Execution | Uncorrected result | Corrected result |
|---|---|---|
| `original-null-edit-*` | Two real-route failures: managed text-only and legacy null image with feature OFF | Two passes, unchanged assertions/source |
| `original-gate-expiry-*` | Real gate wait crosses expiry; current live bar becomes inactive; eligible list empty | Pass: current live bar remains active |

The expiry replay uses `IndependentNoticeChallengeTest.v1.php`, the original positive acceptance assertion. The later review witness additionally asserted the observed broken no-bar state; that historical witness remains untouched and is not relabeled a green regression oracle. `original-probe-red/`, `original-probe-green/` and their result manifests preserve copied sources and observed rows.

## 4. Regression-first red evidence

Both new maintained PHPUnit classes were generated using Artisan and written before either application correction. They and the test-only worker were formatted and hash-frozen before red execution:

| Maintained execution | Cases | Before correction | After correction |
|---|---:|---|---|
| `editor-*` | 11 | Seven failures, four passing path/asset controls; zero errors | 11 passed, 100 assertions |
| `publication-*` | 17 | Ten failures, seven passing controls; zero errors | 17 passed, 261 assertions |

Those failure counts are multiple cases of F-01/F-02, not seventeen separate defects. `regression-test-hashes-before-fix.json` and subsequent parity checks prove all three test/helper files remain byte-identical between red and green. Application source was unchanged during the red executions. Original first failures/logs/JUnit are retained; no assertion was relaxed to obtain green.

## 5. Root causes

F-01 is local to the Notice library-input fallback expression. PHP evaluates the nullable fallback argument even when `old()` could otherwise provide input. The existing global helper correctly requires a string and was not changed.

F-02 is local to publication eligibility. The shared mutation's original `$now` legitimately supplies stored metadata and receipt completion, but is sampled before opening/beginning/waiting. It cannot also serve as a fresh publication decision after a blocking lock. The serialization gate itself worked correctly.

## 6. Smallest actual code correction

Exactly two existing application paths change:

- `resources/views/admin/notices/edit.blade.php`: pass `getRawOriginal('image') ?? ''` to the managed-path predicate, matching the adjacent Course editor convention. Keep the original fallback value and Blade escaping.
- `app/Services/CourseMutation.php`: sample `$publicationDecisionTime = gmdate('Y-m-d H:i:s')` immediately before activation eligibility, after the existing gate and target/media locks. Use this one value in target start/expiry comparisons and both peer SQL bindings.

The application diff is four inserted lines and three removed lines. The other three committed paths are two new maintained test classes and their isolated-process helper. No service, migration, table, dependency, framework, scheduler, retry policy or product rule is added.

## 7. F-01 editor behavior with feature ON and OFF

The maintained matrix covers five image states with feature ON/OFF: newly saved managed Notice without a photograph; legacy NULL; explicit image removal after upload; valid existing legacy path; and managed private asset. The existing routes permit these authenticated reads even when mutation opt-in is OFF.

All ten matrix cases and a separate old-input escaping case pass. Null/removed images produce an empty library input and established fallback preview. Legacy paths remain editable. Managed paths remain excluded from editable library inputs; feature-ON previews use existing held URLs, while the feature-OFF fallback remains unchanged. The same eleven cases also pass on MariaDB (`editor-native`, 122 assertions).

Each edit GET leaves Notice rows, business receipts, immutable documents, asset authority and media references byte-identical. Existing snapshot/read-hold issuance is preserved: those read-protocol hold rows may be created by the unchanged presentation adapter. This is not a claim that every database table is immutable during a managed preview. No edit GET creates a business mutation receipt or rewrites Notice content/head/revision.

## 8. F-02 effective publication decision time

The existing `notice/publication/v1` insert/upsert still acquires serialization inside the same root/savepoint and before Notice row locks. The fresh clock is sampled under that gate, after any target/media row-lock wait, immediately before the publication decision. One UTC whole-second value governs both target and peer eligibility.

The original metadata `$now` remains unchanged for gate metadata, target creation/update, recursive inactive-peer writes, immutable document payloads and outer business receipt completion. It is not replaced globally. Exact receipt replay bypasses `writeNotice()` as before; payload identity and accepted original timestamps remain unchanged.

An already-expired target may retain its requested active status under existing semantics, but cannot deactivate a currently eligible peer. Equality remains `starts_at <= decision` and `expires_at >= decision`. Ordinary edits still do not become activations, and popup/standard still shares one surface independently of bars.

## 9. Real pre-lock/post-lock schedule evidence

Caller C edits current live A through the explicit caller context, holding its root and publication gate. A separate PHP process requests B before its schedule boundary. The caller observes the actual waiting gate SQL, waits past the boundary and commits C. No sequential substitute is used.

| Bar expiry reproduction | Uncorrected red | Corrected green |
|---|---|---|
| B expiry UTC | `2026-10-20 23:18:07` | `2026-10-20 23:20:13` |
| Gate released UTC | `23:18:08` | `23:20:14` |
| B stored mutation metadata UTC | `23:18:05` | `23:20:10` |
| A final status/revision | Inactive / 3 | Active / 2 |
| Eligible public selection | Empty | Current live announcement |
| Homepage bar visible | No | Yes |

In green, the complete A row is compared with its state after C's routine edit, proving B does not revise A's head, content or timestamps. B's receipt completion, creation/update and returned attributes agree on the original pre-wait metadata time. `real-schedule-red-green-ledger.json` and per-case JSON retain caller/writer session IDs, actual waiting SQL, commands, UTC boundaries, final rows, documents and receipts.

## 10. Boundary cases and time precision

Seventeen maintained native cases distinguish actual overlap from deterministic boundary controls:

- Six actual gate-wait cases: bar and standard targets expiring during the wait; bar and standard targets starting during the wait; a target still eligible; and a target still future after acquisition.
- One actual target-row wait crosses expiry after gate acquisition, verifying the clock is sampled after that additional wait too.
- Ten exact UTC controls: already-expired target, expiry since metadata, expiry equality/later, still-future start, start equality/since metadata/already reached, and peers expiring or starting between metadata and publication time.

The ten exact controls use a namespaced clock function confined to the isolated test worker, with separate fixed metadata/publication instants. It introduces no application clock abstraction, production hook or service. Actual lock-wait tests use the real system clock without a fixed override. Fixed-clock SQL cases are not represented as proof of concurrency.

The native checks preserve original metadata seconds and prove one current time reaches both peer-query bindings. Existing UTC/Kathmandu conversion and replay-after-later-date-edit regressions also pass. Priority, scheduled fallback, surface grouping and inclusive boundaries remain established product behavior.

## 11. Serialization, receipts and caller preservation

Gate identity remains scope `notice/publication/v1` and UUID `00000000-0000-4000-8000-000000000001`, separate from ordinary `notice/v1` business receipts. Gate cache state remains zero; business pending-cache work remains truthful. No new lock or external lease replaces it.

Fresh maintained/native and preserved reviewer probes cover empty-set concurrent publication, matching/mismatching writer/observer profiles, explicit caller roots, child rollback, late target failure after peer documents, sibling continuation, real timeout 1205, deliberate deadlock 1213, first-exception preservation and uncertain acknowledgement/reconciliation. Only atomic truthful outcomes are required; zero deadlocks is not claimed.

The late-failure and caller tests preserve target/peer document atomicity. The correction adds no SQL statement, callback, blind reconnect or automatic retry. The original receipt hash, action/actor identity and replay path are unchanged.

## 12. Media and popup regression outcomes

The preserved reviewer groups execute upload, text-only save, legacy path, removal, authenticated preview/public holds, orphan retirement, commit/rollback image snapshot races and exact old bytes. They also execute Admin/Staff/guest permissions, stale edits, repeated receipt identities, search/pagination, UTC precision and mixed-maintenance containment.

Existing Notice bar fingerprints, popup version/reset behavior, immediate/scroll/delay controls, exclusions, dismissal hours and independent SiteSetting marketing-popup fallback are exercised through maintained tests and the original corrected request-lifetime reviewer fixture. The full suite includes its hash-qualified Node prerequisite. No interactive GUI qualification is claimed.

The three final preserved reviewer groups contain 23 distinct passing identities (11 concurrency/ownership, nine HTTP/media/popup/maintenance, three deadlock/image-race cases). The earlier targeted two editor cases and one expiry replay are repeats within these groups, not additional unique cases. Their original source remains unchanged.

## 13. Frozen A–E regression outcomes

The 25 fresh inherited qualification lanes cover Course/FAQ, Blog CRUD/UTC/inverse locking, Category/Course contention, Teacher/Course and D-01/D-02 reconciliation, Testimonial associations/media, shared owner/receipts/faults, managed holds/collectors and historical G03/RV29/RV30/RV17 outcomes/source contracts.

No frozen test, assertion, fixture, migration or module implementation is edited in this correction. The accepted scope/containment changes already present in F are preserved. Existing Notice ordinary-edit, active/future/expired selection, late peer failure, cache recovery, dismissal version and image-serving tests remain intact.

## 14. Fresh full-suite and native qualification ledger

Final complete portable suite: **2,572 passed; 348 skipped; 25,323 assertions; zero failures/errors; exit 0** (2,920 distinct case identities; 719.01 seconds). Relative to the independently reviewed baseline, the exact change is +11 passing editor cases and +17 native-only skipped cases, with zero removed identities or skips. Assertions reconcile as 25,220 baseline +100 new editor assertions +3 assertions from the unchanged source-scanning test checking the three new PHP files =25,323. `baseline-assertion-deltas.json` identifies the sole existing case whose assertion count increases (455 to 458); its source is unchanged.

| Qualifying maintained/native-functional lane | Cases | Assertions | Exit |
|---|---:|---:|---:|
| `corrected-regression-command-final` | 29 | 566 | 0 |
| `corrected-regression-teacher-native` | 15 | 134 | 0 |
| `corrected-regression-teacher-engines` | 4 | 36 | 0 |
| `corrected-regression-teacher-faults` | 17 | 614 | 0 |
| `corrected-regression-course-profile` | 7 | 53 | 0 |
| `corrected-regression-course-faults` | 16 | 612 | 0 |
| `corrected-regression-blog-business-concurrency` | 125 | 1001 | 0 |
| `corrected-regression-blog-faults` | 17 | 614 | 0 |
| `corrected-regression-category-engines` | 4 | 36 | 0 |
| `corrected-regression-category-faults` | 17 | 614 | 0 |
| `corrected-regression-course-http-media` | 30 | 313 | 0 |
| `corrected-regression-historical-source-contract` | 37 | 741 | 0 |
| `corrected-regression-testimonial-functional` | 55 | 449 | 0 |
| `corrected-regression-testimonial-native` | 15 | 131 | 0 |
| `corrected-regression-testimonial-engines` | 4 | 36 | 0 |
| `corrected-teacher-functional-final` | 55 | 516 | 0 |
| `corrected-course-faq-final` | 8 | 67 | 0 |
| `corrected-category-functional-final` | 47 | 420 | 0 |
| `corrected-course-engines-final` | 4 | 38 | 0 |
| `corrected-blog-engines-final` | 4 | 32 | 0 |
| `corrected-testimonial-faults-qualified-final` | 17 | 614 | 0 |
| `corrected-notice-final-all` | 38 | 599 | 0 |
| `corrected-notice-engines-qualified-final` | 4 | 36 | 0 |
| `corrected-notice-faults-qualified-final` | 17 | 614 | 0 |
| `corrected-category-native-final` | 13 | 108 | 0 |
| `publication-green` | 17 | 261 | 0 |
| `editor-native` | 11 | 122 | 0 |

These 27 lanes contain **627 executions and 624 unique successful identities**. This includes the corrected tests in their native fixtures; portable editor repeats are not added again. Separately, the three preserved reviewer regression groups have **23 distinct passing identities**, all unchanged source. Their targeted three-case red/green replay is a repeat. `final-recount.json` records exact identities, per-lane assertions and deduplication against the raw JUnit, rather than summing overlapping groups into the full-suite total.

Commands, exits, elapsed times and per-case assertions remain in the named result/JSON/XML artifacts. Maintained lane identities, preserved reviewer identities and portable suite totals are separately deduplicated; repeated targeted red/green executions are not invented extra unique application tests.

## 15. Skips and remaining limitations

All 331 previous skipped identities remain. The 17 added skips are exactly `SharedHostingNoticeCorrectionNativeTest`: six real gate waits, one real target-row wait and ten deterministic UTC-boundary cases; all 17 separately pass on MariaDB. **251 of 348 skipped full-suite identities have exact fresh native pass matches; 97 remain unqualified**, the same historical set as before. `final-recount.json` retains every added/removed/unqualified identity and class count. No skip is called a portable pass.

The original runtime/queue/target prerequisites remain separate from newer managed-owner outcome checks. Actual Hostinger storage durability, web/CLI/private serving, cron, backup/restore, real content/legacy provenance, production migration and cutover are not certified by local tests. No independent acceptance of Notices is issued here.

## 16. Git, syntax, Pint and dependencies

PHP syntax checks pass all five changed/new PHP/Blade paths. The requested Windows `php vendor/bin/pint --dirty --format agent` exits zero. New tests were additionally formatted in a disposable Linux copy before red; their later hashes are unchanged. Git whitespace passes. Installed dependency version/source/dist records match the unchanged lock for all 122 packages; Composer validation exits zero.

Runtime metadata records PHP/mysqlnd 8.4.26, PHPUnit 12.5.19 and MariaDB 11.8.9, READ COMMITTED, database-scoped application grants and denied Performance Schema SELECT access. New Notice correction/fault/probe cases use PFS OFF. Some unchanged frozen cases use a separate PFS-ON fixture without application PFS privileges. Normal source uses utf8mb4; only existing engine probes use their Latin1 MyISAM fixture.

Qualified test commands explicitly set `zend.exception_ignore_args=1`, the existing S2 runtime admission prerequisite; this correction does not relax it.

The Laravel best-practices skill and its required read-only rule exploration were applied. Boost SearchDocs was called before application changes; cURL/DNS failure is retained. Official Laravel 13 [locking](https://laravel.com/docs/13.x/queries#pessimistic-locking) and [HTTP testing](https://laravel.com/docs/13.x/http-tests#available-assertions) documentation supplied the fallback. Existing project conventions govern the finite native implementation.

## 17. Original evidence preservation

`preservation-final.json` checks **4,958 manifest entries representing 4,475 distinct resolved baseline files**. There are zero missing or unexpected changes; only the two authorized application paths differ. All historical reports/probes/outputs remain unchanged. All 43 original Expected artwork/probe hashes match, and `.env` remains SHA-256 `6df6ba5b8d50124e9ec2de0167037d5152b8114d4e32f436def0f1cb82cdc47f`. The inventory is bounded, not a claim to hash every ignored/vendor/runtime file.

After execution, all **743 declared source/document inputs in each of three application copies** match the final source manifest with zero mismatches. The underlying archive preserves canonical Git LF for inherited newline-normalized files; the five correction code/test files match the exact final workspace bytes. Runtime/export full JUnit SHA-256 matches `6b56a9dc7b9a97fe0e37ff90178ba0423ccfc0f0eab930d84826cbe0bd8ef01a`.

`cleanup.json` retains three synthetic database dumps with paths/hashes, confirms all 8 positively identified correction containers and both fault proxies stopped, and records no remaining running containers. `cleanup-exit-confirmation.json` confirms the task daemon exited. Retained source copies, synthetic data, media, original image store and historical evidence were not deleted; unrelated runtimes were not stopped.

The original F candidate, independent FAIL report, original failing probes/first outputs and historical artwork remain available and unchanged. No report is rewritten into a PASS. This correction's new report is a separate requested deliverable.

## 18. Security and Hostinger release gates

Fresh `composer validate --strict --no-interaction` exits zero. The restricted locked audit attempt and its network error are retained. Network-enabled `composer audit --locked --format=json --no-interaction` completes with exit one and the same two advisories: Symfony HTTP Foundation CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4 and Symfony YAML CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z. JSON severity is null; none is invented. Raw JSON/stderr/exact exits are retained. Dependencies are unchanged; this remains a separate pre-production blocker.

All six module opt-ins remain OFF and `GOLDENEYE_RELEASE_CONTAINMENT=true`. Qualified tests change flags only inside disposable processes. No workspace/production data or migrations, feature activation, push, merge, deployment, Branding/Media Vault work, dependency remediation or Hostinger cutover occurred. No Redis, Supervisor, VPS or permanent worker is introduced.

## 19. Exact local correction commit

Single local correction commit: **`f6df03816e5240cfebd8e7d769e6bfa5786f86f7`**. Exact sole parent: `5f99d268b0b4fe38953a532fb933fba37c1e4915`. Branch: `codex/phase-iv-notices-f01-f02-correction`. The commit contains only the five validated code/test paths in `candidate-paths.json`; all committed Git blobs match the executed final workspace bytes.

Tracked and staged state are clean. This separately requested report is the new untracked correction deliverable and records the exact code commit; no second report-only commit or amendment was created. Unrelated historical reports, original independent FAIL evidence and artwork were not staged or committed.

## 20. Final verdict and next action

PHASE IV SHARED-HOSTING SLICE F CORRECTION COMPLETE — READY FOR FRESH INDEPENDENT RE-REVIEW

Request a fresh independent re-review of the exact correction commit and these preserved red/green inputs. Notices are not self-accepted or frozen by this implementation. Stop after the single local correction commit and this report; retain all release gates and disabled feature defaults.
