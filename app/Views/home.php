<?php include "include/header.php" ?>

<div class="container-fluid p-0">
    
<?php
if (session()->has('mensaje')) {
    $mensaje = session('mensaje');
    echo <<<HTML
    <div class="alert alert-success alert-dismissible fade show mt-5 pt-3" role="alert">
        <strong>&#10003;</strong> $mensaje
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
HTML;
}
?>

<div class="row">
    <img class="d-block img-fluid w-100" src="<?php echo(base_url("public/img/carrusel.png"))?>" alt="Banner promocional de tu tienda de tecnología">
</div>

<div class="row divider-text mt-5">
<h5 class="linea text-secondary"><span>NUESTROS PRODUCTOS</span></h5>
</div>

<div class="container mt-4 justify-content-center">
    <div class="row">
        <div id="productosCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                $productos_activos = array_filter($productos, function($producto) {
                    return $producto["estado"] == "Activo";
                });

                $productos_chunked = array_chunk($productos_activos, 4);

                foreach ($productos_chunked as $index => $productos_grupo) :
                    while (count($productos_grupo) < 4) {
                        $productos_grupo[] = null; 
                    }
                ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <div class="row g-4"> <?php foreach ($productos_grupo as $producto) : ?>
                                <?php if ($producto !== null) : ?>
                                    <div class="col-md-3 col-sm-6 col-12">
                                        <div class="card h-100 shadow-lg bg-body-tertiary border-0 rounded-4 overflow-hidden">
                                            <a href="<?php echo(base_url("detalle-producto/{$producto['slug']}")) ?>" class="a_transicion d-block position-relative">
                                                <?php if ($producto["cantidad"] > 0) { ?>
                                                    <img src="<?= base_url("public/" . $producto["foto1"]) ?>" class="card-img-top img-fluid" alt="<?= esc($producto['producto']) ?>">
                                                <?php } else { ?>
                                                    <img class="agotado card-img-top img-fluid" src="<?= base_url("public/" . $producto["foto1"]) ?>" alt="<?= esc($producto['producto']) ?> - Agotado">
                                                    <div class="agotado-overlay">AGOTADO</div> <?php } ?>
                                                <img src="<?= base_url("public/" . $producto["foto2"]) ?>" class="card-img-top img-fluid" alt="<?= esc($producto['producto']) ?>">
                                            </a>
                                            <div class="card-body d-flex flex-column p-3">
                                                <a href="<?php echo(base_url("detalle-producto/{$producto['slug']}")) ?>" class="text-decoration-none text-dark">
                                                    <h6 class="card-title"><?= esc($producto["categoria"]) ?></h6>
                                                    <p class="card-text"><?= esc($producto["producto"]) ?></p>
                                                    <h5 class="card-text mt-auto"><span class="precio-producto">$ <?= number_format($producto["valorventa"]) ?></span></h5>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php else : ?>
                                    <div class="col-md-3 col-sm-6 col-12">
                                        <div class="card h-100 mt-3 shadow-sm bg-light border-0 rounded-4 d-flex align-items-center justify-content-center p-4">
                                            <div class="text-center">
                                                <img src="<?= base_url("public/img/placeholder.png") ?>" class="img-fluid mb-3 opacity-50" alt="Espacio de producto próximamente">
                                                <p class="text-muted small">¡Más productos en camino!</p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#productosCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#productosCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    </div>
</div>

<div class="row divider-text mt-5">
    <h5 class="linea text-secondary"><span>LO QUE DICEN NUESTROS CLIENTES</span></h5>
</div>
<div class="container mt-4 mb-5">
    <?php if (!empty($valoraciones)) : ?>
        <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                $valoraciones_chunked = array_chunk($valoraciones, 3);
                foreach ($valoraciones_chunked as $index_slide => $valoraciones_grupo) :
                    while (count($valoraciones_grupo) < 3) {
                        $valoraciones_grupo[] = null;
                    }
                ?>
                    <div class="carousel-item <?= $index_slide === 0 ? 'active' : '' ?>">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 justify-content-center">
                            <?php foreach ($valoraciones_grupo as $valoracion) : ?>
                                <div class="col d-flex align-items-stretch">
                                    <?php if ($valoracion !== null) : ?>
                                        <div class="card testimonial-card w-100 shadow-sm border-0 rounded-3 p-4">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center mb-3">
                                                    <div class="testimonial-stars me-2">
                                                        <?php for ($i = 0; $i < $valoracion['valoracion']; $i++): ?>
                                                            <i class="fas fa-star text-warning"></i>
                                                        <?php endfor; ?>
                                                        <?php for ($i = $valoracion['valoracion']; $i < 5; $i++): ?>
                                                            <i class="far fa-star text-muted"></i>
                                                        <?php endfor; ?>
                                                    </div>
                                                    <h6 class="mb-0 text-muted small ms-auto"><?= date('d/m/Y', strtotime($valoracion['created_at'])) ?></h6>
                                                </div>
                                                <p class="card-text text-dark testimonial-text mb-3">"<?= esc($valoracion['comentario']) ?>"</p>
                                                <p class="mb-0 fw-bold text-primary testimonial-author"><?= esc($valoracion['nombre']) ?></p>
                                                <p class="mb-0 text-muted small">Cliente verificado</p>
                                            </div>
                                        </div>
                                    <?php else : ?>
                                        <div class="col-12 d-flex align-items-stretch">
                                            <div class="card bg-light border-0 rounded-3 p-4 w-100">
                                                </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    <?php else : ?>
        <div class="col-12 text-center py-5">
            <p class="lead text-muted">¡Sé el primero en dejar un comentario y ayúdanos a crecer!</p>
        </div>
    <?php endif; ?>
</div>

</div>

<?php include "include/footer.php" ?>