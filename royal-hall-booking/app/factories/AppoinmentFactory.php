<?php
// app/factories/AppointmentFactory.php

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../helpers/DateHelper.php';

class AppointmentFactory
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /**
     * Membuat 1 data appointment secara acak
     */
    public function create()
    {
        $patientNames = ['Ahmad', 'Bima', 'Clara', 'Doni', 'Elisa', 'Fina', 'Gilang'];
        $purpose = ['Konsultasi', 'Check-up', 'Operasi Ringan', 'Kontrol Obat'];

        $name = $patientNames[array_rand($patientNames)];
        $appointmentDate = DateHelper::toMysql(date('Y-m-d H:i:s', strtotime('+' . rand(1, 14) . ' days')));
        $doctorId = rand(1, 10); // pastikan ada dokter di tabel doctors
        $status = rand(0, 1) ? 'scheduled' : 'completed';

        $stmt = $this->pdo->prepare("INSERT INTO appointments (patient_name, doctor_id, appointment_date, purpose, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $doctorId, $appointmentDate, $purpose[array_rand($purpose)], $status]);

        return [
            'patient_name' => $name,
            'doctor_id' => $doctorId,
            'appointment_date' => $appointmentDate,
            'status' => $status
        ];
    }

    /**
     * Membuat banyak data appointment sekaligus
     */
    public function createMany($count = 10)
    {
        $data = [];
        for ($i = 0; $i < $count; $i++) {
            $data[] = $this->create();
        }
        return $data;
    }
}
