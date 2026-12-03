<?php
// Kopieer dit bestand naar config/config.php en vul je eigen gegevens in.
// config/config.php staat niet in git.

return [
    'db' => [
        'host'    => 'localhost',
        'name'    => 'webshop3dprint',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'site_name' => 'Vormlab',

    // E-mail. Lokaal staat 'enabled' uit: mails worden dan in storage/logs/mail.log geschreven.
    'mail' => [
        'enabled'   => false,
        'from'      => 'info@vormlab.nl',
        'from_name' => 'Vormlab',
        'shop'      => 'info@vormlab.nl', // ontvangt een kopie van elke bestelling
    ],
];
