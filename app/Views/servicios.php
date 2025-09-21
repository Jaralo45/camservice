<?php include "include/header.php" ?>

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-3 pt-3 pb-5 bg-white mt-5 mb-5 rounded-4 shadow-sm d-none d-lg-block">
            <h4 class="mb-4 fw-bold">Todos los productos</h4>

            <label class="text-secondary mt-3 fw-bold">Marca</label>
            <hr class="text-secondary my-2">
            <div class="text-start bg-light p-3 rounded-3 mb-4">
                <?php foreach($marcasUnicas as $marca): ?>
                    <div class="form-check mb-2">
                        <input type="checkbox" class="producto-checkbox form-check-input" id="marca-<?= esc($marca) ?>" value="<?= esc($marca) ?>"> 
                        <label for="marca-<?= esc($marca) ?>" class="form-check-label checkbox-label">
                            <span class="checkbox-label-text text-dark"><?= strtoupper(esc($marca)) ?></span>
                        </label>
                    </div>
                <?php endforeach ?>
            </div>

            <label class="text-secondary mt-3 fw-bold">Filtros</label>
            <hr class="text-secondary my-2">
            <div class="text-start bg-light p-3 rounded-3">
                <div class="form-check">
                    <input type="checkbox" class="producto-checkbox form-check-input" id="envio-gratis-desktop" value="envio"> 
                    <label for="envio-gratis-desktop" class="form-check-label checkbox-label text-dark">
                        <span class="checkbox-label-text">Envío gratis</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="col-lg-9 mb-5 text-end">

            <div class="btn-group mt-5 d-none d-lg-flex justify-content-end w-100">
                <button class="btn btn-outline-secondary btn-sm me-2 rounded-pill" type="button" data-opcion="relevante">Más relevantes</button>
                <button class="btn btn-outline-secondary btn-sm me-2 rounded-pill" type="button" data-opcion="menorPrecio">Menor precio</button>
                <button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-opcion="mayorPrecio">Mayor precio</button>
            </div>

            <div class="row d-lg-none mt-4">
                <div class="col-12 text-end">
                    <button class="btn btn-primary d-inline-flex align-items-center rounded-pill" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar2" aria-controls="offcanvasNavbar2">
                        <img src="<?= base_url("public/img/filtro.png") ?>" width="20px" class="me-2" alt="Filtrar">
                        <span>Filtrar</span>
                    </button>
                </div>

                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar2" aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header">
                        <h5 class="offcanvas-title" id="offcanvasNavbarLabel"><strong>Filtros</strong></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">

                        <div class="pt-3 text-start mb-4">
                            <label class="text-secondary fw-bold">Ordenar</label>
                            <hr class="text-secondary my-2">
                            <div class="bg-light p-3 rounded-3">
                                <div class="d-grid gap-2">
                                    <button class="btn btn-outline-secondary" type="button" data-opcion="relevante">Más relevantes</button>
                                    <button class="btn btn-outline-secondary" type="button" data-opcion="menorPrecio">Menor precio</button>
                                    <button class="btn btn-outline-secondary" type="button" data-opcion="mayorPrecio">Mayor precio</button>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 pb-5 mb-5 text-start">
                            <label class="text-secondary fw-bold">Marca</label>
                            <hr class="text-secondary my-2">
                            <div class="bg-light p-3 rounded-3">
                                <?php 
                                    $marcas = array_column($productos, 'marca');
                                    $marcasUnicas = array_unique($marcas);
                                    foreach($marcasUnicas as $marca): 
                                ?>
                                <div class="form-check mb-2">
                                    <input type="checkbox" class="producto-checkbox form-check-input" id="mobile-<?= esc($marca) ?>" value="<?= esc($marca) ?>"> 
                                    <label for="mobile-<?= esc($marca) ?>" class="form-check-label checkbox-label">
                                        <span class="checkbox-label-text text-dark"><?= strtoupper(esc($marca)) ?></span>
                                    </label>
                                </div>
                                <?php endforeach ?>
                            </div>

                            <label class="text-secondary mt-3 fw-bold">Envío</label>
                            <hr class="text-secondary my-2">
                            <div class="bg-light p-3 rounded-3">
                                <div class="form-check">
                                    <input type="checkbox" class="producto-checkbox form-check-input" id="envio-gratis-mobile" value="envio"> 
                                    <label for="envio-gratis-mobile" class="form-check-label checkbox-label text-dark">
                                        <span class="checkbox-label-text">Envío gratis</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
            <div id="productosContainer" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mt-3"> <?php foreach($productos as $producto): 
                if($producto["estado"]=="Activo"){ ?>
                <div class="col d-flex align-items-stretch"> <div class="card h-100 shadow-lg bg-body-tertiary border-0 rounded-4 overflow-hidden">
                        <a href="<?php echo(base_url("detalle-producto/{$producto['slug']}")) ?>" class="a_transicion d-block position-relative">
                            <div class="card-images-container">
                                <?php if($producto["cantidad"] > 0){ ?>
                                    <img src="<?= base_url("public/".$producto["foto1"]) ?>" class="card-img-top img-fluid" alt="<?= esc($producto['producto']) ?>">
                                <?php } else { ?>
                                    <img class="agotado card-img-top img-fluid" src="<?= base_url("public/".$producto["foto1"]) ?>" alt="<?= esc($producto['producto']) ?> - Agotado">
                                    <div class="agotado-overlay">AGOTADO</div>
                                <?php } ?>
                                <img src="<?= base_url("public/".$producto["foto2"]) ?>" class="card-img-top img-fluid" alt="<?= esc($producto['producto']) ?>">
                            </div>
                        </a>
                        
                        <?php if($producto["valorventa"] >= 150000) {?>
                            <div class="badge bg-success text-white position-absolute top-0 end-0 m-2 rounded-pill p-2 fw-normal">Envío gratis</div>
                        <?php } ?>

                        <?php $dcto = 0;
                        if ($producto["promo"] > 0){
                            $dcto = 100 - (($producto["promo"] / $producto["valorventa"]) * 100);
                        } ?>
                        <div class="card-body d-flex flex-column p-3">
                            <input type="hidden" value="<?= esc($producto["marca"]) ?>">
                            <a href="<?php echo(base_url("detalle-producto/{$producto['slug']}")) ?>" class="text-decoration-none text-dark">
                                <?php if ($producto["promo"] > 0): ?>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="card-title text-muted text-uppercase small"><?= esc($producto["categoria"]) ?></h6>
                                        <span class="badge bg-danger rounded-pill fw-bold py-1 px-2"><?= round($dcto) ?>% Dcto</span>
                                    </div>
                                <?php else: ?>
                                    <h6 class="card-title text-muted mb-1 text-uppercase small"><?= esc($producto["categoria"]) ?></h6>
                                <?php endif; ?>
                                
                                <p class="card-text fw-bold mb-2"><?= esc($producto["producto"]) ?></p>
                                
                                <p class="card-text mt-auto">
                                    <?php if ($producto["promo"] > 0): ?>
                                        <span class="precio-producto text-muted text-decoration-line-through me-2">$ <?= number_format($producto["valorventa"], 0, ',', '.') ?></span>
                                        <span class="precio-oferta fs-5 fw-bold text-danger">$ <?= number_format($producto["promo"], 0, ',', '.') ?></span>
                                    <?php else: ?>
                                        <span class="precio-producto fs-5 fw-bold text-primary">$ <?= number_format($producto["valorventa"], 0, ',', '.') ?></span>
                                    <?php endif; ?>
                                </p>
                            </a>
                        </div>
                    </div>
                </div>
                <?php } endforeach ?>
            </div>

        </div> </div> </div> <?php include "include/footer.php" ?>