<?php

$user_email = $_POST['user_email'];
$deploy_message = $_POST['deploy_message'];


// error_log('cwd_deploy_email Quicksilver script started');

// Only send notifications for the Live environment
$env = getenv('PANTHEON_ENVIRONMENT');

if ($env == 'note-test') {
    // get email on commit to autopilot so we know things are moving up!!
    passthru('drush cwd_deploy_email:send_autopilot ' . $user_email . ' ' . $deploy_message);
}

