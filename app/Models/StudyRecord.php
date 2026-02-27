<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyRecord extends Model
{
    use HasFactory;

    // Veritabanına dışarıdan kayıt edilmesine izin verdiğimiz sütunlar
    protected $fillable = [
        'user_id', 
        'subject', 
        'topic', 
        'type', 
        'duration', 
        'question_count', 
        'correct_count', 
        'wrong_count', 
        'study_date'
    ];
}