<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flash-O-Fast | AI Flashcards</title>
    <link rel="stylesheet" href="css/style.css?v=10">
    <!-- Font Awesome Icons for modern UI elements -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <span class="hero-badge"><i class="fa-solid fa-bolt"></i> AI-Powered Active Recall</span>
            <h1>Master Any Topic <span class="gradient-text">Instantly</span></h1>
            <p>Supercharge your study sessions with custom, high-impact flashcards generated in seconds by Gemini AI.</p>
            <div class="hero-actions">
                <a href="generate.php" class="btn btn-primary"><i class="fa-solid fa-wand-magic-sparkles"></i> Generate Cards Now</a>
                <a href="#features" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
    </header>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="section-header">
            <h2>Why Choose <span class="highlight">Flash-O-Fast</span>?</h2>
            <p>Designed for students, developers, and lifelong learners who want maximum retention in minimal time.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-brain"></i></div>
                <h3>AI Generation</h3>
                <p>Type in any topic, from Data Structures to World History, and get precise Q&A flashcards instantly.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-rotate-right"></i></div>
                <h3>Active Recall</h3>
                <p>Interactive 3D flip cards encourage your brain to actively retrieve answers before revealing them.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-gauge-high"></i></div>
                <h3>Lightning Fast</h3>
                <p>No manual copy-pasting. Generate entire study decks in less than two seconds.</p>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="section-header">
            <h2>How It Works</h2>
        </div>
        <div class="steps-container">
            <div class="step-box">
                <div class="step-num">1</div>
                <h3>Enter Your Topic</h3>
                <p>Provide a subject, code concept, or specific exam topic.</p>
            </div>
            <div class="step-box">
                <div class="step-num">2</div>
                <h3>AI Processing</h3>
                <p>Our API creates tailored question-and-answer pairs.</p>
            </div>
            <div class="step-box">
                <div class="step-num">3</div>
                <h3>Study & Flip</h3>
                <p>Hover or tap each card in the grid to test your knowledge.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <p>&copy; <?= date('Y'); ?> Flash-O-Fast. Built for effortless learning.</p>
    </footer>
    <script src="js/script.js?v=9"></script>
</body>
</html>