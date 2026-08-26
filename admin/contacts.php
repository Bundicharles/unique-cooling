<?php
require_once __DIR__ . '/auth.php';
requireAdmin();

$pageTitle = 'Contact Messages';
include __DIR__ . '/header.php';

$success = '';
$error = '';
$viewContact = null;

if (isset($_GET['view']) && $_GET['view'] == 1 && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $viewContact = fetchOne("SELECT * FROM contacts WHERE id = ?", [$id]);
    if ($viewContact) {
        update('contacts', ['status' => 'read'], ['id' => $id]);
    }
}

if (isset($_GET['read']) && $_GET['read'] == 1 && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    update('contacts', ['status' => 'read'], ['id' => $id]);
    $success = 'Message marked as read';
}

if (isset($_GET['respond']) && $_GET['respond'] == 1 && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    update('contacts', ['status' => 'responded'], ['id' => $id]);
    $success = 'Message marked as responded';
}

if (isset($_GET['mark_responded']) && $_GET['mark_responded'] == 1 && isset($_GET['id'])) {
    if (verifyCsrf($_GET['csrf'] ?? '')) {
        $id = (int)$_GET['id'];
        update('contacts', ['status' => 'responded'], ['id' => $id]);
        $success = 'Message marked as responded';
    }
}

if (isset($_GET['delete']) && $_GET['delete'] == 1 && isset($_GET['id'])) {
    if (verifyCsrf($_GET['csrf'] ?? '')) {
        $id = (int)$_GET['id'];
        delete('contacts', ['id' => $id]);
        $success = 'Message deleted';
    }
}

$contacts = fetchAll("SELECT * FROM contacts ORDER BY status ASC, created_at DESC");
?>

<div class="breadcrumb">Contacts / Messages</div>
<div class="page-header">
  <h1>Contact Messages</h1>
</div>

<?php if ($success): ?><div class="alert alert-success"><?php echo escape($success); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?php echo escape($error); ?></div><?php endif; ?>

<div class="table-container">
  <?php if ($viewContact): ?>
  <div class="modal-overlay" id="viewModal">
    <div class="modal" style="max-width:620px;">
      <div class="modal-header">
        <h3>Message from <?php echo escape($viewContact['name']); ?></h3>
        <a href="<?php echo BASE_PATH; ?>admin/contacts.php" class="modal-close" aria-label="Close">&times;</a>
      </div>
      <div class="modal-body">
        <div class="modal-field"><span class="modal-label">Name</span><span class="modal-value"><?php echo escape($viewContact['name']); ?></span></div>
        <div class="modal-field"><span class="modal-label">Email</span><span class="modal-value"><?php echo escape($viewContact['email']); ?></span></div>
        <div class="modal-field"><span class="modal-label">Phone</span><span class="modal-value"><?php echo escape($viewContact['phone']); ?></span></div>
        <div class="modal-field"><span class="modal-label">Service</span><span class="modal-value"><?php echo escape($viewContact['service']); ?></span></div>
        <div class="modal-field"><span class="modal-label">Status</span><span class="modal-value"><span class="status-<?php echo escape($viewContact['status']); ?>"><?php echo ucfirst(escape($viewContact['status'])); ?></span></span></div>
        <div class="modal-field"><span class="modal-label">Date</span><span class="modal-value"><?php echo date('M d, Y h:ia', strtotime($viewContact['created_at'])); ?></span></div>
        <div class="modal-field full"><span class="modal-label">Message</span><span class="modal-value"><?php echo nl2br(escape($viewContact['message'])); ?></span></div>
      </div>
      <div class="modal-footer">
        <a href="<?php echo BASE_PATH; ?>admin/contacts.php?mark_responded=1&id=<?php echo $viewContact['id']; ?>&csrf=<?php echo csrfToken(); ?>" class="btn btn-sm btn-secondary" onclick="return confirm('Mark this message as responded?')">Mark Responded</a>
        <a href="<?php echo BASE_PATH; ?>admin/contacts.php" class="btn btn-sm btn-primary">Close</a>
      </div>
    </div>
  </div>
  <?php endif; ?>
  <table class="data-table">
    <thead>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Service</th>
        <th>Message</th>
        <th>Status</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($contacts) > 0): foreach ($contacts as $contact): ?>
      <tr>
        <td><?php echo escape($contact['name']); ?></td>
        <td><?php echo escape($contact['email']); ?></td>
        <td><?php echo escape($contact['phone']); ?></td>
        <td><?php echo escape($contact['service']); ?></td>
        <td><?php echo escape(mb_substr($contact['message'], 0, 100) . (mb_strlen($contact['message']) > 100 ? '...' : '')); ?></td>
        <td><span class="status-<?php echo escape($contact['status']); ?>"><?php echo ucfirst(escape($contact['status'])); ?></span></td>
        <td><?php echo date('M d, Y', strtotime($contact['created_at'])); ?></td>
         <td class="actions">
          <a href="<?php echo BASE_PATH; ?>admin/contacts.php?view=1&id=<?php echo $contact['id']; ?>" class="btn btn-sm btn-secondary">View</a>
          <a href="<?php echo BASE_PATH; ?>admin/contacts.php?read=1&id=<?php echo $contact['id']; ?>" class="btn btn-sm btn-secondary">Mark Read</a>
          <a href="<?php echo BASE_PATH; ?>admin/contacts.php?delete=1&id=<?php echo $contact['id']; ?>&csrf=<?php echo csrfToken(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this message?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; else: ?>
      <tr><td colspan="9" style="text-align:center;padding:40px;color:#999;">No messages found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/footer.php'; ?>
