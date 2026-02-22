<?php
// templates/dashboard/profile.php
if ( ! defined('ABSPATH') ) exit;

$user_id = get_current_user_id();
$user    = wp_get_current_user();
$name    = ($user && $user->display_name) ? $user->display_name : 'Member';

// Meta keys
$bio_key = 'cavinx_bio';
$loc_key = 'cavinx_location';

// Values
$bio      = (string) get_user_meta($user_id, $bio_key, true);
$location = (string) get_user_meta($user_id, $loc_key, true);

// Fake completion
$completion = 70;

// Avatar
$custom_avatar_id = (int) get_user_meta($user_id, 'cavinx_avatar_id', true);
$avatar = $custom_avatar_id ? wp_get_attachment_image_url($custom_avatar_id, 'medium') : '';
if (!$avatar) $avatar = get_avatar_url($user_id, ['size' => 160]);

// Banner
$custom_banner_id = (int) get_user_meta($user_id, 'cavinx_banner_id', true);
$banner = $custom_banner_id ? wp_get_attachment_image_url($custom_banner_id, 'large') : '';
if (!$banner) $banner = '';

// Flash
$flash = '';

function cavinx_allow_avatar_mimes($mimes) {
  $mimes['webp'] = 'image/webp';
  return $mimes;
}

// =============================
// SAVE: BIO + AVATAR + BANNER
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cavinx_bio_nonce'])) {

  if (wp_verify_nonce($_POST['cavinx_bio_nonce'], 'cavinx_save_bio')) {

    // Load WP media handlers once
    if (!function_exists('media_handle_upload')) {
      require_once ABSPATH . 'wp-admin/includes/file.php';
      require_once ABSPATH . 'wp-admin/includes/media.php';
      require_once ABSPATH . 'wp-admin/includes/image.php';
    }

    // Save BIO
    $new_bio = isset($_POST['cavinx_bio']) ? wp_kses_post($_POST['cavinx_bio']) : '';
    update_user_meta($user_id, $bio_key, $new_bio);
    $bio = $new_bio;

    // Allow webp
    add_filter('upload_mimes', 'cavinx_allow_avatar_mimes');

    // AVATAR upload
    if (!empty($_FILES['cavinx_avatar']['name']) && !empty($_FILES['cavinx_avatar']['tmp_name'])) {

      $max_avatar = 3 * 1024 * 1024;
      if (!empty($_FILES['cavinx_avatar']['size']) && $_FILES['cavinx_avatar']['size'] > $max_avatar) {
        $flash = 'Saved ✔ (Avatar too large)';
      } else {
        $avatar_id = media_handle_upload('cavinx_avatar', 0);

        if (is_wp_error($avatar_id)) {
          $flash = 'Saved ✔ (Avatar upload failed)';
        } else {
          $old_id = (int) get_user_meta($user_id, 'cavinx_avatar_id', true);
          if ($old_id && $old_id !== (int)$avatar_id) wp_delete_attachment($old_id, true);

          update_user_meta($user_id, 'cavinx_avatar_id', (int)$avatar_id);

          $avatar = wp_get_attachment_image_url((int)$avatar_id, 'medium');
          if (!$avatar) $avatar = get_avatar_url($user_id, ['size' => 160]);

          $flash = 'Saved ✔';
        }
      }
    }

    // BANNER upload
    if (!empty($_FILES['cavinx_banner']['name']) && !empty($_FILES['cavinx_banner']['tmp_name'])) {

      $max_banner = 5 * 1024 * 1024;
      if (!empty($_FILES['cavinx_banner']['size']) && $_FILES['cavinx_banner']['size'] > $max_banner) {
        $flash = 'Saved ✔ (Banner too large)';
      } else {
        $banner_id = media_handle_upload('cavinx_banner', 0);

        if (is_wp_error($banner_id)) {
          $flash = 'Saved ✔ (Banner upload failed)';
        } else {
          $old_banner_id = (int) get_user_meta($user_id, 'cavinx_banner_id', true);
          if ($old_banner_id && $old_banner_id !== (int)$banner_id) wp_delete_attachment($old_banner_id, true);

          update_user_meta($user_id, 'cavinx_banner_id', (int)$banner_id);

          $banner = wp_get_attachment_image_url((int)$banner_id, 'large');
          if (!$banner) $banner = '';

          $flash = 'Saved ✔';
        }
      }
    }

    remove_filter('upload_mimes', 'cavinx_allow_avatar_mimes');

    if (!$flash) $flash = 'Saved ✔';
  }
}
?>

<?php if ($flash): ?>
  <div class="cavinx-card cavinx-card--success cavinx-toast" role="status" aria-live="polite"><?php echo esc_html($flash); ?></div>
<?php endif; ?>

<div class="cavinx-pagehead">
  <div class="cavinx-pagehead__kicker">ACCOUNT</div>
  <h1 class="cavinx-pagehead__title">Profile</h1>
  <div class="cavinx-pagehead__meta">Last connexion : <?php echo esc_html(wp_date('d/m/Y')); ?></div>
</div>

<div class="cavinx-profileSurface<?php echo $banner ? ' cavinx-profileSurface--hasBannerBg' : ''; ?>"
  <?php if ($banner): ?>
    style="--cavinx-profile-surface-bg: url('<?php echo esc_url($banner); ?>');"
  <?php endif; ?>>

<form method="post" class="cavinx-profile__form cavinx-bio" enctype="multipart/form-data">
  <?php wp_nonce_field('cavinx_save_bio', 'cavinx_bio_nonce'); ?>

  <div class="cavinx-profile__top">

    <div class="cavinx-profileHero cavinx-card">

      <!-- Banner -->
      <div class="cavinx-profileHero__banner">
        <?php if ($banner): ?>
          <img id="cavinxBannerPreview" class="cavinx-profileHero__bannerImg" src="<?php echo esc_url($banner); ?>" alt="">
        <?php else: ?>
          <div id="cavinxBannerPlaceholder" class="cavinx-profileHero__bannerPlaceholder"></div>
        <?php endif; ?>

        <div class="cavinx-profileHero__bannerOverlay"></div>

        <label class="cavinx-bannerEdit__btn cavinx-profileHero__bannerBtn">
          Change banner
          <input id="cavinxBannerInput" class="cavinx-bannerEdit__input" type="file" name="cavinx_banner" accept="image/png,image/jpeg,image/webp">
        </label>

        <div id="cavinxBannerHint" class="cavinx-bannerEdit__hint" style="display:none;">
          Preview loaded — click “Save” to apply.
        </div>
      </div>

      <!-- Avatar -->
      <div class="cavinx-profileHero__avatarWrap">
        <img id="cavinxAvatarPreview" class="cavinx-profileHero__avatar" src="<?php echo esc_url($avatar); ?>" alt="">
        <label class="cavinx-avatarEdit__btn cavinx-profileHero__avatarBtn">
          Change photo
          <input id="cavinxAvatarInput" class="cavinx-avatarEdit__input" type="file" name="cavinx_avatar" accept="image/png,image/jpeg,image/webp">
        </label>

        <div id="cavinxAvatarHint" class="cavinx-avatarEdit__hint" style="display:none;">
          Preview loaded — click “Save” to apply.
        </div>
      </div>

      <!-- Text -->
      <div class="cavinx-profileHero__meta">
        <div class="cavinx-profileHero__kicker">Profile</div>

        <div class="cavinx-profileHero__name"><?php echo esc_html($name); ?></div>

        <div class="cavinx-progress cavinx-profileHero__progress" role="progressbar"
             aria-valuenow="<?php echo esc_attr($completion); ?>"
             aria-valuemin="0" aria-valuemax="100">
          <div class="cavinx-progress__bar" style="width: <?php echo esc_attr($completion); ?>%;"></div>
          <div class="cavinx-progress__label"><?php echo esc_html($completion); ?>/100</div>
        </div>
      </div>

    </div>

  </div>

  <!-- Bio -->
  <div class="cavinx-card">
    <div class="cavinx-bio__head">
      <div class="cavinx-sectionTitle">Bio</div>
      <button class="cavinx-bio__edit" type="button" data-cavinx-bio-toggle>✎ Edit</button>
    </div>

    <div class="cavinx-bio__text" data-cavinx-bio-view>
      <?php if (trim($bio)) : ?>
        <?php echo wp_kses_post(wpautop($bio)); ?>
      <?php else : ?>
        <div class="cavinx-bio__empty">No bio yet. Click “Edit” to add one.</div>
      <?php endif; ?>
    </div>

    <div class="cavinx-bio__editWrap" data-cavinx-bio-edit style="display:none;">
      <textarea class="cavinx-textarea" name="cavinx_bio" rows="5" placeholder="Type a message..."><?php echo esc_textarea($bio); ?></textarea>

      <div class="cavinx-bio__actions">
        <button class="cavinx-btn cavinx-btn--ghost" type="button" data-cavinx-bio-cancel>Cancel</button>
        <button class="cavinx-btn" type="submit">Save</button>
      </div>
    </div>
  </div>

  <div class="cavinx-profileActions" data-cavinx-profile-actions style="display:none;">
    <button class="cavinx-btn cavinx-btn--ghost" type="button" data-cavinx-profile-discard>Discard</button>
    <button class="cavinx-btn is-disabled" type="submit" data-cavinx-profile-saveall disabled>Save all</button>
  </div>

</form>

</div>
