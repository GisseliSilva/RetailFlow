<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prateleira extends Model
{
    protected $fillable = [
        'produto_id',
        'categoria',
        'temperatura_conservacao',
        'data_validade'
    ];

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }
}