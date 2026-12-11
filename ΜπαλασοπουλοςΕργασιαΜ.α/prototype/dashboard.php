<?php
require_once "includes/auth.php";
require_login();

$page_title = "Dashboard";
include "includes/header.php";
?>
<div class="box">
    <h2>Καλώς ήρθες, <?php echo clean($_SESSION["username"]); ?>!</h2>
    <p>Ρόλος: <strong><?php echo role_name($_SESSION["role_id"]); ?></strong></p>
    <p>Επιλέξτε μία από τις παρακάτω σελίδες:</p>
    <div class="cards">
        <?php
        foreach (get_menu($_SESSION["role_id"]) as $file => $label) {
            if ($file != "dashboard.php") {
                echo "<a class='card' href='" . $file . "'>" . $label . "</a>";
            }
        }
        ?>
    </div>
</div>
<?php include "includes/footer.php"; ?>
