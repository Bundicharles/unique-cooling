<?php
require_once __DIR__ . '/auth.php';
requireAdmin();

$pageTitle = 'Gallery';
include __DIR__ . '/header.php';

$success = '';
$error = '';
$tab = $_GET['tab'] ?? 'images';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_POST) {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'CSRF token verification failed';
    } else {
        $postAction = $_POST['action'] ?? '';

        // ---- CATEGORY: add / edit ----
        if (strpos($postAction, 'category_') === 0) {
            $catName = trim($_POST['name'] ?? '');
            if ($catName === '') {
                $error = 'Category name is required';
            } else {
                $catSlug = $postAction === 'category_edit' ? $_POST['original_slug'] : slugify($catName);
                if ($postAction === 'category_edit' && $id > 0) {
                    update('gallery_categories', ['name' => $catName, 'slug' => $catSlug], ['id' => $id]);
                    $success = 'Category updated successfully!';
                } else {
                    $exists = fetchOne("SELECT id FROM gallery_categories WHERE slug = ?", [$catSlug]);
                    if ($exists) {
                        $error = 'A category with this slug already exists';
                    } else {
                        insert('gallery_categories', ['name' => $catName, 'slug' => $catSlug, 'sort_order' => (int)($_POST['sort_order'] ?? 0)]);
                        $success = 'Category added successfully!';
                    }
                }
                $tab = 'categories';
            }
        }

        // ---- IMAGE: add ----
        if ($postAction === 'image_add') {
            $title = trim($_POST['title'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $description = trim($_POST['description'] ?? '');
            if ($title === '' || $categoryId <= 0) {
                $error = 'Title and category are required';
            } elseif (empty($_FILES['image']['tmp_name']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $error = 'An image file is required';
            } else {
                $uploaded = uploadImage($_FILES['image'], 'gallery/');
                if ($uploaded) {
                    insert('gallery_images', [
                        'title' => $title,
                        'image' => $uploaded,
                        'category_id' => $categoryId,
                        'description' => $description,
                        'status' => $_POST['status'] ?? 'published',
                        'sort_order' => (int)($_POST['sort_order'] ?? 0),
                    ]);
                    $success = 'Image added successfully!';
                } else {
                    $error = 'Image upload failed. Please use a valid image (jpg, png, gif, webp).';
                }
            }
            $tab = 'images';
        }

        // ---- IMAGE: edit ----
        if ($postAction === 'image_edit' && $id > 0) {
            $title = trim($_POST['title'] ?? '');
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $description = trim($_POST['description'] ?? '');
            if ($title === '' || $categoryId <= 0) {
                $error = 'Title and category are required';
            } else {
                $data = [
                    'title' => $title,
                    'category_id' => $categoryId,
                    'description' => $description,
                    'status' => $_POST['status'] ?? 'published',
                    'sort_order' => (int)($_POST['sort_order'] ?? 0),
                ];
                if (!empty($_FILES['image']['tmp_name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $existing = fetchOne("SELECT image FROM gallery_images WHERE id = ?", [$id]);
                    $uploaded = uploadImage($_FILES['image'], 'gallery/');
                    if ($uploaded) {
                        if (!empty($existing['image']) && file_exists(UPLOAD_DIR . $existing['image'])) {
                            @unlink(UPLOAD_DIR . $existing['image']);
                        }
                        $data['image'] = $uploaded;
                    }
                }
                update('gallery_images', $data, ['id' => $id]);
                $success = 'Image updated successfully!';
            }
            $tab = 'images';
        }
    }
}

// ---- DELETE handlers (GET) ----
if (isset($_GET['delete_category']) && $_GET['delete_category'] == 1 && $id > 0) {
    if (verifyCsrf($_GET['csrf'] ?? '')) {
        delete('gallery_categories', ['id' => $id]);
        $success = 'Category deleted successfully!';
        $tab = 'categories';
    }
}

if (isset($_GET['delete']) && $_GET['delete'] == 1 && $id > 0) {
    if (verifyCsrf($_GET['csrf'] ?? '')) {
        $existing = fetchOne("SELECT image FROM gallery_images WHERE id = ?", [$id]);
        if (!empty($existing['image']) && file_exists(UPLOAD_DIR . $existing['image'])) {
            @unlink(UPLOAD_DIR . $existing['image']);
        }
        delete('gallery_images', ['id' => $id]);
        $success = 'Image deleted successfully!';
        $tab = 'images';
    }
}

$categories = fetchAll("SELECT * FROM gallery_categories ORDER BY sort_order ASC, name ASC");
$catById = [];
foreach ($categories as $c) $catById[$c['id']] = $c;

$image = null;
if ($action === 'edit' && $id > 0 && $tab === 'images') {
    $image = fetchOne("SELECT * FROM gallery_images WHERE id = ?", [$id]);
    if (!$image) {
        $action = 'list';
    }
}

$catOptions = '';
foreach ($categories as $c) {
    $catOptions .= '<option value="' . (int)$c['id'] . '">' . escape($c['name']) . '</option>';
}
?>

<div class="breadcrumb">Gallery / <?php echo $tab === 'categories' ? 'Categories' : 'Images'; ?> / <?php echo $action === 'edit' ? 'Edit' : 'All Items'; ?></div>

<div class="page-header">
  <h1>Gallery Management</h1>
  <div style="display:flex;gap:8px;">
    <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=categories" class="btn btn-sm <?php echo $tab === 'categories' ? 'btn-primary' : 'btn-secondary'; ?>">Categories</a>
    <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=images" class="btn btn-sm <?php echo $tab === 'images' ? 'btn-primary' : 'btn-secondary'; ?>">Images</a>
    <?php if ($tab === 'images' && $action !== 'edit'): ?>
      <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=images&action=add" class="btn btn-sm btn-primary">Add Image</a>
    <?php elseif ($tab === 'categories'): ?>
      <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=categories&action=add" class="btn btn-sm btn-primary">Add Category</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($success): ?><div class="alert alert-success"><?php echo escape($success); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?php echo escape($error); ?></div><?php endif; ?>

<?php if ($tab === 'categories' && $action === 'add'): ?>
<div class="form-card">
  <h3>Add Category</h3>
  <form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
    <input type="hidden" name="action" value="category_add">
    <div class="form-grid">
      <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" name="name" id="name" required>
      </div>
      <div class="form-group">
        <label for="sort_order">Sort Order</label>
        <input type="number" name="sort_order" id="sort_order" value="0">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Create Category</button>
      <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=categories" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
<?php elseif ($tab === 'categories' && $action === 'edit' && $id > 0): ?>
<?php
$cat = fetchOne("SELECT * FROM gallery_categories WHERE id = ?", [$id]);
if (!$cat) { header('Location: ' . BASE_PATH . 'admin/gallery.php?tab=categories'); exit; }
?>
<div class="form-card">
  <h3>Edit Category</h3>
  <form method="POST" action="">
    <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
    <input type="hidden" name="action" value="category_edit">
    <input type="hidden" name="original_slug" value="<?php echo escape($cat['slug']); ?>">
    <div class="form-grid">
      <div class="form-group">
        <label for="name">Name *</label>
        <input type="text" name="name" id="name" value="<?php echo escape($cat['name']); ?>" required>
      </div>
      <div class="form-group">
        <label for="sort_order">Sort Order</label>
        <input type="number" name="sort_order" id="sort_order" value="<?php echo escape($cat['sort_order'] ?? 0); ?>">
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Update Category</button>
      <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=categories" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
<?php endif; ?>

<?php if ($tab === 'images' && ($action === 'add' || ($action === 'edit' && $image))): ?>
<div class="form-card">
  <h3><?php echo $action === 'add' ? 'Add Image' : 'Edit Image'; ?></h3>
  <form method="POST" action="" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
    <input type="hidden" name="action" value="<?php echo $action === 'add' ? 'image_add' : 'image_edit'; ?>">
    <div class="form-grid">
      <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" name="title" id="title" value="<?php echo escape($image['title'] ?? ''); ?>" required>
      </div>
      <div class="form-group">
        <label for="category_id">Category *</label>
        <select name="category_id" id="category_id" required>
          <option value="">— Select category —</option>
          <?php foreach ($categories as $c): ?>
          <option value="<?php echo (int)$c['id']; ?>" <?php echo (($image['category_id'] ?? '') == $c['id']) ? 'selected' : ''; ?>><?php echo escape($c['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label for="status">Status</label>
        <select name="status" id="status">
          <option value="published" <?php echo (($image['status'] ?? 'published') === 'published') ? 'selected' : ''; ?>>Published</option>
          <option value="draft" <?php echo (($image['status'] ?? '') === 'draft') ? 'selected' : ''; ?>>Draft</option>
        </select>
      </div>
      <div class="form-group">
        <label for="sort_order">Sort Order</label>
        <input type="number" name="sort_order" id="sort_order" value="<?php echo escape($image['sort_order'] ?? 0); ?>">
      </div>
      <div class="form-group" style="grid-column:1/-1;">
        <label for="description">Description</label>
        <textarea name="description" id="description" rows="3" placeholder="Optional description"><?php echo escape($image['description'] ?? ''); ?></textarea>
      </div>
      <div class="form-group">
        <label for="image">Gallery Image (upload from desktop) *</label>
        <?php if (!empty($image['image'])): ?>
          <div style="margin-bottom:12px;">
            <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($image['image']); ?>" style="max-width:120px;border-radius:4px;">
          </div>
        <?php endif; ?>
        <input type="file" name="image" id="image" accept="image/*" <?php echo $action === 'add' ? 'required' : ''; ?>>
        <small style="display:block;margin-top:6px;color:#9ca3af;font-size:12px;">Images are uploaded from your computer (not URLs). Recommended: 800×600px or larger.</small>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?php echo $action === 'add' ? 'Create' : 'Update'; ?></button>
      <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=images" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
<?php if ($tab === 'categories'): ?>
<div class="table-container">
  <table class="data-table">
    <thead>
      <tr>
        <th>Name</th>
        <th>Slug</th>
        <th>Sort Order</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($categories) > 0): foreach ($categories as $c): ?>
      <tr>
        <td><?php echo escape($c['name']); ?></td>
        <td><?php echo escape($c['slug']); ?></td>
        <td><?php echo escape($c['sort_order'] ?? 0); ?></td>
        <td class="actions">
          <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=categories&action=edit&id=<?php echo (int)$c['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
          <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=categories&delete_category=1&id=<?php echo (int)$c['id']; ?>&csrf=<?php echo csrfToken(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category? Images in this category will be detached.')">Delete</a>
        </td>
      </tr>
      <?php endforeach; else: ?>
      <tr><td colspan="4" style="text-align:center;padding:40px;color:#999;">No categories found. Click "Add Category" to get started.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php else: ?>
<div class="table-container">
  <table class="data-table">
    <thead>
      <tr>
        <th>Image</th>
        <th>Title</th>
        <th>Category</th>
        <th>Status</th>
        <th>Sort</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $images = fetchAll("SELECT gi.* FROM gallery_images gi ORDER BY gi.sort_order ASC, gi.id DESC");
      if (count($images) > 0): foreach ($images as $img):
      ?>
      <tr>
        <td>
          <?php if (!empty($img['image'])): ?>
            <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($img['image']); ?>" alt="Gallery image" style="width:60px;height:45px;object-fit:cover;border-radius:4px;">
          <?php else: ?>
            <span style="color:#999;font-size:12px;">No image</span>
          <?php endif; ?>
        </td>
        <td><?php echo escape($img['title']); ?></td>
        <td><?php echo escape($catById[$img['category_id']]['name'] ?? 'Uncategorized'); ?></td>
        <td><span class="status-<?php echo escape($img['status']); ?>"><?php echo ucfirst(escape($img['status'])); ?></span></td>
        <td><?php echo escape($img['sort_order'] ?? 0); ?></td>
        <td class="actions">
          <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=images&action=edit&id=<?php echo (int)$img['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
          <a href="<?php echo BASE_PATH; ?>admin/gallery.php?tab=images&delete=1&id=<?php echo (int)$img['id']; ?>&csrf=<?php echo csrfToken(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this image? The file will be removed from disk.')">Delete</a>
        </td>
      </tr>
      <?php endforeach; else: ?>
      <tr><td colspan="6" style="text-align:center;padding:40px;color:#999;">No images found. Click "Add Image" to upload from desktop.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
