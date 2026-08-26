<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();

$slug = $_GET['slug'] ?? '';
$pageTitle = 'Product';

$product = null;
if ($slug) {
    $product = fetchOne("SELECT * FROM products WHERE slug = ? AND status = 'published'", [$slug]);
}

if (!$product) {
    header('Location: ' . BASE_PATH . 'shop/');
    exit;
}

$pageTitle = $product['title'];
$productExcerpt = $product['excerpt'] ?: (mb_substr(strip_tags($product['description']), 0, 160) . '...');
include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap" style="max-width:720px;margin:0 auto;">
      <div class="reveal">
        <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--slate);font-family:'IBM Plex Mono',monospace;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:12px;">Product</div>
        <h1 style="font-size:32px;font-weight:700;margin-bottom:16px;"><?php echo escape($product['title']); ?></h1>
        <div style="font-size:16px;color:var(--slate);line-height:1.7;margin-bottom:24px;"><?php echo escape($productExcerpt); ?></div>
        <?php if ($product['image']): ?>
        <div style="margin-bottom:24px;"><img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($product['image']); ?>" alt="<?php echo escape($product['title']); ?>" style="width:100%;border-radius:8px;"></div>
        <?php endif; ?>
        <?php if (!empty($product['price'])): ?>
        <div style="font-size:24px;font-weight:700;color:var(--teal);margin-bottom:16px;"><?php echo escape($product['price']); ?></div>
        <?php endif; ?>
        <div style="font-size:15px;color:var(--slate);line-height:1.8;margin-bottom:24px;"><?php echo $product['description']; ?></div>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
          <a href="<?php echo BASE_PATH; ?>contact/?product=<?php echo urlencode($product['title']); ?>" class="btn btn-primary">Add to Cart</a>
          <a href="<?php echo escape($product['whatsapp_url'] ?: whatsappUrl(getSetting('phone_2', '0792621088'), 'Hello, I want to purchase: ' . $product['title'])); ?>" class="btn btn-primary" target="_blank">WhatsApp Order</a>
          <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-secondary">Request a Quote</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
