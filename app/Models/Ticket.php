<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;
    protected $fillable = ['ticket_number','user_id','assigned_to','subject','message','priority','status','category','closed_at','closed_by'];
    protected $casts = ['closed_at' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
    public function assigned() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function replies() { return $this->hasMany(TicketReply::class); }
    public function isOpen() { return $this->status === 'open'; }
}
