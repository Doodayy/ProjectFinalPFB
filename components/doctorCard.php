<article class="artikelDetail">
    <h3><?= htmlspecialchars($doctor['doctor_name']) ?></h3>
    <span> <b>Specialty : </b> <?= htmlspecialchars($doctor['specialty_name']) ?></span>
    <span> <b>Rating : </b> <?= number_format($doctor['rating'], 1) ?>/5</span>
    <span> <b>Fee : </b> Rp.<?= number_format($doctor['price_rate'], 0, ',', '.') ?></span>
    <span> <b>Location : </b> <?= htmlspecialchars($doctor['clinic_location']) ?></span>
    <a class="articleButton" href="Dprofile.php?id=<?= (int)$doctor['doctor_id'] ?>">View Profile</a>
</article>