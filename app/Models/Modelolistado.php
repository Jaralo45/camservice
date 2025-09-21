<?php namespace App\Models;

use CodeIgniter\Model;

class ModeloListado extends Model{

    protected $table='tblusuarios';
    protected $primaryKey='id';

    protected $allowedFields = array('nombre','apellido','username','correo','clave','telefono','rol','codpromo');

}