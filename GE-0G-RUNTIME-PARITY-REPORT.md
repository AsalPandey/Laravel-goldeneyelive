# GE-0G runtime parity qualification — stopped on category E

Report date: 2026-10-09, Asia/Katmandu. Repository: `C:\xampp\htdocs\antigravity projects\Laravel-Goldeneye`.

**Decision: runtime parity failed. G-03 proves a P1 DB/file invariant violation in the frozen rollback architecture. Implementation and further qualification stopped under the user's category E rule. No production access, deployment, push, or merge occurred.**

The locally built MySQL adapter and collation correction remain an **uncommitted qualification draft**, not a release candidate. The frozen rollback manager, safety class, and asset trait were not changed. Hostinger facts remain independently unverified; obtaining them cannot clear G-03.

## 1. Decisive reproduction

Environment: isolated Linux/ext4, PHP 8.4.26, Laravel 13.12.0, MySQL 8.4.11/InnoDB, strict mode, `utf8mb4_unicode_ci`. Generated test credentials and test databases only.

Test: `Ge0gMySqlApplicationTest::test_replaced_pdo_and_reconnect_preserve_the_new_session`, dataset `reconnect`.

1. A real PNG is exclusively reserved and moved into an isolated public directory. The testimonial is inserted within the helper's original transaction.
2. A model callback directly commits the original PDO. A separate raw PDO session sees the testimonial's asset reference. The file exists and its SHA-256 matches.
3. The callback calls `DB::reconnect()` on that Laravel connection.
4. **Immediately after reconnect, the bytes are already missing.** This is before the helper's later continuity check or the replacement root's rollback.
5. A fresh transaction on the replacement PDO remains active and its independent sentinel work is preserved when the helper rejects uncertain ownership.
6. Rolling back only that fresh transaction leaves the original testimonial durably referencing the missing image. A separate PDO still sees the original reference.

Captured facts from [reconnect-invariant.json](storage/app/ge0g-evidence/reconnect-invariant.json):

```json
{
  "durable_reference_before_reconnect": "site/img/testimonials/1791495703_7J2eI.png",
  "bytes_before_reconnect": true,
  "sha256_before_reconnect": "431ced6916a2a21a156e38701afe55bbd7f88969fbbfc56d7fe099d47f265460",
  "bytes_immediately_after_reconnect": false,
  "foreign_native_root_preserved": true,
  "durable_reference_after_foreign_rollback": "site/img/testimonials/1791495703_7J2eI.png",
  "expected_sha256": "431ced6916a2a21a156e38701afe55bbd7f88969fbbfc56d7fe099d47f265460",
  "bytes_after_foreign_rollback": false
}
```

The failing assertion remains intact. [Diagnostic test log](storage/app/ge0g-evidence/g-stop-reconnect.log): 2 tests, 21 assertions, 1 failure; direct PDO replacement passes, reconnect fails. This run added an independent durability observer and before/after file evidence; it did not weaken the expected invariant or attempt a correction.

### Proven causal path

The following application files match the frozen HEAD; an independent read-only reviewer confirmed this path:

- Laravel 13 `Connection::disconnect()` calls the transaction manager's `rollback(name, 0)` **before** clearing the PDO, without first proving a native rollback (`vendor/laravel/framework/src/Illuminate/Database/Connection.php:1079`).
- Frozen [UploadRollbackTransactionsManager.php](app/Support/UploadRollbackTransactionsManager.php) calls `protectRollback()` and executes the retired records' rollback callbacks (lines 80 and 91–92).
- Frozen [UploadTransactionSafety.php](app/Support/UploadTransactionSafety.php) treats arbitrary callbacks/listeners as uncertainty. When only internal compensation callbacks are present, it returns without requiring native rollback evidence (lines 93–101).
- Frozen [InteractsWithAssets.php](app/Traits/InteractsWithAssets.php) compensates the upload because the root's retention flag is still false (lines 261–264). Compensation checks connected peer references, excluding the original owner, so the owner's durable row does not veto deletion (lines 222–223).
- The helper's later MySQL continuity rejection correctly preserves the replacement root, but arrives after deletion.

This is **E: actual frozen architecture defect exposed by runtime evidence**, not an instrumentation false positive or an ordinary MySQL implicit-commit mismatch. There was no DDL in this reproduction. A driver adapter change that masks this path would alter frozen architecture behavior; none was made. A separate frozen SQLite reconnect reproduction was not run and is not claimed.

## 2. Required 66-item report

`LOCAL` describes the disposable environment only. `STOPPED` means qualification was deliberately left incomplete after G-03. `NEEDS HOSTINGER EVIDENCE` is never a guessed account fact.

| # | Required item | Evidence / disposition |
| --- | --- | --- |
| 1 | Starting frozen identity | Verified branch `fix/ge0-final-local-correction`, exact HEAD `35d9c811f51f91e1f493663bf9cd2afa4d40f6da`, parent `544e3ee54ada957e51e4e7a59568cd21efc9e86d` ancestry, clean tracked/staged baseline. Original 25 untracked assets recorded by path, size, SHA-256. |
| 2 | G branch/HEAD | `qualify/ge0g-runtime-parity`, created from exact frozen HEAD. HEAD remains `35d9c811f51f91e1f493663bf9cd2afa4d40f6da`; changes are unstaged/uncommitted. |
| 3 | Runtime inventory | Windows control environment and isolated WSL Linux environment inventoried; details below. Hostinger account was not accessed. |
| 4 | PHP CLI | Windows PHP 8.4.20 ZTS, `C:\xampp\php\php.exe`, `C:\xampp\php\php.ini`. LOCAL Linux PHP 8.4.26 NTS, `/usr/local/bin/php`, no main php.ini loaded; extension ini fragments enabled. Linux extensions and effective CLI settings captured in `linux-cli.json`. |
| 5 | PHP web/FPM | `php-fpm -v` identifies PHP 8.4.26/fpm-fcgi in the same built image. Actual HTTP/FPM requests and effective web ini/identity were STOPPED, so web/CLI parity is not fully proven. |
| 6 | Composer runtime | Windows Composer 2.8.6 under PHP 8.4.20. LOCAL Composer 2.8.12 under PHP 8.4.26. Locked dev and no-dev installs with optimized autoload and platform requirements passed. |
| 7 | MySQL/MariaDB version | LOCAL real MySQL 8.4.11, image `mysql:8.4`. MariaDB was not qualified. The Windows MariaDB 10.4.32 client is not evidence of any production server. Hostinger engine/version: NEEDS HOSTINGER EVIDENCE. |
| 8 | SQL mode | LOCAL `ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION`. Never disabled to obtain passing tests. Hostinger session/global values pending. |
| 9 | Charset/collation | LOCAL connection and tables `utf8mb4` / `utf8mb4_unicode_ci`. No claim about Hostinger database/table/column collations. |
| 10 | Isolation/engine | LOCAL `REPEATABLE-READ`, all inspected base tables InnoDB, `foreign_key_checks=1`. PDO exception mode, associative fetch, no persistent sessions; application's connector configuration retained. |
| 11 | MySQL continuity design | Exact server transaction identity: current connection `THREAD_ID` plus active transaction `EVENT_ID`; require readable/enabled transaction instrumentation, verify native state, retain framework record/connection/PDO identity and existing private savepoint proof. No SQL parser or transaction-depth-only fallback. |
| 12 | Continuity implementation | Draft `UploadTransactionMySqlPdo`, connector, connection commit guard, and shared guard interface registered for `mysql`. Native evidence loss is conservative; persistent sessions rejected. Private evidence reads temporarily use built-in PDOStatement, restoring caller statement class. Primary PDO failure preserved if evidence refresh also fails. Complete production qualification remains FAILED because of G-03. |
| 13 | Root transaction | LOCAL real upload/root commit and durable bytes passed. Native begin/work/commit event behavior passed. |
| 14 | Rollback | LOCAL original-work failure, caller-root rollback, nested child/root rollback and byte compensation passed in G cases. This does not qualify disconnect-induced bookkeeping rollback; G-03 demonstrates it is unsafe. |
| 15 | Savepoints | Native SAVEPOINT/release/rollback-to preserve exact root event; Laravel caller depth 1/2, child/root outcomes and balanced committing child rollback passed. |
| 16 | Fresh-root replacement | Same PDO native/framework commit/rollback followed by a fresh root, prepared/exec/query transaction control, exception preservation, and durable callback-created work exercised. Tested cases preserve foreign ownership; do not generalize to G-03. |
| 17 | PDO replacement/reconnect | Direct PDO replacement passes. Reconnect after direct original commit fails the hard invariant; independently observed durable row and missing bytes. Connection-loss/KILL-driven reconnect was STOPPED. |
| 18 | Implicit commits | Native matrix exercised CREATE/ALTER/DROP/TRUNCATE, CREATE/DROP INDEX, LOCK/UNLOCK TABLES and autocommit 0→1. Fresh transaction event differs. Actual DDL invalidates old private savepoints. LOCK case reads evidence after UNLOCK because locked-table restrictions reject unrelated evidence queries; adapter fails conservatively while evidence is inaccessible. |
| 19 | Callback ownership | LOCAL balanced child behavior, durable root completion followed by fresh callback transaction/exception, complete retiring rollback batch and callback-created reference passed. Disconnect callbacks are the demonstrated exception to qualification. |
| 20 | RV-equivalent MySQL invariants | Partial real equivalents of RV-17/18/19/20/21/23/24/26/27/28/29/30 exercised using actual CMS routes, caller roots, peer PDO, default drift and rollback callbacks. Full equivalence is NOT claimed; detailed coverage gaps below. |
| 21 | DB/file hard invariant | Real PNG bytes with SHA-256 covered commit/rollback, replacement/destroy, caller/nested roots, peer/shared reference and callback-created reference. **FAILED at reconnect: final durable reference points to missing bytes.** |
| 22 | Multi-connection | Named independent owner/peer connections with distinct PDO sessions, default drift, owner-pinned reference operations and durable peer/shared-reference veto passed. Peer pending uncertainty, rollback revealing reference, and commit hiding/removing reference matrix were STOPPED. |
| 23 | Slug/collation | Baseline PHP strict-string collision check mismatches case/accent-insensitive SQL uniqueness. Draft MySQL/MariaDB candidate checks use database equality for current and historical slugs. LOCAL uppercase/lowercase, accented equivalence, combined history/current collisions, UTF-8/transliteration and 255-byte suffix boundaries passed under strict MySQL. No existing public slugs changed. MariaDB runtime is untested. |
| 24 | Migration fresh run | LOCAL all 54 migrations completed in test and separate no-dev release clone. Tables/engines/collations and enabled FK enforcement inventoried. Complete per-index/FK/default/nullable schema comparison is STOPPED; do not infer it from migration success. |
| 25 | GE-13 rollback | Targeted `display_order` migration down/up twice passed; other course column names restored and `courses_display_order_index` verified. Full migration-batch rollback not run. No blanket production rollback claim. |
| 26 | Strict-mode behavior | Real InnoDB probe rejects 256-character VARCHAR, NULL into NOT NULL, nonnumeric integer, invalid calendar date and invalid ENUM. Actual slug boundary writes pass. Complete application timestamp coercion matrix STOPPED. |
| 27 | FR-01 | STOPPED before actual PHP-FPM multipart upload/error tests. Test UploadedFile moves do not prove PHP's pre-Request::capture lifecycle. Oversized post/file, unavailable tmp dir, interrupted upload and pre-consumption disappearance remain unqualified. |
| 28 | Linux upload moves | LOCAL 100 sequential real Symfony UploadedFile moves, exclusive reservation, nested directories, source disappearance and SHA-256 passed; real CMS upload routes also moved PNGs. Files originate in test storage, not actual FPM upload temp files. Concurrent and cross-mount/temp-directory moves STOPPED. |
| 29 | FS-01 Linux qualification | The exercised Linux moves did not reproduce the Windows issue: **not reproduced under qualified Linux environment**, within this limited move matrix. **FS-01 — ROOT CAUSE NOT PROVEN.** Full Windows suite recorded rename Access denied/code 5; see G-04. |
| 30 | Filesystem permissions | LOCAL CLI release directories public, public/site/img, storage/framework, storage/logs, bootstrap/cache observed `0775 root:root` on ext4. Root CLI can write; this is not proof for an account/FPM user. FPM traversal/write, all image subfolders/vault, ownership, quota and inode evidence STOPPED/pending. Do not copy root ownership or use blanket 0777 in production. |
| 31 | Path/case sensitivity | Fresh Linux Composer autoload, migrations, selected application routes/views and Vite build passed on case-sensitive ext4. Read-only search found portable DIRECTORY_SEPARATOR/realpath usage and existing case-normalization logic, no hardcoded XAMPP paths in searched app/routes/resources. Full case/path and Linux application suite STOPPED. |
| 32 | PHP-FPM/CLI parity | Image binary versions match 8.4.26. Effective web extensions/ini, permissions, timezone/env and OPcache were not exercised. Hostinger PHP 8.4 is required independently for web and CLI/Composer. NEEDS HOSTINGER EVIDENCE. |
| 33 | Upload/post/temp configuration | LOCAL CLI memory 128M, execution 0, upload 2M, post 8M, max files 20, upload_tmp_dir/sys_temp_dir empty, UTC, OPcache enable 1/CLI 0. Windows memory 512M, execution 0, upload/post 40M, max files 20, upload tmp C:\xampp\tmp, Europe/Berlin, no CLI OPcache. Actual web/Hostinger effective values and temp lifecycle pending. |
| 34 | Environment variables | `.env.example` sets production/debug false/mysql/database cache/database encrypted session/database queue/cron/local filesystem/smtp/log stack-single-warning. Config defaults support database cache/session/queue. Current local `.env` uses local/debug true/sqlite/file cache/file session/sync queue/log mail. No secrets printed. Template choices are NOT verified intended Hostinger drivers. |
| 35 | Config cache | Separate LOCAL production-style no-dev clone ran migrate --force, config:cache, route:cache and view:cache successfully. No direct `env()` calls found in app/routes. Cache clear/rebuild plus HTTP exercise STOPPED; not a complete production cached-request qualification. |
| 36 | Application cache | G feature tests use array cache. Release clone used database cache configuration for bootstrap/cache commands. Database-backed homepage/blog/notice/category invalidation and cache-failure behavior STOPPED. Hostinger intended driver pending. |
| 37 | Sessions | G uses array session and authenticated test actor, not a login/session round trip. Release clone has database sessions configured. Actual login, CSRF, flash persistence, logout and FPM database session requests STOPPED. Intended Hostinger driver pending. |
| 38 | Queues/scheduler | Source and production-style schedule:list show conditional database/cron bounded queue worker every minute, overlap guard 10 minutes, failed-job pruning daily. No queue drain/job/delivery behavior qualified. Actual cron/SSH and intended driver NEEDS HOSTINGER EVIDENCE. |
| 39 | Scheduled Blog requirement | Source `BlogPost` publication scopes compare published_at to now; PublicSiteCache caps TTL at next publication. No blog-publishing scheduler job identified. Queue cron is a separate requirement if database/cron is selected. Production-driver scheduled publication exercise STOPPED. |
| 40 | Logging | Linux Composer, build, migration and test logs preserved. Existing upload diagnostics and deliberate logger-failure test paths exercised on Windows. Actual FPM exception log/redaction/rotation/quota behavior STOPPED. Existing user logs not deleted. |
| 41 | APP_DEBUG=false behavior | LOCAL G and release clone use false; no public error-page verification performed. Validation/404/model-not-found/upload/application-exception HTTP response secrecy remains STOPPED. |
| 42 | Hostinger web-root requirement | Required document root is exact release `public/`; .env, vendor, private storage and application source must be outside served root. No account web-root configuration or deny-path HTTP checks performed. NEEDS HOSTINGER EVIDENCE. |
| 43 | Storage-link requirement | CMS assets use public/site/img directly. `public/storage` link concerns files served from storage/app/public when used. Existing deployment guide makes link conditional. Link creation, reachability, account symlink/open_basedir restrictions remain unqualified. |
| 44 | Clean install/build | Frozen tracked archive plus explicit draft source changes installed on ext4. Composer locked dev/no-dev optimized installs and platform checks passed. Node 22.14.0/npm 10.9.2, npm ci and two Vite builds passed; all four generated artifact SHA-256s identical across builds. Windows build artifacts untouched. |
| 45 | npm runtime/build classification | package.json declares all tools under dependencies, so npm --omit=dev is not a reliable exposure classification. Entry imports Jodit JS/CSS; Vite/Tailwind/PostCSS build assets; concurrently is referenced by composer dev command, shell-quote comes through concurrently, source-map-js through build processing. Built public/build consists of three CSS/JS assets plus manifest; no node_modules is copied there. Account web-root verification pending. |
| 46 | Migration deployment procedure | STOP/GO procedure proposed below; no production commands executed. Existing deployment guide references an older release identity and must not be used as proof of this candidate. Historical DDL rebuilds are nontransactional on MySQL; backup/restore readiness is required. |
| 47 | Backup/restore | G test copied one isolated durable reference's bytes and recorded SHA-256 for a planned restore. Logical backup/restore into fresh database, boot and resolved asset proof were STOPPED. **Backup/restore qualification not passed.** |
| 48 | Deployed-commit verification plan | Future release manifest must record immutable commit, lockfile hashes, build manifest/assets, migrated schema and media/DB backup hashes; verify locally/server-side. No new public version endpoint added. This branch has no qualifying commit or deployed release. |
| 49 | Hostinger limits/evidence | All account-specific engine/version/collation/modes, PHP web/CLI/ini, driver choices, tmp/permissions/quota/inodes/DB/timeouts/cron/SSH/symlink limits are NEEDS HOSTINGER EVIDENCE. Exact retrieval checklist below. |
| 50 | Saroj status | Historical status retained: ROOT CAUSE NOT PROVEN. No runtime evidence establishes a resolution. |
| 51 | EX-01 status | Historical status retained: ROOT CAUSE NOT PROVEN. No unrelated cleanup/relabeling. |
| 52 | MV-EX status | Historical status retained: ROOT CAUSE NOT PROVEN. No unsupported resolution claim. |
| 53 | G-01+ findings | G-01 A adapter gap, G-02 B slug mismatch, G-03 E/P1 reconnect invariant failure, G-04 C/G Windows move failure, G-05 F npm audit, G-06 G Hostinger unknowns, G-07 F test credential setup, G-08 F test-run overlap. Details below. |
| 54 | MySQL G suite | 48-test default run: 1 failure + 1 error, 722 assertions. Native instrumentation error was fixture authentication due CRLF password sourcing; corrected setup subsequently ran all 12 native tests successfully (71 assertions). Enhanced replacement/reconnect test reproduces 1 failure in 2 tests (21 assertions). No aggregate G PASS; reverse/random STOPPED. |
| 55 | Frozen SQLite regression | Final correction suite 48 passed/379 assertions; grouped R3.10/R3.11/R3.12/R4 plus Notice frozen probes 287 passed/2484 assertions; separate R4 23 passed/272 assertions. These passing subsets do not supersede the full-suite failure or G-03. |
| 56 | Full SQLite result | One default: **1845 passed, 1 failed, 39 G skips, 19444 assertions**, 737.82s. Failed GE-0R3.9 Branding case received upload-move validation error rather than expected transaction error; Windows log proves rename Access denied/code 5. Fresh random seed 556630817 attempt canceled before any test result after accidentally overlapping default; 2-byte log. No completed full random run, no green retry. Further execution STOPPED on E. |
| 57 | Broad MySQL result | Not run after G-03. Existing SQLite-specific SQL/parser tests are not claimed portable. Representative G routes/native matrix are the only MySQL application proof here. |
| 58 | Static/build | Pint dirty agent formatter passed; actual Composer autoload and selected PHP tests passed; two reproducible Linux Vite builds passed. No full static analysis or complete CI pass claimed. |
| 59 | Dependency audit | Composer locked audit: no advisories or abandoned packages. npm audit: 2 critical package entries (concurrently via shell-quote) + 1 high (source-map-js). Root advisories are command injection and source-map DoS. Build/tool exposure described; advisories not dismissed or fixed. Dependency files unchanged. |
| 60 | Changed production files | Modified provider, UploadTransactionAttempt (guard interface checks only), SQLite connection (interface declaration only), HasUniqueSlug; new shared guard interface + MySQL PDO/connector/connection. Exact list below. Frozen rollback manager/safety/asset trait untouched. |
| 61 | Commits | **No new commits.** HEAD remains frozen; draft source/tests/report retained for review. No push/merge. Original 25 assets rechecked unchanged by size/SHA-256; none staged. |
| 62 | Unresolved runtime P0/P1/P2 | G-03 P1 hard invariant violation is unresolved. Windows FS-01 repeatability failure remains an unresolved local gate; root cause unknown. No proof supports a clean frozen regression result or production readiness. |
| 63 | Hostinger-specific unknowns | Exact checklist below. Particularly native transaction instrumentation/read privileges are a new adapter capability gate; a shared-host account may not provide them. No fallback is permitted. |
| 64 | Production-readiness boundary | Draft only; neither production deployment nor GE-0Q release qualification authorized by these results. Account evidence, all stopped checks and runtime correction remain outstanding. |
| 65 | Final GE-0G decision | **FAILED — runtime correction required**, because G-03 is demonstrated locally. This is not merely BLOCKED on Hostinger unknowns. |
| 66 | Exact next phase | A separately authorized correction phase for category E/G-03, with failing regression preserved, then resume GE-0G and complete missing matrices/Hostinger evidence. Do not proceed to GE-0Q yet. |

## 3. Runtime and isolation record

- WSL Ubuntu 26.04, kernel `6.6.87.2-microsoft-standard-WSL2`, Linux x86_64. Disposable checkout/data live below `/var/tmp/ge0g-runtime` on Linux ext4, rather than `/mnt/c`.
- Docker Desktop's engine was unavailable. A standalone Docker 28.3.3 daemon used dedicated data/exec roots and socket below `/var/tmp/ge0g-runtime`, with bridge/iptables disabled. It did not use existing Desktop containers or their data.
- MySQL binds loopback `127.0.0.1:33067`, MySQL X disabled. Databases `ge0g_owner`, `ge0g_peer`, `ge0g_restore`, `ge0g_release` and generated accounts only. `ge0g_restore` was provisioned but restore proof was not executed.
- PHP image built from `php:8.4-fpm-bookworm`, digest `sha256:6bfef8e416977aa41f48e3e42a40c1e08050d24e4a938c6edb421400bff24601`; PHP 8.4.26, Composer 2.8.12. It adds pdo_mysql/pdo_sqlite/mbstring/intl/zip/gd using image build prerequisites. No project dependency changed.
- MySQL image digest `sha256:6ea90827b1100f8f2ae306a539f86d2c264a26ed435a2a9f75551dd5c3aeb242`; actual server 8.4.11.
- Node image `node:22.14.0-bookworm-slim`, digest `sha256:1c18d9ab3af4585870b92e4dbc5cac5a0dc77dd13df1a5905cea89fc720eb05b`.
- G tests assert the exact isolated database name/loopback host/port before destructive setup and require `GE0G_RUNTIME=1`. Default SQLite suite skips G tests. Public upload fixtures live in random storage/framework/testing roots and are deleted only by their own test teardown.
- Credentials and APP_KEY are not in phpunit.mysql.xml or this report. Private generated env/SQL files remain ignored under storage/app/ge0g-evidence; do not publish that directory wholesale. Linux credential files were mode 0600. No production credentials were used.

Native proof requires SELECT access to `performance_schema.threads`, `events_transactions_current`, `setup_instruments` and `setup_consumers`; enabled transaction instrument, global/thread instrumentation and current transaction consumer; instrumented current thread; consistent active event/native state. The local test-only administrator can temporarily disable a consumer for the negative test, restoring it in finally. Production should not run that mutation test. Persistent PDO sessions are explicitly unqualified. Only the `mysql` driver is wired to the draft adapter; `mariadb` is not.

MySQL defines per-thread transaction events and implicit commit boundaries; DDL must not be presumed transactional. See the primary [MySQL 8.4 transaction instrumentation documentation](https://dev.mysql.com/doc/refman/8.4/en/performance-schema-transaction-tables.html) and [current transaction event table](https://dev.mysql.com/doc/refman/8.4/en/performance-schema-events-transactions-current-table.html). MariaDB having a similarly named table does not establish adapter compatibility; see its [transaction event table documentation](https://mariadb.com/docs/server/reference/system-tables/performance-schema/performance-schema-tables/performance-schema-events_transactions_current-table).

### Test coverage boundaries

| Invariant area | Exercised local MySQL evidence | Remaining gap |
| --- | --- | --- |
| RV-17, physical commit ownership | Guarded real root commit, direct native commit + replacement rejection | Full independent native commit fault matrix |
| RV-18/20/30, same/new/foreign root | Native/framework replacement providers; prepared SQL, DDL, direct PDO replacement | Reconnect **fails**; connection loss untested |
| RV-19, durable completion | afterCommit opens fresh root and throws; original bytes/reference remain | Exhaustive durable callback ordering |
| RV-21/24/26, owner/registration/query pinning | Distinct named peer PDO and default drift with shared durable reference | Full callback owner-selection and mutation-owner variants |
| RV-23, balanced child | Committing listener opens then rolls back child; original root proceeds | Full listener/destructor combinations |
| RV-27/28 | Category image replacement and Notice destruction within caller root, caller rollback, SHA-256 | Broader fields/exception variants |
| RV-29 | Complete retiring rollback callback batch creates reference that must retain bytes | Every retirement/listener permutation |
| DB/file hard invariant | Testimonial real upload/replace/destroy, shared paths, peer, callback references | G-03 invalidates overall qualification |

## 4. Findings and retained failures

| ID | Classification / severity | Reproduction, cause and disposition |
| --- | --- | --- |
| G-01 | A — P1 qualification blocker in frozen MySQL support | Frozen source requires TracksUploadTransactionContinuity but registers only SQLite connector/connection. Ordinary MySQL PDO has no acceptable continuity proof. Draft server-event adapter added; native controls pass, complete application qualification fails for independent G-03. No bypass/fallback. |
| G-02 | B — P2 semantic mismatch | Under utf8mb4_unicode_ci, mixed-case/accent-equivalent current/historical slug collisions compare equal in SQL but strict PHP membership can report free. Draft driver-specific native equality candidate checks correct this; MySQL case/accent/history and long-byte writes pass. Existing slug records unchanged; final release regression incomplete. |
| G-03 | E — **P1, unresolved** | Direct original PDO commit → DB reconnect → manager rollback callbacks delete original image while independent PDO still sees committed reference. Expected durable reference always has matching bytes; actual missing bytes immediately after reconnect. Frozen code path proven above. **STOP; no architecture correction attempted.** |
| G-04 | C/G — local repeatability gate, root cause unknown | Full SQLite default Branding case failed before intended transaction scenario: source→reserved destination rename reports Access denied/code 5. No proof of why Windows refused rename. Keep **FS-01 — ROOT CAUSE NOT PROVEN**. Not a green full suite; no rerun to erase failure. Limited Linux move matrix did not reproduce it. |
| G-05 | F — open dependency audit | Locked npm reports critical shell-quote/concurrently and high source-map-js; current import/script graph places them in developer/build tooling, not app entry imports. Account document root and broader reachable tool execution not proven. No dependency change permitted/performed. Do not equate build-only classification with advisory resolution. |
| G-06 | G — NEEDS HOSTINGER EVIDENCE | Engine/version, web/CLI parity, modes/collation, effective drivers, temp/limits/permissions and native instrumentation are unknown. Exact checklist below. Independent of G-03. |
| G-07 | F — resolved isolated fixture error | Instrumentation-control account initially absent; subsequent password source retained CR from a Windows CRLF env file. Bash source now removes CR; isolated admin provisioned. All 12 native tests pass including unavailable-witness/primary PDO exception preservation. Earlier failed logs retained; no production fix inferred. |
| G-08 | F — orchestration interruption recorded | A full SQLite random command was started while default was running, then canceled before any test result. This overlap is disclosed; default failure's evidence is rename/code 5, not a proven interference diagnosis. No valid random-suite result. E stop prevented replacement run. |

The npm audit advisories describe [shell-quote command injection](https://github.com/advisories/GHSA-pqg4-j6r4-53mv) and [source-map-js denial of service](https://github.com/advisories/GHSA-68fv-2mgg-jv7q). The audit JSON records 2 critical package entries and 1 high; these correspond to two root advisories, not three distinct exploits.

Windows full-suite log identifies failed test `Ge0r39TrueCommitBoundaryNativeContinuityTest::test_branding_committing_rejection_preserves_the_listener_native_boundary` at line 885 (the displayed test name is truncated by Artisan). Expected reentrant-ownership rejection; received controlled upload validation error. Existing application log at `storage/logs/laravel.log` records the failed move with application timestamp 2026-10-08 21:37:28, line 617420 at capture. Relevant message: `rename(...): Access is denied (code: 5)`. Log timezone is not presumed Hostinger timezone. Original source fixture was `storage/framework/testing/ge0r39-fdbcb37978d437c0/source-c777581fd2cb6f1e.png`; reserved destination `site/img/1791495448_Uav8Z.png`. No log purging performed.

### Retained execution record

| Run | Result |
| --- | --- |
| SQLite final correction | 48 passed, 379 assertions |
| SQLite grouped R3.10/R3.11/R3.12/R4 and Notice probes | 287 passed, 2484 assertions |
| SQLite R4 singular after collation draft | 23 passed, 272 assertions |
| Initial native audit | 10 passed, 58 assertions |
| G preflight singular | 4 passed, 371 assertions; Artisan wrapper also produced duplicate --configuration warnings, so not labeled a warning-free full G run |
| Earlier 7 G application cases | 7 passed, 56 assertions |
| Expanded G before final fixture corrections | Failed fixture setup/expectations; retained as development history, not final qualification |
| 48-case G default | 1 failure, 1 error, 722 assertions; [retained log](storage/app/ge0g-evidence/g-default-before-diagnostic.log) |
| Corrected native-control singular | 12 passed, 71 assertions; [native log](storage/app/ge0g-evidence/g-native-final.log) |
| Enhanced reconnect singular | 2 tests, 21 assertions, 1 invariant failure; [reconnect log](storage/app/ge0g-evidence/g-stop-reconnect.log) |
| Full SQLite default | 1845 passed, 1 failed, 39 skipped, 19444 assertions; [full log](storage/app/ge0g-evidence/sqlite-full-default.log) |
| Full SQLite random | Canceled, seed 556630817, no test results; not completed |
| G reverse/random | Not executed after default failure/E stop; planned random seed 1846372059 never produced a result |
| Broad MySQL, full Linux SQLite, HTTP/FPM | STOPPED, not qualified |
| Composer locked dev/no-dev installs/platform | Passed; [release install](storage/app/ge0g-evidence/release-install.log), [platform check](storage/app/ge0g-evidence/release-platform.log) |
| Clean MySQL production-style migration/cache commands | Passed commands, 54 migrations; [release migration log](storage/app/ge0g-evidence/release-migrate.log); no cached HTTP request claim |
| npm ci / two builds / hash comparison | Passed; [build log](storage/app/ge0g-evidence/npm-build.log), [artifact hashes](storage/app/ge0g-evidence/linux-build.sha256) |
| Pint dirty agent | Passed after final diagnostic test edit |

Sandbox child-PHP bootstrap failed on an initial test launch before test execution; rerunning under the approved local PHP execution context started tests normally. This tool/bootstrap boundary is distinct from FS-01's real rename failure.

## 5. Exact remaining Hostinger evidence checklist

Retrieve these facts through the account/control panel/SSH or a private controlled staging diagnostic. This list is a retrieval requirement, not authorization for this agent to access or modify production. Redact passwords, keys, tokens, cookies, recovery codes and private user data.

1. **Database identity:** `SELECT VERSION(), @@version_comment;` record MySQL versus MariaDB and exact patch version. Record `@@sql_mode`, `@@global.sql_mode`, `@@transaction_isolation` (or server-specific equivalent), `@@default_storage_engine`, `@@foreign_key_checks`, `@@autocommit`, `@@character_set_server`, `@@collation_server`, `@@character_set_connection`, `@@collation_connection`. Retrieve actual database/table/slug-column collations, engines, unique indexes and FK definitions; session values must be obtained under the application's connection configuration.
2. **Native proof capability:** read-only evidence that application credentials can SELECT the four performance_schema tables used above; `@@performance_schema`, transaction instrument ENABLED, global/thread/events_transactions_current consumer ENABLED, current thread INSTRUMENTED, and a distinct active transaction event in an isolated staging transaction. Do not enable consumers, grant privileges or mutate production for this check. If unavailable, the draft adapter fails closed; record the denied query/error. MariaDB needs a separate adapter/runtime qualification and must not be assumed equivalent.
3. **CLI PHP:** SSH `command -v php`, `php -v`, `php --ini`, `php -m`; Composer version and actual PHP executable/version it uses; `composer check-platform-reqs --no-dev` against the candidate's installed lock. Record exact available PHP 8.4 binary for cron/Artisan. Requirement is PHP 8.4.x, not a guessed Hostinger path.
4. **Web/FPM PHP:** hPanel domain PHP selection plus actual private staging request evidence for PHP_VERSION/PHP_SAPI, loaded/scanned ini, extensions, timezone, FPM identity, OPcache/version/settings and effective ini. Compare with CLI. Avoid a public phpinfo page or env dump; remove any private temporary diagnostic afterward.
5. **PHP/web limits:** effective memory_limit, max_execution_time, max_input_time, upload_max_filesize, post_max_size, max_file_uploads, upload_tmp_dir, sys_temp_dir, file_uploads, open_basedir, disabled functions and FPM/proxy request timeout/body limits. Capture tmp directory existence/owner/mode/traversal/write access for FPM, quota/free space, cleanup policy and lifecycle; configuration screenshots alone do not establish delivered upload behavior.
6. **Filesystem/account limits:** deployed document root and canonical paths, filesystem/mount type if discoverable, FPM/CLI uid/gid, ownership/modes/ACLs and actual write/traverse access for storage/framework, logs, bootstrap/cache, public/site/img (course/testimonial/notice/teacher/branding/vault subpaths) and storage/app/public if used. Retrieve symlink support/restrictions, storage quota/usage, inode quota/usage, relevant temp mount boundaries, DB storage/connection/packet limits and account CPU/process limits.
7. **Explicit production driver decision:** intended CACHE_STORE, SESSION_DRIVER, SESSION_ENCRYPT, QUEUE_CONNECTION, QUEUE_WORKER_STRATEGY and any external service capabilities. `.env.example`/config defaults are database evidence only; the account owner's intended choices must be recorded. Queue worker strategy needs actual cron/worker feasibility and mail-delivery requirements.
8. **Environment presence/settings:** APP_ENV, APP_DEBUG=false, exact HTTPS APP_URL, APP_KEY presence/stability only, DB host/port/name/user/password presence only, filesystem driver, logging destination/level/retention, mail host/port/encryption/from and credential presence, reCAPTCHA key/secret presence and bypass false. Do not include secret values in returned evidence.
9. **Cron/SSH:** plan supports SSH and cron, exact schedule command working directory and verified PHP 8.4 binary, every-minute availability, process/execution limits, overlap-lock support for selected cache store, actual run/error logs and failed-job retention. Database/cron template implies `schedule:run` every minute; no guessed account path.
10. **Web-root isolation:** evidence requests serve only candidate public/ and do not expose .env, vendor, private storage, source or node_modules; HTTPS/canonical origin, writable upload serving and conditional public/storage link verified. Record account-specific rewrite restrictions.
11. **Recovery/release evidence:** final immutable commit/manifest and installed lock/build hashes, DB plus referenced media backup locations/permissions/hashes, isolated restore result, migration permissions/time limit/maintenance window and named rollback decision owner. This evidence is pending a corrected candidate, not this draft.

These account facts must be followed by the stopped local/staging behavior checks: FR-01/FPM uploads and error responses, web/CLI permission parity, production-driver cache invalidation/failures, sessions/login/CSRF/logout, cron/jobs/mail, complete peer uncertainty matrix, full migration/schema/rollback rehearsal, backup/restore, broad MySQL and sequential full SQLite default/fresh-random regression. Hostinger evidence alone cannot substitute for these tests.

## 6. Deployment/recovery design only

No deployment is approved. After category E correction and a passing GE-0G result, propose this concrete sequence for release approval:

1. Record exact corrected release commit, lock/build hashes, runtime/driver facts and tested configuration; ensure no untracked user assets are accidentally included.
2. Back up database, referenced public media, private storage and current release; preserve APP_KEY privately. Restore into a separate database/filesystem and verify application boot plus representative reference SHA-256s before relying on backups.
3. Decide maintenance/write suspension and rollback criteria. Deploy exact artifact, install from composer.lock with no-dev/optimized autoload under verified PHP 8.4, copy verified off-host build or use npm ci/build in an approved build environment.
4. Set verified environment, clear stale Laravel caches, run `migrate --force` (never migrate:fresh/seed against production), rebuild config/routes/views and reload relevant PHP workers/OPcache under the approved account procedure.
5. Verify deployed manifest, schema migration count, public/error/login/upload/cache/session/scheduler/mail smoke checks and reference bytes. Decide continue/rollback from recorded criteria. Prefer tested DB/media restoration if data-destructive/nontransactional DDL makes down-migration unsafe; do not promise universal rollback.

The existing HOSTINGER_DEPLOYMENT_GUIDE.md remains an input to later reconciliation: its release identity differs from this frozen/G identity. No edits to that historical release guide were made.

## 7. Draft files and fingerprints

Modified production files:

- `app/Providers/AppServiceProvider.php`: MySQL connector/connection registration.
- `app/Support/UploadTransactionAttempt.php`: concrete SQLite guard checks replaced by shared guard interface; frozen algorithm retained.
- `app/Support/UploadTransactionSqliteConnection.php`: implements shared guard interface; executable SQLite behavior retained.
- `app/Traits/HasUniqueSlug.php`: MySQL/MariaDB collision candidate equality follows native collation; SQLite behavior retained.

New production draft files: `app/Support/GuardsUploadTransactionCommit.php`, `UploadTransactionMySqlConnection.php`, `UploadTransactionMySqlConnector.php`, `UploadTransactionMySqlPdo.php`.

New qualification files: `phpunit.mysql.xml`; `tests/Feature/Ge0gNativeRuntimeTest.php`, `Ge0gRuntimePreflightTest.php`, `Ge0gMySqlApplicationTest.php`; this report. New files were generated with Artisan where applicable and formatted. No dependency, migration, historical production architecture or frontend source change.

Locked fingerprints match Windows repository and Linux release clone:

- composer.lock: `c09827b1a1593405cbfe739cff085b0af4add386a008cc7a4652eb34d5bbfffc`
- package-lock.json: `938c1434cb40f890edeeba072d8c1d3abd1a5d378e828365c8cda0a2b2b52bcc`

Original 25 user assets: 25/25 unchanged in final size/SHA-256 check; [verification](storage/app/ge0g-evidence/final-asset-check.json). They were never staged. Draft files are intentionally uncommitted following the category E stop, not silently accepted into the frozen baseline. Non-secret evidence lives under ignored storage/app/ge0g-evidence and is not a durable Git artifact; preserve selected logs separately if archiving this workspace, excluding generated credential/env/SQL files.

The isolated containers/daemon are stopped after evidence capture; ext4 test data and local evidence are retained for review. Nothing was deployed.

GE-0G RUNTIME PARITY FAILED — RUNTIME CORRECTION REQUIRED
