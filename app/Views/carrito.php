<?php include "include/header.php" ?>

<div class="container my-5">
    <div class="row mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center breadcrumb-steps">
                <li class="breadcrumb-item breadcrumb-active" aria-current="page">
                    <a class="text-decoration-none text-dark h3" href="#">CARRITO</a>
                </li>
                <li class="breadcrumb-item breadcrumb-inactive">
                    <a class="text-decoration-none text-secondary h3" href="#">DETALLES DEL PAGO</a>
                </li>
                <li class="breadcrumb-item breadcrumb-inactive">
                    <a class="text-decoration-none text-secondary h3" href="#">PEDIDO COMPLETADO</a>
                </li>
            </ol>
        </nav>
    </div>

    <div class="row mb-5 g-4">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden p-3">
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead class="text-muted text-uppercase small border-bottom border-secondary-subtle">
                            <tr>
                                <th scope="col" class="py-3"></th>
                                <th scope="col" class="py-3">Producto</th>
                                <th scope="col" class="py-3"></th>
                                <th scope="col" class="text-end py-3">Precio</th>
                                <th scope="col" class="text-center py-3">Cantidad</th>
                                <th scope="col" class="text-end py-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider text-secondary">
                            <?php
                            $index = 0; 
                            $subtotal = 0;
                            $total = 0;
                            $promo = 0; 
                            $promo1 = 0;
                            foreach ($carritos as $producto):
                                if(session()->get('username') == $producto["usuario"]){
                                    $subtotal += $producto["valor"] * $producto["cantidad"];
                                    $index++;
                                    $promo1 = ($producto["promo"] > 0) ? ($producto["valor"] - $producto["promo"]) * $producto["cantidad"] : 0;
                                    $promo += $promo1; 
                                ?>
                                <tr>
                                    <td class="text-center pt-3">
                                        <a href="<?php echo(base_url("eliminar-del-carrito/".$producto['id'])) ?>" title="Eliminar" class="text-danger fs-5">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?php echo(base_url("detalle-producto/{$producto['slug']}")) ?>">
                                            <img src="<?= base_url("public/".$producto["foto1"]) ?>" alt="<?= esc($producto["producto"]) ?>" width="80px" class="rounded">
                                        </a>
                                    </td>
                                    <td>
                                        <a class="text-decoration-none text-dark fw-bold" href="<?php echo(base_url("detalle-producto/{$producto['slug']}")) ?>">
                                            <?= esc($producto["producto"]) ?>
                                        </a>
                                        <?php if ($producto["promo"] > 0): ?>
                                            <p class="text-muted small mb-0">Antes: $<?= number_format($producto["valor"]) ?></p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end fw-bold">
                                        <?php if ($producto["promo"] > 0): ?>
                                            <span class="text-muted text-decoration-line-through small me-2">$ <?= number_format($producto["valor"]) ?></span><br>
                                            <span class="text-danger">$ <?= number_format($producto["promo"]) ?></span>
                                        <?php else: ?>
                                            $ <?= number_format($producto["valor"]) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="input-group input-group-sm justify-content-center" style="width: 100px; margin: auto;">
                                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="updateQuantity(<?= $producto['id'] ?>, -1, <?= $producto['cantidad'] ?>)">-</button>
                                            <input type="text" class="form-control text-center bg-white border-0" value="<?= $producto["cantidad"] ?>" readonly style="width: 40px;">
                                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="updateQuantity(<?= $producto['id'] ?>, 1, <?= $producto['cantidad'] ?>)">+</button>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold">
                                        $<?= number_format($producto["valor"] * $producto["cantidad"]) ?>
                                    </td>
                                </tr>
                                <?php }
                            endforeach;
                            if(!$subtotal){
                            ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <p class="lead text-muted mb-0">Tu carrito de compras está vacío.</p>
                                    <a href="<?= base_url('/productos') ?>" class="btn btn-outline-primary mt-3 rounded-pill px-4">Ir a la tienda</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 p-3 border-top border-secondary-subtle">
                    <form method="POST" action="<?= base_url('/carrito/procesarCodigo'); ?>" class="input-group mb-3 mb-md-0 me-md-3" style="max-width: 300px;">
                        <?php $mostrarFormularioCodigo = false; ?>
                        <?php foreach ($carritos as $prod) :
                            if (session()->get('username') == $prod["usuario"]) :
                                $mostrarFormularioCodigo = true; break;
                            endif;
                        endforeach; ?>

                        <?php if ($mostrarFormularioCodigo) : ?>
                            <input class="form-control text-center text-danger rounded-start" type="text" name="codigo" id="codigo" placeholder="Código promocional" aria-label="Código promocional">
                            <button class="btn btn-primary rounded-end" type="submit"><i class="fa fa-check"></i> Aplicar</button>
                        <?php endif; ?>
                    </form>

                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <a class="button-cart2 btn btn-outline-primary rounded-pill px-4" href="javascript:window.history.back();"><i class="fa-solid fa-arrow-left-long me-2"></i>Seguir comprando</a>
                        <form method="POST" action="<?= base_url('/carrito/vaciarCarrito'); ?>">
                            <button class="button-cart3 btn btn-danger rounded-pill px-4" type="submit">Vaciar carrito</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">TOTAL DEL CARRITO</h5>
                <table class="table table-borderless text-secondary mb-3">
                    <tbody>
                        <tr>
                            <td>Subtotal</td>
                            <td class="text-end fw-bold">$ <?= number_format($subtotal) ?></td>
                        </tr>

                        <?php if ($promo > 0): ?>
                            <tr>
                                <td>Descuento por producto</td>
                                <td class="text-end text-danger fw-bold">$ <?= number_format($promo) ?></td>
                            </tr>
                        <?php endif; ?>

                        <?php
                        $desc1 = 0;
                        $desc2 = 0;
                        $desc3 = 0;
                        $descuento_codigo = 0;

                        if ($subtotal <= 80000 && $desc1 !== 0) {
                            $descuento_codigo = $subtotal * $desc1;
                        } elseif ($subtotal > 80000 && $subtotal <= 130000 && $desc2 !== 0) {
                            $descuento_codigo = $subtotal * $desc2;
                        } elseif ($subtotal > 130000 && $desc3 !== 0) {
                            $descuento_codigo = $subtotal * $desc3;
                        }

                        if ($descuento_codigo > 0): ?>
                            <tr>
                                <td>Código promocional</td>
                                <td class="text-end text-danger fw-bold">$ <?= number_format($descuento_codigo) ?></td>
                            </tr>
                        <?php endif; ?>

                        <tr>
                            <td>Envío</td>
                            <?php
                            $envio = 0;
                            if($subtotal == 0){
                                echo'<td class="text-end"> $ 0</td>';
                            }elseif($subtotal < 150000 && $subtotal > 0){
                                $envio = 12000;
                                echo'<td class="text-end"> $' .number_format($envio). '</td>';
                            }elseif($subtotal >= 150000){
                                echo'<td class="text-success text-end"> Gratis</td>';
                            } ?>
                        </tr>

                        <?php
                        // Asegurar que las variables de descuento sean números
                        $descuento_codigo = (empty($descuento_codigo) || !is_numeric($descuento_codigo)) ? 0 : $descuento_codigo;
                        $promo = (empty($promo) || !is_numeric($promo)) ? 0 : $promo;

                        $total = round(($subtotal + $envio) - ($descuento_codigo + $promo), 2);
                        ?>

                        <tr class="fw-bold fs-5 border-top border-secondary-subtle">
                            <td class="pt-3">Total a pagar</td>
                            <td class="text-end pt-3">$ <?= number_format($total) ?></td>
                        </tr>
                    </tbody>
                </table>
                <div class="d-grid gap-2 mt-3">
                    <?php if($subtotal == 0){ ?>
                    <a class="button-cart btn btn-lg btn-secondary rounded-pill" href="#" disabled>FINALIZAR COMPRA</a>
                    <?php }else{ ?>
                    <a class="button-cart btn btn-lg rounded-pill" href="<?php echo(base_url("/finalizar-compra")) ?>">FINALIZAR COMPRA</a>
                    <?php } ?>
                </div>
                <p class="text-secondary mt-3 small text-justify">Tiempo de entrega en Medellín hasta 2 días hábiles. Para otras ciudades hasta 7 días hábiles, dependiendo de la zona.</p>
            </div>
        </div>
    </div> </div> <div class="espacio"></div>
<?php include "include/footer.php" ?>

<script>
function updateQuantity(productId, change, currentQuantity) {
    let newQuantity = currentQuantity + change;

    // Validación básica: la cantidad no puede ser menor a 1
    if (newQuantity < 1) {
        newQuantity = 1;
    }
    window.location.reload(); 
}
</script>