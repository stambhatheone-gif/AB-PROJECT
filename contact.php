<?php include '../includes/header.php'; ?>

  <!-- Breadcrumb -->
  <div class="container">
    <ul class="breadcrumb">
      <li><a href="../index.php">Home</a></li>
      <li>Contact Us</li>
    </ul>
  </div>

  <!-- Contact Section -->
  <section class="container">
    <div class="section-title">
      <h2>Get In Touch</h2>
      <p>We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
      <!-- Contact Info Card -->
      <div style="background-color: #f8f9fa; padding: 2rem; border-radius: 8px;">
        <h3 style="margin-bottom: 1rem;">
          <i class="fas fa-map-marker-alt" style="color: var(--accent-color); margin-right: 0.5rem;"></i>
          Address
        </h3>
        <p>National Institute of Fashion Technology<br>New Delhi, India</p>
      </div>

      <!-- Email Card -->
      <div style="background-color: #f8f9fa; padding: 2rem; border-radius: 8px;">
        <h3 style="margin-bottom: 1rem;">
          <i class="fas fa-envelope" style="color: var(--accent-color); margin-right: 0.5rem;"></i>
          Email
        </h3>
        <p>
          <a href="mailto:support@techgear.com">support@techgear.com</a><br>
          <a href="mailto:info@techgear.com">info@techgear.com</a>
        </p>
      </div>

      <!-- Phone Card -->
      <div style="background-color: #f8f9fa; padding: 2rem; border-radius: 8px;">
        <h3 style="margin-bottom: 1rem;">
          <i class="fas fa-phone" style="color: var(--accent-color); margin-right: 0.5rem;"></i>
          Phone
        </h3>
        <p>
          <a href="tel:+919876543210">+91 9876 543 210</a><br>
          <a href="tel:+911234567890">+91 1234 567 890</a>
        </p>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="form-container">
      <h2 style="text-align: center; margin-bottom: 2rem;">Send us a Message</h2>
      <form id="contactForm" method="POST">
        <div class="form-group">
          <label for="name">Full Name *</label>
          <input type="text" id="name" name="name" required>
        </div>

        <div class="form-group">
          <label for="email">Email Address *</label>
          <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone">
        </div>

        <div class="form-group">
          <label for="subject">Subject *</label>
          <select id="subject" name="subject" required>
            <option value="">Select a subject</option>
            <option value="product_inquiry">Product Inquiry</option>
            <option value="order_status">Order Status</option>
            <option value="technical_support">Technical Support</option>
            <option value="feedback">Feedback</option>
            <option value="other">Other</option>
          </select>
        </div>

        <div class="form-group">
          <label for="message">Message *</label>
          <textarea id="message" name="message" required></textarea>
        </div>

        <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem;">
          <i class="fas fa-paper-plane"></i> Send Message
        </button>
      </form>
    </div>
  </section>

<?php include '../includes/footer.php'; ?>
