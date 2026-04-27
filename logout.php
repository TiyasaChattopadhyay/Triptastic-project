<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
            session_destroy();
            $url = "http://localhost/project/Samhome.php";
            header('Location: '.$url);
            die();
?>