<?php
// helpers.php - small helpers for JSON endpoints
session_start();
header('Content-Type: application/json; charset=utf-8');

function input_json() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

function respond($data) {
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

function require_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'POST required']);
        exit;
    }
}

function require_auth() {
    if (empty($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
}
