<?php
session_start();
include "../db.php";
if(!isset($_SESSION['admin'])) header("Location: ../login.php");
?>
<link rel="stylesheet" href="../style.css">
<?php include "../admin/navbar.php"; ?>

<div class="container">
<h2>Manage Rooms</h2>

<form method="POST">
    <input type="text" name="room_no" placeholder="Room Number (e.g. A101)" required>
    <button name="add">Add Room</button>
</form>

<?php
if(isset($_POST['add'])){
    $room_no = $conn->real_escape_string($_POST['room_no']);
    mysqli_query($conn,"INSERT INTO rooms(room_no) VALUES ('$room_no')");
    echo "<div class='success'>Added Successfully!</div>";
    header("Refresh:0");
}
?>

<table>
<tr><th>ID</th><th>Room No</th><th>Actions</th></tr>

<?php
$r=mysqli_query($conn,"SELECT * FROM rooms ORDER BY room_no");
while($d=mysqli_fetch_assoc($r)){
echo "
<tr>
<td>{$d['id']}</td>
<td>".htmlspecialchars($d['room_no'])."</td>
<td>
  <a href='?edit={$d['id']}'>Edit</a> |
  <a href='?del={$d['id']}' onclick=\"return confirm('Delete?')\">Delete</a>
</td>
</tr>
";
}
?>

</table>

<?php
if(isset($_GET['del'])){
    $id=(int)$_GET['del'];
    mysqli_query($conn,"DELETE FROM rooms WHERE id=$id");
    header("Location: rooms.php");
    exit;
}

if(isset($_GET['edit'])){
    $id=(int)$_GET['edit'];
    $res=mysqli_query($conn,"SELECT * FROM rooms WHERE id=$id");
    $row=mysqli_fetch_assoc($res);
    ?>
    <h3>Edit Room #<?= $id ?></h3>
    <form method="POST">
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="text" name="room_no" value="<?= htmlspecialchars($row['room_no']) ?>" required>
      <button name="save">Save</button>
    </form>
    <?php
}

if(isset($_POST['save'])){
    $id=(int)$_POST['id'];
    $room_no=$conn->real_escape_string($_POST['room_no']);
    mysqli_query($conn,"UPDATE rooms SET room_no='$room_no' WHERE id=$id");
    echo "<div class='success'>Updated!</div>";
    header("Refresh:0; url=rooms.php");
}
?>
</div>
