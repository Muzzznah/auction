<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'madil');     // your scweb username
define('DB_PASSWORD', 'mgzugmgzug');  // See blackboard for 20-char password
define('DB_NAME', 'madilauction');   // username followed by lowercase db

// Admin Info
define("CONFIG_ADMIN", "Muznah Adil");
define("CONFIG_ADMINEMAIL", "MA373@myscc.ca");

// URL
define("CONFIG_URL", "https://madil.scweb.ca/auction/");

// Site Info
define("CONFIG_AUCTIONNAME", "Muznah Auction Site");
define("CONFIG_CURRENCY", "$");

// Timezone
date_default_timezone_set("America/Toronto");

// Log file
define("LOG_LOCATION", __DIR__ . "/../../logs/app.log");

// Upload folder
define("FILE_UPLOADLOC", "imgs/");


// PayPal settings
// PayPal OAuth credentials
define("CLIENT_ID", "AZve90YPO93uBDbxvQg_gslKqJ1dAEvN031WgWM9xZyt0pFYbzIalU3n_QK3Rvfcqg1jVx60fUNLOsv0");
define("CLIENT_SECRET", "ECprgRSJCCTTvqrijjuiJs-X16NeLbZlJGXM6fpUfp7SYzrCKTg_PGdwRvDJ42NJcj4b1k-Ioh8RAXOR");
define("WEBHOOK_ID", "50731799RJ361260L");

// Default currency
define("PAYPAL_CURRENCY", "CAD");

// Success URL
define("PAYPAL_RETURNURL", CONFIG_URL . "/payment-successful.php");

// Cancel URL
define("PAYPAL_CANCELURL", CONFIG_URL . "/payment-cancelled.php");