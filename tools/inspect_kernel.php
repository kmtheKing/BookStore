<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(\App\Http\Kernel::class);
$ref = new ReflectionClass($kernel);
$p = $ref->getProperty('routeMiddleware');
$p->setAccessible(true);
print_r($p->getValue($kernel));
