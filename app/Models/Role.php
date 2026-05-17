<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    protected $fillable = ['name','slug','permissions','color','icon','level','status'];
    protected $casts = ['status' => 'boolean','level' => 'integer'];
    public function users() { return $this->hasMany(User::class); }
}
