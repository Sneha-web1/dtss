<?php
if (session_id() === '') {
    session_start();
}

require_once __DIR__ . '/leads-store.php';
header('Content-Type: application/json; charset=UTF-8');

function dtss_esg_response($success, $message, $reference = '')
{
    echo json_encode(array(
        'success'      => $success,
        'message'      => $message,
        'reference_id' => $reference,
    ));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    dtss_esg_response(false, 'Method not allowed.');
}

$spam = dtss_spam_check();
if ($spam !== '') {
    http_response_code(429);
    dtss_esg_response(false, $spam);
}

if (!isset($_POST['privacy_consent']) || $_POST['privacy_consent'] !== 'yes') {
    http_response_code(400);
    dtss_esg_response(false, 'Please agree to the Privacy Policy before continuing.');
}

$name  = dtss_clean(isset($_POST['name']) ? $_POST['name'] : '', 100);
$phone = preg_replace('/\D+/', '', dtss_clean(isset($_POST['phone']) ? $_POST['phone'] : '', 40));
$email = dtss_clean(isset($_POST['email']) ? $_POST['email'] : '', 160);

if ($name === '' || !preg_match('/^[0-9]{10}$/', $phone) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    dtss_esg_response(false, 'Please provide a name, valid email address, and a 10 digit phone number.');
}

$row = dtss_save_lead('esg_report', array(
    'name'  => $name,
    'phone' => $phone,
    'email' => $email,
) + dtss_form_consent_fields('ESG report download and request follow-up'));
if ($row === false) {
    http_response_code(500);
    dtss_esg_response(false, 'Unable to save your request. Please try again.');
}

$_SESSION['dtss_last_submit'] = time();
dtss_notify_lead('esg_report', $row);

dtss_esg_response(true, 'Your request has been received.', $row['id']);
