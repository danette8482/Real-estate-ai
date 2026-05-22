<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';
requireAdmin();

$propertyCount = (int) $pdo->query('SELECT COUNT(*) FROM properties')->fetchColumn();
$enquiryCount = (int) $pdo->query('SELECT COUNT(*) FROM enquiries')->fetchColumn();
$typeCount = (int) $pdo->query('SELECT COUNT(*) FROM property_types')->fetchColumn();

$pageTitle = 'Dashboard — Admin';
$basePath = '../';
$isAdmin = true;
require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="container">
    <h2 class="mb-4" style="font-family: var(--font-display); color: var(--navy);">Dashboard</h2>
    <p class="text-muted">Welcome back, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></p>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card properties">
                <h3><?= $propertyCount ?></h3>
                <p><i class="bi bi-buildings me-1"></i> Total Properties</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card enquiries">
                <h3><?= $enquiryCount ?></h3>
                <p><i class="bi bi-envelope me-1"></i> Total Enquiries</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card types">
                <h3><?= $typeCount ?></h3>
                <p><i class="bi bi-tags me-1"></i> Property Types</p>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-sm-6 col-md-3">
            <a href="properties.php" class="btn btn-outline-dark w-100 py-3">
                <i class="bi bi-list-ul d-block fs-4 mb-1"></i> View Properties
            </a>
        </div>
        <div class="col-sm-6 col-md-3">
            <a href="add-property.php" class="btn btn-gold w-100 py-3">
                <i class="bi bi-plus-circle d-block fs-4 mb-1"></i> Add Property
            </a>
        </div>
        <div class="col-sm-6 col-md-3">
            <a href="enquiries.php" class="btn btn-outline-dark w-100 py-3">
                <i class="bi bi-inbox d-block fs-4 mb-1"></i> Enquiries
            </a>
        </div>
        <div class="col-sm-6 col-md-3">
            <a href="../index.php" target="_blank" class="btn btn-outline-secondary w-100 py-3">
                <i class="bi bi-box-arrow-up-right d-block fs-4 mb-1"></i> View Site
            </a>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
