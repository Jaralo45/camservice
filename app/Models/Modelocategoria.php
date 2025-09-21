<?php namespace App\Models;

use CodeIgniter\Model;

class ModeloCategoria extends Model{

    protected $table='categorias';
    protected $primaryKey='id';

    protected $allowedFields = array('categoria','descripcion','created_at','updated_at','slug');

    public function generarSlug($nombreCategoria)
    {
        $slug = strtolower(str_replace(' ', '-', $nombreCategoria));

        $slug = preg_replace('/[^A-Za-z0-9-]+/', '', $slug);

        return $slug;
    }

    public function obtenerSlugPorId($id)
    {
        $categoria = $this->find($id);

        return $categoria ? $categoria['slug'] : null;
    }
}