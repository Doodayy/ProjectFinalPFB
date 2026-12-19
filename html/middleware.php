<?php
require_once __DIR__ . "/user_controller.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function get_curr_user() {
    $id = $_SESSION["user_id"] ?? null;
    if (empty($id)) {
        $id = $_COOKIE["user_id"] ?? null;
        if (empty($id)) {
            return null;
        }
        $_SESSION["user_id"] = $id;
    }
    return get_user_by_id($id);
}

$curr_user = get_curr_user();

function require_guest() {
    global $curr_user;
    if (isset($curr_user)) {
        header("Location: home.php");
        exit;
    }
}

function require_login() {
    global $curr_user;
    if (!isset($curr_user)) {
        header("Location: Login.php");
        exit;
    }
}

function require_member() {
    global $curr_user;
    require_login();
    if ($curr_user["role"] != "member") {
        header("Location: home.php");
        exit;
    }
}

function require_admin() {
    global $curr_user;
    require_login();
    if ($curr_user["role"] != "admin") {
        header("Location: home.php");
        exit;
    }
}