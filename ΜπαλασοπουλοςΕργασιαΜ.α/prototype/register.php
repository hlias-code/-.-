<?php
require_once "includes/auth.php";
require_once "includes/db.php";

$codes = [
    ROLE_MEMBER => "MEMB2026",
    ROLE_LIBRARIAN => "LIBR2026"
];

$errors = [];
$username = "";
$email = "";
$role_id = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role_id = $_POST["role_id"];
    $code = $_POST["code"];

    if (!preg_match("/^[A-Za-z0-9_]{3,30}$/", $username)) {
        $errors[] = "Το username πρέπει να έχει 3-30 χαρακτήρες (γράμματα, αριθμούς ή _).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Το email δεν είναι έγκυρο.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Ο κωδικός πρέπει να έχει τουλάχιστον 6 χαρακτήρες.";
    }
    if ($role_id != ROLE_MEMBER && $role_id != ROLE_LIBRARIAN) {
        $errors[] = "Επιλέξτε έγκυρο ρόλο.";
    } elseif (!preg_match("/^[A-Za-z0-9]+$/", $code)) {
        $errors[] = "Ο ειδικός κωδικός πρέπει να γράφεται με αγγλικούς χαρακτήρες (αλλάξτε το πληκτρολόγιο σε EN).";
    } elseif ($code != $codes[$role_id]) {
        $errors[] = "Λάθος ειδικός κωδικός εγγραφής.";
    }

    if (count($errors) == 0) {
        $db = new Database();
        $conn = $db->connect();

        $email = $conn->real_escape_string($email);

        $sql = "SELECT user_id FROM users WHERE email = '$email' OR username = '$username'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $errors[] = "Το email ή το username χρησιμοποιείται ήδη.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password_hash, role_id)
                    VALUES ('$username', '$email', '$hash', $role_id)";
            if ($conn->query($sql) === TRUE) {
                $conn->close();
                header("Location: login.php?registered=1");
                exit;
            } else {
                $errors[] = "Σφάλμα βάσης: " . $conn->error;
            }
        }
        $conn->close();
    }
}

$page_title = "Εγγραφή";
include "includes/header.php";
?>
<div class="box form-box">
    <h2>Εγγραφή</h2>

    <?php if (count($errors) > 0) { ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $e) { echo "<li>" . clean($e) . "</li>"; } ?>
            </ul>
        </div>
    <?php } ?>
    <div id="js-errors" class="error-box" style="display:none;"></div>

    <form method="post" action="register.php" onsubmit="return validateRegister();">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?php echo clean($username); ?>">

        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?php echo clean($email); ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password">

        <label for="role_id">Ρόλος</label>
        <select id="role_id" name="role_id">
            <option value="">-- Επιλέξτε --</option>
            <option value="1" <?php if ($role_id == "1") echo "selected"; ?>>Μέλος</option>
            <option value="2" <?php if ($role_id == "2") echo "selected"; ?>>Βιβλιοθηκονόμος</option>
        </select>

        <label for="code">Ειδικός κωδικός εγγραφής</label>
        <input type="text" id="code" name="code">

        <button type="submit" class="btn">Εγγραφή</button>
    </form>
    <p>Έχετε ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
</div>
<script src="js/validate.js"></script>
<?php include "includes/footer.php"; ?>
