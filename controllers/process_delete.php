<?php
require_once __DIR__ . '/../includes/session_check.php';
requireLogin();
require_once __DIR__ . '/AsetController.php';
$controller = new AsetController();
$id = $_GET['id'] ?? '';
$controller->destroy($id);
