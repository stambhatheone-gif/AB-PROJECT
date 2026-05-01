<?php include '../includes/header.php'; ?>

  <!-- Breadcrumb -->
  <div class="container">
    <ul class="breadcrumb">
      <li><a href="../index.php">Home</a></li>
      <li>Shopping Cart</li>
    </ul>
  </div>

  <!-- Cart Section -->
  <section class="container">
    <h1 style="margin-bottom: 2rem;">Your Shopping Cart</h1>

    <div class="cart-items"></div>
  </section>

  <!-- Continue Shopping Section -->
  <section class="container" style="text-align: center; margin-top: 3rem; margin-bottom: 3rem;">
    <a href="products.php" class="btn btn-outline">Continue Shopping</a>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      updateCartDisplay();
    });
  </script>

<?php include '../includes/footer.php'; ?>
