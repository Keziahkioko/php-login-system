<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION["username"];

$conn = new mysqli("sql100.infinityfree.com", "if0_41667850", "IBug8Q5QzgX", "if0_41667850_users");
$stmt = $conn->prepare("SELECT email, created_at FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($email, $created_at);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f13;
            min-height: 100vh;
            color: #ffffff;
        }

        /* TOP NAVIGATION BAR */
        .navbar {
            background: #1a1a24;
            border-bottom: 1px solid #2a2a38;
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar-brand {
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
        }

        .navbar-brand span {
            color: #6c63ff;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            background: #6c63ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
        }

        .logout-btn {
            padding: 8px 16px;
            background: transparent;
            border: 1px solid #2a2a38;
            border-radius: 8px;
            color: #9090a8;
            font-size: 13px;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .logout-btn:hover {
            border-color: #ff6b6b;
            color: #ff6b6b;
        }

        /* MAIN CONTENT */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 32px;
        }

        /* WELCOME BANNER */
        .welcome-banner {
            background: linear-gradient(135deg, #6c63ff 0%, #4834d4 100%);
            border-radius: 16px;
            padding: 36px 40px;
            margin-bottom: 32px;
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::after {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .welcome-banner h2 {
            font-size: 26px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .welcome-banner p {
            color: rgba(255,255,255,0.7);
            font-size: 14px;
        }

        /* STATS CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: #1a1a24;
            border: 1px solid #2a2a38;
            border-radius: 12px;
            padding: 24px;
            transition: border-color 0.2s;
        }

        .stat-card:hover {
            border-color: #6c63ff;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 500;
            color: #6b6b80;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 12px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .stat-sub {
            font-size: 12px;
            color: #6b6b80;
        }

        /* INFO CARD */
        .info-card {
            background: #1a1a24;
            border: 1px solid #2a2a38;
            border-radius: 12px;
            padding: 28px;
        }

        .info-card h3 {
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #2a2a38;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #1f1f2e;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-key {
            font-size: 13px;
            color: #6b6b80;
        }

        .info-val {
            font-size: 13px;
            color: #ffffff;
            font-weight: 500;
        }

        .badge {
            background: rgba(108, 99, 255, 0.15);
            color: #6c63ff;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-brand">My<span>App</span></div>
        <div class="navbar-right">
            <div class="avatar"><?php echo strtoupper(substr($username, 0, 1)); ?></div>
            <a href="logout.php" class="logout-btn">Sign Out</a>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container">

        <!-- WELCOME BANNER -->
        <div class="welcome-banner">
            <h2>Welcome back, <?php echo htmlspecialchars($username); ?>! 👋</h2>
            <p>Here's what's happening with your account today.</p>
        </div>

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Account Status</div>
                <div class="stat-value">Active</div>
                <div class="stat-sub">No issues detected</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Member Since</div>
                <div class="stat-value"><?php echo date("M Y", strtotime($created_at)); ?></div>
                <div class="stat-sub"><?php echo date("d M Y", strtotime($created_at)); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Role</div>
                <div class="stat-value">User</div>
                <div class="stat-sub">Standard access</div>
            </div>
        </div>

        <!-- ACCOUNT INFO -->
        <div class="info-card">
            <h3>Account Information</h3>
            <div class="info-row">
                <span class="info-key">Username</span>
                <span class="info-val"><?php echo htmlspecialchars($username); ?></span>
            </div>
            <div class="info-row">
                <span class="info-key">Email Address</span>
                <span class="info-val"><?php echo htmlspecialchars($email); ?></span>
            </div>
            <div class="info-row">
                <span class="info-key">Account Type</span>
                <span class="badge">Standard</span>
            </div>
            <div class="info-row">
                <span class="info-key">Registered</span>
                <span class="info-val"><?php echo date("d M Y, H:i", strtotime($created_at)); ?></span>
            </div>
        </div>

    </div>

</body>
</html>