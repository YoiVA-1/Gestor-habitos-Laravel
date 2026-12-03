<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    protected $fillable = ['user_id', 'name', 'frequency', 'streak', 'last_completed_at'];

    protected function casts(): array
    {
        return [
            'last_completed_at' => 'date',
        ];
    }
}