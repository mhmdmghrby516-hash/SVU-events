<?php
require_once __DIR__ . '/db.php';
require_admin();
$message = $_GET['message'] ?? '';
$error = '';

try {
    $events = db()->query('SELECT * FROM events ORDER BY event_date ASC, id ASC')->fetchAll();
} catch (Throwable $exception) {
    $events = [];
    $error = 'Database connection failed. Import database.sql and check admin/db.php.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | VU Events Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body class="admin-shell">
<nav class="navbar navbar-expand-lg site-nav">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php"><i class="bi bi-speedometer2"></i> Admin Panel</a>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary btn-sm" type="button" data-lang-toggle>Arabic</button>
            <a class="btn btn-outline-primary btn-sm" href="../index.php">View Site</a>
            <a class="btn btn-outline-secondary btn-sm" href="logout.php">Logout</a>
        </div>
    </div>
</nav>
<main class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <p class="text-uppercase fw-bold text-primary mb-1">Manage</p>
            <h1 class="section-title">Events</h1>
        </div>
        <a class="btn btn-primary align-self-start" href="add_event.php"><i class="bi bi-plus-lg"></i> Add Event</a>
    </div>
    <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <div class="surface table-responsive p-2">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>No.</th>
                <th>Title</th>
                <th>Category</th>
                <th>Location</th>
                <th>Date</th>
                <th>Image</th>
                <th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($events as $event): ?>
                <tr>
                    <td><?= (int) $event['id'] ?></td>
                    <td><?= e($event['title']) ?></td>
                    <td><?= e($event['category']) ?></td>
                    <td><?= e($event['location']) ?></td>
                    <td><?= e(date_label($event['event_date'])) ?></td>
                    <td><?= e($event['image'] ?? '') ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="edit_event.php?id=<?= (int) $event['id'] ?>"><i class="bi bi-pencil"></i></a>
                        <a class="btn btn-sm btn-outline-danger" href="delete_event.php?id=<?= (int) $event['id'] ?>"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$events): ?>
                <tr><td colspan="7" class="text-center py-4">No events found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
<script src="../assets/js/main.js"></script>
</body>
</html>
