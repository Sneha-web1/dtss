<?php
/**
 * DTSS - "Book a Free Facility Audit" collector
 * -----------------------------------------------------------------------------
 * Handles both audit forms:
 *   - the popup in header.php        (source = popup)
 *   - the home banner form in index.php (source = home)
 *
 * Stores the enquiry as JSON via leads-store.php and emails the team.
 */

if (session_id() === '') {
    @session_start();
}
require_once __DIR__ . '/leads-store.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function dtss_audit_error_redirect($heading, $message, $source)
{
    $_SESSION['dtss_form_error'] = array(
        'heading' => $heading,
        'message' => $message,
        'source' => $source,
    );
    $_SESSION['dtss_form_values'] = $_POST;
    header('Location: index.php' . ($source === 'popup' ? '#audit-popup' : '#form1'));
    exit;
}

/* --- which form posted ---------------------------------------------------- */
$source = isset($_POST['form_source']) ? $_POST['form_source'] : 'popup';
$form   = ($source === 'home') ? 'facility_audit_home' : 'facility_audit_popup';

/* --- honeypot / flood guard ----------------------------------------------- */
$spam = dtss_spam_check();
if ($spam !== '') {
    dtss_audit_error_redirect('Submission blocked', $spam, $source);
}
if (!isset($_POST['privacy_consent']) || $_POST['privacy_consent'] !== 'yes') {
    dtss_audit_error_redirect('Consent required', 'Please agree to the Privacy Policy before submitting this form.', $source);
}

/* --- collect (accepts the field names used by either form) ---------------- */
$name         = dtss_clean(isset($_POST['name']) ? $_POST['name'] : '', 100);
$email        = dtss_clean(isset($_POST['email']) ? $_POST['email'] : '', 160);
$mobile       = isset($_POST['mobile_no']) ? $_POST['mobile_no'] : (isset($_POST['phone']) ? $_POST['phone'] : '');
$mobile       = preg_replace('/[^0-9\+]/', '', dtss_clean($mobile, 20));
$organisation = isset($_POST['organisation_name']) ? $_POST['organisation_name'] : (isset($_POST['organization_name']) ? $_POST['organization_name'] : '');
$organisation = dtss_clean($organisation, 100);

/* --- validate ------------------------------------------------------------- */
$errors = array();

if ($name === '') {
    $errors[] = 'Please enter your name.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid work email address.';
}
if (!preg_match('/^[0-9]{10}$/', preg_replace('/[^0-9]/', '', $mobile))) {
    $errors[] = 'Please enter a valid 10 digit contact number.';
}
if ($organisation === '') {
    $errors[] = 'Please enter your organisation name.';
}

if (!empty($errors)) {
    dtss_audit_error_redirect('Please check your details', implode(' ', $errors), $source);
}

/* --- store ---------------------------------------------------------------- */
$row = dtss_save_lead($form, array(
    'name'              => $name,
    'email'             => $email,
    'mobile_no'         => $mobile,
    'organisation_name' => $organisation,
) + dtss_form_consent_fields('Responding to a facility audit request'));
if ($row === false) {
    dtss_form_response(false, 'Request could not be recorded', 'Please try again or contact DTSS directly.', 'index.php');
}

$_SESSION['dtss_last_submit'] = time();

/* --- notify --------------------------------------------------------------- */
dtss_notify_lead($form, $row);

/* --- confirm -------------------------------------------------------------- */
dtss_form_response(
    true,
    'Thank you, ' . $name,
    'Your free facility audit request has been received. Reference ID: ' . $row['id'] . '. Our team will contact you on ' . $email . ' shortly.',
    'index.php',
    'Back to home'
);
