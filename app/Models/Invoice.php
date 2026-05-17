<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $fillable = ['invoice_number','user_id','server_id','description','subtotal','tax','tax_rate','total','paid_amount','due_amount','currency','status','due_date','paid_at','payment_method','notes'];
    protected $casts = ['subtotal' => 'decimal:2','tax' => 'decimal:2','total' => 'decimal:2','paid_amount' => 'decimal:2','due_amount' => 'decimal:2','tax_rate' => 'decimal:2','due_date' => 'datetime','paid_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function server() { return $this->belongsTo(Server::class); }
    public function items() { return $this->hasMany(InvoiceItem::class); }
    public function transactions() { return $this->hasMany(Transaction::class); }
    public function isPaid() { return $this->status === 'paid'; }
    public function isOverdue() { return !$this->isPaid() && $this->due_date && $this->due_date->isPast(); }
}
