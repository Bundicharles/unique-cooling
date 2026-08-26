<?php
require_once __DIR__ . '/auth.php';
requireAdmin();
$settings = getAllSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? escape($pageTitle) . ' | ' : ''; ?>Admin - Unique Cooling Experts CMS</title>
<link rel="stylesheet" href="<?php echo BASE_PATH; ?>admin/assets/admin.css">
</head>
<body>
<div class="admin-layout">
  <button class="mobile-menu-toggle" aria-label="Toggle navigation">☰</button>
  <aside class="admin-sidebar">
    <div class="logo">
      <h2>UCE CMS</h2>
    </div>
     <nav>
       <?php $currentType = $_GET['type'] ?? ''; ?>
       <a href="<?php echo BASE_PATH; ?>admin/index.php" class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], '/admin/index.php') !== false) ? 'active' : ''; ?>">Dashboard</a>
        <a href="<?php echo BASE_PATH; ?>admin/settings.php" class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], 'settings.php') !== false) ? 'active' : ''; ?>">Settings</a>
        <a href="<?php echo BASE_PATH; ?>admin/appearance.php" class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], 'appearance.php') !== false) ? 'active' : ''; ?>">Appearance</a>
       <a href="<?php echo BASE_PATH; ?>admin/content.php?type=pages" class="<?php echo ($currentType === 'pages') ? 'active' : ''; ?>">Pages</a>
       <a href="<?php echo BASE_PATH; ?>admin/content.php?type=services" class="<?php echo ($currentType === 'services') ? 'active' : ''; ?>">Services</a>
        <a href="<?php echo BASE_PATH; ?>admin/content.php?type=products" class="<?php echo ($currentType === 'products') ? 'active' : ''; ?>"><strong>Products (Shop)</strong></a>
        <a href="<?php echo BASE_PATH; ?>admin/content.php?type=brands" class="<?php echo ($currentType === 'brands') ? 'active' : ''; ?>">Brands</a>
        <a href="<?php echo BASE_PATH; ?>admin/content.php?type=projects" class="<?php echo ($currentType === 'projects') ? 'active' : ''; ?>">Projects</a>
        <a href="<?php echo BASE_PATH; ?>admin/gallery.php" class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], 'gallery.php') !== false) ? 'active' : ''; ?>">Gallery</a>
        <a href="<?php echo BASE_PATH; ?>admin/content.php?type=blog" class="<?php echo ($currentType === 'blog') ? 'active' : ''; ?>">Blog Posts</a>
        <a href="<?php echo BASE_PATH; ?>admin/content.php?type=faqs" class="<?php echo ($currentType === 'faqs') ? 'active' : ''; ?>">FAQs</a>
        <a href="<?php echo BASE_PATH; ?>admin/content.php?type=industries" class="<?php echo ($currentType === 'industries') ? 'active' : ''; ?>">Industries</a>
        <a href="<?php echo BASE_PATH; ?>admin/content.php?type=testimonials" class="<?php echo ($currentType === 'testimonials') ? 'active' : ''; ?>">Testimonials</a>
        <a href="<?php echo BASE_PATH; ?>admin/content.php?type=why_choose" class="<?php echo ($currentType === 'why_choose') ? 'active' : ''; ?>">Why Choose</a>
       <a href="<?php echo BASE_PATH; ?>admin/contacts.php" class="<?php echo (strpos($_SERVER['SCRIPT_NAME'], 'contacts.php') !== false) ? 'active' : ''; ?>">Contact Messages</a>
     </nav>
    <div class="logout">
      <a href="<?php echo BASE_PATH; ?>admin/logout.php" style="color:#cbd5e1;font-size:13px;">Logout (<?php echo escape($_SESSION['admin_username']); ?>)</a>
    </div>
  </aside>
  <main class="admin-main">
