<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: /login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

$error = '';

// Update status
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    if (!in_array($status, ['waiting', 'completed', 'canceled'])) {
        $error = 'Status tidak valid.';
    } else {
        $db->query("update appointments set status = '$status' where id = $id");
        header("Location: /admin/manage_appointments.php");
        exit;
    }
}

// Delete appointment
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $db->query("delete from appointments where id = $delete_id");
    header("Location: /admin/manage_appointments.php");
    exit;
}

$result = $db->query("
    select appointments.*, users.name as patient_name, doctors.doctor_name
    from appointments
    join users on appointments.user_id = users.id
    join doctors on appointments.doctor_id = doctors.id
    order by appointments.id asc
");

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Admin - Appointment List</h1>

<?php if ($error != ''): ?>
    <div class="card">
        <p style="color: red;"><?= $error ?></p>
    </div>
<?php endif; ?>

<div class="card">
    <table>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Doctor</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['patient_name'] ?></td>
                <td><?= $row['doctor_name'] ?></td>
                <td><?= $row['appointment_date'] ?></td>
                <td><?= substr($row['time_slot'], 0, 5) ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <form action="" method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <select name="status" style="width: auto;">
                            <option value="waiting" <?= ($row['status'] == 'waiting') ? 'selected' : '' ?>>Waiting</option>
                            <option value="completed" <?= ($row['status'] == 'completed') ? 'selected' : '' ?>>Completed</option>
                            <option value="canceled" <?= ($row['status'] == 'canceled') ? 'selected' : '' ?>>Canceled</option>
                        </select>
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                    </form>
                    <a href="/admin/manage_appointments.php?delete_id=<?= $row['id'] ?>" class="btn btn-danger">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>