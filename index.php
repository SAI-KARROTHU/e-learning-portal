<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Learning Portal - Learn Online</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">🎓 E-Learn</div>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#about">About</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <?php if (isAdmin()): ?>
                            <li><a href="admin/dashboard.php">Admin</a></li>
                        <?php endif; ?>
                        <li><a href="api/auth.php?action=logout">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php" class="btn btn-primary">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Unlock Your Potential</h1>
            <p>Learn from industry experts and advance your career with our comprehensive courses</p>
            
            <!-- Search Bar -->
            <div class="search-container">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search for courses...">
                    <button class="btn btn-primary" onclick="searchCourses()">Search</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section class="courses-section" id="courses">
        <div class="container">
            <div class="section-title">
                <h2>Featured Courses</h2>
                <p>Explore our most popular courses</p>
            </div>

            <!-- Filter Bar -->
            <div class="filter-bar">
                <select id="categoryFilter" class="filter-select" onchange="filterCourses()">
                    <option value="">All Categories</option>
                </select>
                <select id="difficultyFilter" class="filter-select" onchange="filterCourses()">
                    <option value="">All Levels</option>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                </select>
                <select id="sortFilter" class="filter-select" onchange="filterCourses()">
                    <option value="created_at">Newest First</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                </select>
            </div>

            <!-- Course Grid -->
            <div class="course-grid" id="courseGrid">
                <div class="spinner"></div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="courses-section" id="about" style="background-color: var(--bg-white);">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Us?</h2>
                <p>What makes our platform unique</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Expert Instructors</h3>
                    <p>Learn from industry professionals with real-world experience</p>
                </div>
                <div class="stat-card">
                    <h3>Flexible Learning</h3>
                    <p>Study at your own pace with lifetime access to courses</p>
                </div>
                <div class="stat-card">
                    <h3>Certified Courses</h3>
                    <p>Earn certificates upon completion to boost your resume</p>
                </div>
                <div class="stat-card">
                    <h3>24/7 Support</h3>
                    <p>Get help whenever you need it from our support team</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 E-Learning Portal. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
