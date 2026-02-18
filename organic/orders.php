<?php
session_start();
$conn = new mysqli("localhost", "root", "", "registration_db");

// Redirect if not logged in (Assuming you have user sessions)
if(!isset($_SESSION['user_id'])){
   // header('location:login.php');
}
$user_id = $_SESSION['user_id'] ?? 1; // Defaulting to 1 for testing
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Orders - Organic Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .order-card { border-left: 5px solid #198754; transition: 0.3s; }
        .status-pending { color: #ff9800; font-weight: bold; }
        .status-completed { color: #198754; font-weight: bold; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white shadow-sm mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-success" href="index.php"><i class="fas fa-leaf"></i> Organic</a>
        <a href="shop.php" class="btn btn-outline-success btn-sm">Back to Shop</a>
    </div>
</nav>

<div class="container">
    <h3 class="fw-bold mb-4 text-center">Your Order History</h3>
    
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <?php
                $select_orders = mysqli_query($conn, "SELECT * FROM `orders` WHERE user_id = '$user_id' ORDER BY placed_on DESC");
                if(mysqli_num_rows($select_orders) > 0){
                    while($fetch_orders = mysqli_fetch_assoc($select_orders)){
            ?>
            <div class="card mb-3 shadow-sm order-card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <small class="text-muted d-block">ORDER PLACED</small>
                            <span><?php echo date('d M, Y', strtotime($fetch_orders['placed_on'])); ?></span>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">TOTAL PRICE</small>
                            <span class="text-success fw-bold">₹<?php echo number_format($fetch_orders['total_price'], 2); ?></span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">ITEMS</small>
                            <span class="text-truncate d-inline-block" style="max-width: 100%;"><?php echo $fetch_orders['total_products']; ?></span>
                        </div>
                        <div class="col-md-2 text-end">
                            <span class="badge <?php echo ($fetch_orders['status'] == 'completed') ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                <?php echo ucfirst($fetch_orders['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                    }
                } else {
                    echo '<div class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <p class="lead">No orders found yet!</p>
                            <a href="shop.php" class="btn btn-success">Start Shopping</a>
                          </div>';
                }
            ?>
        </div>
    </div>
</div>

</body>
</html>