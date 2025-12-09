<?php
// Run this once from browser or CLI to initialize the SQLite DB
$dbFile = __DIR__ . '/db/database.sqlite';
if (!is_dir(__DIR__ . '/db')) mkdir(__DIR__ . '/db', 0755, true);

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);");
$pdo->exec("CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    name TEXT NOT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);");
$pdo->exec("CREATE TABLE IF NOT EXISTS expenses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    category_id INTEGER NOT NULL,
    title TEXT NOT NULL,
    amount REAL NOT NULL,
    expense_date TEXT NOT NULL,
    note TEXT,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL
);");
echo "DB tables created.\n";

// Seed demo user and sample data if not exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute(['demo@demo.com']);
if (!$stmt->fetch()) {
    $pw = password_hash('demo123', PASSWORD_DEFAULT);
    $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)')
        ->execute(['Demo User', 'demo@demo.com', $pw]);
    $uid = $pdo->lastInsertId();
    $cats = ['Food', 'Transport', 'Bills', 'Entertainment'];
    $catStmt = $pdo->prepare('INSERT INTO categories (user_id, name) VALUES (?, ?)');
    foreach ($cats as $c) $catStmt->execute([$uid, $c]);
    $pdo->prepare('INSERT INTO expenses (user_id, category_id, title, amount, expense_date, note) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([$uid, 1, 'Jollibee', 150.00, date('Y-m-d'), 'Lunch']);
    echo "Seeded demo user (demo@demo.com / demo123) and sample data.\n";
}
