<?php
require_once __DIR__ . '/includes/config.php';
$settings = getAllSettings();

$page = $_GET['page'] ?? 'privacy';
$pageData = fetchOne("SELECT * FROM pages WHERE slug = ?", [$page]);

if (!$pageData) {
    $pageData = ['title' => ucfirst($page), 'content' => ''];
}

$pageTitle = $pageData['title'];
include __DIR__ . '/includes/header.php';
?>

<main>
  <section style="padding:100px 0;">
    <div class="wrap">
      <div class="section-head reveal">
        <div>
          <h1><?php echo escape($pageData['title']); ?></h1>
        </div>
      </div>
      <div class="reveal" style="font-size:15px;color:var(--slate);line-height:1.8;">
        <?php echo $pageData['content']; ?>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
