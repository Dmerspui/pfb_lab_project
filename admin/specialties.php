<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: /login.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';

$error = '';
$edit_id = $_GET['edit_id'] ?? '';
$edit_name = '';

// Delete specialty
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $db->query("delete from specialties where id = $delete_id");
    header("Location: /admin/specialties.php");
    exit;
}

// Ambil data untuk mode edit
if ($edit_id != '') {
    $editResult = $db->query("select * from specialties where id = $edit_id");
    if ($editResult->num_rows > 0) {
        $editRow = $editResult->fetch_assoc();
        $edit_name = $editRow['specialty_name'];
    }
}

// Create / Update
if (isset($_POST['save'])) {
    $specialty_name = trim($_POST['specialty_name']);
    $id = $_POST['id'] ?? '';

    if (empty($specialty_name)) {
        $error = 'Specialty Name wajib diisi.';
    } else {
        // Cek unique
        if ($id == '') {
            $cek = $db->query("select * from specialties where specialty_name = '$specialty_name'");
        } else {
            $cek = $db->query("select * from specialties where specialty_name = '$specialty_name' and id != $id");
        }

        if ($cek->num_rows > 0) {
            $error = 'Specialty Name sudah ada.';
        } else {
            if ($id == '') {
                $db->query("insert into specialties(specialty_name) values ('$specialty_name')");
            } else {
                $db->query("update specialties set specialty_name = '$specialty_name' where id = $id");
            }

            header("Location: /admin/specialties.php");
            exit;
        }
    }
}

$result = $db->query("select * from specialties order by id asc");

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Admin - Manage Specialties</h1>

<div class="card">
    <form action="" method="POST">
        <label for="specialty_name">Specialty Name</label>
        <input type="text" name="specialty_name" id="specialty_name" value="<?= $edit_name ?>">
        <input type="hidden" name="id" value="<?= $edit_id ?>">

        <br>
        <?php if ($error != ''): ?>
            <p style="color: red;"><?= $error ?></p>
        <?php endif; ?>
        <br>

        <button type="submit" name="save" class="btn btn-primary">
            <?= ($edit_id != '') ? 'Update Specialty' : 'Add Specialty' ?>
        </button>

        <?php if ($edit_id != ''): ?>
            <a href="/admin/specialties.php" class="btn btn-outline">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <table>
        <tr>
            <th>ID</th>
            <th>Specialty Name</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['specialty_name'] ?></td>
                <td>
                    <a href="/admin/specialties.php?edit_id=<?= $row['id'] ?>" class="btn btn-outline">Edit</a>
                    <a href="/admin/specialties.php?delete_id=<?= $row['id'] ?>" class="btn btn-danger">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>