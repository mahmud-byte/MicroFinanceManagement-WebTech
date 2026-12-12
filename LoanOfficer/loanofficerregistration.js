
function checkFirstName() {

    let firstName = document.getElementById("firstName").value.trim();

    if (firstName == "" || /[0-9]/.test(firstName)) {

        document.getElementById("firstNameMessage").innerHTML =
            "First Name is required and cannot contain numbers.";

        return false;
    }

    document.getElementById("firstNameMessage").innerHTML = "";
    return true;
}

function checkLastName() {

    let lastName = document.getElementById("lastName").value.trim();

    if (lastName == "" || /[0-9]/.test(lastName)) {

        document.getElementById("lastNameMessage").innerHTML =
            "Last Name is required and cannot contain numbers.";

        return false;
    }

    document.getElementById("lastNameMessage").innerHTML = "";
    return true;
}

function checkEmail() {

    let email = document.getElementById("email").value.trim();

    if (email == "" || email.indexOf("@") <= 0) {

        document.getElementById("emailMessage").innerHTML =
            "Email must contain a username before @.";

        return false;
    }

    document.getElementById("emailMessage").innerHTML = "";
    return true;
}


function checkPhone() {

    let phone = document.getElementById("phone").value.trim();

    if (!/^[0-9]{11}$/.test(phone)) {

        document.getElementById("phoneMessage").innerHTML =
            "Phone number must contain exactly 11 numeric digits.";

        return false;
    }

    document.getElementById("phoneMessage").innerHTML = "";
    return true;
}


function checkAddress() {

    let address = document.getElementById("address").value.trim();

    if (address == "" || /^[0-9]+$/.test(address)) {

        document.getElementById("addressMessage").innerHTML =
            "Address is required and cannot contain only numbers.";

        return false;
    }

    document.getElementById("addressMessage").innerHTML = "";
    return true;
}


function checkUsername() {

    let username = document.getElementById("username").value.trim();

    if (username == "" || username.length > 10) {

        document.getElementById("usernameMessage").innerHTML =
            "Username is required and cannot exceed 10 characters.";

        return false;
    }

    document.getElementById("usernameMessage").innerHTML = "";
    return true;
}




function validateRegistration() {

    let firstNameValid = checkFirstName();
    let lastNameValid = checkLastName();
    let emailValid = checkEmail();
    let phoneValid = checkPhone();
    let addressValid = checkAddress();
    let usernameValid = checkUsername();

    if (!firstNameValid ||
        !lastNameValid ||
        !emailValid ||
        !phoneValid ||
        !addressValid ||
        !usernameValid) {

        return false;
    }

    return true;
}


function clearRegistrationMessages() {

    document.getElementById("firstNameMessage").innerHTML = "";
    document.getElementById("lastNameMessage").innerHTML = "";
    document.getElementById("emailMessage").innerHTML = "";
    document.getElementById("phoneMessage").innerHTML = "";
    document.getElementById("addressMessage").innerHTML = "";
    document.getElementById("usernameMessage").innerHTML = "";

}
