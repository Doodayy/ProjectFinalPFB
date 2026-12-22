<?php
require_once __DIR__ . "/middleware.php";
require_once __DIR__ . "/appointment_controller.php";
require_member();

$title = "Patient Dashboard";
$appointment_list = get_appointments_by_user($curr_user["user_id"]);

include __DIR__ . "/../components/header.php";
?>

    <main class="dashboardMain">
        <section>
            <h1>Patient Dashboard</h1>

            <?php if (count($appointment_list) == 0): ?>
                <p>You have no appointment yet.</p>
            <?php else: ?>
                <table class="tableSchedule tableAppointment">
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Consultation Status</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appointment_list as $appointment): ?>
                            <tr>
                                <td><?= $appointment["doctor_name"] ?></td>
                                <td><?= $appointment["appointment_date"] ?></td>
                                <td><?= substr($appointment["time_slot"], 0, 5) ?></td>
                                <td><?= ucfirst($appointment["appointment_status"]) ?></td>
                                <td><?= ucwords($appointment["payment_status"] ?? "not paid") ?></td>
                                <td>
                                    <?php if ($appointment["appointment_status"] == "canceled" || $appointment["payment_status"] == "approved"): ?>
                                        -
                                    <?php else: ?>
                                        <a href="payment.php?id=<?= $appointment["appointment_id"] ?>" class="tableButton">Pay / Update Proof</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>