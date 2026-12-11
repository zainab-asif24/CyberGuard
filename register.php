
<?php
require_once __DIR__ . '/config/db.php';

$message = "";
$messageType = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $rawPassword = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($rawPassword !== $confirmPassword) {

        $message = "Passwords do not match!";
        $messageType = "danger";

    } elseif (strlen($rawPassword) < 8) {

        $message = "Password must be at least 8 characters.";
        $messageType = "danger";

    } else {

        $password = password_hash($rawPassword, PASSWORD_DEFAULT);

        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);

        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) > 0) {

            $message = "This email is already registered.";
            $messageType = "danger";

        } else {

            $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'user')");

            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Registration successful! You can now login.";
                $messageType = "success";
            } else {
                $message = "Registration failed. Please try again.";
                $messageType = "danger";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - CyberGuard</title>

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

        .register-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 650px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 20px 60px rgba(10, 35, 70, 0.13);
        }

        .register-left {
            background: linear-gradient(145deg, #071b35, #0b3767, #1267b1);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .register-left::before {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
            right: -130px;
            top: 100px;
        }

        .register-left::after {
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

        .left-footer {
            color: #a9c5e2;
            font-size: 12px;
            position: relative;
            z-index: 2;
        }

        .register-right {
            padding: 45px 55px;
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
            margin-bottom: 25px;
        }

        .form-label {
            color: #263d59;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .form-control {
            height: 49px;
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

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #1267b1;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .register-btn {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(100deg, #1267b1, #08477f);
            color: white;
            font-weight: 700;
            font-size: 15px;
            margin-top: 8px;
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(18,103,177,0.2);
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(18,103,177,0.3);
        }

        .login-link {
            color: #7b8a9e;
            font-size: 13px;
            text-align: center;
            margin-top: 23px;
        }

        .login-link a,
        .back-home {
            color: #1267b1;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover,
        .back-home:hover {
            color: #08477f;
            text-decoration: underline;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
        }

        .security-note {
            background: #f0f6fd;
            padding: 12px;
            border-radius: 9px;
            color: #52708e;
            font-size: 12px;
            margin-top: 23px;
            text-align: center;
        }

        @media (max-width: 768px) {

            .register-wrapper {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .register-left {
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

            .register-right {
                padding: 35px 28px;
            }
        }

    </style>

</head>

<body>

<div class="register-wrapper">

    <div class="register-left">

        <div class="brand">
            🛡 Cyber<span>Guard</span>
        </div>

        <div class="welcome-content">

            <div class="security-icon">
                🛡️
            </div>

            <h1>Join Us. Stay Protected.</h1>

            <p>
                Create your CyberGuard account to report cyber incidents,
                track your complaints, and take a step towards a safer
                digital environment.
            </p>

        </div>

        <div class="left-footer">
            © 2026 CyberGuard. Protecting the Digital World.
        </div>

    </div>

    <div class="register-right">

        <div class="form-heading">

            <h2>Create Account</h2>

            <p>
                Fill in your details to get started with CyberGuard.
            </p>

        </div>

        <?php if (!empty($message)) { ?>

            <div class="alert alert-<?php echo htmlspecialchars($messageType); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST" action="">

            <div class="mb-3">

                <label class="form-label">Full Name</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    required
                >

            </div>

            <div class="mb-3">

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

            <div class="mb-3">

                <label class="form-label">Password</label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Minimum 8 characters"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)">
                        Show
                    </button>

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">Confirm Password</label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        name="confirm_password"
                        id="confirm_password"
                        class="form-control"
                        placeholder="Re-enter your password"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('confirm_password', this)">
                        Show
                    </button>

                </div>

            </div>

            <button type="submit" name="register" class="register-btn">
                Create Account →
            </button>

        </form>

        <div class="login-link">
            Already have an account?
            <a href="login.php">Sign In</a>
        </div>

        <a href="index.php" class="back-home">
            ← Back to Home
        </a>

        <div class="security-note">
            🔒 Your account information is securely protected.
        </div>

    </div>

</div>

<script>

function togglePassword(id, button) {

    const field = document.getElementById(id);

    if (field.type === "password") {
        field.type = "text";
        button.textContent = "Hide";
    } else {
        field.type = "password";
        button.textContent = "Show";
    }

}

</script>

</body>
</html>
