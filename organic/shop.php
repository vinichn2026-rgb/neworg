<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shopping Cart - Organic Store</title>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="./css/style.css">
</head>

<body>
  <!-- Preloader -->
  <div id="preloader">
    <div class="loader">
      <div class="loader-inner">
        <div class="loader-leaf"></div>
        <div class="loader-leaf"></div>
        <div class="loader-leaf"></div>
        <div class="loader-leaf"></div>
      </div>
      <p>Loading...</p>
    </div>
  </div>

  <button id="scrollTop" class="scroll-top-btn">
    <i class="fas fa-arrow-up"></i>
  </button>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg fixed-top" id="nav">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <i class="fas fa-leaf"></i> Organic
      </a>
      
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav m-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <!-- <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li> -->
          <li class="nav-item"><a class="nav-link" href="about.html">About</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
        </ul>

        <div class="nav-actions">
          <button class="action-btn" id="wishlistBtn"><i class="far fa-heart"></i><span class="badge" id="wishlistCount">0</span></button>
          <button class="action-btn" id="userBtn"><i class="far fa-user"></i></button>
          <button class="action-btn" id="cartBtn"><i class="fas fa-shopping-cart"></i><span class="badge" id="cartCount">0</span></button>
        </div>
      </div>
    </div>
  </nav>

  <!-- PAGE HEADER -->
  <section class="page-header">
    <div class="container">
      <h1>Shopping Cart</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Cart</li>
        </ol>
      </nav>
    </div>
  </section>

  <!-- CART SECTION -->
  <section class="cart-page-section">
    <div class="container">
      <div class="row">
        <div class="col-lg-8" data-aos="fade-right">
          <div class="cart-table">
            <table>
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Price</th>
                  <th>Quantity</th>
                  <th>Total</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="cartTableBody">
                <!-- Cart items will be loaded dynamically -->
              </tbody>
            </table>
          </div>
          
          <div class="cart-empty-page" id="cartEmptyPage">
            <i class="fas fa-shopping-basket"></i>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added any items to your cart yet.</p>
            <a href="shop.html" class="btn-primary">Continue Shopping</a>
          </div>
          
          <div class="cart-actions" id="cartActions">
            <a href="shop.html" class="btn-secondary">
              <i class="fas fa-arrow-left"></i> Continue Shopping
            </a>
            <button class="btn-outline" id="clearCartBtn">
              <i class="fas fa-trash"></i> Clear Cart
            </button>
          </div>
        </div>
        
        <div class="col-lg-4" data-aos="fade-left">
          <div class="cart-summary" id="cartSummary">
            <h4>Cart Summary</h4>
            
            <div class="summary-row">
              <span>Subtotal</span>
              <span id="summarySubtotal">₹0.00</span>
            </div>
            
            <div class="summary-row">
              <span>Shipping</span>
              <span id="summaryShipping">₹0.00</span>
            </div>
            
            <div class="summary-row">
              <span>Tax (18%)</span>
              <span id="summaryTax">₹0.00</span>
            </div>
            
            <div class="coupon-section">
              <h5>Have a coupon?</h5>
              <div class="coupon-input">
                <input type="text" id="couponInput" placeholder="Enter coupon code">
                <button id="applyCoupon">Apply</button>
              </div>
              <p class="coupon-message" id="couponMessage"></p>
            </div>
            
            <div class="summary-total">
              <span>Total</span>
              <span id="summaryTotal">₹0.00</span>
            </div>
            
            <a href="checkout.html" class="btn-primary checkout-btn" id="proceedCheckout">
              Proceed to Checkout
            </a>
            
            <div class="secure-checkout">
              <i class="fas fa-lock"></i>
              <span>Secure Checkout</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div class="footer-top">
        <div class="row">
          <div class="col-lg-4 col-md-6">
            <div class="footer-widget">
              <h4><i class="fas fa-leaf"></i> Organic</h4>
              <p>Your trusted source for 100% organic products.</p>
            </div>
          </div>
          <div class="col-lg-2 col-md-6">
            <div class="footer-widget">
              <h5>Quick Links</h5>
              <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.html">Shop</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contact.html">Contact</a></li>
              </ul>
            </div>
          </div>
          <div class="col-lg-2 col-md-6">
            <div class="footer-widget">
              <h5>Help</h5>
              <ul>
                <li><a href="#">FAQs</a></li>
                <li><a href="#">Shipping</a></li>
                <li><a href="#">Returns</a></li>
              </ul>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="footer-widget">
              <h5>Contact</h5>
              <ul class="contact-info">
                <li><i class="fas fa-phone"></i> +91 98765 43210</li>
                <li><i class="fas fa-envelope"></i> hello@organicstore.com</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2024 Organic Store. All Rights Reserved.</p>
      </div>
    </div>
  </footer>

  <!-- Login Modal -->
  <div class="modal-overlay" id="loginModal">
    <div class="modal-content">
      <button class="modal-close" id="closeLoginModal"><i class="fas fa-times"></i></button>
      <form class="auth-form active" id="loginForm">
        <h3>Login</h3>
        <div class="form-group"><input type="email" placeholder="Email" required></div>
        <div class="form-group"><input type="password" placeholder="Password" required></div>
        <button type="submit" class="auth-btn">Login</button>
      </form>
    </div>
  </div>

  <div class="toast-container" id="toastContainer"></div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="./js/main.js"></script>
</body>
</html>     