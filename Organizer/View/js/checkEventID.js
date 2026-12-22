function checkEventID()
{
    let eventID = document.getElementById("eventID").value.trim();
    let response = document.getElementById("idError");

    if (eventID === "") {
        response.innerHTML = "";
        response.style.color = "";
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            response.innerHTML = this.responseText;
            response.style.color = (this.responseText.trim() === "Event ID found") ? "green" : "";
        } else if (this.readyState == 4) {
            response.style.color = "";
            response.innerHTML = "Error: " + this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/organizer-manage-my-events-controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEvent=1&eventID=" + encodeURIComponent(eventID));
}
