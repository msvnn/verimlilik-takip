<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KpssSubject extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'name'];

    public function topics()
    {
        return $this->hasMany(KpssTopic::class);
    }
}