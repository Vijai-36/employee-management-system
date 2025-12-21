<?php
session_start(); include "db.php";
$q=mysqli_query($conn,"SELECT * FROM employee WHERE username='$_POST[username]' AND password='$_POST[password]'");
if(mysqli_num_rows($q)==1){$r=mysqli_fetch_assoc($q);$_SESSION['emp_id']=$r['emp_id'];$_SESSION['emp_name']=$r['name'];header("Location: employee_dashboard.php");}
else{echo "<script>alert('Invalid');history.back();</script>";}
?>