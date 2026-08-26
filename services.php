<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();
$pageTitle = 'Services';
$bodyClass = 'services-page';

$services = fetchAll("SELECT * FROM services WHERE status = 'published' ORDER BY sort_order ASC, title ASC");
$whyItems = fetchAll("SELECT * FROM why_choose ORDER BY sort_order ASC");

include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Our Services</div>
          <h2>Our Services</h2>
          <p><?php echo escape($settings['services_desc'] ?? "Unique Cooling Experts is a well-established HVAC service provider to Domestic and Commercial environments in Kenya. Dealing in: sales, installation, repair/reconditioning, mechanical ventilation, ductwork and cold rooms."); ?></p>
        </div>
      </div>

      <div class="services-grid" style="margin-bottom:60px;">
        <?php $svc_i = 1; foreach ($services as $svc): ?>
        <div class="service-card reveal" id="<?php echo escape($svc['slug']); ?>">
          <div class="idx"><?php echo sprintf('%02d', $svc_i); ?> / <?php echo strtoupper(escape($svc['title'])); ?></div>
          <?php if ($svc['image']): ?>
          <div style="margin-bottom:16px;"><img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($svc['image']); ?>" alt="<?php echo escape($svc['title']); ?>" style="max-width:100%;border-radius:8px;"></div>
          <?php endif; ?>
          <h3><?php echo escape($svc['title']); ?> Services</h3>
          <p><?php echo escape(mb_substr(strip_tags($svc['description']), 0, 300)); ?></p>
          <a href="<?php echo BASE_PATH; ?>services/<?php echo escape($svc['slug']); ?>/" class="more">Learn More <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </div>
        <?php $svc_i++; endforeach; ?>
      </div>

      <div class="why-grid reveal" style="margin-top:40px;">
        <?php foreach ($whyItems as $item): ?>
        <div class="why-item"><span class="check mono">✓</span><p><?php echo escape($item['title']); ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section style="padding:60px 0;" class="final-cta">
    <div class="wrap">
      <div class="eyebrow reveal" style="justify-content:center;">Ready to Start Your Project?</div>
      <h2 class="reveal">Need air conditioning, cold room, or ventilation services?</h2>
      <p class="reveal">Contact us for a free consultation & quotation.</p>
      <div class="cta-row reveal">
        <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-primary">Request a Free Quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="tel:+<?php echo escape(intlPhone(getSetting('phone_1', '0729290292'))); ?>" class="btn btn-ghost">Call <?php echo escape(getSetting('phone_1', '0729290292')); ?></a>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
