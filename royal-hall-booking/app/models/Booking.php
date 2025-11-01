<?php
// app/models/Booking.php

require_once __DIR__ . '/Database.php';

class Booking
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM bookings WHERE deleted_at IS NULL ORDER BY booking_date DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO bookings (purpose, booking_date, start_time, end_time, room_id)
            VALUES (:purpose, :booking_date, :start_time, :end_time, :room_id)
        ");
        return $stmt->execute($data);
    }

    public function update($id, $data)
    {
        $data['id'] = $id;
        $stmt = $this->pdo->prepare("
            UPDATE bookings 
            SET purpose = :purpose, booking_date = :booking_date, start_time = :start_time, end_time = :end_time, room_id = :room_id 
            WHERE id = :id
        ");
        return $stmt->execute($data);
    }

    /** Soft delete (pindahkan ke Recycle Bin) */
    public function softDelete($id)
    {
        $stmt = $this->pdo->prepare("UPDATE bookings SET deleted_at = NOW() WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** Ambil semua data yang dihapus (Recycle Bin) */
    public function getTrashed()
    {
        $stmt = $this->pdo->query("SELECT * FROM bookings WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Restore data */
    public function restore($id)
    {
        $stmt = $this->pdo->prepare("UPDATE bookings SET deleted_at = NULL WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** Hapus permanen */
    public function forceDelete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM bookings WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** ✅ NEW FEATURE: Restore banyak sekaligus */
    public function restoreBulk(array $ids)
    {
        if (empty($ids)) return false;
        $in = str_repeat('?,', count($ids) - 1) . '?';
        $stmt = $this->pdo->prepare("UPDATE bookings SET deleted_at = NULL WHERE id IN ($in)");
        return $stmt->execute($ids);
    }

    /** ✅ NEW FEATURE: Hapus permanen banyak sekaligus */
    public function forceDeleteBulk(array $ids)
    {
        if (empty($ids)) return false;
        $in = str_repeat('?,', count($ids) - 1) . '?';
        $stmt = $this->pdo->prepare("DELETE FROM bookings WHERE id IN ($in)");
        return $stmt->execute($ids);
    }

    /** ✅ NEW FEATURE: Auto-delete data lebih dari 30 hari di Recycle Bin */
    public function autoDeleteOld($days = 30)
    {
        $stmt = $this->pdo->prepare("DELETE FROM bookings WHERE deleted_at IS NOT NULL AND deleted_at < (NOW() - INTERVAL ? DAY)");
        return $stmt->execute([$days]);
    }
}
