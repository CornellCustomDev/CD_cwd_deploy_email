Enable this module and make sure you have SMTP module configured correctly to send email.

This module will send message when code is synced to the autopilot multidev.
This module will send a message when any code is deployed to production.

Add the following to the pantheon.yml files for these notificaitons to run.

workflows:
  sync_code:
    after:
      - type: webphp
        description: Email notification after multidev sync
        script: modules/cornell-rr-custom/cwd_deploy_email/quicksilver-scripts/multidev_sync.php
  deploy:
    after:
      - type: webphp
        description: Email after prod deploy
        script: modules/cornell-rr-custom/cwd_deploy_email/quicksilver-scripts/production_deploy.php 