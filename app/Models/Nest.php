<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nest extends Model
{
    use HasFactory;
    protected $fillable = ['pterodactyl_id','uuid','name','description','icon','status'];
    protected $casts = ['status' => 'boolean'];
    public function eggs() { return $this->hasMany(Egg::class, 'nest_id', 'pterodactyl_id'); }
}
