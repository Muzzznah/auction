<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'madil');     // your scweb username
define('DB_PASSWORD', 'mgzugmgzug');  // See blackboard for 20-char password
define('DB_NAME', 'madilauction');   // username followed by lowercase db

// Admin Info
define("CONFIG_ADMIN", "Your Name");
define("CONFIG_ADMINEMAIL", "MA373@myscc.ca");

// URL
define("CONFIG_URL", "https://madil.scweb.ca/Semester3/auction/");

// Site Info
define("CONFIG_AUCTIONNAME", "Muznah Auction Site");
define("CONFIG_CURRENCY", "$");

// Timezone
date_default_timezone_set("America/Toronto");

// Log file
define("LOG_LOCATION", __DIR__ . "/../../logs/app.log");

// Upload folder
define("FILE_UPLOADLOC", "imgs/");
