function checkEmail()
{
    let email = document.getElementById("Email").value.trim();
    let response = document.getElementById("EmailError");

    if (email === "") {
        response.innerHTML = "";
        response.style.color = "";
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            response.innerHTML = this.responseText;
            response.style.color = (this.responseText.trim() === "Email available") ? "green" : "";
        } else if (this.readyState == 4) {
            response.style.color = "";
            response.innerHTML = "Error: " + this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/organizer-registration-controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&Email=" + encodeURIComponent(email));
}
