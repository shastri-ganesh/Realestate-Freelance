<?php require APP_ROOT . '/src/Views/layout/header.php'; ?>

<?php 
$banner = isset($data['bannerUrl']) && !empty($data['bannerUrl']) ? $data['bannerUrl'] : 'https://images.unsplash.com/photo-1629813271701-a67b4382875b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2075&q=80';
?>
<section class="hero" style="background: url('<?= htmlspecialchars($banner) ?>') center/cover no-repeat;">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <h1 class="animate-fade-up">Find Your Dream Property</h1>
        <p class="animate-fade-up delay-1">Discover premium plots, villas, and apartments.</p>
        
        <div class="search-glass animate-fade-up delay-2">
            <form action="<?= URL_ROOT ?>listings" method="GET" class="search-form">
                <div class="input-group">
                    <label>Location</label>
                    <select name="city" class="form-input">
                        <option value="">Any Site</option>
                        <option value="West Bypass">West Bypass</option>
                        <option value="Gannavaram">Gannavaram</option>
                        <option value="Kankipadu">Kankipadu</option>
                    </select>
                </div>
                <div class="divider"></div>
                <div class="input-group">
                    <label>Property Type</label>
                    <select name="type" class="form-input">
                        <option value="">Any Type</option>
                        <option value="Land">Land</option>
                        <option value="Open plots">Open plots</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary search-btn">
                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    Search
                </button>
            </form>
        </div>
    </div>
</section>

<section class="featured-properties container section-padding">
    <div class="section-header">
        <h2>Featured Projects</h2>
        <a href="<?= URL_ROOT ?>listings" class="view-all">View All</a>
    </div>

    <div class="property-grid">
        <?php foreach ($data['featured'] as $property): ?>
            <div class="property-card" onclick="window.location.href='<?= URL_ROOT ?>listings/detail/<?= $property['id'] ?>'" style="cursor: pointer;">
                <div class="card-img-wrapper">
                    <img src="<?= htmlspecialchars($property['display_image_url'] ?? $property['image_url'] ?? 'https://images.unsplash.com/photo-1629813271701-a67b4382875b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2075&q=80') ?>" alt="<?= htmlspecialchars($property['title']) ?>" class="card-img">
                    <div style="position: absolute; top: 1rem; left: 1rem; display: flex; gap: 0.5rem;">
                        <span class="badge"><?= htmlspecialchars($property['status']) ?></span>
                        <?php if (isset($property['tag']) && $property['tag'] !== 'None'): ?>
                            <span class="badge" style="background: <?= $property['tag'] == 'Sold Out' ? '#EF4444' : '#F59E0B' ?>;">
                                <?= htmlspecialchars($property['tag']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-content">
                    <h3 class="card-title"><?= htmlspecialchars($property['title']) ?></h3>
                    <p class="card-location">
                        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <?= htmlspecialchars($property['city']) ?>, <?= htmlspecialchars($property['state']) ?>
                    </p>
                    <div class="card-features">
                        <?php if ($property['type'] === 'Land' || in_array($property['type'], ['Open plots', 'Open Plots'], true)): ?>
                            <span><?= htmlspecialchars($property['area_sqft']) ?> Sq.Yds/Sq.Ft</span>
                            <span class="negotiable-label">Negotiable</span>
                        <?php else: ?>
                            <span><?= htmlspecialchars($property['bedrooms']) ?> Beds</span>
                            <span><?= htmlspecialchars($property['bathrooms']) ?> Baths</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <a href="<?= URL_ROOT ?>listings/detail/<?= $property['id'] ?>" class="btn btn-outline">Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require APP_ROOT . '/src/Views/layout/footer.php'; ?>
