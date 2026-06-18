<?php

function createLinkage(array $data): array
{
    $error = validateRequired([
        'vehicle_id'   => 'Vehicle',
        'client_id'    => 'Client',
        'plate_number' => 'Plate number',
    ], $data);

    if ($error) {
        return ['success' => false, 'message' => $error];
    }

    $vehicleId = (int) $data['vehicle_id'];
    $clientId = (int) $data['client_id'];
    $plateNumber = strtoupper(trim($data['plate_number']));

    if (!preg_match('/^[A-Z0-9\-\s]{3,20}$/', $plateNumber)) {
        return ['success' => false, 'message' => 'Invalid plate number format.'];
    }

    $db = getDB();

    $vehicleCheck = $db->prepare('SELECT id FROM vehicles WHERE id = ?');
    $vehicleCheck->execute([$vehicleId]);
    if (!$vehicleCheck->fetch()) {
        return ['success' => false, 'message' => 'Vehicle not found.'];
    }

    $clientCheck = $db->prepare('SELECT id FROM clients WHERE id = ?');
    $clientCheck->execute([$clientId]);
    if (!$clientCheck->fetch()) {
        return ['success' => false, 'message' => 'Client not found.'];
    }

    $linkedCheck = $db->prepare('SELECT id FROM vehicle_linkages WHERE vehicle_id = ?');
    $linkedCheck->execute([$vehicleId]);
    if ($linkedCheck->fetch()) {
        return ['success' => false, 'message' => 'This vehicle is already linked to a client.'];
    }

    $plateCheck = $db->prepare('SELECT id FROM vehicle_linkages WHERE plate_number = ?');
    $plateCheck->execute([$plateNumber]);
    if ($plateCheck->fetch()) {
        return ['success' => false, 'message' => 'This plate number is already in use.'];
    }

    $stmt = $db->prepare(
        'INSERT INTO vehicle_linkages (vehicle_id, client_id, plate_number) VALUES (?, ?, ?)'
    );
    $stmt->execute([$vehicleId, $clientId, $plateNumber]);

    return ['success' => true, 'message' => 'Vehicle linked successfully.', 'id' => (int) $db->lastInsertId()];
}

function getLinkages(int $page = 1, int $perPage = 10): array
{
    $db = getDB();
    $countSql = 'SELECT COUNT(*) FROM vehicle_linkages';

    $dataSql = 'SELECT vl.id, vl.plate_number, vl.linked_at,
                       v.chassis_number, v.model_name, v.manufacture_company, v.manufacture_year, v.price,
                       c.first_name AS client_first_name, c.last_name AS client_last_name,
                       c.national_id AS client_national_id, c.phone AS client_phone, c.address AS client_address
                FROM vehicle_linkages vl
                JOIN vehicles v ON vl.vehicle_id = v.id
                JOIN clients c ON vl.client_id = c.id
                ORDER BY vl.linked_at DESC';

    return paginate($db, $countSql, $dataSql, [], $page, $perPage);
}

function getDashboardStats(): array
{
    $db = getDB();
    return [
        'clients'   => (int) $db->query('SELECT COUNT(*) FROM clients')->fetchColumn(),
        'vehicles'  => (int) $db->query('SELECT COUNT(*) FROM vehicles')->fetchColumn(),
        'linkages'  => (int) $db->query('SELECT COUNT(*) FROM vehicle_linkages')->fetchColumn(),
        'unlinked'  => (int) $db->query(
            'SELECT COUNT(*) FROM vehicles v LEFT JOIN vehicle_linkages vl ON v.id = vl.vehicle_id WHERE vl.id IS NULL'
        )->fetchColumn(),
    ];
}
