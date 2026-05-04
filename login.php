<?php
require_once __DIR__ . '/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $result = login_or_create_account($_POST['username'] ?? '', $_POST['password'] ?? '');

        if ($result['ok'] && $result['role'] === 'admin') {
            $_SESSION['admin_user'] = $result['username'];
            header('Location: admin/dashboard.php');
            exit;
        }

        $error = 'Invalid admin username or password.';
    } catch (Throwable $exception) {
        $error = 'Database connection failed. Please start MySQL and import database.sql.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Virtual University Events Directory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><img class="brand-mark" src="assets/img/hero-campus.png" alt="VU Events"> <span data-i18n="brand">VU Events</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="index.php" data-i18n="nav_home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="events.php" data-i18n="nav_events">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php" data-i18n="nav_about">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php" data-i18n="nav_contact">Contact Us</a></li>
                <li class="nav-item"><a class="btn btn-sm btn-primary active" href="login.php"><i class="bi bi-box-arrow-in-right"></i> <span data-i18n="nav_login">Login</span></a></li>
                <li class="nav-item"><button class="btn btn-sm btn-outline-secondary" type="button" data-lang-toggle>العربية</button></li>
                <li class="nav-item"><button class="btn btn-sm btn-outline-secondary" type="button" data-theme-toggle title="Toggle night mode"><i class="bi bi-moon-stars"></i></button></li>
            </ul>
        </div>
    </div>
</nav>

<main class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="surface p-4">
                    <p class="text-uppercase fw-bold text-primary mb-1" data-i18n="login_access">Access</p>
                    <h1 class="section-title" data-i18n="login_title">Login</h1>
                    <p class="meta" data-i18n="login_help">Enter the administrator account to open the control panel.</p>
                    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label" for="username" data-i18n="login_username">Username</label>
                            <input class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password" data-i18n="login_password">Password</label>
                            <input class="form-control" id="password" name="password" type="password" required>
                        </div>
                        <button class="btn btn-primary" type="submit"><i class="bi bi-box-arrow-in-right"></i> <span data-i18n="login_button">Continue</span></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
