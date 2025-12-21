<?php include "db.php";
if(isset($_POST['add'])){
$e=$_POST['emp'];
$check = mysqli_query($conn,"SELECT emp_id FROM employee WHERE emp_id='$e'");
if(mysqli_num_rows($check) == 0){
  echo "<script>alert('Employee does not exist');</script>";
} 
mysqli_query($conn,"INSERT INTO performance(emp_id,review_date,rating,remarks)
VALUES('$_POST[emp]','$_POST[date]','$_POST[rating]','$_POST[remarks]')");
echo "<script>alert('Added');</script>";
}
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="navbar"><a href="admin_dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div>
<div class="container">
<h2>Performance</h2>
<form method="post">
<input name="emp" placeholder="Employee ID" required>
<input type="date" name="date" required>
<input name="rating" placeholder="Rating" required>
<input name="remarks" placeholder="Remarks">
<button name="add">Submit</button>
</form></div></body></html>