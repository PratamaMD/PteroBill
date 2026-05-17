<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Node extends Model
{
    use HasFactory;
    protected $fillable = ['pterodactyl_id','uuid','name','fqdn','scheme','behind_proxy','public','location_id','location_name','memory','memory_overallocate','disk','disk_overallocate','upload_size','daemon_listen','daemon_sftp','daemon_base','price_per_mb_memory','price_per_mb_disk','price_per_cpu','status'];
    protected $casts = ['behind_proxy' => 'boolean','public' => 'boolean'];
    public function servers() { return $this->hasMany(Server::class); }
}
