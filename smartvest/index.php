<?php
$page_title = "Home";
require_once 'header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Welcome to SmartVest</h1>
        <p class="lead">Your Personal Stock Portfolio Manager</p>
        <p class="mb-4">Track your investments, analyze performance, and make smarter financial decisions with our comprehensive portfolio management platform.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-speedometer2"></i> Go to Dashboard
                </a>
            <?php else: ?>
                <a href="register.php" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-person-plus"></i> Get Started Free
                </a>
                <a href="login.php" class="btn btn-outline-custom btn-lg">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Image Carousel Section -->
<section class="carousel-section">
    <div class="container">
        <h2 class="text-center mb-5">Trusted by Investors Worldwide</h2>
        
        <div id="investmentCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#investmentCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#investmentCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#investmentCarousel" data-bs-slide-to="2"></button>
            </div>
            
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="attached_assets/generated_images/Stock_market_graphs_display_06715df6.png" 
                         class="d-block w-100" 
                         alt="Stock Market Analysis">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                        <h5>Real-Time Market Data</h5>
                        <p>Track stock performance with advanced analytics and insights.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="attached_assets/generated_images/Business_team_meeting_c68ef62a.png" 
                         class="d-block w-100" 
                         alt="Professional Investment Team">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                        <h5>Professional Tools</h5>
                        <p>Make informed decisions with institutional-grade portfolio management.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="attached_assets/generated_images/Financial_growth_visualization_33ff49a1.png" 
                         class="d-block w-100" 
                         alt="Financial Growth">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                        <h5>Grow Your Wealth</h5>
                        <p>Achieve your financial goals with smart investment tracking.</p>
                    </div>
                </div>
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#investmentCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#investmentCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Choose SmartVest?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <i class="bi bi-shield-check text-primary display-4 mb-3" style="color: var(--primary-blue) !important;"></i>
                        <h5 class="card-title">Secure & Reliable</h5>
                        <p class="card-text">Your data is protected with industry-standard security measures and encrypted storage.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <i class="bi bi-bar-chart-line text-success display-4 mb-3" style="color: var(--primary-green) !important;"></i>
                        <h5 class="card-title">Portfolio Analytics</h5>
                        <p class="card-text">Get detailed insights into your investments with comprehensive performance tracking.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <i class="bi bi-lightning-charge text-warning display-4 mb-3"></i>
                        <h5 class="card-title">Easy to Use</h5>
                        <p class="card-text">Intuitive interface designed for both beginner and experienced investors.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>
