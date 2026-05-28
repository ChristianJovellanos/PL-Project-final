<?php
session_start();
require 'src/db.php';
$db = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $stmt = $db->prepare("UPDATE complaints SET status = ?, admin_note = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['admin_note'], $_POST['id']]);
    header("Location: admin.php?updated=1");
    exit;
}

$complaints = $db->query("SELECT * FROM complaints ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UDD Admin | Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .admin-wrapper { padding: 40px 10%; margin-bottom: 50px; }
        .report-card { 
            background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px; padding: 25px; margin-bottom: 20px; backdrop-filter: blur(10px);
        }
        .report-header { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
        .Pending { background: #f59e0b; color: white; }
        .UnderReview { background: #3b82f6; color: white; }
        .Resolved { background: #10b981; color: white; }
        .Dismissed { background: #ef4444; color: white; }
        .admin-controls { margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        select, input { background: #1e293b !important; color: white !important; }
    </style>
</head>
<body style="background: #0f172a; color: white; min-height: 100vh; overflow-y: auto !important;">
    <nav class="navbar" style="position: relative; background: rgba(15, 23, 42, 0.9);">
        <div class="nav-brand">
            <div class="logo-container">
                <img src="assets/cdd logo.jfif" alt="UDD Logo" class="nav-logo-img">
            </div>
            <div class="nav-logo">ADMIN DASHBOARD</div>
        </div>
        <div style="display: flex; gap: 20px; align-items: center;">
            <a href="index.php" style="color: white; text-decoration: none; font-size: 0.95rem;">View Portal</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="admin-wrapper">
        <h1 style="margin-bottom: 30px;">Student Submissions</h1>

        <?php if (empty($complaints)): ?>
            <p style="opacity: 0.5;">No reports have been submitted yet.</p>
        <?php endif; ?>

        <?php foreach ($complaints as $c): ?>
            <div class="report-card">
                <div class="report-header">
                    <div>
                        <span class="status-pill <?= str_replace(' ', '', h($c['status'])) ?>">
                            <?= h($c['status']) ?>
                        </span>
                        <strong style="margin-left: 10px; color: #818cf8;"><?= h($c['tracking_id']) ?></strong>
                    </div>
                    <small style="opacity: 0.5;"><?= h($c['created_at']) ?></small>
                </div>

                <h3 style="margin-bottom: 10px;"><?= h($c['subject']) ?></h3>
                <p style="opacity: 0.8; font-size: 0.95rem; margin-bottom: 15px;"><?= nl2br(h($c['description'])) ?></p>
                
                <small style="display: block; color: #94a3b8; margin-bottom: 10px;">
                    By: <?= h($c['student_name']) ?> (<?= h($c['student_id']) ?>) | Category: <?= h($c['category']) ?>
                </small>

                <form method="POST" class="admin-controls">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    
                    <div style="display: grid; grid-template-columns: 1fr 2fr auto; gap: 15px; align-items: end;">
                        <div>
                            <label style="font-size: 0.7rem; color: #94a3b8;">Change Status</label>
                            <select name="status" style="margin: 5px 0 0 0;">
                                <option value="Pending" <?= $c['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="Under Review" <?= $c['status'] == 'Under Review' ? 'selected' : '' ?>>Under Review</option>
                                <option value="Resolved" <?= $c['status'] == 'Resolved' ? 'selected' : '' ?>>Resolved</option>
                                <option value="Dismissed" <?= $c['status'] == 'Dismissed' ? 'selected' : '' ?>>Dismissed</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size: 0.7rem; color: #94a3b8;">Admin Note (Visible to Student)</label>
                            <input name="admin_note" value="<?= h($c['admin_note']) ?>" placeholder="Add a response..." style="margin: 5px 0 0 0;">
                        </div>
                        <button type="submit" class="btn-primary" style="padding: 10px 20px; width: auto;">Update</button>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>