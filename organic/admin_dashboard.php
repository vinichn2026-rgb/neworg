<?php 
session_start();
// Add logic here to check if the user is an ADMIN
// if ($_SESSION['role'] !== 'admin') { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Organic Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
      <link rel="stylesheet" href="./css/admin_dashboard.css">

   
</head>
<body>

    <div class="sidebar">
       <div class="sidebar-brand">
    <a href="index.php" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-leaf"></i> 
        <span>Organic Admin</span>
    </a>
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
    <h4 class="m-0">Dashboard Overview</h4>
    
    <div class="d-flex align-items-center">
        <a href="index.php" class="btn btn-outline-success btn-sm rounded-pill me-3 px-3">
            <i class="fas fa-external-link-alt me-1"></i> View site
        </a>

        <div class="user-profile border-start ps-3">
            <span>Welcome, <strong>Admin</strong></span>
            <img src="https://ui-avatars.com/api/?name=Admin&background=4caf50&color=fff" class="rounded-circle ms-2" width="35">
        </div>
    </div>
</div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-info"><p>Total Sales</p><h3>₹45,200</h3></div>
                    <div class="stat-icon"><i class="fas fa-wallet"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-info"><p>Total Orders</p><h3>128</h3></div>
                    <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-info"><p>New Users</p><h3>24</h3></div>
                    <div class="stat-icon"><i class="fas fa-user-plus"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-info"><p>Products</p><h3>56</h3></div>
                    <div class="stat-icon"><i class="fas fa-seedling"></i></div>
                </div>
            </div>
        </div>

        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="m-0">Recent Orders</h5>
                <button class="btn btn-sm btn-outline-dark">View All</button>
            </div>
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#ORD-8821</td>
                        <td>Priya Sharma</td>
                        <td>Organic Lemon (1kg)</td>
                        <td>₹120.00</td>
                        <td><span class="status-badge status-paid">Completed</span></td>
                        <td><button class="btn btn-sm btn-light"><i class="fas fa-eye"></i></button></td>
                    </tr>
                    <tr>
                        <td>#ORD-8822</td>
                        <td>Rahul Patel</td>
                        <td>Exotic Fruits Box</td>
                        <td>₹850.00</td>
                        <td><span class="status-badge status-pending">Pending</span></td>
                        <td><button class="btn btn-sm btn-light"><i class="fas fa-eye"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>