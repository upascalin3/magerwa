<?php

function createClient(array $data): array
{
    $error = validateRequired([
        'first_name'  => 'First name',
        'last_name'   => 'Last name',
        'national_id' => 'National ID',
        'phone'       => 'Phone',
        'address'     => 'Address',
    ], $data);

    if ($error) {
        return ['success' => false, 'message' => $error];
    }

    $db = getDB();
    $check = $db->prepare('SELECT id FROM clients WHERE national_id = ?');
    $check->execute([trim($data['national_id'])]);
    if ($check->fetch()) {
        return ['success' => false, 'message' => 'A client with this National ID already exists.'];
    }

    $stmt = $db->prepare(
        'INSERT INTO clients (first_name, last_name, national_id, phone, address) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        trim($data['first_name']),
        trim($data['last_name']),
        trim($data['national_id']),
        trim($data['phone']),
        trim($data['address']),
    ]);

    return ['success' => true, 'message' => 'Client registered successfully.', 'id' => (int) $db->lastInsertId()];
}

function getClients(int $page = 1, int $perPage = 10): array
{
    $db = getDB();
    return paginate(
        $db,
        'SELECT COUNT(*) FROM clients',
        'SELECT * FROM clients ORDER BY created_at DESC',
        [],
        $page,
        $perPage
    );
}

function getAllClients(): array
{
    $db = getDB();
    return $db->query('SELECT id, first_name, last_name, national_id FROM clients ORDER BY first_name')->fetchAll();
}
