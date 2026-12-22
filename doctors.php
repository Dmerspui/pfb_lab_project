<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

$filterName = $_GET['name'] ?? '';
$filterSpec = $_GET['specialty'] ?? '';

$specialties = $db->query("select * from specialties");

$result = $db->query("
    select doctors.*, specialties.specialty_name
    from doctors
    join specialties on doctors.specialty_id = specialties.id
");
?>

<h1>Doctor Listing</h1>

<div class="card">
    <form action="" method="GET">
        <label for="name">Find Doctor Name</label>
        <input type="text" name="name" id="name" value="<?= $filterName ?>">

        <label for="specialty">Filter Specialty</label>
        <select name="specialty" id="specialty">
            <option value="">All Specialty</option>
            <?php while ($s = $specialties->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>" <?= ($filterSpec == $s['id']) ? 'selected' : '' ?>>
                    <?= $s['specialty_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <br><br>
        <button type="submit" name="filter" class="btn btn-primary">Filter</button>
    </form>
</div>

<?php while ($row = $result->fetch_assoc()): ?>
    <?php
    $cocok = true;

    if ($filterName != '' && !str_contains(strtolower($row['doctor_name']), strtolower($filterName))) {
        $cocok = false;
    }

    if ($filterSpec != '' && $row['specialty_id'] != $filterSpec) {
        $cocok = false;
    }
    ?>

    <?php if ($cocok): ?>
        <div class="card">
            <h2><?= $row['doctor_name'] ?></h2>
            <p><b>Specialty:</b> <?= $row['specialty_name'] ?></p>
            <p><b>Rating:</b> <?= $row['rating'] ?>/5</p>
            <p><b>Consultation Fee:</b> Rp <?= number_format($row['price_rate'], 0, ',', '.') ?></p>
            <p><b>Location:</b> <?= $row['clinic_location'] ?></p>
            <p><?= $row['bio'] ?></p>
            <a href="/doctor_profile.php?id=<?= $row['id'] ?>" class="btn btn-primary">Doctor Details</a>
        </div>
    <?php endif; ?>
<?php endwhile; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>