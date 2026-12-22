<?php
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/functions.php";

define("ADMIN_FEE", 10000);

function get_payment_detail($appointment_id, $user_id) {
    $appointment_id = (int) $appointment_id;
    $user_id = (int) $user_id;

    $res = query("SELECT a.*, d.doctor_name, d.price_rate,
            p.payment_id, p.proof_image, p.status AS payment_status
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.doctor_id
        LEFT JOIN payments p ON a.appointment_id = p.appointment_id
        WHERE a.appointment_id = $appointment_id AND a.user_id = $user_id");
    if (!$res || count($res) == 0) {
        return null;
    }
    return $res[0];
}

function pay($detail, $amount, $file) {
    $amount = trim($amount);
    if ($amount === "") {
        return "Transfer amount must be filled";
    }
    if (!is_numeric($amount) || $amount < 0) {
        return "Transfer amount must be numeric";
    }
    if ($amount > 999999999) {
        return "Transfer amount is too large";
    }

    $upload = upload_image($file);
    if (isset($upload["error"])) {
        return $upload["error"];
    }

    $name = $upload["name"];
    $amount = (float) $amount;
    $appointment_id = (int) $detail["appointment_id"];

    if ($detail["payment_id"] != null) {
        $payment_id = (int) $detail["payment_id"];
        query("UPDATE payments SET amount = $amount, proof_image = '$name', status = 'pending'
            WHERE payment_id = $payment_id");
        delete_image($detail["proof_image"]);
    } else {
        $res = query("SELECT COALESCE(MAX(payment_id), 0) + 1 AS id FROM payments");
        $payment_id = $res[0]["id"];
        query("INSERT INTO payments (payment_id, appointment_id, amount, proof_image, status)
            VALUES ($payment_id, $appointment_id, $amount, '$name', 'pending')");
    }

    return "";
}

function get_all_payments() {
    $res = query("SELECT p.*, u.name AS patient_name, d.doctor_name
        FROM payments p
        JOIN appointments a ON p.appointment_id = a.appointment_id
        JOIN users u ON a.user_id = u.user_id
        JOIN doctors d ON a.doctor_id = d.doctor_id
        ORDER BY p.payment_id");
    if (!$res || count($res) == 0) {
        return [];
    }
    return $res;
}

function update_payment_status($id, $status) {
    $id = (int) $id;

    if (!in_array($status, ["pending", "approved", "rejected"])) {
        return "Invalid payment status";
    }

    query("UPDATE payments SET status = '$status' WHERE payment_id = $id");
    return "";
}