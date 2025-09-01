<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    // Corrected the fillable property to match the database column name.
    protected $fillable = ['client_name', 'profession', 'content', 'image',];
}