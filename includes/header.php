<?php
$currentPage = $currentPage ?? '';
$adminName = $_SESSION['admin_name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($pageTitle ?? 'MAGERWA VTMS') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php if (isLoggedIn()): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="/dashboard.php">
            <i class="bi bi-truck-front-fill me-2"></i>MAGERWA VTMS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link<?= $currentPage === 'dashboard' ? ' active' : '' ?>" href="/dashboard.php">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $currentPage === 'clients' ? ' active' : '' ?>" href="/clients.php">
                        <i class="bi bi-people me-1"></i>Clients
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $currentPage === 'vehicles' ? ' active' : '' ?>" href="/vehicles.php">
                        <i class="bi bi-car-front me-1"></i>Vehicles
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?= $currentPage === 'linkages' ? ' active' : '' ?>" href="/linkages.php">
                        <i class="bi bi-link-45deg me-1"></i>Linkages
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white-50 small d-none d-md-inline">
                    <i class="bi bi-person-circle me-1"></i><?= sanitize($adminName) ?>
                </span>
                <a href="/logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>

<main class="<?= isLoggedIn() ? 'container-fluid py-4 px-3 px-lg-4' : '' ?>">
