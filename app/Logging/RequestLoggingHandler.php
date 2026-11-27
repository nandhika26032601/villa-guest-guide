<?php

namespace App\Logging;

use App\Models\Logging\RequestLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Monolog\Handler\AbstractProcessingHandler;

class RequestLoggingHandler extends AbstractProcessingHandler
{
    private const MAX_LOGGING_IN_SECONDS = 5;

    protected function write($record): void
    {
        $context = $record->context;
        $alreadyLogged = RequestLog::query()->where([
            'user' => $context['user'],
            'full_url' => $context['full_url']
        ])->whereBetween('created_at', [
            Carbon::now()->subSeconds(self::MAX_LOGGING_IN_SECONDS),
            Carbon::now()
        ])->first();

        if (!$alreadyLogged) {
            RequestLog::query()->create(array_merge($record['context'], ['uuid' => Str::uuid()]));
        }
    }
}
