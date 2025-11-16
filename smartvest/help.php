<?php
$page_title = "Help Center";
require_once 'header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="display-5 fw-bold" style="color: var(--primary-blue);">Help Center</h1>
            <p class="lead text-muted">Find answers to common questions and get support</p>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <h3 class="mb-4" style="color: var(--primary-blue);">Frequently Asked Questions</h3>
            
            <div class="accordion" id="faqAccordion">
                <!-- Question 1 -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            How do I get started with SmartVest?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Simply click the "Register" button in the navigation menu, create your account with your name, email, and password. Once registered, you can immediately start adding your stock investments to your portfolio.
                        </div>
                    </div>
                </div>

                <!-- Question 2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            How do I add stocks to my portfolio?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            After logging in, click "Add Stock" in the navigation menu. Fill in the stock details including ticker symbol, number of shares, purchase price, date, sector, and risk level. Click "Add Stock" to save it to your portfolio.
                        </div>
                    </div>
                </div>

                <!-- Question 3 -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            Can I edit or delete my stock entries?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Yes! On your Dashboard, you'll see Edit and Delete buttons next to each stock entry. Click Edit to update any information, or Delete to remove a stock from your portfolio (with confirmation).
                        </div>
                    </div>
                </div>

                <!-- Question 4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                            Is my financial data secure?
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Absolutely. We use industry-standard password hashing (bcrypt), secure session management, and prepared SQL statements to protect against common security vulnerabilities. Your data is stored securely in an encrypted database.
                        </div>
                    </div>
                </div>

                <!-- Question 5 -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                            How is my portfolio value calculated?
                        </button>
                    </h2>
                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Your portfolio value is calculated by multiplying the number of shares by the purchase price for each stock, then summing all holdings together. The dashboard displays your total portfolio value and number of holdings.
                        </div>
                    </div>
                </div>

                <!-- Question 6 -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                            What does the risk level mean?
                        </button>
                    </h2>
                    <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Risk level (Low, Medium, High) is a subjective assessment you assign to each stock based on your own research and risk tolerance. It helps you track the overall risk profile of your portfolio at a glance.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Support Section -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card p-4" style="background: linear-gradient(135deg, var(--light-bg), #ffffff);">
                <h4 class="mb-3" style="color: var(--primary-blue);">Need More Help?</h4>
                <p>Can't find what you're looking for? Our support team is here to help!</p>
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-envelope-fill text-primary me-3" style="font-size: 1.5rem; color: var(--primary-blue) !important;"></i>
                            <div>
                                <h6>Email Support</h6>
                                <p class="text-muted small mb-0"><a href="contact.php">Contact us</a> for assistance</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-book-fill text-success me-3" style="font-size: 1.5rem; color: var(--primary-green) !important;"></i>
                            <div>
                                <h6>Documentation</h6>
                                <p class="text-muted small mb-0"><a href="docs.php">View documentation</a> for detailed guides</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
