<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About | MyW3Learn</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="review.css"> </head>
<body class="tutorial-page">

    <header class="navbar">
        <div class="header-left">
            <div class="logo">W3learn</div>
            <?php if(isset($_SESSION['user_name'])): ?>
                <a href="logout.php" class="logout-red-btn">Logout</a>
            <?php endif; ?>
        </div>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="tutorial.php">Tutorials</a>
            <a href="quiz.php">Quiz</a>
            <a href="about.php">About</a>
        </nav>
    </header>

    <div class="tutorial-container">
        <div class="white-box-static">
            <h2>About This Website</h2>
            <p>
                MyW3Learn is an educational platform designed to make learning HTML easy and interactive. 
                Our mission is to help beginners master web development through hands-on tutorials 
                and challenging quizzes.
            </p>
        </div>

        <div class="white-box-static">
            <h3>Send Us Your Feedback</h3>
            <form action="send_feedback.php" method="POST" class="feedback-form">
                <input type="text" name="name" placeholder="Your Name" required>
                <textarea name="feedback" placeholder="Your Feedback" rows="5" required></textarea>
                <button type="submit" class="run-btn">Send Feedback</button>
            </form>
        </div>
    </div>

</body>
</html>