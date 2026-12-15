-- Hamroschool database schema (MySQL / MariaDB, e.g. XAMPP + phpMyAdmin).
--
-- Reconstructed from the queries in the code, because the project had no schema
-- file. If you already have a live database, compare it with this file before
-- running anything: every statement uses IF NOT EXISTS, so existing tables are
-- left alone, but columns that are missing from an older table are not added.
--
-- Import this file in phpMyAdmin (Import tab) or run: mysql -u root < schema.sql

-- =====================================================================
-- 1. Main site: hamroschool  (db.php, browse.php, resources.php, file.php)
-- =====================================================================
CREATE DATABASE IF NOT EXISTS hamroschool CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hamroschool;

-- Education boards and faculties, as a tree.
--   Top level      level = 'faculty', parent_id NULL or 0  (UNIVERSITY, CTEVT, NEB, SECONDARY)
--   Sub-boards     parent_id = id of the board above       (CTEVT > Engineering, Medical, Other)
--   NEB programs   older rows: category = 'NEB', level = 'program'
-- The "link" column is the old static page; the dynamic pages ignore it unless a
-- row has no children of its own.
CREATE TABLE IF NOT EXISTS boards (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    name             VARCHAR(100) NOT NULL,
    description      TEXT NOT NULL,
    image            VARCHAR(255) NOT NULL,
    link             VARCHAR(255) NOT NULL,
    background_color VARCHAR(20)  NOT NULL,
    level            ENUM('category','faculty','program') NOT NULL,
    category         VARCHAR(50)  NULL,
    parent_id        INT          NULL,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_boards_parent (parent_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Programs, grades, years and semesters, as a tree.
--   Program   boards_id = the faculty it belongs to, parent_id = 0   (Civil Engineering)
--   Semester  boards_id = 0, parent_id = the program's id             (Semester 1)
-- A level with no children is where its resources are shown.
CREATE TABLE IF NOT EXISTS levels (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    name             VARCHAR(150) NOT NULL,
    boards_id        INT NOT NULL DEFAULT 0,
    parent_id        INT NOT NULL DEFAULT 0,
    image            VARCHAR(255) NOT NULL DEFAULT '',
    link             VARCHAR(255) NOT NULL DEFAULT '',
    background_color VARCHAR(20)  NOT NULL DEFAULT '',
    KEY idx_levels_parent (parent_id),
    KEY idx_levels_boards (boards_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Study material attached to a level. "type" is free text (Book, Solution, Note,
-- Question Bank, Question Solution, Syllabus, or anything new); each distinct
-- type becomes a card. Use file_path for an uploaded file (relative to the site
-- root, e.g. uploads/resources/x.pdf) or link for an external URL.
CREATE TABLE IF NOT EXISTS resources (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    levels_id INT NOT NULL,
    type      VARCHAR(100) NOT NULL,
    name      VARCHAR(255) NOT NULL DEFAULT '',
    link      VARCHAR(500) NOT NULL DEFAULT '',
    image     VARCHAR(255) NOT NULL DEFAULT '',
    file_path VARCHAR(255) NOT NULL DEFAULT '',
    KEY idx_resources_level (levels_id, type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Files uploaded through profile_login/uploading (listed by the Semester-1 list.php).
CREATE TABLE IF NOT EXISTS files (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    category         VARCHAR(100) NOT NULL DEFAULT '',
    grade            VARCHAR(100) NOT NULL DEFAULT '',
    faculty_category VARCHAR(100) NOT NULL DEFAULT '',
    faculty_name     VARCHAR(150) NOT NULL DEFAULT '',
    year_sem         VARCHAR(100) NOT NULL DEFAULT '',
    content_type     VARCHAR(100) NOT NULL DEFAULT '',
    subject_name     VARCHAR(255) NOT NULL DEFAULT '',
    file_path        VARCHAR(255) NOT NULL,
    uploaded_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- 2. Admin / student / teacher accounts: user_system  (profile_login/*)
--    The three roles use separate folders but the same table layout.
-- =====================================================================
CREATE DATABASE IF NOT EXISTS user_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE user_system;

CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    fullname    VARCHAR(150) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    education   VARCHAR(150) NOT NULL DEFAULT '',
    school      VARCHAR(150) NOT NULL DEFAULT '',
    phone       VARCHAR(30)  NOT NULL DEFAULT '',
    address     VARCHAR(255) NOT NULL DEFAULT '',
    profile_pic VARCHAR(255) NOT NULL DEFAULT '',
    password    VARCHAR(255) NOT NULL,          -- password_hash() output
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================================
-- 3. Avatar login demo: user_db  ("login system with avatar")
-- =====================================================================
CREATE DATABASE IF NOT EXISTS user_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE user_db;

-- password was VARCHAR(100) in the original instructions; 255 leaves room for
-- stronger hashes. On an existing table run:
--   ALTER TABLE user_form MODIFY password VARCHAR(255) NOT NULL;
CREATE TABLE IF NOT EXISTS user_form (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    image    VARCHAR(100) NOT NULL DEFAULT '',
    UNIQUE KEY uq_user_form_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
