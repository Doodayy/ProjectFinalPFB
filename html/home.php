<?php
$title = "Home";
include __DIR__."/database.php";

$doctors = query("
    SELECT d.doctor_id, d.doctor_name, d.price_rate, d.rating, d.clinic_location, s.specialty_name
    FROM doctors d
    JOIN specialties s ON d.specialty_id = s.specialty_id
    ORDER BY d.rating DESC
    LIMIT 3
");

include __DIR__."/../components/header.php";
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