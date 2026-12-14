<?php
$title = "Doctor Profile";
include __DIR__."/database.php";

$id = (int)($_GET['id'] ?? 0);

$result = query("
    SELECT d.*, s.specialty_name
    FROM doctors d
    JOIN specialties s ON d.specialty_id = s.specialty_id
    WHERE d.doctor_id = $id
");
$doctor = $result[0] ?? null;

$schedules = query("
    SELECT day_of_week, start_time, end_time
    FROM schedules
    WHERE doctor_id = $id
    ORDER BY FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')
");

include __DIR__."/../components/header.php";
?>

    <main class="doctorProfileMain">
        <section class="doctorProfile">
            <h1>Doctor Profile</h1>

            <?php if (!$doctor): ?>
                <p>Doctor not found.</p>
                <a href="Doctors.php" class="button1">Back to Doctors</a>
            <?php else: ?>
                <div class="profileContainer">
                    <h2><?= htmlspecialchars($doctor['doctor_name']) ?></h2>
                    <span> <b>Specialty : </b> <?= htmlspecialchars($doctor['specialty_name']) ?></span>
                    <span> <b>Rating : </b> <?= number_format($doctor['rating'], 1) ?>/5</span>
                    <span> <b>Fee : </b> Rp.<?= number_format($doctor['price_rate'], 0, ',', '.') ?></span>
                    <span> <b>Location : </b> <?= htmlspecialchars($doctor['clinic_location']) ?></span>
                    <div class="baris3"><h4>Experience/Bio:</h4> <p><?= htmlspecialchars($doctor['bio'] ?? '-') ?></p></div>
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
                            <?php if (empty($schedules)): ?>
                                <tr><td colspan="3">No schedule yet.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($schedules as $sc): ?>
                                <tr>
                                    <td><?= htmlspecialchars($sc['day_of_week']) ?></td>
                                    <td><?= substr($sc['start_time'], 0, 5) ?></td>
                                    <td><?= substr($sc['end_time'], 0, 5) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <a href="booking.php?id=<?= $id ?>" class="button1">Book Appointment</a>
            <?php endif; ?>
        </section>
    </main>

<?php include __DIR__."/../components/footer.php" ?>