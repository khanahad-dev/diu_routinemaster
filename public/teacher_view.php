<?php
include "../db.php";
$teachers = mysqli_query($conn,"SELECT * FROM teachers ORDER BY name");
$rows = [];
$tid = (int)($_GET['t'] ?? 0);
if($tid){
  $q = mysqli_query($conn,"
    SELECT ts.day, ts.start_time, ts.end_time, c.code, c.title, sec.name AS section, r.room_no
    FROM schedule s
    JOIN timeslots ts ON s.timeslot_id = ts.id
    JOIN courses c ON s.course_id = c.id
    JOIN sections sec ON s.section_id = sec.id
    JOIN rooms r ON s.room_id = r.id
    WHERE s.teacher_id = $tid
    ORDER BY FIELD(ts.day,'Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'), ts.start_time
  ");
  while($row = mysqli_fetch_assoc($q)) $rows[] = $row;
}
?>
<link rel="stylesheet" href="../style.css">

<div class="container">
<h2>Teacher Schedule</h2>

<form method="get" style="text-align:center;">
  <select name="t" required>
    <option value="">-- Select Teacher --</option>
    <?php while($t=mysqli_fetch_assoc($teachers)): ?>
      <option value="<?= $t['id'] ?>" <?= $t['id']==$tid ? 'selected':'' ?>><?= htmlspecialchars($t['name']) ?></option>
    <?php endwhile; ?>
  </select>
  <button>View</button>
</form>

<?php if($tid): ?>
  <?php if(empty($rows)): ?>
    <p style="text-align:center;">No schedule found for this teacher.</p>
  <?php else: ?>
    <table>
      <tr><th>Day</th><th>Time</th><th>Course</th><th>Section</th><th>Room</th></tr>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['day']) ?></td>
          <td><?= $r['start_time'].' - '.$r['end_time'] ?></td>
          <td><?= htmlspecialchars($r['code']).' - '.htmlspecialchars($r['title']) ?></td>
          <td><?= htmlspecialchars($r['section']) ?></td>
          <td><?= htmlspecialchars($r['room_no']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
<?php endif; ?>
</div>
