<?php
// templates/dashboard/recommendations.php
if ( ! defined('ABSPATH') ) exit;

$user_id = get_current_user_id();
if ( ! $user_id ) {
  echo '<div class="cavinx-card">Please log in.</div>';
  return;
}

/* =========================
   Safe helpers
   ========================= */

function cavinx_has_woocommerce(): bool {
  return class_exists('WooCommerce');
}

function cavinx_has_memberpress(): bool {
  return class_exists('MeprUser');
}

function cavinx_mp_has_active_subscription(int $user_id): ?bool {
  if ( ! cavinx_has_memberpress() ) return null;

  try {
    $u = new MeprUser($user_id);

    if ( method_exists($u, 'active_product_subscriptions') ) {
      $subs = $u->active_product_subscriptions();
      return ! empty($subs);
    }

    return false;
  } catch (Throwable $e) {
    return false;
  }
}

function cavinx_wc_orders_count(int $user_id): ?int {
  if ( ! cavinx_has_woocommerce() ) return null;

  if ( function_exists('wc_get_orders') ) {
    $orders = wc_get_orders([
      'customer_id' => $user_id,
      'limit'       => -1,
      'return'      => 'ids',
      'status'      => array_keys( wc_get_order_statuses() ),
    ]);
    return is_array($orders) ? count($orders) : 0;
  }

  return 0;
}

function cavinx_wc_total_spent(int $user_id): ?float {
  if ( ! cavinx_has_woocommerce() ) return null;

  if ( function_exists('wc_get_customer_total_spent') ) {
    return (float) wc_get_customer_total_spent($user_id);
  }

  return 0.0;
}

function cavinx_lessons_completed(int $user_id): int {
  return (int) get_user_meta($user_id, 'cavinx_lessons_completed', true);
}

function cavinx_tournaments_joined(int $user_id): int {
  return (int) get_user_meta($user_id, 'cavinx_tournaments_joined', true);
}

/* =========================
   Live stats
   ========================= */

$has_sub     = cavinx_mp_has_active_subscription($user_id); // null if MP off
$orders_cnt  = cavinx_wc_orders_count($user_id);            // null if WC off
$total_spent = cavinx_wc_total_spent($user_id);             // null if WC off
$lessons     = cavinx_lessons_completed($user_id);
$tourn       = cavinx_tournaments_joined($user_id);

/* =========================
   Recommendations logic
   ========================= */

$cards = [];

/** 1) Membership / Learning upsell */
if ($has_sub === null) {
  $cards[] = [
    'kicker' => 'MEMBERSHIP',
    'title'  => 'Enable membership module',
    'text'   => 'MemberPress is not detected. Once enabled, you’ll get personalized learning + subscription recommendations here.',
    'cta'    => ['label' => 'Go to Subscriptions', 'tab' => 'subscriptions'],
  ];
} elseif ($has_sub === false) {
  $cards[] = [
    'kicker' => 'MEMBERSHIP',
    'title'  => 'Unlock member content',
    'text'   => 'You don’t have an active subscription yet. Subscribe to access learning content and member benefits.',
    'cta'    => ['label' => 'View Subscriptions', 'tab' => 'subscriptions'],
  ];
} else {
  $cards[] = [
    'kicker' => 'MEMBERSHIP',
    'title'  => 'You’re an active member ✅',
    'text'   => 'Next step: pick a lesson to progress and unlock achievements.',
    'cta'    => ['label' => 'Go to Lessons', 'tab' => 'lessons'],
  ];
}

/** 2) Learning progression */
if ($lessons < 1) {
  $cards[] = [
    'kicker' => 'LEARNING',
    'title'  => 'Start your first lesson',
    'text'   => 'Complete 1 lesson to unlock your first “Lesson Starter” achievement.',
    'cta'    => ['label' => 'Open Lessons', 'tab' => 'lessons'],
  ];
} elseif ($lessons < 10) {
  $cards[] = [
    'kicker' => 'LEARNING',
    'title'  => 'Keep going: 10 lessons milestone',
    'text'   => 'You’ve completed ' . $lessons . ' lesson(s). Reach 10 to unlock “Lesson Grinder”.',
    'cta'    => ['label' => 'Continue Lessons', 'tab' => 'lessons'],
  ];
} else {
  $cards[] = [
    'kicker' => 'LEARNING',
    'title'  => 'Learning streak mode',
    'text'   => 'Nice. You’re past 10 lessons. Want to add a weekly goal? (We can build it next.)',
    'cta'    => ['label' => 'See Achievements', 'tab' => 'achievements'],
  ];
}

/** 3) Shop / Orders */
if ($orders_cnt === null) {
  $cards[] = [
    'kicker' => 'SHOP',
    'title'  => 'Enable shop module',
    'text'   => 'WooCommerce is not detected. Once enabled, we can recommend items based on your order history.',
    'cta'    => ['label' => 'Go to Orders', 'tab' => 'orders'],
  ];
} elseif ($orders_cnt < 1) {
  $cards[] = [
    'kicker' => 'SHOP',
    'title'  => 'Support Cavinx in the shop',
    'text'   => 'No orders yet. Check the shop for items and supporter packs.',
    'cta'    => ['label' => 'View Orders', 'tab' => 'orders'],
  ];
} else {
  $spent_txt = ($total_spent === null) ? '' : ('Total spent: ' . number_format_i18n($total_spent, 2) . '€');
  $cards[] = [
    'kicker' => 'SHOP',
    'title'  => 'Thanks for your support 💜',
    'text'   => 'You have ' . $orders_cnt . ' order(s). ' . $spent_txt,
    'cta'    => ['label' => 'View Orders', 'tab' => 'orders'],
  ];
}

/** 4) Tournaments */
if ($tourn < 1) {
  $cards[] = [
    'kicker' => "COM'GAME",
    'title'  => 'Join your first tournament',
    'text'   => 'Participate in a tournament to unlock “Tournament Player”.',
    'cta'    => ['label' => 'Go to Tournaments', 'tab' => 'tournaments'],
  ];
} else {
  $cards[] = [
    'kicker' => "COM'GAME",
    'title'  => 'Tournament mode: ON',
    'text'   => 'You joined ' . $tourn . ' tournament(s). Next: we can show your results/history here.',
    'cta'    => ['label' => 'Open Tournaments', 'tab' => 'tournaments'],
  ];
}

/* Build URL to dashboard tabs */
function cavinx_tab_url(string $tab): string {
  return esc_url( add_query_arg('tab', $tab, get_permalink()) );
}
?>

<div class="cavinx-pagehead">
  <div class="cavinx-pagehead__kicker">LEARNING</div>
  <h1 class="cavinx-pagehead__title">Recommendations</h1>
  <div class="cavinx-pagehead__meta">Personalized suggestions based on your activity.</div>
</div>

<div class="cavinx-columns">
  <?php foreach ($cards as $c): ?>
    <div class="cavinx-card">
      <div class="cavinx-block__label"><?php echo esc_html($c['kicker']); ?></div>

      <div class="cavinx-block__value" style="font-size:16px;font-weight:800;margin-top:6px;">
        <?php echo esc_html($c['title']); ?>
      </div>

      <div class="cavinx-block__hint" style="margin-top:8px;">
        <?php echo esc_html($c['text']); ?>
      </div>

      <?php if (!empty($c['cta'])): ?>
        <div style="margin-top:14px;">
          <a class="cavinx-action" href="<?php echo cavinx_tab_url($c['cta']['tab']); ?>">
            <?php echo esc_html($c['cta']['label']); ?> →
          </a>
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>