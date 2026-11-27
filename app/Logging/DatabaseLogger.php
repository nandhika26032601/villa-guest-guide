<?php

namespace App\Logging;

use Monolog\Logger;

class DatabaseLogger
{
    public function __invoke(array $config)
    {
        $logger = new Logger("Database Logger");
        $logger->pushHandler(new $config['handler']);
        return $logger;
    }
}
