<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Satu telefon atau browser yang menerima notification. */
class LanggananPush extends Model
{
    protected $table = 'langganan_push';

    protected $fillable = ['user_id', 'endpoint', 'cop', 'p256dh', 'auth'];

    public static function cop(string $endpoint): string
    {
        return hash('sha256', $endpoint);
    }
}
