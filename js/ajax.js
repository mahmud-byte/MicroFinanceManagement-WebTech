
document.addEventListener("DOMContentLoaded", function () {

    var usernameInput = document.getElementById("username");
    var usernameStatus = document.getElementById("usernameStatus");

    if (usernameInput && usernameStatus) {

        usernameInput.addEventListener("keyup", function () {

            var username = usernameInput.value.trim();

            if (username == "") {

                usernameStatus.innerHTML = "";
                return;

            }

            var xhttp = new XMLHttpRequest();

            xhttp.onreadystatechange = function () {

                if (this.readyState == 4 && this.status == 200) {

                    var response = JSON.parse(this.responseText);

                    usernameStatus.innerHTML = response.message;

                    if (response.status == "available") {

                        usernameStatus.style.color = "green";

                    }
                    else {

                        usernameStatus.style.color = "red";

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

        });

    }

});
