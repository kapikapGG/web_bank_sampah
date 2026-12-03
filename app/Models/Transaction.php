<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['no_transaksi', 'tanggal', 'customer_id', 'user_id', 'total_berat', 'total_nominal', 'status'];
    protected $casts = ['tanggal' => 'datetime'];
    public function customer() { return $this->belongsTo(Customer::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(TransactionItem::class); }

    public static function generateNo(): string
    {
        $prefix = 'TRX-' . now()->format('Ymd') . '-';
        $n = static::where('no_transaksi', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad($n, 3, '0', STR_PAD_LEFT);
    }
}
