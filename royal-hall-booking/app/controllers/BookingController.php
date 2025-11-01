<?php
// app/controllers/BookingController.php

require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Validator.php';

class BookingController extends Controller
{
    private Booking $bookingModel;

    public function __construct($pdo)
    {
        parent::__construct($pdo);
        $this->bookingModel = new Booking($pdo);
    }

    public function index()
    {
        $bookings = $this->bookingModel->getAll();
        $this->render('bookings/index', ['bookings' => $bookings]);
    }

    public function create()
    {
        $this->render('bookings/create');
    }

    public function store()
    {
        $data = [
            'purpose' => trim($_POST['purpose'] ?? ''),
            'booking_date' => trim($_POST['booking_date'] ?? ''),
            'start_time' => trim($_POST['start_time'] ?? ''),
            'end_time' => trim($_POST['end_time'] ?? ''),
            'room_id' => intval($_POST['room_id'] ?? 0),
        ];

        // ====== Validasi dengan Builder Pattern ======
        $validator = (new Validator($data))
            ->field('purpose', $data['purpose'])->required()
            ->field('booking_date', $data['booking_date'])->required()->dateFormat('Y-m-d')
            ->field('start_time', $data['start_time'])->required()->dateFormat('H:i')
            ->field('end_time', $data['end_time'])->required()->dateFormat('H:i')
            ->field('room_id', $data['room_id'])->required()->numeric()->between(1, 9999);

        // Cek format jam & durasi
        $start = DateTime::createFromFormat('H:i', $data['start_time']);
        $end = DateTime::createFromFormat('H:i', $data['end_time']);
        if ($start && $end && $end <= $start) {
            $validator->field('end_time', $data['end_time'])
                      ->required("Waktu selesai harus lebih besar dari waktu mulai.");
        }

        if ($validator->fails()) {
            foreach ($validator->errors() as $errors) {
                foreach ($errors as $error) {
                    $this->flash('error', $error);
                }
            }
            $this->redirect('?c=booking&a=create');
            return;
        }

        // ====== Simpan data ======
        $result = $this->bookingModel->create($data);

        if ($result) {
            $this->flash('success', 'Booking berhasil dibuat.');
            $this->redirect('?c=booking&a=index');
        } else {
            $this->flash('error', 'Terjadi kesalahan saat menyimpan booking.');
            $this->redirect('?c=booking&a=create');
        }
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->redirect('?c=booking&a=index');
            return;
        }

        $booking = $this->bookingModel->getById($id);
        $this->render('bookings/edit', ['booking' => $booking]);
    }

    public function update()
    {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            $this->redirect('?c=booking&a=index');
            return;
        }

        $data = [
            'purpose' => trim($_POST['purpose'] ?? ''),
            'booking_date' => trim($_POST['booking_date'] ?? ''),
            'start_time' => trim($_POST['start_time'] ?? ''),
            'end_time' => trim($_POST['end_time'] ?? ''),
            'room_id' => intval($_POST['room_id'] ?? 0),
        ];

        // ====== Validasi dengan Builder Pattern ======
        $validator = (new Validator($data))
            ->field('purpose', $data['purpose'])->required()
            ->field('booking_date', $data['booking_date'])->required()->dateFormat('Y-m-d')
            ->field('start_time', $data['start_time'])->required()->dateFormat('H:i')
            ->field('end_time', $data['end_time'])->required()->dateFormat('H:i')
            ->field('room_id', $data['room_id'])->required()->numeric()->between(1, 9999);

        // Validasi waktu logis
        $start = DateTime::createFromFormat('H:i', $data['start_time']);
        $end = DateTime::createFromFormat('H:i', $data['end_time']);
        if ($start && $end && $end <= $start) {
            $validator->field('end_time', $data['end_time'])
                      ->required("Waktu selesai harus lebih besar dari waktu mulai.");
        }

        if ($validator->fails()) {
            foreach ($validator->errors() as $errors) {
                foreach ($errors as $error) {
                    $this->flash('error', $error);
                }
            }
            $this->redirect('?c=booking&a=edit&id=' . $id);
            return;
        }

        // ====== Update data ======
        $result = $this->bookingModel->update($id, $data);

        if ($result) {
            $this->flash('success', 'Booking berhasil diperbarui.');
            $this->redirect('?c=booking&a=index');
        } else {
            $this->flash('error', 'Terjadi kesalahan saat memperbarui booking.');
            $this->redirect('?c=booking&a=edit&id=' . $id);
        }
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id && $this->bookingModel->softDelete($id)) {
            $this->flash('success', 'Booking dipindahkan ke Recycle Bin.');
        } else {
            $this->flash('error', 'Gagal menghapus booking.');
        }
        $this->redirect('?c=booking&a=index');
    }

    public function trash()
    {
        $trashed = $this->bookingModel->getTrashed();
        $this->render('bookings/trash', ['bookings' => $trashed]);
    }

    public function restore()
    {
        $id = $_GET['id'] ?? null;
        if ($id && $this->bookingModel->restore($id)) {
            $this->flash('success', 'Booking berhasil dikembalikan.');
        } else {
            $this->flash('error', 'Gagal mengembalikan booking.');
        }
        $this->redirect('?c=booking&a=trash');
    }

    public function destroy()
    {
        $id = $_GET['id'] ?? null;
        if ($id && $this->bookingModel->forceDelete($id)) {
            $this->flash('success', 'Booking berhasil dihapus permanen.');
        } else {
            $this->flash('error', 'Gagal menghapus booking.');
        }
        $this->redirect('?c=booking&a=trash');
    }
}

    /** ✅ Restore beberapa data sekaligus */
    public function restoreBulk()
    {
        if (!isset($_POST['ids']) || empty($_POST['ids'])) {
            $this->flash('error', 'Tidak ada data yang dipilih.');
            $this->redirect('?c=booking&a=trash');
            return;
        }

        $ids = array_map('intval', $_POST['ids']);
        if ($this->bookingModel->restoreBulk($ids)) {
            $this->flash('success', 'Data berhasil dikembalikan.');
        } else {
            $this->flash('error', 'Gagal mengembalikan data.');
        }
        $this->redirect('?c=booking&a=trash');
    }

    /** ✅ Hapus permanen beberapa data sekaligus */
    public function forceDeleteBulk()
    {
        if (!isset($_POST['ids']) || empty($_POST['ids'])) {
            $this->flash('error', 'Tidak ada data yang dipilih.');
            $this->redirect('?c=booking&a=trash');
            return;
        }

        $ids = array_map('intval', $_POST['ids']);
        if ($this->bookingModel->forceDeleteBulk($ids)) {
            $this->flash('success', 'Data berhasil dihapus permanen.');
        } else {
            $this->flash('error', 'Gagal menghapus data.');
        }
        $this->redirect('?c=booking&a=trash');
    }
