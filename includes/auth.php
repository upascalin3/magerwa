<?php

function registerAdmin(array $data): array
{
    $error = validateRequired([
        'first_name'  => 'First name',
        'last_name'   => 'Last name',
        'email'       => 'Email',
        'phone'       => 'Phone',
        'national_id' => 'National ID',
    ], $data);

    if ($error) {
        return ['success' => false, 'message' => $error];
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Invalid email address.'];
    }

    $db = getDB();

    $check = $db->prepare('SELECT id FROM admins WHERE email = ? OR national_id = ?');
    $check->execute([$data['email'], $data['national_id']]);
    if ($check->fetch()) {
        return ['success' => false, 'message' => 'Email or National ID already registered.'];
    }

    $stmt = $db->prepare(
        'INSERT INTO admins (first_name, last_name, email, phone, national_id) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        trim($data['first_name']),
        trim($data['last_name']),
        trim($data['email']),
        trim($data['phone']),
        trim($data['national_id']),
    ]);

    return ['success' => true, 'message' => 'Admin registered successfully.', 'id' => (int) $db->lastInsertId()];
}

function loginAdmin(string $email, string $nationalId): array
{
    if (trim($email) === '' || trim($nationalId) === '') {
        return ['success' => false, 'message' => 'Email and National ID are required.'];
    }

    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM admins WHERE email = ? AND national_id = ?');
    $stmt->execute([trim($email), trim($nationalId)]);
    $admin = $stmt->fetch();

    if (!$admin) {
        return ['success' => false, 'message' => 'Invalid email or National ID.'];
    }

    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['first_name'] . ' ' . $admin['last_name'];
    $_SESSION['admin_email'] = $admin['email'];

    return ['success' => true, 'message' => 'Login successful.', 'admin' => [
        'id'         => $admin['id'],
        'first_name' => $admin['first_name'],
        'last_name'  => $admin['last_name'],
        'email'      => $admin['email'],
    ]];
}

function isLoggedIn(): bool
{
    return isset($_SESSION['admin_id']);
}

function requireAuth(): void
{
    if (!isLoggedIn()) {
        if (isApiRequest()) {
            jsonResponse(['success' => false, 'message' => 'Unauthorized. Please login.'], 401);
        }
        redirect('/index.php');
    }
}

function isApiRequest(): bool
{
    return str_contains($_SERVER['REQUEST_URI'] ?? '', '/api/');
}

function logoutAdmin(): void
{
    session_destroy();
}
