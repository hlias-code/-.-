<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo clean($page_title); ?> - Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css">
    <?php if (isset($extra_head)) { echo $extra_head; } ?>
</head>
<body>
<header>
    <div class="logo">📚 Δημοτική Βιβλιοθήκη</div>
    <nav>
        <?php
        if (isset($_SESSION["user_id"])) {

            foreach (get_menu($_SESSION["role_id"]) as $file => $label) {
                echo "<a href='" . $file . "'>" . $label . "</a>";
            }
            echo "<a href='logout.php'>Αποσύνδεση</a>";
        } else {
            echo "<a href='index.php'>Αρχική</a>";
            echo "<a href='login.php'>Σύνδεση</a>";
            echo "<a href='register.php'>Εγγραφή</a>";
        }
        ?>
    </nav>
</header>
<main>
