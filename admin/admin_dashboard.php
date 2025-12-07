<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: login.php");
?>
<link rel="stylesheet" href="style.css">
<?php include "navbar.php"; ?>

<div class="container">
<h2>Admin Dashboard</h2>

<h3>Welcome, <?= $_SESSION['admin'] ?></h3>

<p style="text-align:center;">Use the menu above to manage the routine system.</p>
</div>
