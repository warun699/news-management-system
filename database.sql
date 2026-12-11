-- Compatible with XAMPP's MariaDB and MySQL 8. Import through phpMyAdmin.
-- Creates missing tables and inserts demo rows. Existing rows are preserved.
CREATE DATABASE IF NOT EXISTS news_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE news_app;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(80) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(25) NOT NULL,
    city VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('visitor', 'reporter', 'admin') NOT NULL DEFAULT 'visitor',
    status ENUM('pending', 'approved', 'disabled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories (
    slug VARCHAR(32) NOT NULL,
    name VARCHAR(60) NOT NULL,
    PRIMARY KEY (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS articles (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    author_id INT UNSIGNED NOT NULL,
    category VARCHAR(32) NOT NULL,
    title VARCHAR(255) NOT NULL,
    summary TEXT NOT NULL,
    content MEDIUMTEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    published_at DATETIME DEFAULT NULL,
    view_count INT UNSIGNED NOT NULL DEFAULT 0,
    sample_key VARCHAR(50) DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_articles_sample (sample_key),
    KEY ix_articles_author (author_id, created_at),
    KEY ix_articles_category (category, status, published_at),
    KEY ix_articles_publication (status, published_at),
    CONSTRAINT fk_articles_author FOREIGN KEY (author_id) REFERENCES users (id) ON DELETE RESTRICT,
    CONSTRAINT fk_articles_category FOREIGN KEY (category) REFERENCES categories (slug) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (slug, name)
SELECT seed.slug, seed.name
FROM (
    SELECT 'world' AS slug, 'World' AS name
    UNION ALL SELECT 'sports', 'Sports'
    UNION ALL SELECT 'tech', 'Technology'
    UNION ALL SELECT 'environment', 'Environment'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE slug = seed.slug);

-- The byline account is disabled and has no password that PHP can verify.
INSERT INTO users (username, email, phone, city, password_hash, role, status)
SELECT 'NEWS Demo Desk', 'news-demo@example.invalid', '', '', 'disabled-demo-account', 'reporter', 'disabled'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE email = 'news-demo@example.invalid' OR username = 'NEWS Demo Desk'
);

INSERT INTO articles (author_id, category, title, summary, content, status, published_at, sample_key)
SELECT users.id, seed.category, seed.title, seed.summary, seed.content, 'published', seed.published_at, seed.sample_key
FROM users
CROSS JOIN (
    SELECT 'world' AS category, 'world-forum' AS sample_key,
           'Regional leaders meet for coastal resilience talks' AS title,
           'Delegates share ideas for protecting coastal towns and keeping trade routes open.' AS summary,
           'At a fictional regional forum, delegates compared plans for early warning systems, port repairs and emergency supplies. The politics of sharing responsibility took up much of the discussion. A student delegation proposed publishing a joint progress report.' AS content,
           '2025-09-19 09:00:00' AS published_at
    UNION ALL SELECT 'world', 'world-climate', 'A student exchange puts climate research in the field',
           'Teams from three universities plan a joint survey of coastal wetlands.',
           'The fictional student teams will compare measurements from beaches, marshes and tidal creeks. Their climate project will end with a public report and a workshop for local schools.', '2025-09-18 09:00:00'
    UNION ALL SELECT 'world', 'world-talks', 'Community groups offer a forum for peace talks',
           'Organizers invite community representatives to discuss ways to recover after a local conflict.',
           'In this fictional report, community groups propose a forum where residents can describe concerns about housing and public services after a conflict. Volunteer facilitators would publish the practical steps agreed during each meeting.', '2025-09-17 09:00:00'
    UNION ALL SELECT 'sports', 'sports-cricket', 'Campus cricket league opens with a close finish',
           'The opening match goes down to the final over after both teams defend strongly.',
           'In a fictional cricket fixture, the visiting side reached the target with two balls left. Student volunteers will publish scorecards and match schedules throughout the campus league.', '2025-09-19 08:00:00'
    UNION ALL SELECT 'sports', 'sports-football', 'College football team books a place in the final',
           'A second-half goal sends the campus team through a tight semifinal.',
           'In this fictional football match, the team protected its lead after the break. The student sports committee plans an open training session before the final.', '2025-09-18 08:00:00'
    UNION ALL SELECT 'sports', 'sports-relay', 'Track and field teams prepare for the intercollege relay',
           'Runners refine their baton exchanges ahead of the annual athletics meet.',
           'Fictional athletics teams from four campuses will compete in sprint, distance and relay events. The organizers have set aside a practice lane for new runners.', '2025-09-17 08:00:00'
    UNION ALL SELECT 'tech', 'tech-robotics', 'Engineering club demonstrates a low-cost robotics kit',
           'The club designs an open kit that classrooms can assemble from common parts.',
           'In this fictional robotics project, students demonstrated a rover that follows a line and avoids obstacles. The group will publish the assembly guide after a classroom trial.', '2025-09-19 07:00:00'
    UNION ALL SELECT 'tech', 'tech-software', 'Student developers launch a campus event planner',
           'The software brings club events and venue details together in one calendar.',
           'A fictional team of software developers gathered feedback from student clubs before the pilot. The next update will add better keyboard navigation.', '2025-09-18 07:00:00'
    UNION ALL SELECT 'tech', 'tech-ai', 'Workshop explores how AI tools can help students study',
           'Participants compare study notes generated by several classroom tools.',
           'In the fictional AI workshop, participants checked generated notes against original readings. The instructors asked each team to document both errors and helpful suggestions.', '2025-09-17 07:00:00'
    UNION ALL SELECT 'environment', 'environment-wetlands', 'Campus volunteers map neighborhood wetlands',
           'A weekend survey records plant life and water levels near the college.',
           'In this fictional conservation project, volunteers mapped walking routes, noted signs of erosion and collected data for a climate science course.', '2025-09-16 07:00:00'
) AS seed
WHERE users.email = 'news-demo@example.invalid' AND users.status = 'disabled'
  AND users.password_hash = 'disabled-demo-account'
  AND NOT EXISTS (SELECT 1 FROM articles WHERE sample_key = seed.sample_key);
