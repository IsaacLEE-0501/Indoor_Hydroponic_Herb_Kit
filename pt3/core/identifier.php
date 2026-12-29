<?php

// Get the host name (e.g. localhost or lrgs.ftsm.ukm.my)
$host = $_SERVER['HTTP_HOST'];  

// Build the base path from the URL the visitor requested. SCRIPT_NAME can
// point at a shared PT2 router on LRGS even when the visitor opened PT3.
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$segments = array_values(array_filter(explode('/', trim($requestPath, '/')), 'strlen'));
$controllers = [
    'productcontroller',
    'customercontroller',
    'staffcontroller',
    'ordercontroller',
    'orderdetailcontroller'
];
$projectSegments = [];
foreach ($segments as $segment) {
    if ($segment === 'index.php' || in_array(strtolower($segment), $controllers, true)) {
        break;
    }
    $projectSegments[] = $segment;
}
$directoryPath = '/' . implode('/', $projectSegments) . '/';

// Combine everything into a full base URL
$baseUrl = "http://" . $host . $directoryPath;  

// Define it as a constant so you can use BASE_URL anywhere
define('BASE_URL', $baseUrl);

?>
