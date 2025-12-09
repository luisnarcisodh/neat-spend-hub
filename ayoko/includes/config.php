<?php
// includes/config.php
session_start();

$dbFile = __DIR__ . '/../db/database.sqlite';
if (!file_exists($dbFile)) {
    // database not created yet; tell user to run init_db.php
    // but still attempt to create a PDO instance to allow init script to run
    try {
        $pdo = new PDO('sqlite:' . $dbFile);
    } catch (Exception $e) {
        // no DB available yet
    }
}

try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('PRAGMA foreign_keys = ON;');
} catch (Exception $e) {
    // If DB not initialized yet, some pages will still instruct to run init_db.php
}

function is_logged_in()
{
    return !empty($_SESSION['user_id']);
}

function require_login()
{
    if (!is_logged_in()) {
        header('Location: /auth/login.php');
        exit;
    }
}

function s($v)
{
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}
