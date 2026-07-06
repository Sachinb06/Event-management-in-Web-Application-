<?php
require_once 'middleware.php';

$speakers = [
    ['name' => 'Dr. Elena Rostova', 'role' => 'Director of AI Research, TechCorp', 'img' => 'https://ui-avatars.com/api/?name=Elena+Rostova&background=0D8ABC&color=fff&size=200', 'bio' => 'Dr. Rostova specializes in quantum neural networks and ethical AGI development.'],
    ['name' => 'James Harrison', 'role' => 'Founder & CEO, FutureWeb', 'img' => 'https://ui-avatars.com/api/?name=James+Harrison&background=6c5ce7&color=fff&size=200', 'bio' => 'Pioneer in decentralized technologies and spatial web infrastructure.'],
    ['name' => 'Aisha Khan', 'role' => 'Chief Design Officer, NeoDesigns', 'img' => 'https://ui-avatars.com/api/?name=Aisha+Khan&background=00cec9&color=fff&size=200', 'bio' => 'Award-winning designer shaping the future of human-computer interaction.']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speakers - EventX</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'nav.php'; ?>

    <div class="container">
        <h1 class="gradient-text" style="font-size: 3rem; text-align: center; margin-bottom: 20px;">Featured Speakers</h1>
        <p class="subtitle" style="text-align: center; margin-bottom: 40px;">Learn from the brightest minds in the industry.</p>
        
        <div class="grid-3">
            <?php foreach ($speakers as $speaker): ?>
                <div class="card">
                    <img src="<?php echo htmlspecialchars($speaker['img']); ?>" alt="<?php echo htmlspecialchars($speaker['name']); ?>" class="speaker-img">
                    <h3 style="font-size: 1.5rem; margin-bottom: 5px;"><?php echo htmlspecialchars($speaker['name']); ?></h3>
                    <div class="speaker-role"><?php echo htmlspecialchars($speaker['role']); ?></div>
                    <p style="color: rgba(255,255,255,0.7); line-height: 1.5; font-size: 0.95rem;">
                        <?php echo htmlspecialchars($speaker['bio']); ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>
