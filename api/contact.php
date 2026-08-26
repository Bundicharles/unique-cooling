<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');
$product = trim($_POST['product'] ?? '');
$honeypot = trim($_POST['website'] ?? '');

if ($honeypot !== '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'errors' => ['Spam detected.']]);
    exit;
}

if ($product) {
    $message = "Product: $product\n\n" . $message;
}

$errors = [];

if (empty($name)) $errors[] = 'Name is required';
if (empty($phone)) $errors[] = 'Phone is required';
if (empty($email)) {
    $errors[] = 'Email is required';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format';
}
if (empty($service)) $errors[] = 'Service is required';
if (empty($message)) $errors[] = 'Message is required';

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

try {
    insert('contacts', [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'service' => $service,
        'message' => $message,
        'status' => 'new'
    ]);

    $adminEmail = getSetting('email', 'info@uniquecoolingexperts.co.ke');
    $subject = 'New Contact Form Submission - ' . $name;
    $emailBody = "You have received a new contact form submission:\n\n";
    $emailBody .= "Name: $name\n";
    $emailBody .= "Phone: $phone\n";
    $emailBody .= "Email: $email\n";
    $emailBody .= "Service: $service\n";
    if ($product) {
        $emailBody .= "Product: $product\n";
    }
    $emailBody .= "Message: $message\n";
    $headers = "From: $adminEmail\n";
    $headers .= "Reply-To: $email\n";

    $mailResult = @mail($adminEmail, $subject, $emailBody, $headers);

    echo json_encode(['success' => true, 'message' => 'Message sent successfully! We will get back to you soon.']);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to send message. Please try again.']);
    exit;
}
