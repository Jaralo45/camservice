<?php namespace App\Models;

use CodeIgniter\Model;

class ModeloProductos extends Model{

    protected $table='productos';
    protected $primaryKey='id';

    protected $allowedFields = array('categoria','producto','marca','descripcion','valorventa','valorcompra','estado','cantidad','promo','foto1','foto2','foto3','slug','valorasociado');

    public function generarSlug($nombreProducto)
    {
        $slug = strtolower(str_replace(' ', '-', $nombreProducto));

        $slug = preg_replace('/[^A-Za-z0-9-]+/', '', $slug);

        return $slug;
    }

    public function obtenerSlugPorId($id)
    {
        $producto = $this->find($id);

        return $producto ? $producto['slug'] : null;
    }
}