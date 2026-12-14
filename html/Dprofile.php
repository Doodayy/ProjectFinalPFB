<?php 
$title = "Doctor Profile";
include __DIR__."/../components/header.php"
?>

    <main class="doctorProfileMain">
        <section class="doctorProfile">
            <h1>Doctor Profile</h1>

            <div class="profileContainer">
                <h2>Alex</h2>
                <span> <b>Specialty : </b> General</span>
                <span> <b>Rating : </b> 5.0/5</span>
                <span> <b>Fee : </b> Rp. 50.000</span>
                <span> <b>Location : </b> Tangerang</span>
                <div class="baris3"><h4>Ecperience/Bio:</h4> <p>I can take care of anything!</p></div>
            </div>
            <div class="scheduleContainer">
                <h2>Practice Schedule</h2>
                <table class="tableSchedule">
                    <thead>
                        <th>Day</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Monday</td>
                            <td>09:00:00</td>
                            <td>17:00:00</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <a href="booking.php" class="button1">Book Appointment</a>
        </section>
    </main>
    
<?php include __DIR__."/../components/footer.php" ?>