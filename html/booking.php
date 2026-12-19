<?php
require_once __DIR__ . "/middleware.php";
require_once __DIR__ . "/doctor_controller.php";
require_once __DIR__ . "/appointment_controller.php";
require_member();

$title = "Appointment Booking";
$error = "";
$slots = [];

$input = $_SERVER["REQUEST_METHOD"] == "POST" ? $_POST : $_GET;
$doctor_id = $input["sDoctor"] ?? "";
$date = $input["AppointmentDate"] ?? "";
$searched = isset($_GET["show"]) || $_SERVER["REQUEST_METHOD"] == "POST";

if ($searched) {
    $error = validate_booking_date($doctor_id, $date);

    if ($error == "") {
        $slots = get_doctor_slots($doctor_id, $date);
        if (count($slots) == 0) {
            $error = "No available time slot on this day";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $error == "") {
    $time = $_POST["slot"] ?? "";

    if (!in_array($time, $slots)) {
        $error = "Please select an available time slot";
    } else {
        $id = create_appointment($curr_user["user_id"], $doctor_id, $date, $time);
        header("Location: payment.php?id=$id");
        exit;
    }
}

$doctor_list = get_all_doctors();

include __DIR__ . "/../components/header.php";
?>

    <main class="bookingMain">
        <?php if ($error != ""): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <section class="bDoctorContainer">
            <form id="bDoctorForm" method="GET">
                <label for="sDoctor">Select Doctor</label>
                <select name="sDoctor" id="sDoctor">
                    <?php foreach ($doctor_list as $d): ?>
                        <option value="<?= $d["doctor_id"] ?>" <?= $doctor_id == $d["doctor_id"] ? "selected" : "" ?>>
                            <?= $d["doctor_name"] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="bAppointmentDate">Date Appointment</label>
                <input type="date" id="bAppointmentDate" name="AppointmentDate" value="<?= $date ?>">
                <button type="submit" name="show" id="slotsFilter" class="button1">Show Slots</button>
            </form>
        </section>
        <section class="bDoctorSlotsContainer">
            <form id="bDoctorSlotsForm" method="POST">
                <input type="hidden" name="sDoctor" value="<?= $doctor_id ?>">
                <input type="hidden" name="AppointmentDate" value="<?= $date ?>">
                <label for="sSlots">Available Time Slots</label>
                <select name="slot" id="sSlots">
                    <?php foreach ($slots as $slot): ?>
                        <option value="<?= $slot ?>"><?= $slot ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" id="bBook" class="button1">Book Now</button>
            </form>
        </section>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>