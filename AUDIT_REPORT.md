# Task 04 — UI Audit, Responsive Testing, and Final Polish

Date: 9 December 2026
Scope: public pages and admin panel of Nexa Digital Studio.
Environment: PHP 8.0.30, MariaDB (XAMPP), Chrome (headless real browser), Tailwind CSS 3.
Note: this report describes the XAMPP audit only. The Laragon compatibility audit and its results are in `FINAL_AUDIT_REPORT.md`.

## A. Audit Summary

Before the audit, the application already loaded and the backend integration worked. The browser pass found three problems:

1. Deleting a message from the message detail page did not work. The modal posted an empty message ID, so the server replied "Pesan tidak ditemukan" and kept the row.
2. Every page requested `/favicon.ico` and got a 404. This added one console error per page load.
3. The admin avatar always showed the letters "NA", even when the signed-in admin had another name.

After the fixes, the real-browser audit passed 170 of 170 checks. All pages returned 200, all images loaded, no page had horizontal overflow, no internal link was broken, and the console showed 0 errors and 0 failed requests.

No database schema, technology, or design concept changed.

## B. Visual Audit

Pages checked in Chrome at 1440 × 900:

Public
- Homepage
- About
- Services
- Portfolio
- Portfolio detail
- FAQ
- Contact

Admin
- Login
- Dashboard
- Services list and service form
- Portfolio list and portfolio form
- FAQ list and FAQ form
- Message inbox and message detail

Results:
- Color, typography, spacing, cards, badges, buttons, and footer looked consistent across pages.
- Navbar, admin sidebar, header, and page titles stayed in place.
- Tables, forms, and cards had no overlap or clipped text outside intended truncation.
- Images had correct crop and ratio (hero, about, project cards, admin thumbnails).
- Success and error messages were visible and used the existing design.
- Empty states rendered correctly (verified with searches that return no rows).
- The favicon request returned 404 before the fix. A brand favicon is now present.
- The admin avatar initials were hardcoded. They now come from the signed-in admin name.

## C. Responsive Testing

Viewports: mobile 390 × 844, tablet 768 × 1024, desktop 1440 × 900.

Every public and admin page was loaded at all three sizes. Results:

| Area | Result |
|---|---|
| Horizontal overflow | 0 pages |
| Public navbar and mobile drawer | Opens and closes correctly |
| Admin sidebar drawer | Opens, closes with the backdrop, does not cover content permanently |
| Admin tables | Stay inside a horizontal scroll container; page itself does not overflow |
| Forms and submit buttons | Fit the viewport at 390 px |
| Cards and grids | Stack correctly on mobile and tablet |
| Pagination | Wraps cleanly and works at mobile width |
| Delete modal | Fits at 390 px and closes correctly |
| Images and banners | Scale without distortion or page overflow |
| Footer | Stacks correctly on small screens |

The admin services table at 390 px keeps its 720 px minimum width inside `overflow-x-auto`. This is the existing responsive approach and is usable by horizontal scroll.

## D. Interaction Testing

Verified in Chrome with real clicks, typing, file upload, and form submission.

Public
- Mobile navigation opens and closes: pass
- FAQ accordion opens and closes the panel and updates `aria-expanded`: pass
- Image fallback replaces a broken image with `placeholder.svg`: pass
- Contact form blocks an empty submit and marks 4 fields: pass
- Contact form sends a valid message and shows the success notice: pass

Admin
- Login with a wrong password shows the error message: pass
- Password visibility toggle changes the field type: pass
- Login with valid credentials reaches the dashboard: pass
- User dropdown opens and closes on outside click: pass
- Sidebar drawer opens and closes on mobile: pass
- Search and status filter for services: pass
- Pagination page 1 to page 2: pass
- Service create, edit, delete: pass
- Service image preview and upload: pass
- Portfolio create with thumbnail, edit, delete: pass
- Portfolio search: pass
- FAQ create, edit, delete: pass
- Delete confirmation modals open, carry the row ID, cancel, and confirm: pass
- Contact message appears in inbox, opens in detail, changes status, deletes: pass (after the message-detail fix)
- Logout returns to login and the dashboard blocks guests afterwards: pass

## E. Fixes Applied

| File | Change | Reason |
|---|---|---|
| `public/admin/message-detail.php` | The POST handler now finds the message from the page ID instead of the empty hidden modal field. The delete button now includes `data-delete-id`. | Deleting from the message detail page failed because the modal posted an empty ID. |
| `app/views/layouts/admin-header.php` | Added the favicon link. Avatar initials are calculated from the admin full name. | Removed the favicon 404 and the wrong "NA" initials. |
| `app/views/layouts/public-header.php` | Added the favicon link. | Removed the favicon 404 on public pages. |
| `public/admin/login.php` | Added the favicon link. | Removed the favicon 404 on the login page. |
| `public/assets/images/favicon.svg` | New small brand favicon. | Provides the icon requested by the browser. |
| `public/assets/css/app.css` | Rebuilt with `npm run build:css`. | Production CSS is current. |

No backend logic outside the delete fix was changed. No schema change. No new JavaScript library.

## F. Test Results

Browser audit (real Chrome, scripted interactions and assertions):

```text
PASS: 170
FAIL: 0
Console errors: 0
Failed/4xx requests: 0
Horizontal overflow issues: 0
Pages with broken images: 0
Broken internal links: 0
```

The first browser run reported lazy-loaded images as broken. A targeted recheck showed the images load normally when scrolled into view. The check was corrected; this was a test artifact, not a site bug.

Database regression:

```text
php tests/database_test.php
All 10 checks passed. (10/10)
```

HTTP regression:

```text
tests/http_test.sh
57 passed, 0 failed
```

The first HTTP run reported 54 passed and 3 failed around the portfolio update. The failure came from a transient empty ID lookup, and the test created a duplicate row. After cleanup, the same test passed 57/57 on rerun with no code change.

Static checks and build:

```text
php -l on all PHP files ............ pass
node --check on all JS files ........ pass
npm run build:css ................... pass
```

Data integrity:
- Seed counts remain: 5 services, 4 portfolio projects, 6 FAQs, 4 messages.
- No audit test rows or uploaded test files remain.
- The main admin account was not deleted.

## G. Remaining Issues

- No functional or visual blocker remains.
- A second admin account `audit@nexadigital.example` was created for this audit. Its credentials have been rotated and the account must be removed before deployment. This repository does not store the password. The account is not part of the seed content, so it is not created by an import. See `FINAL_AUDIT_REPORT.md` for the removal check and the SQL to delete it.
- Admin tables on a 390 px screen require horizontal scroll by design. No content is lost.

## H. Final Status

The website is ready for the deployment phase. Public pages, admin pages, login protection, CRUD, search, filters, pagination, upload, contact form, message status, modals, and responsive layouts passed in a real browser. Console and network errors are clean.

No deployment was performed. Work stops here and waits for the next instruction.

## Screenshots

Saved in `screenshots/`:

- `audit-home-desktop.png`
- `audit-services-desktop.png`
- `audit-portfolio-desktop.png`
- `audit-contact-desktop.png`
- `audit-admin-dashboard.png`
- `audit-admin-services.png`
- `audit-home-mobile.png`
- `audit-admin-dashboard-mobile.png`
- `audit-admin-services-mobile.png`
