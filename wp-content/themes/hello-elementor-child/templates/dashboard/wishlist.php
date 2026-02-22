<?php
// templates/dashboard/wishlist.php
if ( ! defined('ABSPATH') ) exit;

$user_id = get_current_user_id();
if ( ! $user_id ) {
  echo '<div class="cavinx-card">Please log in.</div>';
  return;
}

// WooCommerce check
if ( ! function_exists('wc_get_product') ) {
  echo '<div class="cavinx-card">WooCommerce is not active.</div>';
  return;
}

$meta_key = 'cavinx_wishlist';
$list     = get_user_meta($user_id, $meta_key, true);
$product_ids = is_array($list) ? array_values(array_unique(array_map('absint', $list))) : [];

// --- Handle remove action ---
$action = isset($_GET['action']) ? sanitize_key($_GET['action']) : '';
$pid    = isset($_GET['pid']) ? absint($_GET['pid']) : 0;

if ($action === 'remove' && $pid) {
  $nonce = isset($_GET['_wpnonce']) ? sanitize_text_field($_GET['_wpnonce']) : '';
  if ( wp_verify_nonce($nonce, 'cavinx_wishlist_remove_' . $pid) ) {

    $product_ids = array_values(array_diff($product_ids, [$pid]));
    update_user_meta($user_id, $meta_key, $product_ids);

    // redirect clean (avoid re-trigger on refresh)
    wp_safe_redirect( add_query_arg(['tab' => 'wishlist'], get_permalink()) );
    exit;
  }
}

// Helper URLs
function cavinx_wishlist_remove_url(int $pid): string {
  $url = add_query_arg(
    ['tab' => 'wishlist', 'action' => 'remove', 'pid' => $pid],
    get_permalink()
  );
  return esc_url( wp_nonce_url($url, 'cavinx_wishlist_remove_' . $pid) );
}

?>

<div class="cavinx-pagehead">
  <div class="cavinx-pagehead__kicker">SHOP</div>
  <h1 class="cavinx-pagehead__title">Wishlist</h1>
  <div class="cavinx-pagehead__meta">Products you saved for later.</div>
</div>

<div class="cavinx-card">
  <?php if (empty($product_ids)): ?>
    <div class="cavinx-empty">
      Your wishlist is empty for now.
      <br><br>
      <a class="cavinx-action" href="<?php echo esc_url(home_url('/shop/')); ?>">Browse the shop</a>
    </div>
  <?php else: ?>

    <div class="cavinx-wishlist">
      <?php foreach ($product_ids as $pid): ?>
        <?php
          $product = wc_get_product($pid);
          if ( ! $product ) continue;

          $title = $product->get_name();
          $link  = get_permalink($pid);
          $price = $product->get_price_html();

          $img_id = $product->get_image_id();
          $img    = $img_id ? wp_get_attachment_image($img_id, 'thumbnail', false, ['class' => 'cavinx-wishlist__img']) : '';
        ?>
        <div class="cavinx-wishlist__item">
          <a class="cavinx-wishlist__thumb" href="<?php echo esc_url($link); ?>">
            <?php echo $img ? $img : '<div class="cavinx-wishlist__img cavinx-wishlist__img--empty"></div>'; ?>
          </a>

          <div class="cavinx-wishlist__info">
            <a class="cavinx-wishlist__title" href="<?php echo esc_url($link); ?>">
              <?php echo esc_html($title); ?>
            </a>
            <div class="cavinx-wishlist__price">
              <?php echo wp_kses_post($price ? $price : '—'); ?>
            </div>

            <div class="cavinx-wishlist__actions">
              <a class="cavinx-action" href="<?php echo esc_url($link); ?>">View</a>
              <?php if ($product->is_purchasable() && $product->is_in_stock()): ?>
                <a class="cavinx-action" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>">Add to cart</a>
              <?php endif; ?>
              <a class="cavinx-action" href="<?php echo cavinx_wishlist_remove_url($pid); ?>">Remove</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  <?php endif; ?>
</div>