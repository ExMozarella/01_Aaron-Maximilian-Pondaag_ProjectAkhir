<?php
$page_title = "Dashboard";
require_once 'header.php';
require_once 'db_config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stocks = [];
$total_portfolio_value = 0;
$total_investment = 0;

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete']) && is_db_connected()) {
    $delete_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM stocks WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $delete_id, $user_id);
    
    if ($stmt->execute()) {
        header('Location: dashboard.php?success=deleted');
        exit;
    }
    $stmt->close();
}

// Fetch user's stocks
if (is_db_connected()) {
    $stmt = $conn->prepare("SELECT * FROM stocks WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $stocks[] = $row;
        $current_value = $row['shares'] * $row['purchase_price'];
        $total_portfolio_value += $current_value;
        $total_investment += $current_value;
    }
    $stmt->close();
}
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-3"><i class="bi bi-speedometer2"></i> My Portfolio Dashboard</h1>
            <p class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
        </div>
    </div>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i>
            <?php
            if ($_GET['success'] == 'added') echo 'Stock added successfully!';
            elseif ($_GET['success'] == 'updated') echo 'Stock updated successfully!';
            elseif ($_GET['success'] == 'deleted') echo 'Stock deleted successfully!';
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Portfolio Stats -->
    <div class="row mb-5">
        <div class="col-md-6">
            <div class="stats-card">
                <h3>$<?php echo number_format($total_portfolio_value, 2); ?></h3>
                <p>Total Portfolio Value</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stats-card" style="background: linear-gradient(135deg, var(--primary-green) 0%, var(--secondary-green) 100%);">
                <h3><?php echo count($stocks); ?></h3>
                <p>Total Holdings</p>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <a href="add_stock.php" class="btn btn-primary-custom">
                <i class="bi bi-plus-circle"></i> Add New Stock
            </a>
        </div>
    </div>
    
    <!-- Stocks Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header" style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white;">
                    <h5 class="mb-0"><i class="bi bi-table"></i> My Stock Holdings</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($stocks)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <p class="text-muted mt-3">No stocks in your portfolio yet.</p>
                            <a href="add_stock.php" class="btn btn-primary-custom">Add Your First Stock</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%); color: white;">
                                    <tr>
                                        <th>Ticker</th>
                                        <th>Shares</th>
                                        <th>Purchase Price</th>
                                        <th>Current Value</th>
                                        <th>Purchase Date</th>
                                        <th>Sector</th>
                                        <th>Risk Level</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stocks as $stock): 
                                        $current_value = $stock['shares'] * $stock['purchase_price'];
                                    ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($stock['ticker_symbol']); ?></strong></td>
                                            <td><?php echo number_format($stock['shares'], 4); ?></td>
                                            <td>$<?php echo number_format($stock['purchase_price'], 2); ?></td>
                                            <td><strong>$<?php echo number_format($current_value, 2); ?></strong></td>
                                            <td><?php echo date('M d, Y', strtotime($stock['purchase_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($stock['sector']); ?></td>
                                            <td>
                                                <span class="badge-<?php echo strtolower($stock['risk_level']); ?>">
                                                    <?php echo htmlspecialchars($stock['risk_level']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="edit_stock.php?id=<?php echo $stock['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="dashboard.php?delete=<?php echo $stock['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Are you sure you want to delete this stock?');">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
