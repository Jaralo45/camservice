<?php include "include/header.php" ?>

<div class="container-fluid">
    
    <div class="row mt-3">

    <?php foreach($productos as $producto): ?>
        <div class="col-1 d-none d-lg-flex flex-column align-items-center pt-3 pe-0">
            <a href="#" data-bs-target="#modalProductCarousel" data-bs-slide-to="0" class="d-block mb-3 product-thumbnail">
                <img src="<?= base_url("public/".$producto["foto1"]) ?>" class="img-fluid rounded shadow-sm" alt="Miniatura 1 de <?= esc($producto['producto']) ?>">
            </a>
            <a href="#" data-bs-target="#modalProductCarousel" data-bs-slide-to="1" class="d-block mb-3 product-thumbnail">
                <img src="<?= base_url("public/".$producto["foto2"]) ?>" class="img-fluid rounded shadow-sm" alt="Miniatura 2 de <?= esc($producto['producto']) ?>">
            </a>
            <a href="#" data-bs-target="#modalProductCarousel" data-bs-slide-to="2" class="d-block product-thumbnail">
                <img src="<?= base_url("public/".$producto["foto3"]) ?>" class="img-fluid rounded shadow-sm" alt="Miniatura 3 de <?= esc($producto['producto']) ?>">
            </a>
        </div>

        <div class="col-lg-4 col-12 p-3">
            <div id="productMainCarousel" class="carousel slide rounded-3 overflow-hidden" data-bs-interval="false">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalProductCarousel" data-bs-slide-to="0" class="d-block">
                           <img src="<?= base_url("public/".$producto["foto1"]) ?>" class="d-block w-100 img-fluid" alt="Imagen principal del producto 1">
                        </a>
                    </div>
                    <div class="carousel-item">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalProductCarousel" data-bs-slide-to="1" class="d-block">
                           <img src="<?= base_url("public/".$producto["foto2"]) ?>" class="d-block w-100 img-fluid" alt="Imagen principal del producto 2">
                        </a>
                    </div>
                    <div class="carousel-item">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalProductCarousel" data-bs-slide-to="2" class="d-block">
                           <img src="<?= base_url("public/".$producto["foto3"]) ?>" class="d-block w-100 img-fluid" alt="Imagen principal del producto 3">
                        </a>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#productMainCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#productMainCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
            <div class="carousel-indicators-thumbnails d-lg-none mt-2 d-flex justify-content-center">
                <button type="button" data-bs-target="#productMainCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1">
                    <img src="<?= base_url("public/".$producto["foto1"]) ?>" class="img-fluid rounded" alt="Miniatura 1">
                </button>
                <button type="button" data-bs-target="#productMainCarousel" data-bs-slide-to="1" aria-label="Slide 2">
                    <img src="<?= base_url("public/".$producto["foto2"]) ?>" class="img-fluid rounded" alt="Miniatura 2">
                </button>
                <button type="button" data-bs-target="#productMainCarousel" data-bs-slide-to="2" aria-label="Slide 3">
                    <img src="<?= base_url("public/".$producto["foto3"]) ?>" class="img-fluid rounded" alt="Miniatura 3">
                </button>
            </div>
        </div>

        <div class="col-lg-6 col-12 ps-lg-5 p-3">
            <nav aria-label="breadcrumb" class="mt-4">
                <ol class="breadcrumb details-breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo(base_url("/")) ?>" class="text-decoration-none">INICIO</a></li>
                    <li class="breadcrumb-item active" aria-current="page">PRODUCTOS</li>
                    <li class="breadcrumb-item text-muted" aria-current="page"><?= esc(strtoupper($producto["categoria"])) ?></li>
                </ol>
            </nav>
            <h1 class="display-6 fw-bold text-dark mb-3"><?= esc($producto["producto"]) ?></h1>
            <hr class="hr-details my-3">
            
            <div class="mb-4">
                <?php if ($producto["promo"] > 0): ?>
                    <p class="h6 text-muted text-decoration-line-through mb-1">Antes $ <?= number_format( $producto["valorventa"], 0, ',', '.') ?></p>
                    <p class="display-5 fw-bold text-danger mb-0">$ <?= number_format( $producto["promo"], 0, ',', '.') ?></p>
                <?php else: ?>
                    <p class="display-5 fw-bold text-primary mb-0">$ <?= number_format( $producto["valorventa"], 0, ',', '.') ?></p>
                <?php endif; ?>
            </div>

            <div class="row g-3">
                <div class="col-auto">
                    <?php if (session()->get('user_id')){?>
                    <form action="<?php echo base_url("/add-carrito") ?>" method="POST" id="carritoForm">
                        <div class="input-group input-group-lg increment border rounded-pill overflow-hidden shadow-sm">
                            <a class="input-group-text text-primary px-3" type="button" id='bajar' onclick="bajar()">-</a> <input type="text" class="form-control text-center input-incre border-0" aria-label="Cantidad" id="cantidades" value="1" name="cantidad"> <a class="input-group-text text-primary px-3" type="button" id='subir' onclick="subir()">+</a> </div>
                    </div>
                </div>

                <div class="col-12 mt-3 mb-3">
                    <p class="mb-1 text-success fw-bold"><i class="fas fa-shield-alt fa-lg me-2"></i> 100% Producto recomendado</p>
                    <?php if ($producto["cantidad"] > 0) { ?>
                        <p class="fw-semibold text-success mb-2">Stock disponible: <span class="text-dark"><?= $producto["cantidad"] ?></span> unidades</p>
                        <?php if ($producto["cantidad"] >= 1 && $producto["cantidad"] <= 3) { ?>
                            <p class="text-danger small fw-bold">¡Últimas unidades disponibles!</p>
                        <?php } ?>
                    <?php } else { ?>
                        <p class="fw-semibold text-danger mb-2">PRODUCTO AGOTADO</p>
                    <?php } ?>
                </div>

                <?php
                    // Verificar si hay un mensaje en la sesión
                    if (session()->has('mensaje')) {
                        $mensaje = session('mensaje');
                        echo <<<HTML
                        <div class="alert alert-success alert-dismissible fade show mx-auto mt-3" role="alert" style="max-width: 900px;">
                            <strong><i class="fa-solid fa-circle-check"></i></strong> $mensaje
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        HTML;
                    }
                ?>

                <input type="hidden" name="producto" value="<?= esc($producto["producto"]) ?>">
                <input type="hidden" name="marca" value="<?= esc($producto["marca"]) ?>">
                <input type="hidden" name="categoria" value="<?= esc($producto["categoria"]) ?>">
                <input type="hidden" name="valor" value="<?= esc($producto["valorventa"]) ?>">
                <input type="hidden" name="promo" value="<?= esc($producto["promo"]) ?>">
                <input type="hidden" name="foto1" value="<?= esc($producto["foto1"]) ?>">
                <input type="hidden" name="id" value="<?= esc($producto["id"]) ?>">
                <input type="hidden" name="usuario" value="<?php echo esc(session()->get('username')) ?>">
                
                <div class="col-12 d-grid gap-2 d-md-block">
                    <?php if ($producto["cantidad"] == 0) { ?>
                        <a class="button-cart p-2 btn btn-lg btn-secondary text-white rounded-pill px-5" href="#" disabled>AGOTADO</a>
                    <?php } else { ?>
                        <button class="button-cart btn btn-lg rounded-pill px-5 me-md-2 mb-2 mb-md-0" type="button" onclick="validarCantidad()">AÑADIR AL CARRITO</button>
                    <?php } ?>
                </div>
            </form>

            <script>
            // Script de validación de cantidad original
            function validarCantidad() {
                var cantidadSeleccionada = parseInt(document.getElementById('cantidades').value);
                var cantidadDisponible = <?= $producto["cantidad"] ?>;

                if (cantidadSeleccionada > cantidadDisponible) {
                    alert("La cantidad seleccionada supera la cantidad disponible.");
                } else {
                    document.getElementById('carritoForm').submit(); 
                }
            }
            </script>

            <?php }else{ ?>
                <div class="col-auto">
                    <div class="input-group input-group-lg increment border rounded-pill overflow-hidden shadow-sm">
                        <a class="input-group-text text-primary px-3" type="button" id='bajar' onclick="bajar()">-</a> <input type="text" class="form-control text-center input-incre border-0" aria-label="Cantidad" id="cantidades" value="1" name="cantidad"> <a class="input-group-text text-primary px-3" type="button" id='subir' onclick="subir()">+</a> </div>
                </div>
                <div class="col-12">
                    <p class="mb-1 text-success fw-bold"><i class="fas fa-shield-alt fa-lg me-2"></i> 100% Producto recomendado</p>
                    <?php if($producto["cantidad"]>=1 && $producto["cantidad"]<=5){ ?>
                        <p class="text-danger small fw-bold">¡Últimas unidades disponibles!</p>
                    <?php } if($producto["cantidad"]==0){ ?>
                        <p class="fw-semibold text-danger mb-2">PRODUCTO AGOTADO</p>
                    <?php } if($producto["cantidad"]>5){ ?>
                        <p class="text-muted small">Cantidad: <?= $producto["cantidad"]?></p>
                    <?php } ?>
                </div>
                <div class="col-12 d-grid gap-2 d-md-block">
                    <button class="button-cart btn btn-lg rounded-pill px-5 me-md-2 mb-2 mb-md-0" type="button" data-bs-toggle="modal" data-bs-target="#login">AÑADIR AL CARRITO</button>
                </div>
            <?php } ?>
            </div> <hr class="hr-details-share my-4">
            <p class="text-share fw-bold mb-3">Compartir en </p>
            <ul class="list-unstyled d-flex gap-3 compartir">
                <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?= current_url() ?>" target="_blank" class="text-decoration-none"><i class="fab fa-facebook-square fa-2x" style="color: #3b5998;" title="Facebook"></i></a></li>
                <li><a href="https://www.instagram.com/" target="_blank" class="text-decoration-none"><i class="fab fa-instagram-square fa-2x" style="color: #e4405f;" title="Instagram"></i></a></li>
                <li><a href="https://twitter.com/intent/tweet?url=<?= current_url() ?>&text=<?= urlencode($producto["producto"]) ?>" target="_blank" class="text-decoration-none"><i class="fab fa-x-twitter fa-2x" style="color: #000000;" title="X (Twitter)"></i></a></li>
                <li><a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= current_url() ?>&title=<?= urlencode($producto["producto"]) ?>" target="_blank" class="text-decoration-none"><i class="fab fa-linkedin fa-2x" style="color: #0077b5;" title="Linkedin"></i></a></li>
                <li><a href="https://api.whatsapp.com/send?text=Mira este producto: <?= urlencode($producto["producto"]) ?>%20<?= current_url() ?>" target="_blank" class="text-decoration-none"><i class="fab fa-whatsapp-square fa-2x" style="color: #25d366;" title="Whatsapp"></i></a></li>
            </ul>
        </div>
    <?php endforeach ?>
    </div></div><div class="container mt-5">
    <hr class="hr-details-desc mt-5">
    <div class="row mt-3 descrip-valora">
        <ul class="nav nav-pills mb-4 justify-content-center" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-description" type="button" role="tab" aria-controls="pills-description" aria-selected="true">DESCRIPCIÓN</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-valoration" type="button" role="tab" aria-controls="pills-valoration" aria-selected="false">VALORACIONES</button>
            </li>
        </ul>
    </div>

    <?php foreach($productos as $producto): ?>
    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active p-4 border rounded-3 shadow-sm mb-5" id="pills-description" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <tbody>
                        <tr>
                            <th scope="row" class="text-nowrap fw-bold" style="width: 150px;">Marca</th>
                            <td><?= esc($producto["marca"]) ?></td>
                        </tr>
                        <tr>
                            <th scope="row" class="text-nowrap fw-bold">Descripción</th>
                            <td>
                                <p class="mb-0 text-break"><?= nl2br(esc($producto["descripcion"])) ?></p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach  ?>

    <div class="tab-pane fade p-4 border rounded-3 shadow-sm mb-5" id="pills-valoration" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
        <h5 class="valoracion-h5 mb-4 border-bottom pb-2">Resumen de Valoraciones</h5>
        <div class="row mb-5 mt-3 g-4">
            <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                <?php
                $sumatoria = 0;
                foreach ($valoraciones as $valoracion) {
                    $sumatoria += $valoracion['valoracion'];
                }

                $total_valoraciones = count($valoraciones);
                $calificacion = ($total_valoraciones > 0) ? ($sumatoria / $total_valoraciones) : 0;

                if ($total_valoraciones > 0) {
                    $calificacion_redondeada = round($calificacion * 2) / 2;

                    echo '<p class="display-4 fw-bold text-dark mb-1"><strong>' . number_format($calificacion, 1) . '</strong></p>';
                    echo '<div class="d-flex align-items-center justify-content-center mb-2">';
                    for ($i = 1; $i <= 5; $i++) {
                        if ($i <= $calificacion_redondeada) {
                            echo '<i class="fas fa-star text-warning h4 mx-1"></i>';
                        } elseif ($i - 0.5 == $calificacion_redondeada) {
                            echo '<i class="fas fa-star-half-alt text-warning h4 mx-1"></i>';
                        } else {
                            echo '<i class="far fa-star text-muted h4 mx-1"></i>';
                        }
                    }
                    echo '</div>';
                    echo '<p class="text-secondary small">' . number_format($total_valoraciones) . ' calificaciones</p>';
                } else {
                    echo '<p class="display-4 fw-bold text-dark mb-1"><strong>0.0</strong></p>';
                    echo '<div class="d-flex align-items-center justify-content-center mb-2">';
                    for ($i = 1; $i <= 5; $i++) {
                        echo '<i class="far fa-star text-muted h4 mx-1"></i>';
                    }
                    echo '</div>';
                    echo '<p class="text-secondary small">0 calificaciones</p>';
                }
                ?>
            </div>

            <div class="col-lg-4 col-md-5 col-sm-6 px-0">
                <ul class="list-unstyled">
                    <?php
                    $puntuaciones = array(5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0);
                    foreach ($valoraciones as $valoracion) {
                        $puntuacion = $valoracion['valoracion'];
                        $puntuaciones[$puntuacion]++;
                    }
                    $total_valoraciones = array_sum($puntuaciones);

                    for ($i = 5; $i >= 1; $i--) {
                        $ancho_barra = ($total_valoraciones > 0) ? ($puntuaciones[$i] / $total_valoraciones) * 100 : 0;
                        ?>
                        <li class="mb-2">
                            <div class="d-flex align-items-center">
                                <div class="me-2 text-nowrap">
                                    <?php for ($j = 1; $j <= 5; $j++): ?>
                                        <i class="fas fa-star <?= ($j <= $i) ? 'text-warning' : 'text-muted'; ?> small"></i>
                                    <?php endfor; ?>
                                </div>
                                
                                <div class="progress flex-grow-1 mx-2" style="height: 8px; border-radius: 5px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= $ancho_barra ?>%;" aria-valuenow="<?= $ancho_barra ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>

                                <div class="ms-2 text-muted small" style="width: 30px; text-align: end;">
                                    <?= $puntuaciones[$i] ?>
                                </div>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-lg-5 col-md-3 col-sm-12"></div>
        </div>

        <h5 class="valoracion-h5 mb-4 border-bottom pb-2">Comentarios de Clientes</h5>
        <div class="row mt-3 px-3" id="valoracionesContainer">
            <?php
            usort($valoraciones, function ($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });

            if ($total_valoraciones > 0) :
                ?>
                <div class="col-12">
                    <?php $count = 0; ?>
                    <?php foreach ($valoraciones as $valoracion) : ?>
                        <?php $count++; ?>
                        <div class="row g-2 py-3 border-bottom valoracion-item <?= $count > 3 ? 'd-none' : ''; ?>">
                            <div class="col-12 col-md-6">
                                <p class="text-muted mb-1 small fw-bold"><?= esc($valoracion['nombre']) ?></p>
                                <p class="text-muted small">
                                    <?php
                                    $fecha_colombia = new DateTime($valoracion['created_at'], new DateTimeZone('America/Bogota'));
                                    echo $fecha_colombia->format('d M Y');
                                    ?>
                                </p>
                            </div>
                            <div class="col-12 col-md-6 text-md-end">
                                <?php
                                $calificacion_redondeada = round($valoracion["valoracion"]);
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $calificacion_redondeada) {
                                        echo '<i class="fas fa-star text-warning small mx-0_5"></i>';
                                    } else {
                                        echo '<i class="far fa-star text-muted small mx-0_5"></i>';
                                    }
                                }
                                ?>
                            </div>
                            <div class="col-12 mt-2">
                                <p class="text-secondary"><?= esc($valoracion['comentario']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if ($total_valoraciones > 3) : ?>
                    <div class="col-12 text-center mt-4">
                        <button class="btn btn-outline-primary rounded-pill px-4" id="verMasBtn">Ver Más Comentarios</button>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <p class="col-12 text-muted text-center py-3">No hay valoraciones aún. ¡Sé el primero en comentar!</p>
            <?php endif; ?>
        </div>

        <div class="row mb-5 mt-5 justify-content-center">
            <form action="<?= base_url('guardar-valoracion') ?>" method="POST" class="form-valoracion p-5 border rounded-3 shadow-sm col-lg-8 col-md-10 col-12">
                <?php foreach($productos as $producto): ?>
                    <h5 class="mb-4 pb-2 border-bottom">Valorar **<?= esc($producto["producto"]) ?>**</h5>
                    <input type="hidden" name="producto_id" value="<?= esc($producto["id"]) ?>">
                    <input type="hidden" name="slug" value="<?= esc($producto["slug"]) ?>">
                    <input type="hidden" name="usuario" value="<?php echo esc(session()->get('username')) ?>">
                <?php endforeach ?>

                <h6 class="fw-bold mb-3">Tu puntuación*</h6>
                <div class="rating-stars mb-4">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <input type="radio" id="valoracion<?= $i ?>" name="valoracion" value="<?= $i ?>" class="d-none" onchange="highlightStars(<?= $i ?>)">
                        <label for="valoracion<?= $i ?>" class="icon is-small icon-star-rating h3 cursor-pointer text-muted">&#9733;</label> <?php endfor; ?>
                </div>

                <div class="mb-3">
                    <label for="comentario" class="form-label fw-bold">Comentario*</label>
                    <textarea name="comentario" id="comentario" class="form-control" rows="5" required placeholder="Escribe tu comentario aquí..."></textarea>
                </div>

                <div class="row g-3">
                    <div class="col-lg-6">
                        <label for="nombre" class="form-label fw-bold">Nombre*</label>
                        <input type="text" id="nombre" class="form-control" name="nombre" required placeholder="Tu nombre">
                    </div>
                    <div class="col-lg-6">
                        <label for="correo" class="form-label fw-bold">Correo Electrónico*</label>
                        <input type="email" id="correo" class="form-control" name="correo" required placeholder="tu@ejemplo.com">
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <?php if (session()->get('user_id')): ?>
                        <button type="submit" class="btn button-cart btn-lg rounded-pill">Enviar Valoración</button>
                    <?php else: ?>
                        <button class="btn button-cart btn-lg rounded-pill" type="button" data-bs-toggle="modal" data-bs-target="#login">Iniciar Sesión para Valorar</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="row divider-text mb-4">
        <h5 class="linea text-secondary"><span>PRODUCTOS SIMILARES</span></h5>
    </div>

    <?php if (!empty($productos_similares_para_carrusel)) : ?>
        <div id="similarProductsCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php foreach ($productos_similares_para_carrusel as $index_slide => $productos_grupo) : ?>
                    <div class="carousel-item <?= $index_slide === 0 ? 'active' : '' ?>">
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-center">
                            <?php foreach ($productos_grupo as $prod_similar) : ?>
                                <div class="col d-flex align-items-stretch">
                                    <?php if ($prod_similar !== null) : ?>
                                        <div class="card h-100 shadow-lg bg-body-tertiary border-0 rounded-4 overflow-hidden">
                                            <a href="<?php echo(base_url("detalle-producto/{$prod_similar['slug']}")) ?>" class="a_transicion d-block position-relative">
                                                <div class="card-images-container">
                                                    <?php if($prod_similar["cantidad"] > 0){ ?>
                                                        <img src="<?= base_url("public/".$prod_similar["foto1"]) ?>" class="card-img-top img-fluid" alt="<?= esc($prod_similar['producto']) ?>">
                                                    <?php } else { ?>
                                                        <img class="agotado card-img-top img-fluid" src="<?= base_url("public/".$prod_similar["foto1"]) ?>" alt="<?= esc($prod_similar['producto']) ?> - Agotado">
                                                        <div class="agotado-overlay">AGOTADO</div>
                                                    <?php } ?>
                                                    <img src="<?= base_url("public/".$prod_similar["foto2"]) ?>" class="card-img-top img-fluid" alt="<?= esc($prod_similar['producto']) ?>">
                                                </div>
                                            </a>
                                            
                                            <?php if($prod_similar["valorventa"] >= 150000) {?>
                                                <div class="badge bg-success text-white position-absolute top-0 end-0 m-2 rounded-pill p-2 fw-normal">Envío gratis</div>
                                            <?php } ?>

                                            <?php $dcto_similar = 0;
                                            if ($prod_similar["promo"] > 0){
                                                $dcto_similar = 100 - (($prod_similar["promo"] / $prod_similar["valorventa"]) * 100);
                                            } ?>
                                            <div class="card-body d-flex flex-column p-3">
                                                <a href="<?php echo(base_url("detalle-producto/{$prod_similar['slug']}")) ?>" class="text-decoration-none text-dark">
                                                    <?php if ($prod_similar["promo"] > 0): ?>
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <h6 class="card-title text-muted text-uppercase small"><?= esc($prod_similar["categoria"]) ?></h6>
                                                            <span class="badge bg-danger rounded-pill fw-bold py-1 px-2"><?= round($dcto_similar) ?>% Dcto</span>
                                                        </div>
                                                    <?php else: ?>
                                                        <h6 class="card-title text-muted mb-1 text-uppercase small"><?= esc($prod_similar["categoria"]) ?></h6>
                                                    <?php endif; ?>
                                                    
                                                    <p class="card-text fw-bold mb-2"><?= esc($prod_similar["producto"]) ?></p>
                                                    
                                                    <p class="card-text mt-auto">
                                                        <?php if ($prod_similar["promo"] > 0): ?>
                                                            <span class="precio-producto text-muted text-decoration-line-through me-2">$ <?= number_format($prod_similar["valorventa"], 0, ',', '.') ?></span>
                                                            <span class="precio-oferta fs-5 fw-bold text-danger">$ <?= number_format($prod_similar["promo"], 0, ',', '.') ?></span>
                                                        <?php else: ?>
                                                            <span class="precio-producto fs-5 fw-bold text-primary">$ <?= number_format($prod_similar["valorventa"], 0, ',', '.') ?></span>
                                                        <?php endif; ?>
                                                    </p>
                                                </a>
                                            </div>
                                        </div>
                                    <?php else : ?>
                                        <div class="card h-100 shadow-sm bg-light border-0 rounded-4 d-flex align-items-center justify-content-center p-4">
                                            <div class="text-center">
                                                <img src="<?= base_url("public/img/placeholder.png") ?>" class="img-fluid mb-3 opacity-50" alt="Espacio de producto">
                                                <p class="text-muted small">Más productos por descubrir</p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#similarProductsCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#similarProductsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    <?php else : ?>
        <div class="row text-center py-5">
            <div class="col-12">
                <p class="lead text-muted">No encontramos otros productos similares en este momento.</p>
            </div>
        </div>
    <?php endif; ?>
</div>
<div class="modal fade" id="modalProductCarousel" tabindex="-1" aria-labelledby="modalProductCarouselLabel" aria-hidden="true">
    <button type="button" class="btn-close-modal-custom" data-bs-dismiss="modal" aria-label="Close"></button>
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0">
                <div id="productGalleryCarouselInner" class="carousel slide" data-bs-interval="false">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="<?= base_url("public/".$producto["foto1"]) ?>" class="d-block w-100 img-fluid rounded" alt="Producto 1">
                        </div>
                        <div class="carousel-item">
                            <img src="<?= base_url("public/".$producto["foto2"]) ?>" class="d-block w-100 img-fluid rounded" alt="Producto 2">
                        </div>
                        <div class="carousel-item">
                            <img src="<?= base_url("public/".$producto["foto3"]) ?>" class="d-block w-100 img-fluid rounded" alt="Producto 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#productGalleryCarouselInner" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#productGalleryCarouselInner" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Siguiente</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
<?php include "include/footer.php"; ?>

<script>
    // Script para destacar estrellas en el formulario de valoración
    function highlightStars(rating) {
        const stars = document.querySelectorAll('.rating-stars .icon-star-rating');
        stars.forEach((star, index) => {
            if (index < rating) {
                star.classList.add('highlighted');
            } else {
                star.classList.remove('highlighted');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const initialRating = document.querySelector('input[name="valoracion"]:checked');
        if (initialRating) {
            highlightStars(parseInt(initialRating.value));
        }
    });
    document.querySelectorAll('.product-thumbnail').forEach(thumbnail => {
        thumbnail.addEventListener('click', function(e) {
            e.preventDefault();
            const slideTo = this.getAttribute('data-bs-slide-to');
            const modalCarouselElement = document.getElementById('productGalleryCarouselInner'); 
            const carousel = bootstrap.Carousel.getInstance(modalCarouselElement) || new bootstrap.Carousel(modalCarouselElement);
            carousel.to(parseInt(slideTo));
            const imageGalleryModal = new bootstrap.Modal(document.getElementById('modalProductCarousel')); 
            imageGalleryModal.show();
        });
    });
    document.querySelectorAll('.carousel-indicators-thumbnails button').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const slideTo = this.getAttribute('data-bs-slide-to');
            const modalCarouselElement = document.getElementById('productGalleryCarouselInner'); 
            const carousel = bootstrap.Carousel.getInstance(modalCarouselElement) || new bootstrap.Carousel(modalCarouselElement);
            carousel.to(parseInt(slideTo));
            const imageGalleryModal = new bootstrap.Modal(document.getElementById('modalProductCarousel'));
            imageGalleryModal.show();
        });
    });
</script>