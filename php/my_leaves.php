<?php
session_start();
include "db.php";
$emp = $_SESSION['emp_id'];
$r = mysqli_query($conn,"SELECT * FROM leaves WHERE emp_id=$emp");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="navbar">
<a href="employee_dashboard.php">Dashboard</a>
<a href="logout.php">Logout</a>
</div>
<div class="container">
<h2>My Leave Requests</h2>
<table>
<tr><th>From</th><th>To</th><th>Reason</th><th>Status</th></tr>
<?php while($row=mysqli_fetch_assoc($r)){ ?>
<tr>
<td><?= $row['from_date'] ?></td>
<td><?= $row['to_date'] ?></td>
<td><?= $row['reason'] ?></td>
<td><?= $row['status'] ?></td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
