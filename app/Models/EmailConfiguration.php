<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailConfiguration extends Model
{
    protected $fillable = [
        'mail_host',
        'mail_port',
        'smtp_username',
        'smtp_password',
        'sender_name',
        'sender_email',
        'mail_encryption',
    ];

    protected function casts(): array
    {
        return [
            'smtp_password' => 'encrypted',
        ];
    }
}
