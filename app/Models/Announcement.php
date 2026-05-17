<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;
    protected $fillable = ['title','content','type','is_pinned','status','published_at','expires_at'];
    protected $casts = ['is_pinned' => 'boolean','status' => 'boolean','published_at' => 'datetime','expires_at' => 'datetime'];
    public function scopeActive($query) {
        return $query->where('status', true)
            ->where(fn($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
            ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }
}
