<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    // Satu Specialist punya banyak Doctor
    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
}