<?php ob_start(); ?>

<div class="d-flex justify-between align-center" style="margin-bottom: 2rem;">
    <h3>Files for: <?= htmlspecialchars($data['property']['title']) ?></h3>
    <a href="<?= URL_ROOT ?>admin/properties" class="btn btn-outline">Back to Properties</a>
</div>

<div class="d-flex" style="gap: 2rem;">
    <!-- Upload Form -->
    <div class="glass-panel" style="flex: 1; padding: 2rem; background: white; align-self: flex-start;">
        <h4 style="margin-bottom: 1.5rem;">Upload New File</h4>
        <?php if (!empty($data['upload_error'])): ?>
            <div style="color: #dc2626; margin-bottom: 1rem; font-weight: 600;">
                <?= htmlspecialchars($data['upload_error']) ?>
            </div>
        <?php endif; ?>
        <form action="<?= URL_ROOT ?>admin/propertyFiles/<?= $data['property']['id'] ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="MAX_FILE_SIZE" value="20971520">
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Display Name (Optional)</label>
                <input type="text" name="file_name" placeholder="e.g. Phase 1 Layout" class="form-input" style="width:100%; border: 1px solid #ccc; padding:0.75rem; border-radius:8px;">
            </div>
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Select File (PDF, Image, Doc) — Max 20MB</label>
                <input type="file" name="property_file" class="form-input" style="width:100%; border: 1px solid #ccc; padding:0.75rem; border-radius:8px;" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload File</button>
        </form>
    </div>

    <!-- Existing Files -->
    <div class="glass-panel" style="flex: 2; padding: 2rem; background: white;">
        <h4 style="margin-bottom: 1.5rem;">Uploaded Files</h4>
        <?php if (empty($data['files'])): ?>
            <p style="color: var(--text-muted);">No files have been uploaded yet.</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Name</th>
                        <th>URL</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['files'] as $file): ?>
                    <tr>
                        <td><span class="badge"><?= htmlspecialchars($file['file_type']) ?></span></td>
                        <td><strong><?= htmlspecialchars($file['file_name']) ?></strong></td>
                        <td><a href="<?= URL_ROOT . ltrim($file['file_url'], '/') ?>" target="_blank" style="color: var(--primary);">View File</a></td>
                        <td>
                            <form action="<?= URL_ROOT ?>admin/propertyFiles/<?= $data['property']['id'] ?>" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this file?');">
                                <input type="hidden" name="delete_file_id" value="<?= $file['id'] ?>">
                                <button type="submit" class="btn btn-outline" style="color:red; border-color:red; padding:0.25rem 0.5rem;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php 
$content = ob_get_clean();
require 'layout.php'; 
?>
