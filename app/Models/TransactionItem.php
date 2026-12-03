<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    protected $fillable = ['transaction_id', 'waste_type_id', 'harga', 'berat', 'subtotal'];
    public function wasteType() { return $this->belongsTo(WasteType::class); }
    public function transaction() { return $this->belongsTo(Transaction::class); }
}
