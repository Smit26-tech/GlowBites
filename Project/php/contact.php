<?php
// filepath: d:\Project\php\contact.php
header('Content-Type: application/json');
require_once 'helpers.php';
require_once 'db.php';
require_post();
$data = json_decode(file_get_contents('php://input'), true);

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$message = trim($data['message'] ?? '');

if (!$name || !$email || !$message) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'All fields required']);
    exit;
}

$stmt = $pdo->prepare('INSERT INTO contacts (name, email, message, created_at) VALUES (:n,:e,:m,NOW())');
$stmt->execute(['n'=>$name,'e'=>$email,'m'=>$message]);
echo json_encode(['success' => true, 'message' => 'Message sent!']);
