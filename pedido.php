<?php
$nombrePasteleria = "El Hornito Dulce";
$tituloPagina = "Hacer pedido | " . $nombrePasteleria;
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

        <form class="formulario">

            <section class="bloque">
                <h2>01. Elige tu pastel</h2>

                <label for="pastel">Tipo de pastel</label>
                <select id="pastel" name="pastel" required>
                    <option value="">Selecciona un pastel</option>
                    <option>Fresas & Vainilla</option>
                    <option>Choco-cariño</option>
                </select>

                <div class="dos-columnas">
                    <div>
                        <label for="tamano">Tamaño</label>
                        <select id="tamano" name="tamano" required>
                            <option value="">Seleccionar tamaño</option>
                            <option>Chico</option>
                            <option>Mediano</option>
                            <option>Grande</option>
                        </select>
                    </div>

                    <div>
                        <label for="cantidad">Cantidad</label>
                        <input type="number" id="cantidad" name="cantidad" min="1" value="1" required>
                    </div>
                </div>

                <label for="sabor">Sabor o relleno preferido</label>
                <input type="text" id="sabor" name="sabor" placeholder="Ej. vainilla con fresas">

                <label for="mensaje">Mensaje para decorar el pastel</label>
                <input type="text" id="mensaje" name="mensaje" placeholder="Ej. Feliz cumpleaños">

                <label for="detalles">Detalles adicionales</label>
                <textarea id="detalles" name="detalles" rows="4" placeholder="Colores, temática, decoración..."></textarea>
            </section>

            <section class="bloque">
                <h2>02. Tus datos</h2>

                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>

                <div class="dos-columnas">
                    <div>
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" placeholder="10 dígitos" required>
                    </div>
                    <div>
                        <label for="correo">Correo electrónico</label>
                        <input type="email" id="correo" name="correo" placeholder="correo@ejemplo.com" required>
                    </div>
                </div>
            </section>

            <section class="bloque">
                <h2>03. Entrega</h2>

                <label for="entrega">¿Cómo recibirás tu pedido?</label>
                <select id="entrega" name="entrega" required>
                    <option value="">Seleccionar forma de entrega</option>
                    <option>Recoger en pastelería</option>
                    <option>Entrega a domicilio</option>
                </select>

                <label for="direccion">Dirección de entrega, si aplica</label>
                <input type="text" id="direccion" name="direccion" placeholder="Calle, número y colonia">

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

            <button type="button" class="boton">Enviar solicitud de pedido</button>
            <p class="nota">Formulario de demostración: todavía no envía ni guarda pedidos.</p>
        </form>
    </main>
</body>
</html>






