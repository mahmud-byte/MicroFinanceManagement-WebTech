
const fields = [
    "firstname",
    "lastname",
    "dob",
    "nid",
    "phone",
    "email",
    "presentaddress",
    "permanentaddress",
    "username",
    "occupation",
    "income",
    "purpose",
    "nominee",
    "relationship",
    "nomineenid"
];

const requiredFields = fields.filter(function(fieldId) {
    return fieldId !== "email";
});

function showMessage(fieldId, message) {
    document.getElementById(fieldId + "Message").innerHTML = message;
}

function validateField(fieldId) {

    let value = document.getElementById(fieldId).value.trim();

    if (requiredFields.includes(fieldId) && value === "") {
        showMessage(fieldId, "This field is required.");
        return false;
    }

    if (fieldId === "firstname" || fieldId === "lastname" || fieldId === "nominee") {
        if (/[0-9]/.test(value)) {
            showMessage(fieldId, "Name cannot contain numbers.");
            return false;
        }
    }

    if (fieldId === "email") {
        if (value !== "" && (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) || value.includes(".."))) {
            showMessage(fieldId, "Please enter a valid email address.");
            return false;
        }
    }

    if (fieldId === "phone") {
        if (!/^[0-9]{11}$/.test(value)) {
            showMessage(fieldId, "Phone Number must contain exactly 11 digits.");
            return false;
        }
    }

    if (fieldId === "nid" || fieldId === "nomineenid") {
        if (!/^[0-9]+$/.test(value)) {
            showMessage(fieldId, "NID must contain only numbers.");
            return false;
        }
    }

    if (fieldId === "presentaddress" || fieldId === "permanentaddress") {
        if (/ {2,}/.test(value)) {
            showMessage(fieldId, "Address cannot contain consecutive spaces.");
            return false;
        }
    }

    if (fieldId === "username") {
        if (!/^[A-Za-z][A-Za-z0-9_]*$/.test(value)) {
            showMessage(fieldId, "Username must start with an English letter.");
            return false;
        }
    }

    if (fieldId === "income") {
        if (!/^[0-9]+$/.test(value) || Number(value) < 1000 || Number(value) % 1000 !== 0) {
            showMessage(fieldId, "Income must be a number, minimum 1000 and a multiple of 1000.");
            return false;
        }
    }

    if (fieldId === "dob") {
        let selectedDate = new Date(value);
        let today = new Date();
        today.setHours(0, 0, 0, 0);

        if (isNaN(selectedDate.getTime()) || selectedDate >= today) {
            showMessage(fieldId, "Please enter a valid date of birth.");
            return false;
        }
    }

    showMessage(fieldId, "");
    return true;
}

fields.forEach(function(fieldId) {
    document.getElementById(fieldId).addEventListener("input", function() {
        validateField(fieldId);
    });
});

document.getElementById("registrationForm").addEventListener("submit", function(event) {

    let isValid = true;

    fields.forEach(function(fieldId) {
        if (!validateField(fieldId)) {
            isValid = false;
        }
    });

    if (!isValid) {
        event.preventDefault();
        return;
    }

    event.preventDefault();

    document.getElementById("successMessage").innerHTML =
        "Registration Successful!";

});

document.getElementById("registrationForm").addEventListener("reset", function() {

    fields.forEach(function(fieldId) {
        showMessage(fieldId, "");
    });

    document.getElementById("successMessage").innerHTML = "";

});
