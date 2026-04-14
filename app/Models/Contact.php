<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUuid;

class Contact extends Model
{
    use HasUuid;
    protected $fillable = [
        'name',
        'email',
        'message',
    ];
}
