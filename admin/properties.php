<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';
requireAdmin();

$stmt = $pdo->query('SELECT * FROM properties ORDER BY created_at DESC');
$properties = $stmt->fetchAll();

$pageTitle = 'Properties — Admin';
$basePath = '../';
$isAdmin = true;
require_once dirname(__DIR__) . '/includes/header.php';

function formatPrice(float $price): string
{
    return '₹' . number_format($price, 0, '.', ',');
}
?>

<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0" style="font-family: var(--font-display); color: var(--navy);">All Properties</h2>
        <a href="add-property.php" class="btn btn-gold"><i class="bi bi-plus-lg me-1"></i> Add Property</a>
    </div>

    <?php if (empty($properties)): ?>
        <div class="admin-card card p-5 text-center text-muted">
            <i class="bi bi-house fs-1 d-block mb-2"></i>
            <p>No properties yet. <a href="add-property.php">Add your first listing</a>.</p>
        </div>
    <?php else: ?>
        <div class="admin-card card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-admin table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>City</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($properties as $p):
                            $thumb = '';
                            if ($p['image'] && file_exists(dirname(__DIR__) . '/assets/uploads/' . $p['image'])) {
                                $thumb = '../assets/uploads/' . htmlspecialchars($p['image']);
                            }
                        ?>
                            <tr>
                                <td>
                                    <?php if ($thumb): ?>
                                        <img src="<?= $thumb ?>" class="thumb-preview" alt="">
                                    <?php else: ?>
                                        <span class="text-muted small">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($p['title']) ?></td>
                                <td><span class="badge badge-type"><?= htmlspecialchars($p['property_type']) ?></span></td>
                                <td><?= htmlspecialchars($p['city']) ?></td>
                                <td><?= formatPrice((float) $p['price']) ?></td>
                                <td>
                                    <a href="../property.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="edit-property.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete-property.php?id=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-danger"
                                       data-confirm-delete title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
