<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Grade</title>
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
  <h2>Add Grade for a Student</h2>

<nav>
  <a href="add_student.php">Add Student</a>
  <a href="add_grade.php">Add Grade</a>
</nav>

  <form method="POST">
    <label>Student:</label><br>
    <select name="student_id" required>
      <option value="">-- Select Student --</option>
      <?php
      $students = $conn->query("SELECT * FROM students");
      while ($row = $students->fetch_assoc()) {
        echo "<option value='{$row['student_id']}'>{$row['name']} - {$row['course']}</option>";
      }
      ?>
    </select><br><br>

    <label>Subject:</label><br>
    <input type="text" name="subject" required><br><br>

    <label>Score:</label><br>
    <input type="number" name="score" step="0.01" required><br><br>

    <button type="submit" name="add">Add Grade</button>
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
  $student_id = $_POST['student_id'];
  $subject = $_POST['subject'];
  $score = $_POST['score'];

  $conn->query("INSERT INTO grades (student_id, subject, score) VALUES ($student_id, '$subject', $score)");
  echo "<script>alert('Grade added successfully!'); window.location='index.php';</script>";
}
?>
