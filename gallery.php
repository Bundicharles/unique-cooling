<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();
$pageTitle = 'Gallery';
$bodyClass = 'gallery-page';

// Gallery images grouped by category (images uploaded from admin)
$gallerySql = "SELECT c.id AS category_id, c.name AS category_name, c.slug AS category_slug,
                      gi.id, gi.title, gi.image, gi.description, gi.sort_order
               FROM gallery_categories c
               INNER JOIN gallery_images gi ON gi.category_id = c.id
               WHERE gi.status = 'published'
               ORDER BY c.sort_order ASC, c.name ASC, gi.sort_order ASC, gi.id DESC";
$galleryImages = fetchAll($gallerySql);

// Group images by category
$galleryGroups = [];
foreach ($galleryImages as $img) {
    $key = $img['category_slug'];
    if (!isset($galleryGroups[$key])) {
        $galleryGroups[$key] = [
            'id' => $img['category_id'],
            'name' => $img['category_name'],
            'slug' => $img['category_slug'],
            'images' => [],
        ];
    }
    $galleryGroups[$key]['images'][] = $img;
}

// Legacy projects as fallback content
$projects = fetchAll("SELECT * FROM projects WHERE status = 'published' ORDER BY created_at DESC");
$g = 1;

include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Our Gallery</div>
          <h2>Cold room, refrigeration & ventilation projects across Kenya</h2>
          <p>A selection of projects we've delivered - from small commercial cold rooms to large-scale industrial ventilation systems.</p>
        </div>
      </div>

      <?php if (count($galleryGroups) > 0): ?>
        <?php foreach ($galleryGroups as $group): ?>
        <div class="gallery-category reveal" id="gallery-<?php echo escape($group['slug']); ?>">
          <h3 class="gallery-category-title"><?php echo escape($group['name']); ?></h3>
          <div class="gallery-images-grid">
            <?php foreach ($group['images'] as $img): ?>
             <div class="gallery-image-item">
               <a href="<?php echo BASE_PATH; ?>uploads/<?php echo escape($img['image']); ?>" target="_blank" class="gallery-image-link">
               <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($img['image']); ?>" alt="<?php echo escape($img['title']); ?>"
                 <?php if (!empty($img['description'])): ?> data-description="<?php echo escape($img['description']); ?>"<?php endif; ?>>
               </a>
               <?php if (!empty($img['title'])): ?>
               <div class="gallery-image-caption"><?php echo escape($img['title']); ?></div>
               <?php endif; ?>
             </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="gallery-images-grid">
          <div class="gallery-image-item"><img src="https://via.placeholder.com/400x300?text=Cold+Room+1" alt="Gallery"></div>
          <div class="gallery-image-item"><img src="https://via.placeholder.com/400x300?text=Ventilation+1" alt="Gallery"></div>
          <div class="gallery-image-item"><img src="https://via.placeholder.com/400x300?text=AC+Installation" alt="Gallery"></div>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section style="padding:60px 0;" class="final-cta">
    <div class="wrap">
      <div class="eyebrow reveal" style="justify-content:center;">Ready to Start Your Project?</div>
      <h2 class="reveal">Let's build an efficient, reliable cooling system for your business.</h2>
      <p class="reveal">Whether you need a cold room, industrial ventilation system, commercial refrigeration equipment or air conditioning installation - contact us for a free consultation, site survey and quotation.</p>
      <div class="cta-row reveal">
        <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-primary">Request a Free Quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="<?php echo BASE_PATH; ?>services/" class="btn btn-ghost">View Our Services</a>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
