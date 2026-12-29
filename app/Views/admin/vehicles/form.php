<?php
/**
 * Admin Vehicle Add / Edit Form.
 */
$isEdit = !empty($vehicle);
$action = $isEdit ? "/admin/vehicles/{$vehicle['id']}/edit" : "/admin/vehicles/create";

// Features and Ideal For
$features = $isEdit ? implode(', ', json_decode($vehicle['features'] ?? '[]', true) ?: []) : 'Reclining Seats, Pushback, AC, Charging Points, Music System';
$idealFor = $isEdit ? implode(', ', json_decode($vehicle['ideal_for'] ?? '[]', true) ?: []) : 'Pilgrimage Tours, Family Trips, Corporate Outings';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="/admin/vehicles" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left me-1"></i> Back to Fleet</a>
        <h2 class="h4 fw-bold mb-0 mt-1"><?= htmlspecialchars($pageTitle) ?></h2>
    </div>
</div>

<form action="<?= $action ?>" method="POST" enctype="multipart/form-data" class="admin-form">
    <?= csrfField() ?>
    <div class="row g-4">
        <!-- LEFT COLUMN: MAIN FIELDS -->
        <div class="col-lg-8">
            <div class="admin-card card mb-4">
                <div class="card-header">
                    <span><i class="bi bi-truck text-primary me-2"></i>Basic Details</span>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label">Vehicle Name *</label>
                            <input type="text" name="name" class="form-control" required data-slug-source
                                   value="<?= htmlspecialchars($vehicle['name'] ?? '') ?>" placeholder="e.g. Force Urbania 17 Seater">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">URL Slug *</label>
                            <input type="text" name="slug" class="form-control" required data-slug-target
                                   value="<?= htmlspecialchars($vehicle['slug'] ?? '') ?>" placeholder="force-urbania-17-seater">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($vehicle['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Passenger Seats *</label>
                            <input type="number" name="seats" class="form-control" required min="1" max="60"
                                   value="<?= (int)($vehicle['seats'] ?? 12) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Air Conditioning *</label>
                            <select name="has_ac" class="form-select">
                                <option value="1" <?= ($vehicle['has_ac'] ?? 1) == 1 ? 'selected' : '' ?>>Yes (Air Conditioned)</option>
                                <option value="0" <?= ($vehicle['has_ac'] ?? 1) == 0 ? 'selected' : '' ?>>No (Non-AC)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Luggage Capacity Description</label>
                        <input type="text" name="luggage_capacity" class="form-control"
                               value="<?= htmlspecialchars($vehicle['luggage_capacity'] ?? '12-15 Medium Bags / Carrier on top') ?>"
                               placeholder="e.g. 10 Suitcases + Rooftop carrier">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Short Description (for listing cards)</label>
                        <textarea name="short_description" class="form-control" rows="2"
                                  placeholder="Brief 1-2 sentence description"><?= htmlspecialchars($vehicle['short_description'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Full Description &amp; Amenities</label>
                        <textarea name="description" class="form-control tinymce-editor" rows="7"><?= htmlspecialchars($vehicle['description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- FEATURES & TAGS -->
            <div class="admin-card card mb-4">
                <div class="card-header">
                    <span><i class="bi bi-tags-fill text-primary me-2"></i>Features &amp; Ideal Use Cases</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Features / Amenities (comma separated)</label>
                        <input type="text" name="features" class="form-control" value="<?= htmlspecialchars($features) ?>"
                               placeholder="Reclining Captain Seats, Pushback, AC, Charging Points, Music System, Ice Box">
                        <small class="form-text">Separate features with commas. These will render as feature badges on the vehicle page.</small>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Ideal For (comma separated)</label>
                        <input type="text" name="ideal_for" class="form-control" value="<?= htmlspecialchars($idealFor) ?>"
                               placeholder="Pilgrimage Tours, Family Trips, Corporate Outings, Airport Transfers, Weddings">
                    </div>
                </div>
            </div>

            <!-- SEO FIELDS -->
            <div class="admin-card card mb-4">
                <div class="card-header">
                    <span><i class="bi bi-search text-primary me-2"></i>Search Engine Optimization (SEO)</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control"
                               value="<?= htmlspecialchars($vehicle['meta_title'] ?? '') ?>" placeholder="e.g. Force Urbania 17 Seater on Rent in Indore | OM Trip and Travels">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="2"
                                  placeholder="Keyword-rich summary for Google search results"><?= htmlspecialchars($vehicle['meta_description'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: IMAGES & PRICING -->
        <div class="col-lg-4">
            <!-- PRICING CARD -->
            <div class="admin-card card mb-4">
                <div class="card-header">
                    <span><i class="bi bi-cash-stack text-primary me-2"></i>Pricing</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Starting Price in ₹ (optional)</label>
                        <input type="number" step="0.01" name="starting_price" class="form-control"
                               value="<?= htmlspecialchars($vehicle['starting_price'] ?? '') ?>" placeholder="Leave blank for 'On Request'">
                        <small class="form-text">If blank, "On Request" is shown to encourage phone / WhatsApp enquiries.</small>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Price Note / Subtitle</label>
                        <input type="text" name="price_note" class="form-control"
                               value="<?= htmlspecialchars($vehicle['price_note'] ?? 'On Request — Call for Best Price') ?>"
                               placeholder="e.g. Per km basis / Call for package quote">
                    </div>
                </div>
            </div>

            <!-- PRIMARY IMAGE CARD -->
            <div class="admin-card card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-image text-primary me-2"></i>Primary Image</span>
                    <?php if ($isEdit && !empty($vehicle['primary_image'])): ?>
                    <button type="submit" form="form-del-primary-img"
                            class="btn btn-outline-danger btn-sm py-0 px-2"
                            onclick="return confirm('Remove current primary image?');">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="mb-3 text-center <?= empty($vehicle['primary_image']) ? 'd-none' : '' ?>" id="primary-img-preview-box">
                        <img src="<?= htmlspecialchars($vehicle['primary_image'] ?? '') ?>"
                             id="primary-img-preview"
                             class="img-fluid rounded border shadow-sm"
                             style="max-height:160px; object-fit:contain; background:#fff;">
                        <small class="d-block text-muted mt-1" id="primary-img-caption">Current Primary Image</small>
                    </div>

                    <label class="form-label"><?= !empty($vehicle['primary_image']) ? 'Replace / Edit Primary Image' : 'Upload Image (JPG, PNG, WebP)' ?></label>
                    <input type="file" name="primary_image" id="input-primary-image" class="form-control form-control-sm" accept="image/*">
                    <small class="form-text">Supports JPG, PNG &amp; WebP. Selecting a new file previews and replaces on Save.</small>
                </div>
            </div>

            <!-- GALLERY IMAGES -->
            <div class="admin-card card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-images text-primary me-2"></i>Additional Photos (<?= count($images) ?>)</span>
                </div>
                <div class="card-body">
                    <?php if (!empty($images)): ?>
                    <div class="d-flex flex-column gap-2 mb-3">
                        <?php foreach ($images as $img):
                            $imgId = (int)$img['id'];
                            $isPrim = !empty($img['is_primary']) || (($vehicle['primary_image'] ?? '') === $img['image_path']);
                        ?>
                        <div class="border rounded p-2 bg-light-subtle">
                            <div class="d-flex align-items-start gap-2">
                                <div class="position-relative flex-shrink-0">
                                    <img src="<?= htmlspecialchars($img['image_path']) ?>"
                                         id="gal-preview-<?= $imgId ?>"
                                         style="width:76px; height:58px; object-fit:cover; border-radius:6px; border:1px solid #cbd5e1; background:#fff;">
                                    <?php if ($isPrim): ?>
                                    <span class="badge bg-primary position-absolute top-0 start-0 m-1" style="font-size:0.6rem;">Primary</span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <input type="text" name="image_alt[<?= $imgId ?>]"
                                           class="form-control form-control-sm mb-1"
                                           value="<?= htmlspecialchars($img['alt_text'] ?? '') ?>"
                                           placeholder="Caption / Alt text">
                                    <div class="d-flex flex-wrap align-items-center gap-1">
                                        <label class="btn btn-outline-primary btn-sm py-0 px-2 mb-0" style="font-size:0.72rem; cursor:pointer;" title="Replace this photo">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                            <input type="file" name="replace_image[<?= $imgId ?>]" class="d-none gallery-replace-input" data-preview-id="gal-preview-<?= $imgId ?>" accept="image/*">
                                        </label>
                                        <?php if ($isEdit && !$isPrim): ?>
                                        <button type="submit" form="form-set-primary-<?= $imgId ?>"
                                                class="btn btn-outline-success btn-sm py-0 px-2" style="font-size:0.72rem;" title="Make this the Primary Image">
                                            <i class="bi bi-star me-1"></i>Primary
                                        </button>
                                        <?php endif; ?>
                                        <?php if ($isEdit): ?>
                                        <button type="submit" form="form-del-gal-<?= $imgId ?>"
                                                class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size:0.72rem;"
                                                onclick="return confirm('Delete this photo from <?= htmlspecialchars($vehicle['name'] ?? 'this vehicle') ?>?');" title="Delete photo">
                                            <i class="bi bi-trash me-1"></i>Delete
                                        </button>
                                        <?php endif; ?>
                                        <input type="number" name="image_sort[<?= $imgId ?>]"
                                               class="form-control form-control-sm ms-auto"
                                               style="width:54px; font-size:0.72rem; padding:1px 4px;"
                                               value="<?= (int)($img['sort_order'] ?? 0) ?>" title="Order">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <p class="text-muted small mb-3">No additional photos uploaded yet.</p>
                    <?php endif; ?>

                    <label class="form-label">Add More Photos (Multi-select)</label>
                    <input type="file" name="gallery_images[]" class="form-control form-control-sm" multiple accept="image/*">
                    <small class="form-text">After choosing replacement or new files, click "Save Changes" below.</small>
                </div>
            </div>

            <!-- STATUS & PUBLISH CARD -->
            <div class="admin-card card mb-4">
                <div class="card-header">
                    <span><i class="bi bi-sliders text-primary me-2"></i>Visibility &amp; Order</span>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="isFeatured"
                               <?= !empty($vehicle['is_featured']) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold" for="isFeatured">Featured on Homepage</label>
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                               <?= ($vehicle['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold" for="isActive">Active (Visible on Website)</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Display Sort Order</label>
                        <input type="number" name="sort_order" class="form-control form-control-sm"
                               value="<?= (int)($vehicle['sort_order'] ?? 0) ?>">
                        <small class="form-text">Lower number displays first (e.g. 1, 2, 3).</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                        <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Save Changes' : 'Publish Vehicle' ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php if ($isEdit): ?>
<!-- Standalone action forms for deleting/promoting individual images (HTML5 form="" targets) -->
<form id="form-del-primary-img" action="/admin/vehicles/<?= (int)$vehicle['id'] ?>/primary-image/delete" method="POST" class="d-none">
    <?= csrfField() ?>
</form>
<?php foreach ($images as $img): $imgId = (int)$img['id']; ?>
<form id="form-set-primary-<?= $imgId ?>" action="/admin/vehicles/<?= (int)$vehicle['id'] ?>/images/<?= $imgId ?>/primary" method="POST" class="d-none">
    <?= csrfField() ?>
</form>
<form id="form-del-gal-<?= $imgId ?>" action="/admin/vehicles/<?= (int)$vehicle['id'] ?>/images/<?= $imgId ?>/delete" method="POST" class="d-none">
    <?= csrfField() ?>
</form>
<?php endforeach; ?>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const primInput = document.getElementById('input-primary-image');
    const primBox   = document.getElementById('primary-img-preview-box');
    const primImg   = document.getElementById('primary-img-preview');
    const primCap   = document.getElementById('primary-img-caption');
    if (primInput && primImg) {
        primInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                primImg.src = URL.createObjectURL(this.files[0]);
                if (primBox) primBox.classList.remove('d-none');
                if (primCap) primCap.textContent = 'New Primary Image (click Save Changes to apply)';
            }
        });
    }
    document.querySelectorAll('.gallery-replace-input').forEach(function (inp) {
        inp.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const target = document.getElementById(this.dataset.previewId);
                if (target) target.src = URL.createObjectURL(this.files[0]);
            }
        });
    });
});
</script>

<!-- Include TinyMCE from CDN for rich descriptions -->
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

