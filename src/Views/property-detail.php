<?php require APP_ROOT . '/src/Views/layout/header.php'; ?>
<?php $property = $data['property']; ?>

<div class="container section-padding pt-100">
    <div class="property-detail-layout">
        
        <div class="property-main">
            <div class="property-gallery">
                <img src="<?= htmlspecialchars($property['image_url']) ?>" alt="<?= htmlspecialchars($property['title']) ?>" class="main-image">
            </div>

            <div class="property-info-card glass-panel">
                <div class="d-flex justify-between align-center">
                    <h1><?= htmlspecialchars($property['title']) ?></h1>
                    <p class="text-primary" style="font-size: 1.25rem; font-weight: 600; margin: 0;">₹<?= number_format($property['price']) ?></p>
                </div>
                
                <div class="property-meta-row" style="margin-top: 0.5rem; margin-bottom: 1rem;">
                    <p class="location-text" style="font-size: 1rem; color: var(--text-muted); margin: 0;">
                        Sqft <?= htmlspecialchars($property['area_sqft']) ?>
                    </p>
                    <span class="negotiable-label detail-negotiable">Negotiable</span>
                </div>
                <p class="location-text">
                    <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <?= htmlspecialchars($property['city']) ?>, <?= htmlspecialchars($property['state']) ?>
                </p>

                <div class="specs-grid">
                    <div class="spec-item">
                        <span class="spec-label">Type</span>
                        <span class="spec-value"><?= htmlspecialchars($property['type']) ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Status</span>
                        <span class="spec-value"><?= htmlspecialchars($property['status']) ?></span>
                    </div>
                    <div class="spec-item">
                        <span class="spec-label">Area</span>
                        <span class="spec-value"><?= htmlspecialchars($property['area_sqft']) ?> Units</span>
                    </div>
                </div>

                <div class="property-description">
                    <h3>Description</h3>
                    <p><?= nl2br(htmlspecialchars($property['description'])) ?></p>
                </div>

                <?php if (!empty($data['files'])): ?>
                <div class="brochure-section">
                    <h3>Documents & Files</h3>
                    <div style="display: flex; flex-direction: column; gap: 1rem; margin-top: 1rem;">
                        <?php foreach ($data['files'] as $file): ?>
                        <div class="doc-card" style="margin-top: 0;">
                            <?php if ($file['file_type'] == 'Image'): ?>
                                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                            <?php else: ?>
                                <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                            <?php endif; ?>
                            <div class="doc-info">
                                <h4><?= htmlspecialchars($file['file_name']) ?></h4>
                                <p><?= htmlspecialchars($file['file_type']) ?></p>
                            </div>
                            <a href="<?= URL_ROOT . ltrim($file['file_url'], '/') ?>" target="_blank" class="btn btn-outline-primary">View</a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php elseif (!empty($property['document_url'])): ?>
                <div class="brochure-section">
                    <h3>Documents & Plans</h3>
                    <div class="doc-card">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <div class="doc-info">
                            <h4>Project Layout/Brochure</h4>
                            <p>Download the official PDF</p>
                        </div>
                        <a href="<?= URL_ROOT . ltrim($property['document_url'], '/') ?>" download class="btn btn-outline-primary">Download PDF</a>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($property['map_url'])): ?>
                <div class="brochure-section" style="border-top: none; padding-top: 1rem; margin-top: 0;">
                    <h3>Location</h3>
                    <div class="doc-card">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <div class="doc-info">
                            <h4>View on Map</h4>
                            <p>Explore the property location on Google Maps</p>
                        </div>
                        <a href="<?= htmlspecialchars($property['map_url']) ?>" target="_blank" class="btn btn-primary">Open Maps</a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <aside class="property-sidebar">
            <div class="agent-card glass-panel sticky-sidebar">
                <h3>Interested in this property?</h3>
                <p>Contact our agent for more details or to schedule a site visit.</p>
                
                <form class="contact-form">
                    <div class="form-group">
                        <input type="text" placeholder="Your Name" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <input type="email" placeholder="Email Address" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" placeholder="Phone Number" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <textarea placeholder="I'm interested in this property..." class="form-input" rows="4"></textarea>
                    </div>
                    <button type="button" class="btn btn-primary w-100">Request Info</button>
                </form>
            </div>
        </aside>

    </div>
</div>

<?php require APP_ROOT . '/src/Views/layout/footer.php'; ?>
