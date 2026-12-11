
<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT full_name, email, role FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User account not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - CyberGuard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            🛡 CyberGuard
        </a>

        <a href="logout.php" class="btn btn-outline-light">
            Logout
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="card shadow mx-auto" style="max-width: 600px;">

        <div class="card-header bg-primary text-white text-center">
            <h3 class="mb-0">My Profile</h3>
        </div>

        <div class="card-body p-4">

            <div class="text-center mb-4">
                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                     style="width: 90px; height: 90px; font-size: 35px;">
                    👤
                </div>
            </div>

            <p><strong>Full Name:</strong>
                <?php echo htmlspecialchars($user['full_name']); ?>
            </p>

            <hr>

            <p><strong>Email Address:</strong>
                <?php echo htmlspecialchars($user['email']); ?>
            </p>

            <hr>

            <p><strong>Account Role:</strong>
                <span class="badge bg-success">
                    <?php echo htmlspecialchars($user['role']); ?>
                </span>
            </p>

            <hr>

            <a href="dashboard.php" class="btn btn-primary w-100">
                Back to Dashboard
            </a>

        </div>
    </div>

</div>

</body>
</html>
