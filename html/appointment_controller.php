<?php
require_once __DIR__ . "/database.php";

date_default_timezone_set("Asia/Jakarta");

function validate_booking_date($doctor_id, $date) {
    $doctor_id = (int) $doctor_id;
    $doctor = query("SELECT doctor_id FROM doctors WHERE doctor_id = $doctor_id");
    if (!$doctor || count($doctor) == 0) {
        return "Please select a doctor";
    }

    $check = DateTime::createFromFormat("Y-m-d", $date);
    if (!$check || $check->format("Y-m-d") != $date) {
        return "Date appointment must be filled";
    }

    if ($date < date("Y-m-d")) {
        return "Date appointment must be today or in the future";
    }

    return "";
}

function get_doctor_slots($doctor_id, $date) {
    $doctor_id = (int) $doctor_id;
    $day = date("l", strtotime($date));

    $schedules = query("SELECT start_time, end_time FROM schedules
        WHERE doctor_id = $doctor_id AND day_of_week = '$day'
        ORDER BY start_time");
    if (!$schedules) {
        return [];
    }

    $booked = [];
    $booked_res = query("SELECT time_slot FROM appointments
        WHERE doctor_id = $doctor_id AND appointment_date = '$date' AND status != 'canceled'");
    foreach ($booked_res as $b) {
        $booked[] = substr($b["time_slot"], 0, 5);
    }

    $slots = [];
    foreach ($schedules as $s) {
        $time = strtotime($date . " " . $s["start_time"]);
        $end = strtotime($date . " " . $s["end_time"]);

        while ($time + 3600 <= $end) {
            $slot = date("H:i", $time);
            if ($time > time() && !in_array($slot, $booked)) {
                $slots[] = $slot;
            }
            $time += 3600;
        }
    }
    return $slots;
}

function create_appointment($user_id, $doctor_id, $date, $time) {
    $user_id = (int) $user_id;
    $doctor_id = (int) $doctor_id;

    $res = query("SELECT COALESCE(MAX(appointment_id), 0) + 1 AS id FROM appointments");
    $id = $res[0]["id"];

    query("INSERT INTO appointments (appointment_id, user_id, doctor_id, appointment_date, time_slot, status)
        VALUES ($id, $user_id, $doctor_id, '$date', '$time:00', 'waiting')");

    return $id;
}

function get_appointments_by_user($user_id) {
    $user_id = (int) $user_id;

    $res = query("SELECT a.appointment_id, a.appointment_date, a.time_slot,
            a.status AS appointment_status, d.doctor_name, p.status AS payment_status
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.doctor_id
        LEFT JOIN payments p ON p.appointment_id = a.appointment_id
        WHERE a.user_id = $user_id
        ORDER BY a.appointment_date DESC, a.time_slot DESC");
    if (!$res || count($res) == 0) {
        return [];
    }
    return $res;
}

function get_all_appointments() {
    $res = query("SELECT a.*, u.name AS patient_name, d.doctor_name
        FROM appointments a
        JOIN users u ON a.user_id = u.user_id
        JOIN doctors d ON a.doctor_id = d.doctor_id
        ORDER BY a.appointment_id");
    if (!$res || count($res) == 0) {
        return [];
    }
    return $res;
}

function update_appointment_status($id, $status) {
    $id = (int) $id;

    if (!in_array($status, ["waiting", "completed", "canceled"])) {
        return "Invalid appointment status";
    }

    query("UPDATE appointments SET status = '$status' WHERE appointment_id = $id");
    return "";
}

function delete_appointment($id) {
    $id = (int) $id;

    query("DELETE FROM appointments WHERE appointment_id = $id");
    return "";
}