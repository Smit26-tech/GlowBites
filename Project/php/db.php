<?php
// db.php - database connection (edit if needed)
$DB_HOST = 'localhost';
$DB_NAME = 'glowbites';
$DB_USER = 'dbuser';
$DB_PASS = 'dbpass';
$DB_DSN = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8";

$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO($DB_DSN, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
  http_response_code(500);
  echo json_encode(['success' => false, 'error' => 'Database connection failed']);
  exit;
}
session_start();
