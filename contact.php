<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();
$pageTitle = 'Contact Us';
$bodyClass = 'contact-page';

$services = fetchAll("SELECT * FROM services WHERE status = 'published' ORDER BY sort_order ASC, title ASC");
$pageContent = fetchOne("SELECT * FROM pages WHERE slug = 'contact'");
$productInterest = $_GET['product'] ?? '';

include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Let's talk cooling</div>
          <h1>Contact Us</h1>
          <?php if (!empty($pageContent['content'])): ?>
            <?php echo $pageContent['content']; ?>
          <?php else: ?>
            <p>We are the experts in the supply, installation, maintenance and repair of commercial and industrial refrigeration, cold rooms and freezer rooms.</p>
            <p>We would love to hear from you, give us a call or use the form below and we will be in touch.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="cta-row reveal" style="margin-bottom:40px;">
        <a href="<?php echo escape(whatsappUrl(getSetting('phone_2', '0792621088'), 'Hello, I would like to chat with Unique Cooling Experts.')); ?>" class="btn btn-primary">WhatsApp Us <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="tel:+<?php echo escape(intlPhone(getSetting('phone_1', '0729290292'))); ?>" class="btn btn-ghost">Call Us <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:48px;">
        <div class="reveal">
          <div style="display:flex;flex-direction:column;gap:20px;">
            <div class="contact-detail">
              <div class="contact-label">Phone / WhatsApp</div>
              <div><a href="tel:+<?php echo escape(intlPhone(getSetting('phone_1', '0729290292'))); ?>" style="color:var(--ink);font-weight:600;font-size:18px;"><?php echo escape(getSetting('phone_1', '0729290292')); ?></a> <a href="<?php echo escape(whatsappUrl(getSetting('phone_2', '0792621088'))); ?>" target="_blank" style="font-size:16px;text-decoration:none;">WhatsApp</a></div>
              <div><a href="tel:+<?php echo escape(intlPhone(getSetting('phone_2', '0792621088'))); ?>" style="color:var(--ink);font-weight:600;font-size:18px;"><?php echo escape(getSetting('phone_2', '0792621088')); ?></a> <a href="<?php echo escape(whatsappUrl(getSetting('phone_2', '0792621088'))); ?>" target="_blank" style="font-size:16px;text-decoration:none;">WhatsApp</a></div>
            </div>
            <div class="contact-detail">
              <div class="contact-label">Email</div>
              <div><a href="mailto:<?php echo escape(getSetting('email', 'info@uniquecoolingexperts.co.ke')); ?>" style="color:var(--ink);font-weight:600;font-size:18px;"><?php echo escape(getSetting('email', 'info@uniquecoolingexperts.co.ke')); ?></a></div>
            </div>
            <div class="contact-detail">
              <div class="contact-label">Head Office</div>
              <div style="color:var(--ink);font-weight:500;"><?php echo escape(getSetting('address', 'Charles Rubia Road, Nairobi, Kenya')); ?></div>
              <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo urlencode(getSetting('address', 'Charles Rubia Road, Nairobi, Kenya')); ?>" class="mono" style="font-size:13px;color:var(--teal-deep);">Get Directions</a>
            </div>
            <div class="contact-detail">
              <div class="contact-label">Working Hours</div>
              <div style="color:var(--slate);"><?php echo escape(getSetting('hours', 'Mon - Sat, 8:00am - 5:00pm EAT')); ?></div>
            </div>
            <div class="contact-detail">
              <div class="contact-label">Service Area</div>
              <div style="color:var(--slate);">Nairobi and across Kenya and East Africa</div>
            </div>
          </div>
        </div>
        <div class="reveal">
          <form id="contactForm" action="<?php echo BASE_PATH; ?>api/contact.php" method="POST" style="display:flex;flex-direction:column;gap:16px;">
            <div style="display:none;">
              <label for="website">Leave this field blank</label>
              <input type="text" id="website" name="website" autocomplete="off" tabindex="-1" value="">
            </div>
            <?php if ($productInterest): ?>
            <input type="hidden" name="product" value="<?php echo escape($productInterest); ?>">
            <div style="padding:12px 16px;background:rgba(11,31,42,0.04);border-radius:8px;font-size:14px;color:var(--slate);">You're inquiring about: <strong><?php echo escape($productInterest); ?></strong></div>
            <?php endif; ?>
            <div>
              <label for="name" style="font-size:13px;color:var(--slate);margin-bottom:4px;display:block;">Full Name *</label>
              <input type="text" id="name" name="name" placeholder="Please enter your name." required style="width:100%;padding:12px 16px;border:1px solid var(--line);border-radius:8px;font-family:'Inter',sans-serif;font-size:14px;outline:none;transition:border-color .2s;">
            </div>
            <div>
              <label for="phone" style="font-size:13px;color:var(--slate);margin-bottom:4px;display:block;">Phone Number *</label>
              <input type="tel" id="phone" name="phone" placeholder="Please enter a valid phone number." required style="width:100%;padding:12px 16px;border:1px solid var(--line);border-radius:8px;font-family:'Inter',sans-serif;font-size:14px;outline:none;transition:border-color .2s;">
            </div>
            <div>
              <label for="email" style="font-size:13px;color:var(--slate);margin-bottom:4px;display:block;">Email Address *</label>
              <input type="email" id="email" name="email" placeholder="Please enter a valid email address." required style="width:100%;padding:12px 16px;border:1px solid var(--line);border-radius:8px;font-family:'Inter',sans-serif;font-size:14px;outline:none;transition:border-color .2s;">
            </div>
            <div>
              <label for="service" style="font-size:13px;color:var(--slate);margin-bottom:4px;display:block;">Service Needed *</label>
              <select id="service" name="service" required style="width:100%;padding:12px 16px;border:1px solid var(--line);border-radius:8px;font-family:'Inter',sans-serif;font-size:14px;outline:none;transition:border-color .2s;background:white;">
                <option value="">Select a service</option>
                <?php foreach ($services as $svc): ?>
                <option value="<?php echo escape($svc['title']); ?>"><?php echo escape($svc['title']); ?></option>
                <?php endforeach; ?>
                <option>Something else</option>
              </select>
            </div>
            <div>
              <label for="message" style="font-size:13px;color:var(--slate);margin-bottom:4px;display:block;">Your Message</label>
               <textarea id="message" name="message" placeholder="" rows="6" maxlength="500" required style="width:100%;padding:12px 16px;border:1px solid var(--line);border-radius:8px;font-family:'Inter',sans-serif;font-size:14px;outline:none;transition:border-color .2s;resize:vertical;"><?php echo escape($productInterest ? 'I am interested in: ' . $productInterest . "\n\n" : ''); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
          </form>
          <div id="formResponse" style="display:none;margin-top:16px;padding:16px;border-radius:8px;"></div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
