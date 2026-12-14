# Golden Eye Academy — Phase IV Slice F second targeted F-02 peer correction

Completed 23 October 2026, Asia/Katmandu. Local correction and implementation qualification only.

Evidence **E**: `storage/app/phase-iv-f-f02-peer-correction-20261023/`. Disposable root: `/var/tmp/ge-phase-iv-f-f02-peer-correction-20261023/`.

## 1. Exact Git baseline

The correction started from exact HEAD **`f6df03816e5240cfebd8e7d769e6bfa5786f86f7`**, whose sole parent is `5f99d268b0b4fe38953a532fb933fba37c1e4915`. Original Slice F is `2677768243f4834f623509213053b7ef32d8c0b7`; frozen Slice E is `4b1d5ed0e0316d7f82f11e1065a8bc5546117b76`. Tracked and staged state was clean before this work; existing untracked reports and artwork were preserved.

The latest correction independent FAIL review, previous F independent FAIL, first correction and original implementation reports, accepted E/frozen reviews and relevant OWN/REF/S2 contracts were read. The Laravel best-practices skill's required delegated rule/contract exploration was used. This report records implementation validation; it does not independently accept this correction.

## 2. Independent peer-row P2 finding

The reviewer established a remaining F-02 boundary: an enrolled caller holds a live peer A row; writer B takes the existing publication gate, samples eligibility, then blocks on the peer locking query. B expires during that wait. After release, the stale clock permits B to deactivate A and commit active but expired, leaving no eligible homepage bar. The old review's two candidate failures and parent sensitivity remain unchanged in their original evidence directory.

F-01 was already corrected. Its editor expression, global string-only PublicAsset API and frontend were not changed.

## 3. Original red reproduction

The original independent `FreshNoticePublicationTest.php` and helper were copied unchanged from the prior review and executed against the exact f6 baseline: **one failure/26 assertions**, zero errors/skips. The full row-preservation assertion fails: A becomes inactive, its document head changes and its revision advances. Actual sustained SQL/session waits, UTC expiry/release, target/peer rows, immutable documents, business receipts and homepage observations are exported under E/`witness-executions/original-peer-red/`.

| Execution, UTC 23 October | Holder / writer | Expiry / release | A after disposition | Homepage bar | Raw result |
|---|---|---|---|---|---|
| `original-peer-red` | 8 / 9 | 2026-10-23 10:41:27 / 2026-10-23 10:41:28 | inactive; revision 1→2 | false | 1 failures; 26 assertions |
| `original-peer-green-1` | 14 / 15 | 2026-10-23 10:43:52 / 2026-10-23 10:43:53 | active; revision 1→1 | true | 0 failures; 28 assertions |
| `original-peer-green-2` | 27 / 28 | 2026-10-23 10:44:51 / 2026-10-23 10:44:52 | active; revision 1→1 | true | 0 failures; 28 assertions |

Both old original independent failure observations remain preserved. Fresh red output was not overwritten by green execution.

## 4. Regression-first preserved maintained test

Artisan generated `tests/Feature/SharedHostingNoticePeerCorrectionNativeTest.php` as a PHPUnit class. Before changing application code, its eight peer-schedule datasets ran against f6: **seven failed, one passed, 153 assertions**, zero errors/skips. The byte-frozen file was then used unchanged for green qualification: **12 passes/264 assertions** including the additional target-row, lock-scope and supported status controls.

Final pre-red SHA-256: **`3d83e1e125083cbb1f8a88098be4fde34fa3da1c8821e52a16edbe680897c8b2`**. The same hash is verified after green, at commit, and against the committed blob. No maintained assertion was weakened after red. `regression-before-red.php`, red JUnit/log/observations and source manifests remain in E. An unexecuted draft had a metadata assertion corrected before any red run: document payload contains content fields, while mutation metadata is checked through row/result/receipt and document revision. The unexecuted draft hash remains separately disclosed.

The original reviewer probe uses an exact SQL observer for the old locking query. Green copies broaden only that observer to `FROM notices WHERE`, because the correction deliberately changes locking SQL; preservation/business assertions and helper behavior are unchanged. Its copied hashes and actual primary-key SQL are recorded. The maintained regression's observer supported both shapes before red, so its complete source is byte-identical across red/green.

## 5. Root cause and SQL-lock analysis

The first correction sampled publication time before a potentially blocking peer `SELECT ... FOR UPDATE`. Its target schedule guard also skipped peer acquisition for initially future targets, and its peer time predicates could exclude a peer starting during a wait or retain one expiring during that wait.

Actual `SHOW INDEX` finds only PRIMARY and the document/image authority indexes, with no status/surface/schedule index. On the isolated fixture, old time-filtered and broad schedule-free locking alternatives both explain as a PRIMARY **index scan / Using where**. A WHERE predicate alone would therefore not demonstrate a narrow physical lock footprint. The selected primary-key reread explains as **const / PRIMARY / one row**; discovery remains a nonlocking scan. Exact SQL and plans are retained in E/`sql-plans.json`.

All supported managed Notice publication/status/surface writers share the fixed publication gate. That gate stabilizes the candidate membership while the admitted READ COMMITTED owner discovers IDs and acquires exact current locking rereads. Pre-existing enrolled caller row locks can delay these reads; that is the reproduced supported boundary.

## 6. Narrow correction and complete changed paths

Only two code paths are committed:

| Path | Change |
|---|---|
| `app/Services/CourseMutation.php` | Only the Notice publication block: 16 insertions/five deletions. Discover active same-surface IDs without time filtering, lock exact IDs in order, retain current rows, sample the decision after all peer locks, then apply one consistent inclusive target/peer time test. |
| `tests/Feature/SharedHostingNoticePeerCorrectionNativeTest.php` | New focused maintained native regression class with 12 cases. Reuses the unchanged existing test-process peer helper. |

Exact committed numstat:

```text
16	5	app/Services/CourseMutation.php
340	0	tests/Feature/SharedHostingNoticePeerCorrectionNativeTest.php
```

E/`candidate-staged.diff` contains the complete patch. No editor/view, dependency, migration, generic owner, media authority, other CMS branch or helper implementation changed. All pre-existing maintained tests remain byte-preserved.

## 7. Fresh post-peer-lock publication decision

The existing sequence remains native root/caller savepoint → publication gate → target/media locks and validation. Activation then discovers active same-surface candidate IDs in ascending ID order without pre-lock start/expiry filtering. Each candidate is reread using a prepared exact-primary-key locking statement; existing helpers fully consume and release their statements. Current inactive, missing or moved-surface rows are excluded.

Only after every such peer lock does one `gmdate('Y-m-d H:i:s')` provide the publication decision. Target and peers use that same sample. Ineligible targets leave every peer row/head/revision untouched. Eligible targets republish only currently eligible peers through the existing atomic document path. Recursive peer deactivation reuses already-owned Notice/gate locks and original `$now`; no new relevant peer set is acquired after the decision.

Ordinary active edits and inactive writes do not expand peer locking. The activation predicate itself, display-version rules and fixed gate identity are unchanged.

## 8. Peer schedule membership and lock boundedness

Future and expired active same-surface rows are candidates for locking, because their eligibility can change while another candidate blocks. Time membership is evaluated only after locks. No target-time shortcut precedes those locks: a future target may cross its start during the peer wait, and a still-future target must preserve existing peers afterward.

The gate-held discovery is nonlocking. Its current-state primary-key rereads avoid a broad locking scan, reread status/placement/schedule, and take candidate locks in ascending ID order. Opposite-surface rows and inactive rows are not discovered. The real opposite-surface lock control completes while the unrelated holder transaction is still open; the ordinary-edit control does likewise for a same-surface peer.

Cost is one read-only discovery scan plus N exact indexed reads/retained locks for the finite active same-surface candidate set. It is proportional to data, not constant-time: no LIMIT, silent truncation, table lock, extra lock service, worker or retry was added. Large active sets still require actual-host capacity qualification. Existing callers that hold rows before requesting the gate can still form a deadlock; qualified first-error/Attention handling remains the response, rather than a claim of zero deadlocks.

Supported committed status-change control uses C's managed deactivation/gate before B acquires it; B then sees the committed inactive row and does not revise it again. A caller already holding a peer that next requests B's gate may instead deadlock; those first-exception semantics are tested. Arbitrary uncoordinated protected SQL writes are not represented as a supported status-change API or as new qualification.

## 9. Real concurrency challenge results

All eight maintained peer schedules pass with actual independent MariaDB sessions/PHP processes and system time: target expiry behind bar; standard expiry behind popup; target remains eligible; target start crossed; target remains future; peer expires; peer starts; multiple peers with different windows. Wait evidence positively identifies the SQL and the same waiting session twice, 150 ms apart, before release strictly beyond the boundary.

Excluded peers retain complete rows, head IDs and revisions. Eligible peers receive coherent new inactive documents. Receipts, actor/action, payload hashes, metadata seconds, pending cache state, eligible selection and rendered homepage are checked. The two separately repeated original reviewer schedules each pass one case/28 assertions, preserving A and its visible bar.

The new eligible-target/target-row-wait case also passes. Earlier real gate expiry/start and target-row expiry cases remain green. Supported competing deactivation and two negative lock-scope controls pass. See `observations/`, `witness-executions/` and `red-green-witness-ledger.json` for actual session IDs, SQL, UTC boundaries and states.

## 10. Inclusive boundary results

All ten unchanged maintained deterministic UTC controls pass, covering exact start equality, exact expiry equality, already-expired and still-future targets, starts reached since mutation metadata, peer starts and peer expiry. Both target and peer comparisons retain inclusive `starts_at <= decision` and `expires_at >= decision` semantics. The preserved review's two independent equality controls also pass.

Fixed clocks exist only in the existing isolated test worker; they are not application clock services and are not presented as real contention. Real wait cases use actual system-clock overlaps. Existing urgent/scheduled priority, bar versus popup/standard grouping and scheduled public fallback remain tested without a new scheduler or publication product.

## 11. Original F-01/F-02 preservation

The first F-01 editor correction is byte-unchanged. Its maintained 11 native editor cases pass (122 assertions), covering five image states × feature ON/OFF plus old-input escaping. The preserved independent 14-case editor matrix passes (225 assertions), including created/legacy NULL, removal, legacy path, managed private image, original input, unsafe path escaping, preview authority and no edit-GET business mutations. PublicAsset remains string-only.

The previous 17 native correction identities all pass (261 assertions), including six actual gate waits, target-row expiry and ten deterministic boundaries. The new target-row eligible control also passes. The original fixed gate, correct display/dismissal behavior and prior preserved failures/reports were not rewritten.

## 12. Receipt, caller, atomicity, faults and media outcomes

Original mutation `$now` remains authoritative for stored metadata, accepted precision and receipt completion. No UUID, scope, actor/action/payload, accepted replay, immutable document metadata convention or cache-pending semantic changed. Replay after a later schedule edit remains accepted without replaying publication decisions. Real wait evidence retains pre-wait metadata, while eligibility reflects post-lock time.

`notice/publication/v1` still has its fixed internal UUID, empty completed result and cache_pending=0; business `notice/v1` remains scope-distinct. Caller children/savepoints remain provisional until caller disposition. Target/peer late-document failure rolls back both documents and business receipt; caller rollback and sibling continuation pass.

Fresh preserved cases include actual **1205** timeout and **1213** deadlock handling, and the fault lanes cover observer/transport failures, uncertain commit acknowledgement, reconciliation and truthful primary outcomes. No reconnect, hidden success or automatic retry was introduced. Deferred cache recovery, held image bytes/references, replacement/removal and retirement controls pass. These are implementation checks using preserved reviewer-authored probes, not a new independent acceptance verdict.

## 13. Frozen A–E and Notice regressions

All 25 inherited frozen qualification groups pass freshly: Course/FAQ, Blog, Categories, Teachers including D-01/D-02 social reconciliation, Testimonials, shared media/reference collectors, native owners/callers, receipt/fault handling and source contracts. Historical G03/RV29/RV30/RV17 managed-owner outcome cases remain green. No frozen module branch or accepted test was modified.

Notice functional/native/fault controls include empty-set competing bars, popup/standard, bar independence, ordinary edits, Admin CRUD, Staff/guest restrictions, scheduled/urgent priority, marketing popup independence, dismissal/version/triggers, legacy/private media, preview, cache recovery and mixed-maintenance containment. Existing HTTP-render/JavaScript tests use the verified Node prerequisite. Actual production content and interactive visual-browser qualification are not claimed.

## 14. Complete full-suite and native execution ledger

Fresh full suite **`peer-full`**: **2,932 cases; 2,572 passed; 360 skipped; 25,324 assertions; zero failures/errors; exit 0** (757.62 seconds). Individual raw JUnit identities were recounted; SHA-256 is `56ff189a316fb6291b0bbf7a22b35cbab6b71fba50d558de1d4ceb9e4e456a02`.

Compared with the exact 2,920-case baseline: 12 added native-only identities, no removed identities, and 12 additional skips. Every new skipped identity has an actual MariaDB pass. The one additional portable assertion comes from the unchanged rich-text source scanner seeing one new PHP test file (458→459); no existing test expectation changed. The 28 maintained lanes have **639 executions / 636 distinct successful identities**. Overlapping lanes are not added into the application-suite total.

| Maintained qualification label | Cases, all passed | Assertions | Exit |
|---|---:|---:|---:|
| `peer-regression-command-final` | 29 | 566 | 0 |
| `peer-regression-teacher-native` | 15 | 134 | 0 |
| `peer-regression-teacher-engines` | 4 | 36 | 0 |
| `peer-regression-teacher-faults` | 17 | 614 | 0 |
| `peer-regression-course-profile` | 7 | 53 | 0 |
| `peer-regression-course-faults` | 16 | 612 | 0 |
| `peer-regression-blog-business-concurrency` | 125 | 1001 | 0 |
| `peer-regression-blog-faults` | 17 | 614 | 0 |
| `peer-regression-category-engines` | 4 | 36 | 0 |
| `peer-regression-category-faults` | 17 | 614 | 0 |
| `peer-regression-course-http-media` | 30 | 313 | 0 |
| `peer-regression-historical-source-contract` | 37 | 741 | 0 |
| `peer-regression-testimonial-functional` | 55 | 449 | 0 |
| `peer-regression-testimonial-native` | 15 | 131 | 0 |
| `peer-regression-testimonial-engines` | 4 | 36 | 0 |
| `peer-teacher-functional-final` | 55 | 516 | 0 |
| `peer-course-faq-final` | 8 | 67 | 0 |
| `peer-category-functional-final` | 47 | 420 | 0 |
| `peer-course-engines-final` | 4 | 38 | 0 |
| `peer-blog-engines-final` | 4 | 32 | 0 |
| `peer-testimonial-faults-qualified-final` | 17 | 614 | 0 |
| `peer-notice-final-all` | 38 | 599 | 0 |
| `peer-notice-engines-qualified-final` | 4 | 36 | 0 |
| `peer-notice-faults-qualified-final` | 17 | 614 | 0 |
| `peer-category-native-final` | 13 | 108 | 0 |
| `peer-regression-green` | 12 | 264 | 0 |
| `peer-prior-correction-native` | 17 | 261 | 0 |
| `peer-editor-native` | 11 | 122 | 0 |

| Preserved reviewer-authored controls, rerun by implementer | Cases, all passed | Assertions | Exit |
|---|---:|---:|---:|
| `peer-reviewer-editor` | 14 | 225 | 0 |
| `peer-reviewer-publication` | 14 | 396 | 0 |
| `peer-reviewer-original-qualified` | 11 | 127 | 0 |
| `peer-reviewer-http-media` | 9 | 144 | 0 |
| `peer-reviewer-deadlock-images` | 3 | 36 | 0 |

Those five groups have **51 distinct passing identities / 928 assertions**. The original single-case witness repeats overlap the 14-case publication group and are not counted as extra identities. The original positive 11-case concurrency oracle is used; the historical broken-result witness is not used as an acceptance oracle.

**263 of 360 skips** have exact native matches. The **97 original runtime/queue/target identities remain unqualified**, identical to the prior review's set. Original G03/queue/Hostinger dedicated runtime classes are not reclassified by replacement managed-owner tests. Exact added/matched/unqualified sets, assertion delta, commands, selected environment, exit codes, raw logs/XML and source hashes are retained in E/`final-recount.json` and per-label artifacts.

Runtime: PHP/mysqlnd 8.4.26, PHPUnit 12.5.19, MariaDB 11.8.9, qualified READ COMMITTED native owner and database-scoped account. Notice/probe PFS is OFF; separate frozen fixtures use PFS ON without application PFS privileges. Engine probes use their inherited Latin1 fixture only. Full SQLite compatibility uses process-local containment=false; persisted workspace defaults remain contained. Node 22.14.0 has the retained verified binary hash. This is not qualification of a separate MySQL server or actual Hostinger.

## 15. Source, Pint, syntax, documentation and Composer checks

Version-specific Laravel Boost SearchDocs was invoked before application changes, scoped to laravel/framework and pessimistic locking/transactions/testing. Restricted lookup initially failed DNS; the scoped network-enabled call succeeded with Laravel 13 documentation and is retained. The initial ignored launcher path error is preserved separately.

PHP syntax passes both changed paths. Required `vendor/bin/pint --dirty --format agent` passes; the focused test was formatted before its frozen red/green hash. The initial restricted formatter refusal was resolved with the authorized narrowly scoped formatter run. Windows Git whitespace and staged whitespace checks pass. The first WSL Git attempt could not resolve this Windows Git worktree; its output remains, and native Windows Git performed the actual checks without changing Git settings.

All 122 installed packages match lock version/source/dist across workspace and runtime manifests. Committed blobs equal tested workspace bytes. Existing CRLF-only runtime normalization is inventoried; original working files were not normalized as a side effect.

`composer validate --strict --no-interaction` exits **0**. Restricted `composer audit --locked --format=json --no-interaction` exits **100** due network/DNS failure; the network-enabled locked audit exits **1**, with exactly the two existing Symfony advisories. Raw JSON/exit/stderr are retained. This is not a clean security audit and dependencies were not updated.

One preserved-control invocation used a filename different from its PHPUnit class, producing a zero-case harness error. Its source/log/result/empty XML remain; the unchanged bytes were rerun under their original filename and passed 11/127. These orchestration errors are not represented as product failures or passing cases. No failed run was deleted.

## 16. Historical preservation and runtime cleanup

The bounded preservation inventory contains **5,738 entries / 5,255 distinct files**. The only expected existing-file change is `app/Services/CourseMutation.php`; there are zero missing or unexpected changes. All **43 original Expected artwork/probe hashes** match. `.env` remains `6df6ba5b8d50124e9ec2de0167037d5152b8114d4e32f436def0f1cb82cdc47f`; dependency manifests/locks, old reports, frozen tests and original first-red observations are unchanged. The new maintained test retains its pre-red hash.

This run exports **three complete isolated database dumps** with hashes before shutdown, plus all raw JUnit/logs, per-case observations and fault-proxy controls/events. All **746 runtime inputs × three application copies** match the final tested manifest. The live full-suite JUnit is byte-compared with the exported file before stopping containers. Unlike the old review's interrupted cleanup, this correction run exported its database snapshots before shutdown; no lost old-review database was recreated or claimed recovered.

E/`cleanup.json` and `cleanup-exit-confirmation.json` verify all **seven** correction-owned containers stopped, both proxies absent, no running containers and the owned daemon inactive. Only identity-checked owned processes were stopped. Existing images/history/source copies and artwork were retained. No production access or cleanup occurred.

## 17. Security and Hostinger gates

Symfony HTTP Foundation **CVE-2026-108082 / PKSA-xmwy-rmx5-m7h4** and Symfony YAML **CVE-2026-109413 / PKSA-xz3r-9gp4-4m1z** remain separate pre-production gates; audit JSON provides null severity, so none is invented. Dependencies remain unchanged.

All six feature opt-ins remain OFF and `GOLDENEYE_RELEASE_CONTAINMENT=true`. Actual Hostinger web/CLI/PDO/filesystem/private-serving/cron/storage qualification, backups/restore, real content and legacy-data provenance, security remediation, production migration and cutover remain separate. No push, merge, deployment, feature activation, Branding, Media Vault or mixed-maintenance migration is authorized or performed.

## 18. Exact local commit and parent

Local correction commit: **`d8a2aec4e5382880b6b5345562cdc2303f770004`**.

Sole parent: **`f6df03816e5240cfebd8e7d769e6bfa5786f86f7`**.

Branch: `codex/phase-iv-notices-f01-f02-correction`. Commit message: `Fix Notice publication timing after peer row waits`. It contains only the two paths in section 6; both committed blobs equal the tested bytes. Tracked/staged state is clean. No historical commit was amended and no remote operation occurred.

This requested report is generated after the code commit so it can record that exact hash; it remains a new untracked deliverable alongside preserved pre-existing untracked history. No extra report-checkpoint commit is implied.

## 19. Remaining limitations

Fresh independent re-review of this exact correction commit/parent is still required. This implementer does not freeze or accept Notices. The 97 original target/runtime/queue limitations and actual Hostinger/content/provenance/security gates remain open as before.

Candidate work remains proportional to the active same-surface set; actual-host large-volume performance is not certified by the small isolated query-plan fixture. No new index was introduced. Supported publication membership is protected by the existing gate; arbitrary direct protected SQL writes, mixed uncoordinated releases or bypasses are not newly certified workflows. Already-enrolled caller row locks may deadlock, and qualified truthful error handling remains required.

Fixed-clock equality tests and actual wall-clock contention are distinguished. HTTP rendering/database/JavaScript checks do not constitute interactive visual acceptance. All requested local correction evidence is complete; these limits do not constitute independent approval or production authorization.

## 20. Final verdict

**SUCCESS**

**PHASE IV SHARED-HOSTING SLICE F F-02 PEER CORRECTION COMPLETE — READY FOR FRESH INDEPENDENT RE-REVIEW**
