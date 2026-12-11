
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberGuard | Cyber Incident Reporting System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #07182e;
            --navy-light: #102b4c;
            --blue: #1689f8;
            --cyan: #42c5ff;
            --text: #152b47;
            --muted: #718198;
            --light: #f5f8fd;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: white;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar {
            background: rgba(7, 24, 46, .97);
            padding: 17px 0;
            box-shadow: 0 5px 25px rgba(0,0,0,.12);
        }

        .navbar-brand {
            color: white !important;
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -.8px;
        }

        .brand-icon {
            color: var(--cyan);
            margin-right: 5px;
        }

        .brand-highlight {
            color: var(--cyan);
        }

        .nav-link {
            color: #cbd8e8 !important;
            font-size: 13px;
            font-weight: 600;
            margin: 0 10px;
            transition: .3s;
        }

        .nav-link:hover {
            color: var(--cyan) !important;
        }

        .nav-action {
            border-radius: 8px;
            padding: 10px 17px !important;
            font-size: 13px;
            font-weight: 700;
            margin-left: 8px;
        }

        .login-btn {
            border: 1px solid #55708e;
            color: white;
        }

        .login-btn:hover {
            background: white;
            color: var(--navy);
        }

        .report-btn {
            background: linear-gradient(135deg, #1689f8, #36b8ff);
            color: white;
            border: none;
        }

        .report-btn:hover {
            background: #0870d4;
            color: white;
            transform: translateY(-2px);
        }

        /* HERO */

        .hero {
            position: relative;
            background:
                radial-gradient(circle at 80% 35%, rgba(22,137,248,.22), transparent 27%),
                radial-gradient(circle at 10% 90%, rgba(66,197,255,.10), transparent 30%),
                linear-gradient(120deg, #06162b, #0b2a4d 65%, #103c67);
            color: white;
            padding: 105px 0 115px;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.12) 1px, transparent 1px);
            background-size: 35px 35px;
            opacity: .2;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 16px;
            border-radius: 30px;
            background: rgba(22,137,248,.13);
            border: 1px solid rgba(66,197,255,.3);
            color: #7bd3ff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 27px;
        }

        .tag-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #38d99a;
            box-shadow: 0 0 10px #38d99a;
        }

        .hero h1 {
            font-size: clamp(39px, 5.3vw, 66px);
            font-weight: 900;
            line-height: 1.12;
            letter-spacing: -2px;
            margin-bottom: 24px;
        }

        .hero h1 span {
            background: linear-gradient(90deg, #38a5ff, #65d5ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-description {
            color: #bdcfe2;
            font-size: 16px;
            line-height: 1.9;
            max-width: 570px;
            margin-bottom: 32px;
        }

        .hero-btn {
            display: inline-block;
            padding: 15px 23px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
            transition: .3s;
            margin: 0 8px 10px 0;
        }

        .hero-primary {
            background: linear-gradient(135deg, #1689f8, #39b8ff);
            color: white;
            box-shadow: 0 8px 25px rgba(22,137,248,.25);
        }

        .hero-primary:hover {
            color: white;
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(22,137,248,.4);
        }

        .hero-secondary {
            color: white;
            border: 1px solid rgba(255,255,255,.35);
        }

        .hero-secondary:hover {
            background: white;
            color: var(--navy);
        }

        .hero-note {
            color: #91a9c4;
            font-size: 12px;
            margin-top: 19px;
        }

        /* HERO VISUAL */

        .visual-area {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 400px;
        }

        .glow-circle {
            position: absolute;
            width: 310px;
            height: 310px;
            border-radius: 50%;
            background: rgba(22,137,248,.15);
            filter: blur(40px);
        }

        .shield-panel {
            position: relative;
            z-index: 2;
            width: 330px;
            padding: 34px 28px;
            border-radius: 25px;
            text-align: center;
            background: linear-gradient(145deg, rgba(255,255,255,.14), rgba(255,255,255,.04));
            border: 1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(15px);
            box-shadow: 0 25px 65px rgba(0,0,0,.3);
            animation: float 4s ease-in-out infinite;
        }

        .shield-symbol {
            font-size: 100px;
            line-height: 1.4;
            filter: drop-shadow(0 0 22px rgba(66,197,255,.5));
        }

        .shield-panel h3 {
            font-size: 21px;
            font-weight: 800;
            margin: 13px 0 8px;
        }

        .shield-panel p {
            color: #b9d3ec;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .panel-status {
            padding: 13px;
            border-radius: 10px;
            background: rgba(4,20,39,.55);
            border: 1px solid rgba(255,255,255,.1);
            color: #d6e8fa;
            font-size: 12px;
            font-weight: 600;
        }

        .online-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #37d99a;
            margin-right: 8px;
        }

        .floating-chip {
            position: absolute;
            z-index: 3;
            padding: 13px 17px;
            border-radius: 12px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            backdrop-filter: blur(12px);
            color: white;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(0,0,0,.15);
        }

        .chip-one {
            top: 45px;
            right: -10px;
        }

        .chip-two {
            bottom: 45px;
            left: -12px;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        /* TRUST STRIP */

        .trust-strip {
            background: white;
            padding: 25px 0;
            border-bottom: 1px solid #edf1f6;
        }

        .trust-item {
            color: #53677f;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            padding: 9px;
        }

        .trust-item span {
            color: var(--blue);
            font-size: 19px;
            margin-right: 8px;
        }

        /* SECTION COMMON */

        .section {
            padding: 90px 0;
        }

        .section-label {
            color: #1689f8;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        .section-title {
            color: #102b49;
            font-size: clamp(28px, 4vw, 39px);
            font-weight: 900;
            letter-spacing: -1px;
            margin: 12px 0;
        }

        .section-description {
            color: var(--muted);
            max-width: 620px;
            margin: 0 auto;
            font-size: 14px;
            line-height: 1.8;
        }

        /* SERVICES */

        .services {
            background: #fff;
        }

        .service-card {
            position: relative;
            background: white;
            border: 1px solid #e8eef6;
            border-radius: 17px;
            padding: 30px 26px;
            height: 100%;
            transition: .35s;
            overflow: hidden;
            box-shadow: 0 7px 25px rgba(15,45,80,.035);
        }

        .service-card::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            height: 3px;
            width: 0;
            background: linear-gradient(90deg, #1689f8, #42c5ff);
            transition: .35s;
        }

        .service-card:hover {
            transform: translateY(-9px);
            border-color: #b8dcfb;
            box-shadow: 0 18px 38px rgba(15,65,110,.11);
        }

        .service-card:hover::after {
            width: 100%;
        }

        .service-icon {
            width: 61px;
            height: 61px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 16px;
            background: #eaf5ff;
            font-size: 27px;
            margin-bottom: 23px;
            transition: .3s;
        }

        .service-card:hover .service-icon {
            background: #d9edff;
            transform: scale(1.07);
        }

        .service-card h4 {
            color: #122e4e;
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .service-card p {
            color: #75869a;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        /* HOW IT WORKS */

        .process-section {
            background: #f3f7fc;
        }

        .process-card {
            background: white;
            border: 1px solid #e8eef6;
            border-radius: 16px;
            padding: 32px 23px;
            height: 100%;
            transition: .3s;
            box-shadow: 0 8px 25px rgba(15,45,80,.04);
        }

        .process-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(15,45,80,.09);
        }

        .process-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 51px;
            height: 51px;
            margin: 0 auto 20px;
            border-radius: 15px;
            background: linear-gradient(135deg, #1689f8, #45bdff);
            color: white;
            font-size: 20px;
            font-weight: 900;
            box-shadow: 0 7px 18px rgba(22,137,248,.2);
        }

        .process-card h5 {
            color: #142f50;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .process-card p {
            color: #74869b;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        /* ABOUT */

        .about-section {
            background: white;
        }

        .about-box {
            background: linear-gradient(140deg, #0a2341, #103e69);
            border-radius: 22px;
            padding: 45px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .about-box::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(22,137,248,.18);
            filter: blur(45px);
            right: -70px;
            top: -80px;
        }

        .about-content {
            position: relative;
            z-index: 2;
        }

        .about-box h2 {
            font-size: 30px;
            font-weight: 900;
            margin: 13px 0 17px;
        }

        .about-box p {
            color: #c4d6e9;
            font-size: 14px;
            line-height: 1.9;
        }

        .about-point {
            margin-top: 18px;
            color: #e0efff;
            font-size: 13px;
            font-weight: 600;
        }

        .about-point span {
            color: #45c4ff;
            margin-right: 9px;
        }

        .about-side {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            min-height: 240px;
            font-size: 125px;
            filter: drop-shadow(0 0 25px rgba(66,197,255,.35));
        }

        /* CTA */

        .cta-section {
            background:
                radial-gradient(circle at 85% 20%, rgba(47,159,255,.2), transparent 30%),
                linear-gradient(120deg, #07182e, #10365d);
            color: white;
            padding: 75px 20px;
            text-align: center;
        }

        .cta-section h2 {
            font-size: clamp(27px, 4vw, 38px);
            font-weight: 900;
            margin-bottom: 15px;
        }

        .cta-section p {
            color: #c0d2e6;
            font-size: 14px;
            margin-bottom: 27px;
        }

        /* FOOTER */

        footer {
            background: #041326;
            color: #aabbd0;
            padding: 48px 0 20px;
        }

        .footer-brand {
            color: white;
            font-size: 24px;
            font-weight: 900;
        }

        .footer-brand span {
            color: #42c5ff;
        }

        .footer-description {
            color: #91a7bf;
            font-size: 13px;
            line-height: 1.8;
            max-width: 330px;
            margin-top: 13px;
        }

        .footer-heading {
            color: white;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .footer-link {
            display: block;
            color: #aabbd0;
            font-size: 13px;
            margin-bottom: 12px;
            transition: .3s;
        }

        .footer-link:hover {
            color: #42c5ff;
            padding-left: 4px;
        }

        .footer-bottom {
            border-top: 1px solid #1c344e;
            margin-top: 30px;
            padding-top: 20px;
            font-size: 12px;
            color: #8097b0;
            text-align: center;
        }

        /* RESPONSIVE */

        @media(max-width: 991px) {
            .navbar-nav {
                padding-top: 15px;
            }

            .nav-link {
                margin: 5px 0;
            }

            .nav-action {
                display: inline-block;
                margin: 7px 0;
            }

            .hero {
                padding: 75px 0;
                text-align: center;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .visual-area {
                margin-top: 35px;
            }
        }

        @media(max-width: 576px) {
            .hero h1 {
                letter-spacing: -1px;
            }

            .shield-panel {
                width: 290px;
            }

            .chip-one {
                right: -4px;
            }

            .chip-two {
                left: -4px;
            }

            .about-box {
                padding: 30px 23px;
            }

            .about-side {
                min-height: 160px;
                font-size: 90px;
            }

            .section {
                padding: 65px 0;
            }
        }

        /* ACCESSIBILITY */

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <span class="brand-icon">🛡</span>Cyber<span class="brand-highlight">Guard</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="#home">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#services">Services</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="track.php">Track Incident</a>
                </li>

                <li class="nav-item">
                    <a href="login.php" class="btn nav-action login-btn">Login</a>
                </li>

                <li class="nav-item">
                    <a href="register.php" class="btn nav-action report-btn">Report Incident →</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero" id="home">

    <div class="container hero-content">

        <div class="row align-items-center">

            <div class="col-lg-7">

                <div class="hero-tag">
                    <span class="tag-dot"></span>
                    CYBER INCIDENT MANAGEMENT PLATFORM
                </div>

                <h1>
                    Your Digital Safety.<br>
                    Our <span>Priority.</span>
                </h1>

                <p class="hero-description">
                    Report cyber attacks, online fraud, account hacking
                    and other digital threats through one organized
                    platform. Submit your incident, receive a unique
                    tracking ID and monitor its progress.
                </p>

                <a href="register.php" class="hero-btn hero-primary">
                    Report an Incident &nbsp; →
                </a>

                <a href="track.php" class="hero-btn hero-secondary">
                    Track Your Report
                </a>

                <div class="hero-note">
                    Secure reporting • Incident classification • Status tracking
                </div>

            </div>

            <div class="col-lg-5">

                <div class="visual-area">

                    <div class="glow-circle"></div>

                    <div class="floating-chip chip-one">
                        🔒 Digital Security
                    </div>

                    <div class="shield-panel">

                        <div class="shield-symbol">🛡️</div>

                        <h3>CyberGuard Center</h3>

                        <p>Your digital incident reporting portal</p>

                        <div class="panel-status">
                            <span class="online-dot"></span>
                            Reporting Portal Available
                        </div>

                    </div>

                    <div class="floating-chip chip-two">
                        ⚡ Smart Incident Tracking
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- TRUST STRIP -->
<section class="trust-strip">
    <div class="container">
        <div class="row align-items-center justify-content-center">

            <div class="col-6 col-md-3 trust-item">
                <span>🔐</span> Secure Reporting
            </div>

            <div class="col-6 col-md-3 trust-item">
                <span>📋</span> Organized Records
            </div>

            <div class="col-6 col-md-3 trust-item">
                <span>⚡</span> Severity Detection
            </div>

            <div class="col-6 col-md-3 trust-item">
                <span>🔎</span> Status Tracking
            </div>

        </div>
    </div>
</section>

<!-- SERVICES -->
<section class="section services" id="services">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">WHAT WE HANDLE</span>

            <h2 class="section-title">Cyber Threat Reporting</h2>

            <p class="section-description">
                Identify and report different types of cyber incidents
                through a single reporting platform.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">🎣</div>
                    <h4>Phishing Attacks</h4>
                    <p>Report suspicious emails, fake websites and malicious links that may compromise your information.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">🔐</div>
                    <h4>Account Hacking</h4>
                    <p>Report compromised accounts, unauthorized logins and suspicious access to your digital profiles.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">💳</div>
                    <h4>Online Financial Fraud</h4>
                    <p>Submit reports about online scams, fraudulent transactions and suspicious financial activities.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">🦠</div>
                    <h4>Malware Attacks</h4>
                    <p>Report viruses, malicious software and suspicious files affecting your devices or information.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">🪪</div>
                    <h4>Identity Theft</h4>
                    <p>Report misuse of personal details, impersonation and unauthorized use of your identity.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">⚠️</div>
                    <h4>Cyber Harassment</h4>
                    <p>Report online threats, abusive messages, intimidation and other forms of digital harassment.</p>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- PROCESS -->
<section class="section process-section">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">EASY REPORTING PROCESS</span>

            <h2 class="section-title">How CyberGuard Works</h2>

            <p class="section-description">
                Three simple steps to submit and monitor your cyber incident.
            </p>

        </div>

        <div class="row g-4 text-center">

            <div class="col-md-4">
                <div class="process-card">

                    <div class="process-number">01</div>

                    <h5>Submit Your Report</h5>

                    <p>
                        Create your account and provide the details
                        of your cyber incident with supporting evidence.
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="process-card">

                    <div class="process-number">02</div>

                    <h5>Review & Classification</h5>

                    <p>
                        The system identifies an initial severity level
                        and administrators review submitted reports.
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="process-card">

                    <div class="process-number">03</div>

                    <h5>Track Your Progress</h5>

                    <p>
                        Use your unique Tracking ID to check the
                        latest status and details of your incident.
                    </p>

                </div>
            </div>

        </div>

    </div>

</section>

<!-- ABOUT -->
<section class="section about-section" id="about">

    <div class="container">

        <div class="about-box">

            <div class="row align-items-center">

                <div class="col-lg-8 about-content">

                    <span class="section-label" style="color:#6dcaff;">
                        ABOUT CYBERGUARD
                    </span>

                    <h2>A Smarter Way to Manage Cyber Incidents</h2>

                    <p>
                        CyberGuard is a centralized cyber incident
                        reporting system designed to help users
                        submit digital security complaints and
                        monitor their progress in an organized way.
                        It provides incident records, severity
                        classification and administrative review
                        through one platform.
                    </p>

                    <div class="about-point">
                        <span>✓</span> Centralized incident reporting
                    </div>

                    <div class="about-point">
                        <span>✓</span> Automatic initial severity classification
                    </div>

                    <div class="about-point">
                        <span>✓</span> Unique incident tracking IDs
                    </div>

                    <div class="about-point">
                        <span>✓</span> Administrative incident management
                    </div>

                </div>

                <div class="col-lg-4">
                    <div class="about-side">🛡️</div>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- CTA -->
<section class="cta-section">

    <div class="container">

        <span class="section-label" style="color:#70ceff;">
            TAKE THE FIRST STEP
        </span>

        <h2>Don't Ignore Cyber Threats.</h2>

        <p>
            Submit your cyber incident and keep track of its progress with CyberGuard.
        </p>

        <a href="register.php" class="hero-btn hero-primary">
            Get Started Today &nbsp; →
        </a>

        <a href="track.php" class="hero-btn hero-secondary">
            Track an Existing Report
        </a>

    </div>

</section>

<!-- FOOTER -->
<footer>

    <div class="container">

        <div class="row g-4">

            <div class="col-md-5">

                <div class="footer-brand">
                    🛡 Cyber<span>Guard</span>
                </div>

                <p class="footer-description">
                    A centralized platform for reporting,
                    managing and tracking cyber security incidents.
                </p>

            </div>

            <div class="col-6 col-md-3">

                <h5 class="footer-heading">Quick Links</h5>

                <a href="index.php" class="footer-link">Home</a>
                <a href="#services" class="footer-link">Services</a>
                <a href="#about" class="footer-link">About Us</a>
                <a href="track.php" class="footer-link">Track Incident</a>

            </div>

            <div class="col-6 col-md-4">

                <h5 class="footer-heading">Get Started</h5>

                <a href="login.php" class="footer-link">Login to Account</a>
                <a href="register.php" class="footer-link">Create Account</a>
                <a href="register.php" class="footer-link">Report an Incident</a>

            </div>

        </div>

        <div class="footer-bottom">
            © 2026 CyberGuard. All Rights Reserved.
        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
