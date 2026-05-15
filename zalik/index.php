<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use OpenWorld\Router;
use OpenWorld\View;

$view = new View(__DIR__ . '/pages');

$router = new Router($view);

$router->handle($_GET['page'] ?? null);