<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    use HasFactory;
    protected $fillable = ['pterodactyl_id','uuid','uuid_short','name','description','user_id','plan_id','node_id','egg_id','nest_id','cpu_limit','memory','disk','swap','io','databases','allocations','backups','status','suspension_reason','suspended_at','expires_at','billing_cycle','price','currency','auto_renew','is_suspended','identifier'];
    protected $casts = ['auto_renew' => 'boolean','is_suspended' => 'boolean','suspended_at' => 'datetime','expires_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function plan() { return $this->belongsTo(Plan::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }
    public function isActive() { return !$this->is_suspended && $this->status === 'active'; }
    public function isExpired() { return $this->expires_at && $this->expires_at->isPast(); }
}
