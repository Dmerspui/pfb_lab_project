<?php
if (!isset($_SESSION)) {
    session_start();
}

$role = $_SESSION['role'] ?? 'guest';
$name = $_SESSION['name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DocHelp</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-left">
        <a href="/index.php" class="brand">DocHelp</a>
    </div>

    <div class="nav-center">
        <?php if ($role == 'admin'): ?>
            <a href="/admin/index.php">Home</a>
            <a href="/admin/doctors.php">Doctors</a>
            <a href="/admin/specialties.php">Specialty</a>
            <a href="/admin/manage_doctors.php">Manage Doctors</a>
            <a href="/admin/manage_appointments.php">Manage Appointments</a>
            <a href="/admin/manage_payments.php">Manage Payments</a>
        <?php else: ?>
            <a href="/index.php">Home</a>
            <a href="/doctors.php">Doctors</a>
            <?php if ($role == 'member'): ?>
                <a href="/booking.php">Book</a>
                <a href="/dashboard.php">Dashboard</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="nav-right">
        <?php if ($role == 'guest'): ?>
            <a href="/login.php" class="btn btn-outline">Login</a>
            <a href="/register.php" class="btn btn-primary">Register</a>
        <?php else: ?>
            <span>Hi, <?= $name ?></span>
            <a href="/logout.php" class="btn btn-outline">Logout</a>
        <?php endif; ?>
    </div>
</nav>

<main class="container">