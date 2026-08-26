<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();
$pageTitle = 'Shop';
$bodyClass = 'shop-page';

$products = fetchAll("SELECT * FROM products WHERE status = 'published' ORDER BY title ASC");
$brands = fetchAll("SELECT * FROM brands ORDER BY sort_order ASC");

$perPage = SHOP_PER_PAGE;
$page = max(1, (int) ($_GET['page'] ?? 1));
$totalProducts = (int) fetchOne("SELECT COUNT(*) AS n FROM products WHERE status = 'published'")['n'];
$totalPages = (int) ceil($totalProducts / $perPage);
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$products = fetchAll("SELECT * FROM products WHERE status = 'published' ORDER BY title ASC LIMIT $perPage OFFSET $offset");
$allProducts = fetchAll("SELECT title, slug FROM products WHERE status = 'published' ORDER BY title ASC");

include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Products & Brands</div>
          <h2>Shop</h2>
          <p>Genuine parts, equipment and consumables for cold storage, HVAC and industrial ventilation systems - delivered across Kenya and East Africa.</p>
        </div>
      </div>

      <div class="products-grid">
        <?php if (count($allProducts) > 0): foreach ($allProducts as $product): ?>
        <a href="<?php echo BASE_PATH; ?>product/<?php echo escape($product['slug']); ?>" class="product-chip reveal"><?php echo escape($product['title']); ?> <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <?php endforeach; else: ?>
        <div style="margin-bottom:40px;" class="reveal">
          <h3>Products for Sale</h3>
          <p>No products are currently listed. Please check back soon or contact us.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section style="padding:80px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Products for Sale</div>
          <h2>Refrigeration, HVAC & Ventilation Equipment</h2>
          <p>Quality products from trusted brands, expert technical support, competitive prices, and nationwide delivery across Kenya.</p>
        </div>
      </div>

      <div class="products-grid cards-list">
        <?php if (count($products) > 0): foreach ($products as $product): ?>
        <div class="product-card reveal">
          <a href="<?php echo BASE_PATH; ?>product/<?php echo escape($product['slug']); ?>/" class="product-card-link">
            <div class="product-image">
              <?php if ($product['image']): ?>
                <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($product['image']); ?>" alt="<?php echo escape($product['title']); ?>">
              <?php else: ?>
                <img src="https://via.placeholder.com/300x200?text=No+Image" alt="<?php echo escape($product['title']); ?>">
              <?php endif; ?>
            </div>
            <div class="product-title"><?php echo escape($product['title']); ?></div>
            <?php if (!empty($product['price'])): ?>
            <div class="product-price"><?php echo escape($product['price']); ?></div>
            <?php endif; ?>
          </a>
          <div class="product-actions">
            <a href="<?php echo BASE_PATH; ?>contact/?product=<?php echo urlencode($product['title']); ?>" class="btn btn-sm btn-primary">Add to Cart</a>
            <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-sm btn-secondary">Request a Quote</a>
            <?php if (!empty($product['whatsapp_url'])): ?>
            <a href="<?php echo escape($product['whatsapp_url']); ?>" class="btn btn-sm btn-whatsapp" target="_blank">WhatsApp Order</a>
            <?php else: ?>
            <a href="<?php echo escape(whatsappUrl(getSetting('phone_2', '0792621088'), 'Hello, I want to purchase: ' . $product['title'])); ?>" class="btn btn-sm btn-whatsapp" target="_blank">WhatsApp Order</a>
            <?php endif; ?>
            <a href="#" class="btn btn-sm btn-ghost product-toggle">View Details</a>
          </div>
          <div class="product-details">
            <?php if (!empty($product['excerpt'])): ?>
            <p style="font-size:14px;color:var(--slate);margin-bottom:12px;font-style:italic;"><?php echo escape($product['excerpt']); ?></p>
            <?php endif; ?>
            <div style="font-size:14px;color:var(--slate);line-height:1.7;text-align:left;"><?php echo $product['description']; ?></div>
          </div>
        </div>
        <?php endforeach; endif; ?>
      </div>

      <?php if ($totalProducts > $perPage): ?>
      <nav class="pagination reveal" style="margin:32px 0;text-align:center;">
        <?php if ($page > 1): ?>
          <a href="<?php echo BASE_PATH; ?>shop/?page=<?php echo $page - 1; ?>" class="btn btn-sm btn-ghost">Prev</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <a href="<?php echo BASE_PATH; ?>shop/?page=<?php echo $i; ?>" class="btn btn-sm <?php echo ($i == $page) ? 'btn-teal' : 'btn-ghost'; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
          <a href="<?php echo BASE_PATH; ?>shop/?page=<?php echo $page + 1; ?>" class="btn btn-sm btn-ghost">Next</a>
        <?php endif; ?>
      </nav>
      <?php endif; ?>
    </div>
  </section>


  <section id="brands">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">Authorized AC Brands</div>
          <h2>Official dealers for premium air conditioning brands</h2>
        </div>
      </div>
      <div class="brand-row reveal">
        <?php foreach ($brands as $brand): ?>
        <div class="brand-chip"><?php echo escape($brand['name']); ?></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section style="padding:60px 0;" class="final-cta">
    <div class="wrap">
      <div class="eyebrow reveal" style="justify-content:center;">Need specific equipment?</div>
      <h2 class="reveal">Can't find the specific model you need?</h2>
      <p class="reveal">Contact us with your requirements and we'll help you find the right AC or cold room equipment.</p>
      <div class="cta-row reveal">
        <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-primary">Request a Quote <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a href="tel:+<?php echo escape(intlPhone(getSetting('phone_1', '0729290292'))); ?>" class="btn btn-teal">Call <?php echo escape(getSetting('phone_1', '0729290292')); ?></a>
      </div>
    </div>
  </section>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('.product-toggle').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
          e.preventDefault();
          var card = this.closest('.product-card');
          if (!card) return;
          var isExpanded = card.classList.toggle('expanded');
          this.textContent = isExpanded ? 'Hide Details' : 'View Details';
        });
      });
    });
  </script>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
