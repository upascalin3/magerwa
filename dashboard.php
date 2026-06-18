<?php

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/linkages.php';

requireAuth();

$stats = getDashboardStats();
$currentPage = 'dashboard';
$pageTitle = 'Dashboard - MAGERWA VTMS';
require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-4">
    <h2 class="page-title"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h2>
    <p class="text-muted">Welcome back, <?= sanitize($_SESSION['admin_name']) ?>. Here's your warehouse overview.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon clients"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="text-muted small">Total Clients</div>
                    <div class="fs-3 fw-bold"><?= $stats['clients'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon vehicles"><i class="bi bi-car-front-fill"></i></div>
                <div>
                    <div class="text-muted small">Total Vehicles</div>
                    <div class="fs-3 fw-bold"><?= $stats['vehicles'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon linkages"><i class="bi bi-link-45deg"></i></div>
                <div>
                    <div class="text-muted small">Active Linkages</div>
                    <div class="fs-3 fw-bold"><?= $stats['linkages'] ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon unlinked"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div>
                    <div class="text-muted small">Unlinked Vehicles</div>
                    <div class="fs-3 fw-bold"><?= $stats['unlinked'] ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card content-card h-100">
            <div class="card-body text-center py-4">
                <i class="bi bi-person-plus fs-1 text-primary mb-3 d-block"></i>
                <h5>Register Client</h5>
                <p class="text-muted small">Add a new client to the system</p>
                <a href="/clients.php" class="btn btn-primary btn-sm">Go to Clients</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card content-card h-100">
            <div class="card-body text-center py-4">
                <i class="bi bi-plus-circle fs-1 text-primary mb-3 d-block"></i>
                <h5>Register Vehicle</h5>
                <p class="text-muted small">Add a new vehicle to inventory</p>
                <a href="/vehicles.php" class="btn btn-primary btn-sm">Go to Vehicles</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card content-card h-100">
            <div class="card-body text-center py-4">
                <i class="bi bi-link fs-1 text-primary mb-3 d-block"></i>
                <h5>Link Vehicle</h5>
                <p class="text-muted small">Assign plate number to client</p>
                <a href="/linkages.php" class="btn btn-primary btn-sm">Go to Linkages</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
