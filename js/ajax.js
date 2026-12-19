
// First Name Validation

function checkFirstName() {

    var firstname = document.getElementById("firstname").value;
    var message = document.getElementById("firstnameMessage");

    if (firstname.trim() == "") {

        message.innerHTML = "First Name is required.";
        message.style.color = "red";

    }
    else if (firstname.length > 10) {

        message.innerHTML = "Maximum 10 characters allowed.";
        message.style.color = "red";

    }
    else if (!/^[a-zA-Z ]+$/.test(firstname)) {

        message.innerHTML = "Only letters and spaces allowed.";
        message.style.color = "red";

    }
    else {

        message.innerHTML = "Valid First Name.";
        message.style.color = "green";

    }

}


// Last Name Validation

function checkLastName() {

    var lastname = document.getElementById("lastname").value;
    var message = document.getElementById("lastnameMessage");

    if (lastname.trim() == "") {

        message.innerHTML = "Last Name is required.";
        message.style.color = "red";

    }
    else if (lastname.length > 10) {

        message.innerHTML = "Maximum 10 characters allowed.";
        message.style.color = "red";

    }
    else if (!/^[a-zA-Z ]+$/.test(lastname)) {

        message.innerHTML = "Only letters and spaces allowed.";
        message.style.color = "red";

    }
    else {

        message.innerHTML = "Valid Last Name.";
        message.style.color = "green";

    }

}


// Phone Validation

function checkPhone() {

    var phone = document.getElementById("phone").value;
    var message = document.getElementById("phoneMessage");

    if (phone.trim() == "") {

        message.innerHTML = "Phone number is required.";
        message.style.color = "red";

    }
    else if (!/^01[3-9][0-9]{8}$/.test(phone)) {

        message.innerHTML = "Enter a valid 11 digit BD phone number.";
        message.style.color = "red";

    }
    else {

        message.innerHTML = "Valid Phone Number.";
        message.style.color = "green";

    }

}


// Email Validation

function checkEmail() {

    var email = document.getElementById("email").value;
    var message = document.getElementById("emailMessage");

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email.trim() == "") {

        message.innerHTML = "Email is required.";
        message.style.color = "red";

    }
    else if (!emailPattern.test(email)) {

        message.innerHTML = "Invalid email format.";
        message.style.color = "red";

    }
    else {

        message.innerHTML = "Valid Email.";
        message.style.color = "green";

    }

}


// Username Validation with AJAX

function checkUsername() {

    var username = document.getElementById("username").value;
    var message = document.getElementById("usernameMessage");

    if (username.trim() == "") {

        message.innerHTML = "Username is required.";
        message.style.color = "red";

        return;

    }

    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function () {

        if (this.readyState == 4 && this.status == 200) {
    

            var response = JSON.parse(this.responseText);

            message.innerHTML = response.message;

            if (response.status == "available") {

                message.style.color = "green";

            }
            else {

                message.style.color = "red";

            }

        }

    };

    xhttp.open(
        "GET",
        "../CONTROL/CheckUsernameControl.php?username=" +
        encodeURIComponent(username),
        true
    );

    xhttp.send();

}


// Password Validation

function checkPassword() {

    var password = document.getElementById("password").value;
    var message = document.getElementById("passwordMessage");

    if (password == "") {

        message.innerHTML = "Password is required.";
        message.style.color = "red";

    }
    else if (password.length < 8) {

        message.innerHTML = "Minimum 8 characters required.";
        message.style.color = "red";

    }
    else {

        message.innerHTML = "Valid Password.";
        message.style.color = "green";

    }

}


// Clear All Messages

function clearMessages() {

    var messageIDs = [
        "firstnameMessage",
        "lastnameMessage",
        "phoneMessage",
        "emailMessage",
        "usernameMessage",
        "passwordMessage"
    ];

    for (var i = 0; i < messageIDs.length; i++) {

        var message = document.getElementById(messageIDs[i]);

        if (message) {

            message.innerHTML = "";

        }

    }

}


function searchAccountant() {

    var xttp = new XMLHttpRequest();
    let searchdata = document.getElementById("searchkey").value;

    xttp.onreadystatechange = function () {

        if (this.readyState == 4) {

            let result = document.getElementById("searchResult");

            if (this.status == 200) {

                let jsonobj = JSON.parse(this.responseText);

                result.innerHTML = "";

                if (jsonobj.length > 0) {

                    for (let i = 0; i < jsonobj.length; i++) {

                        let row = document.createElement("tr");

                        let values = [
                            i + 1,
                            jsonobj[i].firstname,
                            jsonobj[i].lastname,
                            jsonobj[i].employeeid,
                            jsonobj[i].phone,
                            jsonobj[i].email,
                            jsonobj[i].username
                        ];

                        for (let j = 0; j < values.length; j++) {

                            let cell = document.createElement("td");
                            cell.textContent = values[j];
                            row.appendChild(cell);

                        }

                        result.appendChild(row);

                    }

                } else {

                    result.innerHTML =
                        "<tr><td colspan='7'>No Accountant Found</td></tr>";

                }

            } else {

                result.innerHTML =
                    "<tr><td colspan='7'>Server Error</td></tr>";

            }

        }

    };

    xttp.open("POST", "../CONTROL/SearchAccountantControl.php", true);

    xttp.setRequestHeader(
        "Content-type",
        "application/x-www-form-urlencoded"
    );

    xttp.send("searchkey=" + encodeURIComponent(searchdata));

}