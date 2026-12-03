<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['user_id', 'kode', 'nama', 'alamat', 'telepon', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];
    public function transactions() { return $this->hasMany(Transaction::class); }
    public function user() { return $this->belongsTo(User::class); }
}
