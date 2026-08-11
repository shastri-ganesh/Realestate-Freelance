<?php require APP_ROOT . '/src/Views/layout/header.php'; ?>

<div class="page-header">
    <div class="container">
        <h1>Properties for Sale</h1>
        <p>Explore our wide range of premium properties.</p>
    </div>
</div>

<section class="container section-padding listings-layout">
    <aside class="filters-sidebar">
        <div class="filter-glass">
            <h3>Filter Results</h3>
            <form action="<?= URL_ROOT ?>listings" method="GET">
                <div class="filter-group">
                    <label>City</label>
                    <select name="city" class="form-input">
                        <option value="" <?= (!isset($_GET['city']) || $_GET['city'] === '') ? 'selected' : '' ?>>Any Site</option>
                        <option value="West Bypass" <?= (isset($_GET['city']) && $_GET['city'] === 'West Bypass') ? 'selected' : '' ?>>West Bypass</option>
                        <option value="Gannavaram" <?= (isset($_GET['city']) && $_GET['city'] === 'Gannavaram') ? 'selected' : '' ?>>Gannavaram</option>
                        <option value="Kankipadu" <?= (isset($_GET['city']) && $_GET['city'] === 'Kankipadu') ? 'selected' : '' ?>>Kankipadu</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Property Type</label>
                    <select name="type" class="form-input">
                        <option value="">Any</option>
                        <option value="Land" <?= (isset($_GET['type']) && $_GET['type'] == 'Land') ? 'selected' : '' ?>>Land</option>
                        <option value="Open plots" <?= (isset($_GET['type']) && $_GET['type'] == 'Open plots') ? 'selected' : '' ?>>Open plots</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
            </form>
        </div>
    </aside>

    <div class="listings-grid">
        <?php if (empty($data['properties'])): ?>
            <div class="no-results">
                <h3>No properties found matching your criteria.</h3>
                <p>Try adjusting your filters.</p>
            </div>
        <?php else: ?>
            <?php foreach ($data['properties'] as $property): ?>
                <div class="property-card fade-in" onclick="window.location.href='<?= URL_ROOT ?>listings/detail/<?= $property['id'] ?>'" style="cursor: pointer;">
                    <div class="card-img-wrapper">
                        <img src="<?= htmlspecialchars($property['image_url']) ?>" alt="<?= htmlspecialchars($property['title']) ?>" class="card-img">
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
        <?php endif; ?>
    </div>
</section>

<?php require APP_ROOT . '/src/Views/layout/footer.php'; ?>
