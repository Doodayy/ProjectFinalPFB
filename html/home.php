<?php
require_once __DIR__ . "/middleware.php";
require_once __DIR__ . "/doctor_controller.php";

$title = "Home";
$doctors = get_random_doctors(3);

include __DIR__ . "/../components/header.php";
?>

    <main>
        <section class="HeroHome">
            <h1>DocHelp - Doctor Appointment Booking</h1>
            <p>Meet some of our doctors!</p>

            <div class="artikelContainer">
                <?php foreach ($doctors as $doctor): ?>
                    <?php include __DIR__."/../components/doctorCard.php"; ?>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

<?php include __DIR__."/../components/footer.php" ?>