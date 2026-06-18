<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (isLoggedIn()) {
    redirect('/dashboard.php');
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = registerAdmin($_POST);
    if ($result['success']) {
        setFlash('success', $result['message'] . ' You can now login.');
        redirect('/index.php');
    }
    $error = $result['message'];
}

$pageTitle = 'Sign Up - MAGERWA VTMS';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card" style="max-width: 540px;">
        <div class="auth-card-header">
            <div class="logo-icon"><i class="bi bi-person-plus-fill"></i></div>
            <h4 class="mb-1">Admin Registration</h4>
            <p class="mb-0 opacity-75 small">Create your MAGERWA admin account</p>
        </div>
        <div class="auth-card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-1"></i><?= sanitize($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" required
                               value="<?= sanitize($_POST['first_name'] ?? '') ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" required
                               value="<?= sanitize($_POST['last_name'] ?? '') ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" required
                           value="<?= sanitize($_POST['email'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required
                           placeholder="+250 7XX XXX XXX" value="<?= sanitize($_POST['phone'] ?? '') ?>">
                </div>
                <div class="mb-4">
                    <label for="national_id" class="form-label">National ID</label>
                    <input type="text" class="form-control" id="national_id" name="national_id" required
                           placeholder="Used for login authentication" value="<?= sanitize($_POST['national_id'] ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-person-check me-1"></i>Create Account
                </button>
            </form>

            <p class="text-center mt-4 mb-0 small text-muted">
                Already registered? <a href="/index.php" class="text-decoration-none">Sign in</a>
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
