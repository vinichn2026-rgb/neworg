<?php
session_start();
$conn = new mysqli("localhost", "root", "", "registration_db");

// Fetch all products
$select_products = mysqli_query($conn, "SELECT * FROM `products` ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Products - Organic Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/admin_dashboard.css"> </head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-leaf"></i> Organic Admin</div>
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
            <h4 class="m-0">Product Inventory</h4>
    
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
        <div class="container mt-4">
            <div class="table-container bg-white p-4 shadow-sm rounded">
                <div class="d-flex justify-content-between mb-3">
                    <h5>Manage Products</h5>
                    <a href="add_product.php" class="btn btn-primary btn-sm">+ Add New</a>
                </div>
                
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($select_products) > 0){
                            while($row = mysqli_fetch_assoc($select_products)){ ?>
                            <tr>
                                <td>
                                    <img src="uploaded_img/<?php echo $row['image']; ?>" width="50" height="50" class="rounded" style="object-fit: cover;">
                                </td>
                                <td><strong><?php echo $row['name']; ?></strong></td>
                                <td><span class="badge bg-light text-dark"><?php echo ucfirst($row['category']); ?></span></td>
                                <td>₹<?php echo number_format($row['price'], 2); ?></td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                    <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php } } else { ?>
                            <tr><td colspan="5" class="text-center">No products found.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>