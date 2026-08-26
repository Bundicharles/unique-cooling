<?php
require_once __DIR__ . '/auth.php';
requireAdmin();

$type = $_GET['type'] ?? 'services';
$pageTitle = ucfirst(str_replace('_', ' ', $type));

$types = [
    'pages' => ['table' => 'pages', 'fields' => ['title', 'slug', 'content', 'template'], 'list' => ['title', 'slug', 'template']],
    'services' => ['table' => 'services', 'fields' => ['title', 'slug', 'description', 'excerpt', 'image', 'status'], 'list' => ['title', 'excerpt', 'status']],
    'products' => ['table' => 'products', 'fields' => ['title', 'slug', 'description', 'excerpt', 'price', 'image', 'whatsapp_url', 'status'], 'list' => ['title', 'excerpt', 'price', 'status']],
    'projects' => ['table' => 'projects', 'fields' => ['title', 'slug', 'description', 'image', 'category', 'status'], 'list' => ['title', 'category', 'status']],
    'faqs' => ['table' => 'faqs', 'fields' => ['question', 'answer', 'status'], 'list' => ['question', 'status']],
    'testimonials' => ['table' => 'testimonials', 'fields' => ['name', 'position', 'content', 'image', 'status'], 'list' => ['name', 'position', 'status']],
    'industries' => ['table' => 'industries', 'fields' => ['name'], 'list' => ['name']],
    'brands' => ['table' => 'brands', 'fields' => ['name'], 'list' => ['name']],
    'why_choose' => ['table' => 'why_choose', 'fields' => ['title'], 'list' => ['title']],
    'blog' => ['table' => 'blog_posts', 'fields' => ['title', 'slug', 'content', 'excerpt', 'image', 'status'], 'list' => ['title', 'status']],
];

if (!isset($types[$type])) {
    $type = 'services';
}

$config = $types[$type];
$table = $config['table'];
$fields = $config['fields'];
$listCols = $config['list'];

$viewMap = [
    'services' => 'services',
    'products' => 'product',
    'blog'     => 'blog',
    'projects' => 'project',
];
$viewBase = $viewMap[$type] ?? null;

$pageTitle = ucfirst(str_replace('_', ' ', $type));
include __DIR__ . '/header.php';

$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$success = '';
$error = '';

if ($_POST) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'CSRF token verification failed';
    } else {
        $post = $_POST;
        $action = $post['action'] ?? 'add';
        unset($post['csrf_token']);
        unset($post['action']);

        $data = [];
        foreach ($fields as $field) {
            if ($field === 'status') {
                $data[$field] = $post['status'] ?? 'draft';
            } elseif (isset($post[$field])) {
                $data[$field] = $post[$field];
            }
        }

        if (in_array($type, ['services', 'products', 'projects', 'blog']) && !empty($_FILES['image']['tmp_name'])) {
            $uploaded = uploadImage($_FILES['image'], 'content/');
            if ($uploaded) {
                if (!empty($data['image'])) {
                    @unlink(UPLOAD_DIR . $data['image']);
                }
                $data['image'] = $uploaded;
            }
        }

        if (empty($data['slug']) && in_array('slug', $fields)) {
            $data['slug'] = slugify($data['title'] ?? '');
        }

        if ($action === 'add') {
            $newId = insert($table, $data);
            $success = ucfirst(str_replace('_', ' ', $type)) . ' added successfully!';
            $id = $newId;
            $action = 'edit';
        } elseif ($action === 'edit' && $id > 0) {
            update($table, $data, ['id' => $id]);
            $success = ucfirst(str_replace('_', ' ', $type)) . ' updated successfully!';
        }
    }
}

if (isset($_GET['delete']) && $_GET['delete'] == 1 && $id > 0) {
    if (verifyCsrf($_GET['csrf'] ?? '')) {
        delete($table, ['id' => $id]);
        $success = ucfirst(str_replace('_', ' ', $type)) . ' deleted successfully!';
    }
}

$item = null;
if ($action === 'edit' && $id > 0) {
    $item = fetchOne("SELECT * FROM $table WHERE id = ?", [$id]);
    if (!$item) {
        $action = 'list';
    }
}
?>

<div class="breadcrumb">
  <?php echo ucfirst(str_replace('_', ' ', $type)); ?> / <?php echo $action === 'edit' ? 'Edit' : ($action === 'add' ? 'Add New' : 'All Items'); ?>
</div>

<div class="page-header">
  <h1><?php echo ucfirst(str_replace('_', ' ', $type)); ?> Management</h1>
  <div style="display:flex;gap:8px;">
    <?php if ($action !== 'list'): ?>
    <a href="<?php echo BASE_PATH; ?>admin/content.php?type=<?php echo escape($type); ?>" class="btn btn-secondary">Back to List</a>
    <?php if ($viewBase && $action === 'edit' && !empty($item['slug'])): ?>
    <a href="<?php echo BASE_PATH . $viewBase . '/' . escape($item['slug']) . '/'; ?>" class="btn btn-primary" target="_blank" rel="noopener">View Page</a>
    <?php endif; ?>
    <?php else: ?>
    <a href="<?php echo BASE_PATH; ?>admin/content.php?type=<?php echo escape($type); ?>&action=add" class="btn btn-primary">Add New</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($success): ?><div class="alert alert-success"><?php echo escape($success); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?php echo escape($error); ?></div><?php endif; ?>

<?php if ($action === 'list'): ?>

<div class="table-container">
  <table class="data-table">
    <thead>
      <tr>
        <?php foreach ($listCols as $col): ?>
        <th><?php echo ucfirst(str_replace('_', ' ', $col)); ?></th>
        <?php endforeach; ?>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $items = fetchAll("SELECT * FROM $table ORDER BY " . (in_array('sort_order', array_keys($fields)) ? 'sort_order ASC, ' : '') . "id DESC");
      if (count($items) > 0):
        foreach ($items as $item):
      ?>
      <tr>
        <?php foreach ($listCols as $col): ?>
        <td><?php
          if ($col === 'status'): ?>
          <span class="status-<?php echo escape($item[$col]); ?>"><?php echo ucfirst(escape($item[$col])); ?></span>
          <?php elseif ($col === 'excerpt'): ?>
          <?php echo escape(mb_substr(strip_tags($item[$col] ?? ''), 0, 80)); ?>
          <?php elseif ($col === 'image'): ?>
          <?php if (!empty($item[$col])): ?>
          <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($item[$col]); ?>" alt="Image" style="width:40px;height:30px;object-fit:cover;border-radius:4px;">
          <?php endif; ?>
        <?php else: ?>
          <?php echo escape($item[$col] ?? ''); ?>
        <?php endif; ?>
        </td>
        <?php endforeach; ?>
        <td class="actions">
          <?php if ($viewBase && !empty($item['slug'])): ?>
          <a href="<?php echo BASE_PATH . $viewBase . '/' . escape($item['slug']) . '/'; ?>" class="btn btn-sm btn-secondary" target="_blank" rel="noopener">View</a>
          <?php endif; ?>
          <a href="<?php echo BASE_PATH; ?>admin/content.php?type=<?php echo escape($type); ?>&action=edit&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
          <a href="<?php echo BASE_PATH; ?>admin/content.php?type=<?php echo escape($type); ?>&delete=1&id=<?php echo $item['id']; ?>&csrf=<?php echo csrfToken(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; else: ?>
      <tr><td colspan="10" style="text-align:center;padding:40px;color:#999;">No items found. Click "Add New" to get started.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php elseif ($action === 'add' || ($action === 'edit' && $item)): ?>

<div class="form-card">
  <h3><?php echo $action === 'add' ? 'Add New' : 'Edit'; ?> <?php echo ucfirst(str_replace('_', ' ', $type)); ?></h3>
  <form method="POST" action="" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
    <input type="hidden" name="action" value="<?php echo $action === 'add' ? 'add' : 'edit'; ?>">
    <div class="form-grid">
      <?php foreach ($fields as $field): ?>
      <div class="form-group<?php echo in_array($field, ['content', 'description', 'answer']) ? ' form-group-full' : ''; ?>">
        <label for="<?php echo escape($field); ?>"><?php echo ucfirst(str_replace('_', ' ', $field)); ?>
          <?php if (in_array($field, ['title', 'name', 'question', 'email'])): ?>*<?php endif; ?>
        </label>
        <?php if (in_array($field, ['content', 'description', 'answer', 'excerpt'])): ?>
        <textarea name="<?php echo escape($field); ?>" id="<?php echo escape($field); ?>" rows="<?php echo in_array($field, ['content', 'description']) ? '8' : (in_array($field, ['excerpt']) ? '3' : '5'); ?>" placeholder="Enter <?php echo escape(str_replace('_', ' ', $field)); ?>"><?php echo escape($item[$field] ?? ''); ?></textarea>
        <?php elseif ($field === 'status'): ?>
        <select name="status" id="status">
          <option value="published" <?php echo (($item['status'] ?? 'published') === 'published') ? 'selected' : ''; ?>>Published</option>
          <option value="draft" <?php echo (($item['status'] ?? '') === 'draft') ? 'selected' : ''; ?>>Draft</option>
        </select>
        <?php elseif ($field === 'image' && in_array($type, ['services', 'products', 'projects', 'blog'])): ?>
        <?php if (!empty($item['image'])): ?>
        <div style="margin-bottom:12px;"><img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($item['image']); ?>" style="max-width:100px;border-radius:4px;"></div>
        <?php endif; ?>
        <input type="file" name="image" id="image" accept="image/*">
        <?php elseif (in_array($field, ['sort_order'])): ?>
        <input type="number" name="sort_order" id="sort_order" value="<?php echo escape($item['sort_order'] ?? 0); ?>">
        <?php else: ?>
        <input type="text" name="<?php echo escape($field); ?>" id="<?php echo escape($field); ?>" value="<?php echo escape($item[$field] ?? ''); ?>">
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?php echo $action === 'add' ? 'Create' : 'Update'; ?></button>
      <a href="<?php echo BASE_PATH; ?>admin/content.php?type=<?php echo escape($type); ?>" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>

<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
