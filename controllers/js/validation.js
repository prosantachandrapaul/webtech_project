function showError(message) {
    document.getElementById("jsError").innerHTML = message;
    return false; 
}

function value(form, name) {
    return form.elements[name].value.trim();
}

function validEmail(email) {
    return /^\S+@\S+\.\S+$/.test(email);
}

function checkLogin(form) {
    if (!validEmail(value(form, "email"))) return showError("Enter a valid email.");
    if (form.elements["password"].value == "") return showError("Enter your password.");
    return true;
}

function checkRegister(form) {
    var password = form.elements["regPassword"].value;

    if (value(form, "regName") == "") return showError("Please enter your full name.");
    if (!validEmail(value(form, "regEmail"))) return showError("Enter a valid email.");
    if (password.length < 6) return showError("Password must be at least 6 characters.");
    if (password != form.elements["regConfirm"].value) return showError("Passwords do not match.");
    if (form.elements["regRole"].value == "") return showError("Please select a role.");
    return true;
}

function checkAccount(form) {
    var phone = value(form, "phone");

    if (value(form, "name") == "") return showError("Name is required.");
    if (!validEmail(value(form, "email"))) return showError("Enter a valid email.");
    if (phone != "" && !/^\+?[0-9]{11,14}$/.test(phone)) return showError("Enter a valid phone number.");
    return true;
}

function checkCategory(form) {
    if (value(form, "name") == "") return showError("Enter category name.");
    return true;
}
