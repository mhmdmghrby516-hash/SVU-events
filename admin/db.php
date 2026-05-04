<?php
$db_host = 'localhost';
$db_name = 'city_events';
$db_user = 'root';
$db_pass = '';

function db(): PDO
{
    static $pdo = null;
    static $failed = false;
    global $db_host, $db_name, $db_user, $db_pass;

    if ($failed) {
        throw new RuntimeException('Database connection is unavailable.');
    }

    if ($pdo === null) {
        $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";
        try {
            $pdo = new PDO($dsn, $db_user, $db_pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 2,
            ]);
        } catch (Throwable $error) {
            $failed = true;
            throw $error;
        }
    }

    return $pdo;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function sample_events(): array
{
    return [
        [
            'id' => 1,
            'title' => 'Global Culture Night',
            'description' => 'An online celebration of student culture with performances, short films, language tables, and interactive showcases from university clubs.',
            'category' => 'Culture',
            'location' => 'Student Life Stream',
            'event_date' => '2026-05-22',
            'image' => 'event-culture.png',
        ],
        [
            'id' => 2,
            'title' => 'Virtual Sports Challenge',
            'description' => 'A student fitness and esports program with friendly competitions, wellness sessions, and live results shared through the university stream.',
            'category' => 'Sports',
            'location' => 'Online Sports Hall',
            'event_date' => '2026-05-25',
            'image' => 'event-tech.png',
        ],
        [
            'id' => 3,
            'title' => 'Music Open Stage',
            'description' => 'A live virtual music evening where students perform short sets, vote for favorite acts, and meet the university arts community.',
            'category' => 'Music',
            'location' => 'Arts Stream Room',
            'event_date' => '2026-05-27',
            'image' => 'event-career.png',
        ],
        [
            'id' => 4,
            'title' => 'Family Learning Day',
            'description' => 'A family-friendly online event with workshops, student success stories, and interactive sessions for learners and their supporters.',
            'category' => 'Family',
            'location' => 'Virtual Auditorium',
            'event_date' => '2026-05-29',
            'image' => 'hero-campus.png',
        ],
    ];
}

function event_image($image = '', string $prefix = 'assets/img/'): string
{
    $image = trim((string) $image);
    if ($image === '') {
        $image = 'hero-campus.png';
    }

    if (preg_match('/^https?:\/\//i', $image)) {
        return $image;
    }

    return $prefix . ltrim($image, '/');
}

function date_label($date): string
{
    $date = (string) $date;
    $timestamp = strtotime($date);
    return $timestamp ? date('F j, Y', $timestamp) : $date;
}

function all_events(array $filters = []): array
{
    try {
        $where = [];
        $params = [];

        if (!empty($filters['category'])) {
            $where[] = 'category = :category';
            $params['category'] = $filters['category'];
        }

        if (!empty($filters['date'])) {
            $where[] = 'event_date = :event_date';
            $params['event_date'] = $filters['date'];
        }

        if (!empty($filters['q'])) {
            $where[] = '(title LIKE :q OR description LIKE :q OR location LIKE :q)';
            $params['q'] = '%' . $filters['q'] . '%';
        }

        $sql = 'SELECT * FROM events';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY event_date ASC, id ASC';

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Throwable $error) {
        $events = sample_events();

        return array_values(array_filter($events, function ($event) use ($filters) {
            if (!empty($filters['category']) && $event['category'] !== $filters['category']) {
                return false;
            }
            if (!empty($filters['date']) && $event['event_date'] !== $filters['date']) {
                return false;
            }
            if (!empty($filters['q'])) {
                $haystack = strtolower($event['title'] . ' ' . $event['description'] . ' ' . $event['location']);
                if (strpos($haystack, strtolower($filters['q'])) === false) {
                    return false;
                }
            }
            return true;
        }));
    }
}

function featured_events(int $limit = 3): array
{
    return array_slice(all_events(), 0, $limit);
}

function find_event(int $id): ?array
{
    try {
        $stmt = db()->prepare('SELECT * FROM events WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $event = $stmt->fetch();
        return $event ?: null;
    } catch (Throwable $error) {
        foreach (sample_events() as $event) {
            if ((int) $event['id'] === $id) {
                return $event;
            }
        }
        return null;
    }
}

function event_categories(): array
{
    $categories = [];
    foreach (all_events() as $event) {
        $categories[] = $event['category'];
    }
    $categories = array_unique($categories);
    sort($categories);
    return $categories;
}

function related_events(array $event, int $limit = 3): array
{
    $related = [];
    foreach (all_events(['category' => $event['category'] ?? '']) as $candidate) {
        if ((int) $candidate['id'] !== (int) ($event['id'] ?? 0)) {
            $related[] = $candidate;
        }
    }

    if (count($related) < $limit) {
        $relatedIds = array_map('intval', array_column($related, 'id'));
        foreach (all_events() as $candidate) {
            if ((int) $candidate['id'] !== (int) ($event['id'] ?? 0) && !in_array((int) $candidate['id'], $relatedIds, true)) {
                $related[] = $candidate;
                $relatedIds[] = (int) $candidate['id'];
            }
        }
    }

    return array_slice($related, 0, $limit);
}

function require_admin(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['admin_user'])) {
        header('Location: login.php');
        exit;
    }
}

function ensure_user_columns(): void
{
    db()->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        email VARCHAR(180) DEFAULT NULL,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    try {
        db()->exec("ALTER TABLE users ADD COLUMN email VARCHAR(180) DEFAULT NULL AFTER username");
    } catch (Throwable $error) {
    }

    try {
        db()->exec("ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password");
    } catch (Throwable $error) {
    }
}

function login_or_create_account(string $username, string $password, string $email = ''): array
{
    ensure_user_columns();
    $username = trim($username);
    $email = trim($email);

    if ($username === '' || $password === '') {
        return ['ok' => false, 'message' => 'Please enter your username and password.'];
    }

    $stmt = db()->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    if ($user) {
        if (!password_verify($password, $user['password'])) {
            return ['ok' => false, 'message' => 'Invalid username or password.'];
        }

        return [
            'ok' => true,
            'role' => $user['role'] ?? 'user',
            'username' => $user['username'],
            'created' => false,
        ];
    }

    if ($email === '') {
        return ['ok' => false, 'message' => 'Please enter your email address to create a user account.'];
    }

    $stmt = db()->prepare('INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, :role)');
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => 'user',
    ]);

    return [
        'ok' => true,
        'role' => 'user',
        'username' => $username,
        'created' => true,
    ];
}
