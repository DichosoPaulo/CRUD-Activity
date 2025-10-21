<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student</title>
  <link rel="stylesheet" href="stle.css">
</head>
<body>

<header>
  <div style="display:flex;align-items:center;">
    <img src="school_logo.png" alt="School Logo">
    <h1>Monitoring Student Grade</h1>
  </div>
</header>

<div class="container">
  <h2>Add New Student</h2>

<nav>
  <a href="add_student.php">Add Student</a>
  <a href="add_grade.php">Add Grade</a>
</nav>

  <form method="POST">
    <label>Full Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Course:</label><br>
    <input type="text" name="course" required><br><br>

    <button type="submit" name="add">Add Student</button>
  </form>

  <br>
<nav>
  <a href="index.php">Back</a>
</nav>
</div>

</body>
</html>

<?php
if (isset($_POST['add'])) {
  $name = $_POST['name'];
  $course = $_POST['course'];

  $conn->query("INSERT INTO students (name, course) VALUES ('$name', '$course')");
  echo "<script>alert('Student added successfully!'); window.location='index.php';</script>";
}
?>
