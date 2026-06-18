<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (isLoggedIn()) {
    redirect('/dashboard.php');
}

$error = '';
$flash = getFlash();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = loginAdmin($_POST['email'] ?? '', $_POST['national_id'] ?? '');
    if ($result['success']) {
        redirect('/dashboard.php');
    }
    $error = $result['message'];
}

$pageTitle = 'Login - MAGERWA VTMS';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card-header">
            <div class="logo-icon"><i class="bi bi-truck-front-fill"></i></div>
            <h4 class="mb-1">MAGERWA VTMS</h4>
            <p class="mb-0 opacity-75 small">Vehicle Tracking Management System</p>
        </div>
        <div class="auth-card-body">
            <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] ?> py-2"><i class="bi bi-check-circle me-1"></i><?= sanitize($flash['message']) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-1"></i><?= sanitize($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" required
                               placeholder="admin@magerwa.com" value="<?= sanitize($_POST['email'] ?? '') ?>">
                    </div>
                </div>
                <div class="mb-4">
                    <label for="national_id" class="form-label">National ID</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="text" class="form-control" id="national_id" name="national_id" required
                               placeholder="Enter your National ID">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
                </button>
            </form>

            <p class="text-center mt-4 mb-0 small text-muted">
                Don't have an account? <a href="/signup.php" class="text-decoration-none">Register here</a>
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
