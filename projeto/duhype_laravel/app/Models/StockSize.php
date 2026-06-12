<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockSize extends Model
{
    use HasFactory;

    protected $table = 'estoque_tamanhos';
    protected $fillable = ['produto_id', 'tamanho', 'quantidade', 'preco'];
    protected $casts = ['quantidade' => 'integer', 'preco' => 'decimal:2'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'produto_id');
    }

    public function getDisponivelAttribute(): bool
    {
        return $this->quantidade > 0;
    }
}
