<?php

class Usuario {

    private $usu;
    private $pass;

    function __construct($nom = "", $pwd = "") {
        $this->usu = $nom;
        $this->pass = $pwd;
    }

    function login() {

        $usulocal = "adminpasteleria";
        $passlocal = "Pasteleria2026";

        if ($this->usu == $usulocal &&
            $this->pass == $passlocal) {

            session_start();

            $_SESSION['usu'] = $this->usu;
            $_SESSION['rol'] = "administrador";

            header("Location: ../index.php");
            die();

        } else {

            header("Location: ../login.php?error=1");
            die();
        }
    }

    function logout() {

        session_start();
        session_destroy();

        header("Location: ../login.php");
        die();
    }
}

?>
