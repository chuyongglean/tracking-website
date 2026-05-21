<?php
// Local dev router for PHP's built-in server.
// This project uses a Hostinger-style layout where index.php lives in the
// project root (not public/). Serve real files directly, route everything
// else through the root front controller.

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$path = __DIR__ . $uri;

if ($uri !== '/' && is_file($path)) {
    return false; // let the built-in server serve the static asset as-is
}

require_once __DIR__ . '/index.php';
