<?php

namespace App\Models;

use CodeIgniter\Model;

class ModeloCarrito extends Model
{
    protected $table = 'carrito';
    protected $primaryKey = 'id';
    protected $allowedFields = ['producto', 'marca', 'categoria', 'valor', 'promo', 'cantidad', 'foto1', 'fecha', 'usuario', 'url','slug'];

    public function obtenerCarrito()
    {
        return $this->findAll();
    }

    public function generarSlug($nombreProducto)
    {
        $slug = strtolower(str_replace(' ', '-', $nombreProducto));

        $slug = preg_replace('/[^A-Za-z0-9-]+/', '', $slug);

        return $slug;
    }

    public function actualizarCantidad($idProducto, $nuevaCantidad)
    {
        $this->set('cantidad', $nuevaCantidad);
        return $this->update($idProducto);
    }

    public function obtenerCarritoPorUsuario(string $username)
    {
        return $this->where('usuario', $username)->findAll();
    }
    
    
}
