<?php

namespace App\Controllers;

use App\Models\Modelocategoria;
use App\Models\Modeloproductos;
use App\Models\Modelocarrito;
use App\Models\Modelovaloracion;
use Exception;

class DetalleController extends BaseController
{
    private $modeloProductos;
    private $modeloCarrito;
    private $ValoracionModel;
    private $ModeloCategoria;
    private $ModeloConfig;

    public function __construct()
    {
        $this->modeloProductos = new Modeloproductos();
        $this->modeloCarrito = new Modelocarrito();
        $this->ValoracionModel = new Modelovaloracion();
        $this->ModeloCategoria = new Modelocategoria();
    }

    public function listar($slug)
    {
        try {
            $producto = $this->modeloProductos
                ->where('slug', $slug)
                ->where('estado', 'Activo')
                ->first();

            $carritos = $this->modeloCarrito->findAll();
            $categorias = $this->ModeloCategoria->findAll();

            if ($producto === null) {
                return view('error', ['mensaje' => 'Producto no encontrado']);
            }

            $valoraciones = $this->ValoracionModel->where('slug', $slug)->findAll();
            $total_valoraciones = $this->ValoracionModel->obtener_total_valoraciones_por_slug($slug);

            $productosSimilares = [];
            $productosSimilares = $this->modeloProductos
                                    ->where('categoria', $producto['categoria'])
                                    ->where('id !=', $producto['id'])
                                    ->where('estado', 'Activo')
                                    ->limit(8) 
                                    ->findAll();
            
            if (count($productosSimilares) < 4) { 
                 $productosSimilares = $this->modeloProductos
                                    ->where('marca', $producto['marca'])
                                    ->where('id !=', $producto['id'])
                                    ->where('estado', 'Activo')
                                    ->limit(8) 
                                    ->findAll();
            }

            $productos_similares_chunked = array_chunk($productosSimilares, 4);
            $productos_similares_para_carrusel = [];
            foreach ($productos_similares_chunked as $grupo) {
                while (count($grupo) < 4) {
                    $grupo[] = null; 
                }
                $productos_similares_para_carrusel[] = $grupo;
            }

            $data = [
                "productos" => [$producto],
                "valoraciones" => $valoraciones,
                "total_valoraciones" => $total_valoraciones,
                "carritos" => $carritos,
                "categorias" => $categorias,
                "productos_similares_para_carrusel" => $productos_similares_para_carrusel 
            ];

            return view('detalle-producto', $data);
        } catch (Exception $error) {
            return view('error', ['mensaje' => $error->getMessage()]);
        }
    }

    public function registrar()
    {
        $producto = $this->request->getPost("producto");
        $marca = $this->request->getPost("marca");
        $categoria = $this->request->getPost("categoria");
        $valor = $this->request->getPost("valor");
        $promo = $this->request->getPost("promo");
        $cantidad = $this->request->getPost("cantidad");
        $foto1 = $this->request->getPost("foto1");
        $id = $this->request->getPost("id");
        $usuario = $this->request->getPost("usuario");
    
        try {
            $productoExistente = $this->modeloCarrito
                ->where('producto', $producto)
                ->where('usuario', $usuario)
                ->first();
    
            $slug = $this->modeloProductos->generarSlug($producto); 

            if ($productoExistente) {
                $nuevaCantidad = $productoExistente['cantidad'] + $cantidad;
                $this->modeloCarrito
                    ->where('producto', $producto)
                    ->where('usuario', $usuario)
                    ->set('cantidad', $nuevaCantidad)
                    ->update();
            } else {
                $datosEnvio = [
                    "producto" => $producto,
                    "marca" => $marca,
                    "categoria" => $categoria,
                    "valor" => $valor,
                    "promo" => $promo,
                    "cantidad" => $cantidad,
                    "foto1" => $foto1,
                    "url" => $id,
                    "slug" => $slug,
                    "usuario" => $usuario
                ];
    
                $this->modeloCarrito->insert($datosEnvio);
            }
    
            $mensaje = $producto . " se ha añadido a tu carrito ";
            return redirect()->to(base_url("detalle-producto/{$slug}"))->with('mensaje', (string)$mensaje);
        } catch (\Exception $error) {
            log_message('error', $error->getMessage());
            return redirect()->to(base_url('pagina-de-error')); 
        }
    }
}