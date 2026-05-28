<?php
session_start();
require 'src/db.php';
db(); 

if (isset($_SESSION['logged_in'])) {
    header('Location: feedback.php');
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['student_id'];
    $pass = $_POST['password'];

    if ($id === "23-1184-924" && $pass === "password123") {
        $_SESSION['logged_in'] = true;
        $_SESSION['student_id'] = $id;
        $_SESSION['full_name'] = "Christian Jovellanos"; 
        header("Location: feedback.php");
        exit;
    } else {
        $error = "Invalid Student ID or Password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UNIVERSIDAD DE DAGUPAN | Portal</title>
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
        <ul class="nav-links">
            <li><a href="about.php">About</a></li>
            <li><a href="academics.php">Academics</a></li>
            <li><a href="campus-life.php">Campus Life</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <main class="hero">
        <h1>Hello!</h1>
        <p>Welcome to the Feedback and Complaint Portal. Your voice matters to us!</p>
        
        <div class="glass-card">
            <h3>Submit Feedback & Complaint</h3>
            <?php if ($error): ?>
                <p style="color: #fca5a5; font-size: 0.8rem; margin-bottom: 10px;"><?= $error ?></p>
            <?php endif; ?>
            <form method="POST">
                <input name="student_id" placeholder="Student ID" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn-primary">Login</button>
            </form>
        </div>
    </main>

    <section class="info-section">
        <div class="info-left">
            <h2>YOUR INPUT, YOUR UNIVERSITY.</h2>
            <ul>
                <li>1. Share constructive feedback.</li>
                <li>2. Report concerns confidentially.</li>
                <li>3. Track your submission's status.</li>
            </ul>
        </div>
        <div class="info-right">
            <p>The UNIVERSIDAD DE DAGUPAN Feedback system helps us identify and resolve issues promptly to improve our services. We encourage all students to share their concerns and help us build a better campus experience together.</p>
        </div>
    </section>
</body>
</html>