<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();
$pageTitle = 'Solutions';
$bodyClass = 'solutions-page';

$whyItems = fetchAll("SELECT * FROM why_choose ORDER BY sort_order ASC");
$industries = fetchAll("SELECT * FROM industries ORDER BY sort_order ASC");
$projects = fetchAll("SELECT * FROM projects WHERE status = 'published' ORDER BY created_at DESC LIMIT 6");

include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Our Solutions</div>
          <h2>Our Solutions</h2>
          <p>Engineered solutions for every industry - from single cold rooms to full facility HVAC and ventilation systems.</p>
        </div>
      </div>

      <div class="why-grid reveal">
        <?php foreach ($whyItems as $item): ?>
        <div class="why-item"><span class="check mono">✓</span><p><?php echo escape($item['title']); ?></p></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="industries">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Industries We Serve</div>
          <h2>Serving commercial, domestic & industrial sectors</h2>
        </div>
      </div>
      <div class="industry-list reveal">
        <?php foreach ($industries as $ind): ?>
        <div class="industry-item"><?php echo escape($ind['name']); ?></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section style="padding:80px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Projects</div>
          <h2>Recent Projects</h2>
        </div>
      </div>
      <div class="projects-grid">
        <?php $p = 1; foreach ($projects as $proj): ?>
        <a href="<?php echo BASE_PATH; ?>project/<?php echo escape($proj['slug']); ?>/" class="project-row reveal"><span><?php echo escape($proj['title']); ?></span><span class="n"><?php echo sprintf('%02d', $p); ?></span></a>
        <?php $p++; endforeach; ?>
      </div>
    </div>
  </section>

  <section style="padding:60px 0;" class="final-cta">
    <div class="wrap">
      <div class="eyebrow reveal" style="justify-content:center;">Need HVAC or Cold Room Solutions?</div>
      <h2 class="reveal">Let's discuss your project requirements.</h2>
      <p class="reveal">Contact us for a free consultation & quotation.</p>
      <div class="cta-row reveal">
        <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-primary">Request a Free Quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="tel:+<?php echo escape(intlPhone(getSetting('phone_1', '0729290292'))); ?>" class="btn btn-ghost">Call <?php echo escape(getSetting('phone_1', '0729290292')); ?></a>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
