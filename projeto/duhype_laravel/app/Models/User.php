<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class User extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';
    protected $fillable = ['nome', 'email', 'senha_hash', 'is_admin'];
    protected $hidden = ['senha_hash'];
    protected $casts = ['is_admin' => 'boolean', 'criado_em' => 'datetime'];
    const CREATED_AT = 'criado_em';
    const UPDATED_AT = null;

    public function orders()
    {
        return $this->hasMany(Order::class, 'usuario_id');
    }
}
