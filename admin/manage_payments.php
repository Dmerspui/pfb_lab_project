<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: /login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

$error = '';

// Update status payment
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    if (!in_array($status, ['pending', 'paid', 'rejected'])) {
        $error = 'Status tidak valid.';
    } else {
        $db->query("update payments set status = '$status' where id = $id");
        header("Location: /admin/manage_payments.php");
        exit;
    }
}

// Delete payment
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $db->query("delete from payments where id = $delete_id");
    header("Location: /admin/manage_payments.php");
    exit;
}

$result = $db->query("
    select payments.*, users.name as patient_name, doctors.doctor_name
    from payments
    join appointments on payments.appointment_id = appointments.id
    join users on appointments.user_id = users.id
    join doctors on appointments.doctor_id = doctors.id
    order by payments.id asc
");

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Admin - Manage Payments</h1>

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
            <th>Amount</th>
            <th>Proof</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['patient_name'] ?></td>
                <td><?= $row['doctor_name'] ?></td>
                <td>Rp <?= number_format($row['amount'], 0, ',', '.') ?></td>
                <td>
                    <?php if (!empty($row['proof_image'])): ?>
                        <a href="/uploads/<?= $row['proof_image'] ?>" target="_blank">View Proof</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?= $row['status'] ?></td>
                <td>
                    <form action="" method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <select name="status" style="width: auto;">
                            <option value="pending" <?= ($row['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="paid" <?= ($row['status'] == 'paid') ? 'selected' : '' ?>>Paid</option>
                            <option value="rejected" <?= ($row['status'] == 'rejected') ? 'selected' : '' ?>>Rejected</option>
                        </select>
                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                    </form>
                    <a href="/admin/manage_payments.php?delete_id=<?= $row['id'] ?>" class="btn btn-danger">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>