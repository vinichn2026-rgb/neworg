<?php
session_start();
$conn = new mysqli("localhost", "root", "", "registration_db");
$message = "";

if (isset($_POST['add_product'])) {
    $p_name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $p_price = $_POST['p_price'];
    $p_category = $_POST['p_category'];
    
    // Image Upload Logic
    $image = $_FILES['p_image']['name'];
    $image_size = $_FILES['p_image']['size'];
    $image_tmp_name = $_FILES['p_image']['tmp_name'];
    $image_folder = 'uploaded_img/' . $image;

    // Check if folder exists, if not create it
    if (!file_exists('uploaded_img')) {
        mkdir('uploaded_img', 0777, true);
    }

    $select_product = mysqli_query($conn, "SELECT name FROM `products` WHERE name = '$p_name'");

    if (mysqli_num_rows($select_product) > 0) {
        $message = "Product name already exists!";
    } else {
        if ($image_size > 2000000) {
            $message = "Image size is too large (Max 2MB)!";
        } else {
            $insert_query = "INSERT INTO `products`(name, price, category, image) VALUES(?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("sdss", $p_name, $p_price, $p_category, $image);

            if ($stmt->execute()) {
                move_uploaded_file($image_tmp_name, $image_folder);
                $message = "Product added successfully!";
            } else {
                $message = "Database error: Could not add product.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Organic Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/add_product.css">
</head>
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
            <h4 class="m-0">Add New Product</h4>
    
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
            <div class="form-container bg-white p-4 shadow-sm rounded">
                <?php if($message != ""): ?>
                    <div class="alert alert-success alert-dismissible fade show"><?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="p_name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (₹)</label>
                            <input type="number" step="0.01" name="p_price" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select name="p_category" class="form-select">
                                <option value="fruits">Fruits</option>
                                <option value="vegetables">Vegetables</option>
                                <option value="dairy">Dairy</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image</label>
                        <input type="file" name="p_image" accept="image/*" class="form-control" required id="imageInput">
                        <div class="mt-2">
                            <img src="" id="imagePreview" style="max-width: 150px; display: none; border-radius: 8px;">
                        </div>
                    </div>
                    <button type="submit" name="add_product" class="btn btn-success">Add to Inventory</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        imageInput.onchange = evt => {
            const [file] = imageInput.files;
            if (file) {
                imagePreview.src = URL.createObjectURL(file);
                imagePreview.style.display = 'block';
            }
        }
    </script>
</body>
</html>