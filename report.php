
<?php
session_start();
require_once __DIR__ . '/config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$messageType = "";

if (isset($_POST['submit_report'])) {

    $user_id = $_SESSION['user_id'];
    $category = trim($_POST['incident_type'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $incident_date = $_POST['incident_date'] ?? '';
    $description = trim($_POST['description'] ?? '');

    $allowedTypes = [
        "Phishing Attack",
        "Account Hacking",
        "Online Financial Fraud",
        "Malware Attack",
        "Identity Theft",
        "Cyber Harassment",
        "Other"
    ];

    // Automatic Severity Detection
    $incidentText = strtolower($category . " " . $title . " " . $description);

    $criticalKeywords = [
        'large financial loss',
        'major financial loss',
        'multiple accounts hacked',
        'bank account emptied',
        'ongoing attack',
        'multiple victims',
        'ransomware'
    ];

    $highKeywords = [
        'money stolen',
        'financial loss',
        'unauthorized access',
        'account hacked',
        'identity stolen',
        'data stolen',
        'malware',
        'bank fraud'
    ];

    $mediumKeywords = [
        'suspicious link',
        'fake email',
        'phishing',
        'threatening messages',
        'suspicious activity'
    ];

    $severity = 'LOW';

    if (in_array($category, [
        'Account Hacking',
        'Online Financial Fraud',
        'Identity Theft',
        'Malware Attack'
    ], true)) {
        $severity = 'HIGH';

    } elseif (in_array($category, [
        'Phishing Attack',
        'Cyber Harassment'
    ], true)) {
        $severity = 'MEDIUM';
    }

    foreach ($criticalKeywords as $keyword) {
        if (strpos($incidentText, $keyword) !== false) {
            $severity = 'CRITICAL';
            break;
        }
    }

    if ($severity !== 'CRITICAL') {
        foreach ($highKeywords as $keyword) {
            if (strpos($incidentText, $keyword) !== false) {
                $severity = 'HIGH';
                break;
            }
        }
    }

    if ($severity === 'LOW') {
        foreach ($mediumKeywords as $keyword) {
            if (strpos($incidentText, $keyword) !== false) {
                $severity = 'MEDIUM';
                break;
            }
        }
    }

    // Form validation
    if (!in_array($category, $allowedTypes, true)) {

        $message = "Please select a valid incident category.";
        $messageType = "danger";

    } elseif (empty($title) || strlen($title) < 3) {

        $message = "Please enter a title with at least 3 characters.";
        $messageType = "danger";

    } elseif (
        empty($incident_date) ||
        $incident_date > date('Y-m-d')
    ) {

        $message = "Please select a valid incident date.";
        $messageType = "danger";

    } elseif (strlen($description) < 10) {

        $message = "Description must contain at least 10 characters.";
        $messageType = "danger";

    } else {

        $evidence = NULL;
        $uploadError = false;

        // Evidence upload
        if (
            isset($_FILES['evidence']) &&
            $_FILES['evidence']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['evidence']['error'] !== UPLOAD_ERR_OK) {

                $uploadError = true;
                $message = "Evidence upload failed.";

            } else {

                $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];

                $extension = strtolower(
                    pathinfo(
                        $_FILES['evidence']['name'],
                        PATHINFO_EXTENSION
                    )
                );

                if (
                    !in_array($extension, $allowedExtensions, true) ||
                    $_FILES['evidence']['size'] > 5 * 1024 * 1024
                ) {

                    $uploadError = true;
                    $message = "Only JPG, PNG and PDF files up to 5MB are allowed.";

                } else {

                    $uploadDir = __DIR__ . '/uploads/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

                    if (
                        move_uploaded_file(
                            $_FILES['evidence']['tmp_name'],
                            $uploadDir . $fileName
                        )
                    ) {

                        $evidence = $fileName;

                    } else {

                        $uploadError = true;
                        $message = "Could not save the evidence file.";
                    }
                }
            }
        }

        if (!$uploadError) {

            $tracking_id = 'CG-' . strtoupper(bin2hex(random_bytes(5)));

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO incidents
                (tracking_id, user_id, category, title, description,
                 incident_date, evidence_file, severity, auto_severity)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sisssssss",
                $tracking_id,
                $user_id,
                $category,
                $title,
                $description,
                $incident_date,
                $evidence,
                $severity,
                $severity
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Incident submitted successfully! Tracking ID: "
                    . $tracking_id . " | Automatically detected severity: "
                    . $severity;

                $messageType = "success";
                $_POST = [];

            } else {

                $message = "Report submission failed: "
                    . mysqli_stmt_error($stmt);

                $messageType = "danger";

                if (
                    $evidence !== NULL &&
                    file_exists(__DIR__ . '/uploads/' . $evidence)
                ) {
                    unlink(__DIR__ . '/uploads/' . $evidence);
                }
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Report Incident - CyberGuard</title>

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
    padding: 16px 0;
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

.back-btn {
    border: 1px solid rgba(255,255,255,0.5);
    color: white;
    border-radius: 8px;
    padding: 9px 15px;
    font-size: 13px;
    text-decoration: none;
    transition: 0.3s;
}

.back-btn:hover {
    background: white;
    color: #071b35;
}

.page-header {
    background: linear-gradient(120deg, #071b35, #0b3767, #1267b1);
    color: white;
    padding: 38px 30px;
    border-radius: 18px;
    margin-top: 35px;
    position: relative;
    overflow: hidden;
}

.page-header h1 {
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 10px;
}

.page-header p {
    color: #c8d9ed;
    font-size: 14px;
    margin: 0;
}

.report-container {
    max-width: 850px;
    margin: 30px auto 60px;
    background: white;
    padding: 40px;
    border-radius: 18px;
    border: 1px solid #edf1f6;
    box-shadow: 0 10px 35px rgba(10,35,70,0.06);
}

.form-heading {
    color: #102d50;
    font-size: 21px;
    font-weight: 800;
    margin-bottom: 8px;
}

.form-description {
    color: #8290a2;
    font-size: 13px;
    margin-bottom: 28px;
}

.form-label {
    font-weight: 600;
    color: #263d59;
    font-size: 13px;
    margin-bottom: 9px;
}

.form-control,
.form-select {
    padding: 13px 14px;
    border-radius: 10px;
    border: 1px solid #dce5ef;
    background: #f9fbfe;
    font-size: 14px;
}

.form-control:focus,
.form-select:focus {
    border-color: #1673c5;
    box-shadow: 0 0 0 4px rgba(22,115,197,0.10);
    background: white;
}

textarea.form-control {
    resize: vertical;
}

.info-box {
    background: #edf6ff;
    border: 1px solid #d7eaff;
    padding: 17px 20px;
    border-radius: 11px;
    color: #315c84;
    font-size: 13px;
    line-height: 1.7;
}

.info-box strong {
    color: #174d7d;
}

.file-note {
    font-size: 12px;
    color: #8290a2;
    margin-top: 8px;
}

.submit-btn {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(100deg, #1267b1, #08477f);
    color: white;
    font-weight: 700;
    font-size: 15px;
    transition: 0.3s;
    box-shadow: 0 8px 20px rgba(18,103,177,0.18);
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 25px rgba(18,103,177,0.25);
}

footer {
    background: #071b35;
    color: white;
    padding: 25px 15px;
    text-align: center;
}

footer h5 {
    font-weight: 800;
}

footer p {
    color: #a9c5e2;
    font-size: 12px;
}

@media (max-width: 576px) {

    .page-header {
        padding: 30px 22px;
    }

    .page-header h1 {
        font-size: 25px;
    }

    .report-container {
        padding: 25px 20px;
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

        <a href="dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>

</nav>

<div class="container">

    <div class="page-header">

        <h1>Report Cyber Incident</h1>

        <p>
            Help us understand the incident by providing accurate details.
            Your report matters.
        </p>

    </div>

    <div class="report-container">

        <h2 class="form-heading">
            Incident Information
        </h2>

        <p class="form-description">
            Complete the form below to submit your cyber security complaint.
        </p>

        <?php if (!empty($message)) { ?>

            <div class="alert alert-<?php echo htmlspecialchars($messageType); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-4">

                <label class="form-label">Incident Type</label>

                <select name="incident_type" class="form-select" required>

                    <option value="">Select Incident Type</option>

                    <?php
                    $categories = [
                        "Phishing Attack",
                        "Account Hacking",
                        "Online Financial Fraud",
                        "Malware Attack",
                        "Identity Theft",
                        "Cyber Harassment",
                        "Other"
                    ];

                    foreach ($categories as $item) {
                        $selected = (($_POST['incident_type'] ?? '') === $item) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($item) . '" ' . $selected . '>' . htmlspecialchars($item) . '</option>';
                    }
                    ?>

                </select>

            </div>

            <div class="mb-4">

                <label class="form-label">Incident Title</label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="Enter a short incident title"
                    minlength="3"
                    value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                    required
                >

            </div>

            <div class="mb-4">

                <label class="form-label">Incident Date</label>

                <input
                    type="date"
                    name="incident_date"
                    class="form-control"
                    max="<?php echo date('Y-m-d'); ?>"
                    value="<?php echo htmlspecialchars($_POST['incident_date'] ?? ''); ?>"
                    required
                >

            </div>

            <div class="mb-4">

                <label class="form-label">Incident Description</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="5"
                    minlength="10"
                    placeholder="Explain what happened, when it happened, and any important details..."
                    required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>

            </div>

            <div class="info-box mb-4">

                <strong>🤖 Automatic Severity Detection</strong><br>

                The system will analyse your incident category and
                description using predefined rules and keywords to
                determine its severity level.

            </div>

            <div class="mb-4">

                <label class="form-label">Upload Evidence (Optional)</label>

                <input
                    type="file"
                    name="evidence"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.pdf"
                >

                <div class="file-note">
                    Accepted formats: JPG, JPEG, PNG and PDF.
                    Maximum file size: 5MB.
                </div>

            </div>

            <button type="submit" name="submit_report" class="submit-btn">
                Submit Incident Report →
            </button>

        </form>

    </div>

</div>

<footer>

    <h5>🛡 CyberGuard</h5>

    <p class="mb-0">
        Cyber Incident Reporting System © 2026
    </p>

</footer>

</body>
</html>
