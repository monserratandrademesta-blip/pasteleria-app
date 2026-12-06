<?php
session_start();

$nombrePasteleria = "El Hornito Dulce";
$tituloPagina = $nombrePasteleria . " | Pastelería";
$enlacePedido = "pedido.php";

$sesionIniciada = isset($_SESSION['usu']);
$nombreUsuario = $_SESSION['nombre'] ?? $_SESSION['usu'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tituloPagina, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <header class="encabezado">
        <a class="logo" href="index.php">El Hornito <span>Dulce</span></a>
        <nav>
            <a href="#inicio">Inicio</a>
            <a href="#pasteles">Pasteles</a>

            <a href="<?php echo htmlspecialchars($enlacePedido, ENT_QUOTES, 'UTF-8'); ?>" class="boton-nav">Hacer pedido</a>

            <?php if ($sesionIniciada): ?>
                <a href="services/usuario.php?req=logout">Cerrar sesión</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <section class="hero" id="inicio">
            <div class="hero-texto">
                <p class="etiqueta">PASTELES HECHOS CON AMOR</p>
                <h1>
                    Un poquito de<br>
                    <span>dulzura</span> para ti.
                </h1>
                <p>
                    Pasteles deliciosos, colores bonitos y momentos
                    que merecen celebrarse.
                </p>
                <a href="#pasteles" class="boton">Descubrir nuestros pasteles</a>
                <a href="<?php echo htmlspecialchars($enlacePedido, ENT_QUOTES, 'UTF-8'); ?>" class="enlace">
                    Personaliza tu pastel &#8594;
                </a>
            </div>
            <div class="hero-imagen">
                <img
                    src="img/pastel-principal.jpg"
                    alt="Pastel decorado con crema">
            </div>
        </section>
        <section class="destacados" id="pasteles">
            <div class="titulo-seccion">
                <p class="etiqueta">NUESTROS PASTELES</p>
                <h2>Un detalle para endulzar tu d&#237;a</h2>
                <p>Elige tu favorito para esa ocasi&#243;n especial.</p>
            </div>
            <div class="tarjetas">
                <article class="pastel">
                    <img
                        src="img/fresas-vainilla.jpg"
                        alt="Pastel de fresas">
                    <div class="pastel-info">
                        <h3>Fresas & Vainilla</h3>
                        <p>Bizcocho suave, crema de vainilla y fresas.</p>
                        <strong>Desde $280 MXN</strong>
                    </div>
                </article>
                <article class="pastel">
                    <img
                        src="img/choco-carino.jpg"
                        alt="Pastel de chocolate">
                    <div class="pastel-info">
                        <h3>Choco-cari&#241;o</h3>
                        <p>Chocolate intenso con relleno cremoso.</p>
                        <strong>Desde $320 MXN</strong>
                    </div>
                </article>
            </div>
            <a href="<?php echo htmlspecialchars($enlacePedido, ENT_QUOTES, 'UTF-8'); ?>" class="boton boton-centro">
                Hacer mi pedido
            </a>
        </section>
    </main>
    <footer>
        <p>&#169; 2026 El Hornito Dulce &#183; Hecho con amor y az&#250;car</p>
        <a href="login.php">Acceso para personal</a>
    </footer>
</body>
</html>