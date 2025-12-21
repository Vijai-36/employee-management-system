<?php
include "db.php";

if(isset($_POST['update'])){
$id = $_POST['id'];
mysqli_query($conn,
"UPDATE employee SET 
 name='$_POST[name]',
 email='$_POST[email]',
 department='$_POST[dept]'
 WHERE emp_id=$id");
echo "<script>alert('Employee Updated');window.location='view_employee.php';</script>";
}

$id = $_GET['id'];
$r = mysqli_query($conn,"SELECT * FROM employee WHERE emp_id=$id");
$row = mysqli_fetch_assoc($r);
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="navbar">
<a href="admin_dashboard.php">Dashboard</a>
<a href="logout.php">Logout</a>
</div>
<div class="container">
<h2>Edit Employee</h2>
<form method="post">
<input type="hidden" name="id" value="<?= $row['emp_id'] ?>">
<input name="name" value="<?= $row['name'] ?>" required>
<input name="email" value="<?= $row['email'] ?>" required>
<input name="dept" value="<?= $row['department'] ?>" required>
<button name="update">Update</button>
</form>
</div>
</body>
</html>
