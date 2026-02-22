<?php
/**
 * Plugin Name: Cavinx Matches
 * Description: Native match manager for Cavinx: custom post type, match metadata, shortcode rendering, and sync-ready settings.
 * Version: 1.0.0
 * Author: Cavinx
 * Text Domain: cavinx-matches
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CAVINX_MATCHES_VERSION', '1.0.0' );
define( 'CAVINX_MATCHES_FILE', __FILE__ );
define( 'CAVINX_MATCHES_DIR', plugin_dir_path( __FILE__ ) );
define( 'CAVINX_MATCHES_URL', plugin_dir_url( __FILE__ ) );

function cavinx_matches_activate() {
	if ( ! wp_next_scheduled( 'cavinx_matches_sync_event' ) ) {
		wp_schedule_event( time() + 60, 'hourly', 'cavinx_matches_sync_event' );
	}
}
register_activation_hook( CAVINX_MATCHES_FILE, 'cavinx_matches_activate' );

function cavinx_matches_deactivate() {
	$timestamp = wp_next_scheduled( 'cavinx_matches_sync_event' );
	if ( $timestamp ) {
		wp_unschedule_event( $timestamp, 'cavinx_matches_sync_event' );
	}
}
register_deactivation_hook( CAVINX_MATCHES_FILE, 'cavinx_matches_deactivate' );

function cavinx_matches_option_name() {
	return 'cavinx_matches_settings';
}

function cavinx_matches_get_settings() {
	$defaults = array(
		'provider'      => 'toornament',
		'api_key'       => '',
		'default_stage' => '',
	);
	$saved = get_option( cavinx_matches_option_name(), array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, $defaults );
}

function cavinx_matches_register_post_type() {
	register_post_type(
		'cavinx_match',
		array(
			'labels' => array(
				'name'               => __( 'Matches', 'cavinx-matches' ),
				'singular_name'      => __( 'Match', 'cavinx-matches' ),
				'add_new'            => __( 'Add Match', 'cavinx-matches' ),
				'add_new_item'       => __( 'Add New Match', 'cavinx-matches' ),
				'edit_item'          => __( 'Edit Match', 'cavinx-matches' ),
				'new_item'           => __( 'New Match', 'cavinx-matches' ),
				'view_item'          => __( 'View Match', 'cavinx-matches' ),
				'search_items'       => __( 'Search Matches', 'cavinx-matches' ),
				'not_found'          => __( 'No matches found', 'cavinx-matches' ),
				'not_found_in_trash' => __( 'No matches in trash', 'cavinx-matches' ),
			),
			'public'             => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'publicly_queryable' => false,
			'exclude_from_search'=> true,
			'has_archive'        => false,
			'menu_icon'          => 'dashicons-chart-line',
			'supports'           => array( 'title', 'excerpt', 'page-attributes' ),
			'rewrite'            => false,
		)
	);
}
add_action( 'init', 'cavinx_matches_register_post_type' );

function cavinx_matches_meta_keys() {
	return array(
		'tournament' => 'cavinx_match_tournament',
		'home_team'  => 'cavinx_match_home_team',
		'away_team'  => 'cavinx_match_away_team',
		'home_score' => 'cavinx_match_home_score',
		'away_score' => 'cavinx_match_away_score',
		'kickoff'    => 'cavinx_match_kickoff_utc',
		'state'      => 'cavinx_match_state',
		'stream'     => 'cavinx_match_stream_url',
		'replay'     => 'cavinx_match_replay_url',
		'provider'   => 'cavinx_match_provider',
		'source_id'  => 'cavinx_match_source_id',
	);
}

function cavinx_matches_add_meta_box() {
	add_meta_box(
		'cavinx-matches-settings',
		__( 'Match Details', 'cavinx-matches' ),
		'cavinx_matches_render_metabox',
		'cavinx_match',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'cavinx_matches_add_meta_box' );

function cavinx_matches_render_metabox( $post ) {
	$keys = cavinx_matches_meta_keys();
	$vals = array();
	foreach ( $keys as $k => $meta_key ) {
		$vals[ $k ] = get_post_meta( $post->ID, $meta_key, true );
	}
	if ( '' === (string) $vals['state'] ) {
		$vals['state'] = 'upcoming';
	}

	wp_nonce_field( 'cavinx_matches_save_meta', 'cavinx_matches_nonce' );
	?>
	<p><label><strong><?php esc_html_e( 'Tournament', 'cavinx-matches' ); ?></strong><br><input type="text" name="cavinx_match_tournament" value="<?php echo esc_attr( (string) $vals['tournament'] ); ?>" style="width:100%;"></label></p>
	<p><label><strong><?php esc_html_e( 'Home team', 'cavinx-matches' ); ?></strong><br><input type="text" name="cavinx_match_home_team" value="<?php echo esc_attr( (string) $vals['home_team'] ); ?>" style="width:100%;"></label></p>
	<p><label><strong><?php esc_html_e( 'Away team', 'cavinx-matches' ); ?></strong><br><input type="text" name="cavinx_match_away_team" value="<?php echo esc_attr( (string) $vals['away_team'] ); ?>" style="width:100%;"></label></p>
	<p>
		<label><strong><?php esc_html_e( 'Kickoff (UTC)', 'cavinx-matches' ); ?></strong><br><input type="datetime-local" name="cavinx_match_kickoff_utc" value="<?php echo esc_attr( (string) $vals['kickoff'] ); ?>"></label>
		&nbsp;&nbsp;
		<label><strong><?php esc_html_e( 'Status', 'cavinx-matches' ); ?></strong><br>
			<select name="cavinx_match_state">
				<option value="upcoming" <?php selected( 'upcoming', (string) $vals['state'] ); ?>><?php esc_html_e( 'Upcoming', 'cavinx-matches' ); ?></option>
				<option value="live" <?php selected( 'live', (string) $vals['state'] ); ?>><?php esc_html_e( 'Live', 'cavinx-matches' ); ?></option>
				<option value="finished" <?php selected( 'finished', (string) $vals['state'] ); ?>><?php esc_html_e( 'Finished', 'cavinx-matches' ); ?></option>
			</select>
		</label>
	</p>
	<p>
		<label><strong><?php esc_html_e( 'Home score', 'cavinx-matches' ); ?></strong><br><input type="number" name="cavinx_match_home_score" min="0" step="1" value="<?php echo esc_attr( (string) $vals['home_score'] ); ?>" style="width:100px;"></label>
		&nbsp;&nbsp;
		<label><strong><?php esc_html_e( 'Away score', 'cavinx-matches' ); ?></strong><br><input type="number" name="cavinx_match_away_score" min="0" step="1" value="<?php echo esc_attr( (string) $vals['away_score'] ); ?>" style="width:100px;"></label>
	</p>
	<p><label><strong><?php esc_html_e( 'Stream URL', 'cavinx-matches' ); ?></strong><br><input type="url" name="cavinx_match_stream_url" value="<?php echo esc_attr( (string) $vals['stream'] ); ?>" style="width:100%;"></label></p>
	<p><label><strong><?php esc_html_e( 'Replay URL', 'cavinx-matches' ); ?></strong><br><input type="url" name="cavinx_match_replay_url" value="<?php echo esc_attr( (string) $vals['replay'] ); ?>" style="width:100%;"></label></p>
	<p>
		<label><strong><?php esc_html_e( 'Provider', 'cavinx-matches' ); ?></strong><br><input type="text" name="cavinx_match_provider" value="<?php echo esc_attr( (string) $vals['provider'] ); ?>" style="width:180px;"></label>
		&nbsp;&nbsp;
		<label><strong><?php esc_html_e( 'Source ID', 'cavinx-matches' ); ?></strong><br><input type="text" name="cavinx_match_source_id" value="<?php echo esc_attr( (string) $vals['source_id'] ); ?>" style="width:220px;"></label>
	</p>
	<?php
}

function cavinx_matches_save_post( $post_id ) {
	if ( ! isset( $_POST['cavinx_matches_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cavinx_matches_nonce'] ) ), 'cavinx_matches_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$keys = cavinx_matches_meta_keys();
	$map  = array(
		'tournament' => 'sanitize_text_field',
		'home_team'  => 'sanitize_text_field',
		'away_team'  => 'sanitize_text_field',
		'home_score' => 'absint',
		'away_score' => 'absint',
		'kickoff'    => 'sanitize_text_field',
		'state'      => 'sanitize_key',
		'stream'     => 'esc_url_raw',
		'replay'     => 'esc_url_raw',
		'provider'   => 'sanitize_text_field',
		'source_id'  => 'sanitize_text_field',
	);

	foreach ( $keys as $field => $meta_key ) {
		$post_key = 'cavinx_match_' . $field;
		$raw      = isset( $_POST[ $post_key ] ) ? wp_unslash( $_POST[ $post_key ] ) : '';
		$sanitizer = $map[ $field ];
		$value = call_user_func( $sanitizer, $raw );
		if ( 'state' === $field && ! in_array( $value, array( 'upcoming', 'live', 'finished' ), true ) ) {
			$value = 'upcoming';
		}
		update_post_meta( $post_id, $meta_key, $value );
	}
}
add_action( 'save_post_cavinx_match', 'cavinx_matches_save_post' );

function cavinx_matches_enqueue_assets() {
	$css = CAVINX_MATCHES_DIR . 'assets/cavinx-matches.css';
	if ( file_exists( $css ) ) {
		wp_enqueue_style(
			'cavinx-matches',
			CAVINX_MATCHES_URL . 'assets/cavinx-matches.css',
			array(),
			filemtime( $css )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'cavinx_matches_enqueue_assets' );

function cavinx_matches_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'view'       => 'upcoming',
			'limit'      => '10',
			'tournament' => '',
			'class'      => '',
		),
		$atts,
		'cavinx_matches'
	);

	$view = sanitize_key( (string) $atts['view'] );
	if ( ! in_array( $view, array( 'upcoming', 'live', 'history' ), true ) ) {
		$view = 'upcoming';
	}

	$status_map = array(
		'upcoming' => 'upcoming',
		'live'     => 'live',
		'history'  => 'finished',
	);

	$args = array(
		'post_type'      => 'cavinx_match',
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, (int) $atts['limit'] ),
		'meta_key'       => 'cavinx_match_kickoff_utc',
		'orderby'        => 'meta_value',
		'order'          => 'history' === $view ? 'DESC' : 'ASC',
		'meta_query'     => array(
			array(
				'key'     => 'cavinx_match_state',
				'value'   => $status_map[ $view ],
				'compare' => '=',
			),
		),
		'no_found_rows'  => true,
	);

	$tournament = sanitize_text_field( (string) $atts['tournament'] );
	if ( '' !== $tournament ) {
		$args['meta_query'][] = array(
			'key'     => 'cavinx_match_tournament',
			'value'   => $tournament,
			'compare' => '=',
		);
	}

	$q = new WP_Query( $args );
	if ( ! $q->have_posts() ) {
		return '<div class="cavinx-matches cavinx-matches--empty">' . esc_html__( 'No matches found.', 'cavinx-matches' ) . '</div>';
	}

	$class = 'cavinx-matches';
	if ( '' !== trim( (string) $atts['class'] ) ) {
		$class .= ' ' . sanitize_html_class( (string) $atts['class'] );
	}

	ob_start();
	echo '<section class="' . esc_attr( $class ) . '">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$id         = get_the_ID();
		$home       = (string) get_post_meta( $id, 'cavinx_match_home_team', true );
		$away       = (string) get_post_meta( $id, 'cavinx_match_away_team', true );
		$home_score = (string) get_post_meta( $id, 'cavinx_match_home_score', true );
		$away_score = (string) get_post_meta( $id, 'cavinx_match_away_score', true );
		$kickoff    = (string) get_post_meta( $id, 'cavinx_match_kickoff_utc', true );
		$tour       = (string) get_post_meta( $id, 'cavinx_match_tournament', true );
		$stream     = (string) get_post_meta( $id, 'cavinx_match_stream_url', true );
		$replay     = (string) get_post_meta( $id, 'cavinx_match_replay_url', true );
		?>
		<article class="cavinx-matches__card">
			<div class="cavinx-matches__teams">
				<span><?php echo esc_html( $home ? $home : __( 'Team A', 'cavinx-matches' ) ); ?></span>
				<strong><?php echo esc_html( ( '' !== $home_score || '' !== $away_score ) ? $home_score . ' - ' . $away_score : 'vs' ); ?></strong>
				<span><?php echo esc_html( $away ? $away : __( 'Team B', 'cavinx-matches' ) ); ?></span>
			</div>
			<div class="cavinx-matches__meta">
				<?php if ( $tour ) : ?><span><?php echo esc_html( $tour ); ?></span><?php endif; ?>
				<?php if ( $kickoff ) : ?><span><?php echo esc_html( $kickoff ); ?> UTC</span><?php endif; ?>
			</div>
			<div class="cavinx-matches__actions">
				<?php if ( $stream ) : ?><a href="<?php echo esc_url( $stream ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Watch', 'cavinx-matches' ); ?></a><?php endif; ?>
				<?php if ( $replay ) : ?><a href="<?php echo esc_url( $replay ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Replay', 'cavinx-matches' ); ?></a><?php endif; ?>
			</div>
		</article>
		<?php
	}
	echo '</section>';
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'cavinx_matches', 'cavinx_matches_shortcode' );

function cavinx_matches_register_settings_page() {
	add_submenu_page(
		'edit.php?post_type=cavinx_match',
		__( 'Matches Sync Settings', 'cavinx-matches' ),
		__( 'Sync Settings', 'cavinx-matches' ),
		'manage_options',
		'cavinx-matches-settings',
		'cavinx_matches_render_settings_page'
	);
}
add_action( 'admin_menu', 'cavinx_matches_register_settings_page' );

function cavinx_matches_save_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_POST['cavinx_matches_settings_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cavinx_matches_settings_nonce'] ) ), 'cavinx_matches_save_settings' ) ) {
		return;
	}
	$settings = cavinx_matches_get_settings();
	$settings['provider'] = isset( $_POST['provider'] ) ? sanitize_key( wp_unslash( $_POST['provider'] ) ) : 'toornament';
	$settings['api_key'] = isset( $_POST['api_key'] ) ? sanitize_text_field( wp_unslash( $_POST['api_key'] ) ) : '';
	$settings['default_stage'] = isset( $_POST['default_stage'] ) ? sanitize_text_field( wp_unslash( $_POST['default_stage'] ) ) : '';
	update_option( cavinx_matches_option_name(), $settings );
}
add_action( 'admin_init', 'cavinx_matches_save_settings' );

function cavinx_matches_render_settings_page() {
	$s = cavinx_matches_get_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Cavinx Matches Sync', 'cavinx-matches' ); ?></h1>
		<form method="post">
			<?php wp_nonce_field( 'cavinx_matches_save_settings', 'cavinx_matches_settings_nonce' ); ?>
			<table class="form-table">
				<tr>
					<th scope="row"><label for="provider"><?php esc_html_e( 'Provider', 'cavinx-matches' ); ?></label></th>
					<td><input type="text" id="provider" name="provider" value="<?php echo esc_attr( $s['provider'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="api_key"><?php esc_html_e( 'API Key / Token', 'cavinx-matches' ); ?></label></th>
					<td><input type="text" id="api_key" name="api_key" value="<?php echo esc_attr( $s['api_key'] ); ?>" class="regular-text"></td>
				</tr>
				<tr>
					<th scope="row"><label for="default_stage"><?php esc_html_e( 'Default Tournament/Stage ID', 'cavinx-matches' ); ?></label></th>
					<td><input type="text" id="default_stage" name="default_stage" value="<?php echo esc_attr( $s['default_stage'] ); ?>" class="regular-text"></td>
				</tr>
			</table>
			<?php submit_button( __( 'Save Settings', 'cavinx-matches' ) ); ?>
		</form>
		<p><?php esc_html_e( 'Automatic API sync hook is ready: cavinx_matches_sync_event. We can connect Toornament in next step.', 'cavinx-matches' ); ?></p>
	</div>
	<?php
}

add_filter(
	'cavinx_auth_portal_plugin_hub_items',
	function ( $items ) {
		if ( ! is_array( $items ) ) {
			$items = array();
		}

		$key     = 'cavinx-matches/cavinx-matches.php';
		$current = isset( $items[ $key ] ) && is_array( $items[ $key ] ) ? $items[ $key ] : array();

		$items[ $key ] = array_merge(
			$current,
			array(
				'slug'        => 'cavinx-matches',
				'name'        => 'Cavinx Matches',
				'description' => __( 'Native matches manager with shortcode output and sync-ready settings.', 'cavinx-matches' ),
				'version'     => CAVINX_MATCHES_VERSION,
				'is_active'   => true,
				'plugin_file' => $key,
				'links'       => array(
					array(
						'label' => __( 'Matches list', 'cavinx-matches' ),
						'url'   => admin_url( 'edit.php?post_type=cavinx_match' ),
					),
					array(
						'label' => __( 'Add match', 'cavinx-matches' ),
						'url'   => admin_url( 'post-new.php?post_type=cavinx_match' ),
					),
					array(
						'label' => __( 'Sync settings', 'cavinx-matches' ),
						'url'   => admin_url( 'edit.php?post_type=cavinx_match&page=cavinx-matches-settings' ),
					),
				),
			)
		);

		return $items;
	}
);

add_filter(
	'cavinx_auth_portal_patch_notes',
	function ( $notes ) {
		if ( ! is_array( $notes ) ) {
			$notes = array();
		}

		$notes[] = array(
			'plugin_slug' => 'cavinx-matches',
			'plugin_name' => 'Cavinx Matches',
			'version'     => CAVINX_MATCHES_VERSION,
			'date'        => '2026-02-20',
			'title'       => __( 'Matches module integration', 'cavinx-matches' ),
			'items'       => array(
				__( 'Custom post type + metadata workflow for tournament, teams, score and kickoff.', 'cavinx-matches' ),
				__( 'Dedicated sync settings page linked from the plugin dashboard.', 'cavinx-matches' ),
				__( 'Frontend shortcode ready for upcoming, live and history rendering.', 'cavinx-matches' ),
			),
		);

		return $notes;
	}
);

function cavinx_matches_sync_event_handler() {
	// Sync placeholder: connect Toornament REST ingestion here in step 2.
}
add_action( 'cavinx_matches_sync_event', 'cavinx_matches_sync_event_handler' );
