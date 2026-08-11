<?php ob_start(); ?>

<div class="admin-panel-card">
    <div class="d-flex justify-between align-center" style="margin-bottom: 2rem; gap: 1rem; flex-wrap: wrap;">
        <h3>Contact Messages</h3>
    </div>

    <?php if (empty($data['messages'])): ?>
        <div class="glass-panel" style="padding: 2rem; background: white; text-align: center;">
            <p style="color: var(--text-muted);">No messages found.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="admin-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Contact Info</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['messages'] as $msg): ?>
                <tr>
                    <td data-label="Date" style="white-space: nowrap;"><?= date('M d, Y', strtotime($msg['created_at'])) ?></td>
                    <td data-label="Name"><strong><?= htmlspecialchars($msg['name']) ?></strong></td>
                    <td data-label="Contact Info">
                        <div><?= htmlspecialchars($msg['email']) ?></div>
                        <?php if(!empty($msg['phone'])): ?>
                            <div style="font-size: 0.875rem; color: var(--text-muted);"><?= htmlspecialchars($msg['phone']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td data-label="Message" class="message-text" style="line-height: 1.6;">
                        <?= nl2br(htmlspecialchars($msg['message'])) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php 
$content = ob_get_clean();
require 'layout.php'; 
?>
