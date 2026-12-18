<?php
require_once "includes/auth.php";
require_role(ROLE_LIBRARIAN);

$page_title = "Διαχείριση Βιβλίων";
include "includes/header.php";
?>
<div class="box">
    <h2>Διαχείριση Βιβλίων</h2>
</div>
<?php include "includes/footer.php"; ?>