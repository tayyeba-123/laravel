<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    // This line disables the automatic management of created_at and updated_at columns
    public $timestamps = false;

    protected $fillable = [
        'Name',
        'students',
        'image',
        'rating',
        'price',
         'duration',
         
    ];
}
