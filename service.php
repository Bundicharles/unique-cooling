<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();

$slug = $_GET['slug'] ?? '';
$pageTitle = 'Service';

$service = null;
if ($slug) {
    $service = fetchOne("SELECT * FROM services WHERE slug = ? AND status = 'published'", [$slug]);
}

if (!$service) {
    header('Location: ' . BASE_PATH . 'services/');
    exit;
}

$pageTitle = $service['title'];
$bodyClass = 'service-detail-page';

$otherServices = fetchAll(
    "SELECT * FROM services WHERE status = 'published' AND id != ? ORDER BY sort_order ASC, title ASC",
    [$service['id']]
);

include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap">
      <div class="reveal" style="max-width:820px;">
        <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--slate);font-family:'IBM Plex Mono',monospace;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:12px;">Our Service</div>
        <h1 style="font-size:36px;font-weight:700;margin-bottom:16px;"><?php echo escape($service['title']); ?></h1>
        <?php if (!empty($service['excerpt'])): ?>
          <p style="font-size:18px;color:var(--slate);line-height:1.7;margin-bottom:24px;"><?php echo escape($service['excerpt']); ?></p>
        <?php endif; ?>
        <?php if (!empty($service['image'])): ?>
          <div style="margin-bottom:24px;"><img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($service['image']); ?>" alt="<?php echo escape($service['title']); ?>" style="width:100%;max-height:440px;object-fit:cover;border-radius:8px;"></div>
        <?php endif; ?>
        <div style="font-size:16px;color:var(--slate);line-height:1.8;margin-bottom:24px;"><?php echo $service['description']; ?></div>
        <div class="cta-row" style="margin-bottom:20px;">
          <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-primary">Request a Quote</a>
          <a href="tel:+<?php echo escape(intlPhone(getSetting('phone_1', '0729290292'))); ?>" class="btn btn-ghost">Call <?php echo escape(getSetting('phone_1', '0729290292')); ?></a>
        </div>
      </div>

      <?php if (count($otherServices) > 0): ?>
      <div class="section-head reveal" style="margin-top:70px;">
        <div>
          <div class="eyebrow">More Services</div>
          <h2>Explore our other services</h2>
        </div>
        <div class="section-cta"><a href="<?php echo BASE_PATH; ?>services/" class="btn btn-ghost btn-sm">All Services <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:12px;height:12px;"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
      </div>
      <div class="services-grid">
        <?php foreach ($otherServices as $os): ?>
        <div class="service-card reveal">
          <?php if (!empty($os['image'])): ?>
          <div style="margin-bottom:12px;"><img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($os['image']); ?>" alt="<?php echo escape($os['title']); ?>" style="max-width:100%;border-radius:8px;"></div>
          <?php endif; ?>
          <h3><?php echo escape($os['title']); ?></h3>
          <p><?php echo escape(mb_substr(strip_tags($os['description']), 0, 140)); ?><?php echo mb_strlen(strip_tags($os['description'])) > 140 ? '...' : ''; ?></p>
          <a href="<?php echo BASE_PATH; ?>services/<?php echo escape($os['slug']); ?>/" class="more">Learn More <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
