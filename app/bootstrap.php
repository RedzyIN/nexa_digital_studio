<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/app/Core/Env.php';

Env::load(BASE_PATH . '/.env');

spl_autoload_register(function (string $class): void {
    foreach (['Core', 'Repositories'] as $folder) {
        $path = BASE_PATH . '/app/' . $folder . '/' . $class . '.php';

        if (is_file($path)) {
            require $path;
            return;
        }
    }
});

require BASE_PATH . '/app/Core/Database.php';
require BASE_PATH . '/app/Support/helpers.php';

$appConfig = require BASE_PATH . '/config/app.php';

date_default_timezone_set($appConfig['timezone']);

Auth::start();

return $appConfig;
