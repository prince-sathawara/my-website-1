<?php
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $inquiry_for = trim($_POST['inquiry_for']);
    $message = trim($_POST['message']);

    // Validate
    if (!empty($name) && !empty($email) && !empty($phone) && !empty($inquiry_for)) {
        $stmt = $pdo->prepare("INSERT INTO inquiries (name, email, phone, inquiry_for, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $inquiry_for, $message]);

        $source = isset($_POST['source']) ? $_POST['source'] : 'page';

        if ($source === 'popup') {
            echo "<script>alert('Thank you! Your inquiry has been submitted successfully.'); window.location.href = document.referrer;</script>";
        } else {
            echo "<script>alert('Thank you! Your inquiry has been submitted successfully.'); window.location.href = 'index.php';</script>";
        }
        exit;
    } else {
        echo "<script>alert('Please fill out all required fields.'); window.history.back();</script>";
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>