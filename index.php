<?php include 'includes/header.php'; ?>
<?php include 'includes/config.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <h1>Welcome to TechGear Store</h1>
        <p>Discover premium tech products at unbeatable prices</p>
        <a href="pages/products.php" class="btn">Shop Now</a>
      </div>
    </div>
  </section>

  <!-- Featured Products Section -->
  <section class="container">
    <div class="section-title">
      <h2>Featured Products</h2>
      <p>Check out our best-selling items this month</p>
    </div>

    <div class="grid grid-4">
      <?php
        $featured = array_slice($PRODUCTS, 0, 4);
        foreach ($featured as $product) {
          echo '
            <div class="product-card">
              <div class="product-image">' . $product['image'] . '</div>
              <div class="product-info">
                <h3 class="product-title">' . $product['name'] . '</h3>
                <p class="product-description">' . substr($product['description'], 0, 50) . '...</p>
                <div class="product-price">$' . number_format($product['price'], 2) . '</div>
                <div class="product-rating">
                  ' . displayStars($product['rating']) . '
                  <span style="margin-left: 0.5rem; font-size: 0.85rem; color: #7f8c8d;">(' . $product['reviews'] . ' reviews)</span>
                </div>
                <button class="btn" onclick="addToCart(' . $product['id'] . ', \'' . $product['name'] . '\', ' . $product['price'] . ')">
                  <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
              </div>
            </div>
          ';
        }
      ?>
    </div>
  </section>

  <!-- Features Section -->
  <section class="container">
    <div class="section-title">
      <h2>Why Choose Us</h2>
      <p>Experience the best shopping journey with TechGear</p>
    </div>

    <div class="grid grid-3">
      <div class="p-3" style="background-color: #f8f9fa; border-radius: 8px; text-align: center;">
        <i class="fas fa-shipping-fast" style="font-size: 2.5rem; color: var(--accent-color); margin-bottom: 1rem;"></i>
        <h3>Free Shipping</h3>
        <p>Free shipping on orders over $50. Fast and reliable delivery to your doorstep.</p>
      </div>

      <div class="p-3" style="background-color: #f8f9fa; border-radius: 8px; text-align: center;">
        <i class="fas fa-lock" style="font-size: 2.5rem; color: var(--accent-color); margin-bottom: 1rem;"></i>
        <h3>Secure Payment</h3>
        <p>Your payment information is encrypted and secure. Shop with complete peace of mind.</p>
      </div>

      <div class="p-3" style="background-color: #f8f9fa; border-radius: 8px; text-align: center;">
        <i class="fas fa-undo" style="font-size: 2.5rem; color: var(--accent-color); margin-bottom: 1rem;"></i>
        <h3>Easy Returns</h3>
        <p>30-day money-back guarantee. If you're not satisfied, return for a full refund.</p>
      </div>
    </div>
  </section>

  <!-- Call to Action Section -->
  <section style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%); color: white; padding: 3rem 2rem; text-align: center; margin: 2rem 0;">
    <div class="container">
      <h2 style="color: white;">Subscribe to Our Newsletter</h2>
      <p style="color: rgba(255, 255, 255, 0.9); margin-bottom: 2rem; font-size: 1.1rem;">Get the latest tech updates and exclusive offers delivered to your inbox</p>
      <form style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; max-width: 500px; margin: 0 auto;">
        <input type="email" placeholder="Enter your email" required style="flex: 1; min-width: 200px; padding: 0.75rem; border: none; border-radius: 4px;">
        <button type="submit" class="btn" style="background-color: var(--secondary-color);">Subscribe</button>
      </form>
    </div>
  </section>

  <!-- Recent Products Section -->
  <section class="container">
    <div class="section-title">
      <h2>Latest Additions</h2>
      <p>Explore our newest tech gadgets and accessories</p>
    </div>

    <div class="grid grid-3">
      <?php
        $recent = array_slice($PRODUCTS, 4, 3);
        foreach ($recent as $product) {
          echo '
            <div class="product-card">
              <div class="product-image">' . $product['image'] . '</div>
              <div class="product-info">
                <h3 class="product-title">' . $product['name'] . '</h3>
                <p class="product-description">' . substr($product['description'], 0, 50) . '...</p>
                <div class="product-price">$' . number_format($product['price'], 2) . '</div>
                <div class="product-rating">
                  ' . displayStars($product['rating']) . '
                  <span style="margin-left: 0.5rem; font-size: 0.85rem; color: #7f8c8d;">(' . $product['reviews'] . ' reviews)</span>
                </div>
                <button class="btn" onclick="addToCart(' . $product['id'] . ', \'' . $product['name'] . '\', ' . $product['price'] . ')">
                  <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
              </div>
            </div>
          ';
        }
      ?>
    </div>
  </section>

<?php include 'includes/footer.php'; ?>
