# LifeLedger

A PHP and MySQL website for tracking personal income and expenses.

## Requirements

- XAMPP (Apache, MySQL, PHP 8)
- Internet connection (Bootstrap is loaded from a CDN)

## Setup

1. Copy the project folder to `C:\xampp\htdocs\ld`.
2. Open the XAMPP Control Panel and start Apache and MySQL.
3. Open `http://localhost/phpmyadmin`, click **Import**, choose `lifeledger_import.sql`, and run it. It creates the `lifeledger` database, so there must not be an existing one with tables.
4. Open `http://localhost/ld`.

The database connection is in `config.php` (user `root`, empty password, the XAMPP default).

## Demo login

- Email: `ubl@ubl.com`
- Password: `ubl`

You can also create a new account from the Register page.

## Features

- Register, login and logout
- Dashboard with total balance, income, expenses and recent transactions
- Accounts: add, view, edit, and delete if the account has no transactions
- Transactions: add, view, edit and delete, with a category and tags

## Database tables

`users`, `accounts`, `categories`, `transactions`, `tags`, `transaction_tags`
