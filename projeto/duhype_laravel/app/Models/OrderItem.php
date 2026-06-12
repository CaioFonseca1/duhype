<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'pedido_itens';
    public $timestamps = false;
    protected $fillable = ['pedido_id', 'produto_id', 'quantidade', 'tamanho', 'preco_unitario'];
    protected $casts = ['preco_unitario' => 'decimal:2'];

    public function order()
    {
        return $this->belongsTo(Order::class, 'pedido_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'produto_id');
    }
}
