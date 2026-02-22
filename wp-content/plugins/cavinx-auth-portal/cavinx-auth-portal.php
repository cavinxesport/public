<?php
/**
 * Plugin Name: Cavinx Auth Portal
 * Description: Page de connexion stylée Cavinx avec animation, formulaire natif WordPress et boutons Nextend.
 * Version: 2.5.0
 * Author: Cavinx
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CAVINX_AUTH_PORTAL_VERSION', '2.5.0' );
define( 'CAVINX_AUTH_PORTAL_FILE', __FILE__ );
define( 'CAVINX_AUTH_PORTAL_URL', plugin_dir_url( __FILE__ ) );
define( 'CAVINX_AUTH_PORTAL_PATH', plugin_dir_path( __FILE__ ) );
define( 'CAVINX_AUTH_PORTAL_LAYERS_OPTION', 'cavinx_auth_portal_layers' );
define( 'CAVINX_AUTH_PORTAL_SCENE_OPTION', 'cavinx_auth_portal_scene' );
define( 'CAVINX_AUTH_PORTAL_SETTINGS_OPTION', 'cavinx_auth_portal_settings' );
define( 'CAVINX_AUTH_PORTAL_PROJECTS_OPTION', 'cavinx_auth_visualizer_projects' );

function cavinx_auth_portal_settings_defaults() {
	return array(
		'login_page_url'                  => home_url( '/sign-in/' ),
		'register_page_url'               => home_url( '/create-account/' ),
		'redirect_after_login'            => home_url( '/dashboard/?tab=profile' ),
		'redirect_after_logout'           => home_url( '/' ),
		'redirect_wp_login'               => 1,
		'redirect_non_admin_after_login'  => 1,
		'allow_admin_native_login'        => 1,
		'allow_query_bypass'              => 1,
		'native_query_key'                => 'cavinx_native_login',
	);
}

function cavinx_auth_portal_sanitize_url_setting( $raw_value, $default_value ) {
	$value = trim( (string) $raw_value );
	if ( '' === $value ) {
		return esc_url_raw( (string) $default_value );
	}

	if ( 0 === strpos( $value, '/' ) ) {
		$value = home_url( $value );
	} elseif ( ! preg_match( '#^https?://#i', $value ) ) {
		$value = home_url( '/' . ltrim( $value, '/' ) );
	}

	return esc_url_raw( $value );
}

function cavinx_auth_portal_sanitize_settings( $raw_settings ) {
	$defaults = cavinx_auth_portal_settings_defaults();
	if ( ! is_array( $raw_settings ) ) {
		return $defaults;
	}

	$settings = array(
		'login_page_url'                 => cavinx_auth_portal_sanitize_url_setting( $raw_settings['login_page_url'] ?? $defaults['login_page_url'], $defaults['login_page_url'] ),
		'register_page_url'              => cavinx_auth_portal_sanitize_url_setting( $raw_settings['register_page_url'] ?? $defaults['register_page_url'], $defaults['register_page_url'] ),
		'redirect_after_login'           => cavinx_auth_portal_sanitize_url_setting( $raw_settings['redirect_after_login'] ?? $defaults['redirect_after_login'], $defaults['redirect_after_login'] ),
		'redirect_after_logout'          => cavinx_auth_portal_sanitize_url_setting( $raw_settings['redirect_after_logout'] ?? $defaults['redirect_after_logout'], $defaults['redirect_after_logout'] ),
		'redirect_wp_login'              => ! empty( $raw_settings['redirect_wp_login'] ) ? 1 : 0,
		'redirect_non_admin_after_login' => ! empty( $raw_settings['redirect_non_admin_after_login'] ) ? 1 : 0,
		'allow_admin_native_login'       => ! empty( $raw_settings['allow_admin_native_login'] ) ? 1 : 0,
		'allow_query_bypass'             => ! empty( $raw_settings['allow_query_bypass'] ) ? 1 : 0,
		'native_query_key'               => sanitize_key( (string) ( $raw_settings['native_query_key'] ?? $defaults['native_query_key'] ) ),
	);

	if ( '' === $settings['native_query_key'] ) {
		$settings['native_query_key'] = $defaults['native_query_key'];
	}

	return $settings;
}

function cavinx_auth_portal_get_settings() {
	$settings = get_option( CAVINX_AUTH_PORTAL_SETTINGS_OPTION, array() );
	return cavinx_auth_portal_sanitize_settings( $settings );
}

function cavinx_auth_portal_normalize_hex_color( $raw_value, $fallback = '#0b1022' ) {
	$value = trim( (string) $raw_value );
	if ( preg_match( '/^#?([0-9a-f]{3})$/i', $value, $matches ) ) {
		$hex = strtolower( (string) $matches[1] );
		return '#' . $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( preg_match( '/^#?([0-9a-f]{6})$/i', $value, $matches ) ) {
		return '#' . strtolower( (string) $matches[1] );
	}

	if ( '' !== (string) $fallback ) {
		return cavinx_auth_portal_normalize_hex_color( (string) $fallback, '' );
	}

	return '#0b1022';
}

function cavinx_auth_portal_parse_channel_list( $raw_value, $count, $max, $fallback = array() ) {
	$channels = array();
	if ( is_array( $raw_value ) ) {
		$channels = array_values( $raw_value );
	} else {
		$raw = trim( (string) $raw_value );
		if ( '' !== $raw ) {
			$channels = preg_split( '/[\s,;\/|]+/', $raw );
		}
	}

	$channels = is_array( $channels ) ? $channels : array();
	$result   = array();

	for ( $index = 0; $index < (int) $count; $index++ ) {
		$value = isset( $channels[ $index ] ) ? $channels[ $index ] : ( isset( $fallback[ $index ] ) ? $fallback[ $index ] : 0 );
		$value = is_numeric( $value ) ? (int) round( (float) $value ) : 0;
		$value = max( 0, min( (int) $max, $value ) );
		$result[] = $value;
	}

	return $result;
}

function cavinx_auth_portal_hex_to_rgb_channels( $hex_color ) {
	$hex = cavinx_auth_portal_normalize_hex_color( $hex_color, '#0b1022' );
	return array(
		hexdec( substr( $hex, 1, 2 ) ),
		hexdec( substr( $hex, 3, 2 ) ),
		hexdec( substr( $hex, 5, 2 ) ),
	);
}

function cavinx_auth_portal_rgb_channels_to_hex( $rgb_channels ) {
	$rgb = cavinx_auth_portal_parse_channel_list( $rgb_channels, 3, 255, array( 11, 16, 34 ) );
	return sprintf( '#%02x%02x%02x', (int) $rgb[0], (int) $rgb[1], (int) $rgb[2] );
}

function cavinx_auth_portal_rgb_to_cmyk_channels( $rgb_channels ) {
	$rgb = cavinx_auth_portal_parse_channel_list( $rgb_channels, 3, 255, array( 11, 16, 34 ) );
	$r   = (float) $rgb[0] / 255;
	$g   = (float) $rgb[1] / 255;
	$b   = (float) $rgb[2] / 255;
	$k   = 1 - max( $r, $g, $b );

	if ( $k >= 0.999999 ) {
		return array( 0, 0, 0, 100 );
	}

	$denominator = 1 - $k;
	$c           = ( 1 - $r - $k ) / $denominator;
	$m           = ( 1 - $g - $k ) / $denominator;
	$y           = ( 1 - $b - $k ) / $denominator;

	return array(
		max( 0, min( 100, (int) round( $c * 100 ) ) ),
		max( 0, min( 100, (int) round( $m * 100 ) ) ),
		max( 0, min( 100, (int) round( $y * 100 ) ) ),
		max( 0, min( 100, (int) round( $k * 100 ) ) ),
	);
}

function cavinx_auth_portal_cmyk_to_rgb_channels( $cmyk_channels ) {
	$cmyk = cavinx_auth_portal_parse_channel_list( $cmyk_channels, 4, 100, array( 68, 53, 0, 87 ) );
	$c    = (float) $cmyk[0] / 100;
	$m    = (float) $cmyk[1] / 100;
	$y    = (float) $cmyk[2] / 100;
	$k    = (float) $cmyk[3] / 100;

	$r = (int) round( 255 * ( 1 - $c ) * ( 1 - $k ) );
	$g = (int) round( 255 * ( 1 - $m ) * ( 1 - $k ) );
	$b = (int) round( 255 * ( 1 - $y ) * ( 1 - $k ) );

	return array(
		max( 0, min( 255, $r ) ),
		max( 0, min( 255, $g ) ),
		max( 0, min( 255, $b ) ),
	);
}

	function cavinx_auth_portal_scene_defaults() {
		return array(
			'bg_image'    => '',
			'bg_color'    => '#0b1022',
			'bg_color_mode' => 'hex',
			'bg_color_rgb'  => '11,16,34',
			'bg_color_cmyk' => '68,53,0,87',
			'layout_mode' => 'standard',
			'layout_offset_top' => 0,
			'layout_offset_right' => 0,
			'layout_offset_bottom' => 0,
			'layout_offset_left' => 0,
			'layout_z_index' => 0,
			'card_align'  => 'center',
			'title'       => __( 'Sign In', 'cavinx-auth-portal' ),
			'subtitle'    => __( 'Access your Cavinx account securely.', 'cavinx-auth-portal' ),
			'footer_text' => '',
			'stage_w'     => 1240,
		'stage_h'     => 768,
		'show_layers' => 1,
	);
}

function cavinx_auth_portal_sanitize_scene_settings( $raw_scene ) {
	$defaults = cavinx_auth_portal_scene_defaults();
	if ( ! is_array( $raw_scene ) ) {
		return $defaults;
	}

	$mode = sanitize_key( (string) ( $raw_scene['bg_color_mode'] ?? $defaults['bg_color_mode'] ) );
	if ( ! in_array( $mode, array( 'hex', 'rgb', 'cmyk' ), true ) ) {
		$mode = 'hex';
	}

	$raw_hex  = cavinx_auth_portal_normalize_hex_color( (string) ( $raw_scene['bg_color'] ?? '' ), '' );
	$raw_rgb  = cavinx_auth_portal_parse_channel_list( $raw_scene['bg_color_rgb'] ?? '', 3, 255, array( 11, 16, 34 ) );
	$raw_cmyk = cavinx_auth_portal_parse_channel_list( $raw_scene['bg_color_cmyk'] ?? '', 4, 100, array( 68, 53, 0, 87 ) );

	$resolved_hex = cavinx_auth_portal_normalize_hex_color( $raw_hex, $defaults['bg_color'] );
	if ( 'rgb' === $mode ) {
		$resolved_hex = cavinx_auth_portal_rgb_channels_to_hex( $raw_rgb );
	} elseif ( 'cmyk' === $mode ) {
		$resolved_hex = cavinx_auth_portal_rgb_channels_to_hex( cavinx_auth_portal_cmyk_to_rgb_channels( $raw_cmyk ) );
	}
	$resolved_rgb  = cavinx_auth_portal_hex_to_rgb_channels( $resolved_hex );
	$resolved_cmyk = cavinx_auth_portal_rgb_to_cmyk_channels( $resolved_rgb );

			$scene = array(
				'bg_image'    => cavinx_auth_portal_resolve_asset_url( (string) ( $raw_scene['bg_image'] ?? $defaults['bg_image'] ) ),
			'bg_color'    => $resolved_hex,
			'bg_color_mode' => $mode,
			'bg_color_rgb'  => implode( ',', array_map( 'intval', $resolved_rgb ) ),
			'bg_color_cmyk' => implode( ',', array_map( 'intval', $resolved_cmyk ) ),
			'layout_mode' => sanitize_key( (string) ( $raw_scene['layout_mode'] ?? $defaults['layout_mode'] ) ),
			'layout_offset_top' => (int) ( $raw_scene['layout_offset_top'] ?? $defaults['layout_offset_top'] ),
			'layout_offset_right' => (int) ( $raw_scene['layout_offset_right'] ?? $defaults['layout_offset_right'] ),
			'layout_offset_bottom' => (int) ( $raw_scene['layout_offset_bottom'] ?? $defaults['layout_offset_bottom'] ),
			'layout_offset_left' => (int) ( $raw_scene['layout_offset_left'] ?? $defaults['layout_offset_left'] ),
			'layout_z_index' => (int) ( $raw_scene['layout_z_index'] ?? $defaults['layout_z_index'] ),
			'card_align'  => sanitize_key( (string) ( $raw_scene['card_align'] ?? $defaults['card_align'] ) ),
			'title'       => sanitize_text_field( (string) ( $raw_scene['title'] ?? $defaults['title'] ) ),
			'subtitle'    => sanitize_text_field( (string) ( $raw_scene['subtitle'] ?? $defaults['subtitle'] ) ),
			'footer_text' => sanitize_text_field( (string) ( $raw_scene['footer_text'] ?? $defaults['footer_text'] ) ),
			'stage_w'     => (int) ( $raw_scene['stage_w'] ?? $defaults['stage_w'] ),
		'stage_h'     => (int) ( $raw_scene['stage_h'] ?? $defaults['stage_h'] ),
		'show_layers' => ! empty( $raw_scene['show_layers'] ) ? 1 : 0,
	);

	if ( ! in_array( $scene['card_align'], array( 'left', 'center', 'right' ), true ) ) {
		$scene['card_align'] = $defaults['card_align'];
	}
		if ( ! in_array( $scene['layout_mode'], array( 'standard', 'full_screen' ), true ) ) {
			$scene['layout_mode'] = $defaults['layout_mode'];
		}
		$scene['layout_offset_top']    = max( -2000, min( 2000, (int) $scene['layout_offset_top'] ) );
		$scene['layout_offset_right']  = max( -2000, min( 2000, (int) $scene['layout_offset_right'] ) );
		$scene['layout_offset_bottom'] = max( -2000, min( 2000, (int) $scene['layout_offset_bottom'] ) );
		$scene['layout_offset_left']   = max( -2000, min( 2000, (int) $scene['layout_offset_left'] ) );
		$scene['layout_z_index']       = max( -1000, min( 1000, (int) $scene['layout_z_index'] ) );

		if ( '' === $scene['title'] ) {
			$scene['title'] = $defaults['title'];
		}

	if ( '' === $scene['subtitle'] ) {
		$scene['subtitle'] = $defaults['subtitle'];
	}

	$scene['stage_w'] = max( 320, min( 5000, (int) $scene['stage_w'] ) );
	$scene['stage_h'] = max( 240, min( 3000, (int) $scene['stage_h'] ) );

	return $scene;
}

function cavinx_auth_portal_get_scene_settings() {
	$scene = get_option( CAVINX_AUTH_PORTAL_SCENE_OPTION, array() );
	return cavinx_auth_portal_sanitize_scene_settings( $scene );
}

function cavinx_auth_portal_sanitize_css_dimension( $value, $default ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return $default;
	}

	if ( preg_match( '/^-?[0-9]+(?:\.[0-9]+)?(?:px|%|rem|em|vw|vh)?$/', $value ) ) {
		return $value;
	}

	return $default;
}

function cavinx_auth_portal_sanitize_css_number( $value, $default ) {
	if ( is_numeric( $value ) ) {
		return (string) $value;
	}

	return (string) $default;
}

function cavinx_auth_portal_sanitize_time_value( $value, $default ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return (string) $default;
	}

	if ( preg_match( '/^-?[0-9]+(?:\.[0-9]+)?\s*(ms|s|m|min|mins|minute|minutes|h|hr|hrs|hour|hours)?$/i', $value, $matches ) ) {
		$numeric = (float) $value;
		$unit    = isset( $matches[1] ) ? strtolower( (string) $matches[1] ) : 's';

		if ( ! is_finite( $numeric ) ) {
			return (string) $default;
		}

		if ( in_array( $unit, array( 'min', 'mins', 'minute', 'minutes' ), true ) ) {
			$unit = 'm';
		} elseif ( in_array( $unit, array( 'hr', 'hrs', 'hour', 'hours' ), true ) ) {
			$unit = 'h';
		} elseif ( '' === $unit ) {
			$unit = 's';
		}

		$formatted = rtrim( rtrim( sprintf( '%.3F', $numeric ), '0' ), '.' );
		if ( '' === $formatted || '-0' === $formatted ) {
			$formatted = '0';
		}

		return $formatted . $unit;
	}

	return (string) $default;
}

function cavinx_auth_portal_sanitize_layer_accent( $value, $default = '#7e60b2' ) {
	$sanitized = sanitize_hex_color( (string) $value );
	if ( $sanitized ) {
		return strtolower( $sanitized );
	}

	$fallback = sanitize_hex_color( (string) $default );
	if ( $fallback ) {
		return strtolower( $fallback );
	}

	return '#7e60b2';
}

function cavinx_auth_portal_animation_defaults() {
	return array(
		'anim_effect'    => 'slide',
		'anim_direction' => 'none',
		'anim_speed'     => 'normal',
		'anim_easing'    => 'ease-in-out',
		'anim_delay'     => '0ms',
		'anim_duration'  => '800ms',
	);
}

function cavinx_auth_portal_animation_choices() {
	return array(
		'effect'    => array( 'slide', 'fade', 'zoom', 'rotate', 'blur', 'bounce' ),
		'direction' => array( 'none', 't', 'b', 'l', 'r', 'tl', 'tr', 'bl', 'br' ),
		'speed'     => array( 'slow', 'normal', 'fast' ),
		'easing'    => array( 'linear', 'ease', 'ease-in', 'ease-out', 'ease-in-out' ),
	);
}

function cavinx_auth_portal_layer_types() {
	return array(
		'text'          => array(
			'label' => __( 'Text', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-editor-textcolor',
		),
		'image'         => array(
			'label' => __( 'Image', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-format-image',
		),
		'button'        => array(
			'label' => __( 'Button', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-button',
		),
		'shape'         => array(
			'label' => __( 'Shape', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-minus',
		),
		'video'         => array(
			'label' => __( 'Video', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-format-video',
		),
		'audio'         => array(
			'label' => __( 'Audio', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-format-audio',
		),
		'icon-svg'      => array(
			'label' => __( 'Icon / SVG', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-star-filled',
		),
		'row'           => array(
			'label' => __( 'Row', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-editor-table',
		),
		'group'         => array(
			'label' => __( 'Group', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-screenoptions',
		),
		'layer-library' => array(
			'label' => __( 'Layer Library', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-index-card',
		),
		'import-layer'  => array(
			'label' => __( 'Import Layer', 'cavinx-auth-portal' ),
			'icon'  => 'dashicons-upload',
		),
	);
}

function cavinx_auth_portal_sanitize_layer_type( $value, $default = 'image' ) {
	$types = cavinx_auth_portal_layer_types();
	$key   = sanitize_key( (string) $value );
	if ( isset( $types[ $key ] ) ) {
		return $key;
	}

	$fallback = sanitize_key( (string) $default );
	if ( isset( $types[ $fallback ] ) ) {
		return $fallback;
	}

	return 'image';
}

function cavinx_auth_portal_sanitize_animation_choice( $value, $choices, $default ) {
	$clean = sanitize_key( (string) $value );
	if ( is_array( $choices ) && in_array( $clean, $choices, true ) ) {
		return $clean;
	}
	return (string) $default;
}

function cavinx_auth_portal_resolve_asset_url( $raw_value ) {
	$value = trim( (string) $raw_value );
	if ( '' === $value ) {
		return '';
	}

	if ( ctype_digit( $value ) ) {
		$attachment_url = wp_get_attachment_url( (int) $value );
		if ( $attachment_url ) {
			return esc_url_raw( (string) $attachment_url );
		}
	}

	if ( preg_match( '#^https?://#i', $value ) ) {
		$parts = wp_parse_url( $value );
		$host  = isset( $parts['host'] ) ? (string) $parts['host'] : '';
		$path  = isset( $parts['path'] ) ? (string) $parts['path'] : '';

		/*
		 * Recover legacy malformed values like "http://2025/09/file.png"
		 * by mapping them back to uploads base URL.
		 */
		if ( '' !== $host && false === strpos( $host, '.' ) ) {
			$relative = ltrim( $host . '/' . ltrim( $path, '/' ), '/' );
			$uploads  = wp_get_upload_dir();
			if ( ! empty( $uploads['baseurl'] ) ) {
				return esc_url_raw( trailingslashit( (string) $uploads['baseurl'] ) . $relative );
			}
		}

		return esc_url_raw( $value );
	}

	if ( 0 === strpos( $value, '//' ) ) {
		$scheme = is_ssl() ? 'https:' : 'http:';
		return esc_url_raw( $scheme . $value );
	}

	if ( 0 === strpos( $value, '/wp-content/uploads/' ) || 0 === strpos( $value, 'wp-content/uploads/' ) ) {
		return esc_url_raw( home_url( '/' . ltrim( $value, '/' ) ) );
	}

	if ( 0 === strpos( $value, '/uploads/' ) || 0 === strpos( $value, 'uploads/' ) ) {
		return esc_url_raw( home_url( '/wp-content/' . ltrim( $value, '/' ) ) );
	}

	if ( 0 === strpos( $value, '/' ) ) {
		return esc_url_raw( home_url( $value ) );
	}

	$uploads = wp_get_upload_dir();
	if ( ! empty( $uploads['baseurl'] ) ) {
		return esc_url_raw( trailingslashit( (string) $uploads['baseurl'] ) . ltrim( $value, '/' ) );
	}

	return esc_url_raw( $value );
}

function cavinx_auth_portal_import_get_nested( $source, $path, $default = null ) {
	if ( ! is_array( $source ) ) {
		return $default;
	}

	$current = $source;
	foreach ( explode( '.', (string) $path ) as $segment ) {
		$segment = (string) $segment;
		if ( '' === $segment ) {
			continue;
		}
		if ( ! is_array( $current ) || ! array_key_exists( $segment, $current ) ) {
			return $default;
		}
		$current = $current[ $segment ];
	}

	return $current;
}

function cavinx_auth_portal_import_parse_numeric( $value, $default = 0.0 ) {
	if ( is_numeric( $value ) ) {
		return (float) $value;
	}

	if ( is_string( $value ) ) {
		if ( preg_match( '/-?[0-9]+(?:\.[0-9]+)?/', $value, $matches ) ) {
			return (float) $matches[0];
		}
	}

	return (float) $default;
}

function cavinx_auth_portal_import_px_to_percent( $px, $dimension, $fallback = 0.0 ) {
	$dimension_value = cavinx_auth_portal_import_parse_numeric( $dimension, 0.0 );
	if ( $dimension_value <= 0 ) {
		$percent = (float) $fallback;
	} else {
		$percent = ( (float) $px / $dimension_value ) * 100;
	}

	$formatted = rtrim( rtrim( sprintf( '%.2F', $percent ), '0' ), '.' );
	if ( '' === $formatted || '-0' === $formatted ) {
		$formatted = '0';
	}

	return $formatted . '%';
}

function cavinx_auth_portal_import_ms_to_seconds( $milliseconds, $fallback = '0s' ) {
	$ms = cavinx_auth_portal_import_parse_numeric( $milliseconds, 0 );
	if ( ! is_finite( $ms ) || $ms < 0 ) {
		return $fallback;
	}

	$seconds = $ms / 1000;
	$formatted = rtrim( rtrim( sprintf( '%.3F', $seconds ), '0' ), '.' );
	if ( '' === $formatted || '-0' === $formatted ) {
		$formatted = '0';
	}

	return $formatted . 's';
}

function cavinx_auth_portal_import_delete_tree( $path ) {
	$path = (string) $path;
	if ( '' === $path || ! file_exists( $path ) ) {
		return;
	}

	if ( is_file( $path ) || is_link( $path ) ) {
		@unlink( $path );
		return;
	}

	$items = scandir( $path );
	if ( ! is_array( $items ) ) {
		@rmdir( $path );
		return;
	}

	foreach ( $items as $item ) {
		if ( '.' === $item || '..' === $item ) {
			continue;
		}
		cavinx_auth_portal_import_delete_tree( trailingslashit( $path ) . $item );
	}

	@rmdir( $path );
}

function cavinx_auth_portal_import_extract_zip_safe( $zip_path, $extract_dir ) {
	if ( ! class_exists( 'ZipArchive' ) ) {
		return new WP_Error( 'zip_not_available', __( 'ZIP extension is not available on this server.', 'cavinx-auth-portal' ) );
	}

	$zip = new ZipArchive();
	$open_result = $zip->open( $zip_path );
	if ( true !== $open_result ) {
		return new WP_Error( 'zip_open_failed', __( 'Unable to open ZIP archive.', 'cavinx-auth-portal' ) );
	}

	if ( ! wp_mkdir_p( $extract_dir ) ) {
		$zip->close();
		return new WP_Error( 'zip_extract_dir_failed', __( 'Unable to prepare extraction directory.', 'cavinx-auth-portal' ) );
	}

	for ( $index = 0; $index < $zip->numFiles; $index++ ) {
		$entry_name = $zip->getNameIndex( $index );
		if ( false === $entry_name ) {
			continue;
		}

		$entry_name = str_replace( '\\', '/', (string) $entry_name );
		$entry_name = ltrim( $entry_name, '/' );
		if ( '' === $entry_name ) {
			continue;
		}

		if ( preg_match( '#(^|/)\.\.(?:/|$)#', $entry_name ) ) {
			continue;
		}

		$target_path = trailingslashit( $extract_dir ) . $entry_name;
		if ( '/' === substr( $entry_name, -1 ) ) {
			wp_mkdir_p( $target_path );
			continue;
		}

		$target_dir = dirname( $target_path );
		if ( ! wp_mkdir_p( $target_dir ) ) {
			$zip->close();
			return new WP_Error( 'zip_extract_write_failed', __( 'Unable to create extracted file directory.', 'cavinx-auth-portal' ) );
		}

		$source_stream = $zip->getStream( $entry_name );
		if ( ! $source_stream ) {
			continue;
		}

		$target_stream = @fopen( $target_path, 'wb' );
		if ( ! $target_stream ) {
			fclose( $source_stream );
			$zip->close();
			return new WP_Error( 'zip_extract_write_failed', __( 'Unable to write extracted file.', 'cavinx-auth-portal' ) );
		}

		while ( ! feof( $source_stream ) ) {
			$chunk = fread( $source_stream, 8192 );
			if ( false === $chunk ) {
				break;
			}
			fwrite( $target_stream, $chunk );
		}

		fclose( $source_stream );
		fclose( $target_stream );
	}

	$zip->close();
	return true;
}

function cavinx_auth_portal_import_find_slider_file( $extract_dir ) {
	$extract_dir = rtrim( (string) $extract_dir, '/\\' );
	if ( '' === $extract_dir || ! is_dir( $extract_dir ) ) {
		return '';
	}

	$candidates = array(
		$extract_dir . '/slider_export.txt',
		$extract_dir . '/slider_export.json',
	);

	foreach ( $candidates as $candidate ) {
		if ( is_file( $candidate ) ) {
			return $candidate;
		}
	}

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $extract_dir, FilesystemIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::SELF_FIRST
	);

	foreach ( $iterator as $item ) {
		if ( ! $item->isFile() ) {
			continue;
		}
		$filename = strtolower( (string) $item->getFilename() );
		if ( in_array( $filename, array( 'slider_export.txt', 'slider_export.json' ), true ) ) {
			return $item->getPathname();
		}
	}

	return '';
}

function cavinx_auth_portal_import_copy_assets_to_uploads( $extract_dir ) {
	$uploads = wp_get_upload_dir();
	$baseurl = isset( $uploads['baseurl'] ) ? (string) $uploads['baseurl'] : '';
	$basedir = isset( $uploads['basedir'] ) ? (string) $uploads['basedir'] : '';

	$result = array(
		'copied' => 0,
		'map'    => array(),
	);

	if ( '' === $baseurl || '' === $basedir || ! is_dir( $extract_dir ) ) {
		return $result;
	}

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $extract_dir, FilesystemIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::LEAVES_ONLY
	);

	foreach ( $iterator as $item ) {
		if ( ! $item->isFile() ) {
			continue;
		}

		$absolute_path = str_replace( '\\', '/', (string) $item->getPathname() );
		$relative_path = ltrim( str_replace( '\\', '/', substr( $absolute_path, strlen( rtrim( $extract_dir, '/\\' ) ) ) ), '/' );
		$relative_low  = strtolower( $relative_path );
		$target_rel    = '';

		if ( 0 === strpos( $relative_low, 'images/uploads/' ) ) {
			$target_rel = substr( $relative_path, strlen( 'images/uploads/' ) );
		} elseif ( 0 === strpos( $relative_low, 'wp-content/uploads/' ) ) {
			$target_rel = substr( $relative_path, strlen( 'wp-content/uploads/' ) );
		} elseif ( 0 === strpos( $relative_low, 'uploads/' ) ) {
			$target_rel = substr( $relative_path, strlen( 'uploads/' ) );
		}

		$target_rel = ltrim( (string) $target_rel, '/' );
		if ( '' === $target_rel ) {
			continue;
		}

		$target_abs = trailingslashit( $basedir ) . $target_rel;
		if ( ! wp_mkdir_p( dirname( $target_abs ) ) ) {
			continue;
		}

		if ( ! file_exists( $target_abs ) ) {
			if ( @copy( $absolute_path, $target_abs ) ) {
				$result['copied']++;
			}
		}

		$target_url = trailingslashit( $baseurl ) . str_replace( '\\', '/', ltrim( $target_rel, '/' ) );
		$lookup_keys = array(
			strtolower( $relative_path ),
			strtolower( ltrim( $relative_path, '/' ) ),
			strtolower( '/images/uploads/' . ltrim( $target_rel, '/' ) ),
			strtolower( 'images/uploads/' . ltrim( $target_rel, '/' ) ),
			strtolower( '/uploads/' . ltrim( $target_rel, '/' ) ),
			strtolower( 'uploads/' . ltrim( $target_rel, '/' ) ),
			strtolower( '/wp-content/uploads/' . ltrim( $target_rel, '/' ) ),
			strtolower( 'wp-content/uploads/' . ltrim( $target_rel, '/' ) ),
		);
		foreach ( $lookup_keys as $lookup_key ) {
			$result['map'][ $lookup_key ] = $target_url;
		}
	}

	return $result;
}

function cavinx_auth_portal_import_resolve_asset_url( $raw_value, $asset_map = array() ) {
	$value = trim( (string) $raw_value );
	if ( '' === $value ) {
		return '';
	}

	if ( preg_match( '#^https?://#i', $value ) ) {
		return esc_url_raw( $value );
	}

	$normalized = ltrim( str_replace( '\\', '/', $value ), '/' );
	$lookup = array(
		strtolower( $value ),
		strtolower( '/' . $normalized ),
		strtolower( $normalized ),
	);

	if ( 0 === strpos( $normalized, 'wp-content/uploads/' ) ) {
		$lookup[] = strtolower( '/uploads/' . substr( $normalized, strlen( 'wp-content/uploads/' ) ) );
		$lookup[] = strtolower( 'uploads/' . substr( $normalized, strlen( 'wp-content/uploads/' ) ) );
	}

	if ( 0 === strpos( $normalized, 'images/uploads/' ) ) {
		$lookup[] = strtolower( '/uploads/' . substr( $normalized, strlen( 'images/uploads/' ) ) );
		$lookup[] = strtolower( 'uploads/' . substr( $normalized, strlen( 'images/uploads/' ) ) );
	}

	foreach ( $lookup as $key ) {
		if ( isset( $asset_map[ $key ] ) && '' !== (string) $asset_map[ $key ] ) {
			return esc_url_raw( (string) $asset_map[ $key ] );
		}
	}

	return cavinx_auth_portal_resolve_asset_url( $value );
}

function cavinx_auth_portal_import_map_slider_payload( $slider_payload, $asset_map = array() ) {
	if ( ! is_array( $slider_payload ) ) {
		return new WP_Error( 'invalid_slider_payload', __( 'Invalid scene package payload.', 'cavinx-auth-portal' ) );
	}

	$slides = isset( $slider_payload['slides'] ) && is_array( $slider_payload['slides'] ) ? $slider_payload['slides'] : array();
	$first_slide = ! empty( $slides ) && is_array( $slides[0] ) ? $slides[0] : array();
	$layer_pool = isset( $first_slide['layers'] ) && is_array( $first_slide['layers'] ) ? $first_slide['layers'] : array();

	$stage_w = (int) cavinx_auth_portal_import_parse_numeric( cavinx_auth_portal_import_get_nested( $slider_payload, 'params.size.width.d', 1240 ), 1240 );
	$stage_h = (int) cavinx_auth_portal_import_parse_numeric( cavinx_auth_portal_import_get_nested( $slider_payload, 'params.size.height.d', 768 ), 768 );

	$project_name = sanitize_text_field( (string) ( $slider_payload['title'] ?? __( 'Imported module', 'cavinx-auth-portal' ) ) );
	if ( '' === $project_name ) {
		$project_name = __( 'Imported module', 'cavinx-auth-portal' );
	}

	$bg_image = cavinx_auth_portal_import_resolve_asset_url(
		(string) cavinx_auth_portal_import_get_nested( $first_slide, 'params.bg.image', '' ),
		$asset_map
	);

	$scene = cavinx_auth_portal_sanitize_scene_settings(
		array(
			'bg_image'    => $bg_image,
			'card_align'  => 'center',
			'title'       => $project_name,
			'subtitle'    => '',
			'footer_text' => '',
			'stage_w'     => $stage_w,
			'stage_h'     => $stage_h,
			'show_layers' => 1,
		)
	);

	$layers = array();
	$idx    = 1;
	foreach ( $layer_pool as $layer_key => $layer_data ) {
		if ( ! is_array( $layer_data ) ) {
			continue;
		}

		$image_url = cavinx_auth_portal_import_resolve_asset_url(
			(string) cavinx_auth_portal_import_get_nested( $layer_data, 'media.imageUrl', '' ),
			$asset_map
		);

		if ( '' === $image_url ) {
			$image_url = cavinx_auth_portal_import_resolve_asset_url(
				(string) cavinx_auth_portal_import_get_nested( $layer_data, 'params.bg.image', '' ),
				$asset_map
			);
		}

		if ( '' === $image_url ) {
			continue;
		}

		$name = sanitize_text_field( (string) ( $layer_data['alias'] ?? '' ) );
		if ( '' === $name ) {
			$name = sanitize_text_field( (string) ( $layer_data['text'] ?? '' ) );
		}
		if ( '' === $name ) {
			$name = sprintf( 'Layer %d', $idx );
		}

		$id = sanitize_key( (string) ( $layer_data['uid'] ?? $layer_key ) );
		if ( '' === $id ) {
			$id = sanitize_key( uniqid( 'layer_', true ) );
		}

		$x_px = cavinx_auth_portal_import_parse_numeric(
			cavinx_auth_portal_import_get_nested(
				$layer_data,
				'position.x.d.v',
				cavinx_auth_portal_import_get_nested( $layer_data, 'position.x.d', 0 )
			),
			0
		);
		$y_px = cavinx_auth_portal_import_parse_numeric(
			cavinx_auth_portal_import_get_nested(
				$layer_data,
				'position.y.d.v',
				cavinx_auth_portal_import_get_nested( $layer_data, 'position.y.d', 0 )
			),
			0
		);
		$w_px = cavinx_auth_portal_import_parse_numeric(
			cavinx_auth_portal_import_get_nested(
				$layer_data,
				'size.width.d.v',
				cavinx_auth_portal_import_get_nested( $layer_data, 'size.width.d', 0 )
			),
			0
		);

		if ( $w_px <= 0 ) {
			$w_px = cavinx_auth_portal_import_parse_numeric( cavinx_auth_portal_import_get_nested( $layer_data, 'size.originalWidth', 0 ), 0 );
		}

		$z_index = (int) cavinx_auth_portal_import_parse_numeric(
			cavinx_auth_portal_import_get_nested(
				$layer_data,
				'position.zIndex',
				cavinx_auth_portal_import_get_nested( $layer_data, 'group.groupOrder', 2 )
			),
			2
		);

		$start_ms = cavinx_auth_portal_import_parse_numeric(
			cavinx_auth_portal_import_get_nested( $layer_data, 'timeline.frames.frame_1.timeline.start', 0 ),
			0
		);
		$duration_ms = cavinx_auth_portal_import_parse_numeric(
			cavinx_auth_portal_import_get_nested(
				$layer_data,
				'timeline.frames.frame_1.timeline.speed',
				cavinx_auth_portal_import_get_nested( $layer_data, 'timeline.frames.frame_1.timeline.frameLength', 0 )
			),
			0
		);

		if ( $start_ms <= 0 ) {
			$frame_order = cavinx_auth_portal_import_get_nested( $layer_data, 'timeline.frameOrder', array() );
			if ( is_array( $frame_order ) ) {
				foreach ( $frame_order as $frame_row ) {
					if ( ! is_array( $frame_row ) ) {
						continue;
					}
					if ( isset( $frame_row['id'] ) && 'frame_1' === (string) $frame_row['id'] ) {
						$start_ms = cavinx_auth_portal_import_parse_numeric( $frame_row['start'] ?? 0, 0 );
						break;
					}
				}
			}
		}

		if ( $duration_ms <= 0 ) {
			$duration_ms = 16000;
		}

		$opacity = cavinx_auth_portal_import_parse_numeric(
			cavinx_auth_portal_import_get_nested(
				$layer_data,
				'idle.opacity.d.v',
				cavinx_auth_portal_import_get_nested( $layer_data, 'idle.opacity', 1 )
			),
			1
		);
		if ( $opacity > 1 && $opacity <= 100 ) {
			$opacity = $opacity / 100;
		}
		$opacity = max( 0, min( 1, $opacity ) );

		$range = cavinx_auth_portal_import_parse_numeric(
			cavinx_auth_portal_import_get_nested(
				$layer_data,
				'timeline.loop.frame_999.x',
				cavinx_auth_portal_import_get_nested( $layer_data, 'timeline.loop.frame_0.x', 24 )
			),
			24
		);
		if ( $range <= 0 ) {
			$range = 24;
		}

		$is_hidden = 0;
		$visible_state = cavinx_auth_portal_import_get_nested( $layer_data, 'visibility.visible', null );
		if ( null !== $visible_state && false === (bool) $visible_state ) {
			$is_hidden = 1;
		}

		$has_loop = cavinx_auth_portal_import_get_nested( $layer_data, 'timeline.loop', array() );
		$layers[] = array(
			'id'             => $id,
			'name'           => $name,
			'type'           => 'image',
			'image'          => $image_url,
			'x'              => cavinx_auth_portal_import_px_to_percent( $x_px, $scene['stage_w'], 0 ),
			'y'              => cavinx_auth_portal_import_px_to_percent( $y_px, $scene['stage_h'], 0 ),
			'w'              => cavinx_auth_portal_import_px_to_percent( $w_px, $scene['stage_w'], 36 ),
			'opacity'        => (string) $opacity,
			'z'              => $z_index,
			'range'          => rtrim( rtrim( sprintf( '%.2F', $range ), '0' ), '.' ) . 'px',
			'start'          => cavinx_auth_portal_import_ms_to_seconds( $start_ms, '0s' ),
			'duration'       => cavinx_auth_portal_import_ms_to_seconds( $duration_ms, '16s' ),
			'float'          => is_array( $has_loop ) && ! empty( $has_loop ) ? 1 : 0,
			'hidden'         => $is_hidden,
			'locked'         => 0,
			'accent'         => '#7e60b2',
			'accent_enabled' => 0,
			'anim_effect'    => 'slide',
			'anim_direction' => 'none',
			'anim_speed'     => 'normal',
			'anim_easing'    => 'ease-in-out',
			'anim_delay'     => '0ms',
			'anim_duration'  => '800ms',
		);
		$idx++;
	}

	$layers = cavinx_auth_portal_sanitize_layers( $layers );
	$now_ms = (int) round( microtime( true ) * 1000 );
	$project_id = sanitize_key( uniqid( 'project_', true ) );

	return array(
		'type'          => 'cavinx_auth_visualizer_project',
		'exported_at'   => gmdate( 'c' ),
		'plugin_version'=> CAVINX_AUTH_PORTAL_VERSION,
		'project'       => array(
			'id'         => $project_id,
			'name'       => $project_name,
			'created_at' => $now_ms,
			'updated_at' => $now_ms,
			'snapshot'   => array(
				'scene'  => $scene,
				'layers' => $layers,
			),
		),
		'stats'         => array(
			'layers_mapped' => count( $layers ),
			'stage_w'       => (int) $scene['stage_w'],
			'stage_h'       => (int) $scene['stage_h'],
		),
	);
}

function cavinx_auth_portal_ajax_import_slider_zip() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'You are not allowed to import ZIP files.', 'cavinx-auth-portal' ),
			),
			403
		);
	}

	check_ajax_referer( 'cavinx_auth_import_zip', 'nonce' );

	if ( empty( $_FILES['import_zip'] ) || ! is_array( $_FILES['import_zip'] ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'No ZIP file received.', 'cavinx-auth-portal' ),
			),
			400
		);
	}

	$file = $_FILES['import_zip']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$error_code = isset( $file['error'] ) ? (int) $file['error'] : UPLOAD_ERR_NO_FILE;
	if ( UPLOAD_ERR_OK !== $error_code ) {
		wp_send_json_error(
			array(
				'message' => __( 'Upload failed. Please try again.', 'cavinx-auth-portal' ),
			),
			400
		);
	}

	$filename = isset( $file['name'] ) ? sanitize_file_name( (string) $file['name'] ) : 'import.zip';
	if ( ! preg_match( '/\.zip$/i', $filename ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Only ZIP files are supported for this import.', 'cavinx-auth-portal' ),
			),
			400
		);
	}

	$tmp_uploaded = isset( $file['tmp_name'] ) ? (string) $file['tmp_name'] : '';
	if ( '' === $tmp_uploaded || ! is_uploaded_file( $tmp_uploaded ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Invalid uploaded file.', 'cavinx-auth-portal' ),
			),
			400
		);
	}

	$upload_dir = wp_get_upload_dir();
	$base_dir = isset( $upload_dir['basedir'] ) ? (string) $upload_dir['basedir'] : '';
	if ( '' === $base_dir ) {
		wp_send_json_error(
			array(
				'message' => __( 'Uploads directory is not available.', 'cavinx-auth-portal' ),
			),
			500
		);
	}

	$temp_root = trailingslashit( $base_dir ) . 'cavinx-auth-imports-temp';
	if ( ! wp_mkdir_p( $temp_root ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Unable to create temporary import directory.', 'cavinx-auth-portal' ),
			),
			500
		);
	}

	$token       = sanitize_key( uniqid( 'zip_', true ) );
	$zip_path    = trailingslashit( $temp_root ) . $token . '.zip';
	$extract_dir = trailingslashit( $temp_root ) . 'extract-' . $token;

	if ( ! @move_uploaded_file( $tmp_uploaded, $zip_path ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Unable to move uploaded ZIP file.', 'cavinx-auth-portal' ),
			),
			500
		);
	}

	$extract_result = cavinx_auth_portal_import_extract_zip_safe( $zip_path, $extract_dir );
	if ( is_wp_error( $extract_result ) ) {
		@unlink( $zip_path );
		cavinx_auth_portal_import_delete_tree( $extract_dir );
		wp_send_json_error(
			array(
				'message' => $extract_result->get_error_message(),
			),
			500
		);
	}

	$slider_file = cavinx_auth_portal_import_find_slider_file( $extract_dir );
	if ( '' === $slider_file ) {
		@unlink( $zip_path );
		cavinx_auth_portal_import_delete_tree( $extract_dir );
		wp_send_json_error(
			array(
				'message' => __( 'Required scene manifest was not found in this ZIP.', 'cavinx-auth-portal' ),
			),
			400
		);
	}

	$slider_raw = file_get_contents( $slider_file );
	if ( false === $slider_raw ) {
		@unlink( $zip_path );
		cavinx_auth_portal_import_delete_tree( $extract_dir );
		wp_send_json_error(
			array(
				'message' => __( 'Unable to read the scene manifest file.', 'cavinx-auth-portal' ),
			),
			500
		);
	}

	$slider_raw = preg_replace( '/^\xEF\xBB\xBF/', '', (string) $slider_raw );
	$slider_payload = json_decode( (string) $slider_raw, true );
	if ( ! is_array( $slider_payload ) ) {
		@unlink( $zip_path );
		cavinx_auth_portal_import_delete_tree( $extract_dir );
		wp_send_json_error(
			array(
				'message' => __( 'Invalid scene manifest format. JSON expected.', 'cavinx-auth-portal' ),
			),
			400
		);
	}

	$asset_result = cavinx_auth_portal_import_copy_assets_to_uploads( $extract_dir );
	$mapped_payload = cavinx_auth_portal_import_map_slider_payload(
		$slider_payload,
		is_array( $asset_result['map'] ?? null ) ? $asset_result['map'] : array()
	);

	@unlink( $zip_path );
	cavinx_auth_portal_import_delete_tree( $extract_dir );

	if ( is_wp_error( $mapped_payload ) ) {
		wp_send_json_error(
			array(
				'message' => $mapped_payload->get_error_message(),
			),
			400
		);
	}

	$copied_files = (int) ( $asset_result['copied'] ?? 0 );
	$layers_mapped = (int) cavinx_auth_portal_import_get_nested( $mapped_payload, 'stats.layers_mapped', 0 );

	wp_send_json_success(
		array(
			'payload' => $mapped_payload,
			'message' => sprintf(
				/* translators: 1: number of layers mapped, 2: number of media files copied. */
				__( 'ZIP imported: %1$d layer(s) mapped, %2$d media file(s) prepared.', 'cavinx-auth-portal' ),
				$layers_mapped,
				$copied_files
			),
		)
	);
}

function cavinx_auth_portal_sanitize_layers( $raw_layers ) {
	if ( ! is_array( $raw_layers ) ) {
		return array();
	}

	$layers = array();
	$anim_defaults = cavinx_auth_portal_animation_defaults();
	$anim_choices  = cavinx_auth_portal_animation_choices();

	foreach ( $raw_layers as $raw_layer ) {
		if ( ! is_array( $raw_layer ) ) {
			continue;
		}

		$id         = sanitize_key( (string) ( $raw_layer['id'] ?? '' ) );
		$name       = sanitize_text_field( (string) ( $raw_layer['name'] ?? '' ) );
		$image      = cavinx_auth_portal_resolve_asset_url( (string) ( $raw_layer['image'] ?? '' ) );
		$x          = cavinx_auth_portal_sanitize_css_dimension( (string) ( $raw_layer['x'] ?? '50%' ), '50%' );
		$y          = cavinx_auth_portal_sanitize_css_dimension( (string) ( $raw_layer['y'] ?? '50%' ), '50%' );
		$w          = cavinx_auth_portal_sanitize_css_dimension( (string) ( $raw_layer['w'] ?? '36%' ), '36%' );
		$opacity    = cavinx_auth_portal_sanitize_css_number( (string) ( $raw_layer['opacity'] ?? '1' ), '1' );
		$z          = (int) ( $raw_layer['z'] ?? 2 );
		$range      = cavinx_auth_portal_sanitize_css_dimension( (string) ( $raw_layer['range'] ?? '24px' ), '24px' );
		$start      = cavinx_auth_portal_sanitize_time_value( (string) ( $raw_layer['start'] ?? '0s' ), '0s' );
		$duration   = cavinx_auth_portal_sanitize_time_value( (string) ( $raw_layer['duration'] ?? '16s' ), '16s' );
		$float      = ! empty( $raw_layer['float'] ) ? 1 : 0;
		$hidden     = ! empty( $raw_layer['hidden'] ) ? 1 : 0;
		$locked     = ! empty( $raw_layer['locked'] ) ? 1 : 0;
		$accent     = cavinx_auth_portal_sanitize_layer_accent( (string) ( $raw_layer['accent'] ?? '#7e60b2' ) );
		$accent_on  = ! empty( $raw_layer['accent_enabled'] ) ? 1 : 0;
		$type       = cavinx_auth_portal_sanitize_layer_type( $raw_layer['type'] ?? 'image' );
		$anim_effect = cavinx_auth_portal_sanitize_animation_choice(
			$raw_layer['anim_effect'] ?? $anim_defaults['anim_effect'],
			$anim_choices['effect'],
			$anim_defaults['anim_effect']
		);
		$anim_direction = cavinx_auth_portal_sanitize_animation_choice(
			$raw_layer['anim_direction'] ?? $anim_defaults['anim_direction'],
			$anim_choices['direction'],
			$anim_defaults['anim_direction']
		);
		$anim_speed = cavinx_auth_portal_sanitize_animation_choice(
			$raw_layer['anim_speed'] ?? $anim_defaults['anim_speed'],
			$anim_choices['speed'],
			$anim_defaults['anim_speed']
		);
		$anim_easing = cavinx_auth_portal_sanitize_animation_choice(
			$raw_layer['anim_easing'] ?? $anim_defaults['anim_easing'],
			$anim_choices['easing'],
			$anim_defaults['anim_easing']
		);
		$anim_delay = cavinx_auth_portal_sanitize_time_value(
			(string) ( $raw_layer['anim_delay'] ?? $anim_defaults['anim_delay'] ),
			$anim_defaults['anim_delay']
		);
		$anim_duration = cavinx_auth_portal_sanitize_time_value(
			(string) ( $raw_layer['anim_duration'] ?? $anim_defaults['anim_duration'] ),
			$anim_defaults['anim_duration']
		);

		if ( '' === $id ) {
			$id = sanitize_key( uniqid( 'layer_' ) );
		}

		$layers[] = array(
			'id'       => $id,
			'name'     => '' !== $name ? $name : 'Layer',
			'type'     => $type,
			'image'    => $image,
			'x'        => $x,
			'y'        => $y,
			'w'        => $w,
			'opacity'  => $opacity,
			'z'        => $z,
			'range'    => $range,
			'start'    => $start,
			'duration' => $duration,
			'float'    => $float,
			'hidden'   => $hidden,
			'locked'   => $locked,
			'accent'   => $accent,
			'accent_enabled' => $accent_on,
			'anim_effect'    => $anim_effect,
			'anim_direction' => $anim_direction,
			'anim_speed'     => $anim_speed,
			'anim_easing'    => $anim_easing,
			'anim_delay'     => $anim_delay,
			'anim_duration'  => $anim_duration,
		);
	}

	return array_values( $layers );
}

function cavinx_auth_portal_get_layers() {
	$layers = get_option( CAVINX_AUTH_PORTAL_LAYERS_OPTION, array() );
	return cavinx_auth_portal_sanitize_layers( $layers );
}

function cavinx_auth_portal_sanitize_project_snapshot( $raw_snapshot ) {
	$safe_snapshot = is_array( $raw_snapshot ) ? $raw_snapshot : array();
	$scene         = cavinx_auth_portal_sanitize_scene_settings( $safe_snapshot['scene'] ?? array() );
	$layers        = cavinx_auth_portal_sanitize_layers( $safe_snapshot['layers'] ?? array() );

	$slides_source = is_array( $safe_snapshot['slides'] ?? null ) ? $safe_snapshot['slides'] : array();
	$slides        = array();
	$used_ids      = array();

	foreach ( $slides_source as $index => $raw_slide ) {
		if ( ! is_array( $raw_slide ) ) {
			continue;
		}

		$slide_id = sanitize_key( (string) ( $raw_slide['id'] ?? '' ) );
		if ( '' === $slide_id || isset( $used_ids[ $slide_id ] ) ) {
			$slide_id = sanitize_key( uniqid( 'slide_', true ) );
		}
		$used_ids[ $slide_id ] = true;

		$slide_name = sanitize_text_field( (string) ( $raw_slide['name'] ?? '' ) );
		if ( '' === $slide_name ) {
			$slide_name = sprintf( 'Slide %d', (int) $index + 1 );
		}

		$slide_visible = isset( $raw_slide['visible'] ) ? ( ! empty( $raw_slide['visible'] ) ? 1 : 0 ) : 1;
		$slide_payload = is_array( $raw_slide['snapshot'] ?? null ) ? $raw_slide['snapshot'] : $raw_slide;

		$slide_scene  = cavinx_auth_portal_sanitize_scene_settings( $slide_payload['scene'] ?? $scene );
		$slide_layers = cavinx_auth_portal_sanitize_layers( $slide_payload['layers'] ?? $layers );
		if ( empty( $slide_layers ) ) {
			$slide_layers = $layers;
		}

		$slides[] = array(
			'id'      => $slide_id,
			'name'    => $slide_name,
			'visible' => $slide_visible,
			'snapshot' => array(
				'scene'  => $slide_scene,
				'layers' => $slide_layers,
			),
		);
	}

	if ( empty( $slides ) ) {
		$slides[] = array(
			'id'      => sanitize_key( uniqid( 'slide_', true ) ),
			'name'    => 'Slide 1',
			'visible' => 1,
			'snapshot' => array(
				'scene'  => $scene,
				'layers' => $layers,
			),
		);
	}

	$active_slide_id = sanitize_key( (string) ( $safe_snapshot['active_slide_id'] ?? '' ) );
	$active_slide    = null;

	foreach ( $slides as $slide ) {
		if ( $active_slide_id === (string) ( $slide['id'] ?? '' ) ) {
			$active_slide = $slide;
			break;
		}
	}

	if ( ! $active_slide ) {
		$active_slide_id = (string) ( $slides[0]['id'] ?? '' );
		$active_slide    = $slides[0];
	}

	return array(
		'scene'           => cavinx_auth_portal_sanitize_scene_settings( $active_slide['snapshot']['scene'] ?? $scene ),
		'layers'          => cavinx_auth_portal_sanitize_layers( $active_slide['snapshot']['layers'] ?? $layers ),
		'slides'          => $slides,
		'active_slide_id' => $active_slide_id,
	);
}

function cavinx_auth_portal_sanitize_saved_projects( $raw_projects ) {
	if ( ! is_array( $raw_projects ) ) {
		return array();
	}

	$projects = array();
	$used_ids = array();
	$limit    = 120;
	$now_ms   = (int) round( microtime( true ) * 1000 );

	foreach ( $raw_projects as $raw_project ) {
		if ( ! is_array( $raw_project ) ) {
			continue;
		}

		$project_id = sanitize_key( (string) ( $raw_project['id'] ?? '' ) );
		if ( '' === $project_id || isset( $used_ids[ $project_id ] ) ) {
			$project_id = sanitize_key( uniqid( 'proj_', true ) );
		}
		$used_ids[ $project_id ] = true;

		$project_name = sanitize_text_field( (string) ( $raw_project['name'] ?? '' ) );
		if ( '' === $project_name ) {
			$project_name = __( 'Untitled project', 'cavinx-auth-portal' );
		}

		$created_at = isset( $raw_project['created_at'] ) ? (int) $raw_project['created_at'] : $now_ms;
		$updated_at = isset( $raw_project['updated_at'] ) ? (int) $raw_project['updated_at'] : $created_at;
		if ( $created_at <= 0 ) {
			$created_at = $now_ms;
		}
		if ( $updated_at <= 0 ) {
			$updated_at = $created_at;
		}

		$raw_snapshot = is_array( $raw_project['snapshot'] ?? null )
			? $raw_project['snapshot']
			: array(
				'scene'           => $raw_project['scene'] ?? array(),
				'layers'          => $raw_project['layers'] ?? array(),
				'slides'          => $raw_project['slides'] ?? array(),
				'active_slide_id' => $raw_project['active_slide_id'] ?? '',
			);

		$projects[] = array(
			'id'         => $project_id,
			'name'       => $project_name,
			'created_at' => $created_at,
			'updated_at' => $updated_at,
			'snapshot'   => cavinx_auth_portal_sanitize_project_snapshot( $raw_snapshot ),
		);
	}

	usort(
		$projects,
		static function ( $left, $right ) {
			$left_updated  = isset( $left['updated_at'] ) ? (int) $left['updated_at'] : 0;
			$right_updated = isset( $right['updated_at'] ) ? (int) $right['updated_at'] : 0;
			return $right_updated <=> $left_updated;
		}
	);

	return array_slice( array_values( $projects ), 0, $limit );
}

function cavinx_auth_portal_get_saved_projects() {
	$projects = get_option( CAVINX_AUTH_PORTAL_PROJECTS_OPTION, array() );
	return cavinx_auth_portal_sanitize_saved_projects( $projects );
}

function cavinx_auth_portal_ajax_save_projects() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'You are not allowed to save projects.', 'cavinx-auth-portal' ),
			),
			403
		);
	}

	check_ajax_referer( 'cavinx_auth_projects_sync', 'nonce' );

	$raw_projects = array();
	if ( isset( $_POST['projects'] ) ) {
		$projects_input = wp_unslash( $_POST['projects'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( is_string( $projects_input ) ) {
			$decoded = json_decode( $projects_input, true );
			if ( is_array( $decoded ) ) {
				$raw_projects = $decoded;
			}
		} elseif ( is_array( $projects_input ) ) {
			$raw_projects = $projects_input;
		}
	}

	$projects = cavinx_auth_portal_sanitize_saved_projects( $raw_projects );
	update_option( CAVINX_AUTH_PORTAL_PROJECTS_OPTION, $projects, false );

	wp_send_json_success(
		array(
			'projects'   => $projects,
			'count'      => count( $projects ),
			'updated_at' => (int) round( microtime( true ) * 1000 ),
		)
	);
}

function cavinx_auth_portal_render_layers_markup( $layers ) {
	if ( empty( $layers ) || ! is_array( $layers ) ) {
		return '';
	}

	ob_start();
	?>
	<div class="cavinx-auth-native-scene__layers" aria-hidden="true">
		<?php foreach ( $layers as $layer ) : ?>
			<?php
			if ( ! empty( $layer['hidden'] ) || '' === trim( (string) ( $layer['image'] ?? '' ) ) ) {
				continue;
			}

			$classes = 'cavinx-auth-native-layer';
			if ( empty( $layer['float'] ) ) {
				$classes .= ' cavinx-auth-native-layer--no-float';
			}
			$classes .= ' cavinx-auth-native-layer--effect-' . sanitize_html_class( (string) $layer['anim_effect'] );
			$classes .= ' cavinx-auth-native-layer--direction-' . sanitize_html_class( (string) $layer['anim_direction'] );
			$classes .= ' cavinx-auth-native-layer--speed-' . sanitize_html_class( (string) $layer['anim_speed'] );

			$style = sprintf(
				'--cavinx-layer-image:url(\'%1$s\');--cavinx-layer-x:%2$s;--cavinx-layer-y:%3$s;--cavinx-layer-w:%4$s;--cavinx-layer-opacity:%5$s;--cavinx-layer-z:%6$d;--cavinx-layer-range:%7$s;--cavinx-layer-start:%8$s;--cavinx-layer-duration:%9$s;--cavinx-anim-delay:%10$s;--cavinx-anim-duration:%11$s;--cavinx-anim-easing:%12$s;',
				esc_url( (string) $layer['image'] ),
				esc_attr( (string) $layer['x'] ),
				esc_attr( (string) $layer['y'] ),
				esc_attr( (string) $layer['w'] ),
				esc_attr( (string) $layer['opacity'] ),
				(int) $layer['z'],
				esc_attr( (string) $layer['range'] ),
				esc_attr( (string) $layer['start'] ),
				esc_attr( (string) $layer['duration'] ),
				esc_attr( (string) $layer['anim_delay'] ),
				esc_attr( (string) $layer['anim_duration'] ),
				esc_attr( (string) $layer['anim_easing'] )
			);
			?>
			<div
				class="<?php echo esc_attr( $classes ); ?>"
				style="<?php echo esc_attr( $style ); ?>"
				data-layer="<?php echo esc_attr( (string) $layer['name'] ); ?>"
				data-effect="<?php echo esc_attr( (string) $layer['anim_effect'] ); ?>"
				data-direction="<?php echo esc_attr( (string) $layer['anim_direction'] ); ?>"
				data-speed="<?php echo esc_attr( (string) $layer['anim_speed'] ); ?>"
			>
				<span class="cavinx-auth-native-layer__inner" aria-hidden="true"></span>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
	return ob_get_clean();
}

function cavinx_auth_portal_render_layer_admin_row( $index, $layer = array() ) {
	$defaults = array(
		'id'       => sanitize_key( uniqid( 'layer_' ) ),
		'name'     => 'Layer',
		'type'     => 'image',
		'image'    => '',
		'x'        => '50%',
		'y'        => '50%',
		'w'        => '36%',
		'opacity'  => '1',
		'z'        => 2,
		'range'    => '24px',
		'start'    => '0s',
		'duration' => '16s',
		'float'    => 1,
		'hidden'   => 0,
		'locked'   => 0,
		'accent'   => '#7e60b2',
		'accent_enabled' => 0,
		'anim_effect'    => 'slide',
		'anim_direction' => 'none',
		'anim_speed'     => 'normal',
		'anim_easing'    => 'ease-in-out',
		'anim_delay'     => '0ms',
		'anim_duration'  => '800ms',
	);

	$layer = wp_parse_args( $layer, $defaults );
	$layer['type'] = cavinx_auth_portal_sanitize_layer_type( $layer['type'] ?? 'image' );
	$idx   = (int) $index;
	?>
	<tr class="cavinx-layer-row <?php echo ! empty( $layer['locked'] ) ? 'is-locked' : ''; ?> <?php echo ! empty( $layer['hidden'] ) ? 'is-hidden' : ''; ?>" data-index="<?php echo esc_attr( (string) $idx ); ?>">
		<td class="cavinx-layer-order"><?php echo esc_html( (string) ( $idx + 1 ) ); ?></td>
		<td>
			<input type="hidden" name="layers[<?php echo esc_attr( (string) $idx ); ?>][id]" value="<?php echo esc_attr( (string) $layer['id'] ); ?>">
			<input type="hidden" class="cavinx-layer-start" name="layers[<?php echo esc_attr( (string) $idx ); ?>][start]" value="<?php echo esc_attr( (string) $layer['start'] ); ?>">
			<input type="hidden" class="cavinx-layer-accent" name="layers[<?php echo esc_attr( (string) $idx ); ?>][accent]" value="<?php echo esc_attr( (string) $layer['accent'] ); ?>">
			<input type="hidden" class="cavinx-layer-type" name="layers[<?php echo esc_attr( (string) $idx ); ?>][type]" value="<?php echo esc_attr( (string) $layer['type'] ); ?>">
			<input type="checkbox" class="cavinx-layer-accent-enabled" name="layers[<?php echo esc_attr( (string) $idx ); ?>][accent_enabled]" value="1" <?php checked( ! empty( $layer['accent_enabled'] ) ); ?> hidden>
			<input type="hidden" class="cavinx-layer-anim-effect" name="layers[<?php echo esc_attr( (string) $idx ); ?>][anim_effect]" value="<?php echo esc_attr( (string) $layer['anim_effect'] ); ?>">
			<input type="hidden" class="cavinx-layer-anim-direction" name="layers[<?php echo esc_attr( (string) $idx ); ?>][anim_direction]" value="<?php echo esc_attr( (string) $layer['anim_direction'] ); ?>">
			<input type="hidden" class="cavinx-layer-anim-speed" name="layers[<?php echo esc_attr( (string) $idx ); ?>][anim_speed]" value="<?php echo esc_attr( (string) $layer['anim_speed'] ); ?>">
			<input type="hidden" class="cavinx-layer-anim-easing" name="layers[<?php echo esc_attr( (string) $idx ); ?>][anim_easing]" value="<?php echo esc_attr( (string) $layer['anim_easing'] ); ?>">
			<input type="hidden" class="cavinx-layer-anim-delay" name="layers[<?php echo esc_attr( (string) $idx ); ?>][anim_delay]" value="<?php echo esc_attr( (string) $layer['anim_delay'] ); ?>">
			<input type="hidden" class="cavinx-layer-anim-duration" name="layers[<?php echo esc_attr( (string) $idx ); ?>][anim_duration]" value="<?php echo esc_attr( (string) $layer['anim_duration'] ); ?>">
			<input class="regular-text cavinx-lockable" type="text" name="layers[<?php echo esc_attr( (string) $idx ); ?>][name]" value="<?php echo esc_attr( (string) $layer['name'] ); ?>">
		</td>
		<td class="cavinx-layer-image-cell">
			<input class="regular-text cavinx-layer-image-input cavinx-lockable" type="text" name="layers[<?php echo esc_attr( (string) $idx ); ?>][image]" value="<?php echo esc_attr( (string) $layer['image'] ); ?>" placeholder="https://... or 2026/02/file.webp">
			<button type="button" class="button cavinx-auth-layer-media cavinx-lockable"><?php esc_html_e( 'Select', 'cavinx-auth-portal' ); ?></button>
		</td>
		<td><input class="small-text cavinx-lockable" type="text" name="layers[<?php echo esc_attr( (string) $idx ); ?>][x]" value="<?php echo esc_attr( (string) $layer['x'] ); ?>"></td>
		<td><input class="small-text cavinx-lockable" type="text" name="layers[<?php echo esc_attr( (string) $idx ); ?>][y]" value="<?php echo esc_attr( (string) $layer['y'] ); ?>"></td>
		<td><input class="small-text cavinx-lockable" type="text" name="layers[<?php echo esc_attr( (string) $idx ); ?>][w]" value="<?php echo esc_attr( (string) $layer['w'] ); ?>"></td>
		<td><input class="small-text cavinx-lockable" type="number" name="layers[<?php echo esc_attr( (string) $idx ); ?>][z]" value="<?php echo esc_attr( (string) $layer['z'] ); ?>" step="1"></td>
		<td><input class="small-text cavinx-lockable" type="text" name="layers[<?php echo esc_attr( (string) $idx ); ?>][opacity]" value="<?php echo esc_attr( (string) $layer['opacity'] ); ?>"></td>
		<td><input class="small-text cavinx-lockable" type="text" name="layers[<?php echo esc_attr( (string) $idx ); ?>][range]" value="<?php echo esc_attr( (string) $layer['range'] ); ?>"></td>
		<td><input class="small-text cavinx-lockable" type="text" name="layers[<?php echo esc_attr( (string) $idx ); ?>][duration]" value="<?php echo esc_attr( (string) $layer['duration'] ); ?>"></td>
		<td><label><input class="cavinx-lockable" type="checkbox" name="layers[<?php echo esc_attr( (string) $idx ); ?>][float]" value="1" <?php checked( ! empty( $layer['float'] ) ); ?>> float</label></td>
		<td><label><input class="cavinx-auth-layer-hidden" type="checkbox" name="layers[<?php echo esc_attr( (string) $idx ); ?>][hidden]" value="1" <?php checked( ! empty( $layer['hidden'] ) ); ?>> hide</label></td>
		<td><label><input class="cavinx-auth-layer-locked" type="checkbox" name="layers[<?php echo esc_attr( (string) $idx ); ?>][locked]" value="1" <?php checked( ! empty( $layer['locked'] ) ); ?>> lock</label></td>
		<td class="cavinx-layer-actions">
			<button type="button" class="button button-small cavinx-auth-layer-up">&#8593;</button>
			<button type="button" class="button button-small cavinx-auth-layer-down">&#8595;</button>
			<button type="button" class="button button-small cavinx-auth-layer-delete"><?php esc_html_e( 'Delete', 'cavinx-auth-portal' ); ?></button>
		</td>
	</tr>
	<?php
}

function cavinx_auth_portal_is_layers_admin_screen() {
	if ( ! is_admin() ) {
		return false;
	}

	if ( isset( $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$page = sanitize_key( (string) wp_unslash( $_GET['page'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( in_array( $page, array( 'cavinx-auth-layers', 'cavinx-auth-dashboard', 'cavinx-auth-settings' ), true ) ) {
			return true;
		}
	}

	if ( function_exists( 'get_current_screen' ) ) {
		$screen = get_current_screen();
		if ( $screen && is_string( $screen->id ) && false !== strpos( $screen->id, 'cavinx-auth' ) ) {
			return true;
		}
	}

	return false;
}

add_filter(
	'admin_body_class',
	function ( $classes ) {
		$page = '';
		if ( isset( $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$page = sanitize_key( (string) wp_unslash( $_GET['page'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		if ( 'cavinx-auth-layers' === $page ) {
			$classes .= ' cavinx-auth-layers-admin';
		}
		if ( 'cavinx-auth-dashboard' === $page ) {
			$classes .= ' cavinx-auth-dashboard-admin';
		}

		return $classes;
	}
);

function cavinx_auth_portal_dashboard_normalize_links( $links ) {
	$normalized = array();
	if ( ! is_array( $links ) ) {
		return $normalized;
	}

	foreach ( $links as $link ) {
		if ( ! is_array( $link ) ) {
			continue;
		}
		$label = isset( $link['label'] ) ? sanitize_text_field( (string) $link['label'] ) : '';
		$url   = isset( $link['url'] ) ? esc_url_raw( (string) $link['url'] ) : '';
		if ( '' === $label || '' === $url ) {
			continue;
		}
		$normalized[] = array(
			'label' => $label,
			'url'   => $url,
		);
	}

	return $normalized;
}

function cavinx_auth_portal_dashboard_discover_plugins() {
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}

	$all_plugins = get_plugins();
	if ( ! is_array( $all_plugins ) ) {
		return array();
	}

	$active_plugins = array_map(
		'strval',
		(array) get_option( 'active_plugins', array() )
	);
	$network_active_plugins = array();
	if ( is_multisite() ) {
		$network_active_plugins = array_map(
			'strval',
			array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) )
		);
	}

	$items = array();
	foreach ( $all_plugins as $plugin_file => $plugin_data ) {
		$plugin_file = (string) $plugin_file;
		$name        = isset( $plugin_data['Name'] ) ? trim( (string) $plugin_data['Name'] ) : '';
		$dir_name    = dirname( $plugin_file );
		$is_cavinx   = false;

		if ( '' !== $name && false !== stripos( $name, 'cavinx' ) ) {
			$is_cavinx = true;
		}
		if ( ! $is_cavinx && is_string( $dir_name ) && 0 === strpos( $dir_name, 'cavinx-' ) ) {
			$is_cavinx = true;
		}

		if ( ! $is_cavinx ) {
			continue;
		}

		$slug = $plugin_file;
		if ( is_string( $dir_name ) && '.' !== $dir_name && '' !== $dir_name ) {
			$slug = $dir_name;
		}

		$description = isset( $plugin_data['Description'] ) ? wp_strip_all_tags( (string) $plugin_data['Description'] ) : '';
		$version     = isset( $plugin_data['Version'] ) ? trim( (string) $plugin_data['Version'] ) : '';

		$items[ $plugin_file ] = array(
			'slug'        => sanitize_key( str_replace( '/', '-', (string) $slug ) ),
			'name'        => '' !== $name ? $name : $plugin_file,
			'description' => $description,
			'version'     => $version,
			'is_active'   => in_array( $plugin_file, $active_plugins, true ) || in_array( $plugin_file, $network_active_plugins, true ),
			'plugin_file' => $plugin_file,
			'links'       => array(),
		);
	}

	return $items;
}

function cavinx_auth_portal_dashboard_get_plugins() {
	$discovered = cavinx_auth_portal_dashboard_discover_plugins();
	$items      = apply_filters( 'cavinx_auth_portal_plugin_hub_items', $discovered, $discovered );
	if ( ! is_array( $items ) ) {
		$items = $discovered;
	}

	$normalized = array();
	foreach ( $items as $item_key => $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$plugin_file = isset( $item['plugin_file'] ) ? (string) $item['plugin_file'] : '';
		if ( '' === $plugin_file && is_string( $item_key ) ) {
			$plugin_file = $item_key;
		}

		$name = isset( $item['name'] ) ? trim( (string) $item['name'] ) : '';
		if ( '' === $name ) {
			$name = $plugin_file;
		}

		$normalized[] = array(
			'slug'        => sanitize_key( (string) ( $item['slug'] ?? str_replace( '/', '-', $plugin_file ) ) ),
			'name'        => sanitize_text_field( $name ),
			'description' => sanitize_text_field( (string) ( $item['description'] ?? '' ) ),
			'version'     => sanitize_text_field( (string) ( $item['version'] ?? '' ) ),
			'is_active'   => ! empty( $item['is_active'] ),
			'plugin_file' => $plugin_file,
			'links'       => cavinx_auth_portal_dashboard_normalize_links( $item['links'] ?? array() ),
		);
	}

	usort(
		$normalized,
		static function ( $a, $b ) {
			$a_active = ! empty( $a['is_active'] );
			$b_active = ! empty( $b['is_active'] );
			if ( $a_active !== $b_active ) {
				return $a_active ? -1 : 1;
			}
			return strcasecmp( (string) $a['name'], (string) $b['name'] );
		}
	);

	return $normalized;
}

function cavinx_auth_portal_dashboard_default_patch_notes() {
	return array(
		array(
			'plugin_slug' => 'cavinx-auth-portal',
			'plugin_name' => 'Cavinx Auth Portal',
			'version'     => CAVINX_AUTH_PORTAL_VERSION,
			'date'        => '2026-02-21 15:40:00',
			'title'       => __( 'Visualizer patch 2.4', 'cavinx-auth-portal' ),
			'items'       => array(
				__( 'Project Import now supports scene ZIP packages in addition to JSON snapshots.', 'cavinx-auth-portal' ),
				__( 'ZIP import reads a scene manifest, maps stage + image layers and generates native Visualizer scene/layer data.', 'cavinx-auth-portal' ),
				__( 'Imported ZIP assets are copied into WordPress uploads and automatically relinked in mapped layers.', 'cavinx-auth-portal' ),
			),
		),
		array(
			'plugin_slug' => 'cavinx-auth-portal',
			'plugin_name' => 'Cavinx Auth Portal',
			'version'     => CAVINX_AUTH_PORTAL_VERSION,
			'date'        => '2026-02-20 23:55:00',
			'title'       => __( 'Visualizer patch 2.3', 'cavinx-auth-portal' ),
			'items'       => array(
				__( 'Dashboard now includes a Module Studio section with quick-start actions.', 'cavinx-auth-portal' ),
				__( 'Added direct launch actions for blank module, template flow and manual import in Visualizer.', 'cavinx-auth-portal' ),
				__( 'Module entry points now centralize setup from dashboard to speed up scene creation.', 'cavinx-auth-portal' ),
			),
		),
		array(
			'plugin_slug' => 'cavinx-auth-portal',
			'plugin_name' => 'Cavinx Auth Portal',
			'version'     => CAVINX_AUTH_PORTAL_VERSION,
			'date'        => '2026-02-20 23:15:00',
			'title'       => __( 'Visualizer patch 2.2', 'cavinx-auth-portal' ),
			'items'       => array(
				__( 'Added Project Manager in the visualizer topbar with search, load, save and delete controls.', 'cavinx-auth-portal' ),
				__( 'Added JSON export/import flow to move existing visualizer scenes between environments.', 'cavinx-auth-portal' ),
				__( 'Project menu now keeps scene + layers snapshots for faster iteration and recovery.', 'cavinx-auth-portal' ),
			),
		),
		array(
			'plugin_slug' => 'cavinx-auth-portal',
			'plugin_name' => 'Cavinx Auth Portal',
			'version'     => CAVINX_AUTH_PORTAL_VERSION,
			'date'        => '2026-02-20 22:10:00',
			'title'       => __( 'Dashboard sync update', 'cavinx-auth-portal' ),
			'items'       => array(
				__( 'Patch feed refreshed to keep the latest Visualizer changes visible in one place.', 'cavinx-auth-portal' ),
				__( 'Plugin switchboard and patch timeline stay centralized for Cavinx Auth and connected modules.', 'cavinx-auth-portal' ),
				__( 'Daily tracking is now easier with an up-to-date dashboard-first workflow.', 'cavinx-auth-portal' ),
			),
		),
		array(
			'plugin_slug' => 'cavinx-auth-portal',
			'plugin_name' => 'Cavinx Auth Portal',
			'version'     => CAVINX_AUTH_PORTAL_VERSION,
			'date'        => '2026-02-20 18:30:00',
			'title'       => __( 'Visualizer patch 2.1', 'cavinx-auth-portal' ),
			'items'       => array(
				__( 'Timeline layers column now has a dedicated vertical scroll zone for long layer stacks.', 'cavinx-auth-portal' ),
				__( 'Layer accent dropdown now uses smart placement (top or bottom) to avoid clipping on first/last rows.', 'cavinx-auth-portal' ),
				__( 'Timeline interaction remains aligned with bars while improving overflow behavior and visibility.', 'cavinx-auth-portal' ),
			),
		),
		array(
			'plugin_slug' => 'cavinx-auth-portal',
			'plugin_name' => 'Cavinx Auth Portal',
			'version'     => CAVINX_AUTH_PORTAL_VERSION,
			'date'        => '2026-02-20 09:00:00',
			'title'       => __( 'Visualizer patch 2.0', 'cavinx-auth-portal' ),
			'items'       => array(
				__( 'Plugin-view layout now adapts to wp-admin viewport height and keeps timeline reachable.', 'cavinx-auth-portal' ),
				__( 'Layer workflow upgraded with inline rename, context menu actions and richer timeline controls.', 'cavinx-auth-portal' ),
				__( 'Inspector and scene panels were restyled for a cleaner editor experience.', 'cavinx-auth-portal' ),
			),
		),
	);
}

function cavinx_auth_portal_dashboard_get_patch_notes() {
	$notes = cavinx_auth_portal_dashboard_default_patch_notes();
	$notes = apply_filters( 'cavinx_auth_portal_patch_notes', $notes );
	if ( ! is_array( $notes ) ) {
		return array();
	}

	$normalized = array();
	foreach ( $notes as $note ) {
		if ( ! is_array( $note ) ) {
			continue;
		}

		$title = isset( $note['title'] ) ? sanitize_text_field( (string) $note['title'] ) : '';
		if ( '' === $title ) {
			continue;
		}

		$items = array();
		if ( isset( $note['items'] ) && is_array( $note['items'] ) ) {
			foreach ( $note['items'] as $line ) {
				$line = sanitize_text_field( (string) $line );
				if ( '' !== $line ) {
					$items[] = $line;
				}
			}
		}

		$date_string = isset( $note['date'] ) ? sanitize_text_field( (string) $note['date'] ) : '';
		$timestamp   = '' !== $date_string ? strtotime( $date_string ) : false;
		if ( false === $timestamp ) {
			$timestamp = 0;
		}

		$normalized[] = array(
			'plugin_slug' => sanitize_key( (string) ( $note['plugin_slug'] ?? '' ) ),
			'plugin_name' => sanitize_text_field( (string) ( $note['plugin_name'] ?? __( 'Cavinx Plugin', 'cavinx-auth-portal' ) ) ),
			'version'     => sanitize_text_field( (string) ( $note['version'] ?? '' ) ),
			'date'        => $date_string,
			'timestamp'   => (int) $timestamp,
			'title'       => $title,
			'items'       => $items,
		);
	}

	usort(
		$normalized,
		static function ( $a, $b ) {
			return (int) $b['timestamp'] <=> (int) $a['timestamp'];
		}
	);

	return $normalized;
}

add_filter(
	'cavinx_auth_portal_plugin_hub_items',
	function ( $items ) {
		if ( ! is_array( $items ) ) {
			$items = array();
		}

		$key      = 'cavinx-auth-portal/cavinx-auth-portal.php';
		$current  = isset( $items[ $key ] ) && is_array( $items[ $key ] ) ? $items[ $key ] : array();
		$links    = cavinx_auth_portal_dashboard_normalize_links(
			array(
				array(
					'label' => __( 'Dashboard', 'cavinx-auth-portal' ),
					'url'   => admin_url( 'admin.php?page=cavinx-auth-dashboard' ),
				),
				array(
					'label' => __( 'Visualizer', 'cavinx-auth-portal' ),
					'url'   => admin_url( 'admin.php?page=cavinx-auth-layers' ),
				),
				array(
					'label' => __( 'Settings', 'cavinx-auth-portal' ),
					'url'   => admin_url( 'admin.php?page=cavinx-auth-settings' ),
				),
			)
		);

		$items[ $key ] = array_merge(
			$current,
			array(
				'slug'        => 'cavinx-auth-portal',
				'name'        => 'Cavinx Auth Portal',
				'description' => __( 'Native login scene editor, account flow settings and plugin visualizer.', 'cavinx-auth-portal' ),
				'version'     => CAVINX_AUTH_PORTAL_VERSION,
				'is_active'   => true,
				'plugin_file' => $key,
				'links'       => $links,
			)
		);

		return $items;
	}
);

function cavinx_auth_portal_dashboard_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$plugin_items   = cavinx_auth_portal_dashboard_get_plugins();
	$patch_notes    = cavinx_auth_portal_dashboard_get_patch_notes();
	$total_plugins  = count( $plugin_items );
	$active_plugins = count(
		array_filter(
			$plugin_items,
			static function ( $item ) {
				return ! empty( $item['is_active'] );
			}
		)
	);
	$visualizer_url = admin_url( 'admin.php?page=cavinx-auth-layers' );
	$module_studio_urls = array(
		'open'        => $visualizer_url,
		'full'        => add_query_arg( array( 'cavinx_view' => 'full' ), $visualizer_url ),
		'blank'       =>
			add_query_arg(
				array(
					'cavinx_view'          => 'full',
					'cavinx_module_action' => 'new_blank',
				),
				$visualizer_url
			),
		'template'    =>
			add_query_arg(
				array(
					'cavinx_view'          => 'full',
					'cavinx_module_action' => 'from_template',
				),
				$visualizer_url
			),
		'import'      =>
			add_query_arg(
				array(
					'cavinx_view'          => 'full',
					'cavinx_module_action' => 'manual_import',
				),
				$visualizer_url
			),
		'plugin_hub'  => admin_url( 'admin.php?page=cavinx-auth-dashboard#cavinx-auth-plugin-switchboard' ),
		'plugin_list' => admin_url( 'plugins.php' ),
	);
	?>
	<div class="wrap cavinx-auth-dashboard-wrap">
		<div class="cavinx-auth-dashboard-shell">
			<header class="cavinx-auth-dashboard-hero">
				<div>
					<h1><?php esc_html_e( 'Cavinx Plugin Dashboard', 'cavinx-auth-portal' ); ?></h1>
					<p><?php esc_html_e( 'Central hub for custom Cavinx plugins, status and patch history.', 'cavinx-auth-portal' ); ?></p>
				</div>
				<div class="cavinx-auth-dashboard-hero__right">
					<div class="cavinx-auth-dashboard-metrics">
						<span><strong><?php echo esc_html( (string) $total_plugins ); ?></strong> <?php esc_html_e( 'Plugins', 'cavinx-auth-portal' ); ?></span>
						<span><strong><?php echo esc_html( (string) $active_plugins ); ?></strong> <?php esc_html_e( 'Active', 'cavinx-auth-portal' ); ?></span>
						<span><strong><?php echo esc_html( (string) count( $patch_notes ) ); ?></strong> <?php esc_html_e( 'Patch notes', 'cavinx-auth-portal' ); ?></span>
					</div>
					<div class="cavinx-auth-dashboard-actions">
						<a class="button button-primary" href="<?php echo esc_url( $module_studio_urls['open'] ); ?>"><?php esc_html_e( 'Open Visualizer', 'cavinx-auth-portal' ); ?></a>
						<a class="button button-secondary" href="<?php echo esc_url( $module_studio_urls['full'] ); ?>"><?php esc_html_e( 'Open Visualizer (Full View)', 'cavinx-auth-portal' ); ?></a>
					</div>
				</div>
			</header>

			<section class="cavinx-auth-dashboard-section cavinx-auth-dashboard-section--studio">
				<h2><?php esc_html_e( 'Module Studio', 'cavinx-auth-portal' ); ?></h2>
				<div class="cavinx-auth-dashboard-module-grid">
					<article class="cavinx-auth-dashboard-module-card">
						<div class="cavinx-auth-dashboard-module-card__icon"><span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span></div>
						<h3><?php esc_html_e( 'New Blank Module', 'cavinx-auth-portal' ); ?></h3>
						<p><?php esc_html_e( 'Start with an empty scene and one default layer.', 'cavinx-auth-portal' ); ?></p>
						<div class="cavinx-auth-dashboard-module-card__actions">
							<a class="button button-primary" href="<?php echo esc_url( $module_studio_urls['blank'] ); ?>"><?php esc_html_e( 'Create', 'cavinx-auth-portal' ); ?></a>
						</div>
					</article>
					<article class="cavinx-auth-dashboard-module-card">
						<div class="cavinx-auth-dashboard-module-card__icon"><span class="dashicons dashicons-layout" aria-hidden="true"></span></div>
						<h3><?php esc_html_e( 'New Module from Template', 'cavinx-auth-portal' ); ?></h3>
						<p><?php esc_html_e( 'Open the template flow and load a saved project snapshot.', 'cavinx-auth-portal' ); ?></p>
						<div class="cavinx-auth-dashboard-module-card__actions">
							<a class="button button-secondary" href="<?php echo esc_url( $module_studio_urls['template'] ); ?>"><?php esc_html_e( 'Open Templates', 'cavinx-auth-portal' ); ?></a>
						</div>
					</article>
					<article class="cavinx-auth-dashboard-module-card">
						<div class="cavinx-auth-dashboard-module-card__icon"><span class="dashicons dashicons-upload" aria-hidden="true"></span></div>
						<h3><?php esc_html_e( 'Manual Import', 'cavinx-auth-portal' ); ?></h3>
						<p><?php esc_html_e( 'Jump directly to JSON or ZIP import for existing module files.', 'cavinx-auth-portal' ); ?></p>
						<div class="cavinx-auth-dashboard-module-card__actions">
							<a class="button button-secondary" href="<?php echo esc_url( $module_studio_urls['import'] ); ?>"><?php esc_html_e( 'Import File', 'cavinx-auth-portal' ); ?></a>
						</div>
					</article>
					<article class="cavinx-auth-dashboard-module-card">
						<div class="cavinx-auth-dashboard-module-card__icon"><span class="dashicons dashicons-admin-plugins" aria-hidden="true"></span></div>
						<h3><?php esc_html_e( 'AddOns', 'cavinx-auth-portal' ); ?></h3>
						<p><?php esc_html_e( 'Manage connected plugins and module dependencies from one place.', 'cavinx-auth-portal' ); ?></p>
						<div class="cavinx-auth-dashboard-module-card__actions">
							<a class="button button-secondary" href="<?php echo esc_url( $module_studio_urls['plugin_hub'] ); ?>"><?php esc_html_e( 'Open Switchboard', 'cavinx-auth-portal' ); ?></a>
							<a class="button button-secondary" href="<?php echo esc_url( $module_studio_urls['plugin_list'] ); ?>"><?php esc_html_e( 'Plugin Manager', 'cavinx-auth-portal' ); ?></a>
						</div>
					</article>
				</div>
			</section>

			<section id="cavinx-auth-plugin-switchboard" class="cavinx-auth-dashboard-section">
				<h2><?php esc_html_e( 'Plugin Switchboard', 'cavinx-auth-portal' ); ?></h2>
				<div class="cavinx-auth-dashboard-grid">
					<?php foreach ( $plugin_items as $plugin_item ) : ?>
						<?php
						$status_label = ! empty( $plugin_item['is_active'] )
							? __( 'Active', 'cavinx-auth-portal' )
							: __( 'Inactive', 'cavinx-auth-portal' );
						$status_class = ! empty( $plugin_item['is_active'] ) ? 'is-active' : 'is-inactive';
						$fallback_url = add_query_arg(
							array(
								's' => (string) $plugin_item['name'],
							),
							admin_url( 'plugins.php' )
						);
						?>
						<article class="cavinx-auth-dashboard-card <?php echo esc_attr( $status_class ); ?>">
							<div class="cavinx-auth-dashboard-card__status"><?php echo esc_html( $status_label ); ?></div>
							<h3><?php echo esc_html( (string) $plugin_item['name'] ); ?></h3>
							<p><?php echo esc_html( (string) $plugin_item['description'] ); ?></p>
							<div class="cavinx-auth-dashboard-card__meta">
								<span><?php esc_html_e( 'Version', 'cavinx-auth-portal' ); ?>: <?php echo esc_html( '' !== (string) $plugin_item['version'] ? (string) $plugin_item['version'] : 'n/a' ); ?></span>
								<?php if ( ! empty( $plugin_item['plugin_file'] ) ) : ?>
									<span><?php echo esc_html( (string) $plugin_item['plugin_file'] ); ?></span>
								<?php endif; ?>
							</div>
							<div class="cavinx-auth-dashboard-card__actions">
								<?php if ( ! empty( $plugin_item['links'] ) ) : ?>
									<?php foreach ( $plugin_item['links'] as $link ) : ?>
										<a class="button button-secondary" href="<?php echo esc_url( (string) $link['url'] ); ?>"><?php echo esc_html( (string) $link['label'] ); ?></a>
									<?php endforeach; ?>
								<?php else : ?>
									<a class="button button-secondary" href="<?php echo esc_url( $fallback_url ); ?>"><?php esc_html_e( 'Open Plugin Manager', 'cavinx-auth-portal' ); ?></a>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</section>

			<section class="cavinx-auth-dashboard-section">
				<h2><?php esc_html_e( 'Patch Notes', 'cavinx-auth-portal' ); ?></h2>
				<div class="cavinx-auth-dashboard-patches">
					<?php if ( empty( $patch_notes ) ) : ?>
						<p class="cavinx-auth-dashboard-empty"><?php esc_html_e( 'No patch notes available yet.', 'cavinx-auth-portal' ); ?></p>
					<?php else : ?>
						<?php foreach ( $patch_notes as $note ) : ?>
							<?php
							$date_label = (string) $note['date'];
							if ( ! empty( $note['timestamp'] ) ) {
								$date_label = date_i18n( get_option( 'date_format' ), (int) $note['timestamp'] );
							}
							?>
							<article class="cavinx-auth-dashboard-patch">
								<header>
									<h3><?php echo esc_html( (string) $note['title'] ); ?></h3>
									<div class="cavinx-auth-dashboard-patch__meta">
										<span><?php echo esc_html( (string) $note['plugin_name'] ); ?></span>
										<?php if ( '' !== (string) $note['version'] ) : ?>
											<span><?php echo esc_html( 'v' . (string) $note['version'] ); ?></span>
										<?php endif; ?>
										<?php if ( '' !== $date_label ) : ?>
											<span><?php echo esc_html( $date_label ); ?></span>
										<?php endif; ?>
									</div>
								</header>
								<?php if ( ! empty( $note['items'] ) ) : ?>
									<ul>
										<?php foreach ( $note['items'] as $line ) : ?>
											<li><?php echo esc_html( (string) $line ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</section>
		</div>
	</div>
	<?php
}

add_action(
	'admin_menu',
	function () {
		add_menu_page(
			__( 'Cavinx Plugin Dashboard', 'cavinx-auth-portal' ),
			__( 'Cavinx Auth', 'cavinx-auth-portal' ),
			'manage_options',
			'cavinx-auth-dashboard',
			'cavinx_auth_portal_dashboard_admin_page',
			'dashicons-images-alt2',
			58
		);

		add_submenu_page(
			'cavinx-auth-dashboard',
			__( 'Cavinx Plugin Dashboard', 'cavinx-auth-portal' ),
			__( 'Dashboard', 'cavinx-auth-portal' ),
			'manage_options',
			'cavinx-auth-dashboard',
			'cavinx_auth_portal_dashboard_admin_page'
		);

		add_submenu_page(
			'cavinx-auth-dashboard',
			__( 'Cavinx Auth Layers', 'cavinx-auth-portal' ),
			__( 'Visualizer', 'cavinx-auth-portal' ),
			'manage_options',
			'cavinx-auth-layers',
			'cavinx_auth_portal_layers_admin_page'
		);

		add_submenu_page(
			'cavinx-auth-dashboard',
			__( 'Cavinx Auth Settings', 'cavinx-auth-portal' ),
			__( 'Settings', 'cavinx-auth-portal' ),
			'manage_options',
			'cavinx-auth-settings',
			'cavinx_auth_portal_settings_admin_page'
		);
	}
);

add_action( 'wp_ajax_cavinx_auth_import_slider_zip', 'cavinx_auth_portal_ajax_import_slider_zip' );
add_action( 'wp_ajax_cavinx_auth_save_projects', 'cavinx_auth_portal_ajax_save_projects' );

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( ! cavinx_auth_portal_is_layers_admin_screen() ) {
			return;
		}

		$admin_css_path = CAVINX_AUTH_PORTAL_PATH . 'assets/css/cavinx-auth-portal-admin.css';
		$admin_js_path  = CAVINX_AUTH_PORTAL_PATH . 'assets/js/cavinx-auth-portal-admin.js';

		wp_enqueue_media();
		wp_enqueue_style(
			'cavinx-auth-portal-admin',
			CAVINX_AUTH_PORTAL_URL . 'assets/css/cavinx-auth-portal-admin.css',
			array(),
			file_exists( $admin_css_path ) ? (string) filemtime( $admin_css_path ) : CAVINX_AUTH_PORTAL_VERSION
		);
		wp_enqueue_script(
			'cavinx-auth-portal-admin',
			CAVINX_AUTH_PORTAL_URL . 'assets/js/cavinx-auth-portal-admin.js',
			array( 'jquery' ),
			file_exists( $admin_js_path ) ? (string) filemtime( $admin_js_path ) : CAVINX_AUTH_PORTAL_VERSION,
			true
		);
		$uploads = wp_get_upload_dir();
			wp_localize_script(
				'cavinx-auth-portal-admin',
				'cavinxAuthPortalAdmin',
				array(
					'uploadsBaseUrl' => isset( $uploads['baseurl'] ) ? (string) $uploads['baseurl'] : '',
					'homeUrl'        => (string) home_url( '/' ),
					'pluginVersion'  => CAVINX_AUTH_PORTAL_VERSION,
					'ajaxUrl'        => (string) admin_url( 'admin-ajax.php' ),
					'importZipAction'=> 'cavinx_auth_import_slider_zip',
					'importZipNonce' => wp_create_nonce( 'cavinx_auth_import_zip' ),
					'projectsSaveAction' => 'cavinx_auth_save_projects',
					'projectsSyncNonce'  => wp_create_nonce( 'cavinx_auth_projects_sync' ),
					'savedProjects'      => cavinx_auth_portal_get_saved_projects(),
				)
			);
	}
);

function cavinx_auth_portal_layers_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	if ( isset( $_POST['cavinx_auth_layers_save'] ) ) {
		check_admin_referer( 'cavinx_auth_layers_save', 'cavinx_auth_layers_nonce' );
		$raw_layers = isset( $_POST['layers'] ) ? wp_unslash( (array) $_POST['layers'] ) : array();
		$raw_scene  = isset( $_POST['scene'] ) ? wp_unslash( (array) $_POST['scene'] ) : array();
		$layers     = cavinx_auth_portal_sanitize_layers( $raw_layers );
		$scene      = cavinx_auth_portal_sanitize_scene_settings( $raw_scene );
		update_option( CAVINX_AUTH_PORTAL_LAYERS_OPTION, $layers, false );
		update_option( CAVINX_AUTH_PORTAL_SCENE_OPTION, $scene, false );
		$notice = __( 'Visual settings saved.', 'cavinx-auth-portal' );
	}

	$scene = cavinx_auth_portal_get_scene_settings();
	$scene_rgb_channels = cavinx_auth_portal_parse_channel_list( $scene['bg_color_rgb'], 3, 255, array( 11, 16, 34 ) );
	$scene_cmyk_channels = cavinx_auth_portal_parse_channel_list( $scene['bg_color_cmyk'], 4, 100, array( 68, 53, 0, 87 ) );
	$uploads = wp_get_upload_dir();
	$upload_baseurl = isset( $uploads['baseurl'] ) ? (string) $uploads['baseurl'] : '';
	$upload_basedir = isset( $uploads['basedir'] ) ? (string) $uploads['basedir'] : '';
	$layers = cavinx_auth_portal_get_layers();
	$animation_choices = cavinx_auth_portal_animation_choices();
	$layer_types = cavinx_auth_portal_layer_types();
	if ( empty( $layers ) ) {
		$layers = array(
			array(
				'name'     => 'Imahi',
				'type'     => 'image',
				'image'    => '',
				'x'        => '14%',
				'y'        => '84%',
				'w'        => '42%',
					'opacity'  => '1',
					'z'        => 2,
					'range'    => '24px',
					'start'    => '0s',
					'duration' => '16s',
				'float'    => 1,
				'hidden'   => 0,
				'locked'   => 0,
				'accent'   => '#7e60b2',
				'accent_enabled' => 0,
				'anim_effect'    => 'slide',
				'anim_direction' => 'none',
				'anim_speed'     => 'normal',
				'anim_easing'    => 'ease-in-out',
				'anim_delay'     => '0ms',
				'anim_duration'  => '800ms',
			),
		);
	}
		?>
			<div class="wrap cavinx-auth-layers-wrap">
				<?php if ( '' !== $notice ) : ?>
					<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
				<?php endif; ?>

			<form method="post">
				<?php wp_nonce_field( 'cavinx_auth_layers_save', 'cavinx_auth_layers_nonce' ); ?>
					<div class="cavinx-auth-builder-shell">
					<div class="cavinx-auth-builder-topbar">
						<div class="cavinx-auth-builder-topbar__left">
								<a href="<?php echo esc_url( admin_url() ); ?>" class="button cavinx-auth-dashboard-link cavinx-auth-use-custom-icon">
								<span class="dashicons dashicons-admin-home cavinx-auth-btn-icon" aria-hidden="true"></span>
								<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Dashboard WP', 'cavinx-auth-portal' ); ?></span>
							</a>
							<div class="cavinx-auth-quicktools" id="cavinx-auth-quicktools">
								<button
									type="button"
									class="button cavinx-auth-quicktools-toggle"
									id="cavinx-auth-quicktools-toggle"
									aria-expanded="false"
									aria-controls="cavinx-auth-quicktools-menu"
								>
									<span class="dashicons dashicons-admin-tools cavinx-auth-btn-icon" aria-hidden="true"></span>
									<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Quick Tools', 'cavinx-auth-portal' ); ?></span>
								</button>
								<div class="cavinx-auth-quicktools-menu" id="cavinx-auth-quicktools-menu" hidden>
									<button type="button" class="cavinx-auth-quicktool" data-action="center-layer">
										<span class="dashicons dashicons-image-flip-horizontal" aria-hidden="true"></span>
										<span class="cavinx-auth-quicktool-label"><?php esc_html_e( 'Center Selected Layer', 'cavinx-auth-portal' ); ?></span>
									</button>
									<button type="button" class="cavinx-auth-quicktool" data-action="reset-layer">
										<span class="dashicons dashicons-image-rotate-left" aria-hidden="true"></span>
										<span class="cavinx-auth-quicktool-label"><?php esc_html_e( 'Reset Selected Layer', 'cavinx-auth-portal' ); ?></span>
									</button>
									<button type="button" class="cavinx-auth-quicktool" data-action="rename-layer">
										<span class="dashicons dashicons-edit" aria-hidden="true"></span>
										<span class="cavinx-auth-quicktool-label"><?php esc_html_e( 'Rename Selected Layer', 'cavinx-auth-portal' ); ?></span>
									</button>
									<button type="button" class="cavinx-auth-quicktool" data-action="layer-forward">
										<span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span>
										<span class="cavinx-auth-quicktool-label"><?php esc_html_e( 'Bring Forward (Z+1)', 'cavinx-auth-portal' ); ?></span>
									</button>
									<button type="button" class="cavinx-auth-quicktool" data-action="layer-backward">
										<span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span>
										<span class="cavinx-auth-quicktool-label"><?php esc_html_e( 'Send Backward (Z-1)', 'cavinx-auth-portal' ); ?></span>
									</button>
									<button
										type="button"
										class="cavinx-auth-quicktool"
										data-action="toggle-guides"
										data-label-on="<?php echo esc_attr__( 'Hide Guides', 'cavinx-auth-portal' ); ?>"
										data-label-off="<?php echo esc_attr__( 'Show Guides', 'cavinx-auth-portal' ); ?>"
									>
										<span class="dashicons dashicons-grid-view" aria-hidden="true"></span>
										<span class="cavinx-auth-quicktool-label"><?php esc_html_e( 'Hide Guides', 'cavinx-auth-portal' ); ?></span>
									</button>
									<button type="button" class="cavinx-auth-quicktool" data-action="toggle-advanced-table">
										<span class="dashicons dashicons-editor-table" aria-hidden="true"></span>
										<span class="cavinx-auth-quicktool-label"><?php esc_html_e( 'Toggle Advanced Table', 'cavinx-auth-portal' ); ?></span>
									</button>
								</div>
							</div>
							<div class="cavinx-auth-layer-types" id="cavinx-auth-layer-types">
								<button
									type="button"
									class="button cavinx-auth-layer-types-toggle cavinx-auth-use-custom-icon"
									id="cavinx-auth-layer-types-toggle"
									aria-expanded="false"
									aria-controls="cavinx-auth-layer-types-menu"
								>
									<span class="dashicons dashicons-plus-alt cavinx-auth-btn-icon" aria-hidden="true"></span>
									<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Add Layer', 'cavinx-auth-portal' ); ?></span>
								</button>
								<div class="cavinx-auth-layer-types-menu" id="cavinx-auth-layer-types-menu" hidden>
									<?php foreach ( $layer_types as $layer_type_key => $layer_type_config ) : ?>
										<?php
										$layer_type_label = isset( $layer_type_config['label'] ) ? (string) $layer_type_config['label'] : ucfirst( str_replace( '-', ' ', (string) $layer_type_key ) );
										$layer_type_icon  = isset( $layer_type_config['icon'] ) ? sanitize_html_class( (string) $layer_type_config['icon'] ) : 'dashicons-admin-generic';
										?>
										<button type="button" class="cavinx-auth-layer-type-item" data-layer-type="<?php echo esc_attr( (string) $layer_type_key ); ?>">
											<span class="dashicons <?php echo esc_attr( $layer_type_icon ); ?>" aria-hidden="true"></span>
											<span class="cavinx-auth-layer-type-item__label"><?php echo esc_html( $layer_type_label ); ?></span>
										</button>
									<?php endforeach; ?>
								</div>
							</div>
							<div class="cavinx-auth-slides" id="cavinx-auth-slides">
								<button
									type="button"
									class="button cavinx-auth-slides-toggle"
									id="cavinx-auth-slides-toggle"
									aria-expanded="false"
									aria-controls="cavinx-auth-slides-menu"
								>
									<span class="dashicons dashicons-images-alt2 cavinx-auth-btn-icon" aria-hidden="true"></span>
									<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Slides', 'cavinx-auth-portal' ); ?></span>
								</button>
								<div class="cavinx-auth-slides-menu" id="cavinx-auth-slides-menu" hidden>
									<div class="cavinx-auth-slides-header">
										<div class="cavinx-auth-slide-actions" role="group" aria-label="<?php esc_attr_e( 'Slide actions', 'cavinx-auth-portal' ); ?>">
											<button type="button" class="button button-primary cavinx-auth-slide-add" id="cavinx-auth-slide-add">
												<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
												<span><?php esc_html_e( 'Add Slide', 'cavinx-auth-portal' ); ?></span>
											</button>
											<button type="button" class="button cavinx-auth-slide-export" id="cavinx-auth-slide-export">
												<span class="dashicons dashicons-download" aria-hidden="true"></span>
												<span><?php esc_html_e( 'Export Slide', 'cavinx-auth-portal' ); ?></span>
											</button>
											<button type="button" class="button cavinx-auth-slide-import" id="cavinx-auth-slide-import">
												<span class="dashicons dashicons-upload" aria-hidden="true"></span>
												<span><?php esc_html_e( 'Import Slide', 'cavinx-auth-portal' ); ?></span>
											</button>
										</div>
									</div>
									<div class="cavinx-auth-slide-grid-head" role="presentation">
										<span class="cavinx-auth-slide-grid-head__name"><?php esc_html_e( 'Slides', 'cavinx-auth-portal' ); ?></span>
										<span class="cavinx-auth-slide-grid-head__icon" title="<?php esc_attr_e( 'Duplicate', 'cavinx-auth-portal' ); ?>">
											<span class="dashicons dashicons-admin-page" aria-hidden="true"></span>
										</span>
										<span class="cavinx-auth-slide-grid-head__icon" title="<?php esc_attr_e( 'View / Unview', 'cavinx-auth-portal' ); ?>">
											<span class="dashicons dashicons-visibility" aria-hidden="true"></span>
										</span>
										<span class="cavinx-auth-slide-grid-head__icon" title="<?php esc_attr_e( 'Delete', 'cavinx-auth-portal' ); ?>">
											<span class="dashicons dashicons-trash" aria-hidden="true"></span>
										</span>
										<span class="cavinx-auth-slide-grid-head__icon" title="<?php esc_attr_e( 'Move Up', 'cavinx-auth-portal' ); ?>">
											<span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span>
										</span>
										<span class="cavinx-auth-slide-grid-head__icon" title="<?php esc_attr_e( 'Move Down', 'cavinx-auth-portal' ); ?>">
											<span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span>
										</span>
									</div>
									<div class="cavinx-auth-slide-grid" id="cavinx-auth-slide-grid" role="list" aria-label="<?php esc_attr_e( 'Slides in composition', 'cavinx-auth-portal' ); ?>"></div>
									<p id="cavinx-auth-slide-status" class="cavinx-auth-slide-status" aria-live="polite"></p>
									<input type="file" id="cavinx-auth-slide-import-file" accept=".json,application/json" hidden>
								</div>
							</div>
							<div class="cavinx-auth-projects" id="cavinx-auth-projects">
								<button
									type="button"
									class="button cavinx-auth-projects-toggle"
									id="cavinx-auth-projects-toggle"
									aria-expanded="false"
									aria-controls="cavinx-auth-projects-menu"
								>
									<span class="dashicons dashicons-portfolio cavinx-auth-btn-icon" aria-hidden="true"></span>
									<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Projects', 'cavinx-auth-portal' ); ?></span>
								</button>
								<div class="cavinx-auth-projects-menu" id="cavinx-auth-projects-menu" hidden>
									<label class="screen-reader-text" for="cavinx-auth-project-search"><?php esc_html_e( 'Search project', 'cavinx-auth-portal' ); ?></label>
									<input type="search" id="cavinx-auth-project-search" placeholder="<?php esc_attr_e( 'Search project…', 'cavinx-auth-portal' ); ?>">
									<label class="screen-reader-text" for="cavinx-auth-project-list"><?php esc_html_e( 'Project list', 'cavinx-auth-portal' ); ?></label>
									<select id="cavinx-auth-project-list" size="6" aria-label="<?php esc_attr_e( 'Saved projects', 'cavinx-auth-portal' ); ?>"></select>
									<label class="screen-reader-text" for="cavinx-auth-project-name"><?php esc_html_e( 'Project name', 'cavinx-auth-portal' ); ?></label>
									<input type="text" id="cavinx-auth-project-name" maxlength="120" placeholder="<?php esc_attr_e( 'Project name…', 'cavinx-auth-portal' ); ?>">
									<div class="cavinx-auth-projects-actions">
										<button type="button" class="button" id="cavinx-auth-project-load"><?php esc_html_e( 'Load', 'cavinx-auth-portal' ); ?></button>
										<button type="button" class="button button-primary" id="cavinx-auth-project-save"><?php esc_html_e( 'Save', 'cavinx-auth-portal' ); ?></button>
										<button type="button" class="button" id="cavinx-auth-project-delete"><?php esc_html_e( 'Delete', 'cavinx-auth-portal' ); ?></button>
									</div>
									<div class="cavinx-auth-projects-actions cavinx-auth-projects-actions--secondary">
										<button type="button" class="button" id="cavinx-auth-project-export"><?php esc_html_e( 'Export', 'cavinx-auth-portal' ); ?></button>
										<button type="button" class="button" id="cavinx-auth-project-import"><?php esc_html_e( 'Import', 'cavinx-auth-portal' ); ?></button>
									</div>
									<input type="file" id="cavinx-auth-project-import-file" accept=".json,application/json,.zip,application/zip,application/x-zip-compressed" hidden>
									<p id="cavinx-auth-project-status" class="cavinx-auth-project-status" aria-live="polite"></p>
								</div>
							</div>
							</div>
						<div class="cavinx-auth-builder-topbar__right">
							<button type="submit" class="button button-primary cavinx-auth-save-layers" name="cavinx_auth_layers_save" value="1">
								<span class="dashicons dashicons-saved cavinx-auth-btn-icon" aria-hidden="true"></span>
								<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Save Layers', 'cavinx-auth-portal' ); ?></span>
							</button>
								<button
									type="button"
									class="button cavinx-auth-use-custom-icon"
									id="cavinx-auth-toggle-fullscreen"
								data-label-enter="<?php esc_attr_e( 'Large View', 'cavinx-auth-portal' ); ?>"
								data-label-exit="<?php esc_attr_e( 'Exit Large View', 'cavinx-auth-portal' ); ?>"
								data-icon-enter="dashicons-editor-expand"
								data-icon-exit="dashicons-editor-contract"
							>
								<span class="dashicons dashicons-editor-expand cavinx-auth-btn-icon" aria-hidden="true"></span>
								<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Large View', 'cavinx-auth-portal' ); ?></span>
							</button>
							<button
								type="button"
								class="button"
								id="cavinx-auth-toggle-browser-fullscreen"
								data-label-enter="<?php esc_attr_e( 'Full Screen', 'cavinx-auth-portal' ); ?>"
								data-label-exit="<?php esc_attr_e( 'Exit Full Screen', 'cavinx-auth-portal' ); ?>"
								data-icon-enter="dashicons-fullscreen-alt"
								data-icon-exit="dashicons-fullscreen-exit-alt"
							>
								<span class="dashicons dashicons-fullscreen-alt cavinx-auth-btn-icon" aria-hidden="true"></span>
								<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Full Screen', 'cavinx-auth-portal' ); ?></span>
							</button>
							<div class="cavinx-auth-zoom-control" role="group" aria-label="<?php esc_attr_e( 'Zoom controls', 'cavinx-auth-portal' ); ?>">
								<button type="button" class="button cavinx-auth-zoom-btn" id="cavinx-auth-zoom-out" aria-label="<?php esc_attr_e( 'Zoom out', 'cavinx-auth-portal' ); ?>">
									<span class="dashicons dashicons-minus cavinx-auth-btn-icon" aria-hidden="true"></span>
								</button>
								<label class="screen-reader-text" for="cavinx-auth-zoom-input"><?php esc_html_e( 'Zoom percentage', 'cavinx-auth-portal' ); ?></label>
								<input id="cavinx-auth-zoom-input" type="number" min="25" max="300" step="5" value="100" aria-label="<?php esc_attr_e( 'Zoom percentage', 'cavinx-auth-portal' ); ?>">
								<span class="cavinx-auth-zoom-unit">%</span>
								<label class="screen-reader-text" for="cavinx-auth-zoom-range"><?php esc_html_e( 'Zoom slider', 'cavinx-auth-portal' ); ?></label>
								<input id="cavinx-auth-zoom-range" type="range" min="25" max="300" step="5" value="100" aria-label="<?php esc_attr_e( 'Zoom slider', 'cavinx-auth-portal' ); ?>">
								<button type="button" class="button cavinx-auth-zoom-btn" id="cavinx-auth-zoom-in" aria-label="<?php esc_attr_e( 'Zoom in', 'cavinx-auth-portal' ); ?>">
									<span class="dashicons dashicons-plus-alt2 cavinx-auth-btn-icon" aria-hidden="true"></span>
								</button>
								<button type="button" class="button cavinx-auth-zoom-fit" id="cavinx-auth-zoom-fit"><?php esc_html_e( 'Fit', 'cavinx-auth-portal' ); ?></button>
							</div>
							<div class="cavinx-auth-builder-devices" role="tablist" aria-label="<?php esc_attr_e( 'Preview Device', 'cavinx-auth-portal' ); ?>">
								<button type="button" class="button cavinx-auth-device-btn is-active" data-device="desktop">
									<span class="dashicons dashicons-desktop cavinx-auth-btn-icon" aria-hidden="true"></span>
									<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Web', 'cavinx-auth-portal' ); ?></span>
								</button>
								<button type="button" class="button cavinx-auth-device-btn" data-device="tablet">
									<span class="dashicons dashicons-tablet cavinx-auth-btn-icon" aria-hidden="true"></span>
									<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Tablet', 'cavinx-auth-portal' ); ?></span>
								</button>
								<button type="button" class="button cavinx-auth-device-btn" data-device="mobile">
									<span class="dashicons dashicons-smartphone cavinx-auth-btn-icon" aria-hidden="true"></span>
									<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Mobile', 'cavinx-auth-portal' ); ?></span>
								</button>
							</div>
							<button type="button" class="button" id="cavinx-auth-device-orientation" data-orientation="portrait">
								<span class="dashicons dashicons-image-rotate cavinx-auth-btn-icon" aria-hidden="true"></span>
								<span class="cavinx-auth-btn-label"><?php esc_html_e( 'Portrait', 'cavinx-auth-portal' ); ?></span>
							</button>
							<label for="cavinx-auth-size-preset"><?php esc_html_e( 'Preset', 'cavinx-auth-portal' ); ?></label>
							<select id="cavinx-auth-size-preset" aria-label="<?php esc_attr_e( 'Viewport preset', 'cavinx-auth-portal' ); ?>"></select>
							<label for="cavinx-auth-stage-width"><?php esc_html_e( 'W', 'cavinx-auth-portal' ); ?></label>
							<input id="cavinx-auth-stage-width" type="number" min="320" max="5000" name="scene[stage_w]" value="<?php echo esc_attr( (string) $scene['stage_w'] ); ?>">
							<label for="cavinx-auth-stage-height"><?php esc_html_e( 'H', 'cavinx-auth-portal' ); ?></label>
							<input id="cavinx-auth-stage-height" type="number" min="240" max="3000" name="scene[stage_h]" value="<?php echo esc_attr( (string) $scene['stage_h'] ); ?>">
							<span id="cavinx-auth-stage-size-label"><?php echo esc_html( (string) $scene['stage_w'] . 'x' . (string) $scene['stage_h'] ); ?></span>
						</div>
					</div>

						<div class="cavinx-auth-builder-main">
							<section class="cavinx-auth-builder-panel cavinx-auth-builder-panel--stage">
									<div class="cavinx-auth-layers-preview">
										<div class="cavinx-auth-layers-stage-wrap">
											<div class="cavinx-auth-stage-ruler-viewport">
											<div class="cavinx-auth-stage-ruler-frame">
												<div class="cavinx-auth-stage-ruler-corner" aria-hidden="true">
													<span>px</span>
												</div>
												<div id="cavinx-auth-stage-ruler-x" class="cavinx-auth-stage-ruler cavinx-auth-stage-ruler--x" aria-hidden="true"></div>
												<div id="cavinx-auth-stage-ruler-y" class="cavinx-auth-stage-ruler cavinx-auth-stage-ruler--y" aria-hidden="true"></div>
												<div class="cavinx-auth-stage-canvas-wrap">
													<div id="cavinx-auth-layers-stage" class="cavinx-auth-layers-stage" aria-label="<?php esc_attr_e( 'Layer preview', 'cavinx-auth-portal' ); ?>"></div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>

						<aside class="cavinx-auth-builder-panel cavinx-auth-builder-panel--inspector">
							<h3><?php esc_html_e( 'Inspector', 'cavinx-auth-portal' ); ?></h3>

							<div class="cavinx-auth-inspector-section cavinx-auth-inspector-section--scene">
								<h4><?php esc_html_e( 'Scene Settings', 'cavinx-auth-portal' ); ?></h4>
								<label class="cavinx-auth-scene-field">
									<span><?php esc_html_e( 'Background', 'cavinx-auth-portal' ); ?></span>
									<span class="cavinx-auth-scene-bg-row">
										<button type="button" class="button cavinx-auth-scene-bg-icon" id="cavinx-auth-scene-bg-select-icon" aria-label="<?php esc_attr_e( 'Select scene background', 'cavinx-auth-portal' ); ?>">
											<span class="dashicons dashicons-format-image" aria-hidden="true"></span>
										</button>
										<button type="button" class="button" id="cavinx-auth-scene-bg-select"><?php esc_html_e( 'Select', 'cavinx-auth-portal' ); ?></button>
										<input id="cavinx-auth-scene-bg" type="text" name="scene[bg_image]" value="<?php echo esc_attr( $scene['bg_image'] ); ?>" placeholder="https://... or 2026/02/file.webp">
									</span>
								</label>

								<label class="cavinx-auth-scene-field cavinx-auth-scene-field--color">
									<span><?php esc_html_e( 'Background Color', 'cavinx-auth-portal' ); ?></span>
									<div class="cavinx-auth-scene-color-panel">
										<div class="cavinx-auth-scene-color-top">
											<input
												id="cavinx-auth-scene-color-picker"
												class="cavinx-auth-scene-color-picker"
												type="color"
												value="<?php echo esc_attr( cavinx_auth_portal_normalize_hex_color( $scene['bg_color'], '#0b1022' ) ); ?>"
												aria-label="<?php esc_attr_e( 'Background color picker', 'cavinx-auth-portal' ); ?>"
											>
											<select id="cavinx-auth-scene-color-mode" name="scene[bg_color_mode]">
												<option value="hex" <?php selected( 'hex', $scene['bg_color_mode'] ); ?>><?php esc_html_e( 'HEX', 'cavinx-auth-portal' ); ?></option>
												<option value="rgb" <?php selected( 'rgb', $scene['bg_color_mode'] ); ?>><?php esc_html_e( 'RGB', 'cavinx-auth-portal' ); ?></option>
												<option value="cmyk" <?php selected( 'cmyk', $scene['bg_color_mode'] ); ?>><?php esc_html_e( 'CMYK', 'cavinx-auth-portal' ); ?></option>
											</select>
										</div>

										<div class="cavinx-auth-scene-color-group cavinx-auth-scene-color-group--hex <?php echo esc_attr( 'hex' === $scene['bg_color_mode'] ? 'is-active' : '' ); ?>" data-mode="hex">
											<input
												id="cavinx-auth-scene-color-hex"
												type="text"
												name="scene[bg_color]"
												value="<?php echo esc_attr( cavinx_auth_portal_normalize_hex_color( $scene['bg_color'], '#0b1022' ) ); ?>"
												placeholder="#0b1022"
											>
										</div>

										<div class="cavinx-auth-scene-color-group cavinx-auth-scene-color-group--rgb <?php echo esc_attr( 'rgb' === $scene['bg_color_mode'] ? 'is-active' : '' ); ?>" data-mode="rgb">
											<div class="cavinx-auth-scene-color-grid">
												<label><span>R</span><input id="cavinx-auth-scene-color-r" type="number" min="0" max="255" step="1" value="<?php echo esc_attr( (string) $scene_rgb_channels[0] ); ?>"></label>
												<label><span>G</span><input id="cavinx-auth-scene-color-g" type="number" min="0" max="255" step="1" value="<?php echo esc_attr( (string) $scene_rgb_channels[1] ); ?>"></label>
												<label><span>B</span><input id="cavinx-auth-scene-color-b" type="number" min="0" max="255" step="1" value="<?php echo esc_attr( (string) $scene_rgb_channels[2] ); ?>"></label>
											</div>
										</div>

										<div class="cavinx-auth-scene-color-group cavinx-auth-scene-color-group--cmyk <?php echo esc_attr( 'cmyk' === $scene['bg_color_mode'] ? 'is-active' : '' ); ?>" data-mode="cmyk">
											<div class="cavinx-auth-scene-color-grid cavinx-auth-scene-color-grid--four">
												<label><span>C</span><input id="cavinx-auth-scene-color-c" type="number" min="0" max="100" step="1" value="<?php echo esc_attr( (string) $scene_cmyk_channels[0] ); ?>"></label>
												<label><span>M</span><input id="cavinx-auth-scene-color-m" type="number" min="0" max="100" step="1" value="<?php echo esc_attr( (string) $scene_cmyk_channels[1] ); ?>"></label>
												<label><span>Y</span><input id="cavinx-auth-scene-color-y" type="number" min="0" max="100" step="1" value="<?php echo esc_attr( (string) $scene_cmyk_channels[2] ); ?>"></label>
												<label><span>K</span><input id="cavinx-auth-scene-color-k" type="number" min="0" max="100" step="1" value="<?php echo esc_attr( (string) $scene_cmyk_channels[3] ); ?>"></label>
											</div>
										</div>

										<input id="cavinx-auth-scene-color-rgb-hidden" type="hidden" name="scene[bg_color_rgb]" value="<?php echo esc_attr( (string) $scene['bg_color_rgb'] ); ?>">
										<input id="cavinx-auth-scene-color-cmyk-hidden" type="hidden" name="scene[bg_color_cmyk]" value="<?php echo esc_attr( (string) $scene['bg_color_cmyk'] ); ?>">
									</div>
								</label>

									<label class="cavinx-auth-scene-field">
										<span><?php esc_html_e( 'Layout Mode', 'cavinx-auth-portal' ); ?></span>
										<select id="cavinx-auth-layout-mode" name="scene[layout_mode]">
											<option value="standard" <?php selected( 'standard', (string) ( $scene['layout_mode'] ?? 'standard' ) ); ?>><?php esc_html_e( 'Standard', 'cavinx-auth-portal' ); ?></option>
											<option value="full_screen" <?php selected( 'full_screen', (string) ( $scene['layout_mode'] ?? 'standard' ) ); ?>><?php esc_html_e( 'Full Screen (Fixed)', 'cavinx-auth-portal' ); ?></option>
										</select>
									</label>

									<div class="cavinx-auth-scene-field cavinx-auth-scene-field--offsets">
										<span><?php esc_html_e( 'Block Offsets (px)', 'cavinx-auth-portal' ); ?></span>
										<div class="cavinx-auth-scene-color-grid cavinx-auth-scene-color-grid--four">
											<label><span><?php esc_html_e( 'Top', 'cavinx-auth-portal' ); ?></span><input id="cavinx-auth-layout-offset-top" type="number" step="1" name="scene[layout_offset_top]" value="<?php echo esc_attr( (string) ( $scene['layout_offset_top'] ?? 0 ) ); ?>"></label>
											<label><span><?php esc_html_e( 'Right', 'cavinx-auth-portal' ); ?></span><input id="cavinx-auth-layout-offset-right" type="number" step="1" name="scene[layout_offset_right]" value="<?php echo esc_attr( (string) ( $scene['layout_offset_right'] ?? 0 ) ); ?>"></label>
											<label><span><?php esc_html_e( 'Bottom', 'cavinx-auth-portal' ); ?></span><input id="cavinx-auth-layout-offset-bottom" type="number" step="1" name="scene[layout_offset_bottom]" value="<?php echo esc_attr( (string) ( $scene['layout_offset_bottom'] ?? 0 ) ); ?>"></label>
											<label><span><?php esc_html_e( 'Left', 'cavinx-auth-portal' ); ?></span><input id="cavinx-auth-layout-offset-left" type="number" step="1" name="scene[layout_offset_left]" value="<?php echo esc_attr( (string) ( $scene['layout_offset_left'] ?? 0 ) ); ?>"></label>
										</div>
									</div>

									<label class="cavinx-auth-scene-field">
										<span><?php esc_html_e( 'Block Depth (Z-index)', 'cavinx-auth-portal' ); ?></span>
										<input id="cavinx-auth-layout-z-index" type="number" step="1" name="scene[layout_z_index]" value="<?php echo esc_attr( (string) ( $scene['layout_z_index'] ?? 0 ) ); ?>">
									</label>

									<label class="cavinx-auth-scene-field">
										<span><?php esc_html_e( 'Card Alignment', 'cavinx-auth-portal' ); ?></span>
										<select id="cavinx-auth-card-align" name="scene[card_align]">
										<option value="left" <?php selected( 'left', $scene['card_align'] ); ?>><?php esc_html_e( 'Left', 'cavinx-auth-portal' ); ?></option>
										<option value="center" <?php selected( 'center', $scene['card_align'] ); ?>><?php esc_html_e( 'Center', 'cavinx-auth-portal' ); ?></option>
										<option value="right" <?php selected( 'right', $scene['card_align'] ); ?>><?php esc_html_e( 'Right', 'cavinx-auth-portal' ); ?></option>
									</select>
								</label>

								<label class="cavinx-auth-scene-field">
									<span><?php esc_html_e( 'Card Title', 'cavinx-auth-portal' ); ?></span>
									<input id="cavinx-auth-card-title" type="text" name="scene[title]" value="<?php echo esc_attr( $scene['title'] ); ?>">
								</label>

								<label class="cavinx-auth-scene-field">
									<span><?php esc_html_e( 'Card Subtitle', 'cavinx-auth-portal' ); ?></span>
									<input id="cavinx-auth-card-subtitle" type="text" name="scene[subtitle]" value="<?php echo esc_attr( $scene['subtitle'] ); ?>">
								</label>

								<label class="cavinx-auth-scene-field">
									<span><?php esc_html_e( 'Card Footer', 'cavinx-auth-portal' ); ?></span>
									<input id="cavinx-auth-card-footer" type="text" name="scene[footer_text]" value="<?php echo esc_attr( $scene['footer_text'] ); ?>">
								</label>

								<label class="cavinx-auth-scene-checkbox">
									<input id="cavinx-auth-show-layers" type="checkbox" name="scene[show_layers]" value="1" <?php checked( ! empty( $scene['show_layers'] ) ); ?>>
									<?php esc_html_e( 'Render layers over background in frontend scene', 'cavinx-auth-portal' ); ?>
								</label>
							</div>

							<div class="cavinx-auth-inspector-section cavinx-auth-inspector-section--authmeta">
								<h4><?php esc_html_e( 'Connexion Auth Settings', 'cavinx-auth-portal' ); ?></h4>

								<div class="cavinx-auth-authmeta-item">
									<span class="cavinx-auth-authmeta-label"><?php esc_html_e( 'Media base', 'cavinx-auth-portal' ); ?> :</span>
									<div class="cavinx-auth-authmeta-value"><code><?php echo esc_html( $upload_baseurl ); ?></code></div>
								</div>

								<div class="cavinx-auth-authmeta-item">
									<span class="cavinx-auth-authmeta-label"><?php esc_html_e( 'Server Folder', 'cavinx-auth-portal' ); ?> :</span>
									<div class="cavinx-auth-authmeta-value"><code><?php echo esc_html( $upload_basedir ); ?></code></div>
								</div>

								<div class="cavinx-auth-authmeta-item">
									<span class="cavinx-auth-authmeta-label"><?php esc_html_e( 'Generated code', 'cavinx-auth-portal' ); ?> :</span>
									<div class="cavinx-auth-authmeta-value">
										<code>[cavinx_auth_scene_native]</code> <?php esc_html_e( 'or', 'cavinx-auth-portal' ); ?> <code>[cavinx_auth_login]</code>
									</div>
								</div>
							</div>

							<div class="cavinx-auth-inspector-section cavinx-auth-inspector-section--layer">
								<h4><?php esc_html_e( 'Layer Options', 'cavinx-auth-portal' ); ?></h4>
								<p id="cavinx-auth-inspector-empty"><?php esc_html_e( 'Select a layer to edit its settings.', 'cavinx-auth-portal' ); ?></p>
								<div id="cavinx-auth-inspector-fields" class="cavinx-auth-inspector-fields">
									<label><?php esc_html_e( 'Name', 'cavinx-auth-portal' ); ?><input id="cavinx-inspector-name" type="text"></label>
									<label><?php esc_html_e( 'Image', 'cavinx-auth-portal' ); ?><input id="cavinx-inspector-image" type="text" placeholder="2026/02/file.webp"></label>
									<button type="button" class="button" id="cavinx-auth-inspector-image-select"><?php esc_html_e( 'Select Media', 'cavinx-auth-portal' ); ?></button>
									<div class="cavinx-auth-inspector-grid">
										<label>X<input id="cavinx-inspector-x" type="text"></label>
										<label>Y<input id="cavinx-inspector-y" type="text"></label>
										<label>W<input id="cavinx-inspector-w" type="text"></label>
										<label>Z<input id="cavinx-inspector-z" type="number" step="1"></label>
										<label><?php esc_html_e( 'Opacity', 'cavinx-auth-portal' ); ?><input id="cavinx-inspector-opacity" type="text"></label>
										<label><?php esc_html_e( 'Range', 'cavinx-auth-portal' ); ?><input id="cavinx-inspector-range" type="text"></label>
										<label><?php esc_html_e( 'Start', 'cavinx-auth-portal' ); ?><input id="cavinx-inspector-start" type="text"></label>
										<label><?php esc_html_e( 'Duration', 'cavinx-auth-portal' ); ?><input id="cavinx-inspector-duration" type="text"></label>
									</div>
									<label class="cavinx-auth-inspector-toggle"><input id="cavinx-inspector-float" type="checkbox"> <?php esc_html_e( 'Float animation', 'cavinx-auth-portal' ); ?></label>
									<label class="cavinx-auth-inspector-toggle"><input id="cavinx-inspector-hidden" type="checkbox"> <?php esc_html_e( 'Hidden', 'cavinx-auth-portal' ); ?></label>
									<label
										class="cavinx-auth-inspector-toggle cavinx-auth-inspector-toggle--locked"
										data-label-locked="<?php esc_attr_e( 'Layer locked', 'cavinx-auth-portal' ); ?>"
										data-label-unlocked="<?php esc_attr_e( 'Layer unlocked', 'cavinx-auth-portal' ); ?>"
										data-lock-state="<?php esc_attr_e( 'Layer unlocked', 'cavinx-auth-portal' ); ?>"
									>
										<input id="cavinx-inspector-locked" type="checkbox" title="<?php esc_attr_e( 'Layer unlocked', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Layer unlocked', 'cavinx-auth-portal' ); ?>">
										<span class="screen-reader-text cavinx-auth-inspector-lock-text"><?php esc_html_e( 'Layer lock', 'cavinx-auth-portal' ); ?></span>
									</label>
								</div>
							</div>

							<div class="cavinx-auth-inspector-section cavinx-auth-inspector-section--animation">
								<h4><?php esc_html_e( 'Animation Builder', 'cavinx-auth-portal' ); ?></h4>
								<p class="cavinx-auth-anim-builder-help"><?php esc_html_e( 'Use combinable blocks: effect + direction + speed (+ optional timing).', 'cavinx-auth-portal' ); ?></p>

								<div id="cavinx-auth-anim-builder" class="cavinx-auth-anim-builder">
									<input id="cavinx-inspector-anim-effect" type="hidden" value="slide">
									<input id="cavinx-inspector-anim-direction" type="hidden" value="none">
									<input id="cavinx-inspector-anim-speed" type="hidden" value="normal">

									<section class="cavinx-auth-anim-group" data-anim-group="effect">
										<h5><?php esc_html_e( 'Effect', 'cavinx-auth-portal' ); ?></h5>
										<div class="cavinx-auth-anim-icons" role="list">
											<button type="button" class="cavinx-auth-anim-btn" data-anim-target="effect" data-anim-value="slide" title="<?php esc_attr_e( 'Slide', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Slide', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-move"></span></button>
											<button type="button" class="cavinx-auth-anim-btn" data-anim-target="effect" data-anim-value="fade" title="<?php esc_attr_e( 'Fade', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Fade', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-visibility"></span></button>
											<button type="button" class="cavinx-auth-anim-btn" data-anim-target="effect" data-anim-value="zoom" title="<?php esc_attr_e( 'Zoom', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Zoom', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-search"></span></button>
											<button type="button" class="cavinx-auth-anim-btn" data-anim-target="effect" data-anim-value="rotate" title="<?php esc_attr_e( 'Rotate', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Rotate', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-update"></span></button>
											<button type="button" class="cavinx-auth-anim-btn" data-anim-target="effect" data-anim-value="blur" title="<?php esc_attr_e( 'Blur', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Blur', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-image-filter"></span></button>
											<button type="button" class="cavinx-auth-anim-btn" data-anim-target="effect" data-anim-value="bounce" title="<?php esc_attr_e( 'Bounce', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Bounce', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-arrow-down-alt"></span></button>
										</div>
									</section>

									<section class="cavinx-auth-anim-group" data-anim-group="direction">
										<h5><?php esc_html_e( 'Direction', 'cavinx-auth-portal' ); ?></h5>
										<div class="cavinx-auth-anim-icons" role="list">
											<button type="button" class="cavinx-auth-anim-btn is-direction" data-anim-target="direction" data-anim-value="none" title="<?php esc_attr_e( 'None', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'None', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-minus"></span></button>
											<button type="button" class="cavinx-auth-anim-btn is-direction" data-anim-target="direction" data-anim-value="t" title="<?php esc_attr_e( 'Top', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Top', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></button>
											<button type="button" class="cavinx-auth-anim-btn is-direction" data-anim-target="direction" data-anim-value="b" title="<?php esc_attr_e( 'Bottom', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Bottom', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></button>
											<button type="button" class="cavinx-auth-anim-btn is-direction" data-anim-target="direction" data-anim-value="l" title="<?php esc_attr_e( 'Left', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Left', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></button>
											<button type="button" class="cavinx-auth-anim-btn is-direction" data-anim-target="direction" data-anim-value="r" title="<?php esc_attr_e( 'Right', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Right', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></button>
											<button type="button" class="cavinx-auth-anim-btn is-direction" data-anim-target="direction" data-anim-value="tl" title="<?php esc_attr_e( 'Top Left', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Top Left', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></button>
											<button type="button" class="cavinx-auth-anim-btn is-direction" data-anim-target="direction" data-anim-value="tr" title="<?php esc_attr_e( 'Top Right', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Top Right', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></button>
											<button type="button" class="cavinx-auth-anim-btn is-direction" data-anim-target="direction" data-anim-value="bl" title="<?php esc_attr_e( 'Bottom Left', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Bottom Left', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></button>
											<button type="button" class="cavinx-auth-anim-btn is-direction" data-anim-target="direction" data-anim-value="br" title="<?php esc_attr_e( 'Bottom Right', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Bottom Right', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></button>
										</div>
									</section>

									<section class="cavinx-auth-anim-group" data-anim-group="speed">
										<h5><?php esc_html_e( 'Speed', 'cavinx-auth-portal' ); ?></h5>
										<div class="cavinx-auth-anim-icons" role="list">
											<button type="button" class="cavinx-auth-anim-btn" data-anim-target="speed" data-anim-value="slow" title="<?php esc_attr_e( 'Slow', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Slow', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-controls-play"></span></button>
											<button type="button" class="cavinx-auth-anim-btn" data-anim-target="speed" data-anim-value="normal" title="<?php esc_attr_e( 'Normal', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Normal', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-marker"></span></button>
											<button type="button" class="cavinx-auth-anim-btn" data-anim-target="speed" data-anim-value="fast" title="<?php esc_attr_e( 'Fast', 'cavinx-auth-portal' ); ?>" aria-label="<?php esc_attr_e( 'Fast', 'cavinx-auth-portal' ); ?>"><span class="dashicons dashicons-controls-forward"></span></button>
										</div>
									</section>

									<section class="cavinx-auth-anim-advanced">
										<h5><?php esc_html_e( 'Advanced', 'cavinx-auth-portal' ); ?></h5>
										<div class="cavinx-auth-anim-advanced-grid">
											<label>
												<span><?php esc_html_e( 'Easing', 'cavinx-auth-portal' ); ?></span>
												<select id="cavinx-inspector-anim-easing">
													<?php foreach ( $animation_choices['easing'] as $easing_key ) : ?>
														<option value="<?php echo esc_attr( (string) $easing_key ); ?>"><?php echo esc_html( (string) $easing_key ); ?></option>
													<?php endforeach; ?>
												</select>
											</label>
											<label>
												<span><?php esc_html_e( 'Delay', 'cavinx-auth-portal' ); ?></span>
												<input id="cavinx-inspector-anim-delay" type="text" value="0ms" placeholder="0ms">
											</label>
											<label>
												<span><?php esc_html_e( 'Duration', 'cavinx-auth-portal' ); ?></span>
												<input id="cavinx-inspector-anim-duration" type="text" value="800ms" placeholder="800ms">
											</label>
										</div>
									</section>

									<div class="cavinx-auth-anim-signature-wrap">
										<span><?php esc_html_e( 'Output', 'cavinx-auth-portal' ); ?></span>
										<code id="cavinx-auth-anim-signature">slide + none + normal</code>
									</div>
								</div>
							</div>
						</aside>
					</div>

						<div class="cavinx-auth-builder-timeline">
							<h3><?php esc_html_e( 'Timeline (preview)', 'cavinx-auth-portal' ); ?></h3>
							<div id="cavinx-auth-timeline" class="cavinx-auth-timeline"></div>
						</div>
					</div>

					<div id="cavinx-auth-rename-modal" class="cavinx-auth-rename-modal" hidden aria-hidden="true">
						<div class="cavinx-auth-rename-modal__backdrop"></div>
						<div class="cavinx-auth-rename-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="cavinx-auth-rename-title">
							<h3 id="cavinx-auth-rename-title"><?php esc_html_e( 'Rename Layer', 'cavinx-auth-portal' ); ?></h3>
							<p><?php esc_html_e( 'Set a new name for the selected layer.', 'cavinx-auth-portal' ); ?></p>
							<label for="cavinx-auth-rename-input" class="screen-reader-text"><?php esc_html_e( 'Layer Name', 'cavinx-auth-portal' ); ?></label>
							<input type="text" id="cavinx-auth-rename-input" maxlength="120" autocomplete="off">
							<div class="cavinx-auth-rename-modal__actions">
								<button type="button" class="button" id="cavinx-auth-rename-cancel"><?php esc_html_e( 'Cancel', 'cavinx-auth-portal' ); ?></button>
								<button type="button" class="button button-primary" id="cavinx-auth-rename-save"><?php esc_html_e( 'Save Name', 'cavinx-auth-portal' ); ?></button>
							</div>
						</div>
					</div>

					<div id="cavinx-auth-context-menu" class="cavinx-auth-context-menu" hidden aria-hidden="true">
						<div class="cavinx-auth-context-menu__menu" data-menu="layer" role="menu" hidden>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="add-layer" role="menuitem"><?php esc_html_e( 'Add new layer', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="duplicate-layer" role="menuitem"><?php esc_html_e( 'Duplicate', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item is-danger" data-action="delete-layer" role="menuitem"><?php esc_html_e( 'Delete', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="rename-layer" role="menuitem"><?php esc_html_e( 'Rename', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="toggle-lock" role="menuitem"><?php esc_html_e( 'Lock/Unlock', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="toggle-hidden" role="menuitem"><?php esc_html_e( 'Hide/Show', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="set-layer-color" role="menuitem"><?php esc_html_e( 'Set layer color', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="copy-animation" role="menuitem"><?php esc_html_e( 'Copy animation settings', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="paste-animation" role="menuitem"><?php esc_html_e( 'Paste animation settings', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="reset-animation" role="menuitem"><?php esc_html_e( 'Reset animation', 'cavinx-auth-portal' ); ?></button>
						</div>

						<div class="cavinx-auth-context-menu__menu" data-menu="scene" role="menu" hidden>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="add-layer-at-cursor" role="menuitem"><?php esc_html_e( 'Add new layer at cursor position', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="paste-layer" role="menuitem"><?php esc_html_e( 'Paste', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="toggle-grid" role="menuitem"><?php esc_html_e( 'Toggle grid', 'cavinx-auth-portal' ); ?></button>
							<button type="button" class="cavinx-auth-context-menu__item" data-action="toggle-snap" role="menuitem"><?php esc_html_e( 'Toggle snap', 'cavinx-auth-portal' ); ?></button>
						</div>
					</div>

					<details class="cavinx-auth-advanced-table">
					<summary><?php esc_html_e( 'Advanced Layer Table', 'cavinx-auth-portal' ); ?></summary>
					<table class="cavinx-auth-layers-table">
						<thead>
							<tr>
								<th>#</th>
								<th><?php esc_html_e( 'Name', 'cavinx-auth-portal' ); ?></th>
								<th><?php esc_html_e( 'Image/SVG URL', 'cavinx-auth-portal' ); ?></th>
								<th>X</th>
								<th>Y</th>
								<th>W</th>
								<th>Z</th>
								<th>Opacity</th>
								<th>Range</th>
								<th>Duration</th>
								<th>Float</th>
								<th>Hide</th>
								<th>Lock</th>
								<th><?php esc_html_e( 'Actions', 'cavinx-auth-portal' ); ?></th>
							</tr>
						</thead>
						<tbody id="cavinx-auth-layers-body">
							<?php foreach ( $layers as $index => $layer ) : ?>
								<?php cavinx_auth_portal_render_layer_admin_row( $index, $layer ); ?>
							<?php endforeach; ?>
						</tbody>
					</table>
					<p class="cavinx-auth-layers-toolbar">
						<button type="button" class="button cavinx-auth-add-layer" data-layer-type="image"><?php esc_html_e( 'Add layer', 'cavinx-auth-portal' ); ?></button>
					</p>
				</details>
			</form>

		<script type="text/template" id="tmpl-cavinx-auth-layer-row">
			<?php
				ob_start();
					cavinx_auth_portal_render_layer_admin_row(
						'__index__',
						array(
							'id'       => sanitize_key( uniqid( 'layer_' ) ),
							'name'     => 'Layer',
							'type'     => 'image',
							'image'    => '',
							'x'        => '50%',
							'y'        => '50%',
							'w'        => '36%',
								'opacity'  => '1',
								'z'        => 2,
								'range'    => '24px',
								'start'    => '0s',
								'duration' => '16s',
								'float'    => 1,
								'hidden'   => 0,
								'locked'   => 0,
								'accent'   => '#7e60b2',
								'accent_enabled' => 0,
								'anim_effect'    => 'slide',
								'anim_direction' => 'none',
								'anim_speed'     => 'normal',
								'anim_easing'    => 'ease-in-out',
								'anim_delay'     => '0ms',
								'anim_duration'  => '800ms',
						)
					);
			echo str_replace( array( "\n", "\r", "\t" ), '', (string) ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</script>
	</div>
	<?php
}

function cavinx_auth_portal_settings_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	if ( isset( $_POST['cavinx_auth_settings_save'] ) ) {
		check_admin_referer( 'cavinx_auth_settings_save', 'cavinx_auth_settings_nonce' );
		$raw_settings = isset( $_POST['settings'] ) ? wp_unslash( (array) $_POST['settings'] ) : array();
		$settings     = cavinx_auth_portal_sanitize_settings( $raw_settings );
		update_option( CAVINX_AUTH_PORTAL_SETTINGS_OPTION, $settings, false );
		$notice = __( 'Settings saved.', 'cavinx-auth-portal' );
	}

	$settings          = cavinx_auth_portal_get_settings();
	$native_query_key  = sanitize_key( (string) $settings['native_query_key'] );
	$native_login_link = wp_login_url();
	if ( '' !== $native_query_key ) {
		$native_login_link = add_query_arg( $native_query_key, '1', $native_login_link );
	}
	?>
	<div class="wrap cavinx-auth-settings-wrap">
		<h1><?php esc_html_e( 'Cavinx Auth Settings', 'cavinx-auth-portal' ); ?></h1>
		<p><?php esc_html_e( 'Essential plugin behavior and login parameters.', 'cavinx-auth-portal' ); ?></p>

		<?php if ( '' !== $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<form method="post">
			<?php wp_nonce_field( 'cavinx_auth_settings_save', 'cavinx_auth_settings_nonce' ); ?>

			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><label for="cavinx-setting-login-page-url"><?php esc_html_e( 'Sign-in Page URL', 'cavinx-auth-portal' ); ?></label></th>
						<td>
							<input id="cavinx-setting-login-page-url" class="regular-text" type="url" name="settings[login_page_url]" value="<?php echo esc_attr( (string) $settings['login_page_url'] ); ?>">
							<p class="description"><?php esc_html_e( 'Page used for custom login entry (Account -> Sign In).', 'cavinx-auth-portal' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="cavinx-setting-register-page-url"><?php esc_html_e( 'Create-account Page URL', 'cavinx-auth-portal' ); ?></label></th>
						<td>
							<input id="cavinx-setting-register-page-url" class="regular-text" type="url" name="settings[register_page_url]" value="<?php echo esc_attr( (string) $settings['register_page_url'] ); ?>">
							<p class="description"><?php esc_html_e( 'Destination for "Create account" link in the auth card.', 'cavinx-auth-portal' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="cavinx-setting-redirect-login"><?php esc_html_e( 'Redirect After Login', 'cavinx-auth-portal' ); ?></label></th>
						<td>
							<input id="cavinx-setting-redirect-login" class="regular-text" type="url" name="settings[redirect_after_login]" value="<?php echo esc_attr( (string) $settings['redirect_after_login'] ); ?>">
							<p class="description"><?php esc_html_e( 'Default post-login destination for users.', 'cavinx-auth-portal' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="cavinx-setting-redirect-logout"><?php esc_html_e( 'Redirect After Logout', 'cavinx-auth-portal' ); ?></label></th>
						<td>
							<input id="cavinx-setting-redirect-logout" class="regular-text" type="url" name="settings[redirect_after_logout]" value="<?php echo esc_attr( (string) $settings['redirect_after_logout'] ); ?>">
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Security / Flow', 'cavinx-auth-portal' ); ?></th>
						<td>
							<label><input type="checkbox" name="settings[redirect_wp_login]" value="1" <?php checked( ! empty( $settings['redirect_wp_login'] ) ); ?>> <?php esc_html_e( 'Redirect wp-login.php to custom sign-in page', 'cavinx-auth-portal' ); ?></label><br>
							<label><input type="checkbox" name="settings[redirect_non_admin_after_login]" value="1" <?php checked( ! empty( $settings['redirect_non_admin_after_login'] ) ); ?>> <?php esc_html_e( 'Force post-login redirect for non-admin users', 'cavinx-auth-portal' ); ?></label><br>
							<label><input type="checkbox" name="settings[allow_admin_native_login]" value="1" <?php checked( ! empty( $settings['allow_admin_native_login'] ) ); ?>> <?php esc_html_e( 'Allow admins to use native wp-login.php', 'cavinx-auth-portal' ); ?></label><br>
							<label><input type="checkbox" name="settings[allow_query_bypass]" value="1" <?php checked( ! empty( $settings['allow_query_bypass'] ) ); ?>> <?php esc_html_e( 'Allow temporary native-login bypass via URL key', 'cavinx-auth-portal' ); ?></label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="cavinx-setting-query-key"><?php esc_html_e( 'Native Login Bypass Key', 'cavinx-auth-portal' ); ?></label></th>
						<td>
							<input id="cavinx-setting-query-key" class="regular-text" type="text" name="settings[native_query_key]" value="<?php echo esc_attr( (string) $settings['native_query_key'] ); ?>">
							<p class="description"><?php esc_html_e( 'Example key used in URL: ?your_key=1', 'cavinx-auth-portal' ); ?></p>
							<p class="description">
								<?php esc_html_e( 'Current native login test URL:', 'cavinx-auth-portal' ); ?>
								<code><?php echo esc_html( $native_login_link ); ?></code>
							</p>
						</td>
					</tr>
				</tbody>
			</table>

			<?php submit_button( __( 'Save Settings', 'cavinx-auth-portal' ), 'primary', 'cavinx_auth_settings_save' ); ?>
		</form>
	</div>
	<?php
}

function cavinx_auth_portal_default_login_page_slug() {
	return 'sign-in';
}

function cavinx_auth_portal_get_login_page_url() {
	$settings = cavinx_auth_portal_get_settings();
	if ( ! empty( $settings['login_page_url'] ) ) {
		return esc_url_raw( (string) $settings['login_page_url'] );
	}

	$page = get_page_by_path( cavinx_auth_portal_default_login_page_slug() );
	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}

	return home_url( '/sign-in/' );
}

function cavinx_auth_portal_get_register_page_url() {
	$settings = cavinx_auth_portal_get_settings();
	if ( ! empty( $settings['register_page_url'] ) ) {
		return esc_url_raw( (string) $settings['register_page_url'] );
	}

	return home_url( '/create-account/' );
}

function cavinx_auth_portal_get_redirect_after_login() {
	$settings = cavinx_auth_portal_get_settings();
	if ( ! empty( $settings['redirect_after_login'] ) ) {
		return esc_url_raw( (string) $settings['redirect_after_login'] );
	}

	return home_url( '/dashboard/?tab=profile' );
}

function cavinx_auth_portal_get_redirect_after_logout() {
	$settings = cavinx_auth_portal_get_settings();
	if ( ! empty( $settings['redirect_after_logout'] ) ) {
		return esc_url_raw( (string) $settings['redirect_after_logout'] );
	}

	return home_url( '/' );
}

function cavinx_auth_portal_allow_native_wp_login() {
	$settings = cavinx_auth_portal_get_settings();

	if ( ! empty( $settings['allow_admin_native_login'] ) && is_user_logged_in() && current_user_can( 'manage_options' ) ) {
		return true;
	}

	if ( ! empty( $settings['allow_query_bypass'] ) ) {
		$query_key = sanitize_key( (string) $settings['native_query_key'] );
		if ( '' !== $query_key && isset( $_GET[ $query_key ] ) && '1' === (string) $_GET[ $query_key ] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return true;
		}
	}

	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return true;
	}

	return false;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$css_path = CAVINX_AUTH_PORTAL_PATH . 'assets/css/cavinx-auth-portal.css';
		$js_path  = CAVINX_AUTH_PORTAL_PATH . 'assets/js/cavinx-auth-portal.js';
		$css_ver  = file_exists( $css_path ) ? (string) filemtime( $css_path ) : CAVINX_AUTH_PORTAL_VERSION;
		$js_ver   = file_exists( $js_path ) ? (string) filemtime( $js_path ) : CAVINX_AUTH_PORTAL_VERSION;

		wp_register_style(
			'cavinx-auth-portal',
			CAVINX_AUTH_PORTAL_URL . 'assets/css/cavinx-auth-portal.css',
			array(),
			$css_ver
		);

		wp_register_script(
			'cavinx-auth-portal',
			CAVINX_AUTH_PORTAL_URL . 'assets/js/cavinx-auth-portal.js',
			array(),
			$js_ver,
			true
		);
	}
);

add_filter(
	'login_url',
	function ( $login_url, $redirect, $force_reauth ) {
		$settings = cavinx_auth_portal_get_settings();
		if ( empty( $settings['redirect_wp_login'] ) ) {
			return $login_url;
		}

		if ( cavinx_auth_portal_allow_native_wp_login() ) {
			return $login_url;
		}

		$url  = cavinx_auth_portal_get_login_page_url();
		$args = array();

		if ( ! empty( $redirect ) ) {
			$args['redirect_to'] = $redirect;
		}

		if ( $force_reauth ) {
			$args['reauth'] = '1';
		}

		if ( ! empty( $args ) ) {
			$url = add_query_arg( $args, $url );
		}

		return $url;
	},
	10,
	3
);

add_action(
	'login_init',
	function () {
		$settings = cavinx_auth_portal_get_settings();
		if ( empty( $settings['redirect_wp_login'] ) ) {
			return;
		}

		if ( cavinx_auth_portal_allow_native_wp_login() ) {
			return;
		}

		if ( 'POST' === $_SERVER['REQUEST_METHOD'] ) {
			return;
		}

		$allowed_actions = array( 'lostpassword', 'retrievepassword', 'rp', 'resetpass', 'logout', 'postpass', 'checkemail', 'confirmaction' );
		$action          = isset( $_REQUEST['action'] ) ? sanitize_key( (string) wp_unslash( $_REQUEST['action'] ) ) : 'login';

		if ( in_array( $action, $allowed_actions, true ) ) {
			return;
		}

		if ( isset( $_GET['interim-login'] ) || isset( $_GET['loginSocial'] ) || isset( $_GET['nsl'] ) ) {
			return;
		}

		$target = cavinx_auth_portal_get_login_page_url();
		$args   = array();

		if ( isset( $_GET['redirect_to'] ) ) {
			$args['redirect_to'] = wp_unslash( (string) $_GET['redirect_to'] );
		}

		if ( isset( $_GET['reauth'] ) ) {
			$args['reauth'] = '1';
		}

		if ( ! empty( $args ) ) {
			$target = add_query_arg( $args, $target );
		}

		wp_safe_redirect( $target );
		exit;
	},
	1
);

add_filter(
	'login_redirect',
	function ( $redirect_to, $requested_redirect_to, $user ) {
		$settings = cavinx_auth_portal_get_settings();
		if (
			$user instanceof WP_User &&
			! user_can( $user, 'manage_options' ) &&
			! empty( $settings['redirect_non_admin_after_login'] )
		) {
			return cavinx_auth_portal_get_redirect_after_login();
		}

		return $redirect_to;
	},
	10,
	3
);

add_filter(
	'logout_redirect',
	function ( $redirect_to, $requested_redirect_to, $user ) {
		if ( $user instanceof WP_User && user_can( $user, 'manage_options' ) ) {
			return $redirect_to;
		}

		return cavinx_auth_portal_get_redirect_after_logout();
	},
	10,
	3
);

function cavinx_auth_portal_render_nextend_buttons( $redirect ) {
	/*
	 * Social providers are rendered by Nextend inside wp_login_form()
	 * (login_form_bottom) so we avoid duplicating a second block on top.
	 */
	return '';
}

function cavinx_auth_portal_render_login_form_without_embedded_social( $form_args ) {
	/*
	 * Keep embedded social icons under the form (single source of truth).
	 */
	return wp_login_form( $form_args );
}

function cavinx_auth_portal_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'title'       => __( 'Sign In', 'cavinx-auth-portal' ),
			'subtitle'    => __( 'Access your Cavinx account securely.', 'cavinx-auth-portal' ),
			'bg_image'    => '',
			'footer_text' => '',
			'force_form'  => '0',
		),
		$atts,
		'cavinx_auth_portal'
	);

	$force_form = in_array( strtolower( trim( (string) $atts['force_form'] ) ), array( '1', 'true', 'yes', 'on' ), true );

	if ( is_user_logged_in() && ! $force_form ) {
		return '<div class="cavinx-auth-portal__already"><a href="' . esc_url( cavinx_auth_portal_get_redirect_after_login() ) . '">Go to dashboard</a></div>';
	}

	wp_enqueue_style( 'cavinx-auth-portal' );
	wp_enqueue_script( 'cavinx-auth-portal' );

	$redirect_to = cavinx_auth_portal_get_redirect_after_login();
	$lost_url    = wp_lostpassword_url( cavinx_auth_portal_get_login_page_url() );
	$register    = cavinx_auth_portal_get_register_page_url();
	$form_args   = array(
		'echo'           => false,
		'remember'       => true,
		'redirect'       => $redirect_to,
		'label_log_in'   => __( 'Sign In', 'cavinx-auth-portal' ),
		'label_username' => __( 'Email or Username', 'cavinx-auth-portal' ),
		'label_password' => __( 'Password', 'cavinx-auth-portal' ),
		'label_remember' => __( 'Remember Me', 'cavinx-auth-portal' ),
	);

	$style_attr      = '';
	$portal_bg_image = cavinx_auth_portal_resolve_asset_url( (string) $atts['bg_image'] );
	if ( '' !== trim( (string) $portal_bg_image ) ) {
		$style_attr = ' style="--cavinx-auth-bg:url(\'' . esc_url( (string) $portal_bg_image ) . '\');"';
	}

	$login_form_html = cavinx_auth_portal_render_login_form_without_embedded_social( $form_args );

	ob_start();
	?>
	<section class="cavinx-auth-portal"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="cavinx-auth-portal__fx" aria-hidden="true">
			<span class="blob b1"></span>
			<span class="blob b2"></span>
			<span class="blob b3"></span>
		</div>

		<div class="cavinx-auth-portal__card">
			<h2><?php echo esc_html( $atts['title'] ); ?></h2>
			<p><?php echo esc_html( $atts['subtitle'] ); ?></p>

			<div class="cavinx-auth-portal__social">
				<?php echo cavinx_auth_portal_render_nextend_buttons( $redirect_to ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<div class="cavinx-auth-portal__form">
				<?php echo $login_form_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<div class="cavinx-auth-portal__links">
				<a href="<?php echo esc_url( $lost_url ); ?>"><?php esc_html_e( 'Forgot password?', 'cavinx-auth-portal' ); ?></a>
				<a href="<?php echo esc_url( $register ); ?>"><?php esc_html_e( 'Create account', 'cavinx-auth-portal' ); ?></a>
			</div>

			<?php if ( '' !== trim( (string) $atts['footer_text'] ) ) : ?>
				<div class="cavinx-auth-portal__footer"><?php echo esc_html( $atts['footer_text'] ); ?></div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cavinx_auth_portal', 'cavinx_auth_portal_shortcode' );

function cavinx_auth_scene_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'slider_alias' => '',
			'title'        => __( 'Sign In', 'cavinx-auth-portal' ),
			'subtitle'     => __( 'Access your Cavinx account securely.', 'cavinx-auth-portal' ),
			'footer_text'  => '',
			'force_form'   => '0',
		),
		$atts,
		'cavinx_auth_scene'
	);

	wp_enqueue_style( 'cavinx-auth-portal' );
	wp_enqueue_script( 'cavinx-auth-portal' );

	$slider_html = '';
	$alias       = sanitize_text_field( (string) $atts['slider_alias'] );

	if ( '' !== $alias && shortcode_exists( 'rev_slider' ) ) {
		$slider_html = do_shortcode(
			sprintf( '[rev_slider alias="%s"][/rev_slider]', esc_attr( $alias ) )
		);
	}

	$portal_html = cavinx_auth_portal_shortcode(
		array(
			'title'       => (string) $atts['title'],
			'subtitle'    => (string) $atts['subtitle'],
			'footer_text' => (string) $atts['footer_text'],
			'force_form'  => (string) $atts['force_form'],
		)
	);

	ob_start();
	?>
	<div class="cavinx-auth-scene">
		<?php if ( '' !== $slider_html ) : ?>
			<div class="cavinx-auth-scene__slider">
				<?php echo $slider_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
		<div class="cavinx-auth-scene__overlay">
			<?php echo $portal_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
	<?php

	return ob_get_clean();
}
add_shortcode( 'cavinx_auth_scene', 'cavinx_auth_scene_shortcode' );

function cavinx_auth_scene_native_shortcode( $atts = array() ) {
	$scene_defaults = cavinx_auth_portal_get_scene_settings();
	$atts = shortcode_atts(
			array(
				'title'          => (string) $scene_defaults['title'],
				'subtitle'       => (string) $scene_defaults['subtitle'],
			'footer_text'    => (string) $scene_defaults['footer_text'],
			'force_form'     => '0',
			'bg_image'       => (string) $scene_defaults['bg_image'],
				'bg_color'       => (string) $scene_defaults['bg_color'],
					'bg_color_mode'  => (string) $scene_defaults['bg_color_mode'],
					'bg_color_rgb'   => (string) $scene_defaults['bg_color_rgb'],
					'bg_color_cmyk'  => (string) $scene_defaults['bg_color_cmyk'],
					'layout_mode'    => (string) $scene_defaults['layout_mode'],
					'layout_offset_top' => (string) $scene_defaults['layout_offset_top'],
					'layout_offset_right' => (string) $scene_defaults['layout_offset_right'],
					'layout_offset_bottom' => (string) $scene_defaults['layout_offset_bottom'],
					'layout_offset_left' => (string) $scene_defaults['layout_offset_left'],
					'layout_z_index' => (string) $scene_defaults['layout_z_index'],
					'show_layers'    => ! empty( $scene_defaults['show_layers'] ) ? '1' : '0',
				'character_image'=> '',
				'character_x'    => '8%',
				'character_y'    => '88%',
			'character_w'    => '42%',
				'character_opacity' => '1',
				'character_range'   => '36px',
				'character_start'   => '0s',
				'character_duration'=> '16s',
				'character_float'   => '1',
				'card_align'        => (string) $scene_defaults['card_align'],
		),
		$atts,
		'cavinx_auth_scene_native'
	);

	wp_enqueue_style( 'cavinx-auth-portal' );
	wp_enqueue_script( 'cavinx-auth-portal' );

	$portal_html = cavinx_auth_portal_shortcode(
		array(
			'title'       => (string) $atts['title'],
			'subtitle'    => (string) $atts['subtitle'],
			'footer_text' => (string) $atts['footer_text'],
			'force_form'  => (string) $atts['force_form'],
		)
	);

		$card_align      = sanitize_key( (string) $atts['card_align'] );
		if ( ! in_array( $card_align, array( 'left', 'center', 'right' ), true ) ) {
			$card_align = 'center';
		}
			$layout_mode = sanitize_key( (string) $atts['layout_mode'] );
			if ( ! in_array( $layout_mode, array( 'standard', 'full_screen' ), true ) ) {
				$layout_mode = 'standard';
			}
			$layout_offset_top = max( -2000, min( 2000, (int) $atts['layout_offset_top'] ) );
			$layout_offset_right = max( -2000, min( 2000, (int) $atts['layout_offset_right'] ) );
			$layout_offset_bottom = max( -2000, min( 2000, (int) $atts['layout_offset_bottom'] ) );
			$layout_offset_left = max( -2000, min( 2000, (int) $atts['layout_offset_left'] ) );
			$layout_z_index = max( -1000, min( 1000, (int) $atts['layout_z_index'] ) );
				if ( cavinx_auth_portal_is_current_login_page() ) {
					$layout_mode = 'full_screen';
				}

	$show_layers = in_array( strtolower( trim( (string) $atts['show_layers'] ) ), array( '1', 'true', 'yes', 'on' ), true );
	$layers      = $show_layers ? cavinx_auth_portal_get_layers() : array();
	if ( empty( $layers ) && '' !== trim( (string) $atts['character_image'] ) ) {
		$legacy_float = in_array( strtolower( trim( (string) $atts['character_float'] ) ), array( '1', 'true', 'yes', 'on' ), true );
		$layers       = array(
			array(
				'id'       => sanitize_key( uniqid( 'layer_' ) ),
				'name'     => 'Character',
				'image'    => esc_url_raw( (string) $atts['character_image'] ),
				'x'        => cavinx_auth_portal_sanitize_css_dimension( $atts['character_x'], '8%' ),
				'y'        => cavinx_auth_portal_sanitize_css_dimension( $atts['character_y'], '88%' ),
				'w'        => cavinx_auth_portal_sanitize_css_dimension( $atts['character_w'], '42%' ),
					'opacity'  => cavinx_auth_portal_sanitize_css_number( $atts['character_opacity'], '1' ),
					'z'        => 2,
					'range'    => cavinx_auth_portal_sanitize_css_dimension( $atts['character_range'], '36px' ),
					'start'    => cavinx_auth_portal_sanitize_time_value( $atts['character_start'], '0s' ),
					'duration' => cavinx_auth_portal_sanitize_time_value( $atts['character_duration'], '16s' ),
					'float'    => $legacy_float ? 1 : 0,
					'hidden'   => 0,
					'locked'   => 0,
			),
		);
	}

	$layers_markup = cavinx_auth_portal_render_layers_markup( $layers );

		$inline_styles = array();
		$bg_color      = cavinx_auth_portal_normalize_hex_color( (string) $atts['bg_color'], (string) $scene_defaults['bg_color'] );
		$bg_image      = cavinx_auth_portal_resolve_asset_url( (string) $atts['bg_image'] );
	if ( '' !== $bg_color ) {
		$bg_color_rgb   = cavinx_auth_portal_hex_to_rgb_channels( $bg_color );
		$inline_styles[] = '--cavinx-native-bg-color:' . $bg_color;
		$inline_styles[] = '--cavinx-native-bg-color-rgb:' . implode( ',', array_map( 'intval', $bg_color_rgb ) );
	}
		if ( '' !== trim( (string) $bg_image ) ) {
			$inline_styles[] = '--cavinx-native-bg:url(\'' . esc_url( (string) $bg_image ) . '\')';
		}
		$inline_styles[] = '--cavinx-layout-offset-top:' . $layout_offset_top . 'px';
		$inline_styles[] = '--cavinx-layout-offset-right:' . $layout_offset_right . 'px';
		$inline_styles[] = '--cavinx-layout-offset-bottom:' . $layout_offset_bottom . 'px';
		$inline_styles[] = '--cavinx-layout-offset-left:' . $layout_offset_left . 'px';
		$inline_styles[] = '--cavinx-layout-z-index:' . $layout_z_index;

		$wrapper_classes = 'cavinx-auth-native-scene cavinx-auth-native-scene--align-' . $card_align;
		if ( 'full_screen' === $layout_mode ) {
			$wrapper_classes .= ' cavinx-auth-native-scene--fullscreen';
		}
		if ( '' === trim( (string) $layers_markup ) ) {
			$wrapper_classes .= ' cavinx-auth-native-scene--no-layers';
		}

	$style_attr = '';
	if ( ! empty( $inline_styles ) ) {
		$style_attr = ' style="' . esc_attr( implode( ';', $inline_styles ) ) . '"';
	}

	ob_start();
	?>
	<div class="<?php echo esc_attr( $wrapper_classes ); ?>"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="cavinx-auth-native-scene__bg" aria-hidden="true"></div>
		<?php echo $layers_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="cavinx-auth-native-scene__overlay">
			<?php echo $portal_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
	<?php

	return ob_get_clean();
}
add_shortcode( 'cavinx_auth_scene_native', 'cavinx_auth_scene_native_shortcode' );

function cavinx_auth_login_shortcode( $atts = array() ) {
	return cavinx_auth_scene_native_shortcode( $atts );
}
add_shortcode( 'cavinx_auth_login', 'cavinx_auth_login_shortcode' );

function cavinx_auth_portal_is_current_login_page() {
	if ( ! is_singular( 'page' ) ) {
		return false;
	}

	$post_id = get_queried_object_id();
	if ( $post_id <= 0 ) {
		return false;
	}

	$login_url  = cavinx_auth_portal_get_login_page_url();
	$login_path = (string) wp_parse_url( $login_url, PHP_URL_PATH );
	$post_path  = (string) wp_parse_url( get_permalink( $post_id ), PHP_URL_PATH );

	if ( '' === $login_path || '' === $post_path ) {
		return false;
	}

	return trailingslashit( $post_path ) === trailingslashit( $login_path );
}

add_filter(
	'the_content',
	function ( $content ) {
		if ( is_admin() || ! is_main_query() || ! in_the_loop() ) {
			return $content;
		}

		if ( ! cavinx_auth_portal_is_current_login_page() ) {
			return $content;
		}

		$registered_shortcodes = array(
			'cavinx_auth_login',
			'cavinx_auth_scene_native',
			'cavinx_auth_portal',
			'cavinx_auth_scene',
		);

		foreach ( $registered_shortcodes as $shortcode_tag ) {
			if ( has_shortcode( (string) $content, $shortcode_tag ) ) {
				return $content;
			}
		}

			$fallback_markup = cavinx_auth_login_shortcode(
				array(
					'force_form' => '1',
				)
			);

		if ( '' === trim( (string) $fallback_markup ) ) {
			return $content;
		}

			/*
			 * Security page behavior:
			 * render only the native auth scene to avoid extra page builders
			 * blocks (headers/sections) stealing viewport area.
			 */
			return (string) $fallback_markup;
		},
		20
	);

add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_admin() ) {
			return $classes;
		}

		if ( cavinx_auth_portal_is_current_login_page() ) {
			$classes[] = 'cavinx-auth-login-page';
		}

		return $classes;
	},
	20
);

add_action(
	'template_redirect',
	function () {
		if ( is_admin() || ! cavinx_auth_portal_is_current_login_page() ) {
			return;
		}

		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		if ( ! defined( 'DONOTCACHEDB' ) ) {
			define( 'DONOTCACHEDB', true );
		}
		if ( ! defined( 'DONOTMINIFY' ) ) {
			define( 'DONOTMINIFY', true );
		}

		if ( ! headers_sent() ) {
			nocache_headers();
			header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0', true );
			header( 'Pragma: no-cache', true );
			header( 'Expires: Wed, 11 Jan 1984 05:00:00 GMT', true );
		}
	},
	1
);
