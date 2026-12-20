-- CN5006 - Δημοτική Βιβλιοθήκη
-- Κάθε γραμμή στον πίνακα books αντιστοιχεί σε ένα φυσικό αντίτυπο.
CREATE DATABASE IF NOT EXISTS cn5006_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cn5006_library;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (
  id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id TINYINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE books (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  isbn VARCHAR(20) NULL,
  title VARCHAR(180) NOT NULL,
  author VARCHAR(150) NOT NULL,
  publisher VARCHAR(150) NULL,
  publication_year SMALLINT UNSIGNED NULL,
  category VARCHAR(100) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_books_title (title),
  INDEX idx_books_author (author)
) ENGINE=InnoDB;

CREATE TABLE reservations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  book_id INT UNSIGNED NOT NULL,
  reservation_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('active','fulfilled','cancelled','expired') NOT NULL DEFAULT 'active',
  expires_at DATETIME NULL,
  CONSTRAINT fk_reservations_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_reservations_book FOREIGN KEY (book_id) REFERENCES books(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_reservations_book_status (book_id, status),
  INDEX idx_reservations_user (user_id)
) ENGINE=InnoDB;

CREATE TABLE loans (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  book_id INT UNSIGNED NOT NULL,
  loan_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  due_date DATE NOT NULL,
  return_date DATETIME NULL,
  status ENUM('active','returned','overdue') NOT NULL DEFAULT 'active',
  CONSTRAINT fk_loans_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_loans_book_status (book_id, status),
  INDEX idx_loans_user (user_id)
) ENGINE=InnoDB;

INSERT INTO roles (name) VALUES ('Μέλος'), ('Βιβλιοθηκονόμος');

-- Ενδεικτικά αντίτυπα για δοκιμές (κάθε εγγραφή = ένα αντίτυπο).
INSERT INTO books (isbn, title, author, publisher, publication_year, category) VALUES
('9789604961234','Το τρίτο στεφάνι','Κώστας Ταχτσής','Εκδόσεις Ερμής',1962,'Ελληνική λογοτεχνία'),
('9786180112345','Ο μικρός πρίγκιπας','Antoine de Saint-Exupéry','Πατάκης',1943,'Παιδική λογοτεχνία'),
('9789601678901','Ζορμπάς','Νίκος Καζαντζάκης','Διόπτρα',1946,'Λογοτεχνία');

-- Διαθεσιμότητα αντιτύπου: δεν υπάρχει ενεργή κράτηση ή ενεργός δανεισμός.
-- Για νέα κράτηση, ελέγξτε εντός transaction:
-- SELECT id FROM books b WHERE b.id = ? AND NOT EXISTS
-- (SELECT 1 FROM reservations r WHERE r.book_id=b.id AND r.status='active')
-- AND NOT EXISTS (SELECT 1 FROM loans l WHERE l.book_id=b.id AND l.status IN ('active','overdue'))
-- FOR UPDATE;
