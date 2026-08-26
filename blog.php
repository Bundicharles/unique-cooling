<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();
$pageTitle = 'Blog';
$bodyClass = 'blog-page';

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$totalPosts = fetchOne("SELECT COUNT(*) as count FROM blog_posts WHERE status = 'published'")['count'];
$totalPages = ceil($totalPosts / $perPage);

$posts = fetchAll("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");

include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <div class="eyebrow">News & Insights</div>
          <h2>Blog</h2>
          <p>Latest updates on air conditioning, cold rooms, ventilation & refrigeration services in Kenya.</p>
        </div>
      </div>

      <div style="max-width:720px;margin:0 auto;">
        <?php if (count($posts) > 0): foreach ($posts as $post): ?>
        <article class="reveal" style="border-bottom:1px solid var(--line);padding:32px 0;">
          <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--slate);font-family:'IBM Plex Mono',monospace;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:12px;"><?php echo date('Y', strtotime($post['created_at'])); ?></div>
          <h3 style="font-size:22px;font-weight:700;margin-bottom:10px;"><a href="<?php echo BASE_PATH; ?>blog/<?php echo escape($post['slug']); ?>" style="color:var(--ink);"><?php echo escape($post['title']); ?></a></h3>
          <?php if ($post['image']): ?>
          <div style="margin-bottom:16px;"><img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($post['image']); ?>" alt="<?php echo escape($post['title']); ?>" style="max-width:100%;border-radius:8px;"></div>
          <?php endif; ?>
          <p style="font-size:15px;color:var(--slate);margin-bottom:16px;"><?php echo escape($post['excerpt'] ?: mb_substr(strip_tags($post['content']), 0, 200) . '...'); ?></p>
          <a href="<?php echo BASE_PATH; ?>blog/<?php echo escape($post['slug']); ?>" class="more">Read More <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="width:14px;height:14px;"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        </article>
        <?php endforeach; else: ?>
        <p>No blog posts available yet. Check back soon!</p>
        <?php endif; ?>

        <?php if ($totalPages > 1): ?>
        <nav class="reveal" style="margin-top:40px;text-align:center;">
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <a href="<?php echo BASE_PATH; ?>blog/?page=<?php echo $i; ?>" style="display:inline-block;padding:8px 16px;margin:0 4px;border:1px solid var(--line);border-radius:4px;text-decoration:none;color:var(--ink);"><?php echo $i; ?></a>
          <?php endfor; ?>
        </nav>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
