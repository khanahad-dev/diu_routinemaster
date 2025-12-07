<?php
session_start();
include "db.php";
if(!isset($_SESSION['admin'])) header("Location: login.php");

if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    mysqli_query($conn,"DELETE FROM schedule WHERE id=$id");
    header("Location: schedule_list.php");
    exit;
}
?>
<link rel="stylesheet" href="style.css">
<?php include "navbar.php"; ?>

<div class="container">
<h2>All Schedule</h2>

<table>
<tr><th>ID</th><th>Day</th><th>Time</th><th>Course</th><th>Teacher</th><th>Section</th><th>Room</th><th>Actions</th></tr>

<?php
$q = mysqli_query($conn, "
  SELECT sch.id, ts.day, ts.start_time, ts.end_time,
         c.code, c.title, t.name AS teacher, sec.name AS section, ro.room_no
  FROM schedule sch
  JOIN timeslots ts ON sch.timeslot_id = ts.id
  JOIN courses c ON sch.course_id = c.id
  JOIN teachers t ON sch.teacher_id = t.id
  JOIN sections sec ON sch.section_id = sec.id
  JOIN rooms ro ON sch.room_id = ro.id
  ORDER BY FIELD(ts.day,'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'), ts.start_time
");
while($r=mysqli_fetch_assoc($q)){
    echo "<tr>
      <td>{$r['id']}</td>
      <td>".htmlspecialchars($r['day'])."</td>
      <td>{$r['start_time']} - {$r['end_time']}</td>
      <td>".htmlspecialchars($r['code'])." - ".htmlspecialchars($r['title'])."</td>
      <td>".htmlspecialchars($r['teacher'])."</td>
      <td>".htmlspecialchars($r['section'])."</td>
      <td>".htmlspecialchars($r['room_no'])."</td>
      <td>
        <a href='edit_schedule.php?id={$r['id']}'>Edit</a> |
        <a href='schedule_list.php?delete={$r['id']}' onclick=\"return confirm('Delete?')\">Delete</a>
      </td>
    </tr>";
}
?>

</table>
</div>
