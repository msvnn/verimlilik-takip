<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KpssSubtopic extends Model
{
    use HasFactory;
    protected $fillable = ['kpss_topic_id', 'name', 'is_completed'];
}