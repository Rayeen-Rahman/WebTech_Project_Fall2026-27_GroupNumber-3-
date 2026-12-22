function checkUser() {
    let username = document.getElementById("Username").value.trim();
    let response = document.getElementById("UsernameError");

    if (username === "") {
        response.innerHTML = "";
        response.style.color = "";
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let msg = this.responseText.trim();
            response.innerHTML = msg;

            if (msg === "Username available") {
                response.style.color = "green";
            } else {
                response.style.color = "red";
            }
        } else if (this.readyState == 4) {
            response.innerHTML = "Error " + this.status;
            response.style.color = "red";
        }
    };

    xhttp.open("POST", "../../Controller/RegisControl.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" + encodeURIComponent(username));
}

document.addEventListener("DOMContentLoaded", function () {
    let usernameInput = document.getElementById("Username");
    if (usernameInput) {
        usernameInput.addEventListener("keyup", checkUser);
        usernameInput.addEventListener("blur", checkUser);
    }
});