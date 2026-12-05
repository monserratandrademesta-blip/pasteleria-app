<?php
$nombrePasteleria = "El Hornito Dulce";
$tituloPagina = "Caja | " . $nombrePasteleria;
$nombrePanel = "Panel de caja · Empleado";
$estadoCaja = "Caja abierta";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="css/caja.css">
</head>
<body>
    <header class="encabezado">
        <span class="logo">El Hornito <span>Dulce</span></span>
        <div class="usuario">
            <span><?php echo htmlspecialchars($nombrePanel, ENT_QUOTES, 'UTF-8'); ?></span>
            <span><?php echo htmlspecialchars($estadoCaja, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
    </header>

    <main class="panel">
        <aside class="menu-lateral">
            <p class="etiqueta">MEN&#218; DE TRABAJO</p>
            <span class="activo">Punto de venta</span>
            <span>Pedidos en l&#237;nea</span>
            <span>Registro de ventas</span>
            <span>Productos</span>
        </aside>

        <section class="contenido">
            <div class="titulo">
                <div>
                    <p class="etiqueta">OPERACIONES</p>
                    <h1>Punto de venta</h1>
                    <p>Panel visual de atenci&#243;n a clientes en mostrador.</p>
                </div>
                <span class="estado"><?php echo htmlspecialchars($estadoCaja, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <div class="zona-caja">
                <section class="catalogo">
                    <h2>Productos</h2>

                    <div class="filtros">
                        <span>Todos</span>
                        <span>Pasteles</span>
                        <span>Rebanadas</span>
                        <span>Bebidas</span>
                    </div>

                    <div class="productos">
                        <article class="producto">
                            <img src="img/fresas-vainilla.jpg" alt="Pastel de fresas">
                            <h3>Fresas & Vainilla</h3>
                            <strong>$280.00</strong>
                            <span class="boton-visual">Agregar</span>
                        </article>

                        <article class="producto">
                            <img src="img/choco-carino.jpg" alt="Pastel de chocolate">
                            <h3>Choco-cari&#241;o</h3>
                            <strong>$320.00</strong>
                            <span class="boton-visual">Agregar</span>
                        </article>
                    </div>
                </section>

                <aside class="ticket">
                    <h2>Venta actual</h2>
                    <p class="vacio">Los productos seleccionados aparecer&#225;n aqu&#237;.</p>

                    <div class="linea">
                        <span>Subtotal</span>
                        <strong>$0.00</strong>
                    </div>

                    <div class="linea total">
                        <span>Total</span>
                        <strong>$0.00</strong>
                    </div>

                    <label>M&#233;todo de pago</label>
                    <div class="campo-visual">Efectivo</div>

                    <label>Dinero recibido</label>
                    <div class="campo-visual">$0.00</div>

                    <span class="cobrar">Cobrar venta</span>

                    <p class="nota">
                        Vista de demostraci&#243;n: los importes no se calculan autom&#225;ticamente.
                    </p>
                </aside>
            </div>

            <section class="comandas">
                <h2>Pedidos en l&#237;nea</h2>
                <p class="descripcion">Pedidos que requieren revisi&#243;n del personal.</p>

                <div class="tabla-contenedor">
                    <table>
                        <thead>
                            <tr>
                                <th>Pedido</th>
                                <th>Cliente</th>
                                <th>Producto</th>
                                <th>Entrega</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#001</td>
                                <td>Mar&#237;a L&#243;pez</td>
                                <td>Pink Dream</td>
                                <td>17:00</td>
                                <td><span class="pendiente">Pendiente</span></td>
                            </tr>
                            <tr>
                                <td>#002</td>
                                <td>Andrea Ruiz</td>
                                <td>Choco-cari&#241;o</td>
                                <td>18:30</td>
                                <td><span class="preparacion">En preparaci&#243;n</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <p class="nota">
                Esta pantalla es &#250;nicamente una representaci&#243;n visual.
                No registra ventas, modifica pedidos ni procesa pagos.
            </p>
        </section>
    </main>
</body>
</html>



