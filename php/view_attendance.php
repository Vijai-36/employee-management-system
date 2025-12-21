<?php session_start(); include "db.php";
if(isset($_SESSION['emp_id'])){$e=$_SESSION['emp_id'];$r=mysqli_query($conn,"SELECT * FROM attendance WHERE emp_id=$e");}
else{$r=mysqli_query($conn,"SELECT * FROM attendance");}
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="container"><h2>Attendance</h2>
<table><tr><th>Date</th><th>Status</th></tr>
<?php while($row=mysqli_fetch_assoc($r)){ ?>
<tr><td><?=$row['att_date']?></td><td><?=$row['status']?></td></tr>
<?php } ?>
</table></div></body></html>