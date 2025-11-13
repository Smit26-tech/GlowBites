<?php
require_once 'helpers.php';
session_destroy();
respond(['success' => true, 'message' => 'Logged out', 'redirect' => 'login.html']);
