<?php
session_start();
require 'src/db.php';
$db = db();

if (!isset($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}

$student_id = $_SESSION['student_id'];

// Fetch all complaints to build student list layout view
$stmt = $db->prepare("SELECT * FROM complaints WHERE student_id = ? ORDER BY created_at DESC");
$stmt->execute([$student_id]);
$complaints = $stmt->fetchAll();

/* NOTIFICATION DISCOVERY FEATURE:
  Scan reports to see if any have been updated away from 'Pending' state 
  within the last 24 hours to create a prominent notification alert window header.
*/
$latest_update = null;
foreach ($complaints as $c) {
    // The ?? '' fallback operator safely prevents the Undefined Array Key warning
    $updated_time = $c['updated_at'] ?? ''; 
    
    if ($c['status'] !== 'Pending' && $updated_time && (strtotime($updated_time) > strtotime('-1 day'))) {
        $latest_update = $c;
        break; 
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UDD Portal | My Reports</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .wrapper { padding: 40px 10%; }
        .report-card { 
            background: rgba(255, 255, 255, 0.05); 
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px; padding: 25px; margin-bottom: 20px; backdrop-filter: blur(10px);
            position: relative;
        }
        .report-header { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
        .Pending { background: #f59e0b; color: white; }
        .UnderReview { background: #3b82f6; color: white; }
        .Resolved { background: #10b981; color: white; }
        .Dismissed { background: #ef4444; color: white; }
        .note-box { background: rgba(99, 102, 241, 0.15); border-left: 4px solid #6366f1; padding: 12px; margin-top: 15px; border-radius: 4px; }
    </style>
</head>
<body class="login-page" style="overflow-y: auto !important;">
    <nav class="navbar">
        <div class="nav-brand">
            <div class="logo-container">
                <img src="assets/cdd logo.jfif" alt="UDD Logo" class="nav-logo-img">
            </div>
            <div class="nav-logo"><a href="index.php">UNIVERSIDAD DE DAGUPAN</a></div>
        </div>
        <div style="display: flex; gap: 20px; align-items: center;">
            <a href="feedback.php" style="color: white; text-decoration: none; font-size: 0.95rem;">Submit New Report</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="wrapper">
        <?php if ($latest_update): ?>
            <div class="notification-banner">
                <div class="notification-details">
                    <h4>Tracker Update Alert <span class="notification-badge-new">New Update</span></h4>
                    <p>Your submission with Tracking ID <strong><?= h($latest_update['tracking_id']) ?></strong> ("<?= h($latest_update['subject']) ?>") has been marked as <strong><?= h($latest_update['status']) ?></strong>.</p>
                </div>
            </div>
        <?php endif; ?>

        <h1 style="margin-bottom: 5px;">Your Submission History</h1>
        <p style="opacity: 0.6; margin-bottom: 30px;">Track progress and review official resolutions regarding your reported concerns.</p>

        <?php if (empty($complaints)): ?>
            <p style="opacity: 0.5;">You haven't submitted any reports yet.</p>
        <?php endif; ?>

        <?php foreach ($complaints as $c): ?>
            <div class="report-card" style="<?= ($latest_update && $latest_update['id'] == $c['id']) ? 'border: 1px solid rgba(99, 102, 241, 0.6);' : '' ?>">
                <div class="report-header">
                    <div>
                        <span class="status-pill <?= str_replace(' ', '', h($c['status'])) ?>">
                            <?= h($c['status']) ?>
                        </span>
                        <strong style="margin-left: 10px; color: #818cf8;"><?= h($c['tracking_id']) ?></strong>
                        <?php if ($latest_update && $latest_update['id'] == $c['id']): ?>
                            <span class="notification-badge-new">Updated</span>
                        <?php endif; ?>
                    </div>
                    <small style="opacity: 0.5;">Submitted: <?= h($c['created_at']) ?></small>
                </div>

                <h3 style="margin-bottom: 10px;"><?= h($c['subject']) ?></h3>
                <p style="opacity: 0.8; font-size: 0.95rem; margin-bottom: 15px;"><?= nl2br(h($c['description'])) ?></p>
                <small style="display: block; color: #94a3b8;">Category: <?= h($c['category']) ?></small>

                <?php if (!empty($c['admin_note'])): ?>
                    <div class="note-box">
                        <strong style="font-size: 0.8rem; color: #818cf8; display: block; margin-bottom: 4px;">Official Response:</strong>
                        <p style="font-size: 0.9rem; opacity: 0.9;"><?= nl2br(h($c['admin_note'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>