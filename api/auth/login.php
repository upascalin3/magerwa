<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $email = $input['email'] ?? '';
    $nationalId = $input['national_id'] ?? '';
    $result = loginAdmin($email, $nationalId);
    jsonResponse($result, $result['success'] ? 200 : 401);
}

jsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
