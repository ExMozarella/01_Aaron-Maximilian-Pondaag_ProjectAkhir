<?php
$page_title = "Documentation";
require_once 'header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="display-5 fw-bold" style="color: var(--primary-blue);">
                <i class="bi bi-book"></i> SmartVest Documentation
            </h1>
            <p class="lead text-muted">Complete guide to using SmartVest for managing your investment portfolio</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header" style="background: var(--primary-blue); color: white;">
                    <h6 class="mb-0"><i class="bi bi-list"></i> Table of Contents</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="#getting-started" class="list-group-item list-group-item-action">Getting Started</a>
                        <a href="#features" class="list-group-item list-group-item-action">Key Features</a>
                        <a href="#account" class="list-group-item list-group-item-action">Account Management</a>
                        <a href="#dashboard" class="list-group-item list-group-item-action">Using the Dashboard</a>
                        <a href="#adding-stocks" class="list-group-item list-group-item-action">Adding Stocks</a>
                        <a href="#managing-stocks" class="list-group-item list-group-item-action">Managing Stocks</a>
                        <a href="#portfolio-stats" class="list-group-item list-group-item-action">Portfolio Statistics</a>
                        <a href="#security" class="list-group-item list-group-item-action">Security & Privacy</a>
                        <a href="#troubleshooting" class="list-group-item list-group-item-action">Troubleshooting</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <!-- Getting Started -->
            <section id="getting-started" class="mb-5">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white;">
                        <h3 class="mb-0"><i class="bi bi-play-circle"></i> Getting Started</h3>
                    </div>
                    <div class="card-body">
                        <h5>Welcome to SmartVest!</h5>
                        <p>SmartVest is your personal stock portfolio management platform. Follow these simple steps to start tracking your investments:</p>
                        
                        <div class="row mt-4">
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 border rounded" style="background: var(--light-bg);">
                                    <div class="mb-3" style="color: var(--primary-blue); font-size: 2rem;">
                                        <i class="bi bi-person-plus-fill"></i>
                                    </div>
                                    <h6>1. Create Account</h6>
                                    <p class="small text-muted mb-0">Register with your name, email, and secure password</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 border rounded" style="background: var(--light-bg);">
                                    <div class="mb-3" style="color: var(--primary-green); font-size: 2rem;">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                    </div>
                                    <h6>2. Log In</h6>
                                    <p class="small text-muted mb-0">Access your dashboard using your credentials</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="text-center p-3 border rounded" style="background: var(--light-bg);">
                                    <div class="mb-3" style="color: var(--primary-blue); font-size: 2rem;">
                                        <i class="bi bi-plus-circle-fill"></i>
                                    </div>
                                    <h6>3. Add Stocks</h6>
                                    <p class="small text-muted mb-0">Start adding your stock investments to track</p>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <i class="bi bi-info-circle"></i> <strong>Quick Tip:</strong> Start by adding just a few stocks to get familiar with the platform. You can always add more later!
                        </div>
                    </div>
                </div>
            </section>

            <!-- Key Features -->
            <section id="features" class="mb-5">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-green), var(--secondary-green)); color: white;">
                        <h3 class="mb-0"><i class="bi bi-star"></i> Key Features</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h6><i class="bi bi-speedometer2 text-primary"></i> Portfolio Dashboard</h6>
                                <p class="small">View all your stock holdings in one place with real-time portfolio value calculations and comprehensive statistics.</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6><i class="bi bi-graph-up text-success"></i> Stock Tracking</h6>
                                <p class="small">Track ticker symbols, number of shares, purchase prices, dates, sectors, and risk levels for each investment.</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6><i class="bi bi-pencil-square text-primary"></i> Easy Editing</h6>
                                <p class="small">Update your stock information anytime with our intuitive edit interface.</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6><i class="bi bi-shield-check text-success"></i> Secure Authentication</h6>
                                <p class="small">Your data is protected with industry-standard password hashing and secure session management.</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6><i class="bi bi-calculator text-primary"></i> Portfolio Analytics</h6>
                                <p class="small">Automatically calculated portfolio value based on your holdings and purchase prices.</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6><i class="bi bi-tags text-success"></i> Sector Organization</h6>
                                <p class="small">Organize your stocks by sector (Technology, Healthcare, Finance, etc.) for better portfolio management.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Account Management -->
            <section id="account" class="mb-5">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white;">
                        <h3 class="mb-0"><i class="bi bi-person-circle"></i> Account Management</h3>
                    </div>
                    <div class="card-body">
                        <h5>Creating Your Account</h5>
                        <ol>
                            <li>Click <strong>"Register"</strong> in the top navigation menu</li>
                            <li>Fill in your full name</li>
                            <li>Enter a valid email address</li>
                            <li>Choose a strong password (minimum 6 characters)</li>
                            <li>Confirm your password</li>
                            <li>Click <strong>"Register"</strong> to create your account</li>
                        </ol>

                        <h5 class="mt-4">Logging In</h5>
                        <ol>
                            <li>Click <strong>"Login"</strong> in the navigation menu</li>
                            <li>Enter your registered email address</li>
                            <li>Enter your password</li>
                            <li>Click <strong>"Login"</strong> to access your dashboard</li>
                        </ol>

                        <h5 class="mt-4">Logging Out</h5>
                        <p>Click the <strong>"Logout"</strong> button in the navigation menu to securely end your session. Always log out when using shared computers!</p>

                        <div class="alert alert-warning mt-3">
                            <i class="bi bi-shield-exclamation"></i> <strong>Security Tip:</strong> Never share your password with anyone. SmartVest will never ask for your password via email or phone.
                        </div>
                    </div>
                </div>
            </section>

            <!-- Using the Dashboard -->
            <section id="dashboard" class="mb-5">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-green), var(--secondary-green)); color: white;">
                        <h3 class="mb-0"><i class="bi bi-speedometer2"></i> Using the Dashboard</h3>
                    </div>
                    <div class="card-body">
                        <p>Your dashboard is the central hub for managing your portfolio. Here's what you'll find:</p>

                        <h6 class="mt-3">Portfolio Statistics</h6>
                        <ul>
                            <li><strong>Total Portfolio Value:</strong> The combined value of all your stock holdings</li>
                            <li><strong>Total Holdings:</strong> The number of different stocks in your portfolio</li>
                        </ul>

                        <h6 class="mt-3">Stock Holdings Table</h6>
                        <p>Your stocks are displayed in a comprehensive table showing:</p>
                        <ul>
                            <li><strong>Ticker Symbol:</strong> The stock's trading symbol (e.g., AAPL, TSLA)</li>
                            <li><strong>Shares:</strong> Number of shares you own</li>
                            <li><strong>Purchase Price:</strong> Price per share when you bought it</li>
                            <li><strong>Total Value:</strong> Shares × Purchase Price</li>
                            <li><strong>Purchase Date:</strong> When you acquired the stock</li>
                            <li><strong>Sector:</strong> Industry category</li>
                            <li><strong>Risk Level:</strong> Your assigned risk assessment (Low, Medium, High)</li>
                            <li><strong>Actions:</strong> Edit and Delete buttons for each stock</li>
                        </ul>

                        <div class="alert alert-success mt-3">
                            <i class="bi bi-lightbulb"></i> <strong>Pro Tip:</strong> The dashboard automatically updates your portfolio value whenever you add, edit, or delete stocks!
                        </div>
                    </div>
                </div>
            </section>

            <!-- Adding Stocks -->
            <section id="adding-stocks" class="mb-5">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white;">
                        <h3 class="mb-0"><i class="bi bi-plus-circle"></i> Adding Stocks</h3>
                    </div>
                    <div class="card-body">
                        <h5>How to Add a New Stock</h5>
                        <ol>
                            <li>Click <strong>"Add Stock"</strong> in the navigation menu or dashboard</li>
                            <li>Fill in the required information:</li>
                        </ol>

                        <div class="table-responsive mt-3">
                            <table class="table table-bordered">
                                <thead style="background: var(--light-bg);">
                                    <tr>
                                        <th>Field</th>
                                        <th>Description</th>
                                        <th>Example</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Ticker Symbol</strong></td>
                                        <td>The stock's trading symbol (up to 10 characters)</td>
                                        <td>AAPL, TSLA, GOOGL</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Number of Shares</strong></td>
                                        <td>How many shares you purchased (can include decimals)</td>
                                        <td>50, 100.5, 25.25</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Purchase Price</strong></td>
                                        <td>Price per share at purchase (in dollars)</td>
                                        <td>150.00, 245.50</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Purchase Date</strong></td>
                                        <td>When you bought the stock</td>
                                        <td>2024-01-15</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Sector</strong></td>
                                        <td>Industry category from dropdown</td>
                                        <td>Technology, Healthcare, Finance</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Risk Level</strong></td>
                                        <td>Your assessment of the stock's risk</td>
                                        <td>Low, Medium, High</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Notes</strong> (optional)</td>
                                        <td>Any additional information or reminders</td>
                                        <td>Long-term hold, dividend stock</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <ol start="3">
                            <li>Review your entries for accuracy</li>
                            <li>Click <strong>"Add Stock"</strong> to save</li>
                            <li>You'll be redirected to the dashboard with a success message</li>
                        </ol>

                        <div class="alert alert-info mt-3">
                            <i class="bi bi-info-circle"></i> <strong>Note:</strong> All fields except Notes are required. Make sure to enter accurate information for proper portfolio tracking.
                        </div>
                    </div>
                </div>
            </section>

            <!-- Managing Stocks -->
            <section id="managing-stocks" class="mb-5">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-green), var(--secondary-green)); color: white;">
                        <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Managing Stocks</h3>
                    </div>
                    <div class="card-body">
                        <h5>Editing a Stock</h5>
                        <ol>
                            <li>Go to your <strong>Dashboard</strong></li>
                            <li>Find the stock you want to update in the table</li>
                            <li>Click the <strong>"Edit"</strong> button (pencil icon) next to the stock</li>
                            <li>Update any fields you need to change</li>
                            <li>Click <strong>"Update Stock"</strong> to save changes</li>
                            <li>Or click <strong>"Cancel"</strong> to return without saving</li>
                        </ol>

                        <h5 class="mt-4">Deleting a Stock</h5>
                        <ol>
                            <li>Go to your <strong>Dashboard</strong></li>
                            <li>Find the stock you want to remove</li>
                            <li>Click the <strong>"Delete"</strong> button (trash icon) next to the stock</li>
                            <li>A confirmation dialog will appear</li>
                            <li>Click <strong>"OK"</strong> to confirm deletion, or <strong>"Cancel"</strong> to keep the stock</li>
                            <li>The stock will be permanently removed from your portfolio</li>
                        </ol>

                        <div class="alert alert-danger mt-3">
                            <i class="bi bi-exclamation-triangle"></i> <strong>Warning:</strong> Deleting a stock is permanent and cannot be undone. Make sure you really want to remove it before confirming!
                        </div>
                    </div>
                </div>
            </section>

            <!-- Portfolio Statistics -->
            <section id="portfolio-stats" class="mb-5">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white;">
                        <h3 class="mb-0"><i class="bi bi-calculator"></i> Portfolio Statistics</h3>
                    </div>
                    <div class="card-body">
                        <h5>Understanding Your Portfolio Value</h5>
                        <p>SmartVest automatically calculates your portfolio statistics based on the information you provide:</p>

                        <h6 class="mt-3">Total Portfolio Value</h6>
                        <p>This is calculated by multiplying each stock's shares by its purchase price, then summing all holdings together:</p>
                        <div class="bg-light p-3 rounded">
                            <code>Total Portfolio Value = Σ (Shares × Purchase Price) for all stocks</code>
                        </div>
                        <p class="mt-2 small text-muted">Example: If you own 50 shares of AAPL at $150 and 100 shares of TSLA at $200, your portfolio value is (50 × $150) + (100 × $200) = $27,500</p>

                        <h6 class="mt-4">Total Holdings</h6>
                        <p>This is simply the count of different stocks in your portfolio. Each unique stock entry counts as one holding, regardless of the number of shares.</p>

                        <h6 class="mt-4">Risk Assessment</h6>
                        <p>The risk level you assign to each stock is subjective and based on your own research and risk tolerance. Use it to:</p>
                        <ul>
                            <li>Track the overall risk profile of your portfolio</li>
                            <li>Ensure proper diversification across risk levels</li>
                            <li>Make informed decisions about balancing your investments</li>
                        </ul>

                        <div class="alert alert-info mt-3">
                            <i class="bi bi-info-circle"></i> <strong>Important:</strong> SmartVest shows your purchase cost basis, not current market value. For real-time stock prices, consult your broker or financial news sources.
                        </div>
                    </div>
                </div>
            </section>

            <!-- Security & Privacy -->
            <section id="security" class="mb-5">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-green), var(--secondary-green)); color: white;">
                        <h3 class="mb-0"><i class="bi bi-shield-check"></i> Security & Privacy</h3>
                    </div>
                    <div class="card-body">
                        <h5>How We Protect Your Data</h5>
                        
                        <h6 class="mt-3">Password Security</h6>
                        <ul>
                            <li>All passwords are hashed using industry-standard bcrypt encryption</li>
                            <li>Your actual password is never stored in our database</li>
                            <li>Passwords are verified using secure cryptographic methods</li>
                        </ul>

                        <h6 class="mt-3">Session Management</h6>
                        <ul>
                            <li>Secure PHP session handling for maintaining your login state</li>
                            <li>Session-based authentication protects your dashboard and portfolio data</li>
                            <li>Always log out when finished, especially on shared computers</li>
                        </ul>

                        <h6 class="mt-3">Database Security</h6>
                        <ul>
                            <li>Prepared SQL statements prevent SQL injection attacks</li>
                            <li>Session-based access controls ensure only you can view your investments</li>
                            <li>User authentication required for all portfolio operations</li>
                        </ul>

                        <h6 class="mt-3">Best Practices for Users</h6>
                        <ul>
                            <li>Use a strong, unique password (at least 8 characters with mixed case, numbers, and symbols)</li>
                            <li>Never share your login credentials with anyone</li>
                            <li>Always log out when you're done, especially on public or shared devices</li>
                            <li>Keep your email account secure, as it's used for account recovery</li>
                        </ul>

                        <div class="alert alert-success mt-3">
                            <i class="bi bi-check-circle"></i> For more details, please review our <a href="privacy.php" class="alert-link">Privacy Policy</a> and <a href="terms.php" class="alert-link">Terms of Service</a>.
                        </div>
                    </div>
                </div>
            </section>

            <!-- Troubleshooting -->
            <section id="troubleshooting" class="mb-5">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue)); color: white;">
                        <h3 class="mb-0"><i class="bi bi-tools"></i> Troubleshooting</h3>
                    </div>
                    <div class="card-body">
                        <h5>Common Issues & Solutions</h5>

                        <div class="accordion" id="troubleshootAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#trouble1">
                                        I can't log in - "Invalid credentials" error
                                    </button>
                                </h2>
                                <div id="trouble1" class="accordion-collapse collapse show" data-bs-parent="#troubleshootAccordion">
                                    <div class="accordion-body">
                                        <ul>
                                            <li>Double-check that you're entering the correct email address</li>
                                            <li>Ensure your password is correct (passwords are case-sensitive)</li>
                                            <li>Make sure you've completed the registration process</li>
                                            <li>Try clearing your browser cache and cookies</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#trouble2">
                                        My portfolio value seems incorrect
                                    </button>
                                </h2>
                                <div id="trouble2" class="accordion-collapse collapse" data-bs-parent="#troubleshootAccordion">
                                    <div class="accordion-body">
                                        <ul>
                                            <li>Verify the number of shares and purchase price for each stock</li>
                                            <li>Remember: SmartVest calculates based on purchase price, not current market value</li>
                                            <li>Check that all your stocks are properly saved in the dashboard</li>
                                            <li>Try refreshing the page to ensure you're seeing the latest data</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#trouble3">
                                        I accidentally deleted a stock
                                    </button>
                                </h2>
                                <div id="trouble3" class="accordion-collapse collapse" data-bs-parent="#troubleshootAccordion">
                                    <div class="accordion-body">
                                        Unfortunately, stock deletions are permanent and cannot be undone. You'll need to re-add the stock manually with all its details. We recommend keeping a backup record of your investments outside the platform for reference.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#trouble4">
                                        The page won't load or shows an error
                                    </button>
                                </h2>
                                <div id="trouble4" class="accordion-collapse collapse" data-bs-parent="#troubleshootAccordion">
                                    <div class="accordion-body">
                                        <ul>
                                            <li>Try refreshing the page (Ctrl+R or Cmd+R)</li>
                                            <li>Clear your browser cache and cookies</li>
                                            <li>Try using a different browser</li>
                                            <li>Check your internet connection</li>
                                            <li>If the issue persists, contact our support team</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 p-3 border rounded" style="background: var(--light-bg);">
                            <h6><i class="bi bi-question-circle"></i> Still Need Help?</h6>
                            <p class="mb-2">If you can't find a solution to your problem:</p>
                            <ul class="mb-2">
                                <li>Visit our <a href="help.php">Help Center</a> for FAQs</li>
                                <li>Contact us through the <a href="contact.php">Contact Form</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Additional Resources -->
            <section class="mb-5">
                <div class="card" style="background: linear-gradient(135deg, var(--light-bg), #ffffff); border: 2px solid var(--primary-blue);">
                    <div class="card-body text-center">
                        <h4 style="color: var(--primary-blue);"><i class="bi bi-book"></i> Additional Resources</h4>
                        <p>Explore more helpful pages and information:</p>
                        <div class="d-flex justify-content-center gap-2 flex-wrap mt-3">
                            <a href="help.php" class="btn btn-outline-primary">
                                <i class="bi bi-question-circle"></i> Help Center
                            </a>
                            <a href="about.php" class="btn btn-outline-primary">
                                <i class="bi bi-info-circle"></i> About Us
                            </a>
                            <a href="privacy.php" class="btn btn-outline-primary">
                                <i class="bi bi-shield-lock"></i> Privacy Policy
                            </a>
                            <a href="terms.php" class="btn btn-outline-primary">
                                <i class="bi bi-file-text"></i> Terms of Service
                            </a>
                            <a href="contact.php" class="btn btn-outline-primary">
                                <i class="bi bi-envelope"></i> Contact Support
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<style>
    .list-group-item-action:hover {
        background-color: var(--light-bg);
        color: var(--primary-blue);
    }
    
    .list-group-item-action.active {
        background-color: var(--primary-blue);
        border-color: var(--primary-blue);
    }
    
    section {
        scroll-margin-top: 20px;
    }
    
    code {
        color: var(--primary-blue);
        background: var(--light-bg);
        padding: 2px 6px;
        border-radius: 3px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.list-group-item-action');
    
    function highlightNav() {
        let current = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (window.pageYOffset >= sectionTop - 100) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.add('active');
            }
        });
    }
    
    window.addEventListener('scroll', highlightNav);
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetSection = document.getElementById(targetId);
            if (targetSection) {
                window.scrollTo({
                    top: targetSection.offsetTop - 20,
                    behavior: 'smooth'
                });
            }
        });
    });
});
</script>

<?php require_once 'footer.php'; ?>
