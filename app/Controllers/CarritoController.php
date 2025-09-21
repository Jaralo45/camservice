<?php

namespace App\Controllers;

use App\Models\Modelocarrito;
use App\Models\Modelocategoria;
use Exception;

class CarritoController extends BaseController
{
    public function listar()
    {
        $ModeloCarrito = new Modelocarrito();
        $ModeloCategoria = new Modelocategoria();

        try {
            $datosConsultados = $ModeloCarrito->findAll();
            $categorias = $ModeloCategoria->findAll();

            $data = [
                "carritos" => $datosConsultados,
                "categorias" => $categorias
            ];

            return view('carrito', $data);
        } catch (Exception $error) {
            echo $error->getMessage();
        }
    }

    public function eliminar($id)
    {
        try {
            $ModeloCarrito = new Modelocarrito();

            if (session()->get('user_id')) {
                $ModeloCarrito->delete($id);
                $mensaje = "Se ha eliminado un producto del carrito";
                return redirect()->to('/carrito-de-compras')->with('mensaje', $mensaje);
            } else {
                return redirect()->to('/');
            }
        } catch (Exception $error) {
            echo $error->getMessage();
        }
    }

    public function vaciarCarrito()
    {
        try {
            $ModeloCarrito = new Modelocarrito();

            if (session()->get('user_id')) {
                $ModeloCarrito->where('usuario', session()->get('username'))->delete();
                $mensaje = "Se ha vaciado el carrito";
                return redirect()->to('/carrito-de-compras')->with('mensaje', $mensaje);
            } else {
                return redirect()->to('/');
            }
        } catch (Exception $error) {
            echo $error->getMessage();
        }
    }

    public function procesarCodigo()
    {
        $codigo = $this->request->getPost("codigo");
    
        try {
            session()->set('codigo', $codigo);
    
            return redirect()->to('/carrito-de-compras');
        } catch (\Exception $error) {
            log_message('error', $error->getMessage());
            return redirect()->to('/pagina-de-error');
        }
    }
    
}