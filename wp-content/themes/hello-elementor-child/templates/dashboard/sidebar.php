<?php
// templates/dashboard/sidebar.php
if ( ! defined('ABSPATH') ) exit;

$current_tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'profile';

$user_id   = get_current_user_id();
$user      = wp_get_current_user();
$name      = $user && $user->display_name ? $user->display_name : 'Member';
$email     = $user && $user->user_email ? $user->user_email : '';

$custom_avatar_id = (int) get_user_meta($user_id, 'cavinx_avatar_id', true);
$avatar = $custom_avatar_id ? wp_get_attachment_image_url($custom_avatar_id, 'medium') : '';
if (!$avatar) $avatar = get_avatar_url($user_id, ['size' => 96]);

$custom_banner_id = (int) get_user_meta($user_id, 'cavinx_banner_id', true);
$sidebar_banner = $custom_banner_id ? wp_get_attachment_image_url($custom_banner_id, 'large') : '';

function cavinx_dash_link(string $label, string $tab, string $current_tab): string {
  $url = esc_url( add_query_arg('tab', $tab, get_permalink()) );
  $cls = 'cavinx-dashboard__link' . ($tab === $current_tab ? ' is-active' : '');
  return '<a class="'. esc_attr($cls) .'" href="'. $url .'">'. esc_html($label) .'</a>';
}
?>

<aside class="cavinx-dashboard__sidebar">
  <div class="cavinx-dashboard__user">
    <img id="cavinxSidebarAvatarPreview" class="cavinx-dashboard__avatar" src="<?php echo esc_url($avatar); ?>" alt="">
    <div class="cavinx-dashboard__usertext">
  <div class="cavinx-dashboard__hello">Hello, <strong><?php echo esc_html($name); ?></strong></div>

  <div class="cavinx-dashboard__status">
    <span class="cavinx-dashboard__dot" aria-hidden="true"></span>
    <span>Connected • <?php echo esc_html( wp_date('H:i') ); ?></span>
  </div>
</div>

    <div class="cavinx-dashboard__sidebarBanner">
      <?php if ($sidebar_banner): ?>
        <img id="cavinxSidebarBannerPreview" class="cavinx-dashboard__sidebarBannerImg" src="<?php echo esc_url($sidebar_banner); ?>" alt="">
      <?php else: ?>
        <div id="cavinxSidebarBannerPlaceholder" class="cavinx-dashboard__sidebarBannerPlaceholder"></div>
      <?php endif; ?>
    </div>
  </div>

  <nav class="cavinx-dashboard__nav">

    <div class="cavinx-dashboard__group">ACCOUNT</div>
    <?php echo cavinx_dash_link('Profil', 'profile', $current_tab); ?>
    <?php echo cavinx_dash_link('Billing', 'billing', $current_tab); ?>
    <?php echo cavinx_dash_link('Settings', 'settings', $current_tab); ?>

    <div class="cavinx-dashboard__group">SHOP</div>
    <?php echo cavinx_dash_link('Orders', 'orders', $current_tab); ?>
    <?php echo cavinx_dash_link('Saved items', 'saved', $current_tab); ?>

    <div class="cavinx-dashboard__group">LEARNING</div>
    <?php echo cavinx_dash_link('Progression', 'progression', $current_tab); ?>
    <?php echo cavinx_dash_link('Discover', 'discover', $current_tab); ?>

    <div class="cavinx-dashboard__group cavinx-dashboard__group--spaced"></div>
    <a class="cavinx-dashboard__logout" href="<?php echo esc_url( wp_logout_url( home_url('/') ) ); ?>">× Log Out</a>

  </nav>
</aside>
