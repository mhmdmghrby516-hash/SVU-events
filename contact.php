<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us | Virtual University Events Directory</title>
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
                <li class="nav-item"><a class="nav-link" href="events.php">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link active" href="contact.php">Contact Us</a></li>
                <li class="nav-item"><a class="btn btn-sm btn-outline-primary" href="login.php"><i class="bi bi-box-arrow-in-right"></i> <span data-i18n="nav_login">Login</span></a></li>
                <li class="nav-item"><button class="btn btn-sm btn-outline-secondary" type="button" data-lang-toggle>العربية</button></li>
                <li class="nav-item"><button class="btn btn-sm btn-outline-secondary" type="button" data-theme-toggle title="Toggle night mode"><i class="bi bi-moon-stars"></i></button></li>
            </ul>
        </div>
    </div>
</nav>
<main class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <p class="text-uppercase fw-bold text-primary mb-1">Contact</p>
                <h1 class="section-title">Contact Us</h1>
                <p class="lead">Send questions about event listings, partnerships, or administrator access.</p>
                <div class="surface p-4">
                    <p class="mb-2"><i class="bi bi-envelope"></i> events@university.edu</p>
                    <p class="mb-2"><i class="bi bi-telephone"></i> +1 555 0100</p>
                    <p class="mb-0"><i class="bi bi-geo-alt"></i> Virtual Student Services Office</p>
                </div>
            </div>
            <div class="col-lg-7">
                <form class="surface p-4" id="contactForm" novalidate>
                    <div id="contactAlert" class="alert d-none" role="alert"></div>
                    <div class="mb-3">
                        <label class="form-label" for="name">Your Name</label>
                        <input class="form-control" id="name" name="name" type="text">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email Address</label>
                        <input class="form-control" id="email" name="email" type="email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="message">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="6"></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-send"></i> Send Message</button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
