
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

$message = "";
$messageType = "";

$allowedStatuses = [
    'Pending',
    'Under Review',
    'In Progress',
    'Resolved',
    'Rejected'
];

$categories = [
    'Phishing Attack',
    'Account Hacking',
    'Online Financial Fraud',
    'Malware Attack',
    'Identity Theft',
    'Cyber Harassment',
    'Other'
];

$severities = ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'];

// Update incident status
if (isset($_POST['update_status'])) {

    $incident_id = (int) $_POST['incident_id'];
    $status = $_POST['status'];

    if ($incident_id > 0 && in_array($status, $allowedStatuses, true)) {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE incidents SET status = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $status, $incident_id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Incident status updated successfully!";
            $messageType = "success";
        } else {
            $message = "Could not update incident status.";
            $messageType = "danger";
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Invalid status selected.";
        $messageType = "danger";
    }
}

// Dashboard statistics
$totalResult = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM incidents"
);
$totalReports = mysqli_fetch_assoc($totalResult)['total'];

$pendingResult = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM incidents WHERE status = 'Pending'"
);
$pendingReports = mysqli_fetch_assoc($pendingResult)['total'];

$reviewResult = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM incidents WHERE status = 'Under Review'"
);
$reviewReports = mysqli_fetch_assoc($reviewResult)['total'];

$criticalResult = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM incidents WHERE severity = 'CRITICAL'"
);
$criticalReports = mysqli_fetch_assoc($criticalResult)['total'];

// Search and filter values
$search = trim($_GET['search'] ?? '');
$category = $_GET['category'] ?? '';
$severity = $_GET['severity'] ?? '';
$statusFilter = $_GET['status'] ?? '';

$where = [];

if ($search !== '') {
    $safeSearch = mysqli_real_escape_string($conn, $search);
    $where[] = "(incidents.tracking_id LIKE '%$safeSearch%'
                OR incidents.title LIKE '%$safeSearch%')";
}

if (in_array($category, $categories, true)) {
    $safeCategory = mysqli_real_escape_string($conn, $category);
    $where[] = "incidents.category = '$safeCategory'";
}

if (in_array($severity, $severities, true)) {
    $safeSeverity = mysqli_real_escape_string($conn, $severity);
    $where[] = "incidents.severity = '$safeSeverity'";
}

if (in_array($statusFilter, $allowedStatuses, true)) {
    $safeStatus = mysqli_real_escape_string($conn, $statusFilter);
    $where[] = "incidents.status = '$safeStatus'";
}

// Get incident reports
$sql = "SELECT incidents.*, users.full_name, users.email
        FROM incidents
        LEFT JOIN users ON incidents.user_id = users.id";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY
          FIELD(incidents.severity, 'CRITICAL', 'HIGH', 'MEDIUM', 'LOW'),
          incidents.created_at DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Reports query error: " . mysqli_error($conn));
}

function severityColor($severity) {
    switch ($severity) {
        case 'CRITICAL': return 'danger';
        case 'HIGH': return 'warning';
        case 'MEDIUM': return 'info';
        default: return 'success';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Panel - CyberGuard</title>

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

.navbar-brand {
    font-size: 23px;
    font-weight: bold;
}

.page-title {
    color: #102d50;
    font-weight: bold;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.06);
    height: 100%;
}

.stat-card h3 {
    font-size: 30px;
    font-weight: bold;
    color: #1267b1;
}

.stat-card p {
    color: #64748b;
    margin-bottom: 0;
}

.report-card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    margin-bottom: 18px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}

.table th {
    background: #eaf0f7;
    color: #102d50;
    white-space: nowrap;
}

.status-form {
    min-width: 220px;
}

.priority-row {
    background: #fff4f4;
}

.filter-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 18px;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark">
<div class="container-fluid">

<a class="navbar-brand" href="admin.php">
🛡 CyberGuard Admin
</a>

<div class="d-flex flex-wrap gap-2">

<a href="analytics.php" class="btn btn-warning">
📊 Analytics
</a>

<a href="dashboard.php" class="btn btn-outline-light">
User Dashboard
</a>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>
</div>
</nav>

<div class="container-fluid py-4 px-4">

<h2 class="page-title mb-4">Admin Dashboard</h2>

<p class="text-muted">
Welcome,
<?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Admin'); ?>.
Manage all reported cyber incidents here.
</p>

<?php if (!empty($message)) { ?>
<div class="alert alert-<?php echo htmlspecialchars($messageType); ?>">
<?php echo htmlspecialchars($message); ?>
</div>
<?php } ?>

<!-- Statistics -->

<div class="row g-3 mb-4">

<div class="col-md-3">
<div class="stat-card">
<h3><?php echo $totalReports; ?></h3>
<p>Total Reports</p>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h3><?php echo $pendingReports; ?></h3>
<p>Pending Reports</p>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h3><?php echo $reviewReports; ?></h3>
<p>Under Review</p>
</div>
</div>

<div class="col-md-3">
<div class="stat-card">
<h3><?php echo $criticalReports; ?></h3>
<p>Critical Incidents</p>
</div>
</div>

</div>

<!-- Search and Filters -->

<div class="report-card">

<h4 class="mb-3">Search & Filter Incidents</h4>

<form method="GET" action="admin.php">

<div class="filter-box">

<div class="row g-3">

<div class="col-md-3">
<label class="form-label">Search Tracking ID or Title</label>
<input type="text" name="search"
class="form-control"
placeholder="Enter tracking ID or title"
value="<?php echo htmlspecialchars($search); ?>">
</div>

<div class="col-md-3">
<label class="form-label">Category</label>
<select name="category" class="form-select">
<option value="">All Categories</option>

<?php foreach ($categories as $cat) { ?>
<option value="<?php echo htmlspecialchars($cat); ?>"
<?php if ($category === $cat) echo 'selected'; ?>>
<?php echo htmlspecialchars($cat); ?>
</option>
<?php } ?>

</select>
</div>

<div class="col-md-2">
<label class="form-label">Severity</label>
<select name="severity" class="form-select">
<option value="">All Severities</option>

<?php foreach ($severities as $sev) { ?>
<option value="<?php echo $sev; ?>"
<?php if ($severity === $sev) echo 'selected'; ?>>
<?php echo $sev; ?>
</option>
<?php } ?>

</select>
</div>

<div class="col-md-2">
<label class="form-label">Status</label>
<select name="status" class="form-select">
<option value="">All Statuses</option>

<?php foreach ($allowedStatuses as $st) { ?>
<option value="<?php echo htmlspecialchars($st); ?>"
<?php if ($statusFilter === $st) echo 'selected'; ?>>
<?php echo htmlspecialchars($st); ?>
</option>
<?php } ?>

</select>
</div>

<div class="col-md-2 d-flex align-items-end gap-2">
<button type="submit" class="btn btn-primary">
Search
</button>

<a href="admin.php" class="btn btn-secondary">
Reset
</a>
</div>

</div>
</div>
</form>
</div>

<!-- All Reports -->

<div class="report-card">

<h4 class="mb-2">All Incident Reports</h4>

<p class="text-muted">
Reports are arranged by priority:
CRITICAL → HIGH → MEDIUM → LOW.
</p>

<p>
<strong>Matching Reports:</strong>
<?php echo mysqli_num_rows($result); ?>
</p>

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead>
<tr>
<th>ID</th>
<th>Tracking ID</th>
<th>User</th>
<th>Category</th>
<th>Title</th>
<th>Date</th>
<th>Auto Severity</th>
<th>Current Severity</th>
<th>Status</th>
<th>View Details</th>
<th>Update Status</th>
</tr>
</thead>

<tbody>

<?php if (mysqli_num_rows($result) > 0) { ?>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr class="<?php echo ($row['severity'] === 'CRITICAL') ? 'priority-row' : ''; ?>">

<td><?php echo (int)$row['id']; ?></td>

<td><?php echo htmlspecialchars($row['tracking_id']); ?></td>

<td>
<?php echo htmlspecialchars($row['full_name'] ?? 'Unknown'); ?>
<br>
<small><?php echo htmlspecialchars($row['email'] ?? ''); ?></small>
</td>

<td><?php echo htmlspecialchars($row['category']); ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td><?php echo htmlspecialchars($row['incident_date']); ?></td>

<td>
<span class="badge bg-<?php echo severityColor($row['auto_severity'] ?? 'LOW'); ?>">
<?php echo htmlspecialchars($row['auto_severity'] ?? 'LOW'); ?>
</span>
</td>

<td>
<span class="badge bg-<?php echo severityColor($row['severity']); ?>">
<?php echo htmlspecialchars($row['severity']); ?>
</span>
</td>

<td>
<span class="badge bg-primary">
<?php echo htmlspecialchars($row['status']); ?>
</span>
</td>

<td>
<a href="incident_details.php?id=<?php echo (int)$row['id']; ?>"
class="btn btn-sm btn-info text-white">
View Details
</a>
</td>

<td>
<form method="POST" action="admin.php" class="status-form d-flex gap-2">

<input type="hidden" name="incident_id"
value="<?php echo (int)$row['id']; ?>">

<select name="status" class="form-select form-select-sm">

<?php foreach ($allowedStatuses as $st) { ?>
<option value="<?php echo htmlspecialchars($st); ?>"
<?php if ($row['status'] === $st) echo 'selected'; ?>>
<?php echo htmlspecialchars($st); ?>
</option>
<?php } ?>

</select>

<button type="submit" name="update_status"
class="btn btn-sm btn-primary">
Update
</button>

</form>
</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="11" class="text-center">
No matching incident reports found.
</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>

</body>
</html>
