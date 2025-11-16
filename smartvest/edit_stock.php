<?php
$page_title = "Edit Stock";
require_once 'header.php';
require_once 'db_config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$stock_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];
$error = '';
$stock = null;

// Fetch stock data
if (is_db_connected()) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM stocks WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $stock_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $stock = $result->fetch_assoc();
    } else {
        header('Location: dashboard.php');
        exit;
    }
    $stmt->close();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && is_db_connected()) {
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
        // Update stock
        global $conn;
        $stmt = $conn->prepare("UPDATE stocks SET ticker_symbol = ?, shares = ?, purchase_price = ?, purchase_date = ?, sector = ?, risk_level = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("sddssiii", $ticker_symbol, $shares, $purchase_price, $purchase_date, $sector, $risk_level, $stock_id, $user_id);
        
        if ($stmt->execute()) {
            header('Location: dashboard.php?success=updated');
            exit;
        } else {
            $error = 'Failed to update stock. Please try again.';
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
                    <i class="bi bi-pencil-square"></i> Edit Investment
                </h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($stock): ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="ticker_symbol" class="form-label">
                            <i class="bi bi-hash"></i> Stock Ticker Symbol
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="ticker_symbol" 
                               name="ticker_symbol" 
                               maxlength="10"
                               value="<?php echo htmlspecialchars($stock['ticker_symbol']); ?>"
                               required>
                    </div>
                    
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
                               value="<?php echo htmlspecialchars($stock['shares']); ?>"
                               required>
                    </div>
                    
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
                               value="<?php echo htmlspecialchars($stock['purchase_price']); ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="purchase_date" class="form-label">
                            <i class="bi bi-calendar"></i> Date of Purchase
                        </label>
                        <input type="date" 
                               class="form-control" 
                               id="purchase_date" 
                               name="purchase_date"
                               max="<?php echo date('Y-m-d'); ?>"
                               value="<?php echo htmlspecialchars($stock['purchase_date']); ?>"
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="sector" class="form-label">
                            <i class="bi bi-pie-chart"></i> Sector
                        </label>
                        <select class="form-select" id="sector" name="sector" required>
                            <option value="">-- Select Sector --</option>
                            <option value="Technology" <?php echo ($stock['sector'] == 'Technology') ? 'selected' : ''; ?>>Technology</option>
                            <option value="Finance" <?php echo ($stock['sector'] == 'Finance') ? 'selected' : ''; ?>>Finance</option>
                            <option value="Energy" <?php echo ($stock['sector'] == 'Energy') ? 'selected' : ''; ?>>Energy</option>
                            <option value="Healthcare" <?php echo ($stock['sector'] == 'Healthcare') ? 'selected' : ''; ?>>Healthcare</option>
                            <option value="Retail" <?php echo ($stock['sector'] == 'Retail') ? 'selected' : ''; ?>>Retail</option>
                            <option value="Manufacturing" <?php echo ($stock['sector'] == 'Manufacturing') ? 'selected' : ''; ?>>Manufacturing</option>
                            <option value="Real Estate" <?php echo ($stock['sector'] == 'Real Estate') ? 'selected' : ''; ?>>Real Estate</option>
                            <option value="Consumer Goods" <?php echo ($stock['sector'] == 'Consumer Goods') ? 'selected' : ''; ?>>Consumer Goods</option>
                        </select>
                    </div>
                    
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
                                       <?php echo ($stock['risk_level'] == 'Low') ? 'checked' : ''; ?>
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
                                       <?php echo ($stock['risk_level'] == 'Medium') ? 'checked' : ''; ?>>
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
                                       <?php echo ($stock['risk_level'] == 'High') ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="risk_high">
                                    <span class="badge-high">High</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-check-circle"></i> Update Stock
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
