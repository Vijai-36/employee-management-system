<?php 
include "db.php";

if(isset($_POST['mark'])){
$e=$_POST['emp'];
$d=$_POST['date'];
$s=$_POST['status'];
$check = mysqli_query($conn,"SELECT emp_id FROM employee WHERE emp_id='$e'");
if(mysqli_num_rows($check) == 0){
  echo "<script>alert('Employee does not exist');</script>";
} 
else {
$lv=mysqli_query($conn,"SELECT * FROM leaves WHERE emp_id=$e AND status='Approved' AND '$d' BETWEEN from_date AND to_date");
if($s=='Absent' && mysqli_num_rows($lv)>0) $s='Leave';
mysqli_query($conn,"INSERT INTO attendance(emp_id,att_date,status) VALUES('$e','$d','$s')");
echo "<script>alert('Marked');</script>";
}
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="navbar"><a href="admin_dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div>
<div class="container">
<h2>Mark Attendance</h2>
<form method="post">
<input name="emp" placeholder="Employee ID" required>
<input type="date" name="date" required>
<select name="status"><option>Present</option><option>Absent</option></select>
<button name="mark">Submit</button>
</form></div></body></html>