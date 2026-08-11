<?php ob_start(); ?>

<div class="d-flex justify-between align-center" style="margin-bottom: 2rem;">
    <h3><?= $data['action'] ?> Property</h3>
    <a href="<?= URL_ROOT ?>admin/properties" class="btn btn-outline">Back to Properties</a>
</div>

<div class="glass-panel admin-form-card">
    <form action="<?= URL_ROOT ?>admin/<?= $data['form_action'] ?><?= isset($data['property']['id']) ? '/' . $data['property']['id'] : '' ?>" method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-input" value="<?= htmlspecialchars($data['property']['title'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-input" value="<?= htmlspecialchars($data['property']['city'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">State</label>
                <input type="text" name="state" class="form-input" value="<?= htmlspecialchars($data['property']['state'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Price</label>
                <input type="number" name="price" class="form-input" value="<?= htmlspecialchars($data['property']['price'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Property Type</label>
                <select name="type" class="form-input" required>
                    <?php foreach (['Land', 'Open plots'] as $type): ?>
                        <option value="<?= $type ?>" <?= isset($data['property']['type']) && $data['property']['type'] === $type ? 'selected' : '' ?>><?= $type ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-input" required>
                    <?php foreach (['Sale', 'Rent', 'Sold'] as $status): ?>
                        <option value="<?= $status ?>" <?= isset($data['property']['status']) && $data['property']['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Area (Sq.Yds/Sq.Ft)</label>
                <input type="number" name="area_sqft" class="form-input" value="<?= htmlspecialchars($data['property']['area_sqft'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Bedrooms</label>
                <input type="number" name="bedrooms" class="form-input" value="<?= htmlspecialchars($data['property']['bedrooms'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Bathrooms</label>
                <input type="number" name="bathrooms" class="form-input" value="<?= htmlspecialchars($data['property']['bathrooms'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Tag</label>
                <select name="tag" class="form-input">
                    <?php foreach (['None', 'Fast Selling', 'Sold Out', 'New'] as $tag): ?>
                        <option value="<?= $tag ?>" <?= isset($data['property']['tag']) && $data['property']['tag'] === $tag ? 'selected' : '' ?>><?= $tag ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Active</label>
                <select name="is_active" class="form-input">
                    <option value="1" <?= !isset($data['property']['is_active']) || $data['property']['is_active'] ? 'selected' : '' ?>>Yes</option>
                    <option value="0" <?= isset($data['property']['is_active']) && !$data['property']['is_active'] ? 'selected' : '' ?>>No</option>
                </select>
            </div>
            <div class="form-group full-width">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-input form-textarea" rows="5" required><?= htmlspecialchars($data['property']['description'] ?? '') ?></textarea>
            </div>
            <div class="form-group full-width">
                <label class="form-label">Main Banner Image URL</label>
                <input type="text" name="image_url" class="form-input" value="<?= htmlspecialchars($data['property']['image_url'] ?? '') ?>" placeholder="/images/your-image.jpg or https://...">
            </div>
            <div class="form-group full-width">
                <label class="form-label">Map URL</label>
                <input type="text" name="map_url" class="form-input" value="<?= htmlspecialchars($data['property']['map_url'] ?? '') ?>" placeholder="Google Maps embed or map link">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $data['action'] ?> Property</button>
            <a href="<?= URL_ROOT ?>admin/properties" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
require 'layout.php'; 
?>