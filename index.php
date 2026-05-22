<?php
require_once __DIR__ . '/config/db.php';

$city = trim($_GET['city'] ?? '');
$type = trim($_GET['type'] ?? '');

$sql = 'SELECT * FROM properties WHERE 1=1';
$params = [];

if ($city !== '') {
    $sql .= ' AND city LIKE ?';
    $params[] = '%' . $city . '%';
}
if ($type !== '') {
    $sql .= ' AND property_type = ?';
    $params[] = $type;
}

$sql .= ' ORDER BY created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll();

$typesStmt = $pdo->query('SELECT type_name FROM property_types ORDER BY type_name');
$propertyTypes = $typesStmt->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Browse Properties — EstateVault';
$basePath = '';
require_once __DIR__ . '/includes/header.php';

function formatPrice(float $price): string
{
    return '₹' . number_format($price, 0, '.', ',');
}

function propertyImageUrl(?string $image, string $basePath): string
{
    if ($image && file_exists(__DIR__ . '/assets/uploads/' . $image)) {
        return $basePath . 'assets/uploads/' . htmlspecialchars($image);
    }
    return '';
}
?>

<section class="hero-section">
    <div class="container text-center text-lg-start">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="hero-title">Find Your Next Home</h1>
                <p class="hero-subtitle">Curated premium listings across India's finest cities. Apartments, villas, houses, and land — all in one place.</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="filter-bar">
        <form method="get" action="index.php" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label for="city" class="form-label">Search by City</label>
                <input type="text" class="form-control" id="city" name="city"
                       value="<?= htmlspecialchars($city) ?>" placeholder="e.g. Chennai, Bangalore">
            </div>
            <div class="col-md-4">
                <label for="type" class="form-label">Property Type</label>
                <select class="form-select" id="type" name="type">
                    <option value="">All Types</option>
                    <?php foreach ($propertyTypes as $t): ?>
                        <option value="<?= htmlspecialchars($t) ?>" <?= $type === $t ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-gold flex-grow-1">
                    <i class="bi bi-search me-1"></i> Search
                </button>
                <?php if ($city || $type): ?>
                    <a href="index.php" class="btn btn-outline-secondary">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <?php if (empty($properties)): ?>
        <div class="empty-state">
            <i class="bi bi-house-door d-block"></i>
            <h4>No properties found</h4>
            <p>Try adjusting your search filters or check back later.</p>
        </div>
    <?php else: ?>
        <div class="row g-4 mb-5">
            <?php foreach ($properties as $p):
                $imgUrl = propertyImageUrl($p['image'], $basePath);
            ?>
                <div class="col-sm-6 col-lg-4">
                    <div class="card property-card h-100">
                        <?php if ($imgUrl): ?>
                            <img src="<?= $imgUrl ?>" class="card-img-top" alt="<?= htmlspecialchars($p['title']) ?>">
                        <?php else: ?>
                            <div class="card-img-placeholder"><i class="bi bi-image"></i></div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge badge-type rounded-pill"><?= htmlspecialchars($p['property_type']) ?></span>
                            </div>
                            <h5 class="card-title"><?= htmlspecialchars($p['title']) ?></h5>
                            <p class="property-price mb-2"><?= formatPrice((float) $p['price']) ?></p>
                            <p class="meta-city mb-3">
                                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($p['city']) ?>
                            </p>
                            <a href="property.php?id=<?= (int) $p['id'] ?>" class="btn btn-gold mt-auto align-self-start">
                                View Details <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
