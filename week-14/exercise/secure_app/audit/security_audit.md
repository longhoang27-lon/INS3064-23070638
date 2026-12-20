# Security Audit Report — vulnerable.php

Exercise 14 (C) · Pham Hoang Long · 23070638
Original file: [vulnerable.php.txt](vulnerable.php.txt) (saved as `.txt` so it can never run). Fixed file: [secure_version.php](secure_version.php).
Line numbers refer to `vulnerable.php.txt`.

## Vulnerability #1: CSRF — Missing Session Management
- **Lines:** 1–6 (no `session_start()`), forms at 32 and 52
- **Type:** CSRF / broken authentication
- **Impact:** without a session nobody is really logged in, and with no token any website can make the victim's browser submit these forms.
- **Fix:** `config.php` starts a secure session (`httponly`, `SameSite=Lax`, strict mode). Every POST form has `csrfField()` and the page calls `verifyCSRF()` (with `hash_equals()`) before any POST logic.

## Vulnerability #2: Information Disclosure — Database Error
- **Lines:** 8–11
- **Type:** Information disclosure
- **Impact:** `connect_error` shows the host, user and database name, which helps an attacker plan the next step.
- **Fix:** the PDO exception is written to the log with `error_log()`; the user sees "A database error occurred. Please try again later." and `display_errors` is off.

## Vulnerability #3: SQL Injection — Search
- **Line:** 18
- **Type:** SQL injection
- **Impact:** `?q=' UNION SELECT id, password, ... --` could read any table, including passwords.
- **Fix:** `$pdo->prepare('... WHERE username LIKE ?')` with the value bound; `%` and `_` from the user are escaped with `addcslashes()`.

## Vulnerability #4: XSS — Search Results
- **Lines:** 20, 25, 26
- **Type:** Reflected and stored XSS
- **Impact:** `?q=<script>...</script>` runs JavaScript in the victim's browser (cookie theft, fake forms). A username or email with HTML would also run for every visitor.
- **Fix:** the search text, username and email are printed with `e()` (`htmlspecialchars`, `ENT_QUOTES`, UTF-8).

## Vulnerability #5: SQL Injection — Login
- **Line:** 37
- **Type:** SQL injection / authentication bypass
- **Impact:** username `admin' -- ` logs in as admin without a password.
- **Fix:** `SELECT ... WHERE username = ?` with a bound parameter; the password is not part of the SQL at all.

## Vulnerability #6: Plaintext Passwords
- **Lines:** 37, 40
- **Type:** Insecure authentication / sensitive data exposure
- **Impact:** a leaked database shows every password, and users often reuse them on other sites.
- **Fix:** passwords are stored with `password_hash(PASSWORD_DEFAULT)` and checked with `password_verify()`.

## Vulnerability #7: Session Fixation
- **Lines:** 42–43
- **Type:** Session fixation
- **Impact:** an attacker who planted a session id before login shares the victim's session after login.
- **Fix:** `session_regenerate_id(true)` right after a successful login (and a new CSRF token).

## Vulnerability #8: Information Disclosure — Username Enumeration
- **Line:** 47
- **Type:** Information disclosure
- **Impact:** "Wrong password for user: X" tells an attacker which usernames to attack. It is also XSS (the username is echoed raw).
- **Fix:** one generic message "Invalid username or password." for both cases; the username is not echoed.

## Vulnerability #9: SQL Injection — UPDATE
- **Line:** 57
- **Type:** SQL injection
- **Impact:** a bio like `x', password = 'hacked` changes other columns; a crafted value can change every row.
- **Fix:** `UPDATE users SET bio = ? WHERE id = ?` with both values bound; the id comes from the session as an integer, and the page checks the user is logged in.

## Vulnerability #10: CSRF — Profile Update
- **Lines:** 52–60
- **Type:** CSRF
- **Impact:** another site can auto-submit a hidden form and change the logged-in user's bio.
- **Fix:** the bio form has `csrfField()`; `verifyCSRF()` runs before the update.

## Vulnerability #11: XSS — Bio Confirmation
- **Line:** 60
- **Type:** Reflected / stored XSS
- **Impact:** a bio with `<script>` runs on the confirmation and later wherever the bio is shown.
- **Fix:** the message and the bio textarea are printed with `e()`; the bio is limited to 500 characters.

## Vulnerability #12: File Upload — No Type Validation, Original Name
- **Lines:** 66, 71
- **Type:** Unrestricted file upload / path traversal
- **Impact:** uploading `shell.php` gives remote code execution; a name like `../index.php` can overwrite files.
- **Fix:** the real MIME type is read with `finfo` (only JPEG, PNG, GIF, WebP) and the extension must match it. The stored name is `bin2hex(random_bytes(16))` + an extension from our own list.

## Vulnerability #13: File Upload — No Size Limit
- **Line:** 71
- **Type:** Denial of service (disk / bandwidth)
- **Impact:** huge files can fill the disk.
- **Fix:** `$file['size'] > 2 MB` is rejected, and `UPLOAD_ERR_INI_SIZE` is handled.

## Vulnerability #14: File Upload — Stored in the Web Root
- **Line:** 71 (`uploads/`)
- **Type:** Insecure storage
- **Impact:** every upload is reachable by URL; an uploaded script could be executed.
- **Fix:** files go to `secure_uploads/`, which has `.htaccess` with `Require all denied` (and `Deny from all` for Apache 2.2). They are only served by `view_file.php` after a login check.

## Vulnerability #15: XSS — Uploaded File Name
- **Line:** 73
- **Type:** XSS
- **Impact:** a file named `<img src=x onerror=alert(1)>.png` runs JavaScript when the name is echoed.
- **Fix:** the original name is passed through `basename()` and printed with `e()`.

## Vulnerability #16: mysqli Queries Without Prepared Statements
- **Lines:** 6, 18, 37, 57
- **Type:** SQL injection (root cause)
- **Impact:** every query that mixes in user input is injectable.
- **Fix:** PDO with `ERRMODE_EXCEPTION` and `ATTR_EMULATE_PREPARES => false`; every query with input uses `prepare()` + bound values.

## Vulnerability #17: No Security Headers
- **Lines:** whole file
- **Type:** Missing defence in depth
- **Impact:** the page can be framed (clickjacking), the browser may guess file types, and injected scripts run freely.
- **Fix:** `config.php` sends `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy: strict-origin-when-cross-origin` and a `Content-Security-Policy` (`default-src 'self'`).
