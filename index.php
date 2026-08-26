<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();
$pageTitle = 'Home';
$bodyClass = 'front-page';

$services = fetchAll("SELECT * FROM services WHERE status = 'published' ORDER BY sort_order ASC, title ASC LIMIT 3");
$products = fetchAll("SELECT * FROM products WHERE status = 'published' ORDER BY title ASC LIMIT 12");
$industries = fetchAll("SELECT * FROM industries ORDER BY sort_order ASC");
$whyItems = fetchAll("SELECT * FROM why_choose ORDER BY sort_order ASC");
$projects = fetchAll("SELECT * FROM projects WHERE status = 'published' ORDER BY created_at DESC LIMIT 8");
$brands = fetchAll("SELECT * FROM brands ORDER BY sort_order ASC");
$testimonials = fetchAll("SELECT * FROM testimonials WHERE status = 'published' ORDER BY sort_order ASC LIMIT 3");
$faqs = fetchAll("SELECT * FROM faqs WHERE status = 'published' ORDER BY sort_order ASC");

include __DIR__ . '/includes/header.php';
?>
<main>
<!-- Hero Slider -->
<section class="hero-slider" id="heroSlider">
  <!-- Slide 1 -->
  <div class="slide active" data-index="0">
    <div class="slide-art">
      <?php 
      $heroImage1 = $settings['hero_image_1'] ?? '';
      if (!empty($heroImage1) && file_exists(__DIR__ . '/uploads/' . $heroImage1)):
      ?>
        <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($heroImage1); ?>" alt="Hero Slide 1" style="width:100%;height:100%;object-fit:contain;display:block;">
      <?php else: ?>
        <!-- Fallback SVG -->
        <svg viewBox="0 0 1440 640" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
          <rect width="1440" height="640" fill="#2909db"/>
          <defs>
            <linearGradient id="panelGrad1" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#1303f0"/>
              <stop offset="100%" stop-color="#190494"/>
            </linearGradient>
          </defs>
          <rect width="1440" height="640" fill="url(#panelGrad1)"/>
          <g stroke="#090696" stroke-width="2">
            <line x1="620" y1="0" x2="620" y2="640"/><line x1="760" y1="0" x2="760" y2="640"/>
            <line x1="900" y1="0" x2="900" y2="640"/><line x1="1040" y1="0" x2="1040" y2="640"/>
            <line x1="1180" y1="0" x2="1180" y2="640"/><line x1="1320" y1="0" x2="1320" y2="640"/>
          </g>
          <g opacity="0.9">
            <rect x="900" y="150" width="90" height="340" rx="4" fill="#5c0303" stroke="#2f079c" stroke-width="2"/>
            <circle cx="945" cy="230" r="26" fill="none" stroke="#21056e" stroke-width="3"/>
            <circle cx="945" cy="230" r="4" fill="#030164"/>
            <rect x="920" y="290" width="50" height="10" rx="2" fill="#4400fd"/>
            <rect x="920" y="315" width="50" height="10" rx="2" fill="#4f07f7"/>
            <rect x="920" y="340" width="50" height="10" rx="2" fill="#810711"/>
          </g>
          <g opacity="0.9">
            <rect x="1040" y="150" width="90" height="340" rx="4" fill="#08168d" stroke="#0a0879" stroke-width="2"/>
            <circle cx="1085" cy="230" r="26" fill="none" stroke="#0cfd03" stroke-width="3"/>
            <circle cx="1085" cy="230" r="4" fill="#080cf5"/>
            <rect x="1060" y="290" width="50" height="10" rx="2" fill="#360bf7"/>
            <rect x="1060" y="315" width="50" height="10" rx="2" fill="#4e09bd"/>
          </g>
          <rect x="1180" y="150" width="90" height="340" rx="4" fill="#2f05ec" stroke="#8d0a77" stroke-width="2" opacity="0.9"/>
          <text x="1225" y="145" text-anchor="middle" font-family="IBM Plex Mono" font-size="11" fill="#070572">PANEL 04</text>
          <text x="945" y="145" text-anchor="middle" font-family="IBM Plex Mono" font-size="11" fill="#a309c2">UNIT 01</text>
          <text x="1085" y="145" text-anchor="middle" font-family="IBM Plex Mono" font-size="11" fill="#2b06d1">UNIT 02</text>
        </svg>
      <?php endif; ?>
    </div>
    <div class="slide-scrim"></div>
  </div>
  
  <!-- Slide 2 -->
  <div class="slide" data-index="1">
    <div class="slide-art">
      <?php 
      $heroImage2 = $settings['hero_image_2'] ?? '';
      if (!empty($heroImage2) && file_exists(__DIR__ . '/uploads/' . $heroImage2)):
      ?>
        <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($heroImage2); ?>" alt="Hero Slide 2" style="width:100%;height:100%;object-fit:contain;display:block;">
      <?php else: ?>
        <!-- Fallback SVG -->
        <svg viewBox="0 0 1440 640" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
          <rect width="1440" height="640" fill="#2107b3"/>
          <defs>
            <linearGradient id="panelGrad2" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#3c04d6"/>
              <stop offset="100%" stop-color="#220aaa"/>
            </linearGradient>
          </defs>
          <rect width="1440" height="640" fill="url(#panelGrad2)"/>
          <g stroke="#008026" stroke-width="1.5" opacity="0.7">
            <path d="M900 0 L900 640" /><path d="M1000 0 L1000 640"/>
          </g>
          <g fill="none" stroke="#9c0a90" stroke-width="3">
            <rect x="880" y="70" width="420" height="80" rx="6"/>
            <rect x="880" y="210" width="420" height="80" rx="6"/>
            <rect x="880" y="350" width="420" height="80" rx="6"/>
            <rect x="880" y="490" width="420" height="80" rx="6"/>
          </g>
          <g fill="#e200cf">
            <circle cx="1090" cy="110" r="5"/><circle cx="1090" cy="250" r="5"/><circle cx="1090" cy="390" r="5"/><circle cx="1090" cy="530" r="5"/>
          </g>
          <g stroke="#0010f3" stroke-width="2" fill="none" opacity="0.8">
            <path d="M960 110 h60 M960 250 h60 M960 390 h60 M960 530 h60"/>
          </g>
          <g fill="none" stroke="#13e400" stroke-width="2.5" opacity="0.85">
            <circle cx="1250" cy="150" r="34"/>
            <path d="M1250 116 v68 M1216 150 h68 M1226 126 l48 48 M1226 174 l48 -48"/>
          </g>
        </svg>
      <?php endif; ?>
    </div>
    <div class="slide-scrim"></div>
  </div>
  
  <!-- Slide 3 -->
  <div class="slide" data-index="2">
    <div class="slide-art">
      <?php 
      $heroImage3 = $settings['hero_image_3'] ?? '';
      if (!empty($heroImage3) && file_exists(__DIR__ . '/uploads/' . $heroImage3)):
      ?>
        <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($heroImage3); ?>" alt="Hero Slide 3" style="width:100%;height:100%;object-fit:contain;display:block;">
      <?php else: ?>
        <!-- Fallback SVG -->
        <svg viewBox="0 0 1440 640" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
          <rect width="1440" height="640" fill="#230ca5"/>
          <defs>
            <linearGradient id="panelGrad3" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#0d057e"/>
              <stop offset="100%" stop-color="#03aa2d"/>
            </linearGradient>
          </defs>
          <rect width="1440" height="640" fill="url(#panelGrad3)"/>
          <g fill="none" stroke="#073dec" stroke-width="3">
            <rect x="920" y="120" width="380" height="130" rx="10"/>
            <rect x="960" y="320" width="300" height="220" rx="12"/>
          </g>
          <g fill="#0e46ff" opacity="0.9">
            <rect x="945" y="150" width="12" height="70" rx="4"/>
            <rect x="970" y="150" width="12" height="70" rx="4"/>
            <rect x="995" y="150" width="12" height="70" rx="4"/>
            <rect x="1020" y="150" width="12" height="70" rx="4"/>
          </g>
          <circle cx="1180" cy="185" r="30" fill="none" stroke="#0400ff" stroke-width="2.5"/>
          <path d="M1180 165 v40 M1160 185 h40" stroke="#170bb9" stroke-width="2"/>
          <g stroke="#38f512" stroke-width="2" opacity="0.85">
            <path d="M990 400 q60 -30 120 0 q60 30 120 0" fill="none"/>
            <path d="M990 440 q60 -30 120 0 q60 30 120 0" fill="none"/>
            <path d="M990 480 q60 -30 120 0 q60 30 120 0" fill="none"/>
          </g>
        </svg>
      <?php endif; ?>
    </div>
    <div class="slide-scrim"></div>
  </div>
  
  <!-- Slider Controls -->
  <div class="slide-counter"><span class="cur">01</span> / 03</div>
  <button class="slider-arrow prev" aria-label="Previous slide">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
  </button>
  <button class="slider-arrow next" aria-label="Next slide">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
  </button>
  <div class="slider-nav">
    <button class="slider-dot active" data-index="0"><span class="fill"></span></button>
    <button class="slider-dot" data-index="1"><span class="fill"></span></button>
    <button class="slider-dot" data-index="2"><span class="fill"></span></button>
  </div>
</section>

  <!-- Service CTA -->
  <section class="section-dark" style="padding:80px 0;">
    <div class="wrap">
      <div class="section-head reveal" style="text-align:center;">
        <div>
          <div class="eyebrow" style="color:var(--teal);">AIR CONDITIONING, COLD ROOM AND REFRIGERATION SERVICES</div>
          <h2 style="color:#fff;">We Exist to Solve Problems for Our Clients</h2>
          <p style="color:var(--slate);max-width:700px;margin:0 auto;"><?php echo escape($settings['service_cta'] ?? 'When your air conditioner needs more than regular maintenance, such as when it does not reduce the indoor temperature to a comfortable level, call our professional service technicians. Covering all types of home cooling units across Kenya and East Africa.'); ?></p>
        </div>
      </div>
      <div class="cta-row reveal" style="justify-content:center;margin-top:32px;">
        <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-primary">Request a Free Quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      </div>
      </div>
    </section>

    <!-- Featured Images -->
    <section id="featured-images" class="reveal">
      <div class="wrap">
        <div class="featured-images-grid">
          <div class="featured-image-item">
            <div class="featured-image-placeholder">
              <div class="featured-image-icon">❄️</div>
              <div class="featured-image-label">CEILING CASSETTE INSTALLERS</div>
            </div>
          </div>
          <div class="featured-image-item">
            <div class="featured-image-placeholder">
              <div class="featured-image-icon">🏢</div>
              <div class="featured-image-label">Office Air Conditioning Installations</div>
            </div>
          </div>
          <div class="featured-image-item">
            <div class="featured-image-placeholder">
              <div class="featured-image-icon">🧊</div>
              <div class="featured-image-label">COLD ROOM INSTALLATION</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Services -->
  <section id="services">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">What We Do</div>
          <h2>Complete cooling & ventilation solutions</h2>
          <p><?php echo escape($settings['services_desc'] ?? "Unique Cooling Experts is a well-established HVAC service provider to Domestic and Commercial environments in Kenya. Dealing in: sales, installation, repair/reconditioning, mechanical ventilation, ductwork and cold rooms."); ?></p>
        </div>
        <div class="section-cta"><a href="<?php echo BASE_PATH; ?>services/" class="btn btn-ghost btn-sm">All Services <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:12px;height:12px;"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
      </div>
      <div class="services-grid">
        <?php $i = 1; if (count($services) > 0): foreach ($services as $svc): ?>
        <div class="service-card reveal">
          <div class="idx"><?php echo sprintf('%02d', $i); ?> / <?php echo strtoupper(escape($svc['title'])); ?></div>
          <?php if ($svc['image']): ?>
          <div style="margin-bottom:12px;"><img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($svc['image']); ?>" alt="<?php echo escape($svc['title']); ?>" style="max-width:100%;border-radius:8px;"></div>
          <?php endif; ?>
          <h3><?php echo escape($svc['title']); ?></h3>
          <p><?php echo escape($svc['excerpt'] ?: mb_substr(strip_tags($svc['description']), 0, 150) . '...'); ?></p>
          <a href="<?php echo BASE_PATH; ?>services/<?php echo escape($svc['slug']); ?>/" class="more">Learn More <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </div>
        <?php $i++; endforeach; else: ?>
        <div class="service-card reveal"><div class="idx">01 / AIR CONDITIONING</div><h3>Air Conditioning</h3><p>Our Air Conditioning Installation team aim to provide you with a comfortable working and living environment whatever the weather, providing you with reliable heating and cooling solutions for commercial, domestic and residential properties.</p><a href="<?php echo BASE_PATH; ?>services/" class="more">Learn More <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
        <div class="service-card reveal"><div class="idx">02 / COLD ROOMS</div><h3>Cold Rooms</h3><p>Unique Cooling Experts we are professional company that design and installs walk in cold store equipment, Bottle coolers, Freezers, portable cold rooms & chiller freezer rooms.</p><a href="<?php echo BASE_PATH; ?>services/" class="more">Learn More <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
        <div class="service-card reveal"><div class="idx">03 / VENTILATION</div><h3>Ventilation Solutions</h3><p>Unique Cooling Experts specializes in the installation, service and repair of ventilation and ductwork for a range of commercial properties.</p><a href="<?php echo BASE_PATH; ?>services/" class="more">Learn More <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Products -->
  <section id="products">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Featured Brands & Equipment</div>
          <h2>Premium refrigeration & ventilation equipment</h2>
        </div>
        <div class="section-cta"><a href="<?php echo BASE_PATH; ?>shop/" class="btn btn-ghost btn-sm">View Our Shop <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:12px;height:12px;"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
      </div>
      <div class="products-grid">
        <?php if (count($products) > 0): foreach ($products as $product): ?>
        <a href="<?php echo BASE_PATH; ?>product/<?php echo escape($product['slug']); ?>" class="product-chip reveal"><?php echo escape($product['title']); ?> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <?php endforeach; else: ?>
        <a href="<?php echo BASE_PATH; ?>services/" class="product-chip reveal">Samsung AC <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="<?php echo BASE_PATH; ?>services/" class="product-chip reveal">LG AC <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="<?php echo BASE_PATH; ?>services/" class="product-chip reveal">Gree AC <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="<?php echo BASE_PATH; ?>services/" class="product-chip reveal">Daikin AC <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="<?php echo BASE_PATH; ?>services/" class="product-chip reveal">Split Systems <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="<?php echo BASE_PATH; ?>services/" class="product-chip reveal">Cassette Units <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="<?php echo BASE_PATH; ?>services/" class="product-chip reveal">Ducted Systems <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="<?php echo BASE_PATH; ?>services/" class="product-chip reveal">VRF Systems <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Industries -->
  <section id="industries">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Industries We Serve</div>
          <h2>Serving commercial, domestic & industrial clients</h2>
        </div>
        <div class="section-cta"><a href="<?php echo BASE_PATH; ?>services/" class="btn btn-ghost btn-sm">See Industries <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:12px;height:12px;"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
      </div>
      <div class="industry-list reveal">
        <?php if (count($industries) > 0): foreach ($industries as $ind): ?>
        <div class="industry-item"><?php echo escape($ind['name']); ?></div>
        <?php endforeach; else: ?>
        <div class="industry-item">Restaurants</div>
        <div class="industry-item">Hotels & Restaurants</div>
        <div class="industry-item">Warehouses</div>
        <div class="industry-item">Hospitals & Laboratories</div>
        <div class="industry-item">Offices</div>
        <div class="industry-item">Warehouses & Distribution</div>
        <div class="industry-item">Food Distributors</div>
        <div class="industry-item">Fast Food Chains</div>
        <div class="industry-item">Pharmaceutical</div>
        <div class="industry-item">Manufacturing</div>
        <div class="industry-item">Hospitality</div>
        <div class="industry-item">Industrial</div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Why Choose -->
  <section id="why">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Why Unique Cooling Experts</div>
          <h2>Kenya's leading HVAC & cold room specialists</h2>
        </div>
      </div>
      <div style="max-width:800px;margin:0 auto;text-align:center;margin-bottom:40px;" class="reveal">
        <p style="font-size:18px;color:var(--slate);line-height:1.7;">"WE EXIST TO SOLVING PROBLEMS FOR OUR CLIENTS."</p>
        <p style="font-size:16px;color:var(--slate);line-height:1.7;margin-top:16px;">Every action taken, every word spoken, is to be done with the client's best interest at heart. We strive for a life-long relationship and a true partnership with each client.</p>
      </div>
      <div class="why-grid reveal">
        <?php if (count($whyItems) > 0): foreach ($whyItems as $item): ?>
        <div class="why-item"><span class="check mono">✓</span><p><?php echo escape($item['title']); ?></p></div>
        <?php endforeach; else: ?>
        <div class="why-item"><span class="check mono">✓</span><p>Professional Design & Installation</p></div>
        <div class="why-item"><span class="check mono">✓</span><p>Samsung, LG, Gree, Daikin dealer</p></div>
        <div class="why-item"><span class="check mono">✓</span><p>In-house HVAC engineers & technicians</p></div>
        <div class="why-item"><span class="check mono">✓</span><p>Energy Efficient Solutions</p></div>
        <div class="why-item"><span class="check mono">✓</span><p>Fast Response & Technical Support</p></div>
        <div class="why-item"><span class="check mono">✓</span><p>Maintenance Plans Services</p></div>
        <div class="why-item"><span class="check mono">✓</span><p>Nationwide service across Kenya</p></div>
        <div class="why-item"><span class="check mono">✓</span><p>Commercial & domestic environments</p></div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Projects -->
  <section id="projects">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Recent Projects</div>
          <h2>Projects for top companies in Kenya</h2>
        </div>
        <div class="section-cta"><a href="<?php echo BASE_PATH; ?>gallery/" class="btn btn-ghost btn-sm">View Our Projects <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:12px;height:12px;"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
      </div>
      <div class="projects-grid">
        <?php $p = 1; if (count($projects) > 0): foreach ($projects as $proj): ?>
        <div class="project-row reveal"><span><?php echo escape($proj['title']); ?></span><span class="n"><?php echo sprintf('%02d', $p); ?></span></div>
        <?php $p++; endforeach; else: ?>
        <div class="project-row reveal"><span>Cold Room Installation for Restaurants</span><span class="n">01</span></div>
        <div class="project-row reveal"><span>Ventilation for warehouses</span><span class="n">02</span></div>
        <div class="project-row reveal"><span>Ventilation Ducts Systems</span><span class="n">03</span></div>
        <div class="project-row reveal"><span>Cold rooms for fast food chains</span><span class="n">04</span></div>
        <div class="project-row reveal"><span>Commercial refrigeration</span><span class="n">05</span></div>
        <div class="project-row reveal"><span>Multi-temp cold storage</span><span class="n">06</span></div>
        <div class="project-row reveal"><span>Commercial refrigeration</span><span class="n">07</span></div>
        <div class="project-row reveal"><span>Industrial refrigeration</span><span class="n">08</span></div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Brands -->
  <section id="brands">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Trusted Brands</div>
          <h2>Authorized dealers for leading AC brands</h2>
        </div>
      </div>
      <div class="brand-row reveal">
        <?php if (count($brands) > 0): foreach ($brands as $brand): ?>
        <div class="brand-chip"><?php echo escape($brand['name']); ?></div>
        <?php endforeach; else: ?>
        <div class="brand-chip">SAMSUNG</div>
        <div class="brand-chip">LG</div>
        <div class="brand-chip">GREE</div>
        <div class="brand-chip">DAIKIN</div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section id="testimonials">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">What Our Clients Say</div>
          <h2>Customer Testimonials</h2>
        </div>
      </div>
      <div class="testimonials-grid">
        <?php if (count($testimonials) > 0): foreach ($testimonials as $testimonial): ?>
        <div class="testimonial reveal">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
            <?php if ($testimonial['image']): ?>
            <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($testimonial['image']); ?>" alt="<?php echo escape($testimonial['name']); ?>" style="width:48px;height:48px;border-radius:50%;object-fit:cover;">
            <?php else: ?>
            <div style="width:48px;height:48px;border-radius:50%;background:var(--ice);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--teal-deep);"><?php echo strtoupper(substr(escape($testimonial['name']), 0, 1)); ?></div>
            <?php endif; ?>
            <div>
              <div style="font-weight:600;color:var(--ink);"><?php echo escape($testimonial['name']); ?></div>
              <?php if (!empty($testimonial['position'])): ?>
              <div style="font-size:12px;color:var(--slate);"><?php echo escape($testimonial['position']); ?></div>
              <?php endif; ?>
            </div>
          </div>
          <p style="font-size:14px;color:var(--slate);line-height:1.7;"><?php echo escape(mb_substr(strip_tags($testimonial['content']), 0, 120) . '...'); ?></p>
        </div>
        <?php endforeach; else: ?>
        <div class="testimonial reveal">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
            <div style="width:48px;height:48px;border-radius:50%;background:var(--ice);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--teal-deep);">J</div>
            <div><div style="font-weight:600;color:var(--ink);">John Mwangi</div><div style="font-size:12px;color:var(--slate);">Restaurant Owner</div></div>
          </div>
          <p style="font-size:14px;color:var(--slate);line-height:1.7;">Unique Cooling Experts installed our walk-in cold room and it has been running flawlessly for 2 years. Excellent service!</p>
        </div>
        <div class="testimonial reveal">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
            <div style="width:48px;height:48px;border-radius:50%;background:var(--ice);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--teal-deep);">S</div>
            <div><div style="font-weight:600;color:var(--ink);">Sarah Njoroge</div><div style="font-size:12px;color:var(--slate);">Hotel Manager</div></div>
          </div>
          <p style="font-size:14px;color:var(--slate);line-height:1.7;">Professional team, timely delivery, and competitive pricing. Highly recommend for all HVAC needs.</p>
        </div>
        <div class="testimonial reveal">
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
            <div style="width:48px;height:48px;border-radius:50%;background:var(--ice);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--teal-deep);">D</div>
            <div><div style="font-weight:600;color:var(--ink);">David Ochieng</div><div style="font-size:12px;color:var(--slate);">CEO, Food Distributors Ltd</div></div>
          </div>
          <p style="font-size:14px;color:var(--slate);line-height:1.7;">The cold storage solution they built for us increased our storage capacity by 40%. Outstanding work!</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Service Areas -->
  <section id="service-areas">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Service Areas</div>
          <h2>Serving Kenya & East Africa</h2>
        </div>
      </div>
      <p class="coverage-text reveal">Our team serves customers throughout <span class="hi">Nairobi, Mombasa, Kisumu, Nakuru, Eldoret, Thika, Nyeri, Meru, Machakos, Kakamega, Kisii</span> and other regions across Kenya. We also supply and install refrigeration and Cold Rooms in <span class="hi">Uganda, Tanzania, Rwanda, South Sudan</span> and across East Africa.</p>
      <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-teal reveal">Get a Quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:14px;height:14px;"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">FAQ</div>
          <h2>Frequently asked questions</h2>
        </div>
      </div>
      <div class="faq-list reveal">
        <?php if (count($faqs) > 0): foreach ($faqs as $faq): ?>
        <div class="faq-item">
          <button class="faq-q"><h3><?php echo escape($faq['question']); ?>?</h3><span class="plus">+</span></button>
          <div class="faq-a"><p><?php echo escape($faq['answer']); ?></p></div>
        </div>
        <?php endforeach; else: ?>
        <div class="faq-item">
          <button class="faq-q"><h3>Do you install air conditioners across Kenya?</h3><span class="plus">+</span></button>
          <div class="faq-a"><p>Yes. We provide professional air conditioning installation services nationwide - Samsung, LG, Gree, Daikin.</p></div>
        </div>
        <div class="faq-item">
          <button class="faq-q"><h3>Do you supply air conditioning units?</h3><span class="plus">+</span></button>
          <div class="faq-a"><p>Yes. We supply cold room equipment, refrigeration compressors, spare parts, Freezer Rooms and industrial ventilation products.</p></div>
        </div>
        <div class="faq-item">
          <button class="faq-q"><h3>Can you design a custom cold room?</h3><span class="plus">+</span></button>
          <div class="faq-a"><p>Yes. We design walk-in cold stores, freezer rooms, chiller rooms tailored to your requirements.</p></div>
        </div>
        <div class="faq-item">
          <button class="faq-q"><h3>Do you offer preventive maintenance?</h3><span class="plus">+</span></button>
          <div class="faq-a"><p>Yes. We provide Maintenance Plans, repairs, servicing and emergency support for refrigeration, HVAC and Cold Rooms.</p></div>
        </div>
        <?php endif; ?>
      </div>
      <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-ghost reveal" style="margin-top:28px;">Still have questions? Contact us <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:14px;height:14px;"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    </div>
  </section>

  <!-- Final CTA -->
  <section class="final-cta">
    <div class="wrap">
      <div class="eyebrow reveal" style="justify-content:center;">Ready to Start Your Project?</div>
      <h2 class="reveal">Let's build an efficient, reliable cooling system for your business.</h2>
      <p class="reveal">Whether you need a cold room, industrial ventilation system, commercial refrigeration equipment or Ventilation installation - contact us for a free consultation, site survey and quotation.</p>
      <div class="cta-row reveal">
        <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-primary">Request a Free Quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="<?php echo BASE_PATH; ?>services/" class="btn btn-ghost">View Our Services</a>
        <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-ghost">Contact Us</a>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
