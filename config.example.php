<?php
// Copy this file to config.php (it is git-ignored) and fill in your values.
// Create the password hash with:
//   php -r "echo password_hash('your-password', PASSWORD_DEFAULT), PHP_EOL;"
return [
    'admin_username' => 'admin',
    'admin_password_hash' => '',
    // Keep the data file outside the public web folder.
    'students_file' => __DIR__ . '/storage/students.json',
];
