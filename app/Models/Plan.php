<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;
    protected $fillable = ['name','slug','description','egg_id','nest_id','node_id','cpu_limit','memory','disk','swap','io','databases','allocations','backups','price_monthly','price_quarterly','price_semiannually','price_annually','currency','is_featured','sort_order','status','environment_variables'];
    protected $casts = ['is_featured' => 'boolean','status' => 'boolean','environment_variables' => 'array'];
    public function egg() { return $this->belongsTo(Egg::class); }
    public function servers() { return $this->hasMany(Server::class); }
    public function getPriceForCycle($cycle) {
        return match($cycle) {
            'monthly' => $this->price_monthly,
            'quarterly' => $this->price_quarterly,
            'semiannually' => $this->price_semiannually,
            'annually' => $this->price_annually,
            default => $this->price_monthly,
        };
    }
    public function getFormattedPriceAttribute() {
        $symbol = $this->currency === 'IDR' ? 'Rp ' : '$';
        return $symbol . number_format($this->price_monthly, 0, ',', '.');
    }
}
