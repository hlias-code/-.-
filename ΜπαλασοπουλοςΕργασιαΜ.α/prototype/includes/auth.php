<?php

session_start();

define("ROLE_MEMBER", 1);
define("ROLE_LIBRARIAN", 2);

function clean($text) {
    return filter_var($text, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
}

function role_name($role_id) {
    if ($role_id == ROLE_LIBRARIAN) {
        return "Βιβλιοθηκονόμος";
    }
    return "Μέλος";
}

function get_menu($role_id) {
    if ($role_id == ROLE_LIBRARIAN) {
        return [
            "dashboard.php" => "Αρχική",
            "lib_books.php" => "Διαχείριση Βιβλίων",
            "lib_loans.php" => "Δανεισμοί",
            "lib_users.php" => "Μέλη"
        ];
    }
    return [
        "dashboard.php" => "Αρχική",
        "member_books.php" => "Κατάλογος Βιβλίων",
        "member_reservations.php" => "Οι Κρατήσεις μου",
        "member_loans.php" => "Οι Δανεισμοί μου"
    ];
}

function require_login() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

function require_role($role_id) {
    require_login();
    if ($_SESSION["role_id"] != $role_id) {
        $page_title = "Forbidden Action";
        include "includes/header.php";
        echo "<div class='box error-box'><h2>Forbidden Action</h2>";
        echo "<p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>";
        echo "<p><a href='dashboard.php'>Επιστροφή στο dashboard</a></p></div>";
        include "includes/footer.php";
        exit;
    }
}
