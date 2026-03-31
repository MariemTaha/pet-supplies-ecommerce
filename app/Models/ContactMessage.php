<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
    ];

    public function getCreatedAtColumn(): string
    {
        return 'created_at';
    }
}

