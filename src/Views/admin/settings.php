<?php ob_start(); ?>

<div class="d-flex justify-between align-center" style="margin-bottom: 2rem;">
    <h3>Site Settings</h3>
</div>

<div class="glass-panel" style="padding: 2rem; background: white; max-width: 700px;">
    <h4 style="margin-bottom: 1.5rem;">Update Main Banner Image</h4>
    
    <?php if (!empty($data['bannerUrl'])): ?>
        <div style="margin-bottom: 1rem;">
            <p style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem;">Current Banner:</p>
            <img src="<?= htmlspecialchars($data['bannerUrl']) ?>" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;" alt="Current Banner">
        </div>
    <?php endif; ?>

    <form action="<?= URL_ROOT ?>admin/settings" method="POST" enctype="multipart/form-data">
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Upload New Banner (JPG/PNG/AVIF/WebP)</label>
            <input type="file" name="banner_image" accept="image/*" class="form-input" style="width:100%; border: 1px solid #ccc; padding:0.75rem; border-radius:8px;">
        </div>
        <button type="submit" class="btn btn-primary">Upload Banner</button>
    </form>
</div>

<div class="glass-panel" style="padding: 2rem; background: white; max-width: 700px; margin-top: 2rem;">
    <h4 style="margin-bottom: 1.5rem;">Change Admin Password</h4>
    <form action="<?= URL_ROOT ?>admin/settings" method="POST">
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Current Password</label>
            <input type="password" name="current_password" class="form-input" style="width:100%; border: 1px solid #ccc; padding:0.75rem; border-radius:8px;" required>
        </div>
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display:block; margin-bottom:0.5rem; font-weight:500;">New Password</label>
            <input type="password" name="new_password" class="form-input" style="width:100%; border: 1px solid #ccc; padding:0.75rem; border-radius:8px;" required>
        </div>
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-input" style="width:100%; border: 1px solid #ccc; padding:0.75rem; border-radius:8px;" required>
        </div>
        <?php if (!empty($data['settings_error'])): ?>
            <div style="margin-bottom: 1rem; color: red; font-weight: 600;"><?= htmlspecialchars($data['settings_error']) ?></div>
        <?php endif; ?>
        <?php if (!empty($data['settings_success'])): ?>
            <div style="margin-bottom: 1rem; color: green; font-weight: 600;"><?= htmlspecialchars($data['settings_success']) ?></div>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary">Change Password</button>
    </form>
</div>

<?php 
$content = ob_get_clean();
require 'layout.php'; 
?>
