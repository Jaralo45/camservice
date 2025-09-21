<?php

namespace App\Controllers;

use App\Models\Modelocategoria;
use App\Models\Modelocarrito;
use App\Models\Modeloproductos;

class ServiciosController extends BaseController
{
    public function listar()
    {
        $ModeloProductos = new Modeloproductos();
        $ModeloCarrito = new Modelocarrito();
        $ModeloCategoria = new Modelocategoria();
    
        try {
            $productos = $ModeloProductos->findAll();
            $carritos = $ModeloCarrito->findAll();
            $categorias = $ModeloCategoria->findAll();
    
            $productosActivos = array_filter($productos, function ($producto) {
                return $producto["estado"] === "Activo";
            });
    
            $marcasActivas = array_column($productosActivos, 'marca');
            $marcasUnicas = array_unique($marcasActivas);
    
            $data = [
                "productos" => $productos,
                "carritos" => $carritos,
                "categorias" => $categorias,
                "marcasUnicas" => $marcasUnicas  
            ];
    
            return view('servicios', $data);
        } catch (Exception $error) {
            echo $error->getMessage();
        }
    }
}
