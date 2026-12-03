<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class WasteType extends Model
{
    protected $fillable = ['kode', 'kategori', 'nama', 'harga', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];
}
