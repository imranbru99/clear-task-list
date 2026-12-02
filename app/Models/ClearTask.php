<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClearTask extends Model
{
    protected $table = 'clear_tasks';

    protected $fillable = ['task', 'next_action', 'clear', 'fog'];

    protected $casts = ['clear' => 'boolean'];
}
