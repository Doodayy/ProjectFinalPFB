<?php
require_once __DIR__ . "/database.php";

function get_all_doctors() {
    $res = query("SELECT d.*, s.specialty_name
        FROM doctors d
        JOIN specialties s ON d.specialty_id = s.specialty_id
        ORDER BY d.doctor_name");
    if (!$res || count($res) == 0) {
        return [];
    }
    return $res;
}

function search_doctors($search, $specialty_id = "") {
    $search = getDatabase()->real_escape_string(trim($search));

    $sql = "SELECT d.*, s.specialty_name
        FROM doctors d
        JOIN specialties s ON d.specialty_id = s.specialty_id
        WHERE d.doctor_name LIKE '%$search%'";

    if ($specialty_id != "") {
        $specialty_id = (int) $specialty_id;
        $sql .= " AND d.specialty_id = $specialty_id";
    }

    $res = query($sql . " ORDER BY d.doctor_name");
    if (!$res || count($res) == 0) {
        return [];
    }
    return $res;
}

function get_all_specialties() {
    $res = query("SELECT * FROM specialties ORDER BY specialty_name");
    if (!$res || count($res) == 0) {
        return [];
    }
    return $res;
}

function get_random_doctors($limit) {
    $limit = (int) $limit;

    $res = query("SELECT d.*, s.specialty_name
        FROM doctors d
        JOIN specialties s ON d.specialty_id = s.specialty_id
        ORDER BY RAND()
        LIMIT $limit");
    if (!$res || count($res) == 0) {
        return [];
    }
    return $res;
}