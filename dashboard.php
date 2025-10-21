<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="stle.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header>
  <div style="display:flex;align-items:center;">
    <h1>Dashboard</h1>
  </div>
</header>

<nav>
  <a href="dashboard.php">Dashboard</a>
  <a href="index.php">Student Grade</a>
</nav>

<div class="container">
  <h2>Dashboard Information</h2>

<?php
  // ---- Top 3 Students by Average Score ----
  $topStudentsQuery = "
    SELECT tem.student_id, s.name, s.course, tem.avg_score
    FROM (
      SELECT student_id, AVG(score) AS avg_score
      FROM grades
      GROUP BY student_id
    ) AS tem
    JOIN students s ON s.student_id = tem.student_id
    ORDER BY tem.avg_score DESC
    LIMIT 3
  ";
  $topStudentsResult = $conn->query($topStudentsQuery);

  // ---- Count of Students per Course ----
  $courseCountQuery = "
    SELECT tem.course, tem.total_students
    FROM (
      SELECT course, COUNT(DISTINCT student_id) AS total_students
      FROM students
      GROUP BY course
    ) AS tem
  ";
  $courseCountResult = $conn->query($courseCountQuery);

  // ---- Average Score per Course  ----
  $avgPerCourseQuery = "
    SELECT tem.course, tem.avg_score
    FROM (
      SELECT s.course, AVG(g.score) AS avg_score
      FROM grades g
      JOIN students s ON s.student_id = g.student_id
      GROUP BY s.course
    ) AS tem
  ";
  $avgPerCourseResult = $conn->query($avgPerCourseQuery);
?>

  <h3>Top 3 Students</h3>
  <table border="1" cellpadding="10" cellspacing="0">
    <tr><th>Rank</th><th>Name</th><th>Course</th><th>Average Score</th></tr>
    <?php
    $rank = 1;
    while ($row = $topStudentsResult->fetch_assoc()) {
      echo "<tr>
              <td>{$rank}</td>
              <td>{$row['name']}</td>
              <td>{$row['course']}</td>
              <td>" . number_format($row['avg_score'], 2) . "</td>
            </tr>";
      $rank++;
    }
    ?>
  </table>

  <div style="display:flex; gap:40px; margin-top:40px;">
    <div style="width:45%;">
      <h3>Students per Course</h3>
      <canvas id="studentsPie"></canvas>
    </div>

    <div style="width:45%;">
      <h3>Average Score per Course</h3>
      <canvas id="avgBar"></canvas>
    </div>
  </div>

  <script>
    // Script Pie Chart
    const courseLabels = [
      <?php
      $courses = [];
      $counts = [];
      mysqli_data_seek($courseCountResult, 0);
      while ($row = $courseCountResult->fetch_assoc()) {
        $courses[] = $row['course'];
        $counts[] = $row['total_students'];
      }
      echo "'" . implode("','", $courses) . "'";
      ?>
    ];
    const studentCounts = [<?php echo implode(",", $counts); ?>];

    // Script Bar Chart
    const avgLabels = [
      <?php
      $avgCourses = [];
      $avgScores = [];
      mysqli_data_seek($avgPerCourseResult, 0);
      while ($row = $avgPerCourseResult->fetch_assoc()) {
        $avgCourses[] = $row['course'];
        $avgScores[] = round($row['avg_score'], 2);
      }
      echo "'" . implode("','", $avgCourses) . "'";
      ?>
    ];
    const avgScores = [<?php echo implode(",", $avgScores); ?>];

    // Style Pie Chart
    new Chart(document.getElementById('studentsPie'), {
      type: 'pie',
      data: {
        labels: courseLabels,
        datasets: [{
          label: 'Students per Course',
          data: studentCounts,
          backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4CAF50','#9C27B0']
        }]
      }
    });

    // Style Bar Chart
    new Chart(document.getElementById('avgBar'), {
      type: 'bar',
      data: {
        labels: avgLabels,
        datasets: [{
          label: 'Average Score',
          data: avgScores,
          backgroundColor: '#36A2EB'
        }]
      },
      options: {
        scales: { y: { beginAtZero: true } }
      }
    });
  </script>
</div>

</body>
</html>
