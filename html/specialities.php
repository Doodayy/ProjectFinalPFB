<?php
require_once __DIR__ . "/middleware.php";
require_once __DIR__ . "/doctor_controller.php";
require_once __DIR__ . "/speciality_controller.php";
require_admin();

$title = "Manage Specialties";
$error = "";
$success = $_GET["success"] ?? "";

$edit = isset($_GET["edit"]) ? get_specialty_by_id($_GET["edit"]) : null;
$name = $edit != null ? $edit["specialty_name"] : "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["delete"])) {
        $error = delete_specialty($_POST["id"]);
        $message = "deleted";
    } else {
        $name = $_POST["SpecialtyName"] ?? "";
        if ($edit != null) {
            $error = update_specialty($edit["specialty_id"], $name);
            $message = "updated";
        } else {
            $error = add_specialty($name);
            $message = "added";
        }
    }

    if ($error == "") {
        header("Location: specialties.php?success=$message");
        exit;
    }
}

$specialty_list = get_all_specialties();

include __DIR__ . "/../components/header.php";
?>

    <main class="adminMain">
        <h1>Admin - Manage Specialties</h1>

        <?php if ($error != ""): ?>
            <p class="error"><?= $error ?></p>
        <?php elseif ($success != ""): ?>
            <p class="success">Specialty <?= htmlspecialchars($success) ?> successfully</p>
        <?php endif; ?>

        <form class="filterContainer" method="POST">
            <label for="specialtyName">Specialty Name</label>
            <input type="text" id="specialtyName" name="SpecialtyName" value="<?= htmlspecialchars($name) ?>">
            <button type="submit" name="save" class="button1"><?= $edit != null ? "Update" : "Add" ?> Specialty</button>
        </form>

        <table class="tableSchedule tableAppointment">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Specialty Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($specialty_list as $s): ?>
                    <tr>
                        <td><?= $s["specialty_id"] ?></td>
                        <td><?= htmlspecialchars($s["specialty_name"]) ?></td>
                        <td>
                            <div class="tableActions">
                                <a href="specialties.php?edit=<?= $s["specialty_id"] ?>" class="tableButton">Edit</a>
                                <form action="specialties.php" method="POST">
                                    <input type="hidden" name="id" value="<?= $s["specialty_id"] ?>">
                                    <button type="submit" name="delete" class="deleteButton" onclick="return confirm('Delete this specialty?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

<?php include __DIR__ . "/../components/footer.php"; ?>