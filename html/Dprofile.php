<?php
require_once __DIR__ . "/middleware.php";
require_once __DIR__ . "/doctor_controller.php";

$id = $_GET["id"] ?? 0;
$doctor = get_doctor_by_id($id);
$schedule_list = get_schedules_by_doctor($id);
$role = isset($curr_user) ? $curr_user["role"] : "guest";

$title = "Doctor Profile";

include __DIR__ . "/../components/header.php";
?>

    <main class="doctorProfileMain">
        <section class="doctorProfile">
            <h1>Doctor Profile</h1>

            <?php if ($doctor == null): ?>
                <p>Doctor not found.</p>
                <a href="Doctors.php" class="button1">Back to Doctors</a>
            <?php else: ?>
                <div class="profileContainer">
                    <h2><?= $doctor["doctor_name"] ?></h2>
                    <span> <b>Specialty : </b> <?= $doctor["specialty_name"] ?></span>
                    <span> <b>Rating : </b> <?= $doctor["rating"] ?>/5</span>
                    <span> <b>Fee : </b> Rp <?= number_format($doctor["price_rate"], 0, ",", ".") ?></span>
                    <span> <b>Location : </b> <?= $doctor["clinic_location"] ?></span>
                    <div class="baris3"><h4>Experience/Bio:</h4> <p><?= $doctor["bio"] ?></p></div>
                </div>

                <div class="scheduleContainer">
                    <h2>Practice Schedule</h2>
                    <table class="tableSchedule">
                        <thead>
                            <tr>
                                <th>Day</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($schedule_list) == 0): ?>
                                <tr><td colspan="3">No schedule yet.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($schedule_list as $schedule): ?>
                                <tr>
                                    <td><?= $schedule["day_of_week"] ?></td>
                                    <td><?= substr($schedule["start_time"], 0, 5) ?></td>
                                    <td><?= substr($schedule["end_time"], 0, 5) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($role == "guest"): ?>
                    <a href="Login.php" class="button1">Book Appointment</a>
                <?php elseif ($role == "member"): ?>
                    <a href="booking.php?sDoctor=<?= $doctor["doctor_id"] ?>" class="button1">Book Appointment</a>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>