CREATE DATABASE IF NOT EXISTS city_events CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE city_events;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(180) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(80) NOT NULL,
    location VARCHAR(160) NOT NULL,
    event_date DATE NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@university.edu', '$2y$10$b/iNtkPevhjXfvJO2AmDV.W0.KDY/e01I7/KhrRtijInm2hnZtaZe', 'admin')
ON DUPLICATE KEY UPDATE email = VALUES(email), password = VALUES(password), role = VALUES(role);

INSERT INTO events (title, description, category, location, event_date, image) VALUES
('Global Culture Night', 'An online celebration of student culture with performances, short films, language tables, and interactive showcases from university clubs.', 'Culture', 'Student Life Stream', '2026-05-22', 'event-culture.png'),
('Virtual Sports Challenge', 'A student fitness and esports program with friendly competitions, wellness sessions, and live results shared through the university stream.', 'Sports', 'Online Sports Hall', '2026-05-25', 'event-tech.png'),
('Music Open Stage', 'A live virtual music evening where students perform short sets, vote for favorite acts, and meet the university arts community.', 'Music', 'Arts Stream Room', '2026-05-27', 'event-career.png'),
('Family Learning Day', 'A family-friendly online event with workshops, student success stories, and interactive sessions for learners and their supporters.', 'Family', 'Virtual Auditorium', '2026-05-29', 'hero-campus.png');
