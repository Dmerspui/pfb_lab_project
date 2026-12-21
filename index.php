<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

$result = $db->query("
    select doctors.*, specialties.specialty_name
    from doctors
    join specialties on doctors.specialty_id = specialties.id
    order by rand()
    limit 3
");
?>

<h1>DocHelp - Doctor Appointment Booking</h1>
<p>Meet some of our doctors!</p>

<?php while ($row = $result->fetch_assoc()): ?>
    <div class="card">
        <h2><?= $row['doctor_name'] ?></h2>
        <p><b>Specialty:</b> <?= $row['specialty_name'] ?></p>
        <p><b>Rating:</b> <?= $row['rating'] ?>/5</p>
        <p><b>Fee:</b> Rp <?= number_format($row['price_rate'], 0, ',', '.') ?></p>
        <p><b>Location:</b> <?= $row['clinic_location'] ?></p>
        <a href="/doctor_profile.php?id=<?= $row['id'] ?>" class="btn btn-primary">View Profile</a>
    </div>
<?php endwhile; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>