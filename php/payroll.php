<?php include "db.php";
if(isset($_POST['gen'])){
$e=$_POST['emp'];
$net=$_POST['basic']+$_POST['hra']+$_POST['allow']-$_POST['ded'];
$check = mysqli_query($conn,"SELECT emp_id FROM employee WHERE emp_id='$e'");
if(mysqli_num_rows($check) == 0){
  echo "<script>alert('Employee does not exist');</script>";
}
else{
mysqli_query($conn,"INSERT INTO payroll(emp_id,month,basic,hra,allowances,deductions,net_salary)
VALUES('$_POST[emp]','$_POST[month]','$_POST[basic]','$_POST[hra]','$_POST[allow]','$_POST[ded]','$net')");
echo "<script>alert('Payroll Generated');</script>";
}
}
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="navbar"><a href="admin_dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div>
<div class="container">
<h2>Payroll</h2>
<form method="post">
<input name="emp" placeholder="Employee ID" required>
<input name="month" placeholder="Month" required>
<input name="basic" placeholder="Basic" required>
<input name="hra" placeholder="HRA" required>
<input name="allow" placeholder="Allowances" required>
<input name="ded" placeholder="Deductions" required>
<button name="gen">Generate</button>
</form></div></body></html>