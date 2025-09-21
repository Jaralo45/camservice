<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <link rel="icon" href="<?php echo(base_url("public/img/logo.jpeg")) ?>">
  <script src="https://kit.fontawesome.com/1f75b32b10.js" crossorigin="anonymous"></script>
  <title>CamService - Admin</title> 
</head>
<body>

<nav class="navbar navbar-dark bg-dark shadow-sm fixed-top">  <div class="container-fluid">
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
   <span class="navbar-toggler-icon"></span>
  </button>
    
    <a class="navbar-brand d-none d-md-block fw-bold" href="<?php echo(base_url("/admin")) ?>">ADMIN CamService</a>

    <div class="dropdown user">
    <?php if (session()->get('user_id')){ ?>
    <a href="#" class="dropdown-toggle text-decoration-none text-white px-2 py-1 rounded" data-bs-toggle="dropdown"><?php echo(session()->get('username')) ?> &nbsp;<i class="fa-solid fa-user"></i>
    </a>
    <?php }else{ ?>
    <a href="#" class="btn btn-outline-light px-2 py-1" data-bs-toggle="modal" data-bs-target="#login">
      Login &nbsp;<i class="fa-solid fa-user"></i>
    </a>
    <?php } ?>
   <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark"><li><a class="dropdown-item" href="<?php echo(base_url("/admin/perfil")) ?>"><i class="fa-solid fa-user-circle me-2"></i> Perfil</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item text-danger" href="<?php echo(base_url("/logout")) ?>"><i class="fa-solid fa-right-from-bracket me-2"></i> Salir</a></li>
   </ul>
  </div>

    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
   <div class="offcanvas-header bg-dark border-bottom">     
      <h5 class="offcanvas-title fw-bold" id="offcanvasDarkNavbarLabel">DASHBOARD CamService</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <hr class="divider-hr my-0">    <div class="offcanvas-body">     
  <ul class="navbar-nav justify-content-end flex-grow-1">      
    <li class="nav-item">
        <a class="nav-link text-white py-2" href="<?php echo(base_url("/")) ?>">
        <i class="fa-solid fa-chart-line me-2"></i> Panel de Servicios
      </a>      
    </li>
     <li class="nav-item">
      <a class="nav-link text-white py-2" href="<?php echo(base_url("/admin/ingresar/servicio")) ?>"><i class="fa-solid fa-cash-register me-2"></i> Ingresar Servicios</a>
     </li>
    </ul>
        <div class="mt-auto"></div> 
        <div class="offcanvas-footer text-muted small border-top pt-3">
            Versión 1.0.0 &copy; 2025 CamService Admin
        </div>
   </div>
  </div>
 </div>
</nav>