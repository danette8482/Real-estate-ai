<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/upload.php';
requireAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirect('properties.php');
}

$stmt = $pdo->prepare('SELECT * FROM properties WHERE id = ?');
$stmt->execute([$id]);
$existing = $stmt->fetch();

if (!$existing) {
    redirect('properties.php');
}

$typesStmt = $pdo->query('SELECT type_name FROM property_types ORDER BY type_name');
$propertyTypes = $typesStmt->fetchAll(PDO::FETCH_COLUMN);

$errors = [];
$form = [
    'title' => $existing['title'],
    'description' => $existing['description'],
    'price' => $existing['price'],
    'property_type' => $existing['property_type'],
    'city' => $existing['city'],
];
$editImage = $existing['image'];
$isEdit = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = trim($_POST['title'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    $form['price'] = trim($_POST['price'] ?? '');
    $form['property_type'] = trim($_POST['property_type'] ?? '');
    $form['city'] = trim($_POST['city'] ?? '');

    if ($form['title'] === '' || strlen($form['title']) > 255) {
        $errors[] = 'Valid title is required.';
    }
    if ($form['city'] === '' || strlen($form['city']) > 100) {
        $errors[] = 'City is required.';
    }
    if ($form['property_type'] === '' || !in_array($form['property_type'], $propertyTypes, true)) {
        $errors[] = 'Please select a valid property type.';
    }
    if (!is_numeric($form['price']) || (float) $form['price'] < 0) {
        $errors[] = 'Valid price is required.';
    }

    $imageName = $existing['image'];

    if (!empty($_FILES['image']['name'])) {
        $upload = uploadPropertyImage($_FILES['image']);
        if (!$upload['success']) {
            $errors[] = $upload['message'];
        } else {
            deletePropertyImage($existing['image']);
            $imageName = $upload['filename'];
        }
    }

    if (empty($errors)) {
        $update = $pdo->prepare(
            'UPDATE properties SET title=?, description=?, price=?, property_type=?, city=?, image=? WHERE id=?'
        );
        $update->execute([
            $form['title'],
            $form['description'],
            (float) $form['price'],
            $form['property_type'],
            $form['city'],
            $imageName,
            $id,
        ]);
        redirect('properties.php');
    }
}

$pageTitle = 'Edit Property — Admin';
$basePath = '../';
$isAdmin = true;
require_once dirname(__DIR__) . '/includes/header.php';
include __DIR__ . '/property-form.php';
