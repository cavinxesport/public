<?php
// templates/dashboard/progression.php
if ( ! defined('ABSPATH') ) exit;

$sub = isset($_GET['sub']) ? sanitize_key($_GET['sub']) : 'lessons';

function cavinx_prog_subtab(string $label, string $sub, string $current): string {
  $url = esc_url( add_query_arg(['tab'=>'progression','sub'=>$sub], get_permalink()) );
  $cls = 'cavinx-subtab' . ($sub === $current ? ' is-active' : '');
  return '<a class="'. esc_attr($cls) .'" href="'. $url .'">'. esc_html($label) .'</a>';
}
?>

<div class="cavinx-pagehead">
  <div class="cavinx-pagehead__kicker">LEARNING</div>
  <h1 class="cavinx-pagehead__title">Progression</h1>
  <div class="cavinx-pagehead__meta">Your courses & achievements in one place.</div>
</div>

<div class="cavinx-subtabs">
  <?php echo cavinx_prog_subtab('Lessons', 'lessons', $sub); ?>
  <?php echo cavinx_prog_subtab('Achievements', 'achievements', $sub); ?>
</div>

<div class="cavinx-card cavinx-subcontent">
  <?php
    if ($sub === 'achievements') {
      get_template_part('templates/dashboard/achievements');
    } else {
      get_template_part('templates/dashboard/lessons');
    }
  ?>
</div>