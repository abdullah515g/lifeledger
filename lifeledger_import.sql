-- LifeLedger - Phase 1
-- Six related tables and fictional sample data.
-- Import once into a new or empty lifeledger database.
-- No existing tables or records are deleted.

CREATE DATABASE IF NOT EXISTS lifeledger
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE lifeledger;

CREATE TABLE users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE=InnoDB;

CREATE TABLE accounts (
  account_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  account_name VARCHAR(80) NOT NULL,
  account_type ENUM('Cash','Bank','Wallet') NOT NULL,
  initial_balance DECIMAL(12,3) NOT NULL DEFAULT 0.000,
  CONSTRAINT uq_account_name UNIQUE (user_id, account_name),
  CONSTRAINT fk_accounts_user FOREIGN KEY (user_id)
    REFERENCES users(user_id)
    ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE categories (
  category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(60) NOT NULL,
  category_type ENUM('Income','Expense') NOT NULL,
  CONSTRAINT uq_category_name UNIQUE (category_name)
) ENGINE=InnoDB;

CREATE TABLE transactions (
  transaction_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  account_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  amount DECIMAL(12,3) NOT NULL,
  transaction_date DATE NOT NULL,
  description VARCHAR(255) NULL,
  CONSTRAINT chk_positive_amount CHECK (amount > 0),
  CONSTRAINT fk_transactions_account FOREIGN KEY (account_id)
    REFERENCES accounts(account_id)
    ON UPDATE RESTRICT ON DELETE RESTRICT,
  CONSTRAINT fk_transactions_category FOREIGN KEY (category_id)
    REFERENCES categories(category_id)
    ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE tags (
  tag_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  tag_name VARCHAR(40) NOT NULL,
  CONSTRAINT uq_tag_name UNIQUE (tag_name)
) ENGINE=InnoDB;

CREATE TABLE transaction_tags (
  transaction_id INT UNSIGNED NOT NULL,
  tag_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (transaction_id, tag_id),
  CONSTRAINT fk_tt_transaction FOREIGN KEY (transaction_id)
    REFERENCES transactions(transaction_id)
    ON UPDATE RESTRICT ON DELETE CASCADE,
  CONSTRAINT fk_tt_tag FOREIGN KEY (tag_id)
    REFERENCES tags(tag_id)
    ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Sample data
USE lifeledger;

-- Bcrypt hash for demonstration accounts only.
SET @demo_hash =
  '$2a$10$P5ehD9JNdXq.Q7hZ5tQL..yhTvQWpOt/ziFk0qeBDBnuhsaVT0.Em';

INSERT INTO users (user_id, full_name, email, password_hash)
VALUES
  (1, 'Omar Saleh', 'omar@example.com', @demo_hash),
  (2, 'Lina Ahmad', 'lina@example.com', @demo_hash),
  (3, 'Rami Khalil', 'rami@example.com', @demo_hash);

INSERT INTO accounts
  (account_id, user_id, account_name,
   account_type, initial_balance)
VALUES
  (1, 1, 'Daily Cash', 'Cash', 100.000),
  (2, 1, 'Salary Account', 'Bank', 500.000),
  (3, 2, 'Mobile Wallet', 'Wallet', 50.000),
  (4, 3, 'Savings', 'Bank', 250.000);

INSERT INTO categories
  (category_id, category_name, category_type)
VALUES
  (1, 'Salary', 'Income'),
  (2, 'Freelance', 'Income'),
  (3, 'Food', 'Expense'),
  (4, 'Transport', 'Expense'),
  (5, 'Utilities', 'Expense'),
  (6, 'Education', 'Expense');

INSERT INTO transactions
  (transaction_id, account_id, category_id,
   amount, transaction_date, description)
VALUES
  (1, 2, 1, 800.000, '2026-11-01', 'November salary'),
  (2, 1, 3, 12.500, '2026-11-02', 'Lunch'),
  (3, 1, 4, 5.000, '2026-11-03', 'Bus fare'),
  (4, 2, 5, 45.000, '2026-11-04', 'Electricity bill'),
  (5, 3, 2, 120.000, '2026-11-05', 'Design task'),
  (6, 3, 6, 30.000, '2026-11-06', 'Course book'),
  (7, 1, 3, 18.750, '2026-11-07', 'Groceries'),
  (8, 2, 2, 150.000, '2026-11-08', 'Website task');

INSERT INTO tags (tag_id, tag_name) VALUES
  (1, 'Essential'), (2, 'University'),
  (3, 'Work'), (4, 'Monthly');

INSERT INTO transaction_tags (transaction_id, tag_id)
VALUES (1, 3), (1, 4), (2, 1), (3, 2),
       (4, 1), (4, 4), (5, 3), (6, 2);
