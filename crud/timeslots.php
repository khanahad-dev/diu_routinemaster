<?php
session_start();
include "../db.php";
if(!isset($_SESSION['admin'])) header("Location: ../login.php");
?>
<link rel="stylesheet" href="../style.css">
<?php include "../admin/navbar.php"; ?>

<div class="container">
<h2>Manage TimeSlots</h2>

<form method="POST">
    <input type="text" name="day" placeholder="Day (e.g. Monday)" required>
    <input type="time" name="start_time" required>
    <input type="time" name="end_time" required>
    <button name="add">Add TimeSlot</button>
</form>

<?php
if(isset($_POST['add'])){
    $day = $conn->real_escape_string($_POST['day']);
    $start = $conn->real_escape_string($_POST['start_time']);
    $end = $conn->real_escape_string($_POST['end_time']);
    mysqli_query($conn,"INSERT INTO timeslots(day,start_time,end_time) VALUES ('$day','$start','$end')");
    echo "<div class='success'>Added Successfully!</div>";
    header("Refresh:0");
}
?>

<table>
<tr><th>ID</th><th>Day</th><th>Start</th><th>End</th><th>Actions</th></tr>

<?php
$r=mysqli_query($conn,"SELECT * FROM timeslots ORDER BY FIELD(day,'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'), start_time");
while($d=mysqli_fetch_assoc($r)){
echo "
<tr>
<td>{$d['id']}</td>
<td>".htmlspecialchars($d['day'])."</td>
<td>{$d['start_time']}</td>
<td>{$d['end_time']}</td>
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
    mysqli_query($conn,"DELETE FROM timeslots WHERE id=$id");
    header("Location: timeslots.php");
    exit;
}

if(isset($_GET['edit'])){
    $id=(int)$_GET['edit'];
    $res=mysqli_query($conn,"SELECT * FROM timeslots WHERE id=$id");
    $row=mysqli_fetch_assoc($res);
    ?>
    <h3>Edit TimeSlot #<?= $id ?></h3>
    <form method="POST">
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="text" name="day" value="<?= htmlspecialchars($row['day']) ?>" required>
      <input type="time" name="start_time" value="<?= $row['start_time'] ?>" required>
      <input type="time" name="end_time" value="<?= $row['end_time'] ?>" required>
      <button name="save">Save</button>
    </form>
    <?php
}

if(isset($_POST['save'])){
    $id=(int)$_POST['id'];
    $day=$conn->real_escape_string($_POST['day']);
    $start=$conn->real_escape_string($_POST['start_time']);
    $end=$conn->real_escape_string($_POST['end_time']);
    mysqli_query($conn,"UPDATE timeslots SET day='$day', start_time='$start', end_time='$end' WHERE id=$id");
    echo "<div class='success'>Updated!</div>";
    header("Refresh:0; url=timeslots.php");
}
?>
</div>
