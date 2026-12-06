<?php

class Usuario {

    private $usu;
    private $pass;

    function __construct($nom = "", $pwd = "") {
        $this->usu = $nom;
        $this->pass = $pwd;
    }

    private function iniciarSesion() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    function login() {

        $this->iniciarSesion();

        // Cuenta original del administrador
        if (
            $this->usu == "adminpasteleria" &&
            $this->pass == "Pasteleria2026"
        ) {
            $_SESSION['usu'] = $this->usu;
            $_SESSION['nombre'] = "Administrador";
            $_SESSION['rol'] = "administrador";

            header("Location: ../index.php");
            exit();
        }

        // Buscar cuentas registradas durante la sesión
        if (isset($_SESSION['usuarios'])) {

            foreach ($_SESSION['usuarios'] as $usuario) {

                if (
                    $usuario['usuario'] == $this->usu &&
                    password_verify($this->pass, $usuario['pass'])
                ) {

                    $_SESSION['usu'] = $usuario['usuario'];
                    $_SESSION['nombre'] = $usuario['nombre'];
                    $_SESSION['rol'] = "personal";

                    header("Location: ../index.php");
                    exit();
                }
            }
        }

        header("Location: ../login.php?error=1");
        exit();
    }

    function registrar($nombre, $correo) {

        $this->iniciarSesion();

        if (
            empty($nombre) ||
            empty($this->usu) ||
            empty($this->pass) ||
            !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
            strlen($this->pass) < 6
        ) {
            header("Location: ../login.php?registro_error=1");
            exit();
        }

        if (!isset($_SESSION['usuarios'])) {
            $_SESSION['usuarios'] = [];
        }

        // Comprobar que el usuario no exista
        foreach ($_SESSION['usuarios'] as $usuario) {

            if (
                strtolower($usuario['usuario']) ==
                strtolower($this->usu)
            ) {
                header("Location: ../login.php?registro_error=2");
                exit();
            }
        }

        // Registrar cuenta temporal
        $_SESSION['usuarios'][] = [
            "nombre" => $nombre,
            "usuario" => $this->usu,
            "correo" => $correo,
            "pass" => password_hash($this->pass, PASSWORD_DEFAULT)
        ];

        header("Location: ../login.php?registro=1");
        exit();
    }

    function logout() {

        $this->iniciarSesion();

        // Cerrar sesión sin borrar las cuentas ni los pedidos temporales
        unset(
            $_SESSION['usu'],
            $_SESSION['nombre'],
            $_SESSION['rol']
        );

        header("Location: ../login.php");
        exit();
    }
}

?>