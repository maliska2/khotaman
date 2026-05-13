<?php
include 'koneksi.php'; session_start();
if (isset($_SESSION['user'])) header("Location: index.php");
if (isset($_POST['login'])) {
    $u = mysqli_real_escape_string($conn, $_POST['u']);
    $p = mysqli_real_escape_string($conn, $_POST['p']);
    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($q) > 0) {
        $_SESSION['user'] = mysqli_fetch_assoc($q);
        header("Location: index.php");
    } else { $err = "Username/Password Salah!"; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Tilawah</title>
    <style>
        body { font-family: sans-serif; background: #1b5e20; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 25px; border-radius: 10px; width: 90%; max-width: 300px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #1b5e20; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h3>MA AL-IHSAN</h3>
        <?php if(isset($err)) echo "<p style='color:red;font-size:12px'>$err</p>"; ?>
        <form method="POST">
            <input type="text" name="u" placeholder="Username" required>
            <input type="password" name="p" placeholder="Password" required>
            <button type="submit" name="login">MASUK</button>
        </form>
    </div>
</body>
</html>
