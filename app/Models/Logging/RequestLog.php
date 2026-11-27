<?php

namespace App\Models\Logging;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestLog extends Model
{
    use HasFactory;
    protected $table = 'request_log';
    protected $guarded = ['id'];
}
