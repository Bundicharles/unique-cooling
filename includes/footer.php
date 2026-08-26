<?php
$settings = isset($settings) ? $settings : getAllSettings();
?>
<footer class="main-footer">
  <div class="wrap footer-grid">
    <div class="footer-col">
      <?php if (getSetting('logo_image')): ?>
        <img class="footer-logo" src="<?php echo BASE_PATH; ?>uploads/<?php echo escape(getSetting('logo_image')); ?>" alt="<?php echo escape(getSetting('site_title', 'Unique Cooling Experts')); ?>">
      <?php else: ?>
        <span class="footer-logo text-logo"><?php echo escape(getSetting('site_title', 'Unique Cooling Experts')); ?></span>
      <?php endif; ?>
      <p class="footer-desc"><?php echo escape(getSetting('footer_description', 'Unique Cooling Experts is a premier provider of refrigeration and air conditioning services.')); ?></p>
    </div>
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul class="footer-menu">
        <li><a href="<?php echo BASE_PATH; ?>about/">About Us</a></li>
        <li><a href="<?php echo BASE_PATH; ?>services/">Services</a></li>
        <li><a href="<?php echo BASE_PATH; ?>solutions/">Solutions</a></li>
        <li><a href="<?php echo BASE_PATH; ?>shop/">Shop</a></li>
        <li><a href="<?php echo BASE_PATH; ?>gallery/">Gallery</a></li>
        <li><a href="<?php echo BASE_PATH; ?>blog/">Blog</a></li>
        <li><a href="<?php echo BASE_PATH; ?>contact/">Contact Us</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Contact Info</h4>
      <p><?php echo escape(getSetting('address', 'Charles Rubia -Nairobi, Kenya')); ?></p>
      <p>Phone: <a href="<?php echo escape(whatsappUrl(getSetting('phone_2', '0792621088'), 'Hello, I would like to chat with Unique Cooling Experts.')); ?>" target="_blank" class="footer-contact-link"><?php echo escape(getSetting('phone_2', '0792621088')); ?></a></p>
      <p>Alt: <a href="tel:+<?php echo escape(intlPhone(getSetting('phone_1', '0729290292'))); ?>" class="footer-contact-link"><?php echo escape(getSetting('phone_1', '0729290292')); ?></a></p>
      <p>Email: <a href="mailto:<?php echo escape(getSetting('email', 'info@uniquecoolingexperts.co.ke')); ?>"><?php echo escape(getSetting('email', 'info@uniquecoolingexperts.co.ke')); ?></a></p>
      <p>Hours: <?php echo escape(getSetting('hours', 'Mon – Sat, 8:00am – 5:00pm EAT')); ?></p>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="wrap" style="display:flex;justify-content:space-between;align-items:center;">
      <p>&copy; <?php echo date('Y'); ?> <?php echo escape(getSetting('site_title', 'Unique Cooling Experts')); ?>. All rights reserved.</p>
      <a href="<?php echo BASE_PATH; ?>admin/login.php" class="admin-settings-link" aria-label="Admin settings" title="Admin settings">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58a.49.49 0 0 0 .12-.61l-1.92-3.32a.488.488 0 0 0-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54a.484.484 0 0 0-.47-.41h-3.84c-.24 0-.44.21-.47.41l-.36 2.54c-.59.24-1.13.56-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58a.488.488 0 0 0-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.47.41h3.84c.24 0 .44-.21.47-.45l.36-2.54c.59-.24 1.13-.57 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.48-.12-.61l-2.01-1.57zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg>
      </a>
    </div>
  </div>
  </div>
</footer>
<script src="<?php echo BASE_PATH; ?>js/main.js"></script>
</body>
</html>
