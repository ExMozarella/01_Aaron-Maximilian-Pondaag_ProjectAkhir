<?php
$page_title = "Contact Us";
require_once 'header.php';
require_once 'db_config.php';

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    // Validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // In a real application, you would send an email here
        // For now, we'll just show a success message
        $success = 'Thank you for contacting us! We\'ll get back to you within 24-48 hours.';
        
        // Clear form fields
        $name = $email = $subject = $message = '';
    }
}
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="display-5 fw-bold" style="color: var(--primary-blue);">Contact Us</h1>
            <p class="lead text-muted">We'd love to hear from you</p>
        </div>
    </div>

    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-6 mb-4">
            <div class="card p-4">
                <h3 class="mb-4" style="color: var(--primary-blue);">Send us a Message</h3>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" 
                               class="form-control" 
                               id="name" 
                               name="name" 
                               value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               name="email" 
                               value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <select class="form-select" id="subject" name="subject" required>
                            <option value="">-- Select a subject --</option>
                            <option value="General Inquiry" <?php echo (isset($subject) && $subject == 'General Inquiry') ? 'selected' : ''; ?>>General Inquiry</option>
                            <option value="Technical Support" <?php echo (isset($subject) && $subject == 'Technical Support') ? 'selected' : ''; ?>>Technical Support</option>
                            <option value="Account Issues" <?php echo (isset($subject) && $subject == 'Account Issues') ? 'selected' : ''; ?>>Account Issues</option>
                            <option value="Feature Request" <?php echo (isset($subject) && $subject == 'Feature Request') ? 'selected' : ''; ?>>Feature Request</option>
                            <option value="Bug Report" <?php echo (isset($subject) && $subject == 'Bug Report') ? 'selected' : ''; ?>>Bug Report</option>
                            <option value="Partnership" <?php echo (isset($subject) && $subject == 'Partnership') ? 'selected' : ''; ?>>Partnership Opportunity</option>
                            <option value="Other" <?php echo (isset($subject) && $subject == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" 
                                  id="message" 
                                  name="message" 
                                  rows="6" 
                                  required><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="bi bi-send"></i> Send Message
                    </button>
                </form>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="col-lg-6">
            <div class="card p-4 mb-4">
                <h3 class="mb-4" style="color: var(--primary-blue);">Get in Touch</h3>
                
                <div class="mb-4">
                    <div class="d-flex align-items-start mb-3">
                        <i class="bi bi-envelope-fill me-3 mt-1" style="font-size: 1.5rem; color: var(--primary-blue);"></i>
                        <div>
                            <h5>Email</h5>
                            <p class="text-muted mb-0">support@smartvest.com</p>
                            <p class="text-muted small">We typically respond within 24-48 hours</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-3">
                        <i class="bi bi-clock-fill me-3 mt-1" style="font-size: 1.5rem; color: var(--primary-green);"></i>
                        <div>
                            <h5>Support Hours</h5>
                            <p class="text-muted mb-0">Monday - Friday: 9:00 AM - 6:00 PM EST</p>
                            <p class="text-muted mb-0">Saturday: 10:00 AM - 4:00 PM EST</p>
                            <p class="text-muted mb-0">Sunday: Closed</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start">
                        <i class="bi bi-geo-alt-fill me-3 mt-1" style="font-size: 1.5rem; color: #f59e0b;"></i>
                        <div>
                            <h5>Office</h5>
                            <p class="text-muted mb-0">123 Finance Street, Suite 500</p>
                            <p class="text-muted mb-0">New York, NY 10004</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-4" style="background: linear-gradient(135deg, var(--light-bg), #ffffff);">
                <h4 class="mb-3" style="color: var(--primary-blue);">Quick Links</h4>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-question-circle text-primary me-2"></i>
                        <a href="help.php">Visit our Help Center</a> for instant answers
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-shield-check text-success me-2"></i>
                        <a href="privacy.php">Privacy Policy</a> - How we protect your data
                    </li>
                    <li>
                        <i class="bi bi-file-text text-warning me-2"></i>
                        <a href="terms.php">Terms of Service</a> - Our service agreement
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- FAQ Teaser -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card p-5 text-center" style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white;">
                <h3 class="mb-3">Looking for Quick Answers?</h3>
                <p class="mb-4">Check out our Help Center for answers to frequently asked questions</p>
                <a href="help.php" class="btn btn-light btn-lg" style="display: inline-block; width: auto;">
                    <i class="bi bi-book"></i> Visit Help Center
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>