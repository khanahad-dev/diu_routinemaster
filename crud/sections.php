<?php
session_start();
include "../db.php";
if(!isset($_SESSION['admin'])) header("Location: ../login.php");
?>
<link rel="stylesheet" href="../style.css">
<?php include "../admin/navbar.php"; ?>

<div class="container">
<h2>Manage Sections</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Section Name (e.g. A, B, 1st Year)" required>
    <button name="add">Add Section</button>
</form>

<?php
if(isset($_POST['add'])){
    $name = $conn->real_escape_string($_POST['name']);
    mysqli_query($conn,"INSERT INTO sections(name) VALUES ('$name')");
    echo "<div class='success'>Added Successfully!</div>";
    header("Refresh:0");
}
?>

<table>
<tr><th>ID</th><th>Name</th><th>Actions</th></tr>

<?php
$r=mysqli_query($conn,"SELECT * FROM sections ORDER BY name");
while($d=mysqli_fetch_assoc($r)){
echo "
<tr>
<td>{$d['id']}</td>
<td>".htmlspecialchars($d['name'])."</td>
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
    mysqli_query($conn,"DELETE FROM sections WHERE id=$id");
    header("Location: sections.php");
    exit;
}

if(isset($_GET['edit'])){
    $id=(int)$_GET['edit'];
    $res=mysqli_query($conn,"SELECT * FROM sections WHERE id=$id");
    $row=mysqli_fetch_assoc($res);
    ?>
    <h3>Edit Section #<?= $id ?></h3>
    <form method="POST">
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
      <button name="save">Save</button>
    </form>
    <?php
}

if(isset($_POST['save'])){
    $id=(int)$_POST['id'];
    $name=$conn->real_escape_string($_POST['name']);
    mysqli_query($conn,"UPDATE sections SET name='$name' WHERE id=$id");
    echo "<div class='success'>Updated!</div>";
    header("Refresh:0; url=sections.php");
}
?>
</div>
