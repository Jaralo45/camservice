<?php namespace App\Models;

use CodeIgniter\Model;

class ModeloLogin extends Model{

    protected $table      = 'tblusuarios';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nombre', 'apellido', 'correo', 'telefono', 'direccion', 'ciudad', 'departamento', 'clave', 'username','rol','id']; 

}