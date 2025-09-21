<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Login
$routes->get('/logout', 'LoginController::logout');
$routes->post('/login', 'LoginController::Login');

// Productos
$routes->get('/servicios', 'ServiciosController::listar');

// Carrito de compras
$routes->get('/carrito-de-compras', 'CarritoController::listar');
$routes->get('/eliminar-del-carrito/(:any)', 'CarritoController::eliminar/$1');
$routes->get('obtenerCarrito', 'CarritopopoverController::obtenerCarrito');
$routes->post('/carrito/procesarCodigo', 'CarritoController::procesarCodigo');
$routes->post('/carrito/vaciarCarrito', 'CarritoController::vaciarCarrito');

// Detalle de producto
$routes->get('/detalle-producto/(:segment)', 'DetalleController::listar/$1');
$routes->post('/add-carrito', 'DetalleController::registrar');

// Registro usuario nuevo
$routes->get('/registro', 'RegisteruserController::index');
$routes->post('/registro', 'RegisteruserController::registrarUser');

//Admin ................................................................................

//Compras
$routes->get('/admin/ingresar/servicio', 'Admin\RegistrarServiciosController::index');
$routes->post('/admin/registro-producto', 'Admin\RegistrarServiciosController::registrar');