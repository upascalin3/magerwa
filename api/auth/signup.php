<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $result = registerAdmin($input);
    jsonResponse($result, $result['success'] ? 201 : 400);
}

jsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
