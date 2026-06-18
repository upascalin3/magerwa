<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/clients.php';

requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = createClient($_POST);
    setFlash($result['success'] ? 'success' : 'danger', $result['message']);
    redirect('/clients.php');
}

$page = (int) ($_GET['page'] ?? 1);
$result = getClients($page);
$clients = $result['data'];
$pagination = $result['pagination'];
$flash = getFlash();

$currentPage = 'clients';
$pageTitle = 'Clients - MAGERWA VTMS';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="page-title mb-0"><i class="bi bi-people me-2"></i>Client Management</h2>
        <p class="text-muted mb-0 small">Register and manage warehouse clients</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClientModal">
        <i class="bi bi-person-plus me-1"></i>Add Client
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
        <span>Registered Clients</span>
        <span class="badge bg-secondary"><?= $pagination['total'] ?> total</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($clients)): ?>
            <div class="empty-state">
                <i class="bi bi-people d-block"></i>
                <p>No clients registered yet. Click "Add Client" to get started.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>National ID</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $i => $client): ?>
                            <tr>
                                <td><?= ($pagination['current_page'] - 1) * $pagination['per_page'] + $i + 1 ?></td>
                                <td class="fw-semibold"><?= sanitize($client['first_name'] . ' ' . $client['last_name']) ?></td>
                                <td><code><?= sanitize($client['national_id']) ?></code></td>
                                <td><?= sanitize($client['phone']) ?></td>
                                <td><?= sanitize($client['address']) ?></td>
                                <td class="text-muted small"><?= date('M d, Y', strtotime($client['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <?php if ($pagination['total_pages'] > 1): ?>
        <div class="card-footer bg-white">
            <?= renderPagination($pagination['current_page'], $pagination['total_pages'], '/clients.php') ?>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="addClientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Register New Client</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">National ID</label>
                        <input type="text" class="form-control" name="national_id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone" required placeholder="+250 7XX XXX XXX">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="address" rows="2" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Register Client</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
