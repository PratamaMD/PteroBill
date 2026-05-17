<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use HasFactory;
    protected $fillable = ['name','slug','description','author','version','css','preview_image','is_active','is_default'];
    protected $casts = ['is_active' => 'boolean','is_default' => 'boolean'];
    public static function getActive() {
        $theme = self::where('is_active', true)->first();
        if (!$theme) $theme = self::where('is_default', true)->first();
        return $theme;
    }
}
