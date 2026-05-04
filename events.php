<?php
require_once __DIR__ . '/db.php';
$filters = [
    'q' => trim($_GET['q'] ?? ''),
    'category' => trim($_GET['category'] ?? ''),
    'date' => trim($_GET['date'] ?? ''),
];
$events = all_events($filters);
$categories = event_categories();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Events | Virtual University Events Directory</title>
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
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="events.php">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                <li class="nav-item"><a class="btn btn-sm btn-outline-primary" href="login.php"><i class="bi bi-box-arrow-in-right"></i> <span data-i18n="nav_login">Login</span></a></li>
                <li class="nav-item"><button class="btn btn-sm btn-outline-secondary" type="button" data-lang-toggle>العربية</button></li>
                <li class="nav-item"><button class="btn btn-sm btn-outline-secondary" type="button" data-theme-toggle title="Toggle night mode"><i class="bi bi-moon-stars"></i></button></li>
            </ul>
        </div>
    </div>
</nav>

<main class="section">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
            <div>
                <p class="text-uppercase fw-bold text-primary mb-1">Directory</p>
                <h1 class="section-title">All Events</h1>
            </div>
            <button class="btn btn-outline-secondary align-self-start" type="button" data-back><i class="bi bi-arrow-left"></i> Back</button>
        </div>

        <form class="surface p-3 p-md-4 mb-4" method="get">
            <div class="row g-3">
                <div class="col-lg-4">
                    <label class="form-label" for="q">Search</label>
                    <input class="form-control" type="search" name="q" id="q" value="<?= e($filters['q']) ?>" placeholder="Title, description, location">
                </div>
                <div class="col-lg-3">
                    <label class="form-label" for="category">Category</label>
                    <select class="form-select" name="category" id="category">
                        <option value="">All categories</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category) ?>" <?= $filters['category'] === $category ? 'selected' : '' ?>><?= e($category) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-3">
                    <label class="form-label" for="date">Date</label>
                    <input class="form-control" type="date" name="date" id="date" value="<?= e($filters['date']) ?>">
                </div>
                <div class="col-lg-2 d-flex align-items-end gap-2">
                    <button class="btn btn-primary w-100" type="submit"><i class="bi bi-funnel"></i> Filter</button>
                    <a class="btn btn-outline-secondary" href="events.php" title="Clear filters"><i class="bi bi-x-lg"></i></a>
                </div>
            </div>
        </form>

        <div class="row g-4">
            <?php foreach ($events as $event): ?>
                <div class="col-md-6 col-xl-4">
                    <article class="event-card">
                        <img src="<?= e(event_image($event['image'])) ?>" alt="<?= e($event['title']) ?>">
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <span class="category-badge"><?= e($event['category']) ?></span>
                                <span class="meta"><?= e(date_label($event['event_date'])) ?></span>
                            </div>
                            <h2 class="h5"><?= e($event['title']) ?></h2>
                            <p class="meta mb-2"><i class="bi bi-geo-alt"></i> <?= e($event['location']) ?></p>
                            <p><?= e(substr($event['description'], 0, 135)) ?>...</p>
                            <a class="btn btn-primary" href="event.php?id=<?= (int) $event['id'] ?>">Details</a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!$events): ?>
            <div class="alert alert-warning mt-4">No events match your filters.</div>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
