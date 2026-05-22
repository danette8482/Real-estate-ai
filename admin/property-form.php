<?php
/** Shared add/edit property form — expects $form, $errors, $propertyTypes, $isEdit, $editImage */
$isEdit = $isEdit ?? false;
$editImage = $editImage ?? '';
$formAction = $isEdit ? 'edit-property.php?id=' . (int) ($_GET['id'] ?? 0) : 'add-property.php';
?>
<div class="container">
    <h2 class="mb-4" style="font-family: var(--font-display); color: var(--navy);">
        <?= $isEdit ? 'Edit Property' : 'Add Property' ?>
    </h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="admin-card card">
        <div class="card-body p-4">
            <form method="post" action="<?= htmlspecialchars($formAction) ?>" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="title" name="title" required maxlength="255"
                               value="<?= htmlspecialchars($form['title']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="price" class="form-label">Price (₹) *</label>
                        <input type="number" class="form-control" id="price" name="price" required min="0" step="0.01"
                               value="<?= htmlspecialchars($form['price']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="city" class="form-label">City *</label>
                        <input type="text" class="form-control" id="city" name="city" required maxlength="100"
                               value="<?= htmlspecialchars($form['city']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="property_type" class="form-label">Property Type *</label>
                        <select class="form-select" id="property_type" name="property_type" required>
                            <option value="">Select type</option>
                            <?php foreach ($propertyTypes as $t): ?>
                                <option value="<?= htmlspecialchars($t) ?>" <?= $form['property_type'] === $t ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12">
                        <div class="ai-generate-wrap">
                            <p class="small text-muted mb-2">
                                <i class="bi bi-stars text-warning"></i>
                                Enter title, city &amp; type — then generate a professional description with AI.
                            </p>
                            <button type="button" id="generateAI" class="btn btn-ai">
                                <i class="bi bi-magic me-1"></i> Generate AI Description
                            </button>
                            <div id="aiStatus" class="small mt-2"></div>
                        </div>
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="6"><?= htmlspecialchars($form['description']) ?></textarea>
                    </div>

                    <div class="col-12">
                        <label for="propertyImage" class="form-label">Featured Image <?= $isEdit ? '' : '' ?></label>
                        <input type="file" class="form-control" id="propertyImage" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                        <small class="text-muted">JPG, PNG, WebP, GIF — max 5MB</small>
                        <?php if ($isEdit && $editImage && file_exists(dirname(__DIR__) . '/assets/uploads/' . $editImage)): ?>
                            <p class="small text-muted mt-2 mb-1">Current image:</p>
                            <img src="../assets/uploads/<?= htmlspecialchars($editImage) ?>" class="thumb-preview" alt="Current">
                        <?php endif; ?>
                        <img id="imagePreview" alt="Preview">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-gold">
                        <?= $isEdit ? 'Update Property' : 'Save Property' ?>
                    </button>
                    <a href="properties.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
