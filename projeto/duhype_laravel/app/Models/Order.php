<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'pedidos';
    public $timestamps = false;
    protected $fillable = ['usuario_id', 'valor_total', 'status_pagamento', 'metodo_pagamento', 'data_pedido'];
    protected $casts = ['valor_total' => 'decimal:2', 'data_pedido' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'pedido_id');
    }
}
