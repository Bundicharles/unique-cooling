<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();
$pageTitle = 'About Us';
$bodyClass = 'about-page';

$services = fetchAll("SELECT * FROM services WHERE status = 'published' ORDER BY sort_order ASC, title ASC LIMIT 3");
$whyItems = fetchAll("SELECT * FROM why_choose ORDER BY sort_order ASC");
$industries = fetchAll("SELECT * FROM industries ORDER BY sort_order ASC");

$aboutPage = fetchOne("SELECT * FROM pages WHERE slug = 'about'");

include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">About Us</div>
          <h2>Unique Cooling Experts - Kenya's Leading HVAC Contractor</h2>
          <p><?php echo escape($settings['about_intro'] ?? "Unique Cooling Experts is a well-established HVAC service provider to Domestic and Commercial environments in Kenya."); ?></p>
        </div>
      </div>

      <?php
      $aboutContent = $aboutPage['content'] ?? '';
      if (!$aboutContent):
          $aboutContent = '<p>Unique Cooling Experts is a company incorporated in Kenya that offers solutions in the Heating, Mechanical Ventilation, Air Conditioning and Refrigeration (HVACR Contractor). Our work includes:</p>
<ol>
<li>Supply of heating, mechanical ventilation, air conditioning and refrigeration equipment.</li>
<li>Installation of these systems.</li>
<li>Full after sales services that include, repairs and routine maintenance of these systems.</li>
</ol>
<p>Our experienced team is committed to providing top-quality services to our customers, and we take pride in our ability to deliver efficient and effective solutions to meet your needs.</p>';
      endif;
      ?>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;">
        <div class="reveal">
          <?php echo $aboutContent; ?>

          <div style="display:flex;flex-wrap:wrap;gap:24px;margin-top:32px;">
            <div class="reveal">
              <h3 style="font-size:18px;color:var(--ink);margin-bottom:8px;">Quality</h3>
              <p style="font-size:14px;color:var(--slate);">We strive to provide the best quality service and products to ensure the satisfaction of our clients.</p>
            </div>
            <div class="reveal">
              <h3 style="font-size:18px;color:var(--ink);margin-bottom:8px;">Expertise</h3>
              <p style="font-size:14px;color:var(--slate);">We are committed to delivering the highest level of technical knowledge and skill to meet the needs of our clients.</p>
            </div>
            <div class="reveal">
              <h3 style="font-size:18px;color:var(--ink);margin-bottom:8px;">24/7 Support</h3>
              <p style="font-size:14px;color:var(--slate);">We are dedicated to providing excellent customer service, listening carefully to our clients' needs and concerns and addressing them promptly and professionally.</p>
            </div>
          </div>

          <div class="eyebrow" style="margin-top:40px;margin-bottom:20px;">Areas of Expertise Include Working With Following</div>
          <div class="industry-list">
            <?php if (count($industries) > 0): foreach ($industries as $ind): ?>
            <div class="industry-item"><?php echo escape($ind['name']); ?></div>
            <?php endforeach; else: ?>
            <div class="industry-item">All major and small supermarkets</div>
            <div class="industry-item">Hospitals</div>
            <div class="industry-item">Offices</div>
            <div class="industry-item">Food processors</div>
            <div class="industry-item">Petrol stations</div>
            <div class="industry-item">Funeral parlors</div>
            <div class="industry-item">Farm shops</div>
            <div class="industry-item">Potato stores</div>
            <div class="industry-item">Spurting venues</div>
            <div class="industry-item">Restaurants</div>
            <div class="industry-item">Hotels and many others</div>
            <?php endif; ?>
          </div>

          <div class="eyebrow" style="margin-top:40px;margin-bottom:20px;">HVAC and Refrigeration Installation and Services in Kenya</div>
          <ol style="font-size:15px;color:var(--slate);line-height:1.8;">
            <li style="margin-bottom:8px;"><strong>Friendly and reliable service</strong></li>
            <li style="margin-bottom:8px;"><strong>Vast level of experience</strong></li>
            <li style="margin-bottom:8px;"><strong>Competitive prices</strong></li>
            <li style="margin-bottom:8px;"><strong>Prompt response times</strong></li>
            <li style="margin-bottom:8px;"><strong>Guarantee on all works</strong></li>
            <li style="margin-bottom:8px;"><strong>Free no-obligation advice and quotations</strong></li>
            <li><strong>Flexible payment plans on maintenance contracts</strong></li>
          </ol>
        </div>
        <div class="reveal">
          <div style="background:var(--ice);border:1px solid var(--line);border-radius:12px;padding:28px 28px;">
            <div class="eyebrow">Contact</div>
            <div style="display:flex;flex-direction:column;gap:12px;margin-top:16px;">
              <div><strong style="color:var(--ink);">Phone:</strong> <a href="tel:+<?php echo escape(intlPhone(getSetting('phone_1', '0729290292'))); ?>" style="color:var(--teal-deep);font-weight:500;"><?php echo escape(getSetting('phone_1', '0729290292')); ?></a></div>
              <div><strong style="color:var(--ink);">Phone:</strong> <a href="tel:+<?php echo escape(intlPhone(getSetting('phone_2', '0792621088'))); ?>" style="color:var(--teal-deep);font-weight:500;"><?php echo escape(getSetting('phone_2', '0792621088')); ?></a></div>
              <div><strong style="color:var(--ink);">Email:</strong> <a href="mailto:<?php echo escape(getSetting('email', 'info@uniquecoolingexperts.co.ke')); ?>" style="color:var(--teal-deep);font-weight:500;"><?php echo escape(getSetting('email', 'info@uniquecoolingexperts.co.ke')); ?></a></div>
              <div><strong style="color:var(--ink);">Address:</strong> <?php echo escape(getSetting('address', 'Charles Rubia -Nairobi, Kenya')); ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Our Services</div>
          <h2>Air Conditioning · Cold Rooms · Ventilation</h2>
        </div>
      </div>
      <div class="services-grid" style="margin-bottom:60px;">
        <?php $svc_i = 1; foreach (array_slice($services, 0, 3) as $svc): ?>
        <div class="service-card reveal">
          <div class="idx"><?php echo sprintf('%02d', $svc_i); ?> / <?php echo strtoupper(escape($svc['title'])); ?></div>
          <?php if ($svc['image']): ?>
          <div style="margin-bottom:16px;"><img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($svc['image']); ?>" alt="<?php echo escape($svc['title']); ?>" style="max-width:100%;border-radius:8px;"></div>
          <?php endif; ?>
          <h3><?php echo escape($svc['title']); ?> Services</h3>
          <p><?php echo escape(mb_substr(strip_tags($svc['description']), 0, 200)); ?></p>
          <a href="<?php echo BASE_PATH; ?>services/" class="more">Learn More <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </div>
        <?php $svc_i++; endforeach; ?>
      </div>
    </div>
  </section>

  <section style="padding:80px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Our Vision and Mission</div>
          <h2>Dedication to Excellence in HVACR</h2>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;">
        <div class="reveal">
          <h3 style="font-size:18px;color:var(--ink);margin-bottom:12px;">Vision</h3>
          <p style="font-size:15px;color:var(--slate);"><?php echo escape($settings['vision'] ?? 'To be the best HVACR solutions contractor in Africa and beyond.'); ?></p>
        </div>
        <div class="reveal">
          <h3 style="font-size:18px;color:var(--ink);margin-bottom:12px;">Mission</h3>
          <p style="font-size:15px;color:var(--slate);"><?php echo escape($settings['mission'] ?? 'To deliver clean and safe air for serene living and work spaces, build optimal cold storage facilities for hospitality and manufacturing processes.'); ?></p>
        </div>
      </div>
    </div>
  </section>

  <section style="padding:60px 0;" class="final-cta">
    <div class="wrap">
      <div class="eyebrow reveal" style="justify-content:center;">Need HVAC or Cold Room Solutions?</div>
      <h2 class="reveal">Contact us for a free consultation and quotation.</h2>
      <div class="cta-row reveal">
        <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-primary">Get in Touch <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="tel:+<?php echo escape(intlPhone(getSetting('phone_1', '0729290292'))); ?>" class="btn btn-teal">Call <?php echo escape(getSetting('phone_1', '0729290292')); ?></a>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
