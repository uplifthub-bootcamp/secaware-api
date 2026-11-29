<?php

declare(strict_types=1);

function json_ok(mixed $data, int $status = 200): never
{
    json_send(['data' => $data], $status);
}

/** Sends the contract's error shape. $extra is added next to code and message. */
function json_error(int $status, string $code, string $message, array $extra = []): never
{
    json_send(['error' => ['code' => $code, 'message' => $message] + $extra], $status);
}

function json_send(array $body, int $status): never
{
    $json = json_encode($body, JSON_THROW_ON_ERROR);
    http_response_code($status);
    header('Content-Type: application/json');
    echo $json, "\n";
    exit;
}

/** Turns '/api/lessons/{id}/complete' into a regular expression. */
function route_pattern(string $path): string
{
    // {id} only matches digits. Any other {name} matches one path segment.
    $pattern = str_replace('{id}', '([0-9]+)', $path);
    $pattern = preg_replace('#\{[a-z]+\}#', '([^/]+)', $pattern);

    return '#^' . $pattern . '$#D';
}

/**
 * Runs the handler of the first route that matches, or sends a 404.
 * Each route is [method, path, name of the handler function].
 */
function route_dispatch(array $routes, string $method, string $uri): void
{
    $path = (string) parse_url($uri, PHP_URL_PATH);

    foreach ($routes as [$routeMethod, $routePath, $handler]) {
        if ($routeMethod === $method && preg_match(route_pattern($routePath), $path, $matches) === 1) {
            $handler(...array_slice($matches, 1));

            return;
        }
    }

    json_error(404, 'not_found', 'No such endpoint.');
}

function health_show(){
    return json_ok(["status" => "ok"]);
}