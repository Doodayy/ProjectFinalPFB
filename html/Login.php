<?php
require_once __DIR__ . "/middleware.php";
require_guest();

$title = "Login";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = login($_POST["Email"], $_POST["Password"], isset($_POST["remember"]));
}

include __DIR__ . "/../components/header.php";
?>

    <main>
        <section class="formMain">
            <h1>Login</h1>

            <div class="FormContainer">
                <?php if ($error != ""): ?>
                    <p class="error"><?= $error ?></p>
                <?php endif; ?>

                <form id="Form" method="POST">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="Email">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="Password">
                    <div><input type="checkbox" name="remember" style="height:auto"> Remember me</div>
                    <button type="submit" id="buttonRegister" class="button1">Login</button>
                </form>
            </div>
        </section>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>