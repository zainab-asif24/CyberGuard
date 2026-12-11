
<?php
session_start();

require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['full_name'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - CyberGuard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f7fc;
            font-family: 'Inter', sans-serif;
            color: #263d59;
        }

        .navbar {
            background: #071b35;
            padding: 17px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: 800;
            color: white !important;
        }

        .navbar-brand span {
            color: #65b5ff;
        }

        .welcome-section {
            margin-top: 35px;
            background: linear-gradient(120deg, #071b35, #0b3767, #1267b1);
            padding: 45px;
            border-radius: 20px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(18,103,177,0.15);
        }

        .welcome-section::after {
            content: "🛡";
            position: absolute;
            right: 65px;
            top: 20px;
            font-size: 125px;
            opacity: 0.12;
        }

        .welcome-section h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .welcome-section p {
            color: #d0e2f5;
            font-size: 14px;
            margin-bottom: 0;
            position: relative;
            z-index: 1;
        }

        .section-heading {
            color: #102d50;
            font-size: 24px;
            font-weight: 800;
            margin-top: 45px;
            margin-bottom: 8px;
        }

        .section-subtitle {
            color: #8290a2;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .dashboard-card {
            background: white;
            padding: 30px 25px;
            border-radius: 16px;
            text-align: center;
            height: 100%;
            border: 1px solid #edf1f6;
            box-shadow: 0 7px 25px rgba(10,35,70,0.05);
            transition: 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(10,35,70,0.11);
            border-color: #c9e2fa;
        }

        .dashboard-icon {
            width: 75px;
            height: 75px;
            border-radius: 20px;
            background: #edf6ff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 34px;
            margin: 0 auto 20px;
        }

        .dashboard-card h4 {
            color: #102d50;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .dashboard-card p {
            color: #8290a2;
            font-size: 13px;
            line-height: 1.7;
            min-height: 45px;
        }

        .dashboard-btn {
            background: linear-gradient(100deg, #1267b1, #08477f);
            color: white;
            padding: 11px 22px;
            border-radius: 9px;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
            font-weight: 700;
            transition: 0.3s;
        }

        .dashboard-btn:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(18,103,177,0.2);
        }

        .security-banner {
            background: #eaf4ff;
            border: 1px solid #d7eaff;
            border-radius: 13px;
            padding: 20px 25px;
            margin-top: 35px;
            color: #315c84;
            font-size: 13px;
        }

        footer {
            background: #071b35;
            color: white;
            padding: 25px 15px;
            margin-top: 65px;
        }

        footer h5 {
            font-weight: 800;
        }

        footer p {
            color: #a9c5e2;
            font-size: 12px;
        }

        @media (max-width: 576px) {

            .welcome-section {
                padding: 30px 22px;
            }

            .welcome-section h1 {
                font-size: 25px;
            }

            .welcome-section::after {
                right: 15px;
                top: 20px;
                font-size: 75px;
            }

            .navbar-brand {
                font-size: 20px;
            }

        }

    </style>

</head>

<body>

<nav class="navbar navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            🛡 Cyber<span>Guard</span>
        </a>

        <div class="d-flex align-items-center gap-3">

            <span class="text-white small d-none d-sm-inline">
                Welcome, <?php echo htmlspecialchars($name); ?>
            </span>

            <a href="logout.php" class="btn btn-outline-light btn-sm">
                Logout
            </a>

        </div>

    </div>

</nav>

<div class="container">

    <div class="welcome-section">

        <h1>
            Welcome, <?php echo htmlspecialchars($name); ?>!
        </h1>

        <p>
            Manage your cyber security incidents from one secure place.
            Your digital safety matters to us.
        </p>

    </div>

    <h2 class="section-heading">
        Your Dashboard
    </h2>

    <p class="section-subtitle">
        Choose an option below to manage your account and incident reports.
    </p>

    <div class="row g-4">

        <!-- Report Incident -->
        <div class="col-md-6 col-lg-4">

            <div class="dashboard-card">

                <div class="dashboard-icon">🚨</div>

                <h4>Report Incident</h4>

                <p>
                    Submit a new cyber security complaint and provide
                    details about the incident.
                </p>

                <a href="report.php" class="dashboard-btn">
                    Report Now →
                </a>

            </div>

        </div>

        <!-- My Reports -->
        <div class="col-md-6 col-lg-4">

            <div class="dashboard-card">

                <div class="dashboard-icon">📋</div>

                <h4>My Reports</h4>

                <p>
                    View all your submitted incident reports and
                    their current details.
                </p>

                <a href="my_reports.php" class="dashboard-btn">
                    View Reports →
                </a>

            </div>

        </div>

        <!-- Track Status -->
        <div class="col-md-6 col-lg-4">

            <div class="dashboard-card">

                <div class="dashboard-icon">🔍</div>

                <h4>Track Status</h4>

                <p>
                    Check the progress and current status of
                    your reported incidents.
                </p>

                <a href="track.php" class="dashboard-btn">
                    Track Now →
                </a>

            </div>

        </div>

        <!-- My Profile -->
        <div class="col-md-6 col-lg-4">

            <div class="dashboard-card">

                <div class="dashboard-icon">👤</div>

                <h4>My Profile</h4>

                <p>
                    View your personal account information
                    and registered details.
                </p>

                <a href="profile.php" class="dashboard-btn">
                    View Profile →
                </a>

            </div>

        </div>

    </div>

    <div class="security-banner">

        🔒 <strong>Your Security Matters!</strong>

        Keep your account credentials private and use CyberGuard
        to report suspicious cyber activities.

    </div>

</div>

<footer class="text-center">

    <h5>🛡 CyberGuard</h5>

    <p class="mb-0">
        Cyber Incident Reporting System © 2026
    </p>

</footer>

</body>
</html>
