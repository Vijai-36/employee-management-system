<?php include "db.php";
$r=mysqli_query($conn,"SELECT l.*,e.name FROM leaves l JOIN employee e ON l.emp_id=e.emp_id");
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="navbar"><a href="admin_dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div>
<div class="container">
<h2>Leave Requests</h2>
<table>
<tr><th>Name</th><th>From</th><th>To</th><th>Status</th><th>Action</th></tr>
<?php while($row=mysqli_fetch_assoc($r)){ ?>
<tr>
<td><?=$row['name']?></td>
<td><?=$row['from_date']?></td>
<td><?=$row['to_date']?></td>
<td><?=$row['status']?></td>
<td class="action">
<a href="approve_leave.php?id=<?=$row['leave_id']?>&s=Approved">Approve</a>
<a href="approve_leave.php?id=<?=$row['leave_id']?>&s=Rejected">Reject</a>
</td>
</tr>
<?php } ?>
</table></div></body></html>