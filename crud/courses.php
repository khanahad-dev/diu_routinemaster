<?php
session_start();
include "../db.php";
if(!isset($_SESSION['admin'])) header("Location: ../login.php");
?>
<link rel="stylesheet" href="../style.css">
<?php include "../admin/navbar.php"; ?>

<div class="container">
<h2>Manage Courses</h2>

<form method="POST">
    <input type="text" name="code" placeholder="Course Code (optional)">
    <input type="text" name="title" placeholder="Course Title" required>
    <button name="add">Add Course</button>
</form>

<?php
if(isset($_POST['add'])){
    $code = $conn->real_escape_string($_POST['code']);
    $title = $conn->real_escape_string($_POST['title']);
    mysqli_query($conn,"INSERT INTO courses(code,title) VALUES ('$code','$title')");
    echo "<div class='success'>Added Successfully!</div>";
    header("Refresh:0");
}
?>

<table>
<tr><th>ID</th><th>Code</th><th>Title</th><th>Actions</th></tr>

<?php
$r=mysqli_query($conn,"SELECT * FROM courses ORDER BY title");
while($d=mysqli_fetch_assoc($r)){
echo "
<tr>
<td>{$d['id']}</td>
<td>".htmlspecialchars($d['code'])."</td>
<td>".htmlspecialchars($d['title'])."</td>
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
// Delete
if(isset($_GET['del'])){
    $id = (int)$_GET['del'];
    mysqli_query($conn,"DELETE FROM courses WHERE id=$id");
    header("Location: courses.php");
    exit;
}

// Edit view
if(isset($_GET['edit'])){
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn,"SELECT * FROM courses WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    ?>
    <h3>Edit Course #<?= $id ?></h3>
    <form method="POST">
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="text" name="code" value="<?= htmlspecialchars($row['code']) ?>">
      <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>
      <button name="save">Save Changes</button>
    </form>
    <?php
}

if(isset($_POST['save'])){
    $id = (int)$_POST['id'];
    $code = $conn->real_escape_string($_POST['code']);
    $title = $conn->real_escape_string($_POST['title']);
    mysqli_query($conn,"UPDATE courses SET code='$code', title='$title' WHERE id=$id");
    echo "<div class='success'>Updated!</div>";
    header("Refresh:0; url=courses.php");
}
?>
</div>
