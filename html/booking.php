<?php 
$title = "Booking";
include __DIR__."/../components/header.php"
?>
    
    <main class="bookingMain">
        <section class="bDoctorContainer">
            <form id="bDoctorForm">
                <label for="sDoctor">Select Doctor</label>
                <select name="sDoctor" id="sDoctor">
                    <option value="howard">Howard</option>
                    <option value="alex">Alex</option>
                    <option value="theola">Theola</option>
                </select>
                <label for="bAppointmentDate">Date Appointment</label>
                <input type="date"id="bAppointmentDate" name="AppointmentDate">
                <button type="submit" id="slotsFilter" class="button1">Show Slots</button>
            </form>
        </section>
        <section class="bDoctorSlotsContainer">
            <form id="bDoctorSlotsForm">
                <label for="sSlots">Available Time Slots</label>
                <select name="sDoctor" id="sDoctor">
                    <option value="12.00">12.00</option>
                    <option value="11.00">11.00</option>
                    <option value="10.00">10.00</option>
                </select>
                <button type="submit" id="bBook" class="button1">Book Now</button>
            </form>
        </section>

    </main>
    
<?php include __DIR__."/../components/footer.php" ?>