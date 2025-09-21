$(document).ready(function () {
    var timer;

    // Al pasar el ratón sobre el icono
    $(document).on('mouseenter', '#carrito-icon', function () {
        clearTimeout(timer);
        $('#carrito-popover').fadeIn('fast');
    });

    // Al salir del icono
    $(document).on('mouseleave', '#carrito-icon', function () {
        timer = setTimeout(function () {
            $('#carrito-popover').fadeOut('fast');
        }, 500); 
    });

    // Mantén el popover visible cuando el mouse está sobre él
    $(document).on('mouseenter', '#carrito-popover', function () {
        clearTimeout(timer);
    });

    // Al salir del popover
    $(document).on('mouseleave', '#carrito-popover', function () {
        timer = setTimeout(function () {
            $('#carrito-popover').fadeOut('fast');
        }, 500);
    });

    // Hacer petición AJAX para obtener los datos del carrito
    $.ajax({
        url: 'obtenerCarrito', 
        method: 'GET',
        dataType: 'json',
        success: function (data) {
            console.log(data); 

            // Actualizar dinámicamente el contenido del popover y el número de artículos en el carrito
            if (data.length > 0) {
                actualizarContenidoCarrito(data);
            }
        },
        error: function (xhr, status, error) {
            console.error('Error al obtener datos del carrito:', error);
            console.log('Detalles del error:', xhr.responseText);
        }
    });

    // Función para actualizar dinámicamente el contenido del carrito y el número de artículos en el distintivo
    function actualizarContenidoCarrito(data) {
        var carritoBody = $('#carrito-body');
        carritoBody.empty();
        var carritoSubtotal = 0;
        var numArticulos = 0;

        $.each(data, function (index, item) {
            console.log('Item:', item);
            if (usernameFromSession == item.usuario) {
                carritoBody.append(`
                    <tr>
                        <td><img src="<?= base_url("public/"${item.foto1}) ?>" width="70px" alt=""></td>
                        <td>
                            <a class="text-decoration-none text-dark" style="font-size: 0.9rem;">${item.producto}</a>
                            <p class="card-text text-secondary"><strong>${item.cantidad} x $ ${numberFormatWithDecimals(item.valor)}</strong></p>
                        </td>
                    </tr>
                `);

                carritoSubtotal += parseFloat(item.valor * item.cantidad);
                numArticulos++;
            }
        });

        // Actualizar el número de artículos en el carrito
        actualizarDistintivoCarrito(numArticulos);

        // Ejemplo de cómo puedes utilizar el subtotal
        subtotalCarrito(numberFormatWithDecimals(carritoSubtotal));
    }

    function subtotalCarrito(carritoSubtotal) {
        var totalCarrito = $('#subtotal-container');
        totalCarrito.text(carritoSubtotal);
    }


    // Función para actualizar el número de artículos en el distintivo del carrito
    function actualizarDistintivoCarrito(numArticulos) {
        var distintivoCarrito = $('#distintivo-carrito');
        distintivoCarrito.text(numArticulos);
    }

    // Función para formatear el número con separador de miles y sin decimales
    function numberFormatWithoutDecimals(number) {
        return new Intl.NumberFormat('es-ES', { maximumFractionDigits: 0 }).format(number);
    }

    // Función para formatear el número con separador de miles y dos decimales
    function numberFormatWithDecimals(number) {
        return new Intl.NumberFormat('es-ES', { minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(number);
    }
});

// ----------------VALORACIONES----------------

$(document).ready(function () {
    // Muestra solo las últimas 3 valoraciones inicialmente
    $(".valoracion-item:gt(2)").addClass("d-none");

    $("#verMasBtn").on("click", function () {
        // Cambia entre "Ver Más" y "Ver Menos"
        $(".valoracion-item:gt(2)").toggleClass("d-none");
        $(this).text(function (i, text) {
            return text === "Ver Menos" ? "Ver Más" : "Ver Menos";
        });
    });
});

// resalto de estrellas

function highlightStars(valor) {
    const stars = document.querySelectorAll('.icon');
    for (let i = 0; i < stars.length; i++) {
        stars[i].classList.remove('resaltado');
    }

    for (let i = 0; i < valor; i++) {
        stars[i].classList.add('resaltado');
    }
}

