<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $fillable = ['transaction_id','user_id','invoice_id','type','payment_method','payment_provider','amount','fee','total','currency','status','payment_data','payment_number','reference_id','expired_at','paid_at','notes','ip_address'];
    protected $casts = ['amount' => 'decimal:2','fee' => 'decimal:2','total' => 'decimal:2','expired_at' => 'datetime','paid_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function invoice() { return $this->belongsTo(Invoice::class); }
    public function isPaid() { return $this->status === 'completed'; }
}
