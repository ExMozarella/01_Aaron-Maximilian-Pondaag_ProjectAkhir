<?php
$page_title = "Add Stock";
require_once 'header.php';
require_once 'db_config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && is_db_connected()) {
    $user_id = $_SESSION['user_id'];
    $ticker_symbol = strtoupper(trim($_POST['ticker_symbol']));
    $shares = floatval($_POST['shares']);
    $purchase_price = floatval($_POST['purchase_price']);
    $purchase_date = $_POST['purchase_date'];
    $sector = $_POST['sector'];
    $risk_level = $_POST['risk_level'];
    
    // Validation
    if (empty($ticker_symbol) || $shares <= 0 || $purchase_price <= 0 || empty($purchase_date) || empty($sector) || empty($risk_level)) {
        $error = 'All fields are required and must have valid values.';
    } else {
        // Insert stock
        $stmt = $conn->prepare("INSERT INTO stocks (user_id, ticker_symbol, shares, purchase_price, purchase_date, sector, risk_level) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isddsss", $user_id, $ticker_symbol, $shares, $purchase_price, $purchase_date, $sector, $risk_level);
        
        if ($stmt->execute()) {
            header('Location: dashboard.php?success=added');
            exit;
        } else {
            $error = 'Failed to add stock. Please try again.';
        }
        $stmt->close();
    }
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card p-4">
                <h2 class="mb-4" style="color: var(--primary-blue);">
                    <i class="bi bi-plus-circle"></i> Add New Investment
                </h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <!-- 1. Text Input: Ticker Symbol -->
                    <div class="mb-3">
                        <label for="ticker_symbol" class="form-label">
                            <i class="bi bi-hash"></i> Stock Ticker Symbol
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="ticker_symbol" 
                               name="ticker_symbol" 
                               placeholder="e.g., AAPL, TSLA, GOOGL"
                               maxlength="10"
                               value="<?php echo isset($_POST['ticker_symbol']) ? htmlspecialchars($_POST['ticker_symbol']) : ''; ?>"
                               required>
                        <small class="text-muted">Enter the stock ticker symbol (e.g., AAPL for Apple Inc.)</small>
                    </div>
                    
                    <!-- 2. Number Input: Shares -->
                    <div class="mb-3">
                        <label for="shares" class="form-label">
                            <i class="bi bi-bar-chart"></i> Number of Shares
                        </label>
                        <input type="number" 
                               class="form-control" 
                               id="shares" 
                               name="shares" 
                               step="0.0001"
                               min="0.0001"
                               placeholder="e.g., 50"
                               value="<?php echo isset($_POST['shares']) ? htmlspecialchars($_POST['shares']) : ''; ?>"
                               required>
                        <small class="text-muted">How many shares did you purchase?</small>
                    </div>
                    
                    <!-- 3. Number Input (Float): Purchase Price -->
                    <div class="mb-3">
                        <label for="purchase_price" class="form-label">
                            <i class="bi bi-currency-dollar"></i> Purchase Price per Share
                        </label>
                        <input type="number" 
                               class="form-control" 
                               id="purchase_price" 
                               name="purchase_price" 
                               step="0.01"
                               min="0.01"
                               placeholder="e.g., 145.50"
                               value="<?php echo isset($_POST['purchase_price']) ? htmlspecialchars($_POST['purchase_price']) : ''; ?>"
                               required>
                        <small class="text-muted">Price per share in USD</small>
                    </div>
                    
                    <!-- 4. Date Input: Purchase Date -->
                    <div class="mb-3">
                        <label for="purchase_date" class="form-label">
                            <i class="bi bi-calendar"></i> Date of Purchase
                        </label>
                        <input type="date" 
                               class="form-control" 
                               id="purchase_date" 
                               name="purchase_date"
                               max="<?php echo date('Y-m-d'); ?>"
                               value="<?php echo isset($_POST['purchase_date']) ? htmlspecialchars($_POST['purchase_date']) : ''; ?>"
                               required>
                        <small class="text-muted">When did you buy this stock?</small>
                    </div>
                    
                    <!-- 5. Select Dropdown: Sector -->
                    <div class="mb-3">
                        <label for="sector" class="form-label">
                            <i class="bi bi-pie-chart"></i> Sector
                        </label>
                        <select class="form-select" id="sector" name="sector" required>
                            <option value="">-- Select Sector --</option>
                            <option value="Technology" <?php echo (isset($_POST['sector']) && $_POST['sector'] == 'Technology') ? 'selected' : ''; ?>>Technology</option>
                            <option value="Finance" <?php echo (isset($_POST['sector']) && $_POST['sector'] == 'Finance') ? 'selected' : ''; ?>>Finance</option>
                            <option value="Energy" <?php echo (isset($_POST['sector']) && $_POST['sector'] == 'Energy') ? 'selected' : ''; ?>>Energy</option>
                            <option value="Healthcare" <?php echo (isset($_POST['sector']) && $_POST['sector'] == 'Healthcare') ? 'selected' : ''; ?>>Healthcare</option>
                            <option value="Retail" <?php echo (isset($_POST['sector']) && $_POST['sector'] == 'Retail') ? 'selected' : ''; ?>>Retail</option>
                            <option value="Manufacturing" <?php echo (isset($_POST['sector']) && $_POST['sector'] == 'Manufacturing') ? 'selected' : ''; ?>>Manufacturing</option>
                            <option value="Real Estate" <?php echo (isset($_POST['sector']) && $_POST['sector'] == 'Real Estate') ? 'selected' : ''; ?>>Real Estate</option>
                            <option value="Consumer Goods" <?php echo (isset($_POST['sector']) && $_POST['sector'] == 'Consumer Goods') ? 'selected' : ''; ?>>Consumer Goods</option>
                        </select>
                        <small class="text-muted">Which industry sector does this stock belong to?</small>
                    </div>
                    
                    <!-- 6. Radio Buttons: Risk Level -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-exclamation-triangle"></i> Risk Level
                        </label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" 
                                       type="radio" 
                                       name="risk_level" 
                                       id="risk_low" 
                                       value="Low"
                                       <?php echo (isset($_POST['risk_level']) && $_POST['risk_level'] == 'Low') ? 'checked' : ''; ?>
                                       required>
                                <label class="form-check-label" for="risk_low">
                                    <span class="badge-low">Low</span>
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" 
                                       type="radio" 
                                       name="risk_level" 
                                       id="risk_medium" 
                                       value="Medium"
                                       <?php echo (isset($_POST['risk_level']) && $_POST['risk_level'] == 'Medium') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="risk_medium">
                                    <span class="badge-medium">Medium</span>
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" 
                                       type="radio" 
                                       name="risk_level" 
                                       id="risk_high" 
                                       value="High"
                                       <?php echo (isset($_POST['risk_level']) && $_POST['risk_level'] == 'High') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="risk_high">
                                    <span class="badge-high">High</span>
                                </label>
                            </div>
                        </div>
                        <small class="text-muted">How risky do you consider this investment?</small>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-check-circle"></i> Add Stock
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
