<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('categories.php');
}

$id = $_POST['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare(
            'DELETE FROM categories WHERE id = ?'
        );
        $stmt->execute([$id]);

        $stmt->execute([$id]);

redirectTo('categories.php?status=deleted');
    } catch (PDOException $e) {
        redirectTo('categories.php?status=in_use');
    }
}

redirectTo('categories.php');