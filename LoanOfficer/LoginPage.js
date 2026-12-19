
function checkUsername() {
    let username = document.getElementById("username").value;

    if (username == "" || username.includes(" ")) {
        document.getElementById("usernameMessage").innerHTML =
            "Username must not contain spaces.";
    } else {
        document.getElementById("usernameMessage").innerHTML = "";
    }
}

function checkPassword() {
    let password = document.getElementById("password").value;

    if (password.length < 8) {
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

    if (username == "" || username.includes(" ") ||
        password.length < 8) {

        alert("Please fulfill all the requirements.");
        return false;

    } else {
        return true;
    }
}

function clearMessages() {
    document.getElementById("usernameMessage").innerHTML = "";
    document.getElementById("passwordMessage").innerHTML = "";
}


// Get Cookie Value
function getCookie(name) {

    let cookieName = name + "=";

    let decodedCookie = decodeURIComponent(document.cookie);

    let cookies = decodedCookie.split(";");

    for (let i = 0; i < cookies.length; i++) {

        let cookie = cookies[i].trim();

        if (cookie.indexOf(cookieName) === 0) {
            return cookie.substring(cookieName.length);
        }
    }

    return "";
}


// Load Remembered Username
window.onload = function () {

    let savedUsername = getCookie("loan_officer_remember");

    if (savedUsername !== "") {

        document.getElementById("username").value = savedUsername;

        document.querySelector('input[name="rememberMe"]').checked = true;

    }
};
