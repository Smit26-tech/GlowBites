<?php
require_once 'helpers.php';
require_once 'db.php';
require_auth();
require_post();
$data = input_json();

$userId = $_SESSION['user_id'];
$display = $data['display_name'] ?? null;
$phone = $data['phone'] ?? null;

$stmt = $pdo->prepare('UPDATE users SET display_name = :d, phone = :p WHERE id = :id');
$stmt->execute(['d'=>$display,'p'=>$phone,'id'=>$userId]);
respond(['success' => true, 'message' => 'Profile updated']);
