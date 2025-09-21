<?php

namespace App\Controllers;

use App\Models\Modelologin;

class LoginController extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function login()
    {
        $session = session();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('clave');

        $model = new Modelologin();

        $user = $model->where('username', $username)->first();

        if ($user && password_verify($password, $user['clave'])) {
            if ($user['rol'] == 'admin') {
                $session->set([
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'rol' => $user['rol']
                ]);

                return redirect()->to('/admin/ingresar/servicio'); 
            } elseif ($user['rol'] == 'usuario' || $user['rol'] == 'socio') {
                $session->set([
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'rol' => $user['rol'],
                    'codpromo' => $user['codpromo']
                ]);

                return redirect()->to('/'); 
            } else {
                return redirect()->to('/')->with('error', 'Rol no válido');
            }
        } else {
            $mensaje=" Valida tu usuario y contraseña, uno de los dos no coinciden";
            return redirect()->to('/')->with('mensaje',$mensaje);
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/');
    }
}
