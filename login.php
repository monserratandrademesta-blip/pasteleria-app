<?php
$mensajeError = isset($_GET['error']) && $_GET['error'] == '1';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso del personal | El Hornito Dulce</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

    <main class="pantalla">
        <a href="index.php" class="volver">&#8592; Volver a la p&#225;gina principal</a>

        <section class="tarjeta-login">
            <div class="marca">
                <div class="icono">EH</div>
                <h1>El Hornito <span>Dulce</span></h1>
                <p>Panel interno de la pastelería</p>
            </div>

            <h2>¡Qué gusto tenerte aquí!</h2>
            <p class="subtitulo">Inicia sesión para continuar.</p>

            <form class="formulario" id="formularioLogin"
                  method="POST" action="services/usuario.php">

                <label for="usuario">Usuario o correo</label>
                <input
                    type="text"
                    id="usuario"
                    name="usu"
                    placeholder="Escribe tu usuario"
                    required
                >

                <label for="contrasena">Contraseña</label>
                <input
                    type="password"
                    id="contrasena"
                    name="pass"
                    placeholder="Escribe tu contraseÃ±a"
                    required
                >

                <input type="hidden" name="req" value="Login">

                <button type="submit">Iniciar sesión</button>

                <?php if ($mensajeError): ?>
                <p id="mensaje" role="alert">Usuario o contraseña incorrectos.</p>
                <?php endif; ?>

            </form>

            <p class="pie-login">Solo para personal autorizado.</p>
        </section>
    </main>

</body>
</html>



