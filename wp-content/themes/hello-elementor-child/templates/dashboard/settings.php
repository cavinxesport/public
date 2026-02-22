<?php
// templates/dashboard/settings.php
if ( ! defined('ABSPATH') ) exit;

$user_id = get_current_user_id();
$user    = wp_get_current_user();

$subtab = isset($_GET['sub']) ? sanitize_key($_GET['sub']) : 'account';
$flash_success = '';
$flash_error = '';
$is_suspended = get_user_meta($user_id, 'cavinx_account_suspended', true) === '1';

$raw_ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
$masked_ip = 'N/A';
if (filter_var($raw_ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
  $parts = explode('.', $raw_ip);
  $masked_ip = $parts[0] . '.' . $parts[1] . '.xx.xx';
} elseif (filter_var($raw_ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
  $masked_ip = substr($raw_ip, 0, 9) . '...';
}

$meta_bool = static function($user_id, $key, $default = false) {
  $raw = get_user_meta($user_id, $key, true);
  if ($raw === '') return (bool) $default;
  return $raw === '1';
};

$security_prefs = [
  'two_factor' => $meta_bool($user_id, 'cavinx_security_two_factor', false),
  'login_alerts' => $meta_bool($user_id, 'cavinx_security_login_alerts', true),
  'share_reco' => $meta_bool($user_id, 'cavinx_security_share_reco', true),
  'share_tournaments' => $meta_bool($user_id, 'cavinx_security_share_tournaments', true),
  'share_events' => $meta_bool($user_id, 'cavinx_security_share_events', true),
  'share_shop' => $meta_bool($user_id, 'cavinx_security_share_shop', false),
  'visibility' => get_user_meta($user_id, 'cavinx_security_visibility', true) ?: 'members',
];

$notification_prefs = [
  'newsletter_email' => $meta_bool($user_id, 'cavinx_notify_newsletter_email', true),
  'newsletter_sms' => $meta_bool($user_id, 'cavinx_notify_newsletter_sms', false),
  'newsletter_site' => $meta_bool($user_id, 'cavinx_notify_newsletter_site', true),
  'media_posts' => $meta_bool($user_id, 'cavinx_notify_media_posts', true),
  'media_likes' => $meta_bool($user_id, 'cavinx_notify_media_likes', true),
  'media_messages' => $meta_bool($user_id, 'cavinx_notify_media_messages', true),
  'community_friend_requests' => $meta_bool($user_id, 'cavinx_notify_community_friend_requests', true),
  'community_hubs' => $meta_bool($user_id, 'cavinx_notify_community_hubs', false),
  'community_invitations' => $meta_bool($user_id, 'cavinx_notify_community_invitations', true),
  'tournaments_subscriptions' => $meta_bool($user_id, 'cavinx_notify_tournaments_subscriptions', true),
  'tournaments_rewards' => $meta_bool($user_id, 'cavinx_notify_tournaments_rewards', true),
  'tournaments_matches' => $meta_bool($user_id, 'cavinx_notify_tournaments_matches', true),
  'platform_updates' => $meta_bool($user_id, 'cavinx_notify_platform_updates', true),
  'platform_logs' => $meta_bool($user_id, 'cavinx_notify_platform_logs', false),
  'platform_status' => $meta_bool($user_id, 'cavinx_notify_platform_status', true),
];

if (
  $subtab === 'account' &&
  $_SERVER['REQUEST_METHOD'] === 'POST' &&
  isset($_POST['cavinx_settings_account_nonce']) &&
  wp_verify_nonce($_POST['cavinx_settings_account_nonce'], 'cavinx_settings_account_save')
) {
  $account_action = isset($_POST['cavinx_account_action']) ? sanitize_key((string) $_POST['cavinx_account_action']) : 'save_profile';

  if ($account_action === 'suspend') {
    update_user_meta($user_id, 'cavinx_account_suspended', '1');
    $is_suspended = true;
    $flash_success = 'Account suspended temporarily.';
  } elseif ($account_action === 'reactivate') {
    delete_user_meta($user_id, 'cavinx_account_suspended');
    $is_suspended = false;
    $flash_success = 'Account reactivated.';
  } elseif ($account_action === 'delete') {
    $confirm_word = isset($_POST['cavinx_delete_confirm']) ? strtoupper(trim(sanitize_text_field((string) $_POST['cavinx_delete_confirm']))) : '';
    $current_password = isset($_POST['cavinx_current_password']) ? (string) $_POST['cavinx_current_password'] : '';

    if ($confirm_word !== 'DELETE') {
      $flash_error = 'Type DELETE to confirm account deletion.';
    } elseif ($current_password === '' || !wp_check_password($current_password, (string) $user->user_pass, $user_id)) {
      $flash_error = 'Current password is invalid.';
    } elseif (user_can($user_id, 'manage_options')) {
      $flash_error = 'Administrator account deletion is blocked from this screen.';
    } else {
      require_once ABSPATH . 'wp-admin/includes/user.php';
      $deleted = wp_delete_user($user_id);
      if ($deleted) {
        wp_logout();
        wp_safe_redirect(home_url('/'));
        exit;
      }
      $flash_error = 'Unable to delete account right now.';
    }
  } else {
    $new_display_name = isset($_POST['cavinx_display_name']) ? sanitize_text_field((string) $_POST['cavinx_display_name']) : '';
    $new_email = isset($_POST['cavinx_user_email']) ? sanitize_email((string) $_POST['cavinx_user_email']) : '';

    if ($new_display_name === '') {
      $flash_error = 'Display name is required.';
    } elseif (!is_email($new_email)) {
      $flash_error = 'Please enter a valid email address.';
    } else {
      $email_owner = email_exists($new_email);
      if ($email_owner && (int) $email_owner !== (int) $user_id) {
        $flash_error = 'This email is already used by another account.';
      } else {
        $updated = wp_update_user([
          'ID' => $user_id,
          'display_name' => $new_display_name,
          'user_email' => $new_email,
        ]);

        if (is_wp_error($updated)) {
          $flash_error = $updated->get_error_message();
        } else {
          $flash_success = 'Account settings saved.';
          $user = wp_get_current_user();
        }
      }
    }
  }
}

if (
  $subtab === 'security' &&
  $_SERVER['REQUEST_METHOD'] === 'POST' &&
  isset($_POST['cavinx_settings_security_nonce']) &&
  wp_verify_nonce($_POST['cavinx_settings_security_nonce'], 'cavinx_settings_security_save')
) {
  $signout_all_devices = isset($_POST['cavinx_security_signout_all']) && (string) $_POST['cavinx_security_signout_all'] === '1';

  $visibility = isset($_POST['cavinx_security_visibility']) ? sanitize_key((string) $_POST['cavinx_security_visibility']) : 'members';
  $allowed_visibility = ['public', 'members', 'private'];
  if (!in_array($visibility, $allowed_visibility, true)) {
    $visibility = 'members';
  }

  $checked = static function($key) {
    return (isset($_POST[$key]) && (string) $_POST[$key] === '1') ? '1' : '0';
  };

  update_user_meta($user_id, 'cavinx_security_two_factor', $checked('cavinx_security_two_factor'));
  update_user_meta($user_id, 'cavinx_security_login_alerts', $checked('cavinx_security_login_alerts'));
  update_user_meta($user_id, 'cavinx_security_share_reco', $checked('cavinx_security_share_reco'));
  update_user_meta($user_id, 'cavinx_security_share_tournaments', $checked('cavinx_security_share_tournaments'));
  update_user_meta($user_id, 'cavinx_security_share_events', $checked('cavinx_security_share_events'));
  update_user_meta($user_id, 'cavinx_security_share_shop', $checked('cavinx_security_share_shop'));
  update_user_meta($user_id, 'cavinx_security_visibility', $visibility);

  $security_prefs = [
    'two_factor' => $checked('cavinx_security_two_factor') === '1',
    'login_alerts' => $checked('cavinx_security_login_alerts') === '1',
    'share_reco' => $checked('cavinx_security_share_reco') === '1',
    'share_tournaments' => $checked('cavinx_security_share_tournaments') === '1',
    'share_events' => $checked('cavinx_security_share_events') === '1',
    'share_shop' => $checked('cavinx_security_share_shop') === '1',
    'visibility' => $visibility,
  ];

  if ($signout_all_devices && function_exists('wp_destroy_other_sessions')) {
    wp_destroy_other_sessions();
    $flash_success = 'Security settings saved. Other active sessions were signed out.';
  } else {
    $flash_success = 'Security & privacy settings saved.';
  }
}

if (
  $subtab === 'notifications' &&
  $_SERVER['REQUEST_METHOD'] === 'POST' &&
  isset($_POST['cavinx_settings_notifications_nonce']) &&
  wp_verify_nonce($_POST['cavinx_settings_notifications_nonce'], 'cavinx_settings_notifications_save')
) {
  $keys = [
    'newsletter_email',
    'newsletter_sms',
    'newsletter_site',
    'media_posts',
    'media_likes',
    'media_messages',
    'community_friend_requests',
    'community_hubs',
    'community_invitations',
    'tournaments_subscriptions',
    'tournaments_rewards',
    'tournaments_matches',
    'platform_updates',
    'platform_logs',
    'platform_status',
  ];

  foreach ($keys as $key) {
    $value = (isset($_POST['cavinx_notify_' . $key]) && (string) $_POST['cavinx_notify_' . $key] === '1') ? '1' : '0';
    update_user_meta($user_id, 'cavinx_notify_' . $key, $value);
    $notification_prefs[$key] = $value === '1';
  }

  $flash_success = 'Notification preferences saved.';
}

$last_conn = wp_date('d/m/Y');
?>

<div class="cavinx-panel">

  <header class="cavinx-panel__head">
    <div class="cavinx-panel__kicker">ACCOUNT</div>
    <h2 class="cavinx-panel__title">Settings</h2>
    <div class="cavinx-panel__meta">Last connexion : <?php echo esc_html($last_conn); ?></div>
  </header>

  <nav class="cavinx-tabs">
    <?php
      function cavinx_subtab_link($label, $key, $active){
        $url = esc_url( add_query_arg(['tab'=>'settings','sub'=>$key], home_url('/dashboard/')) );
        $cls = 'cavinx-tabs__link' . ($key === $active ? ' is-active' : '');
        echo '<a class="'.esc_attr($cls).'" href="'.$url.'">'.esc_html($label).'</a>';
      }

      cavinx_subtab_link('ACCOUNT', 'account', $subtab);
      cavinx_subtab_link('SECURITY & PRIVACY', 'security', $subtab);
      cavinx_subtab_link('NOTIFICATIONS', 'notifications', $subtab);
      cavinx_subtab_link('CONNECTED SERVICES', 'services', $subtab);
    ?>
  </nav>

  <div class="cavinx-panel__body">

    <?php if ($subtab === 'account') : ?>

      <section class="cavinx-settings">
        <?php if ($flash_success): ?>
          <div class="cavinx-card cavinx-card--success"><?php echo esc_html($flash_success); ?></div>
        <?php endif; ?>

        <?php if ($flash_error): ?>
          <div class="cavinx-card"><?php echo esc_html($flash_error); ?></div>
        <?php endif; ?>

        <form method="post" class="cavinx-settingsForm">
          <?php wp_nonce_field('cavinx_settings_account_save', 'cavinx_settings_account_nonce'); ?>
          <div class="cavinx-settings__grid">
            <article class="cavinx-settingsCard">
              <div class="cavinx-settingsCard__title">Profile details</div>
              <div class="cavinx-settingsField">
                <label>Display name</label>
                <input class="cavinx-input" type="text" name="cavinx_display_name" value="<?php echo esc_attr($user->display_name); ?>" required>
              </div>
              <div class="cavinx-settingsField">
                <label>Email</label>
                <input class="cavinx-input" type="email" name="cavinx_user_email" value="<?php echo esc_attr($user->user_email); ?>" required>
              </div>
              <div class="cavinx-settingsActions">
                <button class="cavinx-btn cavinx-btn--ghost" type="reset">Cancel</button>
                <button class="cavinx-btn" type="submit" name="cavinx_account_action" value="save_profile">Save changes</button>
              </div>
            </article>

            <article class="cavinx-settingsCard">
              <div class="cavinx-settingsCard__title">Account info</div>
              <div class="cavinx-settingsStat">
                <span>Account creation</span>
                <strong><?php echo esc_html( wp_date('d/m/Y', strtotime($user->user_registered)) ); ?></strong>
              </div>
              <div class="cavinx-settingsStat">
                <span>User ID</span>
                <strong>#<?php echo esc_html((string)$user_id); ?></strong>
              </div>
              <div class="cavinx-settingsStat">
                <span>Password</span>
                <strong>••••••••</strong>
              </div>
              <a class="cavinx-settingsLink" href="<?php echo esc_url( wp_lostpassword_url() ); ?>">Reset password</a>
            </article>

            <article class="cavinx-settingsCard cavinx-settingsCard--span2 cavinx-settingsCard--danger">
              <div class="cavinx-settingsCard__title">Danger zone</div>
              <div class="cavinx-settingsDangerStatus"><?php echo $is_suspended ? 'Status: Suspended' : 'Status: Active'; ?></div>
              <p class="cavinx-settingsHint">These actions affect account access and data. Use with care.</p>

              <div class="cavinx-settingsDanger">
                <div class="cavinx-settingsDanger__text">
                  <strong>Suspend temporary account</strong>
                  <p>Disable access for now and reactivate later.</p>
                </div>
                <?php if ($is_suspended): ?>
                  <button class="cavinx-btn cavinx-btn--ghost" type="submit" name="cavinx_account_action" value="reactivate">Reactivate account</button>
                <?php else: ?>
                  <button class="cavinx-btn cavinx-btn--ghost cavinx-btn--warn" type="submit" name="cavinx_account_action" value="suspend">Suspend temporary account</button>
                <?php endif; ?>
              </div>

              <div class="cavinx-settingsDanger">
                <div class="cavinx-settingsDanger__text">
                  <strong>Delete account</strong>
                  <p>Permanently remove your account and related data.</p>
                </div>
                <div class="cavinx-settingsInline">
                  <input class="cavinx-input" type="text" name="cavinx_delete_confirm" placeholder="Type DELETE">
                  <input class="cavinx-input" type="password" name="cavinx_current_password" placeholder="Current password">
                  <button class="cavinx-btn cavinx-btn--ghost cavinx-btn--danger" type="submit" name="cavinx_account_action" value="delete">Delete account</button>
                </div>
              </div>
            </article>
          </div>
        </form>
      </section>

    <?php elseif ($subtab === 'security') : ?>

      <section class="cavinx-settings">
        <?php if ($flash_success): ?>
          <div class="cavinx-card cavinx-card--success"><?php echo esc_html($flash_success); ?></div>
        <?php endif; ?>
        <form method="post" class="cavinx-settingsForm">
          <?php wp_nonce_field('cavinx_settings_security_save', 'cavinx_settings_security_nonce'); ?>
          <div class="cavinx-settings__grid cavinx-settings__grid--security">
            <article class="cavinx-settingsCard">
              <div class="cavinx-settingsCard__title">Security controls</div>

              <div class="cavinx-settingsToggleRow">
                <div class="cavinx-settingsToggleText">
                  <strong>2FA method</strong>
                  <p>Add an extra verification step at login.</p>
                </div>
                <label class="cavinx-switch">
                  <input type="checkbox" name="cavinx_security_two_factor" value="1" <?php checked($security_prefs['two_factor']); ?>>
                  <span class="cavinx-switch__track"></span>
                </label>
              </div>

              <div class="cavinx-settingsToggleRow">
                <div class="cavinx-settingsToggleText">
                  <strong>Devices connected alerts</strong>
                  <p>Receive alerts when a new device signs in.</p>
                </div>
                <label class="cavinx-switch">
                  <input type="checkbox" name="cavinx_security_login_alerts" value="1" <?php checked($security_prefs['login_alerts']); ?>>
                  <span class="cavinx-switch__track"></span>
                </label>
              </div>

              <div class="cavinx-settingsGroup">
                <div class="cavinx-settingsGroup__label">Who can watch my profile?</div>
                <div class="cavinx-choicePills">
                  <label class="cavinx-choicePill">
                    <input type="radio" name="cavinx_security_visibility" value="public" <?php checked($security_prefs['visibility'], 'public'); ?>>
                    <span>Public</span>
                  </label>
                  <label class="cavinx-choicePill">
                    <input type="radio" name="cavinx_security_visibility" value="members" <?php checked($security_prefs['visibility'], 'members'); ?>>
                    <span>Members</span>
                  </label>
                  <label class="cavinx-choicePill">
                    <input type="radio" name="cavinx_security_visibility" value="private" <?php checked($security_prefs['visibility'], 'private'); ?>>
                    <span>Private</span>
                  </label>
                </div>
              </div>
            </article>

            <article class="cavinx-settingsCard">
              <div class="cavinx-settingsCard__title">Sharing data</div>

              <div class="cavinx-settingsToggleRow">
                <div class="cavinx-settingsToggleText">
                  <strong>Personalized recommendations</strong>
                  <p>Use your activity to tune suggestions.</p>
                </div>
                <label class="cavinx-switch">
                  <input type="checkbox" name="cavinx_security_share_reco" value="1" <?php checked($security_prefs['share_reco']); ?>>
                  <span class="cavinx-switch__track"></span>
                </label>
              </div>

              <div class="cavinx-settingsToggleRow">
                <div class="cavinx-settingsToggleText"><strong>Tournaments data</strong></div>
                <label class="cavinx-switch">
                  <input type="checkbox" name="cavinx_security_share_tournaments" value="1" <?php checked($security_prefs['share_tournaments']); ?>>
                  <span class="cavinx-switch__track"></span>
                </label>
              </div>

              <div class="cavinx-settingsToggleRow">
                <div class="cavinx-settingsToggleText"><strong>Events data</strong></div>
                <label class="cavinx-switch">
                  <input type="checkbox" name="cavinx_security_share_events" value="1" <?php checked($security_prefs['share_events']); ?>>
                  <span class="cavinx-switch__track"></span>
                </label>
              </div>

              <div class="cavinx-settingsToggleRow">
                <div class="cavinx-settingsToggleText"><strong>Shop data</strong></div>
                <label class="cavinx-switch">
                  <input type="checkbox" name="cavinx_security_share_shop" value="1" <?php checked($security_prefs['share_shop']); ?>>
                  <span class="cavinx-switch__track"></span>
                </label>
              </div>
            </article>

            <article class="cavinx-settingsCard cavinx-settingsCard--span2">
              <div class="cavinx-settingsCard__title">Sessions & access</div>
              <div class="cavinx-settingsStat">
                <span>Last connection</span>
                <strong><?php echo esc_html($last_conn); ?></strong>
              </div>
              <div class="cavinx-settingsStat">
                <span>IP address</span>
                <strong><?php echo esc_html($masked_ip); ?></strong>
              </div>
              <div class="cavinx-settingsStat">
                <span>Location</span>
                <strong>Approximate only</strong>
              </div>
              <div class="cavinx-settingsActions">
                <button class="cavinx-btn cavinx-btn--ghost" type="submit" name="cavinx_security_signout_all" value="1">Sign out of all devices</button>
                <button class="cavinx-btn" type="submit">Save security settings</button>
              </div>
            </article>
          </div>
        </form>
      </section>

    <?php elseif ($subtab === 'notifications') : ?>

      <section class="cavinx-settings">
        <?php if ($flash_success): ?>
          <div class="cavinx-card cavinx-card--success"><?php echo esc_html($flash_success); ?></div>
        <?php endif; ?>
        <form method="post" class="cavinx-settingsForm">
          <?php wp_nonce_field('cavinx_settings_notifications_save', 'cavinx_settings_notifications_nonce'); ?>
          <div class="cavinx-settings__grid cavinx-settings__grid--notifications">
            <article class="cavinx-settingsCard">
              <div class="cavinx-settingsCard__title">Newsletters</div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>E-mail</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_newsletter_email" value="1" <?php checked($notification_prefs['newsletter_email']); ?>><span class="cavinx-switch__track"></span></label></div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>SMS</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_newsletter_sms" value="1" <?php checked($notification_prefs['newsletter_sms']); ?>><span class="cavinx-switch__track"></span></label></div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Address</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_newsletter_site" value="1" <?php checked($notification_prefs['newsletter_site']); ?>><span class="cavinx-switch__track"></span></label></div>
            </article>

            <article class="cavinx-settingsCard">
              <div class="cavinx-settingsCard__title">Media</div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Posts</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_media_posts" value="1" <?php checked($notification_prefs['media_posts']); ?>><span class="cavinx-switch__track"></span></label></div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Likes</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_media_likes" value="1" <?php checked($notification_prefs['media_likes']); ?>><span class="cavinx-switch__track"></span></label></div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Messages</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_media_messages" value="1" <?php checked($notification_prefs['media_messages']); ?>><span class="cavinx-switch__track"></span></label></div>
            </article>

            <article class="cavinx-settingsCard">
              <div class="cavinx-settingsCard__title">Community</div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Friend request</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_community_friend_requests" value="1" <?php checked($notification_prefs['community_friend_requests']); ?>><span class="cavinx-switch__track"></span></label></div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Hubs</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_community_hubs" value="1" <?php checked($notification_prefs['community_hubs']); ?>><span class="cavinx-switch__track"></span></label></div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Invitations</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_community_invitations" value="1" <?php checked($notification_prefs['community_invitations']); ?>><span class="cavinx-switch__track"></span></label></div>
            </article>

            <article class="cavinx-settingsCard">
              <div class="cavinx-settingsCard__title">Tournaments</div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Subscriptions</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_tournaments_subscriptions" value="1" <?php checked($notification_prefs['tournaments_subscriptions']); ?>><span class="cavinx-switch__track"></span></label></div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Rewards</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_tournaments_rewards" value="1" <?php checked($notification_prefs['tournaments_rewards']); ?>><span class="cavinx-switch__track"></span></label></div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Matches</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_tournaments_matches" value="1" <?php checked($notification_prefs['tournaments_matches']); ?>><span class="cavinx-switch__track"></span></label></div>
            </article>

            <article class="cavinx-settingsCard">
              <div class="cavinx-settingsCard__title">Platform</div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Updates</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_platform_updates" value="1" <?php checked($notification_prefs['platform_updates']); ?>><span class="cavinx-switch__track"></span></label></div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Logs</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_platform_logs" value="1" <?php checked($notification_prefs['platform_logs']); ?>><span class="cavinx-switch__track"></span></label></div>
              <div class="cavinx-settingsToggleRow"><div class="cavinx-settingsToggleText"><strong>Service status</strong></div><label class="cavinx-switch"><input type="checkbox" name="cavinx_notify_platform_status" value="1" <?php checked($notification_prefs['platform_status']); ?>><span class="cavinx-switch__track"></span></label></div>
            </article>

            <article class="cavinx-settingsCard cavinx-settingsCard--span3">
              <div class="cavinx-settingsActions">
                <button class="cavinx-btn cavinx-btn--ghost" type="reset">Reset form</button>
                <button class="cavinx-btn" type="submit">Save notification settings</button>
              </div>
            </article>
          </div>
        </form>
      </section>

    <?php else : ?>

      <section class="cavinx-settings">
        <div class="cavinx-settings__grid cavinx-settings__grid--single">
          <article class="cavinx-settingsCard">
            <div class="cavinx-settingsCard__title">Connected services</div>
            <p class="cavinx-settingsHint">OAuth links are managed securely by each provider. You can connect or disconnect any service at any time.</p>

            <div class="cavinx-settingsService">
              <div><strong>Apple account</strong><p>Not connected</p></div>
              <button class="cavinx-btn cavinx-btn--ghost" type="button">Connect</button>
            </div>
            <div class="cavinx-settingsService">
              <div><strong>Google account</strong><p>Connected • Last sync today</p></div>
              <button class="cavinx-btn cavinx-btn--ghost" type="button">Disconnect</button>
            </div>
            <div class="cavinx-settingsService">
              <div><strong>Facebook account</strong><p>Not connected</p></div>
              <button class="cavinx-btn cavinx-btn--ghost" type="button">Connect</button>
            </div>
            <div class="cavinx-settingsService">
              <div><strong>Discord account</strong><p>Not connected</p></div>
              <button class="cavinx-btn cavinx-btn--ghost" type="button">Connect</button>
            </div>
            <div class="cavinx-settingsService">
              <div><strong>Riot account</strong><p>Not connected</p></div>
              <button class="cavinx-btn cavinx-btn--ghost" type="button">Connect</button>
            </div>
          </article>
        </div>
      </section>

    <?php endif; ?>

  </div>
</div>
