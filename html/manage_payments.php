<?php
require_once __DIR__ . "/middleware.php";
require_once __DIR__ . "/payment_controller.php";
require_admin();

$title = "Manage Payments";
$error = "";
$success = $_GET["success"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = update_payment_status($_POST["id"], $_POST["status"]);

    if ($error == "") {
        header("Location: manage_payments.php?success=updated");
        exit;
    }
}

$payment_list = get_all_payments();

include __DIR__ . "/../components/header.php";
?>

    <main class="adminMain">
        <h1>Admin - Payment Verification</h1>

        <?php if ($error != ""): ?>
            <p class="error"><?= $error ?></p>
        <?php elseif ($success != ""): ?>
            <p class="success">Payment <?= htmlspecialchars($success) ?> successfully</p>
        <?php endif; ?>

        <table class="tableSchedule tableAppointment">
            <thead>
                <tr>
                    <th>ID Payment</th>
                    <th>Appointment</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Amount</th>
                    <th>Payment Proof</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($payment_list) == 0): ?>
                    <tr><td colspan="8">No payment yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($payment_list as $p): ?>
                    <tr>
                        <td><?= $p["payment_id"] ?></td>
                        <td>#<?= $p["appointment_id"] ?></td>
                        <td><?= htmlspecialchars($p["patient_name"]) ?></td>
                        <td><?= htmlspecialchars($p["doctor_name"]) ?></td>
                        <td>Rp <?= number_format($p["amount"], 0, ",", ".") ?></td>
                        <td><img src="../uploads/<?= $p["proof_image"] ?>" alt="Payment proof" class="proofImage"></td>
                        <td><?= ucfirst($p["status"]) ?></td>
                        <td>
                            <form class="tableActions" method="POST" action="manage_payments.php">
                                <input type="hidden" name="id" value="<?= $p["payment_id"] ?>">
                                <select name="status">
                                    <?php foreach (["pending", "approved", "rejected"] as $status): ?>
                                        <option value="<?= $status ?>" <?= $p["status"] == $status ? "selected" : "" ?>><?= ucfirst($status) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="save" class="saveButton">Save</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>