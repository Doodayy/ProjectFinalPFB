<?php
require_once __DIR__ . "/middleware.php";
require_guest();

$title = "Register";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = register(
        $_POST["Username"],
        $_POST["Email"],
        $_POST["PhoneNumber"],
        $_POST["Password"],
        $_POST["ConfirmPassword"]
    );
}

include __DIR__ . "/../components/header.php";
?>

    <main>
        <section class="formMain">
            <h1>Register</h1>

            <div class="FormContainer">
                <?php if ($error != ""): ?>
                    <p class="error"><?= $error ?></p>
                <?php endif; ?>

                <form id="Form" method="POST">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="Username">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="Email">
                    <label for="phoneNum">Phone Number</label>
                    <input type="text" id="phoneNum" name="PhoneNumber">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="Password">
                    <label for="confPassword">Confirm Password</label>
                    <input type="password" id="confPassword" name="ConfirmPassword">
                    <button type="submit" id="buttonRegister" class="button1">Register</button>
                </form>
            </div>
        </section>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>