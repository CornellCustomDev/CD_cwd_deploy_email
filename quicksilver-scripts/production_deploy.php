<?php

$user_email = $_POST['user_email'];
$env = getenv('PANTHEON_ENVIRONMENT');

if ($env !== 'live') {
    return;
}

passthru('drush cwd_deploy_email:send ' . $user_email);

