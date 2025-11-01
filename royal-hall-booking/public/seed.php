<?php
require_once __DIR__ . '/app/factories/DoctorFactory.php';
require_once __DIR__ . '/app/factories/AppointmentFactory.php';

$doctorFactory = new DoctorFactory();
$appointmentFactory = new AppointmentFactory();

// Buat 5 dokter dan 10 appointment
$doctorFactory->createMany(5);
$appointmentFactory->createMany(10);

echo "✅ Data dummy berhasil dibuat!";
