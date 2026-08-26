<?php
if (!isset($settings)) $settings = getAllSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?php echo escape($settings['site_tagline'] ?? 'HVAC & Cold Room Solutions'); ?> - Unique Cooling Experts specializes in air conditioning, cold room installation, ventilation and refrigeration services across Kenya and East Africa.">
<meta name="author" content="Unique Cooling Experts">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?php echo escape(BASE_URL . ltrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\') . '/'); ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo escape(BASE_URL . ltrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\') . '/'); ?>">
<meta property="og:title" content="<?php echo escape($pageTitle ?? 'Home'); ?> | <?php echo escape(getSetting('site_title', 'Unique Cooling Experts')); ?>">
<meta property="og:description" content="<?php echo escape($settings['site_tagline'] ?? 'HVAC & Cold Room Solutions'); ?> - Unique Cooling Experts specializes in air conditioning, cold room installation, ventilation and refrigeration services across Kenya and East Africa.">
<meta property="og:image" content="<?php echo escape(BASE_URL . 'uploads/' . (getSetting('logo_image') ?: 'content/6a8975b20bdb8.png')); ?>">
<meta property="og:locale" content="en_KE">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo escape($pageTitle ?? 'Home'); ?> | <?php echo escape(getSetting('site_title', 'Unique Cooling Experts')); ?>">
<meta name="twitter:description" content="<?php echo escape($settings['site_tagline'] ?? 'HVAC & Cold Room Solutions'); ?> - Unique Cooling Experts specializes in air conditioning, cold room installation, ventilation and refrigeration services across Kenya and East Africa.">
<meta name="twitter:image" content="<?php echo escape(BASE_URL . 'uploads/' . (getSetting('logo_image') ?: 'content/6a8975b20bdb8.png')); ?>">
<title><?php echo isset($pageTitle) ? escape($pageTitle) . ' | ' : ''; ?><?php echo escape(getSetting('site_title', 'Unique Cooling Experts')); ?></title>
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>css/style.css">
    <link rel="icon" type="image/png" href="<?php echo BASE_PATH; ?>uploads/<?php echo escape(getSetting('logo_image') ?: 'content/6a8975b20bdb8.png'); ?>">
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "<?php echo escape(getSetting('site_title', 'Unique Cooling Experts')); ?>",
      "description": "<?php echo escape($settings['site_tagline'] ?? 'HVAC & Cold Room Solutions'); ?>",
      "url": "<?php echo escape(BASE_URL); ?>",
      "telephone": "<?php echo escape(getSetting('phone_2', '0792621088')); ?>",
      "email": "<?php echo escape(getSetting('email', '')); ?>",
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Nairobi",
        "addressCountry": "KE"
      },
      "areaServed": ["Kenya", "Uganda", "Tanzania", "Rwanda", "South Sudan"],
      "serviceType": ["Air Conditioning Installation", "Cold Room Installation", "Ventilation Systems", "Refrigeration Services"]
    }
    </script>
        'teal'         => getSetting('theme_primary', '#0C8599'),
        'teal-deep'    => getSetting('theme_primary_dark', '#086573'),
        'amber'        => getSetting('theme_accent', '#F2A93C'),
        'amber-deep'   => getSetting('theme_accent_dark', '#D98F1E'),
        'ink'          => getSetting('theme_text', '#0B1F2A'),
        'slate'        => getSetting('theme_muted', '#5B6B74'),
        'white'        => getSetting('theme_bg', '#FFFFFF'),
        'paper'        => getSetting('theme_bg_alt', '#F7F9FA'),
        'ice'          => getSetting('theme_surface', '#E6F7F9'),
        'header-bg'    => getSetting('theme_header_bg', '#FFFFFF'),
        'footer-bg'    => getSetting('theme_footer_bg', '#FFFFFF'),
        'footer-text'  => getSetting('theme_footer_text', '#0B1F2A'),
        'section-dark' => getSetting('theme_section_dark', '#0B1F2A'),
        'on-accent'    => getSetting('theme_on_accent', '#20150A'),
        'on-teal'      => getSetting('theme_on_teal', '#FFFFFF'),
    ];
    ?>
    <style id="theme-overrides">
    :root{
      --teal:<?php echo escape($themeColors['teal']); ?>;
      --teal-deep:<?php echo escape($themeColors['teal-deep']); ?>;
      --amber:<?php echo escape($themeColors['amber']); ?>;
      --amber-deep:<?php echo escape($themeColors['amber-deep']); ?>;
      --ink:<?php echo escape($themeColors['ink']); ?>;
      --slate:<?php echo escape($themeColors['slate']); ?>;
      --white:<?php echo escape($themeColors['white']); ?>;
      --paper:<?php echo escape($themeColors['paper']); ?>;
      --ice:<?php echo escape($themeColors['ice']); ?>;
      --header-bg:<?php echo escape($themeColors['header-bg']); ?>;
      --footer-bg:<?php echo escape($themeColors['footer-bg']); ?>;
      --footer-text:<?php echo escape($themeColors['footer-text']); ?>;
      --section-dark:<?php echo escape($themeColors['section-dark']); ?>;
      --on-accent:<?php echo escape($themeColors['on-accent']); ?>;
      --on-teal:<?php echo escape($themeColors['on-teal']); ?>;
    }
    .topbar{background:var(--header-bg)!important;}
    .main-footer{background:var(--footer-bg)!important;color:var(--footer-text)!important;}
    .footer-bottom{background:var(--footer-bg)!important;color:var(--footer-text)!important;}
    .btn-primary{color:var(--on-accent)!important;}
    .btn-teal{color:var(--on-teal)!important;}
    .section-dark{background:var(--section-dark)!important;}
    </style>
    <link rel="icon" type="image/png" href="<?php echo BASE_PATH; ?>uploads/<?php echo escape(getSetting('logo_image') ?: 'content/6a8975b20bdb8.png'); ?>">
</head>
<body <?php echo isset($bodyClass) ? 'class="' . escape($bodyClass) . '"' : ''; ?>>

<header class="topbar" id="topbar">
  <div class="wrap">
    <div class="wordmark">
        <?php if (getSetting('logo_image')): ?>
          <img class="cspt-main-logo" src="<?php echo BASE_PATH; ?>uploads/<?php echo escape(getSetting('logo_image')); ?>" alt="<?php echo escape(getSetting('site_title', 'Unique Cooling Experts')); ?>" title="<?php echo escape(getSetting('site_title', 'Unique Cooling Experts')); ?>">
        <?php else: ?>
          <a href="<?php echo BASE_PATH; ?>" class="cspt-main-logo text-logo"><?php echo escape(getSetting('site_title', 'Unique Cooling Experts')); ?></a>
        <?php endif; ?>
    </div>
    <nav class="main-nav" aria-label="Top Menu">
      <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">☰</button>
      <ul class="menu">
        <li><a href="<?php echo BASE_PATH; ?>">Home</a></li>
        <li><a href="<?php echo BASE_PATH; ?>about/">About Us</a></li>
        <li class="has-children"><a href="<?php echo BASE_PATH; ?>solutions/">Solutions</a>
          <ul class="sub-menu">
            <li><a href="<?php echo BASE_PATH; ?>services/">Air Conditioning</a></li>
            <li><a href="<?php echo BASE_PATH; ?>services/">Cold Rooms</a></li>
            <li><a href="<?php echo BASE_PATH; ?>services/">Ventilation</a></li>
            <li><a href="<?php echo BASE_PATH; ?>services/">Refrigeration</a></li>
          </ul>
        </li>
        <li><a href="<?php echo BASE_PATH; ?>services/">Services</a></li>
        <li><a href="<?php echo BASE_PATH; ?>shop/">Shop</a></li>
        <li><a href="<?php echo BASE_PATH; ?>gallery/">Gallery</a></li>
        <li><a href="<?php echo BASE_PATH; ?>blog/">Blog</a></li>
        <li><a href="<?php echo BASE_PATH; ?>contact/">Contact Us</a></li>
      </ul>
    </nav>
    <div class="topbar-cta">
      <a href="<?php echo escape(whatsappUrl(getSetting('phone_2', '0792621088'), 'Hello, I would like to chat with Unique Cooling Experts.')); ?>" class="topbar-phone" target="_blank"><?php echo escape(getSetting('phone_2', '0792621088')); ?></a>
      <a href="<?php echo escape(whatsappUrl(getSetting('phone_2', '0792621088'), 'Hello, I would like to chat with Unique Cooling Experts.')); ?>" class="topbar-whatsapp" target="_blank" title="WhatsApp">
        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12.04 2.01C6.48 2.01 2 6.03 2 11.14c0 1.85.49 3.61 1.39 5.13l-1.3 4.72 4.83-2.8a9.93 9.93 0 0 0 4.12 1.04c5.56 0 10.04-4.03 10.04-9.1 0-2.47-.95-4.74-2.54-6.48A8.95 8.95 0 0 0 12.04 2.01zm0 18.06c-1.57 0-3.09-.41-4.4-1.17l-.32-.17-2.9.17 1.03-2.68c-.62-1.1-1-2.38-1-3.69 0-3.84 3.12-6.96 7-6.96 1.92 0 3.72.74 5.1 2.1a7.05 7.05 0 0 1 2.1 5.05c0 3.85-3.14 7-7 7v-.05z"/></svg>
      </a>
    </div>
  </div>
</header>
