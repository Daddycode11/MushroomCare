<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceState extends Model
{
    protected $fillable = [
        'fan',
        'humidifier',
        'buzzer',
        'auto_mode',
    ];

    protected $casts = [
        'fan' => 'boolean',
        'humidifier' => 'boolean',
        'buzzer' => 'boolean',
        'auto_mode' => 'boolean',
    ];

    /**
     * There is only ever one control state row.
     * This gets it (or creates it with defaults) without a seeder.
     */
    public static function current(): self
    {
        return static::firstOrCreate([], [
            'fan' => false,
            'humidifier' => false,
            'buzzer' => false,
            'auto_mode' => true,
        ]);
    }
}