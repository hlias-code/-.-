<?php
require_once "includes/auth.php";
$page_title = "Αρχική";
$extra_head = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">';
include "includes/header.php";
?>
<section class="hero">
    <h1>Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη</h1>
    <p>Δανειστείτε βιβλία, κάντε κρατήσεις και ανακαλύψτε νέες ιστορίες.</p>
    <?php if (!isset($_SESSION["user_id"])) { ?>
        <a class="btn" href="login.php">Σύνδεση</a>
        <a class="btn btn-light" href="register.php">Εγγραφή</a>
    <?php } else { ?>
        <a class="btn" href="dashboard.php">Μετάβαση στο Dashboard</a>
    <?php } ?>
</section>

<section class="two-col">
    <div class="box">
        <h2>Σχετικά με εμάς</h2>
        <p>Η Δημοτική Βιβλιοθήκη λειτουργεί από το 1985 και διαθέτει χιλιάδες τίτλους
        σε λογοτεχνία, επιστήμες, ιστορία και παιδικά βιβλία. Είναι ανοιχτή σε όλους
        τους δημότες και προσφέρει ήσυχους χώρους μελέτης.</p>
        <h3>Ωράριο</h3>
        <ul>
            <li>Δευτέρα - Παρασκευή: 09:00 - 20:00</li>
            <li>Σάββατο: 10:00 - 14:00</li>
            <li>Κυριακή: Κλειστά</li>
        </ul>
        <h3>Διεύθυνση</h3>
        <p>Jumbo Πάτρας</p>
    </div>
    <div class="box">
        <img src="pictures/library.svg" alt="Η Δημοτική Βιβλιοθήκη">
    </div>
</section>

<section class="box">
    <h2>Πού βρισκόμαστε</h2>
    <div id="map"></div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="js/map.js"></script>
<?php include "includes/footer.php"; ?>