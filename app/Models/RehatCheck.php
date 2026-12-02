<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RehatCheck extends Model
{
    protected $table = 'rehat_checks';

    protected $fillable = ['practice_name', 'checked_on', 'kept', 'streak', 'missed', 'limb', 'note'];

    protected $casts = ['checked_on' => 'date', 'kept' => 'boolean', 'missed' => 'boolean'];
}
