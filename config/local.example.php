<?php
// Copy this file to config/local.php and adjust for your server.
// config/local.php is git-ignored and must never be committed.
return [
    // "production" enables secure error handling and refuses the mail-log driver.
    'app_env' => 'production',

    // Public URL of the application (the folder that contains index.php).
    'base_url' => 'https://canteen.example.com',

    // Enable only after a valid SSL certificate is installed.
    'force_https' => true,

    // Database credentials. Use a dedicated, least-privilege MySQL user.
    'db_host' => 'localhost',
    'db_port' => '3306',
    'db_name' => 'smeic_canteen',
    'db_user' => 'smeic_app',
    'db_pass' => 'change-this-strong-password',

    // Production email. Configure the server's mail transport (SMTP/sendmail).
    'mail_driver' => 'mail',
    'mail_from' => 'no-reply@example.com',
    'mail_from_name' => 'SMEIC School Canteen',
];
