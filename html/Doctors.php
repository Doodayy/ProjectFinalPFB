<?php
require_once __DIR__ . "/middleware.php";
require_once __DIR__ . "/doctor_controller.php";

$title = "Doctors";

$search = $_GET["findDoctor"] ?? "";
$specialty = $_GET["filterSpecialty"] ?? "";

$doctor_list = search_doctors($search, $specialty);
$specialty_list = get_all_specialties();

include __DIR__ . "/../components/header.php";
?>

    <main class="doctorMain">
        <section>
            <h1>Doctor Listing</h1>

            <form class="filterContainer" method="GET">
                <label for="findDoctor">Find Doctor Name</label>
                <input type="text" id="findDoctor" name="findDoctor" value="<?= $search ?>">
                <label for="filterSpecialty">Filter Specialty</label>
                <select id="filterSpecialty" name="filterSpecialty">
                    <option value="">All Specialty</option>
                    <?php foreach ($specialty_list as $s): ?>
                        <option value="<?= $s["specialty_id"] ?>" <?= $specialty == $s["specialty_id"] ? "selected" : "" ?>>
                            <?= $s["specialty_name"] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" id="buttonFilter" class="button1">Filter</button>
            </form>

            <?php if (count($doctor_list) == 0): ?>
                <p>Doctor not found.</p>
            <?php endif; ?>

            <?php foreach ($doctor_list as $doctor): ?>
                <div class="detailContainer">
                    <h2><?= $doctor["doctor_name"] ?></h2>
                    <span> <b>Specialty : </b> <?= $doctor["specialty_name"] ?></span>
                    <span> <b>Rating : </b> <?= $doctor["rating"] ?>/5</span>
                    <span> <b>Fee : </b> Rp <?= number_format($doctor["price_rate"], 0, ",", ".") ?></span>
                    <span> <b>Location : </b> <?= $doctor["clinic_location"] ?></span>
                    <p><?= $doctor["bio"] ?></p>
                    <a href="Dprofile.php?id=<?= $doctor["doctor_id"] ?>" class="button1">Doctor Details</a>
                </div>
            <?php endforeach; ?>
        </section>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>