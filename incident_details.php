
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

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid incident ID.");
}

$incident_id = (int) $_GET['id'];

$sql = "SELECT incidents.*, users.full_name, users.email
        FROM incidents
        LEFT JOIN users ON incidents.user_id = users.id
        WHERE incidents.id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $incident_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$incident = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$incident) {
    die("Incident not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Incident Details - CyberGuard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f1f4f9;
    font-family: Arial, sans-serif;
}

.navbar {
    background: #071d36;
    padding: 15px;
}

.details-card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.06);
}

.detail-item {
    margin-bottom: 20px;
}

.detail-item strong {
    color: #102d50;
}

.description {
    background: #f1f4f9;
    padding: 15px;
    border-radius: 8px;
    white-space: pre-wrap;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark">
<div class="container">
<a class="navbar-brand fw-bold" href="admin.php">
🛡 CyberGuard Admin
</a>

<a href="admin.php" class="btn btn-outline-light">
Back to Dashboard
</a>
</div>
</nav>

<div class="container py-5">

<div class="details-card">

<h2 class="mb-4">Incident Details</h2>

<div class="row">

<div class="col-md-6 detail-item">
<strong>Tracking ID:</strong><br>
<?php echo htmlspecialchars($incident['tracking_id']); ?>
</div>

<div class="col-md-6 detail-item">
<strong>Reported By:</strong><br>
<?php echo htmlspecialchars($incident['full_name'] ?? 'Unknown'); ?>
</div>

<div class="col-md-6 detail-item">
<strong>Email:</strong><br>
<?php echo htmlspecialchars($incident['email'] ?? ''); ?>
</div>

<div class="col-md-6 detail-item">
<strong>Category:</strong><br>
<?php echo htmlspecialchars($incident['category']); ?>
</div>

<div class="col-md-6 detail-item">
<strong>Incident Title:</strong><br>
<?php echo htmlspecialchars($incident['title']); ?>
</div>

<div class="col-md-6 detail-item">
<strong>Incident Date:</strong><br>
<?php echo htmlspecialchars($incident['incident_date']); ?>
</div>

<div class="col-md-6 detail-item">
<strong>Severity:</strong><br>
<span class="badge bg-danger">
<?php echo htmlspecialchars($incident['severity']); ?>
</span>
</div>

<div class="col-md-6 detail-item">
<strong>Current Status:</strong><br>
<span class="badge bg-primary">
<?php echo htmlspecialchars($incident['status']); ?>
</span>
</div>

<div class="col-12 detail-item">
<strong>Complete Description:</strong>

<div class="description mt-2"><?php
echo htmlspecialchars($incident['description']);
?></div>
</div>

<div class="col-12 detail-item">

<strong>Evidence File:</strong><br>

<?php if (!empty($incident['evidence_file'])) { ?>

<a href="uploads/<?php echo rawurlencode(basename($incident['evidence_file'])); ?>"
target="_blank" class="btn btn-success btn-sm mt-2">
View / Download Evidence
</a>

<?php } else { ?>

<p class="text-muted mt-2">No evidence uploaded.</p>

<?php } ?>

</div>

</div>

<a href="admin.php" class="btn btn-primary mt-3">
Back to Admin Dashboard
</a>

</div>
</div>

</body>
</html>
