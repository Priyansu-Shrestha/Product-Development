<?php
/**
 * Contact Form API Endpoint
 * POST /api/contact.php
 */

require_once __DIR__ . '/config.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::error('Method Not Allowed', 405);
}

// Get JSON input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    Response::error('Invalid JSON data', 400);
}

// Sanitize input
$sanitized = Security::sanitize($data);

// Validation rules
$rules = [
    'name' => 'required|min:2|max:100',
    'email' => 'required|email',
    'phone' => 'required|phone',
    'company' => 'required|min:2|max:100',
    'service' => 'required',
    'message' => 'required|min:10|max:2000',
];

// Validate
$errors = Validator::validate($sanitized, $rules);
if ($errors !== true) {
    Response::error('Validation failed', 422, $errors);
}

// Save to database
$db = Database::getInstance()->connect();

$stmt = $db->prepare("
    INSERT INTO inquiries (name, email, phone, company, service, message, created_at)
    VALUES (?, ?, ?, ?, ?, ?, NOW())
");

if (!$stmt) {
    Logger::error('Database error: ' . $db->error);
    Response::error('Database error', 500);
}

$stmt->bind_param(
    'ssssss',
    $sanitized['name'],
    $sanitized['email'],
    $sanitized['phone'],
    $sanitized['company'],
    $sanitized['service'],
    $sanitized['message']
);

if (!$stmt->execute()) {
    Logger::error('Failed to insert inquiry: ' . $stmt->error);
    Response::error('Failed to save inquiry', 500);
}

$inquiry_id = $stmt->insert_id;
$stmt->close();

// Send email notification
$emailSent = Mailer::sendContactForm($sanitized);

// Log the submission
Logger::info("New inquiry submitted - ID: $inquiry_id, Email: " . $sanitized['email']);

// Return success response
Response::success(
    [
        'inquiry_id' => $inquiry_id,
        'email_sent' => $emailSent,
    ],
    'Inquiry submitted successfully'
);

?>