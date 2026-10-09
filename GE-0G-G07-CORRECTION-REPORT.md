# GE-0G G-07 correction report

Bounded implementation result: the preserved native multipart missing-temp failure now returns a safe 422 under PHP 8.4 FPM. Independent revalidation remains the next gate. This report does not certify general GE-0G or Hostinger parity.

## 1. Starting identity

Repository: C:/xampp/htdocs/antigravity projects/Laravel-Goldeneye. Starting branch: review/ge0g-resumed-runtime-parity; exact accepted HEAD: bd805cfc339a49f6647e4d4bf68ee1aafb0a7762. Staged and tracked unstaged inventories were empty. Untracked files were the reviewer report and 25 original assets (17 business-profile images and eight book covers). Branch fix/ge0g-g07-request-capture was created from that exact HEAD without reset, clean, stash, rebase or merge.

Before application edits, storage/app/ge0g-g07/start-identity.json, start-source-tests.json and start-assets.json recorded identity, status, source/test bytes and asset SHA-256. Windows CLI PHP: 8.4.20; isolated Linux PHP/FPM: 8.4.26; Laravel: 13.34.0; Symfony HttpFoundation: 8.0.13.

## 2. Preserved reviewer evidence

Read and retained GE-0G-G03-CORRECTION-REPORT.md and the untracked GE-0G-RESUMED-QUALIFICATION-REPORT.md. Reviewer report SHA-256 remains 0CFF56C6C45A5C70D1AB355D03EFC0164E9975D7F1780AC44B098900F6FA0B7B.

Original storage/app/ge0g-review/ evidence remains: multipart-results.json, original-entry-reproduction.json, original-entry-temp-fault.jsonl, original-entry-hashes.txt, fpm-native.log, reviewer-temp-fault.php and reproduce-original-entry.sh, plus existing runtime/observer artifacts. New results are separate under ignored storage/app/ge0g-g07/. Final shutdown used a new G-07 script to avoid overwriting reviewer logs. All 47 reviewer artifacts matched the preservation inventory after shutdown.

Eight original external probe artifacts match their previously recorded hashes. IndependentBigAuditTest: 86E76D5D77A19639DD43E1D5C387BE902BBBC7504CF60F4A84E719671A0B260E. IndependentFrozenAcceptanceTest: E7EDEE6D146E053D0FFB8487357577EFBC765E2AD0CAD1CC198B6B793280D089. No substitute was authored or original probe edited. Evidence: final-probes.json.

## 3. Exact pre-fix reproduction

Before source edits, actual multipart PNG requests through Nginx/PHP 8.4.26 FPM reproduced **404 valid-temp control / 500 deleted-temp failure** against the unchanged front controller. Original entry SHA-256 matched reviewer evidence: eba77cba39695b6bd091fe5211d481f7ebb2ce2d8d26230b5a609465d0a4aff9.

Evidence: G-07 prefix-fpm.json, prefix-entry-hashes.txt and preserved original fault logger/native stack. Initial MySQL readiness setup performed no HTTP assertion; it is environment setup, not reproduction evidence. The ready pre-fix run is preserved.

This proves the controlled injected failure. It does not prove spontaneous production temp disappearance or its frequency.

## 4. Root cause

Laravel Request::capture() delegates native globals construction to Symfony Request::createFromGlobals(). FileBag constructs UploadedFile from PHP upload metadata. Error UPLOAD_ERR_OK with an absent temporary path makes Symfony File throw FileNotFoundException before Laravel receives a Request. The original front controller had no application-owned handler at that point; FPM returned 500.

## 5. Why middleware cannot solve it

CheckImageSize, Form Requests, middleware, controllers and persistence helpers require a constructed Request. None can execute when capture itself throws. No downstream validation or transaction workaround was added.

## 6. Chosen correction boundary

App\Support\CaptureHttpRequest::capture() wraps only Request::capture(). The front controller sends a returned rejection and ends that request. Otherwise it passes the captured Request to the original application handleRequest() pipeline, outside the catch scope.

The response uses header negotiation and Symfony response objects without opening sessions, invoking views/redirects/databases, or rebuilding a request from upload globals. Autoload, maintenance handling and application bootstrap retain their existing behavior.

## 7. Changed files

- app/Support/CaptureHttpRequest.php: new 33-line capture boundary.
- public/index.php: capture through the boundary and send rejection before handling.
- tests/Unit/CaptureHttpRequestTest.php: nine regression cases using actual global-file construction.
- GE-0G-G07-CORRECTION-REPORT.md: requested report, separately committed.

Runtime fixtures, logs and observer snapshots remain ignored. Test-only routes are external fixtures, not application route changes.

## 8. Source diff explanation

Source/test commit: three files, 180 insertions and two deletions. Existing tracked source/test inventory differs only at public/index.php; helper/unit test are new. Normal capture remains Laravel's implementation. No vendor source, provider, upload trait, database connection, transaction manager, authentication source, dependency or lock changed.

## 9. Exception specificity

Only Symfony FileNotFoundException is caught, only around capture. No broad Throwable catch, path/message matching, preflight-only existence check, retry or $_FILES mutation was introduced. A missing leaf rejects the whole request; valid siblings cannot proceed to persistence.

A different capture exception propagates with original identity (unit control). FileNotFoundException during request handling remains Laravel's logged 500 (native FPM control). Unexpected logging is preserved.

## 10. HTTP response contract

Status **422**; fixed safe message: “The uploaded file is no longer available. Please choose the file again.”

Laravel expectsJson() operates on a header-only Request without files. JSON/AJAX receives application/json with message and errors.upload containing the same text. Browser forms receive text/plain; charset=UTF-8. Both include Cache-Control: no-store. No pre-capture session/redirect dependency exists. Unit controls cover JSON, +json, AJAX, HTML-preferred and missing Accept.

## 11. Valid-upload controls

Native PNG uploads, ordinary form and GET succeed. Valid uploads persist expected Testimonial rows and exact PNG hashes. Existing authenticated /admin/testimonials POST retains its normal 302 and expected row/file. Fortify login, session regeneration, logout and CSRF rejection work without auth source changes.

## 12. Missing-temp controls

Exact original-entry control remains 404; the prior failing request now returns JSON 422 and browser equivalent plain-text 422. Extended single/browser/nested/multiple missing-temp cases all return 422.

Native logging proves existence and is_uploaded_file recognition before explicit injection. All four extended capture rejections leave every DB table and persistent image path/hash unchanged.

## 13. Nested/multiple upload controls

Valid nested upload persists one expected row/file; multiple upload persists two. Missing nested leaf rejects. Deleting the second of two native files rejects the whole request without persisting the first. Unit control additionally proves valid sibling temp bytes remain untouched.

## 14. Unrelated-exception controls

Deliberate controller LogicException and FileNotFoundException remain **500**, with safe JSON and original classes logged. Deliberate persistence callback LogicException remains 500, rolls back its row and compensates bytes. These are expected controls, not unresolved defects.

Final-laravel.log retains “Deliberate upload controller rollback”, “Deliberate unrelated runtime failure” and the unrelated file exception. The capture catch does not absorb them.

## 15. FPM runtime configuration

Task-owned WSL Linux/ext4: PHP 8.4.26 fpm-fcgi, Symfony 8.0.13, Laravel 13.34.0, Fortify 1.36.2, Nginx 1.28.0, MySQL 8.4.11/InnoDB/utf8mb4_unicode_ci. Workers UID 33, static pool two; CLI UID 0. Loopback HTTP 127.0.0.1:18088; FastCGI 127.0.0.1:19000; isolated document root /app/public.

APP_DEBUG=false, local environment; memory 256M; execution 30s; upload 64K; POST 96K; temp /app/storage/tmp; web OPcache on/CLI off. Database cache/session/queue and encrypted session were local fixture choices. Secure cookie disabled only for local HTTP; mail transport array. These are not Hostinger facts or production driver decisions.

Preserved ge0g-review/web-runtime.json and fpm-pool.conf establish web configuration. Native upload records independently identify PHP/SAPI per request. Final CLI/version, native logs and entry/helper hashes were captured separately. G-07 final-fpm-pool.conf captures the image base www.conf; the effective reviewer pool is ge0g-review/fpm-pool.conf.

All task-owned containers and the identity-checked private daemon were stopped; data retained under /var/tmp/ge0g-runtime. No production service was touched.

## 16. Real HTTP results

**29/29** extended cases passed expected status/state checks through corrected original public/index.php and actual HTTP. External auto-prepend registers fixture routes and selected faults. Partial-upload error is injected PHP metadata; oversized upload is native parser rejection. Invalid metadata control supplies array-shaped photo[x] where a scalar image is required; it does not claim coverage of every possible corrupt internal metadata shape.

Every row: PHP **8.4.26 / fpm-fcgi**, sensitive-path exposure **false**, persistent files deleted/changed **zero**. Exceptions include typed fixture exceptions and source-derived framework classification; expected validation exceptions need not be error-log entries.

| Case / request type | Expected / actual | Content type | Exception / disposition | DB tables changed | Persistent files created |
| --- | --- | --- | --- | --- | --- |
| session-before / GET | 200 / 200 | application/json | none | sessions | 0 |
| ordinary-get / GET | 200 / 200 | application/json | none | sessions | 0 |
| ordinary-form / form POST | 200 / 200 | application/json | none | sessions | 0 |
| csrf-rejection / form POST | 419 / 419 | application/json | TokenMismatchException | sessions | 0 |
| valid-png / multipart POST | 200 / 200 | application/json | none | sessions, testimonials | 1 |
| valid-multiple / multipart POST | 200 / 200 | application/json | none | sessions, testimonials | 2 |
| valid-nested / multipart POST | 200 / 200 | application/json | none | sessions, testimonials | 1 |
| missing-temp-json / multipart POST | 422 / 422 | application/json | FileNotFoundException during capture | none | 0 |
| missing-temp-browser / multipart POST | 422 / 422 | text/plain; charset=UTF-8 | FileNotFoundException during capture | none | 0 |
| missing-nested / multipart POST | 422 / 422 | application/json | FileNotFoundException during capture | none | 0 |
| missing-among-multiple / multipart POST | 422 / 422 | application/json | FileNotFoundException during capture | none | 0 |
| unreadable-temp / multipart POST | 422 / 422 | application/json | ValidationException | sessions | 0 |
| invalid-field-metadata / multipart POST | 422 / 422 | application/json | ValidationException | sessions | 0 |
| partial-upload-error / multipart POST | 422 / 422 | application/json | ValidationException | sessions | 0 |
| php-oversized / multipart POST | 422 / 422 | application/json | ValidationException | sessions | 0 |
| mime-rejection / multipart POST | 422 / 422 | application/json | ValidationException | sessions | 0 |
| required-upload-missing / multipart POST | 422 / 422 | application/json | ValidationException | sessions | 0 |
| upload-rollback / multipart POST | 500 / 500 | application/json | LogicException deliberate rollback | sessions | 0 |
| post-body-above / multipart POST | 413 / 413 | application/json | PostTooLargeException | none | 0 |
| unrelated-handler-exception / GET | 500 / 500 | application/json | LogicException | sessions | 0 |
| unrelated-file-exception / GET | 500 / 500 | application/json | FileNotFoundException during handling | sessions | 0 |
| admin-auth-required / GET | 401 / 401 | application/json | AuthenticationException | sessions | 0 |
| login-page / GET | 200 / 200 | text/html; charset=utf-8 | none | sessions | 0 |
| login-success / form POST | 200 / 200 | application/json | none | cache, sessions | 0 |
| session-authenticated / GET | 200 / 200 | application/json | none | sessions | 0 |
| admin-valid-upload / multipart POST | 302 / 302 | text/html; charset=utf-8 | none | sessions, testimonials | 1 |
| admin-mime-rejection / multipart POST | 422 / 422 | application/json | ValidationException | sessions | 0 |
| logout-success / form POST | 204 / 204 | none (204) | none | sessions | 0 |
| session-logged-out / GET | 200 / 200 | application/json | none | sessions | 0 |

Raw g07-matrix.json remains unchanged; g07-matrix-classified.json adds exception classification. G07-native-uploads.jsonl, g07-matrix-summary.log and retained client/fixture/observer sources support reproduction.

## 17. DB/file side-effect checks

Separate raw PDO snapshots ordered row-content SHA-256 and counts for **every DB table** before/after every HTTP request. Observer independently inventories every persistent /app/public/site/img path/hash; private row contents are not exported.

Four capture rejections and POST-too-large leave **all tables** unchanged and create/delete/change no persistent image. Ordinary requests/downstream validation may update framework sessions/cache; no business rows/images change. Only four valid upload cases add expected Testimonial rows and 1/2/1/1 files with correct hashes.

Rollback has no final row/file delta; it exercises creation followed by compensation, not zero transient activity. Injected native-temp removal is separate from persistent upload deletion.

## 18. Security/error-disclosure checks

APP_DEBUG=false. Every response passes path/exception/stack disclosure checks. Capture response has no original filename, temp path, exception text or trace; unit assertions also prove these properties. Unexpected exceptions remain privately logged with safe HTTP bodies.

Fixtures are loopback/disposable. Credentials remain private runtime fixtures, neither printed nor committed. Exported session/CSRF identifiers are redacted. No production access, push, merge, deployment or external mail occurred.

## 19. Regression results

| Gate | Result |
| --- | --- |
| New unit, final execution | 9 tests / 62 assertions, pass |
| Relevant upload/malformed/admin controls | 92 tests / 544 assertions, pass |
| Native MySQL continuity | 13 tests / 76 assertions, pass |
| Existing G-03 MySQL critical family | 29 tests / 342 assertions, pass |
| Existing MySQL application/upload | 32 tests / 289 assertions, pass |
| Extended FPM matrix | 29 cases, all checks pass |
| Exact fixed native reproduction | 404 control, 422 JSON, 422 browser |
| Pint dirty format agent, PHP syntax, diff check | pass |

Windows command: php artisan test --compact tests/Feature/Ge0r11UploadCorrectionTest.php tests/Feature/Ge0r1Critical500ReproductionTest.php --filter='test_unusable_upload|test_disappearing_upload|test_all_branding_image|test_real_php_upload|test_ge02'.

Linux used unchanged Ge0gNativeRuntimeTest, Ge0gG03ReconnectIntegrityTest and Ge0gMySqlApplicationTest under phpunit.mysql.xml. Exact command retained in run-mysql-regression.sh. Logs: capture-unit-final.log, upload-regressions.log, g07-native.log, g07-g03.log, g07-application.log.

No unexpected regression red remains. Pre-fix 500 is preserved. Designed 500s are expected controls; startup readiness error is environment setup. No red was repeated simply to obtain green. Unit rerun followed a callback return-type adjustment.

No historical full/transaction gauntlet rerun: capture-only diff, byte-identical transaction/frozen source, targeted native/G-03/application passes and affected-path real FPM controls provide proportional coverage.

## 20. G-03 preservation results

G-01 1a8e3625c155eddcadcc59c1cad56ccafa5eb5b5, G-02 5f78f6c90ab9889f308af17f011fcc07badc8fb4 and G-03 1ce37bb34d7b95384ddb618c551946b260cb8546 remain ancestors. Native witness, collation, transaction retirement, rollback authorization, RV-29 batch protection and RV-30 owner binding source/tests are unchanged.

Unchanged G-03 passes 29/342 on native MySQL, including durable reference/path/hash through direct commit/reconnect and replacement-root rollback. Native continuity 13/76 and application 32/289 also pass. Capture rejection never enters persistence; successful capture retains the original pipeline/architecture. This is bounded implementation evidence, not final independent qualification.

## 21. FS-01 status

**ROOT CAUSE NOT PROVEN.** Earlier Windows reds remain preserved, not relabeled green. No retries/filesystem workaround. Previous 41 diagnostics remain **CATEGORY F — REVIEW HARNESS LIFECYCLE**. Neither issue reopened.

## 22. Asset hash preservation

Original **25** assets match original SHA-256/length: **zero mismatches**, still untracked/unstaged. Original ge0g-evidence/original-assets.json and G-07 start-assets.json/final-assets.json record exact paths/hashes.

Composer lock: c09827b1a1593405cbfe739cff085b0af4add386a008cc7a4652eb34d5bbfffc. Package lock: 938c1434cb40f890edeeba072d8c1d3abd1a5d378e828365c8cda0a2b2b52bcc. Both unchanged. Existing tracked source/test inventory changes only public/index.php; frozen assertions unchanged.

## 23. Git commits

Source/test commit **cc3a5eee36968ca8541aa9ee9bcf65af5aa748c3**, subject “fix(http): reject missing upload temp during request capture”; parent exact bd805cfc339a49f6647e4d4bf68ee1aafb0a7762. Three PHP files only.

Report-only commit subject “docs(runtime): record G-07 correction evidence”; final identity retained in ignored final-identity.json and branch history. No private credential, runtime database, temporary evidence or original asset staged.

## 24. Git status

Branch fix/ge0g-g07-request-capture. Source commit leaves staged and tracked unstaged inventories empty. Report-only commit leaves exactly the original untracked reviewer report and 25 assets. Final identity/status/preservation assertions retained in storage/app/ge0g-g07/final-identity.json. No push.

## 25. Remaining qualification work

Independent reviewer must freshly execute the preserved reproduction and corrected FPM controls. This task does not resume general GE-0G, start GE-0Q or certify release readiness.

Account facts remain **NEEDS HOSTINGER EVIDENCE**. Owner checklist for later final G:

| ID | Account/control-panel/SSH evidence still required |
| --- | --- |
| H1 | Exact MySQL/MariaDB/version, SQL modes/isolation, engines/schema collations, indexes/FKs |
| H2 | Application credential native witness capability: readable Performance Schema tables, enabled consumers/transaction instrument, own instrumented thread/unambiguous active transaction event; actual-engine staging proof |
| H3 | CLI PHP 8.4 binary/ini/extensions, Composer/platform requirements, Artisan/cron path |
| H4 | Domain web PHP/FPM version/SAPI/ini/extensions/timezone/UID/OPcache and CLI/web parity |
| H5 | Upload/POST/input/time/memory/proxy limits, temp path/ownership/lifetime, open_basedir/disabled functions |
| H6 | Storage/bootstrap/log/upload path ownership/ACL/traversal, symlinks, disk/inode/process/DB/account quotas |
| H7 | Explicit production cache/session/encryption/queue/worker choices and available services; defaults are not decisions |
| H8 | Sanitized effective environment/HTTPS URL, logging/mail/filesystem/bypass settings; secret presence/stability only |
| H9 | SSH/cron availability, cadence/working directory, exact PHP path, limits/logs |
| H10 | Actual public root, rewrites/HTTPS, symlink policy, authorized private-staging private-file isolation |
| H11 | Backup/access/retention, matching DB/media snapshots, isolated restore, release/migration privileges/window and rollback owner |

No unknown values invented or production instrumentation/settings/data touched. G-05 disposition and stopped downstream driver/queue/scheduler/filesystem/build/recovery/final independent gates remain outside this correction.

## 26. Exact next action

Give the independent reviewer source commit cc3a5eee36968ca8541aa9ee9bcf65af5aa748c3, this report and both preserved evidence directories. Independently revalidate original missing-temp HTTP on corrected PHP 8.4 FPM, JSON/browser 422, nested/multiple whole-request rejection, zero DB/persistent-file effects, valid controls, unrelated logged exceptions and G-03 preservation. Broader qualification requires its separately authorized workflow after that independent gate. Do not deploy or start GE-0Q.

GE-0G G-07 CORRECTION COMPLETE — READY FOR INDEPENDENT REVALIDATION
