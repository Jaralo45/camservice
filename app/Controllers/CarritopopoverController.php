<?php

namespace App\Controllers;

use App\Models\Modelocarrito;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Controller;

class CarritopopoverController extends Controller
{
    use ResponseTrait;

    private $modeloCarrito;

    public function __construct()
    {
        $this->modeloCarrito = new Modelocarrito();
    }

    public function obtenerCarrito()
    {
        try {
            $username = session()->get('username');

            if ($username) {
                $carrito = $this->modeloCarrito->obtenerCarritoPorUsuario($username);
                return $this->respond($carrito, 200);
            } else {
                return $this->respond([], 200);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error al obtener datos del carrito: ' . $e->getMessage());
            return $this->fail('Error interno del servidor: ' . $e->getMessage(), 500);
        }
    }
}
