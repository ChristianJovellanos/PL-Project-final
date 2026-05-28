<?php
session_start();
require 'src/db.php';
$db = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = $_POST['category'];
    $subject = $_POST['subject'];
    $description = $_POST['description'];
    $student_id = $_SESSION['student_id'];
    $student_name = $_SESSION['full_name'];
    
    $tracking_id = "TRK-" . strtoupper(bin2hex(random_bytes(3)));

    $stmt = $db->prepare("INSERT INTO complaints (tracking_id, category, subject, description, student_name, student_id) VALUES (?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$tracking_id, $category, $subject, $description, $student_name, $student_id])) {
        header("Location: feedback.php?success=1&tid=" . $tracking_id);
        exit;
    }
}