<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = md5($_POST['password']);

    $sql = "SELECT * FROM admins WHERE username='$u' AND password='$p'";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res)==1){
        $_SESSION['admin'] = $u;
        header("Location: admin/admin_dashboard.php");
    } else {
        $msg = "<div class='error'>Invalid Login!</div>";
    }
}
?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Admin Login</h2>

<?= $msg ?? '' ?>

<form method="post">
    <input type="text" name="username" placeholder="Enter Username">
    <input type="password" name="password" placeholder="Enter Password">

    <button name="login">Login</button>
</form>
</div>
