<?php
/**
 * DTSS - Outgoing mail settings
 * -----------------------------------------------------------------------------
 * Enquiry notifications are sent through SMTP when DTSS_SMTP_ENABLED is true.
 * SMTP is far more reliable than PHP's mail(): it works on XAMPP/localhost and
 * it stops notifications landing in spam, because the mail is properly
 * authenticated by the sending mailbox.
 *
 * Fill in the four SMTP_* values below with the mailbox the notifications
 * should be SENT FROM, then set DTSS_SMTP_ENABLED to true. Put the
 * password in config.local.php (git-ignored) or the DTSS_SMTP_PASS env variable.
 * In XAMPP, add `SetEnv DTSS_SMTP_PASS "your-app-password"` to Apache's
 * httpd.conf and restart Apache.
 *
 * Common settings
 * ---------------
 * Google Workspace / Gmail : host smtp.gmail.com          port 465  secure ssl
 *                            (use a Google App Password, not the login password)
 * Microsoft 365 / Outlook  : host smtp.office365.com      port 587  secure tls
 * cPanel / shared hosting  : host mail.yourdomain.com     port 465  secure ssl
 * Zoho Mail                : host smtp.zoho.in            port 465  secure ssl
 */

/* Turn SMTP on once the credentials below are filled in. */
define('DTSS_SMTP_ENABLED', true);

define('DTSS_SMTP_HOST',   'smtp.gmail.com');   // Google Workspace
define('DTSS_SMTP_PORT',   587);                 // 465 for ssl, 587 for tls
define('DTSS_SMTP_SECURE', 'tls');               // 'ssl' or 'tls'
define('DTSS_SMTP_USER',   'neuralinfo.markerting@gmail.com');     // full mailbox address
if (is_file(__DIR__ . '/config.local.php')) require_once __DIR__ . '/config.local.php';
$smtpPassword = getenv('DTSS_SMTP_PASS');
define('DTSS_SMTP_PASS', defined('DTSS_SMTP_PASS_LOCAL') ? DTSS_SMTP_PASS_LOCAL : trim((string)$smtpPassword));

/* Shown as the sender. Must be a mailbox you are allowed to send from,
   otherwise the mail is likely to be rejected or marked as spam. */
define('DTSS_MAIL_FROM',      'neuralinfo.markerting@gmail.com');  // blank = use DTSS_SMTP_USER
define('DTSS_MAIL_FROM_NAME', 'Neural Info Solutions');

/* Seconds to wait for the mail server before giving up. */
define('DTSS_SMTP_TIMEOUT', 20);
