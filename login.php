<?php

$mensajeError = isset($_GET['error']) && $_GET['error'] == '1';
$registroExitoso = isset($_GET['registro']) && $_GET['registro'] == '1';
$errorRegistro = $_GET['registro_error'] ?? '';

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

    <a href="index.php" class="volver">
        &#8592; Volver a la página principal
    </a>

    <!-- INICIAR SESIÓN -->
    <section class="tarjeta-login">

        <div class="marca">
            <div class="icono">EH</div>
            <h1>El Hornito <span>Dulce</span></h1>
            <p>Panel interno de la pastelería</p>
        </div>

        <h2>¡Qué gusto tenerte aquí!</h2>
        <p class="subtitulo">Inicia sesión para continuar.</p>

        <form class="formulario"
              method="POST"
              action="services/usuario.php">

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
                placeholder="Escribe tu contraseña"
                required
            >

            <input type="hidden" name="req" value="Login">

            <button type="submit">Iniciar sesión</button>

            <?php if ($mensajeError): ?>
                <p id="mensaje" role="alert">
                    Usuario o contraseña incorrectos.
                </p>
            <?php endif; ?>

            <?php if ($registroExitoso): ?>
                <p id="mensaje">
                    ¡Tu cuenta fue creada! Ya puedes iniciar sesión.
                </p>
            <?php endif; ?>

        </form>

        <p class="pie-login">Solo para personal autorizado.</p>

    </section>

    <!-- CREAR CUENTA -->
    <section class="tarjeta-login">

        <div class="marca">
            <h2>Crear una cuenta</h2>
            <p>Regístrate para acceder al panel.</p>
        </div>

        <form class="formulario"
              method="POST"
              action="services/usuario.php">

            <label for="nombre">Nombre completo</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                placeholder="Escribe tu nombre"
                required
            >

            <label for="nuevoUsuario">Nombre de usuario</label>
            <input
                type="text"
                id="nuevoUsuario"
                name="usu"
                placeholder="Crea un usuario"
                required
            >

            <label for="correo">Correo electrónico</label>
            <input
                type="email"
                id="correo"
                name="correo"
                placeholder="correo@ejemplo.com"
                required
            >

            <label for="nuevaContrasena">Contraseña</label>
            <input
                type="password"
                id="nuevaContrasena"
                name="pass"
                placeholder="Mínimo 6 caracteres"
                minlength="6"
                required
            >

            <input type="hidden" name="req" value="Registro">

            <button type="submit">Crear cuenta</button>

            <?php if ($errorRegistro == '1'): ?>
                <p id="mensaje" role="alert">
                    Verifica tus datos y utiliza una contraseña de al menos 6 caracteres.
                </p>
            <?php elseif ($errorRegistro == '2'): ?>
                <p id="mensaje" role="alert">
                    Ese nombre de usuario ya está registrado.
                </p>
            <?php endif; ?>

        </form>

        <p class="pie-login">
            El registro es temporal durante la sesión.
        </p>

    </section>

</main>

</body>
</html>