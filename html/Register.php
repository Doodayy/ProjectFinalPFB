<?php 
$title = "Register";
include __DIR__."/../components/header.php"
?>
    
    <main>
        <section class="formMain">
            <h1>Register</h1>

            <div class="FormContainer">
                <form id="Form">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="Username" >
                    <label for="email">Email</label>
                    <input type="email" id="email" name="Email" >
                    <label for="phoneNum">Phone Number</label>
                    <input type="number" id="phoneNum" name="PhoneNumber" >
                    <label for="password">Password</label>
                    <input type="password" id="password" name="Password" >
                    <label for="confPassword">Confirm Password</label>
                    <input type="Password" id="confPassword" name="ConfirmPassword" >
                    <button type="submit" id="buttonRegister" class="button1">Register</button>
                </form>
            </div>
        </section>
    </main>
    
<?php include __DIR__."/../components/footer.php" ?>