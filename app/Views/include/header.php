<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= base_url() ?>">
    <title>CamService</title>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-cf4Fm0Z1C1DmC12G2NFSQVViJfCkQxwQcPHlUoHt8pJkE+kg6p5faPeTLDExCJAI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script> 	
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo(base_url("public/css/styles.css")) ?>">
    <script src="https://kit.fontawesome.com/1f75b32b10.js" crossorigin="anonymous"></script>
    <script src="<?php echo(base_url("public/js/jquery-3.7.1.min.js")) ?>"></script>
    <script> var usernameFromSession = <?php echo json_encode(session()->get('username')); ?>;</script>
    <script src="<?php echo(base_url("public/js/script.js")) ?>"></script>
    
</head>
<body>
<nav class="navbar navbar-expand-lg menubar fixed-top">
    <div class="container">
    <a class="navbar-brand d-none d-lg-block text-white" href="<?= base_url("/") ?>"><img src="" style="height: 50px;" alt="">CamService</a>
        <button class="navbar-toggler bg-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="box d-lg-none d-xl-none">
        <div class="offcanvas offcanvas-start dropdown-menu" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
        <div class="offcanvas-header orange">
        
        <?php if (session()->get('user_id')){ ?>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown me-4 login-a text-white" data-bs-toggle="dropdown" role="button" aria-expanded="false"><i class="fa-solid fa-circle-user" style="color: #fff;"></i>&nbsp;<strong><?php echo(ucfirst(session()->get('username'))) ?></strong></a>
        <?php }else{ ?>
            <a href="" class="nav-link dropdown me-4 login-a text-white" data-bs-toggle="modal" data-bs-target="#login"><i class="fa-solid fa-circle-user" style="color: #fff;"></i> &nbsp; <strong>Login</strong></a>
        <?php } ?>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?= base_url("perfil") ?>"><i class="fa fa-user" aria-hidden="true"></i> Perfil</a></li>
                <li><a class="dropdown-item" href="<?= base_url("mis-compras") ?>"><i class="fa fa-shopping-bag" aria-hidden="true"></i> Mis compras</a></li>
                <?php if (session()->get('rol')=="admin"){ ?>
                <li><a class="dropdown-item" target="blank" href="<?= base_url("/admin/ingresar/servicio") ?>"><i class="fa fa-bolt" aria-hidden="true"></i> Admin</a></li>
                <?php } ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?php echo(base_url("/logout")) ?>"><i class="fa fa-sign-out" aria-hidden="true"></i> Salir</a></li>
            </ul>
        </li>
        
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
        <ul class="navbar-nav submenu">
            <li class="nav-item">
                <a class="nav-link d-lg-none d-xl-none" href="<?= base_url("/") ?>">Inicio</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url("servicios") ?>">Servicios</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url("/") ?>">Ayuda</a>
            </li>
        </ul>
        </div>
            <div class="search d-lg-none d-xl-none">
                <form action="<?= base_url('buscar-producto') ?>" method="get" class="d-flex">
                <div class="input-group">
                    <input type="text" class="input-search p-2 ms-3" placeholder=" Buscar producto..." aria-label="Recipient's username" aria-describedby="basic-addon2" name="q">
                </div>
                </form>
            </div>
        </div>
        </div>

        <div class="search d-none d-lg-block">
        <form action="<?= base_url('buscar-producto') ?>" method="get" class="d-flex">
        <div class="input-group">
            <input type="text" class="input-search-v p-2" placeholder=" Buscar producto..." aria-label="Recipient's username" aria-describedby="basic-addon2" name="q">
            <span class="input-search bg-light p-2 d-none d-lg-block" id="basic-addon2">
                <button class="button-search" type="submit" id="button-addon2"><i class="fa-solid fa-magnifying-glass" style="color: rgb(255, 153, 0);"></i></button>
            </span>
        </div>
        </form>
        </div>

        <div class="caja-oculta d-none d-lg-block">
        <?php if (session()->get('user_id')){ ?>
        <li class="nav-item dropdown nav-menu">
            <a class="nav-link dropdown me-4 login-b text-white" data-bs-toggle="dropdown" role="button" aria-expanded="false"><i class="fa-solid fa-circle-user" style="color: #fff;"></i>&nbsp;<strong><?php echo(ucfirst(session()->get('username'))) ?></strong></a>
        <?php }else{ ?>
            <a href="" class="nav-link dropdown me-4 login-b text-white" data-bs-toggle="modal" data-bs-target="#login"><i class="fa-solid fa-circle-user" style="color: #fff;"></i> &nbsp; <strong>Login</strong></a>
        <?php } ?>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?= base_url("perfil") ?>"><i class="fa fa-user" aria-hidden="true"></i> Perfil</a></li>
                <li><a class="dropdown-item" href="<?= base_url("mis-compras") ?>"><i class="fa fa-shopping-bag" aria-hidden="true"></i> Mis compras</a></li>
                <?php if (session()->get('rol')=="admin"){ ?>
                <li><a class="dropdown-item" target="blank" href="<?= base_url("/admin/ingresar/servicio") ?>"><i class="fa fa-bolt" aria-hidden="true"></i> Admin</a></li>
                <?php } ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?php echo(base_url("/logout")) ?>"><i class="fa fa-sign-out" aria-hidden="true"></i> Salir</a></li>
            </ul>
        </li>
        </div>

        <div class="carrito me-3 position-relative"> <div id="carrito-icon">
        <?php if (session()->get('user_id')){ 
            $numarticulos = 0;
            foreach($carritos as $carrito_item){ // Cambiado a $carrito_item para evitar conflicto
                if(session()->get('username') == ($carrito_item["usuario"] ?? null)){ 
                    $numarticulos++; 
                }
            }?>
            <a class="nav-link position-relative" href="<?php echo(base_url("carrito-de-compras")) ?>">
                <i class="fa-solid fa-cart-shopping fa-beat" style="color: #ffffff;"></i>
                <span id="distintivo-carrito" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary"><?= $numarticulos ?></span>
            </a>
    </div> <div id="carrito-popover" class="card shadow-lg border-0 rounded-4 p-3"> <div class="card-body p-0"> <h6 class="card-title fw-bold text-dark border-bottom pb-2 mb-2">Mi Carrito</h6>
            <div class="table-responsive">
                <table class="table table-borderless table-sm align-middle mb-0">
                    <tbody id="carrito-body"> <?php 
                    $subtotal = 0;
                    $current_user_has_items = false; // Bandera para verificar si el usuario tiene items en el carrito
                    foreach($carritos as $carrito_item): 
                        if(session()->get('username') == ($carrito_item["usuario"] ?? null)){ 
                            $subtotal += ($carrito_item["valor"] ?? 0) * ($carrito_item["cantidad"] ?? 0); // Manejo de posibles nulls
                            $current_user_has_items = true;
                    ?>
                    <tr>
                        <td class="text-center" style="width: 70px;">
                            <a href="<?= base_url("detalle-producto/" . esc($carrito_item['slug'] ?? '')) ?>">
                                <img src="<?= base_url("public/" . esc($carrito_item["foto1"] ?? '')) ?>" width="60px" alt="<?= esc($carrito_item["producto"] ?? '') ?>" class="rounded">
                            </a>
                        </td>
                        <td>
                            <a class="text-decoration-none text-dark fw-bold small d-block" href="<?= base_url("detalle-producto/" . esc($carrito_item['slug'] ?? '')) ?>">
                                <?= esc($carrito_item["producto"] ?? 'Producto desconocido') ?>
                            </a>
                            <p class="card-text text-muted mb-0 small">
                                <span><?= esc($carrito_item["cantidad"] ?? 0) ?></span> x <span>$<?= number_format($carrito_item["valor"] ?? 0, 0, ',', '.') ?></span>
                            </p>
                        </td>
                        <td class="text-end fw-bold text-dark small">$<?= number_format(($carrito_item["valor"] ?? 0) * ($carrito_item["cantidad"] ?? 0), 0, ',', '.') ?></td>
                    </tr>
                    <?php } endforeach; 
                    
                    // Si el usuario está logueado pero no tiene ítems en el carrito
                    if (!$current_user_has_items) { ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">Tu carrito está vacío.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

            <h6 class="text-secondary text-center fw-bold mt-2">
                Subtotal: <span class="text-primary">$ <strong id="subtotal-container"><?= number_format($subtotal, 0, ',', '.') ?></strong></span>
            </h6>
            <hr class="hr-popover my-3">
            <div class="d-grid gap-2">
                <a class="btn btn-outline-primary rounded-pill py-2" href="<?php echo(base_url("/carrito-de-compras")) ?>">VER CARRITO</a>
                <a class="btn btn-primary rounded-pill py-2" href="<?php echo(base_url("/finalizar-compra")) ?>">FINALIZAR COMPRA</a>
            </div>
        </div>
    </div>
    <?php }else{ // Lógica para usuario NO logueado, copiada de tu original ?>
        <div id="carrito-icon">
            <a class="nav-link position-relative" href="<?php echo(base_url("/carrito-de-compras")) ?>">
                <i class="fa-solid fa-cart-shopping fa-beat" style="color: #ffffff;"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary">0</span>
            </a>
        </div>
        <div id="carrito-popover" class="card shadow-lg border-0 rounded-4 p-3"> <div class="card-body p-0">
                <h6 class="card-title fw-bold text-dark border-bottom pb-2 mb-2">Mi Carrito</h6>
                <table class="table table-borderless table-sm align-middle mb-0">
                    <tbody>
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">
                                Tu carrito está vacío o necesitas iniciar sesión.
                            </td>
                        </tr>
                    </tbody>
                </table>
                <h6 class="text-secondary text-center fw-bold mt-2">Subtotal: <span class="text-primary">$ <strong id="subtotal-container-no-login">0</strong></span></h6>
                <hr class="hr-popover my-3">
                <div class="d-grid gap-2">
                    <a class="btn btn-outline-primary rounded-pill py-2" href="<?php echo(base_url("/carrito-de-compras")) ?>">VER CARRITO</a>
                    <a class="btn btn-primary rounded-pill py-2" href="<?php echo(base_url("")) ?>" data-bs-toggle="modal" data-bs-target="#login">FINALIZAR COMPRA</a>
                </div>
            </div>
        </div>
    <?php } ?>
</div>
    </div>
</nav>
</div>

<nav class="navbar navbar-expand-lg menubar mt-5 pt-3">
    <div class="container-fluid">
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav submenu">
            <li class="nav-item d-none d-lg-block">
                <a class="nav-link" href="<?= base_url("/") ?>">Inicio</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url("servicios") ?>">Servicios</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url("/") ?>">Ayuda</a>
            </li>
        </ul>
        </div>
    </div>
</nav>