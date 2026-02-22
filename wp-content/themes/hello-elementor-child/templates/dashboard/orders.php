<?php
// templates/dashboard/orders.php
if ( ! defined('ABSPATH') ) exit;

$user_id = get_current_user_id();
if ( ! $user_id ) {
  echo '<div class="cavinx-card">Please log in.</div>';
  return;
}

if ( ! function_exists('wc_get_orders') ) {
  echo '<div class="cavinx-card">WooCommerce is not active.</div>';
  return;
}

$sub = isset($_GET['sub']) ? sanitize_key($_GET['sub']) : 'all';
$search = isset($_GET['q']) ? sanitize_text_field((string) $_GET['q']) : '';
$range = isset($_GET['range']) ? sanitize_key((string) $_GET['range']) : 'all';

$filters = [
  'all'        => ['label' => 'All',        'statuses' => []],
  'processing' => ['label' => 'Processing', 'statuses' => ['wc-processing']],
  'completed'  => ['label' => 'Completed',  'statuses' => ['wc-completed']],
  'on-hold'    => ['label' => 'On hold',    'statuses' => ['wc-on-hold']],
  'cancelled'  => ['label' => 'Cancelled',  'statuses' => ['wc-cancelled']],
  'refunded'   => ['label' => 'Refunded',   'statuses' => ['wc-refunded']],
];

if ( ! isset($filters[$sub]) ) $sub = 'all';
if ( ! in_array($range, ['all', '30d', '90d', '1y'], true) ) $range = 'all';

$paged    = isset($_GET['pg']) ? max(1, absint($_GET['pg'])) : 1;
$per_page = 8;

function cavinx_orders_subtab_url(string $sub): string {
  $params = ['tab' => 'orders', 'sub' => $sub];
  if (!empty($_GET['q'])) $params['q'] = sanitize_text_field((string) $_GET['q']);
  if (!empty($_GET['range'])) $params['range'] = sanitize_key((string) $_GET['range']);
  $url = add_query_arg($params, get_permalink());
  return esc_url($url);
}

function cavinx_orders_base_args(int $user_id): array {
  return [
    'customer_id' => $user_id,
    'orderby'     => 'date',
    'order'       => 'DESC',
  ];
}

function cavinx_orders_apply_range(array $args, string $range): array {
  $today = wp_date('Y-m-d');
  if ($range === '30d') {
    $args['date_created'] = wp_date('Y-m-d', strtotime('-30 days')) . '...' . $today;
  } elseif ($range === '90d') {
    $args['date_created'] = wp_date('Y-m-d', strtotime('-90 days')) . '...' . $today;
  } elseif ($range === '1y') {
    $args['date_created'] = wp_date('Y-m-d', strtotime('-1 year')) . '...' . $today;
  }
  return $args;
}

function cavinx_count_customer_orders(int $user_id, array $statuses = [], string $range = 'all'): int {
  $args = cavinx_orders_base_args($user_id);
  $args['limit'] = 1;
  $args['paged'] = 1;
  $args['paginate'] = true;
  $args['return'] = 'ids';
  if (!empty($statuses)) $args['status'] = $statuses;
  $args = cavinx_orders_apply_range($args, $range);

  $result = wc_get_orders($args);
  if (is_object($result) && isset($result->total)) return (int) $result->total;
  if (is_array($result)) return count($result);
  return 0;
}

$total_orders = cavinx_count_customer_orders($user_id, [], $range);
$processing_orders = cavinx_count_customer_orders($user_id, ['wc-processing', 'wc-on-hold'], $range);
$completed_orders = cavinx_count_customer_orders($user_id, ['wc-completed'], $range);
$total_spent = function_exists('wc_get_customer_total_spent') ? (float) wc_get_customer_total_spent($user_id) : 0.0;

$args = cavinx_orders_base_args($user_id);
$args['limit'] = $per_page;
$args['paged'] = $paged;
$args['paginate'] = true;
if (!empty($filters[$sub]['statuses'])) {
  $args['status'] = $filters[$sub]['statuses'];
}
$args = cavinx_orders_apply_range($args, $range);

if ($search !== '') {
  if (ctype_digit($search)) {
    $args['include'] = [absint($search)];
  } else {
    $args['search'] = '*' . $search . '*';
  }
}

$orders_result = wc_get_orders($args);
$orders = [];
$total_pages = 1;
$filtered_total = 0;
if (is_object($orders_result) && isset($orders_result->orders)) {
  $orders = is_array($orders_result->orders) ? $orders_result->orders : [];
  $total_pages = max(1, (int) ($orders_result->max_num_pages ?? 1));
  $filtered_total = (int) ($orders_result->total ?? count($orders));
} elseif (is_array($orders_result)) {
  $orders = $orders_result;
  $filtered_total = count($orders);
}

$export_params = [
  'tab' => 'orders',
  'sub' => $sub,
  'range' => $range,
  'cavinx_orders_export' => '1',
  '_wpnonce' => wp_create_nonce('cavinx_orders_export'),
];
if ($search !== '') {
  $export_params['q'] = $search;
}
$export_url = esc_url(add_query_arg($export_params, get_permalink()));

function cavinx_order_status_label($order): string {
  $status = $order->get_status();
  return wc_get_order_status_name('wc-' . $status);
}

function cavinx_order_view_url($order): string {
  $view = $order->get_view_order_url();
  if ( $view ) return esc_url($view);
  return esc_url( $order->get_checkout_order_received_url() );
}

?>

<div class="cavinx-pagehead">
  <div class="cavinx-pagehead__kicker">SHOP</div>
  <h1 class="cavinx-pagehead__title">Orders</h1>
  <div class="cavinx-pagehead__meta">Your purchase history and order details.</div>
</div>

<div class="cavinx-ordersStats">
  <article class="cavinx-ordersStat"><span>Total orders</span><strong><?php echo esc_html((string) $total_orders); ?></strong></article>
  <article class="cavinx-ordersStat"><span>In progress</span><strong><?php echo esc_html((string) $processing_orders); ?></strong></article>
  <article class="cavinx-ordersStat"><span>Completed</span><strong><?php echo esc_html((string) $completed_orders); ?></strong></article>
  <article class="cavinx-ordersStat"><span>Total spent</span><strong><?php echo wp_kses_post(function_exists('wc_price') ? wc_price($total_spent) : esc_html(number_format_i18n($total_spent, 2))); ?></strong></article>
</div>

<nav class="cavinx-tabs" aria-label="Orders filters">
  <?php foreach ($filters as $key => $cfg): ?>
    <?php $active = ($key === $sub) ? ' is-active' : ''; ?>
    <a class="cavinx-tabs__link<?php echo esc_attr($active); ?>" href="<?php echo cavinx_orders_subtab_url($key); ?>">
      <?php echo esc_html($cfg['label']); ?>
    </a>
  <?php endforeach; ?>
</nav>

<div class="cavinx-card">
  <div class="cavinx-ordersTopBar">
    <div class="cavinx-ordersTopBar__count"><?php echo esc_html((string) $filtered_total); ?> order(s) found</div>
    <div class="cavinx-ordersTopBar__actions">
      <a class="cavinx-btn cavinx-btn--ghost" href="<?php echo $export_url; ?>">Export CSV</a>
    </div>
  </div>

  <form class="cavinx-ordersFilters" method="get" action="<?php echo esc_url(get_permalink()); ?>">
    <input type="hidden" name="tab" value="orders">
    <input type="hidden" name="sub" value="<?php echo esc_attr($sub); ?>">

    <input class="cavinx-input cavinx-ordersFilters__search" type="search" name="q" value="<?php echo esc_attr($search); ?>" placeholder="Search by order id or keyword...">

    <select class="cavinx-input cavinx-ordersFilters__range" name="range">
      <option value="all" <?php selected($range, 'all'); ?>>All time</option>
      <option value="30d" <?php selected($range, '30d'); ?>>Last 30 days</option>
      <option value="90d" <?php selected($range, '90d'); ?>>Last 90 days</option>
      <option value="1y" <?php selected($range, '1y'); ?>>Last 12 months</option>
    </select>

    <button class="cavinx-btn cavinx-btn--ghost" type="submit">Apply</button>
  </form>

  <?php if (empty($orders)): ?>
    <div class="cavinx-empty">No orders found for this filter.</div>
  <?php else: ?>

    <div class="cavinx-orders">
      <div class="cavinx-orders__head">
        <div>Order</div>
        <div>Date</div>
        <div>Status</div>
        <div>Total</div>
        <div></div>
      </div>

      <?php foreach ($orders as $order): ?>
        <?php
          $order_id = $order->get_id();
          $date     = $order->get_date_created();
          $date_str = $date ? $date->date_i18n('d/m/Y') : '';
          $total    = $order->get_formatted_order_total();
          $status   = cavinx_order_status_label($order);
          $status_key = sanitize_html_class((string) $order->get_status());
          $invoice_url = method_exists($order, 'get_invoice_url') ? $order->get_invoice_url() : '';
          $can_reorder = $order->has_status(['completed', 'processing', 'on-hold']);
          $reorder_url = $can_reorder
            ? wp_nonce_url(add_query_arg('order_again', $order_id, wc_get_cart_url()), 'woocommerce-order_again')
            : '';
        ?>
        <div class="cavinx-orders__row">
          <div class="cavinx-orders__item"><span class="cavinx-orders__cellLabel">Order</span><strong>#<?php echo esc_html($order_id); ?></strong></div>
          <div class="cavinx-orders__item"><span class="cavinx-orders__cellLabel">Date</span><?php echo esc_html($date_str); ?></div>
          <div class="cavinx-orders__item"><span class="cavinx-orders__cellLabel">Status</span><span class="cavinx-orders__status is-<?php echo esc_attr($status_key); ?>"><?php echo esc_html($status); ?></span></div>
          <div class="cavinx-orders__item"><span class="cavinx-orders__cellLabel">Total</span><?php echo wp_kses_post($total); ?></div>
          <div class="cavinx-orders__actions">
            <a class="cavinx-action" href="<?php echo cavinx_order_view_url($order); ?>">View</a>
            <?php if (!empty($invoice_url)): ?>
              <a class="cavinx-action" href="<?php echo esc_url($invoice_url); ?>">Invoice</a>
            <?php endif; ?>
            <?php if ($can_reorder): ?>
              <a class="cavinx-action cavinx-action--primary" href="<?php echo esc_url($reorder_url); ?>">Re-order</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php
      $base_params = ['tab' => 'orders', 'sub' => $sub, 'range' => $range];
      if ($search !== '') $base_params['q'] = $search;
      $next_url = add_query_arg(array_merge($base_params, ['pg' => $paged + 1]), get_permalink());
      $prev_url = add_query_arg(array_merge($base_params, ['pg' => max(1, $paged - 1)]), get_permalink());
      $has_prev = $paged > 1;
      $has_next = $paged < $total_pages;
    ?>
    <div class="cavinx-orders__pager">
      <a class="cavinx-btn cavinx-btn--ghost<?php echo $has_prev ? '' : ' is-disabled'; ?>"
         href="<?php echo $has_prev ? esc_url($prev_url) : '#'; ?>"
         <?php echo $has_prev ? '' : 'aria-disabled="true" tabindex="-1"'; ?>>
        Prev
      </a>

      <div class="cavinx-orders__page">Page <?php echo esc_html($paged); ?> / <?php echo esc_html($total_pages); ?></div>

      <a class="cavinx-btn cavinx-btn--ghost<?php echo $has_next ? '' : ' is-disabled'; ?>"
         href="<?php echo $has_next ? esc_url($next_url) : '#'; ?>"
         <?php echo $has_next ? '' : 'aria-disabled="true" tabindex="-1"'; ?>>
        Next
      </a>
    </div>

  <?php endif; ?>
</div>
