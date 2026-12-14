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
            <h1>Login</h1>

            <div class="FormContainer">
                <form id="Form">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="Email" >
                    <label for="password">Password</label>
                    <input type="password" id="password" name="Password" >
                    <button type="submit" id="buttonRegister" class="button1">Login</button>
                </form>
            </div>
        </section>
    </main>
    
    <footer>
        <p>DocHelp &copy; 2026</p>
    </footer>

</body>
</html>