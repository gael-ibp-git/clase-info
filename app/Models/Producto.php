<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable =['nombre', 'precio', 'foto', 'estatus'];
    
    //un producto está en muchos pedidosdetallex
    public function pedidodetalle()
    {
        return $this ->hasMany(PedidoDetalle::class);
    }

}
