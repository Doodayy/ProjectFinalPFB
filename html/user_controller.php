<?php
require_once __DIR__. '/../html/database.php';

function get_user_by_id($id) {
    $result = query("SELECT * FROM users WHERE id = $id");
    if (!$result || count($result) == 0) {
        return null;
    }
    return $res[0];
}

function get_user_by_email($email) {
    $result = query("SELECT * FROM users WHERE email = '$email'");
    if (!$result || count($result) == 0) {
        return null;
    }
    return $res[0];
}

function login($email, $password, $remember = false) {
    if (empty($email) || empty($password)) {
        return "All fields are required"
    }

    $user = get_user_by_email($email);
    id ($user == null) {
        return "Email not found";
    }

    if(!password_verify($password, $user["password"])) {
        return "Invalid Credential"
    }

    session_start();
    session_regenerate_id(true);
    $_SESSION["user_id"] = $user["id"];

    if ($remember) {
        setcookie("user_id", $user["id"],time() + 86400,"","",false,true);
    }

    header("location: index.php")
}

function logout() {
    if (session_start() != PHP_SESSION_ACTIVE) {
        session_start()
    }

    session_unset();
    session_destroy();
    setcookie("user_id", "",time() - 86400,"","",false,true);
    header("location: login.php");
    exit;
}

function register($username, $email, $phone_number, $password, $confirm_password) {
    if (empty($username) || empty($email) || empty($phone_number) || empty($password) || empty($confirm_password))
}