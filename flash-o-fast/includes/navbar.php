<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <div class="logo"><a href="index.php">Flash-O-Fast</a></div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="generate.php">Generate Cards</a></li>
        
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
            <!-- NEW: Added History Link here! -->
            <li><a href="history.php" style="font-weight: 600; color: var(--accent-primary);"><i class="fa-solid fa-clock-rotate-left"></i> History</a></li>
            
            <!-- Show Username and Logout if logged in -->
            <li><span style="color: var(--text-secondary); font-weight: 600; margin-left: 1rem;">Hi, <?php echo htmlspecialchars(ucfirst($_SESSION['username'])); ?></span></li>
            <li><a href="logout.php" class="btn-login">Logout</a></li>
        <?php else: ?>
            <!-- Show Register and Login if NOT logged in -->
            <li><a href="register.php" class="btn-secondary">Register</a></li>
            <li><a href="login.php" class="btn-login">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>