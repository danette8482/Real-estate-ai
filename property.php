<?php
require_once __DIR__ . '/config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM properties WHERE id = ?');
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) {
    header('Location: index.php');
    exit;
}

$pageTitle = htmlspecialchars($property['title']) . ' — EstateVault';
$basePath = '';

function formatPrice(float $price): string
{
    return '₹' . number_format($price, 0, '.', ',');
}

$imgUrl = '';
if ($property['image'] && file_exists(__DIR__ . '/assets/uploads/' . $property['image'])) {
    $imgUrl = $basePath . 'assets/uploads/' . htmlspecialchars($property['image']);
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-4 py-lg-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Listings</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($property['title']) ?></li>
        </ol>
    </nav>

    <div class="detail-hero">
        <?php if ($imgUrl): ?>
            <img src="<?= $imgUrl ?>" class="detail-image" alt="<?= htmlspecialchars($property['title']) ?>">
        <?php else: ?>
            <div class="detail-image-placeholder"><i class="bi bi-building"></i></div>
        <?php endif; ?>

        <div class="detail-content">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="badge badge-type rounded-pill"><?= htmlspecialchars($property['property_type']) ?></span>
                <span class="badge bg-secondary rounded-pill">
                    <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($property['city']) ?>
                </span>
            </div>
            <h1 class="detail-title"><?= htmlspecialchars($property['title']) ?></h1>
            <p class="detail-price mb-4"><?= formatPrice((float) $property['price']) ?></p>

            <h5 class="fw-semibold text-muted mb-2">Description</h5>
            <div class="detail-description mb-4">
                <?= nl2br(htmlspecialchars($property['description'] ?: 'No description available.')) ?>
            </div>

            <button type="button" class="btn btn-gold btn-lg" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                <i class="bi bi-envelope me-2"></i>Send Enquiry
            </button>
        </div>
    </div>
</div>

<!-- Enquiry Modal -->
<div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="enquiryModalLabel">Property Enquiry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">Interested in <strong><?= htmlspecialchars($property['title']) ?></strong>? Send us a message.</p>
                <form id="enquiryForm" class="needs-validation" novalidate data-base="">
                    <input type="hidden" name="property_id" value="<?= (int) $property['id'] ?>">
                    <div class="mb-3">
                        <label for="enqName" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="enqName" name="name" required minlength="2" maxlength="100">
                        <div class="invalid-feedback">Please enter your name.</div>
                    </div>
                    <div class="mb-3">
                        <label for="enqMobile" class="form-label">Mobile *</label>
                        <input type="tel" class="form-control" id="enqMobile" name="mobile" required
                               pattern="[0-9+\-\s]{10,15}" maxlength="20">
                        <div class="invalid-feedback">Enter a valid mobile number.</div>
                    </div>
                    <div class="mb-3">
                        <label for="enqEmail" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="enqEmail" name="email" required maxlength="100">
                        <div class="invalid-feedback">Enter a valid email address.</div>
                    </div>
                    <div class="mb-3">
                        <label for="enqMessage" class="form-label">Message</label>
                        <textarea class="form-control" id="enqMessage" name="message" rows="4" maxlength="2000"
                                  placeholder="I'm interested in scheduling a visit..."></textarea>
                    </div>
                    <div id="enquiryAlert" class="alert-enquiry" role="alert"></div>
                    <button type="submit" class="btn btn-gold w-100">
                        <i class="bi bi-send me-1"></i> Submit Enquiry
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
