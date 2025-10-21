<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Monitoring Student Grade</title>
  <link rel="stylesheet" href="stle.css">
</head>
<body>

<header>
  <div style="display:flex;align-items:center;">
    <h1>Monitoring Student Grade</h1>
  </div>
</header>

<nav>
  <a href="dashboard.php">Dashboard</a>
  <a href="index.php">Student Grade</a>
</nav>

<div class="container">
  <h2>Student Information</h2>

<nav>
  <a href="add_student.php">Add Student</a>
  <a href="add_grade.php">Add Grade</a>
</nav>

  <table>
    <tr>
      <th>Student ID</th>
      <th>Full Name</th>
      <th>Course</th>
      <th>Average Grade</th>
      <th>Action</th>
    </tr>

    <?php
    $sql = "
      SELECT s.student_id, s.name, s.course,
      (SELECT AVG(score) FROM grades WHERE student_id = s.student_id) AS avg_grade
      FROM students s
    ";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        $average = is_null($row['avg_grade']) ? 'No grades yet' : number_format($row['avg_grade'], 2);
        echo "
          <tr>
            <td>{$row['student_id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['course']}</td>
            <td>{$average}</td>
            <td class='action-buttons'>
              <a href='edit_grade.php?id={$row['student_id']}'>Edit Grades</a>
              <a href='delete_student.php?id={$row['student_id']}' onclick='return confirm(\"Delete this student?\")'>Delete</a>
            </td>
          </tr>
        ";
      }
    } else {
      echo "<tr><td colspan='5'>No students found.</td></tr>";
    }
    ?>
  </table>
</div>

</body>
</html>
