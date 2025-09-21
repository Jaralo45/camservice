<?php

namespace App\Controllers\Admin;

use App\Models\Modelocategoria;
use App\Models\Modeloproductos;
use App\Controllers\BaseController;
use Exception;

class RegistrarServiciosController extends BaseController
{
    public function index()
    {
        if ($this->usuarioEsAdmin()) {
            $ModeloCategoria = new Modelocategoria();

            try {
                $datosConsultados = $ModeloCategoria->findAll();

                $data = ["categorias" => $datosConsultados];

                return view('Admin/registrar_servicio', $data);
            } catch (Exception $error) {
                echo $error->getMessage();
            }
        } else {
            return redirect()->to('/');
        }
    }

    public function registrar()
    {
        $categoria = $this->request->getPost("categoria");
        $producto = $this->request->getPost("producto");
        $marca = $this->request->getPost("marca");
        $valorcompra = $this->request->getPost("valorcompra");
        $valorventa = $this->request->getPost("valorventa");
        $cantidad = $this->request->getPost("cantidad");
        $promo = $this->request->getPost("promo");
        $descripcion = $this->request->getPost("descripcion");

        $modeloProductos = new Modeloproductos();

        try {
            $slug = $modeloProductos->generarSlug($producto);

            $imagen1 = $this->request->getFile('foto1');
            $imagen2 = $this->request->getFile('foto2');
            $imagen3 = $this->request->getFile('foto3');

            if ($imagen1->isValid() && !$imagen1->hasMoved()) {
                $imagen1->move(ROOTPATH . 'public/img/productos', $imagen1->getName());
            }

            if ($imagen2->isValid() && !$imagen2->hasMoved()) {
                $imagen2->move(ROOTPATH . 'public/img/productos', $imagen2->getName());
            }

            if ($imagen3->isValid() && !$imagen3->hasMoved()) {
                $imagen3->move(ROOTPATH . 'public/img/productos', $imagen3->getName());
            }

            $datosEnvio = [
                "categoria" => $categoria,
                "producto" => $producto,
                "slug" => $slug,
                "marca" => $marca,
                "valorcompra" => $valorcompra,
                "valorventa" => $valorventa,
                "cantidad" => $cantidad,
                "promo" => $promo,
                "descripcion" => $descripcion,
                "foto1" => 'img/productos/' . $imagen1->getName(),
                "foto2" => 'img/productos/' . $imagen2->getName(),
                "foto3" => 'img/productos/' . $imagen3->getName(),
            ];

            $modeloProductos->insert($datosEnvio);

            $mensaje = 'Tu producto ha sido registrado';
            return redirect()->to(base_url("/admin/registrar_servicio"))->with('mensaje', $mensaje);
        } catch (\Exception $error) {
            echo $error->getMessage();
        }
    }
}

