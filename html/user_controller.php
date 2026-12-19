<?php
require_once __DIR__ . '/database.php';

function clean($text) {
    return getDatabase()->real_escape_string(trim($text));
}

function get_user_by_id($id) {
    $id = (int) $id;
    $result = query("SELECT * FROM users WHERE user_id = $id");
    if (!$result || count($result) == 0) {
        return null;
    }
    return $result[0];
}

function get_user_by_email($email) {
    $email = clean($email);
    $result = query("SELECT * FROM users WHERE email = '$email'");
    if (!$result || count($result) == 0) {
        return null;
    }
    return $result[0];
}

function get_next_user_id() {
    $result = query("SELECT COALESCE(MAX(user_id), 0) + 1 AS id FROM users");
    return $result[0]["id"];
}

function login($email, $password, $remember = false) {
    if (empty($email) || empty($password)) {
        return "All fields are required";
    }

    $user = get_user_by_email($email);
    if ($user == null) {
        return "Email not found";
    }

    if (!password_verify($password, $user["password"])) {
        return "Invalid Credential";
    }

    session_regenerate_id(true);
    $_SESSION["user_id"] = $user["user_id"];

    if ($remember) {
        setcookie("user_id", $user["user_id"], time() + 604800, "/", "", false, true);
    }

    header("Location: home.php");
    exit;
}

function logout() {
    session_unset();
    session_destroy();
    setcookie("user_id", "", time() - 3600, "/", "", false, true);
    header("Location: home.php");
    exit;
}

function register($name, $email, $phone_number, $password, $confirm_password, $role = 'member') {
    if (empty($name) || empty($email) || empty($phone_number) || empty($password) || empty($confirm_password)) {
        return "All fields are required";
    }

    if (!preg_match('/^[a-zA-Z]+$/', $name)) {
        return "Username must only contain letters";
    }
    if (count(query("SELECT user_id FROM users WHERE name = '" . clean($name) . "'")) > 0) {
        return "Username is already used";
    }

    if (!str_ends_with($email, "@gmail.com")) {
        return "Email must end with @gmail.com";
    }
    if (get_user_by_email($email) != null) {
        return "Email is already used";
    }

    if (!preg_match('/^[0-9]{10,13}$/', $phone_number)) {
        return "Phone number must be 10 - 13 digits";
    }

    if (strlen($password) < 8) {
        return "Password must be at least 8 characters";
    }
    if ($password != $confirm_password) {
        return "Confirm password must match with the Password";
    }

    $id = get_next_user_id();
    $name = clean($name);
    $email = clean($email);
    $phone_number = clean($phone_number);
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $res = query("INSERT INTO users (user_id, name, email, phone_number, password, role)
        VALUES ($id, '$name', '$email', '$phone_number', '$hash', '$role')");
    if (!$res) {
        return "Internal Server Error";
    }

    header("Location: Login.php");
    exit;
}