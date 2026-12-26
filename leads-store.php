<?php
/**
 * DTSS - Shared lead storage helper
 * -----------------------------------------------------------------------------
 * Every website enquiry form writes through this file. Data is stored as plain
 * JSON, one file per form, inside data/leads/ (protected from direct web access
 * by an .htaccess deny rule that this file creates automatically).
 *
 * Used by: store_facility_audit.php, mail.php, dashboard.php
 */

if (!defined('DTSS_LEADS_DIR')) {
    define('DTSS_LEADS_DIR', __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'leads');
}

/**
 * Master definition of every form the dashboard knows about.
 * key => label, storage file, and the fields shown as table columns.
 */
function dtss_lead_forms()
{
    return array(
        'facility_audit_popup' => array(
            'label'   => 'Facility Audit (Popup)',
            'short'   => 'Popup',
            'file'    => 'facility_audit_popup.json',
            'columns' => array(
                'name'              => 'Name',
                'email'             => 'Work Email',
                'mobile_no'         => 'Contact Number',
                'organisation_name' => 'Organisation',
            ),
        ),
        'facility_audit_home' => array(
            'label'   => 'Facility Audit (Home Banner)',
            'short'   => 'Home Banner',
            'file'    => 'facility_audit_home.json',
            'columns' => array(
                'name'              => 'Name',
                'email'             => 'Work Email',
                'mobile_no'         => 'Contact Number',
                'organisation_name' => 'Organisation',
            ),
        ),
        'contact' => array(
            'label'   => 'Contact Us',
            'short'   => 'Contact Us',
            'file'    => 'contact.json',
            'columns' => array(
                'name'    => 'Name',
                'email'   => 'Email',
                'subject' => 'Subject',
                'message' => 'Message',
            ),
        ),
        'esg_report' => array(
            'label'   => 'ESG Report Download',
            'short'   => 'ESG Report',
            'file'    => 'esg_report.json',
            'columns' => array(
                'name'  => 'Name',
                'email' => 'Email',
                'phone' => 'Phone',
            ),
        ),
        'report' => array(
            'label'   => 'Report Request',
            'short'   => 'Report Request',
            'file'    => 'report.json',
            'columns' => array(
                'name'  => 'Name',
                'email' => 'Email',
                'phone' => 'Phone',
            ),
        ),
        'grievance' => array(
            'label'   => 'Privacy Grievance',
            'short'   => 'Grievance',
            'file'    => 'grievances.json',
            'columns' => array(
                'id'               => 'Reference',
                'name'             => 'Name',
                'email'            => 'Email',
                'subject'          => 'Issue',
                'message'          => 'Grievance',
                'status'           => 'Status',
                'response_due'     => 'Respond by',
                'response_sent_at' => 'Response sent',
                'response_by'      => 'Recorded by',
                'response_summary' => 'Response log',
            ),
        ),
        'resume' => array(
            'label'   => 'Resume Upload (Careers)',
            'short'   => 'Resume',
            'file'    => 'resume.json',
            'columns' => array(
                'name'     => 'Name',
                'phone'    => 'Phone',
                'email'    => 'Email',
                'position' => 'Position',
                'message'  => 'Message',
                'resume'   => 'Resume',
            ),
        ),
    );
}

/** Return the config array for a form key, or null. */
function dtss_form_config($form)
{
    $forms = dtss_lead_forms();
    return isset($forms[$form]) ? $forms[$form] : null;
}

function dtss_new_reference_id()
{
    $suffix = function_exists('random_bytes')
        ? strtoupper(bin2hex(random_bytes(3)))
        : strtoupper(substr(md5(uniqid('', true)), 0, 6));

    return 'DTSS-' . date('Ymd') . '-' . $suffix;
}

function dtss_form_consent_fields($purpose)
{
    return array(
        'consent'                => 'Yes',
        'consent_at'             => date('d M Y, h:i A'),
        'privacy_policy_version' => 'v1.0',
        'consent_purpose'        => $purpose,
    );
}

/** Make sure data/leads/ exists and is not readable over HTTP. */
function dtss_leads_bootstrap()
{
    if (!is_dir(DTSS_LEADS_DIR)) {
        @mkdir(DTSS_LEADS_DIR, 0755, true);
    }

    $htaccess = DTSS_LEADS_DIR . DIRECTORY_SEPARATOR . '.htaccess';
    if (!file_exists($htaccess)) {
        @file_put_contents(
            $htaccess,
            "# Block all direct web access to stored enquiry data.\n" .
            "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n" .
            "<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n"
        );
    }

    $index = DTSS_LEADS_DIR . DIRECTORY_SEPARATOR . 'index.html';
    if (!file_exists($index)) {
        @file_put_contents($index, '');
    }
}

/** Absolute path of the JSON file backing a form. */
function dtss_leads_path($form)
{
    $config = dtss_form_config($form);
    if (!$config) {
        return null;
    }
    return DTSS_LEADS_DIR . DIRECTORY_SEPARATOR . $config['file'];
}

/**
 * Read every stored entry for a form.
 * Returns a plain array (newest last, as written).
 */
function dtss_read_leads($form)
{
    dtss_leads_bootstrap();

    $path = dtss_leads_path($form);
    if (!$path || !file_exists($path)) {
        return array();
    }

    $raw = file_get_contents($path);
    if ($raw === false || trim($raw) === '') {
        return array();
    }

    $rows = json_decode($raw, true);
    return is_array($rows) ? $rows : array();
}

/** Overwrite a form's JSON file with the given rows (atomic-ish, with a lock). */
function dtss_write_leads($form, $rows)
{
    dtss_leads_bootstrap();

    $path = dtss_leads_path($form);
    if (!$path) {
        return false;
    }

    $json = json_encode(array_values($rows), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    return file_put_contents($path, $json, LOCK_EX) !== false;
}

/** Trim, strip tags and cap the length of a submitted value. */
function dtss_clean($value, $maxLength = 500)
{
    $value = is_string($value) ? $value : '';
    $value = str_replace(array("\0", "\r"), '', $value);
    $value = strip_tags($value);
    $value = trim($value);
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $maxLength);
    }
    return substr($value, 0, $maxLength);
}

/** Best-effort visitor IP. */
function dtss_client_ip()
{
    foreach (array('HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR') as $key) {
        if (!empty($_SERVER[$key])) {
            $parts = explode(',', $_SERVER[$key]);
            return trim($parts[0]);
        }
    }
    return '';
}

/**
 * Append one submission to a form's JSON file.
 * Adds id / date / ip / page automatically. Returns the stored row.
 */
function dtss_save_lead($form, $fields)
{
    $rows = dtss_read_leads($form);

    $row = array(
        'id'   => dtss_new_reference_id(),
        'date' => date('d-m-Y H:i:s'),
    );

    foreach ($fields as $key => $value) {
        $row[$key] = $value;
    }

    $row['ip']   = dtss_client_ip();
    $row['page'] = isset($_SERVER['HTTP_REFERER']) ? dtss_clean($_SERVER['HTTP_REFERER'], 300) : '';

    $rows[] = $row;
    if (!dtss_write_leads($form, $rows)) {
        return false;
    }

    return $row;
}

/** Store a grievance and report write failures to the intake handler. */
function dtss_save_grievance($fields)
{
    $rows = dtss_read_leads('grievance');

    $row = array(
        'id'   => dtss_new_reference_id(),
        'date' => date('d-m-Y H:i:s'),
    );

    foreach ($fields as $key => $value) {
        $row[$key] = $value;
    }

    $row['ip']   = dtss_client_ip();
    $row['page'] = isset($_SERVER['HTTP_REFERER']) ? dtss_clean($_SERVER['HTTP_REFERER'], 300) : '';

    $rows[] = $row;
    if (!dtss_write_leads('grievance', $rows)) {
        return false;
    }

    return $row;
}

/** Record the officer's response summary and close a grievance. */
function dtss_record_grievance_response($id, $summary)
{
    $summary = dtss_clean($summary, 1200);
    if ($summary === '') {
        return false;
    }

    $rows = dtss_read_leads('grievance');
    foreach ($rows as &$row) {
        if (isset($row['id'], $row['status']) && $row['id'] === $id && $row['status'] === 'Open') {
            $row['status'] = 'Responded';
            $row['response_sent_at'] = date('d-m-Y H:i:s');
            $row['response_summary'] = $summary;
            $row['response_by'] = isset($_SESSION['dtss_admin']) ? dtss_clean($_SESSION['dtss_admin'], 80) : '';
            unset($row);
            return dtss_write_leads('grievance', $rows);
        }
    }
    unset($row);

    return false;
}

/** Delete a single entry by id. Returns true when something was removed. */
function dtss_delete_lead($form, $id)
{
    $rows    = dtss_read_leads($form);
    $kept    = array();
    $removed = false;

    foreach ($rows as $row) {
        if (!$removed && isset($row['id']) && $row['id'] === $id) {
            $removed = true;
            continue;
        }
        $kept[] = $row;
    }

    if ($removed) {
        dtss_write_leads($form, $kept);
    }

    return $removed;
}

/**
 * Simple honeypot + rate check shared by the collectors.
 * Returns an error string, or '' when the submission looks legitimate.
 */
function dtss_spam_check()
{
    // Hidden field that humans never see and never fill in.
    if (!empty($_POST['website_url'])) {
        return 'Spam detected.';
    }

    // Same visitor submitting twice within 10 seconds.
    if (isset($_SESSION['dtss_last_submit']) && (time() - $_SESSION['dtss_last_submit']) < 10) {
        return 'Please wait a few seconds before submitting again.';
    }

    return '';
}

/**
 * One-time migration of the legacy root-level contact.json into data/leads/.
 * The old file sat in the web root and was readable by anyone, so it is merged
 * into the protected store and renamed away.
 */
function dtss_migrate_legacy()
{
    dtss_leads_bootstrap();

    $legacy = __DIR__ . DIRECTORY_SEPARATOR . 'contact.json';
    if (!file_exists($legacy)) {
        return;
    }

    $rows = json_decode(file_get_contents($legacy), true);
    if (is_array($rows) && !empty($rows)) {
        $existing = dtss_read_leads('contact');

        $seen = array();
        foreach ($existing as $row) {
            $seen[dtss_lead_fingerprint($row)] = true;
        }

        $merged = array();
        foreach ($rows as $i => $row) {
            $print = dtss_lead_fingerprint($row);
            if (isset($seen[$print])) {
                continue;
            }
            if (!isset($row['id'])) {
                $row['id'] = 'legacy-' . $i . '-' . substr(md5($print), 0, 6);
            }
            $merged[]     = $row;
            $seen[$print] = true;
        }

        if (!empty($merged)) {
            dtss_write_leads('contact', array_merge($merged, $existing));
        }
    }

    @rename($legacy, __DIR__ . DIRECTORY_SEPARATOR . 'contact.json.migrated');
}

/** Stable signature of an entry, used to avoid importing duplicates. */
function dtss_lead_fingerprint($row)
{
    $parts = array();
    foreach (array('date', 'name', 'email', 'subject', 'message') as $k) {
        $parts[] = isset($row[$k]) ? (string) $row[$k] : '';
    }
    return md5(implode('|', $parts));
}

/* -----------------------------------------------------------------------------
 * Email notification
 * -------------------------------------------------------------------------- */

/** Who gets notified for every new enquiry. Add / remove addresses here. */
function dtss_notify_recipients($form = '')
{
    $list = array('notification@dtss.in');
    if ($form === 'grievance') {
        $list[] = 'sushil.mishra@sisindia.com';
    }
    return $list;
}

/** Carbon-copy address for website form notifications. */
function dtss_notify_cc()
{
    return array('snehu0201@gmail.com');
}

/** From address used on notification mails (must be on your own domain). */
function dtss_notify_from()
{
    $host = isset($_SERVER['HTTP_HOST']) ? preg_replace('/[^a-z0-9\.\-]/i', '', $_SERVER['HTTP_HOST']) : 'dtss.in';
    $host = preg_replace('/^www\./i', '', $host);
    if ($host === '' || strpos($host, 'localhost') !== false) {
        $host = 'dtss.in';
    }
    return 'no-reply@' . $host;
}

function dtss_email_layout($title, $content)
{
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    return '<!doctype html><html><body style="margin:0;padding:24px 10px;background:#f3f5f8;font-family:Arial,Helvetica,sans-serif;color:#20283d">'
        . '<table role="presentation" cellpadding="0" cellspacing="0" width="100%"><tr><td align="center">'
        . '<table role="presentation" cellpadding="0" cellspacing="0" width="640" style="max-width:640px;width:100%;background:#fff;border:1px solid #e4e8ef">'
        . '<tr><td style="padding:18px 26px;background:#ffffff">'
        . '<img src="https://dtss.in/img/logo.png" width="260" alt="DTSS - Transforming Services to Solutions" style="display:block;width:260px;max-width:100%;height:auto;border:0">'
        . '</td></tr>'
        . '<tr><td style="padding:12px 26px;background:#18213f;border-top:4px solid #f6b51b;color:#ffffff;font-size:12px;font-weight:bold;letter-spacing:1px">DUSTERS TOTAL SOLUTIONS SERVICES'
        . '</td></tr><tr><td style="padding:26px">'
        . '<h1 style="margin:0 0 18px;font-size:22px;color:#18213f">' . $safeTitle . '</h1>'
        . $content
        . '</td></tr><tr><td style="padding:14px 26px;background:#f5f6f9;border-top:1px solid #e4e8ef;color:#687187;font-size:11px">'
        . 'DTSS | This is an automated email regarding your website submission.'
        . '</td></tr></table></td></tr></table></body></html>';
}

function dtss_email_data_table($rows)
{
    $html = '<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;font-size:13px">';
    foreach ($rows as $label => $value) {
        $html .= '<tr><td style="width:34%;padding:9px 10px;border:1px solid #e3e7ef;background:#f5f6f9;font-weight:bold">'
            . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</td><td style="padding:9px 10px;border:1px solid #e3e7ef">'
            . nl2br(htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8')) . '</td></tr>';
    }
    return $html . '</table>';
}

function dtss_email_reference_box($reference)
{
    return '<div style="margin:20px 0;padding:14px 16px;border-left:3px solid #f6b51b;background:#f1f3f8;font-size:14px">'
        . '<strong>Reference ID:</strong> ' . htmlspecialchars($reference, ENT_QUOTES, 'UTF-8')
        . '</div>';
}

/**
 * Send an HTML notification for a stored lead.
 * Delivery failures are logged and do not undo a stored submission.
 */
function dtss_notify_lead($form, $row)
{
    $config = dtss_form_config($form);
    if (!$config) {
        return false;
    }

    $recipients = dtss_notify_recipients($form);
    if (empty($recipients)) {
        return false;
    }

    $subject = 'New enquiry: ' . $config['label'] . ' - dtss.in';

    $formRows = array();
    foreach ($config['columns'] as $key => $label) {
        if (in_array($key, array('id', 'status', 'response_due', 'response_sent_at', 'response_by', 'response_summary'), true)) {
            continue;
        }
        $formRows[$label] = isset($row[$key]) ? $row[$key] : '';
    }

    // Show the resume as a document with the applicant's own file name.
    if ($form === 'resume' && !empty($row['resume'])) {
        $docName = !empty($row['resume_original']) ? $row['resume_original'] : $row['resume'];
        $formRows[$config['columns']['resume']] = "\xF0\x9F\x93\x84 " . $docName;
    }

    $consentRows = array(
        'Consent'                => isset($row['consent']) ? $row['consent'] : 'No',
        'Consent timestamp'      => isset($row['consent_at']) ? $row['consent_at'] : 'Not recorded',
        'Privacy Policy version' => isset($row['privacy_policy_version']) ? $row['privacy_policy_version'] : 'v1.0',
        'Purpose'                => isset($row['consent_purpose']) ? $row['consent_purpose'] : $config['label'],
    );
    $reference = isset($row['id']) ? $row['id'] : 'Not available';
    $adminContent = '<p style="margin:0 0 18px;line-height:1.6">A new submission was received through the DTSS website.</p>'
        . dtss_email_data_table($formRows)
        . '<h2 style="margin:24px 0 12px;font-size:16px;color:#18213f">Consent details</h2>'
        . dtss_email_data_table($consentRows)
        . dtss_email_reference_box($reference);

    // Attach the uploaded resume so it can be opened from the mail without a login.
    $attachment = null;
    if ($form === 'resume' && !empty($row['resume'])) {
        $path = DTSS_LEADS_DIR . DIRECTORY_SEPARATOR . 'resumes' . DIRECTORY_SEPARATOR . basename($row['resume']);
        if (is_file($path) && is_readable($path)) {
            $name = !empty($row['resume_original']) ? $row['resume_original'] : $row['resume'];
            $name = preg_replace('/[^A-Za-z0-9._ -]/', '_', basename($name));
            $attachment = array('path' => $path, 'name' => $name);
            $adminContent .= '<p style="font-weight:bold">Resume is attached to this email.</p>';
        } else {
            $adminContent .= '<p>Resume could not be attached. Reference: ' . htmlspecialchars($reference, ENT_QUOTES, 'UTF-8') . '</p>';
        }
    }
    $message = dtss_email_layout('New ' . $config['label'], $adminContent);

    $from    = dtss_notify_from();
    $replyTo = (isset($row['email']) && filter_var($row['email'], FILTER_VALIDATE_EMAIL)) ? $row['email'] : $from;

    $context = 'form ' . $form . ' / id ' . (isset($row['id']) ? $row['id'] : '?');
    $adminSent = dtss_send_mail($recipients, $subject, $message, $replyTo, $context . ' / admin', dtss_notify_cc(), $attachment);
    dtss_send_user_confirmation($form, $row);

    return $adminSent;
}

/** Send a separate receipt email to the person who submitted a website form. */
function dtss_send_user_confirmation($form, $row)
{
    $email = isset($row['email']) ? trim($row['email']) : '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        dtss_mail_log('Invalid user email for confirmation | form ' . $form);
        return false;
    }

    $name = isset($row['name']) ? trim($row['name']) : '';
    $safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $subject = 'DTSS | Enquiry received';
    $title = 'Enquiry Received';
    $body = 'Thank you for contacting DTSS. We have received your message and our team will get back to you shortly.';

    if (strpos($form, 'facility_audit_') === 0) {
        $subject = 'DTSS | Facility audit request received';
        $title = 'Facility Audit Request Received';
        $body = 'We have received your free facility audit request. Our team will contact you shortly.';
    } elseif ($form === 'resume') {
        $subject = 'DTSS | Application received';
        $title = 'Application Received';
        $position = isset($row['position']) ? htmlspecialchars($row['position'], ENT_QUOTES, 'UTF-8') : '';
        $body = 'We have received your application'
            . ($position !== '' ? ' for the ' . $position . ' position' : '')
            . '. Our HR team will contact you if your profile matches the role requirements.';
    } elseif ($form === 'grievance') {
        $subject = 'DTSS | Privacy grievance received';
        $title = 'Privacy Grievance Received';
        $reference = isset($row['id']) ? htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') : '';
        $body = 'We have recorded your privacy grievance'
            . ($reference !== '' ? '. Reference: ' . $reference : '')
            . '. DTSS aims to acknowledge and respond within one month.';
    } elseif ($form === 'esg_report' || $form === 'report') {
        $subject = 'DTSS | Report request received';
        $title = 'Report Request Received';
        $body = 'Thank you for requesting a DTSS report. Your request has been received.';
    }

    $reference = isset($row['id']) ? $row['id'] : 'Not available';
    $content = '<p style="line-height:1.6">Dear ' . ($safeName !== '' ? $safeName : 'Customer') . ',</p>'
        . '<p style="line-height:1.6">' . $body . '</p>'
        . dtss_email_reference_box($reference)
        . '<p style="color:#687187;font-size:12px">Consent timestamp: '
        . htmlspecialchars(isset($row['consent_at']) ? $row['consent_at'] : 'Not recorded', ENT_QUOTES, 'UTF-8')
        . ' | Privacy Policy ' . htmlspecialchars(isset($row['privacy_policy_version']) ? $row['privacy_policy_version'] : 'v1.0', ENT_QUOTES, 'UTF-8')
        . '</p><p style="margin-top:24px">Regards,<br>DTSS Team</p>';
    $html = dtss_email_layout($title, $content);

    return dtss_send_mail(
        $email,
        $subject,
        $html,
        'notification@dtss.in',
        'form ' . $form . ' / user confirmation'
    );
}

/**
 * Send an HTML mail. Uses SMTP when it is configured in mail-config.php,
 * otherwise falls back to PHP's mail(). Never throws; failures are logged to
 * data/leads/mail-errors.log so nothing is lost silently.
 *
 * @param array|string $recipients
 * @param string       $subject
 * @param string       $html
 * @param string       $replyTo
 * @param string       $context   short note used in the error log
 * @param array|string $cc
 * @return bool
 */
function dtss_send_mail($recipients, $subject, $html, $replyTo = '', $context = '', $cc = array(), $attachment = null)
{
    dtss_leads_bootstrap();

    $recipients = array_values(array_filter(array_map('trim', (array) $recipients)));
    $cc = array_values(array_filter(array_map('trim', (array) $cc)));
    if (empty($recipients)) {
        dtss_mail_log('No valid To recipients | ' . $context);
        return false;
    }
    foreach (array_merge($recipients, $cc) as $address) {
        if (!filter_var($address, FILTER_VALIDATE_EMAIL)) {
            dtss_mail_log('Invalid recipient address | ' . $context);
            return false;
        }
    }

    require_once __DIR__ . '/mail-config.php';

    /* --- preferred route: authenticated SMTP --------------------------- */
    if (defined('DTSS_SMTP_ENABLED') && DTSS_SMTP_ENABLED) {
        require_once __DIR__ . '/mailer-smtp.php';

        $log  = array();
        $sent = dtss_smtp_send($recipients, $subject, $html, $replyTo, $log, $cc, $attachment);

        if ($sent) {
            return true;
        }

        dtss_mail_log("SMTP send failed | " . $context . "\n    " . implode("\n    ", $log));
        // fall through and still try mail() as a last resort
    }

    /* --- fallback: PHP mail() ----------------------------------------- */
    if (!function_exists('mail')) {
        dtss_mail_log('mail() is disabled on this server | ' . $context);
        return false;
    }

    $from = dtss_notify_from();

    $headers  = 'From: DTSS Website <' . $from . '>' . "\r\n";
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers .= 'Reply-To: ' . $replyTo . "\r\n";
    }
    if (!empty($cc)) {
        $headers .= 'Cc: ' . implode(', ', $cc) . "\r\n";
    }
    $headers .= 'MIME-Version: 1.0' . "\r\n";
    require_once __DIR__ . '/mailer-smtp.php';
    list($mimeHeaders, $body) = dtss_mime_body($html, $attachment);
    $headers .= implode("\r\n", $mimeHeaders) . "\r\n";

    $sent = @mail(implode(', ', $recipients), $subject, $body, $headers, '-f' . $from);

    if (!$sent) {
        dtss_mail_log('mail() returned false | ' . $context
            . ' | configure SMTP in mail-config.php so notifications are delivered reliably');
    }

    return $sent;
}

/** Append a line to data/leads/mail-errors.log. */
function dtss_mail_log($line)
{
    @file_put_contents(
        DTSS_LEADS_DIR . DIRECTORY_SEPARATOR . 'mail-errors.log',
        date('d-m-Y H:i:s') . ' | ' . $line . "\n",
        FILE_APPEND | LOCK_EX
    );
}

/* -----------------------------------------------------------------------------
 * Front-end response page
 * -------------------------------------------------------------------------- */

/**
 * Render a small self-contained confirmation / error screen and stop.
 * Deliberately does not include head.php / footer-link.php so it can never be
 * broken by a JS error on the main template.
 */
function dtss_form_response($ok, $heading, $message, $backUrl = 'index.php', $backLabel = 'Back to website')
{
    $accent = $ok ? '#fcaf17' : '#d9534f';
    $icon   = $ok ? '&#10003;' : '!';

    header('Content-Type: text/html; charset=UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<meta name="robots" content="noindex,nofollow">'
        . '<title>' . htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') . ' | DTSS</title>'
        . '<link rel="shortcut icon" href="img/fav.png">'
        . '<style>'
        . 'body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;'
        . 'font-family:Arial,Helvetica,sans-serif;background:#f4f4f4;color:#333;padding:24px;}'
        . '.card{background:#fff;max-width:520px;width:100%;padding:44px 36px;text-align:center;'
        . 'border-radius:6px;box-shadow:0 10px 40px rgba(0,0,0,.08);border-top:5px solid ' . $accent . ';}'
        . '.badge{width:64px;height:64px;line-height:64px;border-radius:50%;background:' . $accent . ';'
        . 'color:#fff;font-size:30px;margin:0 auto 20px;}'
        . 'h1{font-size:22px;margin:0 0 12px;letter-spacing:.5px;text-transform:uppercase;}'
        . 'p{margin:0 0 26px;color:#666;line-height:1.6;font-size:15px;}'
        . 'a.btn{display:inline-block;background:' . $accent . ';color:#fff;text-decoration:none;'
        . 'padding:12px 30px;font-weight:bold;font-size:14px;letter-spacing:.5px;border-radius:3px;}'
        . 'a.btn:hover{opacity:.88;}'
        . '</style></head><body><div class="card">'
        . '<div class="badge">' . $icon . '</div>'
        . '<h1>' . htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') . '</h1>'
        . '<p>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</p>'
        . '<a class="btn" href="' . htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8') . '">'
        . htmlspecialchars($backLabel, ENT_QUOTES, 'UTF-8') . '</a>'
        . '</div></body></html>';
    exit;
}
