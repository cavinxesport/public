<?php
// templates/dashboard/achievements.php
if ( ! defined('ABSPATH') ) exit;

$user_id = get_current_user_id();
if ( ! $user_id ) {
  echo '<div class="cavinx-card">Please log in.</div>';
  return;
}

/* =========================
   Helpers (safe)
   ========================= */

function cavinx_has_woocommerce(): bool {
  return class_exists('WooCommerce');
}

function cavinx_has_memberpress(): bool {
  // MeprUser existe quand MemberPress est actif
  return class_exists('MeprUser');
}

function cavinx_wc_orders_count(int $user_id): ?int {
  if ( ! cavinx_has_woocommerce() ) return null;

  // Option A (WC function)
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

  // WC a une fonction built-in
  if ( function_exists('wc_get_customer_total_spent') ) {
    return (float) wc_get_customer_total_spent($user_id);
  }

  return 0.0;
}

function cavinx_mp_has_active_subscription(int $user_id): ?bool {
  if ( ! cavinx_has_memberpress() ) return null;

  // MemberPress: on reste “safe”. Selon versions, les méthodes diffèrent.
  // On fait un check basique: "a un abonnement actif" via MeprUser si dispo.
  try {
    $u = new MeprUser($user_id);

    // Méthodes possibles selon versions:
    if ( method_exists($u, 'active_product_subscriptions') ) {
      $subs = $u->active_product_subscriptions();
      return ! empty($subs);
    }

    // fallback: si on ne peut pas vérifier proprement
    return false;
  } catch (Throwable $e) {
    return false;
  }
}

/**
 * Learning placeholder (en attendant un vrai système)
 * -> Quand tu brancheras MemberPress Courses/LearnDash/etc, on remplacera par du vrai.
 */
function cavinx_lessons_completed(int $user_id): int {
  return (int) get_user_meta($user_id, 'cavinx_lessons_completed', true);
}

/**
 * Tournaments placeholder (quand tu auras une source: CPT "tournament", API, etc.)
 */
function cavinx_tournaments_joined(int $user_id): int {
  return (int) get_user_meta($user_id, 'cavinx_tournaments_joined', true);
}

/* =========================
   Live stats
   ========================= */

$orders_count   = cavinx_wc_orders_count($user_id);         // null si WC off
$total_spent    = cavinx_wc_total_spent($user_id);          // null si WC off
$has_active_sub = cavinx_mp_has_active_subscription($user_id); // null si MP off
$lessons_done   = cavinx_lessons_completed($user_id);
$tourn_done     = cavinx_tournaments_joined($user_id);

/* =========================
   Achievements rules
   ========================= */

$achievements = [

  // --- Account / Login ---
  [
    'id'    => 'first_login',
    'title' => 'First Login',
    'desc'  => 'Logged in at least once.',
    'rarity'=> 'Common',
    'status'=> true, // tu es là -> donc unlocked
    'meta'  => 'Unlocked automatically',
  ],

  // --- MemberPress ---
  [
    'id'    => 'member_active',
    'title' => 'Active Member',
    'desc'  => 'You have an active membership subscription.',
    'rarity'=> 'Uncommon',
    'status'=> ($has_active_sub === null) ? null : (bool) $has_active_sub,
    'meta'  => ($has_active_sub === null) ? 'MemberPress not detected' : ($has_active_sub ? 'Active subscription' : 'No active subscription'),
  ],

  // --- WooCommerce ---
  [
    'id'    => 'first_order',
    'title' => 'First Order',
    'desc'  => 'You placed at least 1 order in the shop.',
    'rarity'=> 'Common',
    'status'=> ($orders_count === null) ? null : ($orders_count >= 1),
    'meta'  => ($orders_count === null) ? 'WooCommerce not detected' : ($orders_count . ' order(s)'),
  ],
  [
    'id'    => 'shop_supporter',
    'title' => 'Shop Supporter',
    'desc'  => 'Total spent ≥ 50€.',
    'rarity'=> 'Rare',
    'status'=> ($total_spent === null) ? null : ($total_spent >= 50),
    'meta'  => ($total_spent === null) ? 'WooCommerce not detected' : (number_format_i18n($total_spent, 2) . '€ spent'),
  ],

  // --- Learning (temp via user_meta) ---
  [
    'id'    => 'lesson_starter',
    'title' => 'Lesson Starter',
    'desc'  => 'Completed at least 1 lesson.',
    'rarity'=> 'Common',
    'status'=> ($lessons_done >= 1),
    'meta'  => $lessons_done . ' lesson(s) completed',
  ],
  [
    'id'    => 'lesson_grinder',
    'title' => 'Lesson Grinder',
    'desc'  => 'Completed 10 lessons.',
    'rarity'=> 'Epic',
    'status'=> ($lessons_done >= 10),
    'meta'  => $lessons_done . ' / 10',
  ],

  // --- Tournaments (temp via user_meta) ---
  [
    'id'    => 'tournament_player',
    'title' => 'Tournament Player',
    'desc'  => 'Joined at least 1 tournament.',
    'rarity'=> 'Uncommon',
    'status'=> ($tourn_done >= 1),
    'meta'  => $tourn_done . ' tournament(s) joined',
  ],
];

function cavinx_status_label($status): string {
  if ($status === null) return 'Not available';
  return $status ? 'Unlocked' : 'Locked';
}
?>

<div class="cavinx-pagehead">
  <div class="cavinx-pagehead__kicker">LEARNING</div>
  <h1 class="cavinx-pagehead__title">Achievements</h1>
  <div class="cavinx-pagehead__meta">Auto-updated from your account activity.</div>
</div>

<div class="cavinx-columns">
  <?php foreach ($achievements as $a): 
    $status = $a['status']; // true / false / null
    $label  = cavinx_status_label($status);
  ?>
    <div class="cavinx-card">
      <div class="cavinx-block__label"><?php echo esc_html($a['rarity']); ?></div>

      <div class="cavinx-block__value" style="font-size:16px;font-weight:800;margin-top:6px;">
        <?php echo esc_html($a['title']); ?>
      </div>

      <div class="cavinx-block__hint" style="margin-top:8px;">
        <?php echo esc_html($a['desc']); ?>
      </div>

      <div class="cavinx-block cavinx-block--row" style="margin-top:14px;">
        <div>
          <div class="cavinx-block__label">Status</div>
          <div class="cavinx-block__value"><?php echo esc_html($label); ?></div>
        </div>

        <div style="text-align:right;">
          <div class="cavinx-block__label">Info</div>
          <div class="cavinx-block__value"><?php echo esc_html($a['meta']); ?></div>
        </div>
      </div>

      <?php if ($status === false): ?>
        <div class="cavinx-empty" style="margin-top:14px;">
          Keep going — this achievement is still locked.
        </div>
      <?php elseif ($status === null): ?>
        <div class="cavinx-empty" style="margin-top:14px;">
          This achievement will activate once the related module is enabled.
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>