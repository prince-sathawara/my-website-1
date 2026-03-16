<?php
session_start();
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recommended_stream'])) {
    if (isset($_SESSION['quiz_user_name'], $_SESSION['quiz_user_email'], $_SESSION['quiz_user_phone'])) {
        $name = $_SESSION['quiz_user_name'];
        $email = $_SESSION['quiz_user_email'];
        $phone = $_SESSION['quiz_user_phone'];
        $stream = trim($_POST['recommended_stream']);

        $stmt = $pdo->prepare("INSERT INTO quiz_results (name, email, phone, recommended_stream) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $phone, $stream])) {
            echo "Success";
        } else {
            echo "Database error";
        }
    } else {
        echo "No session info";
    }
} else {
    echo "Invalid request";
}
?>