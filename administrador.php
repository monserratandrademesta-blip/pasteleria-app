<?php
session_start();

// Verificar que exista una sesión de administrador
if (
    !isset($_SESSION['usu']) ||
    !isset($_SESSION['rol']) ||
    $_SESSION['rol'] !== 'administrador'
) {
    header("Location: login.php");
    exit();
}

$nombrePasteleria = "El Hornito Dulce";
$tituloPagina = "Administración | " . $nombrePasteleria;
$nombreUsuario = $_SESSION['nombre'] ?? "Administrador";
$nombrePanel = "Panel de administración";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <header class="encabezado">
        <span class="logo">El Hornito <span>Dulce</span></span>
        <div class="usuario">
            <span><?php echo htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="sesion"><?php echo htmlspecialchars($nombrePanel, ENT_QUOTES, 'UTF-8'); ?></span>
            <a href="services/usuario.php?req=logout">Cerrar sesión</a>
        </div>
    </header>

    <main class="panel">
        <aside class="lateral">
            <p class="etiqueta">ADMINISTRACI&#211;N</p>
            <span class="activo">Resumen general</span>
            <span>Inventario</span>
            <span>Historial de ventas</span>
            <span>Control de productos</span>
        </aside>

        <section class="contenido">
            <div class="titulo">
                <div>
                    <p class="etiqueta">EL HORNITO DULCE</p>
                    <h1>Resumen general</h1>
                    <p>Consulta el estado de tu pasteler&#237;a.</p>
                </div>
                <span class="fecha">Panel de administraci&#243;n</span>
            </div>

            <section class="resumen">
                <article class="indicador">
                    <p>Ventas del d&#237;a</p>
                    <h2>$4,850.00</h2>
                    <span>Ingresos de ejemplo</span>
                </article>

                <article class="indicador">
                    <p>Pedidos recibidos</p>
                    <h2>18</h2>
                    <span>Pedidos de ejemplo</span>
                </article>

                <article class="indicador">
                    <p>Productos registrados</p>
                    <h2>24</h2>
                    <span>Productos de ejemplo</span>
                </article>

                <article class="indicador alerta">
                    <p>Existencias bajas</p>
                    <h2>3</h2>
                    <span>Revisar inventario</span>
                </article>
            </section>

            <section class="bloque">
                <div class="encabezado-bloque">
                    <div>
                        <h2>Inventario</h2>
                        <p>Productos y existencias registradas.</p>
                    </div>
                    <span class="enlace">Inventario general</span>
                </div>

                <div class="tabla-contenedor">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Categor&#237;a</th>
                                <th>Existencias</th>
                                <th>Precio</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Pastel de fresas</td>
                                <td>Pasteles</td>
                                <td>8</td>
                                <td>$280.00</td>
                                <td><span class="disponible">Disponible</span></td>
                            </tr>
                            <tr>
                                <td>Pastel de chocolate</td>
                                <td>Pasteles</td>
                                <td>2</td>
                                <td>$320.00</td>
                                <td><span class="bajo">Existencias bajas</span></td>
                            </tr>
                            <tr>
                                <td>Rebanada de vainilla</td>
                                <td>Rebanadas</td>
                                <td>14</td>
                                <td>$45.00</td>
                                <td><span class="disponible">Disponible</span></td>
                            </tr>
                            <tr>
                                <td>Galleta decorada</td>
                                <td>Galletas</td>
                                <td>1</td>
                                <td>$25.00</td>
                                <td><span class="bajo">Existencias bajas</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="bloque">
                <div class="encabezado-bloque">
                    <div>
                        <h2>Historial de ventas</h2>
                        <p>&#218;ltimas operaciones de ejemplo.</p>
                    </div>
                    <span class="enlace">Ventas registradas</span>
                </div>

                <div class="tabla-contenedor">
                    <table>
                        <thead>
                            <tr>
                                <th>Folio</th>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Pago</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>V-001</td>
                                <td>16/10/2026</td>
                                <td>Mostrador</td>
                                <td>Efectivo</td>
                                <td>$320.00</td>
                            </tr>
                            <tr>
                                <td>V-002</td>
                                <td>16/10/2026</td>
                                <td>Pedido en l&#237;nea</td>
                                <td>Tarjeta</td>
                                <td>$350.00</td>
                            </tr>
                            <tr>
                                <td>V-003</td>
                                <td>16/10/2026</td>
                                <td>Mostrador</td>
                                <td>Transferencia</td>
                                <td>$280.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <p class="nota">
                Los importes, productos y ventas mostrados son ilustrativos.
                Este panel es &#250;nicamente una representaci&#243;n visual.
            </p>
        </section>
    </main>
</body>
</html>