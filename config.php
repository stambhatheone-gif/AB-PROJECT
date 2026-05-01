<?php
/**
 * Configuration File
 * Contains basic configuration for the e-commerce website
 */

// Database Configuration (for future use)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'techgear_store');

// Site Configuration
define('SITE_NAME', 'TechGear Store');
define('SITE_URL', 'http://localhost/techgear');
define('ADMIN_EMAIL', 'admin@techgear.com');

// Currency
define('CURRENCY', '$');
define('CURRENCY_CODE', 'USD');

// Product Data (Mock Database)
$PRODUCTS = array(
  array(
    'id' => 1,
    'name' => 'Wireless Headphones Pro',
    'category' => 'Audio',
    'price' => 129.99,
    'description' => 'High-quality wireless headphones with noise cancellation',
    'image' => '🎧',
    'rating' => 4.5,
    'reviews' => 124
  ),
  array(
    'id' => 2,
    'name' => 'USB-C Charging Cable',
    'category' => 'Accessories',
    'price' => 19.99,
    'description' => 'Durable and fast charging USB-C cable',
    'image' => '🔌',
    'rating' => 4.8,
    'reviews' => 234
  ),
  array(
    'id' => 3,
    'name' => '4K Webcam',
    'category' => 'Camera',
    'price' => 199.99,
    'description' => 'Professional 4K webcam for streaming and recording',
    'image' => '📹',
    'rating' => 4.7,
    'reviews' => 89
  ),
  array(
    'id' => 4,
    'name' => 'Portable SSD 1TB',
    'category' => 'Storage',
    'price' => 149.99,
    'description' => 'Fast and reliable portable SSD with 1TB capacity',
    'image' => '💾',
    'rating' => 4.6,
    'reviews' => 156
  ),
  array(
    'id' => 5,
    'name' => 'Mechanical Keyboard RGB',
    'category' => 'Peripherals',
    'price' => 89.99,
    'description' => 'Gaming mechanical keyboard with RGB lighting',
    'image' => '⌨️',
    'rating' => 4.4,
    'reviews' => 198
  ),
  array(
    'id' => 6,
    'name' => 'Wireless Mouse Pro',
    'category' => 'Peripherals',
    'price' => 59.99,
    'description' => 'Ergonomic wireless mouse with precision tracking',
    'image' => '🖱️',
    'rating' => 4.7,
    'reviews' => 145
  ),
  array(
    'id' => 7,
    'name' => 'Monitor Stand Adjustable',
    'category' => 'Accessories',
    'price' => 39.99,
    'description' => 'Adjustable monitor stand for better ergonomics',
    'image' => '🖥️',
    'rating' => 4.3,
    'reviews' => 72
  ),
  array(
    'id' => 8,
    'name' => 'USB Hub 7-Port',
    'category' => 'Accessories',
    'price' => 49.99,
    'description' => '7-port USB hub with fast data transfer',
    'image' => '🔗',
    'rating' => 4.5,
    'reviews' => 103
  )
);

// Helper Functions
function displayStars($rating) {
  $stars = '';
  $full_stars = floor($rating);
  $has_half = ($rating - $full_stars) >= 0.5;

  for ($i = 0; $i < $full_stars; $i++) {
    $stars .= '<i class="fas fa-star" style="color: #f39c12;"></i>';
  }

  if ($has_half) {
    $stars .= '<i class="fas fa-star-half-alt" style="color: #f39c12;"></i>';
  }

  $remaining = 5 - ceil($rating);
  for ($i = 0; $i < $remaining; $i++) {
    $stars .= '<i class="far fa-star" style="color: #f39c12;"></i>';
  }

  return $stars;
}

function getProductById($id) {
  global $PRODUCTS;
  foreach ($PRODUCTS as $product) {
    if ($product['id'] == $id) {
      return $product;
    }
  }
  return null;
}
?>
