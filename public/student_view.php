<?php
include "../db.php";
$sections = mysqli_query($conn,"SELECT * FROM sections ORDER BY name");
$rows = [];
$sec = (int)($_GET['sec'] ?? 0);
if($sec){
  $q = mysqli_query($conn,"
    SELECT ts.day, ts.start_time, ts.end_time, c.code, c.title, t.name AS teacher, r.room_no
    FROM schedule s
    JOIN timeslots ts ON s.timeslot_id = ts.id
    JOIN courses c ON s.course_id = c.id
    JOIN teachers t ON s.teacher_id = t.id
    JOIN rooms r ON s.room_id = r.id
    WHERE s.section_id = $sec
    ORDER BY FIELD(ts.day,'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'), ts.start_time
  ");
  while($row = mysqli_fetch_assoc($q)) $rows[] = $row;
}
?>
<link rel="stylesheet" href="../style.css">

<div class="container">
<h2>View Routine by Section</h2>

<form method="get" style="text-align:center;">
  <select name="sec" required>
    <option value="">-- Select Section --</option>
    <?php while($s=mysqli_fetch_assoc($sections)): ?>
      <option value="<?= $s['id'] ?>" <?= $s['id']==$sec ? 'selected':'' ?>><?= htmlspecialchars($s['name']) ?></option>
    <?php endwhile; ?>
  </select>
  <button>View</button>
</form>

<?php if($sec): ?>
  <?php if(empty($rows)): ?>
    <p style="text-align:center;">No schedule found for this section.</p>
  <?php else: ?>
    <table>
      <tr><th>Day</th><th>Time</th><th>Course</th><th>Teacher</th><th>Room</th></tr>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['day']) ?></td>
          <td><?= $r['start_time'].' - '.$r['end_time'] ?></td>
          <td><?= htmlspecialchars($r['code']).' - '.htmlspecialchars($r['title']) ?></td>
          <td><?= htmlspecialchars($r['teacher']) ?></td>
          <td><?= htmlspecialchars($r['room_no']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
<?php endif; ?>
</div>
