<?php

require_once "connection.php";

$name = "";
$email = "";
$password = "";
$confirm_password = "";

$name_error = "";
$email_error = "";
$password_error = "";
$confirm_password_error = "";

// Só processa a validação se o formulário foi enviado via POST
if($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifica se o campo "name" foi enviado vazio
    if(empty(trim($_POST["name"]))) {
        $name_error = "Coloque um nome de usuário válido.";
    // Verifica se o nome contém apenas letras, números e sublinhado
    } elseif(!preg_match('/^[a-zA-Z0-9_ ]+$/u', trim($_POST["name"]))) {
        $name_error = "O nome de usuário pode conter apenas letras, e sublinhados.";
    // Nome válido: guarda o valor tratado (sem espaços nas pontas)
    } else {
        $name = trim($_POST["name"]);
    }

    // Email validate
    if(empty(trim($_POST["email"]))) {
        $email_error = "Insira um Email válido.";
    } elseif(!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_error = "Insira um Email Válido";
    } else {
        $email = trim($_POST["email"]);
    }

    // Validador de senha
    if(empty(trim($_POST["password"]))) {
        $password_error = "Insira uma senha.";
    } elseif(strlen(trim($_POST["password"])) < 6) {
        $password_error = "A senha deve ter pelo menos 6 caracteres.";
    } else {
        $password = trim($_POST["password"]);
    }

    // Validador de cofirma senha
    if(empty(trim($_POST["confirm_password"]))) {
        $confirm_password_error = "Por favor, confirme a senha.";
    } else {
        $confirm_password = trim($_POST["confirm_password"]);
        if(empty($password_error) && ($password != $confirm_password)) {
            $confirm_password_error = "A senha não confere.";
        } 
    }

    if(empty($name_error) && empty($email_error) && empty($password_error) && empty($confirm_password_error)) {
        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";

        if($stmt = $pdo->prepare($sql)) {
            $stmt->bindParam(":name", $param_name, PDO::PARAM_STR);
            $stmt->bindParam(":email", $param_email, PDO::PARAM_STR);
            $stmt->bindParam(":password", $param_password, PDO::PARAM_STR);
        }

        $param_name     = $name;
        $param_email    = $email;
        $param_password = password_hash($password, PASSWORD_DEFAULT);

        if($stmt->execute()) {
            header("location: login.php");
        } else {
            echo "ALgo deu errado. Por favor tente novamente";
        }

        unset($stmt);
    }
}

unset($pdo);