<?php
session_start();
include "../db.php";
if(!isset($_SESSION['admin'])) header("Location: ../login.php");

$msg = '';
if(isset($_POST['add'])){
    $teacher = (int)$_POST['teacher_id'];
    $course = (int)$_POST['course_id'];
    $section = (int)$_POST['section_id'];
    $room = (int)$_POST['room_id'];
    $timeslot = (int)$_POST['timeslot_id'];

    // Conflict checks
    $s1 = mysqli_query($conn,"SELECT id FROM schedule WHERE teacher_id=$teacher AND timeslot_id=$timeslot LIMIT 1");
    $s2 = mysqli_query($conn,"SELECT id FROM schedule WHERE room_id=$room AND timeslot_id=$timeslot LIMIT 1");
    $s3 = mysqli_query($conn,"SELECT id FROM schedule WHERE section_id=$section AND timeslot_id=$timeslot LIMIT 1");

    if(mysqli_num_rows($s1)>0) {
        $msg = "<div class='error'>Conflict: Teacher already booked this timeslot.</div>";
    } elseif(mysqli_num_rows($s2)>0) {
        $msg = "<div class='error'>Conflict: Room already booked this timeslot.</div>";
    } elseif(mysqli_num_rows($s3)>0) {
        $msg = "<div class='error'>Conflict: Section already has a class this timeslot.</div>";
    } else {
        mysqli_query($conn,"INSERT INTO schedule(teacher_id,course_id,section_id,room_id,timeslot_id) VALUES ($teacher,$course,$section,$room,$timeslot)");
        $msg = "<div class='success'>Schedule added successfully!</div>";
    }
}
?>
<link rel="stylesheet" href="style.css">
<?php include "../admin/navbar.php"; ?>

<div class="container">
<h2>Add Schedule</h2>
<?= $msg ?>

<form method="POST">
  <label>Teacher:
    <select name="teacher_id" required>
      <?php $r=mysqli_query($conn,"SELECT * FROM teachers ORDER BY name"); while($d=mysqli_fetch_assoc($r)): ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
      <?php endwhile; ?>
    </select>
  </label>

  <label>Course:
    <select name="course_id" required>
      <?php $r=mysqli_query($conn,"SELECT * FROM courses ORDER BY title"); while($d=mysqli_fetch_assoc($r)): ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['code']).' - '.htmlspecialchars($d['title']) ?></option>
      <?php endwhile; ?>
    </select>
  </label>

  <label>Section:
    <select name="section_id" required>
      <?php $r=mysqli_query($conn,"SELECT * FROM sections ORDER BY name"); while($d=mysqli_fetch_assoc($r)): ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
      <?php endwhile; ?>
    </select>
  </label>

  <label>Room:
    <select name="room_id" required>
      <?php $r=mysqli_query($conn,"SELECT * FROM rooms ORDER BY room_no"); while($d=mysqli_fetch_assoc($r)): ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['room_no']) ?></option>
      <?php endwhile; ?>
    </select>
  </label>

  <label>TimeSlot:
    <select name="timeslot_id" required>
      <?php $r=mysqli_query($conn,"SELECT * FROM timeslots ORDER BY FIELD(day,'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'), start_time"); while($d=mysqli_fetch_assoc($r)): ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['day']).' '.$d['start_time'].'-'.$d['end_time'] ?></option>
      <?php endwhile; ?>
    </select>
  </label>

  <button name="add">Add Schedule</button>
</form>
</div>
