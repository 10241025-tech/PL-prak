<?php require_once __DIR__ . '/../../app/helpers/Csrf.php'; ?>

<div class="bookings-page">
    <div class="page-header">
        <h2>Edit Booking</h2>
        <p>Update your reservation details</p>
    </div>

    <form action="?c=booking&a=update" method="POST" class="royal-card">
        <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">
        <input type="hidden" name="id" value="<?= $booking['id'] ?>">

        <div class="form-group">
            <label>Purpose</label>
            <input type="text" name="purpose" value="<?= htmlspecialchars($booking['purpose']) ?>" required>
        </div>

        <div class="form-group">
            <label>Booking Date</label>
            <input type="date" name="booking_date" value="<?= $booking['booking_date'] ?>" required>
        </div>

        <div class="form-group">
            <label>Start Time</label>
            <input type="time" name="start_time" value="<?= $booking['start_time'] ?>" required>
        </div>

        <div class="form-group">
            <label>End Time</label>
            <input type="time" name="end_time" value="<?= $booking['end_time'] ?>" required>
        </div>

        <div class="form-group">
            <label>Chamber (Room ID)</label>
            <input type="number" name="room_id" value="<?= $booking['room_id'] ?>" min="1" required>
        </div>

        <button type="submit" class="btn btn-royal">Update Booking</button>
        <a href="?c=booking&a=index" class="btn btn-secondary">Cancel</a>
    </form>
</div>
