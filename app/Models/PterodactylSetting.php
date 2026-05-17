<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PterodactylSetting extends Model
{
    use HasFactory;
    protected $fillable = ['panel_url','api_key','client_api_key','ssl_verify','timeout','connect_timeout','status'];
    protected $casts = ['ssl_verify' => 'boolean','status' => 'boolean','timeout' => 'integer','connect_timeout' => 'integer'];
    public static function getActive() { return self::where('status', true)->first(); }
}
