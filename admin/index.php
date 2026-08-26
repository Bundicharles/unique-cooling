<?php
require_once __DIR__ . '/auth.php';
requireAdmin();

$pageTitle = 'Dashboard';
include __DIR__ . '/header.php';

$stats = [
    'pages' => fetchOne("SELECT COUNT(*) as count FROM pages")['count'],
    'services' => fetchOne("SELECT COUNT(*) as count FROM services")['count'],
    'products' => fetchOne("SELECT COUNT(*) as count FROM products")['count'],
    'gallery_images' => fetchOne("SELECT COUNT(*) as count FROM gallery_images")['count'],
    'gallery_categories' => fetchOne("SELECT COUNT(*) as count FROM gallery_categories")['count'],
    'projects' => fetchOne("SELECT COUNT(*) as count FROM projects")['count'],
    'blog_posts' => fetchOne("SELECT COUNT(*) as count FROM blog_posts")['count'],
    'faqs' => fetchOne("SELECT COUNT(*) as count FROM faqs")['count'],
    'brands' => fetchOne("SELECT COUNT(*) as count FROM brands")['count'],
    'industries' => fetchOne("SELECT COUNT(*) as count FROM industries")['count'],
    'testimonials' => fetchOne("SELECT COUNT(*) as count FROM testimonials")['count'],
    'contacts_new' => fetchOne("SELECT COUNT(*) as count FROM contacts WHERE status = 'new'")['count'],
];
?>

<div class="breadcrumb">Dashboard / Overview</div>
<div class="page-header">
  <h1>Dashboard</h1>
  <a href="<?php echo BASE_PATH; ?>admin/settings.php" class="btn btn-secondary">Site Settings</a>
</div>

<div class="cards">
  <div class="card"><div class="number"><?php echo $stats['pages']; ?></div><div class="label">Pages</div></div>
  <div class="card"><div class="number"><?php echo $stats['services']; ?></div><div class="label">Services</div></div>
  <div class="card"><div class="number"><?php echo $stats['products']; ?></div><div class="label">Products (Shop)</div></div>
  <div class="card"><div class="number"><?php echo $stats['gallery_images']; ?></div><div class="label">Gallery Images</div></div>
  <div class="card"><div class="number"><?php echo $stats['gallery_categories']; ?></div><div class="label">Gallery Categories</div></div>
  <div class="card"><div class="number"><?php echo $stats['projects']; ?></div><div class="label">Projects</div></div>
  <div class="card"><div class="number"><?php echo $stats['blog_posts']; ?></div><div class="label">Blog Posts</div></div>
  <div class="card"><div class="number"><?php echo $stats['faqs']; ?></div><div class="label">FAQs</div></div>
  <div class="card"><div class="number"><?php echo $stats['testimonials']; ?></div><div class="label">Testimonials</div></div>
  <div class="card"><div class="number"><?php echo $stats['contacts_new']; ?></div><div class="label">New Messages</div></div>
</div>

<div class="table-container">
  <table class="data-table">
    <thead>
      <tr>
        <th>Content Type</th>
        <th>Entries</th>
        <th>Manage</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Pages</td><td><?php echo $stats['pages']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/content.php?type=pages" class="btn btn-sm btn-secondary">Manage</a></td>
      </tr>
      <tr>
        <td>Services</td><td><?php echo $stats['services']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/content.php?type=services" class="btn btn-sm btn-secondary">Manage</a></td>
      </tr>
      <tr>
        <td>Products (Shop)</td><td><?php echo $stats['products']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/content.php?type=products" class="btn btn-sm btn-secondary">Manage</a></td>
      </tr>
      <tr>
        <td>Gallery</td><td><?php echo $stats['gallery_images']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/gallery.php" class="btn btn-sm btn-secondary">Manage</a></td>
      </tr>
      <tr>
        <td>Brands</td><td><?php echo $stats['brands']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/content.php?type=brands" class="btn btn-sm btn-secondary">Manage</a></td>
      </tr>
      <tr>
        <td>Projects</td><td><?php echo $stats['projects']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/content.php?type=projects" class="btn btn-sm btn-secondary">Manage</a></td>
      </tr>
      <tr>
        <td>Blog Posts</td><td><?php echo $stats['blog_posts']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/content.php?type=blog" class="btn btn-sm btn-secondary">Manage</a></td>
      </tr>
      <tr>
        <td>FAQs</td><td><?php echo $stats['faqs']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/content.php?type=faqs" class="btn btn-sm btn-secondary">Manage</a></td>
      </tr>
      <tr>
        <td>Industries</td><td><?php echo $stats['industries']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/content.php?type=industries" class="btn btn-sm btn-secondary">Manage</a></td>
      </tr>
      <tr>
        <td>Testimonials</td><td><?php echo $stats['testimonials']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/content.php?type=testimonials" class="btn btn-sm btn-secondary">Manage</a></td>
      </tr>
      <tr>
        <td>New Messages</td><td><?php echo $stats['contacts_new']; ?></td>
        <td><a href="<?php echo BASE_PATH; ?>admin/contacts.php" class="btn btn-sm btn-secondary">View</a></td>
      </tr>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/footer.php'; ?>
