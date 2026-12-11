CREATE DATABASE IF NOT EXISTS library_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
  role_id INT AUTO_INCREMENT PRIMARY KEY,
  role_name VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role_id INT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(role_id)
) ENGINE=InnoDB;

CREATE TABLE books (
  book_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  author VARCHAR(100) NOT NULL,
  isbn VARCHAR(20),
  category VARCHAR(50),
  status ENUM('available','reserved','loaned') NOT NULL DEFAULT 'available'
) ENGINE=InnoDB;

CREATE TABLE reservations (
  reservation_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  book_id INT NOT NULL,
  reservation_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('active','cancelled','completed') NOT NULL DEFAULT 'active',
  FOREIGN KEY (user_id) REFERENCES users(user_id),
  FOREIGN KEY (book_id) REFERENCES books(book_id)
) ENGINE=InnoDB;

CREATE TABLE loans (
  loan_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  book_id INT NOT NULL,
  loan_date DATE NOT NULL,
  due_date DATE NOT NULL,
  return_date DATE NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id),
  FOREIGN KEY (book_id) REFERENCES books(book_id)
) ENGINE=InnoDB;

INSERT INTO roles (role_name) VALUES ('member'), ('librarian');

INSERT INTO books (title, author, isbn, category) VALUES
('Ο Φάρος', 'Γιώργος Παπαδόπουλος', '9780000000011', 'Μυθιστόρημα'),
('Εισαγωγή στον Προγραμματισμό', 'Μαρία Νικολάου', '9780000000028', 'Πληροφορική'),
('Ιστορία της Ελλάδας', 'Νίκος Αλεξίου', '9780000000035', 'Ιστορία'),
('Μαγειρική του Αιγαίου', 'Ελένη Κωστή', '9780000000042', 'Μαγειρική'),
('Βάσεις Δεδομένων για Αρχάριους', 'Δημήτρης Ράλλης', '9780000000059', 'Πληροφορική'),
('Τα Παιδιά του Βουνού', 'Άννα Μαυρίδη', '9780000000066', 'Παιδικά');
