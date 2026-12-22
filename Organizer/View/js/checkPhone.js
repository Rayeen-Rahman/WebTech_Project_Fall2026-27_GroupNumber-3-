function checkPhone()
{
    let phone = document.getElementById("Phone").value.trim();
    let response = document.getElementById("PhoneError");

    if (phone === "") {
        response.innerHTML = "";
        response.style.color = "";
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            response.innerHTML = this.responseText;
            response.style.color = (this.responseText.trim() === "Phone number available") ? "green" : "";
        } else if (this.readyState == 4) {
            response.style.color = "";
            response.innerHTML = "Error: " + this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/organizer-registration-controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkPhone=1&Phone=" + encodeURIComponent(phone));
}
