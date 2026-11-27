<?php

namespace App\Logging;

use App\Models\Logging\AuthLog;
use Illuminate\Support\Str;
use Monolog\Handler\AbstractProcessingHandler;

class AuthLoggingHandler extends AbstractProcessingHandler
{

    protected function write($record): void
    {
        $context = $record->context;
        AuthLog::query()->create(array_merge($context, ['uuid' => Str::uuid()]));
    }
}
