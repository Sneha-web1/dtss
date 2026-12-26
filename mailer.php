<?php

require_once __DIR__ . '/leads-store.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['submit_form'])) {
    header('Location: index.php');
    exit;
}

$name = dtss_clean(isset($_POST['username']) ? $_POST['username'] : '', 120);
$email = dtss_clean(isset($_POST['email']) ? $_POST['email'] : '', 160);
$phone = dtss_clean(isset($_POST['contact']) ? $_POST['contact'] : '', 40);

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '') {
    header('Location: 404.html');
    exit;
}
if (!isset($_POST['privacy_consent']) || $_POST['privacy_consent'] !== 'yes') {
    dtss_form_response(false, 'Consent required', 'Please agree to the Privacy Policy before submitting this form.', 'index.php');
}

$row = dtss_save_lead('report', array(
    'name'  => $name,
    'email' => $email,
    'phone' => $phone,
) + dtss_form_consent_fields('Responding to a report request'));
if ($row === false) {
    dtss_form_response(false, 'Request could not be recorded', 'Please try again or contact DTSS directly.', 'index.php');
}

dtss_notify_lead('report', $row);
dtss_form_response(
    true,
    'Request received',
    'Your report request has been received. Reference ID: ' . $row['id'] . '. A confirmation has been sent to your email address.',
    'index.php'
);