<?php 
$title = "Payment";
include __DIR__."/../components/header.php"
?>

    <main class="paymentMain">
        <section class="doctorFee">
            <h1>Payment Price</h1>

            <div class="doctorFeeContainer">
                <h2>Fee Review</h2>
                <span> <b>Doctor : </b> Alex</span>
                <span> <b>Consultation Fee : </b> Rp 50.000</span>
                <span> <b>Administration Fee : </b> Rp 10.000</span>
                <span> <b>Grand total : </b> Rp 60.000</span>
            </div>
            <div class="paymentProofContainer">
            <form id="paymentProofForm">
                <label for="transferAmount">Transfer amount</label>
                <input type="number" name="Transfer Amount" id="transferAmount">
                <label for="photoProof">Upload Payment Proof (.jpeg / .png)</label>
                <input type="file" name="PhotoProof" id="photoProof">
            </form>
            </div>

        </section>
    </main>
    
<?php include __DIR__."/../components/footer.php" ?>