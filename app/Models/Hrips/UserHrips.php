<?php

namespace App\Models\Hrips;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserHrips extends Model
{
    use HasFactory;
    protected $connection = 'hrips';
    protected $table = 'users';
}
