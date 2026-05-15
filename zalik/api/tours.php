<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use OpenWorld\ToursRepository;

header('Content-Type: application/json; charset=utf-8');

echo json_encode(
    (new ToursRepository())->all(),
    JSON_UNESCAPED_UNICODE
);