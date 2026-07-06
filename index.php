<?php
require_once 'middleware.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - EventX</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'nav.php'; ?>

    <div class="container center-content" style="flex-grow: 1; flex-direction: column; text-align: center;">
        <?php if (isset($_GET['registered'])): ?>
            <div class="glass-container" style="margin-bottom: 30px; border-color: var(--secondary-color);">
                <?php if ($_GET['registered'] === 'welcome_back'): ?>
                    <h3 style="color: var(--secondary-color)">Welcome Back, <?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>!</h3>
                <?php else: ?>
                    <h3 style="color: var(--secondary-color)">Registration Successful!</h3>
                <?php endif; ?>
                <p>You now have full access to EventX.</p>
            </div>
        <?php endif; ?>

        <h1 style="font-size: 4rem; margin-bottom: 10px;">The Future of Tech is <span class="gradient-text">Here</span></h1>
        <p class="subtitle" style="font-size: 1.2rem; color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto;">Join industry leaders, visionaries, and innovators for three days of immersive keynotes, workshops, and networking.</p>

        <div class="countdown-wrapper" id="countdown">
            <div class="countdown-box">
                <span id="days">00</span>
                <label>Days</label>
            </div>
            <div class="countdown-box">
                <span id="hours">00</span>
                <label>Hours</label>
            </div>
            <div class="countdown-box">
                <span id="minutes">00</span>
                <label>Minutes</label>
            </div>
            <div class="countdown-box">
                <span id="seconds">00</span>
                <label>Seconds</label>
            </div>
        </div>

        <a href="schedule.php" class="btn primary-btn pulse-anim" style="width: auto; padding: 15px 40px; font-size: 1.2rem;">View Full Schedule</a>
    </div>

    <script src="script.js"></script>
</body>
</html>
