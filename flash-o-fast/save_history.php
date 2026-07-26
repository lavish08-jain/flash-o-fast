<?php
session_start();
require 'includes/db.php';

// Force errors to display
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user_id'])) {
    die("DEBUG ERROR: You are not logged in properly. Please click Logout and log back in to reset your session.");
}

if (!isset($_POST['topic']) || !isset($_POST['difficulty'])) {
    die("DEBUG ERROR: The topic or difficulty data did not reach the server.");
}

$user_id = $_SESSION['user_id'];
$topic = trim($_POST['topic']);
$difficulty = trim($_POST['difficulty']);

$stmt = $conn->prepare("INSERT INTO search_history (user_id, topic, difficulty) VALUES (?, ?, ?)");
if (!$stmt) {
    die("DEBUG ERROR: Database prepare failed. Check if your db.php connects to 'flashofast' and NOT 'flash_o_fast'. Error: " . $conn->error);
}

$stmt->bind_param("iss", $user_id, $topic, $difficulty);

if (!$stmt->execute()) {
    die("DEBUG ERROR: Failed to save to database. Error: " . $stmt->error);
}

$stmt->close();
echo "SUCCESS: History saved perfectly!";
?>