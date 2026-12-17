<?php
/**
 * RH Cleaning Solutions - Contact / Quote Form Handler
 * Secure form processing with basic validation and spam protection.
 */

// Configuration - UPDATE THESE WITH YOUR DETAILS
$config = [
    'to_email'       => 'info@rhcleaningsolution.co.uk',
    'from_email'     => 'noreply@rhcleaningsolution.co.uk',
    'from_name'      => 'RH Cleaning Solutions Website',
    'subject_prefix' => '[Website Enquiry] ',
    'success_redirect' => '/thank-you.html',
    'error_redirect'   => '/contact.html?error=1',
];

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /contact.html');
    exit;
}

// Honeypot spam protection
if (!empty($_POST['website_url'])) {
    // Bot detected - silently succeed
    header('Location: ' . $config['success_redirect']);
    exit;
}

// Collect and sanitise input
$name    = isset($_POST['name']) ? trim(strip_tags($_POST['name'])) : '';
$email   = isset($_POST['email']) ? trim(filter_var($_POST['email'], FILTER_SANITIZE_EMAIL)) : '';
$phone   = isset($_POST['phone']) ? trim(strip_tags($_POST['phone'])) : '';
$service = isset($_POST['service']) ? trim(strip_tags($_POST['service'])) : '';
$message = isset($_POST['message']) ? trim(strip_tags($_POST['message'])) : '';
$source  = isset($_POST['source']) ? trim(strip_tags($_POST['source'])) : 'Contact Form';

// Validation
$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Please enter your name.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if (empty($phone) || strlen(preg_replace('/\D/', '', $phone)) < 10) {
    $errors[] = 'Please enter a valid phone number.';
}

if (empty($message) || strlen($message) < 10) {
    $errors[] = 'Please enter a message (at least 10 characters).';
}

// Rate limiting (simple session-based)
session_start();
$now = time();
if (isset($_SESSION['last_submit']) && ($now - $_SESSION['last_submit']) < 30) {
    $errors[] = 'Please wait a moment before submitting again.';
}

if (!empty($errors)) {
    // Redirect back with error (or handle via session flash)
    header('Location: ' . $config['error_redirect']);
    exit;
}

$_SESSION['last_submit'] = $now;

// Build email
$subject = $config['subject_prefix'] . $source . ' – ' . $name;

$body = "New enquiry from the RH Cleaning Solutions website\n";
$body .= "================================================\n\n";
$body .= "Name:     " . $name . "\n";
$body .= "Email:    " . $email . "\n";
$body .= "Phone:    " . $phone . "\n";
$body .= "Service:  " . ($service ?: 'Not specified') . "\n";
$body .= "Source:   " . $source . "\n\n";
$body .= "Message:\n" . $message . "\n\n";
$body .= "------------------------------------------------\n";
$body .= "Sent: " . date('Y-m-d H:i:s') . "\n";
$body .= "IP:   " . ($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . "\n";

$headers = [
    'From: ' . $config['from_name'] . ' <' . $config['from_email'] . '>',
    'Reply-To: ' . $name . ' <' . $email . '>',
    'X-Mailer: PHP/' . phpversion(),
    'Content-Type: text/plain; charset=UTF-8',
];

// Attempt to send
$sent = @mail(
    $config['to_email'],
    $subject,
    $body,
    implode("\r\n", $headers)
);

if ($sent) {
    header('Location: ' . $config['success_redirect']);
} else {
    // Log failure if needed, still redirect to avoid exposing errors
    header('Location: ' . $config['error_redirect']);
}
exit;
