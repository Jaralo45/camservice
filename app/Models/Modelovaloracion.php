<?php

namespace App\Models;

use CodeIgniter\Model;

class Modelovaloracion extends Model
{
    protected $table = 'valoraciones';
    protected $primaryKey = 'id';
    protected $allowedFields = ['producto_id', 'usuario', 'valoracion', 'comentario', 'created_at', 'updated_at','slug', 'nombre', 'correo'];

    public function obtener_total_valoraciones_por_slug($slug) {
        return $this->where('slug', $slug)->countAllResults();
    }    

    public function producto()
    {
        return $this->belongsTo(ModeloProductos::class, 'slug', 'slug');
    }
}



