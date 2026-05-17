<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $fillable = [
        'name','username','email','password','avatar','phone','address',
        'role_id','balance','currency','timezone','language','theme',
        'status','pterodactyl_id','pterodactyl_uuid','pterodactyl_token'
    ];
    protected $hidden = ['password','remember_token','pterodactyl_token'];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'status' => 'boolean',
        'balance' => 'decimal:2',
    ];
    public function role() { return $this->belongsTo(Role::class); }
    public function servers() { return $this->hasMany(Server::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }
    public function transactions() { return $this->hasMany(Transaction::class); }
    public function tickets() { return $this->hasMany(Ticket::class); }
    public function isAdmin() { return $this->role_id === 1; }
    public function isStaff() { return $this->role_id === 2; }
    public function isReseller() { return $this->role_id === 3; }
    public function isClient() { return $this->role_id === 4; }
    public function hasPermission($permission) {
        if ($this->isAdmin()) return true;
        $role = $this->role;
        if (!$role || !$role->permissions) return false;
        $perms = json_decode($role->permissions, true) ?: [];
        return in_array($permission, $perms) || in_array('*', $perms);
    }
    public function getFormattedBalanceAttribute() {
        $symbol = $this->currency === 'IDR' ? 'Rp ' : '$';
        return $symbol . number_format($this->balance, 0, ',', '.');
    }
}
