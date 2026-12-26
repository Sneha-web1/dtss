<?php
/**
 * DTSS - Resume upload handler (resume-upload.php)
 * Saves the application to data/leads/resume.json, stores the CV in
 * data/leads/resumes/ (blocked from public web access) and emails the team.
 */
if (session_id() === '') {
    @session_start();
}
require_once __DIR__ . '/leads-store.php';

$back      = 'resume-upload';
$backLabel = 'Back to resume form';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $back);
    exit;
}

/* --- honeypot / flood guard --- */
$spam = dtss_spam_check();
if ($spam !== '') {
    dtss_form_response(false, 'Submission blocked', $spam, $back, $backLabel);
}

/* --- collect --- */
$name     = dtss_clean(isset($_POST['name']) ? $_POST['name'] : '', 100);
$phone    = dtss_clean(isset($_POST['phone']) ? $_POST['phone'] : '', 20);
$email    = dtss_clean(isset($_POST['email']) ? $_POST['email'] : '', 150);
$position = dtss_clean(isset($_POST['position']) ? $_POST['position'] : '', 100);
$message  = dtss_clean(isset($_POST['message']) ? $_POST['message'] : '', 500);

/* --- validate --- */
$errors = array();
if ($name === '') {
    $errors[] = 'Please enter your name.';
}
$digits = preg_replace('/\D+/', '', $phone);
if (!preg_match('/^[0-9]{10}$/', $digits)) {
    $errors[] = 'Please enter a valid phone number.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($position === '') {
    $errors[] = 'Please select the position you are applying for.';
}
if (!isset($_POST['privacy_consent']) || $_POST['privacy_consent'] !== 'yes') {
    $errors[] = 'Please agree to the Privacy Policy before submitting your application.';
}

/* --- resume file --- */
$maxBytes = 5 * 1024 * 1024;
$allowed  = array('pdf', 'doc', 'docx');
$file     = isset($_FILES['resume']) ? $_FILES['resume'] : null;
$ext      = '';

if (!$file || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
    $errors[] = 'Please attach your resume.';
} elseif ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
    $errors[] = 'Your resume is too large. Please upload a file under 5 MB.';
} elseif ($file['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'The file could not be uploaded. Please try again.';
} else {
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        $errors[] = 'Only PDF, DOC or DOCX files are accepted.';
    } elseif ($file['size'] > $maxBytes) {
        $errors[] = 'Your resume is too large. Please upload a file under 5 MB.';
    } elseif (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'The file could not be uploaded. Please try again.';
    } elseif (function_exists('finfo_open')) {
        $fi   = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $fi ? finfo_file($fi, $file['tmp_name']) : '';
        if ($fi) {
            finfo_close($fi);
        }
        $okMimes = array(
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/octet-stream',
            'application/x-ole-storage',
            'application/CDFV2',
        );
        if ($mime !== '' && !in_array($mime, $okMimes, true)) {
            $errors[] = 'The uploaded file does not look like a PDF or Word document.';
        }
    }
}

if (!empty($errors)) {
    dtss_form_response(false, 'Please check your details', implode(' ', $errors), $back, $backLabel);
}

/* --- store the file outside public reach --- */
dtss_leads_bootstrap();
$dir = DTSS_LEADS_DIR . DIRECTORY_SEPARATOR . 'resumes';
if (!is_dir($dir)) {
    @mkdir($dir, 0755, true);
}
if (!file_exists($dir . DIRECTORY_SEPARATOR . 'index.html')) {
    @file_put_contents($dir . DIRECTORY_SEPARATOR . 'index.html', '');
}

$stored = date('YmdHis') . '-' . substr(md5(uniqid('', true)), 0, 8) . '.' . $ext;
if (!@move_uploaded_file($file['tmp_name'], $dir . DIRECTORY_SEPARATOR . $stored)) {
    dtss_form_response(false, 'Upload failed', 'Sorry, we could not save your resume. Please try again or email it to contactus@dtss.in.', $back, $backLabel);
}

$_SESSION['dtss_last_submit'] = time();

$row = dtss_save_lead('resume', array(
    'name'            => $name,
    'phone'           => $phone,
    'email'           => $email,
    'position'        => $position,
    'message'         => $message,
    'resume'          => $stored,
    'resume_original' => dtss_clean($file['name'], 200),
) + dtss_form_consent_fields('Recruitment and application follow-up'));
if ($row === false) {
    $storedPath = $dir . DIRECTORY_SEPARATOR . $stored;
    if (is_file($storedPath) && !unlink($storedPath)) {
        error_log('DTSS: failed to remove resume file after its submission could not be recorded.');
    }
    dtss_form_response(false, 'Application could not be recorded', 'Please try again or email your resume to contactus@dtss.in.', $back, $backLabel);
}

dtss_notify_lead('resume', $row);

dtss_form_response(true, 'Thank you for applying!', 'We have received your resume for the ' . $position . ' position. Reference ID: ' . $row['id'] . '. Our HR team will get in touch with you if your profile matches our requirements.', $back, $backLabel);
