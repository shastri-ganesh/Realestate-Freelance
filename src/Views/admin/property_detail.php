<?php ob_start(); ?>

<div class="d-flex justify-between align-center" style="margin-bottom: 2rem;">
    <h3>Property Details - <?= htmlspecialchars($data['property']['title']) ?></h3>
    <a href="<?= URL_ROOT ?>admin/properties" class="btn btn-outline">Back to Properties</a>
</div>

<div class="glass-panel" style="background: white; padding: 2rem; margin-bottom: 2rem;">
    <div style="display:grid; grid-template-columns: 1.5fr 1fr; gap: 2rem;">
        <div>
            <img src="<?= htmlspecialchars($data['property']['image_url'] ?: 'https://images.unsplash.com/photo-1629813271701-a67b4382875b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2075&q=80') ?>" alt="<?= htmlspecialchars($data['property']['title']) ?>" style="width: 100%; border-radius: 1rem; object-fit: cover; height: 320px;">
        </div>
        <div>
            <h2 style="margin-bottom: 1rem;"><?= htmlspecialchars($data['property']['title']) ?></h2>
            <p style="color: var(--text-muted); margin-bottom: 1rem;"><strong>Location:</strong> <?= htmlspecialchars($data['property']['city']) ?>, <?= htmlspecialchars($data['property']['state']) ?></p>
            <p style="color: var(--text-muted); margin-bottom: 1rem;"><strong>Price:</strong> ₹<?= number_format($data['property']['price']) ?></p>
            <p style="color: var(--text-muted); margin-bottom: 1rem;"><strong>Area:</strong> <?= htmlspecialchars($data['property']['area_sqft']) ?> Sq.Yds/Sq.Ft</p>
            <p style="color: var(--text-muted); margin-bottom: 1rem;"><strong>Bedrooms:</strong> <?= htmlspecialchars($data['property']['bedrooms']) ?> | <strong>Bathrooms:</strong> <?= htmlspecialchars($data['property']['bathrooms']) ?></p>
            <p style="color: var(--text-muted); margin-bottom: 1rem;"><strong>Status:</strong> <?= htmlspecialchars($data['property']['status']) ?> | <strong>Tag:</strong> <?= htmlspecialchars($data['property']['tag']) ?></p>
            <p style="margin-bottom: 1rem;"><strong>Description:</strong><br><?= nl2br(htmlspecialchars($data['property']['description'])) ?></p>
            <p style="margin-bottom: 1rem;"><strong>Map URL:</strong> <a href="<?= htmlspecialchars($data['property']['map_url']) ?>" target="_blank" style="color: var(--primary); word-break: break-all;">View Map</a></p>
        </div>
    </div>
</div>

<div class="glass-panel" style="background: white; padding: 2rem;">
    <h4 style="margin-bottom: 1.5rem;">Property Files</h4>
    <?php if (empty($data['files'])): ?>
        <p style="color: var(--text-muted);">No files uploaded yet.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Name</th>
                    <th>File</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['files'] as $file): ?>
                    <tr>
                        <td><?= htmlspecialchars($file['file_type']) ?></td>
                        <td><?= htmlspecialchars($file['file_name']) ?></td>
                        <td><a href="<?= URL_ROOT . ltrim($file['file_url'], '/') ?>" target="_blank" style="color: var(--primary);">Open</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php 
$content = ob_get_clean();
require 'layout.php'; 
?>