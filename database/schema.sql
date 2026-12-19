CREATE DATABASE IF NOT EXISTS microfinance_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE microfinance_db;

CREATE TABLE IF NOT EXISTS borrowers (
    id INT NOT NULL AUTO_INCREMENT,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    nid VARCHAR(20) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    email VARCHAR(150) NULL,
    presentaddress TEXT NOT NULL,
    permanentaddress TEXT NOT NULL,
    username VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    occupation VARCHAR(100) NOT NULL,
    income INT NOT NULL,
    purpose TEXT NOT NULL,
    nominee VARCHAR(100) NOT NULL,
    relationship VARCHAR(50) NOT NULL,
    nomineenid VARCHAR(20) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_borrowers_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS loan_applications (
    id INT NOT NULL AUTO_INCREMENT,
    borrower_id INT NOT NULL,
    amount DECIMAL(12, 2) NOT NULL,
    purpose VARCHAR(500) NOT NULL,
    term_months SMALLINT UNSIGNED NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_loan_applications_borrower_created (borrower_id, created_at),
    CONSTRAINT fk_loan_applications_borrower
        FOREIGN KEY (borrower_id) REFERENCES borrowers (id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
