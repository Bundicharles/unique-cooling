<?php
require_once __DIR__ . '/auth.php';
requireAdmin();

$pageTitle = 'Appearance';
include __DIR__ . '/header.php';

$success = '';
$error = '';

$themeFields = [
    'theme_primary'       => ['Primary Color', '#0C8599', 'Main brand color — links, accents, icons.'],
    'theme_primary_dark'  => ['Primary Dark', '#086573', 'Darker shade used on hover states.'],
    'theme_accent'        => ['Accent / Button Color', '#F2A93C', 'Primary call-to-action button background.'],
    'theme_accent_dark'   => ['Accent Dark', '#D98F1E', 'Darker accent used on hover.'],
    'theme_text'          => ['Text Color', '#0B1F2A', 'Default body text color.'],
    'theme_muted'         => ['Muted Text', '#5B6B74', 'Secondary / descriptive text.'],
    'theme_bg'            => ['Page Background', '#FFFFFF', 'Main site background.'],
    'theme_bg_alt'        => ['Alternate Background', '#F7F9FA', 'Subtle alternate section background.'],
    'theme_surface'       => ['Surface Tint', '#E6F7F9', 'Light tint used for chips and hovers.'],
    'theme_header_bg'     => ['Header Background', '#FFFFFF', 'Top navigation bar background.'],
    'theme_footer_bg'     => ['Footer Background', '#FFFFFF', 'Site footer background.'],
    'theme_footer_text'   => ['Footer Text', '#0B1F2A', 'Text color inside the footer.'],
    'theme_section_dark'  => ['Dark Section Background', '#0B1F2A', 'Background of dark feature bands.'],
    'theme_on_accent'     => ['Text on Accent Button', '#20150A', 'Text color on the accent button.'],
    'theme_on_teal'       => ['Text on Primary Button', '#FFFFFF', 'Text color on the primary button.'],
];

if ($_POST && isset($_POST['action']) && $_POST['action'] === 'update_theme') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'CSRF token verification failed';
    } else {
        foreach ($themeFields as $key => $meta) {
            if (isset($_POST['theme'][$key])) {
                $value = trim($_POST['theme'][$key]);
                if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $value)) {
                    setSetting($key, $value);
                } else {
                    $error = 'Invalid color value for ' . $meta[0] . '. Use a hex code like #0C8599.';
                }
            }
        }
        if (!$error) {
            $success = 'Appearance updated successfully! Changes apply immediately on the frontend.';
        }
    }
}

$current = [];
foreach ($themeFields as $key => $meta) {
    $current[$key] = getSetting($key, $meta[1]);
}
?>

<div class="breadcrumb">Settings / Appearance</div>
<div class="page-header">
  <h1>Theme & Appearance</h1>
  <p style="color:#6b7280;margin-top:6px;font-size:14px;">Control the colors and styling of the frontend. Changes are applied site-wide instantly.</p>
</div>

<?php if ($success): ?><div class="alert alert-success"><?php echo escape($success); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?php echo escape($error); ?></div><?php endif; ?>

<form method="POST" action="" id="themeForm">
  <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
  <input type="hidden" name="action" value="update_theme">

  <div class="form-card">
    <h3>Colors</h3>
    <p style="color:#9ca3af;font-size:12px;margin-bottom:16px;">Pick a color or type a hex value (e.g. #0C8599).</p>
    <div class="theme-grid">
      <?php foreach ($themeFields as $key => $meta): ?>
      <div class="form-group theme-field">
        <label><?php echo escape($meta[0]); ?></label>
        <div class="color-row">
          <input type="color" name="theme_picker[<?php echo $key; ?>]" value="<?php echo escape($current[$key]); ?>" class="color-picker">
          <input type="text" name="theme[<?php echo $key; ?>]" value="<?php echo escape($current[$key]); ?>" class="color-hex" maxlength="7" pattern="#[0-9a-fA-F]{3,6}">
        </div>
        <small style="display:block;margin-top:4px;color:#9ca3af;font-size:12px;"><?php echo escape($meta[2]); ?></small>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary">Save Appearance</button>
    <a href="<?php echo BASE_PATH; ?>admin/index.php" class="btn btn-secondary">Cancel</a>
  </div>
</form>

<script>
(function(){
  var form = document.getElementById('themeForm');
  if(!form) return;
  var rows = form.querySelectorAll('.color-row');
  rows.forEach(function(row){
    var picker = row.querySelector('.color-picker');
    var hex = row.querySelector('.color-hex');
    picker.addEventListener('input', function(){ hex.value = picker.value; });
    hex.addEventListener('input', function(){
      if(/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/.test(hex.value)){
        picker.value = hex.value;
      }
    });
  });
})();
</script>

<?php include __DIR__ . '/footer.php'; ?>
