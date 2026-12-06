<?php

if (!isset($_REQUEST['req'])) {
    header("Location: ../login.php");
    exit();
}

require_once("../classes/Usuario.class.php");

switch ($_REQUEST['req']) {

    case "Login":

        $logUsuario = new Usuario(
            $_POST["usu"] ?? "",
            $_POST["pass"] ?? ""
        );

        $logUsuario->login();

        break;

    case "Registro":

        $nuevoUsuario = new Usuario(
            trim($_POST["usu"] ?? ""),
            $_POST["pass"] ?? ""
        );

        $nuevoUsuario->registrar(
            trim($_POST["nombre"] ?? ""),
            trim($_POST["correo"] ?? "")
        );

        break;

    case "logout":

        $outUsuario = new Usuario();
        $outUsuario->logout();

        break;

    default:

        header("Location: ../login.php");
        exit();
}

?>