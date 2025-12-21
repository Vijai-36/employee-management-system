<?php session_start(); if(!isset($_SESSION['emp_id'])) header("Location: ../html/employee_login.html"); ?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="navbar">
<a href="employee_dashboard.php">Dashboard</a>
<a href="apply_leave.php">Apply Leave</a>
<a href="my_leaves.php">My Leaves</a>
<a href="view_attendance.php">Attendance</a>
<a href="my_payroll.php">Payroll</a>
<a href="my_performance.php">Performance</a>
<a href="logout.php">Logout</a>
</div>
<div class="container"><h2>Welcome <?=$_SESSION['emp_name']?></h2></div>
</body></html>