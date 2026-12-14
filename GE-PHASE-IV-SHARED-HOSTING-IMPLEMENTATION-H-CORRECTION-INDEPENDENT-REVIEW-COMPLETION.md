# Golden Eye Academy — Phase IV Slice H independent review completion

Focused completion of the 25 October 2026 independent review. **FAIL — one confirmed application resource-preflight defect requires a targeted correction.**

Candidate: `533f7fdf27aa374a986e9cfdab6a5cab0fd1b2a2`. Sole parent: `5fe4fd11e2858b60c04c2c8a03dcabf335acb647`. Frozen G: `8c54ad5ec43c01c2014a1ea7514018c69e06c569`.

Evidence **E** means [phase-iv-h-review-completion-20261025](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/storage/app/phase-iv-h-review-completion-20261025>). This additive report preserves the previous INCOMPLETE report and every original result. No committed application/test edit or implementation fix was made.

## 1. Exact commit and source integrity

Fresh checks confirm the exact candidate, its required sole parent and frozen-G ancestry. All **714 committed paths** match both their candidate Git-filtered blobs and the raw source hashes used by the previous independent review. The new disposable runtime matches those same 714 paths after execution. Tracked and staged diffs remain empty. E/`source-manifest.json`, `completion-ledger.json`, `export-parity.json` and the preservation records retain the comparisons.

This is the same independent reviewer continuing its own incomplete review, without implementing the candidate. The implementation-owning parent remained coordinator/operator only and supplied requested Windows preservation facts. New test design, source interpretation, execution, adjudication and verdict belong to this reviewer. The earlier Laravel skill/rule review remains applicable to unchanged source; no new delegated acceptance decision was used.

The three required reports were read completely: the previous correction independent INCOMPLETE report, correction implementation report and original H independent FAIL report. The exact original allocation probe, raw log and observation-scope record were inspected and preserved unchanged. All **19,732** pre-existing inventoried source/environment/report/evidence/artwork files remain byte-identical, with zero missing/modified files. The new report and ignored completion evidence are the only deliverables.

## 2. Original incomplete-review findings

The previous review resolved the executed original H-IR-01 truncated-image and H-IR-02 exact-path reproducers, but did not freeze H. A later isolated helper probe emitted a PHP memory-exhaustion fatal before the intended memory guard. Native/HTTP verification then stopped after automatic security screening. The original report correctly distinguished that observed helper failure from unexecuted supported-entry/state proof.

This completion addresses only that gap. It does not rerun the entire implementation, reopen the two completed corrections, edit old results or relabel the original unexecuted memory tests. The previously written pressure/fatal-allocation scripts were **not executed again**. Bounded allocation-order instrumentation and ordinary-budget controls supply the new proof.

## 3. Exact allocation call site

The failing application method is `App\Support\MediaVaultBitmap::accepts(string $path, string $mime): bool`, in [MediaVaultBitmap.php](<C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye/app/Support/MediaVaultBitmap.php:19>).

Its order is:

1. At lines 16–18, check GD presence, file existence and the 10,485,760-byte encoded ceiling.
2. At line 19, execute `file_get_contents($path, length: 10485761)`, allocating the encoded input string.
3. At lines 20–23, inspect dimensions/MIME and canvas bounds from that string.
4. At lines 24–27, read the PHP memory limit, estimate pixel/input/margin cost, and compare available memory.
5. Only afterward dispatch to complete-content/frame validation and pixel decoding.

The memory estimate includes `strlen($bytes) * 4`, pixel cost and a 16 MiB margin, but the encoded bytes already exist before that estimate runs. A 10 MiB total file cap does not establish that the input fits the process's remaining memory.

The supported call path is authenticated `POST admin.media.store` → `MediaController::store` (line 72) → `MediaVault::upload` (line 23) → `ManagedCourseMedia::stage` (line 67) → `MediaVaultBitmap::accepts` (line 19). Admin Branding asset upload delegates to the same controller. The helper call precedes `prepareDirectory`, object locking, asset reservation, file copying/sealing and Vault publication.

## 4. Application-versus-reviewer ownership

`app/Support/MediaVaultBitmap.php` is a committed production application file introduced by this correction. Its line-19 read is the allocation that failed in the original log. The original reviewer script only constructed its input in bounded 64 KiB writes and called that application method; the reported failing location is not the script's construction loop.

The new `allocation_instrumentation.php` is reviewer-only code. It uses PHP's documented [namespace function resolution](https://www.php.net/manual/en/language.namespaces.fallback.php) to observe the application's unqualified function calls without changing the application file. It delegates to real global functions when disabled. When enabled for one exact incoming path, it records and prevents that `file_get_contents` call before reading bytes, using a clearly identified reviewer sentinel. Its virtual memory-accounting functions supply deterministic numbers; they do not change PHP's actual limit or consume memory to simulate scarcity.

The sentinel exception and the controller's response to it are instrumentation outcomes. They are not misrepresented as an actual new memory fatal. The confirmed application defect is the observed call ordering, supported by unchanged source and the preserved original actual fatal.

## 5. Actual memory and execution observations

The original witness consists of the corrected complete 68-byte PNG followed by 144 blocks of 65,536 `x` bytes: **9,437,252 bytes**. The old probe log records a **10,485,760-byte actual limit**, **2,097,152 bytes allocated**, and therefore **8,388,608 bytes remaining**. Its first reported fatal requested **9,445,472 bytes** at application line 19. A separate PHP exit code was not captured by that old shell wrapper; its successful final file-read command must not be counted as a successful PHP run. The old temporary input was not exported, as already disclosed in the prior report.

This completion reconstructs the exact deterministic witness by the same bounded writes and retains the reconstruction. Its SHA-256 is `c0d591a832e6b2bb8e6876edf63076cc1987d29f3bc50a1b96b6216f63df3e6d`, matching the prior source-derived reconstructible identity. This is explicitly a reconstruction, not a claim to have recovered the original temporary file.

Every new test runs at an actual fixed **512 MiB PHP limit**. The highest recorded actual peak is **77,606,912 bytes**, below 75 MiB. The target copy is prevented in the two ordering challenges. Virtual accounting models the old 10 MiB limit/2 MiB usage/8 MiB remaining, while actual process memory stays generous. No real low-memory limit, exhaustion, uncontrolled allocation or screening bypass is used in this completion.

## 6. Reproduction and root cause

**H-COMP-01 — P2, encoded-input allocation precedes the available-memory preflight.**

The safe minimal reproducer uses the reconstructed within-ceiling witness, records/prevents the target input read, and expects ordinary image validation before a copy that would exceed the modeled available memory. Exact executed identities are:

- `CompletionReviewer.AllocationOrderReviewTest::test_native_stage_must_check_available_memory_before_prohibited_input_copy`
- `CompletionReviewer.AllocationOrderReviewTest::test_authenticated_http_upload_must_reject_before_prohibited_input_copy`

Both execute the real supported application paths with unchanged production source. Each records exactly one instrumentation event: `input-copy-attempt`, requested length **10,485,761**, actual input size **9,437,252**, `prevented=true`. **No memory-limit or memory-usage read occurs before the attempted copy.** Native staging therefore reaches the reviewer sentinel instead of `CourseMutationRejected('image', ...)`. The HTTP path reaches the same interceptor and returns 302 with the generic `media` error, rather than an `image` validation error.

Expected: determine that the encoded read cannot fit before attempting it; reject through the ordinary image-validation boundary without staging/admission. Observed: application attempts the read first; the reviewer prevents it. The preserved old actual fatal demonstrates the consequence of allowing that read under the original real budget. The new HTTP generic error is specifically caused by the safe sentinel and is not asserted to be the response of an actual fatal request.

The root cause is proven source/execution ordering, not an invalid PNG, a CRC fixture mistake, missing GD or a test-helper allocation. The same reconstructed input passes the uninstrumented generous-budget validator and HTTP upload. This is a local resource-validation implementation defect; it does not establish unauthorized admission, executable upload or cross-user disclosure.

## 7. Reviewer fixture changes, if any

No historical reviewer source, business assertion or positive fixture was changed. The old unexecuted `IndependentInputMemoryReviewTest.php` and `input_memory_worker.php` remain unexecuted and unchanged. New additive source comprises `AllocationOrderReviewTest.php` and `allocation_instrumentation.php`, with hashes captured before execution and verified afterward.

The new instrumentation resets in `finally`/teardown and delegates normally outside the chosen input. Ordinary image controls verify that the added observer itself does not break supported decoding/upload. PHP syntax passes both files; installed Pint `--format agent` formats only new disposable reviewer copies before freezing/execution. No production formatting or corrective code change occurred.

The disposable database was provisioned from the preserved `hcir-original-candidate-png.sql` export. No application or production migration was executed. The fixture uses a new database-scoped account and isolated local containers; no real application database was used.

## 8. Completion of interrupted native/HTTP verification

The new focused run `hcomp-focused-order` executes **eight cases/78 assertions: six passes, two failures, zero errors/skips**. The two failures are the resource-order contract failures above, not failed harness setup. Exact JUnit/log/result and observations are in E.

| New control | Actual result |
|---|---|
| Small PNG/JPEG/GIF/WebP through authenticated upload | Four passes; correct MIME, admitted bytes and file hashes. |
| Reconstructed original witness with actual 512 MiB budget and instrumentation disabled | Pass; validator and HTTP upload accept it; exact stored size/hash retained. |
| Small valid PNG under virtual 8 MiB remaining, with its tiny copy allowed | Pass; ordinary `image` validation rejection; authority/files unchanged. Event order is copy → memory-limit read → memory-usage read. |
| Native stage with witness and prevent-copy instrumentation | Fails the required pre-copy rejection; reaches interceptor before memory accounting. |
| Authenticated HTTP upload with witness and prevent-copy instrumentation | Same ordering failure; 302 generic `media` error under the sentinel, not ordinary `image` rejection. |

This finishes the interrupted supported-entry verification by deterministic bounded observation. No actual native/HTTP fatal was attempted or needed to prove ordering. A genuine full-budget positive control rules out defective input. The small-budget-accounting negative control proves the later guard is reachable and rejecting; its placement is the defect.

## 9. Admission and rollback state

The two failing ordering cases compare the complete before/after rows for assets, asset admissions, content documents, document admissions, references, document holds/library pins and mutation receipts. All are identical after interception. Private staged object sizes and hashes are identical, existing valid library authority remains intact, and the submitted receipt is absent. These equality assertions pass before the final resource-order assertions fail.

The blocked read occurs before new directory/reservation/object-sealing work and before a Vault business mutation root. There is no provisional admission to roll back in these safe executions. This is evidence of unchanged authority **under prevented allocation**, not a new claim about PHP shutdown/finalizers after an actual fatal. Existing rollback/caller/uncertain-commit qualifications remain preserved separately.

## 10. Preservation of H-IR-01 and H-IR-02 evidence

Exact candidate source and preserved raw-result parity leave the earlier corrections applicable. Original truncated PNG/GIF cases reject; complete fixtures and CRC checks remain qualified. The authorized four positive PNG literal corrections and the original-versus-qualified reviewer distinction remain intact. No CRC relaxation or new private type was introduced.

The previous real-file seven-selector qualification, distinct filenames, byte-exact predicates, primary-ID locking, membership verification, stale/replay and owner documents remain unchanged. Original REDs, candidate results, qualified positive-copy outcomes, source hashes and SQL exports are preserved. This completion supplies no contradictory result and does not reopen H-IR-01/H-IR-02.

## 11. Preserved frozen A–G qualification

All previous frozen A–G source/results remain applicable through exact source parity. Their **34 maintained lanes, 850 executions and 836 unique successes** are retained, along with fourteen frozen native body hashes and preserved G/F reviewer expectations. The private-primary/legacy-rich-text boundary, held media, receipts, caller/fault handling and authorization were not changed.

The previous complete suite/native qualification is **reused, not freshly rerun**: 3,272 application cases, 2,711 passes, 561 skips, 26,370 assertions; 39 maintained lanes, 990 executions/976 unique successes; 464 portable skips with native successes and the same 97 historical unqualified identities. E/`completion-ledger.json` reparses actual raw leaf JUnit and checks them against the old ledger, verifies 129 preserved raw/result/report hashes and exact committed-source parity. Green historical qualification does not override H-COMP-01.

## 12. Final evidence ledger and limitations

The new evidence is limited to the focused eight-case run and supporting safe read/export checks. Prior full/native runs are explicitly reused. New run/result metadata, pre/post reviewer hashes, ordinary and reconstructed input bytes, complete authority observations, raw JUnit/logs and SQL are retained. Live JUnit equals its export; both per-run and final database exports have successful exits, sizes and SHA-256 records. The final export is 75,823 bytes. All 714 runtime source paths remain exact.

Runtime is PHP **8.4.26** with the retained GD JPEG/PNG/GIF/WebP capabilities and MariaDB **11.8.9/InnoDB, READ COMMITTED**. Application Performance Schema SELECT remains denied with 1142 and PFS is OFF. Cached codecs affect only disposable fixtures; no real PHP configuration, dependency or service installation changed. The HTTP evidence uses the authenticated Laravel HTTP test kernel, not a manual browser or production web server.

Only the **two** positively identified `ge-hcomp-*` containers and completion-started daemon were stopped after exports. No proxy was created and no historical container, image, source or evidence was removed. E/`cleanup.json` records ownership/disposition. Final preservation reports **19,732/19,732 unchanged** existing files, including the prior incomplete report and entire prior evidence directory. All eight actual workspace opt-ins remain OFF and release containment ON, independently read into E/`workspace-effective-containment.json`.

There is no remaining screening/runtime blocker for this bounded completion. Earlier screening is respected: no fatal-allocation experiment was repeated. The review does not newly claim an actual native/HTTP fatal-state run or production-host memory qualification. Those absent experiments do not obscure the directly established ordering defect.

## 13. Exact next action

Apply a separately authorized, narrowly scoped correction to H's `MediaVaultBitmap::accepts` encoded-input preflight: use known file size and a conservative available-memory/read budget **before** allocating the encoded string, rejecting ordinary insufficient-resource input through the existing image-validation boundary. Retain existing complete-image/CRC/all-frame limits and subsequent decode/decompression checks. The guard must protect the initial copy as well as later processing.

Add/retain a bounded ordering regression for the exact witness family, plus native/HTTP no-admission and ordinary positive-format controls. Requalify the targeted correction against frozen A–G/source/receipt contracts. No schema, dependency, global runtime setting, owner writer, legacy rich-text or frontend rewrite is justified by this finding. No fix was implemented during this review.

Do not freeze H at this candidate. Keep all eight opt-ins OFF and containment ON. No push, merge, production migration, deployment, advisory upgrade, Hostinger work, backup drill, activation or redesign occurred or is authorized by this report. Stop after this additive report and verdict.

## 14. Final independent verdict

**FAIL**

**PHASE IV SLICE H INDEPENDENT REVIEW FAILED — CONFIRMED APPLICATION DEFECT REQUIRES TARGETED CORRECTION**

The focused review is completed. H-COMP-01 is a confirmed application preflight-order defect in `MediaVaultBitmap::accepts` at line 19. Candidate `533f7fdf27aa374a986e9cfdab6a5cab0fd1b2a2` remains unfrozen. The earlier H-IR-01/H-IR-02 fixes and frozen A–G evidence remain preserved; they are not undone or relabeled by this finding.
