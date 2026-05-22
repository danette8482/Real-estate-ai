<?php
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/config/db.php';
requireAdmin();

$stmt = $pdo->query(
    'SELECT e.*, p.title AS property_title
     FROM enquiries e
     LEFT JOIN properties p ON e.property_id = p.id
     ORDER BY e.created_at DESC'
);
$enquiries = $stmt->fetchAll();

$pageTitle = 'Enquiries — Admin';
$basePath = '../';
$isAdmin = true;
require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="container">
    <h2 class="mb-4" style="font-family: var(--font-display); color: var(--navy);">Customer Enquiries</h2>

    <?php if (empty($enquiries)): ?>
        <div class="admin-card card p-5 text-center text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            <p>No enquiries received yet.</p>
        </div>
    <?php else: ?>
        <div class="admin-card card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-admin table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Property</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enquiries as $e): ?>
                            <tr>
                                <td class="text-nowrap small"><?= date('d M Y', strtotime($e['created_at'])) ?></td>
                                <td><strong><?= htmlspecialchars($e['name']) ?></strong></td>
                                <td><?= htmlspecialchars($e['property_title'] ?? '—') ?></td>
                                <td><a href="mailto:<?= htmlspecialchars($e['email']) ?>"><?= htmlspecialchars($e['email']) ?></a></td>
                                <td><?= htmlspecialchars($e['mobile']) ?></td>
                                <td class="small" style="max-width: 220px;"><?= nl2br(htmlspecialchars($e['message'] ?: '—')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
