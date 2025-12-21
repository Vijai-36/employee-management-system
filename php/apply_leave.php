<?php session_start(); include "db.php";
if(isset($_POST['apply'])){
$e=$_SESSION['emp_id'];
mysqli_query($conn,"INSERT INTO leaves(emp_id,from_date,to_date,reason) VALUES('$e','$_POST[start]','$_POST[end]','$_POST[reason]')");
echo "<script>alert('Leave Applied');</script>";
}
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="navbar"><a href="employee_dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div>
<div class="container">
<h2>Apply Leave</h2>
<form method="post">
<input type="date" name="start" required>
<input type="date" name="end" required>
<input name="reason" placeholder="Reason">
<button name="apply">Apply</button>
</form></div></body></html>