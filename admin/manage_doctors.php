<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: /login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

$error = '';
$success = '';

$edit_id = $_GET['edit_id'] ?? '';
$edit_doctor = null;
$edit_schedules = [];

// Delete doctor
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $db->query("delete from doctors where id = $delete_id");
    header("Location: /admin/manage_doctors.php");
    exit;
}

$days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];

// Ambil data untuk edit
if ($edit_id != '') {
    $editResult = $db->query("select * from doctors where id = $edit_id");
    if ($editResult->num_rows > 0) {
        $edit_doctor = $editResult->fetch_assoc();

        $schedResult = $db->query("select * from schedules where doctor_id = $edit_id");
        while ($s = $schedResult->fetch_assoc()) {
            $edit_schedules[$s['day_of_week']] = $s;
        }
    }
}

// Create / Update
if (isset($_POST['save'])) {
    $doctor_name = trim($_POST['doctor_name']);
    $specialty_id = $_POST['specialty_id'];
    $bio = trim($_POST['bio']);
    $price_rate = trim($_POST['price_rate']);
    $rating = trim($_POST['rating']);
    $clinic_location = trim($_POST['clinic_location']);
    $id = $_POST['id'] ?? '';

    if (empty($doctor_name)) {
        $error = 'Doctor Name wajib diisi.';
    } else if (empty($price_rate)) {
        $error = 'Service Fee wajib diisi.';
    } else if (!is_numeric($price_rate)) {
        $error = 'Service Fee harus berupa angka.';
    } else {
        // cek unique nama dokter
        if ($id == '') {
            $cek = $db->query("select * from doctors where doctor_name = '$doctor_name'");
        } else {
            $cek = $db->query("select * from doctors where doctor_name = '$doctor_name' and id != $id");
        }

        if ($cek->num_rows > 0) {
            $error = 'Doctor Name sudah ada.';
        } else {
            if ($id == '') {
                $db->query("insert into doctors(doctor_name, specialty_id, bio, price_rate, rating, clinic_location)
                    values ('$doctor_name', $specialty_id, '$bio', $price_rate, $rating, '$clinic_location')");
                $doctor_id = $db->insert_id;
            } else {
                $db->query("update doctors set doctor_name = '$doctor_name', specialty_id = $specialty_id, bio = '$bio', price_rate = $price_rate, rating = $rating, clinic_location = '$clinic_location' where id = $id");
                $doctor_id = $id;

                // hapus jadwal lama sebelum insert ulang
                $db->query("delete from schedules where doctor_id = $doctor_id");
            }

            // insert jadwal yang dicentang
            foreach ($days as $day) {
                if (isset($_POST["checked_$day"])) {
                    $start = $_POST["start_$day"];
                    $end = $_POST["end_$day"];
                    $db->query("insert into schedules(doctor_id, day_of_week, start_time, end_time)
                        values ($doctor_id, '$day', '$start', '$end')");
                }
            }

            header("Location: /admin/manage_doctors.php?success=1");
            exit;
        }
    }
}

if (isset($_GET['success'])) {
    $success = 'Data dokter berhasil disimpan.';
}

$specialties = $db->query("select * from specialties");
$result = $db->query("
    select doctors.*, specialties.specialty_name
    from doctors
    join specialties on doctors.specialty_id = specialties.id
    order by doctors.id asc
");

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Admin - Manage Doctors</h1>

<?php if ($success != ''): ?>
    <div class="card">
        <p style="color: green;"><?= $success ?></p>
    </div>
<?php endif; ?>

<?php if ($error != ''): ?>
    <div class="card">
        <p style="color: red;"><?= $error ?></p>
    </div>
<?php endif; ?>

<div class="card">
    <form action="" method="POST">
        <label for="doctor_name">Doctor Name</label>
        <input type="text" name="doctor_name" id="doctor_name" value="<?= $edit_doctor['doctor_name'] ?? '' ?>">

        <label for="specialty_id">Specialty</label>
        <select name="specialty_id" id="specialty_id">
            <option value="">-- Select Specialty --</option>
            <?php while ($sp = $specialties->fetch_assoc()): ?>
                <option value="<?= $sp['id'] ?>" <?= (isset($edit_doctor) && $edit_doctor['specialty_id'] == $sp['id']) ? 'selected' : '' ?>>
                    <?= $sp['specialty_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="bio">Bio</label>
        <textarea name="bio" id="bio"><?= $edit_doctor['bio'] ?? '' ?></textarea>

        <label for="price_rate">Service Fee</label>
        <input type="text" name="price_rate" id="price_rate" value="<?= $edit_doctor['price_rate'] ?? '' ?>">

        <label for="rating">Rating (0-5)</label>
        <input type="text" name="rating" id="rating" value="<?= $edit_doctor['rating'] ?? '4.5' ?>">

        <label for="clinic_location">Clinic Location</label>
        <input type="text" name="clinic_location" id="clinic_location" value="<?= $edit_doctor['clinic_location'] ?? '' ?>">

        <input type="hidden" name="id" value="<?= $edit_id ?>">

        <br><br>
        <b>Practice Schedule</b>
        <p>Enable each working day and set start-end time.</p>

        <table>
            <tr>
                <th>Day</th>
                <th>Start Time</th>
                <th>End Time</th>
            </tr>
            <?php foreach ($days as $day): ?>
                <?php
                $checked = isset($edit_schedules[$day]) ? 'checked' : '';
                $start_val = $edit_schedules[$day]['start_time'] ?? '';
                $end_val   = $edit_schedules[$day]['end_time'] ?? '';
                ?>
                <tr>
                    <td>
                        <input type="checkbox" name="checked_<?= $day ?>" value="1" style="width: auto;" <?= $checked ?>>
                        <?= $day ?>
                    </td>
                    <td>
                        <input type="time" name="start_<?= $day ?>" value="<?= $start_val ?>">
                    </td>
                    <td>
                        <input type="time" name="end_<?= $day ?>" value="<?= $end_val ?>">
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <br>
        <button type="submit" name="save" class="btn btn-primary">
            <?= ($edit_id != '') ? 'Update Doctor' : 'Add Doctor' ?>
        </button>

        <?php if ($edit_id != ''): ?>
            <a href="/admin/manage_doctors.php" class="btn btn-outline">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <table>
        <tr>
            <th>ID</th>
            <th>Doctor Name</th>
            <th>Specialty</th>
            <th>Fee</th>
            <th>Rating</th>
            <th>Location</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['doctor_name'] ?></td>
                <td><?= $row['specialty_name'] ?></td>
                <td>Rp <?= number_format($row['price_rate'], 0, ',', '.') ?></td>
                <td><?= $row['rating'] ?></td>
                <td><?= $row['clinic_location'] ?></td>
                <td>
                    <a href="/admin/manage_doctors.php?edit_id=<?= $row['id'] ?>" class="btn btn-outline">Edit</a>
                    <a href="/admin/manage_doctors.php?delete_id=<?= $row['id'] ?>" class="btn btn-danger">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>