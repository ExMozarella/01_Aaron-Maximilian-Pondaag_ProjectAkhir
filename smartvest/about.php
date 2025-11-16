<?php
$page_title = "About Us";
require_once 'header.php';
?>

<div class="container my-5">
    <!-- About Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center mb-4">
                <h1 class="display-5 fw-bold" style="color: var(--primary-blue);">About SmartVest</h1>
                <div class="mx-auto" style="width: 100px; height: 4px; background: linear-gradient(90deg, var(--primary-blue), var(--primary-green)); border-radius: 2px;"></div>
            </div>
        </div>
    </div>

    <!-- Platform Description -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="card p-4">
                <h3 class="mb-3" style="color: var(--primary-blue);">Our Mission</h3>
                <p class="lead">SmartVest is a comprehensive personal stock portfolio management platform designed to help individual investors track, analyze, and optimize their investment portfolios with ease and confidence.</p>
                
                <p>In today's fast-paced financial markets, managing your investments shouldn't be complicated. We've created a user-friendly platform that combines powerful portfolio tracking tools with an intuitive interface, making professional-grade investment management accessible to everyone.</p>
                
                <h4 class="mt-4 mb-3" style="color: var(--primary-green);">What We Offer</h4>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Real-time portfolio tracking and valuation</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Comprehensive stock management tools</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Risk assessment and sector diversification analysis</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Secure data storage and privacy protection</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Easy-to-use interface for all experience levels</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-5" style="color: var(--primary-blue);">Meet Our Team</h2>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 text-center p-4">
                <div class="mx-auto mb-3" style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-person-circle text-white" style="font-size: 4rem;"></i>
                </div>
                <h5 class="card-title">Michael Chen</h5>
                <p class="text-muted mb-2">Founder & CEO</p>
                <p class="card-text small">Former Wall Street analyst with 15+ years of experience in financial technology and investment management.</p>
                <div class="mt-3">
                    <a href="#" class="text-decoration-none me-3"><i class="bi bi-linkedin" style="color: var(--primary-blue);"></i></a>
                    <a href="#" class="text-decoration-none"><i class="bi bi-twitter" style="color: var(--primary-blue);"></i></a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 text-center p-4">
                <div class="mx-auto mb-3" style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary-green), var(--secondary-green)); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-person-circle text-white" style="font-size: 4rem;"></i>
                </div>
                <h5 class="card-title">Sarah Thompson</h5>
                <p class="text-muted mb-2">Chief Technology Officer</p>
                <p class="card-text small">Expert software architect specializing in secure financial applications and scalable cloud infrastructure.</p>
                <div class="mt-3">
                    <a href="#" class="text-decoration-none me-3"><i class="bi bi-linkedin" style="color: var(--primary-blue);"></i></a>
                    <a href="#" class="text-decoration-none"><i class="bi bi-twitter" style="color: var(--primary-blue);"></i></a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 text-center p-4">
                <div class="mx-auto mb-3" style="width: 120px; height: 120px; background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-person-circle text-white" style="font-size: 4rem;"></i>
                </div>
                <h5 class="card-title">David Rodriguez</h5>
                <p class="text-muted mb-2">Head of Product</p>
                <p class="card-text small">UX designer and product strategist focused on creating intuitive investment tools for everyday investors.</p>
                <div class="mt-3">
                    <a href="#" class="text-decoration-none me-3"><i class="bi bi-linkedin" style="color: var(--primary-blue);"></i></a>
                    <a href="#" class="text-decoration-none"><i class="bi bi-twitter" style="color: var(--primary-blue);"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Values Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card p-4" style="background: linear-gradient(135deg, var(--light-bg), #ffffff);">
                <h3 class="text-center mb-4" style="color: var(--primary-blue);">Our Core Values</h3>
                <div class="row g-4">
                    <div class="col-md-4 text-center">
                        <i class="bi bi-shield-check display-4 mb-3" style="color: var(--primary-blue);"></i>
                        <h5>Security First</h5>
                        <p class="small">Your financial data deserves the highest level of protection and privacy.</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="bi bi-people-fill display-4 mb-3" style="color: var(--primary-green);"></i>
                        <h5>User-Centric</h5>
                        <p class="small">We design every feature with our users' needs and experience in mind.</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="bi bi-lightbulb-fill display-4 mb-3" style="color: #f59e0b;"></i>
                        <h5>Innovation</h5>
                        <p class="small">Continuously improving and adding features to serve you better.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
