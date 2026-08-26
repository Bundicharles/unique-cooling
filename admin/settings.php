<?php
require_once __DIR__ . '/auth.php';
requireAdmin();

$pageTitle = 'Settings';
include __DIR__ . '/header.php';

$success = '';
$error = '';

if ($_POST && isset($_POST['action']) && $_POST['action'] === 'update_settings') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'CSRF token verification failed';
    } else {
        foreach ($_POST['settings'] as $key => $value) {
            setSetting($key, $value);
        }

        // Handle logo image upload (manual upload from desktop)
        if (!empty($_FILES['logo_image']['tmp_name']) && $_FILES['logo_image']['error'] === UPLOAD_ERR_OK) {
            $uploaded = uploadImage($_FILES['logo_image'], 'content/');
            if ($uploaded) {
                $oldLogo = getSetting('logo_image', '');
                if (!empty($oldLogo) && file_exists(UPLOAD_DIR . $oldLogo)) {
                    @unlink(UPLOAD_DIR . $oldLogo);
                }
                setSetting('logo_image', $uploaded);
            } else {
                $error = 'Logo upload failed. Please use a valid image (jpg, png, gif, webp).';
            }
        }

        // Handle logo removal
        if (isset($_POST['remove_logo']) && $_POST['remove_logo'] == 1) {
            $oldLogo = getSetting('logo_image', '');
            if (!empty($oldLogo) && file_exists(UPLOAD_DIR . $oldLogo)) {
                @unlink(UPLOAD_DIR . $oldLogo);
            }
            setSetting('logo_image', '');
        }

        // Handle hero image uploads (per-slide)
        foreach (['hero_image_1', 'hero_image_2', 'hero_image_3'] as $field) {
            if (!empty($_FILES[$field]['tmp_name']) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
                $uploaded = uploadImage($_FILES[$field], 'content/');
                if ($uploaded) {
                    $oldImg = getSetting($field, '');
                    if (!empty($oldImg) && file_exists(UPLOAD_DIR . $oldImg)) {
                        @unlink(UPLOAD_DIR . $oldImg);
                    }
                    setSetting($field, $uploaded);
                }
            }
            if (isset($_POST['remove_' . $field]) && $_POST['remove_' . $field] == 1) {
                $oldImg = getSetting($field, '');
                if (!empty($oldImg) && file_exists(UPLOAD_DIR . $oldImg)) {
                    @unlink(UPLOAD_DIR . $oldImg);
                }
                setSetting($field, '');
            }
        }

        $success = 'Settings updated successfully!';
    }
}

$allSettings = [];
$rows = fetchAll("SELECT setting_key, setting_value FROM settings ORDER BY setting_key");
foreach ($rows as $row) $allSettings[$row['setting_key']] = $row['setting_value'];
?>

<div class="breadcrumb">Settings / Site Configuration</div>
<div class="page-header">
  <h1>Site Settings</h1>
</div>

<?php if ($success): ?><div class="alert alert-success"><?php echo escape($success); ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?php echo escape($error); ?></div><?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
  <input type="hidden" name="action" value="update_settings">
  
  <div class="form-card">
    <h3>General Information</h3>
    <div class="form-grid">
      <div class="form-group">
        <label>Site Title</label>
        <input type="text" name="settings[site_title]" value="<?php echo escape($allSettings['site_title'] ?? 'Unique Cooling Experts'); ?>">
      </div>
      <div class="form-group">
        <label>Site Tagline</label>
        <input type="text" name="settings[site_tagline]" value="<?php echo escape($allSettings['site_tagline'] ?? 'HVAC & Cold Room Solutions'); ?>">
      </div>
      <div class="form-group">
        <label>Address</label>
        <input type="text" name="settings[address]" value="<?php echo escape($allSettings['address'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Phone 1</label>
        <input type="text" name="settings[phone_1]" value="<?php echo escape($allSettings['phone_1'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Phone 2</label>
        <input type="text" name="settings[phone_2]" value="<?php echo escape($allSettings['phone_2'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="text" name="settings[email]" value="<?php echo escape($allSettings['email'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Hours</label>
        <input type="text" name="settings[hours]" value="<?php echo escape($allSettings['hours'] ?? ''); ?>">
      </div>
    </div>
  </div>

  <div class="form-card">
    <h3>Hero Section</h3>
    <div class="form-grid">
      <div class="form-group-full">
        <label>Hero Lede 1</label>
        <textarea name="settings[hero_lede_1]" rows="4"><?php echo escape($allSettings['hero_lede_1'] ?? ''); ?></textarea>
      </div>
      <div class="form-group-full">
        <label>Hero Lede 2</label>
        <textarea name="settings[hero_lede_2]" rows="4"><?php echo escape($allSettings['hero_lede_2'] ?? ''); ?></textarea>
      </div>
      <div class="form-group-full">
        <label>Hero Lede 3</label>
        <textarea name="settings[hero_lede_3]" rows="4"><?php echo escape($allSettings['hero_lede_3'] ?? ''); ?></textarea>
      </div>
      <?php foreach (['1', '2', '3'] as $i): ?>
      <div class="form-group">
        <label>Slide <?php echo $i; ?> Image</label>
        <?php if (!empty($allSettings['hero_image_' . $i])): ?>
        <div style="margin-bottom:12px;">
          <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($allSettings['hero_image_' . $i]); ?>" style="max-width:160px;border-radius:4px;">
          <label style="display:flex;align-items:center;gap:8px;margin-top:8px;font-size:13px;color:#6b7280;">
            <input type="checkbox" name="remove_hero_image_<?php echo $i; ?>" value="1"> Remove
          </label>
        </div>
        <?php else: ?>
        <div style="margin-bottom:12px;padding:24px;border:2px dashed #d1d5db;border-radius:8px;text-align:center;color:#9ca3af;font-size:13px;">
          Slide <?php echo $i; ?> — no image uploaded yet (SVG fallback used)
        </div>
        <?php endif; ?>
        <input type="file" name="hero_image_<?php echo $i; ?>" id="hero_image_<?php echo $i; ?>" accept="image/*">
        <small style="display:block;margin-top:6px;color:#9ca3af;font-size:12px;">Upload a custom hero image. Recommended: 1440×640px. Leave empty to keep the default SVG art.</small>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="form-card">
    <h3>Content</h3>
    <div class="form-grid">
      <div class="form-group-full">
        <label>Services Description</label>
        <textarea name="settings[services_desc]" rows="3"><?php echo escape($allSettings['services_desc'] ?? ''); ?></textarea>
      </div>
      <div class="form-group-full">
        <label>About Intro</label>
        <textarea name="settings[about_intro]" rows="3"><?php echo escape($allSettings['about_intro'] ?? ''); ?></textarea>
      </div>
      <div class="form-group-full">
        <label>Service CTA Text</label>
        <textarea name="settings[service_cta]" rows="3"><?php echo escape($allSettings['service_cta'] ?? ''); ?></textarea>
      </div>
      <div class="form-group">
        <label>Vision</label>
        <textarea name="settings[vision]" rows="3"><?php echo escape($allSettings['vision'] ?? ''); ?></textarea>
      </div>
      <div class="form-group">
        <label>Mission</label>
        <textarea name="settings[mission]" rows="3"><?php echo escape($allSettings['mission'] ?? ''); ?></textarea>
      </div>
      <div class="form-group-full">
        <label>Footer Description</label>
        <textarea name="settings[footer_description]" rows="3"><?php echo escape($allSettings['footer_description'] ?? ''); ?></textarea>
      </div>
    </div>
  </div>

  <div class="form-card">
    <h3>Social Media</h3>
    <div class="form-grid">
      <div class="form-group">
        <label>Facebook</label>
        <input type="text" name="settings[social_facebook]" value="<?php echo escape($allSettings['social_facebook'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>X / Twitter</label>
        <input type="text" name="settings[social_twitter]" value="<?php echo escape($allSettings['social_twitter'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>LinkedIn</label>
        <input type="text" name="settings[social_linkedin]" value="<?php echo escape($allSettings['social_linkedin'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>YouTube</label>
        <input type="text" name="settings[social_youtube]" value="<?php echo escape($allSettings['social_youtube'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Instagram</label>
        <input type="text" name="settings[social_instagram]" value="<?php echo escape($allSettings['social_instagram'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>TikTok</label>
        <input type="text" name="settings[social_tiktok]" value="<?php echo escape($allSettings['social_tiktok'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Pinterest</label>
        <input type="text" name="settings[social_pinterest]" value="<?php echo escape($allSettings['social_pinterest'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>WhatsApp</label>
        <input type="text" name="settings[social_whatsapp]" value="<?php echo escape($allSettings['social_whatsapp'] ?? ''); ?>">
      </div>
    </div>
  </div>

  <div class="form-card">
    <h3>Shop Page</h3>
    <div class="form-grid">
      <div class="form-group">
        <label>Shop Section Eyebrow</label>
        <input type="text" name="settings[shop_eyebrow]" value="<?php echo escape($allSettings['shop_eyebrow'] ?? 'Products & Brands'); ?>">
      </div>
      <div class="form-group">
        <label>Shop Title</label>
        <input type="text" name="settings[shop_title]" value="<?php echo escape($allSettings['shop_title'] ?? 'Shop'); ?>">
      </div>
      <div class="form-group-full">
        <label>Shop Description</label>
        <textarea name="settings[shop_description]" rows="3"><?php echo escape($allSettings['shop_description'] ?? ''); ?></textarea>
      </div>
      <div class="form-group">
        <label>Brands Section Eyebrow</label>
        <input type="text" name="settings[brands_eyebrow]" value="<?php echo escape($allSettings['brands_eyebrow'] ?? 'Authorized AC Brands'); ?>">
      </div>
      <div class="form-group">
        <label>Brands Title</label>
        <input type="text" name="settings[brands_title]" value="<?php echo escape($allSettings['brands_title'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label>Final CTA Eyebrow</label>
        <input type="input" name="settings[shop_cta_eyebrow]" value="<?php echo escape($allSettings['shop_cta_eyebrow'] ?? 'Need specific equipment?'); ?>">
      </div>
      <div class="form-group">
        <label>Final CTA Title</label>
        <input type="text" name="settings[shop_cta_title]" value="<?php echo escape($allSettings['shop_cta_title'] ?? ''); ?>">
      </div>
      <div class="form-group-full">
        <label>Final CTA Text</label>
        <textarea name="settings[shop_cta_text]" rows="3"><?php echo escape($allSettings['shop_cta_text'] ?? ''); ?></textarea>
      </div>
      <div class="form-group">
        <label>CTA Button Text</label>
        <input type="text" name="settings[shop_cta_button_text]" value="<?php echo escape($allSettings['shop_cta_button_text'] ?? 'Request a Quote'); ?>">
      </div>
      <div class="form-group">
        <label>Call Button Text</label>
        <input type="text" name="settings[shop_cta_call_text]" value="<?php echo escape($allSettings['shop_cta_call_text'] ?? 'Call'); ?>">
      </div>
    </div>
  </div>

  <div class="form-card">
    <h3>Logo</h3>
    <div class="form-grid">
      <div class="form-group">
        <label>Logo Image</label>
        <?php if (!empty($allSettings['logo_image'])): ?>
        <div style="margin-bottom:12px;">
          <img src="<?php echo BASE_PATH; ?>uploads/<?php echo escape($allSettings['logo_image']); ?>" style="max-width:160px;border-radius:4px;">
          <label style="display:flex;align-items:center;gap:8px;margin-top:8px;font-size:13px;color:#6b7280;">
            <input type="checkbox" name="remove_logo" value="1"> Remove logo
          </label>
        </div>
        <?php else: ?>
        <div style="margin-bottom:12px;padding:24px;border:2px dashed #d1d5db;border-radius:8px;text-align:center;color:#9ca3af;font-size:13px;">
          Logo placeholder — no logo uploaded yet
        </div>
        <?php endif; ?>
        <input type="file" name="logo_image" id="logo_image" accept="image/*">
        <small style="display:block;margin-top:6px;color:#9ca3af;font-size:12px;">Upload a logo image from your desktop. Recommended: 355×142px.</small>
      </div>
      <div class="form-group">
        <label>Site Title (shown as fallback / text logo)</label>
        <input type="text" name="settings[site_title]" value="<?php echo escape($allSettings['site_title'] ?? 'Unique Cooling Experts'); ?>">
      </div>
      <div class="form-group">
        <label>Site Tagline</label>
        <input type="text" name="settings[site_tagline]" value="<?php echo escape($allSettings['site_tagline'] ?? ''); ?>">
      </div>
    </div>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary">Save Settings</button>
    <a href="<?php echo BASE_PATH; ?>admin/index.php" class="btn btn-secondary">Cancel</a>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
