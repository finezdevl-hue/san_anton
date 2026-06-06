<?php
// Base Functions

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function get_all_categories($pdo) {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY display_order ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_settings($pdo) {
    $stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function get_menu_items($pdo, $category_id = null) {
    $sql = "SELECT m.*, c.name as category_name FROM menu_items m JOIN categories c ON m.category_id = c.id WHERE m.is_active = 1";
    if ($category_id) {
        $sql .= " AND m.category_id = :category_id";
    }
    $stmt = $pdo->prepare($sql);
    if ($category_id) {
        $stmt->execute(['category_id' => $category_id]);
    } else {
        $stmt->execute();
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_todays_specials($pdo) {
    $stmt = $pdo->query("SELECT * FROM menu_items WHERE is_special = 1 AND is_active = 1 LIMIT 4");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_testimonials($pdo) {
    $stmt = $pdo->query("SELECT * FROM testimonials WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 5");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Ensure sessions are started where needed
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Language logic
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'es'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
global $lang, $translations;
$lang = $_SESSION['lang'] ?? 'en';
$translations = require_once __DIR__ . "/lang/{$lang}.php";

function t($key) {
    global $translations;
    if (isset($translations[$key])) {
        return $translations[$key];
    }
    // Fallback to key name if not found
    return $key;
}

function get_suggested_items($pdo, $current_item_id, $category_id, $limit = 2) {
    // Basic pairing logic: Suggest items from a different category.
    $sql = "SELECT m.*, c.name as category_name 
            FROM menu_items m 
            JOIN categories c ON m.category_id = c.id 
            WHERE m.is_active = 1 
            AND m.id != :current_item_id 
            AND m.category_id != :category_id 
            ORDER BY RAND() LIMIT " . (int)$limit;
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'current_item_id' => $current_item_id,
        'category_id' => $category_id
    ]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
