<?php session_start(); if(!isset($_SESSION['admin'])) header("Location: ../html/admin_login.html"); ?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="navbar">
<a href="admin_dashboard.php">Dashboard</a>
<a href="add_employee.php">Add Employee</a>
<a href="view_employee.php">Employees</a>
<a href="mark_attendance.php">Attendance</a>
<a href="view_leave.php">Leaves</a>
<a href="payroll.php">Payroll</a>
<a href="performance.php">Performance</a>
<a href="logout.php">Logout</a>
</div>
<div class="container"><h2>Admin Dashboard</h2></div>
</body></html>