<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;
    protected $fillable = ['pterodactyl_id','short','long','status'];
    protected $casts = ['status' => 'boolean'];
}
