<?php include "db.php";
mysqli_query($conn,"UPDATE leaves SET status='$_GET[s]' WHERE leave_id=$_GET[id]");
header("Location: view_leave.php");
?>