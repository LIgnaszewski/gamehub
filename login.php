<?php
session_start();

if (isset($_POST["identifier"], $_POST["password"])) {
    $login = $_POST['identifier'];
    $password = $_POST['password'];

    if (!empty($login) && !empty($password)) {
        if ($_SESSION['login'] == $login && $_SESSION['password'] == $password) {
            header("Location: index.php");
        } else {
            echo "Mauvais Identifiants de connexion";
        }
        exit;
    } else {
        echo "Erreur : champs manquants";
    }
}
?>