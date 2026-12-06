<?php

session_start();

if (!isset($_REQUEST['req'])) {
    header("Location: ../pedido.php");
    exit();
}

require_once("../classes/Pedido.class.php");

switch ($_REQUEST['req']) {

    case "Agregar":

        $pedido = new Pedido();

        $pedido->agregar(
            $_REQUEST['pastel'],
            $_REQUEST['tamano'],
            $_REQUEST['cantidad'],
            $_REQUEST['sabor'],
            $_REQUEST['mensaje'],
            $_REQUEST['detalles'],
            $_REQUEST['nombre'],
            $_REQUEST['telefono'],
            $_REQUEST['correo'],
            $_REQUEST['entrega'],
            $_REQUEST['direccion'],
            $_REQUEST['fecha'],
            $_REQUEST['hora']
        );

        break;

    case "Confirmar":

        $pedido = new Pedido();
        $pedido->confirmar();

        break;

    default:

        header("Location: ../pedido.php");
        exit();
}
?>