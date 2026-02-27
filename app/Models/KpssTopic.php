<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KpssTopic extends Model
{
    use HasFactory;
    protected $fillable = ['kpss_subject_id', 'name'];

    public function subtopics()
    {
        return $this->hasMany(KpssSubtopic::class);
    }
}