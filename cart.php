<?php
// Coupon Discount Logic
$total = 178.00; // Example subtotal
$discount = 0;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['coupon'])) {
    $coupon = trim($_POST['coupon']);
    if ($coupon === "SAVE10") {
        $discount = 10;
    }
}
$finalTotal = $total - $discount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shopping Cart - OffGrid</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <style>
    body{font-family:'Poppins',sans-serif;background:#f8f9fa;}
    header{background:linear-gradient(135deg,#28a745,#20c997);color:#fff;padding:5px 0;}
    .navbar{box-shadow:0 2px 10px rgba(0,0,0,.1);}
    .navbar-brand img{height:40px;width:40px;border-radius:8px;margin-right:10px;}
    .nav-link{font-weight:500;}
    .nav-link:hover{color:#28a745!important;}
    .cart-table{box-shadow:0 4px 20px rgba(0,0,0,.08);border-radius:12px;overflow:hidden;}
    .cart-table thead{background:linear-gradient(135deg,#28a745,#20c997);color:#fff;}
    .cart-table img{width:60px;height:60px;border-radius:12px;object-fit:cover;}
    .quantity-btn{border:none;width:35px;height:35px;border-radius:50%;background:#fff;color:#28a745;font-weight:600;box-shadow:0 2px 6px rgba(0,0,0,.15);}
    .quantity-btn:hover{background:linear-gradient(135deg,#28a745,#20c997);color:#fff;}
    .qty-input{width:50px;text-align:center;border:2px solid #e9ecef;border-radius:8px;}
    .remove-item{font-size:1.5rem;color:#dc3545;cursor:pointer;}
    .remove-item:hover{color:#fff;background:#dc3545;border-radius:50%;}
    .order-summary{background:#fff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.08);padding:20px;}
    .order-summary h5{color:#28a745;font-weight:600;}
    .btn-checkout{background:linear-gradient(135deg,#28a745,#20c997);border:none;border-radius:25px;padding:12px;color:#fff;font-weight:600;width:100%;}
    .btn-checkout:hover{box-shadow:0 6px 20px rgba(40,167,69,.3);}
    .coupon-box{display:flex;gap:10px;margin-top:20px;}
    .btn-apply-coupon{background:linear-gradient(135deg,#28a745,#20c997);color:#fff;border-radius:25px;padding:10px 20px;}
    .btn-clear-cart{background:linear-gradient(135deg,#dc3545,#c82333);color:#fff;border-radius:25px;padding:10px 20px;}
    .features-icons{background:#e9ecef;padding:50px 0;text-align:center;}
    .features-icons i{font-size:3rem;color:#28a745;margin-bottom:10px;}
    footer{background:linear-gradient(135deg,#004d26,#006400);color:#fff;padding:40px 0;}
    footer a{color:#e0f7e0;text-decoration:none;}
    footer a:hover{color:#fff;text-decoration:underline;}
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.html"><img src="images/logo.png" alt="Logo">OffGrid</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="index.html" class="nav-link">All</a></li>
        <li class="nav-item"><a href="men.html" class="nav-link">Men</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Women</a></li>
        <li class="nav-item"><a href="#" class="nav-link">Kids</a></li>
      </ul>
      <form class="d-flex ms-3">
        <input class="form-control me-2" type="search" placeholder="Search">
        <button class="btn btn-outline-success"><i class="bi bi-search"></i></button>
      </form>
    </div>
  </div>
</nav>

<!-- Shopping Cart -->
<div class="container py-5">
  <h2 class="fw-bold text-success mb-4">Shopping Cart</h2>
  <div class="row">
    <!-- Cart Table -->
    <div class="col-lg-8">
      <table class="table cart-table bg-white">
        <thead>
          <tr>
            <th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><img src="images/bd.jpeg"> Classic Shirt</td>
            <td>$45.00</td>
            <td><button class="quantity-btn minus">-</button>
                <input type="text" class="qty-input mx-2" value="1" readonly>
                <button class="quantity-btn plus">+</button></td>
            <td>$45.00</td>
            <td><i class="bi bi-x-circle remove-item"></i></td>
          </tr>
          <tr>
            <td><img src="images/cargo.jpeg"> Cargo Pants</td>
            <td>$50.00</td>
            <td><button class="quantity-btn minus">-</button>
                <input type="text" class="qty-input mx-2" value="1" readonly>
                <button class="quantity-btn plus">+</button></td>
            <td>$50.00</td>
            <td><i class="bi bi-x-circle remove-item"></i></td>
          </tr>
          <tr>
            <td><img src="images/belt.jpeg"> Leather Belt</td>
            <td>$35.00</td>
            <td><button class="quantity-btn minus">-</button>
                <input type="text" class="qty-input mx-2" value="1" readonly>
                <button class="quantity-btn plus">+</button></td>
            <td>$35.00</td>
            <td><i class="bi bi-x-circle remove-item"></i></td>
          </tr>
          <tr>
            <td><img src="images/fl.jpeg"> Flannel Shirt</td>
            <td>$48.00</td>
            <td><button class="quantity-btn minus">-</button>
                <input type="text" class="qty-input mx-2" value="1" readonly>
                <button class="quantity-btn plus">+</button></td>
            <td>$48.00</td>
            <td><i class="bi bi-x-circle remove-item"></i></td>
          </tr>
        </tbody>
      </table>
      <form method="POST" class="coupon-box">
        <input type="text" name="coupon" class="form-control" placeholder="Enter Coupon (SAVE10)" value="<?php echo isset($_POST['coupon'])?htmlspecialchars($_POST['coupon']):''; ?>">
        <button class="btn btn-apply-coupon">Apply</button>
        <a href="#" class="btn btn-clear-cart">Clear</a>
      </form>
    </div>
    <!-- Order Summary -->
    <div class="col-lg-4">
      <div class="order-summary">
        <h5><i class="bi bi-cart-check"></i> Order Summary</h5>
        <p>Items: <span class="fw-bold">4</span></p>
        <p>Sub Total: <span class="fw-bold">$<?php echo number_format($total,2); ?></span></p>
        <p>Shipping: <span>$0.00</span></p>
        <p>Taxes: <span>$0.00</span></p>
        <?php if($discount>0): ?>
        <p>Discount: <span class="text-danger">- $<?php echo number_format($discount,2); ?></span></p>
        <?php endif; ?>
        <hr>
        <h5>Total: <span class="text-success">$<?php echo number_format($finalTotal,2); ?></span></h5>
        <button class="btn btn-checkout">Proceed to Checkout</button>
      </div>
    </div>
  </div>
</div>

<!-- Features -->
<div class="features-icons">
  <div class="container">
    <div class="row">
      <div class="col-md-4"><i class="bi bi-truck"></i><h6>Free Shipping</h6><p>Above $50 orders</p></div>
      <div class="col-md-4"><i class="bi bi-credit-card"></i><h6>Flexible Payment</h6><p>Secure options</p></div>
      <div class="col-md-4"><i class="bi bi-headset"></i><h6>24x7 Support</h6><p>Always online</p></div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-md-4"><h5>OffGrid</h5><p>Premium quality products with focus on sustainability and style.</p></div>
      <div class="col-md-2"><h6>Company</h6><ul><li><a href="#">About</a></li><li><a href="#">Blog</a></li></ul></div>
      <div class="col-md-2"><h6>Services</h6><ul><li><a href="#">Track Order</a></li><li><a href="#">Return</a></li></ul></div>
      <div class="col-md-4"><h6>Newsletter</h6><form class="d-flex newsletter-form"><input type="email" class="form-control" placeholder="Your email"><button class="btn btn-warning">Subscribe</button></form></div>
    </div>
    <div class="text-center mt-3">&copy; 2025 OffGrid. All rights reserved.</div>
  </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function(){
  $(".plus").click(function(){
    let input=$(this).siblings(".qty-input");
    input.val(parseInt(input.val())+1);
  });
  $(".minus").click(function(){
    let input=$(this).siblings(".qty-input");
    let v=parseInt(input.val())-1;if(v>0)input.val(v);
  });
  $(".remove-item").click(function(){
    $(this).closest("tr").fadeOut(400,function(){$(this).remove();});
  });
});
</script>
</body>
</html>
