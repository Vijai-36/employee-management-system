<?php
include "db.php";
$r=mysqli_query($conn,"SELECT * FROM employee");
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
<h2>Employees</h2>
<table>
<tr><th>ID</th><th>Name</th><th>Department</th><th>Action</th></tr>
<?php while($row=mysqli_fetch_assoc($r)){ ?>
<tr>
<td><?= $row['emp_id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['department'] ?></td>
<td class="action">
<a href="update_employee.php?id=<?= $row['emp_id'] ?>">Edit</a>
<a href="delete_employee.php?id=<?= $row['emp_id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>
</body>
</html>
