function showErrors(errors) {
    var box = document.getElementById("js-errors");
    if (errors.length > 0) {
        box.innerHTML = "<ul><li>" + errors.join("</li><li>") + "</li></ul>";
        box.style.display = "block";
        return false;
    }
    box.style.display = "none";
    return true;
}

function isValidEmail(email) {
    var pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return pattern.test(email);
}

function validateRegister() {
    var errors = [];
    var username = document.getElementById("username").value.trim();
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var role = document.getElementById("role_id").value;
    var code = document.getElementById("code").value.trim();

    if (!/^[A-Za-z0-9_]{3,30}$/.test(username)) {
        errors.push("Το username πρέπει να έχει 3-30 χαρακτήρες (γράμματα, αριθμούς ή _).");
    }
    if (!isValidEmail(email)) {
        errors.push("Το email δεν είναι έγκυρο.");
    }
    if (password.length < 6) {
        errors.push("Ο κωδικός πρέπει να έχει τουλάχιστον 6 χαρακτήρες.");
    }
    if (role === "") {
        errors.push("Επιλέξτε ρόλο.");
    }
    if (code === "") {
        errors.push("Συμπληρώστε τον ειδικό κωδικό εγγραφής.");
    } else if (!/^[A-Za-z0-9]+$/.test(code)) {
        errors.push("Ο ειδικός κωδικός πρέπει να γράφεται με αγγλικούς χαρακτήρες (αλλάξτε το πληκτρολόγιο σε EN).");
    }
    return showErrors(errors);
}

function validateLogin() {
    var errors = [];
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;

    if (!isValidEmail(email)) {
        errors.push("Το email δεν είναι έγκυρο.");
    }
    if (password === "") {
        errors.push("Συμπληρώστε τον κωδικό.");
    }
    return showErrors(errors);
}
