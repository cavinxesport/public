<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( ! function_exists( 'chld_thm_cfg_locale_css' ) ):
	function chld_thm_cfg_locale_css( $uri ) {
		if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) ) {
			$uri = get_template_directory_uri() . '/rtl.css';
		}
		return $uri;
	}
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );

if ( ! function_exists( 'child_theme_configurator_css' ) ):
	function child_theme_configurator_css() {
		wp_enqueue_style(
			'chld_thm_cfg_child',
			trailingslashit( get_stylesheet_directory_uri() ) . 'style.css',
			array( 'hello-elementor-theme-style','jet-menu-hello','hello-elementor','hello-elementor-header-footer' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

add_action( 'wp_enqueue_scripts', function () {
	// Force le style enfant à être le dernier
	wp_dequeue_style( 'chld_thm_cfg_child' );
	wp_enqueue_style(
		'chld_thm_cfg_child',
		trailingslashit( get_stylesheet_directory_uri() ) . 'style.css',
		array(),
		filemtime( get_stylesheet_directory() . '/style.css' )
	);
}, 999 );

// Safety net: make sure child style.css is always present on front-end.
add_action( 'wp_enqueue_scripts', function () {
	$style_path = get_stylesheet_directory() . '/style.css';

	if ( ! file_exists( $style_path ) ) {
		return;
	}

	wp_enqueue_style(
		'cavinx-child-core-style',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'hello-elementor-theme-style', 'hello-elementor-header-footer' ),
		(string) filemtime( $style_path )
	);
}, 10000 );

// END ENQUEUE PARENT ACTION

/* ==============================
   GOOGLE TAG (GA4)
============================== */
if ( ! defined( 'CAVINX_GA4_ID' ) ) {
	define( 'CAVINX_GA4_ID', 'G-3VK70GSCB4' );
}

add_action( 'wp_head', function () {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}

	$ga4_id = trim( (string) CAVINX_GA4_ID );
	if ( '' === $ga4_id ) {
		return;
	}
	?>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga4_id ); ?>"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', '<?php echo esc_js( $ga4_id ); ?>');
	</script>
	<?php
}, 5 );


/* ==============================
   ENQUEUE JS DASHBOARD (CUSTOM)
   Page: /dashboard/
============================== */

add_action('wp_enqueue_scripts', function () {

	if ( is_page('dashboard') ) {
  
	  // CSS Dashboard
	  wp_enqueue_style(
		'cavinx-dashboard-style',
		get_stylesheet_directory_uri() . '/assets/css/dashboard.css',
		[],
		filemtime( get_stylesheet_directory() . '/assets/css/dashboard.css' )
	  );
  
	  // JS Dashboard
	  wp_enqueue_script(
		'cavinx-dashboard',
		get_stylesheet_directory_uri() . '/assets/js/cavinx-dashboard.js',
		[],
		filemtime( get_stylesheet_directory() . '/assets/js/cavinx-dashboard.js' ),
		true
	  );

	  wp_enqueue_script('stripe-js', 'https://js.stripe.com/v3/', [], null, true);

	  wp_localize_script('cavinx-dashboard', 'cavinxStripe', [
		'ajaxUrl'       => admin_url('admin-ajax.php'),
		'nonce'         => wp_create_nonce('cavinx_stripe_nonce'),
		'publishableKey'=> defined('CAVINX_STRIPE_PUBLISHABLE_KEY') ? CAVINX_STRIPE_PUBLISHABLE_KEY : '',
		'enabled'       => (defined('CAVINX_STRIPE_PUBLISHABLE_KEY') && defined('CAVINX_STRIPE_SECRET_KEY')) ? 1 : 0,
	  ]);
	}
  
  }, 20);
  
  
  /* ==============================
	 INIT (debug / tests)
  ============================== */
  
  add_action('init', function () {
	if ( ! is_user_logged_in() ) return;
  
	$uid = get_current_user_id();
  
	// Tests (décommente si besoin)
	// update_user_meta($uid, 'cavinx_lessons_completed', 3);
	// update_user_meta($uid, 'cavinx_tournaments_joined', 1);
  });

/* ==============================
   STRIPE (Dashboard Billing Methods)
============================== */

function cavinx_stripe_secret_key(): string {
	return defined('CAVINX_STRIPE_SECRET_KEY') ? (string) CAVINX_STRIPE_SECRET_KEY : '';
}

function cavinx_stripe_enabled(): bool {
	return cavinx_stripe_secret_key() !== '' && defined('CAVINX_STRIPE_PUBLISHABLE_KEY') && (string) CAVINX_STRIPE_PUBLISHABLE_KEY !== '';
}

function cavinx_stripe_request(string $method, string $endpoint, array $params = []) {
	$secret = cavinx_stripe_secret_key();
	if ($secret === '') {
		return new WP_Error('stripe_missing_key', 'Stripe key not configured');
	}

	$args = [
		'method'  => strtoupper($method),
		'timeout' => 20,
		'headers' => [
			'Authorization' => 'Bearer ' . $secret,
		],
	];

	if (!empty($params)) {
		$args['headers']['Content-Type'] = 'application/x-www-form-urlencoded';
		$args['body'] = http_build_query($params, '', '&');
	}

	$res = wp_remote_request('https://api.stripe.com/v1/' . ltrim($endpoint, '/'), $args);
	if (is_wp_error($res)) return $res;

	$code = (int) wp_remote_retrieve_response_code($res);
	$body = (string) wp_remote_retrieve_body($res);
	$json = json_decode($body, true);

	if ($code < 200 || $code >= 300) {
		$message = 'Stripe request failed';
		if (is_array($json) && isset($json['error']['message'])) {
			$message = (string) $json['error']['message'];
		}
		return new WP_Error('stripe_request_failed', $message, ['status' => $code, 'body' => $json]);
	}

	if (!is_array($json)) {
		return new WP_Error('stripe_invalid_response', 'Invalid Stripe response');
	}

	return $json;
}

function cavinx_stripe_get_or_create_customer_id(int $user_id) {
	$customer_id = (string) get_user_meta($user_id, 'cavinx_stripe_customer_id', true);
	if ($customer_id !== '') return $customer_id;

	$user = get_userdata($user_id);
	if (!$user) return new WP_Error('stripe_user_missing', 'User not found');

	$customer = cavinx_stripe_request('POST', 'customers', [
		'email' => (string) $user->user_email,
		'name'  => (string) ($user->display_name ?: $user->user_login),
		'metadata[wp_user_id]' => (string) $user_id,
	]);
	if (is_wp_error($customer)) return $customer;

	if (empty($customer['id'])) {
		return new WP_Error('stripe_customer_create_failed', 'Unable to create Stripe customer');
	}

	$customer_id = (string) $customer['id'];
	update_user_meta($user_id, 'cavinx_stripe_customer_id', $customer_id);
	return $customer_id;
}

function cavinx_stripe_get_saved_methods(int $user_id): array {
	$methods = get_user_meta($user_id, 'cavinx_stripe_payment_methods', true);
	return is_array($methods) ? array_values($methods) : [];
}

function cavinx_stripe_set_saved_methods(int $user_id, array $methods): void {
	update_user_meta($user_id, 'cavinx_stripe_payment_methods', array_values($methods));
}

add_action('wp_ajax_cavinx_stripe_create_setup_intent', function () {
	if (!is_user_logged_in()) wp_send_json_error(['message' => 'Unauthorized'], 401);
	if (!check_ajax_referer('cavinx_stripe_nonce', 'nonce', false)) wp_send_json_error(['message' => 'Invalid nonce'], 403);
	if (!cavinx_stripe_enabled()) wp_send_json_error(['message' => 'Stripe is not configured'], 500);

	$user_id = get_current_user_id();
	$customer_id = cavinx_stripe_get_or_create_customer_id($user_id);
	if (is_wp_error($customer_id)) wp_send_json_error(['message' => $customer_id->get_error_message()], 500);

	$intent = cavinx_stripe_request('POST', 'setup_intents', [
		'customer' => $customer_id,
		'usage' => 'off_session',
		'payment_method_types[0]' => 'card',
	]);
	if (is_wp_error($intent)) wp_send_json_error(['message' => $intent->get_error_message()], 500);

	wp_send_json_success([
		'client_secret' => (string) ($intent['client_secret'] ?? ''),
	]);
});

add_action('wp_ajax_cavinx_stripe_save_payment_method', function () {
	if (!is_user_logged_in()) wp_send_json_error(['message' => 'Unauthorized'], 401);
	if (!check_ajax_referer('cavinx_stripe_nonce', 'nonce', false)) wp_send_json_error(['message' => 'Invalid nonce'], 403);
	if (!cavinx_stripe_enabled()) wp_send_json_error(['message' => 'Stripe is not configured'], 500);

	$payment_method_id = isset($_POST['payment_method_id']) ? sanitize_text_field((string) $_POST['payment_method_id']) : '';
	if ($payment_method_id === '') wp_send_json_error(['message' => 'Missing payment method'], 400);

	$user_id = get_current_user_id();
	$customer_id = cavinx_stripe_get_or_create_customer_id($user_id);
	if (is_wp_error($customer_id)) wp_send_json_error(['message' => $customer_id->get_error_message()], 500);

	$attach = cavinx_stripe_request('POST', 'payment_methods/' . rawurlencode($payment_method_id) . '/attach', [
		'customer' => $customer_id,
	]);
	if (is_wp_error($attach)) wp_send_json_error(['message' => $attach->get_error_message()], 500);

	$set_default = cavinx_stripe_request('POST', 'customers/' . rawurlencode($customer_id), [
		'invoice_settings[default_payment_method]' => $payment_method_id,
	]);
	if (is_wp_error($set_default)) wp_send_json_error(['message' => $set_default->get_error_message()], 500);

	$pm = cavinx_stripe_request('GET', 'payment_methods/' . rawurlencode($payment_method_id));
	if (is_wp_error($pm)) wp_send_json_error(['message' => $pm->get_error_message()], 500);

	$card = is_array($pm['card'] ?? null) ? $pm['card'] : [];
	$method_summary = [
		'id'    => $payment_method_id,
		'brand' => (string) ($card['brand'] ?? ($pm['type'] ?? 'card')),
		'last4' => (string) ($card['last4'] ?? ''),
		'exp'   => isset($card['exp_month'], $card['exp_year']) ? sprintf('%02d/%s', (int) $card['exp_month'], substr((string) $card['exp_year'], -2)) : '',
	];

	$existing = get_user_meta($user_id, 'cavinx_stripe_payment_methods', true);
	if (!is_array($existing)) $existing = [];

	$existing = array_values(array_filter($existing, function ($m) use ($payment_method_id) {
		return is_array($m) && (($m['id'] ?? '') !== $payment_method_id);
	}));
	$existing[] = $method_summary;

	update_user_meta($user_id, 'cavinx_stripe_payment_methods', $existing);
	update_user_meta($user_id, 'cavinx_stripe_default_payment_method', $payment_method_id);

	wp_send_json_success([
		'method' => $method_summary,
	]);
});

add_action('wp_ajax_cavinx_stripe_set_default_payment_method', function () {
	if (!is_user_logged_in()) wp_send_json_error(['message' => 'Unauthorized'], 401);
	if (!check_ajax_referer('cavinx_stripe_nonce', 'nonce', false)) wp_send_json_error(['message' => 'Invalid nonce'], 403);
	if (!cavinx_stripe_enabled()) wp_send_json_error(['message' => 'Stripe is not configured'], 500);

	$payment_method_id = isset($_POST['payment_method_id']) ? sanitize_text_field((string) $_POST['payment_method_id']) : '';
	if ($payment_method_id === '') wp_send_json_error(['message' => 'Missing payment method'], 400);

	$user_id = get_current_user_id();
	$customer_id = cavinx_stripe_get_or_create_customer_id($user_id);
	if (is_wp_error($customer_id)) wp_send_json_error(['message' => $customer_id->get_error_message()], 500);

	$methods = cavinx_stripe_get_saved_methods($user_id);
	$known = false;
	foreach ($methods as $m) {
		if (is_array($m) && (string)($m['id'] ?? '') === $payment_method_id) {
			$known = true;
			break;
		}
	}
	if (!$known) wp_send_json_error(['message' => 'Payment method not found on this account'], 404);

	$set_default = cavinx_stripe_request('POST', 'customers/' . rawurlencode($customer_id), [
		'invoice_settings[default_payment_method]' => $payment_method_id,
	]);
	if (is_wp_error($set_default)) wp_send_json_error(['message' => $set_default->get_error_message()], 500);

	update_user_meta($user_id, 'cavinx_stripe_default_payment_method', $payment_method_id);
	wp_send_json_success(['payment_method_id' => $payment_method_id]);
});

add_action('wp_ajax_cavinx_stripe_remove_payment_method', function () {
	if (!is_user_logged_in()) wp_send_json_error(['message' => 'Unauthorized'], 401);
	if (!check_ajax_referer('cavinx_stripe_nonce', 'nonce', false)) wp_send_json_error(['message' => 'Invalid nonce'], 403);
	if (!cavinx_stripe_enabled()) wp_send_json_error(['message' => 'Stripe is not configured'], 500);

	$payment_method_id = isset($_POST['payment_method_id']) ? sanitize_text_field((string) $_POST['payment_method_id']) : '';
	if ($payment_method_id === '') wp_send_json_error(['message' => 'Missing payment method'], 400);

	$user_id = get_current_user_id();
	$customer_id = cavinx_stripe_get_or_create_customer_id($user_id);
	if (is_wp_error($customer_id)) wp_send_json_error(['message' => $customer_id->get_error_message()], 500);

	$detach = cavinx_stripe_request('POST', 'payment_methods/' . rawurlencode($payment_method_id) . '/detach');
	if (is_wp_error($detach)) wp_send_json_error(['message' => $detach->get_error_message()], 500);

	$methods = cavinx_stripe_get_saved_methods($user_id);
	$methods = array_values(array_filter($methods, function ($m) use ($payment_method_id) {
		return is_array($m) && (string)($m['id'] ?? '') !== $payment_method_id;
	}));
	cavinx_stripe_set_saved_methods($user_id, $methods);

	$default_id = (string) get_user_meta($user_id, 'cavinx_stripe_default_payment_method', true);
	if ($default_id === $payment_method_id) {
		$new_default = '';
		if (!empty($methods) && is_array($methods[0])) {
			$new_default = (string)($methods[0]['id'] ?? '');
		}
		update_user_meta($user_id, 'cavinx_stripe_default_payment_method', $new_default);

		$update_customer = cavinx_stripe_request('POST', 'customers/' . rawurlencode($customer_id), [
			'invoice_settings[default_payment_method]' => $new_default,
		]);
		if (is_wp_error($update_customer)) wp_send_json_error(['message' => $update_customer->get_error_message()], 500);
	}

	wp_send_json_success(['removed' => $payment_method_id]);
});

/* ==============================
   ORDERS CSV EXPORT (Dashboard)
============================== */
add_action('init', function () {
	if (is_admin() || wp_doing_ajax()) return;
	if (!is_user_logged_in()) return;
	if (!isset($_GET['tab'], $_GET['cavinx_orders_export'])) return;

	$tab = sanitize_key((string) $_GET['tab']);
	$export = sanitize_text_field((string) $_GET['cavinx_orders_export']);
	if ($tab !== 'orders' || $export !== '1') return;

	$nonce = isset($_GET['_wpnonce']) ? sanitize_text_field((string) $_GET['_wpnonce']) : '';
	if (!wp_verify_nonce($nonce, 'cavinx_orders_export')) {
		wp_die('Invalid export nonce.', 403);
	}

	if (!function_exists('wc_get_orders')) {
		wp_die('WooCommerce is not active.', 500);
	}

	$user_id = get_current_user_id();
	$sub = isset($_GET['sub']) ? sanitize_key((string) $_GET['sub']) : 'all';
	$search = isset($_GET['q']) ? sanitize_text_field((string) $_GET['q']) : '';
	$range = isset($_GET['range']) ? sanitize_key((string) $_GET['range']) : 'all';

	$filters = [
		'all'        => [],
		'processing' => ['wc-processing'],
		'completed'  => ['wc-completed'],
		'on-hold'    => ['wc-on-hold'],
		'cancelled'  => ['wc-cancelled'],
		'refunded'   => ['wc-refunded'],
	];
	if (!isset($filters[$sub])) $sub = 'all';
	if (!in_array($range, ['all', '30d', '90d', '1y'], true)) $range = 'all';

	$args = [
		'customer_id' => $user_id,
		'limit'       => -1,
		'orderby'     => 'date',
		'order'       => 'DESC',
	];
	if (!empty($filters[$sub])) {
		$args['status'] = $filters[$sub];
	}

	$today = wp_date('Y-m-d');
	if ($range === '30d') {
		$args['date_created'] = wp_date('Y-m-d', strtotime('-30 days')) . '...' . $today;
	} elseif ($range === '90d') {
		$args['date_created'] = wp_date('Y-m-d', strtotime('-90 days')) . '...' . $today;
	} elseif ($range === '1y') {
		$args['date_created'] = wp_date('Y-m-d', strtotime('-1 year')) . '...' . $today;
	}

	if ($search !== '') {
		if (ctype_digit($search)) {
			$args['include'] = [absint($search)];
		} else {
			$args['search'] = '*' . $search . '*';
		}
	}

	$orders = wc_get_orders($args);
	if (!is_array($orders)) $orders = [];

	nocache_headers();
	header('Content-Type: text/csv; charset=utf-8');
	header('Content-Disposition: attachment; filename=cavinx-orders-' . wp_date('Ymd-His') . '.csv');

	$out = fopen('php://output', 'w');
	if (!$out) {
		wp_die('Unable to create export stream.', 500);
	}

	fputcsv($out, ['Order ID', 'Date', 'Status', 'Total', 'Payment Method', 'Items']);

	foreach ($orders as $order) {
		if (!$order || !is_a($order, 'WC_Order')) continue;

		$date = $order->get_date_created();
		$date_str = $date ? $date->date_i18n('Y-m-d H:i:s') : '';
		$status = wc_get_order_status_name('wc-' . $order->get_status());
		$total = (string) $order->get_total();
		$currency = (string) $order->get_currency();
		$method = (string) $order->get_payment_method_title();
		$items = [];
		foreach ($order->get_items() as $item) {
			if (!is_a($item, 'WC_Order_Item_Product')) continue;
			$items[] = $item->get_name() . ' x' . (int) $item->get_quantity();
		}

		fputcsv($out, [
			(string) $order->get_id(),
			$date_str,
			$status,
			$total . ' ' . $currency,
			$method,
			implode(' | ', $items),
		]);
	}

	fclose($out);
	exit;
}, 1);

/* ==============================
   FOOTER LANGUAGE SWITCHER (WPML ENGINE + CUSTOM UI)
============================== */
function cavinx_get_wpml_languages() {
	if ( ! function_exists( 'icl_get_languages' ) ) {
		return array();
	}

	$languages = icl_get_languages( 'skip_missing=0&orderby=code' );
	if ( empty( $languages ) || ! is_array( $languages ) ) {
		return array();
	}

	return $languages;
}

add_action( 'wp_footer', function () {
	if ( is_admin() || wp_doing_ajax() || is_feed() || is_robots() ) {
		return;
	}

	// Avoid injecting fixed UI in Elementor editor/preview/safe mode.
	if ( isset( $_GET['action'] ) && 'elementor' === (string) $_GET['action'] ) {
		return;
	}
	if ( isset( $_GET['elementor-preview'] ) ) {
		return;
	}
	if ( isset( $_GET['elementor-mode'] ) && 'safe' === (string) $_GET['elementor-mode'] ) {
		return;
	}

	// On maintenance render, wp_footer is still fired by the MU plugin.
	// Prevent this custom switcher from being injected on the maintenance page.
	if ( defined( 'CAVINX_MAINTENANCE_MODE' ) && true === CAVINX_MAINTENANCE_MODE ) {
		if ( function_exists( 'cavinx_mm_has_preview_access' ) && ! cavinx_mm_has_preview_access() ) {
			return;
		}
	}

	$languages = cavinx_get_wpml_languages();
	?>
	<?php if ( count( $languages ) > 1 ) : ?>
	<div class="cavinx-footer-lang" id="cavinx-footer-lang">
		<label for="cavinx-lang-select">Langue</label>
		<select id="cavinx-lang-select" aria-label="Language switcher">
			<?php foreach ( $languages as $lang ) : ?>
				<option value="<?php echo esc_url( $lang['url'] ); ?>"<?php selected( ! empty( $lang['active'] ) ); ?>>
					<?php echo esc_html( $lang['native_name'] ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</div>
	<?php endif; ?>
	<script>
	(function () {
		var langSelect = document.getElementById('cavinx-lang-select');
		if (langSelect) {
			langSelect.addEventListener('change', function () {
				if (this.value) {
					window.location.href = this.value;
				}
			});
		}
	})();
	</script>
	<?php
}, 99 );

/* ==============================
   NATIVE MENU (SHORTCODE)
============================== */
add_action( 'after_setup_theme', function () {
	register_nav_menus(
		array(
			'cavinx_main_menu' => __( 'Cavinx Main Menu', 'hello-elementor-child' ),
			'cavinx_footer_menu' => __( 'Cavinx Footer Menu', 'hello-elementor-child' ),
		)
	);
} );

add_action( 'wp_enqueue_scripts', function () {
	$css_file = get_stylesheet_directory() . '/assets/css/cavinx-native-menu.css';
	$js_file  = get_stylesheet_directory() . '/assets/js/cavinx-native-menu.js';
	$account_css_file = get_stylesheet_directory() . '/assets/css/cavinx-account-menu.css';
	$account_js_file  = get_stylesheet_directory() . '/assets/js/cavinx-account-menu.js';
	$footer_css_file  = get_stylesheet_directory() . '/assets/css/cavinx-footer.css';
	$tabs_css_file    = get_stylesheet_directory() . '/assets/css/cavinx-content-tabs.css';
	$tabs_js_file     = get_stylesheet_directory() . '/assets/js/cavinx-content-tabs.js';
	$flip_css_file    = get_stylesheet_directory() . '/assets/css/cavinx-flip-card.css';
	$flip_js_file     = get_stylesheet_directory() . '/assets/js/cavinx-flip-card.js';
	$faq_css_file     = get_stylesheet_directory() . '/assets/css/cavinx-faq.css';
	$faq_js_file      = get_stylesheet_directory() . '/assets/js/cavinx-faq.js';
	$auth_css_file    = get_stylesheet_directory() . '/assets/css/cavinx-auth.css';
	$tournois_css_file = get_stylesheet_directory() . '/assets/css/cavinx-tournois.css';
	$sponsors_css_file = get_stylesheet_directory() . '/assets/css/cavinx-sponsors.css';
	$comgames_css_file = get_stylesheet_directory() . '/assets/css/cavinx-comgames.css';

	if ( file_exists( $css_file ) ) {
		wp_enqueue_style(
			'cavinx-native-menu',
			get_stylesheet_directory_uri() . '/assets/css/cavinx-native-menu.css',
			array(),
			filemtime( $css_file )
		);
	}

	if ( file_exists( $js_file ) ) {
		wp_enqueue_script(
			'cavinx-native-menu',
			get_stylesheet_directory_uri() . '/assets/js/cavinx-native-menu.js',
			array(),
			filemtime( $js_file ),
			true
		);
	}

	if ( file_exists( $account_css_file ) ) {
		wp_enqueue_style(
			'cavinx-account-menu',
			get_stylesheet_directory_uri() . '/assets/css/cavinx-account-menu.css',
			array(),
			filemtime( $account_css_file )
		);
	}

	if ( file_exists( $account_js_file ) ) {
		wp_enqueue_script(
			'cavinx-account-menu',
			get_stylesheet_directory_uri() . '/assets/js/cavinx-account-menu.js',
			array(),
			filemtime( $account_js_file ),
			true
		);
	}

	if ( file_exists( $footer_css_file ) ) {
		wp_enqueue_style(
			'cavinx-footer',
			get_stylesheet_directory_uri() . '/assets/css/cavinx-footer.css',
			array(),
			filemtime( $footer_css_file )
		);
	}

	if ( file_exists( $tabs_css_file ) ) {
		wp_enqueue_style(
			'cavinx-content-tabs',
			get_stylesheet_directory_uri() . '/assets/css/cavinx-content-tabs.css',
			array(),
			filemtime( $tabs_css_file )
		);
	}

	if ( file_exists( $tabs_js_file ) ) {
		wp_enqueue_script(
			'cavinx-content-tabs',
			get_stylesheet_directory_uri() . '/assets/js/cavinx-content-tabs.js',
			array(),
			filemtime( $tabs_js_file ),
			true
		);
	}

	if ( file_exists( $flip_css_file ) ) {
		wp_enqueue_style(
			'cavinx-flip-card',
			get_stylesheet_directory_uri() . '/assets/css/cavinx-flip-card.css',
			array(),
			filemtime( $flip_css_file )
		);
	}

	if ( file_exists( $flip_js_file ) ) {
		wp_enqueue_script(
			'cavinx-flip-card',
			get_stylesheet_directory_uri() . '/assets/js/cavinx-flip-card.js',
			array(),
			filemtime( $flip_js_file ),
			true
		);
	}

	if ( file_exists( $faq_css_file ) ) {
		wp_enqueue_style(
			'cavinx-faq',
			get_stylesheet_directory_uri() . '/assets/css/cavinx-faq.css',
			array(),
			filemtime( $faq_css_file )
		);
	}

	if ( file_exists( $faq_js_file ) ) {
		wp_enqueue_script(
			'cavinx-faq',
			get_stylesheet_directory_uri() . '/assets/js/cavinx-faq.js',
			array(),
			filemtime( $faq_js_file ),
			true
		);
	}

	if ( ! cavinx_auth_use_slider_mode() && file_exists( $auth_css_file ) ) {
		wp_enqueue_style(
			'cavinx-auth',
			get_stylesheet_directory_uri() . '/assets/css/cavinx-auth.css',
			array(),
			filemtime( $auth_css_file )
		);
	}

	if ( file_exists( $tournois_css_file ) ) {
		wp_enqueue_style(
			'cavinx-tournois',
			get_stylesheet_directory_uri() . '/assets/css/cavinx-tournois.css',
			array(),
			filemtime( $tournois_css_file )
		);
	}

	if ( file_exists( $sponsors_css_file ) ) {
		wp_enqueue_style(
			'cavinx-sponsors',
			get_stylesheet_directory_uri() . '/assets/css/cavinx-sponsors.css',
			array(),
			filemtime( $sponsors_css_file )
		);
	}

	if ( file_exists( $comgames_css_file ) ) {
		wp_enqueue_style(
			'cavinx-comgames',
			get_stylesheet_directory_uri() . '/assets/css/cavinx-comgames.css',
			array(),
			filemtime( $comgames_css_file )
		);
	}
}, 40 );

function cavinx_shortcode_native_menu( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'menu'       => '',
			'location'   => 'cavinx_main_menu',
			'class'      => '',
			'toggle'     => __( 'Menu', 'hello-elementor-child' ),
			'breakpoint' => '1024',
		),
		$atts,
		'cavinx_native_menu'
	);

	$wrapper_classes = 'cavinx-native-menu';
	if ( ! empty( $atts['class'] ) ) {
		$wrapper_classes .= ' ' . sanitize_html_class( $atts['class'] );
	}

	$menu_args = array(
		'container'      => false,
		'echo'           => false,
		'menu_class'     => 'cavinx-native-menu__list',
		'fallback_cb'    => false,
		'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
		'item_spacing'   => 'discard',
		'depth'          => 3,
	);

	if ( ! empty( $atts['menu'] ) ) {
		$menu_args['menu'] = sanitize_text_field( $atts['menu'] );
	} else {
		$menu_args['theme_location'] = sanitize_key( $atts['location'] );
	}

	$menu_html = wp_nav_menu( $menu_args );

	if ( empty( $menu_html ) ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			return '<div class="cavinx-native-menu cavinx-native-menu--empty">Assign a menu in Appearance > Menus, then use shortcode [cavinx_native_menu].</div>';
		}
		return '';
	}

	$panel_id = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'cavinx-native-menu-panel-' ) : 'cavinx-native-menu-panel-' . wp_rand( 100, 9999 );

	ob_start();
	?>
	<nav class="<?php echo esc_attr( $wrapper_classes ); ?>" aria-label="<?php echo esc_attr__( 'Main navigation', 'hello-elementor-child' ); ?>" data-breakpoint="<?php echo esc_attr( (string) absint( $atts['breakpoint'] ) ); ?>">
		<button class="cavinx-native-menu__toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
			<span class="bar"></span>
			<span class="bar"></span>
			<span class="bar"></span>
			<span class="screen-reader-text"><?php echo esc_html( $atts['toggle'] ); ?></span>
		</button>
		<div class="cavinx-native-menu__panel" id="<?php echo esc_attr( $panel_id ); ?>">
			<?php echo $menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</nav>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cavinx_native_menu', 'cavinx_shortcode_native_menu' );

function cavinx_account_menu_dashboard_url( array $query = array() ) {
	$url = home_url( '/dashboard/' );

	if ( ! empty( $query ) ) {
		$url = add_query_arg( $query, $url );
	}

	return $url;
}

function cavinx_auth_find_page_url( array $slugs, $fallback = '' ) {
	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( sanitize_title( (string) $slug ) );
		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}

	return '' !== $fallback ? home_url( $fallback ) : home_url( '/' );
}

function cavinx_auth_mode() {
	$mode = defined( 'CAVINX_AUTH_MODE' ) ? (string) CAVINX_AUTH_MODE : 'slider';
	$mode = strtolower( trim( $mode ) );
	return in_array( $mode, array( 'slider', 'custom' ), true ) ? $mode : 'slider';
}

function cavinx_auth_use_slider_mode() {
	return 'slider' === cavinx_auth_mode();
}

function cavinx_auth_signin_url() {
	if ( cavinx_auth_use_slider_mode() ) {
		return wp_login_url( cavinx_auth_redirect_target() );
	}

	return cavinx_auth_find_page_url( array( 'sign-in', 'signin', 'login', 'connexion' ), '/login/' );
}

function cavinx_auth_register_url() {
	return cavinx_auth_find_page_url( array( 'create-account', 'register', 'inscription' ), '/register/' );
}

function cavinx_auth_lostpassword_url() {
	return wp_lostpassword_url( cavinx_auth_signin_url() );
}

function cavinx_auth_redirect_target() {
	return cavinx_account_menu_dashboard_url( array( 'tab' => 'profile' ) );
}

function cavinx_auth_allow_native_wp_login() {
	if ( cavinx_auth_use_slider_mode() ) {
		return true;
	}

	if ( is_user_logged_in() && current_user_can( 'manage_options' ) ) {
		return true;
	}

	if ( isset( $_GET['cavinx_native_login'] ) && '1' === (string) $_GET['cavinx_native_login'] ) {
		return true;
	}

	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return true;
	}

	return false;
}

add_filter(
	'login_url',
	function ( $login_url, $redirect, $force_reauth ) {
		if ( cavinx_auth_use_slider_mode() ) {
			return $login_url;
		}

		if ( cavinx_auth_allow_native_wp_login() ) {
			return $login_url;
		}

		$custom_url = cavinx_auth_signin_url();
		$args       = array();

		if ( ! empty( $redirect ) ) {
			$args['redirect_to'] = $redirect;
		}

		if ( $force_reauth ) {
			$args['reauth'] = '1';
		}

		if ( ! empty( $args ) ) {
			$custom_url = add_query_arg( $args, $custom_url );
		}

		return $custom_url;
	},
	10,
	3
);

add_action(
	'login_init',
	function () {
		if ( cavinx_auth_use_slider_mode() ) {
			return;
		}

		if ( cavinx_auth_allow_native_wp_login() ) {
			return;
		}

		if ( 'POST' === $_SERVER['REQUEST_METHOD'] ) {
			return;
		}

		// Keep native flow for password recovery/reset and provider callbacks.
		$allowed_actions = array( 'lostpassword', 'retrievepassword', 'rp', 'resetpass', 'logout', 'postpass', 'checkemail', 'confirmaction' );
		$action          = isset( $_REQUEST['action'] ) ? sanitize_key( (string) wp_unslash( $_REQUEST['action'] ) ) : 'login';

		if ( in_array( $action, $allowed_actions, true ) ) {
			return;
		}

		if ( isset( $_GET['interim-login'] ) || isset( $_GET['loginSocial'] ) || isset( $_GET['nsl'] ) ) {
			return;
		}

		$target_args = array();

		if ( isset( $_GET['redirect_to'] ) ) {
			$target_args['redirect_to'] = wp_unslash( (string) $_GET['redirect_to'] );
		}

		if ( isset( $_GET['reauth'] ) ) {
			$target_args['reauth'] = '1';
		}

		$target = cavinx_auth_signin_url();
		if ( ! empty( $target_args ) ) {
			$target = add_query_arg( $target_args, $target );
		}

		wp_safe_redirect( $target );
		exit;
	},
	1
);

function cavinx_auth_error_message( $code ) {
	$messages = array(
		'invalid_nonce'      => __( 'Session expired. Please try again.', 'hello-elementor-child' ),
		'missing_fields'     => __( 'Please complete all required fields.', 'hello-elementor-child' ),
		'invalid_email'      => __( 'Please use a valid email address.', 'hello-elementor-child' ),
		'password_mismatch'  => __( 'Passwords do not match.', 'hello-elementor-child' ),
		'password_short'     => __( 'Password must be at least 8 characters.', 'hello-elementor-child' ),
		'user_exists'        => __( 'This username already exists.', 'hello-elementor-child' ),
		'email_exists'       => __( 'This email is already registered.', 'hello-elementor-child' ),
		'login_failed'       => __( 'Invalid username/email or password.', 'hello-elementor-child' ),
		'register_failed'    => __( 'Registration failed. Please try again.', 'hello-elementor-child' ),
	);

	return isset( $messages[ $code ] ) ? $messages[ $code ] : '';
}

add_action(
	'init',
	function () {
		if ( cavinx_auth_use_slider_mode() ) {
			return;
		}

		if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
			return;
		}

		if ( empty( $_POST['cavinx_auth_action'] ) ) {
			return;
		}

		$action = sanitize_key( (string) wp_unslash( $_POST['cavinx_auth_action'] ) );

		if ( 'signin' === $action ) {
			$signin_url = cavinx_auth_signin_url();

			if ( ! isset( $_POST['cavinx_auth_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cavinx_auth_nonce'] ) ), 'cavinx_auth_signin' ) ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'invalid_nonce', $signin_url ) );
				exit;
			}

			$login_input = isset( $_POST['log'] ) ? sanitize_text_field( (string) wp_unslash( $_POST['log'] ) ) : '';
			$password    = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : '';
			$remember    = ! empty( $_POST['rememberme'] );

			if ( '' === $login_input || '' === $password ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'missing_fields', $signin_url ) );
				exit;
			}

			if ( is_email( $login_input ) ) {
				$user = get_user_by( 'email', $login_input );
				if ( $user instanceof WP_User ) {
					$login_input = $user->user_login;
				}
			}

			$creds = array(
				'user_login'    => $login_input,
				'user_password' => $password,
				'remember'      => $remember,
			);

			$secure_cookie = is_ssl();
			$user_signon   = wp_signon( $creds, $secure_cookie );

			if ( is_wp_error( $user_signon ) ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'login_failed', $signin_url ) );
				exit;
			}

			wp_safe_redirect( cavinx_auth_redirect_target() );
			exit;
		}

		if ( 'register' === $action ) {
			$register_url = cavinx_auth_register_url();

			if ( ! isset( $_POST['cavinx_auth_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cavinx_auth_nonce'] ) ), 'cavinx_auth_register' ) ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'invalid_nonce', $register_url ) );
				exit;
			}

			$username = isset( $_POST['user_login'] ) ? sanitize_user( (string) wp_unslash( $_POST['user_login'] ), true ) : '';
			$email    = isset( $_POST['user_email'] ) ? sanitize_email( (string) wp_unslash( $_POST['user_email'] ) ) : '';
			$pass1    = isset( $_POST['pass1'] ) ? (string) wp_unslash( $_POST['pass1'] ) : '';
			$pass2    = isset( $_POST['pass2'] ) ? (string) wp_unslash( $_POST['pass2'] ) : '';

			if ( '' === $username || '' === $email || '' === $pass1 || '' === $pass2 ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'missing_fields', $register_url ) );
				exit;
			}

			if ( ! is_email( $email ) ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'invalid_email', $register_url ) );
				exit;
			}

			if ( strlen( $pass1 ) < 8 ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'password_short', $register_url ) );
				exit;
			}

			if ( $pass1 !== $pass2 ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'password_mismatch', $register_url ) );
				exit;
			}

			if ( username_exists( $username ) ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'user_exists', $register_url ) );
				exit;
			}

			if ( email_exists( $email ) ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'email_exists', $register_url ) );
				exit;
			}

			$user_id = wp_create_user( $username, $pass1, $email );
			if ( is_wp_error( $user_id ) ) {
				wp_safe_redirect( add_query_arg( 'auth_error', 'register_failed', $register_url ) );
				exit;
			}

			$user_signon = wp_signon(
				array(
					'user_login'    => $username,
					'user_password' => $pass1,
					'remember'      => true,
				),
				is_ssl()
			);

			if ( is_wp_error( $user_signon ) ) {
				wp_safe_redirect( add_query_arg( 'auth_ok', 'registered', cavinx_auth_signin_url() ) );
				exit;
			}

			wp_safe_redirect( cavinx_auth_redirect_target() );
			exit;
		}
	},
	9
);

add_filter(
	'login_redirect',
	function ( $redirect_to, $requested_redirect_to, $user ) {
		if ( $user instanceof WP_User && ! user_can( $user, 'manage_options' ) ) {
			return cavinx_auth_redirect_target();
		}

		return $redirect_to;
	},
	10,
	3
);

function cavinx_auth_social_buttons( $redirect_url ) {
	if ( ! shortcode_exists( 'nextend_social_login' ) ) {
		return '';
	}

	return do_shortcode(
		sprintf(
			'[nextend_social_login style="default" login="1" align="left" redirect="%s"]',
			esc_url( $redirect_url )
		)
	);
}

function cavinx_shortcode_signin_form( $atts = array() ) {
	if ( cavinx_auth_use_slider_mode() ) {
		return '';
	}

	$atts = shortcode_atts(
		array(
			'hero'     => '',
			'title'    => __( 'Sign In', 'hello-elementor-child' ),
			'subtitle' => __( 'Access your Cavinx account securely.', 'hello-elementor-child' ),
		),
		$atts,
		'cavinx_signin_form'
	);

	if ( is_user_logged_in() ) {
		return '<div class="cavinx-auth cavinx-auth--notice"><p>' . esc_html__( 'You are already signed in.', 'hello-elementor-child' ) . '</p><p><a class="cavinx-auth__linkbtn" href="' . esc_url( cavinx_auth_redirect_target() ) . '">' . esc_html__( 'Go to Dashboard', 'hello-elementor-child' ) . '</a></p></div>';
	}

	$error_code = isset( $_GET['auth_error'] ) ? sanitize_key( (string) wp_unslash( $_GET['auth_error'] ) ) : '';
	$ok_code    = isset( $_GET['auth_ok'] ) ? sanitize_key( (string) wp_unslash( $_GET['auth_ok'] ) ) : '';
	$error      = cavinx_auth_error_message( $error_code );
	$ok_message = 'registered' === $ok_code ? __( 'Account created. You can now sign in.', 'hello-elementor-child' ) : '';
	$action_url = esc_url( remove_query_arg( array( 'auth_error', 'auth_ok' ) ) );
	$hero       = esc_url_raw( (string) $atts['hero'] );
	$style_attr = '';
	if ( '' !== $hero ) {
		$style_attr = ' style="--cavinx-auth-hero:url(\'' . esc_url( $hero ) . '\');"';
	}

	ob_start();
	?>
	<div class="cavinx-auth-layout cavinx-auth-layout--signin"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="cavinx-auth-layout__visual" aria-hidden="true"></div>
		<div class="cavinx-auth cavinx-auth--signin">
			<div class="cavinx-auth__head">
				<h2><?php echo esc_html( (string) $atts['title'] ); ?></h2>
				<p><?php echo esc_html( (string) $atts['subtitle'] ); ?></p>
			</div>

			<?php if ( $error ) : ?><div class="cavinx-auth__alert cavinx-auth__alert--error"><?php echo esc_html( $error ); ?></div><?php endif; ?>
			<?php if ( $ok_message ) : ?><div class="cavinx-auth__alert cavinx-auth__alert--ok"><?php echo esc_html( $ok_message ); ?></div><?php endif; ?>

			<?php echo cavinx_auth_social_buttons( cavinx_auth_redirect_target() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			<form class="cavinx-auth__form" method="post" action="<?php echo $action_url; ?>">
				<input type="hidden" name="cavinx_auth_action" value="signin">
				<?php wp_nonce_field( 'cavinx_auth_signin', 'cavinx_auth_nonce' ); ?>
				<label><?php esc_html_e( 'Email or Username', 'hello-elementor-child' ); ?><input type="text" name="log" autocomplete="username" required></label>
				<label><?php esc_html_e( 'Password', 'hello-elementor-child' ); ?><input type="password" name="pwd" autocomplete="current-password" required></label>
				<label class="cavinx-auth__check"><input type="checkbox" name="rememberme" value="forever"> <?php esc_html_e( 'Remember me', 'hello-elementor-child' ); ?></label>
				<button type="submit"><?php esc_html_e( 'Sign In', 'hello-elementor-child' ); ?></button>
				<div class="cavinx-auth__links">
					<a href="<?php echo esc_url( cavinx_auth_lostpassword_url() ); ?>"><?php esc_html_e( 'Forgot password?', 'hello-elementor-child' ); ?></a>
					<a href="<?php echo esc_url( cavinx_auth_register_url() ); ?>"><?php esc_html_e( 'Create an account', 'hello-elementor-child' ); ?></a>
				</div>
			</form>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cavinx_signin_form', 'cavinx_shortcode_signin_form' );
add_shortcode( 'cavinx_auth_login', 'cavinx_shortcode_signin_form' );

function cavinx_shortcode_register_form( $atts = array() ) {
	if ( cavinx_auth_use_slider_mode() ) {
		return '';
	}

	$atts = shortcode_atts(
		array(
			'hero'     => '',
			'title'    => __( 'Create Account', 'hello-elementor-child' ),
			'subtitle' => __( 'Join Cavinx and manage your profile in one place.', 'hello-elementor-child' ),
		),
		$atts,
		'cavinx_register_form'
	);

	if ( is_user_logged_in() ) {
		return '<div class="cavinx-auth cavinx-auth--notice"><p>' . esc_html__( 'You are already signed in.', 'hello-elementor-child' ) . '</p><p><a class="cavinx-auth__linkbtn" href="' . esc_url( cavinx_auth_redirect_target() ) . '">' . esc_html__( 'Go to Dashboard', 'hello-elementor-child' ) . '</a></p></div>';
	}

	$error_code = isset( $_GET['auth_error'] ) ? sanitize_key( (string) wp_unslash( $_GET['auth_error'] ) ) : '';
	$error      = cavinx_auth_error_message( $error_code );
	$action_url = esc_url( remove_query_arg( array( 'auth_error', 'auth_ok' ) ) );
	$hero       = esc_url_raw( (string) $atts['hero'] );
	$style_attr = '';
	if ( '' !== $hero ) {
		$style_attr = ' style="--cavinx-auth-hero:url(\'' . esc_url( $hero ) . '\');"';
	}

	ob_start();
	?>
	<div class="cavinx-auth-layout cavinx-auth-layout--register"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="cavinx-auth-layout__visual" aria-hidden="true"></div>
		<div class="cavinx-auth cavinx-auth--register">
			<div class="cavinx-auth__head">
				<h2><?php echo esc_html( (string) $atts['title'] ); ?></h2>
				<p><?php echo esc_html( (string) $atts['subtitle'] ); ?></p>
			</div>

			<?php if ( $error ) : ?><div class="cavinx-auth__alert cavinx-auth__alert--error"><?php echo esc_html( $error ); ?></div><?php endif; ?>

			<?php echo cavinx_auth_social_buttons( cavinx_auth_redirect_target() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

			<form class="cavinx-auth__form" method="post" action="<?php echo $action_url; ?>">
				<input type="hidden" name="cavinx_auth_action" value="register">
				<?php wp_nonce_field( 'cavinx_auth_register', 'cavinx_auth_nonce' ); ?>
				<label><?php esc_html_e( 'Username', 'hello-elementor-child' ); ?><input type="text" name="user_login" autocomplete="username" required></label>
				<label><?php esc_html_e( 'Email', 'hello-elementor-child' ); ?><input type="email" name="user_email" autocomplete="email" required></label>
				<label><?php esc_html_e( 'Password', 'hello-elementor-child' ); ?><input type="password" name="pass1" autocomplete="new-password" minlength="8" required></label>
				<label><?php esc_html_e( 'Confirm password', 'hello-elementor-child' ); ?><input type="password" name="pass2" autocomplete="new-password" minlength="8" required></label>
				<button type="submit"><?php esc_html_e( 'Create Account', 'hello-elementor-child' ); ?></button>
				<div class="cavinx-auth__links">
					<a href="<?php echo esc_url( cavinx_auth_signin_url() ); ?>"><?php esc_html_e( 'Already have an account? Sign in', 'hello-elementor-child' ); ?></a>
				</div>
			</form>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cavinx_register_form', 'cavinx_shortcode_register_form' );
add_shortcode( 'cavinx_auth_register', 'cavinx_shortcode_register_form' );

function cavinx_account_menu_avatar_url( $user_id ) {
	$custom_avatar_id = (int) get_user_meta( (int) $user_id, 'cavinx_avatar_id', true );
	$avatar           = $custom_avatar_id ? wp_get_attachment_image_url( $custom_avatar_id, 'thumbnail' ) : '';

	if ( ! $avatar ) {
		$avatar = get_avatar_url(
			$user_id,
			array(
				'size' => 64,
			)
		);
	}

	return $avatar;
}

function cavinx_account_menu_render_pill( $url, $label, $icon, $pill_class = '' ) {
	$icon_markup = '';
	$icon_value  = trim( (string) $icon );
	$pill_class  = trim( (string) $pill_class );
	$pill_attr   = 'cavinx-account-menu__pill';
	$is_external = cavinx_is_external_url( $url );

	if ( '' !== $pill_class ) {
		$pill_attr .= ' ' . sanitize_html_class( $pill_class );
	}
	if ( $is_external ) {
		$pill_attr .= ' cavinx-link-external';
	}

	if ( '' !== $icon_value ) {
		if ( false !== strpos( $icon_value, '/' ) || false !== strpos( $icon_value, '.' ) ) {
			$icon_markup = '<img class="cavinx-account-menu__icon" src="' . esc_url( $icon_value ) . '" alt="" aria-hidden="true">';
		} else {
			$icon_markup = '<span aria-hidden="true">' . esc_html( $icon_value ) . '</span>';
		}
	}

	ob_start();
	?>
	<a
		class="<?php echo esc_attr( $pill_attr ); ?>"
		href="<?php echo esc_url( $url ); ?>"
		<?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	>
		<?php echo $icon_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span><?php echo esc_html( $label ); ?></span>
	</a>
	<?php
	return ob_get_clean();
}

function cavinx_account_menu_render_user( $faq_url ) {
	$faq_url      = esc_url_raw( $faq_url );
	$is_logged_in = is_user_logged_in();
	$user_id      = get_current_user_id();
	$user         = $is_logged_in ? wp_get_current_user() : null;
	$user_name    = $is_logged_in && $user instanceof WP_User ? $user->display_name : '';
	$avatar_url   = $is_logged_in ? cavinx_account_menu_avatar_url( $user_id ) : get_avatar_url( 0, array( 'size' => 64 ) );
	$panel_id     = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'cavinx-account-panel-' ) : 'cavinx-account-panel-' . wp_rand( 100, 9999 );

	$is_logged_in = is_user_logged_in();
	$account_items = array();
	if ( $is_logged_in ) {
		$account_items[] = array( 'label' => __( 'Dashboard', 'hello-elementor-child' ), 'url' => cavinx_account_menu_dashboard_url( array( 'tab' => 'profile' ) ) );
		$account_items[] = array( 'label' => __( 'Account Settings', 'hello-elementor-child' ), 'url' => cavinx_account_menu_dashboard_url( array( 'tab' => 'settings' ) ) );
		$account_items[] = array( 'label' => __( 'Billing & Payment', 'hello-elementor-child' ), 'url' => cavinx_account_menu_dashboard_url( array( 'tab' => 'billing' ) ) );
		$account_items[] = array( 'label' => __( 'My Orders', 'hello-elementor-child' ), 'url' => cavinx_account_menu_dashboard_url( array( 'tab' => 'orders' ) ) );
		$account_items[] = array( 'label' => __( 'Saved Items', 'hello-elementor-child' ), 'url' => cavinx_account_menu_dashboard_url( array( 'tab' => 'saved' ) ) );
		$account_items[] = array( 'label' => __( 'My Tournaments', 'hello-elementor-child' ), 'url' => cavinx_account_menu_dashboard_url( array( 'tab' => 'tournaments' ) ) );
		$account_items[] = array( 'label' => __( 'Log Out', 'hello-elementor-child' ), 'url' => wp_logout_url( home_url( '/' ) ), 'danger' => true );
	} else {
		$account_items[] = array( 'label' => __( 'Sign In', 'hello-elementor-child' ), 'url' => cavinx_auth_signin_url() );
		$account_items[] = array( 'label' => __( 'Create Account', 'hello-elementor-child' ), 'url' => cavinx_auth_register_url() );
	}

	ob_start();
	?>
	<div class="cavinx-account-menu__user">
		<button class="cavinx-account-menu__trigger" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
			<span class="cavinx-account-menu__avatarRing">
				<img class="cavinx-account-menu__avatar" src="<?php echo esc_url( $avatar_url ); ?>" alt="">
			</span>
			<span class="cavinx-account-menu__label"><?php echo esc_html__( 'Account', 'hello-elementor-child' ); ?></span>
			<span class="cavinx-account-menu__chevron" aria-hidden="true"></span>
		</button>
		<div class="cavinx-account-menu__dropdown" id="<?php echo esc_attr( $panel_id ); ?>">
			<?php if ( $is_logged_in ) : ?>
				<div class="cavinx-account-menu__meta">
					<div class="cavinx-account-menu__metaTitle"><?php echo esc_html( $user_name ); ?></div>
				</div>
			<?php endif; ?>
			<ul class="cavinx-account-menu__list">
				<?php foreach ( $account_items as $item ) : ?>
					<li>
						<a href="<?php echo esc_url( $item['url'] ); ?>"<?php echo ! empty( $item['danger'] ) ? ' class="is-danger"' : ''; ?>>
							<?php echo esc_html( $item['label'] ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function cavinx_shortcode_account_menu( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'merchandise_url' => home_url( '/merch/' ),
			'comgame_url'     => home_url( '/news/' ),
			'faq_url'         => home_url( '/faq/' ),
			'merchandise_icon'=> 'https://www.cavinx.com/wp-content/uploads/2026/02/AdobeStock_1673715569-1.svg',
			'comgame_icon'    => 'https://www.cavinx.com/wp-content/uploads/2023/04/LOGO-ComGame.svg',
			'class'           => '',
			'breakpoint'      => '1024',
		),
		$atts,
		'cavinx_account_menu'
	);

	$wrapper_class = 'cavinx-account-menu';
	if ( ! empty( $atts['class'] ) ) {
		$wrapper_class .= ' ' . sanitize_html_class( $atts['class'] );
	}

	ob_start();
	?>
	<div class="<?php echo esc_attr( $wrapper_class ); ?>" data-breakpoint="<?php echo esc_attr( (string) absint( $atts['breakpoint'] ) ); ?>">
		<?php echo cavinx_account_menu_render_pill( $atts['merchandise_url'], __( 'Merchandise', 'hello-elementor-child' ), $atts['merchandise_icon'], 'cavinx-account-menu__pill--merch' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php echo cavinx_account_menu_render_pill( $atts['comgame_url'], __( "Com'Game", 'hello-elementor-child' ), $atts['comgame_icon'], 'cavinx-account-menu__pill--comgame' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php echo cavinx_account_menu_render_user( $atts['faq_url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cavinx_account_menu', 'cavinx_shortcode_account_menu' );

function cavinx_shortcode_merchandise_button( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'url'   => home_url( '/merch/' ),
			'label' => __( 'Merchandise', 'hello-elementor-child' ),
			'icon'  => 'https://www.cavinx.com/wp-content/uploads/2026/02/AdobeStock_1673715569-1.svg',
		),
		$atts,
		'cavinx_merchandise_button'
	);

	return cavinx_account_menu_render_pill( $atts['url'], $atts['label'], $atts['icon'], 'cavinx-account-menu__pill--merch' );
}
add_shortcode( 'cavinx_merchandise_button', 'cavinx_shortcode_merchandise_button' );

function cavinx_shortcode_comgame_button( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'url'   => home_url( '/news/' ),
			'label' => __( "Com'Game", 'hello-elementor-child' ),
			'icon'  => 'https://www.cavinx.com/wp-content/uploads/2023/04/LOGO-ComGame.svg',
		),
		$atts,
		'cavinx_comgame_button'
	);

	return cavinx_account_menu_render_pill( $atts['url'], $atts['label'], $atts['icon'], 'cavinx-account-menu__pill--comgame' );
}
add_shortcode( 'cavinx_comgame_button', 'cavinx_shortcode_comgame_button' );

function cavinx_shortcode_account_toggle( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'faq_url' => home_url( '/faq/' ),
			'class'   => '',
		),
		$atts,
		'cavinx_account_toggle'
	);

	$wrapper_class = 'cavinx-account-menu';
	if ( ! empty( $atts['class'] ) ) {
		$wrapper_class .= ' ' . sanitize_html_class( $atts['class'] );
	}

	ob_start();
	?>
	<div class="<?php echo esc_attr( $wrapper_class ); ?>">
		<?php echo cavinx_account_menu_render_user( $atts['faq_url'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cavinx_account_toggle', 'cavinx_shortcode_account_toggle' );

function cavinx_shortcode_footer( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'menu'     => 'Impressum',
			'location' => 'cavinx_footer_menu',
			'class'    => '',
			'brand'    => 'Cavinx Esport ASBL',
			'logo_url' => 'https://www.cavinx.com/wp-content/uploads/2023/04/LOGO-WEB-WHITE.svg',
			'logo_alt' => 'Cavinx',
		),
		$atts,
		'cavinx_footer'
	);

	$wrapper_class = 'cavinx-native-footer';
	if ( ! empty( $atts['class'] ) ) {
		$wrapper_class .= ' ' . sanitize_html_class( $atts['class'] );
	}

	$menu_args = array(
		'container'    => false,
		'echo'         => false,
		'menu_class'   => 'cavinx-native-footer__menu',
		'fallback_cb'  => false,
		'items_wrap'   => '<ul id="%1$s" class="%2$s">%3$s</ul>',
		'item_spacing' => 'discard',
		'depth'        => 1,
	);

	if ( ! empty( $atts['menu'] ) ) {
		$menu_args['menu'] = sanitize_text_field( $atts['menu'] );
	} else {
		$menu_args['theme_location'] = sanitize_key( $atts['location'] );
	}

	$menu_html = wp_nav_menu( $menu_args );
	if ( empty( $menu_html ) ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			return '<div class="cavinx-native-footer cavinx-native-footer--empty">Assign menu "Impressum" and use [cavinx_footer].</div>';
		}
		return '';
	}

	ob_start();
	?>
	<footer class="<?php echo esc_attr( $wrapper_class ); ?>" aria-label="<?php echo esc_attr__( 'Footer navigation', 'hello-elementor-child' ); ?>">
		<div class="cavinx-native-footer__inner">
			<div class="cavinx-native-footer__left">
				<?php if ( ! empty( $atts['logo_url'] ) ) : ?>
					<img class="cavinx-native-footer__logo" src="<?php echo esc_url( $atts['logo_url'] ); ?>" alt="<?php echo esc_attr( $atts['logo_alt'] ); ?>">
				<?php endif; ?>
				<div class="cavinx-native-footer__copy">©<?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $atts['brand'] ); ?> - <?php echo esc_html__( 'All rights reserved', 'hello-elementor-child' ); ?></div>
			</div>
			<nav class="cavinx-native-footer__nav" aria-label="<?php echo esc_attr__( 'Legal navigation', 'hello-elementor-child' ); ?>">
				<?php echo $menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</nav>
		</div>
	</footer>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cavinx_footer', 'cavinx_shortcode_footer' );

/* ==============================
   CONTENT TABS (SHORTCODE)
============================== */
function cavinx_tabs_resolve_page( $reference ) {
	$reference = trim( (string) $reference );
	if ( '' === $reference ) {
		return null;
	}

	if ( ctype_digit( $reference ) ) {
		$post = get_post( (int) $reference );
		if ( $post instanceof WP_Post && 'page' === $post->post_type && 'publish' === $post->post_status ) {
			return $post;
		}
		return null;
	}

	$path = trim( $reference, " \t\n\r\0\x0B/" );
	$post = get_page_by_path( $path, OBJECT, 'page' );
	if ( $post instanceof WP_Post && 'publish' === $post->post_status ) {
		return $post;
	}

	$by_slug = get_posts(
		array(
			'post_type'      => 'page',
			'name'           => sanitize_title( $reference ),
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'no_found_rows'  => true,
		)
	);

	return ! empty( $by_slug[0] ) && $by_slug[0] instanceof WP_Post ? $by_slug[0] : null;
}

function cavinx_shortcode_content_tabs( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'pages'      => '',
			'labels'     => '',
			'class'      => '',
			'sync_hash'  => 'yes',
			'start'      => '1',
		),
		$atts,
		'cavinx_content_tabs'
	);

	$page_refs = array_filter( array_map( 'trim', explode( ',', (string) $atts['pages'] ) ) );
	if ( empty( $page_refs ) ) {
		return current_user_can( 'edit_pages' )
			? '<div class="cavinx-content-tabs cavinx-content-tabs--empty">Use [cavinx_content_tabs pages="slug-1,slug-2,slug-3"]</div>'
			: '';
	}

	$custom_labels = array_map( 'trim', explode( '|', (string) $atts['labels'] ) );
	$tabs          = array();

	foreach ( $page_refs as $index => $ref ) {
		$page = cavinx_tabs_resolve_page( $ref );
		if ( ! ( $page instanceof WP_Post ) ) {
			continue;
		}

		$tabs[] = array(
			'post'  => $page,
			'label' => ! empty( $custom_labels[ $index ] ) ? $custom_labels[ $index ] : get_the_title( $page ),
			'slug'  => $page->post_name,
		);
	}

	if ( empty( $tabs ) ) {
		return current_user_can( 'edit_pages' )
			? '<div class="cavinx-content-tabs cavinx-content-tabs--empty">No published pages found from shortcode references.</div>'
			: '';
	}

	$wrapper_id  = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'cavinx-tabs-' ) : 'cavinx-tabs-' . wp_rand( 100, 9999 );
	$extra_class = trim( (string) $atts['class'] );
	$classes     = 'cavinx-content-tabs';
	if ( '' !== $extra_class ) {
		$classes .= ' ' . sanitize_html_class( $extra_class );
	}

	$start_index = max( 1, (int) $atts['start'] ) - 1;
	if ( $start_index >= count( $tabs ) ) {
		$start_index = 0;
	}
	$sync_hash = in_array( strtolower( (string) $atts['sync_hash'] ), array( '1', 'true', 'yes', 'on' ), true ) ? '1' : '0';

	ob_start();
	?>
	<section class="<?php echo esc_attr( $classes ); ?>" id="<?php echo esc_attr( $wrapper_id ); ?>" data-start-index="<?php echo esc_attr( (string) $start_index ); ?>" data-sync-hash="<?php echo esc_attr( $sync_hash ); ?>">
		<div class="cavinx-content-tabs__nav" role="tablist" aria-label="<?php echo esc_attr__( 'Content tabs', 'hello-elementor-child' ); ?>">
			<?php foreach ( $tabs as $i => $tab ) : ?>
				<?php $panel_id = $wrapper_id . '-panel-' . sanitize_html_class( $tab['slug'] ); ?>
				<button
					type="button"
					class="cavinx-content-tabs__tab"
					role="tab"
					id="<?php echo esc_attr( $wrapper_id . '-tab-' . $i ); ?>"
					aria-controls="<?php echo esc_attr( $panel_id ); ?>"
					aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
					data-panel="<?php echo esc_attr( $panel_id ); ?>"
					data-hash="<?php echo esc_attr( $tab['slug'] ); ?>"
				>
					<?php echo esc_html( $tab['label'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="cavinx-content-tabs__panels">
			<?php foreach ( $tabs as $i => $tab ) : ?>
				<?php
				$panel_id = $wrapper_id . '-panel-' . sanitize_html_class( $tab['slug'] );
				$content  = apply_filters( 'the_content', (string) $tab['post']->post_content );
				?>
				<article
					class="cavinx-content-tabs__panel"
					id="<?php echo esc_attr( $panel_id ); ?>"
					role="tabpanel"
					aria-labelledby="<?php echo esc_attr( $wrapper_id . '-tab-' . $i ); ?>"
					<?php echo 0 === $i ? '' : 'hidden'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cavinx_content_tabs', 'cavinx_shortcode_content_tabs' );

/* ==============================
   FLIP CARD (SHORTCODE)
============================== */
function cavinx_render_flip_card( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'image'      => '',
			'title'      => '',
			'text'       => '',
			'link'       => '',
			'link_label' => __( 'Read more', 'hello-elementor-child' ),
			'height'     => '380',
			'class'      => '',
			'accent'     => '#9773bc',
			'link_target'=> '_self',
		),
		$atts,
		'cavinx_flip_card'
	);

	$card_id      = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'cavinx-flip-card-' ) : 'cavinx-flip-card-' . wp_rand( 100, 9999 );
	$custom_class = trim( (string) $atts['class'] );
	$classes      = 'cavinx-flip-card';
	if ( '' !== $custom_class ) {
		$classes .= ' ' . sanitize_html_class( $custom_class );
	}

	$title      = wp_kses_post( $atts['title'] );
	$text       = wp_kses_post( $atts['text'] );
	$image_url  = esc_url( $atts['image'] );
	$link_url   = esc_url( $atts['link'] );
	$link_label = sanitize_text_field( $atts['link_label'] );
	$height     = max( 240, absint( $atts['height'] ) );
	$link_target = '_blank' === $atts['link_target'] ? '_blank' : '_self';
	$accent     = sanitize_hex_color( $atts['accent'] );
	if ( ! $accent ) {
		$accent = '#9773bc';
	}

	ob_start();
	?>
	<div class="<?php echo esc_attr( $classes ); ?>" id="<?php echo esc_attr( $card_id ); ?>" style="--cavinx-flip-height: <?php echo esc_attr( (string) $height ); ?>px; --cavinx-flip-accent: <?php echo esc_attr( $accent ); ?>;">
		<div class="cavinx-flip-card__inner">
			<div class="cavinx-flip-card__face cavinx-flip-card__face--front">
				<?php if ( $image_url ) : ?>
					<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( (string) $title ) ); ?>" loading="lazy">
				<?php endif; ?>
				<?php if ( $title ) : ?>
					<div class="cavinx-flip-card__overlay">
						<h3 class="cavinx-flip-card__title"><?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
					</div>
				<?php endif; ?>
			</div>

			<div class="cavinx-flip-card__face cavinx-flip-card__face--back">
				<?php if ( $title ) : ?>
					<h3 class="cavinx-flip-card__title"><?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<div class="cavinx-flip-card__text"><?php echo wpautop( $text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
				<?php if ( $link_url ) : ?>
					<a
						class="cavinx-flip-card__cta"
						href="<?php echo esc_url( $link_url ); ?>"
						target="<?php echo esc_attr( $link_target ); ?>"
						<?php echo '_blank' === $link_target ? 'rel="noopener noreferrer"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					>
						<?php echo esc_html( $link_label ); ?>
					</a>
				<?php endif; ?>
				<button type="button" class="cavinx-flip-card__close" aria-label="<?php echo esc_attr__( 'Close details', 'hello-elementor-child' ); ?>">×</button>
			</div>
		</div>
		<button type="button" class="cavinx-flip-card__toggle" aria-controls="<?php echo esc_attr( $card_id ); ?>" aria-expanded="false">
			<?php echo esc_html__( 'Details', 'hello-elementor-child' ); ?>
		</button>
	</div>
	<?php
	return ob_get_clean();
}

function cavinx_shortcode_flip_card( $atts = array() ) {
	return cavinx_render_flip_card( $atts );
}
add_shortcode( 'cavinx_flip_card', 'cavinx_shortcode_flip_card' );

/* ==============================
   COMMUNITY CARDS (CPT + META)
============================== */
add_action( 'init', function () {
	register_post_type(
		'community_card',
		array(
			'labels' => array(
				'name'               => __( 'Community Cards', 'hello-elementor-child' ),
				'singular_name'      => __( 'Community Card', 'hello-elementor-child' ),
				'add_new'            => __( 'Add New Card', 'hello-elementor-child' ),
				'add_new_item'       => __( 'Add New Community Card', 'hello-elementor-child' ),
				'edit_item'          => __( 'Edit Community Card', 'hello-elementor-child' ),
				'new_item'           => __( 'New Community Card', 'hello-elementor-child' ),
				'view_item'          => __( 'View Community Card', 'hello-elementor-child' ),
				'search_items'       => __( 'Search Community Cards', 'hello-elementor-child' ),
				'not_found'          => __( 'No community cards found', 'hello-elementor-child' ),
				'not_found_in_trash' => __( 'No community cards in trash', 'hello-elementor-child' ),
				'all_items'          => __( 'Community Cards', 'hello-elementor-child' ),
			),
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'has_archive'        => false,
			'publicly_queryable' => false,
			'exclude_from_search'=> true,
			'menu_icon'          => 'dashicons-index-card',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'rewrite'            => false,
		)
	);
} );

function cavinx_community_card_meta_keys() {
	return array(
		'link_url'    => 'cavinx_card_link_url',
		'link_label'  => 'cavinx_card_link_label',
		'accent'      => 'cavinx_card_accent',
		'height'      => 'cavinx_card_height',
		'group'       => 'cavinx_card_group',
		'new_tab'     => 'cavinx_card_new_tab',
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box(
		'cavinx-community-card-settings',
		__( 'Card Settings', 'hello-elementor-child' ),
		'cavinx_render_community_card_metabox',
		'community_card',
		'normal',
		'high'
	);
} );

function cavinx_render_community_card_metabox( $post ) {
	$keys       = cavinx_community_card_meta_keys();
	$link_url   = get_post_meta( $post->ID, $keys['link_url'], true );
	$link_label = get_post_meta( $post->ID, $keys['link_label'], true );
	$accent     = get_post_meta( $post->ID, $keys['accent'], true );
	$height     = get_post_meta( $post->ID, $keys['height'], true );
	$group      = get_post_meta( $post->ID, $keys['group'], true );
	$new_tab    = (int) get_post_meta( $post->ID, $keys['new_tab'], true );

	if ( '' === $accent ) {
		$accent = '#9773bc';
	}
	if ( '' === $height ) {
		$height = '380';
	}

	wp_nonce_field( 'cavinx_save_community_card', 'cavinx_community_card_nonce' );
	?>
	<p>
		<label for="cavinx-card-group"><strong><?php esc_html_e( 'Group key (for tabs/sections)', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="text" id="cavinx-card-group" name="cavinx_card_group" value="<?php echo esc_attr( (string) $group ); ?>" placeholder="team, members, creators" style="width:100%;">
	</p>
	<p>
		<label for="cavinx-card-link-url"><strong><?php esc_html_e( 'Button URL', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="url" id="cavinx-card-link-url" name="cavinx_card_link_url" value="<?php echo esc_attr( (string) $link_url ); ?>" placeholder="https://..." style="width:100%;">
	</p>
	<p>
		<label for="cavinx-card-link-label"><strong><?php esc_html_e( 'Button label', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="text" id="cavinx-card-link-label" name="cavinx_card_link_label" value="<?php echo esc_attr( (string) $link_label ); ?>" placeholder="<?php esc_attr_e( 'Read more', 'hello-elementor-child' ); ?>" style="width:100%;">
	</p>
	<p>
		<label for="cavinx-card-accent"><strong><?php esc_html_e( 'Accent color', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="text" id="cavinx-card-accent" name="cavinx_card_accent" value="<?php echo esc_attr( (string) $accent ); ?>" placeholder="#9773bc" style="max-width:220px;">
	</p>
	<p>
		<label for="cavinx-card-height"><strong><?php esc_html_e( 'Card height (px)', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="number" min="240" step="1" id="cavinx-card-height" name="cavinx_card_height" value="<?php echo esc_attr( (string) $height ); ?>" style="max-width:220px;">
	</p>
	<p>
		<label>
			<input type="checkbox" name="cavinx_card_new_tab" value="1" <?php checked( 1, $new_tab ); ?>>
			<?php esc_html_e( 'Open button link in new tab', 'hello-elementor-child' ); ?>
		</label>
	</p>
	<p>
		<em><?php esc_html_e( 'Use Featured Image for the front side and editor content for the back side text.', 'hello-elementor-child' ); ?></em>
	</p>
	<?php
}

add_action( 'save_post_community_card', function ( $post_id ) {
	if ( ! isset( $_POST['cavinx_community_card_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cavinx_community_card_nonce'] ) ), 'cavinx_save_community_card' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$keys = cavinx_community_card_meta_keys();

	$group      = isset( $_POST['cavinx_card_group'] ) ? sanitize_title( wp_unslash( $_POST['cavinx_card_group'] ) ) : '';
	$link_url   = isset( $_POST['cavinx_card_link_url'] ) ? esc_url_raw( wp_unslash( $_POST['cavinx_card_link_url'] ) ) : '';
	$link_label = isset( $_POST['cavinx_card_link_label'] ) ? sanitize_text_field( wp_unslash( $_POST['cavinx_card_link_label'] ) ) : '';
	$accent     = isset( $_POST['cavinx_card_accent'] ) ? sanitize_hex_color( wp_unslash( $_POST['cavinx_card_accent'] ) ) : '';
	$height     = isset( $_POST['cavinx_card_height'] ) ? max( 240, absint( wp_unslash( $_POST['cavinx_card_height'] ) ) ) : 380;
	$new_tab    = isset( $_POST['cavinx_card_new_tab'] ) ? 1 : 0;

	update_post_meta( $post_id, $keys['group'], $group );
	update_post_meta( $post_id, $keys['link_url'], $link_url );
	update_post_meta( $post_id, $keys['link_label'], $link_label );
	update_post_meta( $post_id, $keys['accent'], $accent ? $accent : '#9773bc' );
	update_post_meta( $post_id, $keys['height'], (string) $height );
	update_post_meta( $post_id, $keys['new_tab'], $new_tab );
} );

function cavinx_shortcode_community_cards( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'group'          => '',
			'posts_per_page' => '12',
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'columns'        => '5',
			'fixed_height'   => '380',
			'class'          => '',
		),
		$atts,
		'cavinx_community_cards'
	);

	$allowed_orderby = array( 'menu_order', 'date', 'title', 'rand' );
	$orderby         = in_array( $atts['orderby'], $allowed_orderby, true ) ? $atts['orderby'] : 'menu_order';
	$order           = 'DESC' === strtoupper( (string) $atts['order'] ) ? 'DESC' : 'ASC';
	$ppp             = max( 1, (int) $atts['posts_per_page'] );
	$group           = sanitize_title( (string) $atts['group'] );
	$keys            = cavinx_community_card_meta_keys();
	$columns         = max( 1, min( 6, (int) $atts['columns'] ) );
	$fixed_height    = max( 240, (int) $atts['fixed_height'] );

	$args = array(
		'post_type'      => 'community_card',
		'post_status'    => 'publish',
		'posts_per_page' => $ppp,
		'orderby'        => $orderby,
		'order'          => $order,
		'no_found_rows'  => true,
	);

	if ( 'menu_order' === $orderby ) {
		$args['orderby'] = array(
			'menu_order' => $order,
			'date'       => 'DESC',
		);
		$args['order'] = '';
	}

	if ( '' !== $group ) {
		$args['meta_query'] = array(
			array(
				'key'     => $keys['group'],
				'value'   => $group,
				'compare' => '=',
			),
		);
	}

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return current_user_can( 'edit_posts' )
			? '<div class="cavinx-community-cards__empty">' . esc_html__( 'No community cards found.', 'hello-elementor-child' ) . '</div>'
			: '';
	}

	$wrap_class = 'cavinx-community-cards';
	if ( ! empty( $atts['class'] ) ) {
		$wrap_class .= ' ' . sanitize_html_class( $atts['class'] );
	}

	ob_start();
	echo '<div class="' . esc_attr( $wrap_class ) . '" style="--cavinx-community-cols:' . esc_attr( (string) $columns ) . ';">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$post_id = get_the_ID();

		$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( ! $thumb ) {
			$thumb = '';
		}

		$link_url   = (string) get_post_meta( $post_id, $keys['link_url'], true );
		$link_label = (string) get_post_meta( $post_id, $keys['link_label'], true );
		$accent     = (string) get_post_meta( $post_id, $keys['accent'], true );
		$height     = (string) get_post_meta( $post_id, $keys['height'], true );
		$new_tab    = (int) get_post_meta( $post_id, $keys['new_tab'], true );
		$content    = apply_filters( 'the_content', (string) get_post_field( 'post_content', $post_id ) );
		$card_height = $fixed_height;
		if ( empty( $atts['fixed_height'] ) && ! empty( $height ) ) {
			$card_height = max( 240, (int) $height );
		}

		echo cavinx_render_flip_card(
			array(
				'image'       => $thumb,
				'title'       => get_the_title( $post_id ),
				'text'        => $content,
				'link'        => $link_url,
				'link_label'  => '' !== $link_label ? $link_label : __( 'Read more', 'hello-elementor-child' ),
				'accent'      => $accent ? $accent : '#9773bc',
				'height'      => (string) $card_height,
				'link_target' => 1 === $new_tab ? '_blank' : '_self',
				'class'       => 'cavinx-community-cards__item',
			)
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'cavinx_community_cards', 'cavinx_shortcode_community_cards' );

function cavinx_shortcode_community_tabs( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'groups'        => 'team,members,creators',
			'labels'        => 'Esport Team|Intern Members|Content Creators / Editors / Streamers',
			'cards_per_tab' => '5',
			'columns'       => '5',
			'fixed_height'  => '380',
			'sync_hash'     => 'yes',
			'class'         => '',
		),
		$atts,
		'cavinx_community_tabs'
	);

	$groups = array_filter( array_map( 'sanitize_title', array_map( 'trim', explode( ',', (string) $atts['groups'] ) ) ) );
	$labels = array_map( 'trim', explode( '|', (string) $atts['labels'] ) );

	if ( empty( $groups ) ) {
		return current_user_can( 'edit_posts' )
			? '<div class="cavinx-content-tabs cavinx-content-tabs--empty">No groups configured.</div>'
			: '';
	}

	$tabs = array();
	foreach ( $groups as $index => $group ) {
		$tabs[] = array(
			'group' => $group,
			'label' => ! empty( $labels[ $index ] ) ? $labels[ $index ] : ucwords( str_replace( '-', ' ', $group ) ),
		);
	}

	$wrapper_id  = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'cavinx-tabs-community-' ) : 'cavinx-tabs-community-' . wp_rand( 100, 9999 );
	$extra_class = trim( (string) $atts['class'] );
	$classes     = 'cavinx-content-tabs cavinx-content-tabs--community';
	if ( '' !== $extra_class ) {
		$classes .= ' ' . sanitize_html_class( $extra_class );
	}

	$sync_hash = in_array( strtolower( (string) $atts['sync_hash'] ), array( '1', 'true', 'yes', 'on' ), true ) ? '1' : '0';
	$cards_per_tab = max( 1, (int) $atts['cards_per_tab'] );
	$columns = max( 1, min( 6, (int) $atts['columns'] ) );
	$fixed_height = max( 240, (int) $atts['fixed_height'] );

	ob_start();
	?>
	<section class="<?php echo esc_attr( $classes ); ?>" id="<?php echo esc_attr( $wrapper_id ); ?>" data-start-index="0" data-sync-hash="<?php echo esc_attr( $sync_hash ); ?>">
		<div class="cavinx-content-tabs__nav" role="tablist" aria-label="<?php echo esc_attr__( 'Community tabs', 'hello-elementor-child' ); ?>">
			<?php foreach ( $tabs as $i => $tab ) : ?>
				<?php $panel_id = $wrapper_id . '-panel-' . sanitize_html_class( $tab['group'] ); ?>
				<button
					type="button"
					class="cavinx-content-tabs__tab"
					role="tab"
					id="<?php echo esc_attr( $wrapper_id . '-tab-' . $i ); ?>"
					aria-controls="<?php echo esc_attr( $panel_id ); ?>"
					aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
					data-panel="<?php echo esc_attr( $panel_id ); ?>"
					data-hash="<?php echo esc_attr( 'community-' . $tab['group'] ); ?>"
				>
					<?php echo esc_html( $tab['label'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="cavinx-content-tabs__panels">
			<?php foreach ( $tabs as $i => $tab ) : ?>
				<?php $panel_id = $wrapper_id . '-panel-' . sanitize_html_class( $tab['group'] ); ?>
				<article
					class="cavinx-content-tabs__panel"
					id="<?php echo esc_attr( $panel_id ); ?>"
					role="tabpanel"
					aria-labelledby="<?php echo esc_attr( $wrapper_id . '-tab-' . $i ); ?>"
					<?php echo 0 === $i ? '' : 'hidden'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<?php
					echo cavinx_shortcode_community_cards(
						array(
							'group'          => $tab['group'],
							'posts_per_page' => (string) $cards_per_tab,
							'columns'        => (string) $columns,
							'fixed_height'   => (string) $fixed_height,
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cavinx_community_tabs', 'cavinx_shortcode_community_tabs' );

/* ==============================
   FAQ NATIVE (CPT + SHORTCODE)
============================== */
add_action( 'init', function () {
	register_post_type(
		'cavinx_faq_item',
		array(
			'labels' => array(
				'name'               => __( 'FAQ Items', 'hello-elementor-child' ),
				'singular_name'      => __( 'FAQ Item', 'hello-elementor-child' ),
				'add_new'            => __( 'Add FAQ Item', 'hello-elementor-child' ),
				'add_new_item'       => __( 'Add New FAQ Item', 'hello-elementor-child' ),
				'edit_item'          => __( 'Edit FAQ Item', 'hello-elementor-child' ),
				'new_item'           => __( 'New FAQ Item', 'hello-elementor-child' ),
				'view_item'          => __( 'View FAQ Item', 'hello-elementor-child' ),
				'search_items'       => __( 'Search FAQ Items', 'hello-elementor-child' ),
				'not_found'          => __( 'No FAQ items found', 'hello-elementor-child' ),
				'not_found_in_trash' => __( 'No FAQ items found in trash', 'hello-elementor-child' ),
				'all_items'          => __( 'FAQ Items', 'hello-elementor-child' ),
			),
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'has_archive'        => false,
			'publicly_queryable' => false,
			'exclude_from_search'=> true,
			'menu_icon'          => 'dashicons-editor-help',
			'supports'           => array( 'title', 'editor', 'page-attributes' ),
			'rewrite'            => false,
		)
	);

	register_taxonomy(
		'cavinx_faq_topic',
		'cavinx_faq_item',
		array(
			'labels' => array(
				'name'          => __( 'FAQ Topics', 'hello-elementor-child' ),
				'singular_name' => __( 'FAQ Topic', 'hello-elementor-child' ),
			),
			'hierarchical'      => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'public'            => false,
			'rewrite'           => false,
		)
	);
} );

add_action( 'add_meta_boxes', function () {
	add_meta_box(
		'cavinx-faq-item-settings',
		__( 'FAQ Display Settings', 'hello-elementor-child' ),
		'cavinx_render_faq_item_metabox',
		'cavinx_faq_item',
		'side',
		'default'
	);
} );

function cavinx_render_faq_item_metabox( $post ) {
	$default_open = (int) get_post_meta( $post->ID, 'cavinx_faq_default_open', true );
	wp_nonce_field( 'cavinx_save_faq_item_meta', 'cavinx_faq_item_nonce' );
	?>
	<p>
		<label>
			<input type="checkbox" name="cavinx_faq_default_open" value="1" <?php checked( 1, $default_open ); ?>>
			<?php esc_html_e( 'Open by default', 'hello-elementor-child' ); ?>
		</label>
	</p>
	<?php
}

add_action( 'save_post_cavinx_faq_item', function ( $post_id ) {
	if ( ! isset( $_POST['cavinx_faq_item_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cavinx_faq_item_nonce'] ) ), 'cavinx_save_faq_item_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$default_open = isset( $_POST['cavinx_faq_default_open'] ) ? 1 : 0;
	update_post_meta( $post_id, 'cavinx_faq_default_open', $default_open );
} );

function cavinx_shortcode_faq( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'topic'          => '',
			'posts_per_page' => '50',
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'class'          => '',
			'multi_open'     => 'no',
			'post_type'      => 'auto',
		),
		$atts,
		'cavinx_faq'
	);

	$allowed_orderby = array( 'menu_order', 'date', 'title', 'rand' );
	$orderby         = in_array( $atts['orderby'], $allowed_orderby, true ) ? $atts['orderby'] : 'menu_order';
	$order           = 'DESC' === strtoupper( (string) $atts['order'] ) ? 'DESC' : 'ASC';

	$post_type_setting = sanitize_key( (string) $atts['post_type'] );
	$post_types        = array();
	if ( 'auto' === $post_type_setting ) {
		// Keep legacy sources even if their plugin is disabled.
		$post_types = array(
			'cavinx_faq_item',
			'faq-archive',
			'faq_archive',
			'faq',
		);
	} else {
		$post_types[] = $post_type_setting;
	}
	$post_types = array_values( array_unique( array_filter( array_map( 'sanitize_key', $post_types ) ) ) );
	if ( empty( $post_types ) ) {
		$post_types = array( 'cavinx_faq_item' );
	}

	$args = array(
		'post_type'      => $post_types,
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, (int) $atts['posts_per_page'] ),
		'orderby'        => $orderby,
		'order'          => $order,
		'no_found_rows'  => true,
	);

	if ( 'menu_order' === $orderby ) {
		$args['orderby'] = array(
			'menu_order' => $order,
			'date'       => 'DESC',
		);
		$args['order'] = '';
	}

	$topic = sanitize_title( (string) $atts['topic'] );
	if ( '' !== $topic && taxonomy_exists( 'cavinx_faq_topic' ) ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'cavinx_faq_topic',
				'field'    => 'slug',
				'terms'    => $topic,
			),
		);
	}

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return current_user_can( 'edit_posts' )
			? '<div class="cavinx-faq cavinx-faq--empty">No FAQ items found.</div>'
			: '';
	}

	$wrapper_class = 'cavinx-faq';
	if ( ! empty( $atts['class'] ) ) {
		$wrapper_class .= ' ' . sanitize_html_class( $atts['class'] );
	}
	$multi_open = in_array( strtolower( (string) $atts['multi_open'] ), array( '1', 'true', 'yes', 'on' ), true ) ? '1' : '0';
	$faq_id     = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'cavinx-faq-' ) : 'cavinx-faq-' . wp_rand( 100, 9999 );

	ob_start();
	?>
	<section class="<?php echo esc_attr( $wrapper_class ); ?>" id="<?php echo esc_attr( $faq_id ); ?>" data-multi-open="<?php echo esc_attr( $multi_open ); ?>">
		<?php
		while ( $query->have_posts() ) :
			$query->the_post();
			$item_id      = get_the_ID();
			$title        = get_the_title( $item_id );
			$content_raw  = (string) get_post_field( 'post_content', $item_id );
			if ( '' === trim( wp_strip_all_tags( $content_raw ) ) ) {
				$legacy_meta_keys = array( 'faq_answer', 'cavinx_faq_answer', 'answer' );
				foreach ( $legacy_meta_keys as $legacy_key ) {
					$legacy_content = (string) get_post_meta( $item_id, $legacy_key, true );
					if ( '' !== trim( wp_strip_all_tags( $legacy_content ) ) ) {
						$content_raw = $legacy_content;
						break;
					}
				}
			}
			$answer       = apply_filters( 'the_content', $content_raw );
			$default_open = 1 === (int) get_post_meta( $item_id, 'cavinx_faq_default_open', true );
			$panel_id     = $faq_id . '-panel-' . $item_id;
			$button_id    = $faq_id . '-btn-' . $item_id;
			?>
			<article class="cavinx-faq__item<?php echo $default_open ? ' is-open' : ''; ?>">
				<h3 class="cavinx-faq__heading">
					<button
						type="button"
						class="cavinx-faq__button"
						id="<?php echo esc_attr( $button_id ); ?>"
						aria-expanded="<?php echo $default_open ? 'true' : 'false'; ?>"
						aria-controls="<?php echo esc_attr( $panel_id ); ?>"
					>
						<span class="cavinx-faq__q"><?php echo esc_html( $title ); ?></span>
						<span class="cavinx-faq__icon" aria-hidden="true"></span>
					</button>
				</h3>
				<div
					class="cavinx-faq__panel"
					id="<?php echo esc_attr( $panel_id ); ?>"
					role="region"
					aria-labelledby="<?php echo esc_attr( $button_id ); ?>"
					<?php echo $default_open ? '' : 'hidden'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				>
					<div class="cavinx-faq__answer"><?php echo $answer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</section>
	<?php
	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'cavinx_faq', 'cavinx_shortcode_faq' );

/* ==============================
   TOURNOIS NATIVE (CPT + SHORTCODE)
============================== */
add_action( 'init', function () {
	// Compatibility mode: keep slug "tournois" so URLs/data remain stable.
	if ( ! post_type_exists( 'tournois' ) ) {
		register_post_type(
			'tournois',
			array(
				'labels' => array(
					'name'               => __( 'Tournois', 'hello-elementor-child' ),
					'singular_name'      => __( 'Tournoi', 'hello-elementor-child' ),
					'add_new'            => __( 'Add Tournament', 'hello-elementor-child' ),
					'add_new_item'       => __( 'Add New Tournament', 'hello-elementor-child' ),
					'edit_item'          => __( 'Edit Tournament', 'hello-elementor-child' ),
					'new_item'           => __( 'New Tournament', 'hello-elementor-child' ),
					'view_item'          => __( 'View Tournament', 'hello-elementor-child' ),
					'search_items'       => __( 'Search Tournaments', 'hello-elementor-child' ),
					'not_found'          => __( 'No tournaments found', 'hello-elementor-child' ),
					'not_found_in_trash' => __( 'No tournaments in trash', 'hello-elementor-child' ),
				),
				'public'             => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_rest'       => true,
				'has_archive'        => true,
				'publicly_queryable' => true,
				'exclude_from_search'=> false,
				'menu_icon'          => 'dashicons-tickets-alt',
				'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
				'rewrite'            => array( 'slug' => 'tournois' ),
			)
		);
	}

	if ( ! taxonomy_exists( 'cavinx_tournament_game' ) ) {
		register_taxonomy(
			'cavinx_tournament_game',
			'tournois',
			array(
				'labels' => array(
					'name'          => __( 'Games', 'hello-elementor-child' ),
					'singular_name' => __( 'Game', 'hello-elementor-child' ),
				),
				'hierarchical'      => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'public'            => true,
				'rewrite'           => array( 'slug' => 'game' ),
			)
		);
	}
}, 20 );

function cavinx_tournois_meta_keys() {
	return array(
		'start_date' => 'cavinx_tournament_start_date',
		'end_date'   => 'cavinx_tournament_end_date',
		'location'   => 'cavinx_tournament_location',
		'register'   => 'cavinx_tournament_register_url',
		'status'     => 'cavinx_tournament_status',
	);
}

add_action( 'add_meta_boxes', function () {
	if ( post_type_exists( 'tournois' ) ) {
		add_meta_box(
			'cavinx-tournois-settings',
			__( 'Tournament Settings', 'hello-elementor-child' ),
			'cavinx_render_tournois_metabox',
			'tournois',
			'normal',
			'high'
		);
	}
} );

function cavinx_render_tournois_metabox( $post ) {
	$keys      = cavinx_tournois_meta_keys();
	$start     = get_post_meta( $post->ID, $keys['start_date'], true );
	$end       = get_post_meta( $post->ID, $keys['end_date'], true );
	$location  = get_post_meta( $post->ID, $keys['location'], true );
	$register  = get_post_meta( $post->ID, $keys['register'], true );
	$status    = get_post_meta( $post->ID, $keys['status'], true );

	wp_nonce_field( 'cavinx_save_tournois_meta', 'cavinx_tournois_nonce' );
	?>
	<p>
		<label for="cavinx-tour-start"><strong><?php esc_html_e( 'Start date/time', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="datetime-local" id="cavinx-tour-start" name="cavinx_tour_start" value="<?php echo esc_attr( (string) $start ); ?>" style="width:100%;">
	</p>
	<p>
		<label for="cavinx-tour-end"><strong><?php esc_html_e( 'End date/time', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="datetime-local" id="cavinx-tour-end" name="cavinx_tour_end" value="<?php echo esc_attr( (string) $end ); ?>" style="width:100%;">
	</p>
	<p>
		<label for="cavinx-tour-location"><strong><?php esc_html_e( 'Location / Server', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="text" id="cavinx-tour-location" name="cavinx_tour_location" value="<?php echo esc_attr( (string) $location ); ?>" style="width:100%;">
	</p>
	<p>
		<label for="cavinx-tour-register"><strong><?php esc_html_e( 'Registration URL', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="url" id="cavinx-tour-register" name="cavinx_tour_register" value="<?php echo esc_attr( (string) $register ); ?>" placeholder="https://..." style="width:100%;">
	</p>
	<p>
		<label for="cavinx-tour-status"><strong><?php esc_html_e( 'Status', 'hello-elementor-child' ); ?></strong></label><br>
		<select id="cavinx-tour-status" name="cavinx_tour_status" style="width:100%;">
			<option value="upcoming" <?php selected( 'upcoming', (string) $status ); ?>><?php esc_html_e( 'Upcoming', 'hello-elementor-child' ); ?></option>
			<option value="ongoing" <?php selected( 'ongoing', (string) $status ); ?>><?php esc_html_e( 'Ongoing', 'hello-elementor-child' ); ?></option>
			<option value="finished" <?php selected( 'finished', (string) $status ); ?>><?php esc_html_e( 'Finished', 'hello-elementor-child' ); ?></option>
		</select>
	</p>
	<?php
}

add_action( 'save_post_tournois', function ( $post_id ) {
	if ( ! isset( $_POST['cavinx_tournois_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cavinx_tournois_nonce'] ) ), 'cavinx_save_tournois_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$keys = cavinx_tournois_meta_keys();
	$start = isset( $_POST['cavinx_tour_start'] ) ? sanitize_text_field( wp_unslash( $_POST['cavinx_tour_start'] ) ) : '';
	$end = isset( $_POST['cavinx_tour_end'] ) ? sanitize_text_field( wp_unslash( $_POST['cavinx_tour_end'] ) ) : '';
	$location = isset( $_POST['cavinx_tour_location'] ) ? sanitize_text_field( wp_unslash( $_POST['cavinx_tour_location'] ) ) : '';
	$register = isset( $_POST['cavinx_tour_register'] ) ? esc_url_raw( wp_unslash( $_POST['cavinx_tour_register'] ) ) : '';
	$status = isset( $_POST['cavinx_tour_status'] ) ? sanitize_key( wp_unslash( $_POST['cavinx_tour_status'] ) ) : 'upcoming';
	if ( ! in_array( $status, array( 'upcoming', 'ongoing', 'finished' ), true ) ) {
		$status = 'upcoming';
	}

	update_post_meta( $post_id, $keys['start_date'], $start );
	update_post_meta( $post_id, $keys['end_date'], $end );
	update_post_meta( $post_id, $keys['location'], $location );
	update_post_meta( $post_id, $keys['register'], $register );
	update_post_meta( $post_id, $keys['status'], $status );
} );

function cavinx_shortcode_tournois( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'posts_per_page' => '6',
			'status'         => '',
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'class'          => '',
		),
		$atts,
		'cavinx_tournois'
	);

	$args = array(
		'post_type'      => 'tournois',
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, (int) $atts['posts_per_page'] ),
		'no_found_rows'  => true,
	);

	$allowed_orderby = array( 'menu_order', 'date', 'title', 'rand' );
	$orderby         = in_array( $atts['orderby'], $allowed_orderby, true ) ? $atts['orderby'] : 'menu_order';
	$order           = 'DESC' === strtoupper( (string) $atts['order'] ) ? 'DESC' : 'ASC';

	if ( 'menu_order' === $orderby ) {
		$args['orderby'] = array(
			'menu_order' => $order,
			'date'       => 'DESC',
		);
		$args['order'] = '';
	} else {
		$args['orderby'] = $orderby;
		$args['order']   = $order;
	}

	$status = sanitize_key( (string) $atts['status'] );
	if ( in_array( $status, array( 'upcoming', 'ongoing', 'finished' ), true ) ) {
		$keys = cavinx_tournois_meta_keys();
		$args['meta_query'] = array(
			array(
				'key'     => $keys['status'],
				'value'   => $status,
				'compare' => '=',
			),
		);
	}

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return current_user_can( 'edit_posts' )
			? '<div class="cavinx-tournois cavinx-tournois--empty">No tournaments found.</div>'
			: '';
	}

	$keys = cavinx_tournois_meta_keys();
	$wrap_class = 'cavinx-tournois';
	if ( ! empty( $atts['class'] ) ) {
		$wrap_class .= ' ' . sanitize_html_class( $atts['class'] );
	}

	ob_start();
	echo '<div class="' . esc_attr( $wrap_class ) . '">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$id = get_the_ID();
		$start = (string) get_post_meta( $id, $keys['start_date'], true );
		$location = (string) get_post_meta( $id, $keys['location'], true );
		$register = (string) get_post_meta( $id, $keys['register'], true );
		$status_val = (string) get_post_meta( $id, $keys['status'], true );
		$thumb = get_the_post_thumbnail_url( $id, 'large' );
		?>
		<article class="cavinx-tournois__card status-<?php echo esc_attr( $status_val ? $status_val : 'upcoming' ); ?>">
			<?php if ( $thumb ) : ?>
				<div class="cavinx-tournois__media"><img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $id ) ); ?>" loading="lazy"></div>
			<?php endif; ?>
			<div class="cavinx-tournois__body">
				<h3 class="cavinx-tournois__title"><?php echo esc_html( get_the_title( $id ) ); ?></h3>
				<?php if ( $start ) : ?><div class="cavinx-tournois__meta"><?php echo esc_html( $start ); ?></div><?php endif; ?>
				<?php if ( $location ) : ?><div class="cavinx-tournois__meta"><?php echo esc_html( $location ); ?></div><?php endif; ?>
				<div class="cavinx-tournois__excerpt"><?php echo wp_kses_post( wp_trim_words( (string) get_post_field( 'post_content', $id ), 22 ) ); ?></div>
				<div class="cavinx-tournois__actions">
					<a class="cavinx-tournois__btn" href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html__( 'Details', 'hello-elementor-child' ); ?></a>
					<?php if ( $register ) : ?>
						<a class="cavinx-tournois__btn cavinx-tournois__btn--primary" href="<?php echo esc_url( $register ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'Register', 'hello-elementor-child' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</article>
		<?php
	}
	echo '</div>';
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'cavinx_tournois', 'cavinx_shortcode_tournois' );

/* ==============================
   SPONSORS NATIVE (CPT + SHORTCODE)
============================== */
add_action( 'init', function () {
	// Compatibility mode with JetEngine.
	if ( ! post_type_exists( 'sponsors' ) ) {
		register_post_type(
			'sponsors',
			array(
				'labels' => array(
					'name'               => __( 'Sponsors', 'hello-elementor-child' ),
					'singular_name'      => __( 'Sponsor', 'hello-elementor-child' ),
					'add_new'            => __( 'Add Sponsor', 'hello-elementor-child' ),
					'add_new_item'       => __( 'Add New Sponsor', 'hello-elementor-child' ),
					'edit_item'          => __( 'Edit Sponsor', 'hello-elementor-child' ),
					'new_item'           => __( 'New Sponsor', 'hello-elementor-child' ),
					'view_item'          => __( 'View Sponsor', 'hello-elementor-child' ),
					'search_items'       => __( 'Search Sponsors', 'hello-elementor-child' ),
					'not_found'          => __( 'No sponsors found', 'hello-elementor-child' ),
					'not_found_in_trash' => __( 'No sponsors in trash', 'hello-elementor-child' ),
				),
				'public'             => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_rest'       => true,
				'has_archive'        => false,
				'publicly_queryable' => false,
				'exclude_from_search'=> true,
				'menu_icon'          => 'dashicons-groups',
				'supports'           => array( 'title', 'thumbnail', 'excerpt', 'page-attributes' ),
				'rewrite'            => false,
			)
		);
	}
}, 21 );

add_action( 'add_meta_boxes', function () {
	if ( post_type_exists( 'sponsors' ) ) {
		add_meta_box(
			'cavinx-sponsor-settings',
			__( 'Sponsor Settings', 'hello-elementor-child' ),
			'cavinx_render_sponsor_metabox',
			'sponsors',
			'normal',
			'high'
		);
	}
} );

function cavinx_render_sponsor_metabox( $post ) {
	$url    = get_post_meta( $post->ID, 'cavinx_sponsor_url', true );
	$target = (int) get_post_meta( $post->ID, 'cavinx_sponsor_new_tab', true );
	$tier   = get_post_meta( $post->ID, 'cavinx_sponsor_tier', true );
	wp_nonce_field( 'cavinx_save_sponsor_meta', 'cavinx_sponsor_nonce' );
	?>
	<p>
		<label for="cavinx-sponsor-url"><strong><?php esc_html_e( 'Sponsor URL', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="url" id="cavinx-sponsor-url" name="cavinx_sponsor_url" value="<?php echo esc_attr( (string) $url ); ?>" placeholder="https://..." style="width:100%;">
	</p>
	<p>
		<label for="cavinx-sponsor-tier"><strong><?php esc_html_e( 'Tier / Category', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="text" id="cavinx-sponsor-tier" name="cavinx_sponsor_tier" value="<?php echo esc_attr( (string) $tier ); ?>" placeholder="main, partner, media" style="width:100%;">
	</p>
	<p>
		<label>
			<input type="checkbox" name="cavinx_sponsor_new_tab" value="1" <?php checked( 1, $target ); ?>>
			<?php esc_html_e( 'Open in new tab', 'hello-elementor-child' ); ?>
		</label>
	</p>
	<p><em><?php esc_html_e( 'Use Featured Image as sponsor logo.', 'hello-elementor-child' ); ?></em></p>
	<?php
}

add_action( 'save_post_sponsors', function ( $post_id ) {
	if ( ! isset( $_POST['cavinx_sponsor_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cavinx_sponsor_nonce'] ) ), 'cavinx_save_sponsor_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$url    = isset( $_POST['cavinx_sponsor_url'] ) ? esc_url_raw( wp_unslash( $_POST['cavinx_sponsor_url'] ) ) : '';
	$tier   = isset( $_POST['cavinx_sponsor_tier'] ) ? sanitize_title( wp_unslash( $_POST['cavinx_sponsor_tier'] ) ) : '';
	$target = isset( $_POST['cavinx_sponsor_new_tab'] ) ? 1 : 0;

	update_post_meta( $post_id, 'cavinx_sponsor_url', $url );
	update_post_meta( $post_id, 'cavinx_sponsor_tier', $tier );
	update_post_meta( $post_id, 'cavinx_sponsor_new_tab', $target );
} );

function cavinx_shortcode_sponsors( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'tier'           => '',
			'posts_per_page' => '12',
			'columns'        => '4',
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'class'          => '',
		),
		$atts,
		'cavinx_sponsors'
	);

	$allowed_orderby = array( 'menu_order', 'date', 'title', 'rand' );
	$orderby         = in_array( $atts['orderby'], $allowed_orderby, true ) ? $atts['orderby'] : 'menu_order';
	$order           = 'DESC' === strtoupper( (string) $atts['order'] ) ? 'DESC' : 'ASC';
	$columns         = max( 1, min( 6, (int) $atts['columns'] ) );
	$tier            = sanitize_title( (string) $atts['tier'] );

	$args = array(
		'post_type'      => 'sponsors',
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, (int) $atts['posts_per_page'] ),
		'no_found_rows'  => true,
	);

	if ( 'menu_order' === $orderby ) {
		$args['orderby'] = array(
			'menu_order' => $order,
			'date'       => 'DESC',
		);
		$args['order'] = '';
	} else {
		$args['orderby'] = $orderby;
		$args['order']   = $order;
	}

	if ( '' !== $tier ) {
		$args['meta_query'] = array(
			array(
				'key'     => 'cavinx_sponsor_tier',
				'value'   => $tier,
				'compare' => '=',
			),
		);
	}

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return current_user_can( 'edit_posts' )
			? '<div class="cavinx-sponsors cavinx-sponsors--empty">No sponsors found.</div>'
			: '';
	}

	$wrap_class = 'cavinx-sponsors';
	if ( ! empty( $atts['class'] ) ) {
		$wrap_class .= ' ' . sanitize_html_class( $atts['class'] );
	}

	ob_start();
	echo '<div class="' . esc_attr( $wrap_class ) . '" style="--cavinx-sponsor-cols:' . esc_attr( (string) $columns ) . ';">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$id       = get_the_ID();
		$title    = get_the_title( $id );
		$url      = (string) get_post_meta( $id, 'cavinx_sponsor_url', true );
		$new_tab  = 1 === (int) get_post_meta( $id, 'cavinx_sponsor_new_tab', true );
		$logo     = get_the_post_thumbnail_url( $id, 'large' );
		$excerpt  = get_the_excerpt( $id );
		?>
		<article class="cavinx-sponsors__card">
			<?php if ( $url ) : ?>
				<a class="cavinx-sponsors__logoWrap" href="<?php echo esc_url( $url ); ?>" <?php echo $new_tab ? 'target="_blank" rel="noopener noreferrer"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php else : ?>
				<div class="cavinx-sponsors__logoWrap">
			<?php endif; ?>
				<?php if ( $logo ) : ?>
					<img class="cavinx-sponsors__logo" src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
				<?php else : ?>
					<span class="cavinx-sponsors__placeholder"><?php echo esc_html( $title ); ?></span>
				<?php endif; ?>
			<?php if ( $url ) : ?>
				</a>
			<?php else : ?>
				</div>
			<?php endif; ?>
			<h3 class="cavinx-sponsors__title"><?php echo esc_html( $title ); ?></h3>
			<?php if ( $excerpt ) : ?><div class="cavinx-sponsors__meta"><?php echo esc_html( $excerpt ); ?></div><?php endif; ?>
		</article>
		<?php
	}
	echo '</div>';
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'cavinx_sponsors', 'cavinx_shortcode_sponsors' );

/* ==============================
   COMGAMES NATIVE (CPT + SHORTCODE)
============================== */
add_action( 'init', function () {
	// Compatibility mode with existing JetEngine slug.
	if ( ! post_type_exists( 'com_game_post' ) ) {
		register_post_type(
			'com_game_post',
			array(
				'labels' => array(
					'name'               => __( 'ComGames', 'hello-elementor-child' ),
					'singular_name'      => __( 'ComGame Item', 'hello-elementor-child' ),
					'add_new'            => __( 'Add ComGame Item', 'hello-elementor-child' ),
					'add_new_item'       => __( 'Add New ComGame Item', 'hello-elementor-child' ),
					'edit_item'          => __( 'Edit ComGame Item', 'hello-elementor-child' ),
					'new_item'           => __( 'New ComGame Item', 'hello-elementor-child' ),
					'view_item'          => __( 'View ComGame Item', 'hello-elementor-child' ),
					'search_items'       => __( 'Search ComGame Items', 'hello-elementor-child' ),
					'not_found'          => __( 'No ComGame items found', 'hello-elementor-child' ),
					'not_found_in_trash' => __( 'No ComGame items in trash', 'hello-elementor-child' ),
				),
				'public'             => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_rest'       => true,
				'has_archive'        => true,
				'publicly_queryable' => true,
				'exclude_from_search'=> false,
				'menu_icon'          => 'dashicons-games',
				'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
				'rewrite'            => array( 'slug' => 'comgame' ),
			)
		);
	}
}, 22 );

add_action( 'add_meta_boxes', function () {
	if ( post_type_exists( 'com_game_post' ) ) {
		add_meta_box(
			'cavinx-comgame-settings',
			__( 'ComGame Settings', 'hello-elementor-child' ),
			'cavinx_render_comgame_metabox',
			'com_game_post',
			'normal',
			'high'
		);
	}
} );

function cavinx_render_comgame_metabox( $post ) {
	$type       = get_post_meta( $post->ID, 'cavinx_comgame_type', true );
	$target_url = get_post_meta( $post->ID, 'cavinx_comgame_target_url', true );
	$cta_label  = get_post_meta( $post->ID, 'cavinx_comgame_cta_label', true );
	$new_tab    = (int) get_post_meta( $post->ID, 'cavinx_comgame_new_tab', true );

	if ( '' === $type ) {
		$type = 'news';
	}
	if ( '' === $cta_label ) {
		$cta_label = __( 'Read', 'hello-elementor-child' );
	}

	wp_nonce_field( 'cavinx_save_comgame_meta', 'cavinx_comgame_nonce' );
	?>
	<p>
		<label for="cavinx-comgame-type"><strong><?php esc_html_e( 'Item type', 'hello-elementor-child' ); ?></strong></label><br>
		<select id="cavinx-comgame-type" name="cavinx_comgame_type" style="width:100%;">
			<option value="news" <?php selected( 'news', (string) $type ); ?>><?php esc_html_e( 'News', 'hello-elementor-child' ); ?></option>
			<option value="tournament" <?php selected( 'tournament', (string) $type ); ?>><?php esc_html_e( 'Tournament', 'hello-elementor-child' ); ?></option>
			<option value="podcast" <?php selected( 'podcast', (string) $type ); ?>><?php esc_html_e( 'Podcast', 'hello-elementor-child' ); ?></option>
		</select>
	</p>
	<p>
		<label for="cavinx-comgame-target"><strong><?php esc_html_e( 'Target URL (optional override)', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="url" id="cavinx-comgame-target" name="cavinx_comgame_target_url" value="<?php echo esc_attr( (string) $target_url ); ?>" placeholder="https://..." style="width:100%;">
	</p>
	<p>
		<label for="cavinx-comgame-cta"><strong><?php esc_html_e( 'Button label', 'hello-elementor-child' ); ?></strong></label><br>
		<input type="text" id="cavinx-comgame-cta" name="cavinx_comgame_cta_label" value="<?php echo esc_attr( (string) $cta_label ); ?>" style="width:100%;">
	</p>
	<p>
		<label>
			<input type="checkbox" name="cavinx_comgame_new_tab" value="1" <?php checked( 1, $new_tab ); ?>>
			<?php esc_html_e( 'Open link in new tab', 'hello-elementor-child' ); ?>
		</label>
	</p>
	<?php
}

add_action( 'save_post_com_game_post', function ( $post_id ) {
	if ( ! isset( $_POST['cavinx_comgame_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cavinx_comgame_nonce'] ) ), 'cavinx_save_comgame_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$type = isset( $_POST['cavinx_comgame_type'] ) ? sanitize_key( wp_unslash( $_POST['cavinx_comgame_type'] ) ) : 'news';
	if ( ! in_array( $type, array( 'news', 'tournament', 'podcast' ), true ) ) {
		$type = 'news';
	}
	$target_url = isset( $_POST['cavinx_comgame_target_url'] ) ? esc_url_raw( wp_unslash( $_POST['cavinx_comgame_target_url'] ) ) : '';
	$cta_label  = isset( $_POST['cavinx_comgame_cta_label'] ) ? sanitize_text_field( wp_unslash( $_POST['cavinx_comgame_cta_label'] ) ) : '';
	$new_tab    = isset( $_POST['cavinx_comgame_new_tab'] ) ? 1 : 0;

	update_post_meta( $post_id, 'cavinx_comgame_type', $type );
	update_post_meta( $post_id, 'cavinx_comgame_target_url', $target_url );
	update_post_meta( $post_id, 'cavinx_comgame_cta_label', $cta_label );
	update_post_meta( $post_id, 'cavinx_comgame_new_tab', $new_tab );
} );

function cavinx_shortcode_comgames( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'type'           => '',
			'posts_per_page' => '6',
			'columns'        => '3',
			'orderby'        => 'date',
			'order'          => 'DESC',
			'class'          => '',
		),
		$atts,
		'cavinx_comgames'
	);

	$allowed_orderby = array( 'menu_order', 'date', 'title', 'rand' );
	$orderby         = in_array( $atts['orderby'], $allowed_orderby, true ) ? $atts['orderby'] : 'date';
	$order           = 'ASC' === strtoupper( (string) $atts['order'] ) ? 'ASC' : 'DESC';
	$columns         = max( 1, min( 6, (int) $atts['columns'] ) );
	$type            = sanitize_key( (string) $atts['type'] );

	$args = array(
		'post_type'      => 'com_game_post',
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, (int) $atts['posts_per_page'] ),
		'orderby'        => $orderby,
		'order'          => $order,
		'no_found_rows'  => true,
	);

	if ( 'menu_order' === $orderby ) {
		$args['orderby'] = array(
			'menu_order' => $order,
			'date'       => 'DESC',
		);
		$args['order'] = '';
	}

	if ( in_array( $type, array( 'news', 'tournament', 'podcast' ), true ) ) {
		$args['meta_query'] = array(
			array(
				'key'     => 'cavinx_comgame_type',
				'value'   => $type,
				'compare' => '=',
			),
		);
	}

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return current_user_can( 'edit_posts' )
			? '<div class="cavinx-comgames cavinx-comgames--empty">No ComGame items found.</div>'
			: '';
	}

	$wrap_class = 'cavinx-comgames';
	if ( ! empty( $atts['class'] ) ) {
		$wrap_class .= ' ' . sanitize_html_class( $atts['class'] );
	}

	ob_start();
	echo '<div class="' . esc_attr( $wrap_class ) . '" style="--cavinx-comgames-cols:' . esc_attr( (string) $columns ) . ';">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$id         = get_the_ID();
		$title      = get_the_title( $id );
		$type_val   = (string) get_post_meta( $id, 'cavinx_comgame_type', true );
		$target_url = (string) get_post_meta( $id, 'cavinx_comgame_target_url', true );
		$cta_label  = (string) get_post_meta( $id, 'cavinx_comgame_cta_label', true );
		$new_tab    = 1 === (int) get_post_meta( $id, 'cavinx_comgame_new_tab', true );
		$thumb      = get_the_post_thumbnail_url( $id, 'large' );
		$excerpt    = get_the_excerpt( $id );
		$link       = $target_url ? $target_url : get_permalink( $id );
		if ( '' === $cta_label ) {
			$cta_label = __( 'Read', 'hello-elementor-child' );
		}
		?>
		<article class="cavinx-comgames__card type-<?php echo esc_attr( $type_val ? $type_val : 'news' ); ?>">
			<?php if ( $thumb ) : ?>
				<a class="cavinx-comgames__media" href="<?php echo esc_url( $link ); ?>" <?php echo $new_tab ? 'target="_blank" rel="noopener noreferrer"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
				</a>
			<?php endif; ?>
			<div class="cavinx-comgames__body">
				<div class="cavinx-comgames__type"><?php echo esc_html( ucfirst( $type_val ? $type_val : 'news' ) ); ?></div>
				<h3 class="cavinx-comgames__title"><?php echo esc_html( $title ); ?></h3>
				<?php if ( $excerpt ) : ?><div class="cavinx-comgames__excerpt"><?php echo esc_html( $excerpt ); ?></div><?php endif; ?>
				<a class="cavinx-comgames__btn" href="<?php echo esc_url( $link ); ?>" <?php echo $new_tab ? 'target="_blank" rel="noopener noreferrer"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<?php echo esc_html( $cta_label ); ?>
				</a>
			</div>
		</article>
		<?php
	}
	echo '</div>';
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'cavinx_comgames', 'cavinx_shortcode_comgames' );

/* ==============================
   MERCH ENHANCEMENTS (Woo)
============================== */
if ( ! function_exists( 'cavinx_wc_render_loop_badges' ) ) {
	function cavinx_wc_render_loop_badges() {
		if ( ! function_exists( 'wc_get_product' ) ) {
			return;
		}

		global $product;
		if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
			return;
		}

		$badges = array();

		if ( $product->is_on_sale() ) {
			$badges[] = array(
				'label' => __( 'Sale', 'hello-elementor-child' ),
				'class' => 'is-sale',
			);
		}

		$created = $product->get_date_created();
		if ( $created instanceof WC_DateTime ) {
			$new_threshold = strtotime( '-30 days' );
			if ( $created->getTimestamp() >= $new_threshold ) {
				$badges[] = array(
					'label' => __( 'New', 'hello-elementor-child' ),
					'class' => 'is-new',
				);
			}
		}

		if ( $product->managing_stock() ) {
			$stock_qty = (int) $product->get_stock_quantity();
			if ( $stock_qty > 0 && $stock_qty <= 5 ) {
				$badges[] = array(
					'label' => sprintf( __( 'Only %d left', 'hello-elementor-child' ), $stock_qty ),
					'class' => 'is-low-stock',
				);
			}
		}

		if ( empty( $badges ) ) {
			return;
		}

		echo '<div class="cavinx-merch-badges">';
		foreach ( $badges as $badge ) {
			echo '<span class="cavinx-merch-badge ' . esc_attr( $badge['class'] ) . '">' . esc_html( $badge['label'] ) . '</span>';
		}
		echo '</div>';
	}
}
if ( ! is_admin() ) {
	add_action( 'woocommerce_before_shop_loop_item_title', 'cavinx_wc_render_loop_badges', 6 );
}

if ( ! function_exists( 'cavinx_shortcode_merch_trust' ) ) {
	function cavinx_shortcode_merch_trust() {
		ob_start();
		?>
		<section class="cavinx-merch-trust" aria-label="<?php echo esc_attr__( 'Shop trust highlights', 'hello-elementor-child' ); ?>">
			<div class="cavinx-merch-trust__item">
				<strong><?php echo esc_html__( 'Secure Payment', 'hello-elementor-child' ); ?></strong>
				<span><?php echo esc_html__( 'Card checkout protected with modern encryption.', 'hello-elementor-child' ); ?></span>
			</div>
			<div class="cavinx-merch-trust__item">
				<strong><?php echo esc_html__( 'Fast Support', 'hello-elementor-child' ); ?></strong>
				<span><?php echo esc_html__( 'Questions? Reach us quickly via chat.', 'hello-elementor-child' ); ?></span>
			</div>
			<div class="cavinx-merch-trust__item">
				<strong><?php echo esc_html__( 'Reliable Delivery', 'hello-elementor-child' ); ?></strong>
				<span><?php echo esc_html__( 'Orders are processed with tracking when available.', 'hello-elementor-child' ); ?></span>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}
}
add_shortcode( 'cavinx_merch_trust', 'cavinx_shortcode_merch_trust' );

if ( ! function_exists( 'cavinx_render_merch_trust_on_shop' ) ) {
	function cavinx_render_merch_trust_on_shop() {
		if ( is_admin() ) {
			return;
		}

		if ( ! function_exists( 'is_shop' ) || ! function_exists( 'is_post_type_archive' ) ) {
			return;
		}

		// Auto-inject trust block on Woo shop/archive pages.
		if ( is_shop() || is_post_type_archive( 'product' ) || is_tax( array( 'product_cat', 'product_tag' ) ) ) {
			echo do_shortcode( '[cavinx_merch_trust]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
}
add_action( 'woocommerce_after_shop_loop', 'cavinx_render_merch_trust_on_shop', 25 );

/* ==============================
   EXTERNAL LINKS (Menu marker)
============================== */
if ( ! function_exists( 'cavinx_is_external_url' ) ) {
	function cavinx_is_external_url( $url ) {
		$url = trim( (string) $url );
		if ( '' === $url ) {
			return false;
		}

		$target_host = wp_parse_url( $url, PHP_URL_HOST );
		$site_host   = wp_parse_url( home_url(), PHP_URL_HOST );

		if ( empty( $target_host ) || empty( $site_host ) ) {
			return false;
		}

		$target_host = strtolower( (string) $target_host );
		$site_host   = strtolower( (string) $site_host );

		return $target_host !== $site_host;
	}
}

if ( ! function_exists( 'cavinx_nav_external_link_attrs' ) ) {
	function cavinx_nav_external_link_attrs( $atts, $item, $args ) {
		if ( empty( $atts['href'] ) || ! cavinx_is_external_url( $atts['href'] ) ) {
			return $atts;
		}

		$current_class = isset( $atts['class'] ) ? (string) $atts['class'] : '';
		$atts['class'] = trim( $current_class . ' cavinx-link-external' );
		$atts['rel']   = isset( $atts['rel'] ) ? trim( (string) $atts['rel'] . ' noopener noreferrer' ) : 'noopener noreferrer';

		// Open external domains in a new tab for smoother cross-domain navigation.
		$atts['target'] = '_blank';
		$atts['aria-label'] = isset( $atts['aria-label'] ) && '' !== trim( (string) $atts['aria-label'] )
			? trim( (string) $atts['aria-label'] . ' (opens in new tab)' )
			: trim( wp_strip_all_tags( (string) $item->title ) . ' (opens in new tab)' );

		return $atts;
	}
}
add_filter( 'nav_menu_link_attributes', 'cavinx_nav_external_link_attrs', 20, 3 );
