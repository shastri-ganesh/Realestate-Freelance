<?php ob_start(); ?>

<div class="admin-panel-card">
    <div class="d-flex justify-between align-center" style="margin-bottom: 2rem; gap: 1rem; flex-wrap: wrap;">
        <h3>Manage Listings</h3>
        <a href="<?= URL_ROOT ?>admin/properties/create" class="btn btn-primary">Add New Property</a>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Location</th>
            <th>Price</th>
            <th>Current Tag</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data['properties'] as $prop): ?>
        <tr>
            <td data-label="ID"><?= $prop['id'] ?></td>
            <td data-label="Title"><strong><?= htmlspecialchars($prop['title']) ?></strong></td>
            <td data-label="Location"><?= htmlspecialchars($prop['city']) ?></td>
            <td data-label="Price">₹<?= number_format($prop['price']) ?></td>
            <td data-label="Current Tag">
                <!-- Tag Update Form -->
                <form action="<?= URL_ROOT ?>admin/properties" method="POST" style="display:flex; gap:0.5rem; align-items:center; flex-wrap: wrap;">
                    <input type="hidden" name="update_tag_id" value="<?= $prop['id'] ?>">
                    <select name="tag" class="form-input" style="padding: 0.25rem 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
                        <option value="None" <?= $prop['tag'] == 'None' ? 'selected' : '' ?>>None</option>
                        <option value="Fast Selling" <?= $prop['tag'] == 'Fast Selling' ? 'selected' : '' ?>>Fast Selling</option>
                        <option value="Sold Out" <?= $prop['tag'] == 'Sold Out' ? 'selected' : '' ?>>Sold Out</option>
                        <option value="New" <?= $prop['tag'] == 'New' ? 'selected' : '' ?>>New</option>
                    </select>
                    <button type="submit" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Set</button>
                </form>
            </td>
            <td data-label="Status">
                <form action="<?= URL_ROOT ?>admin/properties" method="POST" style="display:inline-block;">
                    <input type="hidden" name="toggle_active_id" value="<?= $prop['id'] ?>">
                    <input type="hidden" name="is_active" value="<?= $prop['is_active'] ? 0 : 1 ?>">
                    <button type="submit" class="btn btn-outline" style="padding:0.25rem 0.5rem; border-color: <?= $prop['is_active'] ? '#10B981' : '#64748B' ?>; color: <?= $prop['is_active'] ? '#10B981' : '#64748B' ?>;">
                        <?= $prop['is_active'] ? 'Active' : 'Inactive' ?>
                    </button>
                </form>
            </td>
            <td>
                <div class="admin-actions">
                    <form action="<?= URL_ROOT ?>admin/properties" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this property?');">
                        <input type="hidden" name="delete_id" value="<?= $prop['id'] ?>">
                        <button type="submit" class="btn btn-outline" style="color:red; border-color:red; padding:0.25rem 0.5rem;">Delete</button>
                    </form>
                    <a href="<?= URL_ROOT ?>admin/propertyFiles/<?= $prop['id'] ?>" class="btn btn-outline" style="padding:0.25rem 0.5rem; border-color: #3B82F6; color: #3B82F6;">Files</a>
                    <a href="<?= URL_ROOT ?>admin/properties/view/<?= $prop['id'] ?>" class="btn btn-outline" style="padding:0.25rem 0.5rem;">View</a>
                    <a href="<?= URL_ROOT ?>admin/properties/edit/<?= $prop['id'] ?>" class="btn btn-outline" style="padding:0.25rem 0.5rem; border-color: #10B981; color: #10B981;">Edit</a>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
        </table>
    </div>
</div>

<?php 
$content = ob_get_clean();
require 'layout.php'; 
?>
