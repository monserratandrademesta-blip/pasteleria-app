<?php
session_start();

$nombrePasteleria = "El Hornito Dulce";
$tituloPagina = "Hacer pedido | " . $nombrePasteleria;

$pedidos = $_SESSION['pedidos'] ?? [];
$total = 0;

foreach ($pedidos as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

$pedidoConfirmado = isset($_GET['confirmado']) && $_GET['confirmado'] == '1';
$pedidoAgregado = isset($_GET['agregado']) && $_GET['agregado'] == '1';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="css/pedido.css">
</head>

<body>

    <header class="encabezado">
        <a href="index.php" class="logo">El Hornito <span>Dulce</span></a>
        <a href="index.php">Volver al menú</a>
    </header>

    <main class="contenedor">

        <div class="titulo">
            <p class="etiqueta">HECHO ESPECIALMENTE PARA TI</p>
            <h1>Tu próximo pastel</h1>
            <p>Cuéntanos cómo te gustaría.</p>
        </div>

        <?php if ($pedidoConfirmado): ?>
            <div class="aviso">
                <h3>¡Tu pedido ha sido confirmado!</h3>
                <p>Gracias por elegir El Hornito Dulce. Hemos recibido tu solicitud.</p>
            </div>
        <?php endif; ?>

        <?php if ($pedidoAgregado): ?>
            <div class="aviso">
                <h3>¡Pastel agregado!</h3>
                <p>Tu pastel ya aparece en tu pedido.</p>
            </div>
        <?php endif; ?>

        <?php if ($error == '1'): ?>
            <div class="aviso">
                <h3>No se pudo agregar el pastel.</h3>
                <p>Verifica que hayas seleccionado un pastel y una cantidad válida.</p>
            </div>
        <?php elseif ($error == '2'): ?>
            <div class="aviso">
                <h3>Tu pedido está vacío.</h3>
                <p>Agrega un pastel antes de confirmarlo.</p>
            </div>
        <?php endif; ?>

        <form class="formulario" action="services/pedido.php" method="POST">

            <input type="hidden" name="req" value="Agregar">

            <section class="bloque">
                <h2>01. Elige tu pastel</h2>

                <label for="pastel">Tipo de pastel</label>
                <select id="pastel" name="pastel" required>
                    <option value="">Selecciona un pastel</option>
                    <option value="Fresas & Vainilla">Fresas &amp; Vainilla</option>
                    <option value="Choco-cariño">Choco-cariño</option>
                </select>

                <div class="dos-columnas">
                    <div>
                        <label for="tamano">Tamaño</label>
                        <select id="tamano" name="tamano" required>
                            <option value="">Seleccionar tamaño</option>
                            <option value="Chico">Chico</option>
                            <option value="Mediano">Mediano</option>
                            <option value="Grande">Grande</option>
                        </select>
                    </div>

                    <div>
                        <label for="cantidad">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad"
                               min="1" value="1" required>
                    </div>
                </div>

                <label for="sabor">Sabor o relleno preferido</label>
                <input type="text" id="sabor" name="sabor"
                       placeholder="Ej. vainilla con fresas">

                <label for="mensaje">Mensaje para decorar el pastel</label>
                <input type="text" id="mensaje" name="mensaje"
                       placeholder="Ej. Feliz cumpleaños">

                <label for="detalles">Detalles adicionales</label>
                <textarea id="detalles" name="detalles" rows="4"
                          placeholder="Colores, temática, decoración..."></textarea>
            </section>

            <section class="bloque">
                <h2>02. Tus datos</h2>

                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre"
                       placeholder="Tu nombre" required>

                <div class="dos-columnas">
                    <div>
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono"
                               placeholder="10 dígitos" required>
                    </div>

                    <div>
                        <label for="correo">Correo electrónico</label>
                        <input type="email" id="correo" name="correo"
                               placeholder="correo@ejemplo.com" required>
                    </div>
                </div>
            </section>

            <section class="bloque">
                <h2>03. Entrega</h2>

                <label for="entrega">¿Cómo recibirás tu pedido?</label>
                <select id="entrega" name="entrega" required>
                    <option value="">Seleccionar forma de entrega</option>
                    <option value="Recoger en pastelería">Recoger en pastelería</option>
                    <option value="Entrega a domicilio">Entrega a domicilio</option>
                </select>

                <label for="direccion">Dirección de entrega, si aplica</label>
                <input type="text" id="direccion" name="direccion"
                       placeholder="Calle, número y colonia">

                <div class="dos-columnas">
                    <div>
                        <label for="fecha">Fecha deseada</label>
                        <input type="date" id="fecha" name="fecha" required>
                    </div>

                    <div>
                        <label for="hora">Hora aproximada</label>
                        <input type="time" id="hora" name="hora" required>
                    </div>
                </div>
            </section>

            <aside class="aviso">
                <h3>¡Un detalle importante!</h3>
                <p>El precio final y la disponibilidad deben confirmarse con la pastelería antes de preparar el pedido.</p>
            </aside>

            <button type="submit" class="boton">
                Agregar pastel al pedido
            </button>

        </form>

        <?php if (!empty($pedidos)): ?>

            <section class="bloque">
                <h2>04. Tu pedido</h2>

                <?php foreach ($pedidos as $indice => $item): ?>

                    <div class="aviso">
                        <h3>
                            <?php echo htmlspecialchars($item['pastel'], ENT_QUOTES, 'UTF-8'); ?>
                        </h3>

                        <p>
                            Tamaño:
                            <?php echo htmlspecialchars($item['tamano'], ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <p>
                            Cantidad: <?php echo (int)$item['cantidad']; ?>
                        </p>

                        <p>
                            Precio:
                            $<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?>
                        </p>

                    </div>

                <?php endforeach; ?>

                <h3>Total: $<?php echo number_format($total, 2); ?></h3>

                <form action="services/pedido.php" method="POST">
                    <input type="hidden" name="req" value="Confirmar">

                    <button type="submit" class="boton">
                        Confirmar pedido
                    </button>
                </form>

            </section>

        <?php endif; ?>

    </main>

</body>
</html>