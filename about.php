<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us | Virtual University Events Directory</title>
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
                <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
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
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <p class="text-uppercase fw-bold text-primary mb-1">About</p>
                <h1 class="section-title">Purpose and Vision</h1>
                <p class="lead">Virtual University Events Directory helps students, staff, partners, and visitors find university events without searching across many separate channels.</p>
                <p>Our vision is to make campus life easier to access by giving every event a clear home with dates, locations, categories, descriptions, and quick actions for sharing or calendar planning.</p>
            </div>
            <div class="col-lg-6">
                <img class="detail-image" src="assets/img/hero-campus.png" alt="Virtual university campus">
            </div>
        </div>
        <div class="mt-5">
            <h2 class="section-title h3 mb-4">Team</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="surface team-card p-3 h-100">
                        <img class="team-photo mb-3" src="assets/img/event-tech.png" alt="Frontend development task">
                        <h3 class="h5 mb-2">Student Name 1</h3>
                        <p class="team-line"><strong>ID:</strong> 000000</p>
                        <p class="team-line"><strong>Class:</strong> C1</p>
                        <p class="team-role mb-0">Frontend Developer</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="surface team-card p-3 h-100">
                        <img class="team-photo mb-3" src="assets/img/hero-campus.png" alt="Database design task">
                        <h3 class="h5 mb-2">Student Name 2</h3>
                        <p class="team-line"><strong>ID:</strong> 000000</p>
                        <p class="team-line"><strong>Class:</strong> C2</p>
                        <p class="team-role mb-0">Database Designer</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="surface team-card p-3 h-100">
                        <img class="team-photo mb-3" src="assets/img/event-culture.png" alt="Interface design task">
                        <h3 class="h5 mb-2">Student Name 3</h3>
                        <p class="team-line"><strong>ID:</strong> 000000</p>
                        <p class="team-line"><strong>Class:</strong> C3</p>
                        <p class="team-role mb-0">UI Designer</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="surface team-card p-3 h-100">
                        <img class="team-photo mb-3" src="assets/img/event-career.png" alt="Admin panel task">
                        <h3 class="h5 mb-2">Student Name 4</h3>
                        <p class="team-line"><strong>ID:</strong> 000000</p>
                        <p class="team-line"><strong>Class:</strong> C4</p>
                        <p class="team-role mb-0">Admin Panel Developer</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="surface team-card p-3 h-100">
                        <img class="team-photo mb-3" src="assets/img/event-tech.png" alt="JavaScript validation task">
                        <h3 class="h5 mb-2">Student Name 5</h3>
                        <p class="team-line"><strong>ID:</strong> 000000</p>
                        <p class="team-line"><strong>Class:</strong> C5</p>
                        <p class="team-role mb-0">JavaScript Developer</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="surface team-card p-3 h-100">
                        <img class="team-photo mb-3" src="assets/img/event-career.png" alt="Testing and documentation task">
                        <h3 class="h5 mb-2">Student Name 6</h3>
                        <p class="team-line"><strong>ID:</strong> 000000</p>
                        <p class="team-line"><strong>Class:</strong> C6</p>
                        <p class="team-role mb-0">Testing and Documentation</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="surface p-4 mt-5">
            <h2 class="h4">Event Submission Policies</h2>
            <p class="mb-0">Submitted events must include a clear title, full description, category, date, location, and suitable image. The admin team reviews each listing before publication and may edit unclear or incomplete details.</p>
        </div>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
