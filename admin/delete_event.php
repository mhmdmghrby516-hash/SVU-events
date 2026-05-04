<?php
require_once __DIR__ . '/db.php';
require_admin();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$error = '';

try {
    $stmt = db()->prepare('SELECT * FROM events WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $event = $stmt->fetch();
} catch (Throwable $exception) {
    $event = null;
    $error = 'Database connection failed.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $event) {
    try {
        $stmt = db()->prepare('DELETE FROM events WHERE id = :id');
        $stmt->execute(['id' => $id]);
        header('Location: dashboard.php?message=' . urlencode('Event deleted successfully.'));
        exit;
    } catch (Throwable $exception) {
        $error = 'Could not delete event.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Event | VU Events Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body class="admin-shell">
<main class="container py-4">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <a class="btn btn-outline-secondary" href="dashboard.php"><i class="bi bi-arrow-left"></i> Back</a>
        <button class="btn btn-outline-secondary" type="button" data-lang-toggle>Arabic</button>
    </div>
    <div class="surface p-4">
        <h1 class="section-title h3">Delete Event</h1>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <?php if (!$event): ?>
            <div class="alert alert-warning">Event not found.</div>
        <?php else: ?>
            <p>Are you sure you want to delete <strong><?= e($event['title']) ?></strong>?</p>
            <form method="post">
                <input type="hidden" name="id" value="<?= (int) $event['id'] ?>">
                <button class="btn btn-danger" type="submit"><i class="bi bi-trash"></i> Delete</button>
                <a class="btn btn-outline-secondary" href="dashboard.php">Cancel</a>
            </form>
        <?php endif; ?>
    </div>
</main>
<script src="../assets/js/main.js"></script>
</body>
</html>
