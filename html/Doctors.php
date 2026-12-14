<?php
$title = "Doctors";
include __DIR__."/database.php";

$search      = trim($_GET['findDoctor'] ?? '');
$specialtyId = (int)($_GET['filterSpecialty'] ?? 0);

$specialties = query("SELECT specialty_id, specialty_name FROM specialties ORDER BY specialty_name");

$sql = "
    SELECT d.doctor_id, d.doctor_name, d.bio, d.price_rate, d.rating, s.specialty_name
    FROM doctors d
    JOIN specialties s ON d.specialty_id = s.specialty_id
    WHERE d.doctor_name LIKE ?
";
$types  = "s";
$params = ["%" . $search . "%"];

if ($specialtyId > 0) {
    $sql     .= " AND d.specialty_id = ?";
    $types   .= "i";
    $params[] = $specialtyId;
}
$sql .= " ORDER BY d.doctor_name";

$stmt = getDatabase()->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$doctors = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include __DIR__."/../components/header.php";
?>

    <main class="doctorMain">
        <section>
            <h1>Doctor Listing</h1>

            <form class="filterContainer" method="get">
                <label for="findDoctor">Find Doctor Name</label>
                <input type="text" id="findDoctor" name="findDoctor" value="<?= htmlspecialchars($search) ?>">

                <label for="filterSpecialty">Filter Specialty</label>
                <select id="filterSpecialty" name="filterSpecialty">
                    <option value="0">All Specialty</option>
                    <?php foreach ($specialties as $sp): ?>
                        <option value="<?= (int)$sp['specialty_id'] ?>" <?= $sp['specialty_id'] == $specialtyId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sp['specialty_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" id="buttonFilter" class="button1">Filter</button>
            </form>

            <?php if (empty($doctors)): ?>
                <p>No doctors found.</p>
            <?php endif; ?>

            <?php foreach ($doctors as $doctor): ?>
                <div class="detailContainer">
                    <h2><?= htmlspecialchars($doctor['doctor_name']) ?></h2>
                    <span> <b>Specialty : </b> <?= htmlspecialchars($doctor['specialty_name']) ?></span>
                    <span> <b>Rating : </b> <?= number_format($doctor['rating'], 1) ?>/5</span>
                    <span> <b>Fee : </b> Rp.<?= number_format($doctor['price_rate'], 0, ',', '.') ?></span>
                    <p><?= htmlspecialchars($doctor['bio'] ?? '') ?></p>
                    <a href="Dprofile.php?id=<?= (int)$doctor['doctor_id'] ?>" class="button1">Doctor Details</a>
                </div>
            <?php endforeach; ?>
        </section>
    </main>

<?php include __DIR__."/../components/footer.php" ?>