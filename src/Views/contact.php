<?php require APP_ROOT . '/src/Views/layout/header.php'; ?>

<div class="page-header" style="padding-top: 100px;">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We're here to help you with any questions.</p>
    </div>
</div>

<section class="container section-padding">
    <div class="property-detail-layout">
        <div class="glass-panel" style="padding: 3rem;">
            <h2>Send us a message</h2>
            <?php if (isset($data['success'])): ?>
                <div style="background: #D1FAE5; color: #065F46; padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                    <?= htmlspecialchars($data['success']) ?>
                </div>
            <?php endif; ?>
            <form action="<?= URL_ROOT ?>contact" method="POST" class="contact-form" style="margin-top: 2rem;">
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Full Name</label>
                    <input type="text" name="name" required class="form-input" style="width:100%; border: 1px solid #ccc; padding:0.75rem; border-radius:8px;">
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Email Address</label>
                    <input type="email" name="email" required class="form-input" style="width:100%; border: 1px solid #ccc; padding:0.75rem; border-radius:8px;">
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Phone</label>
                    <input type="text" name="phone" class="form-input" style="width:100%; border: 1px solid #ccc; padding:0.75rem; border-radius:8px;">
                </div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label style="display:block; margin-bottom:0.5rem; font-weight:500;">Message</label>
                    <textarea name="message" required class="form-input" rows="5" style="width:100%; border: 1px solid #ccc; padding:0.75rem; border-radius:8px;"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Message</button>
            </form>
        </div>
        
        <div class="glass-panel" style="padding: 3rem; background: var(--dark); color: white;">
            <h2 style="color: white; margin-bottom: 2rem;">Contact Information</h2>
            <div style="margin-bottom: 1.5rem;">
                <h4 style="color: var(--primary); margin-bottom: 0.5rem;">Address</h4>
                <p><?= nl2br(htmlspecialchars(CONTACT_ADDRESS)) ?></p>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <h4 style="color: var(--primary); margin-bottom: 0.5rem;">Phone</h4>
                <p><?= htmlspecialchars(CONTACT_PHONE) ?></p>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <h4 style="color: var(--primary); margin-bottom: 0.5rem;">Email</h4>
                <p><?= htmlspecialchars(CONTACT_EMAIL) ?></p>
            </div>
        </div>
    </div>
</section>

<?php require APP_ROOT . '/src/Views/layout/footer.php'; ?>
