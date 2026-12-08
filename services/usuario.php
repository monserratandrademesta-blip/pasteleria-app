<?php

if (!isset($_REQUEST['req'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../classes/Usuario.class.php");

switch ($_REQUEST['req']) {
    case "Login":
        $usuario = new Usuario($_POST["usu"] ?? "", $_POST["pass"] ?? "");
        $usuario->login();
        break;

    case "Registro":
        $usuario = new Usuario(trim($_POST["usu"] ?? ""), $_POST["pass"] ?? "");
        $usuario->registrar(trim($_POST["nombre"] ?? ""), trim($_POST["correo"] ?? ""));
        break;

    case "logout":
        $usuario = new Usuario();
        $usuario->logout();
        break;

    default:
        header("Location: ../login.php");
        exit();
}
?>