<?php
require_once "includes/auth.php";
require_role(ROLE_MEMBER);

$page_title = "Κατάλογος Βιβλίων";
include "includes/header.php";
?>
<div class="box">
    <h2>Κατάλογος Βιβλίων</h2>
</div>
<?php include "includes/footer.php"; ?>
