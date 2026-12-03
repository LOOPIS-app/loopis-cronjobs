<?php
// Build paths relative to this file location
$wp_root = dirname(__DIR__, 4);
$plugin_dir = dirname(__DIR__, 1);
$plugins_dir = dirname(__DIR__, 2);
$theme_dir = $wp_root . '/wp-content/themes/loopis-theme';

// Load WordPress
require_once $wp_root . '/wp-load.php';

// Include the necessary files
include_once $plugin_dir . '/loopis-cronjobs.php';
include_once $plugins_dir . '/loopis-mailer/loopis-mailer.php';
loopis_cronjobs_include_files();
loopis_get_mail();

// Include the necessary files fro "LOOPIS Theme"
include_once $theme_dir . '/includes/functions/user/admin-post-comment.php';
include_once $theme_dir . '/includes/functions/everyone/get-locker.php';

// Start the custom cron job
loopis_cronjobs_clock();