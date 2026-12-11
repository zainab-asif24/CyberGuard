
<?php
session_start();
require_once __DIR__ . '/config/db.php';

$result = null;
$message = "";
$tracking_id = "";

if (isset($_POST['track'])) {
    $tracking_id = trim($_POST['tracking_id'] ?? '');

    if ($tracking_id !== '') {
        $stmt = mysqli_prepare($conn, "SELECT tracking_id, category, title, description, incident_date, severity, status, created_at FROM incidents WHERE tracking_id = ?");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $tracking_id);
            mysqli_stmt_execute($stmt);

            $query = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($query) > 0) {
                $result = mysqli_fetch_assoc($query);
            } else {
                $message = "No incident found. Please check your Tracking ID.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $message = "Something went wrong. Please try again.";
        }
    } else {
        $message = "Please enter your Tracking ID.";
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$status = $result['status'] ?? '';
$statusClass = 'secondary';

if ($status === 'Resolved') {
    $statusClass = 'success';
} elseif ($status === 'In Progress') {
    $statusClass = 'primary';
} elseif ($status === 'Under Review') {
    $statusClass = 'warning';
} elseif ($status === 'Pending') {
    $statusClass = 'secondary';
} elseif ($status === 'Rejected') {
    $statusClass = 'danger';
}

$severity = $result['severity'] ?? '';
$severityClass = 'success';

if ($severity === 'MEDIUM') {
    $severityClass = 'warning';
} elseif ($severity === 'HIGH' || $severity === 'CRITICAL') {
    $severityClass = 'danger';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Track Incident | CyberGuard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fc;
            color: #172554;
        }

        .navbar {
            background: #071b3a;
            padding: 17px 0;
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            font-weight: 800;
        }

        .navbar-brand:hover {
            color: #60a5fa;
        }

        .nav-link {
            color: #dbeafe;
            margin-left: 20px;
            font-weight: 500;
        }

        .nav-link:hover {
            color: #60a5fa;
        }

        .hero {
            background: linear-gradient(135deg, #071b3a, #123d75);
            padding: 75px 20px 125px;
            text-align: center;
            color: white;
            position: relative;
        }

        .hero h1 {
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .hero p {
            color: #cbdcf5;
            font-size: 15px;
        }

        .tracking-wrapper {
            max-width: 850px;
            margin: -75px auto 60px;
            padding: 0 18px;
            position: relative;
            z-index: 2;
        }

        .tracking-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 45px rgba(7, 27, 58, 0.12);
        }

        .tracking-icon {
            width: 65px;
            height: 65px;
            background: #e8f1ff;
            color: #1455a0;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 18px;
        }

        .tracking-card h3 {
            font-weight: 700;
            color: #102c54;
        }

        .tracking-card .subtitle {
            color: #718096;
            font-size: 14px;
        }

        .form-control {
            padding: 15px;
            border: 1px solid #dce5f1;
            border-radius: 10px;
            background: #f9fbff;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .track-btn {
            background: linear-gradient(135deg, #1455a0, #2563eb);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
        }

        .track-btn:hover {
            background: #071b3a;
            color: white;
            transform: translateY(-2px);
        }

        .details-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            margin-top: 28px;
            box-shadow: 0 10px 30px rgba(7, 27, 58, 0.08);
        }

        .details-heading {
            font-weight: 700;
            color: #102c54;
            border-bottom: 1px solid #e5eaf2;
            padding-bottom: 18px;
            margin-bottom: 20px;
        }

        .detail-item {
            background: #f7f9fd;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 14px;
            height: 100%;
        }

        .detail-label {
            color: #718096;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .detail-value {
            color: #172554;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .description-box {
            background: #f7f9fd;
            padding: 18px;
            border-radius: 10px;
            margin-top: 5px;
        }

        .badge {
            padding: 9px 13px;
            font-size: 12px;
        }

        .back-btn {
            display: inline-block;
            text-decoration: none;
            color: #1455a0;
            font-weight: 600;
            margin-top: 25px;
        }

        .back-btn:hover {
            color: #071b3a;
        }

        .info-text {
            color: #718096;
            font-size: 12px;
            margin-top: 15px;
        }

        footer {
            background: #071b3a;
            color: #b8c9df;
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        @media(max-width: 576px) {
            .hero h1 {
                font-size: 29px;
            }

            .tracking-card {
                padding: 25px 20px;
            }

            .details-card {
                padding: 22px 17px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="index.php">CyberGuard</a>

        <button class="navbar-toggler bg-light" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="index.php#services">Services</a>
                <a class="nav-link" href="login.php">Login</a>
                <a class="nav-link" href="report.php">Report Incident</a>
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <h1>Track Your Incident</h1>
    <p>Stay informed. Check the latest status of your reported cyber incident.</p>
</section>

<div class="tracking-wrapper">

    <div class="tracking-card text-center">

        <div class="tracking-icon">🔍</div>

        <h3>Incident Tracking</h3>

        <p class="subtitle mb-4">
            Enter your unique Tracking ID to check your incident details and current status.
        </p>

        <form method="POST">

            <div class="text-start mb-3">
                <label class="form-label fw-semibold">Your Tracking ID</label>

                <input
                    type="text"
                    name="tracking_id"
                    class="form-control"
                    placeholder="Example: CG-7B326BE78D"
                    value="<?php echo e($tracking_id); ?>"
                    required
                >
            </div>

            <button type="submit" name="track" class="btn track-btn w-100">
                🔍 Track My Incident
            </button>

        </form>

        <p class="info-text">
            Your Tracking ID was provided when you submitted your incident report.
        </p>

        <?php if ($message !== ""): ?>
            <div class="alert alert-danger mt-4 mb-0">
                <?php echo e($message); ?>
            </div>
        <?php endif; ?>

    </div>

    <?php if ($result): ?>

        <div class="details-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h4 class="details-heading mb-0">Incident Details</h4>

                <span class="badge bg-<?php echo e($statusClass); ?>">
                    <?php echo e($result['status']); ?>
                </span>
            </div>

            <div class="row mt-3">

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">Tracking ID</div>
                        <div class="detail-value"><?php echo e($result['tracking_id']); ?></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">Incident Category</div>
                        <div class="detail-value"><?php echo e($result['category']); ?></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">Incident Title</div>
                        <div class="detail-value"><?php echo e($result['title']); ?></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">Incident Date</div>
                        <div class="detail-value"><?php echo e($result['incident_date']); ?></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">Severity Level</div>
                        <div class="detail-value">
                            <span class="badge bg-<?php echo e($severityClass); ?>">
                                <?php echo e($severity); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="detail-item">
                        <div class="detail-label">Reported On</div>
                        <div class="detail-value"><?php echo e($result['created_at']); ?></div>
                    </div>
                </div>

            </div>

            <div class="description-box">
                <div class="detail-label">Incident Description</div>
                <div class="detail-value fw-normal">
                    <?php echo nl2br(e($result['description'])); ?>
                </div>
            </div>

            <div class="mt-4">
                <div class="detail-label mb-2">Current Incident Status</div>

                <span class="badge bg-<?php echo e($statusClass); ?> fs-6">
                    <?php echo e($result['status']); ?>
                </span>
            </div>

        </div>

    <?php endif; ?>

    <div class="text-center">
        <a href="index.php" class="back-btn">← Back to Home</a>
    </div>

</div>

<footer>
    © 2026 CyberGuard | Cyber Incident Reporting System
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
