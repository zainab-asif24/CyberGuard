
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();

require_once __DIR__ . '/config/db.php';

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {

        $message = "Please enter email and password.";

    } else {

        $sql = "SELECT id, full_name, email, password, role
                FROM users
                WHERE email = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            die("Database query error: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($user = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: dashboard.php");
                }

                exit();

            } else {
                $message = "Incorrect email or password.";
            }

        } else {
            $message = "Account not found. Please register first.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - CyberGuard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background: #f3f7fc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 610px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 20px 60px rgba(10, 35, 70, 0.13);
        }

        .login-left {
            background: linear-gradient(145deg, #071b35, #0b3767, #1267b1);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
            right: -130px;
            top: 100px;
        }

        .login-left::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
            right: -80px;
            top: 150px;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            position: relative;
            z-index: 2;
        }

        .brand span {
            color: #65b5ff;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-content h1 {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        .welcome-content p {
            color: #c8d9ed;
            line-height: 1.8;
            font-size: 14px;
        }

        .security-icon {
            width: 95px;
            height: 95px;
            border-radius: 25px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            margin-bottom: 30px;
        }

        .left-footer {
            color: #a9c5e2;
            font-size: 12px;
            position: relative;
            z-index: 2;
        }

        .login-right {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading h2 {
            color: #102d50;
            font-weight: 800;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .form-heading p {
            color: #7b8a9e;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .form-label {
            color: #263d59;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .form-control {
            height: 52px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 14px;
            background: #f9fbfe;
        }

        .form-control:focus {
            border-color: #1673c5;
            box-shadow: 0 0 0 4px rgba(22,115,197,0.10);
            background: white;
        }

        .login-btn {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(100deg, #1267b1, #08477f);
            color: white;
            font-weight: 700;
            font-size: 15px;
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(18,103,177,0.2);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(18,103,177,0.3);
        }

        .register-text {
            color: #7b8a9e;
            font-size: 13px;
            text-align: center;
            margin-top: 28px;
        }

        .register-text a,
        .back-home {
            color: #1267b1;
            font-weight: 700;
            text-decoration: none;
        }

        .register-text a:hover,
        .back-home:hover {
            color: #08477f;
            text-decoration: underline;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
        }

        .security-note {
            background: #f0f6fd;
            padding: 13px;
            border-radius: 9px;
            color: #52708e;
            font-size: 12px;
            margin-top: 28px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .login-left {
                padding: 30px;
                min-height: 280px;
            }

            .welcome-content h1 {
                font-size: 27px;
            }

            .security-icon {
                width: 65px;
                height: 65px;
                font-size: 32px;
                margin-bottom: 18px;
            }

            .left-footer {
                margin-top: 25px;
            }

            .login-right {
                padding: 40px 28px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-left">

        <div class="brand">
            🛡 Cyber<span>Guard</span>
        </div>

        <div class="welcome-content">

            <div class="security-icon">
                🛡️
            </div>

            <h1>Your Digital Safety Starts Here.</h1>

            <p>
                Access your CyberGuard account to report cyber incidents,
                monitor your reports, and stay informed about your
                digital security.
            </p>

        </div>

        <div class="left-footer">
            © 2026 CyberGuard. Protecting the Digital World.
        </div>

    </div>

    <div class="login-right">

        <div class="form-heading">

            <h2>Welcome Back!</h2>

            <p>
                Sign in to continue to your CyberGuard account.
            </p>

        </div>

        <?php if (!empty($message)) { ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <div class="mb-4">

                <label class="form-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required
                >

            </div>

            <div class="mb-4">

                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                >

            </div>

            <button type="submit" name="login" class="login-btn">
                Sign In →
            </button>

        </form>

        <div class="register-text">
            Don't have an account?
            <a href="register.php">Create Account</a>
        </div>

        <a href="index.php" class="back-home">
            ← Back to Home
        </a>

        <div class="security-note">
            🔒 Your account information is protected.
        </div>

    </div>

</div>

</body>
</html>
