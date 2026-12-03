
function checkFirstName() {
    let fname = document.getElementById("firstname").value;

    if (fname.length == 0 || fname.length > 10) {
        document.getElementById("firstnameMessage").innerHTML =
            "First Name must be 1-10 characters long.";
    } else {
        document.getElementById("firstnameMessage").innerHTML = "";
    }
}

function checkLastName() {
    let lname = document.getElementById("lastname").value;

    if (lname.length == 0 || lname.length > 10) {
        document.getElementById("lastnameMessage").innerHTML =
            "Last Name must be 1-10 characters long.";
    } else {
        document.getElementById("lastnameMessage").innerHTML = "";
    }
}

function checkPhone() {
    let phone = document.getElementById("phone").value;

    if (!/^[0-9]{11}$/.test(phone)) {
        document.getElementById("phoneMessage").innerHTML =
            "Phone number must contain exactly 11 digits.";
    } else {
        document.getElementById("phoneMessage").innerHTML = "";
    }
}

function checkEmail() {
    let email = document.getElementById("email").value;

    if (!/^[^\s@]+@[^\s@]+\.[a-zA-Z]{2,}$/.test(email)) {
        document.getElementById("emailMessage").innerHTML =
            "Enter a valid email, e.g. example@gmail.com.";
    } else {
        document.getElementById("emailMessage").innerHTML = "";
    }
}

function checkUsername() {
    let username = document.getElementById("username").value;

    if (username.length == 0 || username.includes(" ")) {
        document.getElementById("usernameMessage").innerHTML =
            "Username is required and must not contain spaces.";
    } else {
        document.getElementById("usernameMessage").innerHTML = "";
    }
}

function validateForm() {
    checkFirstName();
    checkLastName();
    checkPhone();
    checkEmail();
    checkUsername();

    let valid = true;

    if (document.getElementById("firstname").value.length == 0 ||
        document.getElementById("firstname").value.length > 10) {
        valid = false;
    }

    if (document.getElementById("lastname").value.length == 0 ||
        document.getElementById("lastname").value.length > 10) {
        valid = false;
    }

    if (!/^[0-9]{11}$/.test(
        document.getElementById("phone").value)) {
        valid = false;
    }

    if (!/^[^\s@]+@[^\s@]+\.[a-zA-Z]{2,}$/.test(
        document.getElementById("email").value)) {
        valid = false;
    }

    if (document.getElementById("username").value.length == 0 ||
        document.getElementById("username").value.includes(" ")) {
        valid = false;
    }

    if (document.getElementById("password").value.length == 0) {
        document.getElementById("passwordMessage").innerHTML =
            "Password is required.";
        valid = false;
    } else {
        document.getElementById("passwordMessage").innerHTML = "";
    }

    if (valid == false) {
        alert("Please fulfill all the requirements before submitting.");
        document.getElementById("successMessage").innerHTML = "";
        return false;
    }

    return true;
}

function clearMessages() {
    document.getElementById("firstnameMessage").innerHTML = "";
    document.getElementById("lastnameMessage").innerHTML = "";
    document.getElementById("phoneMessage").innerHTML = "";
    document.getElementById("emailMessage").innerHTML = "";
    document.getElementById("usernameMessage").innerHTML = "";
    document.getElementById("passwordMessage").innerHTML = "";
    document.getElementById("successMessage").innerHTML = "";
}
