<?php
require_once __DIR__ . '/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$error = '';

if (!empty($_SESSION['admin_user'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $result = login_or_create_account($_POST['username'] ?? '', $_POST['password'] ?? '');

        if ($result['ok'] && $result['role'] === 'admin') {
            $_SESSION['admin_user'] = $result['username'];
            header('Location: dashboard.php');
            exit;
        }

        if ($result['ok']) {
            $_SESSION['site_user'] = $result['username'];
            header('Location: ../index.php');
            exit;
        }

        $error = $result['message'];
    } catch (Throwable $exception) {
        $error = 'Database connection failed. Import database.sql and check admin/db.php.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | VU Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body class="admin-shell">
<main class="container py-5">
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-outline-secondary" type="button" data-lang-toggle>Arabic</button>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="surface p-4">
                <h1 class="h3 section-title mb-1"><i class="bi bi-person-lock"></i> Admin Login</h1>
                <p class="meta">Use username admin and password admin after importing database.sql.</p>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" name="password" type="password" required>
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <a href="../index.php">Back to site</a>
                        <button class="btn btn-primary" type="submit">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script src="../assets/js/main.js"></script>
</body>
</html>
