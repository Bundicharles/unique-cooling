<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();

$slug = $_GET['slug'] ?? '';
$pageTitle = 'Project';

$project = null;
if ($slug) {
    $project = fetchOne("SELECT * FROM projects WHERE slug = ? AND status = 'published'", [$slug]);
}

if (!$project) {
    header('Location: ' . BASE_PATH . 'gallery/');
    exit;
}

$pageTitle = $project['title'];
$bodyClass = 'project-detail-page';

$otherProjects = fetchAll(
    "SELECT * FROM projects WHERE status = 'published' AND id != ? ORDER BY created_at DESC LIMIT 8",
    [$project['id']]
);

include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap">
      <div class="reveal" style="max-width:820px;">
        <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--slate);font-family:'IBM Plex Mono',monospace;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:12px;">Our Project</div>
        <h1 style="font-size:36px;font-weight:700;margin-bottom:16px;"><?php echo escape($project['title']); ?></h1>
        <?php if (!empty($project['category'])): ?>
          <div class="eyebrow" style="margin-bottom:16px;"><?php echo escape($project['category']); ?></div>
        <?php endif; ?>
        <?php if (!empty($project['image'])): ?>
          <div style="margin-bottom:24px;"><img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($project['image']); ?>" alt="<?php echo escape($project['title']); ?>" style="width:100%;max-height:460px;object-fit:cover;border-radius:8px;"></div>
        <?php endif; ?>
        <div style="font-size:16px;color:var(--slate);line-height:1.8;margin-bottom:24px;"><?php echo $project['description']; ?></div>
        <div class="cta-row" style="margin-bottom:20px;">
          <a href="<?php echo BASE_PATH; ?>contact/" class="btn btn-primary">Request a Quote</a>
          <a href="<?php echo BASE_PATH; ?>gallery/" class="btn btn-ghost">Back to Gallery</a>
        </div>
      </div>

      <?php if (count($otherProjects) > 0): ?>
      <div class="section-head reveal" style="margin-top:70px;">
        <div>
          <div class="eyebrow">More Projects</div>
          <h2>Explore other projects</h2>
        </div>
        <div class="section-cta"><a href="<?php echo BASE_PATH; ?>gallery/" class="btn btn-ghost btn-sm">All Projects <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:12px;height:12px;"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
      </div>
      <div class="projects-grid">
        <?php $p = 1; foreach ($otherProjects as $op): ?>
        <a href="<?php echo BASE_PATH; ?>project/<?php echo escape($op['slug']); ?>/" class="project-row reveal"><span><?php echo escape($op['title']); ?></span><span class="n"><?php echo sprintf('%02d', $p); ?></span></a>
        <?php $p++; endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
