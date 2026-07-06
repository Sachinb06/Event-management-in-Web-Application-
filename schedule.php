<?php
require_once 'middleware.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule - EventX</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'nav.php'; ?>

    <div class="container">
        <h1 class="gradient-text" style="font-size: 3rem; text-align: center; margin-bottom: 20px;">Event Schedule</h1>
        
        <div class="tabs">
            <button class="tab-btn active" data-tab="day1">Day 1 - Keynotes</button>
            <button class="tab-btn" data-tab="day2">Day 2 - Workshops</button>
            <button class="tab-btn" data-tab="day3">Day 3 - Networking</button>
        </div>

        <div id="day1" class="tab-content active glass-container">
            <div class="schedule-item">
                <div class="schedule-time">09:00 AM - 10:30 AM</div>
                <h3>Opening Ceremony & Vision</h3>
                <p>Welcome address by EventX organizers setting the stage for the future.</p>
            </div>
            <div class="schedule-item">
                <div class="schedule-time">11:00 AM - 12:30 PM</div>
                <h3>The Evolution of Artificial Intelligence</h3>
                <p>A deep dive into how AGI will transform every sector.</p>
            </div>
            <div class="schedule-item">
                <div class="schedule-time">02:00 PM - 03:30 PM</div>
                <h3>Web3 and Decentralized Finance</h3>
                <p>Exploring the next iteration of the internet architecture.</p>
            </div>
        </div>

        <div id="day2" class="tab-content glass-container">
            <div class="schedule-item">
                <div class="schedule-time">10:00 AM - 12:00 PM</div>
                <h3>Masterclass: Building Scalable Systems</h3>
                <p>Hands-on workshop with lead engineers from top tech companies.</p>
            </div>
            <div class="schedule-item">
                <div class="schedule-time">01:30 PM - 03:30 PM</div>
                <h3>UI/UX in 2030</h3>
                <p>Designing interfaces for mixed reality and spatial computing.</p>
            </div>
        </div>

        <div id="day3" class="tab-content glass-container">
            <div class="schedule-item">
                <div class="schedule-time">09:00 AM - 01:00 PM</div>
                <h3>Global Hackathon Pitch</h3>
                <p>Startups pitch their ideas to a panel of renowned investors.</p>
            </div>
            <div class="schedule-item">
                <div class="schedule-time">03:00 PM - 06:00 PM</div>
                <h3>Closing Gala & Awards</h3>
                <p>Celebrating the top talents and networking mixer.</p>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
