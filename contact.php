<?php
require_once 'middleware.php';

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic mock processing
    $success = "Thank you! Your message has been sent successfully.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - EventX</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'nav.php'; ?>

    <div class="container center-content" style="flex-grow: 1;">
        <div class="glass-container register-box">
            <h1 class="gradient-text">Get in Touch</h1>
            <p class="subtitle">Have questions about EventX? Reach out to us.</p>
            
            <?php if ($success): ?>
                <div class="glass-container" style="border-color: var(--secondary-color); color: var(--secondary-color); padding: 15px; margin-bottom: 20px;">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="POST" class="modern-form">
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" id="name" name="name" required placeholder="John Doe">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="john@example.com">
                </div>

                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" required placeholder="Sponsorship Inquiry">
                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required placeholder="How can we help you?" style="width: 100%; padding: 12px 16px; background: rgba(0,0,0,0.2); border: 1px solid var(--glass-border); border-radius: 8px; color: white; min-height: 120px; font-family: inherit; resize: vertical;"></textarea>
                </div>

                <button type="submit" class="btn primary-btn">Send Message</button>
            </form>
        </div>
    </div>

</body>
</html>
