<?php

if (!isset($_REQUEST['req'])) {
    header("Location: ../login.php");
    die();
}

require_once("../classes/Usuario.class.php");

switch ($_REQUEST['req']) {

    case "Login":

        $logUsuario = new Usuario(
            $_REQUEST["usu"],
            $_REQUEST["pass"]
        );

        $logUsuario->login();

        break;

    case "logout":

        $outUsuario = new Usuario();
        $outUsuario->logout();

        break;

    default:

        header("Location: ../login.php");
        die();

        break;
}

?>
