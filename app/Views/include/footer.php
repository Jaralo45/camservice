<div class="envio-gratis fixed-bottom bg-dark text-center p-0">
 <?php 
  $subtotal = 0;

  foreach ($carritos as $carrito):
   if (session()->get('username') == $carrito["usuario"] && $carrito["valor"] > 0) { 
    $subtotal += $carrito["valor"] * $carrito["cantidad"];
   } 
  endforeach; 

  // Mostrar el mensaje correspondiente según el subtotal
  if ($subtotal > 0 && $subtotal < 150000) {
   ?>
   <a id="textoEnvioGratuito">
    Ya tienes en tu carrito <?= number_format($subtotal) ?>. Completa $150,000 para obtener envío
    <a class="gratis">gratis!!.</a>
   </a>
   <?php
  } elseif ($subtotal >= 150000) {
   ?>
   <a id="textoEnvioGratuito">
    Ahora tienes envío
    <a class="gratis">gratis!!.</a>
   </a>
   <?php
  } else {
   ?>
   <a id="textoEnvioGratuito">
    Por compras iguales o superiores a $150,000 obten envío
    <a class="gratis">gratis!!.</a>
   </a>
   <?php
  }
 ?>
</div>

<footer class="p-5">
 <div class="row">
  <div class="col-lg-4 sm-6 redes text-start mb-4">
   <a href="https://wa.me/+573002398440?text=Hola, estoy interesado en un producto" target="_self"><i class="fa-brands fa-whatsapp" style="color: #ffffff;"></i></a>
   <a href="" target="_self"><i class="fa-brands fa-instagram" style="color: #ffffff;"></i></a>
   <a href="" target="_self"><i class="fa-solid fa-envelope" style="color: #ffffff;"></i></a>
  </div>
 </div>
 <div class="row">
  <div class="col-lg-3 sm-6">
   <h5 class="mt-3 pb-2 text-white">Quienes somos</h5>
   <li class="text-white-75 small lh-base">Somos @CamService. Una tienda virtual con experiencia en el mercado. Nos hemos diferenciado por tener siempre los mejores productos al mejor precio!
   </li>
  </div>
  <div class="col-lg-3 sm-6">
   <h5 class="mt-3 pb-2 text-white">Nuestros Servicios</h5>
    <li class="text-white-75 small mb-2">Envíos a todo colombia</li>
    <li class="text-white-75 small mb-2">Guía de pedido</li>
    <li class="text-white-75 small mb-2">Acompañamiento en el pedido</li>
  </div>
  <div class="col-lg-4 sm-6">
   <h5 class="mt-3 pb-2 text-white">Contáctenos</h5>
    <li class="text-white-75 small mb-2">Wsp: 300 2398440</li>
    <li class="text-white-75 small mb-2">Correo: servicioalcliente@camservice.com</li>
    <li class="text-white-75 small mb-2"><i class="fa-solid fa-location-dot me-1"></i> Medellín, Antioquia</li>
  </div>
  <div class="col-lg-2 sm-6">
   <h5 class="mt-3 pb-2 text-white">Información</h5>
    <li class="mb-2"><a href="#" class="text-white-75 small text-decoration-none"> Términos y condiciones</a></li>
    <li class="mb-2"><a href="<?= base_url("politica-de-privacidad") ?>" class="text-white-75 small text-decoration-none"> politica de privacidad</a></li>
    <li class="mb-2"><a href="<?= base_url("ayuda") ?>" class="text-white-75 small text-decoration-none"> Ayuda / PQR</a></li>
  </div>
 </div>
</footer>

<div class="modal fade" id="login" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">     <div class="modal-content rounded-4 shadow-lg">
     <div class="modal-header border-0 pb-0">
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
     </div>
     <div class="modal-body p-0">
                <div class="row g-0">
          <div class="col-lg-6 d-none d-lg-block">
            <img src="<?php echo(base_url("public/img/login.png")) ?>" class="img-fluid h-100" alt="Imagen de Login">
          </div>
          <div class="col-lg-6">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4 fw-bold text-dark">¡Bienvenido!</h1>
              </div>
              <form action="<?php echo(base_url("/login")) ?>" class="user" method="POST">
                <div class="mb-3">                   <input type="text" class="form-control rounded-pill px-3 py-2" id="username"
                    placeholder="Usuario" name="username" required>
                </div>
                <div class="mb-3">
                  <input type="password" class="form-control rounded-pill px-3 py-2" id="password" placeholder="Contraseña" name="clave" required>
                </div>
                <div class="d-grid gap-2 mt-4">
                  <button type="submit" class="btn btn-primary btn-lg rounded-pill">Iniciar Sesión</button>
                </div>
              </form>
              <hr class="my-4">
              <div class="text-center">
                <a class="small text-secondary text-decoration-none" href="<?php echo(base_url("/recuperar-cuenta")) ?>">¿Olvidaste tu contraseña?</a>
              </div>
              <div class="text-center mt-2">
                <a class="small text-secondary text-decoration-none" href="<?php echo(base_url("/registro")) ?>">Crea una cuenta!</a>
              </div>
            </div>
          </div>
        </div>
        </div>
      </div>
     </div>
    </div>
  </div>
</div>

</body>
</html>