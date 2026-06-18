<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/linkages.php';

requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $page = (int) ($_GET['page'] ?? 1);
    $result = getLinkages($page);
    jsonResponse(['success' => true, ...$result]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $result = createLinkage($input);
    jsonResponse($result, $result['success'] ? 201 : 400);
}

jsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
