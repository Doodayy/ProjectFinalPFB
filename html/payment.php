<?php
require_once __DIR__ . "/middleware.php";
require_once __DIR__ . "/payment_controller.php";
require_member();

$detail = get_payment_detail($_GET["id"] ?? 0, $curr_user["user_id"]);
if ($detail == null) {
    header("Location: dashboard.php");
    exit;
}

$consultation_fee = $detail["price_rate"];
$total = $consultation_fee + ADMIN_FEE;
$can_pay = $detail["status"] != "canceled" && $detail["payment_status"] != "approved";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && $can_pay) {
    $error = pay($detail, $_POST["TransferAmount"] ?? "", $_FILES["PhotoProof"] ?? null);
    if ($error == "") {
        header("Location: dashboard.php");
        exit;
    }
}

$title = "Payment";

include __DIR__ . "/../components/header.php";
?>

    <main class="paymentMain">
        <section class="doctorFee">
            <h1>Payment Price</h1>

            <?php if ($error != ""): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>

            <div class="doctorFeeContainer">
                <h2>Fee Review</h2>
                <span> <b>Doctor : </b> <?= $detail["doctor_name"] ?></span>
                <span> <b>Date : </b> <?= $detail["appointment_date"] ?> <?= substr($detail["time_slot"], 0, 5) ?></span>
                <span> <b>Consultation Fee : </b> Rp <?= number_format($consultation_fee, 0, ",", ".") ?></span>
                <span> <b>Administration Fee : </b> Rp <?= number_format(ADMIN_FEE, 0, ",", ".") ?></span>
                <span> <b>Grand total : </b> Rp <?= number_format($total, 0, ",", ".") ?></span>
                <?php if ($detail["payment_status"] != null): ?>
                    <span> <b>Payment status : </b> <?= $detail["payment_status"] ?></span>
                <?php endif; ?>
            </div>

            <div class="paymentProofContainer">
                <?php if ($can_pay): ?>
                    <form id="paymentProofForm" method="POST" enctype="multipart/form-data">
                        <label for="transferAmount">Transfer amount</label>
                        <input type="number" name="TransferAmount" id="transferAmount">
                        <label for="photoProof">Upload Payment Proof (.jpg / .png)</label>
                        <input type="file" name="PhotoProof" id="photoProof">
                        <button type="submit" class="button1">Pay</button>
                    </form>
                <?php else: ?>
                    <p>This appointment does not need payment.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>