<?php
require_once __DIR__ . "/database.php";
define("DAYS", ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"]);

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

function get_doctor_by_id($id) {
    $id = (int) $id;

    $res = query("SELECT d.*, s.specialty_name
        FROM doctors d
        JOIN specialties s ON d.specialty_id = s.specialty_id
        WHERE d.doctor_id = $id");
    if (!$res || count($res) == 0) {
        return null;
    }
    return $res[0];
}

function get_schedules_by_doctor($doctor_id) {
    $doctor_id = (int) $doctor_id;

    $res = query("SELECT * FROM schedules
        WHERE doctor_id = $doctor_id
        ORDER BY FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), start_time");
    if (!$res || count($res) == 0) {
        return [];
    }
    return $res;
}

function validate_doctor($data, $id = 0) {
    $id = (int) $id;
    $name = trim($data["DoctorName"] ?? "");
    $fee = trim($data["ServiceFee"] ?? "");
    $rating = trim($data["Rating"] ?? "");
    $location = trim($data["Location"] ?? "");

    if ($name == "") {
        return "Doctor name must be filled";
    }
    if (strlen($name) > 100) {
        return "Doctor name must be at most 100 characters";
    }
    $safe_name = getDatabase()->real_escape_string($name);
    $res = query("SELECT doctor_id FROM doctors WHERE doctor_name = '$safe_name' AND doctor_id != $id");
    if (count($res) > 0) {
        return "Doctor name already exists";
    }

    $specialty_id = (int) ($data["Specialty"] ?? 0);
    $res = query("SELECT specialty_id FROM specialties WHERE specialty_id = $specialty_id");
    if (count($res) == 0) {
        return "Please select a specialty";
    }

    if (strlen(trim($data["Bio"] ?? "")) > 200) {
        return "Bio must be at most 200 characters";
    }

    if ($fee == "") {
        return "Service fee must be filled";
    }
    if (!is_numeric($fee) || $fee < 0) {
        return "Service fee must be numeric";
    }

    if (!is_numeric($rating) || $rating < 0 || $rating > 5) {
        return "Rating must be a number between 0 and 5";
    }

    if ($location == "" || strlen($location) > 150) {
        return "Location must be 1 - 150 characters";
    }

    foreach ($data["days"] ?? [] as $day) {
        $start = $data["start"][$day] ?? "";
        $end = $data["end"][$day] ?? "";

        if (!in_array($day, DAYS)) {
            return "Invalid day";
        }
        if (!preg_match('/^[0-9]{2}:[0-9]{2}$/', $start) || !preg_match('/^[0-9]{2}:[0-9]{2}$/', $end)) {
            return "Start and end time on $day must be filled";
        }
        if ($start >= $end) {
            return "End time on $day must be after the start time";
        }
    }
    return "";
}

function save_schedules($doctor_id, $data) {
    query("DELETE FROM schedules WHERE doctor_id = $doctor_id");

    foreach ($data["days"] ?? [] as $day) {
        $res = query("SELECT COALESCE(MAX(schedule_id), 0) + 1 AS id FROM schedules");
        $id = $res[0]["id"];
        $start = $data["start"][$day];
        $end = $data["end"][$day];

        query("INSERT INTO schedules (schedule_id, doctor_id, day_of_week, start_time, end_time)
            VALUES ($id, $doctor_id, '$day', '$start', '$end')");
    }
}

function save_doctor($data, $id = 0) {
    $id = (int) $id;

    $error = validate_doctor($data, $id);
    if ($error != "") {
        return $error;
    }

    $db = getDatabase();
    $name = $db->real_escape_string(trim($data["DoctorName"]));
    $bio = $db->real_escape_string(trim($data["Bio"] ?? ""));
    $location = $db->real_escape_string(trim($data["Location"]));
    $specialty_id = (int) $data["Specialty"];
    $fee = (float) $data["ServiceFee"];
    $rating = (float) $data["Rating"];

    if ($id == 0) {
        $res = query("SELECT COALESCE(MAX(doctor_id), 0) + 1 AS id FROM doctors");
        $id = $res[0]["id"];
        query("INSERT INTO doctors (doctor_id, doctor_name, specialty_id, bio, price_rate, rating, clinic_location)
            VALUES ($id, '$name', $specialty_id, '$bio', $fee, $rating, '$location')");
    } else {
        query("UPDATE doctors SET doctor_name = '$name', specialty_id = $specialty_id, bio = '$bio',
            price_rate = $fee, rating = $rating, clinic_location = '$location'
            WHERE doctor_id = $id");
    }

    save_schedules($id, $data);
    return "";
}

function delete_doctor($id) {
    $id = (int) $id;

    if (get_doctor_by_id($id) == null) {
        return "Doctor not found";
    }

    query("DELETE FROM doctors WHERE doctor_id = $id");
    return "";
}