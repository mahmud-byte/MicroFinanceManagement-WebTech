alert("FILL UP THE FORM ASAP!");
function checkFirstName() {
    let fname = document.getElementById("firstname").value;

    if (fname.length < 5) {
        document.getElementById("firstnameMessage").innerHTML =
            "First Name must contain at least 5 characters.";
    } else {
        document.getElementById("firstnameMessage").innerHTML = "";
    }
}

function checkLastName() {
    let lname = document.getElementById("lastname").value;

    if (lname.length < 5) {
        document.getElementById("lastnameMessage").innerHTML =
            "Last Name must contain at least 5 characters.";
    } else {
        document.getElementById("lastnameMessage").innerHTML = "";
    }
}

function checkPhone() {
    let phone = document.getElementById("phone").value;

    if (!/^01[0-9]{9}$/.test(phone)) {
        document.getElementById("phoneMessage").innerHTML =
            "Phone must start with 01 and contain 11 digits.";
    } else {
        document.getElementById("phoneMessage").innerHTML = "";
    }
}

function checkEmail() {
    let email = document.getElementById("email").value;

    if (!email.includes("@")) {
        document.getElementById("emailMessage").innerHTML =
            "Email must contain @.";
    } else {
        document.getElementById("emailMessage").innerHTML = "";
    }
}

function checkUsername() {
    let username = document.getElementById("username").value;

    if (!/[0-9]/.test(username)) {
        document.getElementById("usernameMessage").innerHTML =
            "Username must contain at least one number.";
    } else {
        document.getElementById("usernameMessage").innerHTML = "";
    }
}

function checkPassword() {
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm_password").value;

    if (password == "") {
        document.getElementById("passwordMessage").innerHTML =
            "Password is required.";
    } else {
        document.getElementById("passwordMessage").innerHTML = "";
    }

    if (confirmPassword != "" && password != confirmPassword) {
        document.getElementById("confirmPasswordMessage").innerHTML =
            "Passwords do not match.";
    } else {
        document.getElementById("confirmPasswordMessage").innerHTML = "";
    }
}

function validateForm() {

    checkFirstName();
    checkLastName();
    checkPhone();
    checkEmail();
    checkUsername();
    checkPassword();

    if (
        document.getElementById("firstname").value.length < 5 ||
        document.getElementById("lastname").value.length < 5 ||
        !/^01[0-9]{9}$/.test(document.getElementById("phone").value) ||
        !document.getElementById("email").value.includes("@") ||
        !/[0-9]/.test(document.getElementById("username").value) ||
        document.getElementById("password").value == "" ||
        document.getElementById("password").value !=
        document.getElementById("confirm_password").value
    ) {
        return false;
    }

    document.getElementById("successMessage").innerHTML =
        "All validations passed successfully!";

    return false;
}