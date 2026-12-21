<?php
session_start();
require_once __DIR__ . '/config/db.php';

$error = '';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (empty($username)) {
        $error = 'Username wajib diisi.';
    } else if (!ctype_alpha($username)) {
        $error = 'Username hanya boleh huruf.';
    } else if (empty($email)) {
        $error = 'Email wajib diisi.';
    } else if (!str_contains($email, '@') || !str_ends_with($email, '@gmail.com')) {
    $error = 'Email harus valid dan berakhiran @gmail.com atau contains @.';
    } else if (empty($phone)) {
        $error = 'Phone number wajib diisi.';
    } else if (!ctype_digit($phone)) {
        $error = 'Phone number hanya boleh angka.';
    } else if (strlen($phone) < 10 || strlen($phone) > 13) {
        $error = 'Phone number harus 10 - 13 karakter.';
    } else if (empty($password)) {
        $error = 'Password wajib diisi.';
    } else if (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } else if ($password !== $confirm) {
        $error = 'Confirm password tidak sama.';
    } else {
        // cek username unik
        $cekUser = $db->query("select * from users where name = '$username'");
        // cek email unik
        $cekEmail = $db->query("select * from users where email = '$email'");

        if ($cekUser->num_rows > 0) {
            $error = 'Username sudah terdaftar.';
        } else if ($cekEmail->num_rows > 0) {
            $error = 'Email sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $db->query("insert into users(name, email, password, role, phone_number) values ('$username', '$email', '$hash', 'member', '$phone')");

            header("Location: login.php");
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<h1>Register</h1>

<div class="card">
    <form action="" method="POST">
        <label for="username">Username</label>
        <input type="text" name="username" id="username">

        <label for="email">Email</label>
        <input type="text" name="email" id="email">

        <label for="phone">Phone Number</label>
        <input type="text" name="phone" id="phone">

        <label for="password">Password</label>
        <input type="password" name="password" id="password">

        <label for="confirm">Confirm Password</label>
        <input type="password" name="confirm" id="confirm">

        <br>
        <?php if ($error != ''): ?>
            <p style="color: red;"><?= $error ?></p>
        <?php endif; ?>
        <br>

        <button type="submit" name="register" class="btn btn-primary">Register</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>