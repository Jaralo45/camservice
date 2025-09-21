<?php

namespace App\Controllers;

use App\Models\Modelocategoria;
use App\Models\Modelocarrito;
use App\Models\Modeloproductos;
use App\Models\Modelovaloracion; 
use Exception;

class Home extends BaseController
{
    public function index()
    {
        $ModeloCategoria = new Modelocategoria();
        $ModeloCarrito = new Modelocarrito();
        $ModeloProductos = new Modeloproductos();
        $ModeloValoracion = new Modelovaloracion();

        try {
            $categorias = $ModeloCategoria->findAll();
            $carritos = $ModeloCarrito->findAll();
            $productos = $ModeloProductos->findAll();

            $valoraciones = $ModeloValoracion
                ->where('valoracion >=', 4)
                ->orderBy('created_at', 'DESC')
                ->limit(4)
                ->findAll();

            $productos_activos = array_filter($productos, function($producto) {
                return $producto["estado"] == "Activo";
            });
            $productos_chunked = array_chunk($productos_activos, 4);
            $productos_para_carrusel = []; 
            foreach ($productos_chunked as $grupo) {
                while (count($grupo) < 4) {
                    $grupo[] = null;
                }
                $productos_para_carrusel[] = $grupo;
            }

            $data = [
                "categorias" => $categorias,
                "carritos" => $carritos,
                "productos" => $productos,
                "productos_para_carrusel" => $productos_para_carrusel,
                "valoraciones" => $valoraciones, 
            ];

            return view('home', $data);
        } catch (Exception $error) {
            echo $error->getMessage();
        }
    }
}