<?php
require_once __DIR__ . "/database.php";

function get_specialty_by_id($id) {
    $id = (int) $id;

    $res = query("SELECT * FROM specialties WHERE specialty_id = $id");
    if (!$res || count($res) == 0) {
        return null;
    }
    return $res[0];
}

function validate_specialty($name, $id = 0) {
    $id = (int) $id;

    if ($name == "") {
        return "Specialty name must be filled";
    }
    if (strlen($name) > 80) {
        return "Specialty name must be at most 80 characters";
    }

    $safe_name = getDatabase()->real_escape_string($name);
    $res = query("SELECT specialty_id FROM specialties
        WHERE specialty_name = '$safe_name' AND specialty_id != $id");
    if ($res && count($res) > 0) {
        return "Specialty name already exists";
    }
    return "";
}

function add_specialty($name) {
    $name = trim($name);

    $error = validate_specialty($name);
    if ($error != "") {
        return $error;
    }

    $res = query("SELECT COALESCE(MAX(specialty_id), 0) + 1 AS id FROM specialties");
    $id = $res[0]["id"];
    $name = getDatabase()->real_escape_string($name);

    query("INSERT INTO specialties (specialty_id, specialty_name) VALUES ($id, '$name')");
    return "";
}

function update_specialty($id, $name) {
    $id = (int) $id;
    $name = trim($name);

    if (get_specialty_by_id($id) == null) {
        return "Specialty not found";
    }

    $error = validate_specialty($name, $id);
    if ($error != "") {
        return $error;
    }

    $name = getDatabase()->real_escape_string($name);
    query("UPDATE specialties SET specialty_name = '$name' WHERE specialty_id = $id");
    return "";
}

function delete_specialty($id) {
    $id = (int) $id;

    if (get_specialty_by_id($id) == null) {
        return "Specialty not found";
    }

    $used = query("SELECT doctor_id FROM doctors WHERE specialty_id = $id");
    if ($used && count($used) > 0) {
        return "Specialty is still used by a doctor";
    }

    query("DELETE FROM specialties WHERE specialty_id = $id");
    return "";
}