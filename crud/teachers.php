<?php
session_start();
include "../db.php";
if(!isset($_SESSION['admin'])) header("Location: ../login.php");
?>
<link rel="stylesheet" href="../style.css">
<?php include "../admin/navbar.php"; ?>

<div class="container">
<h2>Manage Teachers</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Teacher Name">
    <button name="add">Add Teacher</button>
</form>

<?php
if(isset($_POST['add'])){
    mysqli_query($conn,"INSERT INTO teachers(name) VALUES ('{$_POST['name']}')");
    echo "<div class='success'>Added Successfully!</div>";
}
?>

<table>
<tr><th>ID</th><th>Name</th><th>Delete</th></tr>

<?php
$r=mysqli_query($conn,"SELECT * FROM teachers");
while($d=mysqli_fetch_assoc($r)){
echo "
<tr>
<td>{$d['id']}</td>
<td>{$d['name']}</td>
<td><a href='?del={$d['id']}'>Delete</a></td>
</tr>
";
}
?>

<?php
if(isset($_GET['del'])){
    mysqli_query($conn,"DELETE FROM teachers WHERE id={$_GET['del']}");
    header("Location: teachers.php");
}
?>
</table>
</div>
