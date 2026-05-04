<?php
require_once __DIR__ . '/db.php';
$featured = featured_events();
$recent = array_slice(array_reverse(all_events()), 0, 3);
$current = 'home';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Virtual University Events Directory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><img class="brand-mark" src="assets/img/hero-campus.png" alt="VU Events"> <span data-i18n="brand">VU Events</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="events.php">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                <li class="nav-item"><a class="btn btn-sm btn-outline-primary" href="login.php"><i class="bi bi-box-arrow-in-right"></i> <span data-i18n="nav_login">Login</span></a></li>
                <li class="nav-item"><button class="btn btn-sm btn-outline-secondary" type="button" data-lang-toggle>العربية</button></li>
                <li class="nav-item"><button class="btn btn-sm btn-outline-secondary" type="button" data-theme-toggle title="Toggle night mode"><i class="bi bi-moon-stars"></i></button></li>
            </ul>
        </div>
    </div>
</nav>

<header class="hero" style="--hero-image: url('assets/img/hero-campus.png')">
    <div class="container">
        <div class="hero-layout">
            <div class="hero-content">
                <p class="text-uppercase fw-bold mb-2">University events in one place</p>
                <h1>Virtual University Events Directory</h1>
                <p class="mt-3">Discover academic talks, student activities, cultural programs, and career events through one clear, searchable directory.</p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a class="btn btn-primary btn-lg" href="events.php"><i class="bi bi-search"></i> Search Events</a>
                    <a class="btn btn-light btn-lg" href="contact.php"><i class="bi bi-envelope"></i> Contact the Team</a>
                </div>
            </div>
            <aside class="hero-participants">
                <h2>Project Participants</h2>
                <div class="hero-participant-grid">
                    <div><strong>Student Name 1</strong><span>ID: 000000</span></div>
                    <div><strong>Student Name 2</strong><span>ID: 000000</span></div>
                    <div><strong>Student Name 3</strong><span>ID: 000000</span></div>
                    <div><strong>Student Name 4</strong><span>ID: 000000</span></div>
                    <div><strong>Student Name 5</strong><span>ID: 000000</span></div>
                    <div><strong>Student Name 6</strong><span>ID: 000000</span></div>
                </div>
            </aside>
        </div>
    </div>
</header>

<main>
    <section class="section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="text-uppercase fw-bold text-primary mb-1">Featured</p>
                    <h2 class="section-title mb-0">Highlighted Events</h2>
                </div>
                <a class="btn btn-outline-primary" href="events.php">View All</a>
            </div>
            <div class="row g-4">
                <?php foreach ($featured as $event): ?>
                    <div class="col-md-4">
                        <article class="event-card">
                            <img src="<?= e(event_image($event['image'])) ?>" alt="<?= e($event['title']) ?>">
                            <div class="p-3">
                                <span class="category-badge"><?= e($event['category']) ?></span>
                                <h3 class="h5 mt-3"><?= e($event['title']) ?></h3>
                                <p class="meta mb-2"><i class="bi bi-calendar3"></i> <?= e(date_label($event['event_date'])) ?></p>
                                <p><?= e(substr($event['description'], 0, 115)) ?>...</p>
                                <a class="btn btn-primary" href="event.php?id=<?= (int) $event['id'] ?>">Details</a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <section class="section pt-0">
        <div class="container">
            <h2 class="section-title mb-4">Recent Events</h2>
            <div class="surface p-3 p-md-4">
                <?php foreach ($recent as $event): ?>
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 py-3 border-bottom">
                        <div>
                            <h3 class="h5 mb-1"><?= e($event['title']) ?></h3>
                            <p class="meta mb-0"><?= e($event['location']) ?> | <?= e(date_label($event['event_date'])) ?></p>
                        </div>
                        <a class="btn btn-outline-primary align-self-start" href="event.php?id=<?= (int) $event['id'] ?>">Open</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
