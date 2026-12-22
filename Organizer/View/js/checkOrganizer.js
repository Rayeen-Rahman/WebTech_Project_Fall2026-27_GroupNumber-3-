function checkOrganizer()
{
    let organizerID = document.getElementById("OrganizerID").value.trim();
    let response = document.getElementById("OrganizerIDError");

    if (organizerID === "") {
        response.innerHTML = "";
        response.style.color = "";
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            response.innerHTML = this.responseText;
            response.style.color = (this.responseText.trim() === "Organizer ID available") ? "green" : "";
        } else if (this.readyState == 4) {
            response.style.color = "";
            response.innerHTML = "Error: " + this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/organizer-registration-controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkOrganizer=1&OrganizerID=" + encodeURIComponent(organizerID));
}
