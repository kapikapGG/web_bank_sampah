<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $fillable = [
        'no_penarikan',
        'tanggal',
        'customer_id',
        'user_id',
        'nominal',
        'metode',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'nominal' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateNo(): string
    {
        $prefix = 'TRK-' . now()->format('Ymd') . '-';
        $last = self::where('no_penarikan', 'like', $prefix . '%')->count();
        return $prefix . str_pad($last + 1, 3, '0', STR_PAD_LEFT);
    }
}