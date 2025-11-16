<?php
$page_title = "Privacy Policy";
require_once 'header.php';
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="display-5 fw-bold" style="color: var(--primary-blue);">Privacy Policy</h1>
            <p class="text-muted">Last Updated: November 12, 2025</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-9 mx-auto">
            <div class="card p-4 mb-4">
                <h3 style="color: var(--primary-blue);">Introduction</h3>
                <p>At SmartVest, we take your privacy seriously. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our personal stock portfolio management platform.</p>
            </div>

            <div class="card p-4 mb-4">
                <h3 style="color: var(--primary-blue);">Information We Collect</h3>
                <h5 class="mt-3">Personal Information</h5>
                <p>When you register for an account, we collect:</p>
                <ul>
                    <li>Your name</li>
                    <li>Email address</li>
                    <li>Encrypted password (using bcrypt hashing)</li>
                </ul>

                <h5 class="mt-4">Portfolio Data</h5>
                <p>When you add investments to your portfolio, we store:</p>
                <ul>
                    <li>Stock ticker symbols</li>
                    <li>Number of shares</li>
                    <li>Purchase prices and dates</li>
                    <li>Sector classifications</li>
                    <li>Risk level assessments</li>
                </ul>

                <h5 class="mt-4">Automatically Collected Information</h5>
                <ul>
                    <li>IP addresses</li>
                    <li>Browser type and version</li>
                    <li>Session information</li>
                    <li>Usage patterns and timestamps</li>
                </ul>
            </div>

            <div class="card p-4 mb-4">
                <h3 style="color: var(--primary-blue);">How We Use Your Information</h3>
                <p>We use the information we collect to:</p>
                <ul>
                    <li>Provide and maintain your portfolio management account</li>
                    <li>Calculate and display your portfolio statistics</li>
                    <li>Authenticate your access to the platform</li>
                    <li>Improve our services and user experience</li>
                    <li>Send important updates about your account</li>
                    <li>Respond to your inquiries and support requests</li>
                </ul>
            </div>

            <div class="card p-4 mb-4">
                <h3 style="color: var(--primary-blue);">Data Security</h3>
                <p>We implement industry-standard security measures to protect your information:</p>
                <ul>
                    <li><strong>Password Security:</strong> All passwords are hashed using bcrypt algorithm before storage</li>
                    <li><strong>SQL Injection Protection:</strong> We use prepared statements for all database queries</li>
                    <li><strong>Session Management:</strong> Secure session-based authentication with automatic timeout</li>
                    <li><strong>Data Encryption:</strong> Sensitive data is encrypted both in transit and at rest</li>
                    <li><strong>Access Control:</strong> Only authenticated users can access their own portfolio data</li>
                </ul>
            </div>

            <div class="card p-4 mb-4">
                <h3 style="color: var(--primary-blue);">Data Sharing and Disclosure</h3>
                <p>We do NOT sell, trade, or rent your personal information to third parties. We may share your information only in the following circumstances:</p>
                <ul>
                    <li>With your explicit consent</li>
                    <li>To comply with legal obligations or valid legal requests</li>
                    <li>To protect our rights, privacy, safety, or property</li>
                    <li>In connection with a merger, acquisition, or sale of assets (with prior notice)</li>
                </ul>
            </div>

            <div class="card p-4 mb-4">
                <h3 style="color: var(--primary-blue);">Your Rights</h3>
                <p>You have the right to:</p>
                <ul>
                    <li>Access your personal information</li>
                    <li>Update or correct your data</li>
                    <li>Delete your account and associated data</li>
                    <li>Export your portfolio data</li>
                    <li>Opt-out of marketing communications</li>
                    <li>Request information about how your data is used</li>
                </ul>
            </div>

            <div class="card p-4 mb-4">
                <h3 style="color: var(--primary-blue);">Cookies and Tracking</h3>
                <p>We use session cookies to maintain your logged-in state. These cookies are essential for the platform to function properly and are automatically deleted when you log out or close your browser.</p>
            </div>

            <div class="card p-4 mb-4">
                <h3 style="color: var(--primary-blue);">Changes to This Policy</h3>
                <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new policy on this page and updating the "Last Updated" date.</p>
            </div>

            <div class="card p-4" style="background: linear-gradient(135deg, var(--light-bg), #ffffff);">
                <h3 style="color: var(--primary-blue);">Contact Us</h3>
                <p>If you have questions about this Privacy Policy, please <a href="contact.php">contact us</a>.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
