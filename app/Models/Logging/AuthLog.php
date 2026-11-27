<?php

namespace App\Models\Logging;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuthLog extends Model
{
    use HasFactory;
    protected $table = 'auth_log';
    protected $guarded = ['id'];
}
