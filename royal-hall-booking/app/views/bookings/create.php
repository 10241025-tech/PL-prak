<?php require_once __DIR__ . '/../../app/helpers/Csrf.php'; ?>

<div class="bookings-page">
    <div class="page-header">
        <h2>New Royal Booking</h2>
        <p>Reserve a chamber for your noble purpose</p>
    </div>

    <form action="?c=booking&a=store" method="POST" class="royal-card">
        <input type="hidden" name="csrf_token" value="<?= Csrf::getToken() ?>">

        <div class="form-group">
            <label>Purpose</label>
            <input type="text" name="purpose" placeholder="Describe your purpose" required>
        </div>

        <div class="form-group">
            <label>Booking Date</label>
            <input type="date" name="booking_date" required>
        </div>

        <div class="form-group">
            <label>Start Time</label>
            <input type="time" name="start_time" required>
        </div>

        <div class="form-group">
            <label>End Time</label>
            <input type="time" name="end_time" required>
        </div>

        <div class="form-group">
            <label>Chamber (Room ID)</label>
            <input type="number" name="room_id" min="1" required>
        </div>

        <button type="submit" class="btn btn-royal">Create Booking</button>
        <a href="?c=booking&a=index" class="btn btn-secondary">Cancel</a>
    </form>
</div>
