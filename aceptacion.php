<?php

session_start();

if (!isset($_SESSION['usu'])) {
    header("Location: login.php");
    die();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido | El Hornito Dulce</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/index.css">
</head>

<body>

    <main class="pantalla">
        <section class="tarjeta-login">

            <div class="marca">
                <div class="icono">EH</div>
                <h1>El Hornito <span>Dulce</span></h1>
                <p>Panel interno de la pastelería</p>
            </div>

            <h2>¡Bienvenido!</h2>

            <p class="subtitulo">
                Has iniciado sesión correctamente.
            </p>

            <p>
                Usuario:
                <?php echo htmlspecialchars($_SESSION['usu']); ?>
            </p>

            <a href="administrador.php" class="boton">
                Entrar al panel de administración
            </a>

            <form method="POST" action="services/usuario.php">
                <input type="hidden" name="req" value="logout">
                <button type="submit">Cerrar sesión</button>
            </form>

        </section>
    </main>

</body>
</html>

