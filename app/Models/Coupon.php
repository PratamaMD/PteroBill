<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;
    protected $fillable = ['code','type','value','max_discount','max_uses','used_count','created_by','starts_at','expires_at','status'];
    protected $casts = ['status' => 'boolean','starts_at' => 'datetime','expires_at' => 'datetime'];
    public function isValid() {
        if (!$this->status) return false;
        if ($this->starts_at && $this->starts_at->isFuture()) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        if ($this->max_uses > 0 && $this->used_count >= $this->max_uses) return false;
        return true;
    }
    public function calculateDiscount($amount) {
        if (!$this->isValid()) return 0;
        $discount = match($this->type) { 'percent' => $amount * ($this->value / 100), 'fixed' => $this->value, default => 0 };
        if ($this->max_discount && $discount > $this->max_discount) $discount = $this->max_discount;
        return min($discount, $amount);
    }
}
