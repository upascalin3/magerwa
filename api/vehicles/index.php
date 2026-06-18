<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/vehicles.php';

requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $page = (int) ($_GET['page'] ?? 1);
    $result = getVehicles($page);
    jsonResponse(['success' => true, ...$result]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $result = createVehicle($input);
    jsonResponse($result, $result['success'] ? 201 : 400);
}

jsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
