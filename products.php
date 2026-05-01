<?php include '../includes/header.php'; ?>
<?php include '../includes/config.php'; ?>

  <!-- Breadcrumb -->
  <div class="container">
    <ul class="breadcrumb">
      <li><a href="../index.php">Home</a></li>
      <li>Products</li>
    </ul>
  </div>

  <!-- Products Section -->
  <section class="container">
    <div class="section-title">
      <h2>Our Products</h2>
      <p>Browse our comprehensive collection of tech products</p>
    </div>

    <!-- Filter Section -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
      <button class="btn btn-primary" onclick="filterProducts('all')">All Products</button>
      <button class="btn btn-outline" onclick="filterProducts('Audio')">Audio</button>
      <button class="btn btn-outline" onclick="filterProducts('Accessories')">Accessories</button>
      <button class="btn btn-outline" onclick="filterProducts('Camera')">Camera</button>
      <button class="btn btn-outline" onclick="filterProducts('Storage')">Storage</button>
      <button class="btn btn-outline" onclick="filterProducts('Peripherals')">Peripherals</button>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-4" id="productsGrid">
      <?php
        foreach ($PRODUCTS as $product) {
          echo '
            <div class="product-card" data-category="' . $product['category'] . '">
              <div class="product-image">' . $product['image'] . '</div>
              <div class="product-info">
                <span style="font-size: 0.85rem; color: var(--accent-color); font-weight: 600;">' . $product['category'] . '</span>
                <h3 class="product-title">' . $product['name'] . '</h3>
                <p class="product-description">' . $product['description'] . '</p>
                <div class="product-price">$' . number_format($product['price'], 2) . '</div>
                <div class="product-rating">
                  ' . displayStars($product['rating']) . '
                  <span style="margin-left: 0.5rem; font-size: 0.85rem; color: #7f8c8d;">(' . $product['reviews'] . ' reviews)</span>
                </div>
                <button class="btn" onclick="addToCart(' . $product['id'] . ', \'' . addslashes($product['name']) . '\', ' . $product['price'] . ')">
                  <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
              </div>
            </div>
          ';
        }
      ?>
    </div>
  </section>

  <script>
    function filterProducts(category) {
      const products = document.querySelectorAll('.product-card');
      const buttons = document.querySelectorAll('.btn-outline, .btn-primary');

      // Update active button
      buttons.forEach(btn => btn.classList.remove('btn-primary'));
      buttons.forEach(btn => btn.classList.add('btn-outline'));
      event.target.classList.remove('btn-outline');
      event.target.classList.add('btn-primary');

      // Filter products
      products.forEach(product => {
        if (category === 'all' || product.dataset.category === category) {
          product.style.display = 'block';
          setTimeout(() => product.style.opacity = '1', 10);
        } else {
          product.style.opacity = '0';
          setTimeout(() => product.style.display = 'none', 300);
        }
      });
    }
  </script>

<?php include '../includes/footer.php'; ?>
