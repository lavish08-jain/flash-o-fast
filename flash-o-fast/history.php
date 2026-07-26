<?php
session_start();
require 'includes/db.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// UPDATED: Now we are also selecting the 'id' column from the database
$stmt = $conn->prepare("SELECT id, topic, difficulty, created_at FROM search_history WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$history = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My History | Flash-O-Fast</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .history-wrapper { max-width: 1000px; margin: 4rem auto; padding: 0 2rem; min-height: 70vh; }
        .history-header { text-align: center; margin-bottom: 3rem; }
        .history-header h2 { font-size: 2.5rem; color: var(--text-primary); }
        .history-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; }
        .history-card { 
            background: white; 
            padding: 1.5rem; 
            border-radius: var(--radius-lg); 
            box-shadow: var(--shadow-md); 
            border: 1px solid var(--border-glass);
            transition: transform 0.2s;
            display: flex;
            flex-direction: column;
        }
        .history-card:hover { transform: translateY(-5px); }
        .history-topic { font-size: 1.25rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; text-transform: capitalize; }
        .history-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; font-size: 0.85rem; color: var(--text-secondary); }
        .diff-badge { background: #e0e7ff; color: #4338ca; padding: 0.25rem 0.75rem; border-radius: 50px; font-weight: 600; font-size: 0.8rem; }
        
        /* NEW: Button Layout CSS */
        .action-buttons { display: flex; gap: 0.5rem; margin-top: auto; }
        .btn-regenerate { flex: 1; text-align: center; background: var(--accent-primary); color: white; text-decoration: none; padding: 0.6rem; border-radius: 8px; font-weight: 600; transition: 0.2s; }
        .btn-regenerate:hover { background: var(--accent-primary-hover); }
        
        .btn-delete { background: #fee2e2; color: #ef4444; border: none; padding: 0.6rem 1rem; border-radius: 8px; cursor: pointer; transition: 0.2s; font-size: 1rem;}
        .btn-delete:hover { background: #ef4444; color: white; }
        
        .empty-state { text-align: center; padding: 3rem; color: var(--text-secondary); }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <main class="history-wrapper">
        <div class="history-header">
            <h2><i class="fa-solid fa-clock-rotate-left"></i> My Study History</h2>
            <p>Review and manage your past flashcard decks.</p>
        </div>

        <?php if (count($history) > 0): ?>
            <div class="history-grid">
                <?php foreach ($history as $item): ?>
                    <div class="history-card">
                        <div class="history-topic"><?php echo htmlspecialchars($item['topic']); ?></div>
                        <div class="history-meta">
                            <span class="diff-badge"><?php echo htmlspecialchars($item['difficulty']); ?></span>
                            <span><i class="fa-regular fa-calendar"></i> <?php echo date('M j, Y', strtotime($item['created_at'])); ?></span>
                        </div>
                        
                        <!-- NEW: Action Buttons (Regenerate & Delete) -->
                        <div class="action-buttons">
                            <a href="generate.php" class="btn-regenerate"><i class="fa-solid fa-bolt"></i> Generate</a>
                            
                            <!-- A secure form to submit the delete request -->
                            <form action="delete_history.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this study topic?');" style="margin: 0;">
                                <input type="hidden" name="history_id" value="<?php echo htmlspecialchars($item['id']); ?>">
                                <button type="submit" class="btn-delete" title="Delete Topic"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                        
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa-solid fa-folder-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                <h3>No history found</h3>
                <p>You haven't generated any flashcards yet. Head over to the generator to get started!</p>
                <a href="generate.php" class="btn-primary" style="margin-top: 1.5rem; display: inline-block; padding: 0.8rem 2rem; border-radius: 50px; text-decoration: none; color: white; font-weight: 600;">Go to Generator</a>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>