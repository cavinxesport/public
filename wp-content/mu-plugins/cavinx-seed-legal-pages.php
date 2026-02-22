<?php
/**
 * Plugin Name: Cavinx Seed Legal Pages
 * Description: Creates missing legal pages safely (idempotent) for footer links.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'cavinx_seed_legal_pages_list' ) ) {
	function cavinx_seed_legal_pages_list() {
		return array(
			array(
				'title'   => 'Impressum',
				'slug'    => 'impressum',
				'content' => '<h1>Impressum</h1><p>Cette page est en cours de finalisation.</p>',
			),
			array(
				'title'   => 'Rights',
				'slug'    => 'rights',
				'content' => '<h1>Rights</h1><p>Cette page est en cours de finalisation.</p>',
			),
			array(
				'title'   => 'Terms and Conditions',
				'slug'    => 'terms-and-conditions',
				'content' => '<h1>Terms and Conditions</h1><p>Cette page est en cours de finalisation.</p>',
			),
			array(
				'title'   => 'Mentions-Legales',
				'slug'    => 'mentions-legales',
				'content' => '<h1>Mentions Legales</h1><p>Cette page est en cours de finalisation.</p>',
			),
			array(
				'title'   => 'Cookie-Policy',
				'slug'    => 'cookie-policy',
				'content' => '<h1>Cookie Policy</h1><p>Cette page est en cours de finalisation.</p>',
			),
			array(
				'title'   => 'Politique de Cookies (Luxembourg)',
				'slug'    => 'politique-de-cookies-luxembourg',
				'content' => '<h1>Politique de Cookies (Luxembourg)</h1><p>Cette page est en cours de finalisation.</p>',
			),
			array(
				'title'   => "Accreditation & IP's",
				'slug'    => 'accreditation-ips',
				'content' => "<h1>Accreditation &amp; IP's</h1><p>Cette page est en cours de finalisation.</p>",
			),
			array(
				'title'   => 'Privacy Policy',
				'slug'    => 'privacy-policy',
				'content' => '<h1>Privacy Policy</h1><p>Cette page est en cours de finalisation.</p>',
			),
		);
	}
}

if ( ! function_exists( 'cavinx_seed_legal_pages_run' ) ) {
	function cavinx_seed_legal_pages_run( $force = false ) {
		$done = (bool) get_option( 'cavinx_seed_legal_pages_done', false );
		if ( $done && ! $force ) {
			return array();
		}

		$created = array();
		$pages   = cavinx_seed_legal_pages_list();

		foreach ( $pages as $page ) {
			$slug = sanitize_title( $page['slug'] );
			if ( '' === $slug ) {
				continue;
			}

			$existing = get_page_by_path( $slug, OBJECT, 'page' );
			if ( $existing instanceof WP_Post ) {
				continue;
			}

			$post_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => wp_strip_all_tags( (string) $page['title'] ),
					'post_name'    => $slug,
					'post_content' => (string) $page['content'],
				),
				true
			);

			if ( ! is_wp_error( $post_id ) && $post_id > 0 ) {
				$created[] = $slug;
			}
		}

		update_option( 'cavinx_seed_legal_pages_done', 1, false );
		return $created;
	}
}

add_action(
	'admin_init',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$force = isset( $_GET['cavinx_seed_legal_pages'] ) && '1' === (string) $_GET['cavinx_seed_legal_pages'];
		$created = cavinx_seed_legal_pages_run( $force );

		if ( ! empty( $created ) ) {
			set_transient( 'cavinx_seed_legal_pages_notice', implode( ', ', $created ), 60 );
		}
	},
	1
);

add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$slugs = (string) get_transient( 'cavinx_seed_legal_pages_notice' );
		if ( '' === $slugs ) {
			return;
		}

		delete_transient( 'cavinx_seed_legal_pages_notice' );
		echo '<div class="notice notice-success is-dismissible"><p>Pages creees: ' . esc_html( $slugs ) . '.</p></div>';
	}
);
