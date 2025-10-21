<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    //
    use HasFactory;
    protected $fillable = ['name', 'email', 'location', 'skills', 'experience_years', 'available_for_work', 'hourly_rate'];
    protected $casts = ['skills' => 'array', 'available_for_work' => 'boolean'];
}
