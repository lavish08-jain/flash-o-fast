<?php
session_start();
// Kick them to the login page if they are not authenticated
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Cards | Flash-O-Fast</title>
    <!-- Bumped to v=31 to force the browser to read the clean file -->
    <link rel="stylesheet" href="css/style.css?v=31">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <main class="generator-wrapper">
        <div class="generator-card">
            <div class="generator-header">
                <h2><i class="fa-solid fa-wand-magic-sparkles"></i> AI Flashcard Generator</h2>
                <p>Enter any subject, keyword, or concept below to generate your flashcard deck.</p>
            </div>
            
            <div class="input-wrapper">
                <input type="text" id="topicInput" placeholder="e.g., Data Structures, Operating Systems, C++ Vectors..." autocomplete="off">
                
                <!-- NEW: Difficulty Dropdown -->
                <select id="difficultyInput" style="background: white; border: 2px solid #e2e8f0; border-radius: 50px; padding: 0.8rem 1.2rem; font-size: 1rem; color: var(--text-primary); outline: none; cursor: pointer;">
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate" selected>Intermediate</option>
                    <option value="Advanced">Advanced</option>
                    <option value="Pro">Pro</option>
                </select>

                <button id="generateBtn" class="btn btn-primary"><i class="fa-solid fa-bolt"></i> Generate</button>
            </div>

            <div id="loading" class="loading-spinner" style="display:none;">
                <div class="spinner"></div>
                <p>Crafting smart flashcards with AI...</p>
            </div>
        </div>
        <!-- Flashcards Output in CSS Grid -->
        <div id="flashcard-output" class="cards-grid"></div>

        <!-- Load More Container -->
        <div id="more-container" style="display: none; text-align: center; margin-top: 3rem; margin-bottom: 3rem;">
            <button id="generateMoreBtn" class="btn btn-secondary" style="background: var(--bg-secondary); color: var(--text-primary); border: 1px solid var(--border-glass); padding: 0.8rem 2rem;">
                <i class="fa-solid fa-plus"></i> Load More Cards
            </button>
        </div>
    </main>

    <!-- Bumped to v=31 to force the API key update to load -->
    <script src="js/script.js?v=40"></script>
</body>
</html>