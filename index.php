<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>W3learn | Education Reimagined</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Extra style for the username display */
        .user-greeting {
            font-weight: 700;
            font-size: 14px;
            color: #ffffff;
            margin-right: 15px;
            text-transform: capitalize;
        }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="header-left">
            <?php if(isset($_SESSION['user_name'])): ?>
                <span class="user-greeting">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="logout.php" class="login-button" style="background-color: #ff4b2b; color: white;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="login-button">Login</a>
            <?php endif; ?>
            <div class="logo">W3learn</div>
        </div>
        
        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="tutorial.php">Tutorial</a>
            <a href="quiz.php">Quiz</a>
            <a href="review.php">Reviews</a>
        </nav>
    </header>

    <main class="hero-section">
        <div class="hero-text">
            <p class="subtitle">Education that makes life comfortable</p>
            <h1 class="main-title">W3learn</h1>
            <a href="tutorial.php" class="cta-primary">Learn now</a>
        </div>

        <div class="slider-container">
            <div class="slide active">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1000" alt="Students learning">
            </div>
            <div class="slide">
                <img src="https://images.unsplash.com/photo-1501504905252-473c47e087f8?q=80&w=1000" alt="Online course">
            </div>
            <div class="slide">
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1000" alt="Digital certificate">
            </div>

            <div class="slider-controls">
                <button id="prevBtn"><i class="fa-solid fa-chevron-left"></i></button>
                <button id="nextBtn"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
    </main>

    <section class="category-grid">
        <div class="cat-item">
            <i class="fa-solid fa-laptop-code"></i>
            <span>Development</span>
        </div>
        <div class="cat-item">
            <i class="fa-solid fa-briefcase"></i>
            <span>Business</span>
        </div>
        <div class="cat-item">
            <i class="fa-solid fa-pen-nib"></i>
            <span>Design</span>
        </div>
        <div class="cat-item">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>Academic</span>
        </div>
    </section>

    <div class="floating-contact">
        <div class="float-btn"><i class="fa-solid fa-phone"></i></div>
        <div class="float-btn"><i class="fa-solid fa-message"></i></div>
    </div>

    <script>
        const slides = document.querySelectorAll('.slide');
        const nextBtn = document.getElementById('nextBtn');
        const prevBtn = document.getElementById('prevBtn');
        let current = 0;

        function showSlide(index) {
            slides.forEach(s => s.classList.remove('active'));
            slides[index].classList.add('active');
        }

        nextBtn.addEventListener('click', () => {
            current = (current + 1) % slides.length;
            showSlide(current);
        });

        prevBtn.addEventListener('click', () => {
            current = (current - 1 + slides.length) % slides.length;
            showSlide(current);
        });

        setInterval(() => {
            current = (current + 1) % slides.length;
            showSlide(current);
        }, 5000);
    </script>
</body>
</html>