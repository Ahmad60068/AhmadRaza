<?php
declare(strict_types=1);

define('SITE_NAME', 'VÉRANO MEN');
define('SITE_TAGLINE', 'Modern Style. Timeless Confidence.');
define('PROJECT_ROOT', dirname(__DIR__));

$requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
$basePath = preg_match('#^(/verano-men)(?:/|$)#', $requestUri, $matches) ? $matches[1] : '';
define('BASE_URL', rtrim((string) (getenv('BASE_URL') ?: $basePath), '/'));
define('CURRENCY_SYMBOL', 'Rs.');
define('SHIPPING_FEE', 250.00);
define('FREE_SHIPPING_THRESHOLD', 10000.00);
define('CONTACT_EMAIL', 'hello@veranomen.com');
define('CONTACT_PHONE', '+92 300 1234567');
define('CONTACT_ADDRESS', 'MM Alam Road, Lahore, Pakistan');
define('MAP_QUERY', 'MM Alam Road Lahore Pakistan');
define('MAP_LATITUDE', '31.5204');
define('MAP_LONGITUDE', '74.3587');

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Karachi');
