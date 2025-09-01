<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    // This line tells Laravel that this model should not use timestamps
    public $timestamps = false;

    protected $fillable = [
        'name',
        'courses',
        'image',
    ];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
