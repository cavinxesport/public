<?php
// templates/dashboard/discover.php
if ( ! defined('ABSPATH') ) exit;
?>

<div class="cavinx-pagehead">
  <div class="cavinx-pagehead__kicker">LEARNING</div>
  <h1 class="cavinx-pagehead__title">Discover</h1>
  <div class="cavinx-pagehead__meta">Recommendations & content for you.</div>
</div>

<div class="cavinx-card">
  <?php get_template_part('templates/dashboard/recommendations'); ?>
</div>