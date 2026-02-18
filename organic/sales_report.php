<?php 
session_start();
$conn = new mysqli("localhost", "root", "", "registration_db");

// Handle Date Filtering
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01'); // Default: Start of month
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');    // Default: Today

// Fetch Sales Data based on dates
$query = "SELECT * FROM orders WHERE order_date BETWEEN '$start_date' AND '$end_date' ORDER BY order_date DESC";
$result = $conn->query($query);

// Calculate Totals for Stat Cards
$total_revenue = 0;
$total_orders = 0;
if ($result) {
    $total_orders = $result->num_rows;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report - Organic Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/admin_dashboard.css">
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-leaf"></i> Organic Admin
        </div>
        <nav class="mt-4">
             <a href="admin_dashboard.php" class="nav-link active"><i class="fas fa-th-large"></i> Dashboard</a>
            <a href="all_product.php" class="nav-link"><i class="fas fa-box"></i>All Products</a>
            <a href="add_product.php" class="nav-link"><i class="fas fa-box"></i> Add Products</a>

            <a href="orders.php" class="nav-link"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="customers.php" class="nav-link"><i class="fas fa-users"></i> Customers</a>
            <a href="sales_report.php" class="nav-link"><i class="fas fa-chart-line"></i> Sales Report</a>
            <a href="logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-nav">
            <h4 class="m-0">Sales Analytics</h4>
             <a href="index.php" class="btn btn-outline-success btn-sm rounded-pill me-3 px-3">
            <i class="fas fa-external-link-alt me-1"></i> View site
        </a>
            <div class="user-profile">
                <span>Welcome, <strong>Admin</strong></span>
                <img src="https://ui-avatars.com/api/?name=Admin&background=4caf50&color=fff" class="rounded-circle ms-2" width="35">
            </div>
        </div>

        <div class="table-container mb-4">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success w-100"><i class="fas fa-filter me-2"></i>Generate Report</button>
                </div>
            </form>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-info">
                        <p>Total Revenue (Selected Range)</p>
                        <h3 id="displayRevenue">₹0</h3>
                    </div>
                    <div class="stat-icon"><i class="fas fa-coins text-warning"></i></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-info">
                        <p>Orders Count</p>
                        <h3><?php echo $total_orders; ?></h3>
                    </div>
                    <div class="stat-icon"><i class="fas fa-clipboard-list text-info"></i></div>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="m-0">Detailed Sales Report</h5>
                <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-print me-2"></i>Print Report
                </button>
            </div>
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($result && $result->num_rows > 0): 
                        while($row = $result->fetch_assoc()): 
                            $total_revenue += $row['total_amount'];
                    ?>
                    <tr>
                        <td><?php echo date('d M Y', strtotime($row['order_date'])); ?></td>
                        <td><strong>#<?php echo $row['id']; ?></strong></td>
                        <td><?php echo $row['customer_name']; ?></td>
                        <td>
                            <span class="status-badge status-paid">Completed</span>
                        </td>
                        <td class="text-end fw-bold">₹<?php echo number_format($row['total_amount'], 2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <tr class="table-dark">
                        <td colspan="4" class="text-end fw-bold">GRAND TOTAL:</td>
                        <td class="text-end fw-bold">₹<?php echo number_format($total_revenue, 2); ?></td>
                    </tr>
                    <?php else: ?>
                    <tr><td colspan="5" class="text-center py-4">No sales found for this period.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Update the stat card revenue display from the PHP calculation
        document.getElementById('displayRevenue').innerText = '₹<?php echo number_format($total_revenue, 2); ?>';
    </script>
</body>
</html>