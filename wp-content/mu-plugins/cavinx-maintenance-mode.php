<?php
/**
 * Plugin Name: Cavinx Maintenance Mode
 * Description: Forces a maintenance page for visitors while allowing admin access and secure external previews.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'CAVINX_MAINTENANCE_MODE' ) || true !== CAVINX_MAINTENANCE_MODE ) {
	return;
}

if ( ! function_exists( 'cavinx_mm_get_token' ) ) {
	function cavinx_mm_get_token() {
		if ( ! defined( 'CAVINX_MAINTENANCE_BYPASS_TOKEN' ) ) {
			return '';
		}

		return trim( (string) CAVINX_MAINTENANCE_BYPASS_TOKEN );
	}
}

if ( ! function_exists( 'cavinx_mm_has_preview_access' ) ) {
	function cavinx_mm_has_preview_access() {
		$token = cavinx_mm_get_token();

		if ( is_user_logged_in() && current_user_can( 'manage_options' ) ) {
			return true;
		}

		if ( '' !== $token && isset( $_COOKIE['cavinx_mm_access'] ) ) {
			$cookie_value = (string) wp_unslash( $_COOKIE['cavinx_mm_access'] );
			if ( hash_equals( $token, $cookie_value ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'cavinx_mm_maybe_set_preview_cookie' ) ) {
	function cavinx_mm_maybe_set_preview_cookie() {
		$token = cavinx_mm_get_token();

		if ( '' === $token || ! isset( $_GET['cavinx_preview'] ) ) {
			return;
		}

		$provided = trim( (string) wp_unslash( $_GET['cavinx_preview'] ) );
		if ( ! hash_equals( $token, $provided ) ) {
			return;
		}

		setcookie(
			'cavinx_mm_access',
			$token,
			time() + ( DAY_IN_SECONDS * 7 ),
			defined( 'COOKIEPATH' ) ? COOKIEPATH : '/',
			defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '',
			is_ssl(),
			true
		);

		$redirect_url = remove_query_arg( 'cavinx_preview' );
		wp_safe_redirect( $redirect_url );
		exit;
	}
}
add_action( 'init', 'cavinx_mm_maybe_set_preview_cookie', 1 );

if ( ! function_exists( 'cavinx_mm_is_backend_request' ) ) {
	function cavinx_mm_is_backend_request() {
		$pagenow = isset( $GLOBALS['pagenow'] ) ? (string) $GLOBALS['pagenow'] : '';

		if ( is_admin() ) {
			return true;
		}

		if ( in_array( $pagenow, array( 'wp-login.php', 'wp-cron.php', 'admin-ajax.php', 'xmlrpc.php' ), true ) ) {
			return true;
		}

		if ( defined( 'DOING_CRON' ) && DOING_CRON ) {
			return true;
		}

		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			return true;
		}

		return false;
	}
}

if ( ! function_exists( 'cavinx_mm_render_page' ) ) {
	function cavinx_mm_render_page() {
		$slider_alias = defined( 'CAVINX_MAINTENANCE_REVSLIDER_ALIAS' ) ? trim( (string) CAVINX_MAINTENANCE_REVSLIDER_ALIAS ) : '';
		if ( '' === $slider_alias ) {
			$slider_alias = 'home-slide-eng-14';
		}
		$slider_html = '';
		if ( shortcode_exists( 'rev_slider' ) && '' !== $slider_alias ) {
			$slider_html = do_shortcode( '[rev_slider alias="' . esc_attr( $slider_alias ) . '"]' );
		}

		status_header( 503 );
		nocache_headers();
		header( 'Retry-After: 3600' );
		header( 'X-Robots-Tag: noindex, nofollow', true );

		echo '<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
		echo '<title>Site en maintenance</title>';
		echo '<style>';
		echo 'html,body{margin:0;padding:0;min-height:100%;background:#020617;overflow-x:hidden}';
		echo '.cavinx-mm-root{min-height:100vh;background:#020617;position:relative;z-index:1}';
		echo '.cavinx-mm-slider,.cavinx-mm-slider rs-module-wrap,.cavinx-mm-slider rs-module{margin:0!important}';
		echo '.cavinx-mm-slider rs-module-wrap,.cavinx-mm-slider rs-module{position:relative;z-index:1!important}';
		echo '.cavinx-mm-fallback{min-height:100vh;display:grid;place-items:center;color:#e2e8f0;font:600 24px/1.3 -apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Arial,sans-serif}';
		echo '#brevo-conversations,#brevo-conversations-widget,.brevo-conversations,.brevo-conversations-widget,iframe[src*="brevo-conversations"]{z-index:2147483647 !important;position:fixed !important;right:14px !important;bottom:10px !important}';
		echo 'body > *:not(.cavinx-mm-root):not(script):not(style):not(#brevo-conversations):not(#brevo-conversations-widget):not(.brevo-conversations):not(.brevo-conversations-widget):not(iframe[src*="brevo-conversations"]){display:none !important}';
		echo '</style></head><body>';
		wp_head();
		echo '<main class="cavinx-mm-root">';
		if ( '' !== trim( wp_strip_all_tags( $slider_html ) ) ) {
			echo '<div class="cavinx-mm-slider">' . $slider_html . '</div>';
		} else {
			echo '<div class="cavinx-mm-fallback">Site en maintenance</div>';
		}
		echo '</main>';
		if ( defined( 'CAVINX_BREVO_CONVERSATIONS_ID' ) && '' !== trim( (string) CAVINX_BREVO_CONVERSATIONS_ID ) ) {
			$chat_id = esc_js( trim( (string) CAVINX_BREVO_CONVERSATIONS_ID ) );
			echo "<script>(function(d,w,c){w.BrevoConversationsID='{$chat_id}';w[c]=w[c]||function(){(w[c].q=w[c].q||[]).push(arguments)};var s=d.createElement('script');s.async=true;s.src='https://conversations-widget.brevo.com/brevo-conversations.js';(d.head||d.body).appendChild(s);})(document,window,'BrevoConversations');</script>";
		}

		wp_footer();
		echo '</body></html>';
		exit;
	}
}

if ( ! function_exists( 'cavinx_mm_enforce' ) ) {
	function cavinx_mm_enforce() {
		if ( cavinx_mm_is_backend_request() ) {
			return;
		}

		if ( cavinx_mm_has_preview_access() ) {
			return;
		}

		cavinx_mm_render_page();
	}
}
add_action( 'template_redirect', 'cavinx_mm_enforce', 0 );
