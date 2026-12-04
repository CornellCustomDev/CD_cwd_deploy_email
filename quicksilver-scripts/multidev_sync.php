<?php

$user_email = $_POST['user_email'];
$env = getenv('PANTHEON_ENVIRONMENT');

if ($env == 'autopilot') {
    passthru('drush cwd_deploy_email:send_autopilot ' . $user_email);
}

