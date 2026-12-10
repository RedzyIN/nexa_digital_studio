# FINAL AUDIT REPORT — Nexa Digital Studio

Date: 10 December 2026
Scope: hardening, credential cleanup, Laragon compatibility, test cleanup, documentation, and validation.
No deployment was performed. No feature was added. No database structure was changed.

## 1. Executive Summary

The project runs on Laragon with PHP 8.3.37 and MySQL 8.4.3. The database regression, HTTP regression,
static checks, Tailwind build, and a real-browser audit all passed.

| Area | Status |
|---|---|
| Database regression (10 checks) | PASS |
| HTTP regression (57 checks) | PASS |
| PHP lint (all files) | PASS |
| JavaScript syntax check | PASS |
| Tailwind production build | PASS |
| Browser audit at 390x844, 768x1024, 1440x900 | PASS (211/211) |
| Test cleanup | PASS |
| Laragon PHP built-in server | PASS |
| Laragon Apache virtual host | NOT VERIFIED |
| Credential cleanup in working tree | PASS |
| Credential cleanup in Git history | FAIL (old value still in history; rotation required) |

One plaintext test-account password was in `AUDIT_REPORT.md`. It is removed from the file.
The old value remains in Git commit `6343c34`. Git history was not rewritten, because that needs
your approval. Treat that password as leaked and rotate it.

## 2. Security Audit

Findings:

1. `AUDIT_REPORT.md` contained the plaintext password of the audit account `audit@nexadigital.example`.
   Fix: the sentence no longer holds a password. It now says the credentials were rotated and the
   account must be removed before deployment.
2. The audit account does not exist in the local database. The `admins` table held only
   `admin@example.com` before this audit and holds only that account after it. No account was deleted
   that belonged to the project owner.
3. No API key, token, or other secret was found in the repository.
4. `.env` is not tracked by Git. `.gitignore` already lists `.env`, and `git ls-files` shows only
   `.env.example`. No `.env` file was ever committed.
5. `.env.example` holds placeholders only, for database host, port, name, user, and an empty password.
6. Two temporary admin accounts were created for this audit (one for the HTTP test, one for the browser
   test) and both were deleted with SQL after use. The `admins` table is back to one row.
7. Application code has no absolute XAMPP path. XAMPP paths appear only in README examples.

Git history note: `AUDIT_REPORT.md` entered the repository in commit `6343c34`, so the old password is
still readable in history. Removing it from the current file does not make it secret again.
Rewrite history only if you accept the consequences, then rotate the password anyway.

Safe SQL to remove an audit account on another environment (run it yourself):

```sql
DELETE FROM admins WHERE email = 'audit@nexadigital.example';
SELECT id, email, last_login_at FROM admins;
```

## 3. Laragon Compatibility

Environment used for this audit:

| Item | Value |
|---|---|
| Laragon location | `D:\laragon` (not `C:\laragon` on this machine) |
| PHP | 8.3.37 (NTS, VS16 x64), CLI and built-in server |
| PHP extensions | `PDO`, `pdo_mysql`, `fileinfo`, `mbstring`, `session`, `openssl` present |
| Database server | MySQL 8.4.3 at `D:\laragon\bin\mysql\mysql-8.4.3-winx64` |
| Port | 3306, one server only, no XAMPP conflict on this machine |
| Project path | `D:\wok\nexa_digital_studio` |

Results:

- `.env` values load through `Env::load()`, and `Database::connection()` connects to
  `nexa_digital_studio` on `127.0.0.1:3306`.
- `php -S 127.0.0.1:8000 -t public` served every page used by the HTTP and browser tests. This method
  is verified.
- The Laragon Apache virtual host was not tested: Apache was not running (port 80 closed) and no
  virtual host was configured for this folder. The README now documents the virtual host with a
  document root on `public/`.
- No code depends on XAMPP paths. Only the README examples mention them, and Laragon is now the
  primary guide.

Port 3306 note: if XAMPP and Laragon both run MySQL, only one can hold the port. Stop one server, or
change `DB_PORT` in `.env`. Nothing was changed in your system configuration.

## 4. Test Cleanup

`tests/http_test.sh` cleanup was incomplete. It removed only cookie files. A stopped or failed run could
leave rows in four tables and files in `storage/uploads`.

Changes:

1. Each run now uses a unique stamp with the process ID, for example `test-service-<stamp>`,
   `test-project-<stamp>`, `xss-test-<stamp>`, and `http.test.<stamp>@example.com`.
2. Cleanup runs from a `trap` on `EXIT`, `INT`, and `TERM`, so it also runs on failure and on Ctrl+C.
3. Cleanup deletes only rows that match those unique identifiers. No `TRUNCATE`, no seed data, no other
   user data.
4. Cleanup removes uploaded service images and project thumbnails by reading their file names from the
   test rows, and it refuses names that contain path separators.
5. Valid and invalid upload files now live in a system temporary folder and are removed with it.
6. Cookie files and the temporary folder are always removed.
7. Upload paths are converted with `cygpath -m`, because the Windows `curl` build cannot read a `/tmp`
   path for `-F file=@`. Without this, three upload checks failed on Laragon.

Evidence from this audit:

- A run with upload failures (before the `cygpath` fix) left the tables at exactly the seed counts
  (5 services, 4 portfolio projects, 6 FAQs, 4 messages) and `storage/uploads` held only `.gitkeep`.
- Two full runs after the fix passed 57 of 57 each, with the same counts and no leftover rows or files.
- No `nexa-test-*` file was left in the repository.

## 5. Test Results

| Test | Result | Notes |
|---|---|---|
| `php -v`, `php -m` | PASS | PHP 8.3.37; required extensions present |
| Database connection | PASS | MySQL 8.4.3, database `nexa_digital_studio` |
| `php tests/database_test.php` | PASS | 10 of 10 checks |
| `bash tests/http_test.sh` (run 1) | PASS | 57 passed, 0 failed |
| `bash tests/http_test.sh` (run 2) | PASS | 57 passed, 0 failed, no duplicate data |
| PHP lint, all PHP files | PASS | No syntax error |
| `node --check`, all JavaScript files | PASS | No syntax error |
| `npm run build:css` | PASS | Build finished, CSS unchanged |
| Browser audit, 17 pages at 3 sizes | PASS | 211 of 211 checks |
| Laragon Apache virtual host | NOT VERIFIED | Apache not running, no vhost configured |
| Git history credential removal | NOT VERIFIED | Not rewritten; needs your approval |

Browser audit checks per page and size: horizontal overflow, broken images, failed requests, and console
errors. Interaction checks: mobile navigation, FAQ accordion, admin login, user dropdown, delete modal,
logout, and dashboard protection after logout.

## 6. Responsive Audit

Viewports: mobile 390x844, tablet 768x1024, desktop 1440x900. Real Chrome, headless, over the DevTools
protocol.

| Area | Result |
|---|---|
| Horizontal overflow | 0 px on all 17 pages at all 3 sizes |
| Broken images | 0 |
| Failed same-origin requests | 0 |
| Console errors | 0 |
| Public mobile navigation | Opens and closes, no overflow while open |
| FAQ accordion | Toggles `aria-expanded` and hides the panel |
| Admin sidebar and tables | No page overflow; tables keep their scroll container |
| Delete modal at 390 px | Opens, fits, closes |
| Admin dropdown | Opens, closes on outside click |
| Login and logout | Redirects correct; dashboard blocks guests afterwards |

## 7. Files Changed

| File | Change | Reason |
|---|---|---|
| `AUDIT_REPORT.md` | Removed the plaintext test password; added a note that Laragon results are in this report. | A password must not stay in the repository. |
| `tests/http_test.sh` | Added full cleanup with traps, unique identifiers, upload-file removal, system temporary folder, and Windows path handling. | Tests must not leave data or files, must run repeatedly, and must work on Laragon. |
| `README.md` | Laragon is now the main guide with virtual host and built-in server methods; XAMPP kept as an alternative; added system requirements, `.env`, upload location, test and cleanup notes, and a deployment checklist. | Docs were XAMPP-specific and did not describe the final project state. |
| `FINAL_AUDIT_REPORT.md` | New file. | Final audit record. |

`.env.example` was checked and holds placeholders only, so it was not changed. `public/assets/css/app.css`
was rebuilt and produced identical output, so Git shows no change.

## 8. Remaining Issues

1. Rotate the old audit password. It is still in Git history. This needs your action, or your approval
   for a history rewrite.
2. The Laragon Apache virtual host path is not verified, because Apache was not running. Start Apache,
   add the vhost from the README, then open `http://nexa.test`.
3. A second copy of the project exists at `D:\laragon\www\nexa_digital_studio`. It is a separate copy,
   not a link. Update it from this repository before you test the virtual host there, or Apache will
   serve stale files.
4. `admin@example.com` still uses its current password. Create a new admin with a strong password and
   remove the example account before deployment.
5. Browser interaction coverage did not include search, filter, pagination clicks, image preview, or
   message status change as new browser actions. These passed in the HTTP tests and in the earlier
   XAMPP browser audit.
6. The README uses `D:\laragon` only as an example. Replace it with your own Laragon drive if needed.

## 9. Final Assessment

The project is functionally ready for the deployment phase. Every automated test in scope passed on
Laragon, and cleanup now leaves the database and upload folder at their seed state.

Before deployment, do these steps:

- Rotate the old audit password and remove any audit account.
- Configure the production `.env` and the `public/` document root.
- Enable HTTPS.
- Confirm the Apache virtual host on your machine.

Status: PASS with the remaining manual items above. Laragon Apache virtual host: NOT VERIFIED.
Git history credential removal: NOT VERIFIED.
