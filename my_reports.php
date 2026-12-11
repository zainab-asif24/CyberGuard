
<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT id, tracking_id, category, title, description,
               incident_date, evidence_file, severity, auto_severity,
               status, created_at
        FROM incidents
        WHERE user_id = ?
        ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

function severityColor($severity) {
    switch ($severity) {
        case 'CRITICAL': return 'danger';
        case 'HIGH': return 'warning';
        case 'MEDIUM': return 'info';
        default: return 'success';
    }
}

function statusColor($status) {
    switch ($status) {
        case 'Resolved': return 'success';
        case 'Rejected': return 'danger';
        case 'In Progress': return 'info';
        case 'Under Review': return 'warning';
        default: return 'primary';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Reports | CyberGuard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f4f7fc;
    font-family: 'Inter', sans-serif;
    color: #172b4d;
}

.navbar {
    background: #081b35;
    padding: 17px 0;
}

.brand {
    color: white;
    font-size: 22px;
    font-weight: 800;
    text-decoration: none;
}

.brand span {
    color: #42a5ff;
}

.nav-link-custom {
    color: #d5e3f5;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
}

.nav-link-custom:hover {
    color: white;
}

.hero {
    background: linear-gradient(120deg, #0a1e3b, #123e70);
    padding: 48px 0 65px;
    color: white;
}

.hero h1 {
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 10px;
}

.hero p {
    color: #c5d7ed;
    margin: 0;
}

.main-content {
    margin-top: -28px;
    padding-bottom: 60px;
}

.report-card {
    background: white;
    border: 1px solid #e7edf5;
    border-radius: 16px;
    box-shadow: 0 8px 28px rgba(18, 45, 80, 0.06);
    margin-bottom: 22px;
    overflow: hidden;
}

.report-card .card-body {
    padding: 27px;
}

.report-title {
    font-size: 19px;
    font-weight: 800;
    color: #102d50;
}

.tracking {
    display: inline-block;
    color: #1267b1;
    background: #edf6ff;
    padding: 8px 12px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 700;
    margin-top: 8px;
}

.section-label {
    color: #8291a7;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .7px;
    margin-bottom: 7px;
}

.detail-value {
    color: #263d5c;
    font-size: 14px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.info-box {
    background: #f7f9fc;
    border: 1px solid #edf1f6;
    border-radius: 11px;
    padding: 15px;
    height: 100%;
}

.badge {
    font-size: 11px;
    padding: 8px 11px;
    border-radius: 6px;
    font-weight: 700;
}

.btn-evidence {
    background: #eaf4ff;
    color: #1267b1;
    border: 1px solid #d5e9ff;
    font-size: 13px;
    font-weight: 700;
    border-radius: 8px;
    padding: 9px 14px;
    text-decoration: none;
}

.btn-evidence:hover {
    background: #1267b1;
    color: white;
}

.btn-dashboard {
    background: #2388e8;
    color: white;
    border: none;
    padding: 10px 17px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

.btn-dashboard:hover {
    background: #1473ca;
    color: white;
}

.empty-state {
    background: white;
    border: 1px solid #e7edf5;
    border-radius: 16px;
    padding: 55px 20px;
    text-align: center;
    box-shadow: 0 8px 28px rgba(18, 45, 80, 0.05);
}

.empty-icon {
    font-size: 42px;
    margin-bottom: 15px;
}

footer {
    color: #8190a5;
    text-align: center;
    padding: 25px 10px;
    font-size: 12px;
}

@media (max-width: 576px) {
    .hero h1 {
        font-size: 26px;
    }

    .report-card .card-body {
        padding: 20px;
    }
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="index.php" class="brand">Cyber<span>Guard</span></a>
        <a href="dashboard.php" class="nav-link-custom">← Back to Dashboard</a>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>My Incident Reports</h1>
        <p>View your submitted reports, severity levels and latest status updates.</p>
    </div>
</section>

<div class="container main-content">

<?php if (mysqli_num_rows($result) > 0): ?>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>

    <div class="report-card">
        <div class="card-body">

            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <h5 class="report-title mb-1">
                        <?php echo htmlspecialchars($row['title']); ?>
                    </h5>

                    <div class="tracking">
                        Tracking ID:
                        <?php echo htmlspecialchars($row['tracking_id']); ?>
                    </div>
                </div>

                <span class="badge bg-<?php echo statusColor($row['status']); ?>">
                    <?php echo htmlspecialchars($row['status']); ?>
                </span>
            </div>

            <hr class="my-4">

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="section-label">Category</div>
                        <div class="detail-value">
                            <?php echo htmlspecialchars($row['category']); ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="section-label">Incident Date</div>
                        <div class="detail-value">
                            <?php echo htmlspecialchars($row['incident_date']); ?>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-box">
                        <div class="section-label">Description</div>
                        <div class="detail-value">
                            <?php echo nl2br(htmlspecialchars($row['description'])); ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="section-label">Automatically Detected Severity</div>
                        <span class="badge bg-<?php echo severityColor($row['auto_severity']); ?>">
                            <?php echo htmlspecialchars($row['auto_severity']); ?>
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="section-label">Current Severity</div>
                        <span class="badge bg-<?php echo severityColor($row['severity']); ?>">
                            <?php echo htmlspecialchars($row['severity']); ?>
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="section-label">Submitted On</div>
                        <div class="detail-value">
                            <?php echo htmlspecialchars($row['created_at']); ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="section-label">Evidence</div>

                        <?php if (!empty($row['evidence_file'])): ?>
                            <a
                                href="uploads/<?php echo rawurlencode(basename($row['evidence_file'])); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-evidence"
                            >
                                View Evidence ↗
                            </a>
                        <?php else: ?>
                            <div class="detail-value">No evidence uploaded.</div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <?php endwhile; ?>

<?php else: ?>

    <div class="empty-state">
        <div class="empty-icon">📋</div>
        <h4 class="fw-bold">No Reports Yet</h4>
        <p class="text-muted mb-4">
            You have not submitted any incident reports yet.
        </p>
        <a href="report.php" class="btn-dashboard">Submit Your First Report</a>
    </div>

<?php endif; ?>

</div>

<footer>
    © <?php echo date('Y'); ?> CyberGuard. All rights reserved.
</footer>

</body>
</html>
