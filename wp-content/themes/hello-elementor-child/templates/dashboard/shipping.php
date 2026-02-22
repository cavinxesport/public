<?php
// templates/dashboard/shipping.php
if ( ! defined('ABSPATH') ) exit;

$user_id = get_current_user_id();
if ( ! $user_id ) {
  echo '<div class="cavinx-card">Please log in.</div>';
  return;
}

// WooCommerce check (facultatif mais safe)
if ( ! function_exists('WC') ) {
  echo '<div class="cavinx-card">WooCommerce is not active.</div>';
  return;
}

// Helpers
function cavinx_get_um($user_id, $key, $default = '') {
  $v = get_user_meta($user_id, $key, true);
  return is_string($v) ? $v : $default;
}

$fields = [
  'shipping_first_name' => 'First name',
  'shipping_last_name'  => 'Last name',
  'shipping_company'    => 'Company (optional)',
  'shipping_address_1'  => 'Address line 1',
  'shipping_address_2'  => 'Address line 2 (optional)',
  'shipping_postcode'   => 'Postcode',
  'shipping_city'       => 'City',
  'shipping_state'      => 'State/Region (optional)',
  'shipping_country'    => 'Country (2-letter code, e.g. LU)',
  'shipping_phone'      => 'Phone (optional)', // pas standard partout, mais ok en meta
];

// Load current values
$values = [];
foreach ($fields as $key => $label) {
  $values[$key] = cavinx_get_um($user_id, $key, '');
}

$saved = false;

// Save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cavinx_shipping_nonce'])) {
  if ( wp_verify_nonce($_POST['cavinx_shipping_nonce'], 'cavinx_save_shipping') ) {

    foreach ($fields as $key => $label) {
      $new = isset($_POST[$key]) ? sanitize_text_field($_POST[$key]) : '';
      update_user_meta($user_id, $key, $new);
      $values[$key] = $new;
    }

    $saved = true;
  }
}
?>

<div class="cavinx-pagehead">
  <div class="cavinx-pagehead__kicker">SHOP</div>
  <h1 class="cavinx-pagehead__title">Shipping</h1>
  <div class="cavinx-pagehead__meta">Manage your delivery address (used for orders & checkout).</div>
</div>

<?php if ($saved): ?>
  <div class="cavinx-card cavinx-card--success" style="margin-bottom:16px;">Saved ✔</div>
<?php endif; ?>

<form method="post">
  <?php wp_nonce_field('cavinx_save_shipping', 'cavinx_shipping_nonce'); ?>

  <div class="cavinx-card">
    <div class="cavinx-sectionTitle">Delivery address</div>

    <div class="cavinx-columns" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
      <div class="cavinx-block">
        <div class="cavinx-block__label"><?php echo esc_html($fields['shipping_first_name']); ?></div>
        <input class="cavinx-input" name="shipping_first_name" value="<?php echo esc_attr($values['shipping_first_name']); ?>" placeholder="First name">
      </div>

      <div class="cavinx-block">
        <div class="cavinx-block__label"><?php echo esc_html($fields['shipping_last_name']); ?></div>
        <input class="cavinx-input" name="shipping_last_name" value="<?php echo esc_attr($values['shipping_last_name']); ?>" placeholder="Last name">
      </div>
    </div>

    <div class="cavinx-mt"></div>

    <div class="cavinx-block">
      <div class="cavinx-block__label"><?php echo esc_html($fields['shipping_company']); ?></div>
      <input class="cavinx-input" name="shipping_company" value="<?php echo esc_attr($values['shipping_company']); ?>" placeholder="Company (optional)">
    </div>

    <div class="cavinx-mt"></div>

    <div class="cavinx-block">
      <div class="cavinx-block__label"><?php echo esc_html($fields['shipping_address_1']); ?></div>
      <input class="cavinx-input" name="shipping_address_1" value="<?php echo esc_attr($values['shipping_address_1']); ?>" placeholder="Street and number">
    </div>

    <div class="cavinx-mt"></div>

    <div class="cavinx-block">
      <div class="cavinx-block__label"><?php echo esc_html($fields['shipping_address_2']); ?></div>
      <input class="cavinx-input" name="shipping_address_2" value="<?php echo esc_attr($values['shipping_address_2']); ?>" placeholder="Apartment, floor, etc. (optional)">
    </div>

    <div class="cavinx-mt"></div>

    <div class="cavinx-columns" style="grid-template-columns: repeat(3, minmax(0, 1fr));">
      <div class="cavinx-block">
        <div class="cavinx-block__label"><?php echo esc_html($fields['shipping_postcode']); ?></div>
        <input class="cavinx-input" name="shipping_postcode" value="<?php echo esc_attr($values['shipping_postcode']); ?>" placeholder="Postcode">
      </div>

      <div class="cavinx-block">
        <div class="cavinx-block__label"><?php echo esc_html($fields['shipping_city']); ?></div>
        <input class="cavinx-input" name="shipping_city" value="<?php echo esc_attr($values['shipping_city']); ?>" placeholder="City">
      </div>

      <div class="cavinx-block">
        <div class="cavinx-block__label"><?php echo esc_html($fields['shipping_state']); ?></div>
        <input class="cavinx-input" name="shipping_state" value="<?php echo esc_attr($values['shipping_state']); ?>" placeholder="State/Region (optional)">
      </div>
    </div>

    <div class="cavinx-mt"></div>

    <div class="cavinx-columns" style="grid-template-columns: repeat(2, minmax(0, 1fr));">
      <div class="cavinx-block">
        <div class="cavinx-block__label"><?php echo esc_html($fields['shipping_country']); ?></div>
        <input class="cavinx-input" name="shipping_country" value="<?php echo esc_attr($values['shipping_country']); ?>" placeholder="LU">
        <div class="cavinx-block__hint">Tip: Use 2-letter ISO code (LU, FR, BE...)</div>
      </div>

      <div class="cavinx-block">
        <div class="cavinx-block__label"><?php echo esc_html($fields['shipping_phone']); ?></div>
        <input class="cavinx-input" name="shipping_phone" value="<?php echo esc_attr($values['shipping_phone']); ?>" placeholder="+352 ...">
      </div>
    </div>

    <div class="cavinx-profile__formRow" style="margin-top:16px;">
      <div></div>
      <button class="cavinx-btn" type="submit">Save</button>
    </div>
  </div>
</form>
