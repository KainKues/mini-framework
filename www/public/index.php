
<?php
require dirname(__DIR__) . '/vendor/autoload.php';

use app\core\Application;
$app = new Application(dirname(__DIR__));

$app->router->get('/', function () {
    return "Hello, Revaz!";
});

$app->run();