<?php
// templates/dashboard/plans.php
if (!defined('ABSPATH')) exit;

$sub = isset($_GET['sub']) ? sanitize_key($_GET['sub']) : 'current';

function cavinx_subtab($label, $sub_key, $current_sub){
  $url = esc_url( add_query_arg(['tab' => 'subscriptions', 'sub' => $sub_key], get_permalink()) );
  $cls = 'cavinx-subtab' . ($sub_key === $current_sub ? ' is-active' : '');
  return '<a class="'.esc_attr($cls).'" href="'.$url.'">'.esc_html($label).'</a>';
}
?>

<div class="cavinx-panel">
  <div class="cavinx-panel__header">
    <div class="cavinx-kicker">ACCOUNT</div>
    <h2 class="cavinx-panel__title">Plans &amp; Invoices</h2>
    <div class="cavinx-panel__meta">Last connexion : <?php echo esc_html(wp_date('d/m/Y')); ?></div>
  </div>

  <div class="cavinx-subtabs">
    <?php echo cavinx_subtab('Current', 'current', $sub); ?>
    <?php echo cavinx_subtab('All Plans', 'all', $sub); ?>
    <?php echo cavinx_subtab('Invoices', 'invoices', $sub); ?>
    <?php echo cavinx_subtab('History', 'history', $sub); ?>
  </div>

  <div class="cavinx-panel__content">
    <?php if ($sub === 'current'): ?>
      CURRENT PLAN content...
    <?php elseif ($sub === 'all'): ?>
      ALL PLANS content...
    <?php elseif ($sub === 'invoices'): ?>
      INVOICES content...
    <?php else: ?>
      HISTORY content...
    <?php endif; ?>
  </div>
</div>