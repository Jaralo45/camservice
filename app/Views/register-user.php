<?php include "include/header.php" ?>

<?php if (session()->get('user_id')){ ?>

<div class="container">

<div class="row text-center justify-content-center mt-5 p-5">

<div class="card text-bg-warning mb-3" style="max-width: 18rem;">
  <div class="card-header">TECIMPO</div>
  <div class="card-body">
    <h5 class="card-title">Hola, <?php echo(session()->get('username')) ?></h5>
    <p class="card-text">Ya te encuentras registrado, aprovecha tu suscripción y compra los mejores productos del mercado al mejor precio!.</p>
  </div>
</div>

</div>

</div>


<?php }else{?>

<div class="container">


<div class="row p-5 mt-5 mb-5 bg-body-tertiary shadow-lg">
  <img src="<?php echo(base_url("public/img/login.png")) ?>" class="col-lg-6 d-none d-lg-block">
  <div class="col-lg-6">
      <div class="p-5">
          <div class="text-center">
              <h1 class="h4 text-gray-900 mb-4">¡CREA TU CUENTA!</h1>
          </div>
          <?php
          // Verificar si hay un mensaje en la sesión
          if (session()->has('mensaje')) {
              // Mostrar el mensaje en una alerta Bootstrap
              $mensaje = session('mensaje');
              echo <<<HTML
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <strong>¡Bienvenido!</strong> $mensaje
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
          HTML;
          }
          ?>
          <form class="row g-3" action="<?php echo(base_url("/registro")) ?>" method="POST">
            <div class="col-md-6">
              <input type="text" class="form-control" id="inputEmail4" placeholder="Nombre" required name="nombre">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="inputPassword4" placeholder="Apellido" required name="apellido">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="inputEmail4" placeholder="Username" required name="username">
            </div>
            <div class="col-md-6">
              <input type="password" class="form-control" id="inputPassword4" placeholder="Contraseña" required name="clave" minlength="8">
            </div>
            <div class="col-md-6">
              <input type="email" class="form-control" id="inputEmail4" placeholder="Correo" required name="correo">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" id="inputPassword4" placeholder="Telefono (Opcional)" name="telefono">
            </div>
            <div class="d-grid gap-2 mt-3">
              <button type="submit" class="button-cart"> Registrarme</button>
            </div>
          </form>
          <hr>
          <div class="text-center">
              <a class="small text-secondary" href="" data-bs-toggle="modal" data-bs-target="#login">Ya esta registrado, !Inicia sesión¡</a>
          </div>
      </div>
  </div>
</div>

</div>


<?php 
}

include "include/footer.php"; ?>