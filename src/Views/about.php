<?php require APP_ROOT . '/src/Views/layout/header.php'; ?>

<div class="page-header" style="padding-top: 100px;">
    <div class="container">
        <h1>About Us</h1>
        <p>Your trusted partner in finding the perfect property.</p>
    </div>
</div>

<!-- Flex Stats Section -->
<section class="container section-padding">
    <div class="stats-banner glass-panel" style="display: flex; justify-content: space-around; padding: 3rem; background: var(--primary); color: white; text-align: center; border-radius: var(--radius-xl);">
        <div>
            <h2 style="font-size: 3rem; color: white; margin-bottom: 0.5rem;"><?= htmlspecialchars($data['stats']['stat_deliveries'] ?? '500+') ?></h2>
            <p style="font-size: 1.125rem; font-weight: 500;">Successful Deliveries</p>
        </div>
        <div>
            <h2 style="font-size: 3rem; color: white; margin-bottom: 0.5rem;"><?= htmlspecialchars($data['stats']['stat_customers'] ?? '1200+') ?></h2>
            <p style="font-size: 1.125rem; font-weight: 500;">Happy Customers</p>
        </div>
        <div>
            <h2 style="font-size: 3rem; color: white; margin-bottom: 0.5rem;"><?= htmlspecialchars($data['stats']['stat_awards'] ?? '15+') ?></h2>
            <p style="font-size: 1.125rem; font-weight: 500;">Industry Awards</p>
        </div>
    </div>
</section>

<!-- Agents Section -->
<section class="container section-padding" style="padding-top: 0;">
    <div class="section-header text-center" style="text-align: center; margin-bottom: 3rem;">
        <h2>Meet Our Agents</h2>
        <p style="color: var(--text-muted); font-size: 1.125rem; max-width: 600px; margin: 1rem auto 0;">Our experienced team is dedicated to providing you with the best real estate advice and service.</p>
    </div>
    <div class="property-grid">
        <?php foreach ($data['agents'] as $agent): ?>
            <div class="property-card" style="text-align: center; padding-bottom: 2rem;">
                <div class="card-img-wrapper" style="height: 300px;">
                    <img src="<?= htmlspecialchars($agent['image_url']) ?>" alt="<?= htmlspecialchars($agent['name']) ?>" class="card-img">
                </div>
                <div style="padding: 1.5rem;">
                    <h3 style="margin-bottom: 0.5rem;"><?= htmlspecialchars($agent['name']) ?></h3>
                    <p style="color: var(--primary); font-weight: 600; margin-bottom: 1rem;"><?= htmlspecialchars($agent['role']) ?></p>
                    <p style="color: var(--text-muted); font-size: 0.875rem;"><?= htmlspecialchars($agent['phone']) ?></p>
                    <p style="color: var(--text-muted); font-size: 0.875rem;"><?= htmlspecialchars($agent['email']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require APP_ROOT . '/src/Views/layout/footer.php'; ?>
