<?php ob_start(); ?>

<div class="stats-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="glass-panel" style="padding: 1.5rem; background: white;">
        <h3 style="color: var(--text-muted); font-size: 1rem;">Total Properties</h3>
        <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);"><?= number_format($data['propertyCount']) ?></div>
    </div>
    <div class="glass-panel" style="padding: 1.5rem; background: white;">
        <h3 style="color: var(--text-muted); font-size: 1rem;">Total Agents</h3>
        <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);"><?= number_format($data['agentCount']) ?></div>
    </div>
    <div class="glass-panel" style="padding: 1.5rem; background: white;">
        <h3 style="color: var(--text-muted); font-size: 1rem;">Page Views</h3>
        <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);"><?= number_format($data['pageViews']) ?></div>
    </div>
</div>

<div class="glass-panel" style="padding: 2rem; background: white;">
    <h3>Welcome to RR Acres Admin Panel</h3>
    <p style="color: var(--text-muted); margin-top: 1rem;">From here, you can manage your property listings, agents, and website stats.</p>
</div>

<?php 
$content = ob_get_clean();
require 'layout.php'; 
?>
