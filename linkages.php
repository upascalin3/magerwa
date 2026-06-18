<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/linkages.php';
require_once __DIR__ . '/includes/clients.php';
require_once __DIR__ . '/includes/vehicles.php';

requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = createLinkage($_POST);
    setFlash($result['success'] ? 'success' : 'danger', $result['message']);
    redirect('/linkages.php');
}

$page = (int) ($_GET['page'] ?? 1);
$result = getLinkages($page);
$linkages = $result['data'];
$pagination = $result['pagination'];
$flash = getFlash();

$allClients = getAllClients();
$unlinkedVehicles = getUnlinkedVehicles();

$currentPage = 'linkages';
$pageTitle = 'Linkages - MAGERWA VTMS';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="page-title mb-0"><i class="bi bi-link-45deg me-2"></i>Vehicle Linkages</h2>
        <p class="text-muted mb-0 small">Link vehicles to clients and assign plate numbers</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLinkageModal"
            <?= empty($allClients) || empty($unlinkedVehicles) ? 'disabled' : '' ?>>
        <i class="bi bi-link me-1"></i>Link Vehicle
    </button>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
        <?= sanitize($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (empty($allClients) || empty($unlinkedVehicles)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-1"></i>
        <?php if (empty($allClients)): ?>
            Register at least one client before creating linkages.
        <?php elseif (empty($unlinkedVehicles)): ?>
            All vehicles are already linked. Register more vehicles to create new linkages.
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="card content-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Vehicle-Client Records</span>
        <span class="badge bg-secondary"><?= $pagination['total'] ?> total</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($linkages)): ?>
            <div class="empty-state">
                <i class="bi bi-link-45deg d-block"></i>
                <p>No linkages created yet. Link a vehicle to a client to get started.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Plate No.</th>
                            <th>Vehicle</th>
                            <th>Chassis No.</th>
                            <th>Client</th>
                            <th>Client ID</th>
                            <th>Phone</th>
                            <th>Price (RWF)</th>
                            <th>Linked</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($linkages as $i => $link): ?>
                            <tr>
                                <td><?= ($pagination['current_page'] - 1) * $pagination['per_page'] + $i + 1 ?></td>
                                <td><span class="badge badge-plate"><?= sanitize($link['plate_number']) ?></span></td>
                                <td>
                                    <span class="fw-semibold"><?= sanitize($link['model_name']) ?></span>
                                    <br><small class="text-muted"><?= sanitize($link['manufacture_company']) ?> (<?= sanitize((string) $link['manufacture_year']) ?>)</small>
                                </td>
                                <td><code><?= sanitize($link['chassis_number']) ?></code></td>
                                <td class="fw-semibold"><?= sanitize($link['client_first_name'] . ' ' . $link['client_last_name']) ?></td>
                                <td><code><?= sanitize($link['client_national_id']) ?></code></td>
                                <td><?= sanitize($link['client_phone']) ?></td>
                                <td><?= number_format((float) $link['price'], 0, '.', ',') ?></td>
                                <td class="text-muted small"><?= date('M d, Y', strtotime($link['linked_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <?php if ($pagination['total_pages'] > 1): ?>
        <div class="card-footer bg-white">
            <?= renderPagination($pagination['current_page'], $pagination['total_pages'], '/linkages.php') ?>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="addLinkageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-link me-2"></i>Link Vehicle to Client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Vehicle</label>
                        <select class="form-select" name="vehicle_id" required>
                            <option value="">-- Choose an unlinked vehicle --</option>
                            <?php foreach ($unlinkedVehicles as $v): ?>
                                <option value="<?= $v['id'] ?>">
                                    <?= sanitize($v['model_name']) ?> — <?= sanitize($v['chassis_number']) ?> (<?= sanitize($v['manufacture_company']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select Client</label>
                        <select class="form-select" name="client_id" required>
                            <option value="">-- Choose a client --</option>
                            <?php foreach ($allClients as $c): ?>
                                <option value="<?= $c['id'] ?>">
                                    <?= sanitize($c['first_name'] . ' ' . $c['last_name']) ?> — <?= sanitize($c['national_id']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Plate Number</label>
                        <input type="text" class="form-control text-uppercase" name="plate_number" required
                               placeholder="e.g. RAB 123 A" maxlength="20">
                        <div class="form-text">Must be unique across all linkages.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create Linkage</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
