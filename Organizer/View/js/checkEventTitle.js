function checkEventTitle()
{
    let eventTitle = document.getElementById("eventTitle").value.trim();
    let response = document.getElementById("titleError");

    if (eventTitle === "") {
        response.innerHTML = "";
        response.style.color = "";
        return;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            response.innerHTML = this.responseText;
            response.style.color = (this.responseText.trim() === "Event title available") ? "green" : "";
        } else if (this.readyState == 4) {
            response.style.color = "";
            response.innerHTML = "Error: " + this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/organizer-create-events-controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEventTitle=1&eventTitle=" + encodeURIComponent(eventTitle));
}
