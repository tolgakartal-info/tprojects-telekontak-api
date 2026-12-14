<?php

namespace App\Models\Api\V1;

use App\Models\User;
use Database\Factories\Api\V1\ContactFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    use HasFactory;

    protected $table = 'contacts';

    protected $fillable = [
        'user_id',
        'contact_user_id',
        'name',
        'username',
        'phone_number',
        'email',
        'avatar_url',
        'is_blocked',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'contact_user_id' => 'integer',
        'is_blocked' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function contactUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'contact_user_id');
    }

    protected static function newFactory(): ContactFactory
    {
        return ContactFactory::new();
    }
}