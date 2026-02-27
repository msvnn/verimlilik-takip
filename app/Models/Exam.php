<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    // Toplu veri eklemeye (mass assignment) izin vermek için:
    protected $guarded = [];

    // Sınavın derslerle ilişkisi (Eğer Kurulumu yaptıysan)
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
}