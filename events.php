<?php
require_once 'middleware.php';
// Fetch events from DB (if any) or display mocked premium events
$events = [];
try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY date ASC");
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}

// Provide default events if DB is empty
if (empty($events)) {
    $events = [
        ['title' => 'AI & Machine Learning Keynote', 'location' => 'Main Hall A', 'date' => '2027-10-15 09:00', 'description' => 'Unveiling the next generation of neural networks.'],
        ['title' => 'Web3 & Decentralization', 'location' => 'Stage B', 'date' => '2027-10-15 13:00', 'description' => 'The future of decentralized applications overview.'],
        ['title' => 'Cybersecurity in 2030', 'location' => 'Room C', 'date' => '2027-10-16 10:00', 'description' => 'Protecting enterprise assets against quantum computing.']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - EventX</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'nav.php'; ?>

    <div class="container">
        <h1 class="gradient-text" style="font-size: 3rem; text-align: center; margin-bottom: 20px;">Explore Events</h1>
        
        <div class="grid-3">
            <?php foreach ($events as $event): ?>
                <div class="card">
                    <h3 style="margin-bottom: 10px;"><?php echo htmlspecialchars($event['title']); ?></h3>
                    <p style="color: var(--secondary-color); font-weight: 600; margin-bottom: 15px;">
                        <?php echo date('M d, Y - h:i A', strtotime($event['date'])); ?> 
                        | <?php echo htmlspecialchars($event['location']); ?>
                    </p>
                    <p style="color: rgba(255,255,255,0.7); line-height: 1.6;">
                        <?php echo htmlspecialchars($event['description']); ?>
                    </p>
                    <a href="#" class="btn primary-btn" style="margin-top: 20px;">Add to Calendar</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>
