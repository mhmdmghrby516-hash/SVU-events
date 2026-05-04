<?php
require_once __DIR__ . '/db.php';
$event = find_event((int) ($_GET['id'] ?? 0));
$related = $event ? related_events($event) : [];
$title = $event ? $event['title'] : 'Event Not Found';
$start = $event ? date('Ymd', strtotime($event['event_date'])) : '';
$end = $event ? date('Ymd', strtotime($event['event_date'] . ' +1 day')) : '';
$calendarUrl = $event ? 'https://calendar.google.com/calendar/render?action=TEMPLATE&text=' . urlencode($event['title']) . '&dates=' . $start . '/' . $end . '&location=' . urlencode($event['location']) . '&details=' . urlencode($event['description']) : '#';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Virtual University Events Directory</title>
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
        <button class="btn btn-outline-secondary mb-4" type="button" data-back><i class="bi bi-arrow-left"></i> Back</button>
        <?php if (!$event): ?>
            <div class="alert alert-danger">The requested event could not be found.</div>
        <?php else: ?>
            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <img class="detail-image" src="<?= e(event_image($event['image'])) ?>" alt="<?= e($event['title']) ?>">
                    <div class="row g-3 mt-1">
                        <div class="col-6"><img class="detail-image" src="<?= e(event_image('hero-campus.png')) ?>" alt="Virtual campus event"></div>
                        <div class="col-6"><img class="detail-image" src="<?= e(event_image($event['image'])) ?>" alt="<?= e($event['category']) ?> event preview"></div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <span class="category-badge"><?= e($event['category']) ?></span>
                    <h1 class="section-title mt-3"><?= e($event['title']) ?></h1>
                    <p class="meta"><i class="bi bi-calendar3"></i> <?= e(date_label($event['event_date'])) ?></p>
                    <p class="meta"><i class="bi bi-geo-alt"></i> <?= e($event['location']) ?></p>
                    <p class="lead"><?= nl2br(e($event['description'])) ?></p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button class="btn btn-primary" type="button" data-share data-title="<?= e($event['title']) ?>"><i class="bi bi-share"></i> Share</button>
                        <a class="btn btn-outline-primary" target="_blank" href="<?= e($calendarUrl) ?>"><i class="bi bi-calendar-plus"></i> Add to Calendar</a>
                        <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#bookingModal"><i class="bi bi-ticket-perforated"></i> Book Seat</button>
                    </div>
                </div>
            </div>

            <section class="mt-5">
                <h2 class="section-title h3 mb-4">Related Events</h2>
                <div class="row g-4">
                    <?php foreach ($related as $item): ?>
                        <div class="col-md-4">
                            <article class="event-card">
                                <img src="<?= e(event_image($item['image'])) ?>" alt="<?= e($item['title']) ?>">
                                <div class="p-3">
                                    <span class="category-badge"><?= e($item['category']) ?></span>
                                    <h3 class="h5 mt-3"><?= e($item['title']) ?></h3>
                                    <p class="meta mb-2"><i class="bi bi-calendar3"></i> <?= e(date_label($item['event_date'])) ?></p>
                                    <a class="btn btn-outline-primary" href="event.php?id=<?= (int) $item['id'] ?>">Details</a>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="modal-title h5">Book Seat</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-0">Your interest in <?= e($event['title']) ?> has been recorded for this demo.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Done</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
