<?php

class Pedido {

    function agregar(
        $pastel,
        $tamano,
        $cantidad,
        $sabor,
        $mensaje,
        $detalles,
        $nombre,
        $telefono,
        $correo,
        $entrega,
        $direccion,
        $fecha,
        $hora
    ) {

        $precios = [
            "Fresas & Vainilla" => 280,
            "Choco-cariño" => 320
        ];

        if (!isset($precios[$pastel]) || $cantidad < 1) {
            header("Location: ../pedido.php?error=1");
            exit();
        }

        $nuevoPedido = [
            "pastel" => $pastel,
            "precio" => $precios[$pastel],
            "tamano" => $tamano,
            "cantidad" => (int)$cantidad,
            "sabor" => $sabor,
            "mensaje" => $mensaje,
            "detalles" => $detalles,
            "nombre" => $nombre,
            "telefono" => $telefono,
            "correo" => $correo,
            "entrega" => $entrega,
            "direccion" => $direccion,
            "fecha" => $fecha,
            "hora" => $hora
        ];

        if (!isset($_SESSION['pedidos'])) {
            $_SESSION['pedidos'] = [];
        }

        $_SESSION['pedidos'][] = $nuevoPedido;

        header("Location: ../pedido.php?agregado=1");
        exit();
    }

    function confirmar() {

        if (empty($_SESSION['pedidos'])) {
            header("Location: ../pedido.php?error=2");
            exit();
        }

        $_SESSION['pedidoConfirmado'] = true;

        header("Location: ../pedido.php?confirmado=1");
        exit();
    }
}

?>