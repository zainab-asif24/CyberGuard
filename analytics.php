
<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied! Admin only.");
}

// Total incidents
$totalResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM incidents");
$totalReports = mysqli_fetch_assoc($totalResult)['total'];

// Category analysis
$categoryResult = mysqli_query($conn,
    "SELECT category, COUNT(*) AS total
     FROM incidents
     GROUP BY category"
);

$categoryLabels = [];
$categoryData = [];

while ($row = mysqli_fetch_assoc($categoryResult)) {
    $categoryLabels[] = $row['category'];
    $categoryData[] = (int)$row['total'];
}

// Severity analysis
$severityResult = mysqli_query($conn,
    "SELECT severity, COUNT(*) AS total
     FROM incidents
     GROUP BY severity"
);

$severityLabels = [];
$severityData = [];

while ($row = mysqli_fetch_assoc($severityResult)) {
    $severityLabels[] = $row['severity'];
    $severityData[] = (int)$row['total'];
}

// Status analysis
$statusResult = mysqli_query($conn,
    "SELECT status, COUNT(*) AS total
     FROM incidents
     GROUP BY status"
);

$statusLabels = [];
$statusData = [];

while ($row = mysqli_fetch_assoc($statusResult)) {
    $statusLabels[] = $row['status'];
    $statusData[] = (int)$row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Analytics - CyberGuard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    background: #f1f4f9;
    font-family: Arial, sans-serif;
}

.navbar {
    background: #071d36;
    padding: 15px;
}

.navbar-brand {
    font-size: 23px;
    font-weight: bold;
}

.page-title {
    color: #102d50;
    font-weight: bold;
}

.stat-card, .chart-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.06);
}

.stat-card h3 {
    color: #1267b1;
    font-size: 32px;
    font-weight: bold;
}

.chart-card {
    height: 100%;
}

.chart-container {
    position: relative;
    height: 320px;
}
</style>

</head>

<body>

<nav class="navbar navbar-dark">
<div class="container-fluid">

<a class="navbar-brand" href="admin.php">
🛡 CyberGuard Admin
</a>

<div>
<a href="admin.php" class="btn btn-outline-light me-2">
Admin Dashboard
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>
</div>

</div>
</nav>

<div class="container-fluid py-4 px-4">

<h2 class="page-title mb-2">Incident Analytics Dashboard</h2>

<p class="text-muted mb-4">
Visual analysis of reported cyber incidents.
</p>

<div class="row mb-4">

<div class="col-md-4">
<div class="stat-card">
<h3><?php echo (int)$totalReports; ?></h3>
<p class="text-muted mb-0">Total Cyber Incidents</p>
</div>
</div>

</div>

<div class="row g-4">

<div class="col-lg-6">
<div class="chart-card">
<h5 class="mb-3">Category-wise Incidents</h5>
<div class="chart-container">
<canvas id="categoryChart"></canvas>
</div>
</div>
</div>

<div class="col-lg-6">
<div class="chart-card">
<h5 class="mb-3">Severity Analysis</h5>
<div class="chart-container">
<canvas id="severityChart"></canvas>
</div>
</div>
</div>

<div class="col-lg-6">
<div class="chart-card">
<h5 class="mb-3">Incident Status Analysis</h5>
<div class="chart-container">
<canvas id="statusChart"></canvas>
</div>
</div>
</div>

</div>

</div>

<script>

const categoryLabels = <?php echo json_encode($categoryLabels); ?>;
const categoryData = <?php echo json_encode($categoryData); ?>;

const severityLabels = <?php echo json_encode($severityLabels); ?>;
const severityData = <?php echo json_encode($severityData); ?>;

const statusLabels = <?php echo json_encode($statusLabels); ?>;
const statusData = <?php echo json_encode($statusData); ?>;

// Category Chart
new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: categoryLabels,
        datasets: [{
            label: 'Number of Incidents',
            data: categoryData,
            backgroundColor: '#2878b5'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});

// Severity Chart
new Chart(document.getElementById('severityChart'), {
    type: 'doughnut',
    data: {
        labels: severityLabels,
        datasets: [{
            data: severityData,
            backgroundColor: [
                '#198754',
                '#0dcaf0',
                '#ffc107',
                '#dc3545'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// Status Chart
new Chart(document.getElementById('statusChart'), {
    type: 'pie',
    data: {
        labels: statusLabels,
        datasets: [{
            data: statusData,
            backgroundColor: [
                '#0d6efd',
                '#ffc107',
                '#0dcaf0',
                '#198754',
                '#dc3545'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

</script>

</body>
</html>
