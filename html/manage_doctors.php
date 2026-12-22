<?php
require_once __DIR__ . "/middleware.php";
require_once __DIR__ . "/doctor_controller.php";
require_admin();

$title = "Manage Doctors";
$error = "";
$success = $_GET["success"] ?? "";

$form = [
    "DoctorName" => "", "Specialty" => "", "Bio" => "", "ServiceFee" => "",
    "Rating" => "4.5", "Location" => "", "days" => [], "start" => [], "end" => []
];

$edit = isset($_GET["edit"]) ? get_doctor_by_id($_GET["edit"]) : null;
if ($edit != null) {
    $form["DoctorName"] = $edit["doctor_name"];
    $form["Specialty"] = $edit["specialty_id"];
    $form["Bio"] = $edit["bio"];
    $form["ServiceFee"] = $edit["price_rate"];
    $form["Rating"] = $edit["rating"];
    $form["Location"] = $edit["clinic_location"];

    foreach (get_schedules_by_doctor($edit["doctor_id"]) as $schedule) {
        $day = $schedule["day_of_week"];
        $form["days"][] = $day;
        $form["start"][$day] = substr($schedule["start_time"], 0, 5);
        $form["end"][$day] = substr($schedule["end_time"], 0, 5);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["delete"])) {
        $error = delete_doctor($_POST["id"]);
        $message = "deleted";
    } else {
        $error = save_doctor($_POST, $edit != null ? $edit["doctor_id"] : 0);
        $message = $edit != null ? "updated" : "added";
        $form = array_merge($form, ["days" => []], $_POST);
    }

    if ($error == "") {
        header("Location: manage_doctors.php?success=$message");
        exit;
    }
}

$doctor_list = get_all_doctors();
$specialty_list = get_all_specialties();

include __DIR__ . "/../components/header.php";
?>

    <main class="adminMain">
        <h1>Admin - Manage Doctors</h1>

        <?php if ($error != ""): ?>
            <p class="error"><?= $error ?></p>
        <?php elseif ($success != ""): ?>
            <p class="success">Doctor <?= htmlspecialchars($success) ?> successfully</p>
        <?php endif; ?>

        <form class="filterContainer" method="POST">
            <label for="doctorName">Doctor Name</label>
            <input type="text" id="doctorName" name="DoctorName" value="<?= htmlspecialchars($form["DoctorName"]) ?>">

            <label for="specialty">Specialty</label>
            <select id="specialty" name="Specialty">
                <option value="">-- Select Specialty --</option>
                <?php foreach ($specialty_list as $s): ?>
                    <option value="<?= $s["specialty_id"] ?>" <?= $form["Specialty"] == $s["specialty_id"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($s["specialty_name"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="bio">Bio</label>
            <textarea id="bio" name="Bio" rows="4"><?= htmlspecialchars($form["Bio"] ?? "") ?></textarea>

            <label for="serviceFee">Service Fee</label>
            <input type="text" id="serviceFee" name="ServiceFee" value="<?= htmlspecialchars($form["ServiceFee"]) ?>">

            <label for="rating">Rating (0-5)</label>
            <input type="text" id="rating" name="Rating" value="<?= htmlspecialchars($form["Rating"]) ?>">

            <label for="location">Clinic Location</label>
            <input type="text" id="location" name="Location" value="<?= htmlspecialchars($form["Location"]) ?>">

            <label>Practice Schedule</label>
            <table class="tableSchedule">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (DAYS as $day): ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="days[]" value="<?= $day ?>" <?= in_array($day, $form["days"]) ? "checked" : "" ?>>
                                <?= $day ?>
                            </td>
                            <td><input type="time" name="start[<?= $day ?>]" value="<?= htmlspecialchars($form["start"][$day] ?? "") ?>"></td>
                            <td><input type="time" name="end[<?= $day ?>]" value="<?= htmlspecialchars($form["end"][$day] ?? "") ?>"></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <button type="submit" name="save" class="button1"><?= $edit != null ? "Update" : "Add" ?> Doctor</button>
        </form>

        <table class="tableSchedule tableAppointment">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Doctor Name</th>
                    <th>Specialty</th>
                    <th>Fee</th>
                    <th>Rating</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($doctor_list as $doctor): ?>
                    <tr>
                        <td><?= $doctor["doctor_id"] ?></td>
                        <td><?= htmlspecialchars($doctor["doctor_name"]) ?></td>
                        <td><?= htmlspecialchars($doctor["specialty_name"]) ?></td>
                        <td>Rp <?= number_format($doctor["price_rate"], 0, ",", ".") ?></td>
                        <td><?= number_format($doctor["rating"], 1) ?></td>
                        <td><?= htmlspecialchars($doctor["clinic_location"]) ?></td>
                        <td>
                            <div class="tableActions">
                                <a href="manage_doctors.php?edit=<?= $doctor["doctor_id"] ?>" class="tableButton">Edit</a>
                                <form action="manage_doctors.php" method="POST">
                                    <input type="hidden" name="id" value="<?= $doctor["doctor_id"] ?>">
                                    <button type="submit" name="delete" class="deleteButton" onclick="return confirm('Delete this doctor?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>