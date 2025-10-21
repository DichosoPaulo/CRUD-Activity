<?php include 'db.php'; ?>
<?php
$student_id = $_GET['id'];
$student = $conn->query("SELECT * FROM students WHERE student_id=$student_id")->fetch_assoc();
$grades = $conn->query("SELECT * FROM grades WHERE student_id=$student_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Grades</title>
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
  <h2>Edit Grades for <?= $student['name'] ?> (<?= $student['course'] ?>)</h2>

  <form method="POST">
    <table>
      <tr><th>Subject</th><th>Score</th></tr>
      <?php
      if ($grades->num_rows > 0) {
        while ($g = $grades->fetch_assoc()) {
          echo "
            <tr>
              <td><input type='text' name='subject[]' value='{$g['subject']}' readonly></td>
              <td><input type='number' name='score[]' step='0.01' value='{$g['score']}' required></td>
              <input type='hidden' name='grade_id[]' value='{$g['grade_id']}'>
            </tr>
          ";
        }
      } else {
        echo "<tr><td colspan='2'>No grades yet.</td></tr>";
      }
      ?>
    </table>
    <br>
    <button type="submit" name="update">Update Grades</button>
  </form>

  <br>
<nav>
  <a href="index.php">Back</a>
</nav>
</div>

</body>
</html>

<?php
if (isset($_POST['update'])) {
  $grade_ids = $_POST['grade_id'];
  $scores = $_POST['score'];

  for ($i = 0; $i < count($grade_ids); $i++) {
    $gid = $grade_ids[$i];
    $score = $scores[$i];
    $conn->query("UPDATE grades SET score='$score' WHERE grade_id=$gid");
  }

  echo "<script>alert('Grades updated successfully!'); window.location='index.php';</script>";
}
?>
