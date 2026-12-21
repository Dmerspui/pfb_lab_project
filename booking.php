<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'member') {
    header("Location: login.php");
    exit;
}

$error = '';
$selectedDoctor = $_GET['id'] ?? '';
$selectedDate = '';
$slots = [];
$showSlotsCard = false;

$doctors = $db->query("select * from doctors");

if (isset($_POST['show_slots']) || isset($_POST['book_now'])) {
    $doctor_id = $_POST['doctor_id'] ?? '';
    $date = $_POST['date'] ?? '';
    $selectedDoctor = $doctor_id;
    $selectedDate = $date;

    if (empty($doctor_id) || empty($date)) {
        $error = 'Doctor dan Date Appointment wajib diisi.';
    } else if (strtotime($date) === false || strtotime($date) < strtotime(date('Y-m-d'))) {
        $error = 'Date Appointment harus present atau future date.';
    } else {
        $day = date('l', strtotime($date));
        $schedResult = $db->query("select * from schedules where doctor_id = $doctor_id and day_of_week = '$day'");

        if ($schedResult->num_rows == 0) {
            $error = 'Dokter tidak punya shift di hari tersebut.';
        } else {
            $sched = $schedResult->fetch_assoc();
            $start = strtotime($sched['start_time']);
            $end = strtotime($sched['end_time']);

            // Generate slot per jam dalam shift dokter
            for ($t = $start; $t < $end; $t = $t + 3600) {
                $timeSlotDB = date('H:i:s', $t);
                $timeSlotView = date('H:i', $t);

                // Cek apakah sudah ada appointment di jam tersebut
                $cek = $db->query("select * from appointments where doctor_id = $doctor_id and appointment_date = '$date' and time_slot = '$timeSlotDB'");

                if ($cek->num_rows == 0) {
                    $slots[] = $timeSlotView;
                }
            }

            if (isset($_POST['show_slots'])) {
                $showSlotsCard = true;
            }
        }

        if (isset($_POST['book_now']) && $error == '') {
            $time_slot_view = $_POST['time_slot'] ?? '';

            if (empty($time_slot_view)) {
                $error = 'Available Time Slot wajib dipilih.';
                $showSlotsCard = true;
            } else {
                $time_slot_db = $time_slot_view . ':00';

                // Validasi slot harus dalam shift
                if (strtotime($time_slot_db) < strtotime($sched['start_time']) || strtotime($time_slot_db) >= strtotime($sched['end_time'])) {
                    $error = 'Time slot harus berada dalam shift dokter.';
                    $showSlotsCard = true;
                } else {
                    // Validasi bentrok appointment
                    $cek = $db->query("select * from appointments where doctor_id = $doctor_id and appointment_date = '$date' and time_slot = '$time_slot_db'");

                    if ($cek->num_rows > 0) {
                        $error = 'Time slot sudah ada appointment.';
                        $showSlotsCard = true;
                    } else {
                        $user_id = $_SESSION['id'];
                        $db->query("insert into appointments(user_id, doctor_id, appointment_date, time_slot, status) values ($user_id, $doctor_id, '$date', '$time_slot_db', 'waiting')");

                        $appt_id = $db->insert_id;
                        header("Location: payment.php?id=$appt_id");
                        exit;
                    }
                }
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<h1>Appointment Booking</h1>

<?php if ($error != ''): ?>
    <div class="card">
        <p style="color: red;"><?= $error ?></p>
    </div>
<?php endif; ?>

<div class="card">
    <form action="" method="POST">
        <label for="doctor_id">Select Doctor</label>
        <select name="doctor_id" id="doctor_id">
            <?php while ($d = $doctors->fetch_assoc()): ?>
                <option value="<?= $d['id'] ?>" <?= ($selectedDoctor == $d['id']) ? 'selected' : '' ?>>
                    <?= $d['doctor_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="date">Date Appointment</label>
        <input type="date" name="date" id="date" value="<?= $selectedDate ?>">

        <br><br>
        <button type="submit" name="show_slots" class="btn btn-primary">Show Slots</button>
    </form>
</div>

<?php if ($showSlotsCard): ?>
<div class="card">
    <form action="" method="POST">
        <input type="hidden" name="doctor_id" value="<?= $selectedDoctor ?>">
        <input type="hidden" name="date" value="<?= $selectedDate ?>">

        <label for="time_slot">Available Time Slots</label>
        <select name="time_slot" id="time_slot">
            <?php if (empty($slots)): ?>
                <option value="">No available slots</option>
            <?php else: ?>
                <?php foreach ($slots as $s): ?>
                    <option value="<?= $s ?>"><?= $s ?></option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>

        <br><br>
        <button type="submit" name="book_now" class="btn btn-primary">Book Now</button>
    </form>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>