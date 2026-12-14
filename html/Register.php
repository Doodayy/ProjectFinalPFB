<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="/../css/Design.css">
</head>
<body>
    <?php include __DIR__."/../components/header.php"?>
    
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
    
    <footer>
        <p>DocHelp &copy; 2026</p>
    </footer>

</body>
</html>