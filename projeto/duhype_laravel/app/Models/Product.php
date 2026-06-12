<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'produtos';
    protected $fillable = ['nome', 'descricao', 'categoria', 'marca', 'imagem', 'destaque'];
    protected $casts = ['destaque' => 'boolean'];

    public function stockSizes()
    {
        return $this->hasMany(StockSize::class, 'produto_id')->orderBy('tamanho');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'produto_id');
    }

    public function getPrecoMinimoAttribute(): ?float
    {
        $preco = $this->stockSizes->where('quantidade', '>', 0)->min('preco');
        return $preco !== null ? (float) $preco : null;
    }

    public function getImagemUrlAttribute(): string
    {
        if (!$this->imagem) {
            return asset('images/products/placeholder.svg');
        }
        if (str_starts_with($this->imagem, 'http://') || str_starts_with($this->imagem, 'https://')) {
            return $this->imagem;
        }
        return asset(ltrim($this->imagem, '/'));
    }
}
