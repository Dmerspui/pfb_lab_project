<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'member') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$appt_id = $_GET['id'] ?? '';
$error = '';

// Pastikan appointment ada dan milik member yang login
$apptResult = $db->query("
    select appointments.*, doctors.doctor_name, doctors.price_rate
    from appointments
    join doctors on appointments.doctor_id = doctors.id
    where appointments.id = $appt_id and appointments.user_id = $user_id
");

if ($apptResult->num_rows == 0) {
    header("Location: dashboard.php");
    exit;
}

$appt = $apptResult->fetch_assoc();
$adminFee = 10000;
$grandTotal = $appt['price_rate'] + $adminFee;

if (isset($_POST['submit_payment'])) {
    $amount = trim($_POST['amount']);
    $proofName = $_FILES['proof']['name'] ?? '';
    $proofTmp  = $_FILES['proof']['tmp_name'] ?? '';

    if (empty($amount)) {
        $error = 'Transfer Amount wajib diisi.';
    } else if (!is_numeric($amount)) {
        $error = 'Transfer Amount harus berupa angka.';
    } else if (empty($proofName)) {
        $error = 'Upload Payment Proof wajib diisi.';
    } else {
        $ext = strtolower(pathinfo($proofName, PATHINFO_EXTENSION));

        if ($ext != 'jpg' && $ext != 'png') {
            $error = 'Upload Payment Proof harus .jpg atau .png.';
        } else {
            $newName = $appt_id . '_' . time() . '.' . $ext;
            move_uploaded_file($proofTmp, __DIR__ . '/uploads/' . $newName);

            // cek apakah payment untuk appointment ini sudah ada
            $cek = $db->query("select * from payments where appointment_id = $appt_id");

            if ($cek->num_rows == 0) {
                $db->query("insert into payments(appointment_id, amount, proof_image, status) values ($appt_id, $amount, '$newName', 'pending')");
            } else {
                $db->query("update payments set amount = $amount, proof_image = '$newName' where appointment_id = $appt_id");
            }

            header("Location: dashboard.php");
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<h1>Payment Page</h1>

<?php if ($error != ''): ?>
    <div class="card">
        <p style="color: red;"><?= $error ?></p>
    </div>
<?php endif; ?>

<div class="card">
    <h3>Fee Review</h3>
    <p><b>Doctor:</b> <?= $appt['doctor_name'] ?></p>
    <p><b>Consultation Fee:</b> Rp <?= number_format($appt['price_rate'], 0, ',', '.') ?></p>
    <p><b>Administration Fee:</b> Rp <?= number_format($adminFee, 0, ',', '.') ?></p>
    <p><b>Grand Total:</b> Rp <?= number_format($grandTotal, 0, ',', '.') ?></p>
</div>

<div class="card">
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="amount">Transfer Amount</label>
        <input type="text" name="amount" id="amount">

        <label for="proof">Upload Payment Proof (.jpg / .png)</label>
        <input type="file" name="proof" id="proof">

        <br><br>
        <button type="submit" name="submit_payment" class="btn btn-primary">Submit Payment</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>