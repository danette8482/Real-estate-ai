<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/upload.php';
requireAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirect('properties.php');
}

$stmt = $pdo->prepare('SELECT image FROM properties WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();

if ($row) {
    deletePropertyImage($row['image']);
    $del = $pdo->prepare('DELETE FROM properties WHERE id = ?');
    $del->execute([$id]);
}

redirect('properties.php');
