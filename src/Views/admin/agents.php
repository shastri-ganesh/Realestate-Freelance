<?php ob_start(); ?>

<div class="admin-panel-card">
    <div class="d-flex justify-between align-center" style="margin-bottom: 2rem; gap: 1rem; flex-wrap: wrap;">
        <h3>Manage Agents</h3>
    </div>

    <div class="glass-panel" style="padding: 1.5rem; margin-bottom: 2rem; background: white;">
        <h4 style="margin-bottom: 1rem;">Add New Agent</h4>
        <form action="<?= URL_ROOT ?>admin/agents" method="POST" class="form-grid">
            <div class="form-group">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <input type="text" name="role" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-input" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" required>
            </div>
            <div class="form-group full-width">
                <label class="form-label">Image URL</label>
                <input type="text" name="image_url" class="form-input" placeholder="https://...">
            </div>
            <div class="form-actions full-width">
                <button type="submit" class="btn btn-primary">Add Agent</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['agents'] as $agent): ?>
                <tr>
                    <td data-label="ID"><?= $agent['id'] ?></td>
                    <td data-label="Name"><strong><?= htmlspecialchars($agent['name']) ?></strong></td>
                    <td data-label="Role"><?= htmlspecialchars($agent['role']) ?></td>
                    <td data-label="Phone"><?= htmlspecialchars($agent['phone']) ?></td>
                    <td data-label="Email"><?= htmlspecialchars($agent['email']) ?></td>
                    <td>
                        <form action="<?= URL_ROOT ?>admin/agents" method="POST" onsubmit="return confirm('Are you sure you want to delete this agent?');" style="display:inline-block;">
                            <input type="hidden" name="delete_id" value="<?= $agent['id'] ?>">
                            <button type="submit" class="btn btn-outline" style="color:red; border-color:red; padding:0.25rem 0.5rem;">Delete</button>
                        </form>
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
