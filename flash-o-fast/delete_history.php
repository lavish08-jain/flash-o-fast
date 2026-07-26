<?php
session_start();
require 'includes/db.php';

// Ensure the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Check if a delete request was sent
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['history_id'])) {
    $history_id = intval($_POST['history_id']);
    $user_id = $_SESSION['user_id'];

    // Securely delete ONLY if the history item belongs to the logged-in user
    $stmt = $conn->prepare("DELETE FROM search_history WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $history_id, $user_id);
    $stmt->execute();
    $stmt->close();
}

// Send them right back to the history page seamlessly
header('Location: history.php');
exit;
?>