<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = ['name','slug','description','gateway','config','fee_fixed','fee_percent','icon','is_active','sort_order'];
    protected $casts = ['is_active' => 'boolean'];
}
