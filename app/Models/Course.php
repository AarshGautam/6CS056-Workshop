<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name',
        'description',
        'duration',
        'course_fee',
        'difficulty_level',
        'is_active',
    ];

    protected function casts(): array 
    {
        return [
            'is_active' => 'boolean',
            'course_fee' => 'decimal:2',
        ];
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

};