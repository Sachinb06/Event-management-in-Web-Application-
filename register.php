<?php
require_once 'config.php';

// If already registered, redirect to home page
if (isset($_SESSION['registered']) && $_SESSION['registered'] === true) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (empty($name) || empty($email)) {
        $error = "Name and Email are required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO participants (name, email, phone) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $phone]);
            
            // Mark user as registered in session
            $_SESSION['registered'] = true;
            $_SESSION['user_name'] = $name;
            
            // Successfully registered -> Redirect
            header("Location: index.php?registered=success");
            exit();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Integrity constraint violation (email unique)
                // If they already registered with this email, let them through
                $_SESSION['registered'] = true;
                $_SESSION['user_name'] = $name;
                header("Location: index.php?registered=welcome_back");
                exit();
            } else {
                $error = "Registration failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="center-content">

    <div class="glass-container register-box">
        <h1 class="gradient-text">Join the Event</h1>
        <p class="subtitle">Reserve your spot and unlock full access.</p>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="modern-form">
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" required placeholder="John Doe">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" required placeholder="john@example.com">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="+1 234 567 8900">
            </div>

            <button type="submit" class="btn primary-btn pulse-anim">Complete Registration</button>
        </form>
    </div>

</body>
</html>
