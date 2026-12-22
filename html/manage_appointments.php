<?php
require_once __DIR__ . "/middleware.php";
require_once __DIR__ . "/appointment_controller.php";
require_admin();

$title = "Manage Appointments";
$error = "";
$success = $_GET["success"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["delete"])) {
        $error = delete_appointment($_POST["id"]);
        $message = "deleted";
    } else {
        $error = update_appointment_status($_POST["id"], $_POST["status"]);
        $message = "updated";
    }

    if ($error == "") {
        header("Location: manage_appointments.php?success=$message");
        exit;
    }
}

$appointment_list = get_all_appointments();

include __DIR__ . "/../components/header.php";
?>

    <main class="adminMain">
        <h1>Admin - Appointment List</h1>

        <?php if ($error != ""): ?>
            <p class="error"><?= $error ?></p>
        <?php elseif ($success != ""): ?>
            <p class="success">Appointment <?= htmlspecialchars($success) ?> successfully</p>
        <?php endif; ?>

        <table class="tableSchedule tableAppointment">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($appointment_list) == 0): ?>
                    <tr><td colspan="7">No appointment yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($appointment_list as $a): ?>
                    <tr>
                        <td><?= $a["appointment_id"] ?></td>
                        <td><?= htmlspecialchars($a["patient_name"]) ?></td>
                        <td><?= htmlspecialchars($a["doctor_name"]) ?></td>
                        <td><?= $a["appointment_date"] ?></td>
                        <td><?= substr($a["time_slot"], 0, 5) ?></td>
                        <td><?= ucfirst($a["status"]) ?></td>
                        <td>
                            <form class="tableActions" method="POST" action="manage_appointments.php">
                                <input type="hidden" name="id" value="<?= $a["appointment_id"] ?>">
                                <select name="status">
                                    <?php foreach (["waiting", "completed", "canceled"] as $status): ?>
                                        <option value="<?= $status ?>" <?= $a["status"] == $status ? "selected" : "" ?>><?= ucfirst($status) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update" class="saveButton">Update</button>
                                <button type="submit" name="delete" class="deleteButton" onclick="return confirm('Delete this appointment?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>