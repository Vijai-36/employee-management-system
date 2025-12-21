<?php
// Simplified delete logic relying on ON DELETE CASCADE (InnoDB)
include 'db.php';

$emp_id = $_GET['id'];

$sql = "DELETE FROM employee WHERE emp_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $emp_id);

if ($stmt->execute()) {
    header("Location: view_employee.php");
} else {
    echo "Delete failed";
}
?>
