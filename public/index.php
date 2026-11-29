<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/http.php';

// Method, path, and the function that handles it. {id} matches digits only.
$routes = [
    ['GET', '/api/health', 'health_show']
];

route_dispatch($routes, $_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);