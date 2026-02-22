<?php
if ( ! defined('ABSPATH') ) exit;

$current_sub = isset($_GET['sub']) ? sanitize_key($_GET['sub']) : 'overview';

function cavinx_sub_link($label, $sub, $current_sub) {
    $url = esc_url( add_query_arg(['tab'=>'payments','sub'=>$sub]) );
    $class = 'cavinx-subtab' . ($sub === $current_sub ? ' is-active' : '');
    return '<a class="'.esc_attr($class).'" href="'.$url.'">'.esc_html($label).'</a>';
}
?>

<div class="cavinx-card">

  <div class="cavinx-card__header">
    <div class="cavinx-card__eyebrow">ACCOUNT</div>
    <h2>Payments</h2>
    <div class="cavinx-card__meta">
      Last connexion : <?php echo esc_html( wp_date('d/m/Y') ); ?>
    </div>
  </div>

  <div class="cavinx-subtabs">
    <?php echo cavinx_sub_link('Overview','overview',$current_sub); ?>
    <?php echo cavinx_sub_link('Invoices','invoices',$current_sub); ?>
    <?php echo cavinx_sub_link('Transactions','transactions',$current_sub); ?>
    <?php echo cavinx_sub_link('Payment Methods','methods',$current_sub); ?>
  </div>

  <div class="cavinx-subcontent">
    <?php
    switch($current_sub){

      case 'invoices':
        echo "<p>All invoices (subscriptions + shop purchases)</p>";
        break;

      case 'transactions':
        echo "<p>Payment history (success, failed, refunded)</p>";
        break;

      case 'methods':
        echo "<p>Manage your payment methods</p>";
        break;

      default:
        echo "<p>Financial overview</p>";
        break;
    }
    ?>
  </div>

</div>