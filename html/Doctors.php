<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors</title>
    <link rel="stylesheet" href="/css/Design.css">
</head>
<body>
    <header>
        <a class="LogoTitle" href="/html/Home.html">DocHelp</a>
        <div class="PageTitle">
            <a href="/html/Home.html">Home</a>
            <a href="/html/Doctors.html">Doctors</a>
        </div>
        <div class="navLinks">
            <a class="loginButton" href="/html/Login.html">Login</a>
            <a class="registerButton" href="/html/Register.html">Register</a>
        </div>
    </header>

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
                <a href="/html/Dprofile.html" class="button1">Doctor Details</a>
            </div>
            <div class="detailContainer">
                <h2>Theola</h2>
                <span> <b>Specialty : </b> Dental</span>
                <span> <b>Rating : </b> 4.5/5</span>
                <span> <b>Fee : </b> Rp.100.000</span>
                <p>I can fix teeth</p>
                <a href="/html/Dprofile.html" class="button1">Doctor Details</a>
            </div>
            <div class="detailContainer">
                <h2>Theola</h2>
                <span> <b>Specialty : </b> Dental</span>
                <span> <b>Rating : </b> 4.5/5</span>
                <span> <b>Fee : </b> Rp.100.000</span>
                <p>I can fix teeth</p>
                <a href="/html/Dprofile.html" class="button1">Doctor Details</a>
            </div>
        </section>

    </main>

    <footer>
        <p>DocHelp &copy; 2026</p>
    </footer>
</body>
</html>