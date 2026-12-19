<?php
define("UPLOAD_DIR", __DIR__ . "/../uploads/");
define("UPLOAD_MAX_SIZE", 2 * 1024 * 1024);

function upload_image($file) {
    $allowed = ["image/jpeg" => "jpg", "image/png" => "png"];

    if (!isset($file) || $file["error"] === UPLOAD_ERR_NO_FILE) {
        return ["error" => "Payment proof must be filled"];
    }
    if ($file["error"] !== UPLOAD_ERR_OK) {
        return ["error" => "Upload failed"];
    }
    if ($file["size"] > UPLOAD_MAX_SIZE) {
        return ["error" => "Image size must be at most 2 MB"];
    }

    $mime = mime_content_type($file["tmp_name"]);
    if (!isset($allowed[$mime])) {
        return ["error" => "Payment proof must be .jpg or .png"];
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }

    $name = uniqid() . "." . $allowed[$mime];
    if (!move_uploaded_file($file["tmp_name"], UPLOAD_DIR . $name)) {
        return ["error" => "Failed to save image"];
    }

    return ["name" => $name];
}

function delete_image($name) {
    $path = UPLOAD_DIR . basename($name);
    if ($name !== "" && is_file($path)) {
        unlink($path);
    }
}