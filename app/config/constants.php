<?php

define('SITE_NAME', 'Éclat Bijoux');
define('SITE_URL', 'http://localhost/eclat-bijoux/public');
define('BASE_URL_PATH', '/eclat-bijoux/public');
define('CURRENCY', 'DH');
define('CURRENCY_CODE', 'MAD');

define('BASE_PATH', dirname(__DIR__, 2));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('VIEWS_PATH', APP_PATH . '/views');
define('UPLOADS_PATH', PUBLIC_PATH . '/uploads');

define('SHIPPING_FREE_THRESHOLD', 500.00);
define('SHIPPING_STANDARD_COST', 30.00);
define('SHIPPING_EXPRESS_COST', 60.00);

define('ITEMS_PER_PAGE', 12);
