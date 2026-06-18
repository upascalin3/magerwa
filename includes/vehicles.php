<?php

function createVehicle(array $data): array
{
    $error = validateRequired([
        'chassis_number'      => 'Chassis number',
        'manufacture_company' => 'Manufacture company',
        'manufacture_year'    => 'Manufacture year',
        'price'               => 'Price',
        'model_name'          => 'Model name',
    ], $data);

    if ($error) {
        return ['success' => false, 'message' => $error];
    }

    $year = (int) $data['manufacture_year'];
    $currentYear = (int) date('Y');
    if ($year < 1900 || $year > $currentYear + 1) {
        return ['success' => false, 'message' => 'Invalid manufacture year.'];
    }

    $price = (float) $data['price'];
    if ($price <= 0) {
        return ['success' => false, 'message' => 'Price must be greater than zero.'];
    }

    $db = getDB();
    $check = $db->prepare('SELECT id FROM vehicles WHERE chassis_number = ?');
    $check->execute([trim($data['chassis_number'])]);
    if ($check->fetch()) {
        return ['success' => false, 'message' => 'A vehicle with this chassis number already exists.'];
    }

    $stmt = $db->prepare(
        'INSERT INTO vehicles (chassis_number, manufacture_company, manufacture_year, price, model_name)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        trim($data['chassis_number']),
        trim($data['manufacture_company']),
        $year,
        $price,
        trim($data['model_name']),
    ]);

    return ['success' => true, 'message' => 'Vehicle registered successfully.', 'id' => (int) $db->lastInsertId()];
}

function getVehicles(int $page = 1, int $perPage = 10): array
{
    $db = getDB();
    return paginate(
        $db,
        'SELECT COUNT(*) FROM vehicles',
        'SELECT * FROM vehicles ORDER BY created_at DESC',
        [],
        $page,
        $perPage
    );
}

function getUnlinkedVehicles(): array
{
    $db = getDB();
    $sql = 'SELECT v.id, v.chassis_number, v.model_name, v.manufacture_company
            FROM vehicles v
            LEFT JOIN vehicle_linkages vl ON v.id = vl.vehicle_id
            WHERE vl.id IS NULL
            ORDER BY v.model_name';
    return $db->query($sql)->fetchAll();
}
