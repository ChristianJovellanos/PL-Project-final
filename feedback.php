<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UDD | Feedback Portal</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="login-page">
    <nav class="navbar">
        <div class="nav-brand">
            <div class="logo-container">
                <img src="assets/cdd logo.jfif" alt="UDD Logo" class="nav-logo-img">
            </div>
            <div class="nav-logo"><a href="index.php">UNIVERSIDAD DE DAGUPAN</a></div>
        </div>
        <div class="nav-user">
            <span>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></span>
            <a href="my-reports.php" style="color: white; text-decoration: none; font-size: 0.95rem; margin-right: 10px;">My History</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <main class="hero">
        <div class="glass-card feedback-card">
            <?php if (isset($_GET['success'])): ?>
                <div style="text-align: center; padding: 10px;">
                    <h2 style="color: #10b981; margin-bottom: 10px;">Report Submitted!</h2>
                    <p style="opacity: 0.8; font-size: 0.9rem; margin-bottom: 20px;">Recorded successfully.</p>
                    <div style="background: rgba(255,255,255,0.1); padding: 15px; border-radius: 10px; margin-bottom: 25px;">
                        <small style="display:block; opacity: 0.6; margin-bottom: 5px;">Your Tracking ID:</small>
                        <strong style="font-size: 1.3rem; color: #818cf8;"><?= htmlspecialchars($_GET['tid']) ?></strong>
                    </div>
                    <a href="feedback.php" class="btn-primary" style="display: block; text-decoration: none;">New Report</a>
                </div>
            <?php else: ?>
                <h2>Submit Feedback</h2>
                <p style="font-size: 0.8rem; margin-bottom: 20px; opacity: 0.7;">Please fill out the form below to report a concern.</p>
                <form action="submit.php" method="POST">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="Facility">Facility Issue</option>
                        <option value="Bullying">Bullying Report</option>
                        <option value="Academic">Academic Concern</option>
                        <option value="Other">Other</option>
                    </select>

                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="What is this all about?" required>

                    <label>Description</label>
                    <textarea name="description" rows="5" placeholder="Provide detailed information here..." required></textarea>

                    <button type="submit" class="btn-primary">Submit Report</button>
                </form>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>