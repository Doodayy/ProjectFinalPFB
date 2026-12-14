<?php 
$title = "Doctors";
include __DIR__."/../components/header.php"
?>

    <main class="doctorMain">
        <section>
            <h1>Doctor Listing</h1>

            <div class="filterContainer">
                <label for="findDoctor">Find Doctor Name</label>
                <input type="text" id="findDoctor" name="findDoctor">
                <label for="filterSpecialty">Filter Specialty</label>
                <select id="filterSpecialty" name="filterSpecialty">
                    <option value="allSpecialty">All Specialty</option>
                </select>
                <button type="submit" id="buttonFilter" class="button1">Filter</button>
            </div>

            <div class="detailContainer">
                <h2>Theola</h2>
                <span> <b>Specialty : </b> Dental</span>
                <span> <b>Rating : </b> 4.5/5</span>
                <span> <b>Fee : </b> Rp.100.000</span>
                <p>I can fix teeth</p>
                <a href="Dprofile.php" class="button1">Doctor Details</a>
            </div>
            <div class="detailContainer">
                <h2>Theola</h2>
                <span> <b>Specialty : </b> Dental</span>
                <span> <b>Rating : </b> 4.5/5</span>
                <span> <b>Fee : </b> Rp.100.000</span>
                <p>I can fix teeth</p>
                <a href="Dprofile.php" class="button1">Doctor Details</a>
            </div>
            <div class="detailContainer">
                <h2>Theola</h2>
                <span> <b>Specialty : </b> Dental</span>
                <span> <b>Rating : </b> 4.5/5</span>
                <span> <b>Fee : </b> Rp.100.000</span>
                <p>I can fix teeth</p>
                <a href="Dprofile.php" class="button1">Doctor Details</a>
            </div>
        </section>

    </main>

<?php include __DIR__."/../components/footer.php" ?>