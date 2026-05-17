<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Egg extends Model
{
    use HasFactory;
    protected $fillable = ['pterodactyl_id','uuid','name','description','nest_id','nest_name','author','docker_images','config_files','config_startup','config_logs','config_stop','variables','startup_cmd','thumbnail','status'];
    protected $casts = ['docker_images' => 'array','config_files' => 'array','config_startup' => 'array','config_logs' => 'array','config_stop' => 'array','variables' => 'array','status' => 'boolean'];
    public function nest() { return $this->belongsTo(Nest::class, 'nest_id', 'pterodactyl_id'); }
    public function plans() { return $this->hasMany(Plan::class); }
}
