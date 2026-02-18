<?php
session_start();
$conn = new mysqli("localhost", "root", "", "registration_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Build your query
$query = "SELECT * FROM users ORDER BY id DESC"; 

// Execute
$result = $conn->query($query);

// CHECK IF QUERY WORKED
if (!$result) {
    // This line will explain WHY it failed (e.g., "Table users doesn't exist")
    die("SQL Error: " . $conn->error); 
}

$total_customers = $result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management - Organic Admin</title>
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
      
 <div class="top-nav d-flex justify-content-between align-items-center">
            <h4 class="m-0">Customer Management</h4>
    
    <div class="d-flex align-items-center">
        <a href="index.php" class="btn btn-outline-success btn-sm rounded-pill me-3 px-3">
            <i class="fas fa-external-link-alt me-1"></i> View Site
        </a>

        <div class="user-profile border-start ps-3">
            <span>Welcome, <strong>Admin</strong></span>
            <img src="https://ui-avatars.com/api/?name=Admin&background=4caf50&color=fff" class="rounded-circle ms-2" width="35">
        </div>
    </div>
</div>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-info">
                        <p>Total Registered Customers</p>
                        <h3><?php echo $total_customers; ?></h3>
                    </div>
                    <div class="stat-icon"><i class="fas fa-users text-success"></i></div>
                </div>
            </div>
        </div>

        <div class="table-container mb-4">
            <form method="GET" class="row g-3">
                <div class="col-md-10">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
<input type="text" name="search" class="form-control border-start-0" 
       placeholder="Search by name or email..." 
       value="<?php echo htmlspecialchars($search ?? ''); ?>">                  
      </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success w-100">Search</button>
                </div>
            </form>
        </div>

        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="m-0">Customer Directory</h5>
                <button class="btn btn-sm btn-outline-dark"><i class="fas fa-download me-2"></i>Export CSV</button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Email Address</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#USR-<?php echo $row['id']; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row['first_name']); ?>&background=random" class="rounded-circle me-3" width="35">
                                        <strong><?php echo $row['first_name']; ?></strong>
                                    </div>
                                </td>
                                <td><?php echo $row['email']; ?></td>
                                <td><span class="badge bg-success-subtle text-success border border-success-subtle px-3">Active</span></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="view_customer.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light border" title="View Details"><i class="fas fa-eye"></i></a>
                                        <button class="btn btn-sm btn-light border text-danger" title="Suspend"><i class="fas fa-ban"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No customers found matching your search.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>