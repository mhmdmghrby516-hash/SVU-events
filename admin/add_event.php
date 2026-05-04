<?php
require_once __DIR__ . '/db.php';
require_admin();
$errors = [];
$event = ['title' => '', 'description' => '', 'category' => '', 'location' => '', 'event_date' => '', 'image' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'location' => trim($_POST['location'] ?? ''),
        'event_date' => trim($_POST['event_date'] ?? ''),
        'image' => '',
    ];

    if (!empty($_FILES['desktop_image']['name'])) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower(pathinfo($_FILES['desktop_image']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowedExtensions, true)) {
            $errors[] = 'Please upload a JPG, PNG, GIF, or WebP image.';
        } elseif ($_FILES['desktop_image']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The selected desktop image could not be uploaded.';
        } else {
            $uploadName = 'event-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $extension;
            $targetPath = dirname(__DIR__) . '/assets/img/' . $uploadName;

            if (move_uploaded_file($_FILES['desktop_image']['tmp_name'], $targetPath)) {
                $event['image'] = $uploadName;
            } else {
                $errors[] = 'Could not save the selected desktop image.';
            }
        }
    }

    foreach (['title', 'description', 'category', 'location', 'event_date'] as $field) {
        if ($event[$field] === '') {
            $errors[] = 'Please complete all required fields.';
            break;
        }
    }

    if (!$errors) {
        try {
            $stmt = db()->prepare('INSERT INTO events (title, description, category, location, event_date, image) VALUES (:title, :description, :category, :location, :event_date, :image)');
            $stmt->execute($event);
            header('Location: dashboard.php?message=' . urlencode('Event added successfully.'));
            exit;
        } catch (Throwable $exception) {
            $errors[] = 'Could not add event. Check the database connection.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Event | VU Events Admin</title>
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
        <h1 class="section-title h3">Add Event</h1>
        <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Title</label><input class="form-control" name="title" value="<?= e($event['title']) ?>" required></div>
                <div class="col-md-3"><label class="form-label">Category</label><input class="form-control" name="category" value="<?= e($event['category']) ?>" required></div>
                <div class="col-md-3"><label class="form-label">Date</label><input class="form-control" type="date" name="event_date" value="<?= e($event['event_date']) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Location</label><input class="form-control" name="location" value="<?= e($event['location']) ?>" required></div>
                <div class="col-md-6"><label class="form-label" for="desktop_image">Add Image from Desktop</label><input class="form-control" id="desktop_image" name="desktop_image" type="file" accept="image/png,image/jpeg,image/gif,image/webp"><div class="form-text">Select a JPG, PNG, GIF, or WebP file from your computer.</div></div>
                <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="6" required><?= e($event['description']) ?></textarea></div>
            </div>
            <button class="btn btn-primary mt-4" type="submit"><i class="bi bi-save"></i> Save Event</button>
        </form>
    </div>
</main>
<script src="../assets/js/main.js"></script>
</body>
</html>
