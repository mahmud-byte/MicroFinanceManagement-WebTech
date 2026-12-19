
function checkUsername() {

    let username = document.getElementById("username").value;

    if (username == "" || username.includes(" ")) {

        document.getElementById("usernameMessage").innerHTML =
            "Username is required and must not contain spaces.";

    } else {

        document.getElementById("usernameMessage").innerHTML = "";

    }
}


function checkPassword() {

    let password = document.getElementById("password").value;

    if (password == "") {

        document.getElementById("passwordMessage").innerHTML =
            "Password is required.";

    } else if (password.length < 8) {

        document.getElementById("passwordMessage").innerHTML =
            "Password must contain at least 8 characters.";

    } else {

        document.getElementById("passwordMessage").innerHTML = "";

    }
}


function validateForm() {

    checkUsername();
    checkPassword();

    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;

    if (username == "" ||
        username.includes(" ") ||
        password == "" ||
        password.length < 8) {

        alert("Please fulfill all the requirements.");

        return false;

    } else {

        alert("Validation successful!");

        document.getElementById("successMessage").innerHTML =
            "All validations passed successfully!";

        return false;

    }
}


function clearMessages() {

    document.getElementById("usernameMessage").innerHTML = "";

    document.getElementById("passwordMessage").innerHTML = "";

    document.getElementById("successMessage").innerHTML = "";

}
