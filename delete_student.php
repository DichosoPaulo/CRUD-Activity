<?php
include 'db.php';
$id = $_GET['id'];

// Delete grades first (because of foreign key)
$conn->query("DELETE FROM grades WHERE student_id=$id");
$conn->query("DELETE FROM students WHERE student_id=$id");

header("Location: index.php");
exit;
?>
