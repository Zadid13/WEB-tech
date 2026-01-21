<?php
require_once "../config/db.php";
$db = new Database();
$conn = $db->connect();

/* Fetch role statistics */
$sql = "
  SELECT role, COUNT(*) as total
  FROM users
  WHERE role IN ('teacher', 'student')
  GROUP BY role
";

$result = $conn->query($sql);

$teacherCount = 0;
$studentCount = 0;

while ($row = $result->fetch_assoc()) {
  if ($row['role'] === 'teacher') {
    $teacherCount = $row['total'];
  }
  if ($row['role'] === 'student') {
    $studentCount = $row['total'];
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>User Statistics</title>


  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="../css/statistics.css">
 
</head>
<body>

<button class="back-btn" onclick="history.back()">⬅ Back</button>

<h2>User Statistics</h2>

<div class="stats-box">
  <div class="card">
    <h3>Teachers</h3>
    <p><?php echo $teacherCount; ?></p>
  </div>

  <div class="card">
    <h3>Students</h3>
    <p><?php echo $studentCount; ?></p>
  </div>
</div>

<div class="chart-box">
  <canvas id="roleChart"></canvas>
</div>

<script>
const ctx = document.getElementById('roleChart').getContext('2d');

new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Teachers', 'Students'],
    datasets: [{
      label: 'User Count',
      data: [<?php echo $teacherCount; ?>, <?php echo $studentCount; ?>],
      backgroundColor: ['#007bff', '#28a745'],
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          stepSize: 1
        }
      }
    }
  }
});
</script>

</body>
</html>
