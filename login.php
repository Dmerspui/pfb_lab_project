<?php
session_start();
require_once __DIR__ . '/config/db.php';
$error = '';
if(isset($_POST['login'])){
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($email)){
        $error = 'Email wajib diisi.';
    }
    else if(empty($password)){
        $error = 'Password wajib diisi.';
    }
    else{
        $result = $db->query("select * from users where email = '$email'");

        if($result->num_rows == 0){
            $error = 'Email atau password salah.';
        }
        else{
            $row = $result->fetch_assoc();

            if(!password_verify($password, $row['password'])){
                $error = 'Email atau password salah.';
            }
            else{
                $_SESSION['id']   = $row['id'];
                $_SESSION['name'] = $row['name'];
                $_SESSION['role'] = $row['role'];

                if(isset($_POST['remember'])){
                    setcookie('user_id', $row['id'], time() + (60 * 60 * 24 * 7));
                }

                if($row['role'] == 'admin'){
                    header("Location: /admin/index.php");
                }
                else{
                    header("Location: /index.php");
                }
                exit;
            }
        }
    }
}
require_once __DIR__ . '/includes/header.php';
?>
<h1>Login</h1>
<div class="card">
    <form action="" method="POST">
        <label for="email">Email</label>
        <input type="text" name="email" id="email">

        <label for="password">Password</label>
        <input type="password" name="password" id="password">

        <br>
        <label>
            <input type="checkbox" name="remember" style="width: auto;">
            Remember me (cookie)
        </label>

        <br>
        <?php if ($error != ''): ?>
            <p style="color: red;"><?= $error ?></p>
        <?php endif; ?>
        <br>

        <button type="submit" name="login" class="btn btn-primary">Login</button>
    </form>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>