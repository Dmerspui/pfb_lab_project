<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: /login.php");
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1>Admin Home</h1>

<div class="card">
    <p>Hi, <?= $_SESSION['name'] ?>! Selamat datang di halaman Admin DocHelp.</p>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>