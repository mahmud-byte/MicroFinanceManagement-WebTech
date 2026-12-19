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
const form = document.getElementById("registrationForm");
const usernameInput = document.getElementById("username");
let usernameCheckTimer;

function showMessage(fieldId, message) {
    const messageElement = document.getElementById(fieldId + "Message");
    messageElement.textContent = message;
    if (fieldId === "username") {
        messageElement.classList.remove("available-message");
    }
}

function validateField(fieldId) {
    const input = document.getElementById(fieldId);
    const value = input.value.trim();

    if (requiredFields.includes(fieldId) && value === "") {
        showMessage(fieldId, "This field is required.");
        return false;
    }

    if (["firstname", "lastname", "nominee"].includes(fieldId) && /[0-9]/.test(value)) {
        showMessage(fieldId, "Name cannot contain numbers.");
        return false;
    }

    if (fieldId === "email" && value !== "" &&
        (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value) || value.includes(".."))) {
        showMessage(fieldId, "Please enter a valid email address.");
        return false;
    }

    if (fieldId === "phone" && !/^[0-9]{11}$/.test(value)) {
        showMessage(fieldId, "Phone number must contain exactly 11 digits.");
        return false;
    }

    if (["nid", "nomineenid"].includes(fieldId) && !/^[0-9]+$/.test(value)) {
        showMessage(fieldId, "NID must contain only numbers.");
        return false;
    }

    if (["presentaddress", "permanentaddress"].includes(fieldId) && / {2,}/.test(value)) {
        showMessage(fieldId, "Address cannot contain consecutive spaces.");
        return false;
    }

    if (fieldId === "username" && !/^[A-Za-z][A-Za-z0-9_]{2,49}$/.test(value)) {
        showMessage(fieldId, "Use 3-50 characters: start with a letter, then letters, numbers, or underscore.");
        return false;
    }

    if (fieldId === "income" &&
        (!/^[0-9]+$/.test(value) || Number(value) < 1000 || Number(value) % 1000 !== 0)) {
        showMessage(fieldId, "Income must be at least 1000 and a multiple of 1000.");
        return false;
    }

    if (fieldId === "dob") {
        const selectedDate = new Date(value + "T00:00:00");
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (Number.isNaN(selectedDate.getTime()) || selectedDate >= today) {
            showMessage(fieldId, "Please enter a valid date of birth before today.");
            return false;
        }
    }

    showMessage(fieldId, "");
    return true;
}

function validatePassword() {
    const password = document.getElementById("password").value;
    const confirmation = document.getElementById("confirm_password").value;
    let valid = true;

    if (password.length < 8) {
        showMessage("password", "Password must be at least 8 characters long.");
        valid = false;
    } else {
        showMessage("password", "");
    }

    if (confirmation === "") {
        showMessage("confirm_password", "Please confirm your password.");
        valid = false;
    } else if (password !== confirmation) {
        showMessage("confirm_password", "Passwords do not match.");
        valid = false;
    } else {
        showMessage("confirm_password", "");
    }

    return valid;
}

async function checkUsernameAvailability() {
    const username = usernameInput.value.trim();
    if (!validateField("username")) {
        usernameInput.dataset.available = "";
        return;
    }

    usernameInput.dataset.available = "";
    showMessage("username", "Checking username...");

    try {
        const url = new URL(usernameInput.dataset.availabilityUrl, window.location.href);
        url.searchParams.set("username", username);
        const response = await fetch(url, {
            headers: { "Accept": "application/json" }
        });
        const result = await response.json();

        if (usernameInput.value.trim() !== username) {
            return;
        }
        if (!response.ok) {
            throw new Error(result.message || result.error || "Username check failed.");
        }

        usernameInput.dataset.available = result.available ? "true" : "false";
        showMessage("username", result.message);
        if (result.available) {
            document.getElementById("usernameMessage").classList.add("available-message");
        }
    } catch (error) {
        usernameInput.dataset.available = "";
        showMessage("username", "Could not check username availability. The server will check it on submit.");
    }
}

fields.forEach(function(fieldId) {
    const input = document.getElementById(fieldId);
    input.addEventListener("input", function() {
        validateField(fieldId);
        if (fieldId === "username") {
            clearTimeout(usernameCheckTimer);
            usernameInput.dataset.available = "";
            usernameCheckTimer = setTimeout(checkUsernameAvailability, 350);
        }
    });
});

document.getElementById("password").addEventListener("input", validatePassword);
document.getElementById("confirm_password").addEventListener("input", validatePassword);

form.addEventListener("submit", function(event) {
    let valid = true;
    fields.forEach(function(fieldId) {
        if (!validateField(fieldId)) {
            valid = false;
        }
    });
    valid = validatePassword() && valid;

    if (usernameInput.dataset.available === "false") {
        showMessage("username", "This username is already taken.");
        valid = false;
    }

    if (!valid) {
        event.preventDefault();
    }
});

form.addEventListener("reset", function() {
    fields.forEach(function(fieldId) {
        showMessage(fieldId, "");
    });
    showMessage("password", "");
    showMessage("confirm_password", "");
    usernameInput.dataset.available = "";
});
