<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();

$slug = $_GET['slug'] ?? '';
$pageTitle = 'Blog Post';

$post = null;
if ($slug) {
    $post = fetchOne("SELECT * FROM blog_posts WHERE slug = ? AND status = 'published'", [$slug]);
}

if (!$post) {
    header('Location: ' . BASE_PATH . 'blog/');
    exit;
}

$pageTitle = $post['title'];
include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap" style="max-width:720px;margin:0 auto;">
      <article class="reveal">
        <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--slate);font-family:'IBM Plex Mono',monospace;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:12px;"><?php echo date('Y', strtotime($post['created_at'])); ?></div>
        <h1 style="font-size:32px;font-weight:700;margin-bottom:16px;"><?php echo escape($post['title']); ?></h1>
        <?php if ($post['image']): ?>
        <div style="margin-bottom:24px;"><img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($post['image']); ?>" alt="<?php echo escape($post['title']); ?>" style="width:100%;border-radius:8px;"></div>
        <?php endif; ?>
        <div style="font-size:15px;color:var(--slate);line-height:1.8;"><?php echo $post['content']; ?></div>
      </article>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
