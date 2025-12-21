<?php session_start(); include "db.php";
$e=$_SESSION['emp_id'];
$check = mysqli_query($conn,"SELECT emp_id FROM employee WHERE emp_id='$e'");
if(mysqli_num_rows($check) == 0){
  echo "<script>alert('Employee does not exist');</script>";
} 
$r=mysqli_query($conn,"SELECT * FROM payroll WHERE emp_id=$e");

?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="container"><h2>My Payroll</h2>
<table><tr><th>Month</th><th>Net Salary</th></tr>
<?php while($row=mysqli_fetch_assoc($r)){ ?>
<tr><td><?=$row['month']?></td><td><?=$row['net_salary']?></td></tr>
<?php } ?>
</table></div></body></html>