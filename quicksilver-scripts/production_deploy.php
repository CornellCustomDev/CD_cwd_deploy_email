<?php


// error_log('cwd_deploy_email Quicksilver script started');

// Only send notifications for the Live environment
$env = getenv('PANTHEON_ENVIRONMENT');

if ($env !== 'live') {
    return;
}

passthru('drush cwd_deploy_email:send');

