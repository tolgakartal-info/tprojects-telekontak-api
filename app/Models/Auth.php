<?php

namespace App\Models;

use Database\Factories\AuthFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auth extends Model
{
    use HasFactory;

    protected $table = 'auths';

    protected $fillable = [
        'title',
        'content',
    ];

    protected static function newFactory(): AuthFactory
    {
        return AuthFactory::new();
    }
}
