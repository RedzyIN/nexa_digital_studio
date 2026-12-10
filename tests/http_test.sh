#!/usr/bin/env bash

set -u

BASE="${BASE_URL:-http://127.0.0.1:8000}"
EMAIL="${NEXA_ADMIN_EMAIL:?Set NEXA_ADMIN_EMAIL}"
PASSWORD="${NEXA_ADMIN_PASSWORD:?Set NEXA_ADMIN_PASSWORD}"
MYSQL="${MYSQL_BIN:-mysql}"
MYSQL_ARGS="${MYSQL_ARGS:--u root}"
COOKIE="$(mktemp)"
MESSAGE_COOKIE="$(mktemp)"
TMP_DIR="$(mktemp -d)"
PASSED=0
FAILED=0
STAMP="$(date +%Y%m%d%H%M%S)-$$"
SLUG="test-service-${STAMP}"
PROJECT_SLUG="test-project-${STAMP}"
XSS_SLUG="xss-test-${STAMP}"
FAQ_QUESTION="Pertanyaan uji ${STAMP}?"
FAQ_SORT_QUESTION="Pertanyaan urutan uji ${STAMP}?"
MESSAGE_EMAIL="http.test.${STAMP}@example.com"
UPLOAD_FILE="${TMP_DIR}/upload.png"
INVALID_FILE="${TMP_DIR}/invalid.png"
UPLOAD_DIR="${UPLOAD_DIR:-$(cd "$(dirname "$0")/.." && pwd)/storage/uploads}"

# curl on Windows is a native build, so it cannot open a /tmp path for -F file=@.
# cygpath -m keeps the path readable by both bash and Windows curl.
if command -v cygpath > /dev/null 2>&1; then
  UPLOAD_FILE="$(cygpath -m "$UPLOAD_FILE")"
  INVALID_FILE="$(cygpath -m "$INVALID_FILE")"
fi

# Run one SQL statement and ignore the result. Used by cleanup only.
db_exec() {
  $MYSQL $MYSQL_ARGS nexa_digital_studio -e "$1" > /dev/null 2>&1
}

# Remove uploaded files that belong to this test run, and only those.
remove_upload_files() {
  local name

  for name in "$@"; do
    case "$name" in
      ''|NULL) continue ;;
      */*|*\\*) continue ;;
    esac

    [ -f "$UPLOAD_DIR/$name" ] && rm -f "$UPLOAD_DIR/$name"
  done
}

# Remove every database row, uploaded file, cookie and temporary file that this
# run created. The unique STAMP keeps seed data and real user data out of reach.
cleanup() {
  local exit_code=$?
  trap - EXIT INT TERM HUP

  local image_paths
  image_paths="$(
    db_scalar "SELECT image_path FROM services WHERE slug IN ('$SLUG', '$SLUG-2', '$XSS_SLUG') AND image_path IS NOT NULL
               UNION ALL
               SELECT thumbnail_path FROM portfolio_projects WHERE slug LIKE '$PROJECT_SLUG%' AND thumbnail_path IS NOT NULL" 2>/dev/null
  )"

  local name
  while IFS= read -r name; do
    remove_upload_files "$name"
  done <<< "$image_paths"

  db_exec "DELETE FROM portfolio_projects WHERE slug LIKE '$PROJECT_SLUG%'"
  db_exec "DELETE FROM faqs WHERE question IN ('$FAQ_QUESTION', '$FAQ_SORT_QUESTION')"
  db_exec "DELETE FROM faqs WHERE question LIKE 'Pagination test $STAMP%'"
  db_exec "DELETE FROM services WHERE slug IN ('$SLUG', '$SLUG-2', '$XSS_SLUG')"
  db_exec "DELETE FROM contact_messages WHERE email = '$MESSAGE_EMAIL'"

  rm -rf "$TMP_DIR"
  rm -f "$COOKIE" "$MESSAGE_COOKIE"

  exit "$exit_code"
}

trap cleanup EXIT INT TERM HUP

check() {
  local label="$1"
  local condition="$2"

  if [ "$condition" = "1" ]; then
    echo "[PASS] $label"
    PASSED=$((PASSED + 1))
  else
    echo "[FAIL] $label"
    FAILED=$((FAILED + 1))
  fi
}

status() {
  curl -s -o /dev/null -w "%{http_code}" "$@"
}

csrf() {
  local page="$1"
  local jar="$2"

  curl -s -b "$jar" -c "$jar" "$BASE/$page" | grep -o 'name="csrf_token" value="[^"]*"' | head -1 | sed 's/.*value="//; s/"$//'
}

db_scalar() {
  $MYSQL $MYSQL_ARGS -N -B nexa_digital_studio -e "$1"
}

check "Homepage returns 200" "$([ "$(status "$BASE/index.php")" = "200" ] && echo 1 || echo 0)"
check "Services page shows database content" "$(curl -s "$BASE/services.php" | grep -q 'Website Development' && echo 1 || echo 0)"
check "Unknown portfolio slug returns 404" "$([ "$(status "$BASE/portfolio-detail.php?slug=missing-${STAMP}")" = "404" ] && echo 1 || echo 0)"
check "Dashboard blocks guests" "$([ "$(status "$BASE/admin/index.php")" = "303" ] && echo 1 || echo 0)"
check "Favicon file is served as PNG" "$([ "$(curl -s -o /dev/null -w '%{http_code}|%{content_type}' "$BASE/assets/images/favicon.png")" = "200|image/png" ] && echo 1 || echo 0)"
check "Public pages declare a PNG favicon" "$(curl -s "$BASE/index.php" | grep -q 'rel="icon" href="assets/images/favicon.png" type="image/png"' && echo 1 || echo 0)"
check "Login page declares a PNG favicon" "$(curl -s "$BASE/admin/login.php" | grep -q 'rel="icon" href="../assets/images/favicon.png" type="image/png"' && echo 1 || echo 0)"
check "Navbar uses the shared logo image" "$(curl -s "$BASE/index.php" | grep -q 'src="assets/images/favicon.png" alt="Logo Nexa Digital Studio"' && echo 1 || echo 0)"
check "Navbar and footer use two logo images" "$([ "$(curl -s "$BASE/index.php" | grep -c 'src="assets/images/favicon.png"')" = "2" ] && echo 1 || echo 0)"

LOGIN_CSRF="$(csrf 'admin/login.php' "$COOKIE")"
check "Login form provides CSRF token" "$([ -n "$LOGIN_CSRF" ] && echo 1 || echo 0)"

WRONG_LOGIN="$(curl -s -b "$COOKIE" -c "$COOKIE" -d "csrf_token=$LOGIN_CSRF" --data-urlencode "email=$EMAIL" --data-urlencode "password=wrong-password" "$BASE/admin/login.php")"
check "Wrong password shows an error" "$(echo "$WRONG_LOGIN" | grep -q 'Email atau password salah' && echo 1 || echo 0)"

UNKNOWN_LOGIN="$(curl -s -b "$COOKIE" -c "$COOKIE" -d "csrf_token=$LOGIN_CSRF" --data-urlencode "email=unknown.${STAMP}@example.com" --data-urlencode "password=wrong-password" "$BASE/admin/login.php")"
check "Unknown email shows an error" "$(echo "$UNKNOWN_LOGIN" | grep -q 'Email atau password salah' && echo 1 || echo 0)"

# A trailing space makes a different password, so it must not be trimmed away.
LOGIN_CSRF="$(csrf 'admin/login.php' "$COOKIE")"
SPACED_LOGIN="$(curl -s -b "$COOKIE" -c "$COOKIE" -d "csrf_token=$LOGIN_CSRF" --data-urlencode "email=$EMAIL" --data-urlencode "password=$PASSWORD " "$BASE/admin/login.php")"
check "Password with a trailing space is rejected" "$(echo "$SPACED_LOGIN" | grep -q 'Email atau password salah' && echo 1 || echo 0)"

LOGIN_CSRF="$(csrf 'admin/login.php' "$COOKIE")"
SESSION_BEFORE_LOGIN="$(awk '/nexa_admin_session/ {print $7}' "$COOKIE")"
LOGIN_STATUS="$(status -b "$COOKIE" -c "$COOKIE" -d "csrf_token=$LOGIN_CSRF" --data-urlencode "email=$EMAIL" --data-urlencode "password=$PASSWORD" "$BASE/admin/login.php")"
check "Valid login redirects" "$([ "$LOGIN_STATUS" = "303" ] && echo 1 || echo 0)"
check "Authenticated dashboard loads" "$(curl -s -b "$COOKIE" "$BASE/admin/index.php" | grep -q 'Pesan terbaru' && echo 1 || echo 0)"
SESSION_AFTER_LOGIN="$(awk '/nexa_admin_session/ {print $7}' "$COOKIE")"
check "Session ID changes after login" "$([ -n "$SESSION_AFTER_LOGIN" ] && [ "$SESSION_BEFORE_LOGIN" != "$SESSION_AFTER_LOGIN" ] && echo 1 || echo 0)"
check "Login page redirects signed-in admin" "$([ "$(status -b "$COOKIE" "$BASE/admin/login.php")" = "303" ] && echo 1 || echo 0)"
check "Admin pages declare a PNG favicon" "$(curl -s -b "$COOKIE" "$BASE/admin/index.php" | grep -q 'rel="icon" href="../assets/images/favicon.png" type="image/png"' && echo 1 || echo 0)"
check "Admin sidebar uses the shared logo image" "$(curl -s -b "$COOKIE" "$BASE/admin/index.php" | grep -q 'src="../assets/images/favicon.png" alt="Logo Nexa Digital Studio"' && echo 1 || echo 0)"
check "Old N logo SVG is gone" "$(! curl -s -b "$COOKIE" "$BASE/admin/index.php" | grep -q 'M6 18V6l12 12V6' && echo 1 || echo 0)"
check "Draft service stays hidden publicly" "$(! curl -s "$BASE/services.php" | grep -q 'UI Design Exploration' && echo 1 || echo 0)"
check "Mutation without CSRF rejected" "$([ "$(status -b "$COOKIE" -d 'action=delete&id=1' "$BASE/admin/services.php")" = "419" ] && echo 1 || echo 0)"

check "Service search finds a row" "$(curl -s -b "$COOKIE" "$BASE/admin/services.php?q=Website" | grep -q 'Website Development' && echo 1 || echo 0)"
check "Service search can return no rows" "$(curl -s -b "$COOKIE" "$BASE/admin/services.php?q=zzz-${STAMP}" | grep -q 'Belum ada layanan' && echo 1 || echo 0)"
check "Service search resists SQL injection" "$(curl -s -b "$COOKIE" -G --data-urlencode "q=' OR 1=1 --" "$BASE/admin/services.php" | grep -q 'Belum ada layanan' && echo 1 || echo 0)"
check "Service search escapes % wildcard" "$(curl -s -b "$COOKIE" -G --data-urlencode "q=%" "$BASE/admin/services.php" | grep -q 'Belum ada layanan' && echo 1 || echo 0)"
check "Service search escapes _ wildcard" "$(curl -s -b "$COOKIE" -G --data-urlencode "q=_" "$BASE/admin/services.php" | grep -q 'Belum ada layanan' && echo 1 || echo 0)"
check "Service search handles quotes" "$([ "$(status -b "$COOKIE" -G --data-urlencode "q=O'Brien" "$BASE/admin/services.php")" = "200" ] && echo 1 || echo 0)"
check "Service status filter works" "$(curl -s -b "$COOKIE" "$BASE/admin/services.php?status=draft" | grep -q 'UI Design Exploration' && ! curl -s -b "$COOKIE" "$BASE/admin/services.php?status=draft" | grep -q 'Website Development' && echo 1 || echo 0)"
check "Message status filter works" "$(curl -s -b "$COOKIE" "$BASE/admin/messages.php?status=replied" | grep -q 'Dimas Aditya' && ! curl -s -b "$COOKIE" "$BASE/admin/messages.php?status=replied" | grep -q 'Raka Pradana' && echo 1 || echo 0)"

SERVICE_CSRF="$(csrf 'admin/service-form.php' "$COOKIE")"
CREATE_SERVICE="$(status -b "$COOKIE" -c "$COOKIE" \
  -F "csrf_token=$SERVICE_CSRF" \
  -F "title=Test Layanan $STAMP" \
  -F "slug=$SLUG" \
  -F "short_description=Ringkasan layanan uji otomatis." \
  -F "description=Deskripsi layanan uji otomatis yang panjangnya melewati batas minimal." \
  -F "icon=globe" \
  -F "status=draft" \
  -F "sort_order=99" \
  "$BASE/admin/service-form.php")"
check "Service create redirects" "$([ "$CREATE_SERVICE" = "303" ] && echo 1 || echo 0)"
check "Service row stored" "$([ "$(db_scalar "SELECT COUNT(*) FROM services WHERE slug='$SLUG'")" = "1" ] && echo 1 || echo 0)"

SERVICE_ID="$(db_scalar "SELECT id FROM services WHERE slug='$SLUG'")"
SERVICE_CSRF="$(csrf "admin/service-form.php?id=$SERVICE_ID" "$COOKIE")"
UPDATE_SERVICE="$(status -b "$COOKIE" -c "$COOKIE" \
  -F "csrf_token=$SERVICE_CSRF" \
  -F "title=Test Layanan Diubah $STAMP" \
  -F "slug=$SLUG" \
  -F "short_description=Ringkasan layanan uji yang sudah diubah." \
  -F "description=Deskripsi layanan uji otomatis yang panjangnya melewati batas minimal." \
  -F "icon=code" \
  -F "status=published" \
  -F "sort_order=98" \
  "$BASE/admin/service-form.php?id=$SERVICE_ID")"
check "Service update redirects" "$([ "$UPDATE_SERVICE" = "303" ] && echo 1 || echo 0)"
check "Service update applied" "$([ "$(db_scalar "SELECT status FROM services WHERE id=$SERVICE_ID")" = "published" ] && echo 1 || echo 0)"

DUPLICATE_CSRF="$(csrf 'admin/service-form.php' "$COOKIE")"
status -b "$COOKIE" -c "$COOKIE" \
  -F "csrf_token=$DUPLICATE_CSRF" \
  -F "title=Layanan Duplikat $STAMP" \
  -F "slug=$SLUG" \
  -F "short_description=Ringkasan layanan duplikat untuk uji slug." \
  -F "description=Deskripsi layanan duplikat yang panjangnya melewati batas minimal." \
  -F "icon=globe" \
  -F "status=draft" \
  -F "sort_order=97" \
  "$BASE/admin/service-form.php" > /dev/null
check "Duplicate slug gets a suffix" "$([ "$(db_scalar "SELECT COUNT(*) FROM services WHERE slug='$SLUG-2'")" = "1" ] && echo 1 || echo 0)"
DUPLICATE_ID="$(db_scalar "SELECT id FROM services WHERE slug='$SLUG-2'")"

printf 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==' | base64 -d > "$UPLOAD_FILE"

UPLOAD_CSRF="$(csrf "admin/service-form.php?id=$SERVICE_ID" "$COOKIE")"
UPLOAD_STATUS="$(status -b "$COOKIE" -c "$COOKIE" \
  -F "csrf_token=$UPLOAD_CSRF" \
  -F "title=Test Layanan Diubah $STAMP" \
  -F "slug=$SLUG" \
  -F "short_description=Ringkasan layanan uji yang sudah diubah." \
  -F "description=Deskripsi layanan uji otomatis yang panjangnya melewati batas minimal." \
  -F "icon=code" \
  -F "status=published" \
  -F "sort_order=98" \
  -F "image=@$UPLOAD_FILE;type=image/png" \
  "$BASE/admin/service-form.php?id=$SERVICE_ID")"
UPLOAD_NAME="$(db_scalar "SELECT image_path FROM services WHERE id=$SERVICE_ID")"
check "Image upload accepted" "$([ "$UPLOAD_STATUS" = "303" ] && [ -n "$UPLOAD_NAME" ] && [ "$UPLOAD_NAME" != "NULL" ] && echo 1 || echo 0)"
check "Uploaded image is served" "$(curl -s -o /dev/null -w '%{content_type}' "$BASE/media.php?file=$UPLOAD_NAME" | grep -q 'image/png' && echo 1 || echo 0)"
check "Unsafe media name rejected" "$([ "$(status "$BASE/media.php?file=../.env")" = "404" ] && echo 1 || echo 0)"

INVALID_UPLOAD_CSRF="$(csrf "admin/service-form.php?id=$SERVICE_ID" "$COOKIE")"
echo "not an image" > "$INVALID_FILE"
INVALID_UPLOAD="$(curl -s -b "$COOKIE" -c "$COOKIE" \
  -F "csrf_token=$INVALID_UPLOAD_CSRF" \
  -F "title=Test Layanan Diubah $STAMP" \
  -F "slug=$SLUG" \
  -F "short_description=Ringkasan layanan uji yang sudah diubah." \
  -F "description=Deskripsi layanan uji otomatis yang panjangnya melewati batas minimal." \
  -F "icon=code" \
  -F "status=published" \
  -F "sort_order=98" \
  -F "image=@$INVALID_FILE;type=image/png" \
  "$BASE/admin/service-form.php?id=$SERVICE_ID")"
check "Invalid upload rejected" "$(echo "$INVALID_UPLOAD" | grep -q 'Format gambar harus' && echo 1 || echo 0)"

XSS_CSRF="$(csrf 'admin/service-form.php' "$COOKIE")"
status -b "$COOKIE" -c "$COOKIE" \
  -F "csrf_token=$XSS_CSRF" \
  --form-string "title=<script>alert(1)</script> $STAMP" \
  -F "slug=xss-test-${STAMP}" \
  -F "short_description=Ringkasan untuk pengujian escape output." \
  -F "description=Deskripsi untuk pengujian escape output dengan panjang yang memadai." \
  -F "icon=globe" \
  -F "status=published" \
  -F "sort_order=96" \
  "$BASE/admin/service-form.php" > /dev/null
check "Stored XSS is escaped on public page" "$(curl -s "$BASE/services.php" | grep -q '&lt;script&gt;alert(1)&lt;/script&gt;' && echo 1 || echo 0)"
check "Stored XSS is escaped in admin list" "$(curl -s -b "$COOKIE" "$BASE/admin/services.php?q=xss-test-${STAMP}" | grep -q '&lt;script&gt;' && echo 1 || echo 0)"
XSS_ID="$(db_scalar "SELECT id FROM services WHERE slug='xss-test-${STAMP}'")"

CONTACT_CSRF="$(curl -s -c "$MESSAGE_COOKIE" "$BASE/contact.php" | grep -o 'name="csrf_token" value="[^"]*"' | head -1 | sed 's/.*value="//; s/"$//')"
CONTACT_STATUS="$(status -b "$MESSAGE_COOKIE" -c "$MESSAGE_COOKIE" \
  --data-urlencode "csrf_token=$CONTACT_CSRF" \
  --data-urlencode "name=HTTP Test $STAMP" \
  --data-urlencode "email=$MESSAGE_EMAIL" \
  --data-urlencode "subject=Uji kirim pesan $STAMP" \
  --data-urlencode "message=Ini adalah pesan uji otomatis yang panjangnya melewati batas minimal dua puluh karakter." \
  "$BASE/contact.php")"
check "Contact form redirects after send" "$([ "$CONTACT_STATUS" = "303" ] && echo 1 || echo 0)"
check "Contact message stored with status new" "$([ "$(db_scalar "SELECT status FROM contact_messages WHERE email='$MESSAGE_EMAIL'")" = "new" ] && echo 1 || echo 0)"
check "Contact success notice shown" "$(curl -s -b "$MESSAGE_COOKIE" "$BASE/contact.php?sent=1" | grep -q 'Pesan Anda sudah kami terima' && echo 1 || echo 0)"

INVALID_CONTACT="$(curl -s -b "$MESSAGE_COOKIE" \
  --data-urlencode "csrf_token=$CONTACT_CSRF" \
  --data-urlencode "name=A" \
  --data-urlencode "email=not-an-email" \
  --data-urlencode "subject=ab" \
  --data-urlencode "message=short" \
  "$BASE/contact.php")"
check "Contact validation rejects invalid input" "$(echo "$INVALID_CONTACT" | grep -q 'Masukkan alamat email yang valid' && echo 1 || echo 0)"
check "Invalid contact rows not stored" "$([ "$(db_scalar "SELECT COUNT(*) FROM contact_messages WHERE email='not-an-email'")" = "0" ] && echo 1 || echo 0)"

EMPTY_CONTACT="$(curl -s -b "$MESSAGE_COOKIE" -d "csrf_token=$CONTACT_CSRF" -d "name=" -d "email=" -d "subject=" -d "message=" "$BASE/contact.php")"
check "Empty contact form flags four fields" "$([ "$(echo "$EMPTY_CONTACT" | grep -c 'field-invalid')" = "4" ] && echo 1 || echo 0)"

MESSAGE_ID="$(db_scalar "SELECT id FROM contact_messages WHERE email='$MESSAGE_EMAIL'")"
check "Message appears in admin inbox" "$(curl -s -b "$COOKIE" "$BASE/admin/messages.php?q=$STAMP" | grep -q "HTTP Test $STAMP" && echo 1 || echo 0)"
check "Message search by email works" "$(curl -s -b "$COOKIE" "$BASE/admin/messages.php?q=$MESSAGE_EMAIL" | grep -q "HTTP Test $STAMP" && echo 1 || echo 0)"

DETAIL_CSRF="$(csrf "admin/message-detail.php?id=$MESSAGE_ID" "$COOKIE")"
status -b "$COOKIE" -c "$COOKIE" \
  -d "csrf_token=$DETAIL_CSRF" -d "action=update-status" -d "id=$MESSAGE_ID" -d "status=read" \
  "$BASE/admin/message-detail.php?id=$MESSAGE_ID" > /dev/null
check "Message status update works" "$([ "$(db_scalar "SELECT status FROM contact_messages WHERE id=$MESSAGE_ID")" = "read" ] && echo 1 || echo 0)"

DETAIL_CSRF="$(csrf "admin/message-detail.php?id=$MESSAGE_ID" "$COOKIE")"
status -b "$COOKIE" -c "$COOKIE" \
  -d "csrf_token=$DETAIL_CSRF" -d "action=delete" -d "id=$MESSAGE_ID" \
  "$BASE/admin/message-detail.php?id=$MESSAGE_ID" > /dev/null
check "Message delete works" "$([ "$(db_scalar "SELECT COUNT(*) FROM contact_messages WHERE id=$MESSAGE_ID")" = "0" ] && echo 1 || echo 0)"

PORTFOLIO_CSRF="$(csrf 'admin/portfolio-form.php' "$COOKIE")"
PROJECT_SLUG="test-project-${STAMP}"
status -b "$COOKIE" -c "$COOKIE" \
  -F "csrf_token=$PORTFOLIO_CSRF" \
  -F "title=Proyek Uji $STAMP" \
  -F "slug=$PROJECT_SLUG" \
  -F "client_name=Concept Project" \
  -F "service_id=1" \
  -F "summary=Ringkasan proyek uji otomatis." \
  -F "description=Deskripsi proyek uji otomatis dengan panjang yang memadai untuk validasi." \
  -F "project_url=https://example.com" \
  -F "completed_at=2026-12-01" \
  -F "status=published" \
  -F "sort_order=95" \
  "$BASE/admin/portfolio-form.php" > /dev/null
check "Project create works" "$([ "$(db_scalar "SELECT COUNT(*) FROM portfolio_projects WHERE slug='$PROJECT_SLUG'")" = "1" ] && echo 1 || echo 0)"
PROJECT_ID="$(db_scalar "SELECT id FROM portfolio_projects WHERE slug='$PROJECT_SLUG'")"
check "Published project appears publicly" "$(curl -s "$BASE/portfolio.php" | grep -q "Proyek Uji $STAMP" && echo 1 || echo 0)"
check "Project detail page loads" "$([ "$(status "$BASE/portfolio-detail.php?slug=$PROJECT_SLUG")" = "200" ] && echo 1 || echo 0)"
check "Project search finds the new row" "$(curl -s -b "$COOKIE" -G --data-urlencode "q=Proyek Uji $STAMP" "$BASE/admin/portfolio.php" | grep -q "Proyek Uji $STAMP" && echo 1 || echo 0)"

PORTFOLIO_CSRF="$(csrf "admin/portfolio-form.php?id=$PROJECT_ID" "$COOKIE")"
PROJECT_UPLOAD_STATUS="$(status -b "$COOKIE" -c "$COOKIE" \
  -F "csrf_token=$PORTFOLIO_CSRF" \
  -F "title=Proyek Uji Diubah $STAMP" \
  -F "slug=$PROJECT_SLUG" \
  -F "client_name=Concept Project" \
  -F "service_id=" \
  -F "summary=Ringkasan proyek uji yang sudah diubah." \
  -F "description=Deskripsi proyek uji otomatis dengan panjang yang memadai untuk validasi." \
  -F "project_url=" \
  -F "completed_at=2026-12-02" \
  -F "status=published" \
  -F "sort_order=95" \
  -F "thumbnail=@$UPLOAD_FILE;type=image/png" \
  "$BASE/admin/portfolio-form.php?id=$PROJECT_ID")"
PROJECT_IMAGE="$(db_scalar "SELECT thumbnail_path FROM portfolio_projects WHERE id=$PROJECT_ID")"
check "Project update with thumbnail works" "$([ "$PROJECT_UPLOAD_STATUS" = "303" ] && [ "$(db_scalar "SELECT title FROM portfolio_projects WHERE id=$PROJECT_ID")" = "Proyek Uji Diubah $STAMP" ] && echo 1 || echo 0)"
check "Project thumbnail is served" "$(curl -s -o /dev/null -w '%{content_type}' "$BASE/media.php?file=$PROJECT_IMAGE" | grep -q 'image/png' && echo 1 || echo 0)"
check "Project without service still loads" "$([ "$(status "$BASE/portfolio-detail.php?slug=$PROJECT_SLUG")" = "200" ] && echo 1 || echo 0)"

PORTFOLIO_CSRF="$(csrf 'admin/portfolio.php' "$COOKIE")"
status -b "$COOKIE" -c "$COOKIE" \
  -d "csrf_token=$PORTFOLIO_CSRF" -d "action=delete" -d "id=$PROJECT_ID" \
  "$BASE/admin/portfolio.php" > /dev/null
check "Project delete works" "$([ "$(db_scalar "SELECT COUNT(*) FROM portfolio_projects WHERE id=$PROJECT_ID")" = "0" ] && echo 1 || echo 0)"
check "Project thumbnail removed with project" "$([ ! -f "storage/uploads/$PROJECT_IMAGE" ] && echo 1 || echo 0)"

FAQ_SORT_CSRF="$(csrf 'admin/faq-form.php' "$COOKIE")"
INVALID_SORT="$(curl -s -b "$COOKIE" -c "$COOKIE" \
  -d "csrf_token=$FAQ_SORT_CSRF" -d "question=$FAQ_SORT_QUESTION" \
  -d "answer=Jawaban uji otomatis dengan panjang yang memadai untuk validasi." \
  -d "status=draft" -d "sort_order=abc" \
  "$BASE/admin/faq-form.php")"
check "Non numeric sort order is rejected" "$(echo "$INVALID_SORT" | grep -q 'Urutan harus antara 0 dan 999' && [ "$(db_scalar "SELECT COUNT(*) FROM faqs WHERE question='$FAQ_SORT_QUESTION'")" = "0" ] && echo 1 || echo 0)"

FAQ_CSRF="$(csrf 'admin/faq-form.php' "$COOKIE")"
status -b "$COOKIE" -c "$COOKIE" \
  -d "csrf_token=$FAQ_CSRF" -d "question=Pertanyaan uji $STAMP?" \
  -d "answer=Jawaban uji otomatis dengan panjang yang memadai untuk validasi." \
  -d "status=published" -d "sort_order=94" \
  "$BASE/admin/faq-form.php" > /dev/null
check "FAQ create works" "$([ "$(db_scalar "SELECT COUNT(*) FROM faqs WHERE question='Pertanyaan uji $STAMP?'")" = "1" ] && echo 1 || echo 0)"
FAQ_ID="$(db_scalar "SELECT id FROM faqs WHERE question='Pertanyaan uji $STAMP?'")"
check "Published FAQ appears publicly" "$(curl -s "$BASE/faq.php" | grep -q "Pertanyaan uji $STAMP?" && echo 1 || echo 0)"
FAQ_PAGE="$(curl -s "$BASE/faq.php")"
check "FAQ follows sort order" "$([ "$(echo "$FAQ_PAGE" | grep -bo 'Layanan apa saja yang ditawarkan' | head -1 | cut -d: -f1)" -lt "$(echo "$FAQ_PAGE" | grep -bo "Pertanyaan uji $STAMP?" | head -1 | cut -d: -f1)" ] && echo 1 || echo 0)"

FAQ_CSRF="$(csrf "admin/faq-form.php?id=$FAQ_ID" "$COOKIE")"
status -b "$COOKIE" -c "$COOKIE" \
  -d "csrf_token=$FAQ_CSRF" -d "question=Pertanyaan uji $STAMP?" \
  -d "answer=Jawaban uji otomatis dengan panjang yang memadai untuk validasi." \
  -d "status=draft" -d "sort_order=94" \
  "$BASE/admin/faq-form.php?id=$FAQ_ID" > /dev/null
check "FAQ draft hides from public page" "$(! curl -s "$BASE/faq.php" | grep -q "Pertanyaan uji $STAMP?" && echo 1 || echo 0)"

FAQ_CSRF="$(csrf 'admin/faq.php' "$COOKIE")"
status -b "$COOKIE" -c "$COOKIE" \
  -d "csrf_token=$FAQ_CSRF" -d "action=delete" -d "id=$FAQ_ID" \
  "$BASE/admin/faq.php" > /dev/null
check "FAQ delete works" "$([ "$(db_scalar "SELECT COUNT(*) FROM faqs WHERE id=$FAQ_ID")" = "0" ] && echo 1 || echo 0)"

# Six temporary FAQ rows with a unique search term fill two admin pages.
for PAGE_INDEX in 1 2 3 4 5 6; do
  FAQ_PCSRF="$(csrf 'admin/faq-form.php' "$COOKIE")"
  status -b "$COOKIE" -c "$COOKIE" \
    -d "csrf_token=$FAQ_PCSRF" -d "question=Pagination test $STAMP nomor $PAGE_INDEX?" \
    -d "answer=Jawaban uji pagination otomatis dengan panjang yang memadai." \
    -d "status=published" -d "sort_order=$PAGE_INDEX" \
    "$BASE/admin/faq-form.php" > /dev/null
done
PAGE_ONE="$(curl -s -b "$COOKIE" -G --data-urlencode "q=Pagination test $STAMP" --data-urlencode "page=1" "$BASE/admin/faq.php")"
PAGE_TWO="$(curl -s -b "$COOKIE" -G --data-urlencode "q=Pagination test $STAMP" --data-urlencode "page=2" "$BASE/admin/faq.php")"
check "Pagination page 1 shows five rows" "$([ "$(echo "$PAGE_ONE" | grep -c "Pagination test $STAMP nomor")" = "5" ] && echo 1 || echo 0)"
check "Pagination page 2 shows the last row" "$(echo "$PAGE_TWO" | grep -q 'nomor 6' && ! echo "$PAGE_TWO" | grep -q 'nomor 1' && echo 1 || echo 0)"
check "Pagination keeps the search filter" "$(echo "$PAGE_TWO" | grep -q 'q=Pagination' && echo 1 || echo 0)"
check "Pagination reports two pages" "$(echo "$PAGE_ONE" | grep -q 'Halaman 1 dari 2' && echo 1 || echo 0)"
check "Page beyond the last page is clamped" "$(curl -s -b "$COOKIE" -G --data-urlencode "q=Pagination test $STAMP" --data-urlencode "page=99" "$BASE/admin/faq.php" | grep -q 'Halaman 2 dari 2' && echo 1 || echo 0)"
check "Negative page does not error" "$([ "$(status -b "$COOKIE" -G --data-urlencode "q=Pagination test $STAMP" --data-urlencode "page=-5" "$BASE/admin/faq.php")" = "200" ] && echo 1 || echo 0)"
check "Non numeric page does not error" "$([ "$(status -b "$COOKIE" -G --data-urlencode "q=Pagination test $STAMP" --data-urlencode "page=abc" "$BASE/admin/faq.php")" = "200" ] && echo 1 || echo 0)"

for id in "$SERVICE_ID" "$DUPLICATE_ID" "$XSS_ID"; do
  SERVICE_CSRF="$(csrf 'admin/services.php' "$COOKIE")"
  status -b "$COOKIE" -c "$COOKIE" \
    -d "csrf_token=$SERVICE_CSRF" -d "action=delete" -d "id=$id" \
    "$BASE/admin/services.php" > /dev/null
done
check "Service delete works" "$([ "$(db_scalar "SELECT COUNT(*) FROM services WHERE slug IN ('$SLUG','$SLUG-2','$XSS_SLUG')")" = "0" ] && echo 1 || echo 0)"
check "Uploaded file removed with service" "$([ ! -f "storage/uploads/$UPLOAD_NAME" ] && echo 1 || echo 0)"

LOGOUT_CSRF="$(csrf 'admin/index.php' "$COOKIE")"
LOGOUT_STATUS="$(status -b "$COOKIE" -c "$COOKIE" -d "csrf_token=$LOGOUT_CSRF" "$BASE/admin/logout.php")"
check "Logout redirects" "$([ "$LOGOUT_STATUS" = "303" ] && echo 1 || echo 0)"
check "Dashboard blocked after logout" "$([ "$(status -b "$COOKIE" "$BASE/admin/index.php")" = "303" ] && echo 1 || echo 0)"
check "Logout confirmation is shown" "$(curl -s -b "$COOKIE" "$BASE/admin/login.php" | grep -q 'Anda sudah keluar' && echo 1 || echo 0)"

echo
echo "$PASSED passed, $FAILED failed"

[ "$FAILED" -eq 0 ]
