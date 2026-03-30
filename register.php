<?php
session_start();
if (isset($_POST["login"], $_POST["email"], $_POST["password"], $_POST["confirm_password"])) {

    $login = $_POST["login"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    $loginPattern = "/^[a-zA-Z0-9]{4,}$/";
    $emailPattern = "/^[^@\s]+@[^@\s]+\.[^@\s]+$/";
    $passwordPattern = "/^(?=.*[A-Z])(?=.*[0-9]).{8,}$/";

    if (empty($login) || empty($email) || empty($password) || empty($confirm_password)) {
        echo "Veuillez remplir tous les champs";
    } else if (!preg_match($loginPattern, $login)) {
        echo "Login invalide (lettres et chiffres uniquement, min 4 caractères)";
    } else if (!preg_match($emailPattern, $email)) {
        echo "Email invalide";
    } else if (!preg_match($passwordPattern, $password)) {
        echo "Mot de passe invalide (8 caractères minimum, 1 majuscule, 1 chiffre)";
    } else if ($password !== $confirm_password) {
        echo "Les mots de passe ne correspondent pas";
    } else {
        $_SESSION['login'] = $login;
        $_SESSION['email'] = $email;
        $_SESSION['password'] = $password;

        echo "CONNECTER !";
        echo $_SESSION['login'];
    }

}

?>