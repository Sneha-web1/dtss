<?php

/**
 * DTSS - "Contact Us" collector (branch-locator.php)
 * Stores the enquiry as JSON via leads-store.php and emails the team.
 */

if (session_id() === '') {
    @session_start();
}
require_once __DIR__ . '/leads-store.php';

dtss_migrate_legacy();
$allowedReturn = array('branch-locator.php', 'contact-us.php');
$returnTo = isset($_POST['return_to']) ? $_POST['return_to'] : '';
if (!in_array($returnTo, $allowedReturn, true)) {
    $returnTo = 'branch-locator.php';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $returnTo);
    exit;
}

$spam = dtss_spam_check();
if ($spam !== '') {
    dtss_form_response(false, 'Submission blocked', $spam, $returnTo);
}

$name    = dtss_clean(isset($_POST['name']) ? $_POST['name'] : '', 100);
$email   = dtss_clean(isset($_POST['email']) ? $_POST['email'] : '', 160);
$subject = dtss_clean(isset($_POST['subject']) ? $_POST['subject'] : '', 150);
$message = dtss_clean(isset($_POST['message']) ? $_POST['message'] : '', 500);
$isGrievance = isset($_POST['request_type']) && $_POST['request_type'] === 'privacy_grievance';

if (!isset($_POST['privacy_consent']) || $_POST['privacy_consent'] !== 'yes') {
    dtss_form_response(false, 'Consent required', 'Please agree to the Privacy Policy before submitting this form.', $returnTo, 'Back to the form');
}

$errors = array();
if ($name === '') {
    $errors[] = 'Please enter your name.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($message === '') {
    $errors[] = 'Please enter your message.';
}

if (!empty($errors)) {
    dtss_form_response(false, 'Please check your details', implode(' ', $errors), $returnTo, 'Back to the form');
}

$form = $isGrievance ? 'grievance' : 'contact';
if ($isGrievance) {
    $row = dtss_save_grievance(array(
        'name'             => $name,
        'email'            => $email,
        'subject'          => $subject,
        'message'          => $message,
        'status'           => 'Open',
        'response_due'     => date('Y-m-d', strtotime('+30 days')),
        'response_summary' => '',
    ) + dtss_form_consent_fields('Personal data grievance response'));
    if ($row === false) {
        dtss_form_response(
            false,
            'Grievance could not be recorded',
            'Please email contactus@dtss.in directly so the Grievance Officer can receive your complaint.',
            $returnTo,
            'Back to Contact Us'
        );
    }
} else {
    $row = dtss_save_lead('contact', array(
        'name'    => $name,
        'email'   => $email,
        'subject' => $subject,
        'message' => $message,
    ) + dtss_form_consent_fields('Responding to a website enquiry'));
    if ($row === false) {
        dtss_form_response(false, 'Enquiry could not be recorded', 'Please try again or email contactus@dtss.in.', $returnTo, 'Back to Contact Us');
    }
}

$_SESSION['dtss_last_submit'] = time();

$notificationSent = dtss_notify_lead($form, $row);
if ($isGrievance) {
    $confirmation = 'Your grievance has been recorded. Reference: ' . $row['id']
        . '. DTSS aims to acknowledge and respond within one month. Please quote this reference in any follow-up.';
    if (!$notificationSent) {
        $confirmation .= ' Automatic notification to the Grievance Officer failed; please also email contactus@dtss.in with this reference.';
    }
    dtss_form_response(true, 'Grievance received', $confirmation, $returnTo, 'Back to Contact Us');
}

dtss_form_response(
    true,
    'Thank you, ' . $name,
    'Your enquiry has been received. Reference ID: ' . $row['id'] . '. Our team will get back to you on ' . $email . ' shortly.',
    $returnTo,
    'Back to Contact Us'
);
