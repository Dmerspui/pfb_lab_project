<?php
$db = new mysqli("localhost", "root", "", "dochelp");

// Users
$passAdmin = password_hash("admin123", PASSWORD_DEFAULT);
$passMember = password_hash("member123", PASSWORD_DEFAULT);

$db->query("insert into users(name, email, password, role, phone_number) values ('admin', 'admin@dochelp.com', '$passAdmin', 'admin', '081234567890')");
$db->query("insert into users(name, email, password, role, phone_number) values ('devon', 'devon@gmail.com', '$passMember', 'member', '081234567891')");

// Specialties
$db->query("insert into specialties(specialty_name) values ('Dental')");
$db->query("insert into specialties(specialty_name) values ('General')");
$db->query("insert into specialties(specialty_name) values ('Pediatrics')");

// Doctors
$db->query("insert into doctors(doctor_name, specialty_id, bio, price_rate, rating, clinic_location) values ('Theola', (select id from specialties where specialty_name = 'Dental'), 'I can fix teeth!', 100000, 4.5, 'Sunib')");
$db->query("insert into doctors(doctor_name, specialty_id, bio, price_rate, rating, clinic_location) values ('Alex', (select id from specialties where specialty_name = 'General'), 'I can take care of anything!', 50000, 5.0, 'Tangerang')");
$db->query("insert into doctors(doctor_name, specialty_id, bio, price_rate, rating, clinic_location) values ('Howard', (select id from specialties where specialty_name = 'Pediatrics'), 'Kids are my priority.', 150000, 4.0, 'Batam')");

// Schedules: Senin - Jumat, 09:00 - 17:00
$result = $db->query("select * from doctors");
while ($row = $result->fetch_assoc()) {
    $doctor_id = $row['id'];

    $db->query("insert into schedules(doctor_id, day_of_week, start_time, end_time) values ($doctor_id, 'Monday', '09:00:00', '17:00:00')");
    $db->query("insert into schedules(doctor_id, day_of_week, start_time, end_time) values ($doctor_id, 'Tuesday', '09:00:00', '17:00:00')");
    $db->query("insert into schedules(doctor_id, day_of_week, start_time, end_time) values ($doctor_id, 'Wednesday', '09:00:00', '17:00:00')");
    $db->query("insert into schedules(doctor_id, day_of_week, start_time, end_time) values ($doctor_id, 'Thursday', '09:00:00', '17:00:00')");
    $db->query("insert into schedules(doctor_id, day_of_week, start_time, end_time) values ($doctor_id, 'Friday', '09:00:00', '17:00:00')");
}

echo "Seed selesai.<br>";
echo "Admin: admin@dochelp.com / admin123<br>";
echo "Member: devon@gmail.com / member123";