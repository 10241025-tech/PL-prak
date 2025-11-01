<?php require_once __DIR__ . '/../../app/helpers/Csrf.php'; ?>

<div class="bookings-page">
    <div class="page-header">
        <h2>Royal Archives</h2>
        <p>View and manage archived chamber reservations</p>
    </div>

    <?php if (empty($trashedBookings)): ?>
        <div class="empty-state">
            <div class="empty-icon">📜</div>
            <p>The Royal Archives are empty</p>
            <a href="?c=booking&a=index" class="btn btn-royal">Return to Bookings</a>
        </div>
    <?php else: ?>
        <form method="POST" action="?c=booking&a=restoreBulk" id="bulkForm">
            <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">

            <div class="bookings-table royal-card">
                <table class="royal-table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAll"></th>
                            <th>Chamber</th>
                            <th>Date & Time</th>
                            <th>Purpose</th>
                            <th>Auto-Delete In</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trashedBookings as $booking): ?>
                        <tr>
                            <td><input type="checkbox" name="ids[]" value="<?= $booking['id'] ?>"></td>
                            <td><strong><?= htmlspecialchars($booking['room_name']) ?></strong></td>
                            <td>
                                <div>📅 <?= date('M j, Y', strtotime($booking['booking_date'])) ?></div>
                                <div>🕐 <?= date('g:i A', strtotime($booking['start_time'])) ?> - <?= date('g:i A', strtotime($booking['end_time'])) ?></div>
                            </td>
                            <td><?= htmlspecialchars($booking['purpose']) ?></td>
                            <td>
                                <?php
                                    $deletedAt = new DateTime($booking['deleted_at']);
                                    $now = new DateTime();
                                    $diff = $now->diff($deletedAt)->days;
                                    $daysLeft = max(0, 30 - $diff);
                                    echo $daysLeft . ' days';
                                ?>
                            </td>
                            <td>
                                <div class="action-buttons-small">
                                    <form action="?c=booking&a=restore" method="POST" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
                                        <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                                        <button type="submit" class="btn btn-small btn-success">Restore</button>
                                    </form>

                                    <form action="?c=booking&a=destroy" method="POST" class="inline-form"
                                          onsubmit="return confirm('Are you absolutely certain? This action cannot be undone!');">
                                        <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
                                        <input type="hidden" name="id" value="<?= $booking['id'] ?>">
                                        <button type="submit" class="btn btn-small btn-danger">Delete Permanently</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="bulk-actions">
                <button type="submit" formaction="?c=booking&a=restoreBulk" class="btn btn-small btn-success">
                    Restore Selected
                </button>
                <button type="submit" formaction="?c=booking&a=forceDeleteBulk" class="btn btn-small btn-danger"
                    onclick="return confirm('Delete selected bookings permanently? This cannot be undone!');">
                    Delete Selected
                </button>
                <a href="?c=booking&a=index" class="btn btn-small btn-royal">Return to Bookings</a>
            </div>
        </form>

        <script>
        document.getElementById('checkAll').addEventListener('change', function() {
            const boxes = document.querySelectorAll('input[name="ids[]"]');
            boxes.forEach(cb => cb.checked = this.checked);
        });
        </script>
    <?php endif; ?>
</div>
