<?php

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

if ($uri === '/build/sw.js') {
    header('Service-Worker-Allowed: /');
    header('Content-Type: application/javascript');

    readfile(__DIR__.'/public/build/sw.js');

    return true;
}

if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

require_once __DIR__.'/public/index.php';