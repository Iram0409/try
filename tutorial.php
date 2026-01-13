<?php 
session_start(); 
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>W3learn | HTML Tutorial</title>
    <link rel="stylesheet" href="style.css"> 
    <link rel="stylesheet" href="tutorial.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="tutorial-page">

    <header class="navbar">
        <div class="header-left">
            <div class="logo">W3learn</div>
            <?php if(isset($_SESSION['user_name'])): ?>
                <a href="logout.php" class="logout-red-btn">Logout</a>
            <?php else: ?>
                <a href="login.php" class="login-button">Login</a>
            <?php endif; ?>
        </div> <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="tutorial.php">Tutorials</a>
            <a href="quiz.php">Quiz</a>
            <a href="review.php">Reviews</a>
        </nav>
    </header>

    <div class="tutorial-container">
        <div class="selection-area">
            <select id="topicSelect" class="topic-select" onchange="loadExample(this.value)">
                <option value="">-- Choose HTML Topic --</option>
                <option value="basic">HTML Structure</option>
                <option value="heading">HTML Headings</option>
                <option value="paragraph">HTML Paragraphs</option>
                <option value="link">HTML Links</option>
                <option value="image">HTML Images</option>
            </select>
        </div>

        <div id="video" class="video-section"></div>
        <div id="description"></div>
        <div id="summary"></div>

        <div class="compiler-container">
            <div class="compiler-header">index.html</div>
            <div class="editor-flex">
                <textarea id="code" spellcheck="false" oninput="runCode()"></textarea>
                <iframe id="output"></iframe>
            </div>
            <button class="run-btn" onclick="runCode()">Run Code</button>
        </div>
    </div>

    <script src="compiler.js"></script>
</body>
</html>