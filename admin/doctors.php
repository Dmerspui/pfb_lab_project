<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: /login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

$result = $db->query("
    select doctors.*, specialties.specialty_name
    from doctors
    join specialties on doctors.specialty_id = specialties.id
");

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Admin - Doctor Listing</h1>

<div class="card">
    <table>
        <tr>
            <th>ID</th>
            <th>Doctor Name</th>
            <th>Specialty</th>
            <th>Fee</th>
            <th>Rating</th>
            <th>Location</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['doctor_name'] ?></td>
                <td><?= $row['specialty_name'] ?></td>
                <td>Rp <?= number_format($row['price_rate'], 0, ',', '.') ?></td>
                <td><?= $row['rating'] ?></td>
                <td><?= $row['clinic_location'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>