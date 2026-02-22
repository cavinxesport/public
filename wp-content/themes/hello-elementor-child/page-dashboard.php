<?php
/*
Template Name: Dashboard
*/

if ( ! is_user_logged_in() ) {
  wp_redirect( wp_login_url( get_permalink() ) );
  exit;
}

$tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'profile';

get_header(); ?>

<main class="cavinx-dashboard">
<div class="cavinx-dashboard__back">
  <a href="<?php echo esc_url(home_url('/')); ?>" class="cavinx-dashboard__backLink">
    ← Back
  </a>
</div>
  <div class="cavinx-dashboard__layout">

    <?php get_template_part('templates/dashboard/sidebar'); ?>

    <section class="cavinx-dashboard__content">
      <?php
      switch ($tab) {

        // =========================
        // COMPAT / REDIRECTS (legacy)
        // =========================
      
        case 'subscriptions':
        case 'plans':
          wp_safe_redirect( add_query_arg(
            ['tab' => 'billing', 'sub' => 'plans'],
            get_permalink()
          ));
          exit;
      
        case 'payments':
          wp_safe_redirect( add_query_arg(
            ['tab' => 'billing', 'sub' => 'invoices'],
            get_permalink()
          ));
          exit;
      
        // =========================
        // ACCOUNT
        // =========================
      
        case 'profile':
          get_template_part('templates/dashboard/profile');
          break;
      
        case 'billing':
          get_template_part('templates/dashboard/billing');
          break;
      
        case 'settings':
          get_template_part('templates/dashboard/settings');
          break;
      
        // =========================
        // SHOP
        // =========================
      
        case 'orders':
          get_template_part('templates/dashboard/orders');
          break;
      
        case 'saved':
            get_template_part('templates/dashboard/saved');
            break;
      
        // =========================
        // LEARNING
        // =========================
      

        // LEARNING (fusion)
        case 'progression':
          get_template_part('templates/dashboard/progression');
          break;
          
        case 'discover':
          get_template_part('templates/dashboard/discover');
          break;

        case 'lessons':
          get_template_part('templates/dashboard/lessons');
          break;
      
        case 'achievements':
          get_template_part('templates/dashboard/achievements');
          break;
      
        case 'recommendations':
          get_template_part('templates/dashboard/recommendations');
          break;
      
        // =========================
        // COM'GAME
        // =========================
      
        case 'tournaments':
          get_template_part('templates/dashboard/tournaments');
          break;
      
        default:
          get_template_part('templates/dashboard/profile');
          break;
      }
      ?>
    </section>

  </div>
</main>

<?php get_footer(); ?>
