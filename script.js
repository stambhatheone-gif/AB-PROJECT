// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function() {
  const hamburger = document.querySelector('.hamburger');
  const navMenu = document.querySelector('.nav-menu');

  if (hamburger) {
    hamburger.addEventListener('click', function() {
      hamburger.classList.toggle('active');
      navMenu.classList.toggle('active');
    });
  }

  // Close menu when link is clicked
  const navLinks = document.querySelectorAll('.nav-link');
  navLinks.forEach(link => {
    link.addEventListener('click', function() {
      hamburger.classList.remove('active');
      navMenu.classList.remove('active');
    });
  });

  // Set active nav link based on current page
  setActiveNavLink();

  // Cart functionality
  initializeCart();
});

// Set active navigation link
function setActiveNavLink() {
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  const navLinks = document.querySelectorAll('.nav-link');

  navLinks.forEach(link => {
    link.classList.remove('active');
    const href = link.getAttribute('href');
    if (href === currentPage || (currentPage === '' && href === 'index.php')) {
      link.classList.add('active');
    }
  });
}

// Shopping Cart Functions
function initializeCart() {
  updateCartCount();
}

function getCart() {
  const cart = localStorage.getItem('shop_cart');
  return cart ? JSON.parse(cart) : [];
}

function saveCart(cart) {
  localStorage.setItem('shop_cart', JSON.stringify(cart));
  updateCartCount();
}

function updateCartCount() {
  const cart = getCart();
  const cartCount = document.querySelector('.cart-count');
  if (cartCount) {
    cartCount.textContent = cart.length;
  }
}

function addToCart(productId, productName, productPrice) {
  const cart = getCart();
  const existingProduct = cart.find(item => item.id === productId);

  if (existingProduct) {
    existingProduct.quantity += 1;
  } else {
    cart.push({
      id: productId,
      name: productName,
      price: productPrice,
      quantity: 1
    });
  }

  saveCart(cart);
  showNotification('Product added to cart!', 'success');
}

function removeFromCart(productId) {
  let cart = getCart();
  cart = cart.filter(item => item.id !== productId);
  saveCart(cart);
  updateCartDisplay();
}

function updateQuantity(productId, quantity) {
  const cart = getCart();
  const product = cart.find(item => item.id === productId);
  if (product) {
    product.quantity = parseInt(quantity);
    if (product.quantity <= 0) {
      removeFromCart(productId);
    } else {
      saveCart(cart);
    }
  }
  updateCartDisplay();
}

function updateCartDisplay() {
  const cartContainer = document.querySelector('.cart-items');
  if (!cartContainer) return;

  const cart = getCart();

  if (cart.length === 0) {
    cartContainer.innerHTML = '<p class="text-center mt-4">Your cart is empty</p>';
    return;
  }

  let html = '<div class="grid-1">';
  let total = 0;

  cart.forEach(item => {
    const itemTotal = item.price * item.quantity;
    total += itemTotal;

    html += `
      <div class="cart-item" style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem; align-items: center; padding: 1rem; border-bottom: 1px solid var(--border-color);">
        <div>
          <h4>${item.name}</h4>
          <p>$${item.price.toFixed(2)}</p>
        </div>
        <input type="number" min="1" value="${item.quantity}" onchange="updateQuantity(${item.id}, this.value)" style="width: 60px; padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 4px;">
        <p>$${itemTotal.toFixed(2)}</p>
        <button class="btn btn-outline" onclick="removeFromCart(${item.id})">Remove</button>
      </div>
    `;
  });

  html += '</div>';
  html += `
    <div style="text-align: right; margin-top: 2rem; padding: 1.5rem; background-color: var(--light-bg); border-radius: 8px;">
      <h3>Total: $${total.toFixed(2)}</h3>
      <button class="btn mt-3" onclick="checkout()">Proceed to Checkout</button>
    </div>
  `;

  cartContainer.innerHTML = html;
}

function checkout() {
  const cart = getCart();
  if (cart.length === 0) {
    showNotification('Your cart is empty!', 'error');
    return;
  }
  showNotification('Proceeding to checkout...', 'info');
  // In a real application, this would redirect to a payment gateway
  setTimeout(() => {
    alert('Thank you for your order! This is a demo. In production, payment processing would occur here.');
    localStorage.removeItem('shop_cart');
    updateCartCount();
    updateCartDisplay();
  }, 1500);
}

// Notification System
function showNotification(message, type = 'info') {
  const notification = document.createElement('div');
  notification.className = `alert alert-${type}`;
  notification.textContent = message;
  notification.style.position = 'fixed';
  notification.style.top = '80px';
  notification.style.right = '20px';
  notification.style.maxWidth = '400px';
  notification.style.zIndex = '1000';

  document.body.appendChild(notification);

  setTimeout(() => {
    notification.style.opacity = '0';
    notification.style.transition = 'opacity 0.3s ease';
    setTimeout(() => notification.remove(), 300);
  }, 3000);
}

// Form Validation
function validateForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return false;

  const inputs = form.querySelectorAll('input[required], textarea[required]');
  let isValid = true;

  inputs.forEach(input => {
    if (!input.value.trim()) {
      input.style.borderColor = 'var(--secondary-color)';
      isValid = false;
    } else {
      input.style.borderColor = 'var(--border-color)';
    }
  });

  return isValid;
}

// Form submission handler
document.addEventListener('submit', function(e) {
  if (e.target.id === 'contactForm') {
    e.preventDefault();

    if (!validateForm('contactForm')) {
      showNotification('Please fill in all required fields', 'error');
      return;
    }

    // Simulate form submission
    const formData = new FormData(e.target);
    showNotification('Message sent successfully! We will contact you soon.', 'success');
    e.target.reset();
  }
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({ behavior: 'smooth' });
    }
  });
});
