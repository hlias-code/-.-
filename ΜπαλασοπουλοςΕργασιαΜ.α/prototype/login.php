<?php
require_once "includes/auth.php";
require_once "includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password == "") {
        $error = "Συμπληρώστε έγκυρο email και κωδικό.";
    } else {
        $db = new Database();
        $conn = $db->connect();

        $email = $conn->real_escape_string($email);
        $sql = "SELECT user_id, username, password_hash, role_id FROM users WHERE email = '$email'";
        $result = $conn->query($sql);
        $error = "Λάθος email ή κωδικός.";

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user["password_hash"])) {

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role_id"] = $user["role_id"];
                $conn->close();
                header("Location: dashboard.php");
                exit;
            }
        }
        $conn->close();
    }
}

$page_title = "Σύνδεση";
include "includes/header.php";
?>
<div class="box form-box">
    <h2>Σύνδεση</h2>

    <?php if (isset($_GET["registered"])) { ?>
        <div class="success-box">Η εγγραφή ολοκληρώθηκε! Μπορείτε να συνδεθείτε.</div>
    <?php } ?>
    <?php if ($error != "") { ?>
        <div class="error-box"><?php echo clean($error); ?></div>
    <?php } ?>
    <div id="js-errors" class="error-box" style="display:none;"></div>

    <form method="post" action="login.php" onsubmit="return validateLogin();">
        <label for="email">Email</label>
        <input type="text" id="email" name="email">

        <label for="password">Password</label>
        <input type="password" id="password" name="password">

        <button type="submit" class="btn">Σύνδεση</button>
    </form>
    <p>Δεν έχετε λογαριασμό; <a href="register.php">Εγγραφή</a></p>
</div>
<script src="js/validate.js"></script>
<?php include "includes/footer.php"; ?>
