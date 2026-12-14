<?php 
$title = "Login";
include __DIR__."/../components/header.php"
?>
    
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
    
<?php include __DIR__."/../components/footer.php" ?>