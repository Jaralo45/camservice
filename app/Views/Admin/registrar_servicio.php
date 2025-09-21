<?php include "Include/header.php"; ?>

<div class="container my-5"> <div class="card shadow-lg border-0 rounded-4 p-4 mb-5">
        <h5 class="fw-bold text-primary mb-3">REGISTRO DE SERVICIO/PRODUCTO</h5>
        <hr class="text-secondary my-3">

        <?php
        if (session()->has('mensaje')) {
            $mensaje = session('mensaje');
            echo <<<HTML
            <div class="alert alert-success alert-dismissible fade show mx-auto my-3" role="alert" style="max-width: 900px;">
                <strong><i class="fa-solid fa-circle-check me-2"></i> ¡Muy bien!</strong> $mensaje
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
HTML;
        }
        if (session()->has('error_message')) {
            $errorMessage = session('error_message');
            echo <<<HTML
            <div class="alert alert-danger alert-dismissible fade show mx-auto my-3" role="alert" style="max-width: 900px;">
                <strong><i class="fa-solid fa-circle-exclamation me-2"></i> ¡Error!</strong> $errorMessage
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
HTML;
        }
        ?>

        <form class="row g-4" action="<?php echo(base_url("/admin/registro-producto")) ?>" method="POST" enctype="multipart/form-data">
            <div class="col-md-6">
                <label for="categoriaProducto" class="form-label fw-bold">Categoría</label>
                <select class="form-select rounded-pill px-3 py-2" aria-label="Seleccionar Categoría" name="categoria" id="categoriaProducto">
                    <option selected>Seleccione una categoría...</option>
                    <?php foreach($categorias as $categoria): ?>
                        <option value="<?= esc($categoria["categoria"]) ?>"><?= esc($categoria["categoria"]) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="nombreProducto" class="form-label fw-bold">Nombre del Producto</label>
                <input type="text" class="form-control rounded-pill px-3 py-2" id="nombreProducto" placeholder="Escribe el nombre del producto" required name="producto">
            </div>
            <div class="col-md-6">
                <label for="marca" class="form-label fw-bold">Marca</label>
                <input type="text" class="form-control rounded-pill px-3 py-2" id="marca" placeholder="Marca del producto" name="marca">
            </div>
            <div class="col-md-6">
                <label for="valorCompra" class="form-label fw-bold">Valor Compra</label>
                <input type="text" class="form-control rounded-pill px-3 py-2" id="valorCompra" placeholder="Ej: 150000" required name="valorcompra">
            </div>
            <div class="col-md-6">
                <label for="valorVenta" class="form-label fw-bold">Valor Venta</label>
                <input type="text" class="form-control rounded-pill px-3 py-2" id="valorVenta" placeholder="Ej: 200000" required name="valorventa">
            </div>
            <div class="col-md-6">
                <label for="cantidad" class="form-label fw-bold">Cantidad</label>
                <input type="number" class="form-control rounded-pill px-3 py-2" id="cantidad" placeholder="Cantidad en stock" required name="cantidad">
            </div>
            <div class="col-md-6">
                <label for="promocion" class="form-label fw-bold">Promoción (Valor)</label>
                <input type="text" class="form-control rounded-pill px-3 py-2" id="promocion" placeholder="Valor de promoción (opcional)" name="promo">
            </div>
            <div class="col-12">
                <label for="descripcionProducto" class="form-label fw-bold">Descripción del Producto</label>
                <div class="form-floating">
                    <textarea class="form-control rounded-3 px-3 py-2" placeholder="Describe el producto aquí..." id="descripcionProducto" style="height: 200px" name="descripcion"></textarea>
                    <label for="descripcionProducto">Escribe aquí la descripción del producto...</label>
                </div>
            </div>
            <div class="col-md-4">
                <label for="foto1" class="form-label fw-bold">Foto 1</label>
                <input type="file" class="form-control rounded-pill px-3 py-2" id="foto1" name="foto1" required>
            </div>
            <div class="col-md-4">
                <label for="foto2" class="form-label fw-bold">Foto 2</label>
                <input type="file" class="form-control rounded-pill px-3 py-2" id="foto2" name="foto2">
            </div>
            <div class="col-md-4">
                <label for="foto3" class="form-label fw-bold">Foto 3</label>
                <input type="file" class="form-control rounded-pill px-3 py-2" id="foto3" name="foto3">
            </div>
            <div class="col-12 d-grid mt-4">
                <button type="submit" class="btn btn-primary btn-lg rounded-pill py-2">REGISTRAR PRODUCTO</button>
            </div>
        </form>
    </div> </div> <?php include "Include/footer.php"; ?>