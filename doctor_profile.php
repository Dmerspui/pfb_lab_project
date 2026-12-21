<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

$id = $_GET['id'] ?? '';

$result = $db->query("
    select doctors.*, specialties.specialty_name
    from doctors
    join specialties on doctors.specialty_id = specialties.id
    where doctors.id = $id
");

if ($result->num_rows == 0) {
    echo "<h1>Doctor not found</h1>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$row = $result->fetch_assoc();

$schedules = $db->query("select * from schedules where doctor_id = $id");
?>

<h1>Doctor Profile</h1>

<div class="card">
    <h2><?= $row['doctor_name'] ?></h2>
    <p><b>Specialty:</b> <?= $row['specialty_name'] ?></p>
    <p><b>Rating:</b> <?= $row['rating'] ?>/5</p>
    <p><b>Fee:</b> Rp <?= number_format($row['price_rate'], 0, ',', '.') ?></p>
    <p><b>Clinic Location:</b> <?= $row['clinic_location'] ?></p>
    <p><b>Experience/Bio:</b><br><?= $row['bio'] ?></p>

    <h3>Practice Schedule</h3>
    <table>
        <tr>
            <th>Day</th>
            <th>Start Time</th>
            <th>End Time</th>
        </tr>
        <?php while ($s = $schedules->fetch_assoc()): ?>
            <tr>
                <td><?= $s['day_of_week'] ?></td>
                <td><?= $s['start_time'] ?></td>
                <td><?= $s['end_time'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php if ($role == 'member'): ?>
    <a href="/booking.php?id=<?= $row['id'] ?>" class="btn btn-primary">Book Appointment</a>
<?php else: ?>
    <a href="/login.php" class="btn btn-primary">Book Appointment</a>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>