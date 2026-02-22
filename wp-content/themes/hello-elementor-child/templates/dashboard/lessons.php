<?php
// templates/dashboard/lessons.php
if ( ! defined('ABSPATH') ) exit;

$user_id = get_current_user_id();
if ( ! $user_id ) {
  echo '<div class="cavinx-card">Please log in.</div>';
  return;
}

// --- Exemple de "cours" (placeholder)
// Plus tard tu pourras remplacer par: CPT "lesson", MemberPress Courses, LearnDash, etc.
$lessons = [
  [
    'title' => 'Welcome to Cavinx Academy',
    'level' => 'Beginner',
    'status' => 'In progress',
    'progress' => 35, // %
    'cta' => '#',
    'cta_label' => 'Continue',
  ],
  [
    'title' => 'Esport Basics: Roles & Meta',
    'level' => 'Intermediate',
    'status' => 'Not started',
    'progress' => 0,
    'cta' => '#',
    'cta_label' => 'Start',
  ],
  [
    'title' => 'Tournament Rules & Fair Play',
    'level' => 'All levels',
    'status' => 'Completed',
    'progress' => 100,
    'cta' => '#',
    'cta_label' => 'Review',
  ],
];

// Helper progress clamp
function cavinx_clamp_int($v, $min, $max){
  $v = (int) $v;
  if ($v < $min) return $min;
  if ($v > $max) return $max;
  return $v;
}
?>

<div class="cavinx-pagehead">
  <div class="cavinx-pagehead__kicker">LEARNING</div>
  <h1 class="cavinx-pagehead__title">Lessons</h1>
  <div class="cavinx-pagehead__meta">Your learning progress and quick access to your courses.</div>
</div>

<div class="cavinx-columns" style="grid-template-columns: repeat(3, minmax(0, 1fr));">

  <?php foreach ($lessons as $l): 
    $p = cavinx_clamp_int($l['progress'], 0, 100);
  ?>
    <div class="cavinx-card">
      <div class="cavinx-block__label"><?php echo esc_html($l['level']); ?></div>
      <div class="cavinx-block__value" style="font-size:16px;font-weight:700;margin-top:6px;">
        <?php echo esc_html($l['title']); ?>
      </div>

      <div class="cavinx-block__hint" style="margin-top:10px;">
        Status: <?php echo esc_html($l['status']); ?>
      </div>

      <div class="cavinx-progress" role="progressbar"
           aria-valuenow="<?php echo esc_attr($p); ?>"
           aria-valuemin="0" aria-valuemax="100"
           style="margin-top:12px;max-width:none;">
        <div class="cavinx-progress__bar" style="width: <?php echo esc_attr($p); ?>%;"></div>
        <div class="cavinx-progress__label"><?php echo esc_html($p); ?>%</div>
      </div>

      <div style="margin-top:14px;display:flex;justify-content:flex-end;">
        <a class="cavinx-action" href="<?php echo esc_url($l['cta']); ?>">
          <?php echo esc_html($l['cta_label']); ?>
        </a>
      </div>
    </div>
  <?php endforeach; ?>

</div>

<?php
// --- Optionnel : section MemberPress Courses (si tu l'utilises)
// Ça n'affiche rien si le shortcode n'existe pas.
if ( shortcode_exists('mpcs-my-courses') || shortcode_exists('memberpress_courses') ) : ?>
  <div class="cavinx-mt"></div>
  <div class="cavinx-sectionTitle">My courses</div>
  <div class="cavinx-card">
    <?php
      if ( shortcode_exists('mpcs-my-courses') ) {
        echo do_shortcode('[mpcs-my-courses]');
      } elseif ( shortcode_exists('memberpress_courses') ) {
        echo do_shortcode('[memberpress_courses]');
      }
    ?>
  </div>
<?php endif; ?>