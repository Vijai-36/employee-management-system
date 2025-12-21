<?php session_start(); include "db.php";
if(isset($_POST['add'])){
mysqli_query($conn,"INSERT INTO employee(name,email,department,username,password) VALUES('$_POST[name]','$_POST[email]','$_POST[dept]','$_POST[user]','$_POST[pass]')");
echo "<script>alert('Employee Added');</script>";
}
?>
<!DOCTYPE html><html><head><link rel="stylesheet" href="../css/style.css"></head><body>
<div class="navbar"><a href="admin_dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div>
<div class="container">
<h2>Add Employee</h2>
<form method="post">
<input name="name" placeholder="Name" required>
<input name="email" placeholder="Email" required>
<input name="dept" placeholder="Department" required>
<input name="user" placeholder="Username" required>
<input name="pass" placeholder="Password" required>
<button name="add">Add</button>
</form>
</div></body></html>