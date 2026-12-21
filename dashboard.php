<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'member') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

$result = $db->query("
    select appointments.*, doctors.doctor_name, payments.status as payment_status
    from appointments
    join doctors on appointments.doctor_id = doctors.id
    left join payments on payments.appointment_id = appointments.id
    where appointments.user_id = $user_id
    order by appointments.id desc
");

require_once __DIR__ . '/includes/header.php';
?>

<h1>Patient Dashboard</h1>

<div class="card">
    <table>
        <tr>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Consultation Status</th>
            <th>Payment Status</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['doctor_name'] ?></td>
                <td><?= $row['appointment_date'] ?></td>
                <td><?= substr($row['time_slot'], 0, 5) ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <?php if (empty($row['payment_status'])): ?>
                        Not Paid
                    <?php else: ?>
                        <?= $row['payment_status'] ?>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/payment.php?id=<?= $row['id'] ?>" class="btn btn-outline">Pay / Update Proof</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>