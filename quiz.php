<?php 
session_start(); 
// Optional: Redirect to login if not authenticated
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>W3learn | HTML Quiz</title>
    <link rel="stylesheet" href="style.css"> <link rel="stylesheet" href="quiz.css">  </head>
<body class="quiz-page">

    <header class="navbar">
        <div class="header-left">
            <div class="logo">W3learn</div>
            <?php if(isset($_SESSION['user_name'])): ?>
                <a href="logout.php" class="logout-red-btn">Logout</a>
            <?php else: ?>
                <a href="login.php" class="login-button">Login</a>
            <?php endif; ?>
        </div>
        
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="tutorial.php">Tutorials</a>
            <a href="quiz.php">Quiz</a>
            <a href="review.php">Reviews</a>
        </nav>
    </header>

    <div class="quiz-container">
        <div class="white-box" style="display:block; text-align:center;">
            <h2>🦀 HTML Challenge</h2>
            <p id="streak">🔥 Your current streak: <?php echo $_SESSION['streak'] ?? 0; ?> days</p>
            
            <select class="topic-select" id="topicSelect" onchange="loadQuiz(this.value)">
                <option value="">-- Choose Topic --</option>
                <option value="html">HTML Full Quiz</option>
            </select>
        </div>

        <div id="quizContainer" class="white-box" style="display:none;">
            <form id="quizForm">
                <div id="quizArea"></div>
                <button type="button" class="submit-btn" onclick="checkScore()">Submit Quiz</button>
            </form>
            <div id="result"></div>
        </div>
    </div>

    <script src="quiz.js"></script>
</body>
</html>