<?php
header('Content-Type: application/json');

require_once dirname(__DIR__) . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$propertyId = filter_input(INPUT_POST, 'property_id', FILTER_VALIDATE_INT);
$name = trim($_POST['name'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if (!$propertyId || $name === '' || $mobile === '' || $email === '') {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit;
}

if (!preg_match('/^[0-9+\-\s]{10,15}$/', $mobile)) {
    echo json_encode(['success' => false, 'message' => 'Invalid mobile number.']);
    exit;
}

$check = $pdo->prepare('SELECT id FROM properties WHERE id = ?');
$check->execute([$propertyId]);
if (!$check->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Property not found.']);
    exit;
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO enquiries (property_id, name, mobile, email, message) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$propertyId, $name, $mobile, $email, $message]);

    echo json_encode(['success' => true, 'message' => 'Enquiry Sent Successfully!']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Could not save enquiry. Please try again.']);
}
