<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/vehicles.php';

requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = createVehicle($_POST);
    setFlash($result['success'] ? 'success' : 'danger', $result['message']);
    redirect('/vehicles.php');
}

$page = (int) ($_GET['page'] ?? 1);
$result = getVehicles($page);
$vehicles = $result['data'];
$pagination = $result['pagination'];
$flash = getFlash();

$currentPage = 'vehicles';
$pageTitle = 'Vehicles - MAGERWA VTMS';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="page-title mb-0"><i class="bi bi-car-front me-2"></i>Vehicle Management</h2>
        <p class="text-muted mb-0 small">Register and manage warehouse vehicles</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
        <i class="bi bi-plus-circle me-1"></i>Add Vehicle
    </button>
</div>

<?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
        <?= sanitize($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card content-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Registered Vehicles</span>
        <span class="badge bg-secondary"><?= $pagination['total'] ?> total</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($vehicles)): ?>
            <div class="empty-state">
                <i class="bi bi-car-front d-block"></i>
                <p>No vehicles registered yet. Click "Add Vehicle" to get started.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Chassis No.</th>
                            <th>Model</th>
                            <th>Manufacturer</th>
                            <th>Year</th>
                            <th>Price (RWF)</th>
                            <th>Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vehicles as $i => $vehicle): ?>
                            <tr>
                                <td><?= ($pagination['current_page'] - 1) * $pagination['per_page'] + $i + 1 ?></td>
                                <td><code><?= sanitize($vehicle['chassis_number']) ?></code></td>
                                <td class="fw-semibold"><?= sanitize($vehicle['model_name']) ?></td>
                                <td><?= sanitize($vehicle['manufacture_company']) ?></td>
                                <td><?= sanitize((string) $vehicle['manufacture_year']) ?></td>
                                <td><?= number_format((float) $vehicle['price'], 0, '.', ',') ?></td>
                                <td class="text-muted small"><?= date('M d, Y', strtotime($vehicle['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <?php if ($pagination['total_pages'] > 1): ?>
        <div class="card-footer bg-white">
            <?= renderPagination($pagination['current_page'], $pagination['total_pages'], '/vehicles.php') ?>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="addVehicleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Register New Vehicle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Chassis Number</label>
                            <input type="text" class="form-control" name="chassis_number" required
                                   placeholder="Unique chassis identifier">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Model Name</label>
                            <input type="text" class="form-control" name="model_name" required
                                   placeholder="e.g. Land Cruiser">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Manufacture Company</label>
                            <input type="text" class="form-control" name="manufacture_company" required
                                   placeholder="e.g. Toyota">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Manufacture Year</label>
                            <input type="number" class="form-control" name="manufacture_year" required
                                   min="1900" max="<?= date('Y') + 1 ?>" value="<?= date('Y') ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Price (RWF)</label>
                            <input type="number" class="form-control" name="price" required min="1" step="0.01">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Register Vehicle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
