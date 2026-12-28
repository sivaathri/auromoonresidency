<?php
ob_start();
date_default_timezone_set('Asia/Kolkata');

if (isset($_POST["eqSubmit"])) {

    // ------------------------------------------
    // 1️⃣ GET FORM VALUES
    // ------------------------------------------
    $userName   = $_POST["userName"];
    $userMailId = $_POST["userEmail"];
    $userPhNum  = $_POST["userPhnumber"];
    $stayDates  = isset($_POST["stayDates"]) ? trim($_POST["stayDates"]) : '';
    $userMsg    = $_POST["userMsg"];

    if (!empty($stayDates)) {
        $userMsg = "[Requested Stay Dates: " . $stayDates . "]\n\n" . $userMsg;
    }

    // ------------------------------------------
    // 2️⃣ SAVE TO DATABASE
    // ------------------------------------------
    require_once 'dbconfig.php';
    
    try {
        $query = "INSERT INTO contact_submissions (name, email, phone, message) VALUES (:name, :email, :phone, :message)";
        $stmt = $dbconn->prepare($query);
        $stmt->bindParam(':name', $userName);
        $stmt->bindParam(':email', $userMailId);
        $stmt->bindParam(':phone', $userPhNum);
        $stmt->bindParam(':message', $userMsg);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "<script>alert('Error saving your message. Please try again.'); window.history.back();</script>";
        exit;
    }

    // ------------------------------------------
    // 4️⃣ SUCCESS - REDIRECT TO HOME
    // ------------------------------------------
    echo "<script>alert('Thank you for contacting us! We will get back to you soon.'); window.location.href='./';</script>";
    exit;
}
?>