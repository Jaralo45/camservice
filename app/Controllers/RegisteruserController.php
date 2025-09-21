<?php

namespace App\Controllers;

use App\Models\Modelolistado;
use App\Models\Modelocategoria;
use App\Models\Modelocarrito;

class RegisteruserController extends BaseController
{
    public function index(): string
    {
		$ModeloCategoria = new Modelocategoria();
        $ModeloCarrito = new Modelocarrito();
        try {
            $categorias = $ModeloCategoria->findAll();
            $carritos = $ModeloCarrito->findAll();
           
            $data = [
                "categorias" => $categorias,
                "carritos" => $carritos
            ];
			return view('register-user', $data);
        } catch (Exception $error) {
            echo $error->getMessage();
        }
    }

    public function registrarUser(){

		$nombre=$this->request->getPost("nombre");
		$apellido=$this->request->getPost("apellido");
		$username=$this->request->getPost("username");
		$clave=$this->request->getPost("clave");
		$correo=$this->request->getPost("correo");
		$telefono=$this->request->getPost("telefono");
		
		$hashedPassword = password_hash($clave, PASSWORD_DEFAULT);

		$datosEnvio=array(
			"nombre"=>$nombre,
			"apellido"=>$apellido,
			"username"=>$username,
			"clave" => $hashedPassword,
			"correo"=>$correo,
			"telefono"=>$telefono
		);

		$modeloListado= new Modelolistado();

		try{
			$modeloListado->insert($datosEnvio);
			
            $mensaje=" Inicia sesión y compra los mejores productos del mercado, al mejor precio. ";
			return redirect()->to(base_url("/registro"))->with('mensaje',$mensaje);


		}catch(\Exception $error){
			echo($error->getMessage());
		}
	}
}
