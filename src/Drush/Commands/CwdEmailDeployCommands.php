<?php

namespace Drupal\cwd_deploy_email\Drush\Commands;

use Drupal\Core\Utility\Token;
use Drupal\taxonomy\Entity\Term;
use Drush\Attributes as CLI;
use Drush\Commands\AutowireTrait;
use Drush\Commands\DrushCommands;

/**
 * A Drush commandfile.
 */
final class CwdEmailDeployCommands extends DrushCommands {

  use AutowireTrait;

  /**
   * Constructs a CwdEmailDeployCommands object.
   */
  public function __construct(
    private readonly Token $token,
  ) {
    parent::__construct();
  }

  /**
   * Function to send email to wfj24@cornell.edu on deploy to pantheon env.
   */
  #[CLI\Command(name: 'cwd_deploy_email:send', aliases: ['cwd-deploy-email'])]
  #[CLI\Argument(name: 'email', description: 'Email of person who triggered deploy')]
  #[CLI\Argument(name: 'deploy_message', description: 'Deploy message')]
  #[CLI\Usage(name: 'cwd_deploy_email:send', description: 'Sends deploy email')]
  public function send($email, $deploy_message) {
    // log sending email
    \Drupal::logger('cwd_deploy_email')->notice('Sending deploy email');
    $env = getenv('PANTHEON_ENVIRONMENT') ?? "missing env";
    $date = date('Y-m-d H:i:s');
    $site_name = \Drupal::config('system.site')->get('name');
    $subject = "Deploy to $env on $date for $site_name";
    $message = "Deploy message: $deploy_message\n\n";
    $message .= "Environment: $env\n";
    $message .= "Triggered by: $email\n";
    $message .= "Date: $date\n";

    $this->completeEmailSend($subject, $message);
  }


  /**
   * Function to send email to wfj24@cornell.edu on deploy to pantheon env.
   */
  #[CLI\Command(name: 'cwd_deploy_email:send_autopilot', aliases: ['cwd-autopilot'])]
  #[CLI\Argument(name: 'email', description: 'Email of person who triggered sync')]
  #[CLI\Usage(name: 'cwd_deploy_email:send_autopilot', description: 'Sends multidev email')]
  public function sendMultidev($email) {
    // log sending email
    \Drupal::logger('cwd_deploy_email')->notice('Sending sync email');
    $env = getenv('PANTHEON_ENVIRONMENT') ?? "missing env";
    $date = date('Y-m-d H:i:s');
    $site_name = \Drupal::config('system.site')->get('name');
    $subject = "Multdev sync for $site_name ($env) on $date";
    $message = "Environment: $env\n";
    $message .= "Sync date: $date\n";
    $message .= "Triggered by: $email\n";
    $this->completeEmailSend($subject, $message);
  }

  public function completeEmailSend($subject, $message) {
    $to_list = $this->getEmailList();
    $mailManager = \Drupal::service('plugin.manager.mail');
    $params = [
      'subject' => $subject,
      'message' => $message,
    ];
    $config = \Drupal::config('smtp.settings');
    $from = $config->get('smtp_from');
    foreach ($to_list as $t) {
      $mailManager->mail('cwd_deploy_email', 'deploy', $t, 'en', $params, $from);
    }
  }

  public function getEmailList() {
    $list = \Drupal::config('cwd_deploy_email.settings')->get('email_list');
    if (!$list) {
      return ["wfj24@cornell.edu"];
    }
    return explode(',', $list);
  }

}

