<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdhanSet extends Model
{
    protected $table = 'adhan_sets';

    protected $fillable = ['alarm_label', 'salah_name', 'city_name', 'alarm_for', 'minutes_before', 'voice_name', 'enabled', 'note'];

    protected $casts = ['alarm_for' => 'date', 'enabled' => 'boolean'];
}
